<div class="panel shadow-sm">
    <h2 class="h4 mb-3"><?= $datos['idCliente'] ? 'Editar cliente' : 'Nuevo cliente' ?></h2>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
    <?php endif; ?>

    <form method="post" action="?opcion=clientes" class="row g-3">

        <input type="hidden" name="cliente" value="<?= $datos['idCliente'] ?>">
        
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_clientes']) ?>">

        <?php foreach (['Nombre' => 'Nombre', 'AP' => 'Apellido paterno', 'AM' => 'Apellido materno', 'Telefono' => 'Teléfono'] as $campo => $etiqueta): ?>
            <div class="col-md-6">
                <label for="<?= $campo ?>" class="form-label"><?= $etiqueta ?></label>
                <input class="form-control" id="<?= $campo ?>" name="<?= $campo ?>"
                       type="<?= $campo === 'Telefono' ? 'tel' : 'text' ?>"
                       maxlength="<?= $campo === 'Telefono' ? 10 : 50 ?>"
                       value="<?= htmlspecialchars($datos['formulario'][$campo] ?? '') ?>"
                       <?= $campo === 'Nombre' ? 'required' : '' ?>>
            </div>
        <?php endforeach; ?>

        <?php if (!$datos['idCliente']): ?>
            <?php $vigente = false; require __DIR__ . '/ingresoFormulario.php'; ?>
        <?php endif; ?>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-success">Guardar</button>
            <a class="btn btn-outline-secondary" href="?opcion=clientes">Cancelar</a>
        </div>
    </form>
</div>
