<?php
get_header();
while ( have_posts() ) :
	the_post();
	parafia_page_head( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	$adres = parafia_opt( 'adres' );
	?>
	<section class="section">
		<div class="container grid-2">
			<div class="card">
				<h3>Parafia Rzymskokatolicka pw. Wniebowzięcia NMP</h3>
				<dl class="contact">
					<dt>Adres</dt><dd><?php echo esc_html( $adres ); ?></dd>
					<dt>Telefon</dt><dd><a href="<?php echo esc_attr( parafia_tel_href( parafia_opt( 'telefon' ) ) ); ?>"><?php echo esc_html( parafia_opt( 'telefon' ) ); ?></a></dd>
					<dt>E-mail</dt><dd><a href="mailto:<?php echo esc_attr( parafia_opt( 'email' ) ); ?>"><?php echo esc_html( parafia_opt( 'email' ) ); ?></a></dd>
					<?php if ( parafia_opt( 'proboszcz' ) ) : ?><dt>Proboszcz</dt><dd><?php echo esc_html( parafia_opt( 'proboszcz' ) ); ?></dd><?php endif; ?>
					<dt>Dekanat</dt><dd><?php echo esc_html( parafia_opt( 'dekanat' ) ); ?></dd>
					<dt>Diecezja</dt><dd>kaliska</dd>
					<?php if ( parafia_opt( 'konto' ) ) : ?><dt>Konto</dt><dd><?php echo esc_html( parafia_opt( 'konto' ) ); ?></dd><?php endif; ?>
				</dl>
			</div>
			<div class="card">
				<h3>Biuro parafialne</h3>
				<ul class="times">
					<?php foreach ( parafia_wiersze( parafia_opt( 'biuro' ) ) as $w ) : ?>
						<li><span><?php echo esc_html( $w[0] ); ?></span><span class="d"><?php echo esc_html( $w[1] ); ?></span></li>
					<?php endforeach; ?>
				</ul>
				<h3 style="margin-top:1.5rem">Dojazd</h3>
				<div class="entry"><?php the_content(); ?></div>
				<p><a class="btn btn-line" href="<?php echo esc_url( 'https://www.openstreetmap.org/search?query=' . rawurlencode( $adres ) ); ?>" rel="noopener">Pokaż na mapie</a></p>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
