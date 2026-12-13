<?php
get_header();
parafia_page_head( 'Ogłoszenia parafialne', 'Ogłoszenia duszpasterskie na kolejne niedziele.' );
?>
<section class="section">
	<div class="container prose">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'parts/ogloszenie' ); ?>
			<?php endwhile; ?>
			<nav class="pagination" aria-label="Starsze ogłoszenia">
				<?php echo paginate_links( array( 'prev_text' => '« Nowsze', 'next_text' => 'Starsze »' ) ); // phpcs:ignore ?>
			</nav>
		<?php else : ?>
			<p>Brak ogłoszeń.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
