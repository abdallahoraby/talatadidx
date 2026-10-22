<?php
/**
 * FAQ: Accordion layout (faq_accordion).
 *
 * faqs/quick_links fall back to hardcoded dummy content below when their
 * ACF default_value didn't populate (default_value isn't reliably applied
 * to repeaters -- same limitation noted in template-parts/footer/site-footer.php).
 *
 * @package threeddx
 */

// "Split" (2026 home page FAQ, Figma 7974:43041); see accordion-split.php.
if ( 'split' === get_sub_field( 'layout_style' ) ) {
	include __DIR__ . '/accordion-split.php';
	return;
}

$eyebrow        = get_sub_field( 'eyebrow' );
$heading        = get_sub_field( 'heading' );
$faqs           = get_sub_field( 'faqs' );
$quick_links    = get_sub_field( 'quick_links' );
$support_avatar = get_sub_field( 'support_avatar' );

$has_faq_content = false;
foreach ( (array) $faqs as $faq_row ) {
	if ( ! empty( $faq_row['question'] ) ) {
		$has_faq_content = true;
		break;
	}
}
if ( ! $has_faq_content ) {
	$faqs = array(
		array(
			'question'        => 'Is it possible to get my case sooner than the normal turnaround time?',
			'answer'          => "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			'open_by_default' => 1,
		),
		array(
			'question'        => 'What kind of impressions are acceptable to send?',
			'answer'          => '',
			'open_by_default' => 0,
		),
		array(
			'question'        => 'How do I print a shipping label?',
			'answer'          => '',
			'open_by_default' => 0,
		),
	);
}

$has_link_content = false;
foreach ( (array) $quick_links as $link_row ) {
	if ( ! empty( $link_row['label'] ) ) {
		$has_link_content = true;
		break;
	}
}
if ( ! $has_link_content ) {
	$quick_links = array(
		array( 'label' => 'Our Mission', 'url' => '#' ),
		array( 'label' => 'Awards', 'url' => '#' ),
		array( 'label' => 'Experience', 'url' => '#' ),
		array( 'label' => 'Success Story', 'url' => '#' ),
	);
}

$corner_class = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );
?>
<section class="bg-dot-grid relative overflow-hidden bg-neutral-950 px-6 py-16 text-center md:px-16 xl:px-20 <?php echo esc_attr( $corner_class ); ?>">

	<?php if ( $eyebrow ) : ?>
		<p class="text-caption uppercase tracking-widest text-neutral-400"><?php echo esc_html( $eyebrow ); ?></p>
	<?php endif; ?>
	<?php if ( $heading ) : ?>
		<h2 class="mt-2 font-display uppercase text-display-24 text-white md:text-display-30"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<?php if ( ! empty( $faqs ) ) : ?>
		<div class="mx-auto mt-10 max-w-3xl space-y-3 text-left" data-accordion>
			<?php foreach ( $faqs as $faq ) : ?>
				<?php
				$question = ! empty( $faq['question'] ) ? $faq['question'] : '';
				$answer   = ! empty( $faq['answer'] ) ? $faq['answer'] : '';
				$is_open  = ! empty( $faq['open_by_default'] );
				if ( ! $question ) {
					continue;
				}
				?>
				<div
					class="rounded-xl <?php echo $is_open ? 'bg-neutral-700' : 'bg-neutral-800'; ?>"
					data-accordion-item
					data-open="<?php echo $is_open ? 'true' : 'false'; ?>"
				>
					<button type="button" class="flex w-full items-center gap-3 p-5" data-accordion-trigger>
						<span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-primary-500/20 text-primary-400">
							<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.5 9a3.5 3.5 0 1 1 5 3.16c-.83.4-1.5 1.15-1.5 2.09v.25M12 17.5h.01"/></svg>
						</span>
						<span class="flex-1 font-bold text-white"><?php echo esc_html( $question ); ?></span>
						<span class="relative flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full border border-white/30 text-white" data-accordion-icon>
							<svg class="h-3 w-3 <?php echo $is_open ? 'hidden' : ''; ?>" data-icon-plus viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
							<svg class="h-3 w-3 <?php echo $is_open ? '' : 'hidden'; ?>" data-icon-minus viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M5 12h14"/></svg>
						</span>
					</button>
					<div
						class="grid transition-all duration-300 ease-in-out"
						style="grid-template-rows: <?php echo $is_open ? '1fr' : '0fr'; ?>"
						data-accordion-panel
					>
						<div class="overflow-hidden">
							<p class="px-5 pb-5 pl-16 text-neutral-300"><?php echo esc_html( $answer ); ?></p>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! empty( $quick_links ) ) : ?>
		<nav class="mt-10 flex flex-wrap items-center justify-center gap-3 text-caption uppercase tracking-wide text-white">
			<?php foreach ( $quick_links as $i => $link ) : ?>
				<?php if ( empty( $link['label'] ) ) : continue; endif; ?>
				<?php if ( $i > 0 ) : ?><span class="h-1 w-1 rounded-full bg-secondary-500"></span><?php endif; ?>
				<a href="<?php echo esc_url( $link['url'] ? $link['url'] : '#' ); ?>" class="underline underline-offset-4 hover:text-primary-300">
					<?php echo esc_html( $link['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>

	<?php if ( $support_avatar ) : ?>
		<img
			src="<?php echo esc_url( $support_avatar['url'] ); ?>"
			alt="<?php echo esc_attr( $support_avatar['alt'] ); ?>"
			class="absolute -bottom-6 right-8 h-14 w-14 rounded-full border-4 border-neutral-900 object-cover"
			loading="lazy"
		>
	<?php endif; ?>

</section>
