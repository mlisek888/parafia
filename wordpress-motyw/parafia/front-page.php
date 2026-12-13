<?php
get_header();

$hero_id = (int) get_option( 'parafia_zdjecie_hero' );
$ostatnie = get_posts( array( 'post_type' => 'ogloszenia', 'numberposts' => 1 ) );
$mass = array(
	'Niedziela'      => parafia_wiersze( parafia_opt( 'msze_niedziela' ) ),
	'Sobota'         => parafia_wiersze( parafia_opt( 'msze_sobota' ) ),
	'Dni powszednie' => parafia_wiersze( parafia_opt( 'msze_powszednie' ) ),
);
$kontakt = get_page_by_path( 'kontakt' );
?>
<section class="hero">
	<div class="container hero-inner">
		<div class="hero-text">
			<span class="eyebrow">Sulmierzyce · <?php echo esc_html( preg_replace( '/,.*$/', '', parafia_opt( 'adres' ) ) ); ?></span>
			<h1>Parafia pw. Wniebowzięcia Najświętszej Maryi Panny</h1>
			<p class="lead">Zapraszamy do zabytkowego kościoła parafialnego w Sulmierzycach — wspólnoty modlitwy, sakramentów i spotkania.</p>
			<div class="hero-actions">
				<a class="btn btn-gold" href="#msze">Godziny Mszy Świętych</a>
				<a class="btn btn-ghost" href="<?php echo esc_url( get_post_type_archive_link( 'ogloszenia' ) ); ?>">Ogłoszenia parafialne</a>
			</div>
		</div>
		<?php if ( $hero_id ) : ?>
			<figure class="hero-photo">
				<?php echo wp_get_attachment_image( $hero_id, 'large', false, array( 'loading' => 'eager' ) ); ?>
			</figure>
		<?php endif; ?>
	</div>
</section>

<section class="section" id="msze">
	<div class="container">
		<div class="section-head">
			<div><span class="eyebrow">Porządek nabożeństw</span><h2>Msze Święte</h2></div>
		</div>
		<div class="mass-grid">
			<?php foreach ( $mass as $tytul => $wiersze ) : ?>
				<div class="mass">
					<h3><?php echo esc_html( $tytul ); ?></h3>
					<ul class="times">
						<?php foreach ( $wiersze as $w ) : ?>
							<li><span class="t"><?php echo esc_html( $w[0] ); ?></span><span class="d"><?php echo esc_html( $w[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( 'Dni powszednie' === $tytul && parafia_opt( 'msze_dopisek' ) ) : ?>
						<p style="font-size:.9rem;color:var(--muted);margin:.6rem 0 0"><?php echo esc_html( parafia_opt( 'msze_dopisek' ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( parafia_opt( 'msze_uwaga' ) ) : ?>
			<p class="note"><?php echo esc_html( parafia_opt( 'msze_uwaga' ) ); ?> Intencje — w zakładce <a href="<?php echo esc_url( get_post_type_archive_link( 'intencje' ) ); ?>">Intencje</a>.</p>
		<?php endif; ?>
	</div>
</section>

<section class="section section-alt">
	<div class="container grid-2">
		<div>
			<span class="eyebrow">Ogłoszenia</span>
			<?php if ( $ostatnie ) : $o = $ostatnie[0]; ?>
				<h2><?php echo esc_html( get_the_title( $o ) ); ?></h2>
				<p style="color:var(--muted)"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $o ) ); ?>"><?php echo esc_html( parafia_data( get_the_date( 'Y-m-d', $o ) ) ); ?></time></p>
				<ol style="padding-left:1.2rem">
					<?php foreach ( parafia_skrot_ogloszen( $o, 3 ) as $pkt ) : ?>
						<li><?php echo esc_html( $pkt ); ?></li>
					<?php endforeach; ?>
				</ol>
				<a class="btn btn-line" href="<?php echo esc_url( get_permalink( $o ) ); ?>">Czytaj całość</a>
			<?php else : ?>
				<h2>Ogłoszenia parafialne</h2>
				<p>Wkrótce pojawią się tu ogłoszenia.</p>
			<?php endif; ?>
		</div>
		<div class="card">
			<span class="eyebrow">Biuro parafialne</span>
			<h3>Godziny urzędowania</h3>
			<ul class="times">
				<?php foreach ( parafia_wiersze( parafia_opt( 'biuro' ) ) as $w ) : ?>
					<li><span><?php echo esc_html( $w[0] ); ?></span><span class="d"><?php echo esc_html( $w[1] ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<p style="margin-top:1rem">W sprawach pilnych (np. wezwanie kapłana do chorego) prosimy dzwonić: <a href="<?php echo esc_attr( parafia_tel_href( parafia_opt( 'telefon' ) ) ); ?>"><strong><?php echo esc_html( parafia_opt( 'telefon' ) ); ?></strong></a>.</p>
		</div>
	</div>
</section>

<?php while ( have_posts() ) : the_post(); ?>
	<section class="section">
		<div class="container grid-2" style="align-items:center">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="photo"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="entry">
				<span class="eyebrow">Nasz kościół</span>
				<?php the_content(); ?>
				<?php $h = get_page_by_path( 'historia' ); if ( $h ) : ?>
					<a class="btn btn-line" href="<?php echo esc_url( get_permalink( $h ) ); ?>">Historia parafii</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endwhile; ?>

<section class="section section-alt">
	<div class="container grid-3">
		<?php
		$kafle = array(
			array( 'sakramenty', 'Chrzest i małżeństwo', 'Jakie dokumenty przygotować i kiedy zgłosić się do biura parafialnego.' ),
			array( '', 'Intencje mszalne', 'Intencje na bieżący tydzień i informacja o zamawianiu Mszy.' ),
			array( 'kontakt', 'Dojazd i kontakt', parafia_opt( 'adres' ) . '. Wejście przystosowane dla osób z niepełnosprawnościami.' ),
		);
		foreach ( $kafle as $k ) :
			$url = $k[0] ? ( get_page_by_path( $k[0] ) ? get_permalink( get_page_by_path( $k[0] ) ) : '' ) : get_post_type_archive_link( 'intencje' );
			if ( ! $url ) {
				continue;
			}
			?>
			<a class="card" href="<?php echo esc_url( $url ); ?>" style="text-decoration:none;color:inherit">
				<h3><?php echo esc_html( $k[1] ); ?></h3>
				<p><?php echo esc_html( $k[2] ); ?></p>
			</a>
		<?php endforeach; ?>
	</div>
</section>
<?php
get_footer();
