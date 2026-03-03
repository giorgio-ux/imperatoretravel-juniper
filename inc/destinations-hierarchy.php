<?php
if ( ! defined('ABSPATH') ) { exit; }

/**
 * Destinations hierarchy helpers.
 *
 * Goal:
 * - Allow nested Destinations (Campania → Isola d'Ischia → ...)
 * - If a child Destination has no Region term assigned, inherit it from the parent.
 */

/**
 * Inherit "destination" taxonomy terms (Regions) from parent Destination.
 */
function imp_destination_inherit_region_terms( $post_id, $post, $update ) {
  if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) return;
  if ( ! $post || $post->post_type !== 'imp_destination' ) return;

  $parent_id = (int) $post->post_parent;
  if ( $parent_id <= 0 ) return;
  if ( ! taxonomy_exists('destination') ) return;

  // If the child already has terms, do nothing.
  $child_terms = wp_get_post_terms( $post_id, 'destination', array('fields' => 'ids') );
  if ( is_array( $child_terms ) && count( $child_terms ) ) return;

  $parent_terms = wp_get_post_terms( $parent_id, 'destination', array('fields' => 'ids') );
  if ( is_wp_error( $parent_terms ) || empty( $parent_terms ) ) return;

  // Inherit.
  wp_set_post_terms( $post_id, $parent_terms, 'destination', false );
}
add_action( 'save_post', 'imp_destination_inherit_region_terms', 20, 3 );
