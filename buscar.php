<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

header('Content-Type: application/json; charset=utf-8');

$q = clean_input($_GET['q'] ?? '');

try {
    $sql = 'SELECT id, nombre, telefono, email, fecha_creacion FROM contactos';
    $params = [];

    if ($q !== '') {
        // Busqueda solicitada por nombre o telefono.
        $sql .= ' WHERE nombre LIKE :term_nombre OR telefono LIKE :term_telefono';
        $params[':term_nombre'] = '%' . $q . '%';
        $params[':term_telefono'] = '%' . $q . '%';
    }

    $sql .= ' ORDER BY nombre ASC';

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmt->execute();

    $contactos = $stmt->fetchAll();
    foreach ($contactos as &$contacto) {
        $contacto['id'] = (int) $contacto['id'];
        $contacto['fecha_creacion_fmt'] = date('d/m/Y H:i', strtotime((string) $contacto['fecha_creacion']));
    }
    unset($contacto);

    echo json_encode([
        'ok' => true,
        'total' => count($contactos),
        'contactos' => $contactos,
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    error_log('Error en busqueda AJAX: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'No se pudo completar la busqueda.',
    ], JSON_UNESCAPED_UNICODE);
}
