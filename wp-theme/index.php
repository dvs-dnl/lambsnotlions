<?php
/**
 * index.php — WordPress fallback template.
 * If nothing else matches in the template hierarchy, this fires.
 *
 * @package lambsnotlions
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" tabindex="-1">
	<div class="container">

		<?php if ( have_posts() ) : ?>

			<header class="archive-header">
				<p class="archive-header__eyebrow"><?php esc_html_e( 'Reading', 'lambsnotlions' ); ?></p>
				<h1 class="archive-header__title">
					<?php
					if ( is_home() && ! is_front_page() ) {
						single_post_title();
					} else {
						esc_html_e( 'Latest', 'lambsnotlions' );
					}
					?>
				</h1>
			</header>

			<div class="cards-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card' ); ?> role="listitem">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="article-card__image">
								<?php the_post_thumbnail( 'lnl-card' ); ?>
							</div>
						<?php endif; ?>
						<div class="article-card__body">
							<div class="article-card__meta">
								<?php lnl_category_badge(); ?>
								<span class="article-card__read-time"><?php echo esc_html( lnl_read_time() ); ?></span>
							</div>
							<h2 class="article-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="article-card__excerpt"><?php the_excerpt(); ?></p>
						</div>
						<div class="article-card__footer">
							<span class="article-card__author"><?php the_author(); ?></span>
							<a href="<?php the_permalink(); ?>" class="article-card__link">
								<?php esc_html_e( 'Read', 'lambsnotlions' ); ?> &rarr;
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div><!-- .cards-grid -->

			<nav class="archive-pagination" aria-label="<?php esc_attr_e( 'Posts navigation', 'lambsnotlions' ); ?>">
				<?php
				the_posts_pagination( [
					'mid_size'           => 2,
					'prev_text'          => '&larr; ' . esc_html__( 'Prev', 'lambsnotlions' ),
					'next_text'          => esc_html__( 'Next', 'lambsnotlions' ) . ' &rarr;',
					'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'lambsnotlions' ) . ' </span>',
				] );
				?>
			</nav>

		<?php else : ?>

			<div class="error-404__inner" style="margin: 5rem auto; text-align:center;">
				<h1 class="error-404__title"><?php esc_html_e( 'Nothing here yet.', 'lambsnotlions' ); ?></h1>
				<p class="error-404__desc">
					<?php esc_html_e( 'Content is on its way. Check back soon.', 'lambsnotlions' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
					<?php esc_html_e( 'Go home', 'lambsnotlions' ); ?>
				</a>
			</div>

		<?php endif; ?>

	</div><!-- .container -->
</main>

<?php get_footer(); ?>
