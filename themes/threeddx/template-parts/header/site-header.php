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

// Use the logo uploaded in Theme Settings when its file is actually on disk;
// otherwise fall back to the logo bundled with the theme, so the header never
// shows a broken image.
if ( ! empty( $logo['ID'] ) && ! empty( $logo['url'] ) && file_exists( (string) get_attached_file( $logo['ID'] ) ) ) {
	$logo_url    = $logo['url'];
	$logo_alt    = ! empty( $logo['alt'] ) ? $logo['alt'] : get_bloginfo( 'name' );
	$logo_width  = ! empty( $logo['width'] ) ? $logo['width'] : '';
	$logo_height = ! empty( $logo['height'] ) ? $logo['height'] : '';
} else {
	$logo_url    = get_theme_file_uri( 'assets/images/logo-3d-diagnostix.png' );
	$logo_alt    = '3D Diagnostix';
	$logo_width  = 215;
	$logo_height = 49;
}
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
		array( 'icon' => 'route', 'label' => 'Join fine-tune', 'url' => '#' ),
		array( 'icon' => 'mail', 'label' => 'info@3ddx.com', 'url' => 'mailto:info@3ddx.com' ),
		array( 'icon' => 'phone', 'label' => '617-820-5279', 'url' => 'tel:6178205279' ),
	);
}

$mega_menu_tree = Threeddx_Mega_Menu::get_tree( 'primary' );

// Figma utility icons (16px, white strokes); other icon names fall back to the theme icon set.
$utility_icon_files = array(
	'mail'  => 'mail-03.svg',
	'route' => 'route.svg',
	'phone' => 'phone.svg',
);
?>

<?php
// On pages that open with the animated hero, the utility bar and main row
// slide in with it (motion spec section 01); everywhere else they are static.
$header_motion   = threeddx_has_motion_hero();
$header_section  = $header_motion ? threeddx_motion_section( 'load' ) : '';
$header_bar_attr = $header_motion ? threeddx_motion( array( 'y' => -12, 'delay' => 0, 'duration' => 400 ) ) : '';
$header_row_attr = $header_motion ? threeddx_motion( array( 'y' => -12, 'delay' => 120, 'duration' => 500 ) ) : '';
?>
<div class="site-header-wrapper"<?php echo $header_section; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

<?php // Figma "Frame 8": 32px tall from tablet up, 40px side padding; 30px social frames 6px apart around 12-14px glyphs; Inter 500 14px white links, 16px icons 8px from their label, 12px each side of an 18px white rule. ?>
<div class="site-header-bar bg-neutral-950 px-6 py-[3px] text-caption text-white [font-optical-sizing:none] md:px-10 md:py-px"<?php echo $header_bar_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="flex items-center justify-between gap-4">
		<div class="flex items-center gap-1.5">
			<?php foreach ( $utility_socials as $social ) : ?>
				<?php if ( ! $social['url'] || ! $social['platform'] ) : continue; endif; ?>
				<a href="<?php echo esc_url( $social['url'] ); ?>" class="flex h-[30px] w-[30px] items-center justify-center text-white" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( threeddx_social_label( $social['platform'] ) ); ?>">
					<span class="h-3.5 w-3.5"><?php echo threeddx_social_icon( $social['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="hidden flex-wrap items-center gap-3 font-medium md:flex">
			<?php $utility_links = array_values( array_filter( $utility_links, fn( $l ) => ! empty( $l['label'] ) ) ); ?>
			<?php foreach ( $utility_links as $i => $link ) : ?>
				<?php if ( $i ) : ?>
					<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/header/menu-line.svg' ) ); ?>" alt="" width="18" height="0.5" class="mx-[-8.75px] block h-[0.5px] w-[18px] max-w-none rotate-90" aria-hidden="true">
				<?php endif; ?>
				<a href="<?php echo esc_url( $link['url'] ? $link['url'] : '#' ); ?>" class="flex items-center gap-2 hover:text-primary-300">
					<?php if ( ! empty( $link['icon'] ) && 'none' !== $link['icon'] ) : ?>
						<?php if ( isset( $utility_icon_files[ $link['icon'] ] ) ) : ?>
							<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/header/' . $utility_icon_files[ $link['icon'] ] ) ); ?>" alt="" width="16" height="16" class="block h-4 w-4 flex-none">
						<?php else : ?>
							<span class="h-4 w-4"><?php echo threeddx_icon( $link['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<?php endif; ?>
					<?php endif; ?>
					<?php echo esc_html( $link['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<?php // Figma "Frame 21": a 75px row from tablet up, 24px side padding (_header-overlay.scss pulls the first section up by the same 75px). ?>
<header id="masthead" class="site-header relative z-30 flex items-center justify-between gap-3 bg-transparent px-6 py-4 transition-colors duration-300 md:min-h-[75px] md:gap-6 md:py-0"<?php echo $header_row_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="site-branding shrink-0">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>" width="<?php echo esc_attr( $logo_width ); ?>" height="<?php echo esc_attr( $logo_height ); ?>" class="site-logo">
		</a>
	</div>

	<?php // The desktop menu needs ~1000px; below 1100px the hamburger + mobile-menu.php panel take over. ?>
	<?php // At 1440 the tabs start where Figma has them (x 396.75: logo 24 + 215, the 24px gap, then 133.75), leaving the extra search button on the right. ?>
	<nav id="site-navigation" class="main-navigation hidden [font-optical-sizing:none] min-[1100px]:block xl:ml-[166.75px] xl:mr-auto" aria-label="<?php esc_attr_e( 'Primary', 'threeddx' ); ?>">
		<?php get_template_part( 'template-parts/header/mega-menu', null, array( 'tree' => $mega_menu_tree ) ); ?>
	</nav>

	<div class="site-header__actions flex shrink-0 items-center gap-2 md:gap-3">
		<button type="button" class="flex h-11 w-11 items-center justify-center rounded-full text-white transition-colors hover:bg-white/10 active:bg-white/20 min-[1100px]:h-9 min-[1100px]:w-9" data-search-toggle aria-label="<?php esc_attr_e( 'Search', 'threeddx' ); ?>">
			<span class="h-4 w-4"><?php echo threeddx_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
		<?php // Decorative only, per user confirmation -- not a functional light/dark toggle. ?>
		<?php // Figma: 42.5px badge with a 20px icon, 24px before My account. ?>
		<span class="hidden h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white md:mr-3 md:flex xl:h-[42.5px] xl:w-[42.5px]" aria-hidden="true">
			<span class="h-4 w-4 xl:h-5 xl:w-5"><?php echo threeddx_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</span>
		<?php if ( $account_button ) : ?>
			<span class="site-header__account"><?php threeddx_button( $account_button ); ?></span>
		<?php endif; ?>
		<button
			type="button"
			class="flex h-11 w-11 items-center justify-center rounded-full text-white transition-colors hover:bg-white/10 active:bg-white/20 min-[1100px]:hidden"
			aria-expanded="false"
			aria-controls="mobile-menu"
			aria-label="<?php esc_attr_e( 'Open menu', 'threeddx' ); ?>"
			data-mobile-nav-toggle
			data-label-open="<?php esc_attr_e( 'Open menu', 'threeddx' ); ?>"
			data-label-close="<?php esc_attr_e( 'Close menu', 'threeddx' ); ?>"
		>
			<svg class="h-5 w-5" data-icon-open viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
			<svg class="hidden h-5 w-5" data-icon-close viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
		</button>
	</div>

	<div class="absolute inset-x-0 top-full z-30 hidden border-t border-neutral-100 bg-white p-4 shadow-lg" data-search-panel>
		<?php get_search_form(); ?>
	</div>

	<?php get_template_part( 'template-parts/header/mobile-menu', null, array( 'tree' => $mega_menu_tree ) ); ?>
</header><!-- #masthead -->

</div><!-- .site-header-wrapper -->
