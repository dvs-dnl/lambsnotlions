<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Skip nav — first focusable element on every page -->
<a href="#main-content" class="skip-to-content">
	<?php esc_html_e( 'Skip to main content', 'lambsnotlions' ); ?>
</a>

<header class="site-header" id="site-header" role="banner">
	<div class="container">
		<div class="header-inner">

			<!-- Logo -->
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"
			   class="site-logo"
			   rel="home"
			   aria-label="<?php esc_attr_e( 'Lambs Not Lions — home', 'lambsnotlions' ); ?>">
				<?php
				if ( has_custom_logo() ) {
					the_custom_logo();
				} else {
					lnl_logo_mark();
					echo '<span class="site-logo__wordmark">lambs <span>not</span> lions</span>';
				}
				?>
			</a>

			<!-- Primary desktop navigation -->
			<nav class="primary-nav"
			     id="primary-nav"
			     aria-label="<?php esc_attr_e( 'Primary navigation', 'lambsnotlions' ); ?>">
				<?php
				wp_nav_menu( [
					'theme_location'  => 'primary',
					'container'       => false,
					'menu_class'      => 'primary-nav__list',
					'link_before'     => '',
					'link_after'      => '',
					'item_spacing'    => 'discard',
					'fallback_cb'     => 'lnl_primary_nav_fallback',
					'items_wrap'      => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
					'walker'          => new LNL_Nav_Walker(),
				] );
				?>
			</nav>

			<!-- Header CTA -->
			<a href="<?php echo esc_url( home_url( '/community' ) ); ?>"
			   class="btn btn--primary header-cta"
			   aria-label="<?php esc_attr_e( 'Join the community', 'lambsnotlions' ); ?>">
				<?php esc_html_e( 'Join Community', 'lambsnotlions' ); ?>
			</a>

			<!-- Hamburger (mobile) -->
			<button class="nav-toggle"
			        id="nav-toggle"
			        aria-expanded="false"
			        aria-controls="mobile-nav"
			        aria-label="<?php esc_attr_e( 'Open navigation menu', 'lambsnotlions' ); ?>">
				<span class="nav-toggle__bar" aria-hidden="true"></span>
				<span class="nav-toggle__bar" aria-hidden="true"></span>
				<span class="nav-toggle__bar" aria-hidden="true"></span>
			</button>

		</div><!-- .header-inner -->
	</div><!-- .container -->

	<!-- Mobile nav drawer -->
	<nav class="mobile-nav"
	     id="mobile-nav"
	     aria-label="<?php esc_attr_e( 'Mobile navigation', 'lambsnotlions' ); ?>"
	     aria-hidden="true">
		<?php
		wp_nav_menu( [
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'mobile-nav__list',
			'link_class'     => 'mobile-nav__link',
			'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
			'fallback_cb'    => 'lnl_mobile_nav_fallback',
			'walker'         => new LNL_Mobile_Nav_Walker(),
		] );
		?>
		<a href="<?php echo esc_url( home_url( '/community' ) ); ?>"
		   class="btn btn--primary"
		   style="width:100%; text-align:center;">
			<?php esc_html_e( 'Join Community', 'lambsnotlions' ); ?>
		</a>
	</nav>

</header><!-- .site-header -->

<?php

/* ------------------------------------------------------------------
   Nav walker — adds correct link class to each menu item.
   ------------------------------------------------------------------ */
if ( ! class_exists( 'LNL_Nav_Walker' ) ) :
class LNL_Nav_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$current = in_array( 'current-menu-item', $item->classes ) ? ' aria-current="page"' : '';
		$output .= sprintf(
			'<li class="primary-nav__item"><a href="%s" class="primary-nav__link"%s>%s</a></li>',
			esc_url( $item->url ),
			$current,
			esc_html( $item->title )
		);
	}
}
endif;

if ( ! class_exists( 'LNL_Mobile_Nav_Walker' ) ) :
class LNL_Mobile_Nav_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$current = in_array( 'current-menu-item', $item->classes ) ? ' aria-current="page"' : '';
		$output .= sprintf(
			'<li><a href="%s" class="mobile-nav__link"%s>%s</a></li>',
			esc_url( $item->url ),
			$current,
			esc_html( $item->title )
		);
	}
}
endif;

/* Fallback nav if no menu is assigned in WP Admin */
function lnl_primary_nav_fallback() {
	$links = [
		'Articles'  => '/articles',
		'Community' => '/community',
		'Stories'   => '/stories',
		'Resources' => '/resources',
		'About'     => '/about',
	];
	echo '<ul class="primary-nav__list" role="list">';
	foreach ( $links as $label => $path ) {
		printf(
			'<li class="primary-nav__item"><a href="%s" class="primary-nav__link">%s</a></li>',
			esc_url( home_url( $path ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

function lnl_mobile_nav_fallback() {
	$links = [
		'Articles'  => '/articles',
		'Community' => '/community',
		'Stories'   => '/stories',
		'Resources' => '/resources',
		'About'     => '/about',
	];
	echo '<ul class="mobile-nav__list" role="list">';
	foreach ( $links as $label => $path ) {
		printf(
			'<li><a href="%s" class="mobile-nav__link">%s</a></li>',
			esc_url( home_url( $path ) ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}
?>
