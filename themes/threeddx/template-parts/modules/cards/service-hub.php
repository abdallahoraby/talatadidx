<?php
/**
 * Cards: Service Hub layout (cards_service-hub).
 *
 * "Support When You Need It" — a dark panel with a badge + heading +
 * description on the left, and a radial hub diagram on the right: a center
 * circle connected by dashed lines to up to 6 labeled service nodes.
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

// Fixed hub-diagram geometry (viewBox units). Each slot pairs a foreignObject
// box (for the pill label) with the point its connector line ends at.
$slots = array(
	array( 'box' => array( 20, 90, 220, 50 ), 'anchor' => array( 240, 115 ) ),
	array( 'box' => array( 460, 90, 220, 50 ), 'anchor' => array( 460, 115 ) ),
	array( 'box' => array( 0, 275, 220, 50 ), 'anchor' => array( 220, 300 ) ),
	array( 'box' => array( 480, 275, 220, 50 ), 'anchor' => array( 480, 300 ) ),
	array( 'box' => array( 20, 460, 220, 50 ), 'anchor' => array( 240, 485 ) ),
	array( 'box' => array( 460, 460, 220, 50 ), 'anchor' => array( 460, 485 ) ),
);
$center = array( 350, 300 );
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-16 font-sans py-10">
	<div
		class="overflow-hidden rounded-[2.5rem] bg-primary-950 bg-cover bg-center p-6 md:p-16 <?php echo esc_attr( $corner_class ); ?>"
		<?php if ( $bg_url ) : ?>
			style="background-image: url('<?php echo esc_url( $bg_url ); ?>');"
		<?php endif; ?>
	>
		<div class="grid gap-10 lg:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">

			<div class="max-w-20rem">
				<?php if ( $badge ) : ?>
					<span class="mb-4 inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-2 text-white/90 backdrop-blur-md">
						<?php echo esc_html( $badge ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $heading ) : ?>
					<h2 class="mb-6 text-2xl font-bold leading-tight text-white md:text-5xl">
						<?php echo nl2br( wp_kses_post( $heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h2>
				<?php endif; ?>

				<?php if ( $description ) :
					$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $description ) );
				?>
					<div class="space-y-4 text-xl text-white/80">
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

			<?php if ( ! empty( $services ) && is_array( $services ) ) : ?>
				<div class="mx-auto w-full">
					<svg viewBox="0 0 700 600" class="h-auto w-full" role="img" aria-label="Available services connected to 3DDX">

						<?php foreach ( $services as $index => $service ) :
							if ( ! isset( $slots[ $index ] ) || empty( $service['text'] ) ) {
								continue;
							}
							list( $ax, $ay ) = $slots[ $index ]['anchor'];
						?>
							<line
								x1="<?php echo esc_attr( $center[0] ); ?>" y1="<?php echo esc_attr( $center[1] ); ?>"
								x2="<?php echo esc_attr( $ax ); ?>" y2="<?php echo esc_attr( $ay ); ?>"
								stroke="rgba(255,255,255,0.25)" stroke-width="1.5" stroke-dasharray="5 5"
							/>
						<?php endforeach; ?>

						<circle cx="<?php echo esc_attr( $center[0] ); ?>" cy="<?php echo esc_attr( $center[1] ); ?>" r="85" fill="#00A1D5" style="filter: drop-shadow(0 12px 24px rgba(0,161,213,0.55));" />
						<circle cx="<?php echo esc_attr( $center[0] ); ?>" cy="<?php echo esc_attr( $center[1] ); ?>" r="85" fill="url(#service-hub-glow)" />

						<defs>
							<radialGradient id="service-hub-glow" cx="35%" cy="30%" r="75%">
								<stop offset="0%" stop-color="#ffffff" stop-opacity="0.35" />
								<stop offset="100%" stop-color="#ffffff" stop-opacity="0" />
							</radialGradient>
						</defs>

						<foreignObject x="<?php echo esc_attr( $center[0] - 85 ); ?>" y="<?php echo esc_attr( $center[1] - 85 ); ?>" width="170" height="170">
							<div xmlns="http://www.w3.org/1999/xhtml" class="flex h-full w-full flex-col items-center justify-center text-center leading-snug">
								<?php if ( $center_line_1 ) : ?>
									<span class="text-custom text-white/90"><?php echo esc_html( $center_line_1 ); ?></span>
								<?php endif; ?>
								<?php if ( $center_line_2 ) : ?>
									<span class="text-lg font-bold uppercase text-white"><?php echo esc_html( $center_line_2 ); ?></span>
								<?php endif; ?>
							</div>
						</foreignObject>

						<?php foreach ( $services as $index => $service ) :
							if ( ! isset( $slots[ $index ] ) || empty( $service['text'] ) ) {
								continue;
							}
							list( $bx, $by, $bw, $bh ) = $slots[ $index ]['box'];
						?>
							<foreignObject x="<?php echo esc_attr( $bx ); ?>" y="<?php echo esc_attr( $by ); ?>" width="<?php echo esc_attr( $bw ); ?>" height="<?php echo esc_attr( $bh ); ?>">
								<div xmlns="http://www.w3.org/1999/xhtml" class="flex h-full items-center gap-2 rounded-2xl text-center border border-white/15 bg-white/5 px-4 shadow-lg shadow-black/30 backdrop-blur-sm">
									<span class="h-2 w-2 flex-none rounded-full bg-primary-400"></span>
									<span class="text-custom text-white/90"><?php echo esc_html( $service['text'] ); ?></span>
								</div>
							</foreignObject>
						<?php endforeach; ?>

					</svg>
				</div>
			<?php endif; ?>

		</div>
	</div>
</section>

<style>
	.max-w-20rem{
		max-width: 25rem;
	}
	</style>
