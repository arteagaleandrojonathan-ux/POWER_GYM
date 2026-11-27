<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';
require_once __DIR__ . '/pagos.php';

class Ventas
{
    private PDO $database;

    public function __construct(){
        $conexion = new BaseDeDatos();
        $this->database = $conexion->getConection();
    }

    public function productos($buscar = ''){
        $sql = 'SELECT idProducto, Nombre, Precio, StockActual FROM productos WHERE Nombre LIKE ? ORDER BY Nombre';
        $consulta = $this->database->prepare($sql);
        $consulta->execute(['%' . $buscar . '%']);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function metodosPago(){
        $sql = "SELECT idMetodoPago, Nombre FROM metodo_pago WHERE Estado = 'ACTIVO' ORDER BY Nombre";
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function historial($inicio, $fin){
        $sql = "SELECT v.idVenta, v.FechaVenta, v.PrecioVentaTotal, v.Estado, v.MotivoAnulacion,
                       CONCAT_WS(' ', c.Nombre, c.AP, c.AM) AS Cliente,
                       (SELECT GROUP_CONCAT(CONCAT(mp.Nombre, ' S/ ', pg.Monto) ORDER BY pg.idPago SEPARATOR ' + ')
                        FROM pagos pg JOIN metodo_pago mp ON pg.idMetodoPago = mp.idMetodoPago
                        WHERE pg.idVenta = v.idVenta AND pg.Estado = 'PAGADO') AS Metodo,
                       (SELECT GROUP_CONCAT(CONCAT(p.Nombre, ' × ', d.CantidadVentaUnidad)
                                            ORDER BY d.idDetalleVenta SEPARATOR ', ')
                        FROM detalle_venta d JOIN productos p ON p.idProducto = d.idProducto
                        WHERE d.idVenta = v.idVenta) AS Productos
                FROM ventas v LEFT JOIN clientes c ON v.idCliente = c.idCliente
                WHERE v.FechaVenta >= ? AND v.FechaVenta < ?
                ORDER BY v.FechaVenta DESC, v.idVenta DESC";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$inicio . ' 00:00:00', $fin . ' 00:00:00']);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function detalle($idVenta){
        $sql = 'SELECT p.Nombre, d.CantidadVentaUnidad, d.PrecioVentaUnidad
                FROM detalle_venta d JOIN productos p ON d.idProducto = p.idProducto
                WHERE d.idVenta = ? ORDER BY d.idDetalleVenta';
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idVenta]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function estado($idVenta){
        $sql = 'SELECT Estado FROM ventas WHERE idVenta = ?';
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idVenta]);
        return $consulta->fetchColumn();
    }

    public function anular($idVenta, $motivo){
        if (!preg_match('/^.{1,200}$/usD', $motivo)) {
            throw new DomainException('Escribe un motivo de entre 1 y 200 caracteres.');
        }

        // La venta se conserva. El stock y los pagos cambian en la misma transacción.
        $this->database->beginTransaction();
        try {
            $sql = 'SELECT Estado FROM ventas WHERE idVenta = ? FOR UPDATE';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$idVenta]);
            if ($consulta->fetchColumn() !== 'ACTIVA') {
                throw new DomainException('La venta no existe o ya fue anulada.');
            }
            $consulta->closeCursor();

            $sql = 'SELECT idProducto, SUM(CantidadVentaUnidad) AS Cantidad
                    FROM detalle_venta WHERE idVenta = ? GROUP BY idProducto ORDER BY idProducto';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$idVenta]);
            $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
            if (!$productos) {
                throw new DomainException('La venta no tiene productos para devolver al stock.');
            }
            $sql = 'UPDATE productos SET StockActual = StockActual + ?
                    WHERE idProducto = ? AND StockActual <= ?';
            $consulta = $this->database->prepare($sql);
            foreach ($productos as $producto) {
                $cantidad = (int) $producto['Cantidad'];
                $consulta->execute([$cantidad, $producto['idProducto'], 2147483647 - $cantidad]);
                if ($consulta->rowCount() !== 1) {
                    throw new DomainException('No se puede devolver el stock de uno de los productos.');
                }
            }

            $sql = "UPDATE pagos SET Estado = 'ANULADO' WHERE idVenta = ? AND Estado = 'PAGADO'";
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$idVenta]);

            $fecha = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s');
            $sql = "UPDATE ventas SET Estado = 'ANULADA', FechaAnulacion = ?, MotivoAnulacion = ? WHERE idVenta = ?";
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$fecha, $motivo, $idVenta]);
            $this->database->commit();
        } catch (Throwable $error) {
            $this->database->rollBack();
            throw $error;
        }
    }

    public function registrar($carrito, $cliente, $metodo, $montoYape, $codigoYape){
        // La venta, el pago y el descuento de stock se guardan juntos.
        $this->database->beginTransaction();

        try {
            if (!$carrito) {
                throw new DomainException('Agrega al menos un producto.');
            }


            $consulta = $this->database->prepare('SELECT Nombre, Precio, StockActual FROM productos WHERE idProducto = ? FOR UPDATE');
            $totalCentavos = 0;
            $cantidadTotal = 0;
            $detalle = [];
            ksort($carrito);
            foreach ($carrito as $id => $cantidad) {
                $consulta->execute([$id]);
                $producto = $consulta->fetch(PDO::FETCH_ASSOC);
                $consulta->closeCursor();
                if (!$producto || $cantidad < 1 || $cantidad > $producto['StockActual']) {
                    throw new DomainException('El stock cambió. Revisa las cantidades antes de cobrar.');
                }
                $totalCentavos += (int) round($producto['Precio'] * 100) * $cantidad;
                $cantidadTotal += $cantidad;
                $detalle[$id] = $producto['Precio'];
            }

            if ($totalCentavos <= 0 || $totalCentavos > 9999999999 || $cantidadTotal > 2147483647) {
                throw new DomainException('El total o la cantidad de la venta está fuera del rango permitido.');
            }
            $total = number_format($totalCentavos / 100, 2, '.', '');
            $ahora = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d H:i:s');
            $sql = 'INSERT INTO ventas (PrecioVentaTotal, CantidadVentaTotal, idCliente, FechaVenta) VALUES (?, ?, ?, ?)';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$total, $cantidadTotal, $cliente ?: null, $ahora]);
            $idVenta = $this->database->lastInsertId();

            $insertar = $this->database->prepare('INSERT INTO detalle_venta (idVenta, idProducto, CantidadVentaUnidad, PrecioVentaUnidad) VALUES (?, ?, ?, ?)');
            $descontar = $this->database->prepare('UPDATE productos SET StockActual = StockActual - ? WHERE idProducto = ?');
            foreach ($carrito as $id => $cantidad) {
                $insertar->execute([$idVenta, $id, $cantidad, $detalle[$id]]);
                $descontar->execute([$cantidad, $id]);
            }

            Pagos::registrar($this->database, $totalCentavos, $metodo, $montoYape, $codigoYape, $ahora, $idVenta, null, null);
            $this->database->commit();
            return $idVenta;
        } catch (Throwable $error) {
            $this->database->rollBack();
            throw $error;
        }
    }
}
