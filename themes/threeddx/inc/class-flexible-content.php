<?php
/**
 * Renders the page-builder Flexible Content field.
 *
 * Layout naming convention: `{group}_{module}`, e.g. `column_two-col`.
 * Each layout maps to template-parts/modules/{group}/{module}.php, so the
 * ACF layout picker stays grouped and every module lives in its group folder.
 *
 * @package threeddx
 */

class Threeddx_Flexible_Content {

	const FIELD_NAME = 'page_builder';

	public function render( $post_id = null ) {
		$post_id = $post_id ? $post_id : get_the_ID();

		if ( ! have_rows( self::FIELD_NAME, $post_id ) ) {
			return;
		}

		while ( have_rows( self::FIELD_NAME, $post_id ) ) {
			the_row();

			$layout = get_row_layout();
			$parts  = explode( '_', $layout, 2 );

			if ( count( $parts ) !== 2 ) {
				continue;
			}

			list( $group, $module ) = $parts;

			$args = array();
			if ( 'cards_cta-container' === $layout && threeddx_is_article_view() ) {
				$rows = (array) get_post_meta( $post_id, self::FIELD_NAME, true );
				$args['article_closing_cta'] = get_row_index() === count( $rows );
			}
			get_template_part( "template-parts/modules/{$group}/{$module}", null, $args );
		}
	}
}

function threeddx_render_flexible_content( $post_id = null ) {
	static $renderer;

	if ( ! $renderer ) {
		$renderer = new Threeddx_Flexible_Content();
	}

	$renderer->render( $post_id );
}
