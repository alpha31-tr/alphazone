<!doctype html>
<html class="no-js" <?php language_attributes(); ?>>
<?php $petpal_redux_demo = get_option('redux_demo'); ?>
    <head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) { ?>
        <?php if(isset($petpal_redux_demo['favicon']['url'])){?>
        <link rel="shortcut icon" href="<?php echo esc_url($petpal_redux_demo['favicon']['url']); ?>">
        <?php }?>
    <?php }?>
    <?php wp_head(); ?> 
    </head>

    <?php
    global $post;
    global $current_page_id;
    if (is_page()) {
        $current_page_id = $post->ID;
    } elseif (is_single()) {
        $current_page_id = isset($post) ? $post->ID : 0;
    } else {
        $current_page_id = 27;
    }
    $choose_type = get_post_meta($current_page_id,'_cmb_choose_style', true);
    ?>

    <?php if ($choose_type == 'style1') { ?>
        <?php include 'header/header-1.php';?>
    <?php } elseif($choose_type == 'style2') { ?>
        <?php include 'header/header-2.php';?>
    <?php } elseif($choose_type == 'style3') { ?>
        <?php include 'header/header-3.php';?>
    <?php } elseif($choose_type == 'style4') { ?>
        <?php include 'header/header-4.php';?>
    <?php }else{ ?>
        <?php include 'header/header-2.php';?>
    <?php } ?>