<?php
/**
 * Promo: Real Case (promo_real-case). Promotions "From scan to smile" (Figma
 * 10423:15207): the header 40px over two 400x460 photos (24px corners) with
 * a 16/1.4 medium #525252 caption 12px under each, and a 502px story card
 * (cyan at 6%, 24px corners, 32px padding, 20px between parts): a cyan caps
 * label, a white message bubble (1px #E9EAEA, 20px corners, 20x16 padding,
 * 20/1.4 medium navy), a light 80% grey line, a light navy quote, and the
 * bold navy name at the foot; 24px between the three columns.
 *
 * @package threeddx
 */

$before = get_sub_field( 'before_image' );
$after  = get_sub_field( 'after_image' );
$photos = array(
	array( $before, get_sub_field( 'before_label' ) ?: __( 'Before', 'threeddx' ) ),
	array( $after, get_sub_field( 'after_label' ) ?: __( 'After', 'threeddx' ) ),
);

threeddx_promo_section_open();
?>
	<div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 md:gap-10 md:px-10 xl:px-20">
		<?php
		threeddx_promo_head(
			array(
				'eyebrow' => get_sub_field( 'eyebrow' ),
				'heading' => get_sub_field( 'heading' ),
				'intro'   => get_sub_field( 'intro' ),
			)
		);
		?>
		<div class="grid gap-6 md:grid-cols-2 min-[1024px]:grid-cols-[1fr_1fr_minmax(0,1fr)] xl:grid-cols-[400px_400px_1fr]"<?php echo threeddx_reveal_group( 'card', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $photos as $photo ) : ?>
				<?php if ( ! empty( $photo[0]['url'] ) ) : ?>
					<figure class="flex flex-col gap-3">
						<img src="<?php echo esc_url( $photo[0]['url'] ); ?>" alt="<?php echo esc_attr( threeddx_image_alt( $photo[0], $photo[1] ) ); ?>" class="aspect-[400/460] w-full rounded-3xl object-cover" loading="lazy">
						<figcaption class="text-base font-medium leading-[1.4] tracking-[-0.16px] text-[#525252]"><?php echo esc_html( $photo[1] ); ?></figcaption>
					</figure>
				<?php endif; ?>
			<?php endforeach; ?>
			<div class="flex flex-col gap-5 rounded-3xl bg-[rgba(0,161,213,0.06)] p-6 md:col-span-2 md:p-8 min-[1024px]:col-span-1 xl:h-[502px]">
				<?php if ( get_sub_field( 'story_label' ) ) : ?>
					<p class="text-[13px] font-bold uppercase leading-[1.4] tracking-[1.04px] text-primary-500"><?php echo esc_html( get_sub_field( 'story_label' ) ); ?></p>
				<?php endif; ?>
				<?php if ( get_sub_field( 'message' ) ) : ?>
					<p class="rounded-[20px] border border-[#E9EAEA] bg-white px-5 py-4 text-[18px] font-medium !leading-[1.4] text-primary-950 md:text-xl"><?php echo esc_html( get_sub_field( 'message' ) ); ?></p>
				<?php endif; ?>
				<?php if ( get_sub_field( 'message_note' ) ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-[rgba(82,82,82,0.8)]"><?php echo esc_html( get_sub_field( 'message_note' ) ); ?></p>
				<?php endif; ?>
				<?php if ( get_sub_field( 'quote' ) ) : ?>
					<p class="text-base font-light leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( get_sub_field( 'quote' ) ); ?></p>
				<?php endif; ?>
				<span class="flex-1" aria-hidden="true"></span>
				<?php if ( get_sub_field( 'name' ) ) : ?>
					<p class="text-base font-bold leading-[1.4] tracking-[-0.16px] text-primary-950"><?php echo esc_html( get_sub_field( 'name' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
