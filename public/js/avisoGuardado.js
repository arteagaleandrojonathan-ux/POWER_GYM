// Bootstrap anima y oculta el aviso cuando termina el tiempo.
const aviso = document.querySelector("#aviso-guardado");
if (window.bootstrap) {
    bootstrap.Toast.getOrCreateInstance(aviso, { delay: 4500 }).show();
} else {
    aviso.classList.add("show");
}
