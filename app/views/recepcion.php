<section aria-labelledby="titulo">
    <h1 id="titulo" class="mb-4">Recepción | Asistencias</h1>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn <?= $datos['verAsistencias'] ? 'btn-outline-success' : 'btn-success' ?>"
           href="?opcion=recepcion">Registrar asistencia</a>
        <a class="btn <?= $datos['verAsistencias'] ? 'btn-success' : 'btn-outline-success' ?>"
           href="?opcion=recepcion&amp;seccion=asistencias">Ver asistencias</a>
    </div>

    <?php if ($datos['verAsistencias']): ?>
        <?php require __DIR__ . '/asistenciasDelDia.php'; ?>
    <?php else: ?>

    <div class="row g-3">
        <div class="col-lg-5">
            <section class="cuadro1 w-100 h-auto py-3">
                <div class="Datos_clientes">
                    <h2 class="h4 mb-0">Clientes</h2>
                </div>

                <!-- El buscador envía el nombre o teléfono al case de Recepción. -->
                <form class="buscador align-items-center gap-2" method="get">

                    <input type="hidden" name="opcion" value="recepcion">

                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="25" fill="currentColor"
                         viewBox="0 0 16 16" aria-hidden="true">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                    </svg>

                    <input class="form-control form-control-sm"
                         type="search" name="buscar"
                           aria-label="Buscar por nombre o teléfono" 
                           placeholder="Nombre o teléfono"
                           value="<?= htmlspecialchars($datos['buscar'], ENT_QUOTES, 'UTF-8') ?>">

                    <button class="btn btn-success btn-sm">Buscar</button>

                </form>

                <?php if ($datos['clientes'] === null): ?>
                    <p class="alert alert-warning mx-3 mt-3 mb-0">No se pudo cargar el listado. Revisa la conexión a MySQL.</p>
                <?php elseif (!$datos['clientes']): ?>
                    <p class="mx-3 mt-3 mb-0">No se encontraron clientes.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush mx-3 mt-3">
                            <?php foreach ($datos['clientes'] as $cliente): ?>
                                <?php
                                $nombre = trim($cliente['Nombre'] . ' ' . $cliente['AP'] . ' ' . $cliente['AM']);
                                $seleccionado = (int) $cliente['idCliente'] === $datos['idCliente'];
                                ?>
                                <a class="list-group-item list-group-item-action 
                                    <?= $seleccionado ? ' list-group-item-success' : '' ?>"
                                   href="?opcion=recepcion&amp;cliente=<?= (int) $cliente['idCliente'] ?>&amp;buscar=<?= urlencode($datos['buscar']) ?>"
                                   <?= $seleccionado ? 'aria-current="true"' : '' ?>>
                                    <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php if (!$datos['cliente']): ?>
                            <h2 class="h4">Ficha del cliente</h2>
                            <p class="mb-0 text-body-secondary">Selecciona un cliente para ver su membresía.</p>
                        <?php else: ?>
                            <?php
                            $cliente = $datos['cliente'];
                            $nombre = trim($cliente['Nombre'] . ' ' . $cliente['AP'] . ' ' . $cliente['AM']);
                            $membresia = $datos['membresia'];
                            $vigente = $membresia && $membresia['FechaInicio'] <= $datos['hoy'] && $membresia['FechaFin'] >= $datos['hoy'];
                            $vitalicia = !empty($membresia['Vitalicia']);
                            $diasRestantes = $vigente && !$vitalicia
                                ? (new DateTimeImmutable($datos['hoy']))->diff(new DateTimeImmutable($membresia['FechaFin']))->days
                                : 0;
                            ?>
                            <h2 class="h4 d-flex flex-wrap align-items-center gap-2">
                                <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>
                                <?php if ($vitalicia && $vigente): ?>
                                    <span class="badge text-bg-success">Membresía vitalicia</span>
                                <?php elseif ($vigente): ?>
                                    <span class="badge text-bg-success">
                                        <?= $diasRestantes === 0 ? 'Vence hoy' : ($diasRestantes === 1 ? 'Queda 1 día' : 'Quedan ' . $diasRestantes . ' días') ?>
                                    </span>
                                <?php endif; ?>
                            </h2>
                            <?php if ($membresia): ?>
                                <p class="mb-2">
                                    <?= htmlspecialchars($membresia['Promocion'] ?? $membresia['Plan'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <?php if ($membresia['FechaFin'] < $datos['hoy']): ?>
                                    <span class="badge text-bg-secondary">Vencida</span>
                                <?php elseif ($membresia['FechaInicio'] > $datos['hoy']): ?>
                                    <span class="badge text-bg-secondary">Por iniciar</span>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Vigente</span>
                                <?php endif; ?>
                                <?php if ($vitalicia): ?>
                                    <p class="mt-2 mb-0">Acceso sin vencimiento ni costo de ingreso.</p>
                                <?php else: ?>
                                    <p class="mt-2 mb-0">Vence el <?= date('d/m/Y', strtotime($membresia['FechaFin'])) ?></p>
                                <?php endif; ?>
                                <?php if (!empty($membresia['FechaPago'])): ?>
                                    <p class="mb-0 text-body-secondary">Pagada el <?= date('d/m/Y', strtotime($membresia['FechaPago'])) ?></p>
                                <?php endif; ?>
                            <?php else: ?>
                                <p class="mb-0 text-body-secondary">Sin membresía registrada.</p>
                            <?php endif; ?>

                            <?php if ($datos['error']): ?>
                                <p class="alert alert-warning mt-3" role="alert"><?= htmlspecialchars($datos['error']) ?></p>
                            <?php endif; ?>
                            <form method="post" class="row g-3 mt-2">
                                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_recepcion']) ?>">
                                <?php
                                require __DIR__ . '/ingresoFormulario.php';
                                ?>
                                <div class="col-12">
                                    <button class="btn btn-success">Registrar ingreso</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </div>
    <?php endif; ?>
</section>
