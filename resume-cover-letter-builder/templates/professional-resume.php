<?php
/**
 * Professional Resume Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate professional resume HTML
 */
function rclb_generate_professional_resume($data, $colors, $text_settings) {
    $html = '<div class="rclb-resume-template-professional" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Times New Roman, serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.4') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Header with name
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 28px; font-weight: bold; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-align: center; text-transform: uppercase; letter-spacing: 1px;">' . esc_html($data['full_name']) . '</h1>';
    }
    
    // Contact info in a clean format
    $html .= '<div class="contact-info" style="text-align: center; margin-bottom: 30px; padding: 15px 0; border-top: 1px solid ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; border-bottom: 1px solid ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    $html .= '<div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 25px; font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    if (!empty($data['email'])) $html .= '<span>' . esc_html($data['email']) . '</span>';
    if (!empty($data['phone'])) $html .= '<span>' . esc_html($data['phone']) . '</span>';
    if (!empty($data['address'])) $html .= '<span>' . esc_html($data['address']) . '</span>';
    if (!empty($data['linkedin'])) $html .= '<span><a href="' . esc_url($data['linkedin']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-decoration: none;">LinkedIn</a></span>';
    if (!empty($data['website'])) $html .= '<span><a href="' . esc_url($data['website']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-decoration: none;">Website</a></span>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Professional Summary
    if (!empty($data['summary'])) {
        $html .= '<div class="summary-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 18px; font-weight: bold; margin: 0 0 12px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-transform: uppercase; letter-spacing: 0.5px;">Professional Summary</h2>';
        $html .= '<p style="font-size: 14px; line-height: 1.5; margin: 0; text-align: justify;">' . esc_html($data['summary']) . '</p>';
        $html .= '</div>';
    }
    
    // Work Experience
    if (!empty($data['experience'])) {
        $html .= '<div class="experience-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 18px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-transform: uppercase; letter-spacing: 0.5px;">Professional Experience</h2>';
        
        foreach ($data['experience'] as $exp) {
            if (!empty($exp['title']) || !empty($exp['company'])) {
                $html .= '<div class="experience-item" style="margin-bottom: 18px;">';
                
                $html .= '<div style="margin-bottom: 8px;">';
                $html .= '<h3 style="font-size: 15px; font-weight: bold; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; display: inline;">' . esc_html($exp['title'] ?? '') . '</h3>';
                if (!empty($exp['company'])) {
                    $html .= '<span style="font-size: 15px; font-weight: bold; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . ';">, ' . esc_html($exp['company']) . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($exp['start_date']) || !empty($exp['end_date'])) {
                    $html .= '<div style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; font-style: italic; margin-bottom: 8px;">' . esc_html($exp['start_date'] ?? '') . ' - ' . esc_html($exp['end_date'] ?? '') . '</div>';
                }
                
                if (!empty($exp['description'])) {
                    $html .= '<p style="font-size: 14px; line-height: 1.4; margin: 0; text-align: justify;">' . esc_html($exp['description']) . '</p>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
    }
    
    // Education
    if (!empty($data['education'])) {
        $html .= '<div class="education-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 18px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-transform: uppercase; letter-spacing: 0.5px;">Education</h2>';
        
        foreach ($data['education'] as $edu) {
            if (!empty($edu['degree']) || !empty($edu['institution'])) {
                $html .= '<div class="education-item" style="margin-bottom: 15px;">';
                
                $html .= '<div style="margin-bottom: 5px;">';
                $html .= '<h3 style="font-size: 15px; font-weight: bold; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; display: inline;">' . esc_html($edu['degree'] ?? '') . '</h3>';
                if (!empty($edu['field'])) {
                    $html .= '<span style="font-size: 15px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';"> in ' . esc_html($edu['field']) . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($edu['institution'])) {
                    $html .= '<div style="font-size: 14px; font-weight: bold; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; margin-bottom: 3px;">' . esc_html($edu['institution']) . '</div>';
                }
                
                if (!empty($edu['graduation_date'])) {
                    $html .= '<div style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; font-style: italic;">' . esc_html($edu['graduation_date']) . '</div>';
                }
                
                if (!empty($edu['gpa'])) {
                    $html .= '<div style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">GPA: ' . esc_html($edu['gpa']) . '</div>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
    }
    
    // Skills
    if (!empty($data['skills'])) {
        $html .= '<div class="skills-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 18px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-transform: uppercase; letter-spacing: 0.5px;">Technical Skills</h2>';
        
        $html .= '<div class="skills-container" style="display: flex; flex-wrap: wrap; gap: 8px;">';
        foreach ($data['skills'] as $skill) {
            if (!empty($skill['name'])) {
                $html .= '<span style="background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border: 1px solid ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; padding: 4px 8px; font-size: 12px;">' . esc_html($skill['name']) . '</span>';
            }
        }
        $html .= '</div>';
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}