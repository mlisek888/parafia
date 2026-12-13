<?php
/**
 * Przy pierwszym włączeniu motywu: zdjęcia, podstrony, menu,
 * pierwsze ogłoszenia i intencje (z wersji testowej strony).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_switch_theme', 'parafia_import' );

function parafia_import() {
	if ( get_option( 'parafia_import_zrobiony' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';

	/* --- Zdjęcia do biblioteki mediów --- */
	$zdjecia = array(
		'fasada.jpg'                  => 'Fasada kościoła Wniebowzięcia NMP w Sulmierzycach z wieżą zwieńczoną cebulastą kopułą',
		'kosciol-od-tylu.jpg'         => 'Kościół od strony prezbiterium, z figurą Matki Bożej w niszy',
		'kosciol-bok.jpg'             => 'Kościół od strony południowej, z wieżą i sygnaturką nad prezbiterium',
		'wnetrze.jpg'                 => 'Wnętrze kościoła — nawa główna i ołtarz główny',
		'pomnik-sw-floriana.jpg'      => 'Figura św. Floriana — W 100 rocznicę spalenia i odbudowy kościoła 1878–1978',
		'kosciol-przedpogrzebowy.jpg' => 'Kościół Najświętszego Serca Pana Jezusa (przedpogrzebowy)',
	);
	$ids  = array();
	$urls = array();
	foreach ( $zdjecia as $plik => $alt ) {
		$src = get_template_directory() . '/assets/img/' . $plik;
		if ( ! file_exists( $src ) ) {
			continue;
		}
		$up = wp_upload_bits( $plik, null, file_get_contents( $src ) ); // phpcs:ignore
		if ( ! empty( $up['error'] ) ) {
			continue;
		}
		$id = wp_insert_attachment( array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		), $up['file'] );
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		$ids[ $plik ]  = $id;
		$urls[ $plik ] = wp_get_attachment_url( $id );
	}
	update_option( 'parafia_zdjecie_hero', isset( $ids['fasada.jpg'] ) ? $ids['fasada.jpg'] : 0 );

	$tresc = function ( $nazwa ) use ( $urls ) {
		$html = file_get_contents( get_template_directory() . '/inc/content/' . $nazwa ); // phpcs:ignore
		return preg_replace_callback( '/\{\{IMG:([^}]+)\}\}/', function ( $m ) use ( $urls ) {
			return isset( $urls[ $m[1] ] ) ? $urls[ $m[1] ] : '';
		}, $html );
	};

	/* --- Podstrony --- */
	$strony = array(
		'strona-glowna' => array( 'Strona główna', '<h2>Zabytek z cebulastą wieżą</h2>
<p>Murowany, trzynawowy kościół z 40-metrową wieżą zwieńczoną cebulastą kopułą. Odbudowany w stylu neobarokowym po pożarze z XIX wieku, konsekrowany w 1895 roku przez abp. Floriana Stablewskiego.</p>
<p>W ołtarzu głównym znajduje się kopia cudownego obrazu Matki Bożej Szkaplerznej z Borku Wielkopolskiego. Kościół jest wpisany do rejestru zabytków.</p>', '' ),
		'sakramenty'    => array( 'Sakramenty', $tresc( 'sakramenty.html' ), 'Informacje dla osób przygotowujących się do przyjęcia sakramentów. Szczegóły zawsze warto potwierdzić w biurze parafialnym.' ),
		'historia'      => array( 'Historia parafii i kościoła', $tresc( 'historia.html' ), 'Kościół pw. Wniebowzięcia NMP w Sulmierzycach — zabytek wpisany do rejestru zabytków pod nr 1070/A (1 kwietnia 1970 r.).' ),
		'cmentarze'     => array( 'Cmentarze parafialne', $tresc( 'cmentarze.html' ), 'Parafia opiekuje się dwoma cmentarzami w Sulmierzycach.' ),
		'kontakt'       => array( 'Kontakt i dojazd', '<p>Kościół stoi przy ul. Nowej 12 w Sulmierzycach. Wejście jest przystosowane dla osób z niepełnosprawnościami.</p>', 'Biuro parafialne, dane kontaktowe i dojazd do kościoła.' ),
	);
	$page_ids = array();
	foreach ( $strony as $slug => $s ) {
		$istn = get_page_by_path( $slug );
		if ( $istn ) {
			$page_ids[ $slug ] = $istn->ID;
			continue;
		}
		$page_ids[ $slug ] = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $s[0],
			'post_content' => $s[1],
			'post_excerpt' => $s[2],
		) );
	}
	if ( isset( $ids['kosciol-od-tylu.jpg'] ) ) {
		set_post_thumbnail( $page_ids['strona-glowna'], $ids['kosciol-od-tylu.jpg'] );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_ids['strona-glowna'] );

	/* --- Ogłoszenia --- */
	if ( ! get_posts( array( 'post_type' => 'ogloszenia', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		wp_insert_post( array(
			'post_type'     => 'ogloszenia',
			'post_status'   => 'publish',
			'post_title'    => 'III Niedziela Adwentu',
			'post_name'     => '2026-12-13-iii-niedziela-adwentu',
			'post_date'     => '2026-12-13 08:00:00',
			'post_content'  => $tresc( 'ogloszenie.html' ),
		) );
	}

	/* --- Intencje --- */
	if ( ! get_posts( array( 'post_type' => 'intencje', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		$P   = 'kościół przedpogrzebowy';
		$K   = 'kościół parafialny';
		$dni = array(
			array( 'św. Jana od Krzyża', $P, "17:00 | ++ Romana Rychlaka, Jerzego, Michała Szymańskich, Arkadiusza Bednarskiego ++ Rychlaków, Winnych, Młynarzy\nII | + Lechosława Koniecznego w 6 r. śm." ),
			array( '', $P, "17:00 | <strong>RORATY</strong> Za zmarłych\nII | ++ Andrzeja Orlikowskiego w 2 r. śm., Bożenę, Wernera Orlikowskich, Pawła Sobczaka ++ Sobczaków i Gibasiewiczów" ),
			array( '', $P, "17:00 | + Alicję Kokot i Anielę Kaleta w r. śm. ++ Kokotów, Kaletów, Zakowiczów\nII | + Genowefę Kalak w 1 r. śm. i + Mariana Kalaka" ),
			array( '', $P, '17:00 | <strong>RORATY</strong> + Marię Jamry (od współpracowników córki z firmy Deftrans)' ),
			array( '', $P, '15:30 | ++ Kazimierza, Wacława w r. śm., Bernarda, Kazimierę Matyba, Wandę, Teresę w r. śm., Wiktorię, Jana Zbawionych, Franciszka, Kazimierę Brodala' ),
			array( '', $K, '18:00 | + Jerzego w 11 r. śm. i Mirosławę Gibasiewicz, Annę, Adama Łatów, Helenę Dudkiewicz ++ Gibasiewiczów, Łatów, Kokotów' ),
			array( 'IV Niedziela Adwentu', $K, "8:00 | W 25 r. śm. Janusza Olejnika ++ Olejników i Stępniewiczów\n10:00 | + Zbigniewa Ratajczyka ++ Ratajczyków i Chudych\n11:30 | <strong>RORATY</strong> Z okazji 18. rocznicy urodzin Dominika z podziękowaniem Bogu za otrzymane łaski z prośbą o bł. Boże i opiekę MB Sulmierskiej<br><em>Chrzest — Ignacy Chmielarz</em>\n16:00 | + Czesława Czyża" ),
		);
		$meta = array();
		foreach ( $dni as $i => $d ) {
			$meta[ $i ] = array( 'swieto' => $d[0], 'miejsce' => $d[1], 'wpisy' => $d[2] );
		}
		$pid = wp_insert_post( array(
			'post_type'   => 'intencje',
			'post_status' => 'publish',
			'post_title'  => 'Intencje mszalne ' . parafia_tydzien_tytul( '2026-12-14' ),
			'post_name'   => 'tydzien-2026-12-14',
			'post_date'   => '2026-12-13 08:00:00',
		) );
		update_post_meta( $pid, '_tydzien_od', '2026-12-14' );
		update_post_meta( $pid, '_dni', $meta );
	}

	/* --- Ustawienia --- */
	if ( ! get_option( 'parafia_opcje' ) ) {
		update_option( 'parafia_opcje', parafia_domyslne() );
	}

	/* --- Menu --- */
	if ( ! wp_get_nav_menu_object( 'Menu główne' ) ) {
		$menu_id = wp_create_nav_menu( 'Menu główne' );
		$poz     = array(
			array( 'Start', home_url( '/' ) ),
			array( 'Ogłoszenia', home_url( '/ogloszenia/' ) ),
			array( 'Intencje', home_url( '/intencje/' ) ),
		);
		foreach ( $poz as $p ) {
			wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $p[0], 'menu-item-url' => $p[1], 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
		}
		foreach ( array( 'sakramenty' => 'Sakramenty', 'historia' => 'Historia', 'cmentarze' => 'Cmentarze', 'kontakt' => 'Kontakt' ) as $slug => $label ) {
			wp_update_nav_menu_item( $menu_id, 0, array(
				'menu-item-title'     => $label,
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page_ids[ $slug ],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			) );
		}
		$loc           = get_theme_mod( 'nav_menu_locations', array() );
		$loc['glowne'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $loc );
	}

	/* Przykładowe treści WordPressa do kosza */
	foreach ( array( array( 'hello-world', 'post' ), array( 'witaj-swiecie', 'post' ), array( 'sample-page', 'page' ), array( 'przykladowa-strona', 'page' ) ) as $x ) {
		$p = get_page_by_path( $x[0], OBJECT, $x[1] );
		if ( $p ) {
			wp_trash_post( $p->ID );
		}
	}
	update_option( 'default_comment_status', 'closed' );

	update_option( 'parafia_import_zrobiony', 1 );
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules();
}
