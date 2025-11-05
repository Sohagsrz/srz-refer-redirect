<?php
/**
 * Uninstall Script
 *
 * This file is executed when the plugin is uninstalled.
 *
 * @package SRZ_Refer_Redirect
 * @since 1.0.0
 */

// If uninstall not called from WordPress, then exit.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Delete plugin options
delete_option('srz_refer_redirect_options');

// For multisite installations
if (is_multisite()) {
    global $wpdb;
    
    // Get all blog IDs
    $blog_ids = $wpdb->get_col("SELECT blog_id FROM $wpdb->blogs");
    
    foreach ($blog_ids as $blog_id) {
        switch_to_blog($blog_id);
        delete_option('srz_refer_redirect_options');
        restore_current_blog();
    }
}

