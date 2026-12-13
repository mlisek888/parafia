<?php
/**
 * Formularz intencji: tydzień → 7 dni, w każdym miejsce i lista intencji.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function parafia_miejsca() {
	return array( 'kościół parafialny', 'kościół przedpogrzebowy' );
}

/** Tytuł tygodnia, np. „14–20 grudnia 2026” */
function parafia_tydzien_tytul( $od ) {
	$a = strtotime( $od );
	$b = $a + 6 * DAY_IN_SECONDS;
	$mies = array( '', 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia' );
	if ( gmdate( 'n', $a ) === gmdate( 'n', $b ) ) {
		return gmdate( 'j', $a ) . '–' . gmdate( 'j', $b ) . ' ' . $mies[ (int) gmdate( 'n', $b ) ] . ' ' . gmdate( 'Y', $b );
	}
	return gmdate( 'j', $a ) . ' ' . $mies[ (int) gmdate( 'n', $a ) ] . ' – ' . gmdate( 'j', $b ) . ' ' . $mies[ (int) gmdate( 'n', $b ) ] . ' ' . gmdate( 'Y', $b );
}

/** Dni tygodnia z zapisanymi danymi */
function parafia_intencje_dni( $post_id ) {
	$od  = get_post_meta( $post_id, '_tydzien_od', true );
	$dni = get_post_meta( $post_id, '_dni', true );
	if ( ! $od ) {
		return array();
	}
	$out = array();
	for ( $i = 0; $i < 7; $i++ ) {
		$data  = gmdate( 'Y-m-d', strtotime( $od ) + $i * DAY_IN_SECONDS );
		$d     = ( is_array( $dni ) && isset( $dni[ $i ] ) ) ? $dni[ $i ] : array();
		$out[] = array(
			'data'   => $data,
			'swieto' => isset( $d['swieto'] ) ? $d['swieto'] : '',
			'miejsce'=> isset( $d['miejsce'] ) ? $d['miejsce'] : '',
			'wpisy'  => isset( $d['wpisy'] ) ? $d['wpisy'] : '',
		);
	}
	return $out;
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'parafia_intencje', 'Intencje na tydzień', 'parafia_intencje_box', 'intencje', 'normal', 'high' );
} );

function parafia_intencje_box( $post ) {
	wp_nonce_field( 'parafia_intencje', 'parafia_intencje_nonce' );
	$od = get_post_meta( $post->ID, '_tydzien_od', true );
	if ( ! $od ) {
		// domyślnie najbliższy poniedziałek
		$od = gmdate( 'Y-m-d', strtotime( 'next monday', current_time( 'timestamp' ) ) );
	}
	$dni = get_post_meta( $post->ID, '_dni', true );
	$nazwy = array( 'Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek', 'Sobota', 'Niedziela' );
	?>
	<style>
		.pi-dzien{border:1px solid #dcdcde;border-radius:6px;padding:12px 14px;margin:0 0 12px;background:#fff}
		.pi-dzien h3{margin:0 0 8px;font-size:14px}
		.pi-row{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:8px}
		.pi-row label{font-weight:600;display:block;margin-bottom:3px}
		.pi-row > div{flex:1;min-width:220px}
		.pi-dzien textarea{width:100%;font-family:monospace}
	</style>
	<p>
		<label for="pi_od"><strong>Poniedziałek tygodnia:</strong></label>
		<input type="date" id="pi_od" name="pi_od" value="<?php echo esc_attr( $od ); ?>">
		<span class="description">Daty dni ustawią się same.</span>
	</p>
	<p class="description">W polu „Intencje” każda Msza w osobnej linii: <code>godzina | intencja</code>, np. <code>17:00 | + Jana Kowalskiego w 1 r. śm.</code>. Druga Msza tego dnia: <code>II | …</code>. Pogrubienie: <code>&lt;strong&gt;RORATY&lt;/strong&gt;</code>.</p>
	<datalist id="pi_miejsca">
		<?php foreach ( parafia_miejsca() as $m ) : ?>
			<option value="<?php echo esc_attr( $m ); ?>">
		<?php endforeach; ?>
	</datalist>
	<?php for ( $i = 0; $i < 7; $i++ ) :
		$d = ( is_array( $dni ) && isset( $dni[ $i ] ) ) ? $dni[ $i ] : array( 'swieto' => '', 'miejsce' => '', 'wpisy' => '' );
		?>
		<div class="pi-dzien">
			<h3><span><?php echo esc_html( $nazwy[ $i ] ); ?></span> <span class="pi-data" data-i="<?php echo (int) $i; ?>"></span></h3>
			<div class="pi-row">
				<div>
					<label>Święto / wspomnienie (opcjonalnie)</label>
					<input type="text" class="widefat" name="pi_dni[<?php echo (int) $i; ?>][swieto]" value="<?php echo esc_attr( $d['swieto'] ); ?>" placeholder="np. św. Jana od Krzyża">
				</div>
				<div>
					<label>Kościół</label>
					<input type="text" class="widefat" list="pi_miejsca" name="pi_dni[<?php echo (int) $i; ?>][miejsce]" value="<?php echo esc_attr( $d['miejsce'] ); ?>" placeholder="kościół parafialny">
				</div>
			</div>
			<label><strong>Intencje</strong></label>
			<textarea rows="4" name="pi_dni[<?php echo (int) $i; ?>][wpisy]"><?php echo esc_textarea( $d['wpisy'] ); ?></textarea>
		</div>
	<?php endfor; ?>
	<script>
	(function(){
		var od=document.getElementById('pi_od');
		var mies=['stycznia','lutego','marca','kwietnia','maja','czerwca','lipca','sierpnia','września','października','listopada','grudnia'];
		function upd(){
			if(!od.value) return;
			var p=od.value.split('-'), base=new Date(Date.UTC(+p[0],+p[1]-1,+p[2]));
			document.querySelectorAll('.pi-data').forEach(function(el){
				var d=new Date(base.getTime()+(+el.dataset.i)*86400000);
				el.textContent='— '+d.getUTCDate()+' '+mies[d.getUTCMonth()];
			});
		}
		od.addEventListener('change',upd); upd();
	})();
	</script>
	<?php
}

add_action( 'save_post_intencje', function ( $post_id ) {
	if ( ! isset( $_POST['parafia_intencje_nonce'] ) || ! wp_verify_nonce( $_POST['parafia_intencje_nonce'], 'parafia_intencje' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$od = isset( $_POST['pi_od'] ) ? sanitize_text_field( wp_unslash( $_POST['pi_od'] ) ) : '';
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $od ) ) {
		update_post_meta( $post_id, '_tydzien_od', $od );
	}
	$dni = array();
	$in  = isset( $_POST['pi_dni'] ) ? (array) wp_unslash( $_POST['pi_dni'] ) : array();
	for ( $i = 0; $i < 7; $i++ ) {
		$d       = isset( $in[ $i ] ) ? (array) $in[ $i ] : array();
		$dni[ $i ] = array(
			'swieto'  => isset( $d['swieto'] ) ? sanitize_text_field( $d['swieto'] ) : '',
			'miejsce' => isset( $d['miejsce'] ) ? sanitize_text_field( $d['miejsce'] ) : '',
			'wpisy'   => isset( $d['wpisy'] ) ? parafia_kses( $d['wpisy'] ) : '',
		);
	}
	update_post_meta( $post_id, '_dni', $dni );
} );

/** Tytuł i adres tworzą się same z daty tygodnia */
add_filter( 'wp_insert_post_data', function ( $data, $postarr ) {
	if ( 'intencje' !== $data['post_type'] || empty( $_POST['pi_od'] ) ) {
		return $data;
	}
	$od = sanitize_text_field( wp_unslash( $_POST['pi_od'] ) );
	if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $od ) ) {
		$data['post_title'] = 'Intencje mszalne ' . parafia_tydzien_tytul( $od );
		$data['post_name']  = 'tydzien-' . $od;
	}
	return $data;
}, 10, 2 );

/** Tabela intencji na stronie */
function parafia_intencje_tabela( $post_id ) {
	$dni = parafia_intencje_dni( $post_id );
	if ( ! $dni ) {
		return;
	}
	echo '<div class="table-wrap"><table><thead><tr><th>Godzina</th><th>Intencja</th></tr></thead><tbody>';
	foreach ( $dni as $d ) {
		$wiersze = parafia_wiersze( $d['wpisy'] );
		if ( ! $wiersze && ! $d['swieto'] ) {
			continue;
		}
		$label = parafia_data( $d['data'], true );
		$label = preg_replace( '/ \d{4}$/', '', $label );
		if ( $d['swieto'] ) {
			$label .= ' — ' . $d['swieto'];
		}
		echo '<tr class="day"><td colspan="2"><time datetime="' . esc_attr( $d['data'] ) . '">' . esc_html( $label ) . '</time>';
		if ( $d['miejsce'] ) {
			echo ' <span class="place">· ' . esc_html( $d['miejsce'] ) . '</span>';
		}
		echo '</td></tr>';
		foreach ( $wiersze as $w ) {
			echo '<tr><td class="hour">' . esc_html( $w[0] ) . '</td><td>' . parafia_kses( $w[1] ) . '</td></tr>';
		}
	}
	echo '</tbody></table></div>';
}
