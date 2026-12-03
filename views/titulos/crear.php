<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$model = new Titulo(Database::connect());
$publishers = $model->getPublicadores();
$values = [
    'id_titulo' => '', 'titulo' => '', 'tipo' => '', 'id_pub' => '',
    'precio' => '', 'avance' => '', 'total_ventas' => '', 'notas' => '',
    'fecha_pub' => date('Y-m-d'), 'contrato' => '1',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    [$values, $errors] = validateTitulo($_POST);
    if (!$errors) {
        try {
            $model->create($values);
            setFlash('success', 'El título se agregó al catálogo.');
            redirect('index.php');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'No se pudo guardar el título. Revisa que el código sea único y la editorial válida.';
        }
    }
}

$pageTitle = 'Nuevo título';
$activePage = 'titulos';
$basePath = '../../';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel"><div class="card-panel-header"><h2>Datos del título</h2></div><div class="card-panel-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <?php if (!$publishers): ?><div class="alert alert-warning">Primero agrega al menos una editorial en la tabla publicadores.</div><?php endif; ?>
    <form method="post" action="crear.php">
        <?= csrfField() ?>
        <div class="form-section-title">Información del libro</div>
        <div class="row g-3 mb-4">
            <div class="col-md-3"><label class="form-label" for="id_titulo">Código *</label><input class="form-control" id="id_titulo" name="id_titulo" maxlength="6" required value="<?= e($values['id_titulo']) ?>"></div>
            <div class="col-md-9"><label class="form-label" for="titulo">Título *</label><input class="form-control" id="titulo" name="titulo" maxlength="60" required value="<?= e($values['titulo']) ?>"></div>
            <div class="col-md-4"><label class="form-label" for="tipo">Tipo *</label><input class="form-control" id="tipo" name="tipo" maxlength="15" required value="<?= e($values['tipo']) ?>" placeholder="business"></div>
            <div class="col-md-4"><label class="form-label" for="id_pub">Editorial *</label><select class="form-select" id="id_pub" name="id_pub" required><option value="">Selecciona una editorial</option><?php foreach ($publishers as $publisher): ?><option value="<?= e($publisher['id_pub']) ?>" <?= $values['id_pub'] === $publisher['id_pub'] ? 'selected' : '' ?>><?= e($publisher['nombre_pub']) ?> (<?= e($publisher['id_pub']) ?>)</option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label" for="fecha_pub">Fecha de publicación *</label><input class="form-control" type="date" id="fecha_pub" name="fecha_pub" required value="<?= e($values['fecha_pub']) ?>"></div>
            <div class="col-md-4"><label class="form-label" for="precio">Precio</label><input class="form-control" type="number" id="precio" name="precio" min="0" step="0.01" value="<?= e($values['precio']) ?>"></div>
            <div class="col-md-4"><label class="form-label" for="avance">Avance</label><input class="form-control" type="number" id="avance" name="avance" min="0" step="0.01" value="<?= e($values['avance']) ?>"></div>
            <div class="col-md-4"><label class="form-label" for="total_ventas">Ventas totales</label><input class="form-control" type="number" id="total_ventas" name="total_ventas" min="0" step="1" value="<?= e($values['total_ventas']) ?>"></div>
            <div class="col-md-8"><label class="form-label" for="notas">Notas</label><textarea class="form-control" id="notas" name="notas" maxlength="255"><?= e($values['notas']) ?></textarea></div>
            <div class="col-md-4 d-flex align-items-center pt-3"><div class="form-check"><input class="form-check-input" type="checkbox" id="contrato" name="contrato" value="1" <?= $values['contrato'] === '1' ? 'checked' : '' ?>><label class="form-check-label" for="contrato">Contrato vigente</label></div></div>
        </div>
        <div class="d-flex gap-2"><button class="btn btn-primary" type="submit" <?= !$publishers ? 'disabled' : '' ?>>Guardar título</button><a class="btn btn-light" href="index.php">Cancelar</a></div>
    </form>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
