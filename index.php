<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/conexion.php';

$q = clean_input($_GET['q'] ?? '');

$sql = 'SELECT id, nombre, telefono, email, fecha_creacion FROM contactos';
$params = [];

if ($q !== '') {
    // Busqueda por nombre o telefono (requisito).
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

$pageTitle = 'Listado de Contactos';
require __DIR__ . '/partials/header.php';
?>

<section class="app-hero">
    <div>
        <h1 class="h4 mb-1">Agenda Telefonica</h1>
        <p>Gestiona tus contactos de forma segura, ordenada y profesional.</p>
    </div>
    <span class="badge badge-soft">Orden: Nombre (A-Z)</span>
</section>

<section class="card app-card">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
            <div>
                <h1 class="h4 mb-1">Contactos registrados</h1>
                <p class="text-muted mb-0">Busqueda por nombre o telefono. Orden alfabetico por nombre.</p>
            </div>
            <a href="agregar.php" class="btn btn-app-primary">
                <i class="bi bi-person-plus-fill me-1"></i>Agregar contacto
            </a>
        </div>

        <form method="get" action="index.php" class="row g-2 mb-4" autocomplete="off">
            <div class="col-12 col-md-7 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" id="searchInput" class="form-control" value="<?= e($q) ?>" placeholder="Escribe para buscar por nombre o telefono...">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-app-secondary">
                    <i class="bi bi-funnel me-1"></i>Buscar
                </button>
            </div>
            <?php if ($q !== ''): ?>
                <div class="col-auto">
                    <a href="index.php" class="btn btn-app-neutral">Limpiar</a>
                </div>
            <?php endif; ?>
        </form>

        <div class="mb-3">
            <span class="badge badge-soft" id="totalBadge">Total: <?= count($contactos) ?> contacto(s)</span>
        </div>

        <div class="alert alert-info mb-3 <?= count($contactos) > 0 ? 'd-none' : '' ?>" id="emptyAlert">
            No se encontraron resultados. Crea tu primer contacto para iniciar.
        </div>

        <div class="table-responsive <?= count($contactos) === 0 ? 'd-none' : '' ?>" id="tableWrap">
            <table class="table table-hover align-middle" id="tablaContactos">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Telefono</th>
                        <th>Email</th>
                        <th>Fecha de creacion</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tablaBody">
                    <?php foreach ($contactos as $contacto): ?>
                        <tr>
                            <td><?= (int) $contacto['id'] ?></td>
                            <td><?= e($contacto['nombre']) ?></td>
                            <td><?= e($contacto['telefono']) ?></td>
                            <td><?= e($contacto['email']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime((string) $contacto['fecha_creacion'])) ?></td>
                            <td class="text-center text-nowrap">
                                <a href="editar.php?id=<?= (int) $contacto['id'] ?>" class="btn btn-sm btn-app-edit">
                                    <i class="bi bi-pencil-square me-1"></i>Editar
                                </a>
                                <a href="eliminar.php?id=<?= (int) $contacto['id'] ?>" class="btn btn-sm btn-app-delete btn-eliminar" data-nombre="<?= e($contacto['nombre']) ?>">
                                    <i class="bi bi-trash me-1"></i>Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    // Buscador en tiempo real (AJAX) con debounce.
    (function () {
        var input = document.getElementById('searchInput');
        var tableWrap = document.getElementById('tableWrap');
        var tableBody = document.getElementById('tablaBody');
        var totalBadge = document.getElementById('totalBadge');
        var emptyAlert = document.getElementById('emptyAlert');
        var timer = null;

        if (!input || !totalBadge) {
            return;
        }

        function escapeHtml(value) {
            return String(value)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function toggleEmptyState(showEmpty) {
            if (emptyAlert) {
                emptyAlert.classList.toggle('d-none', !showEmpty);
            }
            if (tableWrap) {
                tableWrap.classList.toggle('d-none', showEmpty);
            }
        }

        function renderRows(contactos) {
            if (!tableBody) {
                return;
            }

            tableBody.innerHTML = contactos.map(function (contacto) {
                var id = Number(contacto.id) || 0;
                var nombre = escapeHtml(contacto.nombre || '');
                var telefono = escapeHtml(contacto.telefono || '');
                var email = escapeHtml(contacto.email || '');
                var fecha = escapeHtml(contacto.fecha_creacion_fmt || '');
                return '' +
                    '<tr>' +
                        '<td>' + id + '</td>' +
                        '<td>' + nombre + '</td>' +
                        '<td>' + telefono + '</td>' +
                        '<td>' + email + '</td>' +
                        '<td>' + fecha + '</td>' +
                        '<td class="text-center text-nowrap">' +
                            '<a href="editar.php?id=' + id + '" class="btn btn-sm btn-app-edit">' +
                                '<i class="bi bi-pencil-square me-1"></i>Editar' +
                            '</a> ' +
                            '<a href="eliminar.php?id=' + id + '" class="btn btn-sm btn-app-delete btn-eliminar" data-nombre="' + nombre + '">' +
                                '<i class="bi bi-trash me-1"></i>Eliminar' +
                            '</a>' +
                        '</td>' +
                    '</tr>';
            }).join('');
        }

        function fetchSearch(term) {
            fetch('buscar.php?q=' + encodeURIComponent(term), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Error de respuesta');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (!data.ok || !Array.isArray(data.contactos)) {
                        throw new Error('Estructura de datos invalida');
                    }

                    totalBadge.textContent = 'Total: ' + data.total + ' contacto(s)';
                    toggleEmptyState(data.total === 0);

                    if (data.total > 0) {
                        renderRows(data.contactos);
                    }
                })
                .catch(function () {
                    // Silencioso para no interrumpir UX; el submit sigue funcionando.
                });
        }

        input.addEventListener('input', function () {
            var term = input.value.trim();
            if (timer) {
                clearTimeout(timer);
            }
            timer = setTimeout(function () {
                fetchSearch(term);
            }, 250);
        });
    })();
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
