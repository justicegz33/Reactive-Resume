<?php
/**
 * Admin functionality for Resume & Cover Letter Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Admin {
    
    public function init() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_rclb_generate_pdf', array($this, 'generate_pdf'));
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Resume & Cover Letter Builder',
            'Resume Builder',
            'manage_options',
            'resume-builder',
            array($this, 'render_resume_builder'),
            'dashicons-id-alt',
            30
        );
        
        add_submenu_page(
            'resume-builder',
            'Resume Builder',
            'Resume Builder',
            'manage_options',
            'resume-builder',
            array($this, 'render_resume_builder')
        );
        
        add_submenu_page(
            'resume-builder',
            'Cover Letter Builder',
            'Cover Letter Builder',
            'manage_options',
            'cover-letter-builder',
            array($this, 'render_cover_letter_builder')
        );
    }
    
    public function enqueue_admin_assets($hook) {
        if ($hook !== 'toplevel_page_resume-builder' && $hook !== 'resume-builder_page_cover-letter-builder') {
            return;
        }
        
        wp_enqueue_style('rclb-admin-style', RCLB_PLUGIN_URL . 'assets/css/admin-style.css', array(), RCLB_VERSION);
        wp_enqueue_script('rclb-admin-script', RCLB_PLUGIN_URL . 'assets/js/admin-script.js', array('jquery'), RCLB_VERSION, true);
        
        wp_localize_script('rclb-admin-script', 'rclbAjax', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('rclb_nonce')
        ));
    }
    
    public function render_resume_builder() {
        include RCLB_PLUGIN_DIR . 'templates/resume-builder.php';
    }
    
    public function render_cover_letter_builder() {
        include RCLB_PLUGIN_DIR . 'templates/cover-letter-builder.php';
    }
    
    public function generate_pdf() {
        check_ajax_referer('rclb_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied');
        }
        
        $html = isset($_POST['html']) ? wp_kses_post($_POST['html']) : '';
        $type = isset($_POST['type']) ? sanitize_text_field($_POST['type']) : 'resume';
        
        if (empty($html)) {
            wp_send_json_error('No content provided');
        }
        
        $pdf_generator = new RCLB_PDF_Generator();
        $pdf_url = $pdf_generator->generate($html, $type);
        
        if ($pdf_url) {
            wp_send_json_success(array('url' => $pdf_url));
        } else {
            wp_send_json_error('PDF generation failed');
        }
    }
}
