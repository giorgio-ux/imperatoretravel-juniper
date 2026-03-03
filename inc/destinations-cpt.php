<?php
if ( ! defined('ABSPATH') ) { exit; }

/**
 * Destinations CPT (editor-first, Gutenberg template) + linkage to Tours by Region.
 *
 * We already use the taxonomy key "destination" for Regions on Tour.
 * Here we attach the same taxonomy to the Destinations CPT so editors can
 * select the Region term, and blocks/shortcodes can query matching Tours.
 */

function imp_register_destinations_cpt() {

  // Slugs are configurable from WP Admin (Tour → URL Archivi) for Tours.
  // For Destinations we keep a simple, stable base.
  $dest_base = 'destinazioni';

  $labels = array(
    'name'               => __('Destinazioni', 'imperatore'),
    'singular_name'      => __('Destinazione', 'imperatore'),
    'menu_name'          => __('Destinazioni', 'imperatore'),
    'add_new'            => __('Aggiungi nuova', 'imperatore'),
    'add_new_item'       => __('Aggiungi nuova destinazione', 'imperatore'),
    'edit_item'          => __('Modifica destinazione', 'imperatore'),
    'new_item'           => __('Nuova destinazione', 'imperatore'),
    'view_item'          => __('Vedi destinazione', 'imperatore'),
    'search_items'       => __('Cerca destinazioni', 'imperatore'),
    'not_found'          => __('Nessuna destinazione trovata', 'imperatore'),
    'not_found_in_trash' => __('Nessuna destinazione nel cestino', 'imperatore'),
  );

  /**
   * Gutenberg “prefill” template.
   *
   * IMPORTANT:
   * - The front-end single template (templates/single-imp_destination.html) already renders:
   *   1) Hero (featured image + title + excerpt)
   *   2) Sticky subnav (About / Info pratiche / Attività / Tour)
   *   3) Tour section (dynamic list by Region)
   *
   * So here we prefill ONLY the editorial content sections that will appear inside <post-content>.
   * The anchors MUST match the sticky nav IDs:
   *   #about, #info-pratiche, #attivita
   */
  $template = array(

    // ABOUT
    array('core/group', array(
      'tagName' => 'section',
      'anchor' => 'about',
      'className' => 'imp-dest-section imp-dest-about',
      'layout' => array('type' => 'constrained'),
    ), array(
      array('core/heading', array('level' => 2, 'content' => 'About')),
      array('core/paragraph', array('placeholder' => 'Introduzione (stile editoriale, 2–5 paragrafi).')),
      array('core/columns', array(), array(
        array('core/column', array(), array(
          array('core/heading', array('level' => 3, 'content' => 'Perché andarci')),
          array('core/list', array('placeholder' => "• Motivo 1\n• Motivo 2\n• Motivo 3")),
        )),
        array('core/column', array(), array(
          array('core/image', array()),
        )),
      )),
    )),

    // INFO PRATICHE
    array('core/group', array(
      'tagName' => 'section',
      'anchor' => 'info-pratiche',
      'className' => 'imp-dest-section imp-dest-info',
      'layout' => array('type' => 'constrained'),
    ), array(
      array('core/heading', array('level' => 2, 'content' => 'Guida al viaggio')),
      array('core/columns', array(), array(
        array('core/column', array(), array(
          array('core/heading', array('level' => 4, 'content' => 'Territorio & Paesaggi')),
          array('core/paragraph', array('placeholder' => 'Panorami, natura, coste e aree interne.')),
          array('core/heading', array('level' => 4, 'content' => 'Cultura & Tradizioni')),
          array('core/paragraph', array('placeholder' => 'Storia, usanze locali, eventi e ricorrenze.')),
        )),
        array('core/column', array(), array(
          array('core/heading', array('level' => 4, 'content' => 'Città & Borghi')),
          array('core/paragraph', array('placeholder' => 'I luoghi imperdibili: città, borghi, zone da esplorare.')),
          array('core/heading', array('level' => 4, 'content' => 'Sapori & Prodotti Tipici')),
          array('core/paragraph', array('placeholder' => 'Cucina locale, specialità e prodotti del territorio.')),
        )),
      )),
    )),

    // ATTIVITA
    array('core/group', array(
      'tagName' => 'section',
      'anchor' => 'attivita',
      'className' => 'imp-dest-section imp-dest-activities',
      'layout' => array('type' => 'constrained'),
    ), array(
      array('core/heading', array('level' => 2, 'content' => 'Attività')),
      array('core/paragraph', array('placeholder' => 'Intro breve alle attività / highlights.')),
      array('core/columns', array(), array(
        array('core/column', array(), array(
          array('core/image', array()),
          array('core/heading', array('level' => 3, 'placeholder' => 'Attività 1')),
          array('core/paragraph', array('placeholder' => 'Descrizione breve (2–4 righe).')),
        )),
        array('core/column', array(), array(
          array('core/image', array()),
          array('core/heading', array('level' => 3, 'placeholder' => 'Attività 2')),
          array('core/paragraph', array('placeholder' => 'Descrizione breve (2–4 righe).')),
        )),
        array('core/column', array(), array(
          array('core/image', array()),
          array('core/heading', array('level' => 3, 'placeholder' => 'Attività 3')),
          array('core/paragraph', array('placeholder' => 'Descrizione breve (2–4 righe).')),
        )),
      )),
      array('core/separator', array()),
      array('core/heading', array('level' => 2, 'content' => 'Lo sapevi?')),
      array('core/list', array('placeholder' => "• Curiosità 1\n• Curiosità 2\n• Curiosità 3")),
    )),
  );

  $args = array(
    'labels'             => $labels,
    'public'             => true,
    'has_archive'        => $dest_base,
    // Enable parent/child Destinations (e.g. /destinazioni/campania/isola-d-ischia)
    'hierarchical'       => true,
    'rewrite'            => array(
      'slug' => $dest_base,
      'with_front' => false,
      'hierarchical' => true,
    ),
    'menu_icon'          => 'dashicons-location-alt',
    'supports'           => array('title','editor','thumbnail','excerpt','page-attributes'),
    'show_in_rest'       => true,
    'template'           => $template,
    'template_lock'      => false,
  );

  register_post_type('imp_destination', $args);
}
add_action('init', 'imp_register_destinations_cpt');

/**
 * Attach the existing "destination" taxonomy (Regions) to Destinations CPT.
 */
function imp_attach_region_tax_to_destinations() {
  if ( taxonomy_exists('destination') && post_type_exists('imp_destination') ) {
    register_taxonomy_for_object_type('destination', 'imp_destination');
  }
}
add_action('init', 'imp_attach_region_tax_to_destinations', 20);
