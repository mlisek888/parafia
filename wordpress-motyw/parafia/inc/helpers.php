<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Data po polsku: „13 grudnia 2026” */
function parafia_data( $ymd, $z_dniem = false ) {
	$ts = strtotime( $ymd );
	if ( ! $ts ) {
		return '';
	}
	$mies = array( '', 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia' );
	$dni  = array( 'Niedziela', 'Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek', 'Sobota' );
	$txt  = (int) gmdate( 'j', $ts ) . ' ' . $mies[ (int) gmdate( 'n', $ts ) ];
	if ( $z_dniem ) {
		return $dni[ (int) gmdate( 'w', $ts ) ] . ', ' . $txt;
	}
	return $txt . ' ' . gmdate( 'Y', $ts );
}

/** Ustawienie parafii z domyślną wartością */
function parafia_opt( $key, $default = '' ) {
	$o = get_option( 'parafia_opcje', array() );
	if ( is_array( $o ) && array_key_exists( $key, $o ) ) {
		return $o[ $key ];
	}
	$d = parafia_domyslne();
	return isset( $d[ $key ] ) ? $d[ $key ] : $default;
}

/** Wiersze „godzina | opis” z pola tekstowego */
function parafia_wiersze( $txt ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) $txt ) as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( $parts[0], isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

/** Numer telefonu do linku tel: */
function parafia_tel_href( $tel ) {
	$d = preg_replace( '/\D+/', '', $tel );
	if ( strlen( $d ) === 9 ) {
		$d = '48' . $d;
	}
	return 'tel:+' . $d;
}

/** Dozwolony HTML w polach intencji i ustawień */
function parafia_kses( $txt ) {
	return wp_kses( $txt, array(
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'i'      => array(),
		'br'     => array(),
		'a'      => array( 'href' => array() ),
	) );
}

/** Pasek: Pobierz PDF / Drukuj / Udostępnij / Wyślij */
function parafia_toolbar( $tytul, $plik ) {
	$mail = 'mailto:?subject=' . rawurlencode( $tytul );
	?>
	<div class="toolbar" aria-label="Pobierz lub udostępnij">
		<button type="button" class="btn btn-gold" data-action="pdf" data-file="<?php echo esc_attr( $plik ); ?>">Pobierz PDF</button>
		<button type="button" class="btn btn-line" data-action="print">Drukuj</button>
		<button type="button" class="btn btn-line" data-action="share" data-title="<?php echo esc_attr( $tytul ); ?>">Udostępnij</button>
		<a class="btn btn-line" data-action="mail" href="<?php echo esc_url( $mail ); ?>">Wyślij e-mailem</a>
		<span class="toolbar-msg" role="status"></span>
	</div>
	<?php
}

/** Nagłówek do PDF (widoczny tylko w pliku) */
function parafia_pdf_head() {
	?>
	<div class="pdf-head">
		<strong>Parafia pw. Wniebowzięcia NMP w Sulmierzycach</strong>
		<span><?php echo esc_html( parafia_opt( 'adres' ) . ' · tel. ' . parafia_opt( 'telefon' ) ); ?></span>
	</div>
	<?php
}

/** Nagłówek podstrony */
function parafia_page_head( $title, $lead = '' ) {
	?>
	<section class="page-head">
		<div class="container">
			<h1><?php echo esc_html( $title ); ?></h1>
			<?php if ( $lead ) : ?>
				<p><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
}

/** Menu zapasowe, gdy w panelu nie ustawiono menu */
function parafia_menu_zapasowe() {
	$items = array(
		home_url( '/' )                    => 'Start',
		get_post_type_archive_link( 'ogloszenia' ) => 'Ogłoszenia',
		get_post_type_archive_link( 'intencje' )   => 'Intencje',
	);
	foreach ( array( 'sakramenty' => 'Sakramenty', 'historia' => 'Historia', 'cmentarze' => 'Cmentarze', 'kontakt' => 'Kontakt' ) as $slug => $label ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$items[ get_permalink( $p ) ] = $label;
		}
	}
	echo '<ul>';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/** Oznacz aktywną pozycję menu (aria-current) także dla archiwów */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item ) {
	$cur = false;
	if ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) {
		$cur = true;
	}
	foreach ( array( 'ogloszenia', 'intencje' ) as $pt ) {
		if ( ( is_post_type_archive( $pt ) || is_singular( $pt ) ) && untrailingslashit( $item->url ) === untrailingslashit( get_post_type_archive_link( $pt ) ) ) {
			$cur = true;
		}
	}
	if ( $cur ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}, 10, 2 );

/** Pierwsze punkty listy z ogłoszeń (na stronę główną) */
function parafia_skrot_ogloszen( $post, $ile = 3 ) {
	$html = apply_filters( 'the_content', $post->post_content );
	$out  = array();
	if ( preg_match( '/<ol[^>]*>(.*)<\/ol>/s', $html, $m ) ) {
		// tylko punkty najwyższego poziomu
		$depth = 0;
		$buf   = '';
		$tokens = preg_split( '/(<\/?(?:ol|ul|li)[^>]*>)/i', $m[1], -1, PREG_SPLIT_DELIM_CAPTURE );
		foreach ( $tokens as $t ) {
			if ( preg_match( '/^<(ol|ul)/i', $t ) ) {
				$depth++;
				continue;
			}
			if ( preg_match( '/^<\/(ol|ul)/i', $t ) ) {
				$depth--;
				continue;
			}
			if ( 0 === $depth && preg_match( '/^<li/i', $t ) ) {
				$buf = '';
				continue;
			}
			if ( 0 === $depth && preg_match( '/^<\/li/i', $t ) ) {
				$out[] = trim( wp_strip_all_tags( $buf ) );
				continue;
			}
			if ( 0 === $depth ) {
				$buf .= $t;
			}
		}
	}
	return array_slice( array_filter( $out ), 0, $ile );
}
