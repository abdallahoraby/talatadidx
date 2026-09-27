<?php
/**
 * The header for our theme, up until the closing of the main navigation.
 *
 * @package threeddx
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="scroll-progress-bar" aria-hidden="true"><span class="scroll-progress-bar__fill"></span></div>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'threeddx' ); ?></a>

	<?php get_template_part( 'template-parts/header/site-header' ); ?>
