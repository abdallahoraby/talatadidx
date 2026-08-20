<?php

/**
 * Cards:Solutions Grid Section With Icon (solutions-grid-section-with-icon).
 *
 * @package threeddx
 */
$title = get_sub_field('title');
$cards = get_sub_field('cards');
?>


<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 py-16 font-sans">
  <?php if (!empty($title)): ?>
    <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-10">
      <?php echo $title; ?>
    </h2>
  <?php endif; ?>

 <?php if (!empty($cards)): ?>
  <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-6">
    <?php foreach ($cards as $card): ?>
      <div class="flex flex-col justify-between rounded-2xl border border-neutral-100 bg-neutral-50 shadow-sm transition-shadow duration-300 ease-out hover:shadow-md ">

          <?php if (!empty($card['icon'])): ?>
            <div class="w-full h-24 rounded mb-6 flex overflow-hidden rounded-t-1rem">
              <img
                src="<?php echo esc_url($card['icon']['url']); ?>"
                alt="<?php echo esc_attr($card['icon']['alt']); ?>"
                class="marg-1 rounded-2xl object-contain"
              />
            </div>
          <?php endif; ?>
          
          <div class="p-6">
            <?php if (!empty($card['title'])): ?>
              <h4 class="text-xl font-bold text-neutral-900 mb-2">
                <?php echo esc_html($card['title']); ?>
              </h4>
            <?php endif; ?>

            <?php if (!empty($card['description'])): ?>
              <p class="text-neutral-500 text-sm leading-relaxed mb-6">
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
</style>