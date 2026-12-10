<?php
// The blue navigation bar. Items come from $nav_items, built in parts/header.php from
// CMS > Menus > Main Menu plus the plan categories ticked "Show in navbar" (Plans > Plan
// Categories). The first item gets the red pill; the quote button comes from Header Settings.
?>
<div class="category-bar">
	<div class="auto-container">
		<div class="category-bar_inner">
			<ul class="category-bar_list">
				<?php foreach ($nav_items as $nav_index => $nav_item):
					$nav_classes = trim(($nav_index === 0 ? 'category-bar_home' : '') . (nav_item_active($nav_item['url'], $current_page_key) ? ' active' : ''));
				?>
					<li<?php echo $nav_classes !== '' ? ' class="' . $nav_classes . '"' : ''; ?>><a href="<?php echo htmlspecialchars($nav_item['url']); ?>"><?php echo htmlspecialchars($nav_item['label']); ?></a></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?php echo htmlspecialchars($quote_link); ?>" class="category-bar_quote"><?php echo htmlspecialchars($quote_text); ?></a>
		</div>
	</div>
</div>
