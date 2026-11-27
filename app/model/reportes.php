<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';

class Reportes
{
    public function inversionProductos($inicio, $fin){
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        // Suma el total de cada compra registrada dentro del mismo período.
        $sql = 'SELECT COALESCE(SUM(GastoCompraTotal), 0)
                FROM compras WHERE FechaCompra >= ? AND FechaCompra < ?';
        $consulta = $database->prepare($sql);
        $consulta->execute([$inicio . ' 00:00:00', $fin . ' 00:00:00']);
        return $consulta->fetchColumn();
    }

    public function ingresos($inicio, $fin){
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        // Suma los pagos confirmados por concepto. Un pago mixto aporta solo el monto de cada parte.
        $sql = "SELECT cobro.Concepto, SUM(cobro.Monto) AS Total
                FROM (
                    SELECT pg.Monto,
                           CASE WHEN pg.idVenta IS NOT NULL THEN 'Productos'
                                WHEN pg.idMembresia IS NOT NULL THEN 'Mensualidades'
                                ELSE 'Ingresos por día' END AS Concepto,
                           COALESCE(pg.FechaPago, v.FechaVenta, a.FechaHora) AS Fecha
                    FROM pagos pg
                    LEFT JOIN ventas v ON v.idVenta = pg.idVenta
                    LEFT JOIN asistencias a ON a.idAsistencia = pg.idAsistencia
                    WHERE pg.Estado = 'PAGADO'
                ) cobro
                WHERE cobro.Fecha >= ? AND cobro.Fecha < ?
                GROUP BY cobro.Concepto";
        $consulta = $database->prepare($sql);
        $consulta->execute([$inicio . ' 00:00:00', $fin . ' 00:00:00']);
        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
