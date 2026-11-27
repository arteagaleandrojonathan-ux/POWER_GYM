<?php
require_once __DIR__ . '/../model/reportes.php';

class ReportesController extends DashboardController
{
    public function datos(){
        $hoy = new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
        $anio = filter_input(INPUT_GET, 'anio', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1000, 'max_range' => 9998]]);
        $mes = filter_input(INPUT_GET, 'mes', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
        $anual = ($_GET['periodo'] ?? '') === 'anio';
        $anio = $anio ?: (int) $hoy->format('Y');
        $mes = $mes ?: (int) $hoy->format('m');
        $inicio = new DateTimeImmutable(sprintf('%04d-%02d-01', $anio, $anual ? 1 : $mes));
        $fin = $inicio->modify($anual ? '+1 year' : '+1 month');

        $datos = ['anio' => $anio, 'mes' => $mes, 'anual' => $anual, 'ingresos' => [], 'error' => ''];
        try {
            $modelo = new Reportes();
            $desde = $inicio->format('Y-m-d');
            $hasta = $fin->format('Y-m-d');
            $datos['ingresos'] = $modelo->ingresos($desde, $hasta);
            $datos['totalCobrado'] = array_sum($datos['ingresos']);
            $datos['inversionProductos'] = $modelo->inversionProductos($desde, $hasta);
            $datos['saldo'] = round($datos['totalCobrado'] - $datos['inversionProductos'], 2);
        } catch (PDOException $error) {
            $datos['error'] = 'No se pudo cargar el reporte. Revisa la conexión a MySQL.';
        }
        return $datos;
    }
}
