<?php

/**
 * Cards:Solutions Grid Section (solution-grid-section).
 *
 * @package threeddx
 */
$title = get_sub_field('title');
$cards = get_sub_field('cards');
?>


<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 mt-6 font-sans">
  <?php if (!empty($title)): ?>
    <h2 class="text-5xl md:text-5xl font-bold text-slate-900 mb-10">
      <?php echo $title; ?>
    </h2>
  <?php endif; ?>

 <?php if (!empty($cards)): ?>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php foreach ($cards as $card):
      // 1. Store full class strings so Tailwind's JIT scanner can find them
      $is_wide = ($card['card_width'] === 'wide');
      $span_classes = $is_wide ? 'md:col-span-2' : '';
    ?>

      <div class="flex flex-col justify-between rounded-[1.75rem] border border-neutral-100 bg-neutral-50 shadow-sm transition-shadow duration-300 ease-out hover:shadow-md <?php echo esc_attr($span_classes); ?>">

        <div>
          <?php if (!empty($card['image'])): ?>
            <div class="relative w-full h-24rm overflow-hidden rounded-t-1rem bg-white">
              <img
                src="<?php echo esc_url($card['image']['url']); ?>"
                alt="<?php echo esc_attr($card['image']['alt']); ?>"
                class="h-full w-full object-cover"
                loading="lazy"
              />
              <?php if (!$is_wide): ?>
                <!-- Fades the photo into the card background instead of a hard edge -->
                <!-- <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-neutral-50 to-transparent"></div> -->
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if (!$is_wide): ?>
            <div class="px-6 pb-6 pt-07">
              <?php if (!empty($card['title'])): ?>
                <h3 class="text-lg font-bold header-c mb-2">
                  <?php echo esc_html($card['title']); ?>
                </h3>
              <?php endif; ?>

              <?php if (!empty($card['description'])): ?>
                <p class="margin-normal-txt descr-c text-xl leading-relaxed">
                  <?php echo esc_html($card['description']); ?>
                </p>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($is_wide): ?>
          <?php if (!empty($card['title']) || !empty($card['description']) || !empty($card['link'])): ?>
            <div class="footer-btn items-end justify-between gap-6">
              <div>
                <?php if (!empty($card['title'])): ?>
                  <h3 class="text-lg font-bold header-c mb-2">
                    <?php echo esc_html($card['title']); ?>
                  </h3>
                <?php endif; ?>

                <?php if (!empty($card['description'])): ?>
                  <p class="margin-wide-txt max-w-sm descr-c text-xl leading-relaxed">
                    <?php echo esc_html($card['description']); ?>
                  </p>
                <?php endif; ?>
              </div>

              <?php if (!empty($card['link'])): ?>
                <a
                  href="<?php echo esc_url($card['link']['url']); ?>"
                  target="<?php echo esc_attr($card['link']['target'] ?: '_self'); ?>"
                  class="bg-primary-500 text-white hover:bg-primary-600 py-2.5 px-4 rounded-lg flex flex-shrink-0 items-center justify-center gap-2 whitespace-nowrap transition-colors min-h-2rm group lg:w-1/2"
                >
                  <?php echo esc_html($card['link']['title'] ?: 'Explore more'); ?>
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                  </svg>
                </a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        <?php elseif (!empty($card['link'])): ?>
          <div class="footer-btn">
            <a
              href="<?php echo esc_url($card['link']['url']); ?>"
              target="<?php echo esc_attr($card['link']['target'] ?: '_self'); ?>"
              class="bg-primary-500 text-white hover:bg-primary-600 w-full py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition-colors min-h-2rm group"
            >
              <?php echo esc_html($card['link']['title'] ?: 'Explore more'); ?>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
              </svg>
            </a>
          </div>
        <?php endif; ?>

      </div>

    <?php endforeach; ?>
  </div>
<?php endif; ?>
</section>

<!-- Smooth Grid Animation Styles -->
<style>
  .min-h-2rm{
    min-height: 2.3rem;
  }
  .rounded-t-1rem{
   border-top-left-radius: 1.75rem;
    border-top-right-radius: 1.75rem;
  }
  .footer-btn{
    display: flex;
    margin-top: auto;
    margin: 1rem;
  }
  .margin-wide-txt{
    margin-top: 1.5rem;
    margin-right: 2rem;
  }
  .margin-normal-txt{
        margin-bottom: -1rem;
        margin-top: 1.5rem;
  }
  .h-24rm{
    height: 24rem;
  }
  .pt-07{
    padding-top: 0.7rem
  }
  .header-c{
    color:#032B3C
  }
  .descr-c{
    color:#56666E;
    font-weight: 300;
  }
</style>