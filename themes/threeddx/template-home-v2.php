<?php
/**
 * Template Name: 3DDX Home (V2 Concept)
 *
 * The new home page, ported line for line from the standalone home page
 * mockup (index.html / css/styles.css / js/main.js): the markup between the
 * mockup's header and footer, its floating contact menu, and its footer. The
 * page uses the site's real header, floating over the hero (see
 * threeddx_body_classes()). The mockup's footer shows at 780px and below; from
 * 781px up the site footer shows instead (_home-v2.scss). Styles: src/scss/components/_home-v2.scss.
 * Behaviour and animations: src/js/components/home-v2.js.
 *
 * @package threeddx
 */

get_header();

$asset = get_template_directory_uri() . '/assets/home-v2';
?>

<main id="primary" class="site-main">
<div class="home-v2">
    <section id="hero" class="hero" aria-labelledby="hero-title" style="background-image: url('<?php echo esc_url( $asset ); ?>/images/hero-dentist.png');">
      <video class="hero-video" autoplay muted loop playsinline preload="metadata"
        poster="<?php echo esc_url( $asset ); ?>/images/hero-dentist.png" aria-hidden="true" tabindex="-1">
        <source src="<?php echo esc_url( $asset ); ?>/video/3ddx-website-header-2026.mp4" type="video/mp4">
      </video>
      <div class="hero-shade" aria-hidden="true"></div>
      <div class="page-shell hero-content">
        <div class="hero-copy" data-fade-up>
          <h1 id="hero-title">Revolutionising digital<br>dentistry since 2005</h1>
          <p>What started as a CBCT 3D conversion solution company at the beginning of 2005 has evolved into a full
            digital dental partner, adapting to all available resources offered throughout the years.</p>
          <div class="hero-actions"><a class="pill pill-orange" href="#what-we-do">See how it works</a><a
              class="pill pill-ghost" href="#about">Meet 3DDX</a></div>
        </div>
        <div class="hero-footer" data-fade-up data-fade-delay="200">
          <p>Our main focus is providing superior clinical outcomes via state of the art technology.</p>
          <a class="explore-link" href="#about">Explore the journey <span aria-hidden="true">↓</span></a>
        </div>
      </div>
    </section>

    <div class="overlay-stage overlay-stage-about">
      <section id="about" class="section-panel about-section" aria-labelledby="about-title">
        <div class="page-shell about-grid">
          <div class="about-copy" data-fade-up>
            <h2 id="about-title" data-scroll-heading>About 3DDX</h2>
            <p>3DDX has been a market leader in digital dentistry and restorative solutions. Our in-house teams of
              dentists, prosthodontists, and technicians have been committed to high-quality, customer-focused support,
              helping dental professionals worldwide achieve efficiency, accuracy, and better patient outcomes.</p>
            <div class="stats" aria-label="3DDX achievements" data-fade-stagger>
              <div class="stat"><strong><span data-count-up="20">20</span>+</strong><span>Years in digital
                  dentistry</span></div>
              <div class="stat"><strong><span data-count-up="500">500</span>k+</strong><span>Services fulfilled</span>
              </div>
            </div>
            <p>We always strive to innovate and adapt to advanced technologies in order to provide our clients with the
              most accurate and reliable digital dental solutions.</p>
            <a class="pill pill-cyan" href="#technology">More about us</a>
          </div>
          <div class="about-collage" aria-label="Dental professionals and quality" data-fade-up="scale"
            data-fade-delay="150">
            <div class="collage-brand"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/about-01.svg" width="147" height="33"
                alt="3D Diagnostix.com"></div>
            <img class="collage-model no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/dental-model-care.png" width="375" height="233"
              alt="Dental professional demonstrating a dental model">
            <img class="collage-patient no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/patient-dental-exam.png" width="670" height="1024"
              alt="Patient receiving a dental examination" loading="lazy">
            <div class="collage-seal"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/quality-seal.png" width="400" height="400"
                alt="Best quality guaranteed seal" loading="lazy"></div>
          </div>
        </div>
      </section>
    </div>

    <section id="what-we-do" class="horizontal-story" data-horizontal-story aria-labelledby="solutions-title">
      <div class="horizontal-sticky">
        <div class="page-shell solutions-heading" data-fade-up>
          <div>
            <p class="eyebrow">What we do</p>
            <h2 id="solutions-title" data-scroll-heading>One workflow. Many<br>ways forward.</h2>
          </div>
          <p>From a single restoration to a full-arch case, select the support your practice needs without losing the
            continuity of the case.</p>
        </div>
        <div class="solution-viewport">
          <div class="solution-track" data-horizontal-track tabindex="0" aria-label="3DDX solutions" data-fade-stagger
            data-stagger-step="150">
            <article class="solution-card blue"><span>01 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/restorative-solutions.png" width="500" height="500"
                alt="Full arch restorative solution" loading="lazy">
              <h3>Restorative Solutions</h3>
              <p>From Single tooth supported crowns to full arch photogrammetry implant restorative solutions, we craft
                restorations that look, last and function for optimal clinical results.</p><a class="solution-card-link"
                href="#">Explore Restorations <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt="" width="8" height="8"></a>
            </article>
            <article class="solution-card orange"><span>02 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/magnetix-guide.png" width="4032" height="3024" alt="MagnetiX surgical guide"
                loading="lazy">
              <h3>MagnetiX™</h3>
              <p>Stackable guides and restorations. Developed and enhanced to streamline complex cases into single
                surgery solutions from bone reduction to immediate full arch restoration.
              </p><a class="solution-card-link" href="#">Explore MagnetiX <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt=""
                  width="8" height="8"></a>
            </article>
            <article class="solution-card blue"><span>03 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/digital-design.png" width="1617" height="1437" alt="Digital full arch dental design"
                loading="lazy">
              <h3>Digital Design Solutions</h3>
              <p>Need full production control? We're here to support your practice with all digital designs for your
                in-office 3D printer.</p><a class="solution-card-link" href="#">Explore Digital Design Solutions <img class="no-hover-zoom"
                  src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt="" width="8" height="8"></a>
            </article>
            <article class="solution-card orange"><span>04 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/3ddx-ai.png" width="291" height="222" alt="3DDX AI dental planning model"
                loading="lazy">
              <h3>3DDX AI™</h3>
              <p>AI-powered integrated treatment planning workflow to check case eligibility, review the plan and have
                full control in approximately 15 minutes, making it your ultimate patient presentation tool.
              </p><a class="solution-card-link" href="#">Explore 3DDX AI <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt=""
                  width="8" height="8"></a>
            </article>
            <article class="solution-card blue"><span>05 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/all-on-x-kit.png" width="313" height="202" alt="All-On-X surgical kit"
                loading="lazy">
              <h3>3DDX All-On-X Kit</h3>
              <p>Our grammetry kit offers wide compatibility for precise implant data capture using your existing
                intra-oral scanner. Experience surgical and restorative flexibility all at once.</p><a
                class="solution-card-link" href="#">Explore All-On-X <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt=""
                  width="8" height="8"></a>
            </article>
            <article class="solution-card orange aligner-card"><span>06 / 06</span><img class="solution-product no-hover-zoom"
                src="<?php echo esc_url( $asset ); ?>/images/ismile-aligner.png" width="1024" height="1768"
                alt="Clear dental aligner held in hand" loading="lazy">
              <h3>iSmile Aligners</h3>
              <p>Clear orthodontic aligners providing expert planning, efficient digital and clinical workflow, and
                premium esthetics for all eligible cases, from active movement to retainer phases.</p><a
                class="solution-card-link" href="#">Explore iSmile <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg" alt=""
                  width="8" height="8"></a>
            </article>
            <a class="solution-card solution-cta" href="#technology"><span>Find your solution</span><b
                aria-hidden="true"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/workflow-06.svg" alt="" width="18" height="14"></b></a>
          </div>
        </div>
      </div>
    </section>

    <section id="ways-to-work" class="ways-section" aria-labelledby="ways-title">
      <div class="page-shell">
        <div class="section-heading split-heading" data-fade-up>
          <div>
            <p class="eyebrow">Ways to work with us</p>
            <h2 id="ways-title" data-scroll-heading>From patient records to a<br>result you can review</h2>
          </div>
          <p>The process keeps the clinician involved where it matters, with a clear delivery choice at the end.</p>
        </div>
        <ol class="steps" data-stagger-list data-fade-stagger>
          <li><span>Step 01</span>
            <h3>Submit records</h3>
            <p>Submit your patient records and create your orders through our HIPAA-compliant 3DDX Connect portal.</p>
          </li>
          <li><span>Step 02</span>
            <h3>Validate &amp; design</h3>
            <p>Our team checks the records, then develops the design to your prescription and clinical requirements.</p>
          </li>
          <li><span>Step 03</span>
            <h3>Doctor Review</h3>
            <p>Review the proposed design with an in-house doctor and request refinements before fabrication.</p>
          </li>
          <li><span>Step 04</span>
            <h3>Choose delivery</h3>
            <p>Take a production-ready Digital Design Solutions, or let 3DDX produce, quality-check and ship the
              appliance.</p>
          </li>
        </ol>
        <div class="delivery-grid" data-fade-stagger>
          <a href="#">
            <h3>Digital Design Solutions</h3>
            <p>Receive a production-ready STL file and manufacture through your preferred in-office workflow.</p><img class="no-hover-zoom"
              src="<?php echo esc_url( $asset ); ?>/icons/workflow-07.svg" alt="" width="13" height="13">
          </a>
          <a href="#">
            <h3>Complete production</h3>
            <p>Let 3DDX manufacture, quality-check and deliver the finished appliance to your practice.</p><img class="no-hover-zoom"
              src="<?php echo esc_url( $asset ); ?>/icons/workflow-07.svg" alt="" width="13" height="13">
          </a>
        </div>
        <a class="event-banner" href="#" aria-label="Health and Wellness Innovation Summit 2026 featuring Sarah Chen"
          data-fade-up><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/sarah-banner-orange.png" width="1286" height="205"
            alt="Health and Wellness Innovation Summit 2026, October 22–23, special guest speaker Sarah Chen"
            loading="lazy"></a>
      </div>
    </section>

    <section id="testimonials" class="testimonials-wrap" aria-labelledby="testimonials-title">
      <div class="page-shell testimonial-panel">
        <div class="testimonial-intro" data-fade-up>
          <p class="eyebrow">Heard from clinicians</p>
          <h2 id="testimonials-title" data-scroll-heading>Support that shows up when a case gets complex</h2>
          <p>Because our main focus is your convenience and providing outstanding quality, with dedicated customer
            support agents and in-house doctors available from 8am to 8pm EST, this is what our clients have to say
            about us.</p>
        </div>
        <div class="carousel testimonial-carousel" data-v2-carousel data-loop="true" aria-roledescription="carousel"
          aria-label="Clinician testimonials" data-fade-up data-fade-delay="150">
          <div class="carousel-toolbar"><img class="quote-mark no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-01.svg" width="68"
              height="49" alt="">
            <div><button type="button" data-v2-carousel-prev aria-label="Previous testimonial"><img class="no-hover-zoom arrow-default"
                  src="<?php echo esc_url( $asset ); ?>/icons/testimonials-prev-white.svg" width="63" height="49" alt=""><img class="no-hover-zoom arrow-hover" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-prev-blue.svg" width="63" height="49" alt=""></button><button type="button"
                data-v2-carousel-next aria-label="Next testimonial"><img class="no-hover-zoom arrow-default" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-next-white.svg" width="63"
                  height="49" alt=""><img class="no-hover-zoom arrow-hover" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-next-blue.svg" width="63"
                  height="49" alt=""></button></div>
          </div>
          <div class="carousel-window">
            <div class="carousel-track" data-v2-carousel-track>
              <article class="testimonial-slide" data-v2-carousel-slide>
                <blockquote>3D Diagnostix provides high quality service and manages to do it with an excellent turn
                  around time. They are extremely responsive, generous and knowledgeable. They truly treat their
                  customer right and do everything they can to help you grow and be successful.</blockquote>
                <div class="clinician"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/paresh-patel.png" width="250" height="250"
                    alt="Paresh Patel, DDS" loading="lazy">
                  <p><strong>Paresh Patel, DDS</strong><span>Lenoir, North Carolina</span></p>
                </div>
              </article>
              <!-- Demo duplicate: replace with a real WordPress testimonial record. -->
              <article class="testimonial-slide" data-v2-carousel-slide data-demo-content="true">
                <blockquote>3D Diagnostix provides high quality service and manages to do it with an excellent turn
                  around time. They are extremely responsive, generous and knowledgeable. They truly treat their
                  customer right and do everything they can to help you grow and be successful.</blockquote>
                <div class="clinician"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/paresh-patel.png" width="250" height="250"
                    alt="Paresh Patel, DDS" loading="lazy">
                  <p><strong>Paresh Patel, DDS</strong><span>Lenoir, North Carolina</span></p>
                </div>
              </article>
              <article class="testimonial-slide" data-v2-carousel-slide data-demo-content="true">
                <blockquote>3D Diagnostix provides high quality service and manages to do it with an excellent turn
                  around time. They are extremely responsive, generous and knowledgeable. They truly treat their
                  customer right and do everything they can to help you grow and be successful.</blockquote>
                <div class="clinician"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/paresh-patel.png" width="250" height="250"
                    alt="Paresh Patel, DDS" loading="lazy">
                  <p><strong>Paresh Patel, DDS</strong><span>Lenoir, North Carolina</span></p>
                </div>
              </article>
            </div>
          </div>
          <a class="text-link" href="#">Read clinician testimonials <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/testimonials-04.svg" alt=""
              width="15" height="15"></a>
        </div>
      </div>
    </section>

    <section id="resources" class="resources-section" aria-labelledby="resources-title" data-tabs>
      <div class="page-shell">
        <div class="section-heading split-heading" data-fade-up>
          <div>
            <p class="eyebrow">3DDX Resources</p>
            <h2 id="resources-title" data-scroll-heading>Keep the conversation<br>moving</h2>
          </div>
          <p>Read clinical articles, revisit webinars, watch workflow guidance and study the stages of successful
            surgery.</p>
        </div>
        <div class="carousel resource-carousel" data-v2-carousel aria-roledescription="carousel"
          aria-label="3DDX resources">
          <div class="resource-filter-row" data-fade-up>
            <div class="resource-controls" role="tablist" aria-label="Filter resources">
              <button role="tab" aria-selected="true" data-tab="all">All resources</button><button role="tab"
                aria-selected="false" data-tab="articles">Articles</button><button role="tab" aria-selected="false"
                data-tab="webinars">Webinars</button><button role="tab" aria-selected="false"
                data-tab="videos">Videos</button><button role="tab" aria-selected="false" data-tab="case-studies">Case
                studies</button>
            </div>
            <div class="carousel-dots" data-v2-carousel-dots aria-label="Choose resource"></div>
          </div>
          <div class="carousel-window">
            <div class="carousel-track resource-track" data-v2-carousel-track data-fade-stagger>
              <article class="resource-card" data-v2-carousel-slide data-category="articles">
                <div class="resource-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/resource-clinicians.jpg" width="890" height="660"
                    alt="Clinicians walking in a hospital" loading="lazy"><span>Articles</span></div>
                <div class="resource-meta">August 29, 2023 · Admin</div>
                <h3>What’s the reason so many older adults aren’t active?</h3><a href="#">Read More</a>
              </article>
              <article class="resource-card" data-v2-carousel-slide data-category="articles">
                <div class="resource-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/resource-robotics.jpg" width="890" height="660"
                    alt="Patient discussing care with a medical robot" loading="lazy"><span>Articles</span></div>
                <div class="resource-meta">August 29, 2023 · Admin</div>
                <h3>From CBCT clarity to full-arch restoration perspectives</h3><a href="#">Read More</a>
              </article>
              <article class="resource-card" data-v2-carousel-slide data-category="videos">
                <div class="resource-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/resource-education.jpg" width="890" height="660"
                    alt="Medical educators reviewing a case" loading="lazy"><span>Videos</span></div>
                <div class="resource-meta">August 29, 2023 · Admin</div>
                <h3>Principles and live cases from educational partners and in-house dentists</h3><a href="#">Read
                  More</a>
              </article>
              <article class="resource-card" data-v2-carousel-slide data-category="webinars">
                <div class="resource-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/resource-aligners.jpg" width="892" height="595"
                    alt="Clear aligner being fitted to a dental model" loading="lazy"><span>Webinars</span></div>
                <div class="resource-meta">February 13, 2025 · Doctor</div>
                <h3>Workflow guidance and product specifications</h3><a href="#">Read More</a>
              </article>
              <article class="resource-card" data-v2-carousel-slide data-category="case-studies">
                <div class="resource-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/resource-surgery.jpg" width="893" height="595"
                    alt="Dental illustration of a healthy tooth" loading="lazy"><span>Case studies</span></div>
                <div class="resource-meta">August 29, 2023 · Admin</div>
                <h3>Step by step: what makes a surgery successful</h3><a href="#">Read More</a>
              </article>
            </div>
          </div>
        </div>
        <a class="event-banner resource-event" href="#"
          aria-label="Health and Wellness Innovation Summit 2026 featuring Sarah Chen" data-fade-up><img class="no-hover-zoom"
            src="<?php echo esc_url( $asset ); ?>/images/sarah-banner-blue.png" width="1285" height="197"
            alt="Health and Wellness Innovation Summit 2026, October 22–23, special guest speaker Sarah Chen"
            loading="lazy"></a>
      </div>
    </section>

    <div class="overlay-stage overlay-stage-technology">
      <section id="technology" class="section-panel technology-section" aria-labelledby="technology-title">
        <div class="page-shell">
          <div class="section-heading split-heading" data-fade-up>
            <div>
              <p class="eyebrow orange-text">The human element</p>
              <h2 id="technology-title" data-scroll-heading>Technology moves<br>the case. People make<br>it work.</h2>
            </div>
            <p>Because we understand even though technology can make our practices easier, the human element is
              irreplaceable. That’s why every step in our workflow includes a dedicated in-house expert, whether it is
              one of your account managers or our in-house specialised dental experts.</p>
          </div>
          <div class="technology-grid" data-fade-stagger>
            <article>
              <div class="technology-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/onboarding-scanner.png" width="326" height="401"
                  alt="Intraoral scanning equipment" loading="lazy"></div>
              <h3>Onboarding &amp; setup</h3>
              <p>For a seamless integration and adoption into our ecosystem, our dedicated teams are always available.
              </p><a href="#">Start now <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/technology-01.svg" alt="" width="11" height="11"></a>
            </article>
            <article class="peach">
              <div class="technology-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/induction-handpiece.png" width="446" height="396"
                  alt="Dental handpiece held by a clinician" loading="lazy"></div>
              <h3>Induction</h3>
              <p>Leverage the 3DDX expertise to adopt new restorative solutions into your practice.</p><a href="#">Start
                now <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/technology-01.svg" alt="" width="11" height="11"></a>
            </article>
            <article class="photo-card">
              <div class="technology-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/design-review.png" width="901" height="1060"
                  alt="Clinician explaining an implant design" loading="lazy"></div>
              <h3>Design review</h3>
              <p>Seize the full capability of our in-house dentists to ensure the best prognosis for your cases.</p><a
                href="#">Start now <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/technology-02.svg" alt="" width="11" height="11"></a>
            </article>
            <article>
              <div class="technology-image"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/images/chairside-assistance.png" width="800" height="800"
                  alt="Full arch dental implant restoration" loading="lazy"></div>
              <h3>Chairside assistance</h3>
              <p>Use the technology without the capital investment, from immediate pickup denture conversions.</p><a
                href="#">Start now <img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/technology-03.svg" alt="" width="11" height="11"></a>
            </article>
          </div>
          <aside class="partner-card" data-fade-up>
            <div>
              <h3>Business Partner for all-round dental technology</h3>
              <p>Ready to take your practice to the next level? Use 3DDX as your one-round partner for digital dental
                technology adoption, training, and support. 3DDX’s digital capital equipment portfolio includes
                intra-oral and face scanners, 3D-printing solutions, photogrammetry scanners, grammetry kits and more.
              </p>
              <p>We don’t just provide the technology, we help you make it a part of your daily workflow with ease and
                efficiency.</p>
            </div><a class="pill pill-orange" href="#colophon">Connect with sales</a>
          </aside>
        </div>
      </section>
    </div>

    <section id="faq" class="faq-section" aria-labelledby="faq-title">
      <div class="page-shell faq-grid">
        <div class="faq-intro" data-fade-up>
          <p class="eyebrow">Frequently asked</p>
          <h2 id="faq-title" data-scroll-heading>Good questions<br>deserve clear<br>answers</h2>
          <p>A few practical details before your next case. Our team can help with anything more specific.</p><a
            class="pill pill-cyan" href="#">View all FAQs</a>
        </div>
        <div class="accordions" data-v2-accordion data-fade-stagger>
          <article class="accordion-item is-open">
            <h3><button type="button" aria-expanded="true" aria-controls="faq-answer-1">How do I print a shipping
                label?<span aria-hidden="true"></span></button></h3>
            <div id="faq-answer-1" class="accordion-answer">
              <p>You may print a shipping label by logging into your account on our website and choosing “shipping
                label” from the menu on the left. Then select your preferred shipping method (overnight or standard
                shipping) and your state. Click “Print shipping label” to generate a printable PDF version.</p>
            </div>
          </article>
          <article class="accordion-item">
            <h3><button type="button" aria-expanded="false" aria-controls="faq-answer-2">What type of radiograph is
                acceptable?<span aria-hidden="true"></span></button></h3>
            <div id="faq-answer-2" class="accordion-answer" hidden>
              <p>We accept both digital scans (intraoral scans) and traditional stone model/PVS impressions, which will
                be poured into study models. We recommend capturing all tissue anatomy in edentulous spaces. Impressions
                or scans should record the entire arch of interest, plus a bite registration and the opposing arch.</p>
            </div>
          </article>
          <article class="accordion-item">
            <h3><button type="button" aria-expanded="false" aria-controls="faq-answer-3">Is it possible to get my case
                sooner than the normal turnaround time?<span aria-hidden="true"></span></button></h3>
            <div id="faq-answer-3" class="accordion-answer" hidden>
              <p>Yes, you can rush your cases. Simply check “Yes” next to the “Rush if possible” option when placing
                your order. An additional fee will apply.</p>
            </div>
          </article>
          <article class="accordion-item">
            <h3><button type="button" aria-expanded="false" aria-controls="faq-answer-4">What kind of impressions are
                acceptable to send?<span aria-hidden="true"></span></button></h3>
            <div id="faq-answer-4" class="accordion-answer" hidden>
              <p>We accept both digital scans (intraoral scans) and traditional stone model/PVS impressions, which will
                be poured into study models. Capture all tissue anatomy in edentulous spaces and the entire arch of
                interest. We prefer both a bite registration and an impression or scan of the opposing arch.</p>
            </div>
          </article>
        </div>
      </div>
    </section>
</div>
</main>

<div class="home-v2-contact-menu" data-contact-menu hidden>
    <div class="contact-options" aria-label="Contact options">
      <a href="tel:+16178205279" aria-label="Call 3DDX"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/phone.svg" alt="" width="22"
          height="22"></a>
      <a href="https://wa.me/16178205279" aria-label="Message 3DDX on WhatsApp"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/whatsapp.svg"
          alt="" width="32" height="32"></a>
      <a href="mailto:info@3ddx.com" aria-label="Email 3DDX"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/email.svg" alt="" width="29"
          height="24"></a>
      <a href="#colophon" aria-label="Open contact area"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/message.svg" alt="" width="26"
          height="26"></a>
    </div>
    <button class="contact-toggle" type="button" aria-expanded="false" aria-label="Open contact menu"><img class="no-hover-zoom"
        src="<?php echo esc_url( $asset ); ?>/icons/plus.svg" alt="" width="21" height="21"></button>
  </div>

<footer id="home-v2-footer" class="home-v2-footer">
    <div class="page-shell footer-grid">
      <div class="footer-primary" data-fade-up>
        <h2><span>Your Smile Matters</span><br>Connect With Us Today</h2>
        <div class="footer-links">
          <div>
            <h3>Company</h3><a href="#">Home</a><a href="#">Services</a><a href="#">About Us</a>
          </div>
          <div>
            <h3>Resources</h3><a href="#">Contact Us</a><a href="#">Blog</a><a href="#">FAQ</a>
          </div>
          <div>
            <h3>Legal</h3><a href="#">Privacy Policy</a><a href="#">Terms and Conditions</a><a href="#">License</a>
          </div>
        </div>
      </div>
      <div class="footer-contact" data-fade-up data-fade-delay="150">
        <p>Join hundreds of patients achieving healthier, brighter care and expert dental care.</p>
        <form class="newsletter" data-newsletter novalidate><label class="sr-only" for="newsletter-email">Your email
            address</label><input id="newsletter-email" type="email" placeholder="Your Email Address" required><button
            type="submit">Subscribe</button><span class="form-status" role="status"></span></form>
        <p>We’d love to help you with ease</p><a class="footer-email" href="#">info@3ddx.com</a>
        <p class="follow-label">Follow us:</p>
        <div class="footer-socials"><a href="#" aria-label="LinkedIn"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-02.svg" alt=""
              width="30" height="30"></a><a href="#" aria-label="Facebook"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-03.svg" alt=""
              width="30" height="30"></a><a href="#" aria-label="X"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-04.svg" alt=""
              width="30" height="30"></a><a href="#" aria-label="YouTube"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-05.svg" alt=""
              width="30" height="30"></a><a href="#" aria-label="Instagram"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-06.svg" alt=""
              width="30" height="30"></a><a href="#" aria-label="TikTok"><img class="no-hover-zoom" src="<?php echo esc_url( $asset ); ?>/icons/footer-07.svg" alt=""
              width="30" height="30"></a></div>
      </div>
    </div>
  </footer>

<style>
	/* The solution cards' hover arrow (css/styles.css sets it with a relative
	   url(), which webpack can't resolve from the theme's SCSS). */
	.home-v2 .solution-card:not(.solution-cta):after {
		background: url('<?php echo esc_url( $asset ); ?>/icons/workflow-02.svg') center / 14px 14px no-repeat;
	}
</style>

<?php
get_footer();
