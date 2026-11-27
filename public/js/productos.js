// Carga los datos del producto seleccionado en el modal de precio.
document.querySelector("#editarPrecio").addEventListener("show.bs.modal", evento => {
    const boton = evento.relatedTarget;
    document.querySelector("#precio-producto").value = boton.dataset.producto;
    document.querySelector("#precio-nombre").textContent = boton.dataset.nombre;
    document.querySelector("#precio-valor").value = boton.dataset.precio;
});

// Agrega filas y muestra el total. PHP vuelve a calcularlo al guardar.
const lineas = document.querySelector("#lineas-compra");
const fila = document.querySelector("#fila-compra");

function agregarFila() {
    lineas.append(fila.content.cloneNode(true));
}

function totalCompra() {
    let total = 0;
    for (const fila of lineas.children) {
        const cantidad = Number(fila.querySelector('[name="cantidad[]"]').value);
        const costo = Number(fila.querySelector('[name="costo[]"]').value);
        const porPaquete = fila.querySelector('[name="tipo[]"]').value === "paquete";
        const campo = fila.querySelector(".campo-paquete");
        const unidades = campo.querySelector("input");
        campo.hidden = !porPaquete;
        unidades.required = porPaquete;
        fila.querySelector(".etiqueta-cantidad").textContent = porPaquete ? "Paquetes" : "Cantidad";
        fila.querySelector(".etiqueta-costo").textContent = porPaquete ? "Costo por paquete" : "Costo unitario";

        // El costo por unidad es informativo. El total usa el precio del paquete.
        const porPaqueteUnidades = Number(unidades.value);
        const resumen = fila.querySelector(".resumen-paquete");
        resumen.textContent = porPaquete && porPaqueteUnidades > 0
            ? (cantidad * porPaqueteUnidades) + " unidades · S/ " + (costo / porPaqueteUnidades).toFixed(4) + " por unidad"
            : "";
        total += cantidad * Math.round(costo * 100);
    }
    document.querySelector("#total-compra").textContent = "S/ " + (total / 100).toFixed(2);
}

document.querySelector("#agregar-fila").addEventListener("click", agregarFila);
lineas.addEventListener("input", totalCompra);
lineas.addEventListener("click", evento => {
    if (evento.target.classList.contains("quitar-fila") && lineas.children.length > 1) {
        evento.target.closest(".row").remove();
        totalCompra();
    }
});
agregarFila();

// El signo + abre un campo para escribir una opción nueva.
for (const boton of document.querySelectorAll(".nuevo-catalogo")) {
    const selector = boton.parentElement.querySelector("select");
    const campo = boton.parentElement.nextElementSibling;

    boton.addEventListener("click", () => {
        selector.value = "__nueva__";
        selector.dispatchEvent(new Event("change"));
        campo.focus();
    });
    selector.addEventListener("change", () => {
        campo.hidden = selector.value !== "__nueva__";
        campo.required = !campo.hidden;
    });
}
