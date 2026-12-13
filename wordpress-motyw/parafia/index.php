<?php
get_header();
parafia_page_head( is_404() ? 'Nie znaleziono strony' : wp_get_document_title() );
?>
<section class="section">
	<div class="container prose entry">
		<?php if ( is_404() ) : ?>
			<p>Takiej strony nie ma. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Wróć na stronę główną</a>.</p>
		<?php elseif ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="post">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Brak treści.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
