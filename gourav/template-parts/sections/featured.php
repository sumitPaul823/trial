<?php
/**
 * Section: Featured Section (text + large image, any alignment).
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#f5f5f7', '#1d1d1f' );
$pos   = ( isset( $s['image_position'] ) && in_array( $s['image_position'], array( 'top', 'bottom', 'left', 'right' ), true ) ) ? $s['image_position'] : 'bottom';
$style = ( isset( $s['layout_style'] ) && 'edge' === $s['layout_style'] ) ? 'edge' : 'rounded';
$img   = isset( $s['image'] ) ? $s['image'] : 0;
$img_m = isset( $s['image_mobile'] ) ? $s['image_mobile'] : 0;
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section g-featured pos-<?php echo esc_attr( $pos ); ?> g-featured--<?php echo esc_attr( $style ); ?> <?php echo esc_attr( $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] ); ?>">
	<div class="g-wrap g-featured__inner">
		<div class="g-featured__text" data-reveal>
			<?php echo gourav_text_block( $s, 'h2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo gourav_buttons( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( gourav_has_image( $img, $img_m ) ) : ?>
			<div class="g-media g-featured__media" data-reveal data-reveal-delay="1">
				<?php echo gourav_picture( $img, $img_m, array( 'sizes' => '(max-width: 860px) 100vw, 1200px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>
