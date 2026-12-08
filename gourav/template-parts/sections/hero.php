<?php
/**
 * Section: Hero Section.
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#000000', '#f5f5f7' );
$style = ( isset( $s['layout_style'] ) && in_array( $s['layout_style'], array( 'centered', 'left', 'split' ), true ) ) ? $s['layout_style'] : 'centered';
$over  = ( isset( $s['overlay'] ) && '' !== $s['overlay'] ) ? max( 0, min( 90, (int) $s['overlay'] ) ) : 45;
$bg    = isset( $s['background_image'] ) ? $s['background_image'] : 0;
$bg_m  = isset( $s['background_image_mobile'] ) ? $s['background_image_mobile'] : 0;
$img   = isset( $s['image'] ) ? $s['image'] : 0;
$img_m = isset( $s['image_mobile'] ) ? $s['image_mobile'] : 0;
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section g-hero g-hero--<?php echo esc_attr( $style ); ?> <?php echo esc_attr( $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] . '--overlay:' . ( $over / 100 ) . ';' ); ?>">
	<?php if ( gourav_has_image( $bg, $bg_m ) ) : ?>
		<div class="g-hero__bg" data-parallax>
			<?php echo gourav_picture( $bg, $bg_m, array( 'lazy' => false, 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	<?php endif; ?>

	<div class="g-wrap g-hero__inner">
		<div class="g-hero__content" data-reveal>
			<?php echo gourav_text_block( $s, 'h1' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo gourav_buttons( $s ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( gourav_has_image( $img, $img_m ) ) : ?>
			<div class="g-media g-hero__media" data-reveal data-reveal-delay="2">
				<?php echo gourav_picture( $img, $img_m, array( 'lazy' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		<?php endif; ?>
	</div>
</section>
