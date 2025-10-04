<?php
/**
 * Admin functionality class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Admin {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        add_action('wp_ajax_rclb_save_resume', array($this, 'ajax_save_resume'));
        add_action('wp_ajax_rclb_save_cover_letter', array($this, 'ajax_save_cover_letter'));
        add_action('wp_ajax_rclb_load_resume', array($this, 'ajax_load_resume'));
        add_action('wp_ajax_rclb_load_cover_letter', array($this, 'ajax_load_cover_letter'));
        add_action('wp_ajax_rclb_delete_resume', array($this, 'ajax_delete_resume'));
        add_action('wp_ajax_rclb_delete_cover_letter', array($this, 'ajax_delete_cover_letter'));
    }
    
    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_menu_page(
            __('Resume & Cover Letter Builder', 'resume-cover-letter-builder'),
            __('Resume Builder', 'resume-cover-letter-builder'),
            'manage_options',
            'rclb-builder',
            array($this, 'admin_page'),
            'dashicons-portfolio',
            30
        );
        
        add_submenu_page(
            'rclb-builder',
            __('Resume Builder', 'resume-cover-letter-builder'),
            __('Resume Builder', 'resume-cover-letter-builder'),
            'manage_options',
            'rclb-builder',
            array($this, 'admin_page')
        );
        
        add_submenu_page(
            'rclb-builder',
            __('Cover Letter Builder', 'resume-cover-letter-builder'),
            __('Cover Letter Builder', 'resume-cover-letter-builder'),
            'manage_options',
            'rclb-cover-letter',
            array($this, 'cover_letter_page')
        );
    }
    
    /**
     * Enqueue admin scripts and styles
     */
    public function enqueue_admin_scripts($hook) {
        if (strpos($hook, 'rclb') === false) {
            return;
        }
        
        wp_enqueue_style('rclb-admin-style', RCLB_PLUGIN_URL . 'assets/css/admin.css', array(), RCLB_VERSION);
        wp_enqueue_script('rclb-admin-script', RCLB_PLUGIN_URL . 'assets/js/admin.js', array('jquery'), RCLB_VERSION, true);
        
        wp_localize_script('rclb-admin-script', 'rclb_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('rclb_nonce'),
            'templates' => $this->get_templates(),
            'default_colors' => get_option('rclb_default_colors', array()),
            'strings' => array(
                'save_success' => __('Saved successfully!', 'resume-cover-letter-builder'),
                'save_error' => __('Error saving. Please try again.', 'resume-cover-letter-builder'),
                'delete_confirm' => __('Are you sure you want to delete this item?', 'resume-cover-letter-builder'),
                'loading' => __('Loading...', 'resume-cover-letter-builder')
            )
        ));
    }
    
    /**
     * Admin page for resume builder
     */
    public function admin_page() {
        $resumes = RCLB_Database::get_user_resumes(get_current_user_id());
        include RCLB_PLUGIN_DIR . 'admin/resume-builder.php';
    }
    
    /**
     * Admin page for cover letter builder
     */
    public function cover_letter_page() {
        $cover_letters = RCLB_Database::get_user_cover_letters(get_current_user_id());
        include RCLB_PLUGIN_DIR . 'admin/cover-letter-builder.php';
    }
    
    /**
     * Get available templates
     */
    private function get_templates() {
        return array(
            'modern' => array(
                'name' => __('Modern', 'resume-cover-letter-builder'),
                'description' => __('Clean and modern design', 'resume-cover-letter-builder'),
                'preview' => RCLB_PLUGIN_URL . 'assets/images/templates/modern-preview.jpg'
            ),
            'professional' => array(
                'name' => __('Professional', 'resume-cover-letter-builder'),
                'description' => __('Traditional professional layout', 'resume-cover-letter-builder'),
                'preview' => RCLB_PLUGIN_URL . 'assets/images/templates/professional-preview.jpg'
            ),
            'creative' => array(
                'name' => __('Creative', 'resume-cover-letter-builder'),
                'description' => __('Creative and colorful design', 'resume-cover-letter-builder'),
                'preview' => RCLB_PLUGIN_URL . 'assets/images/templates/creative-preview.jpg'
            )
        );
    }
    
    /**
     * AJAX save resume
     */
    public function ajax_save_resume() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $user_id = get_current_user_id();
        $title = sanitize_text_field($_POST['title']);
        $template = sanitize_text_field($_POST['template']);
        $data = $_POST['data'];
        $colors = $_POST['colors'];
        $text_settings = $_POST['text_settings'];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result = RCLB_Database::update_resume($_POST['id'], $title, $template, $data, $colors, $text_settings);
            $id = $_POST['id'];
        } else {
            $id = RCLB_Database::save_resume($user_id, $title, $template, $data, $colors, $text_settings);
            $result = $id !== false;
        }
        
        if ($result) {
            wp_send_json_success(array('id' => $id, 'message' => __('Resume saved successfully!', 'resume-cover-letter-builder')));
        } else {
            wp_send_json_error(array('message' => __('Error saving resume. Please try again.', 'resume-cover-letter-builder')));
        }
    }
    
    /**
     * AJAX save cover letter
     */
    public function ajax_save_cover_letter() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $user_id = get_current_user_id();
        $title = sanitize_text_field($_POST['title']);
        $template = sanitize_text_field($_POST['template']);
        $data = $_POST['data'];
        $colors = $_POST['colors'];
        $text_settings = $_POST['text_settings'];
        
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $result = RCLB_Database::update_cover_letter($_POST['id'], $title, $template, $data, $colors, $text_settings);
            $id = $_POST['id'];
        } else {
            $id = RCLB_Database::save_cover_letter($user_id, $title, $template, $data, $colors, $text_settings);
            $result = $id !== false;
        }
        
        if ($result) {
            wp_send_json_success(array('id' => $id, 'message' => __('Cover letter saved successfully!', 'resume-cover-letter-builder')));
        } else {
            wp_send_json_error(array('message' => __('Error saving cover letter. Please try again.', 'resume-cover-letter-builder')));
        }
    }
    
    /**
     * AJAX load resume
     */
    public function ajax_load_resume() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $id = intval($_POST['id']);
        $resume = RCLB_Database::get_resume($id);
        
        if ($resume) {
            wp_send_json_success($resume);
        } else {
            wp_send_json_error(array('message' => __('Resume not found.', 'resume-cover-letter-builder')));
        }
    }
    
    /**
     * AJAX load cover letter
     */
    public function ajax_load_cover_letter() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $id = intval($_POST['id']);
        $cover_letter = RCLB_Database::get_cover_letter($id);
        
        if ($cover_letter) {
            wp_send_json_success($cover_letter);
        } else {
            wp_send_json_error(array('message' => __('Cover letter not found.', 'resume-cover-letter-builder')));
        }
    }
    
    /**
     * AJAX delete resume
     */
    public function ajax_delete_resume() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $id = intval($_POST['id']);
        $result = RCLB_Database::delete_resume($id);
        
        if ($result) {
            wp_send_json_success(array('message' => __('Resume deleted successfully!', 'resume-cover-letter-builder')));
        } else {
            wp_send_json_error(array('message' => __('Error deleting resume.', 'resume-cover-letter-builder')));
        }
    }
    
    /**
     * AJAX delete cover letter
     */
    public function ajax_delete_cover_letter() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        $id = intval($_POST['id']);
        $result = RCLB_Database::delete_cover_letter($id);
        
        if ($result) {
            wp_send_json_success(array('message' => __('Cover letter deleted successfully!', 'resume-cover-letter-builder')));
        } else {
            wp_send_json_error(array('message' => __('Error deleting cover letter.', 'resume-cover-letter-builder')));
        }
    }
}