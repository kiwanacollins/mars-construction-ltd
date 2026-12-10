<?php
require_once __DIR__ . '/Admin/config/db.php';
require_once __DIR__ . '/parts/sections.php';

// All text, images and lists on this page are edited in Admin > Sections > Steel Fabrication.
$seo = section($pdo, 'steel-fabrication', 'seo');
$intro = section($pdo, 'steel-fabrication', 'intro');
$services_sec = section($pdo, 'steel-fabrication', 'services');
$process_sec = section($pdo, 'steel-fabrication', 'process');
$guide_sec = section($pdo, 'steel-fabrication', 'guide');
$faqs_sec = section($pdo, 'steel-fabrication', 'faqs');
$quote_sec = section($pdo, 'steel-fabrication', 'quote');

$steel_services = content_items($pdo, 'steel-fabrication', 'services');
$steel_steps = content_items($pdo, 'steel-fabrication', 'process');
$steel_guide = content_items($pdo, 'steel-fabrication', 'guide');
$steel_faqs = content_items($pdo, 'steel-fabrication', 'faqs');

$page_title = $seo['heading'];
$meta_description = $seo['body'];
$og_image = media_url($intro['image']);
$home = false;
require_once __DIR__ . '/parts/header.php';

$form_status = $_SESSION['form_status'] ?? null;
unset($_SESSION['form_status']);

$phone = $site_settings['header_phone'] ?? '';
$whatsapp = $site_settings['header_whatsapp_url'] ?? '';

$schema = [
	'@context' => 'https://schema.org',
	'@graph' => [
		[
			'@type' => 'Service',
			'name' => 'Steel Fabrication',
			'serviceType' => 'Steel fabrication and installation',
			'description' => $meta_description,
			'areaServed' => ['@type' => 'Country', 'name' => 'Uganda'],
			'provider' => array_filter([
				'@type' => 'GeneralContractor',
				'name' => 'Mars Construction',
				'telephone' => $site_settings['footer_phone'] ?? null,
				'email' => $site_settings['footer_email'] ?? null,
				'address' => $site_settings['footer_address'] ?? null,
			]),
		],
		$steel_faqs ? [
			'@type' => 'FAQPage',
			'mainEntity' => array_map(fn($f) => [
				'@type' => 'Question',
				'name' => $f['title'],
				'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['body']],
			], $steel_faqs),
		] : null,
	],
];
$schema['@graph'] = array_values(array_filter($schema['@graph']));
?>
	<!-- End Main Header -->
	<script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>

	<!-- Page Title -->
	<section class="page-title">
		<div class="page-title_cloud" style="background-image:url(assets/images/icons/cloud.png)"></div>
		<div class="page-title_cloud-two" style="background-image:url(assets/images/icons/cloud-1.png)"></div>
		<div class="page-title_pattern" style="background-image:url(assets/images/background/pattern-3.png)"></div>
		<div class="page-title_gradient"></div>
		<div class="auto-container">
			<h1 class="steel-title"><?php echo htmlspecialchars($seo['heading']); ?></h1>
		</div>
	</section>
	<!-- End Page Title -->

	<!-- Intro -->
	<section class="story-three construction-hero">
		<div class="auto-container">
			<div class="row clearfix">

				<div class="story-three_image-column col-lg-6 col-md-12 col-sm-12">
					<div class="story-three_image-outer">
						<div class="story-three_pattern" style="background-image:url(assets/images/background/pattern-1.png)"></div>
						<span class="story-three_color construction-hero_color"></span>
						<div class="row clearfix">
							<div class="column col-lg-7 col-md-6 col-sm-6">
								<div class="story-three_image">
									<img src="<?php echo htmlspecialchars(media_url($intro['image'])); ?>" alt="<?php echo htmlspecialchars($intro['subheading']); ?>" />
								</div>
							</div>
							<div class="column col-lg-5 col-md-6 col-sm-6">
								<div class="story-three_image">
									<img src="<?php echo htmlspecialchars(media_url($intro['image2'])); ?>" alt="<?php echo htmlspecialchars($intro['heading']); ?>" />
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="story-three_content-column col-lg-6 col-md-12 col-sm-12">
					<div class="story-three_content-outer">
						<div class="sec-title">
							<div class="sec-title_title"><?php echo htmlspecialchars($intro['subheading']); ?></div>
							<h2 class="sec-title_heading"><?php echo htmlspecialchars($intro['heading']); ?></h2>
						</div>
						<?php foreach (text_paragraphs($intro['body']) as $para): ?>
							<div class="construction-hero_text"><?php echo htmlspecialchars($para); ?></div>
						<?php endforeach; ?>
						<ul class="story-three_checklist">
							<?php foreach (array_filter([$intro['check1'] ?? '', $intro['check2'] ?? '']) as $check): ?>
								<li><i class="flaticon-checked"></i> <?php echo htmlspecialchars($check); ?></li>
							<?php endforeach; ?>
						</ul>
						<div class="steel-actions">
							<a href="#steel-quote" class="btn-style-one construction-hero_btn steel-btn"><?php echo htmlspecialchars($intro['button_text']); ?></a>
							<?php if ($whatsapp): ?><a href="<?php echo htmlspecialchars($whatsapp); ?>" class="steel-btn steel-btn--outline" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a><?php endif; ?>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<?php if ($steel_services): ?>
	<!-- Services -->
	<section class="steel-section">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title"><?php echo htmlspecialchars($services_sec['subheading']); ?></div>
				<h2 class="sec-title_heading"><?php echo htmlspecialchars($services_sec['heading']); ?></h2>
			</div>
			<div class="row clearfix">
				<?php foreach ($steel_services as $item): ?>
					<div class="col-lg-4 col-md-6 col-sm-12 steel-card_col">
						<div class="steel-card">
							<?php if ($item['image']): ?><img src="<?php echo htmlspecialchars(media_url($item['image'])); ?>" width="800" height="600" loading="lazy" alt="<?php echo htmlspecialchars($item['title']); ?>"><?php endif; ?>
							<div class="steel-card_body">
								<h3><?php echo htmlspecialchars($item['title']); ?></h3>
								<p><?php echo htmlspecialchars($item['body']); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<?php if ($steel_steps): ?>
	<!-- Process -->
	<section class="steel-section steel-section--tinted">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title"><?php echo htmlspecialchars($process_sec['subheading']); ?></div>
				<h2 class="sec-title_heading"><?php echo htmlspecialchars($process_sec['heading']); ?></h2>
			</div>
			<ol class="steel-steps">
				<?php foreach ($steel_steps as $item): ?>
					<li>
						<h3><?php echo htmlspecialchars($item['title']); ?></h3>
						<p><?php echo htmlspecialchars($item['body']); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>
	<?php endif; ?>

	<!-- Buying guide -->
	<section class="steel-section">
		<div class="auto-container">
			<div class="steel-prose">
				<h2><?php echo htmlspecialchars($guide_sec['heading']); ?></h2>
				<?php foreach (text_paragraphs($guide_sec['body']) as $para): ?>
					<p><?php echo htmlspecialchars($para); ?></p>
				<?php endforeach; ?>
				<?php foreach ($steel_guide as $item): ?>
					<h3><?php echo htmlspecialchars($item['title']); ?></h3>
					<p><?php echo htmlspecialchars($item['body']); ?></p>
				<?php endforeach; ?>
				<?php if (!empty($guide_sec['list1'])): ?>
					<p><?php echo htmlspecialchars($guide_sec['list1']); ?>
						<?php if (!empty($guide_sec['button_text'])): ?><a href="<?php echo htmlspecialchars($guide_sec['button_link'] ?: '#'); ?>"><?php echo htmlspecialchars($guide_sec['button_text']); ?></a>.<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php if ($steel_faqs): ?>
	<!-- FAQ -->
	<section class="steel-section steel-section--tinted">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title"><?php echo htmlspecialchars($faqs_sec['subheading']); ?></div>
				<h2 class="sec-title_heading"><?php echo htmlspecialchars($faqs_sec['heading']); ?></h2>
			</div>
			<div class="pm-faq_wrap">
				<ul class="accordion-box">
					<?php foreach ($steel_faqs as $i => $item): ?>
						<li class="accordion block<?php echo $i === 0 ? ' active-block' : ''; ?>">
							<div class="acc-btn<?php echo $i === 0 ? ' active' : ''; ?>"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div><?php echo htmlspecialchars($item['title']); ?></div>
							<div class="acc-content<?php echo $i === 0 ? ' current' : ''; ?>">
								<div class="content">
									<div class="text"><?php echo htmlspecialchars($item['body']); ?></div>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Quote form -->
	<section class="steel-section" id="steel-quote">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title"><?php echo htmlspecialchars($quote_sec['subheading']); ?></div>
				<h2 class="sec-title_heading"><?php echo htmlspecialchars($quote_sec['heading']); ?></h2>
				<?php if ($phone): ?><div class="steel-call">Prefer to talk? Call <a href="tel:<?php echo htmlspecialchars(str_replace(' ', '', $phone)); ?>"><?php echo htmlspecialchars($phone); ?></a></div><?php endif; ?>
			</div>
			<div class="message-form pm-inquiry_form">
				<?php if ($form_status === 'success'): ?>
					<div class="alert alert-success">Thank you. Your request has been sent.</div>
				<?php elseif ($form_status === 'error'): ?>
					<div class="alert alert-danger">Your request was not sent. Please check your name, email and message.</div>
				<?php endif; ?>
				<form method="post" action="send-message.php">
					<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
					<input type="hidden" name="subject" value="Steel fabrication quote">
					<input type="hidden" name="redirect" value="steel-fabrication.php">
					<div class="row clearfix">
						<div class="form-group col-lg-6 col-md-6 col-sm-12">
							<input type="text" name="name" placeholder="Name*" required>
						</div>
						<div class="form-group col-lg-6 col-md-6 col-sm-12">
							<input type="email" name="email" placeholder="Email*" required>
						</div>
						<div class="form-group col-12">
							<input type="tel" name="phone" placeholder="Phone Number*" required>
						</div>
						<div class="form-group col-12">
							<textarea name="message" placeholder="<?php echo htmlspecialchars($quote_sec['body']); ?>" required></textarea>
						</div>
						<div class="form-group col-12">
							<button type="submit" class="steel-btn">Send Request</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</section>

	<!-- Main Footer -->
<?php require_once __DIR__ . '/parts/footer.php'; ?>
