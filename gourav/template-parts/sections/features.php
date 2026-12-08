<?php
/**
 * Section: Feature Highlights.
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#f5f5f7', '#1d1d1f' );
$cols  = ( isset( $s['columns'] ) && in_array( (int) $s['columns'], array( 2, 3, 4 ), true ) ) ? (int) $s['columns'] : 3;
$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : array();
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section g-features <?php echo esc_attr( $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] . '--cols:' . $cols . ';' ); ?>">
	<div class="g-wrap">
		<div class="g-features__intro" data-reveal>
			<?php echo gourav_text_block( $s, 'h2', 'g-heading g-heading--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( $items ) : ?>
			<div class="g-features__items">
				<?php foreach ( $items as $n => $item ) : ?>
					<div class="g-feature" data-reveal data-reveal-delay="<?php echo esc_attr( ( $n % $cols ) + 1 ); ?>">
						<?php echo gourav_icon( isset( $item['icon'] ) ? $item['icon'] : 'sparkles' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( ! empty( $item['title'] ) ) : ?>
							<h3 class="g-feature__title"><?php echo esc_html( $item['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $item['description'] ) ) : ?>
							<p class="g-feature__desc"><?php echo esc_html( $item['description'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
