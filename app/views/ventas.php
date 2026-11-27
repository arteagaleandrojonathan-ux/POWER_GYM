<section aria-labelledby="titulo-ventas">
    <h1 id="titulo-ventas">Ventas | Ganancia</h1>
    <div class="paquete1 d-flex gap-2 my-3">
        <a class="btn <?= $datos['historial'] ? 'btn-outline-success' : 'btn-success' ?>" href="?opcion=ventas">Nueva venta</a>
        <a class="btn <?= $datos['historial'] ? 'btn-success' : 'btn-outline-success' ?>" href="?opcion=ventas&amp;historial=1">Historial</a>
    </div>

    <?php if ($datos['error']): ?>
        <p class="alert alert-warning"><?= htmlspecialchars($datos['error']) ?></p>
    <?php endif; ?>

    <?php if ($datos['historial']): ?>
        <?php require __DIR__ . '/ventasHistorial.php'; ?>
    <?php else: ?>
        <div class="contenedor_ventas row g-3">
            <div class="abajo_ventas col-lg-6">
                <div class="panel shadow-sm">
                    <h2 class="h4">Productos</h2>
                    <form method="get" class="d-flex gap-2 mb-3">
                        <input type="hidden" name="opcion" value="ventas">
                        <input class="form-control bg-body-tertiary" type="search" name="buscar"
                               placeholder="Buscar producto" aria-label="Buscar producto" value="<?= htmlspecialchars($datos['buscar']) ?>">
                        <button class="btn btn-outline-success">Buscar</button>
                    </form>

                    <div class="tabla_ventas table-responsive">
                        <table class="align-middle">
                            <thead><tr><th>Producto</th><th>Precio unitario</th><th class="text-end">Acciones</th></tr></thead>
                            <tbody>
                                <?php foreach ($datos['productos'] as $producto): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($producto['Nombre']) ?></td>
                                        <td>S/ <?= number_format($producto['Precio'], 2) ?></td>
                                        <td class="text-end">
                                            <form method="post">
                                                <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token_ventas']) ?>">
                                                <input type="hidden" name="producto" value="<?= (int) $producto['idProducto'] ?>">
                                                <button class="btn btn-sm btn-outline-success" name="accion" value="agregar"
                                                        <?= $producto['StockActual'] <= ($datos['carrito'][$producto['idProducto']] ?? 0) ? 'disabled' : '' ?>>
                                                    <?= $producto['StockActual'] ? 'Agregar' : 'Agotado' ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$datos['productos']): ?>
                                    <tr><td colspan="3">No hay productos para mostrar.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="detalle_venta col-lg-6">
                <?php require __DIR__ . '/ventasDetalle.php'; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
