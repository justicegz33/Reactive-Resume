<?php
/**
 * Resume Builder Template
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
                <h2>Build Your Resume</h2>
                
                <!-- Personal Information -->
                <div class="rclb-section">
                    <h3>Personal Information</h3>
                    <div class="rclb-form-group">
                        <label>Full Name</label>
                        <input type="text" id="resume-fullname" class="rclb-input" placeholder="John Doe">
                    </div>
                    <div class="rclb-form-group">
                        <label>Email</label>
                        <input type="email" id="resume-email" class="rclb-input" placeholder="john@example.com">
                    </div>
                    <div class="rclb-form-group">
                        <label>Phone</label>
                        <input type="tel" id="resume-phone" class="rclb-input" placeholder="+1 234 567 8900">
                    </div>
                    <div class="rclb-form-group">
                        <label>Location</label>
                        <input type="text" id="resume-location" class="rclb-input" placeholder="New York, NY">
                    </div>
                    <div class="rclb-form-group">
                        <label>Professional Title</label>
                        <input type="text" id="resume-title" class="rclb-input" placeholder="Software Engineer">
                    </div>
                </div>
                
                <!-- Summary -->
                <div class="rclb-section">
                    <h3>Professional Summary</h3>
                    <div class="rclb-form-group">
                        <textarea id="resume-summary" class="rclb-textarea" rows="4" placeholder="Write a brief summary about your professional background..."></textarea>
                    </div>
                </div>
                
                <!-- Experience -->
                <div class="rclb-section">
                    <h3>Work Experience</h3>
                    <div id="resume-experience-list" class="rclb-repeater">
                        <div class="rclb-repeater-item" data-index="0">
                            <div class="rclb-form-group">
                                <label>Job Title</label>
                                <input type="text" class="rclb-input experience-title" placeholder="Senior Developer">
                            </div>
                            <div class="rclb-form-group">
                                <label>Company</label>
                                <input type="text" class="rclb-input experience-company" placeholder="Tech Company Inc.">
                            </div>
                            <div class="rclb-form-row">
                                <div class="rclb-form-group">
                                    <label>Start Date</label>
                                    <input type="text" class="rclb-input experience-start" placeholder="Jan 2020">
                                </div>
                                <div class="rclb-form-group">
                                    <label>End Date</label>
                                    <input type="text" class="rclb-input experience-end" placeholder="Present">
                                </div>
                            </div>
                            <div class="rclb-form-group">
                                <label>Description</label>
                                <textarea class="rclb-textarea experience-description" rows="3" placeholder="Describe your responsibilities and achievements..."></textarea>
                            </div>
                            <button type="button" class="rclb-btn-remove" onclick="rclbRemoveItem(this)">Remove</button>
                        </div>
                    </div>
                    <button type="button" class="rclb-btn-add" onclick="rclbAddExperience()">+ Add Experience</button>
                </div>
                
                <!-- Education -->
                <div class="rclb-section">
                    <h3>Education</h3>
                    <div id="resume-education-list" class="rclb-repeater">
                        <div class="rclb-repeater-item" data-index="0">
                            <div class="rclb-form-group">
                                <label>Degree</label>
                                <input type="text" class="rclb-input education-degree" placeholder="Bachelor of Science">
                            </div>
                            <div class="rclb-form-group">
                                <label>Institution</label>
                                <input type="text" class="rclb-input education-school" placeholder="University Name">
                            </div>
                            <div class="rclb-form-row">
                                <div class="rclb-form-group">
                                    <label>Start Year</label>
                                    <input type="text" class="rclb-input education-start" placeholder="2016">
                                </div>
                                <div class="rclb-form-group">
                                    <label>End Year</label>
                                    <input type="text" class="rclb-input education-end" placeholder="2020">
                                </div>
                            </div>
                            <button type="button" class="rclb-btn-remove" onclick="rclbRemoveItem(this)">Remove</button>
                        </div>
                    </div>
                    <button type="button" class="rclb-btn-add" onclick="rclbAddEducation()">+ Add Education</button>
                </div>
                
                <!-- Skills -->
                <div class="rclb-section">
                    <h3>Skills</h3>
                    <div class="rclb-form-group">
                        <textarea id="resume-skills" class="rclb-textarea" rows="3" placeholder="List your skills separated by commas (e.g., JavaScript, React, Node.js, Python)"></textarea>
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
                    <select id="resume-template" class="rclb-select">
                        <option value="modern">Modern</option>
                        <option value="classic">Classic</option>
                        <option value="minimal">Minimal</option>
                    </select>
                </div>
                
                <div class="rclb-settings-group">
                    <label>Color:</label>
                    <input type="color" id="resume-color" class="rclb-color-picker" value="#2c3e50">
                </div>
                
                <div class="rclb-settings-group">
                    <label>Font Size:</label>
                    <select id="resume-fontsize" class="rclb-select">
                        <option value="small">Small</option>
                        <option value="medium" selected>Medium</option>
                        <option value="large">Large</option>
                    </select>
                </div>
                
                <div class="rclb-settings-group">
                    <label>Font Family:</label>
                    <select id="resume-fontfamily" class="rclb-select">
                        <option value="Arial, sans-serif">Arial</option>
                        <option value="Georgia, serif">Georgia</option>
                        <option value="'Courier New', monospace">Courier New</option>
                        <option value="'Times New Roman', serif">Times New Roman</option>
                    </select>
                </div>
                
                <button type="button" id="resume-download-pdf" class="rclb-btn-primary">Download PDF</button>
            </div>
            
            <!-- Preview Area -->
            <div class="rclb-preview">
                <div id="resume-preview-content" class="resume-preview" data-template="modern" data-fontsize="medium">
                    <div class="preview-placeholder">
                        <p>Start filling in your information to see the live preview</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
