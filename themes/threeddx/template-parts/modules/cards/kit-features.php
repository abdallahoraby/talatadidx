<?php
/**
 * Cards: Kit Features layout (cards_kit-features).
 *
 * "One System. Shared Features." (Guided Surgery Kits, Figma 9123:50291): one
 * light-blue panel with, on the left, a photo over an orange "important
 * notes" box, and on the right a badge, heading and intro over a checklist of
 * components (bold title, light line of text).
 *
 * At 1440: 64px band, 80px sides; the #F0F9FF panel has 20px corners and 40px
 * padding, two 576px columns 48px apart. Left: a 576x238 photo (24px corners),
 * 24px to the notes box (#FFF4EF, a 4px #F2701D left edge, 16px corners,
 * 24px padding, 28px on the left): a 36px #FEE7DC alert chip 12px from a 24/1.2
 * title, then notes split by 1px #FDD2BD rules, 12px above and below each
 * (16/1.4 bold title, 4px to 14/1.4 light #3B3B3B text). Right: a cyan badge,
 * 8px to the 48/1.2 heading, 8px to a 16/1.4 light #3B3B3B intro, 24px to the
 * components, 16px apart: a 24px check chip (#00A1D5 at 14%, 8px corners)
 * 12px from a 16/1.4 bold title over 14/1.4 light #3B3B3B text.
 *
 * @package threeddx
 */

$image       = get_sub_field( 'image' );
$notes_title = get_sub_field( 'notes_title' );
$notes       = get_sub_field( 'notes' );
$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$intro       = get_sub_field( 'intro' );
$items       = get_sub_field( 'items' );
$band        = threeddx_band();

$notes = is_array( $notes ) ? array_values( $notes ) : array();
$items = is_array( $items ) ? $items : array();
$alert = '<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10.0001 7.49824V10.8316M10.0001 14.1649H10.0085M8.84622 3.24134L1.99215 15.0802C1.61198 15.7369 1.42189 16.0652 1.44999 16.3347C1.47449 16.5697 1.59763 16.7833 1.78876 16.9222C2.0079 17.0816 2.38728 17.0816 3.14605 17.0816H16.8542C17.613 17.0816 17.9923 17.0816 18.2115 16.9222C18.4026 16.7833 18.5258 16.5697 18.5503 16.3347C18.5783 16.0652 18.3883 15.7369 18.0081 15.0802L11.154 3.24134C10.7752 2.58704 10.5858 2.25989 10.3387 2.15001C10.1232 2.05416 9.87709 2.05416 9.66154 2.15001C9.41443 2.25989 9.22503 2.58704 8.84622 3.24134Z" stroke="#CE5B17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$check = '<svg class="h-3.5 w-3.5" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M5.24935 7.0013L6.41602 8.16797L9.04102 5.54297M10.4417 2.9171C10.5618 3.20761 10.7924 3.43853 11.0827 3.55909L12.1007 3.98079C12.3913 4.10113 12.6221 4.33197 12.7424 4.6225C12.8628 4.91304 12.8628 5.23949 12.7424 5.53002L12.3211 6.54735C12.2007 6.83802 12.2005 7.1648 12.3214 7.45532L12.7421 8.47235C12.8017 8.61625 12.8325 8.77049 12.8325 8.92627C12.8325 9.08205 12.8018 9.2363 12.7422 9.38022C12.6826 9.52414 12.5952 9.6549 12.4851 9.76504C12.3749 9.87517 12.2441 9.96251 12.1002 10.0221L11.0829 10.4435C10.7924 10.5636 10.5615 10.7942 10.4409 11.0845L10.0192 12.1026C9.89889 12.3931 9.66807 12.6239 9.37755 12.7443C9.08702 12.8646 8.76058 12.8646 8.47006 12.7443L7.45276 12.3229C7.16223 12.2028 6.83591 12.2031 6.54556 12.3236L5.52754 12.7447C5.23717 12.8647 4.91102 12.8646 4.62073 12.7444C4.33044 12.6241 4.09975 12.3936 3.97932 12.1033L3.55752 11.085C3.4374 10.7945 3.20683 10.5635 2.91651 10.443L1.89849 10.0213C1.60809 9.901 1.37733 9.67031 1.25695 9.37994C1.13656 9.08957 1.1364 8.76328 1.25649 8.47279L1.67787 7.45546C1.79791 7.16491 1.79767 6.83858 1.67719 6.54822L1.25642 5.52943C1.19676 5.38553 1.16604 5.23128 1.16602 5.0755C1.16599 4.91973 1.19666 4.76547 1.25627 4.62155C1.31588 4.47764 1.40327 4.34687 1.51343 4.23674C1.62359 4.12661 1.75438 4.03926 1.89831 3.9797L2.91561 3.5583C3.20586 3.43829 3.43663 3.208 3.55728 2.918L3.97895 1.89994C4.0993 1.6094 4.33012 1.37857 4.62065 1.25823C4.91117 1.13788 5.23761 1.13788 5.52813 1.25823L6.54543 1.67962C6.83596 1.79967 7.16228 1.79942 7.45263 1.67894L8.47108 1.25888C8.76157 1.1386 9.08793 1.13863 9.3784 1.25895C9.66887 1.37927 9.89966 1.61004 10.02 1.9005L10.4418 2.91886L10.4417 2.9171Z" stroke="#00A1D5" stroke-width="1.17" stroke-linecap="round" stroke-linejoin="round"/></svg>';
?>

<section class="<?php echo esc_attr( $band['class'] ); ?> bg-white font-sans [font-optical-sizing:none]"<?php echo $band['style'] ? ' style="' . esc_attr( $band['style'] ) . '"' : ''; ?><?php echo threeddx_motion_section( 0.15 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<div class="mx-auto max-w-7xl px-4 sm:px-6 md:px-10 xl:px-20">
		<div class="grid gap-8 rounded-[20px] bg-[#F0F9FF] p-6 md:p-10 lg:grid-cols-2 lg:gap-12">

			<div class="flex flex-col gap-6"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<?php if ( ! empty( $image['url'] ) ) : ?>
					<div class="aspect-[576/238] overflow-hidden rounded-3xl bg-neutral-100">
						<img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $image, $heading ) ); ?>" class="h-full w-full object-cover" loading="lazy">
					</div>
				<?php endif; ?>
				<?php if ( $notes_title || $notes ) : ?>
					<div class="rounded-2xl border-l-4 border-secondary-500 bg-[#FFF4EF] py-6 pl-7 pr-6">
						<?php if ( $notes_title ) : ?>
							<div class="flex items-center gap-3 pb-1">
								<span class="flex h-9 w-9 flex-none items-center justify-center rounded-[10px] bg-[#FEE7DC]"><?php echo $alert; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<h3 class="text-xl font-bold !leading-[1.2] text-primary-950 md:text-2xl"><?php echo esc_html( $notes_title ); ?></h3>
							</div>
						<?php endif; ?>
						<?php foreach ( $notes as $i => $note ) : ?>
							<div class="flex flex-col gap-1 pt-3 <?php echo count( $notes ) - 1 === $i ? '' : 'border-b border-[#FDD2BD] pb-3'; ?>">
								<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $note['title'] ?? '' ); ?></p>
								<?php if ( ! empty( $note['text'] ) ) : ?>
									<p class="text-sm font-light leading-[1.4] text-[#3B3B3B]"><?php echo esc_html( $note['text'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="flex flex-col gap-6"<?php echo threeddx_motion( array( 'y' => 24, 'delay' => 100, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
				<div class="flex flex-col items-start gap-2">
					<?php if ( $badge ) : ?>
						<span class="inline-flex items-center rounded-[40px] border border-primary-500/30 px-3 py-[7px] text-base font-medium leading-[1.4] tracking-[-0.16px] text-primary-500"><?php echo esc_html( $badge ); ?></span>
					<?php endif; ?>
					<?php if ( $heading ) : ?>
						<h2 class="text-[32px] font-bold !leading-[1.2] tracking-[-0.03em] text-primary-950 md:text-[40px] xl:text-[48px]"><?php echo wp_kses_post( $heading ); ?></h2>
					<?php endif; ?>
					<?php if ( $intro ) : ?>
						<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[#3B3B3B]"><?php echo esc_html( $intro ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( $items ) : ?>
					<ul class="flex flex-col gap-4">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex gap-3">
								<span class="flex h-6 w-6 flex-none items-center justify-center rounded-lg bg-primary-500/[0.14]"><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div class="flex flex-col gap-1">
									<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( $item['title'] ?? '' ); ?></p>
									<?php if ( ! empty( $item['text'] ) ) : ?>
										<p class="text-sm font-light leading-[1.4] text-[#3B3B3B]"><?php echo esc_html( $item['text'] ); ?></p>
									<?php endif; ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
