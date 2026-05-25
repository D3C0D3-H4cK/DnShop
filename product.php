
<?php

$id = $_GET["id"];

if (!empty($id)) {

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/cart.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Product|Dnshop</title>
</head>
<header>





    <div class="container">

    <div class="btn-menu" id="btn-menu">&#9776</div>
    <div class="logo">
    <img src="../img/logo.png" alt="">
</div>


    <a class="question" href="">¿Como llega tu pedido?</a>
         <form action="../searcher.php" class="search-bar">
            <input type="text" name="search" placeholder="Busca tu bolso favorito">
            <button type="submit"><img src="../img/lupa.png" alt=""></button>
         </form>

    <a href="../cart.php" class="cart-icon-header">🛒 <span class="cart-badge" id="cart-badge">0</span></a>

    </div>





<div class="menu" id="menu">

<div class="back-menu" id="back-menu"></div>

<img src="../img/logo.png" alt="">
<ul>

<li><a href="home.php"> Home</a></li>
    <li><a href="../sections/carteras.php"> Carteras</a></li>
    <li><a href="../sections/manoslibres.php"> Manos Libres</a></li>
    <li><a href="../sections/maletas.php"> Maletas</a></li>
    <li><a href="../sections/cuero.php"> Cuero</a></li>
    <li><a href="../sections/viajes.php"> Viajes</a></li>
</ul>

</div>

</header>
<body>
<?php
require_once 'db/conexion_db.php';
if(isset($_GET['id']));
$id = $_GET["id"];
$sql = "SELECT * FROM `product`  WHERE `product`.`id` =$id";
$res = mysqli_query($conex, $sql);
$images = mysqli_fetch_assoc($res);


?>

<div class="window-comprar" id="window-comprar">
    <div class="cerrar" id="cerrar">X</div>
    <center>
    <br><h1>¿Como comprar?</h1>
    <br><p>Para comprar en ©Dnshop por favor sigue el siguiente link para comunicarte con nosotros y poder enviarte tu pedido</p>
    <br><p>Una ves clickes en comprar te mandara a un mensaje como este:</p>
    <img src="../img/img-whatsapp.png" alt="">
    <p>Despues de enviar el mensaje uno de nuestros asesores se comunicara contigo</p>
    <a href="https://<?php echo$images['url']?>" style="text-decoration: none; color: black;"> <div class="btn-comprar-modal">Comprar <img src="../img/redes-sociales/whatsapp.png" alt=""></div></a>
    <center>
</div>
<div class="window-nequi"></div>
<div class="window-daviplata"></div>
<div class="window-paypal"></div>




<div class="container-product">

<div class="image-product">
<?php if(isset($images['image'])){
    echo '<img src="../'.$images["image"].'" alt="">'; }else{
        header('Location: /dnshop/home.php');
    exit;
    }?>
</div>

<div class="product-caracter">
  <p class="descripcion-product"><?php echo $images ['text']?></p>
    <div class="btn-comprar-product" id="comprar-product"><h2><center>Comprar</center> </h2></div>
  <button class="btn-agregar-carrito" style="margin-top:12px;" 
    onclick="agregarAlCarrito('<?php echo $id; ?>', '<?php echo addslashes($images['title']); ?>', <?php echo $images['precio']; ?>, '../<?php echo $images['image']; ?>')">
    🛒 Agregar al carrito
  </button>
  <br> <p>Medios de pago:</p>
    <div class="container-medios-pago">
    <div class="nequi" id="nequi"><img src="../img/medios-de-pago/nequi.png" alt="">Nequi </div>
    <div class="daviplata" id="daviplata"><img src="../img/medios-de-pago/daviplata.png" alt="">Daviplata</div>
    <div class="paypal" id="paypal"><img src="../img/medios-de-pago/paypal.png" alt="">Paypal</div>
</div>

</div>

</div>


<script>
function agregarAlCarrito(id, titulo, precio, imagen) {
    fetch('../cart-add.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${id}&titulo=${encodeURIComponent(titulo)}&precio=${precio}&imagen=${encodeURIComponent(imagen)}&cantidad=1`
    })
    .then(r => r.json())
    .then(data => {
        if (data.redirect) { window.location.href = '../' + data.redirect; return; }
        const badge = document.getElementById('cart-badge');
        if (badge && !data.error) badge.textContent = data.total_items;
        mostrarToast(data.error ? data.mensaje : '¡Agregado al carrito! 🛒');
    });
}
function mostrarToast(msg) {
    let t = document.getElementById('toast-carrito');
    if (!t) {
        t = document.createElement('div');
        t.id = 'toast-carrito';
        t.className = 'toast-carrito';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.classList.add('visible');
    setTimeout(() => t.classList.remove('visible'), 2800);
}
fetch('../cart-count.php').then(r=>r.json()).then(d=>{
    const b = document.getElementById('cart-badge');
    if(b) b.textContent = d.total_items || 0;
});
</script>
<script src="../js/pagos.js"></script>
<script src="../js/menu.js"></script>

</body>

<footer>
		<div class="footer2">

			<div class="sections">

				<h1>Secciones</h1>

                <a class="secciones-footer" href="sections/carteras.php">Carteras</a>
				<a class="secciones-footer" href="sections/maletas.php">Maletas</a>
				<a class="secciones-footer" href="sections/manoslibres.php">Manos libres</a>
				<a class="secciones-footer" href="sections/viajes.php">Viajes</a>
				<p class="derechos2">Derechos reservados ©Dnshop</p>
			</div>

			<div class="nosotros">
				<h1>Quienes somos</h1>
				<p>Dnshop es una tienda de bolsos nacional, encargada de satisfacer las necesidades de sus clientes
                    dando la mejor experiencia en todas sus compras, brindando productos de calidad y durabilidad, Dnshop es una empresa que se creo 
                    gracias a las pocas alternativas de tiendas especializadas en bolsos que hay en Colombia
				</p>
			</div>

			<div class="logo-footer">
				<div class="contacts">
					<img src="../img/redes-sociales/instagram.png" alt="instagram-dnshop">
					<img src="../img/redes-sociales/facebook.png" alt="facebook-dnshop">
				</div>
				<img src="img/logo.png" alt="">
			</div>
			<div class="mas-footer" style="position: absolute;
    bottom: 0;">
				<center>
					<p class="derechos">Derechos reservados ©Findesemana</p>
				</center>

			</div>

		</div>


	</footer>




</html>


<?php

}else{

    header('Location: /dnshop/home.php');
    exit;
}
?>