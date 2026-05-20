	</div><!-- Close any open wrappers from templates -->

<footer class="site-footer" id="site-footer" role="contentinfo">
	<div class="container">

		<div class="footer-grid">

			<!-- Brand column -->
			<div class="footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
				   class="footer-brand__logo"
				   rel="home">
					lambs <span>not</span> lions
				</a>
				<p class="footer-brand__tagline">
					<?php esc_html_e( 'Strength that doesn\'t have to prove itself. A community for men who are done performing and ready to be real.', 'lambsnotlions' ); ?>
				</p>
			</div>

			<!-- Site links -->
			<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'lambsnotlions' ); ?>">
				<p class="footer-nav__heading"><?php esc_html_e( 'Explore', 'lambsnotlions' ); ?></p>
				<?php
				wp_nav_menu( [
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-nav__list',
					'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
					'fallback_cb'    => 'lnl_footer_nav_fallback',
					'walker'         => new LNL_Footer_Nav_Walker(),
				] );
				?>
			</nav>

			<!-- Newsletter -->
			<div class="footer-newsletter">
				<p class="footer-newsletter__heading"><?php esc_html_e( 'Stay in the loop', 'lambsnotlions' ); ?></p>
				<p class="footer-newsletter__desc">
					<?php esc_html_e( 'Honest content, no spam. Unsubscribe whenever.', 'lambsnotlions' ); ?>
				</p>

				<?php if ( is_active_sidebar( 'footer-newsletter' ) ) : ?>
					<?php dynamic_sidebar( 'footer-newsletter' ); ?>
				<?php else : ?>
					<!-- Default newsletter form — swap for Mailchimp / ConvertKit embed -->
					<form class="footer-newsletter__form"
					      action="#"
					      method="post"
					      aria-label="<?php esc_attr_e( 'Newsletter signup', 'lambsnotlions' ); ?>">
						<label for="footer-email" class="screen-reader-text">
							<?php esc_html_e( 'Email address', 'lambsnotlions' ); ?>
						</label>
						<input type="email"
						       id="footer-email"
						       name="email"
						       class="footer-newsletter__input"
						       placeholder="<?php esc_attr_e( 'your@email.com', 'lambsnotlions' ); ?>"
						       required
						       autocomplete="email">
						<button type="submit" class="btn btn--primary">
							<?php esc_html_e( 'Subscribe', 'lambsnotlions' ); ?>
						</button>
					</form>
				<?php endif; ?>
			</div>

		</div><!-- .footer-grid -->

		<!-- Bottom bar -->
		<div class="footer-bottom">
			<p class="footer-bottom__copy">
				<?php
				printf(
					/* translators: 1: copyright year, 2: site name */
					esc_html__( '&copy; %1$s %2$s. Built for belonging.', 'lambsnotlions' ),
					esc_html( date_i18n( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<nav class="footer-bottom__links" aria-label="<?php esc_attr_e( 'Legal links', 'lambsnotlions' ); ?>">
				<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>">
					<?php esc_html_e( 'Privacy', 'lambsnotlions' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>">
					<?php esc_html_e( 'Terms', 'lambsnotlions' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>">
					<?php esc_html_e( 'Contact', 'lambsnotlions' ); ?>
				</a>
			</nav>
		</div><!-- .footer-bottom -->

	</div><!-- .container -->
</footer><!-- .site-footer -->

<?php wp_footer(); ?>

<?php
/* Footer nav walker — lightweight, no extras needed */
if ( ! class_exists( 'LNL_Footer_Nav_Walker' ) ) :
class LNL_Footer_Nav_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$output .= sprintf(
			'<li><a href="%s" class="footer-nav__link">%s</a></li>',
			esc_url( $item->url ),
			esc_html( $item->title )
		);
	}
}
endif;

function lnl_footer_nav_fallback() {
	$links = [
		'Articles'  => '/articles',
		'Stories'   => '/stories',
		'Community' => '/community',
		'Resources' => '/resources',
		'About'     => '/about',
	];
	echo '<ul class="footer-nav__list" role="list">';
	foreach ( $links as $label => $path ) {
		printf(
			'<li><a href="%s" class="footer-nav__link">%s</a></li>',
			esc_url( home_url( $path ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
?>

</body>
</html>
