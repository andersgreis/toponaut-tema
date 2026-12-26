  <footer class="site-footer">
    <div class="wrap">
      <p><strong><?php bloginfo('name'); ?></strong></p>
      <p><a href="mailto:kontakt@toponaut.dk">kontakt@toponaut.dk</a> &middot; +45 5048 0987</p>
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
  <div class="modal" id="ydelse-modal" hidden>
    <div class="modal-backdrop" data-close></div>
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modal-title">
      <button class="modal-close" type="button" data-close aria-label="Luk">&times;</button>
      <h3 id="modal-title"></h3>
      <div id="modal-body"></div>
      <p><a class="btn" href="#booking" id="modal-book">Book en afklarings-samtale</a></p>
    </div>
  </div>
  </div>
  <?php wp_footer(); ?>
</body>
</html>
