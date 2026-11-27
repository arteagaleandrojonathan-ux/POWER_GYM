<section aria-labelledby="titulo-reportes">
    <h1 id="titulo-reportes" class="mb-3">Resultado <?= $datos['anual'] ? 'por año' : 'por mes' ?></h1>

<form method="get" class="d-flex flex-wrap align-items-end gap-2 mb-3">
        <input type="hidden" name="opcion" value="reportes">
        <input type="hidden" name="periodo" value="<?= $datos['anual'] ? 'anio' : 'mes' ?>">
        <label>Año
            <input class="form-control" type="number" name="anio" min="1000" max="9998" value="<?= $datos['anio'] ?>" required>
        </label>
        <?php if (!$datos['anual']): ?>
            <label>Mes
                <select class="form-select" name="mes">
                    <?php foreach (['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $i => $mes): ?>
                        <option value="<?= $i + 1 ?>" <?= $datos['mes'] === $i + 1 ? 'selected' : '' ?>><?= $mes ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>
        <button class="btn btn-success">Consultar</button>
    </form>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
    <?php else: ?>
        <div class="panel shadow-sm">
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <div class="bg-body-tertiary rounded p-3 h-100">
                        <p class="mb-1">Total cobrado</p>
                        <p class="h4 mb-0">S/ <?= number_format($datos['totalCobrado'], 2) ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-body-tertiary rounded p-3 h-100">
                        <p class="mb-1">Inversión en productos</p>
                        <p class="h4 mb-0">S/ <?= number_format($datos['inversionProductos'], 2) ?></p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="<?= $datos['saldo'] < 0 ? 'bg-danger-subtle' : 'bg-success-subtle' ?> rounded p-3 h-100">
                        <p class="mb-1">Saldo después de compras</p>
                        <p class="h4 mb-0"><?= $datos['saldo'] < 0 ? '−' : '' ?>S/ <?= number_format(abs($datos['saldo']), 2) ?></p>
                    </div>
                </div>
            </div>
            <table>
                <thead><tr><th scope="col">Concepto</th><th scope="col" class="text-end">Importe</th></tr></thead>
                <tbody>
                    <?php foreach (['Productos', 'Mensualidades', 'Ingresos por día'] as $concepto): ?>
                        <tr>
                            <td><?= $concepto ?></td>
                            <td class="text-end">S/ <?= number_format($datos['ingresos'][$concepto] ?? 0, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="form-text mb-0 mt-3">El saldo resta las compras de productos a los cobros confirmados del mismo período.</p>
        </div>
    <?php endif; ?>
</section>
