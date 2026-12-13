<?php
get_header();
parafia_page_head( 'Intencje mszalne', 'Intencje Mszy Świętych na bieżący tydzień.' );
?>
<section class="section">
	<div class="container">
		<?php
		// Bieżący tydzień: najnowszy, który zaczyna się najpóźniej jutro (w niedzielę widać już następny).
		$jutro    = gmdate( 'Y-m-d', current_time( 'timestamp' ) + DAY_IN_SECONDS );
		$wszystkie = get_posts( array(
			'post_type'   => 'intencje',
			'numberposts' => 12,
			'meta_key'    => '_tydzien_od',
			'orderby'     => 'meta_value',
			'order'       => 'DESC',
		) );
		$biezacy = null;
		foreach ( $wszystkie as $w ) {
			if ( get_post_meta( $w->ID, '_tydzien_od', true ) <= $jutro ) {
				$biezacy = $w;
				break;
			}
		}
		if ( ! $biezacy && $wszystkie ) {
			$biezacy = end( $wszystkie );
		}
		?>
		<?php if ( $biezacy ) : ?>
			<?php
			global $post;
			$post = $biezacy; // phpcs:ignore
			setup_postdata( $post );
			get_template_part( 'parts/intencje' );
			wp_reset_postdata();
			$starsze = array_filter( $wszystkie, function ( $w ) use ( $biezacy ) {
				return $w->ID !== $biezacy->ID;
			} );
			?>
			<?php
			if ( $starsze ) :
				?>
				<h2 style="margin-top:3rem">Inne tygodnie</h2>
				<div>
					<?php foreach ( $starsze as $s ) : ?>
						<a class="post-list-item" href="<?php echo esc_url( get_permalink( $s ) ); ?>"><h3><?php echo esc_html( get_the_title( $s ) ); ?></h3></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		<?php else : ?>
			<p>Brak intencji.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
