<?php
/**
 * Professional Cover Letter Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate professional cover letter HTML
 */
function rclb_generate_professional_cover_letter($data, $colors, $text_settings) {
    $html = '<div class="rclb-cover-letter-template-professional" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Times New Roman, serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.6') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Header with personal info
    $html .= '<div class="header" style="margin-bottom: 30px; text-align: center; padding-bottom: 20px; border-bottom: 1px solid ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 24px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#1f2937') . '; text-transform: uppercase; letter-spacing: 1px;">' . esc_html($data['full_name']) . '</h1>';
    }
    
    $html .= '<div class="contact-info" style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    if (!empty($data['email'])) $html .= '<span>' . esc_html($data['email']) . '</span>';
    if (!empty($data['phone'])) $html .= '<span> | ' . esc_html($data['phone']) . '</span>';
    if (!empty($data['address'])) $html .= '<span> | ' . esc_html($data['address']) . '</span>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Date
    $html .= '<div style="text-align: right; margin-bottom: 25px; font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">' . date('F j, Y') . '</div>';
    
    // Company information
    $html .= '<div class="company-info" style="margin-bottom: 25px;">';
    if (!empty($data['company_name'])) {
        $html .= '<div style="font-size: 15px; font-weight: bold; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; margin-bottom: 8px;">' . esc_html($data['company_name']) . '</div>';
    }
    if (!empty($data['company_address'])) {
        $html .= '<div style="font-size: 13px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; line-height: 1.4;">' . nl2br(esc_html($data['company_address'])) . '</div>';
    }
    $html .= '</div>';
    
    // Greeting
    $greeting = !empty($data['hiring_manager']) ? 'Dear ' . esc_html($data['hiring_manager']) . ',' : 'Dear Hiring Manager,';
    $html .= '<div class="greeting" style="margin-bottom: 20px; font-size: 13px; font-weight: 500;">' . $greeting . '</div>';
    
    // Opening paragraph
    if (!empty($data['opening_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 13px; line-height: 1.6; text-indent: 0.5in;">' . esc_html($data['opening_paragraph']) . '</div>';
    }
    
    // Body paragraphs
    if (!empty($data['body_paragraph_1'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 13px; line-height: 1.6; text-indent: 0.5in;">' . esc_html($data['body_paragraph_1']) . '</div>';
    }
    
    if (!empty($data['body_paragraph_2'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 13px; line-height: 1.6; text-indent: 0.5in;">' . esc_html($data['body_paragraph_2']) . '</div>';
    }
    
    // Closing paragraph
    if (!empty($data['closing_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 13px; line-height: 1.6; text-indent: 0.5in;">' . esc_html($data['closing_paragraph']) . '</div>';
    }
    
    // Closing
    $html .= '<div class="closing" style="margin-top: 30px; font-size: 13px; font-weight: 500;">Sincerely,</div>';
    $html .= '<div class="signature" style="margin-top: 40px; font-size: 13px;">' . esc_html($data['full_name'] ?? '') . '</div>';
    
    $html .= '</div>';
    
    return $html;
}