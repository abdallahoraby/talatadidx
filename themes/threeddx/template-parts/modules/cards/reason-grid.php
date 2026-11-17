<?php
/**
 * Cards: Reason Grid layout (cards_reason-grid).
 *
 * Company "Why 3DDX?" (Figma 9123:52741): a 40/1.1 bold navy heading 48px
 * over a 3-column grid of cards, 24px apart: white, 1px #BCE7FE, 24px corners,
 * a soft navy shadow, 32px padding, 223px tall at 1440, a 46px cyan-tint
 * icon chip 24px over a 24/1.2 bold navy line.
 *
 * Icons: assets/batch4/icons/why-<name>.svg (Figma 26px set).
 *
 * @package threeddx
 */

$heading = get_sub_field( 'heading' );
$cards   = array_values( array_filter( (array) get_sub_field( 'cards' ), fn( $c ) => ! empty( $c['title'] ) ) );
$band    = threeddx_band();
$icon    = function ( $name ) {
	$file = get_template_directory() . '/assets/batch4/icons/why-' . sanitize_file_name( $name ) . '.svg';
	if ( ! $name || ! file_exists( $file ) ) {
		return '';
	}
	$svg = file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	return preg_replace( array( '/ preserveAspectRatio="none"/', '/ overflow="visible"/', '/ style="[^"]*"/', '/<svg /' ), array( '', '', '', '<svg aria-hidden="true" class="h-[26px] w-[26px]" ' ), $svg );
};
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-12 md:px-10 xl:px-20">
		<?php if ( $heading ) : ?>
			<h2 class="text-[32px] font-bold !leading-[1.1] text-primary-950 md:text-[40px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>
		<?php if ( $cards ) : ?>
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
