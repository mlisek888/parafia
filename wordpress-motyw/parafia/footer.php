</main>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<h3>Parafia Rzymskokatolicka pw. Wniebowzięcia NMP</h3>
				<p><?php echo esc_html( parafia_opt( 'adres' ) ); ?><br>Dekanat <?php echo esc_html( parafia_opt( 'dekanat' ) ); ?>, diecezja kaliska</p>
			</div>
			<div>
				<h3>Kontakt</h3>
				<ul>
					<li>tel. <a href="<?php echo esc_attr( parafia_tel_href( parafia_opt( 'telefon' ) ) ); ?>"><?php echo esc_html( parafia_opt( 'telefon' ) ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( parafia_opt( 'email' ) ); ?>"><?php echo esc_html( parafia_opt( 'email' ) ); ?></a></li>
					<?php $k = get_page_by_path( 'kontakt' ); if ( $k ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $k ) ); ?>">Biuro parafialne</a></li>
					<?php endif; ?>
				</ul>
			</div>
			<div>
				<h3>Na skróty</h3>
				<ul>
					<li><a href="https://diecezja.kalisz.pl" rel="noopener">Diecezja Kaliska</a></li>
					<li><a href="https://sulmierzyce.pl" rel="noopener">Urząd Miejski w Sulmierzycach</a></li>
					<li><a href="https://www.vatican.va/content/vatican/pl.html" rel="noopener">Stolica Apostolska</a></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Parafia pw. Wniebowzięcia NMP w Sulmierzycach</span>
			<span><?php echo esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ); ?></span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
