<?php
/**
 * page.php — Generic page template.
 *
 * @package lambsnotlions
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" tabindex="-1">
	<div class="container container--narrow">

		<?php while ( have_posts() ) : the_post(); ?>

			<header class="page-header">
				<!-- Breadcrumb -->
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'lambsnotlions' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Home', 'lambsnotlions' ); ?>
					</a>
					<span class="breadcrumb__sep" aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>

				<h1 class="page-header__title"><?php the_title(); ?></h1>
			</header>

			<div class="page-content">
				<?php
				the_content();

				wp_link_pages( [
					'before'      => '<nav class="page-links" aria-label="' . esc_attr__( 'Page navigation', 'lambsnotlions' ) . '"><p>' . esc_html__( 'Pages:', 'lambsnotlions' ),
					'after'       => '</p></nav>',
					'link_before' => '<span>',
					'link_after'  => '</span>',
				] );
				?>
			</div><!-- .page-content -->

		<?php endwhile; ?>

	</div><!-- .container -->
</main>

<?php get_footer(); ?>
