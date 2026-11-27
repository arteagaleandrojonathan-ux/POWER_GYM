<section aria-labelledby="titulo-planes">
    <?php
    $promociones = $datos['promociones'];
    $url = htmlspecialchars($datos['url']);
    ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 id="titulo-planes" class="mb-0">Planes | Membresias</h1>
        <?php if ($datos['formulario'] === null): ?>
            <a class="btn btn-success" href="<?= $url ?>&amp;accion=nuevo">
                <?= $promociones ? '+ Nueva promoción' : '+ Nuevo plan' ?>
            </a>
        <?php endif; ?>
    </div>

    <div class="d-flex gap-2 mb-3">
        <a class="btn <?= $promociones ? 'btn-outline-success' : 'btn-success' ?>" href="?opcion=planes">Planes</a>
        <a class="btn <?= $promociones ? 'btn-success' : 'btn-outline-success' ?>" href="?opcion=planes&amp;seccion=promociones">Promociones</a>
    </div>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
    <?php endif; ?>

    <?php if ($datos['formulario'] !== null): ?>
        <?php require __DIR__ . '/planesFormulario.php'; ?>
    <?php else: ?>
        <div class="panel shadow-sm table-responsive">
            <table class="align-middle">
                <thead>
                    <tr>
                        <th scope="col"><?= $promociones ? 'Promoción' : 'Plan' ?></th>
                        <?php if ($promociones): ?><th scope="col">Plan</th><?php endif; ?>
                        <th scope="col">Duración</th>
                        <th scope="col">Precio</th>
                        <?php if ($promociones): ?><th scope="col">Vigencia</th><?php endif; ?>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos['filas'] as $fila): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($fila['Nombre']) ?></td>
                            <?php if ($promociones): ?><td><?= htmlspecialchars($fila['Plan']) ?></td><?php endif; ?>
                            <td><?= (int) $fila['DuracionDias'] ?> días</td>
                            <td class="text-nowrap">S/ <?= number_format($promociones ? $fila['PrecioPromo'] : $fila['Precio'], 2) ?></td>
                            <?php if ($promociones): ?>
                                <td><?= htmlspecialchars($fila['FechaInicio']) ?> · <?= htmlspecialchars($fila['FechaFin'] ?? 'Sin fecha de fin') ?></td>
                            <?php endif; ?>
                            <td><span class="badge <?= $fila['Estado'] === 'ACTIVO' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                <?= htmlspecialchars(ucfirst(strtolower($fila['Estado']))) ?>
                            </span></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-success"
                                   href="<?= $url ?>&amp;accion=editar&amp;id=<?= (int) ($promociones ? $fila['idPromocion'] : $fila['idPlan']) ?>">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$datos['filas'] && !$datos['error']): ?>
                        <tr><td colspan="<?= $promociones ? 7 : 5 ?>" class="text-body-secondary">No hay registros para mostrar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
