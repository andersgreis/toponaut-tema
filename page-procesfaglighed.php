<?php
/*
Template Name: Procesfaglighed
*/

get_header();
?>

  <div class="wrap">
    <?php while (have_posts()) : the_post(); ?>
      <h2 class="post-title"><?php the_title(); ?></h2>
      <?php the_content(); ?>
    <?php endwhile; ?>

    <section class="section">
      <h3>Hvad er procesfaglighed?</h3>
      <p>Procesfaglighed er den del af de kunstneriske fagligheder, der ligger <em>over og mellem</em> de konkrete håndværksmæssige færdigheder — den ofte usynlige del af det kunstneriske arbejde.</p>
      <p>Det er evnen til at arbejde med <strong>intention, intuition, innovation</strong> og de mange valg, der udgør vejen fra inspiration til færdigt værk. Det handler om tvivl, valg og blokeringer — og om at udforske, lytte og følge strømmen.</p>
      <p>Øget procesfaglighed giver et sprog for processen, styrker handlekraften og gør arbejdslivet mere bæredygtigt.</p>
      <p>Vi bruger topografi og navigation som metafor: sammen kortlægger vi, hvor du er — og hvilken vej der fører videre.</p>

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
    </section>
  </div>

<?php get_footer(); ?>
