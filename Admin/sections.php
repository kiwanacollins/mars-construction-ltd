<?php
	 require_once __DIR__ . '/config/dz.php';

	 $registry = require __DIR__ . '/config/section_registry.php';

	 $selected_page = $_GET['page'] ?? array_key_first($registry);
	 if (!isset($registry[$selected_page])) {
		 $selected_page = array_key_first($registry);
	 }

	 $page_sections = [];
	 foreach ($registry[$selected_page]['sections'] as $section_key => $section_def) {
		 if (empty($section_def['fields'])) {
			 continue;
		 }
		 $stmt = $pdo->prepare('SELECT * FROM page_sections WHERE page_key = ? AND section_key = ?');
		 $stmt->execute([$selected_page, $section_key]);
		 $page_sections[$section_key] = $stmt->fetch();
	 }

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
						<li class="breadcrumb-item"><a href="javascript:void(0)">Sections</a></li>
						<li class="breadcrumb-item active"><a href="javascript:void(0)"><?php echo htmlspecialchars($registry[$selected_page]['label']); ?></a></li>
					</ol>
                </div>

				<?php if (!empty($form_status_message)): ?>
					<div class="alert alert-<?php echo $form_status_message['type']; ?>"><?php echo htmlspecialchars($form_status_message['text']); ?></div>
				<?php endif; ?>

				<div class="clean-list-header">
					<h2><?php echo htmlspecialchars($registry[$selected_page]['label']); ?> Sections</h2>
					<form method="get" action="sections.php">
						<select name="page" class="form-select" onchange="this.form.submit()" style="min-width:220px;">
							<?php foreach ($registry as $key => $def): ?>
								<option value="<?php echo htmlspecialchars($key); ?>" <?php echo $selected_page === $key ? 'selected' : ''; ?>><?php echo htmlspecialchars($def['label']); ?></option>
							<?php endforeach; ?>
						</select>
					</form>
				</div>

				<div class="clean-list-card">
					<div class="table-responsive">
						<table class="clean-list-table">
							<thead>
								<tr>
									<th>Section</th>
									<th>Current Content</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ($registry[$selected_page]['sections'] as $section_key => $section_def): ?>
									<?php
										$has_fields = !empty($section_def['fields']);
										$text_url = 'section-edit.php?page=' . urlencode($selected_page) . '&key=' . urlencode($section_key);
										$items_url = !empty($section_def['items']) ? 'content-items.php?page=' . urlencode($selected_page) . '&group=' . urlencode($section_key) : null;
										$list_url = $items_url ?: ($section_def['edit_url'] ?? null);
										$list_label = !empty($section_def['items']) ? 'Manage ' . strtolower($section_def['items']['label']) : ($section_def['edit_url_label'] ?? 'Manage list');
										$primary_url = $has_fields ? $text_url : $list_url;
										$row = $page_sections[$section_key] ?? null;
										$defaults = $section_def['defaults'] ?? [];
										$is_custom = false;
										if ($row) {
											foreach ($section_def['fields'] ?? [] as $f) {
												if (trim((string) ($row[$f] ?? '')) !== '' && ($row[$f] ?? '') !== ($defaults[$f] ?? null)) {
													$is_custom = true;
													break;
												}
											}
										}
										$shown_heading = ($row['heading'] ?? '') ?: ($defaults['heading'] ?? ($defaults['subheading'] ?? ''));
									?>
									<tr>
										<td><a href="<?php echo htmlspecialchars($primary_url); ?>" class="clean-list-title"><?php echo htmlspecialchars($section_def['label']); ?></a></td>
										<td>
											<?php if ($has_fields): ?>
												<?php echo $shown_heading !== '' ? htmlspecialchars(mb_strimwidth($shown_heading, 0, 70, '...')) : '<span class="text-muted">&mdash;</span>'; ?>
											<?php else: ?>
												<span class="text-muted">Managed as a list &mdash; click to open</span>
											<?php endif; ?>
										</td>
										<td>
											<?php if ($has_fields): ?>
												<span class="clean-list-pill <?php echo $is_custom ? 'is-featured' : 'is-standard'; ?>"><?php echo $is_custom ? 'Customized' : 'Original text'; ?></span>
											<?php else: ?>
												<span class="clean-list-pill is-standard">List</span>
											<?php endif; ?>
										</td>
										<td>
											<div class="clean-list-actions">
												<?php if ($has_fields): ?>
													<a href="<?php echo htmlspecialchars($text_url); ?>" class="edit-btn" title="Edit text and photos"><i class="fa fa-pen"></i></a>
												<?php endif; ?>
												<?php if ($list_url): ?>
													<a href="<?php echo htmlspecialchars($list_url); ?>" class="btn btn-sm btn-outline-primary text-nowrap ms-1" title="<?php echo htmlspecialchars($list_label); ?>"><i class="fa fa-list me-1"></i><?php echo htmlspecialchars($list_label); ?></a>
												<?php endif; ?>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
            </div>
        </div>

        <?php include 'elements/footer.php'; ?>
    </div>

    <?php include 'elements/page-js.php'; ?>

</body>

</html>
