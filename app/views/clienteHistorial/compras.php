<table>
    <thead><tr><th scope="col">Fecha y hora</th><th scope="col">Productos</th><th scope="col">Total</th><th scope="col">Pago</th></tr></thead>
    <tbody>
        <?php foreach ($datos['historialCliente'] as $fila): ?>
            <tr>
                <td class="text-nowrap"><?= date('d/m/Y · g:i a', strtotime($fila['FechaVenta'])) ?></td>
                <td>
                    <?= htmlspecialchars($fila['Productos'] ?? 'Sin detalle registrado') ?>
                    <a class="d-block link-success" href="?opcion=ventas&amp;historial=1&amp;anio=<?= (int) substr($fila['FechaVenta'], 0, 4) ?>&amp;mes=<?= (int) substr($fila['FechaVenta'], 5, 2) ?>&amp;dia=<?= (int) substr($fila['FechaVenta'], 8, 2) ?>&amp;venta=<?= (int) $fila['idVenta'] ?>#detalle-historial">Ver detalle</a>
                </td>
                <td class="text-nowrap">S/ <?= number_format($fila['PrecioVentaTotal'], 2) ?></td>
                <td><?= htmlspecialchars($fila['Estado'] === 'ANULADA' ? 'Venta anulada' : ($fila['Pago'] ?? 'Sin pago registrado')) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
