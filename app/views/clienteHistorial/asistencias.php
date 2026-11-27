<table>
    <thead><tr><th scope="col">Fecha y hora</th><th scope="col">Turno</th><th scope="col">Tipo de ingreso</th><th scope="col">Pago del ingreso</th></tr></thead>
    <tbody>
        <?php foreach ($datos['historialCliente'] as $fila): ?>
            <?php $turno = Recepcion::turno($fila['FechaHora']); ?>
            <tr>
                <td class="text-nowrap"><?= date('d/m/Y · g:i a', strtotime($fila['FechaHora'])) ?></td>
                <td><?= $turno === 'fuera' ? 'Fuera de horario' : ucfirst($turno) ?></td>
                <td>
                    <?php if ($fila['Tipo'] === 'DIA'): ?>
                        <span class="badge text-bg-secondary">Por día</span>
                    <?php else: ?>
                        <span class="badge text-bg-success">Mensualidad</span>
                        <?= htmlspecialchars($fila['Plan'] ?? '') ?>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($fila['Tipo'] === 'DIA' ? ($fila['Pago'] ?? 'Sin pago registrado') : 'Incluido en la mensualidad') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
