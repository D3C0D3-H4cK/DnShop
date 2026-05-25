<?php 
session_start();

require 'db/database.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $records = $conn->prepare('SELECT id, email, password FROM users WHERE id = :id');
    $records->bindParam(':id', $_SESSION['user_id']);
    $records->execute();
    $results = $records->fetch(PDO::FETCH_ASSOC);

    if ($results && count($results) > 0) {
        $user = $results;
    }
}
?>
<?php if(!empty($user)): ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Home | Dnshop</title>
</head>
<body>

<header>
    <div class="container">
        <div class="btn-menu" id="btn-menu">&#9776</div>
        <div class="logo">
            <img src="img/logo.png" alt="Logo">
        </div>
        <a class="question" href="">¿Cómo llega tu pedido?</a>
        <form action="searcher.php" class="search-bar">
            <input type="text" name="search" placeholder="Busca tu bolso favorito">
            <button type="submit"><img src="img/lupa.png" alt="Buscar"></button>
        </form>
        <a href="cart.php" class="cart-icon-header">🛒 <span class="cart-badge" id="cart-badge">0</span></a>
        <a href="uploads.php"><img src="img/upload.png" alt="Subir"></a>
    </div>

    <div class="menu" id="menu">
        <div class="back-menu" id="back-menu"></div>
        <img src="img/logo.png" alt="Logo">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="sections/carteras.php">Carteras</a></li>
            <li><a href="sections/manoslibres.php">Manos Libres</a></li>
            <li><a href="sections/maletas.php">Maletas</a></li>
            <li><a href="sections/cuero.php">Cuero</a></li>
            <li><a href="sections/viajes.php">Viajes</a></li>
        </ul>
    </div>
</header>

<div class="contenedor-publi">
    <div class="container-slider">
        <div class="slider" id="slider">
            <div class="slider__section"><picture><source srcset="img/1.jpg" media="(min-width: 520px)"><img src="img/1-mobile.jpg" alt="" class="slider__img"></picture></div>
            <div class="slider__section"><picture><source srcset="img/2.jpg" media="(min-width: 520px)"><img src="img/2-mobile.jpg" alt="" class="slider__img"></picture></div>
            <div class="slider__section"><picture><source srcset="img/3.jpg" media="(min-width: 520px)"><img src="img/3-mobile.jpg" alt="" class="slider__img"></picture></div>
        </div>
        <div class="slider__btn slider__btn--right" id="btn-right">></div>
        <div class="slider__btn slider__btn--left" id="btn-left"><</div>
    </div>
    <a href="sections/viajes.php">
        <img class="imagen-pc-viaje" src="img/viaje-maletas.jpg" alt="" style="margin-top: 30px;">
        <img class="imagen-movil-viaje" src="img/viajes-maleta-pequeña.jpg" alt="" style="margin-top: 30px;">
    </a>
</div>

<div class="container-sections">
    <div class="contenedor-flex1">
        <a href="sections/cuero.php"><div class="manos-seccion"><center><img src="img/home/cueroimg.png" alt=""></center></div></a> 
        <a href="sections/viajes.php"><div class="viajes-seccion"><center><img src="img/home/viajeimg.png" alt=""></center></div></a> 
    </div>
    <div class="contenedor-flex">
        <a href="sections/carteras.php"><div class="maletas-seccion"><center><img src="img/home/carterasimg.png" alt=""></center></div></a>
        <a href="sections/maletas.php"><div class="cuero-seccion"><center><img src="img/home/maletasimg.png" alt=""></center></div></a>
        <a href="sections/manoslibres.php"><div class="carteras-seccion"><center><img src="img/home/manosimg.png" alt=""></center></div></a>
    </div>
</div>

<div class="mas-productos">
    <h1>Más Productos</h1>
</div>

<div class="container-products-home">
<?php
require_once 'db/conexion_db.php';
$sql = "SELECT * FROM product ORDER BY id DESC";
$res = mysqli_query($conex, $sql);
if (mysqli_num_rows($res) > 0) {
    while ($images = mysqli_fetch_assoc($res)){ ?>
        <div class="product">
            <a href="product.php/<?php echo $images['id']?>">
                <img src="<?php echo $images['image']; ?>" alt="">
                <div class="letters"><center><?php echo $images['title']?></center></div>
                <center><span>$<?php echo number_format($images['precio'], 0, ',', '.') ?></span></center>
                <br>
            </a>
            <a class="btn-comprar-a" href="product.php/<?php echo $images['id']?>">
                <div class="btn-comprar"><center>Comprar</center></div>
            </a>
            <button class="btn-agregar-carrito" onclick="agregarAlCarrito('<?php echo $images['id']; ?>', '<?php echo addslashes($images['title']); ?>', <?php echo $images['precio']; ?>, '<?php echo $images['image']; ?>')">
                🛒 Agregar al carrito
            </button>
            <a style="text-decoration: underline; color: red;" href="delete.php?id=<?php echo $images['id']?>"><center>Borrar</center></a>
        </div>
<?php } } ?>    
</div>

<script src="js/slider.js"></script>
<script src="js/menu.js"></script>

<script>
function agregarAlCarrito(producto_id, titulo, precio, imagen) {
    fetch('cart-add.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${producto_id}&titulo=${encodeURIComponent(titulo)}&precio=${precio}&imagen=${encodeURIComponent(imagen)}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('¡Bolso agregado con éxito! 🛒');
            location.reload(); // Recarga la página para actualizar el número arriba
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Error al conectar con el servidor.');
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
</script>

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
            <h1>Quiénes somos</h1>
            <p>Dnshop es una tienda de bolsos nacional, encargada de satisfacer las necesidades de sus clientes dando la mejor experiencia en todas sus compras...</p>
        </div>
        <div class="logo-footer">
            <div class="contacts">
                <img src="img/redes-sociales/instagram.png" alt="Instagram">
                <img src="img/redes-sociales/facebook.png" alt="Facebook">
            </div>
            <img src="img/logo.png" alt="Logo">
        </div>
    </div>
</footer>
</body>
</html>

<?php else: ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Home | Dnshop</title>
</head>
<body>

<header>
    <div class="container">
        <div class="btn-menu" id="btn-menu">&#9776</div>
        <div class="logo"><img src="img/logo.png" alt="Logo"></div>
        <a class="question" href="">¿Cómo llega tu pedido?</a>
        <form action="searcher.php" class="search-bar">
            <input type="text" name="search" placeholder="Busca tu bolso favorito">
            <button type="submit"><img src="img/lupa.png" alt="Buscar"></button>
        </form>
        <a href="login.php"><img src="img/login-img.png" alt="Login"></a>
    </div>

    <div class="menu" id="menu">
        <div class="back-menu" id="back-menu"></div>
        <img src="img/logo.png" alt="Logo">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="sections/carteras.php">Carteras</a></li>
            <li><a href="sections/manoslibres.php">Manos Libres</a></li>
            <li><a href="sections/maletas.php">Maletas</a></li>
            <li><a href="sections/cuero.php">Cuero</a></li>
            <li><a href="sections/viajes.php">Viajes</a></li>
        </ul>
    </div>
</header>

<div class="contenedor-publi">
    <div class="container-slider">
        <div class="slider" id="slider">
            <div class="slider__section"><picture><source srcset="img/1.jpg" media="(min-width: 520px)"><img src="img/1-mobile.jpg" alt="" class="slider__img"></picture></div>
            <div class="slider__section"><picture><source srcset="img/2.jpg" media="(min-width: 520px)"><img src="img/2-mobile.jpg" alt="" class="slider__img"></picture></div>
            <div class="slider__section"><picture><source srcset="img/3.jpg" media="(min-width: 520px)"><img src="img/3-mobile.jpg" alt="" class="slider__img"></picture></div>
        </div>
        <div class="slider__btn slider__btn--right" id="btn-right">></div>
        <div class="slider__btn slider__btn--left" id="btn-left"><</div>
    </div>
    <a href="sections/viajes.php">
        <img class="imagen-pc-viaje" src="img/viaje-maletas.jpg" alt="" style="margin-top: 30px;">
        <img class="imagen-movil-viaje" src="img/viajes-maleta-pequeña.jpg" alt="" style="margin-top: 30px;">
    </a>
</div>

<div class="container-sections">
    <div class="contenedor-flex1">
        <a href="sections/cuero.php"><div class="manos-seccion"><center><img src="img/home/cueroimg.png" alt=""></center></div></a> 
        <a href="sections/viajes.php"><div class="viajes-seccion"><center><img src="img/home/viajeimg.png" alt=""></center></div></a> 
    </div>
    <div class="contenedor-flex">
        <a href="sections/carteras.php"><div class="maletas-seccion"><center><img src="img/home/carterasimg.png" alt=""></center></div></a>
        <a href="sections/maletas.php"><div class="cuero-seccion"><center><img src="img/home/maletasimg.png" alt=""></center></div></a>
        <a href="sections/manoslibres.php"><div class="carteras-seccion"><center><img src="img/home/manosimg.png" alt=""></center></div></a>
    </div>
</div>

<div class="mas-productos">
    <h1>Más Productos</h1>
</div>

<div class="container-products-home">
<?php
require_once 'db/conexion_db.php';
$sql = "SELECT * FROM product ORDER BY id DESC";
$res = mysqli_query($conex, $sql);
if (mysqli_num_rows($res) > 0) {
    while ($images = mysqli_fetch_assoc($res)){ ?>
        <div class="product">
            <a href="product.php/<?php echo $images['id']?>">
                <img src="<?php echo $images['image']; ?>" alt="">
                <div class="letters"><center><?php echo $images['title']?></center></div>
                <center><span>$<?php echo number_format($images['precio'], 0, ',', '.') ?></span></center>
                <br>
            </a>
            <a class="btn-comprar-a" href="product.php/<?php echo $images['id']?>">
                <div class="btn-comprar"><center>Comprar</center></div>
            </a>
        </div>
<?php } } ?>    
</div>

<script src="js/slider.js"></script>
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
            <h1>Quiénes somos</h1>
            <p>Dnshop es una tienda de bolsos nacional, encargada de satisfacer las necesidades de sus clientes dando la mejor experiencia en todas sus compras...</p>
        </div>
        <div class="logo-footer">
            <div class="contacts">
                <img src="img/redes-sociales/instagram.png" alt="Instagram">
                <img src="img/redes-sociales/facebook.png" alt="Facebook">
            </div>
            <img src="img/logo.png" alt="Logo">
        </div>
    </div>
</footer>
</body>
</html>
<?php endif; ?>