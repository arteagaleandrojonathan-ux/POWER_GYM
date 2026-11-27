<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';

class ClienteHistorial
{
    private PDO $database;

    public function __construct(){
        $conexion = new BaseDeDatos();
        $this->database = $conexion->getConection();
    }

    public function asistencias($idCliente){
        $sql = "SELECT a.FechaHora, a.Tipo, a.PrecioDia, CASE WHEN m.Vitalicia = 1 THEN 'Vitalicia' ELSE COALESCE(pr.Nombre, p.Nombre) END AS Plan,
                       (SELECT GROUP_CONCAT(CONCAT(mp.Nombre, ' S/ ', pg.Monto) ORDER BY pg.idPago SEPARATOR ' + ')
                        FROM pagos pg JOIN metodo_pago mp ON mp.idMetodoPago = pg.idMetodoPago
                        WHERE pg.idAsistencia = a.idAsistencia AND pg.Estado = 'PAGADO') AS Pago
                FROM asistencias a
                LEFT JOIN membresias m ON m.idMembresia = a.idMembresia
                LEFT JOIN planes p ON p.idPlan = m.idPlan
                LEFT JOIN promociones pr ON pr.idPromocion = m.idPromocion
                WHERE a.idCliente = ?
                ORDER BY a.FechaHora DESC, a.idAsistencia DESC";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idCliente]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mensualidades($idCliente){
        $sql = "SELECT COALESCE(pr.Nombre, p.Nombre) AS Plan, m.FechaInicio, m.FechaFin, m.Vitalicia, m.Precio,
                       (SELECT MAX(pg.FechaPago) FROM pagos pg
                        WHERE pg.idMembresia = m.idMembresia AND pg.Estado = 'PAGADO') AS FechaPago,
                       (SELECT GROUP_CONCAT(CONCAT(mp.Nombre, ' S/ ', pg.Monto) ORDER BY pg.idPago SEPARATOR ' + ')
                        FROM pagos pg JOIN metodo_pago mp ON mp.idMetodoPago = pg.idMetodoPago
                        WHERE pg.idMembresia = m.idMembresia AND pg.Estado = 'PAGADO') AS Pago
                FROM membresias m
                JOIN planes p ON p.idPlan = m.idPlan
                LEFT JOIN promociones pr ON pr.idPromocion = m.idPromocion
                WHERE m.idCliente = ?
                ORDER BY m.FechaInicio DESC, m.idMembresia DESC";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idCliente]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function compras($idCliente){
        $sql = "SELECT v.idVenta, v.FechaVenta, v.PrecioVentaTotal, v.Estado,
                       (SELECT GROUP_CONCAT(CONCAT(p.Nombre, ' × ', d.CantidadVentaUnidad)
                                            ORDER BY d.idDetalleVenta SEPARATOR ', ')
                        FROM detalle_venta d JOIN productos p ON p.idProducto = d.idProducto
                        WHERE d.idVenta = v.idVenta) AS Productos,
                       (SELECT GROUP_CONCAT(CONCAT(mp.Nombre, ' S/ ', pg.Monto) ORDER BY pg.idPago SEPARATOR ' + ')
                        FROM pagos pg JOIN metodo_pago mp ON mp.idMetodoPago = pg.idMetodoPago
                        WHERE pg.idVenta = v.idVenta AND pg.Estado = 'PAGADO') AS Pago
                FROM ventas v
                LEFT JOIN asistencias a ON a.idAsistencia = v.idAsistencia
                WHERE COALESCE(v.idCliente, a.idCliente) = ?
                ORDER BY v.FechaVenta DESC, v.idVenta DESC";
        $consulta = $this->database->prepare($sql);
        $consulta->execute([$idCliente]);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
