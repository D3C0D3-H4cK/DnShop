<?php
/**
 * cart-count.php
 * Devuelve la cantidad total de ítems en el carrito (para la burbuja del header).
 */

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['total_items' => 0]);
    exit();
}

require_once 'db/mongodb.php';

$mysql_user_id = (int)$_SESSION['user_id'];
$usuario = $colUsuarios->findOne(['mysql_user_id' => $mysql_user_id]);

$total_items = 0;
if ($usuario && isset($usuario['carrito'])) {
    foreach ($usuario['carrito'] as $item) {
        $total_items += (int)$item['cantidad'];
    }
}

echo json_encode(['total_items' => $total_items]);
