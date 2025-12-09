<?php
//Custom fields:
require_once get_template_directory() . '/framework/wp_bootstrap_navwalker.php';
require_once get_template_directory() . '/framework/class-ocdi-importer.php';

/**
 * Get theme options
 *
 * @return array Theme options
 */
function petpal_get_options() {
    return get_option('redux_demo');
}

//Theme Set up:
function petpal_theme_setup() {
  /*
   * This theme uses a custom image size for featured images, displayed on
   * "standard" posts and pages.
   */
  add_theme_support('custom-header' );
  add_theme_support('custom-background' );
  $lang = get_template_directory_uri() . '/languages';
  load_theme_textdomain('petpal', $lang);
  add_theme_support('post-thumbnails' );
  // Adds RSS feed links to <head> for posts and comments.
  add_theme_support('automatic-feed-links' );
  // Switches default core markup for search form, comment form, and comments
  // to output valid HTML5.
  add_theme_support('title-tag' );
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list' ) );
  // This theme uses wp_nav_menu() in one location.
  register_nav_menus( array(
    'primary' =>  esc_html__('Primary Menu.', 'petpal' ),
    'footer' =>  esc_html__('Footer Menu.', 'petpal' ),
  ) );
    // This theme uses its own gallery styles.
}
add_action( 'after_setup_theme', 'petpal_theme_setup' );
if ( ! isset( $content_width ) ) $content_width = 900;

function petpal_theme_scripts_styles() {
    wp_enqueue_style('bootstrap', get_template_directory_uri().'/assets/css/bootstrap.min.css');
    wp_enqueue_style('animate', get_template_directory_uri().'/assets/css/animate.min.css');
    wp_enqueue_style('magnific-popup', get_template_directory_uri().'/assets/css/magnific-popup.css');
    wp_enqueue_style('fontawesome-all', get_template_directory_uri().'/assets/css/fontawesome-all.min.css');
    wp_enqueue_style('petpal-flaticon_pet_care', get_template_directory_uri().'/assets/css/flaticon_pet_care.css');
    wp_enqueue_style('odometer', get_template_directory_uri().'/assets/css/odometer.css');
    wp_enqueue_style('swiper-bundle', get_template_directory_uri().'/assets/css/swiper-bundle.min.css');
    wp_enqueue_style('select2', get_template_directory_uri().'/assets/css/select2.min.css');
    wp_enqueue_style('petpal-ui', get_template_directory_uri(). '/assets/css/petpal-ui.css');
    wp_enqueue_style('aos', get_template_directory_uri().'/assets/css/aos.css');
    wp_enqueue_style('petpal-default', get_template_directory_uri().'/assets/css/default.css');
    wp_enqueue_style('petpal-main', get_template_directory_uri().'/assets/css/main.css');
    wp_enqueue_style('petpal-css', get_stylesheet_uri(), array(), '2025-03-14' );

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) )
    wp_enqueue_script('comment-reply' );

    //Javascript
    wp_enqueue_script('bootstrap-bundle', get_template_directory_uri().'/assets/js/bootstrap.bundle.min.js',array(),false,true);
    wp_enqueue_script('jquery-magnific-popup', get_template_directory_uri().'/assets/js/jquery.magnific-popup.min.js',array(),false,true);
    wp_enqueue_script('jquery-odometer', get_template_directory_uri().'/assets/js/jquery.odometer.min.js',array(),false,true);
    wp_enqueue_script('jquery-appear', get_template_directory_uri().'/assets/js/jquery.appear.js',array(),false,true);
    wp_enqueue_script('swiper-bundle', get_template_directory_uri().'/assets/js/swiper-bundle.min.js',array(),false,true);
    wp_enqueue_script('jquery-countdown', get_template_directory_uri().'/assets/js/jquery.countdown.min.js',array(),false,true);
    wp_enqueue_script('svg-inject', get_template_directory_uri().'/assets/js/svg-inject.min.js',array(),false,true);
    wp_enqueue_script('petpal-select2', get_template_directory_uri().'/assets/js/select2.min.js',array(),false,true);

    wp_enqueue_script('jquery-ui-core');
    wp_enqueue_script('jquery-ui-datepicker');
    wp_enqueue_script('jquery-ui-slider');

    wp_enqueue_script('wow', get_template_directory_uri().'/assets/js/wow.min.js',array(),false,true);
    wp_enqueue_script('aos', get_template_directory_uri().'/assets/js/aos.js',array(),false,true);
    wp_enqueue_script('petpal-main', get_template_directory_uri().'/assets/js/main.js',array(),false,true);
}

add_action( 'wp_enqueue_scripts', 'petpal_theme_scripts_styles' );

// Widget Sidebar
function petpal_widgets_init() {
  register_sidebar( array(
    'name'          => esc_html__( 'Primary Sidebar', 'petpal' ),
    'id'            => 'sidebar-1',
    'description'   => esc_html__( 'Appears in the sidebar section of blog pages.', 'petpal' ),
    'before_widget' => '<div id="%1$s" class="blog-widget %2$s" >',
    'after_widget'  => '</div>',
    'before_title'  => '<h4 class="widget-title">',
    'after_title'   => '</h4>'
  ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Pet Sidebar', 'petpal' ),
    'id'            => 'sidebar-pet',
    'description'   => esc_html__( 'Appears in the sidebar section of blog pages.', 'petpal' ),
    'before_widget' => '<div id="%1$s" class="animal__widget %2$s" >',
    'after_widget'  => '</div>',
    'before_title'  => '<h4 class="animal__widget-title">',
    'after_title'   => '</h4>'
  ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Header Sidebar Widget One', 'petpal' ),
    'id'            => 'header-widget-1',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4>',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Header Sidebar Widget Two', 'petpal' ),
    'id'            => 'header-widget-2',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4>',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Header Sidebar Widget Three', 'petpal' ),
    'id'            => 'header-widget-3',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4>',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 01 Widget One', 'petpal' ),
    'id'            => 'footer-widget-11',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => ''
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 01 Widget Two', 'petpal' ),
    'id'            => 'footer-widget-12',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 01 Widget Three', 'petpal' ),
    'id'            => 'footer-widget-13',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 01 Widget Four', 'petpal' ),
    'id'            => 'footer-widget-14',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h2 class="title">',
    'after_title'   => '</h2>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 02 Widget One', 'petpal' ),
    'id'            => 'footer-widget-21',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => ''
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 02 Widget Two', 'petpal' ),
    'id'            => 'footer-widget-22',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 02 Widget Three', 'petpal' ),
    'id'            => 'footer-widget-23',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 02 Widget Four', 'petpal' ),
    'id'            => 'footer-widget-24',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 03 Widget One', 'petpal' ),
    'id'            => 'footer-widget-31',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => ''
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 03 Widget Two', 'petpal' ),
    'id'            => 'footer-widget-32',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 03 Widget Three', 'petpal' ),
    'id'            => 'footer-widget-33',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 03 Widget Four', 'petpal' ),
    'id'            => 'footer-widget-34',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 04 Widget One', 'petpal' ),
    'id'            => 'footer-widget-41',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '',
    'after_title'   => ''
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 04 Widget Two', 'petpal' ),
    'id'            => 'footer-widget-42',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 04 Widget Three', 'petpal' ),
    'id'            => 'footer-widget-43',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
  register_sidebar( array(
    'name'          => esc_html__( 'Footer 04 Widget Four', 'petpal' ),
    'id'            => 'footer-widget-44',
    'before_widget' => '',
    'after_widget'  => '',
    'before_title'  => '<h4 class="footer__widget-title">',
    'after_title'   => '</h4>'
    ) );
}
add_action( 'widgets_init', 'petpal_widgets_init' );

function petpal_custom_theme_setup() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'petpal_custom_theme_setup' );

add_filter( 'yith_wcwl_locate_template', 'petpal_custom_yith_wcwl_template_path', 10, 2 );

function petpal_custom_yith_wcwl_template_path( $located, $template_name ) {
    $custom_template = get_stylesheet_directory() . '/yith-woocommerce-wishlist/' . $template_name;
    if ( file_exists( $custom_template ) ) {
        return $custom_template;
    }
    return $located;
}

function petpal_set_custom_woocommerce_pages() {
    if ( class_exists( 'WooCommerce' ) ) {

        $shop_page = get_posts( array(
            'post_type'   => 'page',
            'title'       => 'Shop Page',
            'posts_per_page' => 1
        ) );
        if ( $shop_page ) {
            update_option( 'woocommerce_shop_page_id', $shop_page[0]->ID );
        }

        $cart_page = get_posts( array(
            'post_type'   => 'page',
            'title'       => 'Cart Page',
            'posts_per_page' => 1
        ) );
        if ( $cart_page ) {
            update_option( 'woocommerce_cart_page_id', $cart_page[0]->ID );
        }

        $checkout_page = get_posts( array(
            'post_type'   => 'page',
            'title'       => 'Checkout Page',
            'posts_per_page' => 1
        ) );
        if ( $checkout_page ) {
            update_option( 'woocommerce_checkout_page_id', $checkout_page[0]->ID );
        }

        $myaccount_page = get_posts( array(
            'post_type'   => 'page',
            'title'       => 'My Account Page',
            'posts_per_page' => 1
        ) );
        if ( $myaccount_page ) {
            update_option( 'woocommerce_myaccount_page_id', $myaccount_page[0]->ID );
        }
    }
}
add_action( 'after_setup_theme', 'petpal_set_custom_woocommerce_pages' );

//function tag widgets
function petpal_tag_cloud_widget($args) {
  $args['number'] = 0; //adding a 0 will display all tags
  $args['largest'] = 18; //largest tag
  $args['smallest'] = 11; //smallest tag
  $args['unit'] = 'px'; //tag font unit
  $args['format'] = 'list'; //ul with a class of wp-tag-cloud
  $args['exclude'] = array(20, 80, 92); //exclude tags by ID
  return $args;
}

add_filter( 'widget_tag_cloud_args', 'petpal_tag_cloud_widget' );

function petpal_excerpt() {
  $options = petpal_get_options();
  if(isset($options['blog_excerpt'])){
    $limit = $options['blog_excerpt'];
  }else{
    $limit = 30;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}

function petpal_excerpt2() {
  $options = petpal_get_options();
  if(isset($options['blog_excerpt_2'])){
    $limit = $options['blog_excerpt_2'];
  }else{
    $limit = 50;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}

add_action( 'woocommerce_product_query', 'petpal_custom_woocommerce_product_query_order', 10, 2 );
function petpal_custom_woocommerce_product_query_order( $q, $query ) {
    $q->set( 'orderby', 'date' );
    $q->set( 'order', 'DESC' );
}

function petpal_search_form( $form ) {
  $form = '
  <form  method="get" action="' . esc_url(home_url('/')) . '">
    <input type="text"  placeholder="'.esc_attr__('Search', 'petpal').'" value="' . get_search_query() . '" name="s" >
    <button type="submit"><i class="icon fa fa-search"></i></button>
  </form>
  ';
  return $form;
}
add_filter( 'get_search_form', 'petpal_search_form' );

function petpal_theme_comment($comment, $args, $depth) {
   $GLOBALS['comment'] = $comment; ?>
    <?php if(get_avatar($comment,$size='115' )!=''){?>
    <li>
      <div class="comments-box">
          <div class="comments-avatar">
              <?php echo get_avatar($comment,$size='115' ); ?>
          </div>
          <div class="comments-text">
              <div class="avatar-name">
                  <h6 class="name"><?php printf( get_comment_author_link()) ?></h6>
                  <span class="date"><?php comment_time(get_option('date_format')); ?></span>
              </div>
              <?php comment_text() ?>
              <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
          </div>
      </div>
    </li>
    <?php }else{?>
    <li>
      <div class="comments-box">
          <div class="comments-text">
              <div class="avatar-name">
                  <h6 class="name"><?php printf( get_comment_author_link()) ?></h6>
                  <span class="date"><?php comment_time(get_option('date_format')); ?></span>
              </div>
              <?php comment_text() ?>
              <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
          </div>
      </div>
    </li>
    <?php }?>
<?php
}

/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1
 * @author     Thomas Griffin <thomasgriffinmedia.com>
 * @author     Gary Jones <gamajo.com>
 * @copyright  Copyright (c) 2014, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/thomasgriffin/TGM-Plugin-Activation
 */
/**
 * Include the TGM_Plugin_Activation class.
 */
require_once get_template_directory() . '/framework/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'petpal_theme_register_required_plugins' );
/**
 * Register the required plugins for this theme.
 *
 * In this example, we register two plugins - one included with the TGMPA library
 * and one from the .org repo.
 *
 * The variable passed to tgmpa_register_plugins() should be an array of plugin
 * arrays.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */

function petpal_theme_register_required_plugins() {
    /**
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $plugins = array(
        // This is an example of how to include a plugin from the WordPress Plugin Repository.

      array(
            'name'      => esc_html__( 'One Click Demo Import', 'petpal' ),
            'slug'      => 'one-click-demo-import',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Contact Form 7', 'petpal' ),
            'slug'      => 'contact-form-7',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Classic Editor', 'petpal' ),
            'slug'      => 'classic-editor',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Classic Widgets', 'petpal' ),
            'slug'      => 'classic-widgets',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Widget Importer & Exporter', 'petpal' ),
            'slug'      => 'widget-importer-&-exporter',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Elementor', 'petpal' ),
            'slug'      => 'elementor',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'WooCommerce', 'petpal' ),
            'slug'      => 'woocommerce',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'YITH WooCommerce Wishlist', 'petpal' ),
            'slug'      => 'yith-woocommerce-wishlist',
            'required'  => true,
        ),
      array(
            'name'                     => esc_html__( 'Petpal Common', 'petpal' ),
            'slug'                     => 'petpal-common',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/petpal-common.zip',
        ),
      array(
            'name'                     => esc_html__( 'Petpal Elementor', 'petpal' ),
            'slug'                     => 'petpal-elementor',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/petpal-elementor.zip',
        ),
    );
    /**
     * Array of configuration settings. Amend each line as needed.
     * If you want the default strings to be available under your own theme domain,
     * leave the strings uncommented.
     * Some of the strings are added into a sprintf, so see the comments at the
     * end of each line for what each argument will be.
     */
    $config = array(
        'default_path' => '',                      // Default absolute path to pre-packaged plugins.
        'menu'         => 'tgmpa-install-plugins', // Menu slug.
        'has_notices'  => true,                    // Show admin notices or not.
        'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
        'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,                   // Automatically activate plugins after installation or not.
        'message'      => '',                      // Message to output right before the plugins table.
        'strings'      => array(
            'page_title'                      => esc_html__( 'Install Required Plugins', 'petpal' ),
            'menu_title'                      => esc_html__( 'Install Plugins', 'petpal' ),
            'installing'                      => esc_html__( 'Installing Plugin: %s', 'petpal' ), // %s = plugin name.
            'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'petpal' ),
            'notice_can_install_required'     => _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'petpal' ), // %1$s = plugin name(s).
            'notice_can_install_recommended'  => _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'petpal' ), // %1$s = plugin name(s).
            'notice_cannot_install'           => _n_noop( 'Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'petpal' ), // %1$s = plugin name(s).
            'notice_can_activate_required'    => _n_noop( 'The following required plugin is currently inactive: %1$s.', 'The following required plugins are currently inactive: %1$s.', 'petpal' ), // %1$s = plugin name(s).
            'notice_can_activate_recommended' => _n_noop( 'The following recommended plugin is currently inactive: %1$s.', 'The following recommended plugins are currently inactive: %1$s.', 'petpal' ), // %1$s = plugin name(s).
            'notice_cannot_activate'          => _n_noop( 'Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'petpal' ), // %1$s = plugin name(s).
            'notice_ask_to_update'            => _n_noop( 'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'petpal' ), // %1$s = plugin name(s).
            'notice_cannot_update'            => _n_noop( 'Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'petpal' ), // %1$s = plugin name(s).
            'install_link'                    => _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'petpal' ),
            'activate_link'                   => _n_noop( 'Begin activating plugin', 'Begin activating plugins', 'petpal' ),
            'return'                          => esc_html__( 'Return to Required Plugins Installer', 'petpal' ),
            'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'petpal' ),
            'complete'                        => esc_html__( 'All plugins installed and activated successfully. %s', 'petpal' ), // %s = dashboard link.
            'nag_type'                        => 'updated' // Determines admin notice type - can only be 'updated', 'update-nag' or 'error'.
        )
    );
    tgmpa( $plugins, $config );
}

?>