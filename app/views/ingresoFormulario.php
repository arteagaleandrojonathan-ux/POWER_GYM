<?php
$tipoIngreso = $_POST['tipoIngreso'] ?? ($vigente ? 'MENSUAL' : 'DIA');
?>
<div class="col-12">
    <div class="row g-2 formulario-ingreso" data-vigente="<?= $vigente ? '1' : '0' ?>">
        <?php if ($vigente): ?>
            <input type="hidden" name="tipoIngreso" value="MENSUAL">
            <p class="mb-0 text-body-secondary">Ingreso incluido en la mensualidad.</p>
        <?php else: ?>
        <label class="col-md-6">Tipo de ingreso
            <select name="tipoIngreso" class="form-select tipo-ingreso" required>
                <option value="DIA" <?= $tipoIngreso === 'DIA' ? 'selected' : '' ?>>Por día</option>
                <option value="MENSUAL" <?= $tipoIngreso === 'MENSUAL' ? 'selected' : '' ?>>Mensualidad</option>
            </select>
        </label>
        <label class="col-md-6 campo-dia">Importe por día (S/)
            <input name="precioDia" class="form-control" type="number" min="0.01" max="99999999.99" step="0.01"
                   value="<?= htmlspecialchars((string) filter_var($_POST['precioDia'] ?? '', FILTER_UNSAFE_RAW, FILTER_REQUIRE_SCALAR)) ?>">
        </label>
        <label class="col-md-6 campo-plan">Plan o promoción
            <select name="plan" class="form-select">
                <option value="">Seleccionar</option>
                <?php foreach ($datos['planes'] as $plan): ?>
                    <option value="<?= (int) $plan['idPlan'] ?>" <?= ($_POST['plan'] ?? '') === (string) $plan['idPlan'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($plan['Nombre']) ?> · S/ <?= number_format($plan['Precio'], 2) ?>
                    </option>
                <?php endforeach; ?>
                <?php foreach ($datos['promociones'] ?? [] as $promocion): ?>
                    <?php $valor = 'promo:' . (int) $promocion['idPromocion']; ?>
                    <option value="<?= $valor ?>" <?= ($_POST['plan'] ?? '') === $valor ? 'selected' : '' ?>>
                        <?= htmlspecialchars($promocion['Nombre']) ?> · <?= (int) $promocion['DuracionDias'] ?> días · S/ <?= number_format($promocion['PrecioPromo'], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="col-md-6 campo-pago">Método de pago
            <select name="metodo" class="form-select">
                <option value="">Seleccionar</option>
                <?php foreach ($datos['metodos'] as $metodo): ?>
                    <option data-yape="<?= strcasecmp(trim($metodo['Nombre']), 'Yape') === 0 ? '1' : '0' ?>" value="<?= (int) $metodo['idMetodoPago'] ?>" <?= ($_POST['metodo'] ?? '') === (string) $metodo['idMetodoPago'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($metodo['Nombre']) ?>
                    </option>
                <?php endforeach; ?>
                <?php if (Pagos::mixtoDisponible($datos['metodos'])): ?>
                    <option value="mixto" <?= ($_POST['metodo'] ?? '') === 'mixto' ? 'selected' : '' ?>>Efectivo + Yape</option>
                <?php endif; ?>
            </select>
        </label>
        <?php require __DIR__ . '/pagoCampos.php'; ?>
        <?php endif; ?>
    </div>
</div>
