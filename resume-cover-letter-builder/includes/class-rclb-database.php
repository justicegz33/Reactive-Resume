<?php
/**
 * Database operations class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Database {
    
    /**
     * Create database tables
     */
    public static function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Resume table
        $resume_table = $wpdb->prefix . 'rclb_resumes';
        $resume_sql = "CREATE TABLE $resume_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            title varchar(255) NOT NULL,
            template varchar(50) NOT NULL DEFAULT 'modern',
            data longtext NOT NULL,
            colors longtext NOT NULL,
            text_settings longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id)
        ) $charset_collate;";
        
        // Cover letter table
        $cover_letter_table = $wpdb->prefix . 'rclb_cover_letters';
        $cover_letter_sql = "CREATE TABLE $cover_letter_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) NOT NULL,
            title varchar(255) NOT NULL,
            template varchar(50) NOT NULL DEFAULT 'modern',
            data longtext NOT NULL,
            colors longtext NOT NULL,
            text_settings longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($resume_sql);
        dbDelta($cover_letter_sql);
    }
    
    /**
     * Save resume data
     */
    public static function save_resume($user_id, $title, $template, $data, $colors, $text_settings) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_resumes';
        
        $result = $wpdb->insert(
            $table,
            array(
                'user_id' => $user_id,
                'title' => $title,
                'template' => $template,
                'data' => json_encode($data),
                'colors' => json_encode($colors),
                'text_settings' => json_encode($text_settings)
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $result ? $wpdb->insert_id : false;
    }
    
    /**
     * Update resume data
     */
    public static function update_resume($id, $title, $template, $data, $colors, $text_settings) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_resumes';
        
        $result = $wpdb->update(
            $table,
            array(
                'title' => $title,
                'template' => $template,
                'data' => json_encode($data),
                'colors' => json_encode($colors),
                'text_settings' => json_encode($text_settings)
            ),
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }
    
    /**
     * Get resume by ID
     */
    public static function get_resume($id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_resumes';
        
        $resume = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ));
        
        if ($resume) {
            $resume->data = json_decode($resume->data, true);
            $resume->colors = json_decode($resume->colors, true);
            $resume->text_settings = json_decode($resume->text_settings, true);
        }
        
        return $resume;
    }
    
    /**
     * Get user resumes
     */
    public static function get_user_resumes($user_id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_resumes';
        
        $resumes = $wpdb->get_results($wpdb->prepare(
            "SELECT id, title, template, created_at, updated_at FROM $table WHERE user_id = %d ORDER BY updated_at DESC",
            $user_id
        ));
        
        return $resumes;
    }
    
    /**
     * Save cover letter data
     */
    public static function save_cover_letter($user_id, $title, $template, $data, $colors, $text_settings) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_cover_letters';
        
        $result = $wpdb->insert(
            $table,
            array(
                'user_id' => $user_id,
                'title' => $title,
                'template' => $template,
                'data' => json_encode($data),
                'colors' => json_encode($colors),
                'text_settings' => json_encode($text_settings)
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s')
        );
        
        return $result ? $wpdb->insert_id : false;
    }
    
    /**
     * Update cover letter data
     */
    public static function update_cover_letter($id, $title, $template, $data, $colors, $text_settings) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_cover_letters';
        
        $result = $wpdb->update(
            $table,
            array(
                'title' => $title,
                'template' => $template,
                'data' => json_encode($data),
                'colors' => json_encode($colors),
                'text_settings' => json_encode($text_settings)
            ),
            array('id' => $id),
            array('%s', '%s', '%s', '%s', '%s'),
            array('%d')
        );
        
        return $result !== false;
    }
    
    /**
     * Get cover letter by ID
     */
    public static function get_cover_letter($id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_cover_letters';
        
        $cover_letter = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table WHERE id = %d",
            $id
        ));
        
        if ($cover_letter) {
            $cover_letter->data = json_decode($cover_letter->data, true);
            $cover_letter->colors = json_decode($cover_letter->colors, true);
            $cover_letter->text_settings = json_decode($cover_letter->text_settings, true);
        }
        
        return $cover_letter;
    }
    
    /**
     * Get user cover letters
     */
    public static function get_user_cover_letters($user_id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_cover_letters';
        
        $cover_letters = $wpdb->get_results($wpdb->prepare(
            "SELECT id, title, template, created_at, updated_at FROM $table WHERE user_id = %d ORDER BY updated_at DESC",
            $user_id
        ));
        
        return $cover_letters;
    }
    
    /**
     * Delete resume
     */
    public static function delete_resume($id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_resumes';
        
        return $wpdb->delete($table, array('id' => $id), array('%d'));
    }
    
    /**
     * Delete cover letter
     */
    public static function delete_cover_letter($id) {
        global $wpdb;
        
        $table = $wpdb->prefix . 'rclb_cover_letters';
        
        return $wpdb->delete($table, array('id' => $id), array('%d'));
    }
}