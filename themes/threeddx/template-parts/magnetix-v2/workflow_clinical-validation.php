<?php
/**
 * MagnetiX Redesign: clinical validation (workflow_clinical-validation).
 *
 * A bento grid: the heading tile, a tall image tile with the quote in glass
 * over it, one small tile per review point, and a call-to-action tile.
 *
 * @package threeddx
 */

$title       = get_sub_field( 'title' );
$description = get_sub_field( 'description' );
$list_intro  = get_sub_field( 'list_intro' );
$items       = get_sub_field( 'items' );
$image       = get_sub_field( 'image' );
$quote       = get_sub_field( 'quote' );
$button      = get_sub_field( 'button' );
$items       = is_array( $items ) ? $items : array();
?>

<section class="mx-section mx-validate">
	<div class="mx-shell">
		<div class="mx-bento">
			<div class="mx-tile mx-tile--intro" data-mx-reveal>
				<?php threeddx_mx_eyebrow( __( 'Mandatory fine-tuning', 'threeddx' ) ); ?>
				<?php if ( $title ) : ?>
					<h2 class="mx-h2" data-mx-split><?php echo wp_kses_post( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $description ) : ?>
					<p class="mx-lead"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $image['url'] ) ) : ?>
				<figure class="mx-tile mx-tile--image" data-mx-reveal style="--mx-delay:120ms">
					<?php threeddx_mx_img( $image, 'mx-tile__img' ); ?>
					<?php if ( $quote ) : ?>
						<blockquote class="mx-glass mx-tile__quote">
							<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9.6 8.4c-2.4 0-4.32 1.92-4.32 4.32 0 2.28 1.8 4.08 4.08 4.08.24 1.68-1.2 3.24-3.36 3.6v2.4c3.84-.36 6.72-3.12 6.72-6.96V12.6c0-2.4-1.44-4.2-3.12-4.2zm10.8 0c-2.4 0-4.32 1.92-4.32 4.32 0 2.28 1.8 4.08 4.08 4.08.24 1.68-1.2 3.24-3.36 3.6v2.4c3.84-.36 6.72-3.12 6.72-6.96V12.6c0-2.4-1.44-4.2-3.12-4.2z"/></svg>
							<p><?php echo esc_html( $quote ); ?></p>
						</blockquote>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<?php if ( $items ) : ?>
				<div class="mx-tile mx-tile--list" data-mx-reveal style="--mx-delay:200ms">
					<?php if ( $list_intro ) : ?>
						<p class="mx-tile__label"><?php echo esc_html( $list_intro ); ?></p>
					<?php endif; ?>
					<ol class="mx-checklist">
						<?php foreach ( $items as $i => $item ) : ?>
							<li class="mx-checklist__item" data-mx-reveal style="--mx-delay:<?php echo 250 + (int) $i * 80; ?>ms">
								<span class="mx-checklist__icon">
									<?php if ( ! empty( $item['icon']['url'] ) ) : ?>
										<?php threeddx_mx_img( $item['icon'], '' ); ?>
									<?php else : ?>
										<?php echo threeddx_mx_check(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<?php endif; ?>
								</span>
								<span class="mx-checklist__text"><?php echo esc_html( isset( $item['text'] ) ? $item['text'] : '' ); ?></span>
								<span class="mx-checklist__num" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $button['url'] ) ) : ?>
				<div class="mx-tile mx-tile--cta" data-mx-reveal style="--mx-delay:300ms">
					<span class="mx-tile__big" aria-hidden="true">
						<span data-mx-count="<?php echo (int) count( $items ); ?>"><?php echo (int) count( $items ); ?></span>
					</span>
					<p><?php esc_html_e( 'decisions settled with a 3DDX dentist before the first incision.', 'threeddx' ); ?></p>
					<?php threeddx_mx_button( $button, 'solid' ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
