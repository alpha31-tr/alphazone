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
    <body id="post-<?php the_ID(); ?>" <?php body_class(); ?>>
      <?php wp_body_open(); ?>
      <div id="preloader">
          <div id="loader" class="loader">
              <div class="loader-container">
                  <?php if(isset($petpal_redux_demo['preloader']['url']) && $petpal_redux_demo['preloader']['url'] != ''){?>
                  <div class="loader-icon"><img src="<?php echo esc_url($petpal_redux_demo['preloader']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>"></div>
                  <?php }else{ ?>
                  <div class="loader-icon"><img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/logo/preloader.svg" alt="<?php bloginfo( 'name' ); ?>"></div>
                  <?php } ?>
              </div>
          </div>
      </div>
      <button class="scroll__top scroll-to-target" data-target="html">
          <i class="fas fa-angle-up"></i>
      </button>
      <header>
          <div id="header-fixed-height"></div>
          <div class="tg-header__top">
              <div class="container">
                  <div class="row">
                      <div class="col-xl-6 col-lg-8">
                          <ul class="tg-header__top-info left-side list-wrap">
                              <?php if(isset($petpal_redux_demo['header_location']) && $petpal_redux_demo['header_location'] != ''){?>
                              <li><i class="flaticon-placeholder"></i><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_location']));?></li>
                              <?php } ?>
                              <?php if(isset($petpal_redux_demo['header_email']) && $petpal_redux_demo['header_email'] != ''){?>
                              <li><i class="flaticon-mail"></i><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_link_email']));?>"><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_email']));?></a></li>
                              <?php } ?>
                          </ul>
                      </div>
                      <div class="col-xl-6 col-lg-4">
                          <ul class="tg-header__top-right list-wrap">
                              <?php if(isset($petpal_redux_demo['header_phone']) && $petpal_redux_demo['header_phone'] != ''){?>
                              <li><i class="flaticon-phone"></i><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_phone_text']));?> <a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_link_phone']));?>"><?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_phone']));?></a></li>
                              <?php } ?>
                              <li class="tg-header__top-social">
                                  <ul class="list-wrap">
                                      <?php if(isset($petpal_redux_demo['facebook']) && $petpal_redux_demo['facebook'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['facebook']));?>" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['twitter']) && $petpal_redux_demo['twitter'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['twitter']));?>" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['whatsapp']) && $petpal_redux_demo['whatsapp'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['whatsapp']));?>" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['instagram']) && $petpal_redux_demo['instagram'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['instagram']));?>" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['linkedin']) && $petpal_redux_demo['linkedin'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['linkedin']));?>" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['youtube']) && $petpal_redux_demo['youtube'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['youtube']));?>" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['pinterest']) && $petpal_redux_demo['pinterest'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['pinterest']));?>" target="_blank"><i class="fab fa-pinterest"></i></a></li>
                                      <?php } ?>
                                      <?php if(isset($petpal_redux_demo['tiktok']) && $petpal_redux_demo['tiktok'] != ''){?>
                                      <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['tiktok']));?>" target="_blank"><i class="fab fa-tiktok"></i></a></li>
                                      <?php } ?>
                                  </ul>
                              </li>
                          </ul>
                      </div>
                  </div>
              </div>
          </div>
          <div id="sticky-header" class="tg-header__area tg-header__area-four">
              <div class="container">
                  <div class="row">
                      <div class="col-12">
                          <div class="tgmenu__wrap">
                              <nav class="tgmenu__nav">
                                  <div class="logo">
                                      <a href="<?php echo esc_url(home_url('/')); ?>">
                                         <?php if(isset($petpal_redux_demo['logo']['url']) && $petpal_redux_demo['logo']['url'] != ''){?>
                                         <img src="<?php echo esc_url($petpal_redux_demo['logo']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                         <?php }else{ ?>
                                         <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                         <?php } ?>
                                      </a>
                                  </div>
                                  <div class="tgmenu__navbar-wrap tgmenu__navbar-wrap-two tgmenu__main-menu d-none d-xl-flex">
                                      <?php 
                                        wp_nav_menu( 
                                        array( 
                                          'theme_location' => 'primary',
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
                                          'items_wrap'      => '<ul class="navigation %2$s">%3$s</ul>',
                                          'depth'           => 0,        
                                          )
                                      ); ?>
                                  </div>
                                  <?php if(isset($petpal_redux_demo['header_search'])  && $petpal_redux_demo['header_search'] == 1){ ?>
                                  <div class="tgmenu__search">
                                      <form method="post" action="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['link_search_pet']));?>" class="tgmenu__search-form">
                                          <input type="text" name="s_pet_keyword" id="s_pet_keyword" placeholder="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_sidebar_search_placeholder']));?>">
                                          <div class="select-grp">
                                              <select class="form-select" name="s_pet_cat" aria-label="<?php echo esc_attr__('Default select example','petpal');?>" style="width: 130px">
                                                  <option selected disabled><?php echo esc_html__( 'All Categories', 'petpal' );?></option>
                                                  <option value="dog"><?php echo esc_html__( 'Dog', 'petpal' );?></option>
                                                  <option value="cat"><?php echo esc_html__( 'Cat', 'petpal' );?></option>
                                                  <option value="rabbit"><?php echo esc_html__( 'Rabbit', 'petpal' );?></option>
                                                  <option value="bird"><?php echo esc_html__( 'Bird', 'petpal' );?></option>
                                                  <option value="others"><?php echo esc_html__( 'Others', 'petpal' );?></option>
                                              </select>
                                          </div>
                                          <button type="submit"><i class="flaticon-loupe"></i></button>
                                      </form>
                                  </div>
                                  <?php } ?>
                                  <div class="tgmenu__action tgmenu__action-three d-none d-md-block">
                                      <ul class="list-wrap">
                                          <?php if(isset($petpal_redux_demo['header_wishlist'])  && $petpal_redux_demo['header_wishlist'] == 1){ ?>
                                          <li class="header-wishlist">
                                              <a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_link_wishlist']));?>">
                                                  <i class="flaticon-love"></i>
                                              </a>
                                          </li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['header_cart'])  && $petpal_redux_demo['header_cart'] == 1){ ?>
                                          <li class="header-cart header-cart-two">
                                              <strong class="price"><?php echo WC()->cart->get_cart_total(); ?></strong>
                                              <a href="<?php echo esc_url( wc_get_cart_url() ); ?>">
                                                  <i class="flaticon-shopping-bag"></i>
                                                  <span><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                                              </a>
                                          </li>
                                          <?php } ?>
                                      </ul>
                                  </div>
                                  <div class="mobile-nav-toggler">
                                      <i class="flaticon-layout"></i>
                                  </div>
                              </nav>
                          </div>
                          <div class="tgmobile__menu">
                              <nav class="tgmobile__menu-box">
                                  <div class="close-btn"><i class="fas fa-times"></i></div>
                                  <div class="nav-logo">
                                      <a href="<?php echo esc_url(home_url('/')); ?>">
                                         <?php if(isset($petpal_redux_demo['logo']['url']) && $petpal_redux_demo['logo']['url'] != ''){?>
                                         <img src="<?php echo esc_url($petpal_redux_demo['logo']['url']); ?>" alt="<?php bloginfo( 'name' ); ?>">
                                         <?php }else{ ?>
                                         <img src="<?php echo esc_url(get_template_directory_uri());?>/assets/img/logo/logo.png" alt="<?php bloginfo( 'name' ); ?>">
                                         <?php } ?>
                                      </a>
                                  </div>
                                  <div class="tgmobile__search">
                                      <form>
                                          <?php if(isset($petpal_redux_demo['header_sidebar_search_placeholder']) && $petpal_redux_demo['header_sidebar_search_placeholder'] != ''){?>
                                          <input type="search" name="s" placeholder="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['header_sidebar_search_placeholder']));?>">
                                          <?php } ?>
                                          <button><i class="fas fa-search"></i></button>
                                      </form>
                                  </div>
                                  <div class="tgmobile__menu-outer">
                                  </div>
                                  <div class="social-links">
                                      <ul class="list-wrap">
                                          <?php if(isset($petpal_redux_demo['facebook']) && $petpal_redux_demo['facebook'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['facebook']));?>" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['twitter']) && $petpal_redux_demo['twitter'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['twitter']));?>" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['whatsapp']) && $petpal_redux_demo['whatsapp'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['whatsapp']));?>" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['instagram']) && $petpal_redux_demo['instagram'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['instagram']));?>" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['linkedin']) && $petpal_redux_demo['linkedin'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['linkedin']));?>" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['youtube']) && $petpal_redux_demo['youtube'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['youtube']));?>" target="_blank"><i class="fab fa-youtube"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['pinterest']) && $petpal_redux_demo['pinterest'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['pinterest']));?>" target="_blank"><i class="fab fa-pinterest"></i></a></li>
                                          <?php } ?>
                                          <?php if(isset($petpal_redux_demo['tiktok']) && $petpal_redux_demo['tiktok'] != ''){?>
                                          <li><a href="<?php echo wp_specialchars_decode(esc_attr($petpal_redux_demo['tiktok']));?>" target="_blank"><i class="fab fa-tiktok"></i></a></li>
                                          <?php } ?>
                                      </ul>
                                  </div>
                              </nav>
                          </div>
                          <div class="tgmobile__menu-backdrop"></div>
                      </div>
                  </div>
              </div>
          </div>
      </header>