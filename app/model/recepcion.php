<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';
require_once __DIR__ . '/pagos.php';

class Recepcion
{
    private PDO $database;

    public function __construct(){
        $conexion = new BaseDeDatos();
        $this->database = $conexion->getConection();
    }

    public static function turno($fechaHora){
        $hora = substr($fechaHora, 11, 5);
        if ($hora >= '07:30' && $hora <= '12:30') {
            return 'mañana';
        }
        if ($hora >= '15:30' && $hora <= '22:30') {
            return 'tarde';
        }
        return 'fuera';
    }

    public function asistenciasDelPeriodo($inicio, $fin){
        $sql = "SELECT a.FechaHora, a.Tipo, CONCAT_WS(' ', c.Nombre, c.AP, c.AM) AS Cliente
                FROM asistencias a JOIN clientes c ON c.idCliente = a.idCliente
                WHERE a.FechaHora >= ? AND a.FechaHora < ?
                ORDER BY a.FechaHora, a.idAsistencia";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$inicio . ' 00:00:00', $fin . ' 00:00:00']);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function planes(){
        $sql = "SELECT idPlan, Nombre, Precio FROM planes WHERE Estado = 'ACTIVO' ORDER BY Nombre";
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function promociones(){
        $hoy = (new DateTimeImmutable('now', new DateTimeZone('America/Lima')))->format('Y-m-d');
        $sql = "SELECT pr.idPromocion, pr.Nombre, pr.DuracionDias, pr.PrecioPromo
                FROM promociones pr JOIN planes p ON p.idPlan = pr.idPlan
                WHERE pr.Estado = 'ACTIVO' AND p.Estado = 'ACTIVO'
                  AND pr.FechaInicio <= ? AND (pr.FechaFin IS NULL OR pr.FechaFin >= ?)
                ORDER BY pr.Nombre";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$hoy, $hoy]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function metodos(){
        $sql = "SELECT idMetodoPago, Nombre FROM metodo_pago WHERE Estado = 'ACTIVO' ORDER BY Nombre";
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    private function validarTurno($idCliente, $ahora){
        $hoy = $ahora->format('Y-m-d');
        $manana = $ahora->modify('+1 day')->format('Y-m-d');
        $turnoActual = self::turno($ahora->format('Y-m-d H:i:s'));

        $sql = 'SELECT FechaHora FROM asistencias WHERE idCliente = ? AND FechaHora >= ? AND FechaHora < ?
                ORDER BY FechaHora, idAsistencia';
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idCliente, $hoy . ' 00:00:00', $manana . ' 00:00:00']);
        $ingresos = $consulta->fetchAll(PDO::FETCH_COLUMN);

        foreach ($ingresos as $ingreso) {
            $turnoAnterior = self::turno($ingreso);
            $hora = date('g:i a', strtotime($ingreso));

            if ($turnoActual === $turnoAnterior && $turnoActual !== 'fuera') {
                throw new DomainException('El cliente ya tiene asistencia en el turno de la ' . $turnoActual .
                    ' a las ' . $hora . '. Solo puede registrarse otra vez en el otro turno.');
            }
        }

        // Un segundo ingreso solo se permite entre los dos turnos programados.
        foreach ($ingresos as $ingreso) {
            if ($turnoActual === 'fuera' || self::turno($ingreso) === 'fuera') {
                throw new DomainException('El cliente ya tiene un ingreso hoy. Solo se permite un segundo ingreso entre los turnos de mañana y tarde.');
            }
        }
    }

    public function registrar($idCliente, $cliente, $tipo, $idPlan, $idPromocion, $metodo, $precioDia, $codigoYape, $montoYape){
        // Si un paso falla, se deshacen el alta, la asistencia y el cobro.
        $this->database->beginTransaction();
        try {
            $ahora = new DateTimeImmutable('now', new DateTimeZone('America/Lima'));
            $hoy = $ahora->format('Y-m-d');

            if (!$idCliente) {
                $sql = 'INSERT INTO clientes (Nombre, AP, AM, Telefono) VALUES (?, ?, ?, ?)';
                $consulta = $this->database->prepare($sql);
                $consulta->execute([$cliente['Nombre'], $cliente['AP'] ?: null, $cliente['AM'] ?: null, $cliente['Telefono'] ?: null]);
                $idCliente = (int) $this->database->lastInsertId();
            } else {
                $sql = 'SELECT idCliente FROM clientes WHERE idCliente = ? FOR UPDATE';
                $consulta = $this->database->prepare($sql);
                $consulta->execute([$idCliente]);
                if (!$consulta->fetchColumn()) {
                    throw new DomainException('No se encontró al cliente.');
                }
                $consulta->closeCursor();
            }


            // La fila del cliente sigue bloqueada mientras se comprueba y guarda el ingreso.
            $this->validarTurno($idCliente, $ahora);

            $monto = $precioDia;
            $cobroMembresia = false;

            $sql = 'SELECT idMembresia FROM membresias WHERE idCliente = ? AND ? BETWEEN FechaInicio AND FechaFin
                    ORDER BY Vitalicia DESC, FechaFin DESC, idMembresia DESC LIMIT 1 FOR UPDATE';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$idCliente, $hoy]);
            $idMembresia = $consulta->fetchColumn() ?: null;
            $consulta->closeCursor();

            // Aplica la misma regla aunque se envíe el formulario manualmente.
            if ($idMembresia && $tipo === 'DIA') {
                throw new DomainException('El cliente tiene una mensualidad vigente. Registra un ingreso mensual.');
            }

            if ($tipo === 'MENSUAL') {
                $monto = null;

                if (!$idMembresia) {
                    // Consulta el precio y la duración de la opción elegida.
                    if ($idPromocion) {
                        $sql = "SELECT pr.idPlan, pr.PrecioPromo AS Precio, pr.DuracionDias
                                FROM promociones pr JOIN planes p ON p.idPlan = pr.idPlan
                                WHERE pr.idPromocion = ? AND pr.Estado = 'ACTIVO' AND p.Estado = 'ACTIVO'
                                  AND pr.FechaInicio <= ? AND (pr.FechaFin IS NULL OR pr.FechaFin >= ?)";
                        $consulta = $this->database->prepare($sql);
                        $consulta->execute([$idPromocion, $hoy, $hoy]);
                    } else {
                        $sql = "SELECT idPlan, Precio, DuracionDias FROM planes WHERE idPlan = ? AND Estado = 'ACTIVO'";
                        $consulta = $this->database->prepare($sql);
                        $consulta->execute([$idPlan]);
                    }
                    $plan = $consulta->fetch(PDO::FETCH_ASSOC);
                    if (!$plan) {
                        throw new DomainException('Selecciona un plan activo o una promoción vigente.');
                    }
                    $fin = $ahora->modify('+' . ((int) $plan['DuracionDias'] - 1) . ' days')->format('Y-m-d');
                    if (strlen($fin) !== 10) {
                        throw new DomainException('La fecha de vencimiento supera el límite permitido.');
                    }
                    $sql = 'INSERT INTO membresias (FechaInicio, FechaFin, Precio, idPlan, idCliente, idPromocion) VALUES (?, ?, ?, ?, ?, ?)';
                    $consulta = $this->database->prepare($sql);
                    $consulta->execute([$hoy, $fin, $plan['Precio'], $plan['idPlan'], $idCliente, $idPromocion ?: null]);
                    $idMembresia = $this->database->lastInsertId();
                    $monto = $plan['Precio'];
                    $cobroMembresia = true;
                }
            }

            $sql = 'INSERT INTO asistencias (FechaHora, Tipo, PrecioDia, idCliente, idMembresia) VALUES (?, ?, ?, ?, ?)';
            $consulta = $this->database->prepare($sql);
            $consulta->execute([$ahora->format('Y-m-d H:i:s'), $tipo, $tipo === 'DIA' ? $precioDia : null, $idCliente, $idMembresia]);
            $idAsistencia = $this->database->lastInsertId();

            if ($monto > 0) {
                Pagos::registrar(
                    $this->database, (int) round($monto * 100), $metodo, $montoYape, $codigoYape,
                    $ahora->format('Y-m-d H:i:s'), null, $cobroMembresia ? null : $idAsistencia,
                    $cobroMembresia ? $idMembresia : null
                );
            }

            $this->database->commit();
            return $idCliente;
        } catch (Throwable $error) {
            $this->database->rollBack();
            throw $error;
        }
    }
}
