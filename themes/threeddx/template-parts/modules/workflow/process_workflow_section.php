<?php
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
  <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans" data-section-lead>
    <?php if (!empty($intro_badge)): ?>
      <span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
        <?php echo esc_html($intro_badge); ?>
      </span>
    <?php endif; ?>

    <?php if (!empty($intro_heading)): ?>
      <h2 class="mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
        <?php echo $intro_heading; ?>
      </h2>
    <?php endif; ?>

    <?php if (!empty($intro_subheading)): ?>
      <p class="mt-4 text-xl text-neutral-600">
        <?php echo esc_html($intro_subheading); ?>
      </p>
    <?php endif; ?>
  </div>
<?php endif; ?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
  <!-- Outer Light Blue Container -->
  <div class="rounded-[2.5rem] bg-primary-50 border border-primary-300 p-6 md:p-16 text-center shadow-sm  border-neutral-200">

    <!-- Title -->
    <?php if (!empty($title)): ?>
      <h2 class="mx-auto mb-6 max-w-4xl text-3xl font-bold text-neutral-700 md:text-5xl">
        <?php echo $title; ?>
      </h2>
    <?php endif; ?>

    <!-- CTA Button -->
    <?php if (!empty($button['url'])): ?>
      <div class="mb-14 py-3.5">
        <a
          href="<?php echo esc_url($button['url']); ?>"
          target="<?php echo esc_attr($button['target'] ?: '_self'); ?>"
          class="inline-flex items-center justify-center gap-2 rounded-xl bg-secondary-500 px-6 py-3.5 text-sm font-semibold text-white shadow-md transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg btn-padding-adjust"
        >
          <?php echo esc_html($button['title'] ?: 'Schedule An Induction Session'); ?>
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
          </svg>
        </a>
      </div>
    <?php endif; ?>

    <!-- Process Workflow Timeline (Scrollable on small/medium screens) -->
    <?php if (!empty($steps)): ?>
      <div class="relative mx-auto">
        <div class="no-scrollbar overflow-x-auto pb-4 pt-2">
          <div class="flex min-w-max items-start px-4 lg:min-w-0 lg:px-0"<?php echo threeddx_reveal_group( 'step', 'x' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
            <?php foreach ($steps as $index => $step):
              $step_num = sprintf('%02d', $index + 1);
              $is_last  = $index === count($steps) - 1;
            ?>
              <div class="flex flex-shrink-0 items-start">
                <div class="group flex w-[130px] flex-col items-center text-center">
                  <!-- Circle Icon Box -->
                  <div class="relative mb-4 flex h-20 w-20 flex-shrink-0 items-center justify-center rounded-full border border-primary-100 bg-white shadow-md transition-transform duration-300 group-hover:scale-105 md:h-24 md:w-24">
                    <!-- Step Number Badge -->
                    <span class="absolute -left-1 -top-1 flex h-7 w-7 items-center justify-center rounded-full bg-primary-600 text-xs font-semibold text-white shadow">
                      <?php echo $step_num; ?>
                    </span>

                    <?php if (!empty($step['icon'])): ?>
                      <img
                        src="<?php echo esc_url($step['icon']['url']); ?>"
                        alt="<?php echo esc_attr($step['icon']['alt']); ?>"
                        class="h-14 w-14 object-contain"
                        loading="lazy"
                      />
                    <?php endif; ?>
                  </div>

                  <!-- Step Label -->
                  <?php if (!empty($step['title'])): ?>
                    <p class="text-xl font-medium leading-snug step-title-color">
                      <?php echo esc_html($step['title']); ?>
                    </p>
                  <?php endif; ?>
                </div>
              </div>

              <!-- Dashed Connecting Line (Renders between steps) -->
              <?php if (!$is_last): ?>
                <?php // Circle is 6rem in a 130px column, so 17px of empty column sits each side; the -18px margins pull the line to (and 1px under) each circle, and the top margin centres a 4px line on the circle's midline. ?>
                <div class="mt-[calc(3rem-2px)] -mx-[18px] hidden min-w-[32px] flex-1 border-t-4 border-dashed border-primary-500 md:block" data-reveal-line></div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <!-- Before/After Comparison Image -->
    <?php if (!empty($image_before) && !empty($image_after)): ?>
      <div class="compare-slider relative mx-auto overflow-hidden rounded-3xl shadow-xl" data-compare-slider>

        <!-- Before Image (Base Layer): shown at its own aspect ratio (no fixed height, no object-fit),
             and it sizes the slider; the After overlay fills that same box. -->

        <img
          src="<?php echo esc_url($image_before['url']); ?>"
          alt="<?php echo esc_attr($image_before['alt'] ?: 'Before'); ?>"
          width="<?php echo esc_attr($image_before['width'] ?? ''); ?>"
          height="<?php echo esc_attr($image_before['height'] ?? ''); ?>"
          class="no-hover-zoom block h-auto w-full"
          draggable="false"
          loading="lazy"
        />

        <!-- After Image (Clipped Overlay) -->
        <img
          src="<?php echo esc_url($image_after['url']); ?>"
          alt="<?php echo esc_attr($image_after['alt'] ?: 'After'); ?>"
          class="no-hover-zoom compare-after absolute inset-0 h-full w-full object-cover"
          draggable="false"
          loading="lazy"
        />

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
          <span class="compare-handle-dot flex h-9 w-9 items-center justify-center rounded-full bg-white shadow-md">
            <svg class="h-4 w-4 text-primary-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="m9 6-6 6 6 6M15 6l6 6-6 6" />
            </svg>
          </span>
        </div>

        <span class="absolute bottom-6 left-6 z-20 rounded-full bg-[#072d3b]/80 px-4 py-1.5 font-semibold text-white backdrop-blur-sm">
          Before
        </span>
        <span class="absolute bottom-6 right-6 z-20 rounded-full bg-primary-500 px-4 py-1.5 font-semibold text-white backdrop-blur-sm">
          After
        </span>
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
  .compare-handle-dot {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }
  .btn-padding-adjust {
  padding-left: 4.2rem;
    padding-right: 4.2rem;
  }
  .step-title-color{
    color:#525252;
  }
</style>
