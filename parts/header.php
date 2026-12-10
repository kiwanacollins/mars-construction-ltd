<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (!isset($pdo)) {
    require_once __DIR__ . '/../Admin/config/db.php';
}
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/sections.php';

$site_settings = [];
foreach ($pdo->query('SELECT `key`, `value` FROM site_settings') as $row) {
    $site_settings[$row['key']] = $row['value'];
}

// Site navigation: CMS > Menus > Main Menu (top-level items, in order). Plan categories
// ticked "Show in navbar" (Plans > Plan Categories) are slotted in right after the item
// that links to plans.php. The same list feeds the blue bar and the mobile menu.
$current_page_key = basename($_SERVER['SCRIPT_NAME']);
$nav_items = [];
try {
    $menu_rows = $pdo->query('SELECT label, url FROM menu_items WHERE parent_id IS NULL OR parent_id = 0 ORDER BY sort_order, id')->fetchAll();
} catch (PDOException $e) {
    $menu_rows = [];
}
try {
    $nav_categories = $pdo->query('SELECT name FROM plan_categories WHERE show_in_nav = 1 ORDER BY sort_order, name')->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    // Not migrated yet: keep the original navbar (every category except Modern Villas).
    $nav_categories = array_values(array_diff($pdo->query('SELECT name FROM plan_categories ORDER BY sort_order, name')->fetchAll(PDO::FETCH_COLUMN), ['Modern Villas']));
}
$nav_categories_placed = false;
foreach ($menu_rows as $row) {
    $nav_items[] = ['label' => $row['label'], 'url' => $row['url']];
    if (!$nav_categories_placed && preg_match('#(^|/)plans\.php$#', (string) $row['url'])) {
        foreach ($nav_categories as $cat_name) {
            $nav_items[] = ['label' => $cat_name, 'url' => 'plans.php?category=' . urlencode($cat_name)];
        }
        $nav_categories_placed = true;
    }
}

// True when a menu link points at the page being viewed (category links compare the ?category too).
function nav_item_active($url, $current_page_key) {
    $parts = parse_url((string) $url);
    $page = basename($parts['path'] ?? '') ?: 'index.php';
    if ($page !== $current_page_key) {
        return false;
    }
    parse_str($parts['query'] ?? '', $query);
    return ($query['category'] ?? '') === ($_GET['category'] ?? '');
}

$brand_name = trim($site_settings['header_brand_name'] ?? '') ?: 'Mars Construction';
$brand_words = preg_split('/\s+/', $brand_name, 2);
$site_logo = media_url($site_settings['header_logo'] ?? '', 'assets/images/Mars-web-Logo.svg');
$quote_text = trim($site_settings['header_quote_text'] ?? '') ?: 'Get A Quote';
$quote_link = trim($site_settings['header_quote_link'] ?? '') ?: 'contact.php';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title><?php
	if (!empty($home)) {
		echo htmlspecialchars($brand_name);
	} elseif (isset($page_title)) {
		echo htmlspecialchars($page_title . ' | ' . $brand_name);
	} else {
		echo htmlspecialchars($brand_name);
	}
?></title>
<?php if (!empty($meta_description)): ?>
<meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo htmlspecialchars(($page_title ?? $brand_name) . ' | ' . $brand_name); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($meta_description); ?>">
<?php if (!empty($og_image)): ?><meta property="og:image" content="<?php echo htmlspecialchars('https://' . ($_SERVER['HTTP_HOST'] ?? '') . '/' . $og_image); ?>">
<?php endif; ?>
<?php endif; ?>

<!-- Icon webfonts, preloaded. A browser normally won't request a font until it has parsed the
     CSS *and* laid out an element using it, which delayed these by ~3s after their stylesheet
     had already arrived - leaving the nav bar with blank icon circles and a wrapped, broken
     pill for several seconds. Preloading starts the download immediately, in parallel with CSS.
     fa-solid-900 covers the nav/category-bar icons, fa-brands-400 the WhatsApp mark. -->
<link rel="preload" href="assets/fonts/fa-solid-900.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/fa-brands-400.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/fa-regular-400.woff2" as="font" type="font/woff2" crossorigin>

<!-- Stylesheets -->
<link href="assets/css/bootstrap.css" rel="stylesheet">
<!-- These were previously loaded via @import inside style.css, which forces the browser to
     download and parse style.css before it can even discover them - a serial waterfall that
     caused a ~1.5s unstyled flash on load. Linked directly here so the browser fetches them
     all in parallel instead. Order matches the original @import order (style.css's own rules,
     linked right after, still win where specificity ties). -->
<link href="assets/css/global.css" rel="stylesheet">
<link href="assets/css/header.css" rel="stylesheet">
<link href="assets/css/footer.css" rel="stylesheet">
<link href="assets/css/animate.css" rel="stylesheet">
<link href="assets/css/jquery-ui.css" rel="stylesheet">
<link href="assets/css/swiper.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.css" rel="stylesheet">
<link href="assets/css/custom-animate.css" rel="stylesheet">
<link href="assets/css/magnific-popup.css" rel="stylesheet">
<link href="assets/css/flaticon_palace-icons.css" rel="stylesheet">
<link href="assets/css/odometer-theme-default.css" rel="stylesheet">
<link href="assets/css/jquery.bootstrap-touchspin.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
<link href="assets/css/responsive.css" rel="stylesheet">
<link href="assets/css/brand-overrides.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/brand-overrides.css'); ?>" rel="stylesheet">

<?php
$pbstmt = $pdo->prepare('SELECT image FROM page_title_backgrounds WHERE page_key = ?');
$pbstmt->execute([$current_page_key]);
$page_title_bg = $pbstmt->fetchColumn();
?>
<?php if ($page_title_bg): ?>
<style>.page-title{ background-image:url('<?php echo htmlspecialchars(media_url($page_title_bg)); ?>'); background-size:cover; background-position:center; }</style>
<?php endif; ?>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="assets/images/Mars-Logo.png" type="image/x-icon">
<link rel="icon" href="assets/images/Mars-Logo.png" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->
</head>

<body>

<div class="page-wrapper">

	<!-- Main Header -->
	<header class="main-header<?php echo empty($home) ? ' header-style-four' : ''; ?>">

		<!-- Header Lower -->
		<div class="header-lower">
			<div class="auto-container">
				<div class="inner-container">
					<div class="d-flex justify-content-between align-items-center flex-wrap">

						<!-- Logo Box -->
						<div class="logo-box">
							<div class="logo"><a href="index.php"><img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($brand_name); ?>"></a></div>
						</div>
						<!-- End Logo Box -->

						<!-- Nav Outer -->
						<div class="nav-outer d-flex align-items-center flex-wrap">
							<a href="index.php" class="header-brandname"><?php echo htmlspecialchars($brand_words[0]); ?><?php if (isset($brand_words[1])): ?> <span><?php echo htmlspecialchars($brand_words[1]); ?></span><?php endif; ?></a>
						</div>
						<!-- End Nav Outer -->

						<!-- Outer Box -->
						<div class="outer-box d-flex align-items-center flex-wrap">

							<!-- Header Options Box -->
							<div class="header-options_box d-flex align-items-center">

								<!-- Contact Icons -->
								<?php if (!empty($site_settings['header_phone'])): ?>
									<a href="tel:<?php echo htmlspecialchars($site_settings['header_phone']); ?>" class="header-contact-icon" title="Call Us"><i class="fa-solid fa-phone"></i></a>
								<?php endif; ?>
								<?php if (!empty($site_settings['header_video_url'])): ?>
									<a href="<?php echo htmlspecialchars($site_settings['header_video_url']); ?>" class="header-contact-icon" title="Video Call" target="_blank" rel="noopener"><i class="fa-solid fa-video"></i></a>
								<?php endif; ?>
								<?php if (!empty($site_settings['header_whatsapp_url'])): ?>
									<a href="<?php echo htmlspecialchars($site_settings['header_whatsapp_url']); ?>" class="header-contact-icon header-contact-icon--whatsapp" title="WhatsApp" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i></a>
								<?php endif; ?>

								<!-- Search Btn -->
								<div class="search-box-btn search-box-outer"><span class="icon"><img src="assets/images/icons/search.svg" alt="" /></span></div>

								<!-- Nav Btn -->
								<div class="nav-btn navSidebar-button">
									<i class="fa-solid fa-cart-shopping"></i>
									<?php if (cart_count() > 0): ?><span class="cart-count-badge"><?php echo cart_count(); ?></span><?php endif; ?>
								</div>

							</div>

							<!-- Mobile Navigation Toggler -->
							<div class="mobile-nav-toggler"><span class="icon flaticon-menu"></span></div>
						</div>
						<!-- End Outer Box -->

					</div>
				</div>
			</div>
		</div>
		<!-- End Header Lower -->

		<!-- Mobile Menu  -->
		<div class="mobile-menu">
			<div class="menu-backdrop"></div>
			<div class="close-btn"><span class="icon flaticon-close-1"></span></div>

			<nav class="menu-box">
				<div class="nav-logo"><a href="index.php"><img src="<?php echo htmlspecialchars($site_logo); ?>" alt="<?php echo htmlspecialchars($brand_name); ?>"></a></div>
				<div class="menu-outer">
					<div class="navbar-collapse collapse clearfix">
						<ul class="navigation clearfix">
							<?php foreach ($nav_items as $nav_item): ?>
								<li<?php echo nav_item_active($nav_item['url'], $current_page_key) ? ' class="current"' : ''; ?>><a href="<?php echo htmlspecialchars($nav_item['url']); ?>"><?php echo htmlspecialchars($nav_item['label']); ?></a></li>
							<?php endforeach; ?>
							<li><a href="<?php echo htmlspecialchars($quote_link); ?>"><?php echo htmlspecialchars($quote_text); ?></a></li>
						</ul>
					</div>
				</div>
			</nav>
		</div>
		<!-- End Mobile Menu -->

	</header>
	<?php require_once __DIR__ . '/category-bar.php'; ?>
