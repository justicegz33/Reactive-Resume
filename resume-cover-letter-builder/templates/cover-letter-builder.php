<?php
/**
 * Cover Letter Builder Template
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap rclb-container">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    
    <div class="rclb-layout">
        <!-- Left Column - Builder Form -->
        <div class="rclb-builder">
            <div class="rclb-builder-content">
                <h2>Build Your Cover Letter</h2>
                
                <!-- Personal Information -->
                <div class="rclb-section">
                    <h3>Your Information</h3>
                    <div class="rclb-form-group">
                        <label>Full Name</label>
                        <input type="text" id="cover-fullname" class="rclb-input" placeholder="John Doe">
                    </div>
                    <div class="rclb-form-group">
                        <label>Email</label>
                        <input type="email" id="cover-email" class="rclb-input" placeholder="john@example.com">
                    </div>
                    <div class="rclb-form-group">
                        <label>Phone</label>
                        <input type="tel" id="cover-phone" class="rclb-input" placeholder="+1 234 567 8900">
                    </div>
                    <div class="rclb-form-group">
                        <label>Address</label>
                        <input type="text" id="cover-address" class="rclb-input" placeholder="123 Main St, New York, NY 10001">
                    </div>
                </div>
                
                <!-- Recipient Information -->
                <div class="rclb-section">
                    <h3>Recipient Information</h3>
                    <div class="rclb-form-group">
                        <label>Hiring Manager Name</label>
                        <input type="text" id="cover-recipient-name" class="rclb-input" placeholder="Jane Smith">
                    </div>
                    <div class="rclb-form-group">
                        <label>Company Name</label>
                        <input type="text" id="cover-company" class="rclb-input" placeholder="Tech Company Inc.">
                    </div>
                    <div class="rclb-form-group">
                        <label>Company Address</label>
                        <input type="text" id="cover-company-address" class="rclb-input" placeholder="456 Business Ave, New York, NY 10002">
                    </div>
                </div>
                
                <!-- Letter Details -->
                <div class="rclb-section">
                    <h3>Letter Details</h3>
                    <div class="rclb-form-group">
                        <label>Date</label>
                        <input type="text" id="cover-date" class="rclb-input" value="<?php echo date('F j, Y'); ?>">
                    </div>
                    <div class="rclb-form-group">
                        <label>Position Applied For</label>
                        <input type="text" id="cover-position" class="rclb-input" placeholder="Senior Software Engineer">
                    </div>
                    <div class="rclb-form-group">
                        <label>Salutation</label>
                        <input type="text" id="cover-salutation" class="rclb-input" placeholder="Dear Hiring Manager">
                    </div>
                </div>
                
                <!-- Letter Content -->
                <div class="rclb-section">
                    <h3>Letter Content</h3>
                    <div class="rclb-form-group">
                        <label>Opening Paragraph</label>
                        <textarea id="cover-opening" class="rclb-textarea" rows="4" placeholder="Introduce yourself and explain why you're writing..."></textarea>
                    </div>
                    <div class="rclb-form-group">
                        <label>Body Paragraph(s)</label>
                        <textarea id="cover-body" class="rclb-textarea" rows="6" placeholder="Explain your qualifications and why you're a good fit..."></textarea>
                    </div>
                    <div class="rclb-form-group">
                        <label>Closing Paragraph</label>
                        <textarea id="cover-closing" class="rclb-textarea" rows="4" placeholder="Thank them for their consideration and express interest..."></textarea>
                    </div>
                    <div class="rclb-form-group">
                        <label>Sign-off</label>
                        <input type="text" id="cover-signoff" class="rclb-input" placeholder="Sincerely">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column - Live Preview -->
        <div class="rclb-preview-wrapper">
            <!-- Settings Bar -->
            <div class="rclb-settings-bar">
                <div class="rclb-settings-group">
                    <label>Template:</label>
                    <select id="cover-template" class="rclb-select">
                        <option value="modern">Modern</option>
                        <option value="classic">Classic</option>
                        <option value="minimal">Minimal</option>
                    </select>
                </div>
                
                <div class="rclb-settings-group">
                    <label>Color:</label>
                    <input type="color" id="cover-color" class="rclb-color-picker" value="#2c3e50">
                </div>
                
                <div class="rclb-settings-group">
                    <label>Font Size:</label>
                    <select id="cover-fontsize" class="rclb-select">
                        <option value="small">Small</option>
                        <option value="medium" selected>Medium</option>
                        <option value="large">Large</option>
                    </select>
                </div>
                
                <div class="rclb-settings-group">
                    <label>Font Family:</label>
                    <select id="cover-fontfamily" class="rclb-select">
                        <option value="Arial, sans-serif">Arial</option>
                        <option value="Georgia, serif">Georgia</option>
                        <option value="'Courier New', monospace">Courier New</option>
                        <option value="'Times New Roman', serif">Times New Roman</option>
                    </select>
                </div>
                
                <button type="button" id="cover-download-pdf" class="rclb-btn-primary">Download PDF</button>
            </div>
            
            <!-- Preview Area -->
            <div class="rclb-preview">
                <div id="cover-preview-content" class="cover-letter-preview" data-template="modern" data-fontsize="medium">
                    <div class="preview-placeholder">
                        <p>Start filling in your information to see the live preview</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
