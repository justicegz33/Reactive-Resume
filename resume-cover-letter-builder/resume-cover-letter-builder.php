<?php
/**
 * Plugin Name: Resume & Cover Letter Builder
 * Plugin URI: https://example.com
 * Description: Build professional resumes and cover letters with live preview and PDF export
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: resume-cover-letter-builder
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('RCLB_VERSION', '1.0.0');
define('RCLB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RCLB_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-admin.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-pdf-generator.php';

// Initialize the plugin
function rclb_init() {
    $admin = new RCLB_Admin();
    $admin->init();
}
add_action('plugins_loaded', 'rclb_init');

// Activation hook
function rclb_activate() {
    // Create database tables if needed
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'rclb_activate');

// Deactivation hook
function rclb_deactivate() {
    flush_rewrite_rules();
}
register_deactivation_hook(__FILE__, 'rclb_deactivate');
