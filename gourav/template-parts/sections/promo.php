<?php
/**
 * Section: Promotional Banner (full-width background or split layout).
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#000000', '#ffffff' );
$split = ( isset( $s['layout_style'] ) && 'split' === $s['layout_style'] );
$pos   = ( isset( $s['image_position'] ) && 'left' === $s['image_position'] ) ? 'left' : 'right';
$over  = ( isset( $s['overlay'] ) && '' !== $s['overlay'] ) ? max( 0, min( 90, (int) $s['overlay'] ) ) : 50;
$img   = isset( $s['background_image'] ) ? $s['background_image'] : 0;
$img_m = isset( $s['background_image_mobile'] ) ? $s['background_image_mobile'] : 0;
$class = $split ? 'g-promo g-promo--split pos-' . $pos : 'g-promo g-promo--bg';
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section <?php echo esc_attr( $class . ' ' . $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] . '--overlay:' . ( $over / 100 ) . ';' ); ?>">
	<?php if ( ! $split && gourav_has_image( $img, $img_m ) ) : ?>
		<div class="g-promo__bg" data-parallax>
			<?php echo gourav_picture( $img, $img_m, array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>

	<div class="g-wrap g-promo__inner">
		<div class="g-promo__text" data-reveal>
			<?php echo gourav_text_block( $s, 'h2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo gourav_buttons( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( $split && gourav_has_image( $img, $img_m ) ) : ?>
			<div class="g-media g-promo__media" data-reveal data-reveal-delay="1">
				<?php echo gourav_picture( $img, $img_m, array( 'sizes' => '(max-width: 860px) 100vw, 600px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>
