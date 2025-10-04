<?php
/**
 * Public functionality class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_Public {
    
    /**
     * Constructor
     */
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_public_scripts'));
        add_shortcode('rclb_resume', array($this, 'resume_shortcode'));
        add_shortcode('rclb_cover_letter', array($this, 'cover_letter_shortcode'));
        add_action('wp_ajax_rclb_download_pdf', array($this, 'ajax_download_pdf'));
        add_action('wp_ajax_nopriv_rclb_download_pdf', array($this, 'ajax_download_pdf'));
    }
    
    /**
     * Enqueue public scripts and styles
     */
    public function enqueue_public_scripts() {
        wp_enqueue_style('rclb-public-style', RCLB_PLUGIN_URL . 'assets/css/public.css', array(), RCLB_VERSION);
        wp_enqueue_script('rclb-public-script', RCLB_PLUGIN_URL . 'assets/js/public.js', array('jquery'), RCLB_VERSION, true);
        
        wp_localize_script('rclb-public-script', 'rclb_public_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('rclb_public_nonce')
        ));
    }
    
    /**
     * Resume shortcode
     */
    public function resume_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
            'template' => 'modern',
            'show_download' => 'true'
        ), $atts);
        
        if (empty($atts['id'])) {
            return '<p>' . __('Resume ID is required.', 'resume-cover-letter-builder') . '</p>';
        }
        
        $resume = RCLB_Database::get_resume($atts['id']);
        
        if (!$resume) {
            return '<p>' . __('Resume not found.', 'resume-cover-letter-builder') . '</p>';
        }
        
        $html = '<div class="rclb-resume-display" data-id="' . esc_attr($resume->id) . '">';
        
        if ($atts['show_download'] === 'true') {
            $html .= '<div class="rclb-download-controls">';
            $html .= '<button type="button" class="rclb-download-pdf-btn" data-type="resume" data-id="' . esc_attr($resume->id) . '">';
            $html .= __('Download PDF', 'resume-cover-letter-builder');
            $html .= '</button>';
            $html .= '</div>';
        }
        
        $html .= '<div class="rclb-resume-content">';
        $html .= $this->generate_resume_html($resume);
        $html .= '</div>';
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Cover letter shortcode
     */
    public function cover_letter_shortcode($atts) {
        $atts = shortcode_atts(array(
            'id' => 0,
            'template' => 'modern',
            'show_download' => 'true'
        ), $atts);
        
        if (empty($atts['id'])) {
            return '<p>' . __('Cover letter ID is required.', 'resume-cover-letter-builder') . '</p>';
        }
        
        $cover_letter = RCLB_Database::get_cover_letter($atts['id']);
        
        if (!$cover_letter) {
            return '<p>' . __('Cover letter not found.', 'resume-cover-letter-builder') . '</p>';
        }
        
        $html = '<div class="rclb-cover-letter-display" data-id="' . esc_attr($cover_letter->id) . '">';
        
        if ($atts['show_download'] === 'true') {
            $html .= '<div class="rclb-download-controls">';
            $html .= '<button type="button" class="rclb-download-pdf-btn" data-type="cover_letter" data-id="' . esc_attr($cover_letter->id) . '">';
            $html .= __('Download PDF', 'resume-cover-letter-builder');
            $html .= '</button>';
            $html .= '</div>';
        }
        
        $html .= '<div class="rclb-cover-letter-content">';
        $html .= $this->generate_cover_letter_html($cover_letter);
        $html .= '</div>';
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Generate resume HTML for display
     */
    private function generate_resume_html($resume) {
        $data = $resume->data;
        $colors = $resume->colors;
        $text_settings = $resume->text_settings;
        
        $style = 'font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; ';
        $style .= 'font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; ';
        $style .= 'line-height: ' . esc_attr($text_settings['line_height'] ?? '1.4') . '; ';
        $style .= 'color: ' . esc_attr($colors['text_color'] ?? '#333') . '; ';
        $style .= 'background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';';
        
        $html = '<div class="rclb-resume-template-' . esc_attr($resume->template) . '" style="' . $style . '">';
        
        // Header
        if (!empty($data['full_name'])) {
            $html .= '<h1 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">' . esc_html($data['full_name']) . '</h1>';
        }
        
        // Contact info
        $html .= '<div class="contact-info">';
        if (!empty($data['email'])) $html .= '<span>' . esc_html($data['email']) . '</span>';
        if (!empty($data['phone'])) $html .= '<span>' . esc_html($data['phone']) . '</span>';
        if (!empty($data['address'])) $html .= '<span>' . esc_html($data['address']) . '</span>';
        if (!empty($data['linkedin'])) $html .= '<span><a href="' . esc_url($data['linkedin']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">LinkedIn</a></span>';
        if (!empty($data['website'])) $html .= '<span><a href="' . esc_url($data['website']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Website</a></span>';
        $html .= '</div>';
        
        // Summary
        if (!empty($data['summary'])) {
            $html .= '<div class="summary"><h2 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Professional Summary</h2><p>' . esc_html($data['summary']) . '</p></div>';
        }
        
        // Experience
        if (!empty($data['experience'])) {
            $html .= '<h2 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Work Experience</h2>';
            foreach ($data['experience'] as $exp) {
                if (!empty($exp['title']) || !empty($exp['company'])) {
                    $html .= '<div class="experience-item">';
                    $html .= '<h3>' . esc_html($exp['title'] ?? '') . (!empty($exp['company']) ? ' at ' . esc_html($exp['company']) : '') . '</h3>';
                    if (!empty($exp['start_date']) || !empty($exp['end_date'])) {
                        $html .= '<div class="date">' . esc_html($exp['start_date'] ?? '') . ' - ' . esc_html($exp['end_date'] ?? '') . '</div>';
                    }
                    if (!empty($exp['description'])) {
                        $html .= '<p>' . esc_html($exp['description']) . '</p>';
                    }
                    $html .= '</div>';
                }
            }
        }
        
        // Education
        if (!empty($data['education'])) {
            $html .= '<h2 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Education</h2>';
            foreach ($data['education'] as $edu) {
                if (!empty($edu['degree']) || !empty($edu['institution'])) {
                    $html .= '<div class="education-item">';
                    $html .= '<h3>' . esc_html($edu['degree'] ?? '') . (!empty($edu['field']) ? ' in ' . esc_html($edu['field']) : '') . '</h3>';
                    $html .= '<div class="institution">' . esc_html($edu['institution'] ?? '') . '</div>';
                    if (!empty($edu['graduation_date'])) {
                        $html .= '<div class="date">' . esc_html($edu['graduation_date']) . '</div>';
                    }
                    if (!empty($edu['gpa'])) {
                        $html .= '<div class="gpa">GPA: ' . esc_html($edu['gpa']) . '</div>';
                    }
                    $html .= '</div>';
                }
            }
        }
        
        // Skills
        if (!empty($data['skills'])) {
            $html .= '<h2 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Skills</h2>';
            $html .= '<div class="skills">';
            foreach ($data['skills'] as $skill) {
                if (!empty($skill['name'])) {
                    $html .= '<span class="skill">' . esc_html($skill['name']) . '</span>';
                }
            }
            $html .= '</div>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * Generate cover letter HTML for display
     */
    private function generate_cover_letter_html($cover_letter) {
        $data = $cover_letter->data;
        $colors = $cover_letter->colors;
        $text_settings = $cover_letter->text_settings;
        
        $style = 'font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; ';
        $style .= 'font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; ';
        $style .= 'line-height: ' . esc_attr($text_settings['line_height'] ?? '1.6') . '; ';
        $style .= 'color: ' . esc_attr($colors['text_color'] ?? '#333') . '; ';
        $style .= 'background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';';
        
        $html = '<div class="rclb-cover-letter-template-' . esc_attr($cover_letter->template) . '" style="' . $style . '">';
        
        // Header
        $html .= '<div class="header">';
        if (!empty($data['full_name'])) {
            $html .= '<h1 style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">' . esc_html($data['full_name']) . '</h1>';
        }
        
        // Contact info
        $html .= '<div class="contact-info">';
        if (!empty($data['email'])) $html .= '<span>' . esc_html($data['email']) . '</span>';
        if (!empty($data['phone'])) $html .= '<span>' . esc_html($data['phone']) . '</span>';
        if (!empty($data['address'])) $html .= '<span>' . esc_html($data['address']) . '</span>';
        $html .= '</div>';
        $html .= '</div>';
        
        // Company info
        $html .= '<div class="company-info">';
        if (!empty($data['company_name'])) $html .= '<div><strong>' . esc_html($data['company_name']) . '</strong></div>';
        if (!empty($data['company_address'])) $html .= '<div>' . esc_html($data['company_address']) . '</div>';
        $html .= '</div>';
        
        // Greeting
        $greeting = !empty($data['hiring_manager']) ? 'Dear ' . esc_html($data['hiring_manager']) . ',' : 'Dear Hiring Manager,';
        $html .= '<div class="greeting">' . $greeting . '</div>';
        
        // Content paragraphs
        if (!empty($data['opening_paragraph'])) {
            $html .= '<div class="paragraph">' . esc_html($data['opening_paragraph']) . '</div>';
        }
        
        if (!empty($data['body_paragraph_1'])) {
            $html .= '<div class="paragraph">' . esc_html($data['body_paragraph_1']) . '</div>';
        }
        
        if (!empty($data['body_paragraph_2'])) {
            $html .= '<div class="paragraph">' . esc_html($data['body_paragraph_2']) . '</div>';
        }
        
        if (!empty($data['closing_paragraph'])) {
            $html .= '<div class="paragraph">' . esc_html($data['closing_paragraph']) . '</div>';
        }
        
        // Closing
        $html .= '<div class="closing">Sincerely,</div>';
        $html .= '<div class="signature">' . esc_html($data['full_name'] ?? '') . '</div>';
        
        $html .= '</div>';
        
        return $html;
    }
    
    /**
     * AJAX download PDF
     */
    public function ajax_download_pdf() {
        check_ajax_referer('rclb_public_nonce', 'nonce');
        
        $type = sanitize_text_field($_POST['type']);
        $id = intval($_POST['id']);
        
        if ($type === 'resume') {
            $url = RCLB_PDF_Generator::generate_resume_pdf($id);
        } elseif ($type === 'cover_letter') {
            $url = RCLB_PDF_Generator::generate_cover_letter_pdf($id);
        } else {
            wp_send_json_error(array('message' => __('Invalid document type.', 'resume-cover-letter-builder')));
        }
        
        if ($url) {
            wp_send_json_success(array('url' => $url));
        } else {
            wp_send_json_error(array('message' => __('Error generating PDF.', 'resume-cover-letter-builder')));
        }
    }
}