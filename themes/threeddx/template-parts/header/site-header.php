<?php
/**
 * Site header — utility bar + logo + mega menu + account button, all
 * editable via Theme Settings > Header (ACF Options Page). Menu structure
 * itself is native WP (Appearance > Menus, 'primary' location) with ACF
 * extras on category items -- see inc/class-mega-menu.php.
 *
 * Repeater fields (utility socials/links) fall back to hardcoded dummy
 * content when empty, same reasoning as template-parts/footer/site-footer.php:
 * ACF's repeater default_value isn't reliably applied.
 *
 * @package threeddx
 */

$logo           = get_field( 'logo', 'option' );
$account_button = get_field( 'account_button', 'option' );

// The Button component's own defaults (generic label + arrow icon) don't
// match this instance -- override until an editor sets real values.
if ( ! empty( $account_button['link']['title'] ) && 'Button label' === $account_button['link']['title'] ) {
	$account_button['link']['title'] = 'My account';
	$account_button['icon']          = 'none';
}

$utility_socials = array();
if ( have_rows( 'utility_socials', 'option' ) ) {
	while ( have_rows( 'utility_socials', 'option' ) ) {
		the_row();
		$utility_socials[] = array(
			'platform' => get_sub_field( 'platform' ),
			'url'      => get_sub_field( 'url' ),
		);
	}
}
$has_social_content = false;
foreach ( $utility_socials as $social_row ) {
	if ( ! empty( $social_row['url'] ) ) {
		$has_social_content = true;
		break;
	}
}
if ( ! $has_social_content ) {
	$utility_socials = array(
		array( 'platform' => 'linkedin', 'url' => '#' ),
		array( 'platform' => 'x', 'url' => '#' ),
		array( 'platform' => 'youtube', 'url' => '#' ),
		array( 'platform' => 'instagram', 'url' => '#' ),
	);
}

$utility_links = array();
if ( have_rows( 'utility_links', 'option' ) ) {
	while ( have_rows( 'utility_links', 'option' ) ) {
		the_row();
		$utility_links[] = array(
			'icon'  => get_sub_field( 'icon' ),
			'label' => get_sub_field( 'label' ),
			'url'   => get_sub_field( 'url' ),
		);
	}
}
$has_link_content = false;
foreach ( $utility_links as $link_row ) {
	if ( ! empty( $link_row['label'] ) ) {
		$has_link_content = true;
		break;
	}
}
if ( ! $has_link_content ) {
	$utility_links = array(
		array( 'icon' => 'mail', 'label' => 'Remote access', 'url' => '#' ),
		array( 'icon' => 'document', 'label' => 'Join fine-tune', 'url' => '#' ),
		array( 'icon' => 'mail', 'label' => 'info@3ddx.com', 'url' => 'mailto:info@3ddx.com' ),
		array( 'icon' => 'phone', 'label' => '617-820-5279', 'url' => 'tel:6178205279' ),
	);
}

$mega_menu_tree = Threeddx_Mega_Menu::get_tree( 'primary' );
?>

<div class="bg-neutral-950 px-6 py-2 text-caption text-neutral-300 md:px-8">
	<div class="flex items-center justify-between gap-4">
		<div class="flex items-center gap-3">
			<?php foreach ( $utility_socials as $social ) : ?>
				<?php if ( ! $social['url'] || ! $social['platform'] ) : continue; endif; ?>
				<a href="<?php echo esc_url( $social['url'] ); ?>" class="h-4 w-4 text-white" target="_blank" rel="noopener noreferrer">
					<?php echo threeddx_social_icon( $social['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="hidden flex-wrap items-center gap-5 md:flex">
			<?php foreach ( $utility_links as $i => $link ) : ?>
				<?php if ( ! $link['label'] ) : continue; endif; ?>
				<a href="<?php echo esc_url( $link['url'] ? $link['url'] : '#' ); ?>" class="flex items-center gap-1.5 hover:text-white">
					<?php if ( ! empty( $link['icon'] ) && 'none' !== $link['icon'] ) : ?>
						<span class="h-3.5 w-3.5"><?php echo threeddx_icon( $link['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<?php endif; ?>
					<?php echo esc_html( $link['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<header id="masthead" class="site-header relative z-30 flex items-center justify-between gap-6 bg-transparent px-6 py-4 transition-colors duration-300 md:px-8">
	<div class="site-branding shrink-0">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( $logo ) : ?>
				<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>" class="h-9 w-auto">
			<?php else : ?>
				<span class="font-display text-display-24 text-white"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>
	</div>

	<nav id="site-navigation" class="main-navigation hidden md:block">
		<?php get_template_part( 'template-parts/header/mega-menu', null, array( 'tree' => $mega_menu_tree ) ); ?>
	</nav>

	<div class="flex shrink-0 items-center gap-3">
		<button type="button" class="flex h-9 w-9 items-center justify-center rounded-full text-white hover:bg-white/10" data-search-toggle aria-label="<?php esc_attr_e( 'Search', 'threeddx' ); ?>">
			<span class="h-4 w-4"><?php echo threeddx_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
		<?php // Decorative only, per user confirmation -- not a functional light/dark toggle. ?>
		<span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white">
			<span class="h-4 w-4"><?php echo threeddx_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</span>
		<?php if ( $account_button ) : ?>
			<?php threeddx_button( $account_button ); ?>
		<?php endif; ?>
		<?php // Mobile nav (hamburger + collapsed mega menu) not built yet -- desktop only for now. ?>
	</div>

	<div class="absolute inset-x-0 top-full z-30 hidden border-t border-neutral-100 bg-white p-4 shadow-lg" data-search-panel>
		<?php get_search_form(); ?>
	</div>
</header><!-- #masthead -->
