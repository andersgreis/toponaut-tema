<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

register_nav_menus(array(
  'hovedmenu' => 'Hovedmenu (venstre side)',
));

add_action('wp_enqueue_scripts', function () {
  $ver = wp_get_theme()->get('Version');
  wp_enqueue_style('toponaut-fonts', 'https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;600&display=swap', array(), null);
  wp_enqueue_style('toponaut-style', get_stylesheet_uri(), array(), $ver);
  wp_enqueue_script('toponaut-scroll', get_template_directory_uri() . '/assets/scroll.js', array(), $ver, true);
});

add_filter('body_class', function ($classes) {
  if (is_front_page()) {
    $classes[] = 'forside';
  }
  return $classes;
});

function toponaut_kontakt_handler() {
  if (!isset($_POST['kontakt_nonce']) || !wp_verify_nonce($_POST['kontakt_nonce'], 'kontakt_form')) {
    wp_die('Ugyldig forespørgsel.');
  }
  $navn = sanitize_text_field(wp_unslash($_POST['navn'] ?? ''));
  $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
  $besked = sanitize_textarea_field(wp_unslash($_POST['besked'] ?? ''));
  $to = array('anders@toponaut.dk', 'anders@kunstnercoaching.dk');
  $subject = 'Ny besked fra ' . $navn . ' via toponaut.dk';
  $body = "Navn: $navn\nEmail: $email\n\nBesked:\n$besked";
  $headers = array('Reply-To: ' . $navn . ' <' . $email . '>');
  wp_mail($to, $subject, $body, $headers);
  wp_safe_redirect(home_url('/?sent=1#kontakt'));
  exit;
}
add_action('admin_post_kontakt_form', 'toponaut_kontakt_handler');
add_action('admin_post_nopriv_kontakt_form', 'toponaut_kontakt_handler');
