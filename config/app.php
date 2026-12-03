<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit('La solicitud expiró. Recarga la página e inténtalo de nuevo.');
    }
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return is_array($flash) ? $flash : null;
}

function inputString(array $input, string $field): string
{
    $value = $input[$field] ?? '';

    return is_string($value) || is_numeric($value) ? trim((string) $value) : '';
}

function textLength(string $value): int
{
    $count = preg_match_all('/./us', $value, $matches);

    return $count === false ? PHP_INT_MAX : $count;
}

function validateTienda(array $input): array
{
    $fields = [
        'id_tienda' => 4,
        'nombre_tienda' => 40,
        'direcc_tienda' => 40,
        'ciudad' => 15,
        'estado' => 2,
        'pais' => 3,
        'cod_postal' => 5,
        'terminos' => 6,
    ];
    $values = [];
    $errors = [];
    $requiredMissing = false;

    foreach ($fields as $field => $maxLength) {
        $value = inputString($input, $field);
        $values[$field] = $value;
        if ($value === '') {
            $requiredMissing = true;
        }
        if (textLength($value) > $maxLength) {
            $errors[] = 'El campo "' . $field . '" supera el máximo de ' . $maxLength . ' caracteres.';
        }
    }
    if ($requiredMissing) {
        $errors[] = 'Todos los campos de la tienda son obligatorios.';
    }

    return [$values, $errors];
}

function validateTitulo(array $input): array
{
    $fields = [
        'id_titulo' => 6,
        'titulo' => 60,
        'tipo' => 15,
        'id_pub' => 4,
        'notas' => 255,
    ];
    $values = [];
    $errors = [];
    $requiredMissing = false;

    foreach ($fields as $field => $maxLength) {
        $value = inputString($input, $field);
        $values[$field] = $value;
        if ($field !== 'notas' && $value === '') {
            $requiredMissing = true;
        }
        if (textLength($value) > $maxLength) {
            $errors[] = 'El campo "' . $field . '" supera el máximo de ' . $maxLength . ' caracteres.';
        }
    }
    if ($requiredMissing) {
        $errors[] = 'Completa todos los campos obligatorios.';
    }

    $values['precio'] = inputString($input, 'precio');
    if ($values['precio'] !== '' && (!is_numeric($values['precio']) || (float) $values['precio'] < 0)) {
        $errors[] = 'El precio debe ser un número igual o mayor que cero.';
    }

    $values['avance'] = inputString($input, 'avance');
    if ($values['avance'] !== '' && (!is_numeric($values['avance']) || (float) $values['avance'] < 0)) {
        $errors[] = 'El avance debe ser un número igual o mayor que cero.';
    }

    $values['total_ventas'] = inputString($input, 'total_ventas');
    if ($values['total_ventas'] !== '' && (!ctype_digit($values['total_ventas']) || (int) $values['total_ventas'] < 0)) {
        $errors[] = 'Las ventas deben ser un número entero igual o mayor que cero.';
    }

    $date = inputString($input, 'fecha_pub');
    $parsedDate = DateTime::createFromFormat('Y-m-d', $date);
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) {
        $errors[] = 'La fecha de publicación no es válida.';
    }
    $values['fecha_pub'] = $date;
    $values['contrato'] = isset($input['contrato']) && $input['contrato'] === '1' ? '1' : '0';

    return [$values, $errors];
}
