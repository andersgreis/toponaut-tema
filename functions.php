<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

register_nav_menus(array(
  'hovedmenu' => 'Hovedmenu (sidebjælke venstre + footer)',
));

add_action('init', function () {
  add_rewrite_rule('^hvad-er-tvaeraestetiske-netvaerk/?$', 'index.php?toponaut_netvaerk=1', 'top');
  $ver = wp_get_theme()->get('Version');
  if (get_option('toponaut_flushed_ver') !== $ver) {
    flush_rewrite_rules();
    update_option('toponaut_flushed_ver', $ver);
  }
});

add_filter('query_vars', function ($vars) {
  $vars[] = 'toponaut_netvaerk';
  return $vars;
});

add_filter('template_include', function ($template) {
  if (get_query_var('toponaut_netvaerk')) {
    $t = get_template_directory() . '/page-netvaerk-beskrivelse.php';
    if (file_exists($t)) {
      return $t;
    }
  }
  return $template;
});

// Omskriv gamle kunstnercoaching.dk-billed-URL'er i indhold til repo-hostede filer
// (filer ligger i assets/wunderkammer/ i repoet, serveret via raw.githubusercontent - uden for tema-zip'en)
add_filter('the_content', function ($content) {
  $base = 'https://raw.githubusercontent.com/andersgreis/toponaut-tema/main/assets/wunderkammer/';
  return preg_replace_callback(
    '#https://kunstnercoaching\.dk/wp-content/uploads/\d{4}/\d{2}/([^"\'\s<>]+)#',
    function ($m) use ($base) {
      $file = $m[1];
      // dekod JSON-style \uXXXX-escapes (artefakt fra WXR-eksporten)
      $file = preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($x) {
        return html_entity_decode('&#x' . $x[1] . ';', ENT_QUOTES, 'UTF-8');
      }, $file);
      // skær hale-stykker af (anførselstegn, url(...), css, html-rester)
      $file = preg_replace('/["\'<>)\];,].*$/', '', $file);
      $file = preg_replace('/\s\(\d+\)(?=\.[a-zA-Z0-9]+$)/', '', $file); // fjern " (2)"-kopier
      $file = preg_replace('/(-\d+x\d+|-scaled)+(?=\.[a-zA-Z0-9]+$)/', '', $file); // fjern -WxH / -scaled-suffiks
      return $base . rawurlencode(basename($file));
    },
    $content
  );
}, 20);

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
