<form method="get" class="d-flex flex-wrap gap-2 align-items-end mb-3">
    <input type="hidden" name="opcion" value="ventas">
    <input type="hidden" name="historial" value="1">
    <label>Año
        <input class="form-control" type="number" name="anio" min="1000" max="9998" value="<?= $datos['anio'] ?>" required>
    </label>
    <label>Mes
        <select class="form-select" name="mes">
            <option value="0">Todos</option>
            <?php foreach (['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $mes): ?>
                <option value="<?= $i + 1 ?>" <?= $datos['mes'] === $i + 1 ? 'selected' : '' ?>><?= $mes ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Día
        <select class="form-select" name="dia">
            <option value="0">Todos</option>
            <?php for ($dia = 1; $dia <= 31; $dia++): ?>
                <option value="<?= $dia ?>" <?= $datos['dia'] === $dia ? 'selected' : '' ?>><?= $dia ?></option>
            <?php endfor; ?>
        </select>
    </label>
    <label>Turno
        <select class="form-select" name="turno">
            <?php foreach (['todos' => 'Todos', 'mañana' => 'Mañana (7:30 am a 12:30 pm)', 'tarde' => 'Tarde (3:30 pm a 10:30 pm)', 'fuera' => 'Fuera de horario'] as $valor => $nombre): ?>
                <option value="<?= $valor ?>" <?= $datos['turno'] === $valor ? 'selected' : '' ?>><?= $nombre ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="btn btn-success">Filtrar</button>
</form>
