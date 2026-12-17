<?php
/**
 * Promo: Offer Filters (promo_filters). Promotions "Band · Offer filters"
 * (Figma 10422:15111): a wrapping row of pills, 12px apart, 18x10 padded,
 * 14/1.4 medium; the current one navy with white text, the rest white with a
 * 1px #E9EAEA line. A pill shows only the promo sections ticked for its group
 * (src/js/components/promo-filters.js); "All offers" shows them all.
 * Without JavaScript the pills do nothing and every section shows.
 *
 * @package threeddx
 */

$all_label = get_sub_field( 'all_label' ) ?: __( 'All offers', 'threeddx' );
$groups    = array_values( array_filter( (array) get_sub_field( 'groups' ) ) );
$labels    = threeddx_promo_groups();

if ( ! $groups ) {
	echo '<div id="offers" class="scroll-mt-28" aria-hidden="true"></div>';
	return;
}
$pill      = 'flex-none whitespace-nowrap rounded-full px-[18px] py-2.5 text-sm font-medium leading-[1.4] tracking-[-0.14px] transition-colors aria-[pressed=true]:bg-primary-950 aria-[pressed=true]:text-white aria-[pressed=false]:border aria-[pressed=false]:border-[#E9EAEA] aria-[pressed=false]:bg-white aria-[pressed=false]:px-[17px] aria-[pressed=false]:py-[9px] aria-[pressed=false]:text-primary-950 aria-[pressed=false]:hover:border-primary-300';

threeddx_promo_section_open( 'bg-white' );
?>
	<div id="offers" class="mx-auto max-w-7xl scroll-mt-28 px-4 md:px-10 xl:px-20">
		<div class="-mx-4 flex gap-3 overflow-x-auto px-4 [scrollbar-width:none] md:mx-0 md:flex-wrap md:overflow-visible md:px-0 [&::-webkit-scrollbar]:hidden" role="toolbar" aria-label="<?php esc_attr_e( 'Filter offers', 'threeddx' ); ?>" data-promo-filters>
			<button type="button" class="<?php echo esc_attr( $pill ); ?>" aria-pressed="true" data-promo-filter=""><?php echo esc_html( $all_label ); ?></button>
			<?php foreach ( $groups as $slug ) : ?>
				<?php if ( isset( $labels[ $slug ] ) ) : ?>
					<button type="button" class="<?php echo esc_attr( $pill ); ?>" aria-pressed="false" data-promo-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $labels[ $slug ] ); ?></button>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
