<?php
/**
 * Site footer — content is fully editable via Theme Settings > Footer (ACF Options Page).
 *
 * Repeater fields (social links, link columns) fall back to hardcoded dummy
 * content below when empty, rather than relying on ACF's repeater
 * `default_value`, which isn't reliably applied for nested repeaters. Once
 * an editor adds real rows in Theme Settings > Footer, those take over.
 *
 * @package threeddx
 */

$heading_line_1 = get_field( 'heading_line_1', 'option' );
$heading_line_2 = get_field( 'heading_line_2', 'option' );
$description     = get_field( 'description', 'option' );
$gf_form_id      = get_field( 'gravity_forms_form_id', 'option' );
$contact_text    = get_field( 'contact_text', 'option' );
$contact_email   = get_field( 'contact_email', 'option' );

$socials = array();
if ( have_rows( 'social_links', 'option' ) ) {
	while ( have_rows( 'social_links', 'option' ) ) {
		the_row();
		$socials[] = array(
			'platform' => get_sub_field( 'platform' ),
			'url'      => get_sub_field( 'url' ),
		);
	}
}
if ( empty( $socials ) ) {
	$socials = array(
		array( 'platform' => 'linkedin', 'url' => '#' ),
		array( 'platform' => 'facebook', 'url' => '#' ),
		array( 'platform' => 'x', 'url' => '#' ),
		array( 'platform' => 'youtube', 'url' => '#' ),
		array( 'platform' => 'instagram', 'url' => '#' ),
		array( 'platform' => 'tiktok', 'url' => '#' ),
	);
}

$columns = array();
if ( have_rows( 'footer_columns', 'option' ) ) {
	while ( have_rows( 'footer_columns', 'option' ) ) {
		the_row();
		$links = array();
		if ( have_rows( 'links' ) ) {
			while ( have_rows( 'links' ) ) {
				the_row();
				$links[] = array(
					'label' => get_sub_field( 'label' ),
					'url'   => get_sub_field( 'url' ),
				);
			}
		}
		$columns[] = array(
			'title' => get_sub_field( 'column_title' ),
			'links' => $links,
		);
	}
}
if ( empty( $columns ) ) {
	$columns = array(
		array(
			'title' => 'Company',
			'links' => array(
				array( 'label' => 'Home', 'url' => '#' ),
				array( 'label' => 'Services', 'url' => '#' ),
				array( 'label' => 'About Us', 'url' => '#' ),
			),
		),
		array(
			'title' => 'Resources',
			'links' => array(
				array( 'label' => 'Contact Us', 'url' => '#' ),
				array( 'label' => 'Blog', 'url' => '#' ),
				array( 'label' => 'Faq', 'url' => '#' ),
			),
		),
		array(
			'title' => 'Legal',
			'links' => array(
				array( 'label' => 'Privacy Policy', 'url' => '#' ),
				array( 'label' => 'Terms and Conditions', 'url' => '#' ),
				array( 'label' => 'License', 'url' => '#' ),
			),
		),
	);
}
?>
<footer id="colophon" class="footer-rounded-corners site-footer bg-neutral-950 text-white px-6 py-12 md:px-16 md:py-16 footer-padding">

	<div class="flex flex-col gap-8 md:flex-row md:items-start md:justify-between">
		<div class="max-w-3xl">
			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
							<h1 class="mt-4 footer-large-text font-bold leading-tight text-primary-400 sm:text-4xl md:text-5xl lg:text-6xl">
							<?php echo esc_html( $heading_line_1 ); ?>
						</h1>
				<h1 class="uppercase leading-none footer-large-text md:text-display-40 lg:text-display-56 text-white sm:text-4xl md:text-5xl lg:text-6xl">
					<?php if ( $heading_line_2 ) : ?>
						<?php echo esc_html( $heading_line_2 ); ?><br>
					<?php endif; ?>

				</h1>
			<?php endif; ?>
		</div>

		<div class="w-full md:max-w-sm">
			<?php if ( $description ) : ?>
				<p class="mb-4 text-paragraph text-neutral-300"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<?php if ( $gf_form_id && function_exists( 'gravity_form' ) ) : ?>
				<?php gravity_form( absint( $gf_form_id ), false, false, false, '', true ); ?>
			<?php else : ?>
				<!-- Placeholder — replace once Gravity Forms is installed and a newsletter form ID is set in Theme Settings > Footer -->
				<div class="flex overflow-hidden rounded-full bg-white pl-4">
					<span class="flex items-center text-neutral-400" aria-hidden="true">&#9993;</span>
					<input
						type="email"
						aria-label="<?php esc_attr_e( 'Your email address', 'threeddx' ); ?>"
						class="w-full border-0 bg-transparent px-3 py-3 text-neutral-900 placeholder:text-neutral-400 focus:outline-none"
						placeholder="Your Email Address"
						disabled
					>
					<button type="button" class="whitespace-nowrap rounded-full bg-primary-500 px-6 font-medium text-white" disabled>
						<?php esc_html_e( 'Subscribe', 'threeddx' ); ?>
					</button>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="mt-12 grid grid-cols-2 gap-6 md:grid-cols-4">
		<?php foreach ( $columns as $column ) : ?>
			<div>
				<?php if ( $column['title'] ) : ?>
					<p class="mb-3 text-caption text-neutral-400"><?php echo esc_html( $column['title'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $column['links'] ) ) : ?>
					<ul class="space-y-2">
						<?php foreach ( $column['links'] as $link ) : ?>
							<?php if ( ! $link['label'] ) : continue; endif; ?>
							<li>
								<a href="<?php echo esc_url( $link['url'] ? $link['url'] : '#' ); ?>" class="text-white hover:text-primary-400">
									<?php echo esc_html( $link['label'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>

		<?php // Fourth column: contact + social, alongside the link columns rather than beside the heading. ?>
		<div>
			<?php if ( $contact_text ) : ?>
				<p class="mb-3 text-caption text-neutral-400"><?php echo esc_html( $contact_text ); ?></p>
			<?php endif; ?>

			<?php if ( $contact_email ) : ?>
				<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="text-lg font-medium text-white">
					<?php echo esc_html( $contact_email ); ?>
				</a>
			<?php endif; ?>

			<p class="mb-2 mt-4 text-caption text-neutral-400"><?php esc_html_e( 'Follow us:', 'threeddx' ); ?></p>
			<div class="flex gap-3">
				<?php foreach ( $socials as $social ) : ?>
					<?php if ( ! $social['url'] || ! $social['platform'] ) : continue; endif; ?>
					<a
						href="<?php echo esc_url( $social['url'] ); ?>"
						class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-neutral-950"
						target="_blank"
						rel="noopener noreferrer"
						aria-label="<?php echo esc_attr( threeddx_social_label( $social['platform'] ) ); ?>"
					>
						<span class="h-4 w-4"><?php echo threeddx_social_icon( $social['platform'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

</footer><!-- #colophon -->


<style>
	.footer-padding{
		    margin-top: 6rem;
	}
	.footer-large-text{
		font-size: 56px;
		line-height: 1.2;
	}
	.footer-rounded-corners{
	border-top-left-radius: 3.25rem;
    border-top-right-radius: 3.25rem;
	}
	</style>
