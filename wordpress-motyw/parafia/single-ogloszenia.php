<?php
get_header();
parafia_page_head( 'Ogłoszenia parafialne' );
?>
<section class="section">
	<div class="container prose">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'parts/ogloszenie' ); ?>
		<?php endwhile; ?>
		<p><a class="btn btn-line" href="<?php echo esc_url( get_post_type_archive_link( 'ogloszenia' ) ); ?>">Wszystkie ogłoszenia</a></p>
	</div>
</section>
<?php
get_footer();
