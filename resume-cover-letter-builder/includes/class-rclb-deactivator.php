<?php
/**
 * Plugin deactivation class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Deactivator {
    
    /**
     * Deactivate plugin
     */
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}