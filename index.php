<?php defined('ABSPATH') || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
} else {
    do_action( 'wp_body_open' );
}
cr_part('header');
$slug = is_front_page() ? 'home' : (is_page() ? cr_slug(get_queried_object_id()) : '');
if (is_singular() && post_password_required()) {
    echo get_the_password_form();
} elseif (isset(cr_pages()[$slug])) {
    cr_part($slug);
} elseif (is_404()) {
    echo '<section><h2>Seite nicht gefunden</h2><a href="'.esc_url(home_url('/')).'">Zur Startseite</a></section>';
} else {
    while (have_posts()) {
        the_post();
        echo '<section>';
        the_title('<h2>','</h2>');
        the_content();
        echo '</section>';
    }
}
cr_part('footer');
wp_footer();
?>
</body></html>
