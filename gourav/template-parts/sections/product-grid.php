<?php
/**
 * Section: Product Grid.
 *
 * @package Gourav
 */

$s     = isset( $args['section'] ) ? $args['section'] : array();
$v     = gourav_section_vars( $s, '#ffffff', '#1d1d1f' );
$cols  = ( isset( $s['columns'] ) && 3 === (int) $s['columns'] ) ? 3 : 2;
$items = ( isset( $s['items'] ) && is_array( $s['items'] ) ) ? $s['items'] : array();
?>
<section<?php echo $v['id'] ? ' id="' . esc_attr( $v['id'] ) . '"' : ''; ?> class="g-section g-grid <?php echo esc_attr( $v['tone'] ); ?>" style="<?php echo esc_attr( $v['style'] . '--cols:' . $cols . ';' ); ?>">
	<div class="g-wrap">
		<div class="g-grid__intro" data-reveal>
			<?php echo gourav_text_block( $s, 'h2', 'g-heading g-heading--md' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<?php if ( $items ) : ?>
			<div class="g-grid__items">
				<?php foreach ( $items as $n => $item ) : ?>
					<?php
					$theme   = ( isset( $item['card_theme'] ) && 'dark' === $item['card_theme'] ) ? 'dark' : 'light';
					$learn   = isset( $item['learn_url'] ) ? $item['learn_url'] : '';
					$explore = isset( $item['explore_url'] ) ? $item['explore_url'] : '';
					$img     = isset( $item['image'] ) ? $item['image'] : 0;
					$img_m   = isset( $item['image_mobile'] ) ? $item['image_mobile'] : 0;
					?>
					<article class="g-card g-card--<?php echo esc_attr( $theme ); ?>" data-reveal data-reveal-delay="<?php echo esc_attr( ( $n % $cols ) + 1 ); ?>">
						<div class="g-card__text">
							<?php if ( ! empty( $item['label'] ) ) : ?>
								<p class="g-card__label"><?php echo esc_html( $item['label'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<h3 class="g-card__title"><?php echo esc_html( $item['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p class="g-card__desc"><?php echo esc_html( $item['description'] ); ?></p>
							<?php endif; ?>
							<?php if ( $learn || $explore ) : ?>
								<p class="g-card__links">
									<?php if ( $learn ) : ?>
										<a class="g-link" href="<?php echo esc_url( gourav_href( $learn ) ); ?>"><?php echo esc_html( ! empty( $item['learn_text'] ) ? $item['learn_text'] : __( 'Learn more', 'gourav' ) ); ?></a>
									<?php endif; ?>
									<?php if ( $explore ) : ?>
										<a class="g-link" href="<?php echo esc_url( gourav_href( $explore ) ); ?>"><?php echo esc_html( ! empty( $item['explore_text'] ) ? $item['explore_text'] : __( 'Explore', 'gourav' ) ); ?></a>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</div>
						<?php if ( gourav_has_image( $img, $img_m ) ) : ?>
							<div class="g-media g-card__media">
								<?php echo gourav_picture( $img, $img_m, array( 'size' => 'large', 'sizes' => '(max-width: 860px) 100vw, 600px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
