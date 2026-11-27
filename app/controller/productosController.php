<?php
require_once __DIR__ . '/../model/productos.php';

class ProductosController extends DashboardController
{
    public function datos(){
        session_start();
        $_SESSION['token_productos'] ??= bin2hex(random_bytes(32));
        $datos = [
            'buscar' => trim((string) filter_input(INPUT_GET, 'buscar')),
            'stockBajo' => ($_GET['stock_bajo'] ?? '') === '1',
            'productos' => [],
            'verCompras' => ($_GET['seccion'] ?? '') === 'compras',
            'compras' => [],
            'detalleCompra' => [],
            'compraSeleccionada' => 0,
            'catalogo' => [],
            'metodos' => [],
            'error' => '',
            'mensaje' => $_SESSION['mensaje_productos'] ?? '',
        ];
        unset($_SESSION['mensaje_productos']);

        try {
            $modelo = new Productos();
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                try {
                    $datos['mensaje'] = $this->guardar($modelo);
                    $_SESSION['mensaje_productos'] = $datos['mensaje'];
                    header('Location: ?opcion=productos', true, 303);
                    exit;
                } catch (DomainException $error) {
                    $datos['error'] = $error->getMessage();
                } catch (PDOException $error) {
                    $datos['error'] = 'No se pudo guardar. Revisa MySQL y que esté aplicada la actualización de compras.';
                }
            }
            if ($datos['verCompras']) {
                $datos['compras'] = $modelo->historialCompras();
                $idCompra = (int) filter_input(INPUT_GET, 'compra', FILTER_VALIDATE_INT);
                if ($idCompra > 0) {
                    if (in_array($idCompra, array_map('intval', array_column($datos['compras'], 'idCompra')), true)) {
                        $datos['detalleCompra'] = $modelo->detalleCompra($idCompra);
                        $datos['compraSeleccionada'] = $idCompra;
                    } else {
                        $datos['error'] = 'No se encontró la compra.';
                    }
                }
                return $datos;
            }
            $datos['productos'] = $modelo->listar($datos['buscar'], $datos['stockBajo']);
            $datos['catalogo'] = $modelo->listar();
            $datos['metodos'] = $modelo->metodosPago();
            $datos['categorias'] = array_unique(array_merge(['Bebidas', 'Galletas', 'Barras'], $modelo->categorias()));
            $datos['presentaciones'] = array_unique(array_merge(['Lata', 'Botella', 'Botella de vidrio', 'Envoltura'], $modelo->presentaciones()));
        } catch (PDOException $error) {
            $datos['error'] = 'No se pudo cargar Productos. Revisa la conexión a MySQL.';
        }
        return $datos;
    }

    private function guardar($modelo){
        $token = (string) filter_input(INPUT_POST, 'token');
        if (!hash_equals($_SESSION['token_productos'], $token)) {
            throw new DomainException('Vuelve a abrir Productos e inténtalo de nuevo.');
        }

        switch ($_POST['accion'] ?? '') {
            case 'nuevo':
                $minimo = $this->entero($_POST['minimo'] ?? null);
                $maximo = $this->entero($_POST['maximo'] ?? null);
                if ($maximo < $minimo) {
                    throw new DomainException('El stock máximo debe ser mayor o igual al mínimo.');
                }
                $modelo->nuevo(
                    $this->texto('nombre', 100), $this->monto($_POST['precio'] ?? null), $minimo, $maximo,
                    $this->texto('marca', 50), $this->opcion('categoria'),
                    $this->opcion('presentacion'), $this->capacidad()
                );
                return 'Producto creado. Registra una compra para agregar unidades.';

            case 'precio':
                $id = $this->entero($_POST['producto'] ?? null, 1);
                $modelo->editarPrecio($id, $this->monto($_POST['precio'] ?? null));
                return 'Precio de venta actualizado.';

            case 'compra':
                $metodo = $this->entero($_POST['metodo'] ?? null, 1);
                $lineas = [];
                $productos = $_POST['producto'] ?? [];
                if (!is_array($productos)) {
                    throw new DomainException('Revisa los productos elegidos.');
                }
                foreach ($productos as $fila => $id) {
                    $tipo = $_POST['tipo'][$fila] ?? 'unidad';
                    if ($tipo !== 'unidad' && $tipo !== 'paquete') {
                        throw new DomainException('Selecciona si la compra es por unidad o por paquete.');
                    }
                    $lineas[] = [
                        'producto' => $this->entero($id, 1),
                        'unidadesPaquete' => $tipo === 'paquete'
                            ? $this->entero($_POST['unidades'][$fila] ?? null, 1)
                            : null,
                        'cantidad' => $this->entero($_POST['cantidad'][$fila] ?? null, 1),
                        'costo' => $this->monto($_POST['costo'][$fila] ?? null),
                    ];
                }
                if (!$lineas) {
                    throw new DomainException('Agrega al menos un producto a la compra.');
                }
                $modelo->registrarCompra($metodo, $lineas);
                return 'Compra registrada y stock actualizado.';
        }

        throw new DomainException('La acción no es válida.');
    }

    private function entero($valor, $minimo = 0){
        $numero = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimo, 'max_range' => 2147483647]]);
        if ($numero === false) {
            throw new DomainException('Revisa las cantidades y opciones seleccionadas.');
        }
        return $numero;
    }

    private function monto($valor){
        if (!is_string($valor) || !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $valor)) {
            throw new DomainException('Ingresa un monto válido, con hasta dos decimales.');
        }
        return $valor;
    }

    private function opcion($campo){
        $opcion = $this->texto($campo, 50);
        return $opcion === '__nueva__' ? $this->texto($campo . '_nueva', 50) : $opcion;
    }

    private function capacidad(){
        $numero = $this->texto('capacidad', 20);
        $unidad = $this->texto('unidad', 6);
        if (!preg_match('/^[0-9]+(\.[0-9]+)?$/D', $numero) || (float) $numero <= 0 ||
            !in_array($unidad, ['ml', 'g', 'mm', 'L', 'kg'], true)) {
            throw new DomainException('Ingresa una capacidad mayor a cero y elige su unidad.');
        }
        return $numero . ' ' . $unidad;
    }

    private function texto($campo, $maximo){
        $valor = trim((string) filter_input(INPUT_POST, $campo));
        if (!preg_match('/^.{1,' . $maximo . '}$/usD', $valor)) {
            throw new DomainException('Completa los datos del producto y revisa su longitud.');
        }
        return $valor;
    }
}
