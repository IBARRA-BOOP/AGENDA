<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

$old = get_old();
$nombre = (string) ($old['nombre'] ?? '');
$telefono = (string) ($old['telefono'] ?? '');
$email = (string) ($old['email'] ?? '');

$pageTitle = 'Agregar Contacto';
require __DIR__ . '/partials/header.php';
?>

<section class="app-hero">
    <div>
        <h1 class="h4 mb-1">Nuevo contacto</h1>
        <p>Registra informacion valida para mantener la agenda actualizada.</p>
    </div>
    <span class="badge badge-soft">Formulario seguro</span>
</section>

<section class="card app-card mx-auto" style="max-width: 760px;">
    <div class="card-body p-4 p-md-5">
        <h1 class="h4 mb-3">Nuevo contacto</h1>
        <p class="text-muted mb-4">Completa todos los campos para guardar el contacto en la agenda.</p>

        <form action="guardar.php" method="post" novalidate>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required value="<?= e($nombre) ?>" placeholder="Ejemplo: Maria Gomez">
            </div>

            <div class="mb-3">
                <label for="telefono" class="form-label">Telefono</label>
                <input type="text" class="form-control js-only-digits" id="telefono" name="telefono" maxlength="8" minlength="8" pattern="[0-9]{8}" inputmode="numeric" required value="<?= e($telefono) ?>" placeholder="Solo 8 digitos" title="Ingresa exactamente 8 digitos numericos.">
                <div class="form-text">Solo se permiten numeros (exactamente 8 digitos).</div>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Correo electronico</label>
                <input type="email" class="form-control" id="email" name="email" maxlength="100" required value="<?= e($email) ?>" placeholder="correo@dominio.com">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-app-primary">
                    <i class="bi bi-save me-1"></i>Guardar
                </button>
                <a href="index.php" class="btn btn-app-neutral">Cancelar</a>
            </div>
        </form>
    </div>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>
