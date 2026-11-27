<?php
class BaseDeDatos{

    private $database_name = 'POWER_GYM';
    private $host = 'localhost';
    private $password = '';
    private $username = 'root';

    public function getConection(): PDO
    {
        return new PDO(
            "mysql:host={$this->host};dbname={$this->database_name};charset=utf8mb4",
            $this->username,
            $this->password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
}