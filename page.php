<?php
/**
 * The Template for displaying all single posts
 */
 $petpal_redux_demo = get_option('redux_demo');
get_header(); ?>
<?php 
    while (have_posts()): the_post();
?>
<main>
    <section class="breadcrumb__area fix">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="breadcrumb__content">
                        <h3 class="title"><?php the_title(); ?></h3>
                    </div>
                </div>
                <?php if(isset($petpal_redux_demo['banner_shape_image_1']['url']) && $petpal_redux_demo['banner_shape_image_1']['url'] != ''){ ?>
                <div class="col-lg-4">
                    <div class="breadcrumb__img">
                        <img src="<?php echo esc_url($petpal_redux_demo['banner_shape_image_1']['url']); ?>" alt="<?php the_title_attribute(); ?>" data-aos="fade-left" data-aos-delay="800">
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <div class="breadcrumb__shape-wrap">
            <?php if(isset($petpal_redux_demo['banner_shape_image_2']['url']) && $petpal_redux_demo['banner_shape_image_2']['url'] != ''){ ?>
            <img src="<?php echo esc_url($petpal_redux_demo['banner_shape_image_2']['url']); ?>" alt="<?php the_title_attribute(); ?>" data-aos="fade-down-right" data-aos-delay="400">
            <?php } ?>
            <?php if(isset($petpal_redux_demo['banner_shape_image_3']['url']) && $petpal_redux_demo['banner_shape_image_3']['url'] != ''){ ?>
            <img src="<?php echo esc_url($petpal_redux_demo['banner_shape_image_3']['url']); ?>" alt="<?php the_title_attribute(); ?>" data-aos="fade-up-left" data-aos-delay="400">
            <?php } ?>
        </div>
    </section>
    <section class="tp-postbox-area pt-100 pb-100">
      <div class="container">
        <div class="row">
          <?php if ( is_active_sidebar( 'sidebar-1' ) ){?>
            <?php if(isset($petpal_redux_demo['blog_sidebar'])  && $petpal_redux_demo['blog_sidebar'] == 1){ ?>
            <div class="col-xl-9 col-lg-8 order-0 order-lg-2" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php }else{ ?>
            <div class="col-xl-9 col-lg-8 sidebar-right">
            <?php } ?>
          <?php }else{ ?>
            <?php if(isset($petpal_redux_demo['blog_sidebar'])  && $petpal_redux_demo['blog_sidebar'] == 1){ ?>
            <div class="col-xl-12 col-lg-12 order-0 order-lg-2" id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <?php }else{ ?>
            <div class="col-xl-12 col-lg-12 sidebar-right">
            <?php } ?>
          <?php } ?>
            <div class="blog-wrapper blog__details-content">
              <?php if ( has_post_thumbnail() ) { ?>
              <div class="blog__details-thumb">
                <a href="<?php the_permalink();?>">
                  <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>"  />
                </a>
              </div>
              <?php } ?>
              <div class="blog_content tp-postbox">
                <div class="content">
                  <?php the_content(); ?>
                </div>
                <?php wp_link_pages( array(
                'before'      => '<div class="pagination page">' . esc_html__( 'Pages:', 'petpal' ),
                'after'       => '</div>',
                'link_before' => '<span class="page-number">',
                'link_after'  => '</span>',
                ) ); ?>
              </div>
              <?php           
                if ( comments_open() || get_comments_number() ) {
                  comments_template();
                }
              ?>
            </div>        
          </div>
          <?php if ( is_active_sidebar( 'sidebar-1' ) ){?>
          <div class="col-xl-3 col-lg-4">
              <aside class="blog-sidebar">
                  <?php get_sidebar();?>
              </aside>
          </div>
          <?php } ?>
        </div>
      </div>
    </section>
</main>
<?php endwhile; ?>
<?php get_footer();?>