<?php
/**
 * archive.php — Category, tag, author, date archive listing.
 * Clean grid. Descriptive header. Pagination at the bottom.
 *
 * @package lambsnotlions
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" tabindex="-1">
	<div class="container">

		<!-- Archive header — describes what's being shown -->
		<header class="archive-header">

			<!-- Breadcrumb -->
			<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'lambsnotlions' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Home', 'lambsnotlions' ); ?>
				</a>
				<span class="breadcrumb__sep" aria-hidden="true">/</span>
				<span aria-current="page"><?php the_archive_title(); ?></span>
			</nav>

			<p class="archive-header__eyebrow">
				<?php
				if ( is_category() ) {
					esc_html_e( 'Category', 'lambsnotlions' );
				} elseif ( is_tag() ) {
					esc_html_e( 'Topic', 'lambsnotlions' );
				} elseif ( is_author() ) {
					esc_html_e( 'Author', 'lambsnotlions' );
				} elseif ( is_date() ) {
					esc_html_e( 'Archive', 'lambsnotlions' );
				} else {
					esc_html_e( 'Reading', 'lambsnotlions' );
				}
				?>
			</p>

			<h1 class="archive-header__title">
				<?php the_archive_title(); ?>
			</h1>

			<?php
			$archive_desc = get_the_archive_description();
			if ( $archive_desc ) :
			?>
				<div class="archive-header__desc">
					<?php echo wp_kses_post( $archive_desc ); ?>
				</div>
			<?php endif; ?>

		</header><!-- .archive-header -->

		<?php if ( have_posts() ) : ?>

			<div class="cards-grid" role="list">
				<?php while ( have_posts() ) : the_post(); ?>

					<article id="post-<?php the_ID(); ?>"
					         <?php post_class( 'article-card' ); ?>
					         role="listitem">

						<div class="article-card__image">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'lnl-card', [ 'alt' => get_the_title() ] ); ?>
							<?php else : ?>
								<div class="article-card__image-placeholder" aria-hidden="true">&#128218;</div>
							<?php endif; ?>
						</div>

						<div class="article-card__body">
							<div class="article-card__meta">
								<?php lnl_category_badge(); ?>
								<span class="article-card__read-time">
									<?php echo esc_html( lnl_read_time() ); ?>
								</span>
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

			<!-- Pagination -->
			<nav class="archive-pagination"
			     aria-label="<?php esc_attr_e( 'Archive pages', 'lambsnotlions' ); ?>">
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

			<div class="error-404__inner" style="text-align:center; margin: 4rem auto;">
				<h2 class="error-404__title">
					<?php esc_html_e( 'Nothing here yet.', 'lambsnotlions' ); ?>
				</h2>
				<p class="error-404__desc">
					<?php esc_html_e( 'No posts in this section — check back soon, or browse all articles.', 'lambsnotlions' ); ?>
				</p>
				<a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"
				   class="btn btn--primary">
					<?php esc_html_e( 'Browse everything', 'lambsnotlions' ); ?>
				</a>
			</div>

		<?php endif; ?>

	</div><!-- .container -->
</main>

<?php get_footer(); ?>
