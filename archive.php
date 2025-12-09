<?php
     $petpal_redux_demo = get_option('redux_demo');
     get_header(); 
?>
<main>
    <section class="breadcrumb__area fix">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="breadcrumb__content">
                        <h3 class="title">
                            <?php
                                if ( is_day() ) :
                                    printf( esc_html__( 'Daily Archives : %s', 'petpal' ), get_the_date() );
                                elseif ( is_month() ) :
                                    printf( esc_html__( 'Monthly Archives: %s', 'petpal' ), get_the_date(esc_html_x( 'F Y', 'monthly archives date format', 'petpal' ) ) );
                                elseif ( is_year() ) :
                                    printf( esc_html__( 'Yearly Archives: %s', 'petpal' ), get_the_date(esc_html_x( 'Y', 'yearly archives date format', 'petpal' ) ) );
                                else :
                                    echo esc_html__( 'Archives', 'petpal' );
                                endif;
                            ?>
                        </h3>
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
                                <?php echo esc_html__( 'Archives', 'petpal' );?>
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
    <section class="blog__area pt-100 pb-100">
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
                    <div class="row">
                        <?php
                          while (have_posts()): the_post();
                        ?>
                        <?php $featured_image_3 = get_post_meta(get_the_ID(),'_cmb_featured_image_3', true); ?>
                        <div class="col-md-12">
                            <div class="blog__post-item-three blog__post-item-five shine-animate-item">
                                <?php if (wp_get_attachment_url($featured_image_3) !='')  { ?>
                                <div class="blog__post-thumb-three blog__post-thumb-five height-auto shine-animate">
                                    <a href="<?php the_permalink(); ?>"><img src="<?php echo wp_get_attachment_url($featured_image_3);?>" alt="<?php the_title_attribute(); ?>"></a>
                                    <ul class="list-wrap blog__post-tag blog__post-tag-two">
                                        <?php echo get_the_category_list(); ?>
                                    </ul>
                                </div>
                                <?php }elseif( has_post_thumbnail() ){ ?>
                                <div class="blog__post-thumb-three blog__post-thumb-five height-auto shine-animate">
                                    <a href="<?php the_permalink(); ?>"><img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="<?php the_title_attribute(); ?>"></a>
                                    <ul class="list-wrap blog__post-tag blog__post-tag-two">
                                        <?php echo get_the_category_list(); ?>
                                    </ul>
                                </div>
                                <?php } ?>
                                <div class="blog__post-content-three">
                                    <div class="blog__post-meta">
                                        <ul class="list-wrap">
                                            <li><i class="flaticon-calendar"></i><?php the_time(get_option('date_format')); ?></li>
                                            <li><i class="flaticon-user"></i>
                                                <?php if(isset($petpal_redux_demo['blog_by'])){?>
                                                <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['blog_by']));?>
                                                <?php }else{?>
                                                <?php echo esc_html__( 'by', 'petpal' );
                                                }
                                                ?> <?php the_author_posts_link(); ?></li>
                                            <?php if ( is_sticky() ) echo '<span class="sticky">' . esc_html__( 'Sticky', 'petpal' ) . '</span>';?>
                                        </ul>
                                    </div>
                                    <h2 class="title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                    <p><?php if(isset($petpal_redux_demo['blog_excerpt_2'])){?>
                                    <?php echo esc_attr(petpal_excerpt2($petpal_redux_demo['blog_excerpt_2'])); ?>
                                    <?php }else{?>
                                    <?php echo esc_attr(petpal_excerpt2(40)); ?>
                                    <?php } ?></p>
                                    <a href="<?php the_permalink(); ?>" class="btn">
                                        <?php if(isset($petpal_redux_demo['read_more'])){?>
                                        <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['read_more']));?>
                                        <?php }else{?>
                                        <?php echo esc_html__( 'Read More', 'petpal' );
                                        }
                                        ?> 
                                        <svg width="24" height="14" viewBox="0 0 24 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                            <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <nav class="pagination__wrap mt-50">
                        <?php 
                          $pagination = array(
                            'base'      => str_replace( 999999999, '%#%', get_pagenum_link( 999999999 ) ),
                            'format'    => '',
                            'prev_text' => wp_specialchars_decode('<svg xmlns="http://www.w3.org/2000/svg" width="13" height="16" viewBox="0 0 13 16" fill="none">
                                                                <path d="M7.68269 15.811C7.6281 15.871 7.56286 15.9186 7.49083 15.951C7.4188 15.9835 7.34144 16.0001 7.26331 16C7.18518 15.9999 7.10787 15.983 7.03593 15.9503C6.96399 15.9176 6.89889 15.8698 6.84448 15.8097L0.182493 8.48072C0.065486 8.35201 9.53674e-07 8.17939 9.53674e-07 7.99965C9.53674e-07 7.81992 0.065486 7.6473 0.182493 7.51859L6.84448 0.189653C6.89898 0.129633 6.96415 0.0819283 7.03613 0.0493546C7.10811 0.0167809 7.18545 0 7.26358 0C7.34171 0 7.41905 0.0167809 7.49103 0.0493546C7.56302 0.0819283 7.62818 0.129633 7.68269 0.189653C7.79482 0.312741 7.8576 0.477977 7.8576 0.650039C7.8576 0.822101 7.79482 0.987335 7.68269 1.11042L1.41796 7.99965L7.68269 14.8916C7.79444 15.0147 7.85697 15.1796 7.85697 15.3513C7.85697 15.5231 7.79444 15.688 7.68269 15.811ZM12.8251 15.811C12.7705 15.871 12.7053 15.9186 12.6332 15.951C12.5612 15.9835 12.4838 16.0001 12.4057 16C12.3276 15.9999 12.2503 15.983 12.1783 15.9503C12.1064 15.9176 12.0413 15.8698 11.9869 15.8097L5.3249 8.48072C5.20789 8.35201 5.1424 8.17939 5.1424 7.99965C5.1424 7.81992 5.20789 7.6473 5.3249 7.51859L11.9869 0.189653C12.0414 0.129633 12.1066 0.0819283 12.1785 0.0493546C12.2505 0.0167809 12.3279 0 12.406 0C12.4841 0 12.5615 0.0167809 12.6334 0.0493546C12.7054 0.0819283 12.7706 0.129633 12.8251 0.189653C12.9372 0.312741 13 0.477977 13 0.650039C13 0.822101 12.9372 0.987335 12.8251 1.11042L6.56036 7.99965L12.8251 14.8916C12.9368 15.0147 12.9994 15.1796 12.9994 15.3513C12.9994 15.5231 12.9368 15.688 12.8251 15.811Z" fill="currentcolor"></path>
                                                                </svg>',ENT_QUOTES),
                            'next_text' => wp_specialchars_decode('<svg xmlns="http://www.w3.org/2000/svg" width="13" height="16" viewBox="0 0 13 16" fill="none">
                                                                <path d="M5.31731 15.811C5.3719 15.871 5.43714 15.9186 5.50917 15.951C5.5812 15.9835 5.65856 16.0001 5.73669 16C5.81482 15.9999 5.89213 15.983 5.96407 15.9503C6.03601 15.9176 6.10111 15.8698 6.15552 15.8097L12.8175 8.48072C12.9345 8.35201 13 8.17939 13 7.99965C13 7.81992 12.9345 7.6473 12.8175 7.51859L6.15552 0.189653C6.10102 0.129633 6.03585 0.0819283 5.96387 0.0493546C5.89189 0.0167809 5.81455 0 5.73642 0C5.65829 0 5.58095 0.0167809 5.50897 0.0493546C5.43698 0.0819283 5.37182 0.129633 5.31731 0.189653C5.20518 0.312741 5.1424 0.477977 5.1424 0.650039C5.1424 0.822101 5.20518 0.987335 5.31731 1.11042L11.582 7.99965L5.31731 14.8916C5.20556 15.0147 5.14303 15.1796 5.14303 15.3513C5.14303 15.5231 5.20556 15.688 5.31731 15.811ZM0.174909 15.811C0.2295 15.871 0.294735 15.9186 0.366764 15.951C0.438792 15.9835 0.516155 16.0001 0.594286 16C0.672417 15.9999 0.749732 15.983 0.821668 15.9503C0.893604 15.9176 0.958702 15.8698 1.01312 15.8097L7.6751 8.48072C7.79211 8.35201 7.8576 8.17939 7.8576 7.99965C7.8576 7.81992 7.79211 7.6473 7.6751 7.51859L1.01312 0.189653C0.958616 0.129633 0.89345 0.0819283 0.821467 0.0493546C0.749485 0.0167809 0.672146 0 0.594015 0C0.515884 0 0.438545 0.0167809 0.366563 0.0493546C0.29458 0.0819283 0.229414 0.129633 0.174909 0.189653C0.0627762 0.312741 0 0.477977 0 0.650039C0 0.822101 0.0627762 0.987335 0.174909 1.11042L6.43964 7.99965L0.174909 14.8916C0.0631609 15.0147 0.000626815 15.1796 0.000626815 15.3513C0.000626815 15.5231 0.0631609 15.688 0.174909 15.811Z" fill="currentcolor"></path>
                                                                </svg>',ENT_QUOTES),
                            'type'      => 'list',
                            'end_size'    => 3,
                            'mid_size'    => 3
                          );
                          if(paginate_links( $pagination ) != ''){
                            $return =  paginate_links( $pagination );
                            echo str_replace( "<ul class='page-numbers'>", '<ul class="pagination list-wrap">', $return );
                          }
                        ?>  
                    </nav>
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
<?php
    get_footer();
?>