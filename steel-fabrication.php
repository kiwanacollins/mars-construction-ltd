<?php
$page_title = 'Steel Fabrication in Kampala, Uganda';
$meta_description = 'Steel fabrication in Kampala by Mars Construction: structural steel, roof trusses, gates, staircases, balustrades and security doors. Request a quote.';
$og_image = 'assets/images/steel/welding-steel-sections.jpg';
$home = false;
require_once __DIR__ . '/parts/header.php';

$form_status = $_SESSION['form_status'] ?? null;
unset($_SESSION['form_status']);

$phone = $site_settings['header_phone'] ?? '';
$whatsapp = $site_settings['header_whatsapp_url'] ?? '';

$steel_services = [
	['structural-steel-frame', 'Structural Steel Frames', 'Structural steel frame on a building site', 'Columns, beams and portal frames for warehouses, workshops, commercial buildings and extra floors. Members are cut and prepared in the workshop, then erected on site to the engineer\'s drawings.'],
	['steel-roof-trusses', 'Steel Roof Trusses', 'Steel roof trusses supporting a roof', 'Roof trusses and purlins for homes, churches, schools, halls and factories. Steel spans wide spaces with fewer internal supports and is not eaten by termites.'],
	['steel-gate', 'Metal Gates and Fencing', 'Steel and timber compound gate between brick pillars', 'Swing and sliding gates, pedestrian gates, perimeter fencing and wall spikes, made to the width of your entrance and the look of your house.'],
	['steel-staircase', 'Staircases and Balustrades', 'Steel staircase with horizontal railings and timber treads', 'Internal and external steel staircases, spiral stairs, balcony balustrades and handrails, including steel frames with timber treads.'],
	['steel-security-door', 'Security Doors and Window Grilles', 'Black steel security door set in a white brick wall', 'Steel doors, window frames and burglar proofing that protect your property without making it look like a cage.'],
	['custom-metalwork', 'Custom Metalwork', 'Metalworker grinding a steel part with sparks flying', 'Water tank stands, carports, canopies, mezzanine floors, shelving and one-off items built from your sketch or sample.'],
];

$steel_steps = [
	['Share your idea', 'Send us drawings, a photo or rough measurements, and tell us where the site is.'],
	['Measure and design', 'We confirm the dimensions and agree the design, steel sections and finish with you.'],
	['Receive your quote', 'You get a price for materials, fabrication, finishing and installation before work starts.'],
	['Fabricate and finish', 'The steel is cut, welded, ground smooth and protected against rust.'],
	['Install on site', 'We deliver, fix the work in place and check it with you.'],
];

$steel_faqs = [
	['How much does steel fabrication cost in Uganda?', 'The price depends on the size of the item, the thickness and type of steel, the amount of detail in the design, the finish and the distance to your site. Steel prices also change over time. Send us your measurements or drawings and we will give you a quote for your exact job.'],
	['What can you fabricate from steel?', 'Structural frames, roof trusses, gates, fences, staircases, balustrades, security doors, window grilles, carports, tank stands and custom items made to your drawing.'],
	['Are steel trusses better than timber trusses?', 'Steel trusses can span wider spaces, stay straight and are not attacked by termites. Timber can cost less on small, simple roofs. The right choice depends on your roof size, design and budget, and we can advise you once we have seen the plan.'],
	['How do you protect steel from rust?', 'Steel is cleaned and coated with an anti-rust primer before the finishing paint. For work exposed to constant moisture, galvanised steel is worth considering. Repainting scratched areas early will make any steelwork last longer.'],
	['How long does a fabrication job take?', 'A gate or a set of window grilles is a much shorter job than a warehouse frame. We give you a timeline together with your quote, once the size and design are agreed.'],
	['Do you work outside Kampala?', 'We are based in Kampala. Tell us where your site is and we will confirm delivery and installation when we quote.'],
];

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
		[
			'@type' => 'FAQPage',
			'mainEntity' => array_map(fn($f) => [
				'@type' => 'Question',
				'name' => $f[0],
				'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
			], $steel_faqs),
		],
	],
];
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
			<h1 class="steel-title">Steel Fabrication in Kampala, Uganda</h1>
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
									<img src="assets/images/steel/welding-steel-sections.jpg" width="800" height="1000" alt="Welder cutting steel box sections with sparks flying" />
								</div>
							</div>
							<div class="column col-lg-5 col-md-6 col-sm-6">
								<div class="story-three_image">
									<img src="assets/images/steel/welder-in-workshop.jpg" width="700" height="900" alt="Welder joining steel parts in a fabrication workshop" />
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="story-three_content-column col-lg-6 col-md-12 col-sm-12">
					<div class="story-three_content-outer">
						<div class="sec-title">
							<div class="sec-title_title">Steel Fabrication</div>
							<h2 class="sec-title_heading">Steelwork made to measure for your building</h2>
						</div>
						<div class="construction-hero_text">Mars Construction fabricates and installs steelwork for homes, businesses and institutions in Kampala and across Uganda, from a single compound gate to the roof structure of a warehouse.</div>
						<div class="construction-hero_text">Because we also build, your metalwork is planned together with the walls, roof and finishes around it. You deal with one team instead of chasing a separate welder when something doesn't fit.</div>
						<ul class="story-three_checklist">
							<li><i class="flaticon-checked"></i> Made to your measurements and drawings</li>
							<li><i class="flaticon-checked"></i> Fabrication and installation from one team</li>
						</ul>
						<div class="steel-actions">
							<a href="#steel-quote" class="btn-style-one construction-hero_btn steel-btn">Get A Steel Quote</a>
							<?php if ($whatsapp): ?><a href="<?php echo htmlspecialchars($whatsapp); ?>" class="steel-btn steel-btn--outline" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp Us</a><?php endif; ?>
						</div>
					</div>
				</div>

			</div>
		</div>
	</section>

	<!-- Services -->
	<section class="steel-section">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title">What We Fabricate</div>
				<h2 class="sec-title_heading">Our steel fabrication services</h2>
			</div>
			<div class="row clearfix">
				<?php foreach ($steel_services as [$img, $name, $alt, $text]): ?>
					<div class="col-lg-4 col-md-6 col-sm-12 steel-card_col">
						<div class="steel-card">
							<img src="assets/images/steel/<?php echo $img; ?>.jpg" width="800" height="600" loading="lazy" alt="<?php echo htmlspecialchars($alt); ?>">
							<div class="steel-card_body">
								<h3><?php echo htmlspecialchars($name); ?></h3>
								<p><?php echo htmlspecialchars($text); ?></p>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- Process -->
	<section class="steel-section steel-section--tinted">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title">How It Works</div>
				<h2 class="sec-title_heading">From your sketch to installed steel</h2>
			</div>
			<ol class="steel-steps">
				<?php foreach ($steel_steps as [$name, $text]): ?>
					<li>
						<h3><?php echo htmlspecialchars($name); ?></h3>
						<p><?php echo htmlspecialchars($text); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<!-- Buying guide -->
	<section class="steel-section">
		<div class="auto-container">
			<div class="steel-prose">
				<h2>Choosing a steel fabricator in Uganda</h2>
				<p>Two gates can look the same on the day they are fitted and behave very differently a few rainy seasons later. Before you accept any quote, ours included, check these four things.</p>
				<h3>Steel thickness</h3>
				<p>Ask which sections and what gauge will be used. Thinner steel is cheaper but bends, dents and sags more easily, especially on wide gates and long roof spans.</p>
				<h3>Weld quality</h3>
				<p>Joints should be continuous and ground smooth, with no gaps where water can collect.</p>
				<h3>Rust protection</h3>
				<p>Primer should go on clean steel before the top coat, including on the cut ends and the undersides you don't see.</p>
				<h3>A written quote</h3>
				<p>It should say what is included: materials, painting, transport, installation and any civil works such as gate pillars or foundations.</p>
				<p>Planning a full build? See our <a href="construction.php">general construction services</a> or browse our <a href="plans.php">house plans</a>.</p>
			</div>
		</div>
	</section>

	<!-- FAQ -->
	<section class="steel-section steel-section--tinted">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title">FAQ</div>
				<h2 class="sec-title_heading">Steel fabrication questions</h2>
			</div>
			<div class="pm-faq_wrap">
				<ul class="accordion-box">
					<?php foreach ($steel_faqs as $i => [$q, $a]): ?>
						<li class="accordion block<?php echo $i === 0 ? ' active-block' : ''; ?>">
							<div class="acc-btn<?php echo $i === 0 ? ' active' : ''; ?>"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div><?php echo htmlspecialchars($q); ?></div>
							<div class="acc-content<?php echo $i === 0 ? ' current' : ''; ?>">
								<div class="content">
									<div class="text"><?php echo htmlspecialchars($a); ?></div>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<!-- Quote form -->
	<section class="steel-section" id="steel-quote">
		<div class="auto-container">
			<div class="sec-title centered">
				<div class="sec-title_title">Get In Touch</div>
				<h2 class="sec-title_heading">Request a steel fabrication quote</h2>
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
							<textarea name="message" placeholder="What do you need made? Include rough measurements and the site location.*" required></textarea>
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
