<div class="panel shadow-sm">
    <h2 class="h4">Detalle de venta</h2>
    <?php if (!$datos['carrito']): ?>
        <p class="text-body-secondary mb-0">Agrega un producto para empezar.</p>
    <?php else: ?>
        <form method="post" class="formulario-pago">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_ventas']) ?>">
            <label for="cliente-venta" class="form-label">Cliente (opcional)</label>
            <input class="form-control mb-2" id="buscar-cliente-venta" type="search" placeholder="Buscar cliente por nombre"
                   aria-label="Buscar cliente por nombre" aria-controls="cliente-venta">
            <p id="estado-busqueda-cliente" class="form-text" role="status" hidden>No se encontraron clientes con ese nombre.</p>
            <select class="form-select mb-3" name="cliente" id="cliente-venta">
                <option value="0">Sin cliente</option>
                <?php foreach ($datos['clientes'] as $cliente): ?>
                    <option value="<?= (int) $cliente['idCliente'] ?>" <?= $datos['cliente'] === (int) $cliente['idCliente'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars(trim($cliente['Nombre'] . ' ' . $cliente['AP'] . ' ' . $cliente['AM'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="table-responsive">
                <table class="align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datos['lineas'] as $id => $producto): ?>
                            <tr>
                                <td><?= htmlspecialchars($producto['Nombre']) ?></td>
                                <td>
                                    <input class="form-control form-control-sm" type="number" name="cantidad[<?= (int) $id ?>]"
                                           min="1" max="<?= max(1, (int) $producto['StockActual']) ?>" required
                                           aria-label="Cantidad de <?= htmlspecialchars($producto['Nombre']) ?>" value="<?= (int) $datos['carrito'][$id] ?>">
                                </td>
                                <td class="text-nowrap">S/ <?= number_format($producto['Precio'] * $datos['carrito'][$id], 2) ?></td>
                                <td><button class="btn btn-sm btn-outline-secondary" name="quitar" value="<?= (int) $id ?>" formnovalidate>Quitar</button></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between rounded bg-success-subtle fw-bold p-2 my-3">
                <span>Total</span><span>S/ <?= number_format($datos['total'], 2) ?></span>
            </div>

            <label for="metodo-venta" class="form-label">Método de pago</label>
            <select class="form-select mb-3" name="metodo" id="metodo-venta">
                <option value="0">Seleccionar</option>
                <?php foreach ($datos['metodos'] as $metodo): ?>
                    <option data-yape="<?= strcasecmp(trim($metodo['Nombre']), 'Yape') === 0 ? '1' : '0' ?>" value="<?= (int) $metodo['idMetodoPago'] ?>" <?= $datos['metodo'] === (string) $metodo['idMetodoPago'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($metodo['Nombre']) ?>
                    </option>
                <?php endforeach; ?>
            <?php if (Pagos::mixtoDisponible($datos['metodos'])): ?>
                <option value="mixto" <?= $datos['metodo'] === 'mixto' ? 'selected' : '' ?>>Efectivo + Yape</option>
            <?php endif; ?>
            </select>
            <div class="row g-2 mb-3">
                <?php require __DIR__ . '/pagoCampos.php'; ?>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-outline-success" name="accion" value="actualizar">Actualizar cantidades</button>
                <button class="btn btn-success flex-grow-1" name="accion" value="cobrar">Cobrar</button>
            </div>
        </form>
    <?php endif; ?>
</div>
