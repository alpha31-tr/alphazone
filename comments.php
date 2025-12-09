<?php
/**
 * The template for displaying Comments.
 *
 * The area of the page that contains comments and the comment form.
 * If the current post is protected by a password and the visitor has not yet
 * entered the password we will return early without loading the comments.
 */
if ( post_password_required() )
    return;
?>
  <?php if ( have_comments() ) : ?>
    <div class="comments-wrap">
        <h3 class="comments-wrap-title"><?php comments_number( esc_html__('0 Comments', 'petpal'), esc_html__('1 Comment', 'petpal'), esc_html__('% Comments', 'petpal') ); ?></h3>
        <div class="latest-comments">
            <ul class="list-wrap">
                <?php wp_list_comments('callback=petpal_theme_comment'); ?>
            </ul>
        </div>
    </div>

    <?php
        if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
    ?>
    <div class="pagination_area">
        <nav>
            <ul class="pagination">
                <li><?php paginate_comments_links( 
                        array(
                            'prev_text' => wp_specialchars_decode('<i class="fa-solid fa-arrow-left-long"></i>',ENT_QUOTES),
                            'next_text' => wp_specialchars_decode('<i class="fa-solid fa-arrow-right-long"></i>',ENT_QUOTES),
                        ));  
                    ?>
                </li>
            </ul>
       </nav>
    </div>
    <?php endif; ?>
    <!-- END PAGINATION --> 
    <?php endif; ?>  
    <?php
      if ( is_singular() ) wp_enqueue_script( "comment-reply" );
          $aria_req = ( $req ? " aria-required='true'" : '' );
          $comment_args = array(       
            'class_form' => 'comment-form',                         
            'title_reply'=> esc_html__( 'Leave a comment', 'petpal' ),
            'fields' => apply_filters( 'comment_form_default_fields', array(
                'author' =>   ' <div class="row gutter-20">
                                    <div class="col-md-4">
                                        <div class="form-grp">
                                            <input type="text" name="author" placeholder="'.esc_attr__('Name', 'petpal').'"/>
                                        </div>
                                    </div>',
                'email' =>    ' <div class="col-md-4">
                                    <div class="form-grp">
                                        <input type="email" name="email" placeholder="'.esc_attr__('Email', 'petpal').'"/>
                                    </div>
                                </div>',
                'website' =>   '<div class="col-md-4">
                                    <div class="form-grp">
                                        <input type="text" placeholder="'.esc_attr__('Website', 'petpal').'"/>
                                    </div>
                                </div></div>',
            ) ),   
            'comment_field' => '<div class="row">
                                    <div class="col-md-12">
                                        <div class="form-grp">
                                            <textarea name="comment" '.$aria_req.' placeholder="'.esc_attr__('Write a comment...', 'petpal').'" required="required" data-error="'.esc_attr__('Please,leave us a message.', 'petpal').'" cols="30" rows="10"></textarea>
                                        </div>
                                    </div>
                                </div>',   
            'label_submit' => esc_html__( 'Post a comment', 'petpal' ),
            'submit_button' =>  '<button type="submit" class="btn">'.esc_attr__(' %4$s', 'petpal').'<svg xmlns="http://www.w3.org/2000/svg" width="24" height="14" viewBox="0 0 24 14" fill="none">
                                <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                <path d="M16 14C16 13.258 16.733 12.15 17.475 11.22C18.429 10.02 19.569 8.973 20.876 8.174C21.856 7.575 23.044 7 24 7M24 7C23.044 7 21.855 6.425 20.876 5.826C19.569 5.026 18.429 3.979 17.475 2.781C16.733 1.85 16 0.739999 16 -6.99382e-07M24 7L6.11959e-07 7" stroke="currentcolor" stroke-width="2"></path>
                                </svg></button>',
            'submit_field' =>   '%1$s %2$s',
            'comment_notes_before' => '',
            'comment_notes_after' => '',                     
          )
    ?>
    <?php if ( comments_open() ) : ?>
      <?php comment_form($comment_args); ?>
    <?php endif; ?>