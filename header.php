<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body id="top" <?php body_class(); ?>>
  <aside class="site-sidebar">
    <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>"><?php
      $toponaut_letters = '';
      foreach (str_split(get_bloginfo('name')) as $toponaut_i => $toponaut_ch) {
        $toponaut_letters .= '<span>' . esc_html($toponaut_ch) . '</span>';
        if ($toponaut_i === 3) {
          $toponaut_letters .= '<br class="logo-br">';
        }
      }
      echo $toponaut_letters;
    ?></a>
    <p class="site-tagline"><?php bloginfo('description'); ?></p>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">&#9776;</button>
    <nav class="site-nav" id="site-nav">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'hovedmenu',
        'container' => false,
        'fallback_cb' => 'wp_page_menu',
      ));
      ?>
    </nav>
    <a class="btn btn-book" href="<?php echo esc_url(home_url('/#booking')); ?>">Book en samtale</a>
  </aside>
  <div class="site-main">
