<?php get_header(); ?>

  <div class="wrap">
    <?php while (have_posts()) : the_post(); ?>
      <article class="post" id="post-<?php the_ID(); ?>">
        <h2 class="post-title"><?php the_title(); ?></h2>
        <p class="post-meta"><?php echo esc_html(get_the_date()); ?></p>
        <?php the_content(); ?>
      </article>
    <?php endwhile; ?>
  </div>

<?php get_footer(); ?>
