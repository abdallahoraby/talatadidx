<?php
/**
 * ACF layouts: Promo modules (template-parts/modules/promo/*), the Promotions
 * page (Figma 10422:14972, Batch 5). Shared helpers: inc/promo.php.
 *
 * Lists are entered one item per line; "a | b" splits a line into columns
 * where a layout says so.
 *
 * @package threeddx
 */

// Small field builders, keyed by layout prefix.
$f = function ( $prefix, $name, $label, $type = 'text', $extra = array() ) {
	return array_merge(
		array(
			'key'   => 'field_promo_' . $prefix . '_' . $name,
			'label' => $label,
			'name'  => $name,
			'type'  => $type,
		),
		'textarea' === $type ? array( 'rows' => 4 ) : array(),
		'image' === $type ? array( 'return_format' => 'array', 'preview_size' => 'medium' ) : array(),
		$extra
	);
};
$head = function ( $prefix, $intro = true, $link = true ) use ( $f ) {
	return array_values(
		array_filter(
			array(
				$f( $prefix, 'eyebrow', 'Eyebrow' ),
				$f( $prefix, 'heading', 'Heading' ),
				$intro ? $f( $prefix, 'intro', 'Intro Line', 'textarea', array( 'rows' => 2 ) ) : null,
				$link ? $f( $prefix, 'link', 'Text Link (ends in →)', 'link' ) : null,
			)
		)
	);
};
$bg = function ( $prefix ) use ( $f ) {
	return $f( $prefix, 'background', 'Background', 'button_group', array( 'choices' => array( 'white' => 'White', 'tint' => 'Cyan tint (4%)' ), 'default_value' => 'white' ) );
};
$layout = function ( $name, $label, $fields ) {
	$prefix = str_replace( '-', '_', $name );
	return array(
		'key'        => 'layout_promo_' . $name,
		'name'       => 'promo_' . $name,
		'label'      => 'Promo: ' . $label,
		'category'   => 'Promo',
		'display'    => 'block',
		'sub_fields' => array_merge( $fields, threeddx_promo_common_fields( 'promo_' . $prefix ) ),
	);
};

return array(
	$layout(
		'raffle',
		'Raffle (photo + entries table)',
		array(
			$f( 'raffle', 'image', 'Photo', 'image' ),
			$f( 'raffle', 'tag', 'Tag' ),
			$f( 'raffle', 'dates', 'Dates' ),
			$f( 'raffle', 'title', 'Title' ),
			$f( 'raffle', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
			$f( 'raffle', 'table', 'Entries Table', 'textarea', array( 'instructions' => 'One row per line, "Purchase | Entries". The first line is the header.' ) ),
			$f( 'raffle', 'button', 'Button', 'link' ),
		)
	),
	$layout(
		'filters',
		'Offer Filters (pill row)',
		array(
			$f( 'filters', 'all_label', 'First Pill Label', 'text', array( 'default_value' => 'All offers' ) ),
			$f( 'filters', 'groups', 'Pills', 'checkbox', array( 'choices' => threeddx_promo_groups(), 'layout' => 'horizontal', 'instructions' => 'Each pill shows the sections ticked for its group.' ) ),
		)
	),
	$layout(
		'offers',
		'Offers (cards, wide card or feature)',
		array_merge(
			$head( 'offers' ),
			array(
				$bg( 'offers' ),
				$f( 'offers', 'variant', 'Layout', 'button_group', array( 'choices' => array( 'cards' => 'Cards', 'wide' => 'Wide card (price right)', 'feature' => 'Feature + photo + quote', 'split' => 'Split: copy + photo', 'bento' => 'Bento (feature + highlight + 6 value cards)' ), 'default_value' => 'cards' ) ),
				$f( 'offers', 'card_style', 'Card Look', 'button_group', array( 'choices' => array( 'offer' => 'Offer (24px title, button)', 'package' => 'Package (price at foot)', 'value' => 'Value (cyan value at foot)' ), 'default_value' => 'offer' ) ),
				$f( 'offers', 'columns', 'Columns', 'number', array( 'default_value' => 2, 'min' => 1, 'max' => 4 ) ),
				$f( 'offers', 'row_heights', 'Card Heights at 1440 (px, per row)', 'text', array( 'instructions' => 'Comma list, one per card row (e.g. "258, 248"). Empty: as tall as the content.' ) ),
				array(
					'key'          => 'field_promo_offers_cards',
					'label'        => 'Cards',
					'name'         => 'cards',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array(
						$f( 'offers_card', 'tag', 'Tag' ),
						$f( 'offers_card', 'tag_tone', 'Tag Colour', 'button_group', array( 'choices' => array( 'cyan' => 'Cyan', 'orange' => 'Orange' ), 'default_value' => 'cyan' ) ),
						$f( 'offers_card', 'title', 'Title' ),
						$f( 'offers_card', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
						$f( 'offers_card', 'price', 'Price / Value' ),
						$f( 'offers_card', 'price_note', 'Price Note' ),
						$f( 'offers_card', 'button', 'Button', 'link' ),
						$f( 'offers_card', 'link', 'Text Link', 'link' ),
						$f( 'offers_card', 'link_2', 'Second Text Link (feature)', 'link' ),
						$f( 'offers_card', 'image', 'Photo (feature)', 'image' ),
					),
				),
				$f( 'offers', 'quote', 'Quote (feature)', 'textarea', array( 'rows' => 3 ) ),
				$f( 'offers', 'quote_credit', 'Quote Credit (feature)' ),
				$f( 'offers', 'after_button', 'Button Under the Cards', 'link' ),
				// Split (Pterygoid 10423:15108, Digital Zirconia 10423:15188, Single-unit 10423:15228): the first card's tag, title, text, price, price note (the pill), button, link (outlined button) and photo.
				$f( 'offers', 'bento_order', 'Bento: Order of the Small Cards', 'text', array( 'instructions' => 'Card numbers from 1, comma separated, after the first two (e.g. 3,7,4,5,6,8). Icons follow this order: radiology, group, wallet, graduate, CE, review.' ) ),
				$f( 'offers', 'split_side', 'Split: Photo Side', 'button_group', array( 'choices' => array( 'right' => 'Right', 'left' => 'Left' ), 'default_value' => 'right' ) ),
				$f( 'offers', 'split_checks', 'Split: Check List (one per line)', 'textarea' ),
				$f( 'offers', 'split_steps', 'Split: Numbered Steps (one per line)', 'textarea' ),
				$f( 'offers', 'split_options', 'Split: Option Cards', 'textarea', array( 'instructions' => '"title | line" per line; the icons are layers, then cube.' ) ),
				$f( 'offers', 'split_meta', 'Split: Small Checks Row (one per line)', 'textarea', array( 'rows' => 2 ) ),
				$f( 'offers', 'split_badge', 'Split: Photo Badge' ),
				$f( 'offers', 'split_badge_icon', 'Split: Badge Icon', 'button_group', array( 'choices' => array( 'target' => 'Target', 'shield' => 'Shield' ), 'default_value' => 'target' ) ),
				$f( 'offers', 'split_badge_pos', 'Split: Badge Corner', 'button_group', array( 'choices' => array( 'tl' => 'Top left', 'tr' => 'Top right' ), 'default_value' => 'tr' ) ),
				$f( 'offers', 'split_price_card', 'Split: Price Card on the Photo (instead of the price line)', 'true_false', array( 'ui' => 1 ) ),
			)
		)
	),
	$layout(
		'dark-options',
		'Dark Options (chairside)',
		array_merge(
			$head( 'dark_options', true, false ),
			array(
				array(
					'key'          => 'field_promo_dark_options_options',
					'label'        => 'Option Cards',
					'name'         => 'options',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array(
						$f( 'dark_option', 'style', 'Look', 'button_group', array( 'choices' => array( 'glass' => 'Glass', 'orange' => 'Orange' ), 'default_value' => 'glass' ) ),
						$f( 'dark_option', 'tag', 'Tag' ),
						$f( 'dark_option', 'title', 'Title' ),
						$f( 'dark_option', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
						$f( 'dark_option', 'rows', 'Prices', 'textarea', array( 'instructions' => 'Glass: "price | label" per line. Orange: "text | price" per line.' ) ),
					),
				),
				$f( 'dark_options', 'button', 'White Button', 'link' ),
				$f( 'dark_options', 'link', 'Text Link', 'link' ),
			)
		)
	),
	$layout(
		'product',
		'Product (photo + chips + prices)',
		array(
			$f( 'product', 'image', 'Photo', 'image' ),
			$f( 'product', 'eyebrow', 'Eyebrow' ),
			$f( 'product', 'heading', 'Heading' ),
			$f( 'product', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
			$f( 'product', 'chips', 'Feature Chips (one per line)', 'textarea' ),
			$f( 'product', 'prices', 'Prices', 'textarea', array( 'instructions' => '"label | price | note" per line.' ) ),
			$f( 'product', 'button', 'Button', 'link' ),
			$f( 'product', 'link', 'Text Link', 'link' ),
		)
	),
	$layout(
		'real-case',
		'Real Case (before/after + story)',
		array_merge(
			$head( 'real_case', true, false ),
			array(
				$f( 'real_case', 'before_image', 'Before Photo', 'image' ),
				$f( 'real_case', 'before_label', 'Before Caption', 'text', array( 'default_value' => 'Before' ) ),
				$f( 'real_case', 'after_image', 'After Photo', 'image' ),
				$f( 'real_case', 'after_label', 'After Caption', 'text', array( 'default_value' => 'After' ) ),
				$f( 'real_case', 'story_label', 'Story Label' ),
				$f( 'real_case', 'message', 'Message Bubble', 'textarea', array( 'rows' => 2 ) ),
				$f( 'real_case', 'message_note', 'Line Under the Message' ),
				$f( 'real_case', 'quote', 'Quote', 'textarea', array( 'rows' => 2 ) ),
				$f( 'real_case', 'name', 'Name' ),
			)
		)
	),
	$layout(
		'equipment',
		'Equipment (lease panel + product cards)',
		array(
			$f( 'equipment', 'eyebrow', 'Eyebrow' ),
			$f( 'equipment', 'heading', 'Heading' ),
			$f( 'equipment', 'lease_eyebrow', 'Lease: Eyebrow' ),
			$f( 'equipment', 'lease_heading', 'Lease: Heading' ),
			$f( 'equipment', 'lease_subheading', 'Lease: 20px Line' ),
			$f( 'equipment', 'lease_text', 'Lease: Text', 'textarea', array( 'rows' => 2 ) ),
			$f( 'equipment', 'lease_stats', 'Lease: Stat Tiles', 'textarea', array( 'instructions' => '"value | label" per line; the last tile is orange.' ) ),
			$f( 'equipment', 'lease_steps_label', 'Lease: Steps Label', 'text', array( 'default_value' => 'How it works' ) ),
			$f( 'equipment', 'lease_steps', 'Lease: Steps', 'textarea', array( 'instructions' => '"title | text" per line.' ) ),
			$f( 'equipment', 'lease_table_label', 'Lease: Table Label' ),
			$f( 'equipment', 'lease_table', 'Lease: Table', 'textarea', array( 'instructions' => '"label | value" per line; the last row is bold.' ) ),
			$f( 'equipment', 'lease_table_note', 'Lease: Note Under the Table', 'textarea', array( 'rows' => 2 ) ),
			$f( 'equipment', 'lease_specs_label', 'Lease: Specs Label' ),
			$f( 'equipment', 'lease_specs', 'Lease: Spec Chips (one per line)', 'textarea' ),
			$f( 'equipment', 'lease_footnote', 'Lease: Footnote' ),
			$f( 'equipment', 'lease_button', 'Lease: White Button', 'link' ),
			array(
				'key'          => 'field_promo_equipment_products',
				'label'        => 'Product Cards',
				'name'         => 'products',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Product',
				'sub_fields'   => array(
					$f( 'equipment_product', 'image', 'Photo', 'image' ),
					$f( 'equipment_product', 'image_height', 'Photo Height at 1440 (px)', 'number', array( 'default_value' => 380 ) ),
					$f( 'equipment_product', 'tag', 'Tag' ),
					$f( 'equipment_product', 'title', 'Title' ),
					$f( 'equipment_product', 'text', 'Text', 'textarea', array( 'rows' => 3 ) ),
					$f( 'equipment_product', 'models', 'Model Tiles', 'textarea', array( 'instructions' => '"model | price" per line.' ) ),
					$f( 'equipment_product', 'extras', 'Extra Tiles', 'textarea', array( 'instructions' => '"value | label" per line; the first is orange, the second navy.' ) ),
					$f( 'equipment_product', 'included_label', 'Included Label', 'text', array( 'default_value' => 'Included:' ) ),
					$f( 'equipment_product', 'included', 'Included Chips (one per line)', 'textarea' ),
					$f( 'equipment_product', 'addon_label', 'Add-on Label', 'text', array( 'default_value' => 'Optional add-on:' ) ),
					$f( 'equipment_product', 'addon', 'Add-on Chip' ),
					$f( 'equipment_product', 'addon_text', 'Add-on Line' ),
					$f( 'equipment_product', 'price', 'Price Beside the Button' ),
					$f( 'equipment_product', 'button', 'Button', 'link' ),
					$f( 'equipment_product', 'link', 'Text Link', 'link' ),
				),
			),
		)
	),
	$layout(
		'prepaid',
		'Prepaid Packages',
		array(
			$f( 'prepaid', 'eyebrow', 'Eyebrow' ),
			$f( 'prepaid', 'heading', 'Heading' ),
			$bg( 'prepaid' ),
			array(
				'key'          => 'field_promo_prepaid_cards',
				'label'        => 'Packages',
				'name'         => 'cards',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Package',
				'sub_fields'   => array(
					$f( 'prepaid_card', 'icon', 'Icon', 'select', array( 'choices' => array( 'promo-plan' => 'Plan', 'promo-report' => 'Report' ) ) ),
					$f( 'prepaid_card', 'tag', 'Tag' ),
					$f( 'prepaid_card', 'title', 'Title' ),
					$f( 'prepaid_card', 'badge', 'Badge' ),
					$f( 'prepaid_card', 'text', 'Text', 'textarea', array( 'rows' => 3 ) ),
					$f( 'prepaid_card', 'stats', 'Value Strip', 'textarea', array( 'instructions' => '"value | label" per line; the last is the total.' ) ),
					$f( 'prepaid_card', 'note', 'Check Note' ),
					$f( 'prepaid_card', 'button', 'Button', 'link' ),
					$f( 'prepaid_card', 'link', 'Text Link', 'link' ),
				),
			),
		)
	),
	$layout(
		'price-lists',
		'Price Lists (lab pricing)',
		array_merge(
			$head( 'price_lists' ),
			array(
				$bg( 'price_lists' ),
				array(
					'key'          => 'field_promo_price_lists_cards',
					'label'        => 'Cards',
					'name'         => 'cards',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => 'Add Card',
					'sub_fields'   => array(
						$f( 'price_list', 'style', 'Look', 'button_group', array( 'choices' => array( 'white' => 'White', 'navy' => 'Navy' ), 'default_value' => 'white' ) ),
						$f( 'price_list', 'image', 'Photo (optional)', 'image' ),
						$f( 'price_list', 'tag', 'Tag' ),
						$f( 'price_list', 'title', 'Title' ),
						$f( 'price_list', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
						$f( 'price_list', 'rows', 'Price Rows', 'textarea', array( 'rows' => 6, 'instructions' => '"label | price" per line.' ) ),
						$f( 'price_list', 'highlight', 'Bold Highlight Line' ),
						$f( 'price_list', 'link', 'Text Link', 'link' ),
					),
				),
				$f( 'price_lists', 'button', 'Button Under the Cards', 'link' ),
			)
		)
	),
	$layout(
		'newsletter',
		'Newsletter Banner',
		array(
			$f( 'newsletter', 'heading', 'Heading' ),
			$f( 'newsletter', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
			$f( 'newsletter', 'button_label', 'Button Label', 'text', array( 'default_value' => 'Subscribe' ) ),
			$f( 'newsletter', 'form_action', 'Form Action URL', 'url', array( 'instructions' => 'Where the email is posted (e.g. your mailing-list signup URL).' ) ),
		)
	),
	$layout(
		'faq',
		'FAQ (photo + questions)',
		array(
			$f( 'faq', 'image', 'Background Photo (660x1287, faded)', 'image' ),
			$f(
				'faq',
				'image_place',
				'Photo Placement',
				'button_group',
				array(
					'choices'       => array(
						''           => 'Auto',
						'background' => 'Background from the top (iSmile)',
						'bottom'     => 'Bottom left (Promotions)',
					),
					'default_value' => '',
					'instructions'  => 'Auto: a wide photo is a background from the top, behind the heading, so a long list of questions leaves no gap under it; a tall photo sits at the bottom left.',
				)
			),
			$f( 'faq', 'head_width', 'Header Column Width at 1440 (px)', 'number', array( 'instructions' => 'Empty: 440 with a 369px heading (Promotions). iSmile uses 471.' ) ),
			$f( 'faq', 'eyebrow', 'Eyebrow' ),
			$f( 'faq', 'heading', 'Heading' ),
			$f( 'faq', 'link', 'View All Link (outlined button under the heading)', 'link' ),
			array(
				'key'          => 'field_promo_faq_questions',
				'label'        => 'Questions',
				'name'         => 'questions',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Add Question',
				'sub_fields'   => array(
					$f( 'faq_q', 'question', 'Question' ),
					$f( 'faq_q', 'answer', 'Answer', 'textarea' ),
				),
			),
		)
	),
	$layout(
		'claim',
		'Claim an Offer (contacts + form)',
		array(
			$f( 'claim', 'eyebrow', 'Eyebrow' ),
			$f( 'claim', 'heading', 'Heading' ),
			$f( 'claim', 'text', 'Text', 'textarea', array( 'rows' => 2 ) ),
			$f( 'claim', 'contacts', 'Contact Tiles', 'textarea', array( 'instructions' => '"icon | label | value | link" per line; icon: phone, mail or web.' ) ),
			$f( 'claim', 'offers', 'Offer Choices (one per line)', 'textarea', array( 'rows' => 6 ) ),
			$f( 'claim', 'consent', 'Consent Line', 'textarea', array( 'rows' => 2 ) ),
			$f( 'claim', 'button_label', 'Button Label', 'text', array( 'default_value' => 'Send request' ) ),
			$f( 'claim', 'note', 'Note Under the Form', 'textarea', array( 'rows' => 2 ) ),
		)
	),
);
