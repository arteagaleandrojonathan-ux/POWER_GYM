// Muestra el importe diario o el plan, según el tipo de ingreso.
for (const formulario of document.querySelectorAll(".formulario-ingreso")) {
    const tipo = formulario.querySelector(".tipo-ingreso");
    if (!tipo) continue;
    const diario = formulario.querySelector(".campo-dia");
    const plan = formulario.querySelector(".campo-plan");
    const pago = formulario.querySelector(".campo-pago");
    const metodo = pago.querySelector("select");

    function mostrarCampos() {
        const porDia = tipo.value === "DIA";
        const vigente = formulario.dataset.vigente === "1";
        diario.hidden = !porDia;
        plan.hidden = porDia || vigente;
        pago.hidden = !porDia && vigente;
        diario.querySelector("input").required = porDia;
        plan.querySelector("select").required = !plan.hidden;
        metodo.required = porDia;
    }

    tipo.addEventListener("change", mostrarCampos);
    mostrarCampos();
}
