<?php
/**
 * Creative Cover Letter Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate creative cover letter HTML
 */
function rclb_generate_creative_cover_letter($data, $colors, $text_settings) {
    $html = '<div class="rclb-cover-letter-template-creative" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.6') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Creative header with gradient
    $html .= '<div class="header" style="background: linear-gradient(135deg, ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . ', ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '); color: white; padding: 25px; margin: -40px -40px 30px -40px; border-radius: 0 0 20px 20px;">';
    
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 32px; font-weight: bold; margin: 0 0 20px 0; text-align: center; text-shadow: 2px 2px 4px rgba(0,0,0,0.3);">' . esc_html($data['full_name']) . '</h1>';
    }
    
    $html .= '<div class="contact-info" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 20px; font-size: 14px; opacity: 0.9;">';
    if (!empty($data['email'])) $html .= '<span><strong>📧</strong> ' . esc_html($data['email']) . '</span>';
    if (!empty($data['phone'])) $html .= '<span><strong>📱</strong> ' . esc_html($data['phone']) . '</span>';
    if (!empty($data['address'])) $html .= '<span><strong>📍</strong> ' . esc_html($data['address']) . '</span>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Date with creative styling
    $html .= '<div style="text-align: right; margin-bottom: 25px; font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; padding: 8px 15px; border-radius: 20px; display: inline-block; float: right; border: 2px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">' . date('F j, Y') . '</div>';
    
    // Company information with creative card
    $html .= '<div class="company-info" style="margin-bottom: 25px; padding: 20px; background: linear-gradient(45deg, ' . esc_attr($colors['background_color'] ?? '#fff') . ', ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '10); border-radius: 15px; border-left: 5px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">';
    if (!empty($data['company_name'])) {
        $html .= '<div style="font-size: 18px; font-weight: bold; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; margin-bottom: 8px; display: flex; align-items: center;"><span style="margin-right: 10px;">🏢</span>' . esc_html($data['company_name']) . '</div>';
    }
    if (!empty($data['company_address'])) {
        $html .= '<div style="font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; line-height: 1.4;">' . nl2br(esc_html($data['company_address'])) . '</div>';
    }
    $html .= '</div>';
    
    // Greeting with creative styling
    $greeting = !empty($data['hiring_manager']) ? 'Dear ' . esc_html($data['hiring_manager']) . ',' : 'Dear Hiring Manager,';
    $html .= '<div class="greeting" style="margin-bottom: 25px; font-size: 16px; font-weight: 600; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; padding: 10px 20px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-radius: 25px; display: inline-block; border: 2px solid ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . ';">' . $greeting . '</div>';
    
    // Content paragraphs with creative styling
    if (!empty($data['opening_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 20px; padding: 18px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-radius: 12px; border-left: 4px solid ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; text-align: justify; font-size: 14px; line-height: 1.6; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">' . esc_html($data['opening_paragraph']) . '</div>';
    }
    
    if (!empty($data['body_paragraph_1'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 20px; padding: 18px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-radius: 12px; border-left: 4px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '; text-align: justify; font-size: 14px; line-height: 1.6; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">' . esc_html($data['body_paragraph_1']) . '</div>';
    }
    
    if (!empty($data['body_paragraph_2'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 20px; padding: 18px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-radius: 12px; border-left: 4px solid ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; text-align: justify; font-size: 14px; line-height: 1.6; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">' . esc_html($data['body_paragraph_2']) . '</div>';
    }
    
    if (!empty($data['closing_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 20px; padding: 18px; background: ' . esc_attr($colors['background_color'] ?? '#fff') . '; border-radius: 12px; border-left: 4px solid ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; text-align: justify; font-size: 14px; line-height: 1.6; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">' . esc_html($data['closing_paragraph']) . '</div>';
    }
    
    // Closing with creative styling
    $html .= '<div class="closing" style="margin-top: 40px; text-align: center;">';
    $html .= '<div style="font-size: 16px; font-weight: 600; color: ' . esc_attr($colors['primary_color'] ?? '#7c3aed') . '; margin-bottom: 20px;">Sincerely,</div>';
    $html .= '<div class="signature" style="font-size: 16px; font-weight: bold; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; padding: 15px 30px; background: linear-gradient(135deg, ' . esc_attr($colors['background_color'] ?? '#fff') . ', ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . '20); border-radius: 25px; display: inline-block; border: 2px solid ' . esc_attr($colors['accent_color'] ?? '#f59e0b') . ';">' . esc_html($data['full_name'] ?? '') . '</div>';
    $html .= '</div>';
    
    $html .= '</div>';
    
    return $html;
}