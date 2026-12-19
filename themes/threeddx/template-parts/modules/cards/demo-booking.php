<?php
/**
 * Cards: Demo Booking layout (cards_demo-booking).
 *
 * iSmile "Schedule a Demo" (Figma 10315:14718): a navy-to-teal band
 * (-71.3deg), 112px over and under, with a soft cyan glow at the right; the
 * copy (576px, 24px apart: a 48/1.2 bold white heading 12px over a 24/1.2
 * bold #66D1ED line, a light white-at-85% paragraph, a glass box (white at
 * 8%, 1px white at 16%, 20px corners, 24px padding) with a bold title over
 * check rows, and a light white-at-75% note) 64px from a booking card.
 *
 * The booking card (white, 28px corners, a deep shadow) follows Calendly's
 * date and time picker: a 420px calendar (32px padding, 20px apart: a 22/1.2
 * bold title over a clock and the meeting length, a rule, the month with
 * round prev/next buttons, the 44px day grid (weekdays bold cyan, weekends
 * and past days light grey, the chosen day a cyan circle) and the time zone)
 * beside a 220px cyan-tint column of time slots (pills, 1.5px cyan line).
 * src/js/components/demo-booking.js builds the month from today. Picking a day
 * and a time slot fills the request row under them (name, email and a Submit
 * button, Aia 2026-12-16), which posts to the contact form handler
 * (inc/class-contact-form.php: emailed to the Contact Form Recipient as a demo
 * request). With a Calendly link set, Submit opens Calendly for that day instead.
 *
 * @package threeddx
 */

$icons    = get_template_directory_uri() . '/assets/batch5/icons/';
$items    = array_values( array_filter( array_map( 'trim', explode( "\n", (string) get_sub_field( 'session_items' ) ) ) ) );
$slots    = array_values( array_filter( array_map( 'trim', explode( "\n", (string) get_sub_field( 'time_slots' ) ) ) ) );
$calendly = get_sub_field( 'calendly_url' );
$band     = threeddx_band();
$zone     = get_sub_field( 'time_zone' ) ?: 'Eastern Time (US & Canada)';
$status   = isset( $_GET['contact'], $_GET['via'] ) && 'demo' === $_GET['via'] ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$back     = add_query_arg( 'via', 'demo', get_permalink() ) . '#schedule-demo';
?>

<section id="schedule-demo" class="<?php echo esc_attr( $band['class'] ); ?> relative overflow-hidden bg-[linear-gradient(-71.33deg,#032B3C_12.316%,#3D7E96_155.51%)] font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<img src="<?php echo esc_url( $icons . 'demo-glow.svg' ); ?>" alt="" class="pointer-events-none absolute left-[630px] top-[-10.5px] hidden h-[820px] w-[820px] max-w-none xl:block" aria-hidden="true">
	<div class="relative mx-auto flex max-w-7xl flex-col gap-10 px-4 md:px-10 min-[1024px]:flex-row min-[1024px]:items-center xl:gap-16 xl:px-20">
		<div class="flex flex-col gap-6 text-white min-[1024px]:w-[45%] min-[1024px]:flex-none xl:w-[576px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<div class="flex flex-col gap-3">
				<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-white md:text-[40px] xl:text-[48px]"><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
				<?php if ( get_sub_field( 'subheading' ) ) : ?>
					<p class="text-xl font-bold !leading-[1.2] text-[#66D1ED] md:text-2xl"><?php echo esc_html( get_sub_field( 'subheading' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( get_sub_field( 'text' ) ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/85"><?php echo esc_html( get_sub_field( 'text' ) ); ?></p>
			<?php endif; ?>
			<?php if ( $items ) : ?>
				<div class="flex flex-col gap-3 rounded-[20px] border border-white/[0.16] bg-white/[0.08] p-6">
					<?php if ( get_sub_field( 'session_title' ) ) : ?>
						<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-white"><?php echo esc_html( get_sub_field( 'session_title' ) ); ?></p>
					<?php endif; ?>
					<ul class="flex flex-col gap-3">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex items-start gap-3">
								<span class="flex h-7 flex-none items-center pt-px" aria-hidden="true"><span class="flex h-5 w-5 items-center justify-center rounded-[10px] bg-[rgba(102,209,237,0.22)]"><img src="<?php echo esc_url( $icons . 'demo-check.svg' ); ?>" alt="" class="h-3 w-3"></span></span>
								<span class="min-w-0 flex-1 text-base font-medium leading-[1.4] tracking-[-0.16px] text-white/90"><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<?php if ( get_sub_field( 'note' ) ) : ?>
				<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-white/75"><?php echo esc_html( get_sub_field( 'note' ) ); ?></p>
			<?php endif; ?>
		</div>

		<form class="flex w-full flex-col overflow-hidden rounded-[28px] bg-white shadow-[0_32px_64px_rgba(3,20,31,0.35)] min-[1024px]:w-auto min-[1024px]:flex-none" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-demo-booking data-calendly="<?php echo esc_url( $calendly ); ?>" data-slots-api="<?php echo esc_url( rest_url( 'threeddx/v1/calendly-slots' ) ); ?>"<?php echo threeddx_motion( array( 'y' => 32, 'delay' => 100, 'duration' => 650 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<input type="hidden" name="action" value="threeddx_contact">
			<input type="hidden" name="return" value="<?php echo esc_url( $back ); ?>">
			<input type="hidden" name="demo_date" value="" data-db-date-input>
			<input type="hidden" name="demo_time" value="" data-db-time-input>
			<input type="hidden" name="demo_zone" value="<?php echo esc_attr( $zone ); ?>">
			<input type="hidden" name="message" value="<?php echo esc_attr( wp_strip_all_tags( get_sub_field( 'heading' ) ) . ' (' . get_the_title() . ')' ); ?>">
			<input type="text" name="website" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
			<input type="hidden" name="contact_type" value="demo">
			<?php wp_nonce_field( 'threeddx_contact_demo', 'threeddx_contact_nonce' ); ?>
			<div class="flex flex-col md:flex-row">
			<div class="flex flex-col gap-5 p-6 md:w-[420px] md:p-8">
				<div class="flex flex-col gap-1.5">
					<p class="text-[22px] font-bold !leading-[1.2] text-primary-950"><?php echo esc_html( get_sub_field( 'calendar_title' ) ?: __( 'Select a Date & Time', 'threeddx' ) ); ?></p>
					<p class="flex items-center gap-2 text-sm font-medium leading-[1.4] tracking-[-0.14px] text-[#525252]"><img src="<?php echo esc_url( $icons . 'demo-clock.svg' ); ?>" alt="" class="h-[18px] w-[18px]" aria-hidden="true"><?php echo esc_html( get_sub_field( 'duration' ) ?: '30 min' ); ?></p>
				</div>
				<hr class="h-px border-0 bg-[#E9EAEA]">
				<div class="flex items-center gap-2">
					<p class="min-w-0 flex-1 text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950" data-db-month aria-live="polite"></p>
					<button type="button" class="flex h-9 w-9 items-center justify-center rounded-[18px] bg-[rgba(0,161,213,0.06)] transition-colors hover:bg-[rgba(0,161,213,0.14)] disabled:opacity-40" data-db-prev aria-label="<?php esc_attr_e( 'Previous month', 'threeddx' ); ?>"><img src="<?php echo esc_url( $icons . 'demo-chevron-left.svg' ); ?>" alt="" class="h-[18px] w-[18px]"></button>
					<button type="button" class="flex h-9 w-9 items-center justify-center rounded-[18px] bg-[rgba(0,161,213,0.14)] transition-colors hover:bg-[rgba(0,161,213,0.22)]" data-db-next aria-label="<?php esc_attr_e( 'Next month', 'threeddx' ); ?>"><img src="<?php echo esc_url( $icons . 'demo-chevron-right.svg' ); ?>" alt="" class="h-[18px] w-[18px]"></button>
				</div>
				<div class="flex flex-col gap-1.5" data-db-grid role="grid"></div>
				<p class="flex items-center gap-2 text-[13px] font-light leading-[1.4] tracking-[-0.13px] text-[#525252]"><img src="<?php echo esc_url( $icons . 'demo-globe.svg' ); ?>" alt="" class="h-4 w-4" aria-hidden="true"><?php echo esc_html( $zone ); ?></p>
			</div>
			<div class="flex flex-col gap-5 border-t border-[#E9EAEA] bg-[rgba(0,161,213,0.06)] px-6 py-8 md:w-[220px] md:border-l md:border-t-0">
				<p class="text-[15px] font-bold leading-[1.4] tracking-[-0.15px] text-primary-950" data-db-day></p>
				<div class="flex flex-col gap-2.5" data-db-slots>
					<?php foreach ( $slots as $slot ) : ?>
						<button type="button" aria-pressed="false" class="flex items-center justify-center rounded-full border-[1.5px] border-primary-500 bg-white py-3 text-sm font-bold leading-[1.4] tracking-[-0.14px] text-primary-500 transition-colors hover:bg-primary-500 hover:text-white aria-[pressed=true]:bg-primary-500 aria-[pressed=true]:text-white" data-db-slot="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			</div>
			<div class="flex flex-col gap-3 border-t border-[#E9EAEA] p-6 md:px-8">
				<p class="text-sm font-medium leading-[1.4] tracking-[-0.14px] text-primary-950" data-db-summary data-empty="<?php esc_attr_e( 'No available times for this date. Choose another day or month.', 'threeddx' ); ?>" aria-live="polite"><?php esc_html_e( 'Pick a day and a time above.', 'threeddx' ); ?></p>
				<div class="flex flex-col gap-3 md:flex-row md:items-center">
					<label class="sr-only" for="db-name"><?php esc_html_e( 'Name', 'threeddx' ); ?></label>
					<input id="db-name" type="text" name="name" required autocomplete="name" placeholder="<?php esc_attr_e( 'Your name', 'threeddx' ); ?>" class="min-w-0 flex-1 rounded-full border border-[#E9EAEA] px-5 py-3 text-sm font-light leading-[1.4] text-primary-950 placeholder:text-[#525252] focus:border-primary-500 focus:outline-none focus:ring-0">
					<label class="sr-only" for="db-email"><?php esc_html_e( 'Email', 'threeddx' ); ?></label>
					<input id="db-email" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'Your email', 'threeddx' ); ?>" class="min-w-0 flex-1 rounded-full border border-[#E9EAEA] px-5 py-3 text-sm font-light leading-[1.4] text-primary-950 placeholder:text-[#525252] focus:border-primary-500 focus:outline-none focus:ring-0">
					<button type="submit" class="inline-flex flex-none items-center justify-center rounded-full bg-secondary-500 px-6 py-3 text-sm font-bold leading-[1.4] tracking-[-0.14px] text-white transition-colors hover:bg-secondary-600 disabled:cursor-not-allowed disabled:opacity-50" data-db-submit disabled><?php echo $calendly ? esc_html__( 'Continue to Calendly', 'threeddx' ) : esc_html__( 'Submit', 'threeddx' ); ?></button>
				</div>
				<?php if ( $calendly ) : ?>
					<p data-db-next-step hidden role="status" class="text-sm text-primary-950">
						<?php esc_html_e( 'Finish booking in Calendly. Your time is only reserved after Calendly confirms it.', 'threeddx' ); ?>
					</p>
				<?php endif; ?>
				<?php if ( 'sent' === $status ) : ?>
					<p class="text-sm font-medium leading-[1.4] text-[#16A34A]" role="status"><?php esc_html_e( 'Thanks! Your demo request was sent. We will confirm the time by email.', 'threeddx' ); ?></p>
				<?php elseif ( 'error' === $status ) : ?>
					<p class="text-sm font-medium leading-[1.4] text-[#DC2626]" role="alert"><?php esc_html_e( 'Sorry, the request could not be sent. Please try again or email info@3ddx.com.', 'threeddx' ); ?></p>
				<?php endif; ?>
			</div>
		</form>
	</div>
</section>
