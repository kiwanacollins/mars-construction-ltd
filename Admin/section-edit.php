<?php
	 require_once __DIR__ . '/config/dz.php';

	 $registry = require __DIR__ . '/config/section_registry.php';

	 $page_key = $_GET['page'] ?? '';
	 $section_key = $_GET['key'] ?? '';

	 if (!isset($registry[$page_key]['sections'][$section_key])) {
		 header('Location: sections.php');
		 exit;
	 }

	 $section_def = $registry[$page_key]['sections'][$section_key];
	 if (empty($section_def['fields'])) {
		 header('Location: ' . ($section_def['edit_url'] ?? 'sections.php?page=' . urlencode($page_key)));
		 exit;
	 }
	 require_once __DIR__ . '/config/helpers.php';
	 $defaults = $section_def['defaults'] ?? [];
	 $field_labels = ($section_def['labels'] ?? []) + [
		 'subheading' => 'Tagline <small class="text-muted">(small text above the heading)</small>',
		 'heading' => 'Heading',
		 'body' => 'Body Text',
		 'check1' => 'Checkmark Line 1',
		 'check2' => 'Checkmark Line 2',
		 'list1' => 'Checklist Item 1',
		 'list2' => 'Checklist Item 2',
		 'button_text' => 'Button Text',
		 'button_link' => 'Button Link',
		 'image' => 'Photo 1',
		 'image2' => 'Photo 2',
	 ];

	 $stmt = $pdo->prepare('SELECT * FROM page_sections WHERE page_key = ? AND section_key = ?');
	 $stmt->execute([$page_key, $section_key]);
	 $row = $stmt->fetch();
	 if (!$row) {
		 $row = ['heading' => '', 'subheading' => '', 'body' => '', 'image' => '', 'image2' => '', 'check1' => '', 'check2' => '', 'list1' => '', 'list2' => '', 'button_text' => '', 'button_link' => ''];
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
						<li class="breadcrumb-item"><a href="sections.php?page=<?php echo urlencode($page_key); ?>">Sections</a></li>
						<li class="breadcrumb-item active"><a href="javascript:void(0)"><?php echo htmlspecialchars($section_def['label']); ?></a></li>
					</ol>
                </div>

				<?php if (!empty($form_status_message)): ?>
					<div class="alert alert-<?php echo $form_status_message['type']; ?>"><?php echo htmlspecialchars($form_status_message['text']); ?></div>
				<?php endif; ?>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><?php echo htmlspecialchars($registry[$page_key]['label']); ?> &mdash; <?php echo htmlspecialchars($section_def['label']); ?></h4>
                            </div>
                            <div class="card-body">
								<form method="post" action="section-save.php" enctype="multipart/form-data">
									<input type="hidden" name="page_key" value="<?php echo htmlspecialchars($page_key); ?>">
									<input type="hidden" name="section_key" value="<?php echo htmlspecialchars($section_key); ?>">

									<?php
										// Text fields are pre-filled with what the site currently shows: the
										// saved text, or the page's default copy if nothing has been saved yet.
										$text_order = ['subheading', 'heading', 'body', 'check1', 'check2', 'list1', 'list2', 'button_text', 'button_link'];
									?>
									<div class="row">
										<?php foreach ($text_order as $field): ?>
											<?php if (!in_array($field, $section_def['fields'], true)) continue; ?>
											<?php $value = trim((string) ($row[$field] ?? '')) !== '' ? $row[$field] : ($defaults[$field] ?? ''); ?>
											<div class="mb-3 <?php echo in_array($field, ['heading', 'body', 'subheading'], true) ? 'col-12' : 'col-lg-6'; ?>">
												<label class="form-label"><?php echo $field_labels[$field]; ?></label>
												<?php if ($field === 'body'): ?>
													<textarea name="body" class="form-control" rows="5"><?php echo htmlspecialchars($value); ?></textarea>
												<?php else: ?>
													<input type="text" name="<?php echo $field; ?>" class="form-control" value="<?php echo htmlspecialchars($value); ?>">
												<?php endif; ?>
											</div>
										<?php endforeach; ?>
									</div>

									<?php if (in_array('image', $section_def['fields'], true) || in_array('image2', $section_def['fields'], true)): ?>
										<div class="row">
											<?php foreach (['image', 'image2'] as $field): ?>
												<?php if (!in_array($field, $section_def['fields'], true)) continue; ?>
												<?php $current = ($row[$field] ?? '') ?: ($defaults[$field] ?? ''); ?>
												<div class="mb-3 col-lg-6">
													<label class="form-label"><?php echo $field_labels[$field]; ?></label>
													<input type="hidden" name="existing_<?php echo $field; ?>" value="<?php echo htmlspecialchars($row[$field] ?? ''); ?>">
													<?php if ($current): ?><div class="mb-2"><img src="<?php echo htmlspecialchars(admin_media_url($current)); ?>" style="max-height:100px; border-radius:8px;" alt=""></div><?php endif; ?>
													<input type="file" name="<?php echo $field; ?>" class="form-control" accept="image/*">
												</div>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>

									<small class="text-muted d-block mb-3">Leave a photo upload empty to keep the current photo. Clearing a text field puts back the original wording.</small>

									<a href="sections.php?page=<?php echo urlencode($page_key); ?>" class="btn btn-outline-secondary">Cancel</a>
									<button type="submit" class="btn btn-primary">Save Section</button>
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
