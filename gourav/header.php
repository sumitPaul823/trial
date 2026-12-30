<?php
/**
 * Gourav header.
 *
 * @package Gourav
 */

$gourav_tone   = ( isset( $GLOBALS['gourav_header_tone'] ) && 'light' === $GLOBALS['gourav_header_tone'] ) ? 'light' : 'dark';
$gourav_logo   = gourav_image_id( gourav_option( 'logo' ) );
$gourav_logo_l = gourav_image_id( gourav_option( 'logo_light' ) );
$gourav_search = function_exists( 'get_field' ) ? get_field( 'show_search', 'option' ) : null;
$gourav_search = ( null === $gourav_search ) ? true : (bool) $gourav_search;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<?php get_template_part( 'template-parts/head' ); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="g-skip" href="#main"><?php esc_html_e( 'Skip to content', 'gourav' ); ?></a>

<header class="g-header main" data-header data-tone="<?php echo esc_attr( $gourav_tone ); ?>">
	<div class="g-header__inner">
		<a class="g-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php
			if ( $gourav_logo && $gourav_logo_l ) {
				echo wp_get_attachment_image( $gourav_logo, 'medium', false, array( 'class' => 'g-logo__img g-logo__img--dark', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo wp_get_attachment_image( $gourav_logo_l, 'medium', false, array( 'class' => 'g-logo__img g-logo__img--light', 'alt' => '', 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} elseif ( $gourav_logo ) {
				echo wp_get_attachment_image( $gourav_logo, 'medium', false, array( 'class' => 'g-logo__img g-logo__img--invert', 'alt' => get_bloginfo( 'name' ), 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo '<span class="g-logo__text">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
			}
			?>
		</a>

		<nav class="g-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'gourav' ); ?>">
			<?php gourav_primary_nav(); ?>
		</nav>

		<div class="g-header__actions">
			<?php if ( $gourav_search ) : ?>
				<button class="g-icon-btn" type="button" data-search-toggle aria-expanded="false" aria-controls="g-search" aria-label="<?php esc_attr_e( 'Search', 'gourav' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
				</button>
			<?php endif; ?>
			<button class="g-icon-btn g-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="g-mobile" aria-label="<?php esc_attr_e( 'Menu', 'gourav' ); ?>">
				<svg class="g-menu-toggle__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path class="g-bar-1" d="M4 9h16"/><path class="g-bar-2" d="M4 15h16"/></svg>
			</button>
		</div>
	</div>
</header>

<?php if ( $gourav_search ) : ?>
	<div class="g-search" id="g-search" aria-hidden="true">
		<?php get_search_form(); ?>
	</div>
<?php endif; ?>

<div class="g-mobile" id="g-mobile" aria-hidden="true">
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'gourav' ); ?>">
		<?php gourav_primary_nav(); ?>
	</nav>
</div>
