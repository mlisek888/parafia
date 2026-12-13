<?php
$od    = get_post_meta( get_the_ID(), '_tydzien_od', true );
$tytul = get_the_title() . ' — Parafia Sulmierzyce';
parafia_toolbar( $tytul, 'intencje-' . $od . '.pdf' );
?>
<div class="pdf-area">
	<?php parafia_pdf_head(); ?>
	<h2 style="margin-bottom:1rem"><?php echo esc_html( $od ? parafia_tydzien_tytul( $od ) : get_the_title() ); ?></h2>
	<?php parafia_intencje_tabela( get_the_ID() ); ?>
</div>
<p class="note">„II” oznacza drugą Mszę Świętą danego dnia. Intencje można zamawiać w biurze parafialnym lub w zakrystii.</p>
