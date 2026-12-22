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

      <div class="duo">
        <div class="duo-row">
          <div class="duo-text">
            <p>Procesfaglighed er evnen til at navigere i det kreative maskinrum — evnen til at arbejde med intuition, intention, tvivl, valg og blokeringer.</p>
          </div>
          <figure class="duo-fig">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-1.jpg" alt="Håndtegnet kort med konturer og stednavne">
            <figcaption>Gnistning</figcaption>
          </figure>
        </div>
        <div class="duo-row flip">
          <div class="duo-text">
            <p>At kende sine egne mønstre og skabe de bedste omstændigheder for at omsætte en idé til et færdigt værk.</p>
          </div>
          <figure class="duo-fig">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-2.jpg" alt="Håndtegnet kort over et landskab">
            <figcaption>Intention og vision</figcaption>
          </figure>
        </div>
        <div class="duo-row">
          <div class="duo-text">
            <p>Sammen kortlægger vi, hvor du er i din proces — og hvilken vej der fører videre.</p>
          </div>
          <figure class="duo-fig">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-6.png" alt="Håndfarvet topografisk kort med konturlinjer">
            <figcaption>Kortlægning</figcaption>
          </figure>
        </div>
      </div>
    </section>
  </div>

<?php get_footer(); ?>
