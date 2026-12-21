<?php
/**
 * Renders the Primary menu with mega-menu panels for items that have
 * children. Menu structure is native WP (Appearance > Menus); mega-menu
 * extras (description, featured card) come from ACF fields on the
 * category-level (2nd level) menu items -- see inc/class-mega-menu.php
 * and inc/class-acf-fields.php:register_menu_item_fields().
 *
 * Layout follows Figma "Header - Option 3" (7387:14833, solutions state):
 * tabs, then a full-width cyan-950 panel with the category list on the
 * left, the open category's title and links in the middle and a
 * "Featured Product" card on the right. Styling: src/scss/components/
 * _mega-menu.scss.
 *
 * Panel spans the full header width via `absolute inset-x-0` -- this
 * resolves against the nearest positioned ancestor, which is the
 * <header class="relative"> in site-header.php, not this <li>, so the
 * <li>/<ul>/<nav> here are deliberately left `static`. Open/close,
 * hover-intent and category switching are handled in JS
 * (src/js/components/mega-menu.js).
 *
 * A category with a page linked in Appearance > Menus navigates there on
 * click; hovering or focusing it switches the panel. A category without
 * children (e.g. "Shop") is a plain link with the Figma link arrow.
 *
 * Expects $args['tree'] from Threeddx_Mega_Menu::get_tree().
 *
 * @package threeddx
 */

$tree = ! empty( $args['tree'] ) ? $args['tree'] : array();

if ( empty( $tree ) ) {
	return;
}

$icons = get_template_directory_uri() . '/assets/images/mega-menu';

$has_url = static function ( $url ) {
	return $url && '#' !== $url;
};

// Figma (Batch 1, 8630:8418) shows the tab whose menu holds the current page
// in its open look (cyan-500, Inter 700), e.g. "Solutions" on every solution page;
// a plain link tab ("Contact Us", Figma 9931:11067) does the same on its own page.
$current_id    = (int) get_queried_object_id();
$holds_current = static function ( $items ) use ( &$holds_current, $current_id ) {
	foreach ( $items as $child ) {
		if ( $current_id && $current_id === $child['object_id'] ) {
			return true;
		}
		if ( ! empty( $child['children'] ) && $holds_current( $child['children'] ) ) {
			return true;
		}
	}
	return false;
};
// Only one tab looks current. A page can sit under several menus (Promotions is also
// "Monthly offers" under Company and a link under Learning Center), so the tab that
// is the page itself wins, else the first menu holding it.
$current_tab = null;
foreach ( $tree as $ti => $top ) {
	if ( $current_id && $current_id === (int) $top['object_id'] ) {
		$current_tab = $ti;
		break;
	}
}
if ( null === $current_tab ) {
	foreach ( $tree as $ti => $top ) {
		if ( ! empty( $top['children'] ) && $holds_current( $top['children'] ) ) {
			$current_tab = $ti;
			break;
		}
	}
}
// Articles (posts) belong to Learning Center (Figma Article V4 11105:15161 shows that tab on).
if ( null === $current_tab && is_singular( 'post' ) ) {
	foreach ( $tree as $ti => $top ) {
		if ( ! empty( $top['children'] ) && 0 === strcasecmp( trim( wp_strip_all_tags( $top['title'] ?? '' ) ), 'Learning Center' ) ) {
			$current_tab = $ti;
			break;
		}
	}
}
?>
<ul class="mega-tabs">
	<?php foreach ( $tree as $mi => $item ) : ?>
		<?php
		$has_children = ! empty( $item['children'] );
		$is_current   = $has_children && $current_tab === $mi;
		?>
		<li data-mega-item>
			<?php if ( $has_children ) : ?>

				<button type="button" class="mega-tab<?php echo $is_current ? ' is-current' : ''; ?>" data-mega-trigger aria-expanded="false" aria-haspopup="true" aria-controls="mega-panel-<?php echo esc_attr( $mi ); ?>">
					<?php echo esc_html( $item['title'] ); ?>
				</button>

				<?php
				// A category with links, a text or a featured image gets a panel (Learning
				// Center's panels have no links, Figma 10414:15954); a bare one (Shop) is a plain link.
				$has_panel   = static function ( $category ) {
					return ! empty( $category['children'] ) || ! empty( $category['description'] ) || ! empty( $category['featured_image'] );
				};
				$first_panel = null;
				foreach ( $item['children'] as $ci => $category ) {
					if ( $has_panel( $category ) ) {
						$first_panel = $ci;
						break;
					}
				}
				?>
				<div id="mega-panel-<?php echo esc_attr( $mi ); ?>" class="mega-panel absolute inset-x-0 top-full z-20 hidden" data-mega-panel>
					<div class="mega-panel__inner">

						<ul class="mega-categories">
							<?php foreach ( $item['children'] as $ci => $category ) : ?>
								<?php
								$category_has_children = $has_panel( $category );
								$is_active             = $ci === $first_panel;
								$tag                   = $has_url( $category['url'] ) ? 'a' : 'button';
								?>
								<li>
									<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<?php if ( 'a' === $tag ) : ?>
											href="<?php echo esc_url( $category['url'] ); ?>"
											<?php echo $category['target'] ? 'target="' . esc_attr( $category['target'] ) . '" rel="noopener noreferrer"' : ''; ?>
										<?php else : ?>
											type="button"
										<?php endif; ?>
										class="mega-category<?php echo $category_has_children ? '' : ' mega-category--link'; ?><?php echo $is_active ? ' is-active' : ''; ?>"
										<?php if ( $category_has_children ) : ?>
											data-mega-category
											data-index="<?php echo esc_attr( $ci ); ?>"
										<?php endif; ?>
									>
										<span><?php echo esc_html( $category['title'] ); ?></span>
										<?php if ( $category_has_children ) : ?>
											<img class="mega-icon mega-icon--default" src="<?php echo esc_url( $icons . '/arrow-right-grey.svg' ); ?>" width="12" height="12" alt="">
											<img class="mega-icon mega-icon--active" src="<?php echo esc_url( $icons . '/arrow-right-white.svg' ); ?>" width="12" height="12" alt="">
										<?php else : ?>
											<img class="mega-icon mega-icon--default" src="<?php echo esc_url( $icons . '/link-white.svg' ); ?>" width="12" height="12" alt="">
											<img class="mega-icon mega-icon--active" src="<?php echo esc_url( $icons . '/link-cyan.svg' ); ?>" width="12" height="12" alt="">
										<?php endif; ?>
									</<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								</li>
							<?php endforeach; ?>
						</ul>

						<div class="mega-category-panels">
							<?php foreach ( $item['children'] as $ci => $category ) : ?>
								<?php if ( ! $has_panel( $category ) ) : continue; endif; ?>
								<div class="mega-category-panel <?php echo $ci === $first_panel ? '' : 'hidden'; ?>" data-mega-category-panel data-index="<?php echo esc_attr( $ci ); ?>">

									<div class="mega-links">
										<?php if ( $has_url( $category['url'] ) ) : ?>
											<a class="mega-links__title" href="<?php echo esc_url( $category['url'] ); ?>"><?php echo esc_html( $category['title'] ); ?></a>
										<?php else : ?>
											<p class="mega-links__title"><?php echo esc_html( $category['title'] ); ?></p>
										<?php endif; ?>
										<?php if ( empty( $category['children'] ) ) : ?>
											<div class="mega-links__body">
												<?php if ( ! empty( $category['description'] ) ) : ?>
													<div class="mega-links__text">
														<?php foreach ( preg_split( '/\R\s*\R/', trim( $category['description'] ) ) as $para ) : ?>
															<p><?php echo esc_html( $para ); ?></p>
														<?php endforeach; ?>
													</div>
												<?php endif; ?>
												<?php if ( $has_url( $category['url'] ) ) : ?>
													<?php /* translators: %s: Learning Center page name. */ ?>
													<a class="mega-link" href="<?php echo esc_url( $category['url'] ); ?>"><?php echo esc_html( sprintf( __( 'Go to %s →', 'threeddx' ), $category['title'] ) ); ?></a>
												<?php endif; ?>
											</div>
										<?php else : ?>
										<?php if ( ! empty( $category['description'] ) ) : ?>
											<p class="mega-links__desc"><?php echo esc_html( $category['description'] ); ?></p>
										<?php endif; ?>
										<ul class="mega-links__list">
											<?php foreach ( $category['children'] as $sub ) : ?>
												<li>
													<?php $sub_current = $current_id && (int) ( $sub['object_id'] ?? 0 ) === $current_id; // Figma "Selected": the page you are on, in cyan. ?>
													<a href="<?php echo esc_url( $sub['url'] ); ?>" class="mega-link<?php echo $has_url( $sub['url'] ) ? '' : ' mega-link--empty'; ?><?php echo $sub_current ? ' is-current' : ''; ?>"<?php echo $sub_current ? ' aria-current="page"' : ''; ?><?php echo $sub['target'] ? ' target="' . esc_attr( $sub['target'] ) . '" rel="noopener noreferrer"' : ''; ?>>
														<?php echo esc_html( $sub['title'] ); ?>
													</a>
												</li>
											<?php endforeach; ?>
										</ul>
										<?php endif; ?>
									</div>

									<?php
									$featured_image = ! empty( $category['featured_image'] ) ? $category['featured_image'] : null;
									$featured_link  = ! empty( $category['featured_link'] ) ? $category['featured_link'] : null;
									?>
									<?php if ( $featured_image || ! empty( $featured_link['title'] ) || ! empty( $category['featured_caption'] ) ) : ?>
										<div class="mega-featured">
											<p class="mega-featured__label"><?php esc_html_e( 'Featured Product', 'threeddx' ); ?></p>
											<?php if ( $featured_image ) : ?>
												<img
													src="<?php echo esc_url( $featured_image['sizes']['medium_large'] ?? $featured_image['url'] ); ?>"
													alt="<?php echo esc_attr( $featured_image['alt'] ); ?>"
													class="mega-featured__image no-hover-zoom"
													<?php
													// Figma (893:9497) shows the All-on-X photo shorter, 223 x 138 with 16px corners.
													if ( 0 === strpos( wp_basename( (string) ( $featured_image['url'] ?? '' ) ), 'all-on-x' ) ) :
														?>
														style="aspect-ratio: 223 / 138; border-radius: 16px;"
													<?php endif; ?>
													loading="lazy"
												>
											<?php endif; ?>
											<?php if ( ! empty( $featured_link['title'] ) || ! empty( $category['featured_caption'] ) ) : ?>
												<div class="mega-featured__text">
													<?php if ( ! empty( $featured_link['title'] ) ) : ?>
														<?php $featured_title = ! empty( $category['featured_caption'] ) ? '<strong>' . esc_html( $featured_link['title'] ) . '</strong>' : esc_html( $featured_link['title'] ); ?>
														<?php if ( $has_url( $featured_link['url'] ?? '' ) ) : ?>
															<a class="mega-featured__text" href="<?php echo esc_url( $featured_link['url'] ); ?>"><?php echo wp_kses_post( $featured_title ); ?></a>
														<?php else : ?>
															<p><?php echo wp_kses_post( $featured_title ); ?></p>
														<?php endif; ?>
													<?php endif; ?>
													<?php if ( ! empty( $category['featured_caption'] ) ) : ?>
														<p><?php echo esc_html( $category['featured_caption'] ); ?></p>
													<?php endif; ?>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>

								</div>
							<?php endforeach; ?>
						</div>

					</div>
				</div>

			<?php else : ?>

				<?php $is_page = $current_tab === $mi; ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					class="mega-tab<?php echo $is_page ? ' is-current' : ''; ?>"
					<?php echo $is_page ? 'aria-current="page"' : ''; ?>
					<?php echo $item['target'] ? 'target="' . esc_attr( $item['target'] ) . '"' : ''; ?>
				>
					<?php echo esc_html( $item['title'] ); ?>
				</a>

			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
