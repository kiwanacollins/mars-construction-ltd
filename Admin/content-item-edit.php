<?php
	 require_once __DIR__ . '/config/dz.php';
	 require_once __DIR__ . '/config/helpers.php';
	 $registry = require __DIR__ . '/config/section_registry.php';

	 $page_key = $_GET['page'] ?? ($_POST['page_key'] ?? '');
	 $group_key = $_GET['group'] ?? ($_POST['group_key'] ?? '');
	 $section_def = $registry[$page_key]['sections'][$group_key] ?? null;
	 if (!$section_def || empty($section_def['items'])) {
		 header('Location: sections.php');
		 exit;
	 }
	 $items_def = $section_def['items'];
	 $fields = $items_def['fields'];
	 $item_labels = ($items_def['labels'] ?? []) + ['title' => 'Title', 'body' => 'Text', 'image' => 'Photo'];
	 $list_url = 'content-items.php?page=' . urlencode($page_key) . '&group=' . urlencode($group_key);

	 $item = null;
	 $id = (int) ($_GET['id'] ?? ($_POST['id'] ?? 0));
	 if ($id) {
		 $stmt = $pdo->prepare('SELECT * FROM content_items WHERE id = ? AND page_key = ? AND group_key = ?');
		 $stmt->execute([$id, $page_key, $group_key]);
		 $item = $stmt->fetch();
	 }
	 $is_edit = (bool) $item;
	 if (!$item) {
		 $item = ['id' => null, 'title' => '', 'body' => '', 'image' => ''];
	 }

	 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
		 $title = trim($_POST['title'] ?? '');
		 $body = trim($_POST['body'] ?? '');
		 if ($title === '') {
			 $_SESSION['form_status_message'] = ['type' => 'danger', 'text' => $item_labels['title'] . ' is required.'];
			 header('Location: content-item-edit.php?page=' . urlencode($page_key) . '&group=' . urlencode($group_key) . ($is_edit ? '&id=' . $id : ''));
			 exit;
		 }
		 $image = $item['image'];
		 if (in_array('image', $fields, true)) {
			 $uploaded = save_single_upload('image', 'content', ['jpg', 'jpeg', 'png', 'webp']);
			 if ($uploaded) {
				 $image = $uploaded;
			 } elseif (!empty($_POST['remove_image'])) {
				 $image = null;
			 }
		 }
		 if ($is_edit) {
			 $pdo->prepare('UPDATE content_items SET title = ?, body = ?, image = ? WHERE id = ?')
				 ->execute([$title, $body, $image, $id]);
			 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Item updated.'];
		 } else {
			 $max = $pdo->prepare('SELECT COALESCE(MAX(sort_order), -1) m FROM content_items WHERE page_key = ? AND group_key = ?');
			 $max->execute([$page_key, $group_key]);
			 $pdo->prepare('INSERT INTO content_items (page_key, group_key, title, body, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)')
				 ->execute([$page_key, $group_key, $title, $body, $image, (int) $max->fetch()['m'] + 1]);
			 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Item added.'];
		 }
		 header('Location: ' . $list_url);
		 exit;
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
						<li class="breadcrumb-item"><a href="<?php echo htmlspecialchars($list_url); ?>"><?php echo htmlspecialchars($section_def['label']); ?></a></li>
						<li class="breadcrumb-item active"><a href="javascript:void(0)"><?php echo $is_edit ? 'Edit Item' : 'Add Item'; ?></a></li>
					</ol>
                </div>

				<?php if (!empty($form_status_message)): ?>
					<div class="alert alert-<?php echo $form_status_message['type']; ?>"><?php echo htmlspecialchars($form_status_message['text']); ?></div>
				<?php endif; ?>

				<div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?php echo htmlspecialchars($section_def['label'] . ': ' . ($is_edit ? 'Edit Item' : 'Add Item')); ?></h4>
                            </div>
                            <div class="card-body">
								<form method="post" enctype="multipart/form-data">
									<input type="hidden" name="page_key" value="<?php echo htmlspecialchars($page_key); ?>">
									<input type="hidden" name="group_key" value="<?php echo htmlspecialchars($group_key); ?>">
									<?php if ($is_edit): ?><input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>"><?php endif; ?>
									<div class="mb-3">
										<label class="form-label"><?php echo htmlspecialchars($item_labels['title']); ?> <span class="text-danger">*</span></label>
										<input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($item['title']); ?>" required>
									</div>
									<?php if (in_array('body', $fields, true)): ?>
										<div class="mb-3">
											<label class="form-label"><?php echo htmlspecialchars($item_labels['body']); ?></label>
											<textarea name="body" class="form-control" rows="4"><?php echo htmlspecialchars($item['body'] ?? ''); ?></textarea>
										</div>
									<?php endif; ?>
									<?php if (in_array('image', $fields, true)): ?>
										<div class="mb-3">
											<label class="form-label"><?php echo htmlspecialchars($item_labels['image']); ?></label>
											<?php if (!empty($item['image'])): ?>
												<div class="mb-2"><img src="<?php echo htmlspecialchars(admin_media_url($item['image'])); ?>" style="max-height:120px; border-radius:8px;" alt=""></div>
												<div class="form-check mb-2">
													<input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
													<label class="form-check-label" for="remove_image">Remove this photo</label>
												</div>
											<?php endif; ?>
											<input type="file" name="image" class="form-control" accept="image/*">
											<small class="text-muted">Leave empty to keep the current photo.</small>
										</div>
									<?php endif; ?>
									<a href="<?php echo htmlspecialchars($list_url); ?>" class="btn btn-outline-secondary">Cancel</a>
									<button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Save Changes' : 'Add Item'; ?></button>
								</form>
							</div>
                        </div>
					</div>
				</div>
            </div>
        </div>

        <?php include 'elements/footer.php'; ?>
    </div>

    <?php include 'elements/page-js.php'; ?>

</body>

</html>
