  <footer class="site-footer">
    <div class="wrap">
      <p><strong><?php bloginfo('name'); ?></strong></p>
      <p><a href="mailto:anders@toponaut.dk">anders@toponaut.dk</a> &middot; +45 5048 0987</p>
      <nav class="footer-nav">
        <?php
        wp_nav_menu(array(
          'theme_location' => 'hovedmenu',
          'container' => false,
          'fallback_cb' => 'wp_page_menu',
        ));
        ?>
      </nav>
      <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
    </div>
  </footer>
  </div>
  <?php wp_footer(); ?>
</body>
</html>
