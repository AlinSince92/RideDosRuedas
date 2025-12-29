<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/UsuarioMoto.php';

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['id_usuario'])) {
    $response['message'] = 'Debes iniciar sesión para dar o quitar un "Me gusta".';
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_moto'])) {
    $motoId = filter_var($_POST['id_moto'], FILTER_VALIDATE_INT);
    $userId = $_SESSION['id_usuario'];

    if ($motoId === false) {
        $response['message'] = 'ID de moto inválido.';
        echo json_encode($response);
        exit();
    }

    $usuarioMotoModel = new UsuarioMoto();

    if ($usuarioMotoModel->hasLiked($userId, $motoId)) {
        // Ya le dio like, intentamos quitarlo
        $usuarioMotoModel->removeLike($userId, $motoId);
        // Verificamos si se quitó correctamente
        if (!$usuarioMotoModel->hasLiked($userId, $motoId)) {
            $response['success'] = true;
            $response['message'] = 'Me gusta quitado.';
            $response['action'] = 'unliked';
        } else {
            $response['message'] = 'Error al quitar el "Me gusta".';
        }
    } else {
        // No le ha dado like, intentamos añadirlo
        $usuarioMotoModel->addLike($userId, $motoId);
        // Verificamos si se añadió correctamente
        if ($usuarioMotoModel->hasLiked($userId, $motoId)) {
            $response['success'] = true;
            $response['message'] = 'Me gusta añadido.';
            $response['action'] = 'liked';
        } else {
            $response['message'] = 'Error al añadir el "Me gusta".';
        }
    }
} else {
    $response['message'] = 'Solicitud inválida.';
}

echo json_encode($response);
