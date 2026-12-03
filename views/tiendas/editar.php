<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$model = new Tienda(Database::connect());
$id = inputString($_GET, 'id');
$store = $id === '' ? null : $model->getById($id);
if (!$store) {
    http_response_code(404);
    exit('No se encontró la tienda solicitada.');
}
$values = $store;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    [$values, $errors] = validateTienda($_POST);
    if (!$errors) {
        try {
            $model->update($id, $values);
            setFlash('success', 'Los datos de la tienda se actualizaron.');
            redirect('index.php');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'No se pudieron actualizar los datos de la tienda.';
        }
    }
}

$pageTitle = 'Editar tienda';
$activePage = 'tiendas';
$basePath = '../../';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel"><div class="card-panel-header"><h2>Editar <?= e($store['nombre_tienda']) ?></h2></div><div class="card-panel-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post" action="editar.php?id=<?= rawurlencode($id) ?>">
        <?= csrfField() ?>
        <div class="form-section-title">Identificación</div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label" for="id_tienda">Código</label><input class="form-control" id="id_tienda" value="<?= e($id) ?>" disabled></div>
            <div class="col-md-8"><label class="form-label" for="nombre_tienda">Nombre de la tienda *</label><input class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required value="<?= e($values['nombre_tienda']) ?>"></div>
            <input type="hidden" name="id_tienda" value="<?= e($id) ?>">
            <div class="col-md-8"><label class="form-label" for="direcc_tienda">Dirección *</label><input class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40" required value="<?= e($values['direcc_tienda']) ?>"></div>
            <div class="col-md-4"><label class="form-label" for="ciudad">Ciudad *</label><input class="form-control" id="ciudad" name="ciudad" maxlength="15" required value="<?= e($values['ciudad']) ?>"></div>
            <div class="col-md-3"><label class="form-label" for="estado">Estado *</label><input class="form-control" id="estado" name="estado" maxlength="2" required value="<?= e($values['estado']) ?>"></div>
            <div class="col-md-3"><label class="form-label" for="pais">País *</label><input class="form-control" id="pais" name="pais" maxlength="3" required value="<?= e($values['pais']) ?>"></div>
            <div class="col-md-3"><label class="form-label" for="cod_postal">Código postal *</label><input class="form-control" id="cod_postal" name="cod_postal" maxlength="5" required value="<?= e($values['cod_postal']) ?>"></div>
            <div class="col-md-3"><label class="form-label" for="terminos">Términos *</label><input class="form-control" id="terminos" name="terminos" maxlength="6" required value="<?= e($values['terminos']) ?>"></div>
        </div>
        <div class="d-flex gap-2"><button class="btn btn-primary" type="submit">Guardar cambios</button><a class="btn btn-light" href="index.php">Cancelar</a></div>
    </form>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
