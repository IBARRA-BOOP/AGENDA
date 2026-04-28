<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('danger', 'ID de contacto no valido.');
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
    redirect('editar.php?id=' . $id);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('danger', 'El formato de correo electronico no es valido.');
    redirect('editar.php?id=' . $id);
}

if (!is_valid_phone($telefono)) {
    set_flash('danger', 'El telefono debe contener exactamente 8 digitos numericos.');
    redirect('editar.php?id=' . $id);
}

try {
    $exists = $pdo->prepare('SELECT id FROM contactos WHERE id = :id LIMIT 1');
    $exists->bindValue(':id', $id, PDO::PARAM_INT);
    $exists->execute();

    if (!$exists->fetch()) {
        set_flash('warning', 'El contacto ya no existe.');
        redirect('index.php');
    }

    $checkEmail = $pdo->prepare('SELECT id FROM contactos WHERE email = :email AND id <> :id LIMIT 1');
    $checkEmail->bindValue(':email', $email, PDO::PARAM_STR);
    $checkEmail->bindValue(':id', $id, PDO::PARAM_INT);
    $checkEmail->execute();

    if ($checkEmail->fetch()) {
        set_flash('warning', 'El correo ya esta asociado a otro contacto.');
        redirect('editar.php?id=' . $id);
    }

    $stmt = $pdo->prepare('
        UPDATE contactos
        SET nombre = :nombre, telefono = :telefono, email = :email
        WHERE id = :id
    ');
    $stmt->bindValue(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindValue(':telefono', $telefono, PDO::PARAM_STR);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    unset($_SESSION['old']);
    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Contacto actualizado correctamente.');
    } else {
        set_flash('info', 'No hubo cambios para actualizar.');
    }
    redirect('index.php');
} catch (PDOException $e) {
    error_log('Error al actualizar contacto: ' . $e->getMessage());
    set_flash('danger', 'No se pudo actualizar el contacto. Intenta nuevamente.');
    redirect('editar.php?id=' . $id);
}
