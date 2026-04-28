<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Agenda Telefonica';
$flash = get_flash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --app-navy-1: #0c3d72;
            --app-navy-2: #0a2e56;
            --app-navy-3: #081f3f;
            --app-sky: #2f8dff;
            --app-ink: #10243f;
            --app-card: #ffffff;
            --app-muted: #5f6f86;
            --app-border: #d6e4fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--app-ink);
            font-family: 'Nunito Sans', 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(140deg, var(--app-navy-1) 0%, var(--app-navy-2) 50%, var(--app-navy-3) 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 999px;
            pointer-events: none;
            z-index: 0;
        }

        body::before {
            width: 420px;
            height: 420px;
            top: -120px;
            right: -140px;
            background: radial-gradient(circle, rgba(47, 141, 255, 0.38), rgba(47, 141, 255, 0));
        }

        body::after {
            width: 320px;
            height: 320px;
            bottom: -100px;
            left: -80px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.14), rgba(255, 255, 255, 0));
        }

        h1,
        h2,
        h3,
        h4,
        .navbar-brand {
            font-family: 'Montserrat', 'Segoe UI', Tahoma, sans-serif;
            letter-spacing: .2px;
        }

        main.container {
            position: relative;
            z-index: 1;
            max-width: 1120px;
        }

        .app-navbar {
            background: linear-gradient(90deg, rgba(4, 24, 49, 0.95), rgba(8, 37, 71, 0.95));
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: .35px;
            display: inline-flex;
            align-items: center;
            gap: .45rem;
        }

        .navbar-dark .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.35);
        }

        .app-card {
            border: 1px solid var(--app-border);
            border-radius: 1.25rem;
            box-shadow: 0 20px 44px rgba(2, 13, 31, 0.28);
            background: var(--app-card);
        }

        .app-hero {
            background: linear-gradient(130deg, rgba(9, 43, 80, 0.94), rgba(18, 93, 160, 0.9));
            color: #f5f8ff;
            border-radius: 1.2rem;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 16px 34px rgba(2, 12, 30, 0.27);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .app-hero p {
            margin: 0;
            opacity: .9;
        }

        .form-label {
            font-weight: 700;
            color: #20436d;
        }

        .form-control,
        .input-group-text {
            border-radius: .8rem;
            border-color: var(--app-border);
            min-height: 46px;
        }

        .input-group .form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            border-left: 0;
        }

        .input-group-text {
            background: #ecf3ff;
            color: #275084;
            border-right: 0;
        }

        .form-control:focus {
            border-color: #72a8ff;
            box-shadow: 0 0 0 .2rem rgba(47, 141, 255, .2);
        }

        .text-muted {
            color: var(--app-muted) !important;
        }

        .table thead th {
            white-space: nowrap;
            background: #eef4ff;
            color: #1f3f67;
            font-weight: 700;
            border-bottom: 0;
        }

        .table tbody tr:hover > * {
            background: #f7faff !important;
        }

        .badge-soft {
            border-radius: 999px;
            border: 1px solid #c9ddff;
            color: #234976;
            background: #f2f7ff;
            padding: .45rem .8rem;
            font-weight: 700;
        }

        .btn-app-primary {
            border: 0;
            color: #fff;
            border-radius: 999px;
            background: linear-gradient(90deg, #0d3f75, #1f6cc0);
            box-shadow: 0 8px 18px rgba(13, 63, 117, 0.26);
            padding: .55rem 1.1rem;
            font-weight: 700;
        }

        .btn-app-primary:hover,
        .btn-app-primary:focus {
            color: #fff;
            background: linear-gradient(90deg, #0a315b, #19589d);
        }

        .btn-app-ghost {
            border: 1px solid rgba(255, 255, 255, 0.6);
            color: #fff;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.07);
            font-weight: 700;
            padding: .5rem 1rem;
        }

        .btn-app-ghost:hover,
        .btn-app-ghost:focus {
            color: #fff;
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.85);
        }

        .btn-app-secondary {
            border-radius: 999px;
            border: 1px solid #8cb7f6;
            color: #18457a;
            background: #eff6ff;
            font-weight: 700;
            padding: .55rem 1.1rem;
        }

        .btn-app-secondary:hover,
        .btn-app-secondary:focus {
            color: #123761;
            background: #deecff;
            border-color: #72a3f2;
        }

        .btn-app-edit {
            border-radius: .7rem;
            border: 1px solid #88b3f4;
            color: #18457a;
            background: #edf5ff;
            font-weight: 700;
        }

        .btn-app-edit:hover,
        .btn-app-edit:focus {
            color: #0f345d;
            background: #deecff;
        }

        .btn-app-delete {
            border-radius: .7rem;
            border: 1px solid #f0afba;
            color: #9a2e43;
            background: #ffeff2;
            font-weight: 700;
        }

        .btn-app-delete:hover,
        .btn-app-delete:focus {
            color: #7f2033;
            background: #ffe4e9;
        }

        .btn-app-neutral {
            border-radius: 999px;
            border: 1px solid #c6d5ea;
            color: #355276;
            background: #f6f9fe;
            font-weight: 700;
            padding: .55rem 1.1rem;
        }

        .btn-app-neutral:hover,
        .btn-app-neutral:focus {
            color: #264262;
            background: #e9f0fb;
        }

        .alert {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(2, 12, 30, 0.22);
        }

        body.theme-dark {
            color: #dbe6f7;
            background: linear-gradient(140deg, #061428 0%, #0a1f37 50%, #091a2f 100%);
        }

        body.theme-dark::before {
            background: radial-gradient(circle, rgba(70, 141, 246, 0.2), rgba(47, 141, 255, 0));
        }

        body.theme-dark::after {
            background: radial-gradient(circle, rgba(140, 175, 228, 0.16), rgba(255, 255, 255, 0));
        }

        body.theme-dark .app-card {
            background: #132943;
            border-color: #22486f;
            box-shadow: 0 20px 42px rgba(1, 8, 20, 0.45);
        }

        body.theme-dark .text-muted,
        body.theme-dark .form-text {
            color: #b7c7de !important;
        }

        body.theme-dark .form-label {
            color: #d8e6fb;
        }

        body.theme-dark .form-control {
            background: #0e2238;
            border-color: #29537d;
            color: #e5f0ff;
        }

        body.theme-dark .form-control::placeholder {
            color: #9db2cf;
        }

        body.theme-dark .form-control:focus {
            border-color: #4e96f3;
            box-shadow: 0 0 0 .2rem rgba(78, 150, 243, 0.25);
        }

        body.theme-dark .input-group-text {
            background: #17365b;
            border-color: #29537d;
            color: #c8dbf8;
        }

        body.theme-dark .table {
            color: #dbe8fb;
        }

        body.theme-dark .table thead th {
            background: #17365b;
            color: #d9e6fa;
        }

        body.theme-dark .table tbody td,
        body.theme-dark .table tbody th {
            border-color: #234a72;
        }

        body.theme-dark .table tbody tr:hover > * {
            background: #1a3b60 !important;
        }

        body.theme-dark .badge-soft {
            background: #17365a;
            border-color: #2a5380;
            color: #d9e9ff;
        }

        body.theme-dark .btn-app-secondary {
            background: #17355a;
            border-color: #2a5582;
            color: #dbe9ff;
        }

        body.theme-dark .btn-app-secondary:hover,
        body.theme-dark .btn-app-secondary:focus {
            background: #1d4270;
            border-color: #2f6297;
            color: #e7f1ff;
        }

        body.theme-dark .btn-app-neutral {
            background: #1a3555;
            border-color: #2f567e;
            color: #d6e7ff;
        }

        body.theme-dark .btn-app-neutral:hover,
        body.theme-dark .btn-app-neutral:focus {
            background: #224469;
            border-color: #3d6a9a;
            color: #ecf5ff;
        }

        body.theme-dark .btn-app-edit {
            background: #1c3d63;
            border-color: #2f5e92;
            color: #d5e7ff;
        }

        body.theme-dark .btn-app-delete {
            background: #4a2230;
            border-color: #824050;
            color: #ffd6df;
        }

        body.theme-dark .alert {
            box-shadow: 0 10px 25px rgba(1, 9, 21, 0.5);
        }

        @media (max-width: 991.98px) {
            .app-hero {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark app-navbar shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-person-lines-fill me-2"></i>Agenda Telefonica
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuApp" aria-controls="menuApp" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuApp">
                <div class="ms-auto d-flex gap-2 py-2 py-lg-0">
                    <button type="button" id="themeToggle" class="btn btn-app-ghost btn-sm" title="Cambiar tema">
                        <i class="bi bi-moon-stars me-1"></i>Tema
                    </button>
                    <a href="index.php" class="btn btn-app-ghost btn-sm">
                        <i class="bi bi-house-door me-1"></i>Inicio
                    </a>
                    <a href="agregar.php" class="btn btn-app-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i>Nuevo contacto
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>
