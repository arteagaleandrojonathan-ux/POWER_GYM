<section aria-labelledby="titulo-productos">
    <div class="InicioCliente d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 id="titulo-productos" class="mb-0">Productos | Inventario</h1>
        <?php if (!$datos['verCompras']): ?>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#nuevoProducto">+ Nuevo producto</button>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#agregarCompra"
                    <?= !$datos['catalogo'] || !$datos['metodos'] ? 'disabled' : '' ?>>+ Agregar compra</button>
        </div>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn <?= $datos['verCompras'] ? 'btn-outline-success' : 'btn-success' ?>" href="?opcion=productos">Inventario</a>
        <a class="btn <?= $datos['verCompras'] ? 'btn-success' : 'btn-outline-success' ?>" href="?opcion=productos&amp;seccion=compras">Historial de compras</a>
    </div>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
    <?php endif; ?>

    <?php if ($datos['verCompras']): ?>
        <?php require __DIR__ . '/productos/historialCompras.php'; ?>
    <?php else: ?>
    <div class="panel shadow-sm">
        <form method="get" class="d-flex flex-wrap align-items-center gap-3 mb-3" role="search">
            <input type="hidden" name="opcion" value="productos">
            <input class="form-control flex-fill w-auto" type="search" name="buscar" placeholder="Buscar producto"
                   aria-label="Buscar producto" value="<?= htmlspecialchars($datos['buscar']) ?>">
            <label class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="stock_bajo" value="1" <?= $datos['stockBajo'] ? 'checked' : '' ?>>
                <span class="form-check-label">Stock bajo</span>
            </label>
            <button class="btn btn-outline-success">Buscar</button>
        </form>

        <div class="table-responsive">
            <table class="align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio de venta</th>
                        <th>Stock actual</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($datos['productos'] as $producto): ?>
                        <tr>
                            <td class="fw-semibold"><?= htmlspecialchars($producto['Nombre']) ?></td>
                            <td class="text-nowrap">S/ <?= number_format($producto['Precio'], 2) ?></td>
                            <td>
                                <?= (int) $producto['StockActual'] ?> unidades
                                <?php if ((int) $producto['StockActual'] === 0): ?>
                                    <span class="badge text-bg-secondary">Agotado</span>
                                <?php elseif ($producto['StockActual'] <= $producto['StockMin']): ?>
                                    <span class="badge text-bg-warning">Stock bajo</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#editarPrecio"
                                        data-producto="<?= (int) $producto['idProducto'] ?>"
                                        data-nombre="<?= htmlspecialchars($producto['Nombre']) ?>"
                                        data-precio="<?= htmlspecialchars($producto['Precio']) ?>">Editar precio</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$datos['productos']): ?>
                        <tr>
                            <td colspan="4" class="text-body-secondary">
                                No hay productos para mostrar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php require __DIR__ . '/productos/nuevoProducto.php'; ?>
    <?php require __DIR__ . '/productos/editarPrecio.php'; ?>
    <?php require __DIR__ . '/productos/agregarCompra.php'; ?>
    <?php endif; ?>
</section>
