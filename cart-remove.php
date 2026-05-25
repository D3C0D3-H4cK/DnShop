<?php
/**
 * cart-remove.php
 * Elimina un ítem del carrito o reduce su cantidad.
 * POST: producto_id, accion (remove | decrement)
 */

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => true, 'mensaje' => 'No autenticado.']);
    exit();
}

$producto_id = trim($_POST['producto_id'] ?? '');
$accion      = trim($_POST['accion']      ?? 'remove'); // remove | decrement

if (!$producto_id) {
    echo json_encode(['error' => true, 'mensaje' => 'producto_id requerido.']);
    exit();
}

require_once 'db/mongodb.php';

$mysql_user_id = (int)$_SESSION['user_id'];
$usuario = obtenerUsuarioMongo($colUsuarios, $mysql_user_id);
$carrito = iterator_to_array($usuario['carrito'] ?? [], false);

$nuevo_carrito = [];
foreach ($carrito as $item) {
    if ((string)$item['producto_id'] === (string)$producto_id) {
        if ($accion === 'decrement' && $item['cantidad'] > 1) {
            $item['cantidad']--;
            $nuevo_carrito[] = $item;
        }
        // si accion === 'remove' o cantidad llega a 0, simplemente no se agrega
    } else {
        $nuevo_carrito[] = $item;
    }
}

$colUsuarios->updateOne(
    ['mysql_user_id' => $mysql_user_id],
    ['$set' => ['carrito' => $nuevo_carrito]]
);

$total_items = array_sum(array_column($nuevo_carrito, 'cantidad'));

echo json_encode([
    'error'       => false,
    'mensaje'     => 'Carrito actualizado.',
    'total_items' => $total_items,
    'carrito'     => $nuevo_carrito
]);
