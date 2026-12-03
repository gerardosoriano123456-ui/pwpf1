<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$pageTitle = 'Tiendas';
$activePage = 'tiendas';
$basePath = '../../';
$pageAction = ['url' => 'crear.php', 'label' => '+ Nueva tienda'];
$model = new Tienda(Database::connect());
$stores = $model->getAll();

require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel">
    <div class="card-panel-header"><h2>Directorio de tiendas</h2><span class="text-secondary small"><?= e(count($stores)) ?> registros</span></div>
    <?php if ($stores): ?>
        <div class="table-responsive"><table class="table">
            <thead><tr><th>Código</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th><th>País</th><th>Términos</th><th>Acciones</th></tr></thead>
            <tbody><?php foreach ($stores as $store): ?>
                <tr>
                    <td><span class="badge-soft"><?= e($store['id_tienda']) ?></span></td>
                    <td class="table-title"><?= e($store['nombre_tienda']) ?></td>
                    <td><?= e($store['direcc_tienda']) ?></td>
                    <td><?= e($store['ciudad']) ?>, <?= e($store['estado']) ?></td>
                    <td><?= e($store['pais']) ?></td>
                    <td><?= e($store['terminos']) ?></td>
                    <td><div class="action-links"><a href="editar.php?id=<?= rawurlencode($store['id_tienda']) ?>">Editar</a><a class="delete-link" href="eliminar.php?id=<?= rawurlencode($store['id_tienda']) ?>">Eliminar</a></div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?><div class="empty-state">No hay tiendas registradas todavía.</div><?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
