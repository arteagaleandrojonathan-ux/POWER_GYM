<div class="panel shadow-sm">
    <h2 class="h4">Historial de ventas</h2>
    <?php require __DIR__ . '/ventasFiltros.php'; ?>
    <?php $filtros = http_build_query(array_intersect_key($datos, array_flip(['anio', 'mes', 'dia', 'turno']))); ?>
    <?php if (!$datos['ventas']): ?>
        <p class="text-body-secondary mb-0">No hay ventas para mostrar.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="align-middle">
                <thead>
                    <tr>
                        <th>Fecha y hora</th><th>Turno</th>
                        <th>Cliente</th>
                        <th>Productos</th><th>Pago</th>
                        <th>Total</th><th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos['ventas'] as $venta): ?>
                        <tr>
                            <td><?= htmlspecialchars($venta['FechaVenta']) ?></td>
                            <td><?= $venta['Turno'] === 'fuera' ? 'Fuera de horario' : htmlspecialchars(ucfirst($venta['Turno'])) ?></td>
                            <td><?= htmlspecialchars($venta['Cliente'] ?: 'Sin cliente') ?></td>
                            <td><?= htmlspecialchars($venta['Productos'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($venta['Metodo'] ?: '—') ?></td>
                            <td>S/ <?= number_format($venta['PrecioVentaTotal'], 2) ?></td>
                            <td>
                                <?php if ($venta['Estado'] === 'ANULADA'): ?>
                                    <span class="badge text-bg-secondary">Anulada</span>
                                    <small class="d-block"><?= htmlspecialchars($venta['MotivoAnulacion'] ?? '') ?></small>
                                <?php else: ?>
                                    <span class="badge text-bg-success">Activa</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($venta['Estado'] === 'ACTIVA'): ?>
                                    <a class="btn btn-sm btn-outline-danger" href="?opcion=ventas&amp;historial=1&amp;<?= htmlspecialchars($filtros) ?>&amp;anular=<?= (int) $venta['idVenta'] ?>">Anular</a>
                                <?php endif; ?>
                                <a class="btn btn-sm btn-outline-success" href="?opcion=ventas&amp;historial=1&amp;<?= htmlspecialchars($filtros) ?>&amp;venta=<?= (int) $venta['idVenta'] ?>#detalle-historial">Ver detalle</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($datos['detalle']): ?>
        <h3 id="detalle-historial" class="h5 mt-4">Productos de la venta #<?= (int) $datos['idVenta'] ?></h3>
        <ul class="mb-0">
            <?php foreach ($datos['detalle'] as $linea): ?>
                <li><?= htmlspecialchars($linea['Nombre']) ?> · <?= (int) $linea['CantidadVentaUnidad'] ?> ud. · S/ <?= number_format($linea['PrecioVentaUnidad'], 2) ?> por unidad</li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
