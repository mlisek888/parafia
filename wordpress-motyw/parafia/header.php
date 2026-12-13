<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#tresc">Przejdź do treści</a>
<?php $pasek = parafia_pasek(); if ( $pasek ) : ?>
	<div class="test-bar"><?php echo esc_html( $pasek ); ?></div>
<?php endif; ?>
<header class="site-header">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo file_get_contents( get_template_directory() . '/inc/logo.svg' ); // phpcs:ignore ?>
			<span class="brand-text"><strong>Parafia Wniebowzięcia NMP</strong><span>Sulmierzyce · diecezja kaliska</span></span>
		</a>
		<button class="nav-toggle" aria-expanded="false" aria-controls="menu">Menu</button>
		<nav class="nav" id="menu" aria-label="Menu główne">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'glowne',
				'container'      => false,
				'depth'          => 1,
				'fallback_cb'    => 'parafia_menu_zapasowe',
			) );
			?>
		</nav>
	</div>
</header>
<main id="tresc">
