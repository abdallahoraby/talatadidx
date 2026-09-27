<?php
/**
 * Cards: Workflow Options layout (cards_workflow-options).
 *
 * "Digital Zirconia Workflow" — a badge + heading + description intro, then
 * a stack of themed option panels, each pairing an icon/title/description
 * on the left with one or two white detail cards (heading + checklist) on
 * the right.
 *
 * @package threeddx
 */

$badge       = get_sub_field( 'badge' );
$heading     = get_sub_field( 'heading' );
$description = get_sub_field( 'description' );
$options     = get_sub_field( 'options' );

$themes = array(
	'primary'   => array(
		'panel'     => 'bg-primary-50 border-primary-200',
		'check_bg'  => 'bg-primary-100',
		'check_ico' => 'text-primary-500',
	),
	'secondary' => array(
		'panel'     => 'bg-secondary-50 border-secondary-200',
		'check_bg'  => 'bg-secondary-100',
		'check_ico' => 'text-secondary-500',
	),
);
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 lg:px-20 font-sans">

	<?php if ( $badge ) : ?>
		<span class="inline-flex items-center rounded-full border border-primary-200 px-4 py-1.5 text-sm font-medium text-primary-500">
			<?php echo esc_html( $badge ); ?>
		</span>
	<?php endif; ?>

	<?php if ( $heading ) : ?>
		<h2 class="mb-4 mt-4 text-3xl font-bold leading-tight text-neutral-700 md:text-5xl">
			<?php echo $heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</h2>
	<?php endif; ?>

	<?php if ( $description ) : ?>
		<p class="mb-10 max-w-p text-xl text-neutral-700">
			<?php echo esc_html( $description ); ?>
		</p>
	<?php endif; ?>

	<?php if ( ! empty( $options ) && is_array( $options ) ) : ?>
		<div class="space-y-6 max-w-sec"<?php echo threeddx_reveal_group( 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php foreach ( $options as $index => $option ) :
				$theme = isset( $themes[ $option['theme'] ?? '' ] ) ? $themes[ $option['theme'] ] : $themes['primary'];
			?>
				<div
					class="rounded-[2rem] border p-6 md:p-10 <?php echo esc_attr( $theme['panel'] ); ?>"
					<?php if ( 1 === $index ) : ?>
						<?php // Second card: orange spinning outline instead of the default cyan/blue. ?>
						<?php echo threeddx_card_outline( '#F2701D', '#CE5B17' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
				>
					<div class="grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)] lg:items-start">

						<div class="text-left max-w-30rm">
							<?php if ( ! empty( $option['icon']['url'] ) ) : ?>
								<span class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-white">
									<img
										src="<?php echo esc_url( $option['icon']['url'] ); ?>"
										alt="<?php echo esc_attr( $option['icon']['alt'] ?? '' ); ?>"
										class="h-8 w-8 object-contain"
										loading="lazy"
									>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $option['title'] ) ) : ?>
								<h3 class="mb-3 text-xl font-bold text-neutral-900 md:text-2xl">
									<?php echo esc_html( $option['title'] ); ?>
								</h3>
							<?php endif; ?>

							<?php if ( ! empty( $option['description'] ) ) :
								$paragraphs = preg_split( '/\r\n\s*\r\n|\n\s*\n/', trim( $option['description'] ) );
							?>
								<div class="space-y-4 text-neutral-700">
									<?php foreach ( $paragraphs as $paragraph ) :
										$paragraph = trim( $paragraph );
										if ( '' === $paragraph ) {
											continue;
										}
									?>
										<p><?php echo esc_html( $paragraph ); ?></p>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( ! empty( $option['panels'] ) && is_array( $option['panels'] ) ) : ?>
							<div class="flex flex-wrap gap-x-8">
								<?php foreach ( $option['panels'] as $panel ) : ?>
									<div class="min-w-[220px] flex-1 rounded-2xl bg-white p-6">

										<?php if ( ! empty( $panel['heading'] ) ) : ?>
											<p class="mb-3 text-lg font-bold text-neutral-900">
												<?php echo esc_html( $panel['heading'] ); ?>
											</p>
										<?php endif; ?>

										<?php if ( ! empty( $panel['points'] ) && is_array( $panel['points'] ) ) : ?>
											<ul class="space-y-2"<?php echo threeddx_reveal_group( 'point' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
												<?php foreach ( $panel['points'] as $point ) : ?>
													<li class="flex items-center gap-3">
														<span class="flex h-5 w-5 flex-none items-center justify-center rounded-full <?php echo esc_attr( $theme['check_bg'] ); ?>">
															<svg class="h-3 w-3 <?php echo esc_attr( $theme['check_ico'] ); ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
																<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
															</svg>
														</span>
														<span class="text-neutral-700">
															<?php echo esc_html( $point['text'] ?? '' ); ?>
														</span>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>

										<?php if ( ! empty( $panel['note'] ) ) : ?>
											<p class="mt-4 font-bold text-neutral-900 text-sm">
												<?php echo esc_html( $panel['note'] ); ?>
											</p>
										<?php endif; ?>

									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

</section>

<style>
	.max-w-30rm{
		max-width: 30rem
	}
	.max-w-p{
		max-width: 75rem;
										}.max-w-sec{
											max-width: 85rem;
										}
	</style>
