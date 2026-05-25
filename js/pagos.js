document.getElementById("cerrar").addEventListener('click', esconder);
document.getElementById("comprar-product").addEventListener('click', mostrar);


ventana = document.getElementById("window-comprar")
var x = window.scrollX;
var y = window.scrollY;


function esconder() {

    ventana.style.display = "none";
    window.onscroll = null;
}

function mostrar() {

    ventana.style.display = "block";
    body.style.overflow = "hidden";
}