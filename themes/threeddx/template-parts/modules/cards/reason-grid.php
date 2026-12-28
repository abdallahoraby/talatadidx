<?php
/**
 * Cards: Reason Grid layout (cards_reason-grid).
 *
 * Company "Why 3DDX?" (Figma 9123:52741): a 40/1.1 bold navy heading 48px
 * over a 3-column grid of cards, 24px apart: white, 1px #BCE7FE, 24px corners,
 * a soft navy shadow, 32px padding, 223px tall at 1440, a 46px cyan-tint
 * icon chip 24px over a 24/1.2 bold navy line.
 *
 * "Dark" design, B2B Solutions "Why Partner with 3DDX?" (Figma 10082:13921):
 * a teal-to-navy band with decorative rings, a centred 48/1.2 bold white heading 48px over centred
 * rows of 410px white cards (24px apart, 24px corners, 32px padding, 240px
 * tall at 1440): a 48px chip with a 24px icon, then 16px apart a 20/1.4
 * medium navy title and a light 16/1.4 #525252 line.
 *
 * "Outline" design, License "At a glance" (Figma 10353:14895): white cards
 * with a 1px #E9EAEA line, 24px corners, 28px padding, 12px between parts,
 * three across 24px apart; no heading.
 *
 * Icons: assets/batch4/icons/why-<name>.svg (Figma 26px set) or
 * assets/batch5/icons/<name>.svg (Figma 24px set, "b2b-..." names).
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$design  = get_sub_field( 'design' ) ?: 'default';
$dark    = 'dark' === $design;
$outline = 'outline' === $design;
$cards   = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );
$band    = threeddx_band();
$b2b_background = $dark && is_page( 'b2b-solutions' );
if ( $b2b_background ) {
	$band['style'] .= 'position:relative;isolation:isolate;overflow:hidden;background-image:linear-gradient(to bottom right,#10677A,#032B3C 68%);';
}
$icon    = function ( $name ) use ( $dark, $outline ) {
	$dir  = get_template_directory() . '/assets/';
	$file = $dir . 'batch4/icons/why-' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $file ) ) {
		$file = $dir . 'batch5/icons/' . sanitize_file_name( $name ) . '.svg';
	}
	if ( ! $name || ! file_exists( $file ) ) {
		return '';
	}
	$size = $dark || $outline ? 'h-6 w-6' : 'h-[26px] w-[26px]';
	$svg  = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return preg_replace( array( '/ preserveAspectRatio="none"/', '/ overflow="visible"/', '/ style="[^"]*"/', '/<svg /' ), array( '', '', '', '<svg aria-hidden="true" class="' . $size . '" ' ), $svg );
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> <?php echo $dark ? 'bg-primary-950' : 'bg-white'; ?> font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $b2b_background ) : ?>
		<svg aria-hidden="true" focusable="false" viewBox="0 0 440 440" fill="none" stroke="#A8E7ED" stroke-opacity=".28" style="position:absolute;right:0;bottom:0;z-index:-1;width:min(65%,440px);height:auto;pointer-events:none">
			<circle cx="440" cy="440" r="160" vector-effect="non-scaling-stroke" />
			<circle cx="440" cy="440" r="240" vector-effect="non-scaling-stroke" />
			<circle cx="440" cy="440" r="320" vector-effect="non-scaling-stroke" />
			<circle cx="440" cy="440" r="400" vector-effect="non-scaling-stroke" />
		</svg>
	<?php endif; ?>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">
		<?php if ( $heading ) : ?>
			<?php if ( $dark ) : ?>
				<h2 class="text-center text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h2>
			<?php else : ?>
				<h2 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
		<?php endif; ?>
		<?php if ( $cards && $dark ) : ?>
			<div class="flex flex-wrap justify-center gap-6"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<div class="flex w-full flex-col gap-4 rounded-3xl bg-white p-6 md:w-[calc(50%-12px)] md:p-8 min-[1024px]:w-[calc((100%-48px)/3)] xl:h-[240px] xl:w-[410px]">
						<span class="flex h-12 w-12 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.14)]"><?php echo $icon( $card['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="text-xl font-medium leading-[1.4] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php elseif ( $cards && $outline ) : ?>
			<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-3"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<div class="flex flex-col gap-3 rounded-3xl border border-[#E9EAEA] bg-white p-6 md:p-7">
						<span class="flex h-12 w-12 flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.14)]"><?php echo $icon( $card['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="text-xl font-medium leading-[1.4] text-primary-950"><?php echo esc_html( $card['title'] ); ?></h3>
						<?php if ( ! empty( $card['text'] ) ) : ?>
							<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $card['text'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php elseif ( $cards ) : ?>
			<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-3"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php foreach ( $cards as $card ) : ?>
					<div class="flex flex-col gap-6 rounded-3xl border border-[#BCE7FE] bg-white p-6 shadow-[0_12px_32px_rgba(3,43,61,0.06)] md:p-8 xl:h-[223px]">
						<span class="flex h-[46px] w-[46px] flex-none items-center justify-center rounded-xl bg-[rgba(0,161,213,0.14)]"><?php echo $icon( $card['icon'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $card['title'] ); ?></h3>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
