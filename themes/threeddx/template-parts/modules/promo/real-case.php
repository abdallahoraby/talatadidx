<?php
/**
 * Promo: Real Case (promo_real-case). Promotions "From scan to smile" (Figma
 * 10423:15207, 68px top and bottom): the header 40px over one 502px row on
 * cyan at 6% (square from 1024 up, as in Figma; 24px corners on phones): a before/after slider (24px corners; full-size photos
 * stacked behind a 3px white divider with a 44px white drag handle, and
 * frosted "Before" / "After" pills in the top corners) beside a 432px story
 * column (32px padding, 20px between parts): a cyan caps label, a white
 * message bubble (1px #E9EAEA, 20px corners, 20x16 padding, 20/1.4 medium
 * navy), a light 80% grey line, a light navy quote, and the bold navy name
 * at the foot.
 *
 * @package threeddx
 */

$before = get_sub_field( 'before_image' );
$after  = get_sub_field( 'after_image' );
$before_label = get_sub_field( 'before_label' ) ?: __( 'Before', 'threeddx' );
$after_label  = get_sub_field( 'after_label' ) ?: __( 'After', 'threeddx' );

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
		<div class="flex flex-col overflow-hidden rounded-3xl bg-[rgba(0,161,213,0.06)] min-[1024px]:flex-row min-[1024px]:rounded-none xl:h-[502px]"<?php echo threeddx_motion( array( 'y' => 24, 'duration' => 600 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( ! empty( $before['url'] ) && ! empty( $after['url'] ) ) : ?>
				<?php
				get_template_part(
					'template-parts/components/compare-slider',
					null,
					array(
						'before'       => $before,
						'after'        => $after,
						'before_alt'   => $before_label,
						'after_alt'    => $after_label,
						'before_label' => $before_label,
						'after_label'  => $after_label,
						'aria_label'   => __( 'Compare before and after', 'threeddx' ),
						'class'        => 'aspect-[848/502] w-full min-[1024px]:aspect-auto min-[1024px]:min-w-0 min-[1024px]:flex-1',
					)
				);
				?>
			<?php endif; ?>
			<div class="flex flex-col gap-5 p-6 md:p-8 min-[1024px]:w-[36%] min-[1024px]:flex-none xl:w-[432px]">
				<?php if ( get_sub_field( 'story_label' ) ) : ?>
					<p class="text-sm font-bold uppercase leading-[1.4] text-primary-500"><?php echo esc_html( get_sub_field( 'story_label' ) ); ?></p>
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
