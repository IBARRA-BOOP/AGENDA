<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('danger', 'ID de contacto no valido.');
    redirect('index.php');
}

$stmt = $pdo->prepare('SELECT id, nombre, telefono, email FROM contactos WHERE id = :id LIMIT 1');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$contacto = $stmt->fetch();

if (!$contacto) {
    set_flash('warning', 'El contacto solicitado no existe.');
    redirect('index.php');
}

$old = get_old();
if ($old !== []) {
    $contacto['nombre'] = (string) ($old['nombre'] ?? $contacto['nombre']);
    $contacto['telefono'] = (string) ($old['telefono'] ?? $contacto['telefono']);
    $contacto['email'] = (string) ($old['email'] ?? $contacto['email']);
}

$pageTitle = 'Editar Contacto';
require __DIR__ . '/partials/header.php';
?>

<section class="app-hero">
    <div>
        <h1 class="h4 mb-1">Editar contacto</h1>
        <p>Actualiza los datos y manten tu agenda consistente.</p>
    </div>
    <span class="badge badge-soft">ID #<?= (int) $contacto['id'] ?></span>
</section>

<section class="card app-card mx-auto" style="max-width: 760px;">
    <div class="card-body p-4 p-md-5">
        <h1 class="h4 mb-3">Editar contacto #<?= (int) $contacto['id'] ?></h1>
        <p class="text-muted mb-4">Actualiza la informacion del contacto y guarda los cambios.</p>

        <form action="actualizar.php" method="post" novalidate>
            <input type="hidden" name="id" value="<?= (int) $contacto['id'] ?>">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required value="<?= e((string) $contacto['nombre']) ?>">
            </div>

            <div class="mb-3">
                <label for="telefono" class="form-label">Telefono</label>
                <input type="text" class="form-control js-only-digits" id="telefono" name="telefono" maxlength="8" minlength="8" pattern="[0-9]{8}" inputmode="numeric" required value="<?= e((string) $contacto['telefono']) ?>" title="Ingresa exactamente 8 digitos numericos.">
                <div class="form-text">Solo se permiten numeros (exactamente 8 digitos).</div>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Correo electronico</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="100" required value="<?= e((string) $contacto['email']) ?>">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-app-primary">
                    <i class="bi bi-check2-circle me-1"></i>Actualizar
                </button>
                <a href="index.php" class="btn btn-app-neutral">Volver</a>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
