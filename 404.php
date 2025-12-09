<?php
/**
 * The template for displaying 404 pages (Not Found)
 */
    $petpal_redux_demo = get_option('redux_demo');
    get_header(); 
?> 
<main class="fix">
    <section class="breadcrumb__area fix">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="breadcrumb__content">
                        <h3 class="title">
                            <?php if(isset($petpal_redux_demo['404_heading'])){?>
                            <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['404_heading']));?>
                            <?php }else{?>
                            <?php echo esc_html__( 'Error Page', 'petpal' );
                            }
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
                                <?php if(isset($petpal_redux_demo['404_text'])){?>
                                <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['404_text']));?>
                                <?php }else{?>
                                <?php echo esc_html__( '404', 'petpal' );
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
    <section class="error__area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="error__img">
                        <?php if(isset($petpal_redux_demo['404_image']['url']) && $petpal_redux_demo['404_image']['url'] != ''){ ?>
                        <img src="<?php echo esc_url($petpal_redux_demo['404_image']['url']); ?>" alt="<?php the_title_attribute(); ?>">
                        <?php }else{ ?>
                        <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/images/error_img.png" alt="<?php the_title_attribute(); ?>">
                        <?php } ?>
                    </div>
                    <div class="error__content">
                        <h2 class="title">
                            <?php if(isset($petpal_redux_demo['404_title'])){?>
                            <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['404_title']));?>
                            <?php }else{?>
                            <?php echo esc_html__( 'OOPS! Nothing Was Found', 'petpal' );
                            }
                            ?>
                        </h2>
                        <p>
                            <?php if(isset($petpal_redux_demo['404_description'])){?>
                            <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['404_description']));?>
                            <?php }else{?>
                            <?php echo esc_html__( 'Oops! it could be you or us, there is no page here. It might have been moved or deleted. Back To Home', 'petpal' );
                            }
                            ?>
                        </p>
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">
                            <?php if(isset($petpal_redux_demo['404_button'])){?>
                            <?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['404_button']));?>
                            <?php }else{?>
                            <?php echo esc_html__( 'Back To Home Page', 'petpal' );
                            }
                            ?> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="14" viewBox="0 0 24 14" fill="none">
                                <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php
  get_footer();
?> 