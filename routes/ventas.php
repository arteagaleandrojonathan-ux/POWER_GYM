<?php
require_once __DIR__ . '/../app/model/ventas.php';
require_once __DIR__ . '/../app/model/dashboard.php';
require_once __DIR__ . '/../app/controller/recepcionController.php';

session_start();
$_SESSION['token_ventas'] ??= bin2hex(random_bytes(32));

// La sesión conserva el carrito entre clics, incluso al buscar otro producto.
$carrito = $_SESSION['carrito_ventas'] ?? [];
$datos = [
    'historial' => ($_GET['historial'] ?? '') === '1',
    'buscar' => trim((string) filter_input(INPUT_GET, 'buscar')),
    'cliente' => (int) ($_SESSION['cliente_venta'] ?? filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT)),
    'metodo' => (string) ($_SESSION['metodo_venta'] ?? ''),
    'montoYape' => (string) ($_SESSION['monto_yape_venta'] ?? ''),
    'carrito' => $carrito,
    'productos' => [],
    'clientes' => [],
    'metodos' => [],
    'lineas' => [],
    'ventas' => [],
    'detalle' => [],
    'total' => 0,
    'error' => '',
    'mensaje' => $_SESSION['mensaje_venta'] ?? '',
];
unset($_SESSION['mensaje_venta']);

try {
    $hoy = new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
    $datos['anio'] = (int) ($_GET['anio'] ?? $hoy->format('Y'));
    $datos['mes'] = (int) ($_GET['mes'] ?? $hoy->format('m'));
    $datos['dia'] = (int) ($_GET['dia'] ?? $hoy->format('d'));
    $datos['turno'] = $_GET['turno'] ?? 'todos';
    if (!in_array($datos['turno'], ['todos', 'mañana', 'tarde', 'fuera'], true)) {
        $datos['turno'] = 'todos';
    }

    $modelo = new Ventas();
    $anular = (int) filter_input(INPUT_GET, 'anular', FILTER_VALIDATE_INT);
    if ($anular > 0) {
        if ($modelo->estado($anular) !== 'ACTIVA') {
            throw new DomainException('La venta no existe o ya fue anulada.');
        }
        $datos['idAnular'] = $anular;
        $datos['motivoAnulacion'] = '';
        $datos['volverHistorial'] = '?opcion=ventas&historial=1&' . http_build_query([
            'anio' => $datos['anio'], 'mes' => $datos['mes'], 'dia' => $datos['dia'], 'turno' => $datos['turno'],
        ]);
        $vista = 'anularVenta';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $datos['motivoAnulacion'] = trim((string) filter_input(INPUT_POST, 'motivo'));
            if (($_POST['accion'] ?? '') !== 'anular' ||
                !hash_equals($_SESSION['token_ventas'], (string) filter_input(INPUT_POST, 'token'))) {
                throw new DomainException('Vuelve a abrir la venta y confirma la anulación.');
            }

            $modelo->anular($anular, $datos['motivoAnulacion']);
            $_SESSION['mensaje_venta'] = 'Venta anulada. Se devolvieron los productos al stock.';
            header('Location: ' . $datos['volverHistorial'], true, 303);
            exit;
        }
        return;
    }
    if ($datos['historial']) {
        $recepcion = new RecepcionController();
        [$inicio, $fin] = $recepcion->periodoAsistencias($datos['anio'], $datos['mes'], $datos['dia']);
        foreach ($modelo->historial($inicio, $fin) as $venta) {
            $venta['Turno'] = Recepcion::turno($venta['FechaVenta']);
            if ($datos['turno'] === 'todos' || $datos['turno'] === $venta['Turno']) {
                $datos['ventas'][] = $venta;
            }
        }
        $datos['idVenta'] = (int) filter_input(INPUT_GET, 'venta', FILTER_VALIDATE_INT);
        if ($datos['idVenta'] > 0) {
            $datos['detalle'] = $modelo->detalle($datos['idVenta']);
        }
        return;
    }

    $productos = array_column($modelo->productos(), null, 'idProducto');
    $datos['productos'] = $datos['buscar'] === '' ? $productos : $modelo->productos($datos['buscar']);
    $datos['clientes'] = (new Dashboard())->clientes();
    $datos['metodos'] = $modelo->metodosPago();

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        try {
            if (!hash_equals($_SESSION['token_ventas'], (string) filter_input(INPUT_POST, 'token'))) {
                throw new DomainException('Vuelve a abrir Ventas e inténtalo de nuevo.');
            }

            $accion = $_POST['accion'] ?? '';
            $quitar = (int) filter_input(INPUT_POST, 'quitar', FILTER_VALIDATE_INT);
            if ($quitar > 0) {
                unset($carrito[$quitar]);
            } elseif ($accion === 'agregar') {
                $id = (int) filter_input(INPUT_POST, 'producto', FILTER_VALIDATE_INT);
                $cantidad = ($carrito[$id] ?? 0) + 1;
                if (!isset($productos[$id]) || $cantidad > $productos[$id]['StockActual']) {
                    throw new DomainException('No hay stock suficiente para agregar el producto.');
                }
                $carrito[$id] = $cantidad;
            } elseif ($accion === 'actualizar' || $accion === 'cobrar') {
                $datos['cliente'] = max(0, (int) filter_input(INPUT_POST, 'cliente', FILTER_VALIDATE_INT));
                $datos['metodo'] = (string) filter_input(INPUT_POST, 'metodo');
                $datos['montoYape'] = trim((string) filter_input(INPUT_POST, 'montoYape'));
                $_SESSION['monto_yape_venta'] = $datos['montoYape'];
                $_SESSION['cliente_venta'] = $datos['cliente'];
                $_SESSION['metodo_venta'] = $datos['metodo'];

                // Verifica las cantidades antes de cambiar el carrito.
                $cantidades = $_POST['cantidad'] ?? [];
                $actualizado = [];
                foreach ($carrito as $id => $cantidadAnterior) {
                    $cantidad = filter_var($cantidades[$id] ?? null, FILTER_VALIDATE_INT);
                    if (!$cantidad || $cantidad < 1 || !isset($productos[$id]) || $cantidad > $productos[$id]['StockActual']) {
                        throw new DomainException('Revisa las cantidades y el stock disponible.');
                    }
                    $actualizado[$id] = $cantidad;
                }
                $carrito = $actualizado;
                $_SESSION['carrito_ventas'] = $carrito;

                if ($accion === 'cobrar') {
                    $idVenta = $modelo->registrar(
                        $carrito, $datos['cliente'], $datos['metodo'], $datos['montoYape'],
                        trim((string) filter_input(INPUT_POST, 'codigoYape'))
                    );
                    unset($_SESSION['carrito_ventas'], $_SESSION['cliente_venta'], $_SESSION['metodo_venta'], $_SESSION['monto_yape_venta']);
                    $_SESSION['mensaje_venta'] = 'Venta #' . $idVenta . ' registrada correctamente.';
                    header('Location: ?opcion=ventas&historial=1&venta=' . $idVenta, true, 303);
                    exit;
                }
            }

            $_SESSION['carrito_ventas'] = $carrito;
            header('Location: ?opcion=ventas&buscar=' . urlencode($datos['buscar']), true, 303);
            exit;
        } catch (DomainException $error) {
            $datos['error'] = $error->getMessage();
        }
    }

    $datos['carrito'] = $carrito;
    foreach ($carrito as $id => $cantidad) {
        if (isset($productos[$id])) {
            $datos['lineas'][$id] = $productos[$id];
            $datos['total'] += $productos[$id]['Precio'] * $cantidad;
        } else {
            $datos['lineas'][$id] = ['Nombre' => 'Producto no disponible', 'Precio' => 0, 'StockActual' => 0];
        }
    }
} catch (DomainException $error) {
    $datos['error'] = $error->getMessage();
} catch (PDOException $error) {
    $datos['error'] = 'No se pudo cargar o guardar la venta. Revisa la conexión a MySQL e inténtalo de nuevo.';
}
