<?php
/**
 * Cards: Service Hub layout (cards_service-hub).
 *
 * "Support When You Need It" — a dark panel with a badge + heading +
 * description on the left, and a radial hub diagram on the right: a center
 * circle connected by dashed lines to up to 6 labeled service nodes.
 *
 * Figma (Final Restorations 2846:24688, at 1440px): a black 1280px panel,
 * 32px radius, 64px padding, with the dotted wave across its top 419px and
 * three soft cyan glows; a 309px text column (dark pill, 16px to a 48/1.2
 * heading, 20px to medium 20px #E6E6E6 text with bold white phrases) and the
 * diagram pushed to the row's two ends, centred against each other.
 *
 * The diagram follows the Figma frame (all values in Figma px, box 806 x
 * 410): src/scss/components/_service-hub.scss scales it with its container and
 * collapses it to a stacked list on narrow screens; the connectors are laid
 * out by src/js/components/service-hub.js so each stops at its node's edge.
 *
 * @package threeddx
 */

$background_image = get_sub_field( 'background_image' );
$badge             = get_sub_field( 'badge' );
$heading           = get_sub_field( 'heading' );
$description       = get_sub_field( 'description' );
$center_line_1     = get_sub_field( 'center_line_1' );
$center_line_2     = get_sub_field( 'center_line_2' );
$services          = get_sub_field( 'services' );
$corner_class      = threeddx_corner_class( get_sub_field( 'corner_rounding' ) );

// The panel builds its own backdrop (below), so the Background Image is not used.
$glow = 'pointer-events-none absolute h-[1030px] w-[934px] -translate-x-1/2 rounded-[50%] bg-[#0A91B0] [filter:blur(365px)]';

// Diagram geometry from Figma (px inside the 806 x 410 box). Left-hand nodes
// are placed by their left edge, right-hand ones by their right edge, so a
// longer label always grows toward the hub. w is the node's width in the
// design, used as a minimum so a longer label can still grow it. cx/cy is the
// node centre used for the connector before the script refines it to the
// node's edge.
$diagram_width  = 806;
$diagram_height = 410;
$hub_center     = array( 423.5, 214.64 );
$slots          = array(
	array( 'side' => 'left', 'x' => 92, 'y' => 1.32, 'w' => 194, 'cx' => 189, 'cy' => 29.32 ),
	array( 'side' => 'left', 'x' => 528, 'y' => 1.32, 'w' => 164, 'cx' => 610, 'cy' => 29.32 ),
	array( 'side' => 'right', 'x' => 536, 'y' => 182, 'w' => 272, 'cx' => 134, 'cy' => 210 ),
	array( 'side' => 'right', 'x' => 0, 'y' => 182, 'w' => 222, 'cx' => 695, 'cy' => 210 ),
	array( 'side' => 'right', 'x' => 484, 'y' => 353.36, 'w' => 199, 'cx' => 222.5, 'cy' => 381.36 ),
	array( 'side' => 'right', 'x' => 61, 'y' => 353.36, 'w' => 249, 'cx' => 620.5, 'cy' => 381.36 ),
);

$visible_services = array();
if ( ! empty( $services ) && is_array( $services ) ) {
	foreach ( $services as $index => $service ) {
		if ( isset( $slots[ $index ] ) && ! empty( $service['text'] ) ) {
			$visible_services[ $index ] = $service;
		}
	}
}
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 xl:px-20 font-sans [font-optical-sizing:none]">
	<div class="relative isolate overflow-hidden bg-black p-6 md:p-10 xl:p-16 <?php echo esc_attr( $corner_class ?: 'rounded-[32px]' ); ?>">

		<div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
			<div class="absolute inset-x-0 top-0 h-[419px] overflow-hidden">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/guides-dot-wave.png' ) ); ?>" alt="" class="absolute left-0 top-0 h-[100.05%] w-[103.13%] max-w-none object-cover opacity-60" loading="lazy">
			</div>
			<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%-454px)] top-[618px]"></div>
			<div class="<?php echo esc_attr( $glow ); ?> left-[calc(50%+794px)] top-[614px]"></div>
			<div class="<?php echo esc_attr( $glow ); ?> left-1/2 top-[-604px]"></div>
		</div>

		<?php // Figma: text column 309px, diagram 806px, pushed to the ends and vertically centred against each other; the copy keeps its full 309px from 1280 so it wraps like Figma (stacked, text first, below 1200px). ?>
		<div class="grid gap-10 min-[1200px]:grid-cols-[minmax(0,309fr)_minmax(0,806fr)] min-[1200px]:items-center min-[1200px]:gap-[37px] xl:grid-cols-[309px_minmax(0,1fr)]">

			<div class="sh-copy max-w-[25rem] min-[1200px]:max-w-none"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="mb-4 inline-flex items-center rounded-[40px] border border-white/[0.12] bg-white/[0.08] px-[13px] py-[9px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-white backdrop-blur-md md:whitespace-nowrap">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mb-5 text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]">
						<?php echo nl2br( wp_kses_post( trim( $heading ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) :
					$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
				?>
					<div class="sh-copy__body space-y-7 text-[18px] leading-[1.4] md:text-xl"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
						<?php foreach ( $paragraphs as $paragraph ) :
							$paragraph = trim( $paragraph );
							if ( '' === $paragraph ) {
								continue;
							}
						?>
							<p><?php echo wp_kses_post( $paragraph ); ?></p>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $visible_services ) ) : ?>
				<div class="sh-diagram" data-service-hub data-design-width="<?php echo esc_attr( $diagram_width ); ?>">
					<div class="sh-canvas" data-sh-canvas role="group" aria-label="<?php esc_attr_e( 'Available services connected to 3DDX', 'threeddx' ); ?>">

						<svg class="sh-lines" viewBox="0 0 <?php echo esc_attr( $diagram_width . ' ' . $diagram_height ); ?>" aria-hidden="true" focusable="false">
							<?php foreach ( $visible_services as $index => $service ) : ?>
								<line
									data-sh-line="<?php echo esc_attr( $index ); ?>"
									x1="<?php echo esc_attr( $hub_center[0] ); ?>" y1="<?php echo esc_attr( $hub_center[1] ); ?>"
									x2="<?php echo esc_attr( $slots[ $index ]['cx'] ); ?>" y2="<?php echo esc_attr( $slots[ $index ]['cy'] ); ?>"
								/>
							<?php endforeach; ?>
						</svg>

						<div class="sh-hub" data-sh-hub>
							<?php if ( $center_line_1 ) : ?>
								<span class="sh-hub__eyebrow"><?php echo esc_html( $center_line_1 ); ?></span>
							<?php endif; ?>
							<?php if ( $center_line_2 ) : ?>
								<span class="sh-hub__title"><?php echo esc_html( $center_line_2 ); ?></span>
							<?php endif; ?>
						</div>

						<ul class="sh-nodes">
							<?php foreach ( $visible_services as $index => $service ) : ?>
								<li
									class="sh-node sh-node--<?php echo esc_attr( $slots[ $index ]['side'] ); ?>"
									data-sh-node="<?php echo esc_attr( $index ); ?>"
										<?php echo threeddx_card_outline( '#35C3FC', '#0077B6' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									style="--x:<?php echo esc_attr( $slots[ $index ]['x'] ); ?>;--y:<?php echo esc_attr( $slots[ $index ]['y'] ); ?>;--w:<?php echo esc_attr( $slots[ $index ]['w'] ); ?>"
								>
									<span class="sh-node__dot" aria-hidden="true"></span>
									<span class="sh-node__label"><?php echo esc_html( trim( $service['text'] ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>

					</div>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>
