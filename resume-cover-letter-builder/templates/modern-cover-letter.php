<?php
/**
 * Modern Cover Letter Template
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Generate modern cover letter HTML
 */
function rclb_generate_modern_cover_letter($data, $colors, $text_settings) {
    $html = '<div class="rclb-cover-letter-template-modern" style="font-family: ' . esc_attr($text_settings['font_family'] ?? 'Arial, sans-serif') . '; font-size: ' . esc_attr($text_settings['font_size'] ?? '12') . 'px; line-height: ' . esc_attr($text_settings['line_height'] ?? '1.6') . '; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; background-color: ' . esc_attr($colors['background_color'] ?? '#fff') . ';">';
    
    // Header with personal info
    $html .= '<div class="header" style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">';
    
    if (!empty($data['full_name'])) {
        $html .= '<h1 style="font-size: 28px; font-weight: bold; margin: 0 0 15px 0; color: ' . esc_attr($colors['primary_color'] ?? '#2563eb') . ';">' . esc_html($data['full_name']) . '</h1>';
    }
    
    $html .= '<div class="contact-info" style="font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">';
    if (!empty($data['email'])) $html .= '<div><strong>Email:</strong> ' . esc_html($data['email']) . '</div>';
    if (!empty($data['phone'])) $html .= '<div><strong>Phone:</strong> ' . esc_html($data['phone']) . '</div>';
    if (!empty($data['address'])) $html .= '<div><strong>Address:</strong> ' . esc_html($data['address']) . '</div>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Date
    $html .= '<div style="text-align: right; margin-bottom: 20px; font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . ';">' . date('F j, Y') . '</div>';
    
    // Company information
    $html .= '<div class="company-info" style="margin-bottom: 25px;">';
    if (!empty($data['company_name'])) {
        $html .= '<div style="font-size: 16px; font-weight: bold; color: ' . esc_attr($colors['text_color'] ?? '#333') . '; margin-bottom: 5px;">' . esc_html($data['company_name']) . '</div>';
    }
    if (!empty($data['company_address'])) {
        $html .= '<div style="font-size: 14px; color: ' . esc_attr($colors['secondary_color'] ?? '#64748b') . '; line-height: 1.4;">' . nl2br(esc_html($data['company_address'])) . '</div>';
    }
    $html .= '</div>';
    
    // Greeting
    $greeting = !empty($data['hiring_manager']) ? 'Dear ' . esc_html($data['hiring_manager']) . ',' : 'Dear Hiring Manager,';
    $html .= '<div class="greeting" style="margin-bottom: 20px; font-size: 14px; font-weight: 500;">' . $greeting . '</div>';
    
    // Opening paragraph
    if (!empty($data['opening_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 14px; line-height: 1.6;">' . esc_html($data['opening_paragraph']) . '</div>';
    }
    
    // Body paragraphs
    if (!empty($data['body_paragraph_1'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 14px; line-height: 1.6;">' . esc_html($data['body_paragraph_1']) . '</div>';
    }
    
    if (!empty($data['body_paragraph_2'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 14px; line-height: 1.6;">' . esc_html($data['body_paragraph_2']) . '</div>';
    }
    
    // Closing paragraph
    if (!empty($data['closing_paragraph'])) {
        $html .= '<div class="paragraph" style="margin-bottom: 15px; text-align: justify; font-size: 14px; line-height: 1.6;">' . esc_html($data['closing_paragraph']) . '</div>';
    }
    
    // Closing
    $html .= '<div class="closing" style="margin-top: 30px; font-size: 14px; font-weight: 500;">Sincerely,</div>';
    $html .= '<div class="signature" style="margin-top: 40px; font-size: 14px;">' . esc_html($data['full_name'] ?? '') . '</div>';
    
    $html .= '</div>';
    
    return $html;
}