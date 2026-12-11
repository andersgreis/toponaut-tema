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
    <p><a class="btn" href="<?php echo esc_url(home_url('/kontakt/')); ?>">Book en uforpligtende samtale</a></p>
  </section>

  <section class="section section-green">
    <div class="wrap">
      <h2>Hvem kan få hjælp?</h2>
      <img class="section-illustration" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/tredelt-udsigt.png" alt="Tre personer kigger ud over et skitseret konturlandskab">
      <div class="personas">
        <div class="persona">
          <h3>Kunstneren</h3>
          <p>Få overblik over din kunstneriske proces fra idé til færdigt værk — og navigér uden om blokeringer.</p>
        </div>
        <div class="persona">
          <h3>Den professionelle kreative</h3>
          <p>Skab struktur i dine kreative projekter, så du kan arbejde målrettet uden at brænde ud.</p>
        </div>
        <div class="persona">
          <h3>Lederen</h3>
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
      <p><a class="btn" href="<?php echo esc_url(home_url('/kontakt/')); ?>">Book en samtale</a></p>
    </div>
  </section>

<?php get_footer(); ?>
