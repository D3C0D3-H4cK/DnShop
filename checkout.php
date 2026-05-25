<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'db/mongodb.php';
require_once 'db/database.php';

$mysql_user_id = (int)$_SESSION['user_id'];

// Obtener email del usuario
$stmt = $conn->prepare('SELECT email FROM users WHERE id = :id');
$stmt->bindParam(':id', $mysql_user_id);
$stmt->execute();
$user_data  = $stmt->fetch(PDO::FETCH_ASSOC);
$user_email = $user_data['email'] ?? '';

// Obtener carrito desde MongoDB
$usuario = obtenerUsuarioMongo($colUsuarios, $mysql_user_id, $user_email);
$carrito  = iterator_to_array($usuario['carrito'] ?? [], false);

if (empty($carrito)) {
    header('Location: cart.php');
    exit();
}

// Calcular total
$total = 0;
foreach ($carrito as $item) {
    $total += (float)$item['precio'] * (int)$item['cantidad'];
}

$error_msg = '';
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
    <title>Pago | DnShop</title>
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
        <a href="cart.php" class="cart-icon-header">
            🛒 <span class="cart-badge"><?= count($carrito) ?></span>
        </a>
    </div>
    <div class="menu" id="menu">
        <div class="back-menu" id="back-menu"></div>
        <img src="img/logo.png" alt="">
        <ul>
            <li><a href="home.php">Home</a></li>
            <li><a href="cart.php">Carrito</a></li>
            <li><a href="logout.php">Cerrar sesión</a></li>
        </ul>
    </div>
</header>

<body>
<div class="checkout-page">
    <div class="checkout-steps">
        <span class="step done">1. Carrito</span>
        <span class="step-arrow">›</span>
        <span class="step active">2. Datos y pago</span>
        <span class="step-arrow">›</span>
        <span class="step">3. Confirmación</span>
    </div>

    <div class="checkout-wrapper">
        <!-- Formulario -->
        <div class="checkout-form-col">
            <h2>Datos de envío</h2>
            <form id="checkout-form" action="order-process.php" method="POST">

                <div class="form-group">
                    <label>Nombre completo *</label>
                    <input type="text" name="nombre" required placeholder="Tu nombre completo">
                </div>
                <div class="form-group">
                    <label>Teléfono / WhatsApp *</label>
                    <input type="tel" name="telefono" required placeholder="3001234567">
                </div>
                <div class="form-group">
                    <label>Dirección *</label>
                    <input type="text" name="direccion" required placeholder="Calle 123 #45-67, Apto 8">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Ciudad *</label>
                        <input type="text" name="ciudad" required placeholder="Bogotá">
                    </div>
                    <div class="form-group">
                        <label>Departamento</label>
                        <input type="text" name="departamento" placeholder="Cundinamarca">
                    </div>
                </div>
                <div class="form-group">
                    <label>Notas adicionales</label>
                    <textarea name="notas" rows="3" placeholder="Instrucciones especiales para el envío..."></textarea>
                </div>

                <hr style="margin: 24px 0;">
                <h2>Método de pago</h2>

                <div class="payment-options">
                    <label class="payment-option" id="opt-nequi">
                        <input type="radio" name="metodo_pago" value="nequi" required>
                        <div class="payment-card">
                            <img src="img/medios-de-pago/nequi.png" alt="Nequi">
                            <span>Nequi</span>
                        </div>
                    </label>
                    <label class="payment-option" id="opt-daviplata">
                        <input type="radio" name="metodo_pago" value="daviplata">
                        <div class="payment-card">
                            <img src="img/medios-de-pago/daviplata.png" alt="Daviplata">
                            <span>Daviplata</span>
                        </div>
                    </label>
                    <label class="payment-option" id="opt-paypal">
                        <input type="radio" name="metodo_pago" value="paypal">
                        <div class="payment-card">
                            <img src="img/medios-de-pago/paypal.png" alt="PayPal">
                            <span>PayPal</span>
                        </div>
                    </label>
                </div>

                <!-- Info dinámica según método -->
                <div class="payment-info" id="payment-info" style="display:none;"></div>

                <button type="submit" class="btn-pagar" id="btn-pagar">
                    💳 Confirmar pedido — $<?= number_format($total, 0, ',', '.') ?>
                </button>
            </form>
        </div>

        <!-- Resumen del pedido -->
        <div class="checkout-summary-col">
            <h2>Resumen del pedido</h2>
            <div class="checkout-items">
                <?php foreach ($carrito as $item): ?>
                <div class="checkout-item">
                    <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>">
                    <div class="checkout-item-info">
                        <p><?= htmlspecialchars($item['titulo']) ?></p>
                        <small>x<?= (int)$item['cantidad'] ?></small>
                    </div>
                    <p class="checkout-item-price">$<?= number_format((float)$item['precio'] * (int)$item['cantidad'], 0, ',', '.') ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="checkout-totals">
                <div class="summary-row"><span>Subtotal</span><span>$<?= number_format($total, 0, ',', '.') ?></span></div>
                <div class="summary-row"><span>Envío</span><span>A convenir</span></div>
                <hr>
                <div class="summary-row total-row"><span>Total</span><span>$<?= number_format($total, 0, ',', '.') ?></span></div>
            </div>
            <p class="checkout-secure">🔒 Pago seguro — tus datos están protegidos</p>
        </div>
    </div>
</div>

<script src="js/menu.js"></script>
<script>
const paymentInfo = {
    nequi: `
        <div class="info-pago">
            <p>📲 <strong>Pago por Nequi</strong></p>
            <p>Una vez confirmes tu pedido, recibirás el número de cuenta Nequi para realizar la transferencia.</p>
            <p>Número: <strong>310 000 0000</strong></p>
            <p>A nombre de: <strong>DnShop S.A.S</strong></p>
        </div>`,
    daviplata: `
        <div class="info-pago">
            <p>💜 <strong>Pago por Daviplata</strong></p>
            <p>Una vez confirmes tu pedido, recibirás el número Daviplata para realizar el pago.</p>
            <p>Número: <strong>310 000 0001</strong></p>
            <p>A nombre de: <strong>DnShop S.A.S</strong></p>
        </div>`,
    paypal: `
        <div class="info-pago">
            <p>🔵 <strong>Pago por PayPal</strong></p>
            <p>Una vez confirmes tu pedido, recibirás el link de PayPal para completar el pago de forma segura.</p>
            <p>Email PayPal: <strong>pagos@dnshop.com</strong></p>
        </div>`
};

document.querySelectorAll('input[name="metodo_pago"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const info = document.getElementById('payment-info');
        info.innerHTML  = paymentInfo[this.value] || '';
        info.style.display = 'block';

        // Resaltar opción seleccionada
        document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));
        this.closest('.payment-option').querySelector('.payment-card').classList.add('selected');
    });
});

document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const btn = document.getElementById('btn-pagar');
    btn.disabled = true;
    btn.textContent = 'Procesando pedido...';
});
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
