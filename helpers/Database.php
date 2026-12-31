<?php
// Conexión PDO única (MySQL o SQLite)

require_once __DIR__ . '/../config.php';

class Database
{
    private static ?PDO $instance = null;

    /** @throws PDOException si no hay conexión; quien llama decide qué mostrar */
    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            self::$instance = DB_DRIVER === 'mysql'
                ? new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, $opciones)
                : new PDO('sqlite:' . DB_PATH, null, null, $opciones);
        }

        return self::$instance;
    }
}
