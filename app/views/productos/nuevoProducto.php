<div class="modal fade" id="nuevoProducto" tabindex="-1" aria-labelledby="nuevoProductoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_productos']) ?>">
            <input type="hidden" name="accion" value="nuevo">
            <div class="modal-header">
                <h2 class="modal-title h5" id="nuevoProductoTitulo">Nuevo producto</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-nombre">Nombre</label>
                        <input class="form-control" id="nuevo-nombre" name="nombre" maxlength="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-marca">Marca</label>
                        <input class="form-control" id="nuevo-marca" name="marca" maxlength="50" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-categoria">Categoría</label>
                        <div class="input-group">
                            <select class="form-select selector-catalogo" id="nuevo-categoria" name="categoria" required>
                                <option value="">Seleccionar</option>
                                <?php foreach ($datos['categorias'] ?? ['Bebidas', 'Galletas', 'Barras'] as $categoria): ?>
                                    <option><?= htmlspecialchars($categoria) ?></option>
                                <?php endforeach; ?>
                                <option value="__nueva__" hidden>Nueva categoría</option>
                            </select>
                            <button type="button" class="btn btn-outline-success nuevo-catalogo" aria-label="Agregar categoría">+</button>
                        </div>
                        <input class="form-control mt-2 valor-catalogo" name="categoria_nueva" maxlength="50" placeholder="Nombre de la categoría" aria-label="Nueva categoría" hidden>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-presentacion">Presentación</label>
                        <div class="input-group">
                            <select class="form-select selector-catalogo" id="nuevo-presentacion" name="presentacion" required>
                                <option value="">Seleccionar</option>
                                <?php foreach ($datos['presentaciones'] ?? ['Lata', 'Botella', 'Botella de vidrio', 'Envoltura'] as $presentacion): ?>
                                    <option><?= htmlspecialchars($presentacion) ?></option>
                                <?php endforeach; ?>
                                <option value="__nueva__" hidden>Nueva presentación</option>
                            </select>
                            <button type="button" class="btn btn-outline-success nuevo-catalogo" aria-label="Agregar presentación">+</button>
                        </div>
                        <input class="form-control mt-2 valor-catalogo" name="presentacion_nueva" maxlength="50" placeholder="Nombre de la presentación" aria-label="Nueva presentación" hidden>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-capacidad">Capacidad</label>
                        <div class="input-group">
                            <input class="form-control" id="nuevo-capacidad" name="capacidad" type="number" min="0.001" step="0.001" placeholder="Ej. 500" required>
                            <select class="form-select" name="unidad" aria-label="Unidad de capacidad" required>
                                <option value="ml">ml</option>
                                <option value="g">g (gramos)</option>
                                <option value="mm">mm</option>
                                <option value="L">L</option>
                                <option value="kg">kg</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-precio">Precio de venta</label>
                        <input class="form-control" id="nuevo-precio" name="precio" type="number" min="0" step="0.01" max="99999999.99" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-minimo">Stock mínimo</label>
                        <input class="form-control" id="nuevo-minimo" name="minimo" type="number" min="0" step="1" required>
                        <div class="form-text">Unidades a partir de las cuales debes reponer. Ejemplo: 5.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="nuevo-maximo">Stock máximo</label>
                        <input class="form-control" id="nuevo-maximo" name="maximo" type="number" min="0" step="1" required>
                        <div class="form-text">Máximo de unidades que quieres tener en inventario. Ejemplo: 30.</div>
                    </div>
                </div>
                <p class="text-body-secondary mt-3 mb-0">El producto empieza con 0 unidades. Registra una compra para agregar stock.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-success">Guardar producto</button>
            </div>
        </form>
    </div>
</div>
