<div class="modal fade" id="agregarCompra" tabindex="-1" aria-labelledby="agregarCompraTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="post" class="modal-content">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_productos']) ?>">
            <input type="hidden" name="accion" value="compra">
            <div class="modal-header">
                <h2 class="modal-title h5" id="agregarCompraTitulo">Agregar compra</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <label class="form-label" for="compra-metodo">Método de pago</label>
                <select class="form-select mb-3" name="metodo" id="compra-metodo" required>
                    <option value="">Seleccionar</option>
                    <?php foreach ($datos['metodos'] as $metodo): ?>
                        <option value="<?= (int) $metodo['idMetodoPago'] ?>"><?= htmlspecialchars($metodo['Nombre']) ?></option>
                    <?php endforeach; ?>
                </select>

                <div id="lineas-compra"></div>
                <template id="fila-compra">
                    <div class="row g-2 align-items-end border rounded p-2 mb-2">
                        <label class="col-md-7">Producto
                            <select class="form-select" name="producto[]" required>
                                <option value="">Seleccionar</option>
                                <?php foreach ($datos['catalogo'] as $producto): ?>
                                    <option value="<?= (int) $producto['idProducto'] ?>"><?= htmlspecialchars($producto['Nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="col-md-5">Compra por
                            <select class="form-select" name="tipo[]">
                                <option value="unidad">Unidad</option>
                                <option value="paquete">Paquete</option>
                            </select>
                        </label>
                        <label class="col-md-4"><span class="etiqueta-cantidad">Cantidad</span>
                            <input class="form-control" type="number" name="cantidad[]" min="1" max="2147483647" step="1" value="1" required>
                        </label>
                        <label class="col-md-4 campo-paquete" hidden>Unidades por paquete
                            <input class="form-control" type="number" name="unidades[]" min="1" max="2147483647" step="1" value="1">
                        </label>
                        <label class="col-md-4"><span class="etiqueta-costo">Costo unitario</span>
                            <input class="form-control" type="number" name="costo[]" min="0" max="99999999.99" step="0.01" required>
                        </label>
                        <div class="col-12 d-flex justify-content-between align-items-center gap-2">
                            <small class="text-body-secondary resumen-paquete"></small>
                            <button type="button" class="btn btn-sm btn-outline-secondary quitar-fila">Quitar</button>
                        </div>
                    </div>
                </template>
                <button type="button" class="btn btn-outline-success btn-sm" id="agregar-fila">+ Agregar producto</button>
                <div class="d-flex justify-content-between bg-success-subtle rounded p-2 my-3 fw-bold">
                    <span>Total gastado</span><output id="total-compra">S/ 0.00</output>
                </div>
                <p class="text-body-secondary mb-0">El stock se actualiza al registrar la compra.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button class="btn btn-success">Registrar compra</button>
            </div>
        </form>
    </div>
</div>
