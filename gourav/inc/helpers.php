<?php
/**
 * Theme helpers: options, images, buttons, icons and section data.
 *
 * Everything returned as HTML here is built from escaped parts.
 *
 * @package Gourav
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a Theme Settings (ACF options) value.
 *
 * @param string $name    Field name.
 * @param mixed  $default Fallback when empty.
 * @return mixed
 */
function gourav_option( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	if ( null === $value || false === $value || '' === $value || array() === $value ) {
		return $default;
	}
	return $value;
}

/**
 * Make editor-entered links work everywhere: "#anchor" and "/path" are
 * resolved against the home URL when not on the front page.
 *
 * @param string $url Raw URL.
 * @return string
 */
function gourav_href( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '#';
	}
	if ( '#' === $url[0] ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	if ( '/' === $url[0] && ( ! isset( $url[1] ) || '/' !== $url[1] ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Sanitised hex colour with a fallback.
 *
 * @param string $value   Colour from ACF.
 * @param string $default Fallback hex.
 * @return string
 */
function gourav_color( $value, $default ) {
	$color = sanitize_hex_color( (string) $value );
	return $color ? $color : $default;
}

/**
 * Whether a hex colour is dark.
 *
 * @param string $hex Hex colour.
 * @return bool
 */
function gourav_is_dark( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return false;
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	return ( 0.299 * $r + 0.587 * $g + 0.114 * $b ) < 140;
}

/**
 * Shared per-section values: CSS variables, tone class and anchor id.
 *
 * @param array  $s          Section data.
 * @param string $bg_default Default background.
 * @param string $fg_default Default text colour.
 * @return array
 */
function gourav_section_vars( $s, $bg_default, $fg_default ) {
	$bg = gourav_color( isset( $s['bg_color'] ) ? $s['bg_color'] : '', $bg_default );
	$fg = gourav_color( isset( $s['text_color'] ) ? $s['text_color'] : '', $fg_default );
	return array(
		'style' => sprintf( '--bg:%s;--fg:%s;', $bg, $fg ),
		'tone'  => gourav_is_dark( $bg ) ? 'is-dark' : 'is-light',
		'id'    => ! empty( $s['section_id'] ) ? sanitize_title( $s['section_id'] ) : '',
	);
}

/**
 * Attachment ID from an ACF image value (ID or array), or 0 if invalid.
 *
 * @param mixed $image ACF image value.
 * @return int
 */
function gourav_image_id( $image ) {
	if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
		$image = $image['ID'];
	}
	$id = (int) $image;
	return ( $id > 0 && 'attachment' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Whether either image resolves to a real attachment.
 *
 * @param mixed $desktop Desktop image.
 * @param mixed $mobile  Mobile image.
 * @return bool
 */
function gourav_has_image( $desktop, $mobile = 0 ) {
	return (bool) ( gourav_image_id( $desktop ) || gourav_image_id( $mobile ) );
}

/**
 * Responsive image: desktop image with an optional mobile swap, lazy-loaded.
 *
 * @param mixed $desktop Desktop image.
 * @param mixed $mobile  Mobile image.
 * @param array $args    Options: size, mobile_size, class, alt, lazy, sizes.
 * @return string HTML.
 */
function gourav_picture( $desktop, $mobile = 0, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'size'        => 'full',
			'mobile_size' => 'large',
			'class'       => 'g-cover',
			'alt'         => null,
			'lazy'        => true,
			'sizes'       => '',
		)
	);

	$d = gourav_image_id( $desktop );
	$m = gourav_image_id( $mobile );
	if ( ! $d && ! $m ) {
		return '';
	}
	if ( ! $d ) {
		$d = $m;
		$m = 0;
	}

	$attr = array(
		'class'    => $args['class'],
		'decoding' => 'async',
		'loading'  => $args['lazy'] ? 'lazy' : 'eager',
	);
	if ( ! $args['lazy'] ) {
		$attr['fetchpriority'] = 'high';
	}
	if ( null !== $args['alt'] ) {
		$attr['alt'] = $args['alt'];
	}
	if ( $args['sizes'] ) {
		$attr['sizes'] = $args['sizes'];
	}

	$img = wp_get_attachment_image( $d, $args['size'], false, $attr );

	if ( $m && $m !== $d ) {
		$src = wp_get_attachment_image_url( $m, $args['mobile_size'] );
		if ( $src ) {
			return '<picture><source media="(max-width: 767px)" srcset="' . esc_url( $src ) . '">' . $img . '</picture>';
		}
	}
	return $img;
}

/**
 * Eyebrow, heading and description block.
 *
 * @param array  $s             Section data.
 * @param string $tag           Heading tag.
 * @param string $heading_class Heading class.
 * @return string HTML.
 */
function gourav_text_block( $s, $tag = 'h2', $heading_class = 'g-heading' ) {
	$tag = in_array( $tag, array( 'h1', 'h2', 'h3' ), true ) ? $tag : 'h2';
	$out = '';
	if ( ! empty( $s['subheading'] ) ) {
		$out .= '<p class="g-eyebrow">' . esc_html( $s['subheading'] ) . '</p>';
	}
	if ( ! empty( $s['heading'] ) ) {
		$out .= sprintf( '<%1$s class="%2$s">%3$s</%1$s>', $tag, esc_attr( $heading_class ), esc_html( $s['heading'] ) );
	}
	if ( ! empty( $s['description'] ) ) {
		$out .= '<p class="g-lead">' . nl2br( esc_html( $s['description'] ) ) . '</p>';
	}
	return $out;
}

/**
 * Primary and secondary pill buttons.
 *
 * @param array $s Section data.
 * @return string HTML.
 */
function gourav_buttons( $s ) {
	$out = '';
	if ( ! empty( $s['primary_text'] ) ) {
		$out .= sprintf(
			'<a class="g-btn g-btn--primary" href="%s">%s</a>',
			esc_url( gourav_href( isset( $s['primary_url'] ) ? $s['primary_url'] : '' ) ),
			esc_html( $s['primary_text'] )
		);
	}
	if ( ! empty( $s['secondary_text'] ) ) {
		$out .= sprintf(
			'<a class="g-btn g-btn--secondary" href="%s">%s</a>',
			esc_url( gourav_href( isset( $s['secondary_url'] ) ? $s['secondary_url'] : '' ) ),
			esc_html( $s['secondary_text'] )
		);
	}
	return $out ? '<div class="g-btns">' . $out . '</div>' : '';
}

/**
 * Icon choices for the Feature Highlights section.
 *
 * @return array slug => label
 */
function gourav_icon_choices() {
	return array(
		'bolt'     => 'Bolt',
		'shield'   => 'Shield',
		'layers'   => 'Layers',
		'sparkles' => 'Sparkles',
		'cpu'      => 'Chip',
		'globe'    => 'Globe',
		'heart'    => 'Heart',
		'clock'    => 'Clock',
		'lock'     => 'Lock',
		'chart'    => 'Chart',
	);
}

/**
 * Minimal line icon as inline SVG.
 *
 * @param string $name Icon slug.
 * @return string HTML.
 */
function gourav_icon( $name ) {
	$paths = array(
		'bolt'     => '<path d="M13 2 4 14h7l-1 8 9-12h-7l1-8z"/>',
		'shield'   => '<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6l-8-3z"/><path d="m9 12 2 2 4-4"/>',
		'layers'   => '<path d="m12 3 9 5-9 5-9-5 9-5z"/><path d="m3 13 9 5 9-5"/>',
		'sparkles' => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5 18 18M18 6l-2.5 2.5M8.5 15.5 6 18"/>',
		'cpu'      => '<rect x="7" y="7" width="10" height="10" rx="2"/><path d="M9 3v2M15 3v2M9 19v2M15 19v2M3 9h2M3 15h2M19 9h2M19 15h2"/>',
		'globe'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/>',
		'heart'    => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>',
		'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'lock'     => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
		'chart'    => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		$name = 'sparkles';
	}
	return '<svg class="g-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Homepage sections. Uses the editable ACF content on the static front page
 * and falls back to the starter content until one exists.
 *
 * @return array
 */
function gourav_get_sections() {
	$front = (int) get_option( 'page_on_front' );
	if ( $front && function_exists( 'get_field' ) && metadata_exists( 'post', $front, 'home_sections' ) ) {
		$rows = get_field( 'home_sections', $front );
		return is_array( $rows ) ? $rows : array();
	}
	return gourav_demo_sections();
}

/**
 * Header tone for the first visible section: "light" text over dark sections.
 *
 * @param array $sections Section rows.
 * @return string light|dark
 */
function gourav_header_tone( $sections ) {
	foreach ( $sections as $section ) {
		if ( empty( $section['acf_fc_layout'] ) || ( isset( $section['show_section'] ) && ! $section['show_section'] ) ) {
			continue;
		}
		$bg = gourav_color( isset( $section['bg_color'] ) ? $section['bg_color'] : '', '#ffffff' );
		return gourav_is_dark( $bg ) ? 'light' : 'dark';
	}
	return 'dark';
}

/**
 * Primary navigation: the assigned WordPress menu, else the editable fallback
 * links from Theme Settings, else top-level pages.
 */
function gourav_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'g-menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}

	$links = gourav_option( 'nav_links', array() );
	echo '<ul class="g-menu">';
	if ( is_array( $links ) && $links ) {
		foreach ( $links as $link ) {
			if ( empty( $link['label'] ) ) {
				continue;
			}
			printf(
				'<li><a href="%s">%s</a></li>',
				esc_url( gourav_href( isset( $link['url'] ) ? $link['url'] : '' ) ),
				esc_html( $link['label'] )
			);
		}
	} else {
		wp_list_pages(
			array(
				'title_li' => '',
				'depth'    => 1,
				'number'   => 6,
			)
		);
	}
	echo '</ul>';
}
