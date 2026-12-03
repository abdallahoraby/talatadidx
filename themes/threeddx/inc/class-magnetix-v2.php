<?php
/**
 * MagnetiX Redesign template (template-magnetix-v2.php): assets and helpers.
 *
 * The redesign reads the same `page_builder` rows as the Page Builder template,
 * so a page can switch between the two in wp-admin (Page Attributes > Template)
 * without losing or re-entering any content. Its styles and script are plain
 * CSS/JS in assets/magnetix-v2/ and load only on pages using the template.
 *
 * @package threeddx
 */

class Threeddx_Magnetix_V2 {

	const TEMPLATE = 'template-magnetix-v2.php';

	public function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 20 );
		add_action( 'wp_head', array( $this, 'motion_flag' ), 2 );
	}

	/**
	 * Flags <html> before first paint so scroll-reveal elements start hidden
	 * instead of flashing. If magnetix-v2.js hasn't started within 4 seconds
	 * the flag is dropped and everything simply shows.
	 */
	public function motion_flag() {
		if ( ! is_page_template( self::TEMPLATE ) ) {
			return;
		}
		?>
		<script>document.documentElement.classList.add('mx-js');setTimeout(function(){if(!window.__mxReady){document.documentElement.classList.remove('mx-js');}},4000);</script>
		<?php
	}

	public function enqueue() {
		if ( ! is_page_template( self::TEMPLATE ) ) {
			return;
		}

		$dir = get_template_directory() . '/assets/magnetix-v2/';
		$uri = get_template_directory_uri() . '/assets/magnetix-v2/';

		wp_enqueue_style( 'threeddx-magnetix-v2', $uri . 'magnetix-v2.css', array( 'threeddx-style' ), filemtime( $dir . 'magnetix-v2.css' ) );
		wp_enqueue_script( 'threeddx-magnetix-v2', $uri . 'magnetix-v2.js', array(), filemtime( $dir . 'magnetix-v2.js' ), true );
	}
}

new Threeddx_Magnetix_V2();

if ( ! function_exists( 'threeddx_mx_button' ) ) :
	/**
	 * Renders a redesign button. Accepts either the shared "Button" clone
	 * (`link`/`style`/`icon`) or a bare ACF link array (`url`/`title`/`target`).
	 *
	 * @param array  $button  Button clone or link array.
	 * @param string $variant solid | ghost | light. Defaults from the button's own style.
	 */
	function threeddx_mx_button( $button, $variant = '' ) {
		if ( empty( $button ) || ! is_array( $button ) ) {
			return;
		}

		$link = isset( $button['link'] ) ? $button['link'] : $button;

		if ( empty( $link['url'] ) || empty( $link['title'] ) ) {
			return;
		}

		if ( ! $variant ) {
			$style   = isset( $button['style'] ) ? $button['style'] : 'primary';
			$variant = in_array( $style, array( 'outline', 'text' ), true ) ? 'ghost' : 'solid';
		}

		$target = ! empty( $link['target'] ) ? $link['target'] : '_self';
		?>
		<a
			href="<?php echo esc_url( $link['url'] ); ?>"
			class="mx-btn mx-btn--<?php echo esc_attr( $variant ); ?>"
			target="<?php echo esc_attr( $target ); ?>"
			<?php echo '_blank' === $target ? 'rel="noopener noreferrer"' : ''; ?>
			data-mx-magnetic
		>
			<span class="mx-btn__label"><?php echo esc_html( $link['title'] ); ?></span>
			<span class="mx-btn__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
			</span>
		</a>
		<?php
	}
endif;

if ( ! function_exists( 'threeddx_mx_eyebrow' ) ) :
	/**
	 * Small pill label above a section heading.
	 *
	 * @param string $text  Label text.
	 * @param string $tone  dark | light (the section background it sits on).
	 */
	function threeddx_mx_eyebrow( $text, $tone = 'light' ) {
		if ( ! $text ) {
			return;
		}
		?>
		<span class="mx-eyebrow mx-eyebrow--<?php echo esc_attr( $tone ); ?>" data-mx-reveal>
			<span class="mx-eyebrow__dot" aria-hidden="true"></span>
			<?php echo esc_html( wp_strip_all_tags( $text ) ); ?>
		</span>
		<?php
	}
endif;

if ( ! function_exists( 'threeddx_mx_img' ) ) :
	/**
	 * <img> from an ACF image array.
	 *
	 * @param array  $image ACF image array.
	 * @param string $class Class attribute.
	 * @param bool   $lazy  Lazy-load.
	 */
	function threeddx_mx_img( $image, $class = '', $lazy = true ) {
		if ( empty( $image['url'] ) ) {
			return;
		}

		printf(
			'<img src="%1$s" alt="%2$s" class="%3$s"%4$s%5$s%6$s>',
			esc_url( $image['url'] ),
			esc_attr( isset( $image['alt'] ) ? $image['alt'] : '' ),
			esc_attr( $class ),
			! empty( $image['width'] ) ? ' width="' . (int) $image['width'] . '"' : '',
			! empty( $image['height'] ) ? ' height="' . (int) $image['height'] . '"' : '',
			$lazy ? ' loading="lazy" decoding="async"' : ''
		);
	}
endif;

if ( ! function_exists( 'threeddx_mx_check' ) ) :
	/**
	 * Inline check-mark icon.
	 *
	 * @return string SVG markup.
	 */
	function threeddx_mx_check() {
		return '<svg class="mx-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
	}
endif;

if ( ! function_exists( 'threeddx_mx_page_rows' ) ) :
	/**
	 * Layout names of the current page's page-builder rows, keyed by row index,
	 * read from post meta so it is safe to call inside a have_rows() loop.
	 *
	 * @return array
	 */
	function threeddx_mx_page_rows() {
		$layouts = get_post_meta( get_the_ID(), 'page_builder', true );

		return is_array( $layouts ) ? $layouts : array();
	}
endif;

if ( ! function_exists( 'threeddx_mx_stats' ) ) :
	/**
	 * Headline numbers for the stats band under the hero, counted from the
	 * page's own rows, so they follow the content as editors change it.
	 *
	 * @return array[] Each { value:int, label:string }.
	 */
	function threeddx_mx_stats() {
		$sources = array(
			'workflow_steps'               => array( 'steps', __( 'Connected workflow steps', 'threeddx' ) ),
			'workflow_clinical-validation' => array( 'items', __( 'Checkpoints validated with a 3DDX dentist', 'threeddx' ) ),
			'workflow_cards'               => array( 'cards_workflow', __( 'Restoration pathways, one system', 'threeddx' ) ),
			'cards_case-studies'           => array( 'case_studies', __( 'Documented clinical cases', 'threeddx' ) ),
		);

		$stats = array();

		foreach ( threeddx_mx_page_rows() as $index => $layout ) {
			if ( ! isset( $sources[ $layout ] ) || isset( $stats[ $layout ] ) ) {
				continue;
			}

			$count = (int) get_post_meta( get_the_ID(), "page_builder_{$index}_{$sources[ $layout ][0]}", true );

			if ( $count > 0 ) {
				$stats[ $layout ] = array(
					'value' => $count,
					'label' => $sources[ $layout ][1],
				);
			}
		}

		return array_values( $stats );
	}
endif;

if ( ! function_exists( 'threeddx_mx_marquee_items' ) ) :
	/**
	 * Words for the hero's scrolling ticker: the benefit card titles of the
	 * page's "Key Benefits" row (cards_solutions-grid-section-with-icon).
	 *
	 * @return string[]
	 */
	function threeddx_mx_marquee_items() {
		$items = array();

		foreach ( threeddx_mx_page_rows() as $index => $layout ) {
			if ( 'cards_solutions-grid-section-with-icon' !== $layout ) {
				continue;
			}

			$count = (int) get_post_meta( get_the_ID(), "page_builder_{$index}_cards", true );

			for ( $i = 0; $i < $count; $i++ ) {
				$title = get_post_meta( get_the_ID(), "page_builder_{$index}_cards_{$i}_title", true );

				if ( $title ) {
					$items[] = wp_strip_all_tags( $title );
				}
			}

			break;
		}

		return $items;
	}
endif;
