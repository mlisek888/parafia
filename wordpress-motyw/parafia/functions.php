<?php
/**
 * Motyw: Parafia Sulmierzyce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PARAFIA_VER', '1.1.0' );

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/intencje.php';
require_once __DIR__ . '/inc/import.php';

/* -------------------------------------------------------------------------
 * Podstawy motywu
 * ---------------------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_post_type_support( 'page', 'excerpt' );
	register_nav_menus( array( 'glowne' => 'Menu główne' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'parafia', get_stylesheet_uri(), array(), PARAFIA_VER );
	wp_enqueue_script( 'parafia', get_template_directory_uri() . '/assets/js/main.js', array(), PARAFIA_VER, true );
	wp_localize_script( 'parafia', 'PARAFIA', array(
		'html2pdf' => 'https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.2/dist/html2pdf.bundle.min.js',
	) );
} );

add_action( 'wp_head', function () {
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<meta name="theme-color" content="#1e3256">' . "\n";
} );

/* -------------------------------------------------------------------------
 * Typy treści: Ogłoszenia i Intencje
 * ---------------------------------------------------------------------- */
add_action( 'init', function () {
	register_post_type( 'ogloszenia', array(
		'labels'        => array(
			'name'               => 'Ogłoszenia',
			'singular_name'      => 'Ogłoszenia',
			'menu_name'          => 'Ogłoszenia',
			'add_new'            => 'Dodaj ogłoszenia',
			'add_new_item'       => 'Dodaj ogłoszenia parafialne',
			'edit_item'          => 'Edytuj ogłoszenia',
			'new_item'           => 'Nowe ogłoszenia',
			'view_item'          => 'Zobacz ogłoszenia',
			'search_items'       => 'Szukaj ogłoszeń',
			'not_found'          => 'Brak ogłoszeń',
			'all_items'          => 'Wszystkie ogłoszenia',
		),
		'public'        => true,
		'has_archive'   => 'ogloszenia',
		'rewrite'       => array( 'slug' => 'ogloszenia', 'with_front' => false ),
		'menu_icon'     => 'dashicons-megaphone',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'revisions' ),
		'show_in_rest'  => true,
		'template'      => array(
			array( 'core/list', array( 'ordered' => true ), array(
				array( 'core/list-item', array( 'placeholder' => 'Pierwsze ogłoszenie…' ) ),
			) ),
		),
	) );

	register_post_type( 'intencje', array(
		'labels'        => array(
			'name'               => 'Intencje mszalne',
			'singular_name'      => 'Intencje',
			'menu_name'          => 'Intencje',
			'add_new'            => 'Dodaj tydzień',
			'add_new_item'       => 'Dodaj intencje na tydzień',
			'edit_item'          => 'Edytuj intencje',
			'view_item'          => 'Zobacz intencje',
			'not_found'          => 'Brak intencji',
			'all_items'          => 'Wszystkie tygodnie',
		),
		'public'        => true,
		'has_archive'   => 'intencje',
		'rewrite'       => array( 'slug' => 'intencje', 'with_front' => false ),
		'menu_icon'     => 'dashicons-book-alt',
		'menu_position' => 6,
		'supports'      => array( 'revisions' ),
		'show_in_rest'  => false,
	) );
} );

/* Archiwa: najnowsze ogłoszenia, intencje od najnowszego tygodnia */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'ogloszenia' ) ) {
		$q->set( 'posts_per_page', 4 );
	}
} );

/* Lista „Wszystkie tygodnie” w panelu: kolumna z datą tygodnia */
add_filter( 'manage_intencje_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['tydzien'] = 'Tydzień od';
		}
	}
	return $new;
} );
add_action( 'manage_intencje_posts_custom_column', function ( $col, $post_id ) {
	if ( 'tydzien' === $col ) {
		$d = get_post_meta( $post_id, '_tydzien_od', true );
		echo $d ? esc_html( parafia_data( $d ) ) : '—';
	}
}, 10, 2 );

/* Redaktorzy (rola „Redaktor”) mogą zarządzać menu, ale nie wyglądem motywu */
add_action( 'admin_init', function () {
	$role = get_role( 'editor' );
	if ( $role && ! $role->has_cap( 'parafia_ustawienia' ) ) {
		$role->add_cap( 'parafia_ustawienia' );
	}
	$admin = get_role( 'administrator' );
	if ( $admin && ! $admin->has_cap( 'parafia_ustawienia' ) ) {
		$admin->add_cap( 'parafia_ustawienia' );
	}
} );

/* Panel: prostszy pulpit dla redaktorów */
add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'parafia_start', 'Parafia — szybkie akcje', function () {
		echo '<p style="display:flex;gap:.5rem;flex-wrap:wrap">';
		echo '<a class="button button-primary" href="' . esc_url( admin_url( 'post-new.php?post_type=ogloszenia' ) ) . '">Dodaj ogłoszenia</a>';
		echo '<a class="button button-primary" href="' . esc_url( admin_url( 'post-new.php?post_type=intencje' ) ) . '">Dodaj intencje na tydzień</a>';
		echo '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=parafia-ustawienia' ) ) . '">Godziny Mszy i biura</a>';
		echo '</p><p>Ogłoszenia: wpisz tytuł (np. „IV Niedziela Adwentu”), a w treści listę punktów. Data publikacji to data niedzieli.<br>Intencje: wybierz poniedziałek tygodnia, a formularz sam rozpisze dni.</p>';
	} );
} );

/* Prostszy panel: bez wpisów blogowych i komentarzy dla redaktorów */
add_action( 'admin_menu', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		remove_menu_page( 'edit.php' );
		remove_menu_page( 'edit-comments.php' );
		remove_menu_page( 'tools.php' );
	}
}, 99 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );
