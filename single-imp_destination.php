<?php
/**
 * Single: Destination
 */

get_header();

?>
<main class="imp-destination">
  <?php
  while ( have_posts() ) : the_post();
    echo '<article class="imp-destination__content">';
    the_content();
    echo '</article>';
  endwhile;
  ?>
</main>
<?php

get_footer();
