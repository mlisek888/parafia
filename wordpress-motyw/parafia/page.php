<?php
get_header();
while ( have_posts() ) :
	the_post();
	parafia_page_head( get_the_title(), has_excerpt() ? get_the_excerpt() : '' );
	?>
	<section class="section">
		<div class="container entry">
			<?php the_content(); ?>
		</div>
	</section>
	<?php
endwhile;
get_footer();
