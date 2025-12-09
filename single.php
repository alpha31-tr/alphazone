<?php
   $petpal_redux_demo = get_option('redux_demo');
   get_header(); 
?>
<?php 
    while (have_posts()): the_post();
?>
<?php $job_user = get_the_author_meta('job');?>
<?php $link_facebook_share = get_post_meta(get_the_ID(),'_cmb_link_facebook_share', true); ?>
<?php $link_twitter_share = get_post_meta(get_the_ID(),'_cmb_link_twitter_share', true); ?>
<?php $link_whatsapp_share = get_post_meta(get_the_ID(),'_cmb_link_whatsapp_share', true); ?>
<?php $link_instagram_share = get_post_meta(get_the_ID(),'_cmb_link_instagram_share', true); ?>
<?php $link_youtube_share = get_post_meta(get_the_ID(),'_cmb_link_youtube_share', true); ?>
<main>
    <section class="breadcrumb__area fix">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="breadcrumb__content">
                        <h3 class="title"><?php the_title(); ?></h3>
                        <nav class="breadcrumb">
                            <span property="itemListElement" typeof="ListItem">
                                <a href="<?php echo esc_url(home_url('/')); ?>">
                                    <?php if(isset($petpal_redux_demo['home_text'])){?>
                                    <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['home_text']));?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Home', 'petpal' );
                                    }
                                    ?>
                                </a>
                            </span>
                            <span class="breadcrumb-separator"><i class="flaticon-right-arrow-angle"></i></span>
                            <span property="itemListElement" typeof="ListItem">
                                <?php if(isset($petpal_redux_demo['blog_details_text_item'])){?>
                                <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['blog_details_text_item']));?>
                                <?php }else{?>
                                <?php echo esc_html__( 'Blog Details', 'petpal' );
                                }
                                ?>
                            </span>
                        </nav>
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
    <section class="blog__details-area pt-100 pb-100">
        <div class="container">
            <div class="row">
                <?php if ( is_active_sidebar( 'sidebar-1' ) ){?>
                    <?php if(isset($petpal_redux_demo['blog_sidebar'])  && $petpal_redux_demo['blog_sidebar'] == 1){ ?>
                    <div class="col-xl-9 col-lg-8 order-0 order-lg-2">
                    <?php }else{ ?>
                    <div class="col-xl-9 col-lg-8 sidebar-right">
                    <?php } ?>
                <?php }else{ ?>
                    <?php if(isset($petpal_redux_demo['blog_sidebar'])  && $petpal_redux_demo['blog_sidebar'] == 1){ ?>
                    <div class="col-xl-12 col-lg-12 order-0 order-lg-2">
                    <?php }else{ ?>
                    <div class="col-xl-12 col-lg-12 sidebar-right">
                    <?php } ?>
                <?php } ?>
                    <div class="blog__details-wrap">
                        <?php if( has_post_thumbnail() ) { ?>
                        <div class="blog__details-thumb">
                            <img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>">
                        </div>
                        <?php } ?>
                        <div class="blog__details-content">
                            <div class="blog__post-meta">
                                <ul class="list-wrap">
                                    <li><i class="flaticon-user"></i>
                                        <?php if(isset($petpal_redux_demo['blog_by'])){?>
                                         <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['blog_by']));?>
                                        <?php }else{?>
                                        <?php echo esc_html__( 'BY', 'petpal' );
                                        }
                                        ?> <?php the_author_posts_link(); ?>
                                    </li>
                                    <li><i class="flaticon-calendar"></i><?php the_time(get_option('date_format')); ?></li>
                                    <li>
                                        <i class="fas fa-tags"></i>
                                        <?php echo get_the_category_list(','); ?>
                                    </li>
                                    <li><i class="far fa-comment-alt"></i><?php comments_number( esc_html__('0 Comments', 'petpal'), esc_html__('01 Comment', 'petpal'), esc_html__('0% Comments', 'petpal') ); ?></li>
                                </ul>
                                <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'petpal' ) . '</span>';?>
                            </div>
                            <?php the_content(); ?>
                            <?php wp_link_pages( array(
                                'before'      => '<div class="pagination page">' . esc_html__( 'Pages:', 'petpal' ),
                                'after'       => '</div>',
                                'link_before' => '<span class="page-number">',
                                'link_after'  => '</span>',) ); 
                            ?>
                            <?php if(isset($petpal_redux_demo['blog_tag_share'])  && $petpal_redux_demo['blog_tag_share'] == 1){ ?>
                            <div class="blog__details-content-bottom">
                                <div class="row align-items-center">
                                    <div class="col-md-7">
                                        <div class="post-tags">
                                            <h5 class="title">
                                                <?php if(isset($petpal_redux_demo['blog_tag_text'])){?>
                                                <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['blog_tag_text']));?>
                                                <?php }else{?>
                                                <?php echo esc_html__( 'Tags:', 'petpal' );
                                                }
                                                ?>
                                            </h5>
                                            <ul class="list-wrap">
                                                <?php echo get_the_tag_list(); ?>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="blog-post-share">
                                            <h5 class="title">
                                                <?php if(isset($petpal_redux_demo['blog_share_text'])){?>
                                                <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['blog_share_text']));?>
                                                <?php }else{?>
                                                <?php echo esc_html__( 'Share :', 'petpal' );
                                                }
                                                ?>
                                            </h5>
                                            <ul class="list-wrap">
                                                <?php if ($link_facebook_share !='')  { ?>
                                                <li><a href="<?php echo html_entity_decode(esc_attr($link_facebook_share));?>" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                                <?php } ?>
                                                <?php if ($link_twitter_share !='')  { ?>
                                                <li><a href="<?php echo html_entity_decode(esc_attr($link_twitter_share));?>" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                                <?php } ?>
                                                <?php if ($link_whatsapp_share !='')  { ?>
                                                <li><a href="<?php echo html_entity_decode(esc_attr($link_whatsapp_share));?>" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                                                <?php } ?>
                                                <?php if ($link_instagram_share !='')  { ?>
                                                <li><a href="<?php echo html_entity_decode(esc_attr($link_instagram_share));?>" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                                <?php } ?>
                                                <?php if ($link_youtube_share !='')  { ?>
                                                <li><a href="<?php echo html_entity_decode(esc_attr($link_youtube_share));?>" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                                <?php } ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php if(isset($petpal_redux_demo['blog_author'])  && $petpal_redux_demo['blog_author'] == 1){ ?>
                    <div class="blog-avatar-wrap">
                        <div class="blog-avatar-img">
                            <?php echo get_avatar(get_the_author_meta('user_email'),$size='115', $default='http://0.gravatar.com/avatar/ad516503a11cd5ca435acc9bb6523536?s=115' );?>
                        </div>
                        <div class="blog-avatar-info">
                            <span class="designation"><?php echo html_entity_decode(esc_attr($job_user));?></span>
                            <h4 class="name"><?php the_author_posts_link(); ?></h4>
                            <p><?php echo get_the_author_meta( 'description'); ?></p>
                        </div>
                    </div>
                    <?php } ?>
                    <?php comments_template();?>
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
<?php
get_footer();
?>