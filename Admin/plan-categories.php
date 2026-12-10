<?php
	 require_once __DIR__ . '/config/dz.php';
	 require_once __DIR__ . '/config/helpers.php';

	 // Columns added by config/cms_upgrade.php (runs automatically after deploying).
	 $display_options = true;
	 try {
		 $pdo->query('SELECT show_on_home, show_in_nav, home_tagline FROM plan_categories LIMIT 1');
	 } catch (PDOException $e) {
		 $display_options = false;
	 }

	 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		 $name = trim($_POST['name'] ?? '');
		 $id = !empty($_POST['id']) ? (int) $_POST['id'] : null;
		 $tagline = trim($_POST['home_tagline'] ?? '');
		 $show_on_home = !empty($_POST['show_on_home']) ? 1 : 0;
		 $show_in_nav = !empty($_POST['show_in_nav']) ? 1 : 0;
		 $sort_order = (int) ($_POST['sort_order'] ?? 0);
		 if ($name !== '') {
			 if ($id) {
				 $old = $pdo->prepare('SELECT name FROM plan_categories WHERE id = ?');
				 $old->execute([$id]);
				 $old_name = $old->fetchColumn();
				 $slug = unique_slug($pdo, 'plan_categories', $name, $id);
				 $pdo->beginTransaction();
				 $pdo->prepare('UPDATE plan_categories SET name = ?, slug = ?, sort_order = ? WHERE id = ?')->execute([$name, $slug, $sort_order, $id]);
				 if ($display_options) {
					 $pdo->prepare('UPDATE plan_categories SET home_tagline = ?, show_on_home = ?, show_in_nav = ? WHERE id = ?')->execute([$tagline !== '' ? $tagline : null, $show_on_home, $show_in_nav, $id]);
				 }
				 // Plans store the category by name, so a rename has to carry them along.
				 if ($old_name !== false && $old_name !== $name) {
					 $pdo->prepare('UPDATE properties SET category = ? WHERE category = ?')->execute([$name, $old_name]);
				 }
				 $pdo->commit();
				 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Category "' . $name . '" saved.'];
			 } else {
				 $slug = unique_slug($pdo, 'plan_categories', $name);
				 $max = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), 0) m FROM plan_categories')->fetch()['m'];
				 $pdo->prepare('INSERT INTO plan_categories (name, slug, sort_order) VALUES (?, ?, ?)')->execute([$name, $slug, $max + 1]);
				 if ($display_options) {
					 $pdo->prepare('UPDATE plan_categories SET home_tagline = ?, show_on_home = ?, show_in_nav = ? WHERE id = ?')->execute([$tagline !== '' ? $tagline : null, $show_on_home, $show_in_nav, (int) $pdo->lastInsertId()]);
				 }
				 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Category "' . $name . '" added. Assign plans to it from Plans > Add/Edit Plan.'];
			 }
		 }
		 header('Location: plan-categories.php');
		 exit;
	 }

	 if (!empty($_GET['delete'])) {
		 $del = $pdo->prepare('DELETE FROM plan_categories WHERE id = ?');
		 $del->execute([(int) $_GET['delete']]);
		 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Category deleted.'];
		 header('Location: plan-categories.php');
		 exit;
	 }

	 $categories = $pdo->query(
		 "SELECT c.*, (SELECT COUNT(*) FROM properties p WHERE p.category = c.name) AS plan_count
		  FROM plan_categories c ORDER BY c.sort_order, c.name"
	 )->fetchAll();

	 if (isset($_SESSION['form_status_message'])) {
		 $form_status_message = $_SESSION['form_status_message'];
		 unset($_SESSION['form_status_message']);
	 }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- PAGE TITLE HERE -->
	<title><?php echo $DexignZoneSettings['site_level']['site_title'] ?></title>
	<?php include 'elements/meta.php';?>
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="<?php echo $DexignZoneSettings['site_level']['favicon']?>">
	<?php include 'elements/page-css.php'; ?>

</head>

<body>

    <?php include 'elements/pre-loader.php'; ?>

    <div id="main-wrapper">
        <?php include 'elements/nav-header.php'; ?>
		<?php include 'elements/chatbox.php'; ?>
        <?php include 'elements/header.php'; ?>
        <?php include 'elements/sidebar.php'; ?>

        <div class="content-body">
            <div class="container-fluid">
                <div class="page-titles">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="property-list.php">Plans</a></li>
						<li class="breadcrumb-item active"><a href="javascript:void(0)">Plan Categories</a></li>
					</ol>
                </div>

				<?php if (!empty($form_status_message)): ?>
					<div class="alert alert-<?php echo $form_status_message['type']; ?>"><?php echo htmlspecialchars($form_status_message['text']); ?></div>
				<?php endif; ?>

				<div class="clean-list-header">
					<h2>Plan Categories</h2>
					<a href="javascript:void(0)" id="toggle-add-category" class="clean-list-btn-add"><i class="fa fa-plus"></i>Add Category</a>
				</div>

				<?php if (!$display_options): ?>
					<div class="alert alert-warning">The homepage and navbar options need a database update. Open <a href="migrate.php">Settings &gt; Database Migration</a> and click Run Migration Now.</div>
				<?php endif; ?>

				<p class="text-muted mb-3">Each category ticked <strong>On homepage</strong> gets its own row of plans on the homepage (up to 8, newest and featured first), in the order below, with its homepage label shown above the name. Ticked <strong>In navbar</strong> puts it in the blue menu bar after House Plans. Renaming a category moves its plans with it.</p>

				<div class="clean-list-card mb-3" id="add-category-panel" style="display:none; padding:20px;">
					<form method="post" class="d-flex align-items-end gap-3 flex-wrap">
						<div>
							<label class="form-label">Category Name</label>
							<input type="text" name="name" class="form-control" placeholder="e.g. Bungalows" required>
						</div>
						<div>
							<label class="form-label">Homepage label <small class="text-muted">(small text above the name)</small></label>
							<input type="text" name="home_tagline" class="form-control" placeholder="e.g. New Collection">
						</div>
						<div class="form-check mb-2">
							<input type="checkbox" name="show_on_home" value="1" class="form-check-input" id="new-home" checked>
							<label class="form-check-label" for="new-home">On homepage</label>
						</div>
						<div class="form-check mb-2">
							<input type="checkbox" name="show_in_nav" value="1" class="form-check-input" id="new-nav" checked>
							<label class="form-check-label" for="new-nav">In navbar</label>
						</div>
						<button type="submit" class="btn btn-primary">Add Category</button>
					</form>
				</div>

				<div class="clean-list-card">
					<?php if (!$categories): ?>
						<div class="clean-list-empty">No categories yet.</div>
					<?php else: ?>
						<div class="table-responsive">
							<table class="clean-list-table">
								<thead>
									<tr>
										<th>Order</th>
										<th>Name</th>
										<th>Homepage label</th>
										<th>On homepage</th>
										<th>In navbar</th>
										<th>Plans</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($categories as $c): $form_id = 'cat-' . (int) $c['id']; ?>
										<tr>
											<td><input type="number" name="sort_order" form="<?php echo $form_id; ?>" class="form-control form-control-sm" value="<?php echo (int) $c['sort_order']; ?>" style="width:70px;" title="Lower numbers come first"></td>
											<td><input type="text" name="name" form="<?php echo $form_id; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($c['name']); ?>" style="min-width:160px;" required></td>
											<td><input type="text" name="home_tagline" form="<?php echo $form_id; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($c['home_tagline'] ?? ''); ?>" style="min-width:150px;" placeholder="optional"<?php echo $display_options ? '' : ' disabled'; ?>></td>
											<td class="text-center"><input type="checkbox" name="show_on_home" value="1" form="<?php echo $form_id; ?>" class="form-check-input" <?php echo !empty($c['show_on_home']) ? 'checked' : ''; ?><?php echo $display_options ? '' : ' disabled'; ?>></td>
											<td class="text-center"><input type="checkbox" name="show_in_nav" value="1" form="<?php echo $form_id; ?>" class="form-check-input" <?php echo !empty($c['show_in_nav']) ? 'checked' : ''; ?><?php echo $display_options ? '' : ' disabled'; ?>></td>
											<td><a href="property-list.php?category=<?php echo urlencode($c['name']); ?>"><?php echo (int) $c['plan_count']; ?></a></td>
											<td>
												<form method="post" id="<?php echo $form_id; ?>" class="d-inline"><input type="hidden" name="id" value="<?php echo (int) $c['id']; ?>"></form>
												<div class="clean-list-actions">
													<button type="submit" form="<?php echo $form_id; ?>" class="btn btn-sm btn-primary text-nowrap">Save</button>
													<a href="plan-categories.php?delete=<?php echo (int) $c['id']; ?>" class="delete-btn" title="Delete" onclick="return confirm('<?php echo (int) $c['plan_count'] > 0 ? 'This category still has ' . (int) $c['plan_count'] . ' plan(s). They will keep the category name but disappear from the homepage and navbar. ' : ''; ?>Delete this category?');"><i class="fa fa-trash"></i></a>
												</div>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>

				<script>
				document.getElementById('toggle-add-category').addEventListener('click', function () {
					var panel = document.getElementById('add-category-panel');
					panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
				});
				</script>
            </div>
        </div>

        <?php include 'elements/footer.php'; ?>
    </div>

    <?php include 'elements/page-js.php'; ?>

</body>

</html>
