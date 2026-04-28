<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$nombre = clean_input($_POST['nombre'] ?? '');
$telefono = clean_input($_POST['telefono'] ?? '');
$email = clean_input($_POST['email'] ?? '');

set_old([
    'nombre' => $nombre,
    'telefono' => $telefono,
    'email' => $email,
]);

if ($nombre === '' || $telefono === '' || $email === '') {
    set_flash('danger', 'Todos los campos son obligatorios.');
    redirect('agregar.php');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('danger', 'El formato de correo electronico no es valido.');
    redirect('agregar.php');
}

if (!is_valid_phone($telefono)) {
    set_flash('danger', 'El telefono debe contener exactamente 8 digitos numericos.');
    redirect('agregar.php');
}

try {
    $checkEmail = $pdo->prepare('SELECT id FROM contactos WHERE email = :email LIMIT 1');
    $checkEmail->bindValue(':email', $email, PDO::PARAM_STR);
    $checkEmail->execute();

    if ($checkEmail->fetch()) {
        set_flash('warning', 'El correo ya existe. Usa otro email para continuar.');
        redirect('agregar.php');
    }

    $stmt = $pdo->prepare('
        INSERT INTO contactos (nombre, telefono, email)
        VALUES (:nombre, :telefono, :email)
    ');
    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    unset($_SESSION['old']);
    set_flash('success', 'Contacto guardado correctamente.');
    redirect('index.php');
} catch (PDOException $e) {
    error_log('Error al guardar contacto: ' . $e->getMessage());
    set_flash('danger', 'No se pudo guardar el contacto. Intenta nuevamente.');
    redirect('agregar.php');
}
