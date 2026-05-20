<?php
/**
 * front-page.php — Homepage template.
 * Bold entry point. Warm, not aggressive. Peer voice, not lecture.
 *
 * @package lambsnotlions
 */

get_header();
?>

<main id="main-content" class="site-main" role="main" tabindex="-1">

	<!-- ================================================================
	     HERO
	     "You don't have to be a lion to matter."
	     ================================================================ -->
	<section class="hero" aria-labelledby="hero-headline">
		<div class="hero__inner">

			<span class="hero__eyebrow">
				<?php esc_html_e( 'A different kind of community', 'lambsnotlions' ); ?>
			</span>

			<h1 class="hero__headline" id="hero-headline">
				<?php esc_html_e( 'You don\'t have to be a ', 'lambsnotlions' ); ?>
				<em><?php esc_html_e( 'lion', 'lambsnotlions' ); ?></em>
				<?php esc_html_e( ' to matter.', 'lambsnotlions' ); ?>
			</h1>

			<p class="hero__sub">
				<?php esc_html_e( 'Strength that doesn\'t have to prove itself. Real belonging, without the dominance games. For men who are done performing and ready to be real.', 'lambsnotlions' ); ?>
			</p>

			<div class="hero__actions">
				<a href="<?php echo esc_url( home_url( '/community' ) ); ?>"
				   class="btn btn--primary btn--lg">
					<?php esc_html_e( 'Find your people', 'lambsnotlions' ); ?>
				</a>
				<a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"
				   class="btn btn--secondary btn--lg">
					<?php esc_html_e( 'Read the articles', 'lambsnotlions' ); ?>
				</a>
			</div>

			<p class="hero__scroll-hint" aria-hidden="true">
				<?php esc_html_e( 'The lion promises. The lamb delivers.', 'lambsnotlions' ); ?>
			</p>

		</div>
	</section><!-- .hero -->


	<!-- ================================================================
	     THREE-COLUMN PILLARS
	     Articles · Stories · Community
	     ================================================================ -->
	<section class="pillars section" aria-labelledby="pillars-heading">
		<div class="container">

			<header class="section-header">
				<p class="section-eyebrow"><?php esc_html_e( 'What\'s here', 'lambsnotlions' ); ?></p>
				<h2 class="section-title" id="pillars-heading">
					<?php esc_html_e( 'Built for where you actually are', 'lambsnotlions' ); ?>
				</h2>
				<p class="section-desc">
					<?php esc_html_e( 'No scripts. No performance. Just honest content and people who get it.', 'lambsnotlions' ); ?>
				</p>
			</header>

			<div class="pillars-grid">

				<!-- Articles -->
				<a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"
				   class="pillar-card"
				   aria-label="<?php esc_attr_e( 'Go to Articles', 'lambsnotlions' ); ?>">
					<div class="pillar-card__icon" aria-hidden="true">&#9997;</div>
					<h3 class="pillar-card__title">
						<?php esc_html_e( 'Articles', 'lambsnotlions' ); ?>
					</h3>
					<p class="pillar-card__desc">
						<?php esc_html_e( 'Honest writing on identity, emotions, relationships, and the noise you were sold. No jargon, no lectures — just real talk.', 'lambsnotlions' ); ?>
					</p>
					<span class="pillar-card__cta">
						<?php esc_html_e( 'Start reading', 'lambsnotlions' ); ?>
					</span>
				</a>

				<!-- Stories -->
				<a href="<?php echo esc_url( home_url( '/stories' ) ); ?>"
				   class="pillar-card"
				   aria-label="<?php esc_attr_e( 'Go to Stories', 'lambsnotlions' ); ?>">
					<div class="pillar-card__icon" aria-hidden="true">&#128172;</div>
					<h3 class="pillar-card__title">
						<?php esc_html_e( 'Stories', 'lambsnotlions' ); ?>
					</h3>
					<p class="pillar-card__desc">
						<?php esc_html_e( 'First-person accounts from men who\'ve been in the pipeline, left it, and figured out what came next. Unfiltered.', 'lambsnotlions' ); ?>
					</p>
					<span class="pillar-card__cta">
						<?php esc_html_e( 'Read their stories', 'lambsnotlions' ); ?>
					</span>
				</a>

				<!-- Community -->
				<a href="<?php echo esc_url( home_url( '/community' ) ); ?>"
				   class="pillar-card"
				   aria-label="<?php esc_attr_e( 'Go to Community', 'lambsnotlions' ); ?>">
					<div class="pillar-card__icon" aria-hidden="true">&#128101;</div>
					<h3 class="pillar-card__title">
						<?php esc_html_e( 'Community', 'lambsnotlions' ); ?>
					</h3>
					<p class="pillar-card__desc">
						<?php esc_html_e( 'A place to ask real questions, get real answers, and belong without having to dominate anyone to earn your spot.', 'lambsnotlions' ); ?>
					</p>
					<span class="pillar-card__cta">
						<?php esc_html_e( 'Join us', 'lambsnotlions' ); ?>
					</span>
				</a>

			</div><!-- .pillars-grid -->
		</div><!-- .container -->
	</section><!-- .pillars -->


	<!-- ================================================================
	     STATS BAND
	     "2 in 3 young men feel lonely. You're not alone."
	     ================================================================ -->
	<section class="stats-band" aria-labelledby="stats-headline">
		<div class="container">

			<div class="stats-band__intro">
				<h2 class="stats-band__headline" id="stats-headline">
					<?php esc_html_e( '2 in 3 young men feel lonely. ', 'lambsnotlions' ); ?>
					<em><?php esc_html_e( 'You\'re not alone.', 'lambsnotlions' ); ?></em>
				</h2>
				<p class="stats-band__sub">
					<?php esc_html_e( 'The data is bleak. The alternative is here.', 'lambsnotlions' ); ?>
				</p>
			</div>

			<div class="stats-grid">
				<div class="stat-item">
					<p class="stat-item__number">66%</p>
					<p class="stat-item__label">
						<?php esc_html_e( 'of young men report feeling lonely most of the time', 'lambsnotlions' ); ?>
					</p>
				</div>
				<div class="stat-item">
					<p class="stat-item__number">1 in 2</p>
					<p class="stat-item__label">
						<?php esc_html_e( 'men have no close friends outside of a relationship', 'lambsnotlions' ); ?>
					</p>
				</div>
				<div class="stat-item">
					<p class="stat-item__number">15–30</p>
					<p class="stat-item__label">
						<?php esc_html_e( 'the age range most targeted by online radicalization', 'lambsnotlions' ); ?>
					</p>
				</div>
				<div class="stat-item">
					<p class="stat-item__number">0</p>
					<p class="stat-item__label">
						<?php esc_html_e( 'times you have to perform to belong here', 'lambsnotlions' ); ?>
					</p>
				</div>
			</div><!-- .stats-grid -->

		</div><!-- .container -->
	</section><!-- .stats-band -->


	<!-- ================================================================
	     FEATURED ARTICLE CARDS
	     Pulls recent posts dynamically
	     ================================================================ -->
	<section class="article-cards section" aria-labelledby="articles-heading">
		<div class="container">

			<header class="section-header">
				<p class="section-eyebrow"><?php esc_html_e( 'Latest', 'lambsnotlions' ); ?></p>
				<h2 class="section-title" id="articles-heading">
					<?php esc_html_e( 'Worth reading', 'lambsnotlions' ); ?>
				</h2>
			</header>

			<?php
			$featured_query = new WP_Query( [
				'posts_per_page'      => 3,
				'no_found_rows'       => true,
				'ignore_sticky_posts' => true,
			] );

			if ( $featured_query->have_posts() ) :
			?>
				<div class="cards-grid">
					<?php while ( $featured_query->have_posts() ) : $featured_query->the_post(); ?>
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
								<h3 class="article-card__title">
									<a href="<?php the_permalink(); ?>">
										<?php the_title(); ?>
									</a>
								</h3>
								<p class="article-card__excerpt"><?php the_excerpt(); ?></p>
							</div>

							<div class="article-card__footer">
								<span class="article-card__author"><?php the_author(); ?></span>
								<a href="<?php the_permalink(); ?>" class="article-card__link">
									<?php esc_html_e( 'Read', 'lambsnotlions' ); ?> &rarr;
								</a>
							</div>

						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				</div><!-- .cards-grid -->

				<div class="text-center" style="margin-top: 3rem;">
					<a href="<?php echo esc_url( home_url( '/articles' ) ); ?>"
					   class="btn btn--secondary btn--lg">
						<?php esc_html_e( 'All articles', 'lambsnotlions' ); ?>
					</a>
				</div>

			<?php endif; ?>

		</div><!-- .container -->
	</section><!-- .article-cards -->


	<!-- ================================================================
	     EMAIL SIGNUP CTA
	     ================================================================ -->
	<section class="email-cta" aria-labelledby="cta-headline">
		<div class="email-cta__inner">

			<p class="email-cta__eyebrow">
				<?php esc_html_e( 'Stay connected', 'lambsnotlions' ); ?>
			</p>

			<h2 class="email-cta__headline" id="cta-headline">
				<?php esc_html_e( 'New here? Start with the letter.', 'lambsnotlions' ); ?>
			</h2>

			<p class="email-cta__sub">
				<?php esc_html_e( 'Occasional writing on masculinity, identity, and belonging — sent straight to your inbox. No noise, no selling.', 'lambsnotlions' ); ?>
			</p>

			<?php if ( is_active_sidebar( 'footer-newsletter' ) ) : ?>
				<?php dynamic_sidebar( 'footer-newsletter' ); ?>
			<?php else : ?>
				<form class="email-cta__form"
				      action="#"
				      method="post"
				      aria-label="<?php esc_attr_e( 'Email newsletter signup', 'lambsnotlions' ); ?>">
					<label for="hero-email" class="screen-reader-text">
						<?php esc_html_e( 'Email address', 'lambsnotlions' ); ?>
					</label>
					<input type="email"
					       id="hero-email"
					       name="email"
					       class="email-cta__input"
					       placeholder="<?php esc_attr_e( 'your@email.com', 'lambsnotlions' ); ?>"
					       required
					       autocomplete="email">
					<button type="submit" class="btn btn--white btn--lg">
						<?php esc_html_e( 'Subscribe', 'lambsnotlions' ); ?>
					</button>
				</form>
			<?php endif; ?>

			<p class="email-cta__privacy">
				<?php esc_html_e( 'No spam. Unsubscribe any time.', 'lambsnotlions' ); ?>
			</p>

		</div><!-- .email-cta__inner -->
	</section><!-- .email-cta -->

</main>

<?php get_footer(); ?>
