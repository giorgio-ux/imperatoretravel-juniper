<?php
/**
 * Archive: Destinations
 */

get_header();

?>
<main class="imp-destinations-archive">
  <header class="imp-destinations-archive__head">
    <div class="imp-container">
      <h1 class="imp-destinations-archive__title"><?php echo esc_html__('Destinazioni', 'imperatore'); ?></h1>
      <p class="imp-destinations-archive__sub"><?php echo esc_html__('Scopri le regioni e trova i tour perfetti.', 'imperatore'); ?></p>
    </div>
  </header>

  <div class="imp-container">
    <?php if ( have_posts() ) : ?>
      <div class="imp-destinations-grid">
        <?php while ( have_posts() ) : the_post();
          $id = get_the_ID();
          $thumb = get_the_post_thumbnail_url($id, 'large');
          $terms = get_the_terms($id, 'destination');
          $region = (is_array($terms) && !empty($terms)) ? $terms[0] : null;
        ?>
          <article class="imp-destination-card">
            <a class="imp-destination-card__media" href="<?php the_permalink(); ?>">
              <?php if ($thumb) : ?>
                <img src="<?php echo esc_url($thumb); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy" />
              <?php endif; ?>
            </a>
            <div class="imp-destination-card__body">
              <?php if ($region) : ?>
                <div class="imp-destination-card__tag"><?php echo esc_html($region->name); ?></div>
              <?php endif; ?>
              <h2 class="imp-destination-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <?php if (has_excerpt()) : ?>
                <div class="imp-destination-card__excerpt"><?php the_excerpt(); ?></div>
              <?php endif; ?>
              <div class="imp-destination-card__actions">
                <a class="imp-btn imp-btn--yellow" href="<?php the_permalink(); ?>"><?php echo esc_html__('Scopri', 'imperatore'); ?></a>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <div class="imp-pagination">
        <?php the_posts_pagination(array(
          'mid_size' => 1,
          'prev_text' => '←',
          'next_text' => '→',
        )); ?>
      </div>
    <?php else : ?>
      <p class="imp-empty"><?php echo esc_html__('Nessuna destinazione trovata.', 'imperatore'); ?></p>
    <?php endif; ?>
  </div>
</main>
<?php

get_footer();
