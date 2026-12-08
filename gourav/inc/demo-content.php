<?php
/**
 * Starter content.
 *
 * This is only data. It is saved into the ACF fields the first time the theme
 * runs (homepage on the static front page, header/footer on Theme Settings),
 * after which everything is edited in wp-admin. Image values are Media Library
 * attachment IDs, replaceable through the ACF image fields.
 *
 * @package Gourav
 */

defined( 'ABSPATH' ) || exit;

/**
 * Starter homepage sections (ACF flexible content rows).
 *
 * @return array
 */
function gourav_demo_sections() {
	return array(
		array(
			'acf_fc_layout'    => 'hero',
			'show_section'     => 1,
			'bg_color'         => '#000000',
			'text_color'       => '#f5f5f7',
			'layout_style'     => 'centered',
			'overlay'          => 45,
			'subheading'       => 'Introducing Gourav',
			'heading'          => 'Intelligence, refined.',
			'description'      => 'A calmer, smarter way to work. Powerful AI that stays out of your way and simply gets things done.',
			'primary_text'     => 'Get started',
			'primary_url'      => '#products',
			'secondary_text'   => 'See how it works',
			'secondary_url'    => '#experience',
			'background_image' => 7,
		),
		array(
			'acf_fc_layout'  => 'featured',
			'show_section'   => 1,
			'section_id'     => 'experience',
			'bg_color'       => '#f5f5f7',
			'text_color'     => '#1d1d1f',
			'layout_style'   => 'rounded',
			'image_position' => 'bottom',
			'subheading'     => 'Gourav Assistant',
			'heading'        => 'Designed to disappear.',
			'description'    => 'Every detail is tuned so the technology fades into the background and your work takes center stage. Fast, quiet and remarkably capable.',
			'primary_text'   => 'Learn more',
			'primary_url'    => '#products',
			'secondary_text' => 'See the features',
			'secondary_url'  => '#features',
			'image'          => 8,
		),
		array(
			'acf_fc_layout'  => 'featured',
			'show_section'   => 1,
			'bg_color'       => '#000000',
			'text_color'     => '#f5f5f7',
			'layout_style'   => 'rounded',
			'image_position' => 'left',
			'subheading'     => 'Gourav Shield',
			'heading'        => 'Private by design.',
			'description'    => 'Your data stays yours. On-device processing and end-to-end encryption keep everything protected, without slowing you down.',
			'primary_text'   => 'Explore privacy',
			'primary_url'    => '#features',
			'image'          => 9,
		),
		array(
			'acf_fc_layout' => 'product_grid',
			'show_section'  => 1,
			'section_id'    => 'products',
			'bg_color'      => '#ffffff',
			'text_color'    => '#1d1d1f',
			'columns'       => '2',
			'subheading'    => 'The lineup',
			'heading'       => 'Explore the family.',
			'description'   => 'Four ways to bring intelligence into the way you work and live.',
			'items'         => array(
				array(
					'label'       => 'New',
					'title'       => 'Gourav Studio',
					'description' => 'A creative workspace that thinks along with you.',
					'card_theme'  => 'dark',
					'image'       => 10,
					'learn_url'   => '#',
					'explore_url' => '#',
				),
				array(
					'label'       => 'Popular',
					'title'       => 'Gourav Pulse',
					'description' => 'Real-time insight into everything that matters.',
					'card_theme'  => 'light',
					'image'       => 11,
					'learn_url'   => '#',
					'explore_url' => '#',
				),
				array(
					'label'       => '',
					'title'       => 'Gourav Sync',
					'description' => 'Every device, perfectly in step.',
					'card_theme'  => 'light',
					'image'       => 12,
					'learn_url'   => '#',
					'explore_url' => '#',
				),
				array(
					'label'       => '',
					'title'       => 'Gourav Cloud',
					'description' => 'Secure, effortless storage that scales with you.',
					'card_theme'  => 'dark',
					'image'       => 13,
					'learn_url'   => '#',
					'explore_url' => '#',
				),
			),
		),
		array(
			'acf_fc_layout'    => 'promo',
			'show_section'     => 1,
			'bg_color'         => '#000000',
			'text_color'       => '#ffffff',
			'layout_style'     => 'background',
			'image_position'   => 'right',
			'overlay'          => 50,
			'subheading'       => 'Gourav for teams',
			'heading'          => 'Work that feels effortless.',
			'description'      => 'Bring your team together with shared spaces, smart automation and a calm interface everyone loves.',
			'primary_text'     => 'Start free trial',
			'primary_url'      => '#contact',
			'secondary_text'   => 'Talk to sales',
			'secondary_url'    => '#contact',
			'background_image' => 14,
		),
		array(
			'acf_fc_layout' => 'features',
			'show_section'  => 1,
			'section_id'    => 'features',
			'bg_color'      => '#f5f5f7',
			'text_color'    => '#1d1d1f',
			'columns'       => '3',
			'subheading'    => 'Why Gourav',
			'heading'       => 'Everything you need. Nothing you don\'t.',
			'description'   => 'Thoughtfully engineered details that add up to something exceptional.',
			'items'         => array(
				array(
					'icon'        => 'bolt',
					'title'       => 'Lightning fast',
					'description' => 'Responses in an instant, even on the busiest days.',
				),
				array(
					'icon'        => 'shield',
					'title'       => 'Secure by default',
					'description' => 'Industry-leading encryption protects every interaction.',
				),
				array(
					'icon'        => 'layers',
					'title'       => 'Beautifully simple',
					'description' => 'A clean interface that makes powerful tools feel obvious.',
				),
				array(
					'icon'        => 'sparkles',
					'title'       => 'Always improving',
					'description' => 'Regular updates bring new capabilities automatically.',
				),
				array(
					'icon'        => 'globe',
					'title'       => 'Works everywhere',
					'description' => 'Seamless across devices, platforms and time zones.',
				),
				array(
					'icon'        => 'heart',
					'title'       => 'Loved by teams',
					'description' => 'Designed with the people who use it every day.',
				),
			),
		),
		array(
			'acf_fc_layout'    => 'cta',
			'show_section'     => 1,
			'section_id'       => 'contact',
			'bg_color'         => '#000000',
			'text_color'       => '#f5f5f7',
			'overlay'          => 55,
			'heading'          => 'Ready when you are.',
			'description'      => 'Join thousands of people who have made the switch to a smarter, simpler way of working.',
			'primary_text'     => 'Get started',
			'primary_url'      => '#',
			'secondary_text'   => 'Contact us',
			'secondary_url'    => '#',
			'background_image' => 15,
		),
	);
}

/**
 * Starter Theme Settings (header links and footer).
 *
 * @return array field name => value
 */
function gourav_demo_options() {
	return array(
		'nav_links'      => array(
			array(
				'label' => 'Home',
				'url'   => '#',
			),
			array(
				'label' => 'Experience',
				'url'   => '#experience',
			),
			array(
				'label' => 'Products',
				'url'   => '#products',
			),
			array(
				'label' => 'Features',
				'url'   => '#features',
			),
			array(
				'label' => 'Contact',
				'url'   => '#contact',
			),
		),
		'footer_text'    => 'Intelligence, refined.',
		'footer_columns' => array(
			array(
				'title' => 'Explore',
				'links' => array(
					array(
						'label' => 'Experience',
						'url'   => '#experience',
					),
					array(
						'label' => 'Products',
						'url'   => '#products',
					),
					array(
						'label' => 'Features',
						'url'   => '#features',
					),
				),
			),
			array(
				'title' => 'Company',
				'links' => array(
					array(
						'label' => 'About',
						'url'   => '#',
					),
					array(
						'label' => 'Careers',
						'url'   => '#',
					),
					array(
						'label' => 'Contact',
						'url'   => '#contact',
					),
				),
			),
			array(
				'title' => 'Support',
				'links' => array(
					array(
						'label' => 'Help centre',
						'url'   => '#',
					),
					array(
						'label' => 'Privacy',
						'url'   => '#',
					),
					array(
						'label' => 'Terms',
						'url'   => '#',
					),
				),
			),
		),
		'social_links'   => array(
			array(
				'label' => 'Instagram',
				'url'   => '#',
			),
			array(
				'label' => 'X',
				'url'   => '#',
			),
			array(
				'label' => 'LinkedIn',
				'url'   => '#',
			),
			array(
				'label' => 'YouTube',
				'url'   => '#',
			),
		),
		'copyright'      => 'Copyright © {year} Gourav. All rights reserved.',
	);
}

/**
 * Save the starter Theme Settings once.
 */
function gourav_seed_options() {
	if ( get_option( 'gourav_seeded_options' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	foreach ( gourav_demo_options() as $name => $value ) {
		if ( ! gourav_option( $name ) ) {
			update_field( 'field_g_opt_' . $name, $value, 'option' );
		}
	}
	update_option( 'gourav_seeded_options', 1 );
}
add_action( 'init', 'gourav_seed_options', 30 );

/**
 * Save the starter homepage into the static front page once.
 */
function gourav_seed_home() {
	if ( get_option( 'gourav_seeded_home' ) || ! function_exists( 'update_field' ) ) {
		return;
	}
	$front = (int) get_option( 'page_on_front' );
	if ( ! $front ) {
		return;
	}
	if ( ! metadata_exists( 'post', $front, 'home_sections' ) ) {
		update_field( 'field_g_sections', gourav_demo_sections(), $front );
	}
	update_option( 'gourav_seeded_home', 1 );
}
add_action( 'init', 'gourav_seed_home', 31 );
