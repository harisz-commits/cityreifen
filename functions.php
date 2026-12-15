<?php
defined('ABSPATH') || exit;

function cr_pages() {
    return ['home'=>'Home', 'reifen'=>'Reifen', 'felgen'=>'Felgen',
        'reifenreparatur'=>'Reifenreparatur', 'felgenreparatur'=>'Felgenreparatur',
        'reifendepot'=>'Reifendepot', 'kontakt'=>'Kontakt', 'impressum'=>'Impressum'];
}
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', ['style','script','gallery','caption']);
});
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('cityreifen',get_stylesheet_uri(),[], '1.0.0');
    wp_enqueue_script('cityreifen',get_theme_file_uri('site.js'),[], '1.0.0', true);
});
function cr_part($name) {
    if (!isset(cr_pages()[$name]) && !in_array($name,['header','footer'],true)) return;
    $html = file_get_contents(get_theme_file_path('parts/'.$name.'.html'));
    if (is_page() && isset(cr_pages()[$name])) {
        $custom = get_post_meta(get_queried_object_id(),'_cr_template',true);
        if ($custom) $html = wp_kses_post($custom);
    }
    foreach (cr_pages() as $slug=>$title) {
        if ($slug==='home') continue;
        $token = '{{base}}'.$slug.'/';
        if (strpos($html,$token)===false) continue;
        $page=get_page_by_path($slug);
        if ($page) $html=str_replace($token,esc_url(get_permalink($page)),$html);
    }
    echo str_replace(['{{base}}','{{assets}}'],[esc_url(home_url('/')),esc_url(get_theme_file_uri('assets'))],$html);
}
function cr_slug($id) {
    return (int)get_option('page_on_front') === (int)$id ? 'home' : get_post_field('post_name',$id);
}
add_action('add_meta_boxes_page',function ($post) {
    if (!isset(cr_pages()[cr_slug($post->ID)])) return;
    add_meta_box('cr-content','City Reifen – Seiteninhalt',function ($post) {
        $slug=cr_slug($post->ID);
        $html=get_post_meta($post->ID,'_cr_template',true);
        wp_nonce_field('cr-save','cr_verify');
        echo '<p>Im Sport-Theme gilt diese Vorlage. Der bisherige Inhalt im normalen Editor bleibt erhalten. Nur Texte ändern, Platzhalter und HTML stehen lassen. Leeres Feld stellt die Standardvorlage wieder her.</p>';
        echo '<textarea class="widefat code" rows="18" name="cr_content">'.esc_textarea($html ?: file_get_contents(get_theme_file_path('parts/'.$slug.'.html'))).'</textarea>';
    }, 'page','normal','high');
});
add_action('save_post_page',function($id) {
    if (!isset($_POST['cr_verify'],$_POST['cr_content']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cr_verify'])),'cr-save') || !current_user_can('edit_post',$id) || wp_is_post_revision($id) || wp_is_post_autosave($id)) return;
    $slug=cr_slug($id);
    if (!isset(cr_pages()[$slug])) return;
    $value=trim(wp_unslash($_POST['cr_content']));
    $default=trim(file_get_contents(get_theme_file_path('parts/'.$slug.'.html')));
    if (!$value || $value===$default) delete_post_meta($id,'_cr_template');
    else update_post_meta($id,'_cr_template',wp_slash(wp_kses_post($value)));
});
