<?php
/**
 * Section: CTA Section.
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#000000', '#f5f5f7' );
$over  = ( isset( $s['overlay'] ) && '' !== $s['overlay'] ) ? max( 0, min( 90, (int) $s['overlay'] ) ) : 55;
$bg    = isset( $s['background_image'] ) ? $s['background_image'] : 0;
$bg_m  = isset( $s['background_image_mobile'] ) ? $s['background_image_mobile'] : 0;
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section g-cta <?php echo esc_attr( $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] . '--overlay:' . ( $over / 100 ) . ';' ); ?>">
	<?php if ( gourav_has_image( $bg, $bg_m ) ) : ?>
		<div class="g-cta__bg">
			<?php echo gourav_picture( $bg, $bg_m, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>

	<div class="g-wrap g-cta__inner" data-reveal>
		<?php echo gourav_text_block( $s, 'h2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php echo gourav_buttons( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
