<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Tienda.php';

$model = new Tienda(Database::connect());
$values = array_fill_keys(['id_tienda', 'nombre_tienda', 'direcc_tienda', 'ciudad', 'estado', 'pais', 'cod_postal', 'terminos'], '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    [$values, $errors] = validateTienda($_POST);
    if (!$errors) {
        try {
            $model->create($values);
            setFlash('success', 'La tienda se creó correctamente.');
            redirect('index.php');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'No se pudo guardar la tienda. Verifica que el código no esté registrado.';
        }
    }
}

$pageTitle = 'Nueva tienda';
$activePage = 'tiendas';
$basePath = '../../';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel"><div class="card-panel-header"><h2>Datos de la tienda</h2></div><div class="card-panel-body">
    <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
    <form method="post" action="crear.php">
        <?= csrfField() ?>
        <div class="form-section-title">Identificación</div>
        <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label" for="id_tienda">Código *</label><input class="form-control" id="id_tienda" name="id_tienda" maxlength="4" required value="<?= e($values['id_tienda']) ?>" aria-describedby="id_tienda-help"><div class="form-text" id="id_tienda-help">Hasta 4 letras o números. Ejemplo: T001.</div></div>
            <div class="col-md-8"><label class="form-label" for="nombre_tienda">Nombre de la tienda *</label><input class="form-control" id="nombre_tienda" name="nombre_tienda" maxlength="40" required value="<?= e($values['nombre_tienda']) ?>" aria-describedby="nombre_tienda-help"><div class="form-text" id="nombre_tienda-help">Nombre comercial, hasta 40 caracteres. Ejemplo: Librería Central.</div></div>
            <div class="col-md-8"><label class="form-label" for="direcc_tienda">Dirección *</label><input class="form-control" id="direcc_tienda" name="direcc_tienda" maxlength="40" required value="<?= e($values['direcc_tienda']) ?>" aria-describedby="direcc_tienda-help"><div class="form-text" id="direcc_tienda-help">Calle y número, hasta 40 caracteres. Ejemplo: Av. Reforma 120.</div></div>
            <div class="col-md-4"><label class="form-label" for="ciudad">Ciudad *</label><input class="form-control" id="ciudad" name="ciudad" maxlength="15" required value="<?= e($values['ciudad']) ?>" aria-describedby="ciudad-help"><div class="form-text" id="ciudad-help">Nombre de la ciudad, hasta 15 caracteres.</div></div>
            <div class="col-md-3"><label class="form-label" for="estado">Estado *</label><input class="form-control" id="estado" name="estado" maxlength="2" required value="<?= e($values['estado']) ?>" aria-describedby="estado-help"><div class="form-text" id="estado-help">Abreviatura de 2 letras. Ejemplo: CA.</div></div>
            <div class="col-md-3"><label class="form-label" for="pais">País *</label><input class="form-control" id="pais" name="pais" maxlength="3" required value="<?= e($values['pais']) ?>" aria-describedby="pais-help"><div class="form-text" id="pais-help">Código de país de 3 letras. Ejemplo: MEX.</div></div>
            <div class="col-md-3"><label class="form-label" for="cod_postal">Código postal *</label><input class="form-control" id="cod_postal" name="cod_postal" maxlength="5" required value="<?= e($values['cod_postal']) ?>" aria-describedby="cod_postal-help"><div class="form-text" id="cod_postal-help">Hasta 5 caracteres. Ejemplo: 90210.</div></div>
            <div class="col-md-3"><label class="form-label" for="terminos">Términos *</label><input class="form-control" id="terminos" name="terminos" maxlength="6" required value="<?= e($values['terminos']) ?>" placeholder="Net 30" aria-describedby="terminos-help"><div class="form-text" id="terminos-help">Condición de pago, hasta 6 caracteres. Ejemplo: Net 30.</div></div>
        </div>
        <div class="d-flex gap-2"><button class="btn btn-primary" type="submit">Guardar tienda</button><a class="btn btn-light" href="index.php">Cancelar</a></div>
    </form>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
