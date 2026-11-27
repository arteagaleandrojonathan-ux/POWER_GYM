<h2 class="h4 mb-3">Historial de asistencias</h2>
<form method="get" class="panel d-flex flex-wrap gap-3 align-items-end mb-3">
    <input type="hidden" name="opcion" value="recepcion">
    <input type="hidden" name="seccion" value="asistencias">
    <label>Año
        <input type="number" name="anio" class="form-control" min="1000" max="9998" required value="<?= (int) $datos['anio'] ?>">
    </label>
    <label>Mes
        <select name="mes" class="form-select">
            <option value="0">Todos</option>
            <?php foreach (['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $mes): ?>
                <option value="<?= $i + 1 ?>" <?= $datos['mes'] === $i + 1 ? 'selected' : '' ?>><?= $mes ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Día
        <select name="dia" class="form-select">
            <option value="0">Todos</option>
            <?php for ($dia = 1; $dia <= 31; $dia++): ?>
                <option value="<?= $dia ?>" <?= $datos['dia'] === $dia ? 'selected' : '' ?>><?= $dia ?></option>
            <?php endfor; ?>
        </select>
    </label>
    <button class="btn btn-success">Filtrar</button>
    <a class="btn btn-outline-success" href="?opcion=recepcion&amp;seccion=asistencias">Hoy</a>
</form>

<?php if ($datos['error']): ?>
    <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
<?php else: ?>
    <?php
    $horarios = [
        'mañana' => ['Turno mañana', '7:30 a. m. a 12:30 p. m.'],
        'tarde' => ['Turno tarde', '3:30 p. m. a 10:30 p. m.'],
        'fuera' => ['Fuera de horario', 'Ingresos registrados fuera de los dos turnos'],
    ];
    ?>
    <div class="row g-3">
        <?php foreach ($horarios as $turno => [$titulo, $horario]): ?>
            <?php $asistencias = $datos['turnos'][$turno]; ?>
            <?php if ($turno === 'fuera' && !$asistencias) continue; ?>
            <div class="<?= $turno === 'fuera' ? 'col-12' : 'col-lg-6' ?>">
                <section class="panel shadow-sm h-100">
                    <h3 class="h5 mb-1"><?= $titulo ?></h3>
                    <p class="text-body-secondary"><?= $horario ?></p>

                    <?php if (!$asistencias): ?>
                        <p class="mb-0 text-body-secondary">Sin ingresos registrados.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="align-middle">
                                <thead>
                                    <tr><th scope="col">Fecha</th><th scope="col">Hora de ingreso</th><th scope="col">Cliente</th><th scope="col">Tipo</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($asistencias as $asistencia): ?>
                                        <tr>
                                            <td class="text-nowrap"><?= date('d/m/Y', strtotime($asistencia['FechaHora'])) ?></td>
                                            <td class="text-nowrap"><?= date('g:i:s a', strtotime($asistencia['FechaHora'])) ?></td>
                                            <td><?= htmlspecialchars(trim($asistencia['Cliente'])) ?></td>
                                            <td><?= $asistencia['Tipo'] === 'DIA' ? 'Por día' : 'Mensualidad' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>