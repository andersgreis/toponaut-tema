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
    <p><a class="btn" href="<?php echo esc_url(home_url('/booking/')); ?>">Book en uforpligtende samtale</a></p>
  </section>

  <section class="section">
    <div class="wrap">
      <h2>Hvem hjælper vi</h2>
      <div class="personas">
        <div class="persona">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-1-kunstneren.png" alt="Kunstner set fra ryggen foran et konturlandskab">
          <h3>Kunstnere</h3>
          <p>Få overblik over den kunstneriske proces fra idé til færdigt værk — og navigér uden om blokeringer.</p>
        </div>
        <div class="persona">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-2-professionelle-kreative.png" alt="Professionel kreativ set fra ryggen foran et konturlandskab">
          <h3>Professionelle kreative</h3>
          <p>Skab struktur i kreative projekter, så du kan arbejde målrettet uden at brænde ud.</p>
        </div>
        <div class="persona">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/vandrer-3-lederen-af-kreative.png" alt="Leder af kreative set fra ryggen foran et konturlandskab">
          <h3>Ledere af kreative</h3>
          <p>Styrk dit teams kreative processer med en fælles model for navigation og innovation.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-peach">
    <div class="wrap">
      <h2>Klar til at kortlægge dit landskab?</h2>
      <img class="section-illustration" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/tre-vandrere.png" alt="Tre vandrere på toppen af et konturlandskab">
      <p>Vi bruger topografi og navigation som metafor for den kreative proces. Sammen kortlægger vi, hvor du er — og hvilken vej der fører videre.</p>
      <p><a class="btn" href="<?php echo esc_url(home_url('/booking/')); ?>">Book en samtale</a></p>
    </div>
  </section>

<?php get_footer(); ?>
