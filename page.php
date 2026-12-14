<?php get_header(); ?>

  <div class="wrap">
    <?php while (have_posts()) : the_post(); ?>
      <article class="post" id="page-<?php the_ID(); ?>">
        <h2 class="post-title"><?php the_title(); ?></h2>
        <?php the_content(); ?>
      </article>
    <?php endwhile; ?>
  </div>

<?php get_footer(); ?>
