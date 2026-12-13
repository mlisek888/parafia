<?php
$data  = get_the_date( 'Y-m-d' );
$tytul = 'Ogłoszenia parafialne — ' . get_the_title() . ' ' . parafia_data( $data );
parafia_toolbar( $tytul, 'ogloszenia-' . $data . '.pdf' );
?>
<article class="post pdf-area" id="ogl-<?php the_ID(); ?>">
	<?php parafia_pdf_head(); ?>
	<time datetime="<?php echo esc_attr( $data ); ?>"><?php echo esc_html( parafia_data( $data ) ); ?></time>
	<h2><a href="<?php the_permalink(); ?>" style="color:inherit;text-decoration:none"><?php the_title(); ?></a></h2>
	<div class="entry"><?php the_content(); ?></div>
</article>
