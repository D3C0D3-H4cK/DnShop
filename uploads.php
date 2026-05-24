
<?php 

session_start();
$conexion=mysqli_connect('127.0.0.1:3307','root','','php_login_database');

require 'db/database.php';


if (isset($_SESSION['user_id'])) {
  $records = $conn->prepare('SELECT id, email, password FROM users WHERE id = :id');

  $records->bindParam(':id', $_SESSION['user_id']);
  $records->execute();
  $results = $records->fetch(PDO::FETCH_ASSOC);

  $user = null;

  if (count($results) > 0) {
    $user = $results;
  }
}
?>
<?php if(!empty($user)): ?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/upload.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Upload|Dnshop</title>
</head>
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

    <a href="uploads.php"><img src="img/upload.png" alt=""></a>

    </div>





<div class="menu" id="menu">

<div class="back-menu" id="back-menu"></div>

<img src="img/logo.png" alt="">
<ul>
    <li><a href="home.php"> Home</a></li>
    <li><a href="sections/carteras.php"> Carteras</a></li>
    <li><a href="sections/manoslibres.php"> Manos Libres</a></li>
    <li><a href="sections/maletas.php"> Maletas</a></li>
    <li><a href="sections/cuero.php"> Cuero</a></li>
    <li><a href="sections/viajes.php"> Viajes</a></li>
</ul>

</div>

</header>
<body>
    <br>
    <center><h1>Subir un producto</h1></center>
    
<form action="upload-post.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="titulo" id="">
    <input type="text" name="text"placeholder="caracteristicas del articulo" id="">
    <input type="file" name="image" id="">
    <input type="text" name="url" placeholder="url de whatsapp"id="">
    <select name="secciones" id="">
    <option value="0">Seleccione una opcion</option>
        <option value="carteras">Carteras</option>
        <option value="cuero">Cuero</option>
        <option value="maletas">Maletas</option>
        <option value="manoslibres">Manoslibres</option>
        <option value="viajes">Viajes</option>
    </select>
    <input type="text" placeholder="precio" name="precio">
    <input type="submit" value="submit">
</form>

<script src="js/menu.js"></script>
</body>

<footer>
		<div class="footer2">

			<div class="sections">

				<h1>Secciones</h1>


				<a class="secciones-footer" href="#">Ultimas noticias</a>
				<a class="secciones-footer" href="#">Bogotá</a>
				<a class="secciones-footer" href="#">Internacional</a>
				<a class="secciones-footer" href="#">Ambiente</a>
				<a class="secciones-footer" href="#">Tecnologia</a>
				<p class="derechos2">Derechos reservados ©Findesemana</p>
			</div>

			<div class="nosotros">
				<h1>Quienes somos</h1>
				<p>Fin de semana es una revista independiente dedicado a brindar noticias de calidad
					y con veracidad, sin manipulacion del estado. Nuestra mision es indagar, analizar e informar a
					la gente sobre las situaciones sociales que suceden en el país, de manera independiente, respetuosa
					y limpia <a href="somos.html">mas...</a>
				</p>
			</div>

			<div class="logo-footer">
				<div class="contacts">
					<img src="img/redes-sociales/instagram.png" alt="">
					<img src="img/redes-sociales/facebook.png" alt="">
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



<?php else: ?>


    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/upload.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Home|Dnshop</title>
</head>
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
    <li><a href="sections/maletas.php"> Maletas</a></li>
    <li><a href="sections/cuero.php"> Cuero</a></li>
    <li><a href="sections/viajes.php"> Viajes</a></li>
</ul>

</div>

</header>
<body>
<center><div class="error" ><img src="img/error.png" alt="error-bolso-no-encontrado">
<h1 style="font-size:40px">No se encontraron resultados</h1></center>

</div>


<script src="js/menu.js"></script>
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




</html>
    <?php endif; ?>
<?php
  $sql="select * from php_login_database";


  ?>