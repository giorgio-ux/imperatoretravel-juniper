<?php
/**
 * Server render: Destination Tours
 */

if ( ! defined('ABSPATH') ) { exit; }

$use_current = isset($attributes['useCurrentTerm']) ? (bool) $attributes['useCurrentTerm'] : true;
$limit = isset($attributes['limit']) ? intval($attributes['limit']) : 12;
$limit = max(1, min(48, $limit));

$term_id = 0;

if ( ! $use_current ) {
  $term_id = isset($attributes['termId']) ? intval($attributes['termId']) : 0;
} else {
  // When the block is used inside a Destination post, use its first Region term.
  $post_id = get_the_ID();
  if ( $post_id ) {
    $terms = get_the_terms($post_id, 'destination');
    if ( is_array($terms) && ! empty($terms) ) {
      $term_id = intval($terms[0]->term_id);
    }
  }
}

if ( ! $term_id ) {
  echo '<p class="imp-empty">Seleziona una Regione nella Destinazione (o nel blocco) per mostrare i tour.</p>';
  return;
}

echo do_shortcode('[imp_destination_tours term="' . intval($term_id) . '" limit="' . intval($limit) . '"]');
