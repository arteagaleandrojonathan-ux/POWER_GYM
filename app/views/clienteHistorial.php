<div class="panel shadow-sm">
    <?php
    $cliente = $datos['clienteHistorial'];
    $seccion = $datos['seccionHistorial'];
    $url = '?opcion=clientes&amp;accion=historial&amp;cliente=' . (int) $datos['idHistorial'];
    ?>
    <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start mb-3">
        <div>
            <h2 class="h4 mb-1"><?= htmlspecialchars(trim($cliente['Nombre'] . ' ' . $cliente['AP'] . ' ' . $cliente['AM'])) ?></h2>
            <p class="text-body-secondary mb-0">Historial del cliente</p>
        </div>
        <a class="btn btn-sm btn-outline-success" href="?opcion=clientes">Volver a Clientes</a>
    </div>

    <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Historial del cliente">
        <?php foreach (['asistencias' => 'Asistencias', 'mensualidades' => 'Mensualidades', 'compras' => 'Compras'] as $clave => $nombre): ?>
            <a class="btn <?= $seccion === $clave ? 'btn-success' : 'btn-outline-success' ?>"
               href="<?= $url ?>&amp;seccion=<?= $clave ?>" <?= $seccion === $clave ? 'aria-current="page"' : '' ?>><?= $nombre ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$datos['historialCliente']): ?>
        <p class="mb-0 text-body-secondary">Todavía no hay <?= $seccion ?> registradas.</p>
    <?php else: ?>
        <div class="table-responsive">
            <?php require __DIR__ . '/clienteHistorial/' . $seccion . '.php'; ?>
        </div>
    <?php endif; ?>
</div>
