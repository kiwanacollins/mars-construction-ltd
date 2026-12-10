<?php
// Makes one of a plan's existing photos its cover (the picture on cards and the homepage).
require_once __DIR__ . '/config/dz.php';

$id = (int) ($_GET['id'] ?? 0);
$property_id = (int) ($_GET['property_id'] ?? 0);

$stmt = $pdo->prepare("SELECT property_id FROM property_files WHERE id = ? AND file_type = 'image'");
$stmt->execute([$id]);
$owner = $stmt->fetchColumn();

if ($owner !== false) {
    $pdo->beginTransaction();
    $pdo->prepare('UPDATE property_files SET is_cover = 0 WHERE property_id = ?')->execute([$owner]);
    $pdo->prepare('UPDATE property_files SET is_cover = 1 WHERE id = ?')->execute([$id]);
    $pdo->commit();
    $property_id = (int) $owner;
}

header('Location: add-property.php?id=' . $property_id);
exit;
