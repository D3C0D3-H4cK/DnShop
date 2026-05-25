<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Usuario no autenticado']);
    exit();
}

require_once 'db/mongodb.php';
require_once 'db/database.php'; // Agregamos tu conexión MySQL

if (isset($_POST['producto_id']) && isset($_POST['titulo']) && isset($_POST['precio'])) {
    $mysql_user_id = (int)$_SESSION['user_id'];
    $producto_id = (string)$_POST['producto_id'];
    $titulo = (string)$_POST['titulo'];
    $precio = (float)$_POST['precio'];
    $imagen = isset($_POST['imagen']) ? (string)$_POST['imagen'] : '';

    try {
        // Conseguir el email desde MySQL directamente para asegurar el registro en Atlas
        $stmt = $conn->prepare('SELECT email FROM users WHERE id = :id');
        $stmt->bindParam(':id', $mysql_user_id);
        $stmt->execute();
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        $user_email = $user_data['email'] ?? 'usuario_mongo@dnshop.com';

        // Forzar la creación o verificación del usuario en MongoDB Atlas
        obtenerUsuarioMongo($colUsuarios, $mysql_user_id, $user_email);

        // Buscar si el artículo ya está en el carrito embebido
        $usuario = $colUsuarios->findOne([
            '_id' => $mysql_user_id,
            'carrito.producto_id' => $producto_id
        ]);

        if ($usuario) {
            // Si ya existe, incrementamos la cantidad
            $colUsuarios->updateOne(
                ['_id' => $mysql_user_id, 'carrito.producto_id' => $producto_id],
                ['$inc' => ['carrito.$.cantidad' => 1]]
            );
        } else {
            // Si no existe, inyectamos el nuevo artículo al array embebido
            $nuevoItem = [
                'producto_id' => $producto_id,
                'titulo' => $titulo,
                'precio' => $precio,
                'imagen' => $imagen,
                'cantidad' => 1
            ];
            $colUsuarios->updateOne(
                ['_id' => $mysql_user_id],
                ['$push' => ['carrito' => $nuevoItem]]
            );
        }

        echo json_encode(['success' => true]);
        exit();

    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en Atlas: ' . $e->getMessage()]);
        exit();
    }
}

echo json_encode(['error' => 'Datos incompletos']);
exit();