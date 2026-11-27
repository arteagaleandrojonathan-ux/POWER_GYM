<?php
class Pagos
{
    public static function registrar($database, $totalCentavos, $metodo, $montoYape, $codigo, $fecha, $venta, $asistencia, $membresia){
        $sql = "SELECT idMetodoPago, Nombre FROM metodo_pago WHERE Estado = 'ACTIVO' ORDER BY idMetodoPago";
        $consulta = $database->prepare($sql);
        $consulta->execute();
        $metodos = [];
        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $metodos[(int) $fila['idMetodoPago']] = strtolower(trim($fila['Nombre']));
        }

        if ($metodo === 'mixto') {
            $efectivo = array_search('efectivo', $metodos, true);
            $yape = array_search('yape', $metodos, true);
            if ($asistencia || !$efectivo || !$yape) {
                throw new DomainException('Elige un método de pago disponible para este ingreso.');
            }
            if (!preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/D', $montoYape)) {
                throw new DomainException('Ingresa el importe pagado por Yape.');
            }
            $centavosYape = (int) round($montoYape * 100);
            if ($centavosYape <= 0 || $centavosYape >= $totalCentavos) {
                throw new DomainException('La parte de Yape debe ser mayor a cero y menor que el total.');
            }
            // El saldo es el importe que se cobra en efectivo.
            $partes = [$yape => $centavosYape, $efectivo => $totalCentavos - $centavosYape];
        } else {
            $idMetodo = filter_var($metodo, FILTER_VALIDATE_INT);
            if (!isset($metodos[$idMetodo]) || ($asistencia && !in_array($metodos[$idMetodo], ['efectivo', 'yape'], true))) {
                throw new DomainException('Selecciona un método de pago válido.');
            }
            $partes = [$idMetodo => $totalCentavos];
        }

        $sql = 'INSERT INTO pagos (Monto, idMetodoPago, idVenta, idAsistencia, idMembresia, NumSeguridad, FechaPago)
                VALUES (?, ?, ?, ?, ?, ?, ?)';
        $consulta = $database->prepare($sql);
        foreach ($partes as $id => $centavos) {
            $esYape = $metodos[$id] === 'yape';
            if ($esYape && !preg_match('/^[0-9]{1,20}$/D', $codigo)) {
                throw new DomainException('Ingresa el código de seguridad del comprobante de Yape.');
            }
            $consulta->execute([number_format($centavos / 100, 2, '.', ''), $id, $venta, $asistencia, $membresia, $esYape ? $codigo : null, $fecha]);
        }
    }

    public static function mixtoDisponible($metodos){
        $nombres = array_map(fn($nombre) => strtolower(trim($nombre)), array_column($metodos, 'Nombre'));
        return in_array('efectivo', $nombres, true) && in_array('yape', $nombres, true);
    }
}
