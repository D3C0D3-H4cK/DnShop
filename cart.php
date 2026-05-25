<?php
session_start();

// Si no está logueado, redirigir al login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'db/mongodb.php';
require_once 'db/database.php';

$mysql_user_id = (int)$_SESSION['user_id'];


$stmt = $conn->prepare('SELECT email FROM users WHERE id = :id');
$stmt->bindParam(':id', $mysql_user_id);
$stmt->execute();
$user_data = $stmt->fetch(PDO::FETCH_ASSOC);
$user_email = $user_data['email'] ?? '';


$usuario = obtenerUsuarioMongo($colUsuarios, $mysql_user_id, $user_email);


$carrito = isset($usuario['carrito']) ? iterator_to_array($usuario['carrito'], false) : [];


$total = 0;
foreach ($carrito as $item) {
    $total += (float)$item['precio'] * (int)$item['cantidad'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <title>Carrito | DnShop</title>
</head>
<body>

<header>
    <div class="container">
        <div class="btn-menu" id="btn-menu">&#9776</div>
        <div class="logo"><img src="img/logo.png" alt="DnShop"></div>
        <a class="question" href="">¿Cómo llega tu pedido?</a>
        <form action="searcher.php" class="search-bar">
            <input type="text" name="search" placeholder="Busca tu bolso favorito">
            <button type="submit"><img src="img/lupa.png" alt="Buscar"></button>
        </form>
        <a href="cart.php" class="cart-icon-header">
            🛒 <span class="cart-badge" id="cart-badge"><?= count($carrito) ?></span>
        </a>
    </div>
    <div class="menu" id="menu">
        <div class="back-menu" id="back-menu"></div>
        <img src="img/logo.png" alt="">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="sections/carteras.php">Carteras</a></li>
            <li><a href="sections/manoslibres.php">Manos Libres</a></li>
            <li><a href="sections/maletas.php">Maletas</a></li>
            <li><a href="sections/cuero.php">Cuero</a></li>
            <li><a href="sections/viajes.php">Viajes</a></li>
            <li><a href="logout.php">Cerrar sesión</a></li>
        </ul>
    </div>
</header>

<div class="cart-page">
    <h1 class="cart-title">🛒 Mi Carrito</h1>

    <?php if (empty($carrito)): ?>
        <div class="cart-empty">
            <p>Tu carrito está vacío.</p>
            <a href="home.php" class="btn-checkout">Ver productos</a>
        </div>
    <?php else: ?>

    <div class="cart-wrapper">
        <div class="cart-items" id="cart-items">
            <?php foreach ($carrito as $item): ?>
            <div class="cart-item" data-id="<?= htmlspecialchars($item['producto_id']) ?>">
                <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>" class="cart-item-img">
                <div class="cart-item-info">
                    <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                    <p class="cart-item-price">$<?= number_format((float)$item['precio'], 0, ',', '.') ?></p>
                </div>
                <div class="cart-item-qty">
                    <button class="qty-btn" onclick="cambiarCantidad('<?= $item['producto_id'] ?>', 'decrement')">−</button>
                    <span class="qty-num"><?= (int)$item['cantidad'] ?></span>
                    <button class="qty-btn" onclick="agregarAlCarrito('<?= $item['producto_id'] ?>', '<?= addslashes($item['titulo']) ?>', <?= $item['precio'] ?>, '<?= addslashes($item['imagen']) ?>')">+</button>
                </div>
                <p class="cart-item-subtotal">$<?= number_format((float)$item['precio'] * (int)$item['cantidad'], 0, ',', '.') ?></p>
                <button class="cart-item-remove" onclick="eliminarItem('<?= $item['producto_id'] ?>')">✕</button>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-summary">
            <h2>Resumen del pedido</h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="resumen-total">$<?= number_format($total, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row">
                <span>Envío</span>
                <span>A convenir</span>
            </div>
            <hr>
            <div class="summary-row total-row">
                <span>Total</span>
                <span id="resumen-total-final">$<?= number_format($total, 0, ',', '.') ?></span>
            </div>
            <a href="checkout.php" class="btn-checkout">Proceder al pago →</a>
            <a href="home.php" class="btn-seguir">← Seguir comprando</a>
        </div>
    </div>

    <?php endif; ?>
</div>

<script src="js/menu.js"></script>
<script>
function cambiarCantidad(producto_id, accion) {
    fetch('cart-remove.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${producto_id}&accion=${accion}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.error) location.reload();
    });
}

function eliminarItem(producto_id) {
    fetch('cart-remove.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${producto_id}&accion=remove`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.error) location.reload();
    });
}

function agregarAlCarrito(producto_id, titulo, precio, imagen) {
    fetch('cart-add.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `producto_id=${producto_id}&titulo=${encodeURIComponent(titulo)}&precio=${precio}&imagen=${encodeURIComponent(imagen)}`
    })
    .then(r => r.json())
    .then(data => {
        if (!data.error) location.reload();
    });
}
</script>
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
            <p>Dnshop es una tienda de bolsos nacional, encargada de satisfacer las necesidades de sus clientes dando la mejor experiencia en todas sus compras.</p>
        </div>
        <div class="logo-footer">
            <div class="contacts">
                <img src="img/redes-sociales/instagram.png" alt="instagram-dnshop">
                <img src="img/redes-sociales/facebook.png" alt="facebook-dnshop">
            </div>
            <img src="img/logo.png" alt="">
        </div>
    </div>
</footer>
</html>