<?php
/**
 * 404.php — Page not found.
 * Warm, not dismissive. "Wrong turn. That happens."
 *
 * @package lambsnotlions
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" tabindex="-1">

	<section class="error-404" aria-labelledby="error-title">
		<div class="error-404__inner">

			<p class="error-404__code" aria-hidden="true">404</p>

			<h1 class="error-404__title" id="error-title">
				<?php esc_html_e( 'Wrong turn. That happens.', 'lambsnotlions' ); ?>
			</h1>

			<p class="error-404__desc">
				<?php esc_html_e( 'The page you\'re looking for isn\'t here — it may have moved, or the link might just be off. Either way, you\'re not lost.', 'lambsnotlions' ); ?>
			</p>

			<div class="error-404__actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
				   class="btn btn--primary btn--lg">
					<?php esc_html_e( 'Take me home', 'lambsnotlions' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"
				   class="btn btn--secondary btn--lg">
					<?php esc_html_e( 'Browse articles', 'lambsnotlions' ); ?>
				</a>
			</div>

			<!-- Quick search -->
			<div style="margin-top: 3rem;">
				<p style="font-size: var(--size-sm); color: var(--color-stone); margin-bottom: 1rem;">
					<?php esc_html_e( 'Or search for something:', 'lambsnotlions' ); ?>
				</p>
				<?php
				get_search_form( [
					'aria_label' => __( 'Search the site', 'lambsnotlions' ),
				] );
				?>
			</div>

		</div><!-- .error-404__inner -->
	</section>

</main>

<?php get_footer(); ?>
