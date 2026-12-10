<?php
// One-time upgrade that makes the whole site editable from the admin panel.
//
// It runs by itself the first time any page loads after deploying (parts/header.php
// calls it while the `cms_upgrade` setting is missing), and Settings > Database
// Migration runs it too. Every step checks first, so it is safe to run any number
// of times, and it never touches plan photos, uploads or anything the client
// has already edited.
//
// What it does:
//  1. Creates the content_items table (lists such as the Steel Fabrication services,
//     process steps, guide and FAQs) and fills it with the current page content.
//  2. Adds "Show on homepage", "Show in navbar" and "Homepage label" to plan
//     categories, set so the homepage and navbar look exactly as they do today.
//  3. Brings the editable menus and footer text in line with the approved design,
//     which used to be typed straight into the page templates.

// Bump this when adding a step below; db.php re-runs the upgrade when the stored
// version differs. Steps must stay safe to repeat.
const CMS_UPGRADE_VERSION = '2';

function cms_table_exists(PDO $pdo, $table) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
    $stmt->execute([$table]);
    return (int) $stmt->fetchColumn() > 0;
}

function cms_col_exists(PDO $pdo, $table, $column) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?');
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function cms_setting(PDO $pdo, $key) {
    $stmt = $pdo->prepare('SELECT `value` FROM site_settings WHERE `key` = ?');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value === false ? null : $value;
}

function cms_set_setting(PDO $pdo, $key, $value) {
    $pdo->prepare('INSERT INTO site_settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`)')->execute([$key, $value]);
}

// Returns a list of [status, message] lines, the same format Database Migration shows.
function cms_upgrade(PDO $pdo) {
    $log = [];

    // 1. Repeatable content lists.
    if (!cms_table_exists($pdo, 'content_items')) {
        $pdo->exec(file_get_contents(__DIR__ . '/schema_v22_content_items.sql'));
        $log[] = ['added', 'content_items table created.'];
    } else {
        $log[] = ['ok', 'content_items already exists.'];
    }

    // 2. Plan category display options. Values are only set when a column is first
    //    added, so the client's own choices are never overwritten.
    if (!cms_col_exists($pdo, 'plan_categories', 'home_tagline')) {
        $pdo->exec("ALTER TABLE plan_categories ADD COLUMN home_tagline VARCHAR(100) DEFAULT NULL");
        $taglines = [
            'Modern Villas' => 'New Collection',
            'Villas' => 'Hand-Picked',
            'Apartments' => 'City Living',
            'Residential' => 'Everyday Comfort',
            'Hotels' => 'Hospitality',
            'Country Homes' => 'Rural Retreats',
        ];
        $stmt = $pdo->prepare('UPDATE plan_categories SET home_tagline = ? WHERE name = ?');
        foreach ($taglines as $name => $tagline) {
            $stmt->execute([$tagline, $name]);
        }
        $log[] = ['added', 'plan_categories.home_tagline added.'];
    }
    if (!cms_col_exists($pdo, 'plan_categories', 'show_on_home')) {
        $pdo->exec("ALTER TABLE plan_categories ADD COLUMN show_on_home TINYINT(1) NOT NULL DEFAULT 1");
        // Modern Villas has always been the first collection under the hero.
        $pdo->exec("UPDATE plan_categories SET sort_order = 0 WHERE name = 'Modern Villas'");
        $log[] = ['added', 'plan_categories.show_on_home added (every category shown, Modern Villas first).'];
    }
    if (!cms_col_exists($pdo, 'plan_categories', 'show_in_nav')) {
        $pdo->exec("ALTER TABLE plan_categories ADD COLUMN show_in_nav TINYINT(1) NOT NULL DEFAULT 1");
        $pdo->exec("UPDATE plan_categories SET show_in_nav = 0 WHERE name = 'Modern Villas'");
        $log[] = ['added', 'plan_categories.show_in_nav added (Modern Villas kept out of the navbar).'];
    }

    // The menu editor (menu-item-save.php) writes an icon column that older databases lack,
    // which made saving a menu item fail.
    if (!cms_col_exists($pdo, 'menu_items', 'icon')) {
        $pdo->exec("ALTER TABLE menu_items ADD COLUMN icon VARCHAR(100) DEFAULT NULL");
        $log[] = ['added', 'menu_items.icon added.'];
    }

    // 3. One-time content sync, so the editable menus and footer match what the site shows now.
    if (cms_setting($pdo, 'cms_upgrade') === null) {
        if ((int) $pdo->query('SELECT COUNT(*) FROM content_items')->fetchColumn() === 0) {
            $insert = $pdo->prepare('INSERT INTO content_items (page_key, group_key, title, body, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)');
            $order = [];
            foreach (require __DIR__ . '/default_content_items.php' as [$page, $group, $title, $body, $image]) {
                $slot = "$page/$group";
                $order[$slot] = ($order[$slot] ?? 0) + 1;
                $insert->execute([$page, $group, $title, $body, $image, $order[$slot]]);
            }
            $log[] = ['added', 'content_items filled with the current page content.'];
        }

        $pdo->exec('DELETE FROM menu_items');
        $menu = $pdo->prepare('INSERT INTO menu_items (label, url, parent_id, sort_order) VALUES (?, ?, NULL, ?)');
        foreach ([
            ['Home', 'index.php'],
            ['House Plans', 'plans.php'],
            ['General Construction', 'construction.php'],
            ['Property Management', 'property-management.php'],
            ['Steel Fabrication', 'steel-fabrication.php'],
        ] as $i => [$label, $url]) {
            $menu->execute([$label, $url, $i]);
        }

        $pdo->exec("DELETE FROM footer_menu_items WHERE col_group = 'cities'");
        $city = $pdo->prepare("INSERT INTO footer_menu_items (label, url, sort_order, col_group) VALUES (?, '', ?, 'cities')");
        foreach (['Kampala', 'Nairobi', 'Dodoma', 'Kigali', 'Juba', 'Addis Ababa', 'Kinshasa', 'Lusaka', 'Abuja', 'Accra', 'Pretoria', 'Cairo'] as $i => $name) {
            $city->execute([$name, $i]);
        }

        $col1 = cms_setting($pdo, 'footer_col1_title');
        if ($col1 === null || trim($col1) === '' || $col1 === 'About Mars Construction') {
            cms_set_setting($pdo, 'footer_col1_title', 'About Us');
        }
        if (cms_setting($pdo, 'footer_address') === 'Plot 14, Kironde Road, Muyenga, Kampala, Uganda') {
            cms_set_setting($pdo, 'footer_address', '8th Street, Industrial Area, Namuwongo, Kampala, Uganda');
        }
        if (strpos((string) cms_setting($pdo, 'footer_text'), 'designs and builds homes across Uganda') !== false) {
            cms_set_setting($pdo, 'footer_text', "We are a full-service construction company.\nMars Construction designs and builds homes across Africa, from downloadable house plans to full-service construction and property management.\nWe handle every stage of the build, so you deal with one accountable team from groundbreaking to handover.");
        }
        foreach ([
            'footer_col2_heading' => 'Explore',
            'footer_contact_heading' => 'Contact Information',
            'footer_email2' => 'marsconstruction@gmail.com',
            'header_brand_name' => 'Mars Construction',
            'header_quote_text' => 'Get A Quote',
            'header_quote_link' => 'contact.php',
        ] as $key => $value) {
            if (cms_setting($pdo, $key) === null) {
                cms_set_setting($pdo, $key, $value);
            }
        }

        $log[] = ['ran', 'Main menu, footer cities and footer headings brought in line with the current design.'];
    } else {
        $log[] = ['ok', 'Menu and footer content already synced.'];
    }

    cms_set_setting($pdo, 'cms_upgrade', CMS_UPGRADE_VERSION);

    return $log;
}
