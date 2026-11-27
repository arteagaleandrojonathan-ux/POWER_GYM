<section class="panel shadow-sm">
    <h1 class="h3">Anular venta #<?= (int) $datos['idAnular'] ?></h1>
    <p>Las unidades volverán al stock y los pagos quedarán anulados. Confirma la devolución del dinero antes de continuar.</p>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning" role="alert"><?= htmlspecialchars($datos['error']) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_ventas']) ?>">
        <label class="form-label" for="motivo-anulacion">Motivo de la anulación</label>
        <textarea class="form-control mb-3" id="motivo-anulacion" name="motivo" maxlength="200" required><?= htmlspecialchars($datos['motivoAnulacion']) ?></textarea>
        <button class="btn btn-danger" name="accion" value="anular">Confirmar anulación</button>
        <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($datos['volverHistorial']) ?>">Cancelar</a>
    </form>
</section>
