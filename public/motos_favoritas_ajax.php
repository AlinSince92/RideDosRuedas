<?php
// public/motos_favoritas_ajax.php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/UsuarioMoto.php';
require_once __DIR__ . '/../app/Models/Motocicleta.php';

$response = ['success' => false, 'message' => '', 'motos' => []]; // Inicializa la respuesta como JSON

if (!isset($_SESSION['id_usuario'])) {
    $response['message'] = "Debes iniciar sesión para ver tus motos favoritas.";
    echo json_encode($response); // Siempre devuelve JSON
    exit;
}

$id_usuario = $_SESSION['id_usuario'];

$usuarioMotoModel = new UsuarioMoto();

$motos = $usuarioMotoModel->getFavoriteMotosDetailsByUserId($id_usuario);


// Para las motos favoritas que se cargan aquí, siempre serán favoritas.
foreach ($motos as $moto) {
    $moto->es_favorita = true; // Agrega esta propiedad para consistencia con rutas_ajax.php
}


if (!empty($motos)) {
    $response['success'] = true;
    $response['motos'] = $motos; // Asigna el array de motos al array de respuesta
} else {
    $response['success'] = true; // Aunque no haya motos, la operación fue exitosa
    $response['message'] = 'No tienes motos favoritas aún.';
}

echo json_encode($response); // Envía la respuesta JSON
exit; // Asegura que no haya salida adicional accidental
?>