<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../models/Titulo.php';

$model = new Titulo(Database::connect());
$id = inputString($_GET, 'id');
if ($id === '') {
    $id = inputString($_POST, 'id_titulo');
}
$title = $id === '' ? null : $model->getById($id);
if (!$title) {
    http_response_code(404);
    exit('No se encontró el título solicitado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();
    try {
        $model->delete($id);
        setFlash('success', 'El título se eliminó del catálogo.');
    } catch (PDOException $exception) {
        error_log($exception->getMessage());
        setFlash('danger', 'No se pudo eliminar el título.');
    }
    redirect('index.php');
}

$pageTitle = 'Eliminar título';
$activePage = 'titulos';
$basePath = '../../';
require __DIR__ . '/../../includes/header.php';
?>
<section class="card-panel"><div class="card-panel-header"><h2>Confirmar eliminación</h2></div><div class="card-panel-body">
    <p>¿Seguro que deseas eliminar el título <strong><?= e($title['titulo']) ?></strong> (código <?= e($id) ?>)? Esta acción no se puede deshacer.</p>
    <form method="post" action="eliminar.php">
        <?= csrfField() ?><input type="hidden" name="id_titulo" value="<?= e($id) ?>">
        <div class="d-flex gap-2"><button class="btn btn-danger" type="submit">Sí, eliminar</button><a class="btn btn-light" href="index.php">Cancelar</a></div>
    </form>
</div></section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
