<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $localConfigPath = __DIR__ . '/database.local.php';
        $localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
        if (!is_array($localConfig)) {
            throw new RuntimeException('La configuración local de la base de datos debe devolver un arreglo.');
        }

        $host = getenv('DB_HOST') ?: ($localConfig['host'] ?? '127.0.0.1');
        $name = getenv('DB_NAME') ?: ($localConfig['name'] ?? 'dblibreria');
        $user = getenv('DB_USER') ?: ($localConfig['user'] ?? 'root');
        $password = getenv('DB_PASS') ?: ($localConfig['password'] ?? '');

        $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";

        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
