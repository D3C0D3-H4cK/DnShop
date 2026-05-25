<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_order_id'])) {
    header('Location: home.php');
    exit();
}

require_once 'db/mongodb.php';

$orden_id = $_SESSION['last_order_id'];
unset($_SESSION['last_order_id']); // limpiar de sesión

// Recuperar la orden desde MongoDB para mostrar detalles
try {
    $orden = $colOrdenes->findOne(['_id' => new MongoDB\BSON\ObjectId($orden_id)]);
} catch (Exception $e) {
    $orden = null;
}

$metodo_labels = [
    'nequi'     => 'Nequi',
    'daviplata' => 'Daviplata',
    'paypal'    => 'PayPal'
];

$instrucciones = [
    'nequi'     => 'Realiza la transferencia al número <strong>310 000 0000</strong> (Nequi) a nombre de <strong>DnShop S.A.S</strong> y envíanos el comprobante por WhatsApp.',
    'daviplata' => 'Realiza el pago al número <strong>310 000 0001</strong> (Daviplata) a nombre de <strong>DnShop S.A.S</strong> y envíanos el comprobante por WhatsApp.',
    'paypal'    => 'Realiza el pago a través de PayPal al correo <strong>pagos@dnshop.com</strong> y envíanos el comprobante.'
];

$metodo    = $orden ? (string)$orden['metodo_pago'] : '';
$envio     = $orden ? $orden['datos_envio'] : [];
$productos = $orden ? iterator_to_array($orden['productos'], false) : [];
$total     = $orden ? (float)$orden['total'] : 0;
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
    <title>¡Pedido confirmado! | DnShop</title>
</head>

<header>
    <div class="container">
        <div class="btn-menu" id="btn-menu">&#9776</div>
        <div class="logo"><img src="img/logo.png" alt="DnShop"></div>
        <a class="question" href="">¿Cómo llega tu pedido?</a>
        <form action="searcher.php" class="search-bar">
            <input type="text" name="search" placeholder="Busca tu bolso favorito">
            <button type="submit"><img src="img/lupa.png" alt="Buscar"></button>
        </form>
        <a href="cart.php" class="cart-icon-header">🛒 <span class="cart-badge">0</span></a>
    </div>
</header>

<body>
<div class="success-page">

    <div class="success-hero">
        <div class="success-check">✓</div>
        <h1>¡Pedido confirmado!</h1>
        <p>Gracias por tu compra en DnShop. Tu pedido ha sido registrado exitosamente.</p>
        <p class="order-id-label">N° de orden: <strong><?= htmlspecialchars($orden_id) ?></strong></p>
    </div>

    <?php if ($orden): ?>
    <div class="success-grid">

        <!-- Detalle del pedido -->
        <div class="success-card">
            <h2>🛍️ Productos comprados</h2>
            <?php foreach ($productos as $item): ?>
            <div class="success-item">
                <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>">
                <div>
                    <p><?= htmlspecialchars($item['titulo']) ?></p>
                    <small>x<?= (int)$item['cantidad'] ?> — $<?= number_format((float)$item['subtotal'], 0, ',', '.') ?></small>
                </div>
            </div>
            <?php endforeach; ?>
            <div class="success-total">
                <strong>Total pagado:</strong>
                <strong>$<?= number_format($total, 0, ',', '.') ?></strong>
            </div>
        </div>

        <!-- Datos de envío -->
        <div class="success-card">
            <h2>📦 Datos de envío</h2>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($envio['nombre'] ?? '') ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($envio['telefono'] ?? '') ?></p>
            <p><strong>Dirección:</strong> <?= htmlspecialchars($envio['direccion'] ?? '') ?></p>
            <p><strong>Ciudad:</strong> <?= htmlspecialchars($envio['ciudad'] ?? '') ?>
                <?php if ($envio['departamento'] ?? ''): ?>, <?= htmlspecialchars($envio['departamento']) ?><?php endif; ?>
            </p>
            <?php if ($envio['notas'] ?? ''): ?>
            <p><strong>Notas:</strong> <?= htmlspecialchars($envio['notas']) ?></p>
            <?php endif; ?>
        </div>

        <!-- Instrucciones de pago -->
        <div class="success-card pago-card">
            <h2>💳 Instrucciones de pago — <?= htmlspecialchars($metodo_labels[$metodo] ?? $metodo) ?></h2>
            <p><?= $instrucciones[$metodo] ?? 'Nos comunicaremos contigo para coordinar el pago.' ?></p>
            <p class="pago-nota">⏱️ Tu pedido quedará en estado <strong>pendiente</strong> hasta confirmar el pago. Una vez verificado, comenzamos el proceso de envío.</p>

            <a href="https://wa.me/573100000000?text=Hola%20DnShop,%20quiero%20confirmar%20mi%20pago.%20N%C2%B0%20de%20orden:%20<?= urlencode($orden_id) ?>"
               target="_blank" class="btn-whatsapp">
                📲 Enviar comprobante por WhatsApp
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="success-actions">
        <a href="home.php" class="btn-checkout">← Seguir comprando</a>
    </div>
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
        </div>
        <div class="nosotros">
            <h1>Quienes somos</h1>
            <p>Dnshop es una tienda de bolsos nacional, encargada de satisfacer las necesidades de sus clientes.</p>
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
