<?php
/**
 * ACF field groups, registered in code (requires ACF Pro for Flexible Content
 * and Options pages).
 *
 * "Homepage – Sections" is one Flexible Content field on the static front page.
 * Each layout is one homepage section, so editors can add, reorder and hide
 * sections without touching templates. Header and footer live on the
 * "Theme Settings" options page.
 *
 * @package Gourav
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme Settings options page.
 */
function gourav_acf_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page(
		array(
			'page_title' => __( 'Theme Settings', 'gourav' ),
			'menu_title' => __( 'Theme Settings', 'gourav' ),
			'menu_slug'  => 'gourav-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-appearance',
			'position'   => 59,
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'gourav_acf_options_page' );

/* ── Field builders ─────────────────────────────────────────────────────── */

/**
 * Generic field. Keys are unique: field_g_{scope}_{name}.
 *
 * @param string $scope Scope (layout or group).
 * @param string $name  Field name.
 * @param string $type  ACF field type.
 * @param string $label Label.
 * @param array  $extra Extra settings.
 * @return array
 */
function gourav_acf_f( $scope, $name, $type, $label, $extra = array() ) {
	return array_merge(
		array(
			'key'   => 'field_g_' . $scope . '_' . $name,
			'label' => $label,
			'name'  => $name,
			'type'  => $type,
		),
		$extra
	);
}

/**
 * Image field returning an attachment ID.
 *
 * @param string $scope        Scope.
 * @param string $name         Field name.
 * @param string $label        Label.
 * @param int    $width        Column width %.
 * @param string $instructions Help text.
 * @return array
 */
function gourav_acf_img( $scope, $name, $label, $width = 25, $instructions = '' ) {
	return gourav_acf_f(
		$scope,
		$name,
		'image',
		$label,
		array(
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'instructions'  => $instructions,
			'wrapper'       => array( 'width' => (string) $width ),
		)
	);
}

/**
 * Select field.
 *
 * @param string $scope   Scope.
 * @param string $name    Field name.
 * @param string $label   Label.
 * @param array  $choices Choices.
 * @param string $default Default value.
 * @param int    $width   Column width %.
 * @return array
 */
function gourav_acf_select( $scope, $name, $label, $choices, $default, $width = 25 ) {
	return gourav_acf_f(
		$scope,
		$name,
		'select',
		$label,
		array(
			'choices'       => $choices,
			'default_value' => $default,
			'return_format' => 'value',
			'wrapper'       => array( 'width' => (string) $width ),
		)
	);
}

/**
 * Visibility, anchor and colour fields shared by every section.
 *
 * @param string $s  Layout slug.
 * @param string $bg Default background.
 * @param string $fg Default text colour.
 * @return array
 */
function gourav_acf_common( $s, $bg, $fg ) {
	return array(
		gourav_acf_f(
			$s,
			'show_section',
			'true_false',
			'Show section',
			array(
				'ui'            => 1,
				'ui_on_text'    => 'Visible',
				'ui_off_text'   => 'Hidden',
				'default_value' => 1,
				'wrapper'       => array( 'width' => '25' ),
			)
		),
		gourav_acf_f(
			$s,
			'section_id',
			'text',
			'Anchor ID',
			array(
				'instructions' => 'Optional. Menu links like #products jump to the section with this ID (e.g. products).',
				'wrapper'      => array( 'width' => '25' ),
			)
		),
		gourav_acf_f(
			$s,
			'bg_color',
			'color_picker',
			'Background colour',
			array(
				'default_value' => $bg,
				'wrapper'       => array( 'width' => '25' ),
			)
		),
		gourav_acf_f(
			$s,
			'text_color',
			'color_picker',
			'Text colour',
			array(
				'default_value' => $fg,
				'wrapper'       => array( 'width' => '25' ),
			)
		),
	);
}

/**
 * Subheading, heading and description.
 *
 * @param string $s Layout slug.
 * @return array
 */
function gourav_acf_copy( $s ) {
	return array(
		gourav_acf_f( $s, 'subheading', 'text', 'Subheading', array( 'instructions' => 'Small line above the heading.' ) ),
		gourav_acf_f( $s, 'heading', 'text', 'Heading' ),
		gourav_acf_f(
			$s,
			'description',
			'textarea',
			'Description',
			array(
				'rows'      => 3,
				'new_lines' => '',
			)
		),
	);
}

/**
 * Primary and secondary button text and URLs.
 *
 * @param string $s Layout slug.
 * @return array
 */
function gourav_acf_buttons( $s ) {
	$url_help = 'Full URL, /path or #anchor.';
	return array(
		gourav_acf_f( $s, 'primary_text', 'text', 'Primary button text', array( 'wrapper' => array( 'width' => '25' ) ) ),
		gourav_acf_f(
			$s,
			'primary_url',
			'text',
			'Primary button URL',
			array(
				'instructions' => $url_help,
				'wrapper'      => array( 'width' => '25' ),
			)
		),
		gourav_acf_f( $s, 'secondary_text', 'text', 'Secondary button text', array( 'wrapper' => array( 'width' => '25' ) ) ),
		gourav_acf_f(
			$s,
			'secondary_url',
			'text',
			'Secondary button URL',
			array(
				'instructions' => $url_help,
				'wrapper'      => array( 'width' => '25' ),
			)
		),
	);
}

/**
 * Overlay strength for sections with a background image.
 *
 * @param string $s       Layout slug.
 * @param int    $default Default percent.
 * @return array
 */
function gourav_acf_overlay( $s, $default ) {
	return gourav_acf_f(
		$s,
		'overlay',
		'range',
		'Image overlay darkness',
		array(
			'instructions'  => 'Darkens the background image so text stays readable.',
			'min'           => 0,
			'max'           => 90,
			'step'          => 5,
			'append'        => '%',
			'default_value' => $default,
			'wrapper'       => array( 'width' => '25' ),
		)
	);
}

/**
 * Position choices for image + text sections.
 *
 * @return array
 */
function gourav_acf_positions() {
	return array(
		'bottom' => 'Image below text',
		'top'    => 'Image above text',
		'left'   => 'Image left',
		'right'  => 'Image right',
	);
}

/**
 * Flexible Content layout wrapper.
 *
 * @param string $slug   Layout name.
 * @param string $label  Label.
 * @param array  $fields Sub fields.
 * @return array
 */
function gourav_acf_layout( $slug, $label, $fields ) {
	return array(
		'key'        => 'layout_g_' . $slug,
		'name'       => $slug,
		'label'      => $label,
		'display'    => 'block',
		'sub_fields' => $fields,
	);
}

/* ── Field groups ───────────────────────────────────────────────────────── */

/**
 * Register all groups.
 */
function gourav_acf_register_groups() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	/* Hero Section. */
	$hero = array_merge(
		gourav_acf_common( 'hero', '#000000', '#f5f5f7' ),
		array(
			gourav_acf_select(
				'hero',
				'layout_style',
				'Layout style',
				array(
					'centered' => 'Centered',
					'left'     => 'Left aligned',
					'split'    => 'Split with showcase image',
				),
				'centered'
			),
			gourav_acf_overlay( 'hero', 45 ),
		),
		gourav_acf_copy( 'hero' ),
		gourav_acf_buttons( 'hero' ),
		array(
			gourav_acf_img( 'hero', 'background_image', 'Background image (desktop)' ),
			gourav_acf_img( 'hero', 'background_image_mobile', 'Background image (mobile)', 25, 'Optional. Falls back to the desktop image.' ),
			gourav_acf_img( 'hero', 'image', 'Showcase image (desktop)', 25, 'Optional product image shown with the text.' ),
			gourav_acf_img( 'hero', 'image_mobile', 'Showcase image (mobile)', 25, 'Optional. Falls back to the desktop image.' ),
		)
	);

	/* Featured Section. */
	$featured = array_merge(
		gourav_acf_common( 'featured', '#f5f5f7', '#1d1d1f' ),
		array(
			gourav_acf_select(
				'featured',
				'layout_style',
				'Layout style',
				array(
					'rounded' => 'Rounded image',
					'edge'    => 'Edge-to-edge image',
				),
				'rounded'
			),
			gourav_acf_select( 'featured', 'image_position', 'Image position', gourav_acf_positions(), 'bottom' ),
		),
		gourav_acf_copy( 'featured' ),
		gourav_acf_buttons( 'featured' ),
		array(
			gourav_acf_img( 'featured', 'image', 'Image (desktop)', 50 ),
			gourav_acf_img( 'featured', 'image_mobile', 'Image (mobile)', 50, 'Optional. Falls back to the desktop image.' ),
		)
	);

	/* Product Grid. */
	$grid_items = gourav_acf_f(
		'product_grid',
		'items',
		'repeater',
		'Grid items',
		array(
			'layout'       => 'block',
			'button_label' => 'Add item',
			'sub_fields'   => array(
				gourav_acf_f( 'grid_item', 'label', 'text', 'Label', array( 'instructions' => 'Optional badge, e.g. New.', 'wrapper' => array( 'width' => '25' ) ) ),
				gourav_acf_f( 'grid_item', 'title', 'text', 'Title', array( 'wrapper' => array( 'width' => '50' ) ) ),
				gourav_acf_select( 'grid_item', 'card_theme', 'Card style', array( 'light' => 'Light', 'dark' => 'Dark' ), 'light' ),
				gourav_acf_f( 'grid_item', 'description', 'textarea', 'Description', array( 'rows' => 2, 'new_lines' => '' ) ),
				gourav_acf_f( 'grid_item', 'learn_text', 'text', 'Link 1 text', array( 'placeholder' => 'Learn more', 'wrapper' => array( 'width' => '25' ) ) ),
				gourav_acf_f( 'grid_item', 'learn_url', 'text', 'Link 1 URL', array( 'wrapper' => array( 'width' => '25' ) ) ),
				gourav_acf_f( 'grid_item', 'explore_text', 'text', 'Link 2 text', array( 'placeholder' => 'Explore', 'wrapper' => array( 'width' => '25' ) ) ),
				gourav_acf_f( 'grid_item', 'explore_url', 'text', 'Link 2 URL', array( 'wrapper' => array( 'width' => '25' ) ) ),
				gourav_acf_img( 'grid_item', 'image', 'Image (desktop)', 50 ),
				gourav_acf_img( 'grid_item', 'image_mobile', 'Image (mobile)', 50, 'Optional. Falls back to the desktop image.' ),
			),
		)
	);
	$grid     = array_merge(
		gourav_acf_common( 'product_grid', '#ffffff', '#1d1d1f' ),
		array(
			gourav_acf_select( 'product_grid', 'columns', 'Columns', array( '2' => 'Two columns', '3' => 'Three columns' ), '2', 50 ),
		),
		gourav_acf_copy( 'product_grid' ),
		array( $grid_items )
	);

	/* Promotional Banner. */
	$promo = array_merge(
		gourav_acf_common( 'promo', '#000000', '#ffffff' ),
		array(
			gourav_acf_select(
				'promo',
				'layout_style',
				'Layout style',
				array(
					'background' => 'Full-width background image',
					'split'      => 'Split layout',
				),
				'background'
			),
			gourav_acf_select( 'promo', 'image_position', 'Image position (split layout)', array( 'left' => 'Image left', 'right' => 'Image right' ), 'right' ),
			gourav_acf_overlay( 'promo', 50 ),
		),
		gourav_acf_copy( 'promo' ),
		gourav_acf_buttons( 'promo' ),
		array(
			gourav_acf_img( 'promo', 'background_image', 'Image (desktop)', 50, 'Background image, or the side image in the split layout.' ),
			gourav_acf_img( 'promo', 'background_image_mobile', 'Image (mobile)', 50, 'Optional. Falls back to the desktop image.' ),
		)
	);

	/* Feature Highlights. */
	$feature_items = gourav_acf_f(
		'features',
		'items',
		'repeater',
		'Features',
		array(
			'layout'       => 'block',
			'button_label' => 'Add feature',
			'sub_fields'   => array(
				gourav_acf_select( 'feature_item', 'icon', 'Icon', gourav_icon_choices(), 'sparkles', 25 ),
				gourav_acf_f( 'feature_item', 'title', 'text', 'Title', array( 'wrapper' => array( 'width' => '75' ) ) ),
				gourav_acf_f( 'feature_item', 'description', 'textarea', 'Description', array( 'rows' => 2, 'new_lines' => '' ) ),
			),
		)
	);
	$features      = array_merge(
		gourav_acf_common( 'features', '#f5f5f7', '#1d1d1f' ),
		array(
			gourav_acf_select( 'features', 'columns', 'Columns', array( '2' => 'Two columns', '3' => 'Three columns', '4' => 'Four columns' ), '3', 50 ),
		),
		gourav_acf_copy( 'features' ),
		array( $feature_items )
	);

	/* CTA Section. */
	$cta = array_merge(
		gourav_acf_common( 'cta', '#000000', '#f5f5f7' ),
		array( gourav_acf_overlay( 'cta', 55 ) ),
		gourav_acf_copy( 'cta' ),
		gourav_acf_buttons( 'cta' ),
		array(
			gourav_acf_img( 'cta', 'background_image', 'Background image (desktop)', 50, 'Optional.' ),
			gourav_acf_img( 'cta', 'background_image_mobile', 'Background image (mobile)', 50, 'Optional. Falls back to the desktop image.' ),
		)
	);

	acf_add_local_field_group(
		array(
			'key'                   => 'group_g_homepage',
			'title'                 => 'Homepage – Sections',
			'fields'                => array(
				array(
					'key'          => 'field_g_sections',
					'label'        => 'Homepage sections',
					'name'         => 'home_sections',
					'type'         => 'flexible_content',
					'instructions' => 'Add sections, drag to reorder, and use the "Show section" switch to hide one without deleting it.',
					'button_label' => 'Add section',
					'layouts'      => array(
						'layout_g_hero'         => gourav_acf_layout( 'hero', 'Hero Section', $hero ),
						'layout_g_featured'     => gourav_acf_layout( 'featured', 'Featured Section', $featured ),
						'layout_g_product_grid' => gourav_acf_layout( 'product_grid', 'Product Grid', $grid ),
						'layout_g_promo'        => gourav_acf_layout( 'promo', 'Promotional Banner', $promo ),
						'layout_g_features'     => gourav_acf_layout( 'features', 'Feature Highlights', $features ),
						'layout_g_cta'          => gourav_acf_layout( 'cta', 'CTA Section', $cta ),
					),
				),
			),
			'location'              => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
		)
	);

	/* Theme Settings – Header. */
	acf_add_local_field_group(
		array(
			'key'      => 'group_g_header',
			'title'    => 'Header',
			'fields'   => array(
				gourav_acf_img( 'opt', 'logo', 'Logo (for light backgrounds)', 50, 'Dark logo with a transparent background works best (PNG, WebP or SVG).' ),
				gourav_acf_img( 'opt', 'logo_light', 'Logo (for dark backgrounds)', 50, 'Optional. If empty, the logo above is automatically turned white over dark sections.' ),
				gourav_acf_f(
					'opt',
					'show_search',
					'true_false',
					'Show search icon',
					array(
						'ui'            => 1,
						'default_value' => 1,
					)
				),
				gourav_acf_f(
					'opt',
					'nav_links',
					'repeater',
					'Navigation links',
					array(
						'instructions' => 'Used when no menu is assigned to "Primary Menu" under Appearance → Menus.',
						'layout'       => 'table',
						'button_label' => 'Add link',
						'sub_fields'   => array(
							gourav_acf_f( 'nav_link', 'label', 'text', 'Label' ),
							gourav_acf_f( 'nav_link', 'url', 'text', 'URL', array( 'instructions' => 'Full URL, /path or #anchor.' ) ),
						),
					)
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'gourav-settings',
					),
				),
			),
			'menu_order' => 0,
		)
	);

	/* Theme Settings – Footer. */
	acf_add_local_field_group(
		array(
			'key'      => 'group_g_footer',
			'title'    => 'Homepage – Footer Settings',
			'fields'   => array(
				gourav_acf_f( 'opt', 'footer_text', 'textarea', 'Footer description', array( 'rows' => 2, 'new_lines' => '' ) ),
				gourav_acf_f(
					'opt',
					'footer_columns',
					'repeater',
					'Link columns',
					array(
						'layout'       => 'block',
						'button_label' => 'Add column',
						'sub_fields'   => array(
							gourav_acf_f( 'footer_col', 'title', 'text', 'Column title' ),
							gourav_acf_f(
								'footer_col',
								'links',
								'repeater',
								'Links',
								array(
									'layout'       => 'table',
									'button_label' => 'Add link',
									'sub_fields'   => array(
										gourav_acf_f( 'footer_link', 'label', 'text', 'Label' ),
										gourav_acf_f( 'footer_link', 'url', 'text', 'URL' ),
									),
								)
							),
						),
					)
				),
				gourav_acf_f(
					'opt',
					'social_links',
					'repeater',
					'Social links',
					array(
						'layout'       => 'table',
						'button_label' => 'Add social link',
						'sub_fields'   => array(
							gourav_acf_f( 'social', 'label', 'text', 'Network name', array( 'instructions' => 'e.g. Instagram' ) ),
							gourav_acf_f( 'social', 'url', 'text', 'Profile URL' ),
						),
					)
				),
				gourav_acf_f(
					'opt',
					'copyright',
					'text',
					'Copyright text',
					array( 'instructions' => 'Use {year} for the current year.' )
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'gourav-settings',
					),
				),
			),
			'menu_order' => 1,
		)
	);
}
add_action( 'acf/init', 'gourav_acf_register_groups' );
