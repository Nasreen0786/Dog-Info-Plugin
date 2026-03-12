<?php
/*
Plugin Name: Dog Info
Description: A plugin to fetch and display dog breeds information.
Version: 1.0
Author: Dog Info Plugin
*/

// Define constants for the plugin path and URL
define('DOG_INFO_BASEPATH', plugin_dir_path(__FILE__));
define('DOG_INFO_BASEURL', plugin_dir_url(__FILE__));
require DOG_INFO_BASEPATH . 'src/functions.php';

function enqueue_custom_files() {
    wp_enqueue_style('custom-style', plugin_dir_url(__FILE__) . 'css/style.css');
}
add_action('wp_enqueue_scripts', 'enqueue_custom_files');

/**
 * Create admin menu item
 */
function wp_dog_info_setting() {
    add_menu_page(
        __('Dog Info Settings', 'dog-info'),
        'Dog Info Settings',
        'manage_options',
        'dog-info-settings',
        'my_custom_menu_page',
        'dashicons-pets',
        6
    );
}
add_action('admin_menu', 'wp_dog_info_setting');

function my_custom_menu_page() {
   include_once DOG_INFO_BASEPATH . 'src/admin/dog_info_api.php';
   wp_enqueue_style('custom-style', plugin_dir_url(__FILE__) . 'src/admin/css/style.css');
}

// Create table into database on plugin activation
register_activation_hook(__FILE__, 'dog_info_create_table');
function dog_info_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'dog_info_api';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        dog_info_api_breeds varchar(255) NOT NULL,
        dog_info_api_facts varchar(255) NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Function to delete table when plugin is deactivated
register_deactivation_hook(__FILE__, 'dog_info_drop_table');
function dog_info_drop_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'dog_info_api';
    $sql = "DROP TABLE IF EXISTS $table_name";
    $wpdb->query($sql);
}
?>
