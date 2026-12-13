<?php /* Plansza dla odwiedzających w trybie „w budowie” */ ?><!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title>Parafia pw. Wniebowzięcia NMP w Sulmierzycach — strona w budowie</title>
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/img/favicon.svg' ); ?>" type="image/svg+xml">
	<link rel="stylesheet" href="<?php echo esc_url( get_stylesheet_uri() . '?v=' . PARAFIA_VER ); ?>">
	<style>
		.wb { min-height: 100vh; display: flex; flex-direction: column; }
		.wb .hero { flex: 0 0 auto; }
		.wb .hero-text { padding: 3.5rem 0; }
		.wb .brand-logo svg { width: 72px; height: 72px; margin-bottom: 1.5rem; }
		.wb main { flex: 1; }
		.wb .contact-line { margin-top: 2rem; font-size: 1.05rem; }
	</style>
</head>
<body class="wb">
	<section class="hero">
		<div class="container">
			<div class="hero-text">
				<div class="brand-logo"><?php echo file_get_contents( get_template_directory() . '/inc/logo.svg' ); // phpcs:ignore ?></div>
				<span class="eyebrow">Strona w budowie</span>
				<h1>Parafia pw. Wniebowzięcia Najświętszej Maryi Panny w Sulmierzycach</h1>
				<p class="lead">Pracujemy nad stroną internetową parafii. Zapraszamy wkrótce.</p>
			</div>
		</div>
	</section>
	<main class="section">
		<div class="container">
			<p class="contact-line" style="margin:0">
				<?php echo esc_html( parafia_opt( 'adres' ) ); ?> · tel. <a href="<?php echo esc_attr( parafia_tel_href( parafia_opt( 'telefon' ) ) ); ?>"><strong><?php echo esc_html( parafia_opt( 'telefon' ) ); ?></strong></a>
			</p>
		</div>
	</main>
	<footer class="site-footer" style="padding:1.5rem 0">
		<div class="container"><div class="footer-bottom" style="margin:0;border:0;padding:0">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Parafia pw. Wniebowzięcia NMP w Sulmierzycach</span>
			<a href="<?php echo esc_url( wp_login_url() ); ?>">Logowanie</a>
		</div></div>
	</footer>
</body>
</html>
