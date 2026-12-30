<?php
$is_magnetix = is_page( 'magnetix-guided-surgery' );
$intro_badge      = get_sub_field('intro_badge');
$intro_heading    = get_sub_field('intro_heading');
$intro_subheading = get_sub_field('intro_subheading');
$title        = get_sub_field('title');
$button       = get_sub_field('button');
$steps        = get_sub_field('steps');
$image_before = get_sub_field('image_before');
$image_after  = get_sub_field('image_after');
?>

<?php if ($intro_badge || $intro_heading || $intro_subheading): ?>
  <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans" data-section-lead>
    <?php if (!empty($intro_badge)): ?>
      <span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-2 text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500">
        <?php echo esc_html($intro_badge); ?>
      </span>
    <?php endif; ?>

    <?php if (!empty($intro_heading)): ?>
      <h2 class="mt-4 text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
        <?php echo $intro_heading; ?>
      </h2>
    <?php endif; ?>

    <?php if (!empty($intro_subheading)): ?>
      <p class="mt-4 text-[18px] font-light leading-[1.4] text-[#4D4D4D] md:text-xl">
        <?php echo esc_html($intro_subheading); ?>
      </p>
    <?php endif; ?>
  </div>
<?php endif; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans<?php echo ( $intro_badge || $intro_heading || $intro_subheading ) ? ' !mt-16' : ''; ?>">
  <!-- Outer Light Blue Container -->
  <div class="relative overflow-hidden rounded-[32px] border border-primary-300 bg-primary-50 p-6 text-center [font-optical-sizing:none] md:p-16">
    <?php // Figma "Guides Image": the dotted-wave pattern across the top 320px of the panel, blended with Linear Dodge (plus-lighter) over the panel colour. ?>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-[320px] overflow-hidden [mix-blend-mode:plus-lighter]" aria-hidden="true">
      <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guides-dot-wave.png' ) ); ?>" alt="" class="absolute left-0 top-[0.07%] h-[126.83%] w-[99.85%] max-w-none" loading="lazy">
    </div>

    <!-- Title -->
    <?php if (!empty($title)): ?>
      <h2 class="relative mx-auto mb-8 max-w-4xl text-3xl font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[48px]">
        <?php echo $title; ?>
      </h2>
    <?php endif; ?>

    <!-- CTA Button -->
    <?php if (!empty($button['url'])): ?>
      <div class="relative mb-12 md:mb-16">
        <a
          href="<?php echo esc_url($button['url']); ?>"
          target="<?php echo esc_attr($button['target'] ?: '_self'); ?>"
          class="inline-flex min-h-[46px] w-full max-w-[380px] items-center py-3 text-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg"
        >
          <?php echo esc_html($button['title'] ?: 'Schedule An Induction Session'); ?>
          <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
          </svg>
        </a>
      </div>
    <?php endif; ?>

    <!-- Process Workflow Timeline (Scrollable on small/medium screens) -->
    <?php if (!empty($steps)): ?>
      <div class="relative mx-auto mb-8">
        <div class="no-scrollbar overflow-x-auto pb-4 pt-3 min-[1200px]:overflow-visible min-[1200px]:pb-0 min-[1200px]:pt-0">
          <div class="flex min-w-max items-start px-4 min-[1200px]:min-w-0 min-[1200px]:px-0"<?php echo threeddx_reveal_group( 'step', 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
            <?php foreach ($steps as $index => $step):
              $step_num = sprintf('%02d', $index + 1);
              $is_last  = $index === count($steps) - 1;
            ?>
              <div class="flex flex-shrink-0 items-start">
                <div class="group flex w-[150px] flex-col items-center text-center xl:w-[192px]">
                  <!-- Circle Icon Box -->
                  <div class="relative mb-5 flex h-24 w-24 flex-shrink-0 items-center justify-center rounded-full border border-primary-50 bg-white shadow-[0_3.5px_26.8px_rgba(0,0,0,0.1)] transition-transform duration-300 group-hover:scale-105 xl:mb-8 xl:h-[116px] xl:w-[116px]">
                    <!-- Step Number Badge -->
                    <span class="absolute -left-[2.7px] -top-[10.6px] flex h-[39px] w-[39px] items-center justify-center rounded-full bg-primary-600 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white">
                      <?php echo $step_num; ?>
                    </span>

                    <?php if (!empty($step['icon'])): ?>
                      <img
                        src="<?php echo esc_url($step['icon']['url']); ?>"
                        alt="<?php echo esc_attr($step['icon']['alt']); ?>"
                        class="h-12 w-12 object-contain"
                        loading="lazy"
                      />
                    <?php endif; ?>
                  </div>

                  <!-- Step Label -->
                  <?php if (!empty($step['title'])): ?>
                    <p class="w-[150px] text-[18px] font-medium leading-[1.4] text-[#525252] md:text-xl xl:w-[170px]">
                      <?php // Hyphenated words stay on one line so labels break between words, as in Figma. ?>
                      <?php echo preg_replace( '/\S+-\S+/u', '<span class="whitespace-nowrap">$0</span>', esc_html( $step['title'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </p>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Dashed Connecting Line (Renders between steps) -->
              <?php if (!$is_last): ?>
                <?php // Negative margins pull the line to each circle's edge (27px of empty column beside a 96px circle; 38px beside the 116px desktop circle), and the top margin centres the 2px line on the circle's midline. Below 1280 the 86px minimum keeps the 150px label columns 32px apart, so long labels ("Provisionalization") don't run into their neighbours. ?>
                <div class="mt-[47px] -mx-[27px] hidden min-w-[32px] flex-1 border-t-2 border-dashed border-primary-500 md:block md:min-w-[86px] xl:mt-[57px] xl:-mx-[38px] xl:min-w-[32px]" data-reveal-line></div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Before/After Comparison Image -->
    <?php if (!empty($image_before) && !empty($image_after)): ?>
      <div class="compare-slider relative mx-auto overflow-hidden rounded-3xl lg:rounded-[32px] <?php echo $is_magnetix ? 'compare-slider--magnetix' : 'xl:h-[641px]'; ?>" data-compare-slider>

        <!-- Before Image (Base Layer): shown at its own aspect ratio (no fixed height, no object-fit),
             and it sizes the slider; the After overlay fills that same box. -->

        <img
          src="<?php echo esc_url($image_before['url']); ?>"
          alt="<?php echo esc_attr(threeddx_image_alt($image_before, trim(wp_strip_all_tags((string) $title) . ': before'))); ?>"
          width="<?php echo esc_attr($image_before['width'] ?? ''); ?>"
          height="<?php echo esc_attr($image_before['height'] ?? ''); ?>"
          class="compare-before no-hover-zoom block h-auto w-full xl:h-full xl:object-cover"
          draggable="false"
          loading="lazy"
        />

        <!-- After Image (Clipped Overlay) -->
        <div class="compare-after absolute inset-0 overflow-hidden">
          <img
            src="<?php echo esc_url($image_after['url']); ?>"
            alt="<?php echo esc_attr(threeddx_image_alt($image_after, trim(wp_strip_all_tags((string) $title) . ': after'))); ?>"
            class="compare-after-img no-hover-zoom absolute inset-0 h-full w-full object-cover"
            draggable="false"
            loading="lazy"
          />
        </div>

        <!-- Divider Handle -->
        <div
          class="compare-handle absolute inset-y-0 z-20"
          data-compare-handle
          role="slider"
          tabindex="0"
          aria-label="Before/after comparison position"
          aria-valuemin="0"
          aria-valuemax="100"
          aria-valuenow="50"
        >
          <span class="compare-handle-dot flex h-[50px] w-12 items-center justify-center rounded-[32px] border border-[#00B4D8] bg-white shadow-[0_6px_9px_rgba(0,0,0,0.25)]">
            <svg class="h-[22px] w-[22px] text-primary-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="m9 6-6 6 6 6M15 6l6 6-6 6" />
            </svg>
          </span>
        </div>

        <?php if ( ! $is_magnetix ) : ?>
        <span class="absolute bottom-6 left-6 z-20 flex h-10 items-center rounded-[32px] bg-primary-950 px-[17px] text-base font-semibold tracking-[0.577px] text-white backdrop-blur-sm md:text-xl lg:bottom-[46px] lg:left-10">
          Before
        </span>
        <span class="absolute bottom-6 right-6 z-20 flex h-10 items-center rounded-[32px] bg-primary-500 px-[17px] text-base font-semibold tracking-[0.577px] text-white backdrop-blur-sm md:text-xl lg:bottom-[46px] lg:right-10">
          After
        </span>
        <?php endif; ?>
      </div>
    <?php endif; ?>

  </div>
</section>

<style>
  /* Utility to hide scrollbar styling while keeping touch scrolling functional */
  .no-scrollbar::-webkit-scrollbar {
    display: none;
  }
  .no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
  }

  /* Before/After comparison slider */
  .compare-slider {
    --split: 50%;
    touch-action: none;
    cursor: ew-resize;
  }
  /* Figma (8630:9714): the slider spans the full 1152px content width, the same
     row as the stepper above it, at 1152 x 641. */
  .compare-slider--magnetix {
    width: 100%;
    aspect-ratio: 1152 / 641;
  }
  /* Figma (8630:9755) crops both photos inside the 1152 x 641 slider; the
     percentages keep that framing at every width. The left (yellow) photo
     is drawn at 1847 x 1380 from (-254, -293); the right (white) one at
     1245 x 830 from (-93, -95). */
  .compare-slider--magnetix .compare-before {
    position: absolute;
    left: -8.07%;
    top: -14.82%;
    width: 108.07%;
    height: 129.49%;
    max-width: none;
    object-fit: fill;
  }
  .compare-slider--magnetix .compare-after-img {
    inset: auto;
    left: -22.05%;
    top: -45.64%;
    width: 160.38%;
    height: 215.29%;
    max-width: none;
    object-fit: fill;
  }
  /* Figma starts the MagnetiX split in the middle, with its handle 13.5px under centre. */
  .compare-slider.compare-slider--magnetix {
    --split: 50%;
  }
  .compare-slider--magnetix .compare-handle-dot {
    top: calc(50% + 13.5px);
  }
  .compare-slider.is-dragging {
    user-select: none;
  }
  .compare-after {
    clip-path: inset(0 calc(100% - var(--split)) 0 0);
  }
  .compare-handle {
    left: var(--split);
    width: 2px;
    background: rgba(255, 255, 255, 0.85);
    transform: translateX(-50%);
    cursor: ew-resize;
  }
  /* MagnetiX (Figma 8630:9755): the divider is two 3px lines 2px apart (8px across) at every
     width, each fading from #0077B6 at the top to #00B4D8 at the bottom. */
  .compare-slider--magnetix .compare-handle {
    width: 8px;
    background: none;
  }
  .compare-slider--magnetix .compare-handle::before,
  .compare-slider--magnetix .compare-handle::after {
    content: '';
    position: absolute;
    inset-block: 0;
    width: 3px;
    background: linear-gradient(180deg, #0077b6 0%, #00b4d8 100%);
  }
  .compare-slider--magnetix .compare-handle::before { left: 0; }
  .compare-slider--magnetix .compare-handle::after { right: 0; }
  /* Figma (8630:9712) at 1440: the split starts 450px into the 1152px slider, and the
     divider is two 3px #00B4D8 -> #0077B6 lines, 4px apart. */
  @media (min-width: 1440px) {
    .compare-slider {
      --split: 39.0625%;
    }
    .compare-handle {
      width: 7px;
      background: none;
    }
    .compare-handle::before,
    .compare-handle::after {
      content: '';
      position: absolute;
      inset-block: 0;
      width: 3px;
      background: linear-gradient(180deg, #00b4d8 0%, #0077b6 100%);
    }
    .compare-handle::before { left: 0; }
    .compare-handle::after { right: 0; }
    /* Figma crops each photo inside the 1152 x 641 slider (Slider pre 1 / post 1):
       the left photo at 1428 x 1066 from (-218, -105), the right one at
       1148 x 765 from (12, -44). Both keep their own aspect ratio. */
    .compare-slider:not(.compare-slider--magnetix) .compare-after-img {
      inset: auto;
      left: -218.4px;
      top: -104.6px;
      width: 1428px;
      height: 1065.8px;
      max-width: none;
      object-fit: fill;
    }
    .compare-slider:not(.compare-slider--magnetix) .compare-before {
      position: absolute;
      left: 11.7px;
      top: -43.7px;
      width: 1148.3px;
      height: 765px;
      max-width: none;
      object-fit: fill;
    }
  }
  /* Above the handle's ::before/::after divider lines, which would otherwise paint over it. */
  .compare-handle-dot {
    z-index: 1;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
</style>
