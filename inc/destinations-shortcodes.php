<?php
if ( ! defined('ABSPATH') ) { exit; }

/**
 * Destinations helpers
 * - [imp_destination_tours] : render a grid of Tour cards filtered by Region (taxonomy: destination).
 */

function imp_render_tour_card($post_id) {
  $post_type = get_post_type($post_id);

  // Price handling:
  // - Tours CPT uses custom meta (_imp_price_from)
  // - WooCommerce products (if used as "tour products") use WC price
  $price = '';
  if ($post_type === 'product' && function_exists('wc_get_product')) {
    $p = wc_get_product($post_id);
    if ($p) {
      // Use numeric price if available, otherwise leave blank.
      $price = $p->get_price();
    }
  } else {
    $price = get_post_meta($post_id, '_imp_price_from', true);
  }
  $days  = get_post_meta($post_id, '_imp_days', true);
  $badge = get_post_meta($post_id, '_imp_badge_text', true);
  $it_url = get_post_meta($post_id, '_imp_itinerary_url', true);
  $quick_url = get_post_meta($post_id, '_imp_quick_url', true);
  $thumb = get_the_post_thumbnail_url($post_id, 'large');

  ob_start();
  ?>
  <article class="imp-tour-card">
    <a class="imp-tour-card__media" href="<?php echo esc_url(get_permalink($post_id)); ?>">
      <?php if ($badge) : ?><span class="imp-badge"><?php echo esc_html($badge); ?></span><?php endif; ?>
      <?php if ($thumb) : ?>
        <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($post_id)); ?>" loading="lazy" />
      <?php endif; ?>
    </a>
    <div class="imp-tour-card__body">
      <div class="imp-tour-meta">
        <?php if ($days) : ?><span class="imp-tour-meta__item"><?php echo intval($days); ?> giorni</span><?php endif; ?>
        <?php if ($price !== '' && $price !== null) : ?>
          <span class="imp-tour-meta__item">da <?php echo esc_html(number_format_i18n(floatval($price), 0)); ?>€ a persona</span>
        <?php endif; ?>
      </div>

      <h3 class="imp-tour-title-card"><a href="<?php echo esc_url(get_permalink($post_id)); ?>"><?php echo esc_html(get_the_title($post_id)); ?></a></h3>
      
      <?php
        // Highlights pillars (icons + percent) - same as Tour archive
        // Force the same "bars" layout used in the Tour archive cards.
        $pillars_html = function_exists('imp_render_tour_pillars_bars')
          ? imp_render_tour_pillars_bars($post_id)
          : ( function_exists('imp_render_tour_pillars_archive')
              ? imp_render_tour_pillars_archive($post_id)
              : ( function_exists('imp_render_tour_pillars') ? imp_render_tour_pillars($post_id) : '' ) );
        if ($pillars_html) {
          echo $pillars_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        }
      ?>
<div class="imp-tour-actions">
        <?php if ($it_url) : ?>
          <a class="imp-btn imp-btn--yellow" href="<?php echo esc_url($it_url); ?>">VEDI ITINERARIO</a>
        <?php else : ?>
          <a class="imp-btn imp-btn--yellow" href="<?php echo esc_url(get_permalink($post_id)); ?>">VEDI ITINERARIO</a>
        <?php endif; ?>

        <?php if ($quick_url) : ?>
          <a class="imp-btn imp-btn--outline" href="<?php echo esc_url($quick_url); ?>">SCOPRI IN MODO RAPIDO</a>
        <?php endif; ?>
      </div>
    </div>
  </article>
  <?php
  return trim(ob_get_clean());
}

function imp_shortcode_destination_tours($atts) {
  $atts = shortcode_atts(array(
    'term'  => '',       // slug or ID
    'limit' => 12,
    'orderby' => 'date',
    'order' => 'DESC',
  ), $atts, 'imp_destination_tours');

  $limit = max(1, min(48, intval($atts['limit'])));
  $term = $atts['term'];
  $term_obj = null;

  if ($term !== '') {
    if (is_numeric($term)) {
      $term_obj = get_term(intval($term), 'destination');
    } else {
      $term_obj = get_term_by('slug', sanitize_title($term), 'destination');
    }
  }

  // Auto: when used inside a Destination post, use its first Region term.
  if (!$term_obj && is_singular('imp_destination')) {
    $terms = get_the_terms(get_the_ID(), 'destination');
    if (is_array($terms) && !empty($terms)) {
      $term_obj = $terms[0];
    }
  }

  if (!$term_obj || is_wp_error($term_obj)) {
    return '<!-- imp_destination_tours: missing/invalid term -->';
  }

  $q = new WP_Query(array(
    // Support both the Tour CPT and WooCommerce products (if tours are stored as products).
    'post_type' => array('tour', 'product'),
    'post_status' => 'publish',
    'posts_per_page' => $limit,
    'orderby' => sanitize_key($atts['orderby']),
    'order' => ($atts['order'] === 'ASC') ? 'ASC' : 'DESC',
    'tax_query' => array(
      array(
        'taxonomy' => 'destination',
        'field' => 'term_id',
        'terms' => array(intval($term_obj->term_id)),
        'include_children' => true,
      )
    )
  ));

  if (!$q->have_posts()) {
    return '<p class="imp-empty">Nessun tour disponibile per questa regione.</p>';
  }

  ob_start();
  // IMPORTANT: reuse the exact same archive styling rules.
  // Most Tour card typography / buttons / pillar bars are scoped under `.imp-tours-page`.
  // By applying it ONLY to this section, we keep the rest of the destination page unaffected.
  echo '<div class="imp-destination-tours imp-tours-page">';
  echo '<div class="imp-tour-grid">';
  while ($q->have_posts()) {
    $q->the_post();
    echo imp_render_tour_card(get_the_ID());
  }
  wp_reset_postdata();
  echo '</div>';
  echo '</div>';
  return trim(ob_get_clean());
}

add_shortcode('imp_destination_tours', 'imp_shortcode_destination_tours');


/**
 * Shortcode: [imp_destination_single]
 * Wrapper template for single Destination, similar to [imp_tour_single].
 * - Renders hero (featured image + title)
 * - Sticky anchor nav
 * - Prints the destination editor content (Kadence blocks supported)
 * - Optional automatic Tours section (can be disabled by adding block/shortcode yourself)
 */
function imp_shortcode_destination_single($atts = array()) {
  if ( ! is_singular('imp_destination') ) return '';

  $atts = shortcode_atts(array(
    'show_header' => '1',  // 1/0
    'show_tabs'   => '1',  // 1/0
    'auto_tours'  => '1',  // 1/0
    'tours_limit' => 12,
  ), $atts, 'imp_destination_single');

  global $post;
  $id = $post->ID;
  $title = get_the_title($id);
  $thumb = get_the_post_thumbnail_url($id, 'full');

  $terms = get_the_terms($id, 'destination');
  $region = (is_array($terms) && !empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
  $region_name = $region ? $region->name : '';

  // If the editor already contains our tours block/shortcode, avoid duplicating the auto section.
  
  $show_header = ($atts['show_header'] === '1' || $atts['show_header'] === 1 || $atts['show_header'] === true);
  $show_tabs   = ($atts['show_tabs'] === '1'   || $atts['show_tabs'] === 1   || $atts['show_tabs'] === true);
$content_raw = (string) get_post_field('post_content', $id);
  $has_tours_embed = (strpos($content_raw, 'imperatore/destination-tours') !== false) || (strpos($content_raw, '[imp_destination_tours') !== false);
  $auto_tours = ($atts['auto_tours'] === '1' || $atts['auto_tours'] === 1 || $atts['auto_tours'] === true) && !$has_tours_embed;

  ob_start();
  ?>
  <main class="imp-tour-page imp-tour-page--v4 imp-destination-page" id="top">
    <div class="imp-tour-shell">
      <article class="imp-tour-card imp-destination-card">
        <?php if ($show_header && $thumb) : ?>
          <div class="imp-tour-card__media">
            <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy" />
          </div>
        <?php endif; ?>

        <div class="imp-tour-card__body">
          <?php if ($show_header) : ?><header class="imp-tour-head">
            <h1 class="imp-tour-title"><?php echo esc_html($title); ?></h1>
            <div class="imp-tour-submeta">
              <?php if ($region_name) : ?>
                <span class="imp-tour-location"><?php echo esc_html($region_name); ?></span>
              <?php endif; ?>
            </div>
          </header><?php endif; ?>

          <?php if ($show_tabs) : ?><nav class="imp-destination-tabs" aria-label="Sezioni destinazione">
            <a href="#about">About</a>
            <a href="#info-pratiche">Guida al viaggio</a>
            <a href="#attivita">Cosa fare</a>
            <a href="#tour">Tour</a>
          </nav><?php endif; ?>

          <section class="imp-tour-main imp-tour-main--noaside">
            <div class="imp-tour-main__left">
              <div class="imp-tour-content imp-destination-content">
                <?php echo apply_filters('the_content', $content_raw); ?>
              </div>
            </div>
          </section>

          <?php if ($auto_tours) : ?>
            <section class="imp-destination-tours imp-tours-page" id="tour">
              <h2 class="imp-tour-section-title">Tour in <?php echo esc_html($region_name ? $region_name : 'questa regione'); ?></h2>
              <?php echo do_shortcode('[imp_destination_tours limit="' . intval($atts['tours_limit']) . '"]'); ?>
            </section>
          <?php endif; ?>
        </div>
      </article>
    </div>
  </main>
  <?php
  return trim(ob_get_clean());
}

add_shortcode('imp_destination_single', 'imp_shortcode_destination_single');
