<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../app/Models/Usuario.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmar = $_POST['confirmar_contrasena'] ?? '';

    if (empty($nombre) || empty($correo) || empty($usuario) || empty($contrasena) || empty($confirmar)) {
        $response['message'] = "Todos los campos son obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = "Correo electrónico inválido.";
    } elseif ($contrasena !== $confirmar) {
        $response['message'] = "Las contraseñas no coinciden.";
    } else {
        $usuarioModel = new Usuario();

        if ($usuarioModel->findByUsername($usuario)) {
            $response['message'] = "Ese nombre de usuario ya está registrado.";
        } elseif ($usuarioModel->findByEmail($correo)) {
            $response['message'] = "Ese correo ya está registrado.";
        } else {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);

            $nuevoId = $usuarioModel->crearUsuario($nombre, $correo, $usuario, $hash);
            if ($nuevoId) {
                // Iniciar sesión automáticamente
                $_SESSION['id_usuario'] = $nuevoId;
                $_SESSION['nombre_completo'] = $nombre;
                $_SESSION['usuario'] = $usuario;
                $_SESSION['correo'] = $correo;

                $response['success'] = true;
                $response['redirect'] = 'perfil.php';
            } else {
                $response['message'] = "Error al registrar el usuario.";
            }
        }
    }
} else {
    $response['message'] = "Método de solicitud inválido.";
}

echo json_encode($response);
exit();
