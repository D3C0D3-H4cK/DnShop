<?php
/**
 * order-process.php
 * Procesa el pedido:
 *   1. Valida datos del formulario
 *   2. Guarda la orden en la colección "ordenes" de MongoDB
 *   3. Vacía el carrito del usuario en la colección "usuarios"
 *   4. Redirige a order-success.php con el ID de la orden
 */

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit();
}

require_once 'db/mongodb.php';
require_once 'db/database.php';

$mysql_user_id = (int)$_SESSION['user_id'];

// Obtener email
$stmt = $conn->prepare('SELECT email FROM users WHERE id = :id');
$stmt->bindParam(':id', $mysql_user_id);
$stmt->execute();
$user_data  = $stmt->fetch(PDO::FETCH_ASSOC);
$user_email = $user_data['email'] ?? '';

// Obtener carrito
$usuario = obtenerUsuarioMongo($colUsuarios, $mysql_user_id, $user_email);
$carrito  = iterator_to_array($usuario['carrito'] ?? [], false);

if (empty($carrito)) {
    header('Location: cart.php');
    exit();
}

// Validar campos del formulario
$nombre      = trim($_POST['nombre']      ?? '');
$telefono    = trim($_POST['telefono']    ?? '');
$direccion   = trim($_POST['direccion']   ?? '');
$ciudad      = trim($_POST['ciudad']      ?? '');
$departamento= trim($_POST['departamento']?? '');
$notas       = trim($_POST['notas']       ?? '');
$metodo_pago = trim($_POST['metodo_pago'] ?? '');

$metodos_validos = ['nequi', 'daviplata', 'paypal'];

if (!$nombre || !$telefono || !$direccion || !$ciudad || !in_array($metodo_pago, $metodos_validos)) {
    $_SESSION['checkout_error'] = 'Por favor completa todos los campos requeridos y selecciona un método de pago.';
    header('Location: checkout.php');
    exit();
}

// Calcular total
$total = 0;
$productos_orden = [];
foreach ($carrito as $item) {
    $subtotal = (float)$item['precio'] * (int)$item['cantidad'];
    $total   += $subtotal;
    $productos_orden[] = [
        'producto_id' => (string)$item['producto_id'],
        'titulo'      => (string)$item['titulo'],
        'precio'      => (float)$item['precio'],
        'imagen'      => (string)$item['imagen'],
        'cantidad'    => (int)$item['cantidad'],
        'subtotal'    => $subtotal
    ];
}

// Insertar orden en MongoDB
$orden = [
    'usuario_id'    => $mysql_user_id,
    'usuario_email' => $user_email,
    'productos'     => $productos_orden,
    'total'         => $total,
    'metodo_pago'   => $metodo_pago,
    'estado'        => 'pendiente',   // pendiente | confirmado | enviado | entregado | cancelado
    'fecha'         => new MongoDB\BSON\UTCDateTime(),
    'datos_envio'   => [
        'nombre'       => $nombre,
        'telefono'     => $telefono,
        'direccion'    => $direccion,
        'ciudad'       => $ciudad,
        'departamento' => $departamento,
        'notas'        => $notas
    ]
];

$resultado = $colOrdenes->insertOne($orden);
$orden_id  = (string)$resultado->getInsertedId();

if (!$orden_id) {
    $_SESSION['checkout_error'] = 'Hubo un error al procesar tu pedido. Por favor intenta de nuevo.';
    header('Location: checkout.php');
    exit();
}

// Vaciar el carrito del usuario en MongoDB
$colUsuarios->updateOne(
    ['mysql_user_id' => $mysql_user_id],
    ['$set' => ['carrito' => []]]
);

// Redirigir a confirmación
$_SESSION['last_order_id'] = $orden_id;
header('Location: order-success.php');
exit();
