<?php
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_NAME = getenv('DB_NAME') ?: 'mars_estate';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// First request after deploying: bring the database up to date for the admin-editable
// content (config/cms_upgrade.php explains exactly what it changes). Runs once per
// upgrade version, then this is a single cheap lookup. Admin > Settings > Database
// Migration runs the same upgrade.
require_once __DIR__ . '/cms_upgrade.php';
try {
    $cms_upgrade_done = $pdo->query("SELECT `value` FROM site_settings WHERE `key` = 'cms_upgrade'")->fetchColumn();
    if ($cms_upgrade_done !== CMS_UPGRADE_VERSION) {
        cms_upgrade($pdo);
    }
} catch (PDOException $e) {
    error_log('cms_upgrade: ' . $e->getMessage());
}
