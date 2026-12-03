<?php
/**
 * Component: section intro -- heading on the left, description on the right.
 *
 * Shared by the "Column: Section Intro" layout and the All-on-X rows layout
 * (agency-services-rows.php). Figma: 60px side margins (vs 80 for the rows
 * below it), heading 574 wide, description 669 wide, pushed apart. Phones
 * stack the two.
 *
 * Args:
 *   heading     (string) May hold <span class="text-primary-500"> for the cyan words.
 *   description (string)
 *
 * @package threeddx
 */

$heading     = $args['heading'] ?? '';
$description = $args['description'] ?? '';

if ( ! $heading && ! $description ) {
	return;
}
?>
<div class="mx-auto flex max-w-[1440px] flex-col gap-4 px-4 md:flex-row md:items-start md:justify-between md:gap-10 md:px-8 xl:px-[60px]"<?php echo threeddx_reveal_group( 'step' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( $heading ) : ?>
		<h2 class="agency-rows__heading shrink-0 text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:w-[42%] md:text-[40px] xl:w-[574px] xl:text-[48px] xl:tracking-[-1.44px]">
			<?php echo wp_kses_post( $heading ); ?>
		</h2>
	<?php endif; ?>
	<?php if ( $description ) : ?>
		<p class="text-lg font-medium leading-[1.4] text-[#4D4D4D] md:max-w-[669px] md:text-xl md:leading-[1.4]">
			<?php echo esc_html( trim( $description ) ); ?>
		</p>
	<?php endif; ?>
</div>
