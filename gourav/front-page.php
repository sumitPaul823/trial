<?php
/**
 * Front page.
 *
 * Renders the homepage sections from the ACF Flexible Content field in the
 * order set in wp-admin. Each layout is a reusable template part in
 * template-parts/sections/. Hidden sections are skipped.
 *
 * @package Gourav
 */

$gourav_sections = gourav_get_sections();
$gourav_allowed  = array( 'hero', 'featured', 'product_grid', 'promo', 'features', 'cta' );

$GLOBALS['gourav_header_tone'] = gourav_header_tone( $gourav_sections );

get_header();
?>

<main id="main" class="g-main">
	<?php
	foreach ( $gourav_sections as $gourav_index => $gourav_section ) {
		if ( empty( $gourav_section['acf_fc_layout'] ) || ! in_array( $gourav_section['acf_fc_layout'], $gourav_allowed, true ) ) {
			continue;
		}
		if ( isset( $gourav_section['show_section'] ) && ! $gourav_section['show_section'] ) {
			continue;
		}
		get_template_part(
			'template-parts/sections/' . str_replace( '_', '-', $gourav_section['acf_fc_layout'] ),
			null,
			array(
				'section' => $gourav_section,
				'index'   => $gourav_index,
			)
		);
	}
	?>
</main>

<?php
get_footer();
