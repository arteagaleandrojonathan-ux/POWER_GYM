<?php
require_once __DIR__ . '/../config/Conexion_a_la_BD.php';

class Planes
{
    private PDO $database;

    public function __construct(){
        $conexion = new BaseDeDatos();
        $this->database = $conexion->getConection();
    }

    public function listar(){
        $sql = 'SELECT idPlan, Nombre, DuracionDias, Precio, Estado FROM planes ORDER BY Nombre, idPlan';
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function promociones(){
        $sql = 'SELECT pr.*, p.Nombre AS Plan FROM promociones pr
                JOIN planes p ON pr.idPlan = p.idPlan ORDER BY pr.Nombre, pr.idPromocion';
        $consulta = $this->database->prepare($sql);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardarPlan($id, $valores){
        if ($id) {
            $sql = 'UPDATE planes SET Nombre = ?, DuracionDias = ?, Precio = ?, Estado = ? WHERE idPlan = ?';
            $valores[] = $id;
        } else {
            $sql = 'INSERT INTO planes (Nombre, DuracionDias, Precio, Estado) VALUES (?, ?, ?, ?)';
        }

        $consulta = $this->database->prepare($sql);
        $consulta->execute($valores);
    }

    public function guardarPromocion($id, $valores){
        if ($id) {
            $sql = 'UPDATE promociones SET Nombre = ?, DuracionDias = ?, PrecioPromo = ?, Estado = ?,
                    idPlan = ?, FechaInicio = ?, FechaFin = ? WHERE idPromocion = ?';
            $valores[] = $id;
        } else {
            $sql = 'INSERT INTO promociones (Nombre, DuracionDias, PrecioPromo, Estado, idPlan, FechaInicio, FechaFin)
                    VALUES (?, ?, ?, ?, ?, ?, ?)';
        }

        $consulta = $this->database->prepare($sql);
        $consulta->execute($valores);
    }
}
