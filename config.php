<?php
declare(strict_types=1);

/*
 |--------------------------------------------------------------------------
 | DIT Application Portal configuration
 |--------------------------------------------------------------------------
 | DB_DRIVER is "pgsql" for PostgreSQL or "mysql" for MySQL/MariaDB.
 | The default below uses the user-owned PostgreSQL cluster on port 5433.
 | See README.md for setup and start/stop commands.
 */

define('APP_NAME', 'DIT Application Portal');
define('DB_DRIVER', 'pgsql');
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '5433');
define('DB_NAME', 'dit_applications');
define('DB_USER', 'dit_app');
define('DB_PASS', '');

// Default admin login: admin / admin123 (change these before deployment).
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD_HASH', '$2y$12$JBtgCEYT3Nb4l57L90ffnuM1SPikomBpTMoLTIDs6ZgBhXpOdpPaO');

define('UPLOAD_DIR', __DIR__ . '/uploads/photos');
define('UPLOAD_URL', 'uploads/photos');
define('MAX_PHOTO_BYTES', 2 * 1024 * 1024);

date_default_timezone_set('Africa/Dar_es_Salaam');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/includes/functions.php';

/**
 * Lazily connect to the configured database so the public form can still
 * render if the database server has not been started yet.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = DB_DRIVER === 'pgsql'
        ? sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME)
        : sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO(
            $dsn,
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $exception) {
        $server = DB_DRIVER === 'pgsql' ? 'PostgreSQL' : 'MySQL/MariaDB';
        $schema = DB_DRIVER === 'pgsql' ? 'database.pgsql.sql' : 'database.sql';

        http_response_code(500);
        exit(
            '<div style="font-family:sans-serif;max-width:680px;margin:4rem auto;line-height:1.6">'
            . '<h1>Database connection failed</h1>'
            . '<p>Start ' . $server . ', create the <strong>' . e(DB_NAME) . '</strong> database and import <strong>' . $schema . '</strong>.</p>'
            . '<p>Then check the database settings in <strong>config.php</strong>.</p>'
            . '</div>'
        );
    }

    return $pdo;
}
