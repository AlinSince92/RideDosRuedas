<?php
// public/procesar_login.php

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../app/Models/Usuario.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_input = trim($_POST['usuario'] ?? '');
    $contrasena_input = $_POST['contrasena'] ?? '';

    if (empty($usuario_input) || empty($contrasena_input)) {
        $response['message'] = "Por favor, introduce tu usuario/correo y contraseña.";
    } else {
        $usuarioModel = new Usuario();

        $usuario = $usuarioModel->findByUsername($usuario_input);
        if (!$usuario) {
            $usuario = $usuarioModel->findByEmail($usuario_input);
        }

        if ($usuario && password_verify($contrasena_input, $usuario->contrasena)) {
            // Credenciales válidas, iniciar sesión
            $_SESSION['usuario'] = [
                'id_usuario' => $usuario->id_usuario,
                'usuario' => $usuario->usuario,
                'nombre_completo' => $usuario->nombre_completo,
                'correo' => $usuario->correo,
                'rol' => $usuario->rol
            ];

            $_SESSION['id_usuario'] = $usuario->id_usuario;
            

            $response['success'] = true;
            $response['message'] = "Inicio de sesión exitoso.";
            $response['redirect'] = 'index.php'; 
        } else {
            $response['message'] = "Usuario o contraseña incorrectos.";
        }
    }
} else {
    $response['message'] = "Método de solicitud no válido.";
}

echo json_encode($response);
exit();
