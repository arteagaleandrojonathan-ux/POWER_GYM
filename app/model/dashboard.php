<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';

class Dashboard
{
    public function clientes($buscar = ''){
        
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        // Con la búsqueda vacía se obtiene el mismo listado de Clientes.
        $sql = "SELECT * FROM clientes
                WHERE CONCAT_WS(' ', Nombre, AP, AM) LIKE ? OR Telefono LIKE ?
                ORDER BY Nombre, idCliente";
        $consulta = $database->prepare($sql);
        $consulta->execute(['%' . $buscar . '%', '%' . $buscar . '%']);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function membresiaCliente($idCliente, $hoy){
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        // Primero busca una membresía vigente. Si no hay, muestra la última.
        $sql = 'SELECT p.Nombre AS Plan, pr.Nombre AS Promocion, m.FechaInicio, m.FechaFin, m.Vitalicia,
                       (SELECT MAX(pg.FechaPago) FROM pagos pg
                        WHERE pg.idMembresia = m.idMembresia AND pg.Estado = \'PAGADO\') AS FechaPago
                FROM membresias m
                JOIN planes p ON m.idPlan = p.idPlan
                LEFT JOIN promociones pr ON m.idPromocion = pr.idPromocion
                WHERE m.idCliente = ?
                ORDER BY (? BETWEEN m.FechaInicio AND m.FechaFin) DESC, m.Vitalicia DESC, m.FechaFin DESC, m.idMembresia DESC
                LIMIT 1';
        $consulta = $database->prepare($sql);
        $consulta->execute([$idCliente, $hoy]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function clientePorId($idCliente){
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        $sql = 'SELECT Nombre, AP, AM, Telefono FROM clientes WHERE idCliente = ?';
        $consulta = $database->prepare($sql);
        $consulta->execute([$idCliente]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function guardarCliente($idCliente, $cliente){
        $conexion = new BaseDeDatos();
        $database = $conexion->getConection();

        $valores = [
            $cliente['Nombre'],
            $cliente['AP'] === '' ? null : $cliente['AP'],
            $cliente['AM'] === '' ? null : $cliente['AM'],
            $cliente['Telefono'] === '' ? null : $cliente['Telefono'],
        ];

        // Con un ID actualiza el cliente. Con ID cero registra uno nuevo.
        if ($idCliente){
            $sql = 'UPDATE clientes SET Nombre = ?, AP = ?, AM = ?, Telefono = ? WHERE idCliente = ?';
            $valores[] = $idCliente;
        } else {
            $sql = 'INSERT INTO clientes (Nombre, AP, AM, Telefono) VALUES (?, ?, ?, ?)';
        }

        $consulta = $database->prepare($sql);
        $consulta->execute($valores);
    }

}
