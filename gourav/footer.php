<?php
/**
 * Gourav footer.
 *
 * @package Gourav
 */

$gourav_logo    = gourav_image_id( gourav_option( 'logo' ) );
$gourav_text    = gourav_option( 'footer_text' );
$gourav_columns = gourav_option( 'footer_columns', array() );
$gourav_social  = gourav_option( 'social_links', array() );
$gourav_copy    = gourav_option( 'copyright', '' );
if ( '' === $gourav_copy ) {
	/* translators: 1: year, 2: site name. */
	$gourav_copy = sprintf( __( 'Copyright © %1$s %2$s. All rights reserved.', 'gourav' ), '{year}', get_bloginfo( 'name' ) );
}
$gourav_copy = str_replace( '{year}', gmdate( 'Y' ), $gourav_copy );
?>
<footer class="g-footer">
	<div class="g-wrap">
		<div class="g-footer__top">
			<div class="g-footer__brand">
				<a class="g-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php
					if ( $gourav_logo ) {
						echo wp_get_attachment_image( $gourav_logo, 'medium', false, array( 'class' => 'g-footer__logo-img', 'alt' => get_bloginfo( 'name' ), 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} else {
						echo '<span>' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
					}
					?>
				</a>
				<?php if ( $gourav_text ) : ?>
					<p><?php echo esc_html( $gourav_text ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( is_array( $gourav_columns ) && $gourav_columns ) : ?>
				<div class="g-footer__cols">
					<?php foreach ( $gourav_columns as $gourav_col ) : ?>
						<div class="g-footer__col">
							<?php if ( ! empty( $gourav_col['title'] ) ) : ?>
								<h2><?php echo esc_html( $gourav_col['title'] ); ?></h2>
							<?php endif; ?>
							<?php if ( ! empty( $gourav_col['links'] ) && is_array( $gourav_col['links'] ) ) : ?>
								<ul>
									<?php foreach ( $gourav_col['links'] as $gourav_link ) : ?>
										<?php if ( empty( $gourav_link['label'] ) ) { continue; } ?>
										<li><a href="<?php echo esc_url( gourav_href( isset( $gourav_link['url'] ) ? $gourav_link['url'] : '' ) ); ?>"><?php echo esc_html( $gourav_link['label'] ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="g-footer__bottom">
			<p><?php echo esc_html( $gourav_copy ); ?></p>
			<?php if ( is_array( $gourav_social ) && $gourav_social ) : ?>
				<ul class="g-social" aria-label="<?php esc_attr_e( 'Social media', 'gourav' ); ?>">
					<?php foreach ( $gourav_social as $gourav_item ) : ?>
						<?php if ( empty( $gourav_item['label'] ) ) { continue; } ?>
						<?php $gourav_url = isset( $gourav_item['url'] ) ? $gourav_item['url'] : ''; ?>
						<li><a href="<?php echo esc_url( gourav_href( $gourav_url ) ); ?>" rel="noopener noreferrer"<?php echo 0 === strpos( $gourav_url, 'http' ) ? ' target="_blank"' : ''; ?>><?php echo esc_html( $gourav_item['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
