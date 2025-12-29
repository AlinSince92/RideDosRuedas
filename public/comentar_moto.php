<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/ComentarioMoto.php';

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['id_usuario'])) {
    $response['message'] = 'Debes iniciar sesión para comentar.';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_moto = filter_var($_POST['id_moto'], FILTER_VALIDATE_INT);
    $comentario = trim($_POST['comentario'] ?? '');

    if (!$id_moto || $comentario === '') {
        $response['message'] = 'Datos inválidos.';
        echo json_encode($response);
        exit;
    }

    $comentarioModel = new ComentarioMoto();
    $success = $comentarioModel->guardarComentario($_SESSION['id_usuario'], $id_moto, $comentario);

    if ($success) {
        $response['success'] = true;
        $response['message'] = 'Comentario guardado correctamente.';
        $response['nombre_usuario'] = isset($_SESSION['usuario']['nombre_completo']) && is_string($_SESSION['usuario']['nombre_completo'])
            ? $_SESSION['usuario']['nombre_completo']
            : 'Usuario';
    } else {
        $response['message'] = 'Error al guardar el comentario.';
    }
} else {
    $response['message'] = 'Método no permitido.';
}

echo json_encode($response);
