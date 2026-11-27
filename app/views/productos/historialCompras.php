<div class="panel shadow-sm">
    <h2 class="h4 mb-3">Historial de compras</h2>
    <?php if (!$datos['compras'] && !$datos['error']): ?>
        <p class="text-body-secondary mb-0">Todavía no hay compras registradas.</p>
    <?php elseif ($datos['compras']): ?>
        <div class="table-responsive">
            <table>
                <thead><tr><th scope="col">Compra</th><th scope="col">Fecha y hora</th><th scope="col">Unidades</th><th scope="col">Pago</th><th scope="col">Total gastado</th><th scope="col" class="text-end">Acciones</th></tr></thead>
                <tbody>
                    <?php foreach ($datos['compras'] as $compra): ?>
                        <tr>
                            <td>#<?= (int) $compra['idCompra'] ?></td>
                            <td class="text-nowrap"><?= date('d/m/Y · g:i a', strtotime($compra['FechaCompra'])) ?></td>
                            <td><?= (int) $compra['CantidadCompraTotal'] ?></td>
                            <td><?= htmlspecialchars($compra['Metodo'] ?? 'Sin método registrado') ?></td>
                            <td class="text-nowrap">S/ <?= number_format($compra['GastoCompraTotal'], 2) ?></td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-success" href="?opcion=productos&amp;seccion=compras&amp;compra=<?= (int) $compra['idCompra'] ?>">Ver detalle</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if ($datos['compraSeleccionada']): ?>
    <div class="modal fade" id="detalle-compra-modal" tabindex="-1" aria-labelledby="detalle-compra" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 id="detalle-compra" class="modal-title h5">Detalle de la compra #<?= (int) $datos['compraSeleccionada'] ?></h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
        <?php if (!$datos['detalleCompra']): ?>
            <p class="text-body-secondary mb-0">Esta compra no tiene productos registrados.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead><tr><th scope="col">Producto</th><th scope="col">Cantidad comprada</th><th scope="col">Unidades ingresadas</th><th scope="col">Costo pagado</th><th scope="col">Costo por unidad</th><th scope="col">Subtotal</th></tr></thead>
                    <tbody>
                        <?php foreach ($datos['detalleCompra'] as $fila): ?>
                            <?php
                            $cantidad = (int) $fila['CantidadCompraUnidad'];
                            $unidades = (int) ($fila['CantidadesPaquete'] ?? 1);
                            $precio = $fila['PrecioCompraUnidad'];
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($fila['Producto']) ?></td>
                                <td><?= $cantidad ?> <?= $fila['CantidadesPaquete'] ? 'paq. de ' . $unidades : 'ud.' ?></td>
                                <td><?= $cantidad * $unidades ?></td>
                                <td class="text-nowrap">S/ <?= number_format($precio, 2) ?> <?= $fila['CantidadesPaquete'] ? '/ paq.' : '/ ud.' ?></td>
                                <td class="text-nowrap">S/ <?= number_format($precio / $unidades, $fila['CantidadesPaquete'] ? 4 : 2) ?></td>
                                <td class="text-nowrap">S/ <?= number_format($precio * $cantidad, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
