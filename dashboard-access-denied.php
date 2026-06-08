<?php
/**
*Plugin Name: Dashboard Access Denied
*Author: Gulshan Chauhan
*Author URI: https://www.wordpress.com
*Description: A lightweight WordPress plugin that restricts dashboard access and hides the admin bar for subscribers and non-editor users.
*Plugin URI:  https://github.com/gulshanbasouli/access-denied-wordpress
Version: 1.0.0
*/

// Remove Admin access for subscribers

 /**
 * Disable admin bar for subscribers and who cannot edit posts
 * for subscribers.
 */
function LIDisabled() {
    if ( ! current_user_can('edit_posts') ) {
        add_filter('show_admin_bar', '__return_false');
    }
}
add_action( 'after_setup_theme', 'LIDisabled' );
 
/**
 * Redirect back to homepage
 */
function LIRedirect() {

    if (
        ! current_user_can( 'edit_posts' ) &&
        !( defined( 'DOING_AJAX' ) && DOING_AJAX )
    ) {

        wp_redirect( home_url() );
        exit;

    }

}
add_action( 'admin_init', 'LIRedirect' );
