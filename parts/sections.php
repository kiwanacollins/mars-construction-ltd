<?php
/*
 * Helpers for admin-editable page content. Every public page reads its text and
 * images through these, so nothing visible is hard-coded in the page templates.
 */

function get_page_section($pdo, $page_key, $section_key) {
    static $cache = [];
    $ck = $page_key . '::' . $section_key;
    if (!array_key_exists($ck, $cache)) {
        $stmt = $pdo->prepare('SELECT * FROM page_sections WHERE page_key = ? AND section_key = ?');
        $stmt->execute([$page_key, $section_key]);
        $row = $stmt->fetch();
        $cache[$ck] = $row ?: null;
    }
    return $cache[$ck];
}

function section_registry() {
    static $registry = null;
    if ($registry === null) {
        $registry = require __DIR__ . '/../Admin/config/section_registry.php';
    }
    return $registry;
}

// A page section with the registry defaults filled in for anything the client hasn't set.
function section($pdo, $page_key, $section_key) {
    $row = get_page_section($pdo, $page_key, $section_key) ?: [];
    $defaults = section_registry()[$page_key]['sections'][$section_key]['defaults'] ?? [];
    foreach ($defaults as $field => $value) {
        if (!isset($row[$field]) || trim((string) $row[$field]) === '') {
            $row[$field] = $value;
        }
    }
    return $row;
}

// Uploaded files are stored relative to Admin/ (uploads/...); built-in images are
// stored relative to the site root (assets/...).
function media_url($path, $fallback = '') {
    $path = $path ?: $fallback;
    return strpos((string) $path, 'uploads/') === 0 ? 'Admin/' . $path : $path;
}

// Multi-line text as a list of non-empty paragraphs.
function text_paragraphs($text) {
    return array_values(array_filter(array_map('trim', preg_split('/\R+/', (string) $text)), 'strlen'));
}

// Repeatable items of a section (content_items table). Returns [] if the table
// hasn't been created yet, so a page never breaks before the migration has run.
function content_items($pdo, $page_key, $group_key) {
    try {
        $stmt = $pdo->prepare('SELECT * FROM content_items WHERE page_key = ? AND group_key = ? ORDER BY sort_order, id');
        $stmt->execute([$page_key, $group_key]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}
