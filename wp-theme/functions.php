<?php
/**
 * Lambs Not Lions — functions.php
 * Core theme setup. Warm, grounded, no fluff.
 *
 * @package lambsnotlions
 */

defined( 'ABSPATH' ) || exit;

// Theme version — bump on every release
define( 'LNL_VERSION', '1.0.0' );
define( 'LNL_URI',     get_template_directory_uri() );

/* ==========================================================================
   THEME SETUP
   ========================================================================== */

function lnl_setup() {
	// Make translations possible
	load_theme_textdomain( 'lambsnotlions', get_template_directory() . '/languages' );

	// Let WordPress manage the document title
	add_theme_support( 'title-tag' );

	// Featured images on posts and pages
	add_theme_support( 'post-thumbnails' );
	set_post_thumbnail_size( 800, 450, true );
	add_image_size( 'lnl-hero',  1440, 640,  true );
	add_image_size( 'lnl-card',  600,  340,  true );
	add_image_size( 'lnl-square', 400, 400,  true );

	// HTML5 markup for core components
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );

	// Block editor colour palette that matches the brand
	add_theme_support( 'editor-color-palette', [
		[ 'name' => __( 'Ember',    'lambsnotlions' ), 'slug' => 'ember',    'color' => '#C4622D' ],
		[ 'name' => __( 'Sage',     'lambsnotlions' ), 'slug' => 'sage',     'color' => '#7A8C6E' ],
		[ 'name' => __( 'Linen',    'lambsnotlions' ), 'slug' => 'linen',    'color' => '#F9F5EF' ],
		[ 'name' => __( 'Charcoal', 'lambsnotlions' ), 'slug' => 'charcoal', 'color' => '#1E2023' ],
		[ 'name' => __( 'Stone',    'lambsnotlions' ), 'slug' => 'stone',    'color' => '#8B7355' ],
	] );

	// Custom logo
	add_theme_support( 'custom-logo', [
		'height'      => 72,
		'width'       => 240,
		'flex-width'  => true,
		'flex-height' => true,
	] );

	// RSS feeds
	add_theme_support( 'automatic-feed-links' );

	// Selective refresh for widgets in the customizer
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Wide and full-width block alignment
	add_theme_support( 'align-wide' );

	// Responsive embeds (YouTube, etc.)
	add_theme_support( 'responsive-embeds' );

	// Nav menus
	register_nav_menus( [
		'primary' => __( 'Primary Navigation', 'lambsnotlions' ),
		'footer'  => __( 'Footer Navigation',  'lambsnotlions' ),
	] );
}
add_action( 'after_setup_theme', 'lnl_setup' );

/* ==========================================================================
   ENQUEUE STYLES & SCRIPTS
   ========================================================================== */

function lnl_enqueue_assets() {
	// Google Fonts — Playfair Display 700 + Libre Baskerville 400/700
	wp_enqueue_style(
		'lnl-fonts',
		'https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Playfair+Display:wght@700&display=swap',
		[],
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'lnl-style',
		get_stylesheet_uri(),
		[ 'lnl-fonts' ],
		LNL_VERSION
	);

	// Theme JS (vanilla, no jQuery)
	wp_enqueue_script(
		'lnl-main',
		LNL_URI . '/assets/js/main.js',
		[],
		LNL_VERSION,
		true  // Load in footer
	);

	// Localise JS with site data
	wp_localize_script( 'lnl-main', 'lnlData', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'lnl_nonce' ),
	] );

	// Comment reply script only where needed
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'lnl_enqueue_assets' );

/* ==========================================================================
   WIDGET AREAS
   ========================================================================== */

function lnl_register_sidebars() {
	$defaults = [
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget__title">',
		'after_title'   => '</h3>',
	];

	register_sidebar( array_merge( $defaults, [
		'name'        => __( 'Sidebar', 'lambsnotlions' ),
		'id'          => 'sidebar-1',
		'description' => __( 'Shown on articles and archive pages.', 'lambsnotlions' ),
	] ) );

	register_sidebar( array_merge( $defaults, [
		'name'        => __( 'Footer — Column 1', 'lambsnotlions' ),
		'id'          => 'footer-1',
		'description' => __( 'Left footer column.', 'lambsnotlions' ),
	] ) );

	register_sidebar( array_merge( $defaults, [
		'name'        => __( 'Footer — Newsletter', 'lambsnotlions' ),
		'id'          => 'footer-newsletter',
		'description' => __( 'Drop a newsletter embed (Mailchimp, ConvertKit, etc.) here.', 'lambsnotlions' ),
	] ) );
}
add_action( 'widgets_init', 'lnl_register_sidebars' );

/* ==========================================================================
   CONTENT WIDTH
   ========================================================================== */

function lnl_content_width() {
	$GLOBALS['content_width'] = 768;
}
add_action( 'after_setup_theme', 'lnl_content_width', 0 );

/* ==========================================================================
   TEMPLATE HELPERS
   ========================================================================== */

/**
 * Return estimated read time for the current post.
 *
 * @param  int $post_id Optional post ID.
 * @return string e.g. "5 min read"
 */
function lnl_read_time( $post_id = 0 ) {
	$post_id  = $post_id ?: get_the_ID();
	$content  = get_post_field( 'post_content', $post_id );
	$words    = str_word_count( wp_strip_all_tags( $content ) );
	$minutes  = max( 1, (int) ceil( $words / 200 ) );
	return $minutes . ' min read';
}

/**
 * Output the lamb SVG logo mark inline.
 * Inline keeps it styleable and avoids an extra HTTP request.
 */
function lnl_logo_mark() {
	?>
	<svg class="site-logo__mark" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
		<!-- Angular lamb silhouette mark -->
		<polygon points="18,3 30,12 28,24 18,30 8,24 6,12" fill="currentColor" fill-opacity="0.12"/>
		<polygon points="18,3 30,12 18,20 6,12" fill="currentColor" fill-opacity="0.25"/>
		<!-- Stylised lamb body -->
		<ellipse cx="18" cy="19" rx="7" ry="6" fill="#C4622D"/>
		<!-- Head -->
		<circle cx="22" cy="14" r="4" fill="#C4622D"/>
		<!-- Legs -->
		<rect x="13" y="23" width="2" height="5" rx="1" fill="#C4622D"/>
		<rect x="17" y="23" width="2" height="5" rx="1" fill="#C4622D"/>
		<rect x="21" y="23" width="2" height="5" rx="1" fill="#C4622D"/>
	</svg>
	<?php
}

/**
 * Output category badge for a post.
 *
 * @param int $post_id
 */
function lnl_category_badge( $post_id = 0 ) {
	$post_id    = $post_id ?: get_the_ID();
	$categories = get_the_category( $post_id );
	if ( empty( $categories ) ) {
		return;
	}
	$cat = $categories[0];
	printf(
		'<a href="%s" class="article-card__category" rel="category tag">%s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Render 3 related articles based on shared categories.
 *
 * @param int $post_id
 */
function lnl_related_articles( $post_id = 0 ) {
	$post_id = $post_id ?: get_the_ID();
	$cats    = wp_get_post_categories( $post_id );

	$query = new WP_Query( [
		'post__not_in'        => [ $post_id ],
		'category__in'        => $cats,
		'posts_per_page'      => 3,
		'no_found_rows'       => true,
		'ignore_sticky_posts' => true,
	] );

	if ( ! $query->have_posts() ) {
		// Fall back to recent posts
		$query = new WP_Query( [
			'post__not_in'        => [ $post_id ],
			'posts_per_page'      => 3,
			'no_found_rows'       => true,
			'ignore_sticky_posts' => true,
		] );
	}

	if ( ! $query->have_posts() ) {
		return;
	}

	echo '<div class="cards-grid" role="list">';
	while ( $query->have_posts() ) {
		$query->the_post();
		get_template_part( 'template-parts/card', 'article' );
	}
	echo '</div>';

	wp_reset_postdata();
}

/* ==========================================================================
   META DESCRIPTION (fallback if no SEO plugin installed)
   ========================================================================== */

function lnl_meta_description() {
	// Let SEO plugins (Yoast, RankMath) handle it if present
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	if ( is_singular() ) {
		$post       = get_queried_object();
		$excerpt    = has_excerpt( $post->ID )
			? $post->post_excerpt
			: wp_trim_words( $post->post_content, 25, '' );
		$description = wp_strip_all_tags( $excerpt );
	} elseif ( is_category() ) {
		$description = category_description() ?: get_queried_object()->name . ' — Lambs Not Lions';
	} else {
		$description = get_bloginfo( 'description' );
	}

	if ( $description ) {
		printf(
			'<meta name="description" content="%s">' . "\n",
			esc_attr( $description )
		);
	}
}
add_action( 'wp_head', 'lnl_meta_description', 1 );

/* ==========================================================================
   EXCERPT
   ========================================================================== */

add_filter( 'excerpt_length', fn() => 28 );
add_filter( 'excerpt_more',   fn() => '&hellip;' );

/* ==========================================================================
   BODY CLASSES — add useful hooks for CSS
   ========================================================================== */

function lnl_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'singular';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'lnl_body_classes' );

/* ==========================================================================
   BLOCK EDITOR STYLES
   ========================================================================== */

function lnl_block_editor_styles() {
	wp_enqueue_style(
		'lnl-editor-fonts',
		'https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Playfair+Display:wght@700&display=swap',
		[],
		null
	);
	add_editor_style( 'style.css' );
}
add_action( 'admin_init', 'lnl_block_editor_styles' );
