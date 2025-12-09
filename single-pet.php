<?php
   $petpal_redux_demo = get_option('redux_demo');
   get_header(); 
?>
<?php 
  while (have_posts()): the_post();
?>
<main>
    <?php the_content(); ?>
</main>
<?php endwhile; ?>
<?php
    get_footer();
?>