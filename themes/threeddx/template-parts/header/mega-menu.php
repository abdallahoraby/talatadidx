<?php
/**
 * Renders the Primary menu with mega-menu panels for items that have
 * children. Menu structure is native WP (Appearance > Menus); mega-menu
 * extras (description, featured card) come from ACF fields on the
 * category-level (2nd level) menu items -- see inc/class-mega-menu.php
 * and inc/class-acf-fields.php:register_menu_item_fields().
 *
 * Panel is dark (bg-primary-950) and spans the full header width via
 * `absolute inset-x-0` -- this resolves against the nearest positioned
 * ancestor, which is the <header class="relative"> in site-header.php, not
 * this <li>, so the <li>/<ul>/<nav> here are deliberately left `static`.
 * Open/close and hover-intent are handled in JS (src/js/components/
 * mega-menu.js), not pure CSS group-hover, so a full-width panel can be
 * triggered by a much smaller nav item.
 *
 * Expects $args['tree'] from Threeddx_Mega_Menu::get_tree().
 *
 * @package threeddx
 */

$tree = ! empty( $args['tree'] ) ? $args['tree'] : array();

if ( empty( $tree ) ) {
	return;
}
?>
<ul class="flex items-center gap-8">
	<?php foreach ( $tree as $mi => $item ) : ?>
		<?php $has_children = ! empty( $item['children'] ); ?>
		<li data-mega-item>
			<?php if ( $has_children ) : ?>

				<button type="button" class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 font-medium text-white transition-colors" data-mega-trigger aria-expanded="false" aria-haspopup="true" aria-controls="mega-panel-<?php echo esc_attr( $mi ); ?>">
					<?php echo esc_html( $item['title'] ); ?>
					<span class="h-3 w-3"><?php echo threeddx_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>

				<div id="mega-panel-<?php echo esc_attr( $mi ); ?>" class="absolute inset-x-0 top-full z-20 hidden bg-primary-950 shadow-2xl" data-mega-panel>
					<div class="flex">

						<ul class="w-72 flex-shrink-0 divide-y divide-white/10 py-2">
							<?php foreach ( $item['children'] as $ci => $category ) : ?>
								<?php $category_has_children = ! empty( $category['children'] ); ?>
								<li>
									<button
										type="button"
										class="flex w-full items-center justify-between px-6 py-3 text-left text-sm font-medium transition-colors <?php echo 0 === $ci ? 'bg-primary-500 text-white' : 'text-white hover:bg-white/5'; ?>"
										data-mega-category
										data-index="<?php echo esc_attr( $ci ); ?>"
									>
										<?php echo esc_html( $category['title'] ); ?>
										<span class="h-3 w-3">
											<?php echo threeddx_icon( $category_has_children ? 'chevron-right' : 'arrow-diagonal' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
									</button>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="flex-1 p-8">
							<?php foreach ( $item['children'] as $ci => $category ) : ?>
								<div class="flex h-full items-center gap-10 <?php echo 0 === $ci ? '' : 'hidden'; ?>" data-mega-category-panel data-index="<?php echo esc_attr( $ci ); ?>">

									<div class="flex-1">
										<p class="mb-4 font-bold text-secondary-500"><?php echo esc_html( $category['title'] ); ?></p>
										<?php if ( ! empty( $category['description'] ) ) : ?>
											<p class="mb-3 text-caption text-neutral-300"><?php echo esc_html( $category['description'] ); ?></p>
										<?php endif; ?>

										<?php if ( ! empty( $category['children'] ) ) : ?>
											<ul class="grid grid-cols-2 gap-x-8 gap-y-3">
												<?php foreach ( $category['children'] as $sub ) : ?>
													<li>
														<a href="<?php echo esc_url( $sub['url'] ); ?>" class="text-sm text-white/90 hover:text-white">
															<?php echo esc_html( $sub['title'] ); ?>
														</a>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</div>

									<?php if ( ! empty( $category['featured_image'] ) || ! empty( $category['featured_link']['url'] ) ) : ?>
										<div class="w-48 flex-shrink-0">
											<p class="mb-3 text-sm font-bold text-white">Featured Product</p>
											<?php if ( ! empty( $category['featured_image'] ) ) : ?>
												<img
													src="<?php echo esc_url( $category['featured_image']['url'] ); ?>"
													alt="<?php echo esc_attr( $category['featured_image']['alt'] ); ?>"
													class="mb-3 h-28 w-full rounded-xl object-cover"
													loading="lazy"
												>
											<?php endif; ?>
											<?php if ( ! empty( $category['featured_link']['url'] ) ) : ?>
												<a href="<?php echo esc_url( $category['featured_link']['url'] ); ?>" class="text-sm text-neutral-300 hover:text-white">
													<?php echo esc_html( $category['featured_link']['title'] ); ?>
												</a>
											<?php endif; ?>
										</div>
									<?php endif; ?>

								</div>
							<?php endforeach; ?>
						</div>

					</div>
				</div>

			<?php else : ?>

				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					class="py-2 font-medium text-white"
					<?php echo $item['target'] ? 'target="' . esc_attr( $item['target'] ) . '"' : ''; ?>
				>
					<?php echo esc_html( $item['title'] ); ?>
				</a>

			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
