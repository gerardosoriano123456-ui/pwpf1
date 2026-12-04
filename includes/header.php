<?php
$flash = getFlash();
$basePath = $basePath ?? '';
$activePage = $activePage ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel de administración de inventario BookManager">
    <meta name="color-scheme" content="light dark">
    <title><?= e($pageTitle ?? 'BookManager') ?> | BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e($basePath) ?>assets/css/styles.css" rel="stylesheet">
    <script>
        (() => {
            const savedTheme = localStorage.getItem('bookmanager-theme');
            const theme = savedTheme === 'dark' ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
        })();
    </script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= e($basePath) ?>index.php"><span class="brand-mark">B</span>BookManager</a>
        <div class="sidebar-label">MENÚ PRINCIPAL</div>
        <a class="nav-link <?= $activePage === 'inicio' ? 'active' : '' ?>" href="<?= e($basePath) ?>index.php">
            <span class="nav-icon">⌂</span> Inicio
        </a>
        <a class="nav-link <?= $activePage === 'tiendas' ? 'active' : '' ?>" href="<?= e($basePath) ?>views/tiendas/index.php">
            <span class="nav-icon">▤</span> Tiendas
        </a>
        <a class="nav-link <?= $activePage === 'titulos' ? 'active' : '' ?>" href="<?= e($basePath) ?>views/titulos/index.php">
            <span class="nav-icon">▧</span> Títulos
        </a>
        <div class="sidebar-note">Gestión sencilla de tu inventario y distribución.</div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <span class="topbar-caption">SISTEMA DE GESTIÓN DE LIBRERÍA</span>
            <div class="topbar-actions">
                <button class="theme-toggle" id="theme-toggle" type="button" aria-label="Cambiar a modo oscuro" aria-pressed="false">
                    <span class="theme-toggle-icon" aria-hidden="true">◐</span>
                    <span class="theme-toggle-label">Modo oscuro</span>
                </button>
                <span class="topbar-user"><span class="user-dot"></span> Administrador</span>
            </div>
        </header>
        <div class="page-content">
            <div class="page-heading">
                <div>
                    <div class="eyebrow">BOOKMANAGER / <?= e(strtoupper($pageTitle ?? 'PANEL')) ?></div>
                    <h1><?= e($pageTitle ?? 'Panel de control') ?></h1>
                </div>
                <?php if (!empty($pageAction)): ?>
                    <a class="btn btn-primary" href="<?= e($pageAction['url']) ?>"><?= e($pageAction['label']) ?></a>
                <?php endif; ?>
            </div>
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                    <?= e($flash['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>
