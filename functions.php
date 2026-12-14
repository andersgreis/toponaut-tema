<?php
add_theme_support('title-tag');
add_theme_support('post-thumbnails');
add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

register_nav_menus(array(
  'hovedmenu' => 'Hovedmenu (venstre side)',
));

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('toponaut-fonts', 'https://fonts.googleapis.com/css2?family=Anton&family=Inter:wght@400;600&display=swap', array(), null);
  wp_enqueue_style('toponaut-style', get_stylesheet_uri());
  wp_enqueue_script('toponaut-scroll', get_template_directory_uri() . '/assets/scroll.js', array(), null, true);
});

add_filter('body_class', function ($classes) {
  if (is_front_page()) {
    $classes[] = 'forside';
  }
  return $classes;
});
