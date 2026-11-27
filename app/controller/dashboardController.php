<?php


class DashboardController{
    public function mostrar(string $opcion, array $menu, bool $parcial, array $datos): void{

        $vista = __DIR__ . '/../views/' . $opcion . '.php';

        // El clic del menú pide solo la vista. Al abrir la URL se muestra la página completa.
        if ($parcial) {
            require $vista;
        } else {
            require __DIR__ . '/../views/dashboard.php';
        }
    }
}
