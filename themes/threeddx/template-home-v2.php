<?php
/**
 * Template Name: 3DDX Home (V2 Concept)
 *
 * The new home page (Figma 9BZbDsPn0IL0fq2rfGlkft, frame 6824:15715,
 * 1440 x 7997): hero video, About, a horizontal-scrolling "What we do"
 * carousel, Ways to work with us, testimonials, Resources, the human element
 * and FAQ. Uses the site's real header/footer; the header floats over the
 * hero (see threeddx_body_classes()). Only the content between them, plus a
 * floating contact button, is specific to this page. See
 * src/scss/components/_home-v2.scss and src/js/components/home-v2.js.
 *
 * @package threeddx
 */

get_header();

$asset = get_template_directory_uri() . '/assets/home-v2';

// "What we do" cards: the Figma card art includes its own cyan/orange background.
$solutions = array(
	array( 'restorative', 'Restorative solutions', 'From single-tooth crowns to full-arch photogrammetry implant restorations, built for clinical function and lasting aesthetics.', 'Explore Restorations', home_url( '/final-restorations/' ) ),
	array( 'magnetix', 'MagnetiX&trade;', 'Stackable guides and restorations designed to streamline complex cases into a clear surgical workflow.', 'Explore MagnetiX', home_url( '/magnetix-guided-surgery/' ) ),
	array( 'digital-design', 'Digital design', 'Clinician-led planning and production-ready design files with expert review at every stage.', 'Explore Digital Design', '#' ),
	array( '3ddx-ai', '3DDX AI&trade;', 'Check case eligibility, review the plan and retain clinical control in an AI-powered planning workflow.', 'Explore 3DDX AI', '#' ),
	array( 'all-on-x', 'All-On-X Kit', 'A versatile kit for precise implant data capture and restorative flexibility.', 'Explore All-On-X', home_url( '/all-on-x/' ) ),
	array( 'ismile', 'iSmile Aligners', 'Clear aligners with expert planning, efficient clinical workflows and premium esthetics.', 'Explore iSmile', '#' ),
);

$steps = array(
	array( 'Submit records', 'Submit patient records and create the order through the HIPAA-compliant 3DDX Connect portal.' ),
	array( 'Validate &amp; design', 'Our team checks the records, then develops the design to your prescription and clinical requirements.' ),
	array( 'Review together', 'Review the proposed design with an in-house doctor and request refinements before fabrication.' ),
	array( 'Choose delivery', 'Take a production-ready digital design, or let 3DDX produce, quality-check and ship the appliance.' ),
);

// category slug, label, image, alt, date, author, title.
$resources = array(
	array( 'articles', 'Articles', 'resource-robotics.jpg', 'Patient discussing care with a medical robot', 'August 29, 2023', 'Admin', 'From CBCT clarity to full-arch restoration perspectives' ),
	array( 'videos', 'Videos', 'resource-education.jpg', 'Medical educators reviewing a case', 'August 29, 2023', 'Admin', 'Principles and live cases from educational partners and in-house dentists' ),
	array( 'webinars', 'Webinars', 'resource-aligners.jpg', 'Clear aligner being fitted to a dental model', 'February 13, 2025', 'Doctor', 'Workflow guidance and product specifications' ),
	array( 'case-studies', 'Case studies', 'resource-surgery.jpg', 'Dental illustration of a healthy tooth', 'August 29, 2023', 'Admin', 'Step by step: what makes a surgery successful' ),
	array( 'dentist', 'Dentist', 'resource-clinicians.jpg', 'Clinicians walking in a hospital', 'August 29, 2023', 'Admin', 'What&rsquo;s the reason so many older adults aren&rsquo;t active?' ),
);

$faqs = array(
	array( 'How do I print a shipping label?', 'You may print a shipping label by logging into your account on our website and choosing &ldquo;shipping label&rdquo; from the menu on the left. Then select your preferred shipping method (overnight or standard shipping) and your state. Click &ldquo;Print shipping label&rdquo; to generate a printable PDF version.' ),
	// Figma gives this question the impressions answer below (flagged in the review).
	array( 'What type of radiograph is acceptable?', 'We accept both digital scans (intraoral scans) and traditional Stone Model/PVS impressions (which will be poured into study models). We recommend capturing all of the tissue anatomy in edentulous spaces (for free-end saddle cases). Impressions/intraoral scans should record the entire anatomy of the arch of interest. We prefer receiving both a bite registration and an impression/intraoral scan of the opposing arch.' ),
	array( 'Is it possible to get my case sooner than the normal turnaround time?', 'Yes, you can rush your cases. Simply check &ldquo;Yes&rdquo; next to the &ldquo;Rush if possible&rdquo; option when placing your order (additional fee will apply).' ),
	array( 'What kind of impressions are acceptable to send?', 'We accept both digital scans (intraoral scans) and traditional Stone Model/PVS impressions (which will be poured into study models). We recommend capturing all of the tissue anatomy in edentulous spaces (for free-end saddle cases). Impressions/intraoral scans should record the entire anatomy of the arch of interest. We prefer receiving both a bite registration and an impression/intraoral scan of the opposing arch.' ),
);

/**
 * The shared Event Promo banner's markup (template-parts/modules/banner/event-promo.php),
 * with this page's own colour variant ("orange" or "cyan").
 *
 * @param string $variant Colour variant.
 * @param string $asset   Asset base URL.
 */
$event_banner = static function ( $variant, $asset ) {
	?>
	<div class="ep ep--home ep--home-<?php echo esc_attr( $variant ); ?>" style="--ep-bg-image: url('<?php echo esc_url( $asset . '/images/event-banner-' . $variant . '.svg' ); ?>');">
		<div class="ep__inner">
			<div class="ep__copy">
				<p class="ep__title"><span class="ep__line ep__line--1">Health &amp; Wellness</span><span class="ep__line ep__line--2">Innovation Summit 2026</span></p>
				<p class="ep__date">22-23 of October</p>
			</div>
			<div class="ep__photo"><img src="<?php echo esc_url( $asset ); ?>/images/event-speaker.png" alt="Sarah Chen" width="832" height="1248" class="no-hover-zoom" loading="lazy"></div>
			<div class="ep__speaker"><span class="ep__badge">Special Guest Speaker</span><p class="ep__name">Sarah Chen</p></div>
		</div>
	</div>
	<?php
};
?>

<main id="primary" class="site-main">
<div class="home-v2">

	<section
		id="hero"
		class="hero"
		aria-labelledby="hero-title"
		style="background-image: url('<?php echo esc_url( $asset ); ?>/images/hero-dentist.png');"
		<?php echo threeddx_motion_section( 'load' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	>
		<video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( $asset ); ?>/images/hero-dentist.png" aria-hidden="true" tabindex="-1">
			<source src="<?php echo esc_url( $asset ); ?>/video/3ddx-website-header-2026.mp4" type="video/mp4">
		</video>
		<div class="hero-panel">
			<div class="hero-copy">
				<h1 id="hero-title">
					<span<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 150, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>Revolutionising digital</span><br>
					<span<?php echo threeddx_motion( array( 'clip' => true, 'y' => 32, 'delay' => 240, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>dentistry since 2005</span>
				</h1>
				<p<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 380, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>What started as a CBCT 3D conversion solution company at the beginning of 2005 has evolved into a full digital dental partner, adapting to all available resources offered throughout the years.</p>
				<div class="hero-actions">
					<a class="pill pill-orange" href="#what-we-do"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 520, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>See how it works</a>
					<a class="pill pill-ghost" href="#about"<?php echo threeddx_motion( array( 'scale' => 0.96, 'delay' => 600, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>See how it works</a>
				</div>
			</div>
			<div class="hero-footer"<?php echo threeddx_motion( array( 'y' => 16, 'delay' => 700, 'duration' => 450 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<p>Our main focus is providing superior clinical outcomes via state of the art technology.</p>
				<a class="explore-link" href="#about">Explore the journey <i aria-hidden="true"></i><img src="<?php echo esc_url( $asset ); ?>/icons/arrow-down.svg" alt="" width="24" height="24"></a>
			</div>
		</div>
	</section>

	<div class="overlay-stage overlay-stage-about">
		<section id="about" class="section-panel about-section" aria-labelledby="about-title">
			<div class="page-shell about-grid">
				<div class="about-copy">
					<h2 id="about-title">About 3DDX</h2>
					<p class="about-lead">3DDX has been a market leader in digital dentistry and restorative solutions. Our in-house teams of dentists, prosthodontists, and technicians have been committed to high-quality, customer-focused support, helping dental professionals worldwide achieve efficiency, accuracy, and better patient outcomes.</p>
					<div class="stats" aria-label="3DDX achievements">
						<div class="stat"><strong><span data-count-up="20">20</span>+</strong><span>Years in digital dentistry</span></div>
						<div class="stat"><strong><span data-count-up="500">500</span>k+</strong><span>Services fulfilled</span></div>
					</div>
					<p class="about-note">We always strive to innovate and adapt to advanced technologies in order to provide our clients with the most accurate and reliable digital dental solutions.</p>
					<a class="pill pill-cyan" href="#technology">More about us</a>
				</div>
				<div class="about-collage" aria-label="Dental professionals and quality">
					<div class="collage-brand"><img src="<?php echo esc_url( $asset ); ?>/icons/about-01.svg" width="147" height="33" alt="3D Diagnostix.com"></div>
					<img class="collage-model" src="<?php echo esc_url( $asset ); ?>/images/dental-model-care.png" width="1500" height="930" alt="Dental professional demonstrating a dental model">
					<img class="collage-patient" src="<?php echo esc_url( $asset ); ?>/images/patient-dental-exam.png" width="670" height="1024" alt="Patient receiving a dental examination" loading="lazy">
					<div class="collage-leaf" aria-hidden="true"></div>
					<img class="collage-seal" src="<?php echo esc_url( $asset ); ?>/images/quality-seal.png" width="400" height="400" alt="Best quality guaranteed seal" loading="lazy">
				</div>
			</div>
		</section>
	</div>

	<section id="what-we-do" class="horizontal-story" data-horizontal-story aria-labelledby="solutions-title">
		<div class="horizontal-sticky">
			<div class="solutions-heading">
				<div><p class="eyebrow">What we do</p><h2 id="solutions-title">One workflow. Many <br>ways forward</h2></div>
				<p>From a single restoration to a full-arch case, select the support your practice needs without losing the continuity of the case.</p>
			</div>
			<div class="solution-viewport">
				<div class="solution-track" data-horizontal-track tabindex="0" aria-label="3DDX solutions">
					<?php foreach ( $solutions as $i => $solution ) : ?>
						<article class="solution-card">
							<img class="solution-art" src="<?php echo esc_url( $asset . '/images/solution-' . $solution[0] . '.png' ); ?>" width="820" height="1000" alt="" loading="lazy">
							<span class="solution-count"><?php echo esc_html( sprintf( '%02d / %02d', $i + 1, count( $solutions ) ) ); ?></span>
							<img class="solution-arrow" src="<?php echo esc_url( $asset ); ?>/icons/solution-arrow.svg" width="24" height="24" alt="">
							<div class="solution-body">
								<h3><?php echo wp_kses_post( $solution[1] ); ?></h3>
								<p><?php echo esc_html( $solution[2] ); ?></p>
								<a class="solution-card-link" href="<?php echo esc_url( $solution[4] ); ?>"><?php echo esc_html( $solution[3] ); ?> <img src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt="" width="8" height="8"></a>
							</div>
						</article>
					<?php endforeach; ?>
					<a class="solution-card solution-cta" href="#technology"><span>Find your solution</span><b aria-hidden="true"><img src="<?php echo esc_url( $asset ); ?>/icons/workflow-06.svg" alt="" width="24" height="24"></b></a>
				</div>
			</div>
		</div>
	</section>

	<section id="ways-to-work" class="ways-section" aria-labelledby="ways-title">
		<div class="ways-inner">
			<div class="section-heading">
				<p class="eyebrow">Ways to work with us</p>
				<div class="split-heading">
					<h2 id="ways-title">From patient records to a <br>result you can review</h2>
					<p>The process keeps the clinician involved where it matters, with a clear delivery choice at the end.</p>
				</div>
			</div>
			<ol class="steps"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $steps as $i => $step ) : ?>
					<li><span><?php echo esc_html( sprintf( 'Step %02d', $i + 1 ) ); ?></span><div><h3><?php echo wp_kses_post( $step[0] ); ?></h3><p><?php echo esc_html( $step[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
			<div class="delivery-grid">
				<a href="#"><h3>Digital design <img src="<?php echo esc_url( $asset ); ?>/icons/workflow-07.svg" alt="" width="13" height="13"></h3><p>Receive a production-ready STL file and manufacture the product through your preferred in-office workflow.</p></a>
				<a href="#"><h3>Complete production <img src="<?php echo esc_url( $asset ); ?>/icons/workflow-07.svg" alt="" width="13" height="13"></h3><p>Let 3DDX manufacture the product, perform quality control, and deliver the finished appliance to your practice.</p></a>
			</div>
			<?php $event_banner( 'orange', $asset ); ?>
		</div>
	</section>

	<section id="testimonials" class="testimonials-wrap" aria-labelledby="testimonials-title">
		<div class="testimonial-panel">
			<div class="testimonial-intro"><div><p class="eyebrow">Heard from clinicians</p><h2 id="testimonials-title">Support that shows up when a case gets complex</h2></div><p>Because our main focus is your convenience and providing outstanding quality, with dedicated customer support agents and in-house doctors available from 8am to 8pm EST, this is what our clients have to say about us.</p></div>
			<div class="carousel testimonial-carousel" data-v2-carousel data-loop="true" aria-roledescription="carousel" aria-label="Clinician testimonials">
				<div class="carousel-toolbar"><img class="quote-mark" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-01.svg" width="68" height="49" alt=""><div><button type="button" data-v2-carousel-prev aria-label="Previous testimonial"><img src="<?php echo esc_url( $asset ); ?>/icons/testimonials-02.svg" width="63" height="49" alt=""></button><button type="button" data-v2-carousel-next aria-label="Next testimonial"><img src="<?php echo esc_url( $asset ); ?>/icons/testimonials-03.svg" width="63" height="49" alt=""></button></div></div>
				<div class="carousel-window"><div class="carousel-track" data-v2-carousel-track>
					<?php for ( $i = 0; $i < 3; $i++ ) : ?>
						<?php // Slides 2 and 3 are demo duplicates: replace with real WordPress testimonial records. ?>
						<article class="testimonial-slide" data-v2-carousel-slide<?php echo $i ? ' data-demo-content="true"' : ''; ?>><blockquote>3D Diagnostix provides high quality service and manages to do it with an excellent turn around time. They are extremely responsive, generous and knowledgeable. They truly treat their customer right and do everything they can to help you grow and be successful.</blockquote><div class="clinician"><img src="<?php echo esc_url( $asset ); ?>/images/paresh-patel.png" width="124" height="124" alt="Paresh Patel, DDS" loading="lazy"><p><strong>Paresh Patel, DDS</strong><span>Lenoir, North Carolina</span></p></div></article>
					<?php endfor; ?>
				</div></div>
				<a class="text-link" href="#">Read clinician testimonials <img src="<?php echo esc_url( $asset ); ?>/icons/testimonials-04.svg" alt="" width="14" height="14"></a>
			</div>
		</div>
	</section>

	<section id="resources" class="resources-section" aria-labelledby="resources-title" data-tabs>
		<div class="page-shell">
			<div class="section-heading">
				<p class="eyebrow">3DDX resources</p>
				<div class="split-heading"><h2 id="resources-title">Keep the conversation <br>moving</h2><p>Read clinical articles, revisit webinars, watch workflow guidance and study the stages of successful surgery.</p></div>
			</div>
			<div class="carousel resource-carousel" data-v2-carousel aria-roledescription="carousel" aria-label="3DDX resources">
				<div class="resource-filter-row">
					<div class="resource-controls" role="tablist" aria-label="Filter resources">
						<button role="tab" aria-selected="true" data-tab="all">All resources</button><button role="tab" aria-selected="false" data-tab="articles">Articles</button><button role="tab" aria-selected="false" data-tab="webinars">Webinars</button><button role="tab" aria-selected="false" data-tab="videos">Videos</button><button role="tab" aria-selected="false" data-tab="case-studies">Case studies</button>
					</div>
					<div class="carousel-dots" data-v2-carousel-dots aria-label="Choose resource"></div>
				</div>
				<div class="carousel-window"><div class="carousel-track resource-track" data-v2-carousel-track>
					<?php foreach ( $resources as $resource ) : ?>
						<article class="resource-card<?php echo 'videos' === $resource[0] ? ' is-active' : ''; ?>" data-v2-carousel-slide data-category="<?php echo esc_attr( $resource[0] ); ?>">
							<div class="resource-image<?php echo 'case-studies' === $resource[0] ? ' has-notch' : ''; ?>">
								<img src="<?php echo esc_url( $asset . '/images/' . $resource[2] ); ?>" width="890" height="660" alt="<?php echo esc_attr( $resource[3] ); ?>" loading="lazy">
								<span><?php echo esc_html( $resource[1] ); ?></span>
								<?php if ( 'case-studies' === $resource[0] ) : ?>
									<a class="resource-notch-link" href="#" aria-label="Open case study"><img src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt="" width="10" height="10"></a>
								<?php endif; ?>
							</div>
							<div class="resource-meta"><span><img src="<?php echo esc_url( $asset ); ?>/icons/calendar.svg" alt="" width="18" height="18"><?php echo esc_html( $resource[4] ); ?></span><span><img src="<?php echo esc_url( $asset ); ?>/icons/user.svg" alt="" width="18" height="18"><?php echo esc_html( $resource[5] ); ?></span></div>
							<h3><?php echo wp_kses_post( $resource[6] ); ?></h3>
							<a class="resource-more" href="#">Read More</a>
						</article>
					<?php endforeach; ?>
				</div></div>
			</div>
			<?php $event_banner( 'cyan', $asset ); ?>
		</div>
	</section>

	<div class="overlay-stage overlay-stage-technology">
		<section id="technology" class="section-panel technology-section" aria-labelledby="technology-title">
			<div class="page-shell">
				<div class="section-heading split-heading"><div><p class="eyebrow orange-text">The human element</p><h2 id="technology-title">Technology moves <br>the case. People make <br>it work</h2></div><p>Because we understand even though technology can make our practices easier, the human element is irreplaceable. That&rsquo;s why every step in our workflow includes a dedicated in-house expert, whether it is one of your account managers or our in-house specialised dental experts.</p></div>
				<div class="technology-grid">
					<article class="tile-onboarding"><img class="technology-image" src="<?php echo esc_url( $asset ); ?>/images/onboarding-scanner.png" width="326" height="401" alt="Intraoral scanning equipment" loading="lazy"><h3>Onboarding &amp; setup</h3><p>For a seamless integration and adoption into our ecosystem, our dedicated teams are always available.</p><a href="#">Start now <img src="<?php echo esc_url( $asset ); ?>/icons/technology-01.svg" alt="" width="10" height="10"></a></article>
					<article class="tile-induction"><img class="technology-image" src="<?php echo esc_url( $asset ); ?>/images/induction-handpiece.png" width="446" height="396" alt="Dental handpiece held by a clinician" loading="lazy"><h3>Induction</h3><p>Leverage the 3DDX expertise to adopt new restorative solutions into your practice.</p><a href="#">Start now <img src="<?php echo esc_url( $asset ); ?>/icons/technology-01.svg" alt="" width="10" height="10"></a></article>
					<article class="tile-review photo-card"><img class="technology-image" src="<?php echo esc_url( $asset ); ?>/images/design-review.png" width="901" height="1060" alt="Clinician explaining an implant design" loading="lazy"><h3>Design review</h3><p>Seize the full capability of our in-house dentists to ensure the best prognosis for your cases.</p><a href="#">Start now <img src="<?php echo esc_url( $asset ); ?>/icons/technology-02.svg" alt="" width="10" height="10"></a></article>
					<article class="tile-chairside"><img class="technology-image" src="<?php echo esc_url( $asset ); ?>/images/chairside-assistance.png" width="800" height="800" alt="Full arch dental implant restoration" loading="lazy"><h3>Chairside assistance</h3><p>Use the technology without the capital investment, from immediate pickup denture conversions.</p><a href="#">Start now <img src="<?php echo esc_url( $asset ); ?>/icons/technology-03.svg" alt="" width="10" height="10"></a></article>
				</div>
				<aside class="partner-card"><div><h3>Business Partner for all-round dental technology</h3><p>Ready to take your practice to the next level? Use 3DDX as your one-round partner for digital dental technology adoption, training, and support. 3DDX&rsquo;s digital capital equipment portfolio includes Intra-oral and Face scanners, 3D-Printing solutions, Photogrammetry scanners, Grammetry kits and more&hellip;</p><p>We don&rsquo;t just provide the technology, we help you make it a part of your daily workflow with ease and efficiency.</p></div><a class="pill pill-orange" href="#colophon">Connect with sales</a></aside>
			</div>
		</section>
	</div>

	<section id="faq" class="faq-section" aria-labelledby="faq-title">
		<div class="page-shell faq-grid">
			<div class="faq-intro"><div><p class="eyebrow">Frequently asked</p><h2 id="faq-title">Good questions deserve clear answers</h2><p>A few practical details before your next case. Our team can help with anything more specific.</p></div><a class="pill pill-cyan" href="#">View all FAQs</a></div>
			<div class="accordions" data-v2-accordion>
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<article class="accordion-item<?php echo 0 === $i ? ' is-open' : ''; ?>"><h3><button type="button" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="faq-answer-<?php echo esc_attr( $i + 1 ); ?>"><?php echo esc_html( $faq[0] ); ?><span aria-hidden="true"><img class="icon-plus" src="<?php echo esc_url( $asset ); ?>/icons/faq-plus.svg" alt="" width="23" height="50"><img class="icon-minus" src="<?php echo esc_url( $asset ); ?>/icons/faq-minus.svg" alt="" width="23" height="50"></span></button></h3><div id="faq-answer-<?php echo esc_attr( $i + 1 ); ?>" class="accordion-answer"<?php echo 0 === $i ? '' : ' hidden'; ?>><p><?php echo wp_kses_post( $faq[1] ); ?></p></div></article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

</div>
</main>

<div class="home-v2-contact-menu" hidden>
	<div class="contact-options" aria-label="Contact options">
		<a href="#colophon" aria-label="Open contact area"><img src="<?php echo esc_url( $asset ); ?>/icons/message.svg" alt="" width="32" height="32"></a>
		<a href="mailto:info@3ddx.com" aria-label="Email 3DDX"><img src="<?php echo esc_url( $asset ); ?>/icons/email.svg" alt="" width="32" height="32"></a>
		<a href="https://wa.me/16178205279" aria-label="Message 3DDX on WhatsApp"><img src="<?php echo esc_url( $asset ); ?>/icons/whatsapp.svg" alt="" width="32" height="32"></a>
		<a href="tel:+16178205279" aria-label="Call 3DDX"><img src="<?php echo esc_url( $asset ); ?>/icons/phone.svg" alt="" width="24" height="24"></a>
	</div>
	<button class="contact-toggle" type="button" aria-expanded="false" aria-label="Open contact menu"><img src="<?php echo esc_url( $asset ); ?>/icons/plus.svg" alt="" width="32" height="32"></button>
</div>

<?php
get_footer();
