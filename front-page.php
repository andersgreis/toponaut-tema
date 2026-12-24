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

  <section class="section tone-a">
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

  <section class="section tone-b" id="ydelser">
    <div class="wrap">
      <h2>Det tilbyder vi</h2>
      <div class="cards">
        <div class="card">
          <h3>Individuelt forløb</h3>
          <p>Skræddersyet coachingforløb, hvor vi arbejder i dybden med din egen kreative proces — fra gnistning til færdigt værk.</p>
          <p><a class="btn" href="#booking">Book en afklarings-samtale</a></p>
        </div>
        <div class="card">
          <h3>Gruppeforløb</h3>
          <p>Det Tværæstetiske Netværk: fælles udvikling af procesfaglighed på tværs af kunstarter — trygt, faciliteret og fagligt.</p>
          <p><a class="btn" href="#booking">Book en afklarings-samtale</a></p>
        </div>
        <div class="card">
          <h3>Sparring om projekt</h3>
          <p>Et skævt blik på et konkret værk eller projekt, der sidder fast — én samtale kan rykke ved blokeringen.</p>
          <p><a class="btn" href="#booking">Book en afklarings-samtale</a></p>
        </div>
      </div>
    </div>
  </section>

  <section class="section tone-a" id="samarbejdspartnere">
    <div class="wrap">
      <h2>Samarbejds-partnere</h2>
      <div class="logo-grid">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-3.png" alt="Samarbejdspartner">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-4.png" alt="Samarbejdspartner">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-5.png" alt="Samarbejdspartner">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-6.png" alt="Samarbejdspartner">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-7.png" alt="Samarbejdspartner">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/logo-8.png" alt="Samarbejdspartner">
      </div>
    </div>
  </section>

  <section class="section tone-b" id="procesfaglighed">
    <div class="wrap">
      <?php
      $pf_page = null;
      $pf_q = new WP_Query(array('post_type' => 'page', 'pagename' => 'procesfaglighed', 'posts_per_page' => 1));
      if ($pf_q->have_posts()) {
        $pf_q->the_post();
        if (trim(strip_tags(get_the_content())) !== '') {
          $pf_page = get_post();
        }
        wp_reset_postdata();
      }
      if ($pf_page) :
        echo '<h2>' . esc_html($pf_page->post_title) . '</h2>';
        echo apply_filters('the_content', $pf_page->post_content);
      else :
      ?>
      <h2>Procesfaglighed</h2>
      <h3>Kunsten fødes af en proces — og processen er også kunst</h3>
      <p>De fleste samtaler om kunst handler om materialer og håndværk — sjældent om det, der ligger før: processen. <strong>Procesfaglighed er evnen til at navigere i det kreative maskinrum</strong>: den ofte usynlige del af det kunstneriske arbejde, der ligger mellem den indledende impuls og det færdige værk.</p>
      <?php endif; ?>
      <div class="duo">
        <div class="duo-row">
          <?php if (!$pf_page) : ?>
          <div class="duo-text">
            <p>Det handler ikke om teknik, men om det fælles grundstof, alle kreative deler: evnen til at arbejde med intuition, intention, tvivl, valg og blokeringer. At kende sine egne mønstre — og skabe de bedste omstændigheder for at omsætte en idé til et færdigt værk.</p>
          </div>
          <?php endif; ?>
          <figure class="duo-fig">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-3.jpg" alt="Håndtegnet kort over landskab med flod">
          </figure>
        </div>
        <div class="duo-row flip duo-hide-mobile">
          <?php if (!$pf_page) : ?>
          <div class="duo-text">
            <p>Procesfaglighed giver et nyt sprog for den kreative proces. Det styrker handlekraften og gør det kreative arbejdsliv mere bæredygtigt. Vi arbejder med topografi og navigation som billede på det hele: sammen kortlægger vi, hvor du er i din proces — og hvilken vej der fører videre.</p>
          </div>
          <?php endif; ?>
          <figure class="duo-fig">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/map-4.jpg" alt="Topografisk kort over et område">
          </figure>
        </div>
      </div>
    </div>
  </section>

  <section class="section tone-a" id="vidnesbyrd">
    <div class="wrap">
      <h2>Vidnesbyrd</h2>
      <p class="section-sub">Hør fra kunstnere, der har samarbejdet med TopoNaut</p>
      <div class="video-grid">
        <figure class="video-card">
          <div class="video-wrap">
            <iframe id="yt-video-1" src="https://www.youtube.com/embed/V9OLJkTNAXQ?enablejsapi=1&autoplay=1&mute=1&loop=1&playlist=V9OLJkTNAXQ&rel=0&modestbranding=1" title="Kunstmaler Anders Breiner fortæller" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            <button class="video-play" type="button" aria-label="Afspil video">&#9654;</button>
          </div>
          <figcaption>Kunstmaler Anders Breiner</figcaption>
        </figure>
        <figure class="video-card">
          <div class="video-wrap">
            <iframe id="yt-video-2" src="https://www.youtube.com/embed/1p6EnrWkwxo?enablejsapi=1&autoplay=1&mute=1&loop=1&playlist=1p6EnrWkwxo&rel=0&modestbranding=1" title="Musiker Johannes Gissel fortæller" loading="lazy" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            <button class="video-play" type="button" aria-label="Afspil video">&#9654;</button>
          </div>
          <figcaption>Musiker Johannes Gissel</figcaption>
        </figure>
      </div>
      <div class="quotes" id="vidnesbyrd-tekster"></div>
    </div>
  </section>

  <section class="section tone-b" id="om">
    <div class="wrap">
      <h2>Om TopoNaut</h2>
      <div class="duo">
        <div class="duo-row">
          <div class="duo-text">
            <p><strong>Anders Greis</strong> er cand.mag. i retorik, musikvidenskab og sprogpsykologi, certificeret procesleder og udøvende kunstner.</p>
            <p>Gennem 20 års rådgivning og coaching af professionelle kunstnere og kreative har Anders specialiseret sig i kreative processer, metoder og facilitering af faglige rum.</p>
            <p>Procesfaglighed som felt er udviklet gennem netop det arbejde — senest afprøvet i Det Tværæstetiske Netværk på Statens Værksteder for Kunst.</p>
          </div>
          <figure class="duo-fig">
            <img src="https://toponaut.dk/wp-content/uploads/2026/12/kupe_ag_halvtotal-scaled.jpg" alt="Anders Greis">
          </figure>
        </div>
      </div>
      <div class="photo-strip">
        <img src="https://toponaut.dk/wp-content/uploads/2026/12/doors_ag-scaled.jpg" alt="Fra værkstedet hos TopoNaut">
        <img src="https://toponaut.dk/wp-content/uploads/2026/12/kupe_ag_closeup-scaled.jpg" alt="Anders Greis, detalje">
        <img src="https://toponaut.dk/wp-content/uploads/2026/12/stol1-scaled.jpg" alt="Fra værkstedet hos TopoNaut">
      </div>
    </div>
  </section>

  <section class="section tone-a" id="booking">
    <div class="wrap">
      <h2>Book en afklarings-samtale</h2>
      <div class="booking-grid">
        <div class="booking-text">
          <p><strong>En afklarings-samtale er en mulighed for, at vi sammen kan undersøge et muligt samarbejde.</strong></p>
          <p>Vi sporer os ind på hinanden og på, hvad der udfordrer din kreativitet, dit kreative arbejdsliv eller hvordan du har det med det, du laver.</p>
          <p>Samtalen kan også bruges til at undersøge, om der er basis for, at vi samarbejder om et konkret projekt eller en ydelse.</p>
          <p>Samtalen er gratis, og du er ikke forpligtet til at indgå et samarbejde efter samtalen.</p>
        </div>
        <div class="booking-form">
          <?php include get_template_directory() . '/brevo-form.html'; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section tone-b" id="kontakt">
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
