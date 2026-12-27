<?php
/**
 * Fallback-Template. Im Normalfall rendert Builderius die Seite selbst.
 *
 * @package builderius-base
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<main style="max-width:48rem;margin:3rem auto;padding:0 1.25rem;font-family:system-ui,sans-serif;line-height:1.6">
<?php
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		printf(
			'<article><h1 style="line-height:1.2">%s</h1><div>%s</div></article>',
			esc_html( get_the_title() ),
			wp_kses_post( apply_filters( 'the_content', get_the_content() ) )
		);
	}
} else {
	echo '<h1>Inhalt nicht gefunden</h1>';
}
?>
</main>
<?php wp_footer(); ?>
</body>
</html>
