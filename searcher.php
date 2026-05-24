<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/style-product.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Search|Dnshop</title>
</head>
<body>
<header>





<div class="container">

<div class="btn-menu" id="btn-menu">&#9776</div>
<div class="logo">
<img src="img/logo.png" alt="">
</div>


<a class="question" href="">¿Como llega tu pedido?</a>
     <form action="searcher.php" class="search-bar">
        <input type="text" name="search"placeholder="Busca tu bolso favorito">
        <button type="submit"><img src="img/lupa.png" alt=""></button>
     </form>

     <a href="login.php"><img src="img/login-img.png" alt=""></a>

</div>





<div class="menu" id="menu">

<div class="back-menu" id="back-menu"></div>

<img src="img/logo.png" alt="">
<ul>

<li><a href="home.php"> Home</a></li>
<li><a href="sections/carteras.php"> Carteras</a></li>
<li><a href="sections/manoslibres.php"> Manos Libres</a></li>
<li><a href="sections/maleta.phps"> Maletas</a></li>
<li><a href="sections/cuero.php"> Cuero</a></li>
<li><a href="sections/viajes.php"> Viajes</a></li>
</ul>

</div>

</header>


<div class="container-products">
<?php

$busqueda = $_GET["search"];

if (!empty($busqueda)) {

    require_once 'db/conexion_db.php';
    $sql = "SELECT * FROM product  WHERE title LIKE '%$busqueda%'";
    $res = mysqli_query($conex, $sql);
    if (mysqli_num_rows($res) > 0) {
        while ($images = mysqli_fetch_assoc($res)){  ?>

<div class="product">
<a href="product.php/<?php echo $images ['id']?>">
<?php echo '<img src="'.$images["image"].'" alt="">' ?>
<div class="letters">
<center>
<?php echo $images ['title']?>
</center>
</div>
<center><span>$<?php echo $images ['precio']?> </span> </center>
<br>
</a>

<a class="btn-comprar-a" href="product.php/<?php echo $images ['id']?>">
<div class="btn-comprar">
    <center>Comprar</center>
</div>
</a>
</div>
  
    <?php }}else{ ?>

<div class="error" ><img src="img/error.png" alt="error-bolso-no-encontrado">
<center><h1 style="font-size:40px">No se encontraron resultados</h1></center>

</div>

<?php } ?>		
 </div> 
 <script src="js/menu.js"></script>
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
					<img src="img/redes-sociales/instagram.png" alt="instagram-dnshop">
					<img src="img/redes-sociales/facebook.png" alt="facebook-dnshop">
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
 

</body>
</html>
<?php
}else{

    header('Location: home.php');
    exit;
}
?>