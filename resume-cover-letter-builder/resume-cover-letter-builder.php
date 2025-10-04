<?php
/**
 * Plugin Name: Resume & Cover Letter Builder
 * Plugin URI: https://example.com/resume-cover-letter-builder
 * Description: A comprehensive WordPress plugin for building resumes and cover letters with live preview, templates, and PDF download functionality.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: resume-cover-letter-builder
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('RCLB_PLUGIN_FILE', __FILE__);
define('RCLB_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RCLB_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RCLB_VERSION', '1.0.0');

// Include required files
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-activator.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-deactivator.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-database.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-admin.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-public.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-ajax.php';
require_once RCLB_PLUGIN_DIR . 'includes/class-rclb-pdf-generator.php';

/**
 * Main plugin class
 */
class Resume_Cover_Letter_Builder {
    
    /**
     * Plugin instance
     */
    private static $instance = null;
    
    /**
     * Get plugin instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        add_action('init', array($this, 'init'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array('RCLB_Activator', 'activate'));
        register_deactivation_hook(__FILE__, array('RCLB_Deactivator', 'deactivate'));
    }
    
    /**
     * Initialize plugin
     */
    public function init() {
        // Initialize admin
        if (is_admin()) {
            new RCLB_Admin();
        }
        
        // Initialize public
        new RCLB_Public();
        
        // Initialize AJAX
        new RCLB_Ajax();
    }
    
    /**
     * Load plugin textdomain
     */
    public function load_textdomain() {
        load_plugin_textdomain('resume-cover-letter-builder', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
}

// Initialize the plugin
Resume_Cover_Letter_Builder::get_instance();