<?php
declare(strict_types=1);

$host = '127.0.0.1';
$port = '3306';
$dbname = 'agenda';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    $error = $e->getMessage();
    error_log('Error de conexion a BD: ' . $error);

    $userMessage = 'Error de conexion con la base de datos. Revisa la configuracion en conexion.php';
    if (str_contains($error, '[2002]')) {
        $userMessage = 'No se pudo conectar a MySQL en 127.0.0.1:3306. Inicia MySQL desde XAMPP Control Panel.';
    } elseif (str_contains($error, '[1049]') || stripos($error, 'Unknown database') !== false) {
        $userMessage = 'La base de datos "agenda" no existe. Importa el archivo agenda.sql en phpMyAdmin.';
    } elseif (stripos($error, 'Access denied') !== false || str_contains($error, '[1045]')) {
        $userMessage = 'Credenciales MySQL invalidas. Revisa usuario, password y host en conexion.php';
    }

    http_response_code(500);
    exit($userMessage);
}
