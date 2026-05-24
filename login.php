
<?php

session_start();

if (isset($_SESSION['user_id'])) {
  header('Location: home.php');
}
require 'db/database.php';

if (!empty($_POST['email']) && !empty($_POST['password'])) {
  $records = $conn->prepare('SELECT id, email, password FROM users WHERE email = :email');
  $records->bindParam(':email', $_POST['email']);
  $records->execute();
  $results = $records->fetch(PDO::FETCH_ASSOC);

  $message = '';

  if ($results && count($results) > 1 && password_verify($_POST["password"], $results["password"])) {
	$_SESSION['user_id'] = $results['id'];
	header("Location: home.php");
  } else {
	$message = 'lo sentimos los datos no coinciden';
  }
  
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Login|Dnshop</title>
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
<body>
    
<form class="login" action="" method="post">
<h1>Login</h1>
<?php if(!empty($message)): ?>
      <p> <?= $message; ?></p>
    <?php endif ?>
				<input type="email" name="email" id="">
				<input type="password" name="password" id="">
				<input type="submit" value="Ingresar">

</form>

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
					<p class="derechos">Derechos reservados ©Dnshop</p>
				</center>

			</div>

		</div>


	</footer>
</html>

