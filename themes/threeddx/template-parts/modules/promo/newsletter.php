<?php
/**
 * Promo: Newsletter (promo_newsletter). Promotions "Get new promotions first"
 * (Figma 10441:13680): a cyan-to-navy panel (left to right, #008CBF to
 * #05334D, 32px corners, 64x56 padding, 48px apart) with two faint rings at
 * the right, a 72px white-at-14% tile (20px corners) holding a 34px bell, the
 * copy (40/1.2 bold white over a light 18/1.4 white-at-85% line, 10px apart)
 * and a 500px white pill form (24/8/8 padding, a soft shadow): a 20px mail
 * icon, a light 17px email field and an orange "Subscribe" button.
 *
 * The form posts to the "Form Action URL" field; empty, it saves the email in the
 * theme's subscriber list (inc/class-newsletter.php, WP admin > Subscribers).
 *
 * @package threeddx
 */

$icons  = get_template_directory_uri() . '/assets/batch5/icons/';
$action = get_sub_field( 'form_action' );
$label  = get_sub_field( 'button_label' ) ?: __( 'Subscribe', 'threeddx' );
$uid    = wp_unique_id( 'promo-news-' );

threeddx_promo_section_open();
?>
	<div class="mx-auto max-w-7xl px-4 md:px-10 xl:px-20">
		<div class="relative flex flex-col gap-6 overflow-hidden rounded-[32px] bg-[linear-gradient(to_right,#008CBF,#05334D)] px-6 py-10 text-white md:px-16 md:py-14 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-12"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<img src="<?php echo esc_url( $icons . 'deco-ring-1.svg' ); ?>" alt="" class="pointer-events-none absolute left-[1000px] top-[-160px] hidden h-[420px] w-[420px] max-w-none xl:block" aria-hidden="true">
			<img src="<?php echo esc_url( $icons . 'deco-ring-2.svg' ); ?>" alt="" class="pointer-events-none absolute left-[1120px] top-10 hidden h-[300px] w-[300px] max-w-none xl:block" aria-hidden="true">
			<span class="relative flex h-[72px] w-[72px] flex-none items-center justify-center rounded-[20px] bg-white/[0.14]">
				<img src="<?php echo esc_url( $icons . 'promo-bell.svg' ); ?>" alt="" class="h-[34px] w-[34px]" aria-hidden="true">
			</span>
			<div class="relative flex min-w-0 flex-1 flex-col gap-2.5">
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.96px] text-white md:text-[40px] md:tracking-[-1.2px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( get_sub_field( 'text' ) ) : ?>
					<p class="text-base font-light !leading-[1.4] tracking-[-0.18px] text-white/85 md:text-[18px]"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
				<?php endif; ?>
			</div>
			<form class="relative flex w-full items-center gap-2 rounded-full bg-white py-2 pl-6 pr-2 shadow-[0_12px_32px_rgba(0,0,0,0.18)] min-[1024px]:w-[500px] min-[1024px]:flex-none" id="promo-newsletter" action="<?php echo esc_url( $action ?: admin_url( 'admin-post.php' ) ); ?>" method="post">
				<?php if ( ! $action ) { threeddx_subscribe_fields( 'promotions', 'promo-newsletter' ); } ?>
				<img src="<?php echo esc_url( $icons . 'promo-mail.svg' ); ?>" alt="" class="h-5 w-5 flex-none" aria-hidden="true">
				<label for="<?php echo esc_attr( $uid ); ?>" class="sr-only"><?php esc_html_e( 'Email', 'threeddx' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Email', 'threeddx' ); ?>" class="min-w-0 flex-1 border-0 bg-transparent p-0 text-[17px] font-light leading-[1.4] tracking-[-0.17px] text-primary-950 placeholder:text-[#525252] focus:outline-none focus:ring-0">
				<button type="submit" class="inline-flex h-[46px] flex-none items-center justify-center gap-2.5 rounded-full bg-secondary-500 px-5 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white transition-colors hover:bg-secondary-600"><?php echo esc_html( $label ); ?><?php echo threeddx_promo_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
			</form>
			<?php threeddx_subscribe_notice( 'promotions', 'relative text-white min-[1024px]:absolute min-[1024px]:bottom-4 min-[1024px]:right-16' ); ?>
		</div>
	</div>
</section>
