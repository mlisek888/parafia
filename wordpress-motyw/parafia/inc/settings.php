<?php
/**
 * Panel „Ustawienia parafii”: godziny Mszy, biuro, dane kontaktowe.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function parafia_domyslne() {
	return array(
		'adres'           => 'ul. Nowa 12, 63-750 Sulmierzyce',
		'telefon'         => '62 722 32 10',
		'email'           => 'sulmierzyce@diec.pl',
		'proboszcz'       => 'ks. Jan Wolniak',
		'konto'           => '88 8410 1013 0100 1239 2000 0001',
		'dekanat'         => 'zdunowski',
		'msze_niedziela'  => "8:00 | kościół parafialny\n10:00 | kościół parafialny\n11:30 | kościół parafialny\n16:00 | kościół parafialny",
		'msze_sobota'     => '18:00 | kościół parafialny',
		'msze_powszednie' => "17:00 | poniedziałek – czwartek\n15:30 | piątek",
		'msze_dopisek'    => 'W tym tygodniu Msze w dni powszednie w kościele przedpogrzebowym.',
		'msze_uwaga'      => 'Porządek Mszy na tydzień 14–20 grudnia 2026 r.',
		'biuro'           => "Poniedziałek, wtorek, środa | po Mszy wieczornej\nSobota | 9:00–10:00",
		'pasek'           => 'Wersja testowa strony parafii — w przygotowaniu.',
	);
}

function parafia_pola() {
	return array(
		'Msze Święte'      => array(
			'msze_niedziela'  => array( 'Niedziela', 'textarea', 'Każda Msza w osobnej linii: godzina | opis, np. „8:00 | kościół parafialny”.' ),
			'msze_sobota'     => array( 'Sobota', 'textarea', '' ),
			'msze_powszednie' => array( 'Dni powszednie', 'textarea', '' ),
			'msze_dopisek'    => array( 'Dopisek pod dniami powszednimi', 'text', 'Np. w którym kościele są Msze w tym tygodniu. Puste = brak.' ),
			'msze_uwaga'      => array( 'Uwaga pod godzinami Mszy', 'text', 'Puste = brak.' ),
		),
		'Biuro parafialne' => array(
			'biuro' => array( 'Godziny biura', 'textarea', 'Każdy dzień w osobnej linii: dni | godziny, np. „Sobota | 9:00–10:00”.' ),
		),
		'Dane parafii'     => array(
			'adres'     => array( 'Adres', 'text', '' ),
			'telefon'   => array( 'Telefon', 'text', '' ),
			'email'     => array( 'E-mail', 'text', '' ),
			'proboszcz' => array( 'Proboszcz', 'text', '' ),
			'dekanat'   => array( 'Dekanat', 'text', '' ),
			'konto'     => array( 'Numer konta parafii', 'text', '' ),
		),
		'Strona'           => array(
			'pasek' => array( 'Pasek informacyjny na górze strony', 'text', 'Np. „Wersja testowa”. Wpisz „-” (minus), żeby go ukryć.' ),
		),
	);
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Ustawienia parafii', 'Godziny i dane', 'parafia_ustawienia', 'parafia-ustawienia', 'parafia_ustawienia_strona', 'dashicons-clock', 4 );
} );

function parafia_ustawienia_strona() {
	if ( ! current_user_can( 'parafia_ustawienia' ) ) {
		wp_die( 'Brak uprawnień.' );
	}
	if ( isset( $_POST['parafia_zapisz'] ) && check_admin_referer( 'parafia_ustawienia' ) ) {
		$o = array();
		foreach ( parafia_pola() as $grupa ) {
			foreach ( $grupa as $k => $def ) {
				$v       = isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '';
				$o[ $k ] = 'textarea' === $def[1] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v );
			}
		}
		update_option( 'parafia_opcje', $o );
		echo '<div class="notice notice-success is-dismissible"><p>Zapisano.</p></div>';
	}
	$opts = wp_parse_args( get_option( 'parafia_opcje', array() ), parafia_domyslne() );
	?>
	<div class="wrap">
		<h1>Godziny Mszy, biuro i dane parafii</h1>
		<p>Zmiany od razu pojawią się na stronie głównej i w zakładce Kontakt.</p>
		<form method="post">
			<?php wp_nonce_field( 'parafia_ustawienia' ); ?>
			<?php foreach ( parafia_pola() as $nazwa => $grupa ) : ?>
				<h2><?php echo esc_html( $nazwa ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $grupa as $k => $def ) : ?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $def[0] ); ?></label></th>
							<td>
								<?php if ( 'textarea' === $def[1] ) : ?>
									<textarea id="<?php echo esc_attr( $k ); ?>" name="<?php echo esc_attr( $k ); ?>" rows="5" class="large-text code"><?php echo esc_textarea( $opts[ $k ] ); ?></textarea>
								<?php else : ?>
									<input type="text" id="<?php echo esc_attr( $k ); ?>" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $opts[ $k ] ); ?>" class="large-text">
								<?php endif; ?>
								<?php if ( $def[2] ) : ?>
									<p class="description"><?php echo esc_html( $def[2] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<p class="submit"><button type="submit" name="parafia_zapisz" class="button button-primary">Zapisz zmiany</button></p>
		</form>
	</div>
	<?php
}

/** Pasek informacyjny: „-” ukrywa */
function parafia_pasek() {
	$o = get_option( 'parafia_opcje', array() );
	$p = isset( $o['pasek'] ) ? $o['pasek'] : parafia_domyslne()['pasek'];
	return ( '-' === trim( $p ) ) ? '' : $p;
}
