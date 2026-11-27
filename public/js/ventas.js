// Filtra el selector por nombre y conserva el cliente que ya elegiste.
const buscarCliente = document.querySelector("#buscar-cliente-venta");
const clientesVenta = document.querySelector("#cliente-venta");

if (buscarCliente && clientesVenta) {
    const opciones = Array.from(clientesVenta.options);
    const normalizar = texto => texto.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");

    buscarCliente.addEventListener("input", () => {
        const nombre = normalizar(buscarCliente.value.trim());
        const seleccionado = clientesVenta.value;
        clientesVenta.replaceChildren(...opciones.filter(opcion =>
            opcion.value === "0" || opcion.value === seleccionado || normalizar(opcion.textContent).includes(nombre)
        ));
        clientesVenta.value = seleccionado;
        const coincidencias = Array.from(clientesVenta.options).some(opcion =>
            opcion.value !== "0" && normalizar(opcion.textContent).includes(nombre)
        );
        document.querySelector("#estado-busqueda-cliente").hidden = coincidencias || nombre === "";
    });
}
