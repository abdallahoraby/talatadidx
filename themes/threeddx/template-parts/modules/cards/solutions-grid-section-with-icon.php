<?php

/**
 * Cards:Solutions Grid Section With Icon (solutions-grid-section-with-icon).
 *
 * @package threeddx
 */
$badge = get_sub_field('badge');
$title = get_sub_field('title');
$cards = get_sub_field('cards');
?>


<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
  <?php if (!empty($badge)): ?>
    <span class="mb-4 inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
      <?php echo esc_html($badge); ?>
    </span>
  <?php endif; ?>

  <?php if (!empty($title)): ?>
    <h2 class="text-3xl font-bold leading-tight md:text-5xl font-bold text-slate-900 mb-10">
      <?php echo $title; ?>
    </h2>
  <?php endif; ?>

 <?php if (!empty($cards)): ?>
  <?php // The gradient appears on the hovered card only; no card is highlighted by default (see components/_icon-cards.scss). ?>
  <div class="sg-grid grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
    <?php foreach ($cards as $card): ?>
      <div class="sg-card relative flex flex-col justify-start overflow-hidden rounded-2xl border border-neutral-100 transition-shadow duration-300 ease-out hover:shadow-md">
          <span class="sg-card__bg" aria-hidden="true"></span>

          <?php if (!empty($card['icon'])): ?>
            <div class="w-full h-18 rounded flex overflow-hidden rounded-t-1rem">
              <img
                src="<?php echo esc_url($card['icon']['url']); ?>"
                alt="<?php echo esc_attr($card['icon']['alt']); ?>"
                class="marg-1 rounded-2xl object-contain"
                loading="lazy"
              />
            </div>
          <?php endif; ?>

          <div class="padding-l-r-b">
            <?php if (!empty($card['title'])): ?>
              <h3 class="sg-card__title text-xl font-bold mb-10 mt-2">
                <?php echo esc_html($card['title']); ?>
              </h3>
            <?php endif; ?>

            <?php if (!empty($card['description'])): ?>
              <p class="sg-card__text leading-relaxed mb-6">
                <?php echo esc_html($card['description']); ?>
              </p>
            <?php endif; ?>
          </div>

      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
</section>
<style>
  .marg-1{
    margin: 1rem;
  }
  .rounded-t-1rem{
   border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
  }
  .padding-l-r-b{
        padding-left: 1.5rem;
    padding-right: 1.5rem;
    padding-bottom: 1.5rem;
  }
  .h-18{
    height: 5.2rem;
  }
</style>