<?php
/**
 * Cards: Service Hub layout (cards_service-hub).
 *
 * "Support When You Need It" — a dark panel with a badge + heading +
 * description on the left, and a radial hub diagram on the right: a center
 * circle connected by dashed lines to up to 6 labeled service nodes.
 *
 * The diagram follows the Figma frame (all values in Figma px, box 807.8 x
 * 409): src/scss/components/_service-hub.scss scales it with its container and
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

$bg_url = ! empty( $background_image['url'] ) ? $background_image['url'] : null;

// Diagram geometry from Figma (px inside the 807.8 x 409 box). Left-hand nodes
// are placed by their left edge, right-hand ones by their right edge, so a
// longer label always grows toward the hub. w is the node's width in the
// design, used as a minimum so a longer label can still grow it. cx/cy is the
// node centre used for the connector before the script refines it to the
// node's edge.
$diagram_width  = 807.8;
$diagram_height = 409;
$hub_center     = array( 425.7, 212.5 );
$slots          = array(
	array( 'side' => 'left', 'x' => 94.6, 'y' => 0, 'w' => 206.9, 'cx' => 197.6, 'cy' => 28 ),
	array( 'side' => 'right', 'x' => 108.8, 'y' => 0, 'w' => 169.3, 'cx' => 614.9, 'cy' => 28 ),
	array( 'side' => 'left', 'x' => 0, 'y' => 180.8, 'w' => 273.1, 'cx' => 136.1, 'cy' => 208.9 ),
	array( 'side' => 'right', 'x' => 0, 'y' => 180.8, 'w' => 222, 'cx' => 697.3, 'cy' => 208.9 ),
	array( 'side' => 'left', 'x' => 127.2, 'y' => 352.5, 'w' => 197.7, 'cx' => 225.6, 'cy' => 380.6 ),
	array( 'side' => 'right', 'x' => 61.1, 'y' => 352.5, 'w' => 244.6, 'cx' => 624.9, 'cy' => 380.6 ),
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

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">
	<div
		class="overflow-hidden rounded-[2.5rem] bg-cover p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<?php // Figma: text column 344px, diagram 808px, vertically centred against each other. ?>
		<div class="grid gap-10 lg:grid-cols-[minmax(0,344fr)_minmax(0,808fr)] lg:items-center lg:gap-0">

			<div class="sh-copy max-w-[25rem] lg:max-w-none"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( $badge ) : ?>
					<span class="mb-4 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mb-6 text-2xl font-bold leading-tight text-white md:text-5xl md:leading-[1.2]">
						<?php echo nl2br( wp_kses_post( $heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) :
					$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
				?>
					<div class="sh-copy__body space-y-4 text-xl font-medium descr-text-color"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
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

<style>
		.descr-text-color{
		color:#E6E6E6
	}
	</style>
