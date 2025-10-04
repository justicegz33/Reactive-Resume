/**
 * Admin JavaScript for Resume & Cover Letter Builder
 */

(function($) {
    'use strict';
    
    let currentDocumentId = null;
    let isResumeBuilder = window.location.href.includes('rclb-builder');
    let isCoverLetterBuilder = window.location.href.includes('rclb-cover-letter');
    
    // Initialize the builder
    $(document).ready(function() {
        initializeBuilder();
        bindEvents();
        updatePreview();
    });
    
    /**
     * Initialize the builder
     */
    function initializeBuilder() {
        // Set default values
        if (isResumeBuilder) {
            initializeResumeBuilder();
        } else if (isCoverLetterBuilder) {
            initializeCoverLetterBuilder();
        }
        
        // Initialize color controls
        initializeColorControls();
        
        // Initialize text controls
        initializeTextControls();
        
        // Initialize dynamic lists
        initializeDynamicLists();
    }
    
    /**
     * Initialize resume builder
     */
    function initializeResumeBuilder() {
        // Add initial experience item
        addExperienceItem();
        
        // Add initial education item
        addEducationItem();
        
        // Add initial skill item
        addSkillItem();
    }
    
    /**
     * Initialize cover letter builder
     */
    function initializeCoverLetterBuilder() {
        // Set default greeting
        $('#greeting').val('Dear Hiring Manager,');
        
        // Set default closing
        $('#closing').val('Sincerely,');
    }
    
    /**
     * Initialize color controls
     */
    function initializeColorControls() {
        $('input[type="color"]').on('change', function() {
            updatePreview();
        });
    }
    
    /**
     * Initialize text controls
     */
    function initializeTextControls() {
        $('input[type="range"]').on('input', function() {
            const value = $(this).val();
            const unit = $(this).attr('name') === 'font_size' ? 'px' : '';
            $(this).siblings('.rclb-range-value').text(value + unit);
            updatePreview();
        });
        
        $('select[name="font_family"]').on('change', function() {
            updatePreview();
        });
    }
    
    /**
     * Initialize dynamic lists
     */
    function initializeDynamicLists() {
        if (isResumeBuilder) {
            // Experience list
            $(document).on('click', '.rclb-add-experience', function() {
                addExperienceItem();
            });
            
            // Education list
            $(document).on('click', '.rclb-add-education', function() {
                addEducationItem();
            });
            
            // Skills list
            $(document).on('click', '.rclb-add-skill', function() {
                addSkillItem();
            });
            
            // Remove items
            $(document).on('click', '.rclb-remove-item', function() {
                $(this).closest('.rclb-experience-item, .rclb-education-item, .rclb-skill-item').remove();
                updatePreview();
            });
        }
    }
    
    /**
     * Bind events
     */
    function bindEvents() {
        // Input change events
        $('input, textarea, select').on('input change', function() {
            updatePreview();
        });
        
        // Save buttons
        if (isResumeBuilder) {
            $(document).on('click', '.rclb-save-resume', function() {
                saveResume();
            });
            
            $(document).on('click', '.rclb-load-resume', function() {
                showSavedResumesModal();
            });
            
            $(document).on('click', '.rclb-reset-resume', function() {
                resetResume();
            });
        } else if (isCoverLetterBuilder) {
            $(document).on('click', '.rclb-save-cover-letter', function() {
                saveCoverLetter();
            });
            
            $(document).on('click', '.rclb-load-cover-letter', function() {
                showSavedCoverLettersModal();
            });
            
            $(document).on('click', '.rclb-reset-cover-letter', function() {
                resetCoverLetter();
            });
        }
        
        // PDF download
        $(document).on('click', '.rclb-download-pdf', function() {
            downloadPDF();
        });
        
        // Modal events
        $(document).on('click', '.rclb-modal-close', function() {
            closeModal();
        });
        
        $(document).on('click', '.rclb-modal', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        
        // Load saved items
        $(document).on('click', '.rclb-load-item', function() {
            const id = $(this).closest('.rclb-saved-item').data('id');
            loadSavedItem(id);
        });
        
        // Delete saved items
        $(document).on('click', '.rclb-delete-item', function() {
            const id = $(this).closest('.rclb-saved-item').data('id');
            deleteSavedItem(id);
        });
    }
    
    /**
     * Add experience item
     */
    function addExperienceItem() {
        const index = $('.rclb-experience-item').length;
        const html = `
            <div class="rclb-experience-item">
                <button type="button" class="rclb-remove-item">&times;</button>
                <h4>Experience ${index + 1}</h4>
                <div class="rclb-field">
                    <label>Job Title</label>
                    <input type="text" name="experience[${index}][title]" placeholder="Software Developer">
                </div>
                <div class="rclb-field">
                    <label>Company</label>
                    <input type="text" name="experience[${index}][company]" placeholder="ABC Company">
                </div>
                <div class="rclb-field">
                    <label>Start Date</label>
                    <input type="text" name="experience[${index}][start_date]" placeholder="Jan 2020">
                </div>
                <div class="rclb-field">
                    <label>End Date</label>
                    <input type="text" name="experience[${index}][end_date]" placeholder="Present">
                </div>
                <div class="rclb-field">
                    <label>Description</label>
                    <textarea name="experience[${index}][description]" rows="3" placeholder="Describe your responsibilities and achievements..."></textarea>
                </div>
            </div>
        `;
        $('#experience-list').append(html);
    }
    
    /**
     * Add education item
     */
    function addEducationItem() {
        const index = $('.rclb-education-item').length;
        const html = `
            <div class="rclb-education-item">
                <button type="button" class="rclb-remove-item">&times;</button>
                <h4>Education ${index + 1}</h4>
                <div class="rclb-field">
                    <label>Degree</label>
                    <input type="text" name="education[${index}][degree]" placeholder="Bachelor of Science">
                </div>
                <div class="rclb-field">
                    <label>Institution</label>
                    <input type="text" name="education[${index}][institution]" placeholder="University Name">
                </div>
                <div class="rclb-field">
                    <label>Field of Study</label>
                    <input type="text" name="education[${index}][field]" placeholder="Computer Science">
                </div>
                <div class="rclb-field">
                    <label>Graduation Date</label>
                    <input type="text" name="education[${index}][graduation_date]" placeholder="May 2020">
                </div>
                <div class="rclb-field">
                    <label>GPA (Optional)</label>
                    <input type="text" name="education[${index}][gpa]" placeholder="3.8">
                </div>
            </div>
        `;
        $('#education-list').append(html);
    }
    
    /**
     * Add skill item
     */
    function addSkillItem() {
        const index = $('.rclb-skill-item').length;
        const html = `
            <div class="rclb-skill-item">
                <button type="button" class="rclb-remove-item">&times;</button>
                <h4>Skill ${index + 1}</h4>
                <div class="rclb-field">
                    <label>Skill Name</label>
                    <input type="text" name="skills[${index}][name]" placeholder="JavaScript">
                </div>
                <div class="rclb-field">
                    <label>Proficiency Level</label>
                    <select name="skills[${index}][level]">
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
            </div>
        `;
        $('#skills-list').append(html);
    }
    
    /**
     * Update preview
     */
    function updatePreview() {
        if (isResumeBuilder) {
            updateResumePreview();
        } else if (isCoverLetterBuilder) {
            updateCoverLetterPreview();
        }
    }
    
    /**
     * Update resume preview
     */
    function updateResumePreview() {
        const data = collectFormData();
        const colors = collectColorData();
        const textSettings = collectTextSettings();
        
        const html = generateResumeHTML(data, colors, textSettings);
        $('#resume-preview').html(html);
    }
    
    /**
     * Update cover letter preview
     */
    function updateCoverLetterPreview() {
        const data = collectFormData();
        const colors = collectColorData();
        const textSettings = collectTextSettings();
        
        const html = generateCoverLetterHTML(data, colors, textSettings);
        $('#cover-letter-preview').html(html);
    }
    
    /**
     * Collect form data
     */
    function collectFormData() {
        const data = {};
        
        // Basic fields
        $('input, textarea, select').each(function() {
            const name = $(this).attr('name');
            if (name && !name.includes('[') && !name.includes('color') && !name.includes('font') && !name.includes('line_height')) {
                data[name] = $(this).val();
            }
        });
        
        // Dynamic arrays
        if (isResumeBuilder) {
            data.experience = [];
            $('.rclb-experience-item').each(function() {
                const item = {};
                $(this).find('input, textarea').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const key = name.split('[')[1].split(']')[0];
                        const field = name.split('[')[2].split(']')[0];
                        if (!item[key]) item[key] = {};
                        item[key][field] = $(this).val();
                    }
                });
                data.experience.push(item);
            });
            
            data.education = [];
            $('.rclb-education-item').each(function() {
                const item = {};
                $(this).find('input, textarea').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const key = name.split('[')[1].split(']')[0];
                        const field = name.split('[')[2].split(']')[0];
                        if (!item[key]) item[key] = {};
                        item[key][field] = $(this).val();
                    }
                });
                data.education.push(item);
            });
            
            data.skills = [];
            $('.rclb-skill-item').each(function() {
                const item = {};
                $(this).find('input, select').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const key = name.split('[')[1].split(']')[0];
                        const field = name.split('[')[2].split(']')[0];
                        if (!item[key]) item[key] = {};
                        item[key][field] = $(this).val();
                    }
                });
                data.skills.push(item);
            });
        }
        
        return data;
    }
    
    /**
     * Collect color data
     */
    function collectColorData() {
        const colors = {};
        $('input[type="color"]').each(function() {
            const name = $(this).attr('name');
            if (name) {
                colors[name] = $(this).val();
            }
        });
        return colors;
    }
    
    /**
     * Collect text settings
     */
    function collectTextSettings() {
        return {
            font_family: $('select[name="font_family"]').val(),
            font_size: $('input[name="font_size"]').val(),
            line_height: $('input[name="line_height"]').val()
        };
    }
    
    /**
     * Generate resume HTML
     */
    function generateResumeHTML(data, colors, textSettings) {
        const template = data.template || 'modern';
        let html = `<div class="resume-template-${template}" style="font-family: ${textSettings.font_family}; font-size: ${textSettings.font_size}px; line-height: ${textSettings.line_height}; color: ${colors.text_color || '#333'}; background-color: ${colors.background_color || '#fff'};">`;
        
        // Header
        if (data.full_name) {
            html += `<h1 style="color: ${colors.primary_color || '#2563eb'};">${data.full_name}</h1>`;
        }
        
        // Contact info
        html += '<div class="contact-info">';
        if (data.email) html += `<span>${data.email}</span>`;
        if (data.phone) html += `<span>${data.phone}</span>`;
        if (data.address) html += `<span>${data.address}</span>`;
        if (data.linkedin) html += `<span><a href="${data.linkedin}" style="color: ${colors.primary_color || '#2563eb'};">LinkedIn</a></span>`;
        if (data.website) html += `<span><a href="${data.website}" style="color: ${colors.primary_color || '#2563eb'};">Website</a></span>`;
        html += '</div>';
        
        // Summary
        if (data.summary) {
            html += `<div class="summary"><h2 style="color: ${colors.primary_color || '#2563eb'};">Professional Summary</h2><p>${data.summary}</p></div>`;
        }
        
        // Experience
        if (data.experience && data.experience.length > 0) {
            html += `<h2 style="color: ${colors.primary_color || '#2563eb'};">Work Experience</h2>`;
            data.experience.forEach(exp => {
                if (exp.title || exp.company) {
                    html += '<div class="experience-item">';
                    html += `<h3>${exp.title || ''} ${exp.company ? 'at ' + exp.company : ''}</h3>`;
                    if (exp.start_date || exp.end_date) {
                        html += `<div class="date">${exp.start_date || ''} - ${exp.end_date || ''}</div>`;
                    }
                    if (exp.description) {
                        html += `<p>${exp.description}</p>`;
                    }
                    html += '</div>';
                }
            });
        }
        
        // Education
        if (data.education && data.education.length > 0) {
            html += `<h2 style="color: ${colors.primary_color || '#2563eb'};">Education</h2>`;
            data.education.forEach(edu => {
                if (edu.degree || edu.institution) {
                    html += '<div class="education-item">';
                    html += `<h3>${edu.degree || ''} ${edu.field ? 'in ' + edu.field : ''}</h3>`;
                    html += `<div class="institution">${edu.institution || ''}</div>`;
                    if (edu.graduation_date) {
                        html += `<div class="date">${edu.graduation_date}</div>`;
                    }
                    if (edu.gpa) {
                        html += `<div class="gpa">GPA: ${edu.gpa}</div>`;
                    }
                    html += '</div>';
                }
            });
        }
        
        // Skills
        if (data.skills && data.skills.length > 0) {
            html += `<h2 style="color: ${colors.primary_color || '#2563eb'};">Skills</h2>`;
            html += '<div class="skills">';
            data.skills.forEach(skill => {
                if (skill.name) {
                    html += `<span class="skill">${skill.name}</span>`;
                }
            });
            html += '</div>';
        }
        
        html += '</div>';
        return html;
    }
    
    /**
     * Generate cover letter HTML
     */
    function generateCoverLetterHTML(data, colors, textSettings) {
        const template = data.template || 'modern';
        let html = `<div class="cover-letter-template-${template}" style="font-family: ${textSettings.font_family}; font-size: ${textSettings.font_size}px; line-height: ${textSettings.line_height}; color: ${colors.text_color || '#333'}; background-color: ${colors.background_color || '#fff'};">`;
        
        // Header
        html += '<div class="header">';
        if (data.full_name) {
            html += `<h1 style="color: ${colors.primary_color || '#2563eb'};">${data.full_name}</h1>`;
        }
        
        // Contact info
        html += '<div class="contact-info">';
        if (data.email) html += `<span>${data.email}</span>`;
        if (data.phone) html += `<span>${data.phone}</span>`;
        if (data.address) html += `<span>${data.address}</span>`;
        html += '</div>';
        html += '</div>';
        
        // Company info
        html += '<div class="company-info">';
        if (data.company_name) html += `<div><strong>${data.company_name}</strong></div>`;
        if (data.company_address) html += `<div>${data.company_address}</div>`;
        html += '</div>';
        
        // Greeting
        const greeting = data.hiring_manager ? `Dear ${data.hiring_manager},` : 'Dear Hiring Manager,';
        html += `<div class="greeting">${greeting}</div>`;
        
        // Content paragraphs
        if (data.opening_paragraph) {
            html += `<div class="paragraph">${data.opening_paragraph}</div>`;
        }
        
        if (data.body_paragraph_1) {
            html += `<div class="paragraph">${data.body_paragraph_1}</div>`;
        }
        
        if (data.body_paragraph_2) {
            html += `<div class="paragraph">${data.body_paragraph_2}</div>`;
        }
        
        if (data.closing_paragraph) {
            html += `<div class="paragraph">${data.closing_paragraph}</div>`;
        }
        
        // Closing
        html += '<div class="closing">Sincerely,</div>';
        html += '<div class="signature">' + (data.full_name || '') + '</div>';
        
        html += '</div>';
        return html;
    }
    
    /**
     * Save resume
     */
    function saveResume() {
        const data = collectFormData();
        const colors = collectColorData();
        const textSettings = collectTextSettings();
        
        if (!data.title) {
            showMessage('Please enter a resume title.', 'error');
            return;
        }
        
        const ajaxData = {
            action: 'rclb_save_resume',
            nonce: rclb_ajax.nonce,
            title: data.title,
            template: data.template || 'modern',
            data: data,
            colors: colors,
            text_settings: textSettings
        };
        
        if (currentDocumentId) {
            ajaxData.id = currentDocumentId;
        }
        
        $.ajax({
            url: rclb_ajax.ajax_url,
            type: 'POST',
            data: ajaxData,
            success: function(response) {
                if (response.success) {
                    currentDocumentId = response.data.id;
                    showMessage(response.data.message, 'success');
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('Error saving resume. Please try again.', 'error');
            }
        });
    }
    
    /**
     * Save cover letter
     */
    function saveCoverLetter() {
        const data = collectFormData();
        const colors = collectColorData();
        const textSettings = collectTextSettings();
        
        if (!data.title) {
            showMessage('Please enter a cover letter title.', 'error');
            return;
        }
        
        const ajaxData = {
            action: 'rclb_save_cover_letter',
            nonce: rclb_ajax.nonce,
            title: data.title,
            template: data.template || 'modern',
            data: data,
            colors: colors,
            text_settings: textSettings
        };
        
        if (currentDocumentId) {
            ajaxData.id = currentDocumentId;
        }
        
        $.ajax({
            url: rclb_ajax.ajax_url,
            type: 'POST',
            data: ajaxData,
            success: function(response) {
                if (response.success) {
                    currentDocumentId = response.data.id;
                    showMessage(response.data.message, 'success');
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('Error saving cover letter. Please try again.', 'error');
            }
        });
    }
    
    /**
     * Show saved resumes modal
     */
    function showSavedResumesModal() {
        $('#rclb-saved-resumes-modal').show();
    }
    
    /**
     * Show saved cover letters modal
     */
    function showSavedCoverLettersModal() {
        $('#rclb-saved-cover-letters-modal').show();
    }
    
    /**
     * Close modal
     */
    function closeModal() {
        $('.rclb-modal').hide();
    }
    
    /**
     * Load saved item
     */
    function loadSavedItem(id) {
        const action = isResumeBuilder ? 'rclb_load_resume' : 'rclb_load_cover_letter';
        
        $.ajax({
            url: rclb_ajax.ajax_url,
            type: 'POST',
            data: {
                action: action,
                nonce: rclb_ajax.nonce,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    loadDataIntoForm(response.data);
                    currentDocumentId = id;
                    closeModal();
                    showMessage('Document loaded successfully!', 'success');
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('Error loading document.', 'error');
            }
        });
    }
    
    /**
     * Load data into form
     */
    function loadDataIntoForm(data) {
        // Load basic fields
        Object.keys(data.data).forEach(key => {
            if (key !== 'experience' && key !== 'education' && key !== 'skills') {
                const element = $(`[name="${key}"]`);
                if (element.length) {
                    element.val(data.data[key]);
                }
            }
        });
        
        // Load colors
        Object.keys(data.colors).forEach(key => {
            const element = $(`[name="${key}"]`);
            if (element.length) {
                element.val(data.colors[key]);
            }
        });
        
        // Load text settings
        Object.keys(data.text_settings).forEach(key => {
            const element = $(`[name="${key}"]`);
            if (element.length) {
                element.val(data.text_settings[key]);
                if (element.is('input[type="range"]')) {
                    element.trigger('input');
                }
            }
        });
        
        // Load dynamic arrays
        if (isResumeBuilder) {
            // Clear existing items
            $('.rclb-experience-item, .rclb-education-item, .rclb-skill-item').remove();
            
            // Load experience
            if (data.data.experience) {
                data.data.experience.forEach((exp, index) => {
                    addExperienceItem();
                    const item = $(`.rclb-experience-item:eq(${index})`);
                    Object.keys(exp).forEach(key => {
                        item.find(`[name*="[${key}]"]`).val(exp[key]);
                    });
                });
            }
            
            // Load education
            if (data.data.education) {
                data.data.education.forEach((edu, index) => {
                    addEducationItem();
                    const item = $(`.rclb-education-item:eq(${index})`);
                    Object.keys(edu).forEach(key => {
                        item.find(`[name*="[${key}]"]`).val(edu[key]);
                    });
                });
            }
            
            // Load skills
            if (data.data.skills) {
                data.data.skills.forEach((skill, index) => {
                    addSkillItem();
                    const item = $(`.rclb-skill-item:eq(${index})`);
                    Object.keys(skill).forEach(key => {
                        item.find(`[name*="[${key}]"]`).val(skill[key]);
                    });
                });
            }
        }
        
        updatePreview();
    }
    
    /**
     * Delete saved item
     */
    function deleteSavedItem(id) {
        if (!confirm(rclb_ajax.strings.delete_confirm)) {
            return;
        }
        
        const action = isResumeBuilder ? 'rclb_delete_resume' : 'rclb_delete_cover_letter';
        
        $.ajax({
            url: rclb_ajax.ajax_url,
            type: 'POST',
            data: {
                action: action,
                nonce: rclb_ajax.nonce,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    $(`.rclb-saved-item[data-id="${id}"]`).remove();
                    showMessage(response.data.message, 'success');
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('Error deleting document.', 'error');
            }
        });
    }
    
    /**
     * Reset form
     */
    function resetResume() {
        if (confirm('Are you sure you want to reset the resume? All unsaved changes will be lost.')) {
            $('form')[0].reset();
            $('.rclb-experience-item, .rclb-education-item, .rclb-skill-item').remove();
            initializeResumeBuilder();
            currentDocumentId = null;
            updatePreview();
        }
    }
    
    /**
     * Reset cover letter
     */
    function resetCoverLetter() {
        if (confirm('Are you sure you want to reset the cover letter? All unsaved changes will be lost.')) {
            $('form')[0].reset();
            currentDocumentId = null;
            updatePreview();
        }
    }
    
    /**
     * Download PDF
     */
    function downloadPDF() {
        const previewContent = isResumeBuilder ? $('#resume-preview').html() : $('#cover-letter-preview').html();
        
        // Create a new window with the content for printing
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>${isResumeBuilder ? 'Resume' : 'Cover Letter'}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        @media print {
                            body { margin: 0; }
                        }
                    </style>
                </head>
                <body>
                    ${previewContent}
                    <script>
                        window.onload = function() {
                            window.print();
                            window.close();
                        };
                    </script>
                </body>
            </html>
        `);
    }
    
    /**
     * Show message
     */
    function showMessage(message, type) {
        const messageHtml = `<div class="rclb-message ${type}">${message}</div>`;
        $('.rclb-preview-controls').prepend(messageHtml);
        
        setTimeout(function() {
            $('.rclb-message').fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
    
})(jQuery);