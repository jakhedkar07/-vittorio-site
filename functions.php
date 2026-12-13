<?php
/**
 * Theme functions and definitions
 *
 * @package decorpress
 */

/**
 * After setup theme hook
 */
function decorpress_theme_setup(){
    /*
     * Make child theme available for translation.
     * Translations can be filed in the /languages/ directory.
     */
    load_child_theme_textdomain( 'decorpress', get_stylesheet_directory() . '/languages' );	
	require get_stylesheet_directory() . '/inc/customizer/decorpress-customizer-options.php';	
}
add_action( 'after_setup_theme', 'decorpress_theme_setup' );

/**
 * Load assets.
 */

function decorpress_theme_css() {
	wp_enqueue_style( 'decorpress-parent-style', get_template_directory_uri() . '/style.css' );
	wp_enqueue_style('decorpress-default-css', get_stylesheet_directory_uri() . "/assets/css/theme-default.css" );
    wp_enqueue_style('decorpress-bootstrap-smartmenus-css', get_stylesheet_directory_uri() . "/assets/css/bootstrap-smartmenus.css" );
	wp_enqueue_style(
		'decorpress-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'decorpress-bootstrap-smartmenus-css' )
	);
	wp_enqueue_script(
		'decorpress-vittorio-effects',
		get_stylesheet_directory_uri() . '/assets/js/vittorio-enhancements.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'decorpress_theme_css', 99);

/**
 * Import Options From Parent Theme
 *
 */
function decorpress_parent_theme_options() {
	$arilewp_mods = get_option( 'theme_mods_arilewp' );
	if ( ! empty( $arilewp_mods ) ) {
		foreach ( $arilewp_mods as $arilewp_mod_k => $arilewp_mod_v ) {
			set_theme_mod( $arilewp_mod_k, $arilewp_mod_v );
		}
	}
}
add_action( 'after_switch_theme', 'decorpress_parent_theme_options' );

/**
 * Fresh site activate
 *
 */
$fresh_site_activate = get_option( 'fresh_decorpress_site_activate' );
if ( (bool) $fresh_site_activate === false ) {
	set_theme_mod( 'arilewp_page_header_background_color', 'rgba(0,0,0,0.4)' );
	set_theme_mod( 'arilewp_testomonial_background_image', get_stylesheet_directory_uri().'/assets/img/theme-bg.jpg' );
	set_theme_mod( 'arilewp_testimonial_overlay_disable', true );
	set_theme_mod( 'arilewp_typography_disabled', true );
	set_theme_mod( 'arilewp_theme_color_skin', 'theme-dark' );
	set_theme_mod( 'arilewp_theme_color', 'theme-red' );
	set_theme_mod( 'arilewp_main_header_style', 'overlap_classic' );
	set_theme_mod( 'arilewp_slider_caption_layout', 'arilewp_slider_captoin_layout2' );
	set_theme_mod( 'arilewp_project_layout', 'arilewp_project_layout2' );
	set_theme_mod( 'arilewp_testimonial_layout', 'arilewp_testimonial_layout2' );
	set_theme_mod( 'arilewp_team_layout', 'arilewp_team_layout2' );
	set_theme_mod( 'arilewp_blog_layout', 'arilewp_blog_layout2' );
	set_theme_mod( 'arilewp_client_layout', 'arilewp_client_layout2' );
	set_theme_mod( 'arilewp_typography_h1_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h2_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h3_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h4_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h5_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h6_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_widget_title_font_family', 'Scada' );
	set_theme_mod( 'arilewp_typography_h1_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h2_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h3_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h4_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h5_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h6_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_h1_letter_spacing', '2px' );
	set_theme_mod( 'arilewp_typography_h2_letter_spacing', '2px' );
	set_theme_mod( 'arilewp_typography_h3_letter_spacing', '3px' );
	set_theme_mod( 'arilewp_typography_h4_letter_spacing', '3px' );
	set_theme_mod( 'arilewp_typography_h5_letter_spacing', '3px' );
	set_theme_mod( 'arilewp_typography_h6_letter_spacing', '4px' );
	set_theme_mod( 'arilewp_typography_menu_bar_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_dropdown_bar_text_transform', 'uppercase' );
	set_theme_mod( 'arilewp_typography_widget_title_text_transform', 'uppercase' );
	update_option( 'fresh_decorpress_site_activate', true );
}

/**
 * Custom Theme Script
*/
function decorpress_custom_theme_css() {
	$decorpress_testomonial_background_image = get_theme_mod('arilewp_testomonial_background_image');
	?>
    <style type="text/css">
		<?php if($decorpress_testomonial_background_image != null) : ?>
		.theme-testimonial { 
		        background-image: url(<?php echo esc_url( $decorpress_testomonial_background_image ); ?>); 
                background-size: cover;
				background-position: center center;
		}
        <?php endif; ?>
    </style>
 
<?php }
add_action('wp_footer','decorpress_custom_theme_css');

/**
 * Page header
 *
 */
function decorpress_custom_header_setup() {
	add_theme_support( 'custom-header', apply_filters( 'decorpress_custom_header_args', array(
		'default-image'      => get_stylesheet_directory_uri().'/assets/img/interior-page-header.jpg',
		'default-text-color' => 'fff',
		'width'              => 1920,
		'height'             => 500,
		'flex-height'        => true,
		'flex-width'         => true,
		'wp-head-callback'   => 'decorpress_header_style',
	) ) );
}

add_action( 'after_setup_theme', 'decorpress_custom_header_setup' );

/**
 * Custom background
 *
 */
function decorpress_custom_background_setup() {
	add_theme_support( 'custom-background', apply_filters( 'decorpress_custom_background_args', array(
		'default-color' => '202020',
		'default-image' => '',
	) ) );
}
add_action( 'after_setup_theme', 'decorpress_custom_background_setup' );


if ( ! function_exists( 'decorpress_header_style' ) ) :
	/**
	 * Styles the header image and text displayed on the blog.
	 *
	 * @see decorpress_custom_header_setup().
	 */
	function decorpress_header_style() {
		$header_text_color = get_header_textcolor();

		/*
		 * If no custom options for text are set, let's bail.
		 * get_header_textcolor() options: Any hex value, 'blank' to hide text. Default: add_theme_support( 'custom-header' ).
		 */
		if ( get_theme_support( 'custom-header', 'default-text-color' ) === $header_text_color ) {
			return;
		}

		// If we get this far, we have custom styles. Let's do this.
		?>
		<style type="text/css">
			<?php
			// Has the text been hidden?
			if ( ! display_header_text() ) :
				?>
			.site-title,
			.site-description {
				position: absolute;
				clip: rect(1px, 1px, 1px, 1px);
			}

			<?php
			// If the user has set a custom color for the text use that.
			else :
				?>
			.site-title a,
			.site-description {
				color: #<?php echo esc_attr( $header_text_color ); ?> !important;
			}

			<?php endif; ?>
		</style>
		<?php
	}
endif;

/**
 * Vittorio projects: wp-admin → Projects → Add New. Title, excerpt (one line) and a Video block
 * in the content (else the featured image) show as cards on the homepage; menu order then newest first.
 */
add_action( 'init', function () {
	register_post_type( 'vittorio_project', array(
		'labels'       => array( 'name' => 'Projects', 'singular_name' => 'Project', 'add_new_item' => 'Add New Project', 'edit_item' => 'Edit Project', 'featured_image' => 'Project photo', 'set_featured_image' => 'Set project photo' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
	) );
} );

/**
 * Vittorio site: the shell (vittorio/index.html: head, nav, footer) around one page body from vittorio/pages/.
 * The menu below is the order: the first four are parts of the home page (#slug), the last two their own pages
 * (vittorio_pages(), each a page in wp-admin → Pages whose content there is not used).
 */
function vittorio_pages() {
	return array( 'contact-us', 'projects' );
}

function vittorio_menu() {
	return array(
		'about-us'     => 'About us',
		'services'     => 'Our services',
		'why-us'       => 'Why us',
		'installation' => 'Installation',
		'projects'     => 'Completed projects',
		'contact-us'   => 'How to reach us',
	);
}

// the old About us, Services … pages now point at their part of the home page
add_action( 'template_redirect', function () {
	$page = get_queried_object();
	if ( is_page() && $page && 'customer-support' === $page->post_name ) { // merged into How to reach us
		wp_safe_redirect( get_permalink( get_page_by_path( 'contact-us' ) ) );
		exit;
	}
	if ( is_page() && ! is_front_page() && $page && array_key_exists( $page->post_name, vittorio_menu() ) && ! in_array( $page->post_name, vittorio_pages(), true ) ) {
		wp_safe_redirect( home_url( '/#' . $page->post_name ) );
		exit;
	}
} );

add_filter( 'template_include', function ( $template ) {
	$page = get_queried_object();
	if ( is_page() && ! is_front_page() && $page && in_array( $page->post_name, vittorio_pages(), true ) ) {
		return get_stylesheet_directory() . '/vittorio-page.php';
	}
	return $template;
} );

function vittorio_render( $slug ) {
	$dir  = get_stylesheet_directory() . '/vittorio/';
	$menu = vittorio_menu();
	$keys = array_keys( $menu );
	$i    = array_search( $slug, $keys, true );
	$html = str_replace( '<!-- vittorio:main -->', file_get_contents( $dir . 'pages/' . $slug . '.html' ), file_get_contents( $dir . 'index.html' ) );

	$pages = vittorio_pages();
	$nav   = $foot = '';
	foreach ( $menu as $s => $label ) {
		$href  = in_array( $s, $pages, true ) ? '{url:' . $s . '}' : ( 'home' === $slug ? '#' . $s : '{home}#' . $s );
		$cur   = $s === $slug ? ' aria-current="page"' : '';
		$nav  .= '<div class="nav__item"><a class="nav__link" href="' . $href . '"' . $cur . '>' . $label . '</a></div>';
		$foot .= '<a href="' . $href . '"' . $cur . '>' . $label . '</a>';
	}
	if ( false !== $i ) {
		$html  = preg_replace( '#<title>.*?</title>#s', '<title>' . $menu[ $slug ] . ' · Vittorio</title>', $html, 1 );
		$html  = str_replace( '{no}', sprintf( '%02d', $i + 1 ), $html );
	}
	$html = str_replace( '<html lang="en"', '<html lang="en" data-page="' . $slug . '"', $html );
	$html = str_replace(
		array( '<!-- vittorio:nav -->', '<!-- vittorio:footer-nav -->', '<!-- vittorio:projects -->' ),
		array( $nav, $foot, false !== strpos( $html, '<!-- vittorio:projects -->' ) ? vittorio_projects_section() : '' ),
		$html
	);
	$html = preg_replace_callback( '/\{url:([a-z-]+)\}/', function ( $m ) {
		$p = get_page_by_path( $m[1] );
		return esc_url( $p ? get_permalink( $p ) : home_url( '/' ) );
	}, $html );
	$uri  = esc_url( get_stylesheet_directory_uri() . '/vittorio/assets/' );
	$html = str_replace( array( '{home}', '="assets/', 'url("assets/' ), array( esc_url( home_url( '/' ) ), '="' . $uri, 'url("' . $uri ), $html );
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- our own static files; project fields escaped where they are built.
}

/**
 * Completed projects: wp-admin → Projects. The first Video block in a project plays in its tile (else its featured
 * image); menu order then newest first. Each tile's width comes from its film's shape.
 */
function vittorio_projects_section() {
	$vittorio_projects = get_posts( array(
		'post_type'      => 'vittorio_project',
		'posts_per_page' => 12,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	) );
	if ( ! $vittorio_projects ) {
		return '<section class="section" id="projects"><div class="wrap"><p class="measure">The project films are being edited. Ask us for references in the meantime.</p></div></section>';
	}
	$vittorio_items = array();
	foreach ( $vittorio_projects as $vittorio_p ) {
		$vittorio_video = preg_match( '/<video[^>]*\ssrc="([^"]+)"/', $vittorio_p->post_content, $vittorio_m ) ? wp_make_link_relative( $vittorio_m[1] ) : ''; // site-relative, so it plays on any address (Local's https Live Link too)
		$vittorio_meta  = preg_match( '/wp:video \{"id":(\d+)/', $vittorio_p->post_content, $vittorio_m ) ? wp_get_attachment_metadata( (int) $vittorio_m[1] ) : array();
		$vittorio_tall  = ! empty( $vittorio_meta['height'] ) && $vittorio_meta['height'] > $vittorio_meta['width'];
		$vittorio_items[] = array( 'p' => $vittorio_p, 'video' => $vittorio_video, 'span' => $vittorio_tall ? 4 : ( $vittorio_items ? 6 : 12 ) );
	}
	// rows of 12: a tile that would overflow starts a new row, and the last tile of each row stretches to fill it
	$vittorio_sum = 0;
	foreach ( array_keys( $vittorio_items ) as $vittorio_i ) {
		if ( $vittorio_sum + $vittorio_items[ $vittorio_i ]['span'] > 12 ) {
			$vittorio_items[ $vittorio_i - 1 ]['span'] += 12 - $vittorio_sum;
			$vittorio_sum = 0;
		}
		$vittorio_sum += $vittorio_items[ $vittorio_i ]['span'];
	}
	$vittorio_items[ count( $vittorio_items ) - 1 ]['span'] += 12 - $vittorio_sum;

	$vittorio_play  = '<svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="10" cy="10" r="9.25" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M8.2 6.6v6.8l5.4-3.4z" fill="currentColor"/></svg>';
	$vittorio_tiles = '';
	foreach ( $vittorio_items as $vittorio_i => $vittorio_it ) {
		$vittorio_p     = $vittorio_it['p'];
		$vittorio_media = $vittorio_it['video']
			? '<video class="work__video" src="' . esc_url( $vittorio_it['video'] ) . '#t=2" muted loop playsinline preload="metadata"' . ( has_post_thumbnail( $vittorio_p ) ? ' poster="' . esc_url( get_the_post_thumbnail_url( $vittorio_p, 'large' ) ) . '"' : '' ) . ' aria-hidden="true"></video>'
			: get_the_post_thumbnail( $vittorio_p, 'large', array( 'class' => 'work__video', 'loading' => 'lazy' ) );
		$vittorio_tiles .= '<article class="work span-' . $vittorio_it['span'] . '"><div class="work__media">' . $vittorio_media . '</div>'
			. '<div class="work__meta"><span class="work__index">' . sprintf( '%02d', $vittorio_i + 1 ) . '</span><h3 class="work__title">' . esc_html( get_the_title( $vittorio_p ) ) . '</h3>'
			. ( has_excerpt( $vittorio_p ) ? '<p class="work__tag">' . esc_html( get_the_excerpt( $vittorio_p ) ) . '</p>' : '' ) . '</div>'
			. ( $vittorio_it['video'] ? '<button class="work__play" type="button" data-film="' . esc_url( $vittorio_it['video'] ) . '" aria-label="Watch the film of ' . esc_attr( get_the_title( $vittorio_p ) ) . '">' . $vittorio_play . 'Watch the film</button>' : '' )
			. '</article>';
	}
	return '<section class="section ground-inverse" id="projects" aria-label="Project films"><div class="wrap">'
		. '<div class="work-head"><p class="work-count">' . sprintf( '%02d', count( $vittorio_items ) ) . ' projects on film</p><p class="work-hint">Hover to preview, open a film for sound</p></div>'
		. '<div class="grid work-grid">' . $vittorio_tiles . '</div></div>'
		. '<dialog class="film" id="film" aria-label="Project film"><button class="film__close" type="button" aria-label="Close the film">&times;</button><video class="film__video" controls playsinline></video></dialog></section>';
}
