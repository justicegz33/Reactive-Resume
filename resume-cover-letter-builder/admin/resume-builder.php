<?php
/**
 * Resume Builder Admin Page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap rclb-admin">
    <h1><?php _e('Resume Builder', 'resume-cover-letter-builder'); ?></h1>
    
    <div class="rclb-builder-container">
        <!-- Left Sidebar - Builder Controls -->
        <div class="rclb-sidebar">
            <div class="rclb-controls">
                <!-- Document Controls -->
                <div class="rclb-control-section">
                    <h3><?php _e('Document Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="resume-title"><?php _e('Resume Title', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="resume-title" name="title" placeholder="<?php _e('Enter resume title...', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="resume-template"><?php _e('Template', 'resume-cover-letter-builder'); ?></label>
                        <select id="resume-template" name="template">
                            <option value="modern"><?php _e('Modern', 'resume-cover-letter-builder'); ?></option>
                            <option value="professional"><?php _e('Professional', 'resume-cover-letter-builder'); ?></option>
                            <option value="creative"><?php _e('Creative', 'resume-cover-letter-builder'); ?></option>
                        </select>
                    </div>
                </div>
                
                <!-- Personal Information -->
                <div class="rclb-control-section">
                    <h3><?php _e('Personal Information', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="full-name"><?php _e('Full Name', 'resume-cover-letter-builder'); ?></label>
                        <input type="text" id="full-name" name="full_name" placeholder="<?php _e('John Doe', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="email"><?php _e('Email', 'resume-cover-letter-builder'); ?></label>
                        <input type="email" id="email" name="email" placeholder="<?php _e('john@example.com', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="phone"><?php _e('Phone', 'resume-cover-letter-builder'); ?></label>
                        <input type="tel" id="phone" name="phone" placeholder="<?php _e('+1 (555) 123-4567', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="address"><?php _e('Address', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="address" name="address" rows="3" placeholder="<?php _e('123 Main St, City, State 12345', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                    
                    <div class="rclb-field">
                        <label for="linkedin"><?php _e('LinkedIn', 'resume-cover-letter-builder'); ?></label>
                        <input type="url" id="linkedin" name="linkedin" placeholder="<?php _e('https://linkedin.com/in/johndoe', 'resume-cover-letter-builder'); ?>">
                    </div>
                    
                    <div class="rclb-field">
                        <label for="website"><?php _e('Website', 'resume-cover-letter-builder'); ?></label>
                        <input type="url" id="website" name="website" placeholder="<?php _e('https://johndoe.com', 'resume-cover-letter-builder'); ?>">
                    </div>
                </div>
                
                <!-- Professional Summary -->
                <div class="rclb-control-section">
                    <h3><?php _e('Professional Summary', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-field">
                        <label for="summary"><?php _e('Summary', 'resume-cover-letter-builder'); ?></label>
                        <textarea id="summary" name="summary" rows="4" placeholder="<?php _e('Brief professional summary...', 'resume-cover-letter-builder'); ?>"></textarea>
                    </div>
                </div>
                
                <!-- Work Experience -->
                <div class="rclb-control-section">
                    <h3><?php _e('Work Experience', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-experience-list" id="experience-list">
                        <!-- Experience items will be added dynamically -->
                    </div>
                    
                    <button type="button" class="button rclb-add-experience"><?php _e('+ Add Experience', 'resume-cover-letter-builder'); ?></button>
                </div>
                
                <!-- Education -->
                <div class="rclb-control-section">
                    <h3><?php _e('Education', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-education-list" id="education-list">
                        <!-- Education items will be added dynamically -->
                    </div>
                    
                    <button type="button" class="button rclb-add-education"><?php _e('+ Add Education', 'resume-cover-letter-builder'); ?></button>
                </div>
                
                <!-- Skills -->
                <div class="rclb-control-section">
                    <h3><?php _e('Skills', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-skills-list" id="skills-list">
                        <!-- Skills will be added dynamically -->
                    </div>
                    
                    <button type="button" class="button rclb-add-skill"><?php _e('+ Add Skill', 'resume-cover-letter-builder'); ?></button>
                </div>
                
                <!-- Color Settings -->
                <div class="rclb-control-section">
                    <h3><?php _e('Color Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-color-controls">
                        <div class="rclb-field">
                            <label for="primary-color"><?php _e('Primary Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="primary-color" name="primary_color" value="#2563eb">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="secondary-color"><?php _e('Secondary Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="secondary-color" name="secondary_color" value="#64748b">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="accent-color"><?php _e('Accent Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="accent-color" name="accent_color" value="#f59e0b">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="background-color"><?php _e('Background Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="background-color" name="background_color" value="#ffffff">
                        </div>
                        
                        <div class="rclb-field">
                            <label for="text-color"><?php _e('Text Color', 'resume-cover-letter-builder'); ?></label>
                            <input type="color" id="text-color" name="text_color" value="#1f2937">
                        </div>
                    </div>
                </div>
                
                <!-- Text Settings -->
                <div class="rclb-control-section">
                    <h3><?php _e('Text Settings', 'resume-cover-letter-builder'); ?></h3>
                    
                    <div class="rclb-text-controls">
                        <div class="rclb-field">
                            <label for="font-family"><?php _e('Font Family', 'resume-cover-letter-builder'); ?></label>
                            <select id="font-family" name="font_family">
                                <option value="Arial, sans-serif"><?php _e('Arial', 'resume-cover-letter-builder'); ?></option>
                                <option value="Helvetica, sans-serif"><?php _e('Helvetica', 'resume-cover-letter-builder'); ?></option>
                                <option value="Times New Roman, serif"><?php _e('Times New Roman', 'resume-cover-letter-builder'); ?></option>
                                <option value="Georgia, serif"><?php _e('Georgia', 'resume-cover-letter-builder'); ?></option>
                                <option value="Calibri, sans-serif"><?php _e('Calibri', 'resume-cover-letter-builder'); ?></option>
                            </select>
                        </div>
                        
                        <div class="rclb-field">
                            <label for="font-size"><?php _e('Font Size', 'resume-cover-letter-builder'); ?></label>
                            <input type="range" id="font-size" name="font_size" min="10" max="16" value="12">
                            <span class="rclb-range-value">12px</span>
                        </div>
                        
                        <div class="rclb-field">
                            <label for="line-height"><?php _e('Line Height', 'resume-cover-letter-builder'); ?></label>
                            <input type="range" id="line-height" name="line_height" min="1.2" max="2" step="0.1" value="1.4">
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
                <button type="button" class="button button-primary rclb-save-resume"><?php _e('Save Resume', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-reset-resume"><?php _e('Reset', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-download-pdf"><?php _e('Download PDF', 'resume-cover-letter-builder'); ?></button>
                <button type="button" class="button rclb-load-resume"><?php _e('Load Resume', 'resume-cover-letter-builder'); ?></button>
            </div>
            
            <!-- Live Preview -->
            <div class="rclb-preview-container">
                <div class="rclb-preview-frame">
                    <div id="resume-preview" class="rclb-resume-preview">
                        <!-- Resume preview will be generated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Saved Resumes Modal -->
    <div id="rclb-saved-resumes-modal" class="rclb-modal" style="display: none;">
        <div class="rclb-modal-content">
            <div class="rclb-modal-header">
                <h2><?php _e('Saved Resumes', 'resume-cover-letter-builder'); ?></h2>
                <span class="rclb-modal-close">&times;</span>
            </div>
            <div class="rclb-modal-body">
                <div class="rclb-saved-items">
                    <?php foreach ($resumes as $resume): ?>
                        <div class="rclb-saved-item" data-id="<?php echo $resume->id; ?>">
                            <div class="rclb-item-info">
                                <h4><?php echo esc_html($resume->title); ?></h4>
                                <p><?php echo esc_html($resume->template); ?> • <?php echo date('M j, Y', strtotime($resume->updated_at)); ?></p>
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