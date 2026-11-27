<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Recepción usa el nombre del gimnasio en la pestaña. -->
    <?php if ($opcion === 'recepcion'): ?>
        <title>Power Gym | PE </title>
    <?php else: ?>
        <title><?= $menu[$opcion] ?> | Power Gym</title>
    <?php endif; ?>

    <link rel="icon" type="image/jpeg" href="img/POWERGYM.jpeg">
        
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/dashboard.css">
    <?php if ($opcion === 'clientes'): ?>
        <link rel="stylesheet" href="css/clientes.css">
    <?php elseif($opcion === 'ventas'): ?>
        <link rel="stylesheet" href="css/ventas.css">
    <?php endif; ?>



    
</head>

<body class="bg-body-tertiary">
    <!-- Bootstrap organiza el menú. PHP genera los enlaces de las rutas. -->
     
    <nav id="menu" class="navbar bg-black" data-bs-theme="dark" aria-label="Menú principal">

        <div class="container-fluid gap-2 px-3 px-lg-5">


            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="?opcion=recepcion">
                <img src="img/POWERGYM.jpeg" alt="" width="36" height="36" >
                POWER <span id="GYM">GYM </span>
            </a>
            
            <div class="nav flex-wrap gap-1 gap-lg-3">

                <?php foreach ($menu as $ruta => $nombre): ?>

                    <?php if ($ruta === 'reportes') continue; ?>
                    <a class="nav-link text-white rounded <?= $ruta === $opcion ? 'bg-success' : '' ?>" href="?opcion=<?= $ruta ?>"<?= $ruta === $opcion ? ' aria-current="page"' : '' ?>>
                        <?= $nombre ?>
                    </a>

                <?php endforeach; ?>

                <div class="dropdown">
                    <button class="navbar-toggler d-block <?= $opcion === 'reportes' ? 'bg-success' : '' ?>" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false" aria-label="Abrir reportes">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" data-bs-theme="light">
                        <li><a class="dropdown-item" href="?opcion=reportes&amp;periodo=mes">Resultado por mes</a></li>
                        <li><a class="dropdown-item" href="?opcion=reportes&amp;periodo=anio">Resultado por año</a></li>
                    </ul>
                </div>
                
            </div>
        </div>
    </nav>

    <main id="contenido" class="container-fluid px-3 px-lg-5 py-4" tabindex="-1">
        <!-- El switch elige la vista que se muestra debajo del menú. -->
        <?php require $vista; ?>
    </main>

    <script src="js/dashboard.js" defer></script>
    <?php if (!empty($datos['mensaje'])): ?>
        <?php require __DIR__ . '/avisoGuardado.php'; ?>
    <?php endif; ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <?php if ($opcion === 'ventas'): ?>
        <script src="js/ventas.js" defer></script>
    <?php elseif ($opcion === 'productos'): ?>
        <?php if (empty($datos['verCompras'])): ?>
            <script src="js/productos.js" defer></script>
        <?php elseif (!empty($datos['compraSeleccionada'])): ?>
            <script src="js/detalleCompra.js" defer></script>
        <?php endif; ?>
    <?php elseif ($opcion === 'recepcion' || $opcion === 'clientes'): ?>
        <script src="js/recepcion.js" defer></script>
    <?php endif; ?>
    <?php if (!empty($datos['mensaje'])): ?>
        <script src="js/avisoGuardado.js" defer></script>
    <?php endif; ?>
    <?php if (in_array($opcion, ['ventas', 'recepcion', 'clientes'], true)): ?>
        <script src="js/pagos.js" defer></script>
    <?php endif; ?>
</body>

</html>
