<section aria-labelledby="titulo-clientes">

    <div class="InicioCliente d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 id="titulo-clientes" class="mb-0">Cliente | Seguimiento</h1>

        <?php if($datos['formulario'] === null): ?>
            <a class="btn btn-success" href="?opcion=clientes&amp;accion=nuevo">+ Nuevo cliente</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($datos['clienteHistorial'])): ?>
        <?php require __DIR__ . '/clienteHistorial.php'; ?>
    <?php elseif ($datos['formulario'] !== null): ?>
        <?php require __DIR__ . '/clienteFormulario.php'; ?>
    <?php else: ?>

        <div class="panel shadow-sm">

            <form method="get" class="d-flex gap-2 mb-3" role="search">

                <input type="hidden" name="opcion" value="clientes">
                <input class="form-control bg-body-tertiary" type="search" name="buscar"
                       placeholder="Buscar por nombre o teléfono" aria-label="Buscar por nombre o teléfono"
                       value="<?= htmlspecialchars($datos['buscar']) ?>">
                <button class="btn btn-outline-success">Buscar</button>

            </form>
        </div>
        <div class="separacion">
            <?php if ($datos['error']): ?>
                <p class="alert alert-warning mb-0"><?= htmlspecialchars($datos['error']) ?></p>
            <?php elseif (!$datos['clientes']): ?>
                <p class="text-body-secondary mb-0">No se encontraron clientes.</p>
            <?php else: ?>
                
                <div class="table-responsive">
                    <table class="align-middle">

                        <thead>
                            <tr>
                                <th scope="col">Nombre completo</th>
                                <th scope="col">Teléfono</th>
                                <th scope="col" class="text-end">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($datos['clientes'] as $cliente): ?>

                                <?php $nombre = trim(implode(' ', array_filter([$cliente['Nombre'], $cliente['AP'], $cliente['AM']]))); ?>
                                <tr>
                                    
                                    <td class="fw-semibold">
                                        <a class="link-success" href="?opcion=clientes&amp;accion=historial&amp;cliente=<?= (int) $cliente['idCliente'] ?>">
                                            <?= htmlspecialchars($nombre) ?>
                                        </a>
                                    </td>

                                    <td><?= htmlspecialchars($cliente['Telefono'] ?: '—') ?></td>

                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-success"
                                           href="?opcion=clientes&amp;accion=editar&amp;cliente=<?= (int) $cliente['idCliente'] ?>">Editar</a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
