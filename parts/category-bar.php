<?php
if (!isset($pdo)) {
    require_once __DIR__ . '/../Admin/config/db.php';
}
$plan_categories_bar = $pdo->query('SELECT * FROM plan_categories ORDER BY sort_order, name')->fetchAll();
$active_category = $_GET['category'] ?? '';
?>
<div class="category-bar">
	<div class="auto-container">
		<div class="category-bar_inner">
			<ul class="category-bar_list">
				<li class="category-bar_home<?php echo $current_page_key === 'index.php' ? ' active' : ''; ?>"><a href="index.php"><i class="fa-solid fa-house"></i>Home</a></li>
				<li class="category-bar_has-sub<?php echo $current_page_key === 'plans.php' ? ' active' : ''; ?>">
					<a href="plans.php"><i class="fa-solid fa-swatchbook"></i>House Plans</a>
					<?php if ($plan_categories_bar): ?>
						<button type="button" class="category-bar_toggle" aria-label="Show house plan categories" aria-expanded="false"><i class="fa-solid fa-angle-down"></i></button>
						<ul class="category-bar_sub">
							<li class="<?php echo ($current_page_key === 'plans.php' && $active_category === '') ? 'active' : ''; ?>"><a href="plans.php">All House Plans</a></li>
							<?php foreach ($plan_categories_bar as $cat): ?>
								<li class="<?php echo ($current_page_key === 'plans.php' && $active_category === $cat['name']) ? 'active' : ''; ?>"><a href="plans.php?category=<?php echo urlencode($cat['name']); ?>"><?php echo htmlspecialchars($cat['name']); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
				<li class="<?php echo $current_page_key === 'construction.php' ? 'active' : ''; ?>"><a href="construction.php"><i class="fa-solid fa-helmet-safety"></i>General Construction</a></li>
				<li class="<?php echo $current_page_key === 'property-management.php' ? 'active' : ''; ?>"><a href="property-management.php"><i class="fa-solid fa-building"></i>Property Management</a></li>
			</ul>
			<a href="contact.php" class="category-bar_quote"><i class="fa-regular fa-calendar-check"></i>Get A Quote</a>
		</div>
	</div>
</div>
<script>
(function () {
	var item = document.querySelector('.category-bar_has-sub');
	var toggle = item && item.querySelector('.category-bar_toggle');
	if (!toggle) return;
	function setOpen(open) {
		item.classList.toggle('open', open);
		toggle.setAttribute('aria-expanded', open);
	}
	toggle.addEventListener('click', function () {
		var open = !item.classList.contains('open');
		setOpen(open);
		if (!open) toggle.blur();
	});
	document.addEventListener('click', function (e) {
		if (!item.contains(e.target)) setOpen(false);
	});
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') { setOpen(false); document.activeElement.blur(); }
	});
})();
</script>
