<?php get_header(); ?>

  <section class="hero">
    <h1 class="hero-word"><?php bloginfo('name'); ?></h1>
    <p class="hero-claim"><?php bloginfo('description'); ?></p>
    <?php while (have_posts()) : the_post(); ?>
      <?php if (is_page()) : ?>
        <?php the_content(); ?>
      <?php else : ?>
        <p>Velkommen. Her kan du kortlægge din kreative proces og navigere videre — uden at gå i stå.</p>
      <?php endif; ?>
    <?php endwhile; ?>
    <p><a class="btn" href="#booking">Book en samtale</a></p>
  </section>

  <section class="section">
    <div class="wrap">
      <h2>Hvem hjælper vi</h2>
      <div class="personas">
        <div class="persona">
          <h3>Kunstnere og grupper</h3>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-1-kunstneren.png" alt="Kunstner set fra ryggen foran et konturlandskab">
          <p>Få overblik over den kunstneriske proces fra idé til færdigt værk — og navigér uden om blokeringer.</p>
        </div>
        <div class="persona">
          <h3>Professionelle kreative</h3>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-2-professionelle-kreative.png" alt="Professionel kreativ set fra ryggen foran et konturlandskab">
          <p>Skab struktur i kreative projekter, så du kan arbejde målrettet uden at brænde ud.</p>
        </div>
        <div class="persona">
          <h3>Ledere af kreative</h3>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-3-lederen-af-kreative.png" alt="Leder af kreative set fra ryggen foran et konturlandskab">
          <p>Styrk dit teams kreative processer med en fælles model for navigation og innovation.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="procesfaglighed">
    <div class="wrap">
      <?php
      $pf = new WP_Query(array('post_type' => 'page', 'pagename' => 'procesfaglighed'));
      if ($pf->have_posts()) :
        while ($pf->have_posts()) : $pf->the_post();
          the_title('<h2>', '</h2>');
          the_content();
        endwhile;
        wp_reset_postdata();
      else :
      ?>
      <h2>Procesfaglighed</h2>
      <h3>Hvad er procesfaglighed?</h3>
      <p>Procesfaglighed er den del af de kunstneriske fagligheder, der ligger <em>over og mellem</em> de konkrete håndværksmæssige færdigheder — den ofte usynlige del af det kunstneriske arbejde.</p>
      <p>Det er evnen til at arbejde med <strong>intention, intuition, innovation</strong> og de mange valg, der udgør vejen fra inspiration til færdigt værk. Det handler om tvivl, valg og blokeringer — og om at udforske, lytte og følge strømmen.</p>
      <p>Øget procesfaglighed giver et sprog for processen, styrker handlekraften og gør arbejdslivet mere bæredygtigt.</p>
      <p>Vi bruger topografi og navigation som metafor: sammen kortlægger vi, hvor du er — og hvilken vej der fører videre.</p>
      <?php endif; ?>
      <div class="map-gallery">
        <figure>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-1.jpg" alt="Håndtegnet kort med konturer og stednavne">
          <figcaption>Kortlægning</figcaption>
        </figure>
        <figure>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-3.jpg" alt="Håndtegnet kort over landskab med flod">
          <figcaption>Landskab</figcaption>
        </figure>
        <figure>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-5.jpg" alt="Topografisk kort over Saint Louis-området">
          <figcaption>Topografi</figcaption>
        </figure>
        <figure>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-6.png" alt="Håndfarvet topografisk kort med konturlinjer">
          <figcaption>Konturer</figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section" id="booking">
    <div class="wrap">
      <?php include get_template_directory() . '/brevo-form.html'; ?>
    </div>
  </section>

  <section class="section" id="kontakt">
    <div class="wrap">
      <h2>Kontakt</h2>
      <p>Skriv en besked her — så vender jeg tilbage hurtigst muligt.</p>
      <?php if (isset($_GET['sent'])) : ?>
        <p><strong>Tak for din besked! Jeg vender tilbage hurtigst muligt.</strong></p>
      <?php endif; ?>
      <form class="kontakt-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
        <input type="hidden" name="action" value="kontakt_form">
        <?php wp_nonce_field('kontakt_form', 'kontakt_nonce'); ?>
        <p><label for="k-navn">Navn</label><input id="k-navn" type="text" name="navn" required></p>
        <p><label for="k-email">Email</label><input id="k-email" type="email" name="email" required></p>
        <p><label for="k-besked">Besked</label><textarea id="k-besked" name="besked" rows="5" required></textarea></p>
        <p><button class="btn" type="submit">Send besked</button></p>
      </form>
    </div>
  </section>

<?php get_footer(); ?>
