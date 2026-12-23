<?php
/**
 * Cards: Workflow Guide layout (cards_workflow-guide).
 *
 * Workflow Hub "All-on-X Workflow" band (Figma 9123:52119): a 40/1.1 heading
 * (858px; a <span class="text-primary-500"> turns words cyan), then 48px apart:
 * three equal point cards (#F0F9FF, 1px #BCE7FE, 24px corners, 28px padding,
 * a 46px cyan-tint icon chip 20px over a 20/1.4 light #3B3B3B text), two
 * 628x353 videos 24px apart (64px white play disc over a pulse, plays in
 * place) each with an optional cyan outline button 12px under it, and a
 * navy-to-blue join bar (32px corners, 48x40 padding, a 24/1.2 bold white
 * line beside an orange button, a light shimmer passing over it).
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$points  = array_values( array_filter( (array) get_sub_field( 'points' ), fn( $p ) => ! empty( $p['text'] ) ) );
$videos  = array_values( (array) get_sub_field( 'videos' ) );
$cta     = get_sub_field( 'cta_text' );
$button  = get_sub_field( 'cta_button' );
$band    = threeddx_band();

$check = '<svg class="h-6 w-6" viewBox="0 0 23.92 23.92" fill="none" aria-hidden="true"><path d="M8.97 11.96L10.9633 13.9533L15.4483 9.46833M17.8415 4.98185C18.0467 5.47821 18.4407 5.87276 18.9367 6.07874L20.6761 6.79924C21.1725 7.00486 21.5668 7.39925 21.7725 7.89565C21.9781 8.39206 21.9781 8.94981 21.7725 9.44622L21.0525 11.1844C20.8468 11.681 20.8465 12.2393 21.0532 12.7357L21.7719 14.4734C21.8738 14.7193 21.9263 14.9828 21.9263 15.2489C21.9264 15.5151 21.874 15.7787 21.7721 16.0246C21.6703 16.2705 21.521 16.4939 21.3327 16.682C21.1445 16.8702 20.9211 17.0194 20.6751 17.1212L18.937 17.8412C18.4407 18.0464 18.0461 18.4404 17.8402 18.9364L17.1197 20.6759C16.9141 21.1723 16.5197 21.5667 16.0233 21.7723C15.5269 21.9779 14.9692 21.9779 14.4728 21.7723L12.7347 21.0523C12.2383 20.8472 11.6808 20.8476 11.1847 21.0535L9.4453 21.7729C8.94919 21.9781 8.39194 21.9779 7.89596 21.7725C7.39998 21.567 7.00582 21.1731 6.80007 20.6772L6.07939 18.9373C5.87415 18.4409 5.48022 18.0463 4.98418 17.8404L3.24481 17.1199C2.74864 16.9143 2.35438 16.5202 2.1487 16.0241C1.94301 15.528 1.94273 14.9705 2.14792 14.4741L2.86787 12.736C3.07298 12.2395 3.07256 11.682 2.86671 11.1859L2.14779 9.4452C2.04586 9.19933 1.99338 8.93579 1.99333 8.66964C1.99329 8.40348 2.04569 8.13993 2.14754 7.89403C2.24939 7.64814 2.39869 7.42472 2.58692 7.23655C2.77514 7.04838 2.99859 6.89914 3.24451 6.79737L4.98263 6.07739C5.47855 5.87233 5.87284 5.47888 6.07897 4.98339L6.79944 3.24396C7.00505 2.74756 7.39943 2.35316 7.89581 2.14755C8.3922 1.94193 8.94994 1.94193 9.44632 2.14755L11.1844 2.86752C11.6808 3.07264 12.2384 3.07222 12.7345 2.86636L14.4746 2.14866C14.9709 1.94316 15.5285 1.9432 16.0248 2.14878C16.5211 2.35436 16.9154 2.74864 17.121 3.24491L17.8417 4.98486L17.8415 4.98185Z" stroke="#00A1D5" stroke-width="1.99333" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$play  = '<svg class="h-8 w-8" viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M25.667 14c0 6.443-5.224 11.667-11.667 11.667S2.333 20.443 2.333 14 7.557 2.333 14 2.333 25.667 7.557 25.667 14Zm-13.146 4.326 5.508-3.541c.406-.261.61-.392.68-.558a.583.583 0 0 0 0-.454c-.07-.166-.274-.297-.68-.558l-5.508-3.541c-.468-.301-.702-.452-.896-.438a.583.583 0 0 0-.426.232c-.116.155-.116.434-.116.99v7.082c0 .557 0 .835.116.99.102.136.257.221.426.233.194.014.428-.137.896-.438Z" stroke="#00A1D5" stroke-width="2.333" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$arrow = '<svg class="h-[18px] w-[18px] transition-transform duration-300 group-hover:translate-x-0.5" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12m0 0-4.5-4.5M15 9l-4.5 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">

		<?php if ( $heading ) : ?>
			<h2 class="max-w-[858px] text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo wp_kses( $heading, array( 'span' => array( 'class' => array() ), 'br' => array() ) ); ?></h2>
		<?php endif; ?>

		<?php if ( $points ) : ?>
			<div class="grid gap-6 lg:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $points as $point ) : ?>
					<div class="flex flex-col gap-5 rounded-3xl border border-[#BCE7FE] bg-[#F0F9FF] p-6 md:p-7">
						<span class="flex h-[46px] w-[46px] items-center justify-center rounded-xl bg-[rgba(0,161,213,0.14)]"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<p class="text-lg font-light leading-[1.4] text-[#3B3B3B] md:text-xl"><?php echo esc_html( $point['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $videos ) : ?>
			<div class="grid gap-8 md:grid-cols-2 md:gap-6"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $videos as $video ) : ?>
					<?php
					$url   = $video['link']['url'] ?? '';
					$title = $video['title'] ?? '';
					$tag   = $url ? 'a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer" data-vg-video aria-label="' . esc_attr( sprintf( /* translators: %s: video title. */ __( 'Play video: %s', 'threeddx' ), $title ) ) . '"' : 'div';
					$pdf   = $video['button'] ?? null;
					?>
					<?php // No spinning hover outline round the video + PDF card (Aia, 16 Dec). ?>
					<div class="flex flex-col items-start gap-3" data-card-outline="off">
						<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> class="group relative block aspect-[628/353] w-full overflow-hidden rounded-3xl bg-primary-950">
							<?php if ( ! empty( $video['image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $video['image']['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $video['image'], $title ) ); ?>" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" loading="lazy">
							<?php endif; ?>
							<span class="video-thumbnail-overlay" aria-hidden="true"></span>
							<?php if ( is_page( 'workflow-hub' ) ) : ?>
								<?php get_template_part( 'template-parts/components/workflow-play' ); ?>
							<?php else : ?>
								<span class="vg-play pointer-events-none absolute left-1/2 top-1/2 flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center" aria-hidden="true">
									<span class="vg-pulse absolute inset-0 rounded-full bg-white"></span>
									<span class="relative flex h-full w-full items-center justify-center rounded-full bg-white transition-transform duration-300 group-hover:scale-110"><?php echo $play; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							<?php endif; ?>
						</<?php echo $url ? 'a' : 'div'; ?>>
						<?php if ( ! empty( $pdf['url'] ) ) : ?>
							<a href="<?php echo esc_url( $pdf['url'] ); ?>" class="group inline-flex items-center justify-center gap-2.5 rounded-full border border-primary-500 px-4 py-[11px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500 shadow-[0_8px_32px_rgba(4,135,179,0.2)] transition-colors hover:bg-primary-500 hover:text-white"<?php echo ! empty( $pdf['target'] ) ? ' target="' . esc_attr( $pdf['target'] ) . '" rel="noopener noreferrer"' : ''; ?>><?php echo esc_html( $pdf['title'] ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cta ) : ?>
			<div class="relative flex flex-col items-start gap-6 overflow-hidden rounded-[32px] bg-gradient-to-r from-[#032B3D] to-[#00668C] px-6 py-8 md:flex-row md:items-center md:gap-8 md:px-12 md:py-10"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<span class="wg-shimmer pointer-events-none absolute -top-[120px] left-0 h-[400px] w-40 bg-gradient-to-r from-white/0 via-white/[0.14] to-white/0" aria-hidden="true"></span>
				<p class="relative flex-1 text-xl font-bold !leading-[1.2] text-white md:text-2xl"><?php echo esc_html( $cta ); ?></p>
				<?php if ( ! empty( $button['url'] ) ) : ?>
					<a href="<?php echo esc_url( $button['url'] ); ?>" class="group relative inline-flex h-[46px] flex-none items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '"' : ''; ?>><?php echo esc_html( $button['title'] ); ?><?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
