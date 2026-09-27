<?php
$title       = get_sub_field('title');
$description = get_sub_field('description');
$list_intro  = get_sub_field('list_intro');
$items       = get_sub_field('items');
$image       = get_sub_field('image');
$quote       = get_sub_field('quote');
$button      = get_sub_field('button');
$corner_class = threeddx_corner_class( get_sub_field('corner_rounding') );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 border-primary-300 font-sans">
  <div class="overflow-hidden rounded-[2.5rem] bg-primary-50 border border-primary-300 p-6 md:p-16 <?php echo esc_attr($corner_class); ?>">
    <div class="grid lg:grid-cols-2 lg:items-start">

      <!-- Text + Review Timeline -->
      <div class="text-left left-m-width">
        <?php if (!empty($title)): ?>
          <h2 class="mb-4 text-3xl font-bold leading-tight text-neutral-700 md:text-4xl lg:text-5xl max-w-sm">
            <?php echo $title; ?>
          </h2>
        <?php endif; ?>

        <?php if (!empty($description)): ?>
          <p class="mb-4 text-grey text-xl font-medium">
            <?php echo esc_html($description); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($list_intro)): ?>
          <p class="mb-6 text-xl text-grey font-medium">
            <?php echo esc_html($list_intro); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($items)): ?>
          <ul<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
            <?php foreach ($items as $index => $item):
              $is_last = $index === count($items) - 1;
            ?>
              <li class="relative flex gap-4 <?php echo $is_last ? '' : 'pb-12'; ?>">
                <?php if (!$is_last): ?>
                  <?php // Circle is 3.5rem tall; the connector starts 0.75rem below it and stops 0.75rem above the next one. ?>
                  <span class="absolute left-7 top-[4.25rem] bottom-3 -translate-x-1/2 border-l-2 border-secondary-300

                  w-0.5 bg-gradient-to-b from-[#f97316] to-transparent
                  "></span>
                <?php endif; ?>

                <span class="relative z-10 flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-primary-50">
                  <?php if (!empty($item['icon'])): ?>
                    <img
                      src="<?php echo esc_url($item['icon']['url']); ?>"
                      alt="<?php echo esc_attr($item['icon']['alt']); ?>"
                      class="h-14 w-14 object-contain"
                      loading="lazy"
                    />
                  <?php endif; ?>
                </span>

                <p class="pt-3.5 text-grey text-xl font-medium">
                  <?php echo esc_html($item['text']); ?>
                </p>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Image + Quote + CTA -->
      <div>
        <?php if (!empty($image)): ?>
          <div class="relative bg-neutral-100 ">
            <img
              src="<?php echo esc_url($image['url']); ?>"
              alt="<?php echo esc_attr($image['alt'] ?: $title); ?>"
              class="h-full w-full object-cover rounded-[1.75rem]"
              loading="lazy"
            />
            <!-- <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-b from-transparent to-primary-50" aria-hidden="true"></div> -->
          </div>
        <?php endif; ?>

        <?php if (!empty($quote)): ?>
          <div class="relative z-10 mt-6 rounded-3xl border border-white/40 bg-white/30 px-8 py-6 text-center shadow-lg backdrop-blur-md md:px-14 md:py-7">
            <span class="pointer-events-none absolute left-3 top-2 font-serif text-6xl leading-none text-secondary-500 select-none md:left-5 md:top-3 md:text-8xl" aria-hidden="true">&ldquo;</span>
            <span class="pointer-events-none absolute right-3 top-2 font-serif text-6xl leading-none text-secondary-500 select-none md:right-5 md:top-3 md:text-8xl" aria-hidden="true">&rdquo;</span>
            <p class="text-xl font-semibold leading-[1.5] text-neutral-900">
              <?php
                $comma_pos = strpos( $quote, ',' );
                if ( false !== $comma_pos ) {
                  $quote_line_1 = substr( $quote, 0, $comma_pos + 1 );
                  $quote_line_2 = trim( substr( $quote, $comma_pos + 1 ) );
                  echo esc_html( $quote_line_1 ) . '<br>' . esc_html( $quote_line_2 );
                } else {
                  echo esc_html( $quote );
                }
              ?>
            </p>
          </div>
        <?php endif; ?>

        <?php if (!empty($button['url'])): ?>
          <a
            href="<?php echo esc_url($button['url']); ?>"
            target="<?php echo esc_attr($button['target'] ?: '_self'); ?>"
            class="mt-6 flex items-center justify-center gap-2 rounded-xl bg-secondary-500 px-6 py-2 text-white shadow-md transition-colors duration-300 hover:bg-secondary-600 hover:shadow-lg "
          >
            <?php echo esc_html($button['title'] ?: 'Book a Fine-Tuning Session'); ?>
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
            </svg>
          </a>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<style>
  .left-m-width{
    max-width: 30rem;
  }
  .text-grey{
    color:#4D4D4D
  }
  .icon-s{
    margin-top: -4px;
  }

  @utility gradient-connector-orange {
  width: 2px;
  background: linear-gradient(to bottom, #f97316 0%, rgba(249, 115, 22, 0) 100%);
}
  </style>
