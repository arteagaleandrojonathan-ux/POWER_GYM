<?php
$formulario = $datos['formulario'];
$accion = $datos['id'] ? 'editar' : 'nuevo';
?>
<div class="panel shadow-sm">
    <h2 class="h4"><?= $datos['id'] ? 'Editar' : 'Registrar' ?> <?= $promociones ? 'promoción' : 'plan' ?></h2>
    <form method="post" action="<?= $url ?>&amp;accion=<?= $accion ?>&amp;id=<?= (int) $datos['id'] ?>" class="row g-3">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_planes']) ?>">
        <label class="col-md-6">Nombre
            <input class="form-control" name="Nombre" maxlength="50" required value="<?= htmlspecialchars($formulario['Nombre'] ?? '') ?>">
        </label>
        <label class="col-md-3">Duración en días
            <input class="form-control" type="number" name="DuracionDias" min="1" max="2147483647" required value="<?= htmlspecialchars($formulario['DuracionDias'] ?? '') ?>">
        </label>
        <label class="col-md-3">Precio (S/)
            <input class="form-control" type="number" name="Precio" min="0" max="99999999.99" step="0.01" required value="<?= htmlspecialchars($formulario['Precio'] ?? '') ?>">
        </label>
        <label class="col-md-4">Estado
            <select class="form-select" name="Estado">
                <option value="ACTIVO">Activo</option>
                <option value="INACTIVO" <?= ($formulario['Estado'] ?? '') === 'INACTIVO' ? 'selected' : '' ?>>Inactivo</option>
            </select>
        </label>
        <?php if ($promociones): ?>
            <label class="col-md-4">Plan
                <select class="form-select" name="idPlan" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($datos['planes'] as $plan): ?>
                        <option value="<?= (int) $plan['idPlan'] ?>" <?= (int) ($formulario['idPlan'] ?? 0) === (int) $plan['idPlan'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($plan['Nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="col-md-4">Fecha de inicio
                <input class="form-control" type="date" name="FechaInicio" required value="<?= htmlspecialchars($formulario['FechaInicio'] ?? '') ?>">
            </label>
            <label class="col-md-4">Fecha de fin (opcional)
                <input class="form-control" type="date" name="FechaFin" value="<?= htmlspecialchars($formulario['FechaFin'] ?? '') ?>">
            </label>
        <?php endif; ?>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-success">Guardar</button>
            <a class="btn btn-outline-secondary" href="<?= $url ?>">Cancelar</a>
        </div>
    </form>
</div>
