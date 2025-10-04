<?php
/**
 * Modern Resume Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate modern resume HTML
 */
function rclb_generate_modern_resume($data, $colors, $text_settings) {
    $html = '<div class="rclb-resume-template-modern" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.4') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Header with name and contact info
    $html .= '<div class="resume-header" style="text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 3px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">';
    
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 32px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">' . esc_html($data['full_name']) . '</h1>';
    }
    
    $html .= '<div class="contact-info" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    if (!empty($data['email'])) $html .= '<span><strong>Email:</strong> ' . esc_html($data['email']) . '</span>';
    if (!empty($data['phone'])) $html .= '<span><strong>Phone:</strong> ' . esc_html($data['phone']) . '</span>';
    if (!empty($data['address'])) $html .= '<span><strong>Location:</strong> ' . esc_html($data['address']) . '</span>';
    if (!empty($data['linkedin'])) $html .= '<span><strong>LinkedIn:</strong> <a href="' . esc_url($data['linkedin']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Profile</a></span>';
    if (!empty($data['website'])) $html .= '<span><strong>Website:</strong> <a href="' . esc_url($data['website']) . '" style="color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">Visit</a></span>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Professional Summary
    if (!empty($data['summary'])) {
        $html .= '<div class="summary-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 20px; font-weight: 600; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; border-bottom: 2px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; padding-bottom: 8px;">Professional Summary</h2>';
        $html .= '<p style="font-size: 15px; line-height: 1.6; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($data['summary']) . '</p>';
        $html .= '</div>';
    }
    
    // Work Experience
    if (!empty($data['experience'])) {
        $html .= '<div class="experience-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 20px; font-weight: 600; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; border-bottom: 2px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; padding-bottom: 8px;">Work Experience</h2>';
        
        foreach ($data['experience'] as $exp) {
            if (!empty($exp['title']) || !empty($exp['company'])) {
                $html .= '<div class="experience-item" style="margin-bottom: 20px; padding: 15px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-left: 4px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">';
                
                $html .= '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">';
                $html .= '<h3 style="font-size: 16px; font-weight: 600; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($exp['title'] ?? '') . '</h3>';
                if (!empty($exp['start_date']) || !empty($exp['end_date'])) {
                    $html .= '<span style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; font-weight: 500;">' . esc_html($exp['start_date'] ?? '') . ' - ' . esc_html($exp['end_date'] ?? '') . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($exp['company'])) {
                    $html .= '<div style="font-size: 14px; font-weight: 500; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; margin-bottom: 8px;">' . esc_html($exp['company']) . '</div>';
                }
                
                if (!empty($exp['description'])) {
                    $html .= '<p style="font-size: 14px; line-height: 1.5; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($exp['description']) . '</p>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
    }
    
    // Education
    if (!empty($data['education'])) {
        $html .= '<div class="education-section" style="margin-bottom: 25px;">';
        $html .= '<h2 style="font-size: 20px; font-weight: 600; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; border-bottom: 2px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; padding-bottom: 8px;">Education</h2>';
        
        foreach ($data['education'] as $edu) {
            if (!empty($edu['degree']) || !empty($edu['institution'])) {
                $html .= '<div class="education-item" style="margin-bottom: 15px; padding: 15px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-left: 4px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">';
                
                $html .= '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">';
                $html .= '<h3 style="font-size: 16px; font-weight: 600; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($edu['degree'] ?? '') . '</h3>';
                if (!empty($edu['graduation_date'])) {
                    $html .= '<span style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; font-weight: 500;">' . esc_html($edu['graduation_date']) . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($edu['institution'])) {
                    $html .= '<div style="font-size: 14px; font-weight: 500; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; margin-bottom: 5px;">' . esc_html($edu['institution']) . '</div>';
                }
                
                if (!empty($edu['field'])) {
                    $html .= '<div style="font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; margin-bottom: 5px;">' . esc_html($edu['field']) . '</div>';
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
        $html .= '<h2 style="font-size: 20px; font-weight: 600; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; border-bottom: 2px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . '; padding-bottom: 8px;">Skills</h2>';
        
        $html .= '<div class="skills-container" style="display: flex; flex-wrap: wrap; gap: 10px;">';
        foreach ($data['skills'] as $skill) {
            if (!empty($skill['name'])) {
                $html .= '<span style="background: ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '; color: white; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 500;">' . esc_html($skill['name']) . '</span>';
            }
        }
        $html .= '</div>';
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}