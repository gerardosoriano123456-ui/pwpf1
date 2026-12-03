<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';

$pageTitle = 'Panel de control';
$activePage = 'inicio';
$basePath = '';
$pageAction = ['url' => 'views/titulos/crear.php', 'label' => '+ Nuevo título'];
$db = Database::connect();
$storeCountQuery = $db->prepare('SELECT COUNT(*) FROM tiendas');
$storeCountQuery->execute();
$storeCount = (int) $storeCountQuery->fetchColumn();
$titleCountQuery = $db->prepare('SELECT COUNT(*) FROM titulos');
$titleCountQuery->execute();
$titleCount = (int) $titleCountQuery->fetchColumn();
$publisherCountQuery = $db->prepare('SELECT COUNT(*) FROM publicadores');
$publisherCountQuery->execute();
$publisherCount = (int) $publisherCountQuery->fetchColumn();
$latestTitlesQuery = $db->prepare(
    'SELECT t.id_titulo, t.titulo, t.tipo, t.precio, p.nombre_pub
     FROM titulos t LEFT JOIN publicadores p ON p.id_pub = t.id_pub
     ORDER BY t.fecha_pub DESC LIMIT 5'
);
$latestTitlesQuery->execute();
$latestTitles = $latestTitlesQuery->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="welcome-panel mb-4">
    <h2>Tu librería, bajo control.</h2>
    <p>Administra el catálogo de títulos y los puntos de distribución desde un solo lugar. Consulta los datos y mantén tu inventario actualizado.</p>
</section>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4"><div class="stat-card"><div class="stat-label">Títulos registrados</div><div class="stat-value"><?= e($titleCount) ?></div><div class="stat-hint">Libros en el catálogo</div></div></div>
    <div class="col-sm-6 col-xl-4"><div class="stat-card"><div class="stat-label">Tiendas</div><div class="stat-value"><?= e($storeCount) ?></div><div class="stat-hint">Puntos de distribución</div></div></div>
    <div class="col-sm-6 col-xl-4"><div class="stat-card"><div class="stat-label">Editoriales</div><div class="stat-value"><?= e($publisherCount) ?></div><div class="stat-hint">Publicadores disponibles</div></div></div>
</div>
<section class="card-panel">
    <div class="card-panel-header"><h2>Últimos títulos publicados</h2><a class="small text-decoration-none" href="views/titulos/index.php">Ver catálogo →</a></div>
    <?php if ($latestTitles): ?>
        <div class="table-responsive"><table class="table">
            <thead><tr><th>Título</th><th>Tipo</th><th>Editorial</th><th>Precio</th></tr></thead>
            <tbody><?php foreach ($latestTitles as $title): ?>
                <tr><td class="table-title"><?= e($title['titulo']) ?></td><td><span class="badge-soft"><?= e($title['tipo']) ?></span></td><td><?= e($title['nombre_pub'] ?? 'Sin editorial') ?></td><td><?= $title['precio'] === null ? '—' : '$' . e(number_format((float) $title['precio'], 2)) ?></td></tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?><div class="empty-state">Todavía no hay títulos. Crea el primer registro para comenzar.</div><?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
