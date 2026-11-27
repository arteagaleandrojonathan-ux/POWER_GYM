<table>
    <thead><tr><th scope="col">Plan o promoción</th><th scope="col">Vigencia</th><th scope="col">Estado</th><th scope="col">Precio</th><th scope="col">Pago</th></tr></thead>
    <tbody>
        <?php foreach ($datos['historialCliente'] as $fila): ?>
            <?php
            $estado = 'Vigente';
            if ($fila['FechaFin'] < $datos['hoyHistorial']) {
                $estado = 'Vencida';
            } elseif ($fila['FechaInicio'] > $datos['hoyHistorial']) {
                $estado = 'Por iniciar';
            }
            ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($fila['Vitalicia'] ? 'Vitalicia' : $fila['Plan']) ?></td>
                <td class="text-nowrap"><?= date('d/m/Y', strtotime($fila['FechaInicio'])) ?> <?= $fila['Vitalicia'] ? ' · Sin vencimiento' : ' al ' . date('d/m/Y', strtotime($fila['FechaFin'])) ?></td>
                <td><span class="badge <?= $estado === 'Vigente' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $estado ?></span></td>
                <td class="text-nowrap">S/ <?= number_format($fila['Precio'], 2) ?></td>
                <td>
                    <?= htmlspecialchars($fila['Vitalicia'] ? 'Acceso sin cobro' : ($fila['Pago'] ?? 'Sin pago registrado')) ?>
                    <?php if ($fila['FechaPago']): ?>
                        <small class="d-block text-body-secondary"><?= date('d/m/Y', strtotime($fila['FechaPago'])) ?></small>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
