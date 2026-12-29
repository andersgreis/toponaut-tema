<?php
/*
Template Name: Tværæstetisk Netværk
*/
get_header();
?>
  <section class="section tone-a">
    <div class="wrap">
      <?php
      while (have_posts()) : the_post();
        ?>
        <h2><?php the_title(); ?></h2>
        <?php the_content(); ?>
      <?php endwhile; ?>
      <p><a class="btn" href="#tilmelding">Tilmeld dig Det Tværæstetiske Netværk</a></p>
      <h3 id="tilmelding">Få besked når tilmeldingen åbner</h3>
      <p>Skriv dig op på mailinglisten, så får du besked, så snart tilmeldingen til næste forløb åbner.</p>
      <?php
      $mailingliste = get_template_directory() . '/brevo-mailingliste.html';
      if (file_exists($mailingliste)) {
        include $mailingliste;
      }
      ?>
    </div>
    <a class="to-top" href="#top">&uarr;</a>
  </section>
<?php
get_footer();
