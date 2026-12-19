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
// Figma footer (2846:24804, at 1440px): #1A1A1A, 32px top corners, 120px / 60px padding, 48px between the heading row and the links row.
?>
<footer id="colophon" class="site-footer mt-20 overflow-hidden rounded-t-[32px] bg-neutral-900 px-4 py-16 text-white [font-optical-sizing:none] md:px-10 md:py-20 xl:px-[60px] xl:py-[120px]">

	<div class="flex flex-col gap-12">

		<div class="flex flex-col gap-8 min-[1024px]:flex-row min-[1024px]:items-center min-[1024px]:justify-between">
			<?php if ( $heading_line_1 || $heading_line_2 ) : ?>
				<?php // 52/56 bold, -2px, two lines: cyan then white (40/44 on tablet, 32/36 on phones). ?>
				<h2 class="text-[32px] font-bold !leading-[36px] tracking-[-2px] md:whitespace-nowrap md:text-[40px] md:!leading-[44px] xl:text-[52px] xl:!leading-[56px]">
					<?php if ( $heading_line_1 ) : ?>
						<span class="block text-primary-500"><?php echo esc_html( $heading_line_1 ); ?></span>
					<?php endif; ?>
					<?php if ( $heading_line_2 ) : ?>
						<span class="block text-white"><?php echo esc_html( $heading_line_2 ); ?></span>
					<?php endif; ?>
				</h2>
			<?php endif; ?>

			<div class="flex w-full max-w-[367px] flex-col gap-4 min-[1024px]:w-[367px] min-[1024px]:flex-none">
				<?php if ( $description ) : ?>
					<p class="max-w-[334px] text-sm font-light leading-[1.4] text-[#E6E6E6] xl:max-w-[322px]"><?php echo esc_html( $description ); ?></p>
				<?php endif; ?>

				<?php if ( $gf_form_id && function_exists( 'gravity_form' ) ) : ?>
					<?php gravity_form( absint( $gf_form_id ), false, false, false, '', true ); ?>
				<?php else : ?>
					<?php // No Gravity Forms form set: the theme form saves the email (inc/class-newsletter.php, WP admin > Subscribers). ?>
					<form id="footer-newsletter" class="flex items-center gap-1 rounded-full bg-white py-2 pl-4 pr-2" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<?php threeddx_subscribe_fields( 'footer', 'footer-newsletter' ); ?>
						<svg class="h-4 w-4 flex-none text-[#004257]" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m2 7 8.165 5.715c.661.463.992.695 1.351.784a2 2 0 0 0 .968 0c.36-.09.69-.32 1.351-.784L22 7M6.8 20h10.4c1.68 0 2.52 0 3.162-.327a3 3 0 0 0 1.311-1.311C22 17.72 22 16.88 22 15.2V8.8c0-1.68 0-2.52-.327-3.162a3 3 0 0 0-1.311-1.311C19.72 4 18.88 4 17.2 4H6.8c-1.68 0-2.52 0-3.162.327a3 3 0 0 0-1.311 1.311C2 6.28 2 7.12 2 8.8v6.4c0 1.68 0 2.52.327 3.162a3 3 0 0 0 1.311 1.311C4.28 20 5.12 20 6.8 20Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						<input
							type="email"
							aria-label="<?php esc_attr_e( 'Your email address', 'threeddx' ); ?>"
							class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm font-light leading-[1.4] text-[#004257] placeholder:text-[#004257] focus:outline-none focus:ring-0"
							name="email"
							required
							autocomplete="email"
							placeholder="Your Email Address"
						>
						<button type="submit" class="flex-none whitespace-nowrap rounded-full bg-primary-500 px-4 py-2 font-poppins text-sm font-normal leading-[1.4] text-white transition-colors hover:bg-primary-600">
							<?php esc_html_e( 'Subscribe', 'threeddx' ); ?>
						</button>
					</form>
					<?php threeddx_subscribe_notice( 'footer', 'text-[#E6E6E6]' ); ?>
				<?php endif; ?>
			</div>
		</div>

		<?php // Four equal columns, 24px apart (two per row on phones); 16px from each heading to its links, 6px between links. Figma centres the shorter link columns on the contact column. ?>
		<div class="grid grid-cols-2 gap-6 md:flex md:items-start">
			<?php foreach ( $columns as $column ) : ?>
				<div class="flex min-w-[96px] flex-col gap-4 md:flex-1">
					<?php if ( $column['title'] ) : ?>
						<p class="text-sm font-medium leading-[1.4] text-white"><?php echo esc_html( $column['title'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $column['links'] ) ) : ?>
						<ul class="flex flex-col gap-[6px]">
							<?php foreach ( $column['links'] as $link ) : ?>
								<?php if ( ! $link['label'] ) : continue; endif; ?>
								<?php // 22px rows, so links sit 28px apart as in Figma (not the body's 24px line box). ?>
								<li class="text-base leading-[22px]">
									<a href="<?php echo esc_url( $link['url'] ? $link['url'] : '#' ); ?>" class="text-base font-light leading-[22px] tracking-[-0.16px] text-white transition-colors hover:text-primary-400">
										<?php echo esc_html( $link['label'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>

			<?php // Fourth column: contact + social. ?>
			<div class="col-span-2 flex min-w-[96px] flex-col gap-4 md:col-span-1 md:flex-1 md:self-center">
				<?php if ( $contact_text ) : ?>
					<p class="text-sm font-medium leading-[1.4] text-white"><?php echo esc_html( $contact_text ); ?></p>
				<?php endif; ?>

				<div class="flex flex-col gap-6">
					<?php if ( $contact_email ) : ?>
						<a href="mailto:<?php echo esc_attr( $contact_email ); ?>" class="text-xl font-medium leading-[1.4] text-[#F9FAFB]">
							<?php echo esc_html( $contact_email ); ?>
						</a>
					<?php endif; ?>

					<div class="flex flex-col gap-2">
						<p class="font-poppins text-xs font-medium leading-[18px] text-[#F9FAFB]"><?php esc_html_e( 'Follow us:', 'threeddx' ); ?></p>
						<div class="flex flex-wrap gap-3">
							<?php foreach ( $socials as $social ) : ?>
								<?php if ( ! $social['url'] || ! $social['platform'] ) : continue; endif; ?>
								<a
									href="<?php echo esc_url( $social['url'] ); ?>"
									class="flex h-[30px] w-[30px] items-center justify-center rounded-full bg-white text-neutral-900"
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
			</div>
		</div>

	</div>

</footer><!-- #colophon -->
