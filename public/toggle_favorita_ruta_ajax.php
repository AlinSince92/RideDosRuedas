<?php



session_start();
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Captura cualquier salida inesperada (errores, warnings, etc.)
ob_start();

$response = ['success' => false];

if (!isset($_SESSION['id_usuario'])) {
    $response['message'] = 'Usuario no autenticado';
    echo json_encode($response);
    exit;
}

$id_usuario = $_SESSION['id_usuario'];
$id_ruta = $_POST['id_ruta'] ?? null;
$action = $_POST['action'] ?? '';

// Log para depuración
file_put_contents('debug_toggle.txt', "POST: " . print_r($_POST, true), FILE_APPEND);

if (empty($id_ruta) || !is_numeric($id_ruta)) {
    $response['message'] = 'ID de ruta inválido: ' . var_export($id_ruta, true);
    echo json_encode($response);
    exit;
}

require_once __DIR__ . '/../app/Models/UsuarioRuta.php';
$usuarioRuta = new UsuarioRuta();

try {
    if ($action === 'add') {
        $resultado = $usuarioRuta->addFavorite($id_usuario, $id_ruta);
        $response['success'] = $resultado;
    } elseif ($action === 'remove') {
        $resultado = $usuarioRuta->removeFavorite($id_usuario, $id_ruta);
        $response['success'] = $resultado;
    } else {
        $response['message'] = 'Acción inválida';
    }
} catch (Exception $e) {
    $response['message'] = 'Excepción: ' . $e->getMessage();
}

// Captura cualquier salida accidental de PHP
$unexpectedOutput = ob_get_clean();
if (!empty($unexpectedOutput)) {
    file_put_contents("debug_toggle.txt", "OUTPUT: " . $unexpectedOutput, FILE_APPEND);
}

echo json_encode($response);
exit;
?>
