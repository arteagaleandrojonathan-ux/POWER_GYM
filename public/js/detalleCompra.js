// Abre el detalle que PHP cargó para la compra seleccionada.
const detalleCompra = document.querySelector("#detalle-compra-modal");
detalleCompra.addEventListener("hidden.bs.modal", () => {
    const url = new URL(location.href);
    url.searchParams.delete("compra");
    history.replaceState(null, "", url);
});
bootstrap.Modal.getOrCreateInstance(detalleCompra).show();