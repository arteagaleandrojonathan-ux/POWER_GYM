// Muestra la parte de Yape y el código del comprobante solo cuando corresponden.
for (const formulario of document.querySelectorAll(".formulario-pago, .formulario-ingreso")) {
    const metodo = formulario.querySelector('[name="metodo"]');
    if (!metodo) continue;

    const tipo = formulario.querySelector(".tipo-ingreso");
    const mixto = metodo.querySelector('[value="mixto"]');
    const campoMonto = formulario.querySelector(".campo-monto-yape");
    const campoCodigo = formulario.querySelector(".campo-yape");

    function mostrarPago() {
        if (mixto && tipo) {
            mixto.hidden = tipo.value !== "MENSUAL";
            mixto.disabled = mixto.hidden;
            if (mixto.disabled && metodo.value === "mixto") metodo.value = "";
        }
        const combinado = metodo.value === "mixto";
        const usaYape = combinado || metodo.selectedOptions[0]?.dataset.yape === "1";
        campoMonto.hidden = !combinado;
        campoCodigo.hidden = !usaYape;
        campoMonto.querySelector("input").disabled = !combinado;
        campoCodigo.querySelector("input").disabled = !usaYape;
    }

    metodo.addEventListener("change", mostrarPago);
    tipo?.addEventListener("change", mostrarPago);
    mostrarPago();
}
