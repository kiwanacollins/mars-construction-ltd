<?php $page_title = "Faq"; $home = false; ?>
<?php require_once __DIR__ . '/parts/header.php'; ?>
<?php require_once __DIR__ . '/parts/sections.php'; ?>
	<!-- End Main Header -->
	
	<!-- Page Title -->
    <section class="page-title">
		<div class="page-title_cloud" style="background-image:url(assets/images/icons/cloud.png)"></div>
		<div class="page-title_cloud-two" style="background-image:url(assets/images/icons/cloud-1.png)"></div>
		<div class="page-title_pattern" style="background-image:url(assets/images/background/pattern-3.png)"></div>
		<div class="page-title_gradient"></div>
        <div class="auto-container">
			<h2>Frequently Asked Questions</h2>
        </div>
    </section>
    <!-- End Page Title -->
	
	<!-- Faq Two -->
	<section class="faq-two">
		<div class="auto-container">
			<div class="row clearfix">
			
				<!-- Title Column -->
				<div class="faq-two_title-column col-lg-5 col-md-12 col-sm-12">
					<div class="faq-two_title-outer">
						<!-- Sec Title -->
						<div class="sec-title">
							<?php $sec = section($pdo, 'faq', 'intro'); ?>
							<div class="sec-title_title"><?php echo htmlspecialchars($sec['subheading']); ?></div>
							<h2 class="sec-title_heading"><?php echo htmlspecialchars($sec['heading']); ?></h2>
							<?php if (trim($sec['body']) !== ''): ?><div class="sec-title_text"><?php echo htmlspecialchars($sec['body']); ?></div><?php endif; ?>
						</div>
						<!-- Button Box -->
						<div class="faq-two_button">
							<a href="contact.php" class="theme-btn btn-style-one">
								<span class="btn-wrap">
									<span class="text-one">Contact us</span>
									<span class="text-two">Contact us</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				
				<!-- Accordion Column -->
				<div class="faq-two_accordion-column col-lg-7 col-md-12 col-sm-12">
					<div class="faq-two_accordion-outer">
						<!-- Accordion Box -->
						<ul class="accordion-box">
									
							<!-- Block -->
							<li class="accordion block active-block">
								<div class="acc-btn active"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div>What is the difference between a Realtor® & real estate?</div>
								<div class="acc-content current">
									<div class="content">
										<div class="text">Closing costs typically range from 2% to 5% of the home's purchase price. These costs include lender fees, title insurance, appraisal fees, attorney fees, and prepaid items like property taxes and homeowners insurance.</div>
									</div>
								</div>
							</li>
										
							<!-- Block -->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div>What factors should I consider when buying a home?</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Closing costs typically range from 2% to 5% of the home's purchase price. These costs include lender fees, title insurance, appraisal fees, attorney fees, and prepaid items like property taxes and homeowners insurance.</div>
									</div>
								</div>
							</li>
							
							<!-- Block -->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div>How much should I budget for purchasing a home?</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Closing costs typically range from 2% to 5% of the home's purchase price. These costs include lender fees, title insurance, appraisal fees, attorney fees, and prepaid items like property taxes and homeowners insurance.</div>
									</div>
								</div>
							</li>
							
							<!-- Block -->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div>What is a home appraisal, and why is it important?</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Closing costs typically range from 2% to 5% of the home's purchase price. These costs include lender fees, title insurance, appraisal fees, attorney fees, and prepaid items like property taxes and homeowners insurance.</div>
									</div>
								</div>
							</li>
							
							<!-- Block -->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus flaticon-plus"></span></div>What is a home inspection, and should I get one?</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Closing costs typically range from 2% to 5% of the home's purchase price. These costs include lender fees, title insurance, appraisal fees, attorney fees, and prepaid items like property taxes and homeowners insurance.</div>
									</div>
								</div>
							</li>
							
						</ul>
					</div>
				</div>
				
			</div>
		</div>
	</section>
	<!-- End Faq Two -->
	
	<!-- Main Footer -->
<?php require_once __DIR__ . '/parts/footer.php'; ?>
