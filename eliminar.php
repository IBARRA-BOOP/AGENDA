<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('danger', 'ID de contacto no valido.');
    redirect('index.php');
}

try {
    $stmt = $pdo->prepare('DELETE FROM contactos WHERE id = :id');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Contacto eliminado correctamente.');
    } else {
        set_flash('warning', 'El contacto no existe o ya fue eliminado.');
    }
    redirect('index.php');
} catch (PDOException $e) {
    error_log('Error al eliminar contacto: ' . $e->getMessage());
    set_flash('danger', 'No se pudo eliminar el contacto.');
    redirect('index.php');
}
