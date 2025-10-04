<?php
/**
 * PDF Generator for Resume & Cover Letter Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class RCLB_PDF_Generator {
    
    public function generate($html, $type = 'resume') {
        // For this implementation, we'll use TCPDF or mPDF
        // You'll need to install one of these libraries via Composer
        // For now, we'll create a simple HTML to PDF conversion
        
        // Create uploads directory if it doesn't exist
        $upload_dir = wp_upload_dir();
        $rclb_dir = $upload_dir['basedir'] . '/rclb-pdfs/';
        
        if (!file_exists($rclb_dir)) {
            wp_mkdir_p($rclb_dir);
        }
        
        // Generate unique filename
        $filename = $type . '_' . time() . '_' . uniqid() . '.pdf';
        $filepath = $rclb_dir . $filename;
        
        // For basic implementation, we'll use DomPDF-style approach
        // You can replace this with TCPDF or mPDF for better results
        
        // If DomPDF is available
        if (class_exists('Dompdf\Dompdf')) {
            require_once RCLB_PLUGIN_DIR . 'vendor/autoload.php';
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($this->wrap_html($html));
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            file_put_contents($filepath, $dompdf->output());
            
            return $upload_dir['baseurl'] . '/rclb-pdfs/' . $filename;
        }
        
        // Fallback: Save as HTML file with print-friendly CSS
        // User can print to PDF from browser
        $html_filename = $type . '_' . time() . '_' . uniqid() . '.html';
        $html_filepath = $rclb_dir . $html_filename;
        
        $full_html = $this->wrap_html_for_print($html);
        file_put_contents($html_filepath, $full_html);
        
        return $upload_dir['baseurl'] . '/rclb-pdfs/' . $html_filename;
    }
    
    private function wrap_html($html) {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .resume-preview, .cover-letter-preview { max-width: 800px; margin: 0 auto; }
    </style>
</head>
<body>' . $html . '</body>
</html>';
    }
    
    private function wrap_html_for_print($html) {
        return '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Document</title>
    <style>
        @media print {
            body { margin: 0; }
            button, .no-print { display: none; }
        }
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
        .resume-preview, .cover-letter-preview { max-width: 800px; margin: 0 auto; background: white; padding: 40px; }
        .print-button { 
            position: fixed; 
            top: 20px; 
            right: 20px; 
            padding: 15px 30px; 
            background: #0073aa; 
            color: white; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 16px;
        }
        .print-button:hover { background: #005177; }
    </style>
    <script>
        window.onload = function() {
            document.getElementById("printBtn").addEventListener("click", function() {
                window.print();
            });
        };
    </script>
</head>
<body>
    <button id="printBtn" class="print-button no-print">Print to PDF</button>
    ' . $html . '
</body>
</html>';
    }
}
