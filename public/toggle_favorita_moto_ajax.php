<?php
// public/toggle_favorita_moto_ajax.php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/UsuarioMoto.php';

$response = ['success' => false, 'message' => ''];

if (!isset($_SESSION['id_usuario'])) {
    $response['message'] = 'Debes iniciar sesión para realizar esta acción.';
    echo json_encode($response);
    exit();
}

$usuarioId = $_SESSION['id_usuario'];
$motoId = filter_var($_POST['id_moto'] ?? '', FILTER_SANITIZE_NUMBER_INT);
$action = $_POST['action'] ?? ''; // 'add' o 'remove'

if (!$motoId) {
    $response['message'] = 'ID de moto inválido.';
    echo json_encode($response);
    exit();
}

$usuarioMotoModel = new UsuarioMoto();

if ($action === 'add') {
    if ($usuarioMotoModel->addLike($usuarioId, $motoId)) { // Cambiado a addLike
        $response['success'] = true;
        $response['message'] = 'Moto marcada como favorita.';
    } else {
        $response['message'] = 'Error al marcar la moto como favorita (quizás ya lo estaba).'; // Mensaje más específico
    }
} elseif ($action === 'remove') {
    if ($usuarioMotoModel->removeLike($usuarioId, $motoId)) { // Cambiado a removeLike
        $response['success'] = true;
        $response['message'] = 'Moto eliminada de favoritas.';
    } else {
        $response['message'] = 'Error al eliminar la moto de favoritas (quizás no lo estaba).'; // Mensaje más específico
    }
}

echo json_encode($response);
?>