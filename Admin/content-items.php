<?php
	 require_once __DIR__ . '/config/dz.php';
	 require_once __DIR__ . '/config/helpers.php';
	 $registry = require __DIR__ . '/config/section_registry.php';

	 // Generic list editor for the repeatable items a section declares with 'items'
	 // in config/section_registry.php (e.g. Steel Fabrication > service cards).
	 $page_key = $_GET['page'] ?? '';
	 $group_key = $_GET['group'] ?? '';
	 $section_def = $registry[$page_key]['sections'][$group_key] ?? null;
	 if (!$section_def || empty($section_def['items'])) {
		 header('Location: sections.php');
		 exit;
	 }
	 $items_def = $section_def['items'];
	 $item_labels = ($items_def['labels'] ?? []) + ['title' => 'Title', 'body' => 'Text', 'image' => 'Photo'];
	 $self = 'content-items.php?page=' . urlencode($page_key) . '&group=' . urlencode($group_key);

	 if (!empty($_GET['delete'])) {
		 $pdo->prepare('DELETE FROM content_items WHERE id = ? AND page_key = ? AND group_key = ?')
			 ->execute([(int) $_GET['delete'], $page_key, $group_key]);
		 $_SESSION['form_status_message'] = ['type' => 'success', 'text' => 'Item deleted.'];
		 header('Location: ' . $self);
		 exit;
	 }

	 // Move an item one place up or down by swapping sort positions with its neighbour.
	 if (!empty($_GET['move']) && in_array($_GET['dir'] ?? '', ['up', 'down'], true)) {
		 $rows = $pdo->prepare('SELECT id FROM content_items WHERE page_key = ? AND group_key = ? ORDER BY sort_order, id');
		 $rows->execute([$page_key, $group_key]);
		 $ids = array_map('intval', array_column($rows->fetchAll(), 'id'));
		 $pos = array_search((int) $_GET['move'], $ids, true);
		 $swap = $_GET['dir'] === 'up' ? $pos - 1 : $pos + 1;
		 if ($pos !== false && isset($ids[$swap])) {
			 [$ids[$pos], $ids[$swap]] = [$ids[$swap], $ids[$pos]];
			 $upd = $pdo->prepare('UPDATE content_items SET sort_order = ? WHERE id = ?');
			 foreach ($ids as $order => $id) {
				 $upd->execute([$order, $id]);
			 }
		 }
		 header('Location: ' . $self);
		 exit;
	 }

	 $stmt = $pdo->prepare('SELECT * FROM content_items WHERE page_key = ? AND group_key = ? ORDER BY sort_order, id');
	 $stmt->execute([$page_key, $group_key]);
	 $items = $stmt->fetchAll();

	 if (isset($_SESSION['form_status_message'])) {
		 $form_status_message = $_SESSION['form_status_message'];
		 unset($_SESSION['form_status_message']);
	 }
	 $has_image = in_array('image', $items_def['fields'], true);
	 $has_body = in_array('body', $items_def['fields'], true);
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
						<li class="breadcrumb-item"><a href="sections.php?page=<?php echo urlencode($page_key); ?>"><?php echo htmlspecialchars($registry[$page_key]['label']); ?></a></li>
						<li class="breadcrumb-item active"><a href="javascript:void(0)"><?php echo htmlspecialchars($section_def['label'] . ' - ' . $items_def['label']); ?></a></li>
					</ol>
                </div>

				<?php if (!empty($form_status_message)): ?>
					<div class="alert alert-<?php echo $form_status_message['type']; ?>"><?php echo htmlspecialchars($form_status_message['text']); ?></div>
				<?php endif; ?>

				<div class="clean-list-header">
					<h2><?php echo htmlspecialchars($section_def['label'] . ': ' . $items_def['label']); ?></h2>
					<a href="content-item-edit.php?page=<?php echo urlencode($page_key); ?>&group=<?php echo urlencode($group_key); ?>" class="clean-list-btn-add"><i class="fa fa-plus"></i>Add Item</a>
				</div>

				<div class="clean-list-card">
					<?php if (!$items): ?>
						<div class="clean-list-empty">Nothing here yet. This part of the page stays hidden until you add an item.</div>
					<?php else: ?>
						<div class="table-responsive">
							<table class="clean-list-table">
								<thead>
									<tr>
										<?php if ($has_image): ?><th><?php echo htmlspecialchars($item_labels['image']); ?></th><?php endif; ?>
										<th><?php echo htmlspecialchars($item_labels['title']); ?></th>
										<?php if ($has_body): ?><th><?php echo htmlspecialchars($item_labels['body']); ?></th><?php endif; ?>
										<th>Order</th>
										<th>Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($items as $n => $item): ?>
										<?php $edit = 'content-item-edit.php?page=' . urlencode($page_key) . '&group=' . urlencode($group_key) . '&id=' . (int) $item['id']; ?>
										<tr>
											<?php if ($has_image): ?>
												<td>
													<?php if ($item['image']): ?>
														<img src="<?php echo htmlspecialchars(admin_media_url($item['image'])); ?>" class="clean-list-thumb" alt="">
													<?php else: ?>
														<div class="clean-list-thumb d-flex align-items-center justify-content-center text-muted"><i class="fa fa-image"></i></div>
													<?php endif; ?>
												</td>
											<?php endif; ?>
											<td><a href="<?php echo htmlspecialchars($edit); ?>" class="clean-list-title"><?php echo htmlspecialchars($item['title']); ?></a></td>
											<?php if ($has_body): ?><td><?php echo htmlspecialchars(mb_strimwidth($item['body'] ?? '', 0, 70, '...')); ?></td><?php endif; ?>
											<td class="text-nowrap">
												<?php if ($n > 0): ?><a href="<?php echo htmlspecialchars($self . '&move=' . (int) $item['id'] . '&dir=up'); ?>" title="Move up"><i class="fa fa-arrow-up"></i></a><?php endif; ?>
												<?php if ($n < count($items) - 1): ?><a href="<?php echo htmlspecialchars($self . '&move=' . (int) $item['id'] . '&dir=down'); ?>" title="Move down" class="ms-2"><i class="fa fa-arrow-down"></i></a><?php endif; ?>
											</td>
											<td>
												<div class="clean-list-actions">
													<a href="<?php echo htmlspecialchars($edit); ?>" class="edit-btn" title="Edit"><i class="fa fa-pen"></i></a>
													<a href="<?php echo htmlspecialchars($self . '&delete=' . (int) $item['id']); ?>" class="delete-btn" title="Delete" onclick="return confirm('Delete this item?');"><i class="fa fa-trash"></i></a>
												</div>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					<?php endif; ?>
				</div>

				<p class="text-muted mt-3"><a href="sections.php?page=<?php echo urlencode($page_key); ?>">&larr; Back to <?php echo htmlspecialchars($registry[$page_key]['label']); ?> sections</a></p>
            </div>
        </div>

        <?php include 'elements/footer.php'; ?>
    </div>

    <?php include 'elements/page-js.php'; ?>

</body>

</html>
