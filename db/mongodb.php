<?php
require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;


$uri = "mongodb+srv://duqueblancoj_db_user:3nLrVZuWqEc9mBr6@cluster0.ifsse0l.mongodb.net/?retryWrites=true&w=majority&appName=Cluster0";

try {
    $client = new Client($uri);
    
    $db = $client->selectDatabase('dnshop_db');
    
    $colUsuarios = $db->selectCollection('users');
    
} catch (Exception $e) {
    die("Error de conexión en MongoDB Atlas: " . $e->getMessage());
}


function obtenerUsuarioMongo($coleccion, $mysql_user_id, $user_email) {
    
    $usuario = $coleccion->findOne(['_id' => $mysql_user_id]);

    if (!$usuario) {
        $nuevoUsuario = [
            '_id' => $mysql_user_id,
            'email' => $user_email,
            'carrito' => []
        ];
        $coleccion->insertOne($nuevoUsuario);
        
        
        return $nuevoUsuario;
    }

    return $usuario;
}