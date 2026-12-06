<?php
/**
 * Souls — fonctions du thème.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SOULS_VERSION', '1.0.0' );

require get_template_directory() . '/inc/demo-souls.php';
require get_template_directory() . '/inc/soul-cpt.php';
require get_template_directory() . '/inc/template-tags.php';

/**
 * Supports du thème + menus.
 */
function souls_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'souls' ),
			'footer'  => __( 'Menu pied de page', 'souls' ),
		)
	);
}
add_action( 'after_setup_theme', 'souls_setup' );

/**
 * Styles & scripts.
 */
function souls_assets() {
	wp_enqueue_style(
		'souls-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;900&family=Josefin+Sans:wght@300;400;600&family=IBM+Plex+Mono:wght@400;500&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'souls-style', get_stylesheet_uri(), array( 'souls-fonts' ), SOULS_VERSION );
	wp_enqueue_script( 'souls-main', get_template_directory_uri() . '/assets/js/main.js', array(), SOULS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'souls_assets' );

/**
 * À l'activation : crée les Âmes de démonstration (si aucune n'existe) et rafraîchit les permaliens.
 */
function souls_on_activate() {
	souls_register_cpt();

	$existing = get_posts(
		array(
			'post_type'      => 'soul',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( empty( $existing ) ) {
		foreach ( souls_demo_data() as $i => $soul ) {
			$abilities = array();
			foreach ( $soul['abilities'] as $ab ) {
				$abilities[] = $ab[0] . ' | ' . $ab[1];
			}

			wp_insert_post(
				array(
					'post_type'    => 'soul',
					'post_status'  => 'publish',
					'post_title'   => $soul['name'],
					'post_name'    => $soul['slug'],
					'post_content' => $soul['lore'],
					'post_excerpt' => $soul['tagline'],
					'menu_order'   => $i,
					'meta_input'   => array(
						'_soul_role'       => $soul['role'],
						'_soul_faction'    => $soul['faction'],
						'_soul_tagline'    => $soul['tagline'],
						'_soul_color'      => $soul['color'],
						'_soul_force'      => $soul['force'],
						'_soul_mobilite'   => $soul['mobilite'],
						'_soul_arcane'     => $soul['arcane'],
						'_soul_difficulte' => $soul['difficulte'],
						'_soul_abilities'  => implode( "\n", $abilities ),
					),
				)
			);
		}
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'souls_on_activate' );

/**
 * Menu de secours si aucun menu n'est assigné.
 */
function souls_fallback_menu() {
	$links = array(
		home_url( '/' )                    => 'Accueil',
		get_post_type_archive_link( 'soul' ) => 'Les Âmes',
		home_url( '/#codex' )              => 'Le Codex',
		home_url( '/#factions' )           => 'Factions',
	);
	echo '<ul class="nav__list">';
	foreach ( $links as $url => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * Archive des Âmes : tout afficher, dans l'ordre défini.
 */
function souls_archive_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'soul' ) ) {
		$query->set( 'posts_per_page', -1 );
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	}
}
add_action( 'pre_get_posts', 'souls_archive_query' );
