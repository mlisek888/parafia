<?php
get_header();
parafia_page_head( 'Intencje mszalne' );
?>
<section class="section">
	<div class="container">
		<?php while ( have_posts() ) : the_post(); ?>
			<?php get_template_part( 'parts/intencje' ); ?>
		<?php endwhile; ?>
		<p style="margin-top:1.5rem"><a class="btn btn-line" href="<?php echo esc_url( get_post_type_archive_link( 'intencje' ) ); ?>">Bieżący tydzień</a></p>
	</div>
</section>
<?php
get_footer();
