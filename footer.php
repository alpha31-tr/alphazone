<?php $nuur_redux_demo = get_option('redux_demo');?>
      <?php
      global $current_page_id;
      $choose_footer = get_post_meta($current_page_id,'_cmb_choose_footer', true);
      ?>

      <?php if ($choose_footer == 'footer1') { ?>
        <?php include 'footer/footer-1.php';?>
      <?php }elseif ($choose_footer == 'footer2') { ?>
        <?php include 'footer/footer-2.php';?>
      <?php }elseif ($choose_footer == 'footer3') { ?>
        <?php include 'footer/footer-3.php';?>
      <?php }elseif ($choose_footer == 'footer4') { ?>
        <?php include 'footer/footer-4.php';?>
      <?php } else { ?>
        <?php include 'footer/footer-3.php';?>
      <?php } ?>
  <?php wp_footer(); ?>
</body>
</html>