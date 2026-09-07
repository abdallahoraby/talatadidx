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


<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 font-sans">
  <?php if (!empty($badge)): ?>
    <span class="mb-4 inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
      <?php echo esc_html($badge); ?>
    </span>
  <?php endif; ?>

  <?php if (!empty($title)): ?>
    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-10">
      <?php echo $title; ?>
    </h2>
  <?php endif; ?>

 <?php if (!empty($cards)): ?>
  <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6">
    <?php foreach ($cards as $index => $card):
      $is_primary = 0 === $index;
    ?>
      <div class="flex flex-col justify-between rounded-2xl transition-shadow duration-300 ease-out hover:shadow-md <?php echo $is_primary ? 'bg-gradient-to-br from-primary-700 to-primary-400' : 'border border-neutral-100'; ?>">

          <?php if (!empty($card['icon'])): ?>
            <div class="w-full h-24 rounded flex overflow-hidden rounded-t-1rem <?php echo $is_primary ? '' : ''; ?>">
              <img
                src="<?php echo esc_url($card['icon']['url']); ?>"
                alt="<?php echo esc_attr($card['icon']['alt']); ?>"
                class="marg-1 rounded-2xl object-contain"
              />
            </div>
          <?php endif; ?>

          <div class="padding-l-r-b">
            <?php if (!empty($card['title'])): ?>
              <h4 class="text-xl font-bold mb-10 mt-2 <?php echo $is_primary ? 'text-white' : 'text-neutral-900'; ?>">
                <?php echo esc_html($card['title']); ?>
              </h4>
            <?php endif; ?>

            <?php if (!empty($card['description'])): ?>
              <p class="leading-relaxed mb-6 <?php echo $is_primary ? 'text-white' : 'text-neutral-500'; ?>">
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
</style>