<?php
/**
 * The Sidebar containing the main widget area
 */
?>
<?php if ( is_active_sidebar( 'sidebar-pet' ) ) : ?>
	<?php dynamic_sidebar( 'sidebar-pet' ); ?>
<?php endif; ?> 