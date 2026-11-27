<?php
require_once __DIR__ . '/../model/recepcion.php';

class RecepcionController
{
    public function periodoAsistencias($anio, $mes, $dia){
        // Sin mes se muestra todo el año. Sin día se muestra todo el mes.
        if ($anio < 1000 || $anio > 9998 || (!$mes && $dia) || !checkdate($mes ?: 1, $dia ?: 1, $anio)) {
            throw new DomainException('Elige una fecha válida. Para filtrar por día, selecciona también el mes.');
        }
        $inicio = new DateTimeImmutable(sprintf('%04d-%02d-%02d', $anio, $mes ?: 1, $dia ?: 1));
        $fin = $inicio->modify($dia ? '+1 day' : ($mes ? '+1 month' : '+1 year'));
        return [$inicio->format('Y-m-d'), $fin->format('Y-m-d')];
    }

    public function asistenciasPorTurno($inicio, $fin){
        $modelo = new Recepcion();
        $turnos = [
            'mañana' => [],
            'tarde' => [],
            'fuera' => [],
        ];

        // El turno se calcula con la hora local que quedó guardada.
        foreach ($modelo->asistenciasDelPeriodo($inicio, $fin) as $asistencia) {
            $turnos[Recepcion::turno($asistencia['FechaHora'])][] = $asistencia;
        }
        return $turnos;
    }

    public function opciones(){
        $modelo = new Recepcion();
        return ['planes' => $modelo->planes(), 'promociones' => $modelo->promociones(), 'metodos' => $modelo->metodos()];
    }

    public function guardarIngreso($idCliente, $cliente = []){
        $tipo = $_POST['tipoIngreso'] ?? '';
        $precio = trim((string) filter_input(INPUT_POST, 'precioDia'));
        $opcion = (string) filter_input(INPUT_POST, 'plan');
        $plan = (int) filter_var($opcion, FILTER_VALIDATE_INT);
        $promocion = 0;
        if (str_starts_with($opcion, 'promo:')) {
            $promocion = (int) filter_var(substr($opcion, 6), FILTER_VALIDATE_INT);
        }
        $metodo = (string) filter_input(INPUT_POST, 'metodo');

        if ($tipo !== 'DIA' && $tipo !== 'MENSUAL') {
            throw new DomainException('Elige ingreso por día o mensualidad.');
        }
        if ($tipo === 'DIA' && (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $precio) || (float) $precio <= 0)) {
            throw new DomainException('Ingresa un importe por día mayor a cero.');
        }

        $modelo = new Recepcion();
        return $modelo->registrar($idCliente, $cliente, $tipo, $plan, $promocion, $metodo, $tipo === 'DIA' ? $precio : null,             trim((string) filter_input(INPUT_POST, 'codigoYape')),
            trim((string) filter_input(INPUT_POST, 'montoYape'))
        );
    }
}
