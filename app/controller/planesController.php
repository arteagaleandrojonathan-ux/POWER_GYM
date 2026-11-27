<?php
require_once __DIR__ . '/../model/planes.php';

class PlanesController extends DashboardController
{
    public function datos(){
        $promociones = ($_GET['seccion'] ?? '') === 'promociones';
        $url = '?opcion=planes' . ($promociones ? '&seccion=promociones' : '');
        $accion = $_GET['accion'] ?? '';
        $id = $accion === 'editar' ? (int) filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) : 0;
        session_start();
        $_SESSION['token_planes'] ??= bin2hex(random_bytes(32));

        $datos = [
            'promociones' => $promociones, 'url' => $url, 'id' => $id,
            'planes' => [], 'filas' => [], 'formulario' => null, 'error' => '',
            'mensaje' => $_SESSION['mensaje_planes'] ?? '',
        ];
        unset($_SESSION['mensaje_planes']);

        try {
            $modelo = new Planes();
            $datos['planes'] = $modelo->listar();
            $datos['filas'] = $promociones ? $modelo->promociones() : $datos['planes'];
            $campoId = $promociones ? 'idPromocion' : 'idPlan';
            $registros = array_column($datos['filas'], null, $campoId);

            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
                // Conserva los campos que el usuario escribió si hay que corregir algo.
                $datos['formulario'] = [];
                foreach (['Nombre', 'DuracionDias', 'Precio', 'Estado', 'idPlan', 'FechaInicio', 'FechaFin'] as $campo) {
                    $datos['formulario'][$campo] = trim((string) filter_input(INPUT_POST, $campo));
                }
                if (!hash_equals($_SESSION['token_planes'], (string) filter_input(INPUT_POST, 'token'))) {
                    throw new DomainException('Vuelve a abrir el formulario e inténtalo de nuevo.');
                }
                if ($accion !== 'nuevo' && ($accion !== 'editar' || !isset($registros[$id]))) {
                    throw new DomainException('El registro que quieres editar ya no existe.');
                }
                $this->guardar($modelo, $datos);
                $_SESSION['mensaje_planes'] = $promociones ? 'Promoción guardada.' : 'Plan guardado.';
                header('Location: ' . $url, true, 303);
                exit;
            }

            if ($accion === 'nuevo') {
                $datos['formulario'] = [];
            } elseif ($accion === 'editar') {
                $datos['formulario'] = $registros[$id] ?? null;
                if ($datos['formulario'] === null) {
                    $datos['error'] = 'No se encontró el registro.';
                } elseif ($promociones) {
                    $datos['formulario']['Precio'] = $datos['formulario']['PrecioPromo'];
                }
            }
        } catch (DomainException $error) {
            $datos['error'] = $error->getMessage();
        } catch (PDOException $error) {
            $datos['error'] = 'No se pudo cargar o guardar la información. Revisa la conexión a MySQL.';
        }
        return $datos;
    }

    private function guardar($modelo, $datos){
        $formulario = $datos['formulario'];
        $dias = filter_var($formulario['DuracionDias'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        if (!preg_match('/^.{1,50}$/usD', $formulario['Nombre']) || !$dias ||
            !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $formulario['Precio']) ||
            !in_array($formulario['Estado'], ['ACTIVO', 'INACTIVO'], true)) {
            throw new DomainException('Revisa el nombre, la duración, el precio y el estado.');
        }

        $valores = [$formulario['Nombre'], $dias, $formulario['Precio'], $formulario['Estado']];
        if (!$datos['promociones']) {
            $modelo->guardarPlan($datos['id'], $valores);
            return;
        }

        $plan = filter_var($formulario['idPlan'], FILTER_VALIDATE_INT);
        $inicio = $formulario['FechaInicio'];
        $fin = $formulario['FechaFin'];
        if (!in_array($plan, array_map('intval', array_column($datos['planes'], 'idPlan')), true) ||
            !$this->fechaValida($inicio) || ($fin !== '' && (!$this->fechaValida($fin) || $fin < $inicio))) {
            throw new DomainException('Selecciona un plan y revisa las fechas de la promoción.');
        }
        $valores[] = $plan;
        $valores[] = $inicio;
        $valores[] = $fin === '' ? null : $fin;
        $modelo->guardarPromocion($datos['id'], $valores);
    }

    private function fechaValida($fecha){
        $dia = DateTime::createFromFormat('!Y-m-d', $fecha);
        return $dia && $dia->format('Y-m-d') === $fecha && $fecha >= '1000-01-01';
    }
}
