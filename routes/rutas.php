<?php
require_once __DIR__ . '/../app/controller/dashboardController.php';

// Los enlaces del menú envían el nombre de la pantalla en "opcion".
$menu = [
    'recepcion' => 'Recepción',
    'clientes' => 'Clientes',
    'ventas' => 'Ventas',
    'productos' => 'Productos',
    'planes' => 'Planes',
    'reportes' => 'Reportes',
];

$opcion = $_GET['opcion'] ?? 'recepcion';

$parcial = ($_GET['parcial'] ?? '') === '1';

$controller = new DashboardController();

$datos = [];

// Cada caso elige una vista y puede cargar los datos que esa pantalla necesita.
switch ($opcion) {
    case 'clientes':
        $vista = 'clientes';
        require_once __DIR__ . '/../app/controller/recepcionController.php';
        $recepcion = new RecepcionController();
        require_once __DIR__ . '/../app/model/dashboard.php';

        // El token comprueba que el formulario salió de esta sesión.
        session_start();
        $_SESSION['token_clientes'] ??= bin2hex(random_bytes(32));

        $datos['buscar'] = trim(filter_input(INPUT_GET, 'buscar') ?? '');
        $datos['clientes'] = [];
        $datos['formulario'] = null;
        $datos['error'] = '';
        $datos['idCliente'] = 0;
        $datos['planes'] = [];
        $datos['metodos'] = [];
        $datos['mensaje'] = $_SESSION['mensaje_clientes'] ?? '';
        unset($_SESSION['mensaje_clientes']);
        $modelo = new Dashboard();
        $accion = $_GET['accion'] ?? '';

        try {
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                // Lee y valida los campos antes de guardar.
                $id = filter_input(INPUT_POST, 'cliente', FILTER_VALIDATE_INT);
                $datos['idCliente'] = (int) $id;
                foreach (['Nombre', 'AP', 'AM', 'Telefono'] as $campo) {
                    $datos['formulario'][$campo] = trim((string) filter_input(INPUT_POST, $campo));
                }

                $cliente = $datos['formulario'];
                $token = (string) filter_input(INPUT_POST, 'token');

                if (!hash_equals($_SESSION['token_clientes'], $token) || $id === false || $id === null || $id < 0) {
                    $datos['error'] = 'El formulario no es válido. Vuelve a abrirlo e inténtalo de nuevo.';
                } elseif (!preg_match('/^.{1,50}$/usD', $cliente['Nombre']) ||
                          !preg_match('/^.{0,50}$/usD', $cliente['AP']) ||
                          !preg_match('/^.{0,50}$/usD', $cliente['AM']) ||
                          !preg_match('/^[0-9]{0,10}$/D', $cliente['Telefono'])) {
                    $datos['error'] = 'Ingresa un nombre válido. Los nombres y apellidos admiten hasta 50 caracteres y el teléfono hasta 10 dígitos.';
                } elseif ($id && !$modelo->clientePorId($id)) {
                    $datos['error'] = 'Ese cliente ya no está registrado.';
                } else {
                    if ($id) {
                        $modelo->guardarCliente($id, $cliente);
                        $_SESSION['mensaje_clientes'] = 'Datos del cliente actualizados.';
                    } else {
                        $recepcion->guardarIngreso(0, $cliente);
                        unset($_SESSION['token_clientes']);
                        $_SESSION['mensaje_clientes'] = 'Cliente agregado y primer ingreso registrado.';
                    }
                    header('Location: ?opcion=clientes', true, 303);
                    exit;
                }
            } elseif ($accion === 'historial') {
                $id = (int) filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT);
                $cliente = $modelo->clientePorId($id);
                if ($cliente) {
                    require_once __DIR__ . '/../app/model/clienteHistorial.php';
                    $historial = new ClienteHistorial();
                    $seccion = $_GET['seccion'] ?? 'asistencias';

                    // Consulta solo la pestaña que se está mostrando.
                    switch ($seccion) {
                        case 'compras':
                            $datos['historialCliente'] = $historial->compras($id);
                            break;
                        case 'mensualidades':
                            $datos['historialCliente'] = $historial->mensualidades($id);
                            break;
                        default:
                            $seccion = 'asistencias';
                            $datos['historialCliente'] = $historial->asistencias($id);
                            break;
                    }

                    $datos['idHistorial'] = $id;
                    $datos['seccionHistorial'] = $seccion;
                    $datos['hoyHistorial'] = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d');
                    $datos['clienteHistorial'] = $cliente;
                } else {
                    $datos['error'] = 'No se encontró al cliente.';
                }
            } elseif ($accion === 'nuevo') {
                $datos['formulario'] = [];
                $datos = array_merge($datos, $recepcion->opciones());
            } elseif ($accion === 'editar') {
                $datos['idCliente'] = (int) filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT);
                $datos['formulario'] = $modelo->clientePorId($datos['idCliente']) ?: null;
                if ($datos['formulario'] === null) {
                    $datos['error'] = 'No se encontró el cliente.';
                }
            } else {
                $datos['clientes'] = $modelo->clientes($datos['buscar']);
            }
        } catch (DomainException $error) {
            $datos['error'] = $error->getMessage();
        } catch (PDOException $error) {
            $datos['error'] = 'No se pudo completar la operación. Revisa la conexión a MySQL.';
        }
        if ($datos['formulario'] !== null && !$datos['idCliente'] && !$datos['metodos'] && $datos['error']) {
            try {
                $datos = array_merge($datos, $recepcion->opciones());
            } catch (PDOException $error) {
                // Conserva el aviso original si MySQL sigue sin responder.
            }
        }
        break;

    case 'ventas':
        $vista = 'ventas';
        require __DIR__ . '/ventas.php';
        break;

    case 'productos':
        $vista = 'productos';
        require_once __DIR__ . '/../app/controller/productosController.php';
        $controller = new ProductosController();
        $datos = $controller->datos();
        break;

    case 'planes':
        $vista = 'planes';
        require_once __DIR__ . '/../app/controller/planesController.php';
        $controller = new PlanesController();
        $datos = $controller->datos();
        break;

    case 'reportes':
        $vista = 'reportes';
        require_once __DIR__ . '/../app/controller/reportesController.php';
        header('Cache-Control: no-store');
        $controller = new ReportesController();
        $datos = $controller->datos();
        break;

    case 'recepcion':
    default:
        $vista = 'recepcion';
        require_once __DIR__ . '/../app/model/dashboard.php';
        require_once __DIR__ . '/../app/controller/recepcionController.php';
        $recepcion = new RecepcionController();
        session_start();
        $_SESSION['token_recepcion'] ??= bin2hex(random_bytes(32));

        $datos['error'] = '';
        $datos['mensaje'] = $_SESSION['mensaje_recepcion'] ?? '';
        $datos['planes'] = [];
        $datos['metodos'] = [];
        unset($_SESSION['mensaje_recepcion']);

        // Lee la búsqueda y el cliente elegido desde la URL.
        $datos['buscar'] = trim(filter_input(INPUT_GET, 'buscar') ?? '');
        $datos['idCliente'] = (int) filter_input(INPUT_GET, 'cliente', FILTER_VALIDATE_INT);
        $datos['hoy'] = (new DateTime('now', new DateTimeZone('America/Lima')))->format('Y-m-d');
        $datos['cliente'] = null;
        $datos['membresia'] = false;
        $datos['verAsistencias'] = ($_GET['seccion'] ?? '') === 'asistencias';
        $datos['turnos'] = [];
        $datos['clientes'] = null;

        try {
            if ($datos['verAsistencias']) {
                // Al abrir el historial se muestran los ingresos de hoy.
                [$anioActual, $mesActual, $diaActual] = array_map('intval', explode('-', $datos['hoy']));
                $datos['anio'] = (int) ($_GET['anio'] ?? $anioActual);
                $datos['mes'] = (int) ($_GET['mes'] ?? $mesActual);
                $datos['dia'] = (int) ($_GET['dia'] ?? $diaActual);
                [$inicio, $fin] = $recepcion->periodoAsistencias($datos['anio'], $datos['mes'], $datos['dia']);
                $datos['turnos'] = $recepcion->asistenciasPorTurno($inicio, $fin);
                break;
            }
            $modelo = new Dashboard();
            $datos['clientes'] = $modelo->clientes($datos['buscar']);

            // Consulta la membresía solo para el cliente seleccionado.
            foreach ($datos['clientes'] as $cliente) {
                if ((int) $cliente['idCliente'] === $datos['idCliente']) {
                    $datos['cliente'] = $cliente;
                    $datos['membresia'] = $modelo->membresiaCliente($datos['idCliente'], $datos['hoy']);
                    $datos = array_merge($datos, $recepcion->opciones());
                    break;
                }
            }
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                $token = (string) filter_input(INPUT_POST, 'token');
                if (!$datos['cliente'] || !hash_equals($_SESSION['token_recepcion'], $token)) {
                    throw new DomainException('Selecciona al cliente y vuelve a intentar el registro.');
                }
                $recepcion->guardarIngreso($datos['idCliente']);
                unset($_SESSION['token_recepcion']);
                $_SESSION['mensaje_recepcion'] = 'Asistencia registrada.';
                header('Location: ?opcion=recepcion&cliente=' . $datos['idCliente'] . '&buscar=' . urlencode($datos['buscar']), true, 303);
                exit;
            }
        } catch (DomainException $error) {
            $datos['error'] = $error->getMessage();
        } catch (PDOException $error) {
            $datos['clientes'] = null;
            $datos['error'] = $datos['verAsistencias']
                ? 'No se pudo cargar las asistencias. Revisa la conexión a MySQL.'
                : 'No se pudo cargar o registrar el ingreso. Revisa la conexión a MySQL.';
        }
        break;
}

// Todas las pantallas usan el mismo menú.
$controller->mostrar($vista, $menu, $parcial, $datos);
