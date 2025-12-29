<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/ComentarioCarrera.php';

$comentarioModel = new ComentarioCarrera();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id_carrera = $_GET['id_carrera'] ?? null;

    if (!$id_carrera) {
        echo json_encode(['comentarios' => [], 'usuario_logueado' => isset($_SESSION['id_usuario'])]);
        exit;
    }

    $comentarios = $comentarioModel->getCommentsByCarreraId($id_carrera);

    // Mapeamos cada objeto para evitar problemas de formato
    $formateados = array_map(function ($comentario) {
        return [
            'nombre_usuario' => $comentario->nombre_completo ?: $comentario->nombre_usuario_login,
            'comentario' => $comentario->comentario,
            'fecha' => $comentario->fecha
        ];
    }, $comentarios);

    echo json_encode([
        'comentarios' => $formateados,
        'usuario_logueado' => isset($_SESSION['id_usuario'])
    ]);
    exit;
}

// --- POST para guardar comentario ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['id_usuario'])) {
        echo json_encode(['success' => false, 'message' => 'No has iniciado sesión']);
        exit;
    }

    require_once __DIR__ . '/../app/Models/Usuario.php';

    $id_usuario = $_SESSION['id_usuario'];
    $id_carrera = $_POST['id_carrera'] ?? null;
    $comentario = trim($_POST['comentario'] ?? '');

    if (!$id_carrera || $comentario === '') {
        echo json_encode(['success' => false, 'message' => 'Faltan datos']);
        exit;
    }

    $insertado = $comentarioModel->insertarComentario($id_usuario, $id_carrera, $comentario);

    if ($insertado) {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->findById($id_usuario);
        $nombreUsuario = $usuario->nombre_completo ?? $usuario->nombre_usuario_login ?? 'Anónimo';

        echo json_encode(['success' => true, 'nombre_usuario' => $nombreUsuario]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al guardar comentario']);
    }
}
