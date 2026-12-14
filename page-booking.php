<?php
/*
Template Name: Booking (Brevo-formular)
*/

get_header();
?>

  <div class="wrap">
    <?php while (have_posts()) : the_post(); ?>
      <h2 class="post-title"><?php the_title(); ?></h2>
      <?php the_content(); ?>
    <?php endwhile; ?>
    <?php include get_template_directory() . '/brevo-form.html'; ?>
  </div>

<?php get_footer(); ?>
