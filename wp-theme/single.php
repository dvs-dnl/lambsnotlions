<?php
/**
 * single.php — Individual article template.
 * Category · title · read time · content with pull quotes · author bio · related articles.
 * Schema.org Article markup for SEO.
 *
 * @package lambsnotlions
 */

get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>

<?php
// Gather data once for schema and template use
$post_id      = get_the_ID();
$author_name  = get_the_author();
$author_bio   = get_the_author_meta( 'description' );
$author_url   = get_author_posts_url( get_the_author_meta( 'ID' ) );
$author_avatar = get_avatar_url( get_the_author_meta( 'user_email' ), [ 'size' => 128 ] );
$published    = get_the_date( 'c' );
$modified     = get_the_modified_date( 'c' );
$categories   = get_the_category();
$primary_cat  = ! empty( $categories ) ? $categories[0] : null;
$feat_img_url = get_the_post_thumbnail_url( $post_id, 'full' );
?>

<!-- Schema.org Article (JSON-LD) -->
<script type="application/ld+json">
{
	"@context": "https://schema.org",
	"@type": "Article",
	"headline": <?php echo wp_json_encode( get_the_title() ); ?>,
	"description": <?php echo wp_json_encode( wp_trim_words( get_the_excerpt(), 30, '' ) ); ?>,
	"datePublished": <?php echo wp_json_encode( $published ); ?>,
	"dateModified": <?php echo wp_json_encode( $modified ); ?>,
	"author": {
		"@type": "Person",
		"name": <?php echo wp_json_encode( $author_name ); ?>,
		"url": <?php echo wp_json_encode( $author_url ); ?>
	},
	"publisher": {
		"@type": "Organization",
		"name": <?php echo wp_json_encode( get_bloginfo( 'name' ) ); ?>,
		"url": <?php echo wp_json_encode( home_url( '/' ) ); ?>
	}
	<?php if ( $feat_img_url ) : ?>
	,
	"image": {
		"@type": "ImageObject",
		"url": <?php echo wp_json_encode( $feat_img_url ); ?>
	}
	<?php endif; ?>
}
</script>

<main id="main-content" class="site-main single-article" role="main" tabindex="-1">
	<div class="container container--narrow">

		<!-- Article header -->
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> itemscope itemtype="https://schema.org/Article">

			<header class="article-header">

				<!-- Breadcrumb -->
				<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'lambsnotlions' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<?php esc_html_e( 'Home', 'lambsnotlions' ); ?>
					</a>
					<span class="breadcrumb__sep" aria-hidden="true">/</span>
					<?php if ( $primary_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
						<span class="breadcrumb__sep" aria-hidden="true">/</span>
					<?php endif; ?>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>

				<div class="article-header__meta">
					<?php if ( $primary_cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>"
						   class="article-header__category"
						   rel="category tag">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<span class="article-header__dot" aria-hidden="true">&middot;</span>
					<span class="article-header__read-time">
						<?php echo esc_html( lnl_read_time( $post_id ) ); ?>
					</span>
					<span class="article-header__dot" aria-hidden="true">&middot;</span>
					<time class="article-header__date"
					      datetime="<?php echo esc_attr( $published ); ?>"
					      itemprop="datePublished">
						<?php echo esc_html( get_the_date() ); ?>
					</time>
				</div>

				<h1 class="article-header__title" itemprop="headline">
					<?php the_title(); ?>
				</h1>

				<?php if ( has_excerpt() ) : ?>
					<p class="article-header__subtitle" itemprop="description">
						<?php the_excerpt(); ?>
					</p>
				<?php endif; ?>

			</header><!-- .article-header -->

			<!-- Featured image -->
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="article-featured-image"
				        itemprop="image"
				        itemscope
				        itemtype="https://schema.org/ImageObject">
					<?php
					the_post_thumbnail( 'lnl-hero', [
						'alt'      => get_the_title(),
						'itemprop' => 'url',
					] );
					?>
					<?php if ( get_the_post_thumbnail_caption() ) : ?>
						<figcaption class="wp-caption-text">
							<?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			<?php endif; ?>

			<!-- Article body -->
			<div class="article-content" itemprop="articleBody">
				<?php the_content(); ?>

				<?php
				wp_link_pages( [
					'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Article pages', 'lambsnotlions' ) . '"><p>' . esc_html__( 'Continue reading:', 'lambsnotlions' ),
					'after'  => '</p></nav>',
				] );
				?>
			</div><!-- .article-content -->

			<!-- Tags -->
			<?php
			$tags = get_the_tags();
			if ( $tags ) :
			?>
				<div class="article-tags" style="margin-top: 2rem;">
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
						   class="article-header__category"
						   rel="tag"
						   style="margin-right: 0.5rem; display:inline-block; margin-bottom: 0.5rem;">
							#<?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Author bio -->
			<aside class="author-bio" aria-labelledby="author-bio-name">
				<div class="author-bio__avatar">
					<img src="<?php echo esc_url( $author_avatar ); ?>"
					     alt="<?php echo esc_attr( $author_name ); ?>"
					     width="64"
					     height="64"
					     loading="lazy">
				</div>
				<div class="author-bio__info">
					<h2 class="author-bio__name" id="author-bio-name" itemprop="author">
						<?php echo esc_html( $author_name ); ?>
					</h2>
					<p class="author-bio__role">
						<?php echo esc_html( get_the_author_meta( 'user_title' ) ?: __( 'Contributor', 'lambsnotlions' ) ); ?>
					</p>
					<?php if ( $author_bio ) : ?>
						<p class="author-bio__desc"><?php echo esc_html( $author_bio ); ?></p>
					<?php endif; ?>
				</div>
			</aside>

			<!-- Comments -->
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

		</article><!-- article -->

	</div><!-- .container.container--narrow -->

	<!-- Related articles — full container width for the grid -->
	<div class="container">
		<section class="related-articles" aria-labelledby="related-heading">
			<h2 class="related-articles__title" id="related-heading">
				<?php esc_html_e( 'More worth reading', 'lambsnotlions' ); ?>
			</h2>
			<?php lnl_related_articles( $post_id ); ?>
		</section>
	</div>

</main>

<?php endwhile; ?>

<?php get_footer(); ?>
