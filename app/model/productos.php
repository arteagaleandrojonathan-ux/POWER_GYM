<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';

class Productos
{
    private PDO $database;

    public function __construct(){
        $conexion = new BaseDeDatos();
        $this->database = $conexion->getConection();
    }

    public function listar($buscar = '', $stockBajo = false){
        $sql = 'SELECT idProducto, Nombre, Precio, StockActual, StockMin FROM productos WHERE Nombre LIKE ?';
        if ($stockBajo) {
            $sql .= ' AND StockActual <= StockMin';
        }
        $sql .= ' ORDER BY Nombre, idProducto';
        $consulta = $this->database->prepare($sql);
        $consulta->execute(['%' . $buscar . '%']);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }


    public function categorias(){
        $sql = 'SELECT Nombre FROM categorias ORDER BY Nombre';
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_COLUMN);
    }

    public function presentaciones(){
        $sql = 'SELECT DISTINCT Presentacion FROM mediciones ORDER BY Presentacion';
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_COLUMN);
    }

    public function historialCompras(){
        $sql = 'SELECT c.idCompra, c.FechaCompra, c.CantidadCompraTotal, c.GastoCompraTotal, mp.Nombre AS Metodo
                FROM compras c LEFT JOIN metodo_pago mp ON mp.idMetodoPago = c.idMetodoPago
                ORDER BY c.FechaCompra DESC, c.idCompra DESC';
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function detalleCompra($idCompra){
        // El detalle puede apuntar a un producto suelto o a un paquete.
        $sql = 'SELECT COALESCE(p.Nombre, pp.Nombre) AS Producto, d.CantidadCompraUnidad,
                       d.PrecioCompraUnidad, pa.CantidadesPaquete
                FROM detalle_compra d
                LEFT JOIN productos p ON p.idProducto = d.idProducto
                LEFT JOIN paquete pa ON pa.idPaquete = d.idPaquete
                LEFT JOIN productos pp ON pp.idProducto = pa.idProducto
                WHERE d.idCompra = ? ORDER BY d.idDetalleCompra';
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idCompra]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function metodosPago(){
        $sql = "SELECT idMetodoPago, Nombre FROM metodo_pago WHERE Estado = 'ACTIVO' ORDER BY Nombre";
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function nuevo($nombre, $precio, $minimo, $maximo, $marca, $categoria, $presentacion, $capacidad){
        $this->database->beginTransaction();
        try {
            // Reutiliza los datos del catálogo cuando ya existen.
            $idMarca = $this->guardarCatalogo(
                'SELECT idMarca FROM marcas WHERE Nombre = ?',
                'INSERT INTO marcas (Nombre) VALUES (?)',
                [$marca]
            );
            $idCategoria = $this->guardarCatalogo(
                'SELECT idCategoria FROM categorias WHERE Nombre = ?',
                'INSERT INTO categorias (Nombre) VALUES (?)',
                [$categoria]
            );
            $idMedicion = $this->guardarCatalogo(
                'SELECT idMedicion FROM mediciones WHERE Presentacion = ? AND Capacidad = ?',
                'INSERT INTO mediciones (Presentacion, Capacidad) VALUES (?, ?)',
                [$presentacion, $capacidad]
            );

            $sql = 'INSERT INTO productos (Nombre, StockActual, StockMin, StockMax, Precio, idMarca, idCategoria, idMedicion)
                    VALUES (?, 0, ?, ?, ?, ?, ?, ?)';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$nombre, $minimo, $maximo, $precio, $idMarca, $idCategoria, $idMedicion]);
            $this->database->commit();
        } catch (Throwable $error) {
            $this->database->rollBack();
            throw $error;
        }
    }

    private function guardarCatalogo($select, $insert, $valores){
        $consulta = $this->database->prepare($select);
        $consulta->execute($valores);
        $id = $consulta->fetchColumn();
        $consulta->closeCursor();
        if ($id) {
            return $id;
        }
        $consulta = $this->database->prepare($insert);
        $consulta->execute($valores);
        return $this->database->lastInsertId();
    }

    public function editarPrecio($id, $precio){
        $sql = 'UPDATE productos SET Precio = ? WHERE idProducto = ?';
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$precio, $id]);
    }

    public function registrarCompra($metodo, $lineas){
        // Guarda la compra, su detalle y el stock como una sola operación.
        $this->database->beginTransaction();
        try {
            $sql = "SELECT idMetodoPago FROM metodo_pago WHERE idMetodoPago = ? AND Estado = 'ACTIVO' FOR UPDATE";
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$metodo]);
            if (!$consulta->fetchColumn()) {
                throw new DomainException('Selecciona un método de pago activo.');
            }
            $consulta->closeCursor();

            $total = 0;
            $cantidad = 0;
            foreach ($lineas as $linea) {
                $unidades = $linea['cantidad'] * ($linea['unidadesPaquete'] ?? 1);
                $centavos = (int) round($linea['costo'] * 100);
                if ($unidades > 2147483647 - $cantidad || $centavos > intdiv(9999999999 - $total, $linea['cantidad'])) {
                    throw new DomainException('La cantidad o el total supera el límite permitido.');
                }
                $cantidad += $unidades;
                $total += $centavos * $linea['cantidad'];
            }


            $sql = 'INSERT INTO compras (CantidadCompraTotal, GastoCompraTotal, idMetodoPago) VALUES (?, ?, ?)';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$cantidad, number_format($total / 100, 2, '.', ''), $metodo]);
            $idCompra = $this->database->lastInsertId();

            // Actualiza siempre en el mismo orden si hay compras al mismo tiempo.
            usort($lineas, fn($a, $b) => $a['producto'] <=> $b['producto']);
            $sql = 'UPDATE productos SET StockActual = StockActual + ? WHERE idProducto = ? AND StockActual <= ?';
            $stock = $this->database->prepare($sql);
            $sql = 'INSERT INTO paquete (PrecioPaquete, CantidadesPaquete, idProducto) VALUES (?, ?, ?)';
            $paquete = $this->database->prepare($sql);
            $sql = 'INSERT INTO detalle_compra (CantidadCompraUnidad, PrecioCompraUnidad, idCompra, idProducto, idPaquete)
                    VALUES (?, ?, ?, ?, ?)';
            $detalle = $this->database->prepare($sql);

            foreach ($lineas as $linea) {
                $unidades = $linea['cantidad'] * ($linea['unidadesPaquete'] ?? 1);
                $stock->execute([$unidades, $linea['producto'], 2147483647 - $unidades]);
                if ($stock->rowCount() !== 1) {
                    throw new DomainException('Un producto ya no está disponible o supera el límite de stock.');
                }
                // El detalle guarda el precio y la cantidad en la modalidad comprada.
                $idProducto = $linea['producto'];
                $idPaquete = null;
                if ($linea['unidadesPaquete'] !== null) {
                    $paquete->execute([$linea['costo'], $linea['unidadesPaquete'], $idProducto]);
                    $idPaquete = $this->database->lastInsertId();
                    $idProducto = null;
                }
                $detalle->execute([$linea['cantidad'], $linea['costo'], $idCompra, $idProducto, $idPaquete]);
            }

            $this->database->commit();
        } catch (Throwable $error) {
            $this->database->rollBack();
            throw $error;
        }
    }
}
