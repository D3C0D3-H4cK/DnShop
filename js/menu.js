document.getElementById("btn-menu").addEventListener('click', mostrar);
document.getElementById("back-menu").addEventListener('click', ocultar);

menu = document.getElementById("menu")
background_menu = document.getElementById("back-menu")

function mostrar(){
menu.style.transition = "all 0.5s";
menu.style.left = "250px";
background_menu.style.transition = "all 1s";
background_menu.style.display = "block";

}

function ocultar(){
    menu.style.transition = "all 0.3s";
    menu.style.left = "-250px";
    background_menu.style.display = "none";
    
    }