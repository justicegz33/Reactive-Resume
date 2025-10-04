<?php
/**
 * Creative Resume Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate creative resume HTML
 */
function rclb_generate_creative_resume($data, $colors, $text_settings) {
    $html = '<div class="rclb-resume-template-creative" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.4') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Creative header with gradient background
    $html .= '<div class="resume-header" style="background: linear-gradient(135deg, ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . ', ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '); color: white; padding: 30px; margin: -40px -40px 30px -40px; border-radius: 0 0 20px 20px;">';
    
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 36px; font-weight: bold; margin: 0 0 20px 0; text-align: center; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">' . esc_html($data['full_name']) . '</h1>';
    }
    
    $html .= '<div class="contact-info" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 25px; font-size: 14px; opacity: 0.9;">';
    if (!empty($data['email'])) $html .= '<span><strong>📧</strong> ' . esc_html($data['email']) . '</span>';
    if (!empty($data['phone'])) $html .= '<span><strong>📱</strong> ' . esc_html($data['phone']) . '</span>';
    if (!empty($data['address'])) $html .= '<span><strong>📍</strong> ' . esc_html($data['address']) . '</span>';
    if (!empty($data['linkedin'])) $html .= '<span><strong>💼</strong> <a href="' . esc_url($data['linkedin']) . '" style="color: white; text-decoration: none;">LinkedIn</a></span>';
    if (!empty($data['website'])) $html .= '<span><strong>🌐</strong> <a href="' . esc_url($data['website']) . '" style="color: white; text-decoration: none;">Website</a></span>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Professional Summary with creative styling
    if (!empty($data['summary'])) {
        $html .= '<div class="summary-section" style="margin-bottom: 30px; padding: 20px; background: linear-gradient(45deg, ' . esc_attr($colors['background_color'] ?? '#fff') . ', ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '20); border-radius: 15px; border-left: 5px solid ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . ';">';
        $html .= '<h2 style="font-size: 22px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; display: flex; align-items: center;"><span style="background: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 16px;">👤</span>About Me</h2>';
        $html .= '<p style="font-size: 15px; line-height: 1.6; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($data['summary']) . '</p>';
        $html .= '</div>';
    }
    
    // Work Experience with creative cards
    if (!empty($data['experience'])) {
        $html .= '<div class="experience-section" style="margin-bottom: 30px;">';
        $html .= '<h2 style="font-size: 22px; font-weight: bold; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; display: flex; align-items: center;"><span style="background: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 16px;">💼</span>Work Experience</h2>';
        
        foreach ($data['experience'] as $index => $exp) {
            if (!empty($exp['title']) || !empty($exp['company'])) {
                $card_color = $index % 2 === 0 ? $colors['primary_color'] ?? '#7c3aed' : $colors['accent_color'] ?? '#f59e0b';
                $html .= '<div class="experience-item" style="margin-bottom: 20px; padding: 20px; background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-top: 4px solid ' . esc_attr($card_color) . '; transition: transform 0.3s ease;">';
                
                $html .= '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">';
                $html .= '<h3 style="font-size: 18px; font-weight: bold; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($exp['title'] ?? '') . '</h3>';
                if (!empty($exp['start_date']) || !empty($exp['end_date'])) {
                    $html .= '<span style="background: ' . esc_attr($card_color) . '; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">' . esc_html($exp['start_date'] ?? '') . ' - ' . esc_html($exp['end_date'] ?? '') . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($exp['company'])) {
                    $html .= '<div style="font-size: 16px; font-weight: 600; color: ' . esc_attr($card_color) . '; margin-bottom: 10px; display: flex; align-items: center;"><span style="margin-right: 8px;">🏢</span>' . esc_html($exp['company']) . '</div>';
                }
                
                if (!empty($exp['description'])) {
                    $html .= '<p style="font-size: 14px; line-height: 1.6; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($exp['description']) . '</p>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
    }
    
    // Education with creative styling
    if (!empty($data['education'])) {
        $html .= '<div class="education-section" style="margin-bottom: 30px;">';
        $html .= '<h2 style="font-size: 22px; font-weight: bold; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; display: flex; align-items: center;"><span style="background: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 16px;">🎓</span>Education</h2>';
        
        foreach ($data['education'] as $edu) {
            if (!empty($edu['degree']) || !empty($edu['institution'])) {
                $html .= '<div class="education-item" style="margin-bottom: 18px; padding: 18px; background: linear-gradient(135deg, ' . esc_attr($colors['background_color'] ?? '#fff') . ', ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '10); border-radius: 12px; border-left: 5px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">';
                
                $html .= '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">';
                $html .= '<h3 style="font-size: 16px; font-weight: bold; margin: 0; color: ' . esc_attr($colors['text_color'] ?? '#333') . ';">' . esc_html($edu['degree'] ?? '') . '</h3>';
                if (!empty($edu['graduation_date'])) {
                    $html .= '<span style="background: ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '; color: white; padding: 3px 10px; border-radius: 15px; font-size: 11px; font-weight: bold;">' . esc_html($edu['graduation_date']) . '</span>';
                }
                $html .= '</div>';
                
                if (!empty($edu['institution'])) {
                    $html .= '<div style="font-size: 15px; font-weight: 600; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; margin-bottom: 5px; display: flex; align-items: center;"><span style="margin-right: 8px;">🏛️</span>' . esc_html($edu['institution']) . '</div>';
                }
                
                if (!empty($edu['field'])) {
                    $html .= '<div style="font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; margin-bottom: 5px;">' . esc_html($edu['field']) . '</div>';
                }
                
                if (!empty($edu['gpa'])) {
                    $html .= '<div style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; font-weight: 500;">GPA: ' . esc_html($edu['gpa']) . '</div>';
                }
                
                $html .= '</div>';
            }
        }
        
        $html .= '</div>';
    }
    
    // Skills with creative bubbles
    if (!empty($data['skills'])) {
        $html .= '<div class="skills-section" style="margin-bottom: 30px;">';
        $html .= '<h2 style="font-size: 22px; font-weight: bold; margin: 0 0 20px 0; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; display: flex; align-items: center;"><span style="background: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 16px;">⚡</span>Skills & Expertise</h2>';
        
        $html .= '<div class="skills-container" style="display: flex; flex-wrap: wrap; gap: 12px;">';
        foreach ($data['skills'] as $index => $skill) {
            if (!empty($skill['name'])) {
                $skill_colors = [$colors['primary_color'] ?? '#7c3aed', $colors['accent_color'] ?? '#f59e0b', $colors['secondary_color'] ?? '#64748b'];
                $skill_color = $skill_colors[$index % count($skill_colors)];
                $html .= '<span style="background: linear-gradient(135deg, ' . esc_attr($skill_color) . ', ' . esc_attr($skill_color) . '80); color: white; padding: 8px 16px; border-radius: 25px; font-size: 13px; font-weight: 600; box-shadow: 0 3px 10px rgba(0,0,0,0.2); transition: transform 0.3s ease;">' . esc_html($skill['name']) . '</span>';
            }
        }
        $html .= '</div>';
        
        $html .= '</div>';
    }
    
    $html .= '</div>';
    
    return $html;
}