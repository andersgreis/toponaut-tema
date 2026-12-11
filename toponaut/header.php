<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <aside class="site-sidebar">
    <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
    <p class="site-tagline"><?php bloginfo('description'); ?></p>
    <nav class="site-nav">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'hovedmenu',
        'container' => false,
        'fallback_cb' => 'wp_page_menu',
      ));
      ?>
    </nav>
  </aside>
  <div class="site-main">
