<?php
/**
 * Cover Letter Builder Admin Page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap rclb-admin">
    <h1><?php _e('Cover Letter Builder', 'resume-cover-letter-builder'); ?></h1>
    
    <div class="rclb-builder-container">
        <!-- Left Sidebar - Builder Controls -->
        <div class="rclb-sidebar">
            <div class="rclb-controls">
                <!-- Document Controls -->
                <div class="rclb-control-section">
                    <h3><?php _e('Document Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="cover-letter-title"><?php _e('Cover Letter Title', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="cover-letter-title" name="title" placeholder="<?php _e('Enter cover letter title...', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="cover-letter-template"><?php _e('Template', 'resume-cover-letter-builder'); ?></label>
                        <select id="cover-letter-template" name="template">
                            <option value="modern"><?php _e('Modern', 'resume-cover-letter-builder'); ?></option>
                            <option value="professional"><?php _e('Professional', 'resume-cover-letter-builder'); ?></option>
                            <option value="creative"><?php _e('Creative', 'resume-cover-letter-builder'); ?></option>
                        </select>
                    </div>
                </div>
                
                <!-- Personal Information -->
                <div class="rclb-control-section">
                    <h3><?php _e('Your Information', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="cl-full-name"><?php _e('Full Name', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="cl-full-name" name="full_name" placeholder="<?php _e('John Doe', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="cl-email"><?php _e('Email', 'resume-cover-letter-builder'); ?></label>
                        <input type="email" id="cl-email" name="email" placeholder="<?php _e('john@example.com', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="cl-phone"><?php _e('Phone', 'resume-cover-letter-builder'); ?></label>
                        <input type="tel" id="cl-phone" name="phone" placeholder="<?php _e('+1 (555) 123-4567', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="cl-address"><?php _e('Address', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="cl-address" name="address" rows="3" placeholder="<?php _e('123 Main St, City, State 12345', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                </div>
                
                <!-- Company Information -->
                <div class="rclb-control-section">
                    <h3><?php _e('Company Information', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="company-name"><?php _e('Company Name', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="company-name" name="company_name" placeholder="<?php _e('ABC Company', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="hiring-manager"><?php _e('Hiring Manager', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="hiring-manager" name="hiring_manager" placeholder="<?php _e('Jane Smith', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="job-title"><?php _e('Job Title', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="job-title" name="job_title" placeholder="<?php _e('Software Developer', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="company-address"><?php _e('Company Address', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="company-address" name="company_address" rows="3" placeholder="<?php _e('456 Business Ave, City, State 67890', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                </div>
                
                <!-- Cover Letter Content -->
                <div class="rclb-control-section">
                    <h3><?php _e('Cover Letter Content', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="opening-paragraph"><?php _e('Opening Paragraph', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="opening-paragraph" name="opening_paragraph" rows="3" placeholder="<?php _e('I am writing to express my interest in...', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                    
                    <div class="rclb-field">
                        <label for="body-paragraph-1"><?php _e('Body Paragraph 1', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="body-paragraph-1" name="body_paragraph_1" rows="4" placeholder="<?php _e('In my current role at...', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                    
                    <div class="rclb-field">
                        <label for="body-paragraph-2"><?php _e('Body Paragraph 2', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="body-paragraph-2" name="body_paragraph_2" rows="4" placeholder="<?php _e('My key achievements include...', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                    
                    <div class="rclb-field">
                        <label for="closing-paragraph"><?php _e('Closing Paragraph', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="closing-paragraph" name="closing_paragraph" rows="3" placeholder="<?php _e('I would welcome the opportunity to discuss...', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                </div>
                
                <!-- Color Settings -->
                <div class="rclb-control-section">
                    <h3><?php _e('Color Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-color-controls">
                        <div class="rclb-field">
                            <label for="cl-primary-color"><?php _e('Primary Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="cl-primary-color" name="primary_color" value="#2563eb">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-secondary-color"><?php _e('Secondary Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="cl-secondary-color" name="secondary_color" value="#64748b">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-accent-color"><?php _e('Accent Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="cl-accent-color" name="accent_color" value="#f59e0b">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-background-color"><?php _e('Background Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="cl-background-color" name="background_color" value="#ffffff">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-text-color"><?php _e('Text Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="cl-text-color" name="text_color" value="#1f2937">
                        </div>
                    </div>
                </div>
                
                <!-- Text Settings -->
                <div class="rclb-control-section">
                    <h3><?php _e('Text Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-text-controls">
                        <div class="rclb-field">
                            <label for="cl-font-family"><?php _e('Font Family', 'resume-cover-letter-builder'); ?></label>
                            <select id="cl-font-family" name="font_family">
                                <option value="Arial, sans-serif"><?php _e('Arial', 'resume-cover-letter-builder'); ?></option>
                                <option value="Helvetica, sans-serif"><?php _e('Helvetica', 'resume-cover-letter-builder'); ?></option>
                                <option value="Times New Roman, serif"><?php _e('Times New Roman', 'resume-cover-letter-builder'); ?></option>
                                <option value="Georgia, serif"><?php _e('Georgia', 'resume-cover-letter-builder'); ?></option>
                                <option value="Calibri, sans-serif"><?php _e('Calibri', 'resume-cover-letter-builder'); ?></option>
                            </select>
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-font-size"><?php _e('Font Size', 'resume-cover-letter-builder'); ?></label>
                            <input type="range" id="cl-font-size" name="font_size" min="10" max="16" value="12">
                            <span class="rclb-range-value">12px</span>
                        </div>
                        
                        <div class="rclb-field">
                            <label for="cl-line-height"><?php _e('Line Height', 'resume-cover-letter-builder'); ?></label>
                            <input type="range" id="cl-line-height" name="line_height" min="1.2" max="2" step="0.1" value="1.4">
                            <span class="rclb-range-value">1.4</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Preview -->
        <div class="rclb-preview">
            <!-- Control Buttons -->
            <div class="rclb-preview-controls">
                <button type="button" class="button button-primary rclb-save-cover-letter"><?php _e('Save Cover Letter', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-reset-cover-letter"><?php _e('Reset', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-download-pdf"><?php _e('Download PDF', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-load-cover-letter"><?php _e('Load Cover Letter', 'resume-cover-letter-builder'); ?></button>
            </div>
            
            <!-- Live Preview -->
            <div class="rclb-preview-container">
                <div class="rclb-preview-frame">
                    <div id="cover-letter-preview" class="rclb-cover-letter-preview">
                        <!-- Cover letter preview will be generated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Saved Cover Letters Modal -->
    <div id="rclb-saved-cover-letters-modal" class="rclb-modal" style="display: none;">
        <div class="rclb-modal-content">
            <div class="rclb-modal-header">
                <h2><?php _e('Saved Cover Letters', 'resume-cover-letter-builder'); ?></h2>
                <span class="rclb-modal-close">&times;</span>
            </div>
            <div class="rclb-modal-body">
                <div class="rclb-saved-items">
                    <?php foreach ($cover_letters as $cover_letter): ?>
                        <div class="rclb-saved-item" data-id="<?php echo $cover_letter->id; ?>">
                            <div class="rclb-item-info">
                                <h4><?php echo esc_html($cover_letter->title); ?></h4>
                                <p><?php echo esc_html($cover_letter->template); ?> • <?php echo date('M j, Y', strtotime($cover_letter->updated_at)); ?></p>
                            </div>
                            <div class="rclb-item-actions">
                                <button type="button" class="button rclb-load-item"><?php _e('Load', 'resume-cover-letter-builder'); ?></button>
                                <button type="button" class="button rclb-delete-item"><?php _e('Delete', 'resume-cover-letter-builder'); ?></button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>