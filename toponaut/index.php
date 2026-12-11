<?php get_header(); ?>

  <div class="wrap">
    <h2>Seneste nyt</h2>
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <article class="post" id="post-<?php the_ID(); ?>">
          <h3 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
          <p class="post-meta"><?php echo esc_html(get_the_date()); ?></p>
          <?php the_excerpt(); ?>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p>Ingen indlæg endnu.</p>
    <?php endif; ?>
  </div>

<?php get_footer(); ?>
