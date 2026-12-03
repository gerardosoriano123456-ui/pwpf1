<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$pageTitle = 'Títulos';
$activePage = 'titulos';
$basePath = '../../';
$pageAction = ['url' => 'crear.php', 'label' => '+ Nuevo título'];
$model = new Titulo(Database::connect());
$titles = $model->getAll();

require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel">
    <div class="card-panel-header"><h2>Catálogo de títulos</h2><span class="text-secondary small"><?= e(count($titles)) ?> registros</span></div>
    <?php if ($titles): ?>
        <div class="table-responsive"><table class="table">
            <thead><tr><th>Código</th><th>Título</th><th>Tipo</th><th>Editorial</th><th>Precio</th><th>Contrato</th><th>Acciones</th></tr></thead>
            <tbody><?php foreach ($titles as $title): ?>
                <tr>
                    <td><span class="badge-soft"><?= e($title['id_titulo']) ?></span></td>
                    <td class="table-title"><?= e($title['titulo']) ?></td>
                    <td><?= e($title['tipo']) ?></td>
                    <td><?= e($title['nombre_pub'] ?? $title['id_pub']) ?></td>
                    <td><?= $title['precio'] === null ? '—' : '$' . e(number_format((float) $title['precio'], 2)) ?></td>
                    <td><?= $title['contrato'] === '1' ? 'Sí' : 'No' ?></td>
                    <td><div class="action-links"><a href="editar.php?id=<?= rawurlencode($title['id_titulo']) ?>">Editar</a><a class="delete-link" href="eliminar.php?id=<?= rawurlencode($title['id_titulo']) ?>">Eliminar</a></div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?><div class="empty-state">No hay títulos registrados todavía.</div><?php endif; ?>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
