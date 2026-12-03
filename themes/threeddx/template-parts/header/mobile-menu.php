<?php
/**
 * Mobile / tablet navigation panel (below 1100px, where the desktop mega
 * menu no longer fits). Same Primary menu tree as mega-menu.php, flattened
 * into a two-level accordion: each top-level item with children is a
 * disclosure button that reveals its categories and their links.
 * Open/close and Escape handling live in src/js/components/mobile-nav.js.
 *
 * Expects $args['tree'] from Threeddx_Mega_Menu::get_tree().
 *
 * @package threeddx
 */

$tree = ! empty( $args['tree'] ) ? $args['tree'] : array();

if ( empty( $tree ) ) {
	return;
}

$link_class = 'flex min-h-[44px] items-center rounded-lg px-3 py-2 text-white/90 transition-colors hover:bg-white/10 hover:text-white active:bg-white/15';
?>
<div id="mobile-menu" class="absolute inset-x-0 top-full z-30 hidden max-h-[calc(100dvh-8rem)] overflow-y-auto bg-primary-950 shadow-2xl min-[1100px]:hidden" data-mobile-nav-panel>
	<nav aria-label="<?php esc_attr_e( 'Primary mobile', 'threeddx' ); ?>" class="px-6 py-2 md:px-8">
		<ul class="divide-y divide-white/10">
			<?php foreach ( $tree as $i => $item ) : ?>
				<?php $has_children = ! empty( $item['children'] ); ?>
				<li>
					<?php if ( $has_children ) : ?>

						<button
							type="button"
							class="flex min-h-[52px] w-full items-center justify-between rounded-lg px-3 py-3 text-left text-lg font-semibold text-white transition-colors hover:bg-white/5 active:bg-white/10"
							aria-expanded="false"
							aria-controls="mobile-sub-<?php echo esc_attr( $i ); ?>"
							data-mobile-disclosure
						>
							<?php echo esc_html( $item['title'] ); ?>
							<span class="h-4 w-4 transition-transform duration-300" data-mobile-chevron aria-hidden="true"><?php echo threeddx_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</button>

						<div id="mobile-sub-<?php echo esc_attr( $i ); ?>" class="hidden pb-4" data-mobile-sub>
							<ul class="space-y-4">
								<?php foreach ( $item['children'] as $category ) : ?>
									<li>
										<?php if ( ! empty( $category['children'] ) ) : ?>
											<?php // A category with its own page (Restorations, All on X) links to it, as its title does in the desktop mega menu. ?>
											<?php if ( ! empty( $category['url'] ) && '#' !== $category['url'] ) : ?>
												<a href="<?php echo esc_url( $category['url'] ); ?>" class="flex min-h-[44px] items-center gap-2 rounded-lg px-3 pt-2 text-sm font-bold uppercase tracking-wide text-secondary-500 transition-colors hover:bg-white/10 active:bg-white/15"<?php echo ! empty( $category['target'] ) ? ' target="' . esc_attr( $category['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
													<?php echo esc_html( $category['title'] ); ?>
													<span class="h-3.5 w-3.5 -rotate-90" aria-hidden="true"><?php echo threeddx_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
												</a>
											<?php else : ?>
												<p class="px-3 pb-1 pt-2 text-sm font-bold uppercase tracking-wide text-secondary-500">
													<?php echo esc_html( $category['title'] ); ?>
												</p>
											<?php endif; ?>
											<ul>
												<?php foreach ( $category['children'] as $sub ) : ?>
													<li>
														<a href="<?php echo esc_url( $sub['url'] ); ?>" class="<?php echo esc_attr( $link_class ); ?>"<?php echo ! empty( $sub['target'] ) ? ' target="' . esc_attr( $sub['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
															<?php echo esc_html( $sub['title'] ); ?>
														</a>
													</li>
												<?php endforeach; ?>
											</ul>
										<?php elseif ( ! empty( $category['url'] ) && '#' !== $category['url'] ) : ?>
											<a href="<?php echo esc_url( $category['url'] ); ?>" class="<?php echo esc_attr( $link_class ); ?> font-semibold"<?php echo ! empty( $category['target'] ) ? ' target="' . esc_attr( $category['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
												<?php echo esc_html( $category['title'] ); ?>
											</a>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>

					<?php else : ?>

						<a
							href="<?php echo esc_url( $item['url'] ); ?>"
							class="flex min-h-[52px] items-center rounded-lg px-3 py-3 text-lg font-semibold text-white transition-colors hover:bg-white/5 active:bg-white/10"
							<?php echo $item['target'] ? 'target="' . esc_attr( $item['target'] ) . '" rel="noopener noreferrer"' : ''; ?>
						>
							<?php echo esc_html( $item['title'] ); ?>
						</a>

					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
</div>
