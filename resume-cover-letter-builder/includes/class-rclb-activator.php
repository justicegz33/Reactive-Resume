<?php
/**
 * Plugin activation class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Activator {
    
    /**
     * Activate plugin
     */
    public static function activate() {
        // Create database tables
        RCLB_Database::create_tables();
        
        // Set default options
        add_option('rclb_version', RCLB_VERSION);
        add_option('rclb_default_colors', array(
            'primary' => '#2563eb',
            'secondary' => '#64748b',
            'accent' => '#f59e0b',
            'background' => '#ffffff',
            'text' => '#1f2937',
            'text_light' => '#6b7280'
        ));
        
        // Create upload directory
        $upload_dir = wp_upload_dir();
        $rclb_dir = $upload_dir['basedir'] . '/rclb-templates';
        
        if (!file_exists($rclb_dir)) {
            wp_mkdir_p($rclb_dir);
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}