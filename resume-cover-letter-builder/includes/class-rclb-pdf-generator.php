<?php
/**
 * PDF Generator class
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_PDF_Generator {
    
    /**
     * Generate PDF from HTML content
     */
    public static function generate_pdf($html, $filename = 'document.pdf') {
        // For a complete implementation, you would need to include a PDF library like TCPDF or mPDF
        // This is a basic implementation that creates a downloadable HTML file
        
        $upload_dir = wp_upload_dir();
        $pdf_dir = $upload_dir['basedir'] . '/rclb-pdfs';
        
        if (!file_exists($pdf_dir)) {
            wp_mkdir_p($pdf_dir);
        }
        
        $file_path = $pdf_dir . '/' . $filename;
        
        // Add PDF-specific styles
        $pdf_html = self::add_pdf_styles($html);
        
        file_put_contents($file_path, $pdf_html);
        
        return $upload_dir['baseurl'] . '/rclb-pdfs/' . $filename;
    }
    
    /**
     * Add PDF-specific styles
     */
    private static function add_pdf_styles($html) {
        $styles = '
        <style>
            @page {
                margin: 1in;
                size: A4;
            }
            
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                line-height: 1.4;
                color: #333;
                margin: 0;
                padding: 0;
            }
            
            h1 {
                font-size: 24px;
                margin-bottom: 10px;
                color: #2563eb;
            }
            
            h2 {
                font-size: 18px;
                margin: 20px 0 10px 0;
                color: #2563eb;
                border-bottom: 2px solid #2563eb;
                padding-bottom: 5px;
            }
            
            h3 {
                font-size: 16px;
                margin: 15px 0 5px 0;
                color: #333;
            }
            
            .contact-info {
                margin-bottom: 20px;
                font-size: 14px;
                color: #666;
            }
            
            .contact-info span {
                margin-right: 15px;
            }
            
            .summary {
                margin-bottom: 20px;
                font-style: italic;
            }
            
            .experience-item,
            .education-item {
                margin-bottom: 15px;
            }
            
            .experience-item h4,
            .education-item h4 {
                margin: 0 0 5px 0;
                font-size: 15px;
                font-weight: 600;
            }
            
            .experience-item .company,
            .education-item .institution {
                font-weight: 500;
                color: #2563eb;
            }
            
            .experience-item .date,
            .education-item .date {
                color: #666;
                font-size: 13px;
            }
            
            .skills {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            
            .skill {
                background: #f0f0f0;
                padding: 4px 8px;
                border-radius: 4px;
                font-size: 13px;
            }
            
            /* Cover letter specific styles */
            .cover-letter-template-modern .header {
                margin-bottom: 30px;
            }
            
            .cover-letter-template-modern .company-info {
                margin-bottom: 20px;
                font-size: 14px;
            }
            
            .cover-letter-template-modern .greeting {
                margin-bottom: 20px;
                font-weight: 500;
            }
            
            .cover-letter-template-modern .paragraph {
                margin-bottom: 15px;
                text-align: justify;
            }
            
            .cover-letter-template-modern .closing {
                margin-top: 30px;
            }
            
            .cover-letter-template-modern .signature {
                margin-top: 40px;
            }
            
            @media print {
                body {
                    -webkit-print-color-adjust: exact;
                    color-adjust: exact;
                }
            }
        </style>
        ';
        
        return '<!DOCTYPE html><html><head><meta charset="UTF-8">' . $styles . '</head><body>' . $html . '</body></html>';
    }
    
    /**
     * Generate PDF for resume
     */
    public static function generate_resume_pdf($resume_id) {
        $resume = RCLB_Database::get_resume($resume_id);
        
        if (!$resume) {
            return false;
        }
        
        $html = self::generate_resume_html($resume);
        $filename = sanitize_file_name($resume->title) . '_resume.pdf';
        
        return self::generate_pdf($html, $filename);
    }
    
    /**
     * Generate PDF for cover letter
     */
    public static function generate_cover_letter_pdf($cover_letter_id) {
        $cover_letter = RCLB_Database::get_cover_letter($cover_letter_id);
        
        if (!$cover_letter) {
            return false;
        }
        
        $html = self::generate_cover_letter_html($cover_letter);
        $filename = sanitize_file_name($cover_letter->title) . '_cover_letter.pdf';
        
        return self::generate_pdf($html, $filename);
    }
    
    /**
     * Generate resume HTML
     */
    private static function generate_resume_html($resume) {
        $data = $resume->data;
        $colors = $resume->colors;
        $text_settings = $resume->text_settings;
        
        $html = '<div class="resume-template-' . esc_attr($resume->template) . '">';
        
        // Header
        if (!empty($data['full_name'])) {
            $html .= '<h1>' . esc_html($data['full_name']) . '</h1>';
        }
        
        // Contact info
        $html .= '<div class="contact-info">';
        if (!empty($data['email'])) $html .= '<span>' . esc_html($data['email']) . '</span>';
        if (!empty($data['phone'])) $html .= '<span>' . esc_html($data['phone']) . '</span>';
        if (!empty($data['address'])) $html .= '<span>' . esc_html($data['address']) . '</span>';
        if (!empty($data['linkedin'])) $html .= '<span><a href="' . esc_url($data['linkedin']) . '">LinkedIn</a></span>';
        if (!empty($data['website'])) $html .= '<span><a href="' . esc_url($data['website']) . '">Website</a></span>';
        $html .= '</div>';
        
        // Summary
        if (!empty($data['summary'])) {
            $html .= '<div class="summary"><h2>Professional Summary</h2><p>' . esc_html($data['summary']) . '</p></div>';
        }
        
        // Experience
        if (!empty($data['experience'])) {
            $html .= '<h2>Work Experience</h2>';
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
            $html .= '<h2>Education</h2>';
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
            $html .= '<h2>Skills</h2>';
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
     * Generate cover letter HTML
     */
    private static function generate_cover_letter_html($cover_letter) {
        $data = $cover_letter->data;
        $colors = $cover_letter->colors;
        $text_settings = $cover_letter->text_settings;
        
        $html = '<div class="cover-letter-template-' . esc_attr($cover_letter->template) . '">';
        
        // Header
        $html .= '<div class="header">';
        if (!empty($data['full_name'])) {
            $html .= '<h1>' . esc_html($data['full_name']) . '</h1>';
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
}