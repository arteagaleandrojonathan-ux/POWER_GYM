<div class="modal fade" id="editarPrecio" tabindex="-1" aria-labelledby="editarPrecioTitulo" aria-hidden="true">
    <div class="modal-dialog ">
        <form method="post" class="modal-content">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_productos']) ?>">
            <input type="hidden" name="accion" value="precio">
            <div class="modal-header">
                <h2 class="modal-title h5" id="editarPrecioTitulo">Editar precio</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="producto" id="precio-producto">
                <p id="precio-nombre" class="fw-semibold"></p>
                <label class="form-label" for="precio-valor">Precio de venta (S/)</label>
                <input class="form-control" type="number" id="precio-valor" name="precio" min="0" max="99999999.99" step="0.01" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-success">Guardar precio</button>
            </div>
        </form>
    </div>
</div>
