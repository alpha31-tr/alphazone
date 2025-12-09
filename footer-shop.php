<?php $petpal_redux_demo = get_option('redux_demo');?> 
    <footer>
        <div class="footer__area">
            <?php if(isset($petpal_redux_demo['footer_newsletter'])  && $petpal_redux_demo['footer_newsletter'] == 1){ ?>
            <div class="footer__newsletter-three">
                <div class="container">
                    <div class="row align-items-center">
                        <?php if(isset($petpal_redux_demo['footer_newsletter_title']) && $petpal_redux_demo['footer_newsletter_title'] != ''){?>
                        <div class="col-lg-5">
                            <div class="footer__newsletter-content">
                                <h2 class="title"><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['footer_newsletter_title']));?></h2>
                            </div>
                        </div>
                        <?php } ?>
                        <?php if(isset($petpal_redux_demo['footer_newsletter_form']) && $petpal_redux_demo['footer_newsletter_form'] != ''){?>
                        <div class="col-lg-7">
                            <?php echo do_shortcode(wp_specialchars_decode($petpal_redux_demo['footer_newsletter_form'])); ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php } ?>
            <?php if(isset($petpal_redux_demo['footer_top'])  && $petpal_redux_demo['footer_top'] == 1){ ?>
            <div class="footer__top footer__top-three fix">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="footer__widget">
                                <div class="footer__logo">
                                    <a href="<?php echo esc_url(home_url('/')); ?>">
                                        <?php if(isset($petpal_redux_demo['footer_logo']['url']) && $petpal_redux_demo['footer_logo']['url'] != ''){?>
                                        <img src="<?php echo esc_url($petpal_redux_demo['footer_logo']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                        <?php }else{ ?>
                                        <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/logo/w_logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                        <?php } ?>
                                    </a>
                                </div>
                                <?php if ( is_active_sidebar( 'footer-widget-41' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-widget-41' ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                            <div class="footer__widget">
                                <?php if ( is_active_sidebar( 'footer-widget-42' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-widget-42' ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                            <div class="footer__widget">
                                <?php if ( is_active_sidebar( 'footer-widget-43' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-widget-43' ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                            <div class="footer__widget">
                                <?php if ( is_active_sidebar( 'footer-widget-44' )  ) : ?>
                                <?php dynamic_sidebar( 'footer-widget-44' ); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer__shape-wrap">
                    <?php if(isset($petpal_redux_demo['footer_shape_image_1']['url']) && $petpal_redux_demo['footer_shape_image_1']['url'] != ''){ ?>
                    <img src="<?php echo esc_url($petpal_redux_demo['footer_shape_image_1']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>" data-aos="fade-up-right" data-aos-delay="400">
                    <?php } ?>
                    <?php if(isset($petpal_redux_demo['footer_shape_image_2']['url']) && $petpal_redux_demo['footer_shape_image_2']['url'] != ''){ ?>
                    <img src="<?php echo esc_url($petpal_redux_demo['footer_shape_image_2']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>" data-aos="fade-up-left" data-aos-delay="400">
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
            <div class="footer__bottom footer__bottom-two">
                <div class="container">
                    <div class="row align-items-center">
                        <?php if(isset($petpal_redux_demo['footer_menu'])  && $petpal_redux_demo['footer_menu'] == 1){ ?>
                            <?php if(isset($petpal_redux_demo['footer_description']) && $petpal_redux_demo['footer_description'] != ''){?>
                            <div class="col-lg-5">
                                <div class="copyright-text copyright-text-three">
                                    <p><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['footer_description']));?></p>
                                </div>
                            </div>
                            <?php }else{ ?>
                            <div class="col-lg-5">
                                <div class="copyright-text copyright-text-three">
                                    <p><?php echo esc_html__( 'Copyright © 2025. All Rights Reserved.', 'petpal' );?></p>
                                </div>
                            </div>
                            <?php } ?>
                            <div class="col-lg-7">
                                <div class="footer__bottom-menu footer__bottom-menu-two">
                                    <?php 
                                        wp_nav_menu( 
                                        array( 
                                          'theme_location' => 'footer',
                                          'container' => '',
                                          'menu_class' => '', 
                                          'menu_id' => '',
                                          'menu'            => '',
                                          'container_class' => '',
                                          'container_id'    => '',
                                          'echo'            => true,
                                          'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                                          'walker'            => new Petpal_Wp_Bootstrap_Navwalker(),
                                          'before'          => '',
                                          'after'           => '',
                                          'link_before'     => '',
                                          'link_after'      => '',
                                          'items_wrap'      => '<ul class="list-wrap %2$s">%3$s</ul>',
                                          'depth'           => 0,        
                                          )
                                    ); ?>
                                </div>
                            </div>
                        <?php }else{ ?>
                        <?php if(isset($petpal_redux_demo['footer_description']) && $petpal_redux_demo['footer_description'] != ''){?>
                            <div class="col-lg-12">
                                <div class="copyright-text copyright-text-three text-center">
                                    <p><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['footer_description']));?></p>
                                </div>
                            </div>
                            <?php }else{ ?>
                            <div class="col-lg-12">
                                <div class="copyright-text copyright-text-three text-center">
                                    <p><?php echo esc_html__( 'Copyright © 2025. All Rights Reserved.', 'petpal' );?></p>
                                </div>
                            </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <?php wp_footer(); ?>
  </body>
</html>