<?php
// public/rutas_ajax.php

session_start();
header('Content-Type: application/json'); // Aseguramos que la respuesta es JSON

require_once __DIR__ . '/../app/Models/Ruta.php';
require_once __DIR__ . '/../app/Models/UsuarioRuta.php'; // Para el estado de favorita

$rutaModel = new Ruta();
$usuarioRutaModel = new UsuarioRuta();

$response = ['success' => false, 'message' => '', 'rutas' => []];

$tipo = $_GET['tipo'] ?? null;
$ubicacion = $_GET['ubicacion'] ?? null;
$onlyFavorites = isset($_GET['only_favorites']) && $_GET['only_favorites'] === 'true';
$id_usuario = $_SESSION['id_usuario'] ?? null;

// Validar que hay un usuario si se piden solo favoritas
if ($onlyFavorites && $id_usuario === null) {
    $response['message'] = "Debes iniciar sesión para ver tus rutas favoritas.";
    echo json_encode($response);
    exit();
}

// Construir la consulta dinámica
$whereClauses = [];
$params = [];
$paramTypes = '';

// Si solo queremos las favoritas, la consulta base cambia
if ($onlyFavorites) {
    // La consulta es para UNIR rutas con favoritos_rutas y filtrar por id_usuario
    $sql = "SELECT r.*, 1 AS es_favorita";
    $sql .= " FROM {$rutaModel->getTable()} r";
    $sql .= " JOIN {$usuarioRutaModel->getTable()} ur ON r.id_ruta = ur.id_ruta";
    $whereClauses[] = "ur.id_usuario = ?";
    $params[] = $id_usuario;
    $paramTypes .= 'i';

    // Si también se aplican otros filtros a las favoritas
    if ($tipo) {
        $whereClauses[] = "r.tipo = ?";
        $params[] = $tipo;
        $paramTypes .= 's';
    }
    if ($ubicacion) {
        $whereClauses[] = "r.ubicacion = ?";
        $params[] = $ubicacion;
        $paramTypes .= 's';
    }
} else {
    // Lógica existente para mostrar todas las rutas (potencialmente filtradas por tipo/ubicacion)
    // y marcar si son favoritas
    $sql = "SELECT r.*";
    if ($id_usuario !== null) {
        $sql .= ", EXISTS (SELECT 1 FROM favoritos_rutas ur WHERE ur.id_usuario = ? AND ur.id_ruta = r.id_ruta) AS es_favorita";
        // Añadir el id_usuario al principio de los parámetros si hay WHEREs, o solo si no hay WHEREs
        array_unshift($params, $id_usuario);
        $paramTypes = 'i' . $paramTypes;
    } else {
        $sql .= ", 0 AS es_favorita"; // Si no hay usuario, ninguna es favorita
    }

    if ($tipo) {
        $whereClauses[] = "tipo = ?";
        $params[] = $tipo;
        $paramTypes .= 's';
    }
    if ($ubicacion) {
        $whereClauses[] = "ubicacion = ?";
        $params[] = $ubicacion;
        $paramTypes .= 's';
    }

    $sql .= " FROM {$rutaModel->getTable()} r";
}


if (!empty($whereClauses)) {
    $sql .= " WHERE " . implode(" AND ", $whereClauses);
}

// Preparar y ejecutar la consulta
$stmt = $rutaModel->getDb()->prepare($sql);

if ($stmt === false) {
    $response['message'] = 'Error al preparar la consulta de rutas: ' . $rutaModel->getDb()->error;
    echo json_encode($response);
    exit();
}

if (!empty($params)) {
    // Usar el operador splat para pasar los parámetros como argumentos individuales
    $stmt->bind_param($paramTypes, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['id'] = $row['id_ruta']; // Alias para que JS pueda usar ruta.id
        $response['rutas'][] = $row;
    }
    $response['success'] = true;
} else {
    $response['message'] = 'No se pudieron obtener las rutas.';
}

echo json_encode($response);
exit();
