<?php
/**
 * Plugin Name: Dashboard Access Denied
 * Plugin URI: https://github.com/gulshanbasouli/access-denied-wordpress
 * Description: A lightweight WordPress plugin that restricts dashboard access and hides the admin bar for subscribers and non-editor users.
 * Version: 1.0.0
 * Author: Gulshan Chauhan
 * Author URI: https://loeion.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: dashboard-access-denied
 */

// Remove Admin access for subscribers

 /**
 * Disable admin bar for subscribers and who cannot edit posts
 * for subscribers.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function dad_disable_admin_bar() {
    if ( ! current_user_can('edit_posts') ) {
        add_filter('show_admin_bar', '__return_false');
    }
}
add_action( 'after_setup_theme', 'dad_disable_admin_bar' );
 
/**
 * Redirect back to homepage
 */
function dad_redirect_dashboard_access() {

    if (
        ! current_user_can( 'edit_posts' ) &&
        !( defined( 'DOING_AJAX' ) && DOING_AJAX )
    ) {

        wp_redirect( home_url() );
        exit;

    }

}
add_action( 'admin_init', 'dad_redirect_dashboard_access' );
