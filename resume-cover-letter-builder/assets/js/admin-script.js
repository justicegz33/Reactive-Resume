jQuery(document).ready(function($) {
    'use strict';
    
    // Global variables
    let experienceCount = 1;
    let educationCount = 1;
    
    // Initialize
    initializeResumeBuilder();
    initializeCoverLetterBuilder();
    
    /**
     * Resume Builder Functions
     */
    function initializeResumeBuilder() {
        if ($('#resume-preview-content').length === 0) return;
        
        // Listen to all form inputs
        $('#resume-fullname, #resume-email, #resume-phone, #resume-location, #resume-title, #resume-summary, #resume-skills').on('input', updateResumePreview);
        
        // Listen to experience fields
        $(document).on('input', '.experience-title, .experience-company, .experience-start, .experience-end, .experience-description', updateResumePreview);
        
        // Listen to education fields
        $(document).on('input', '.education-degree, .education-school, .education-start, .education-end', updateResumePreview);
        
        // Template change
        $('#resume-template').on('change', function() {
            $('#resume-preview-content').attr('data-template', $(this).val());
            updateResumePreview();
        });
        
        // Color change
        $('#resume-color').on('input', function() {
            $('#resume-preview-content').css('--primary-color', $(this).val());
        });
        
        // Font size change
        $('#resume-fontsize').on('change', function() {
            $('#resume-preview-content').attr('data-fontsize', $(this).val());
        });
        
        // Font family change
        $('#resume-fontfamily').on('change', function() {
            $('#resume-preview-content').css('font-family', $(this).val());
        });
        
        // Download PDF
        $('#resume-download-pdf').on('click', function() {
            downloadPDF('resume');
        });
        
        // Initial preview
        updateResumePreview();
    }
    
    function updateResumePreview() {
        const data = {
            fullname: $('#resume-fullname').val(),
            email: $('#resume-email').val(),
            phone: $('#resume-phone').val(),
            location: $('#resume-location').val(),
            title: $('#resume-title').val(),
            summary: $('#resume-summary').val(),
            skills: $('#resume-skills').val(),
            experience: [],
            education: []
        };
        
        // Collect experience data
        $('#resume-experience-list .rclb-repeater-item').each(function() {
            const item = {
                title: $(this).find('.experience-title').val(),
                company: $(this).find('.experience-company').val(),
                start: $(this).find('.experience-start').val(),
                end: $(this).find('.experience-end').val(),
                description: $(this).find('.experience-description').val()
            };
            if (item.title || item.company) {
                data.experience.push(item);
            }
        });
        
        // Collect education data
        $('#resume-education-list .rclb-repeater-item').each(function() {
            const item = {
                degree: $(this).find('.education-degree').val(),
                school: $(this).find('.education-school').val(),
                start: $(this).find('.education-start').val(),
                end: $(this).find('.education-end').val()
            };
            if (item.degree || item.school) {
                data.education.push(item);
            }
        });
        
        // Generate preview HTML
        const template = $('#resume-template').val();
        const html = generateResumeHTML(data, template);
        
        $('#resume-preview-content').html(html);
    }
    
    function generateResumeHTML(data, template) {
        if (!data.fullname && !data.email && !data.title) {
            return '<div class="preview-placeholder"><p>Start filling in your information to see the live preview</p></div>';
        }
        
        let html = '<div class="preview-header">';
        
        if (data.fullname) {
            html += `<h1 class="preview-name">${escapeHtml(data.fullname)}</h1>`;
        }
        
        if (data.title) {
            html += `<div class="preview-title">${escapeHtml(data.title)}</div>`;
        }
        
        if (data.email || data.phone || data.location) {
            html += '<div class="preview-contact">';
            if (data.email) html += `<span>✉ ${escapeHtml(data.email)}</span>`;
            if (data.phone) html += `<span>📞 ${escapeHtml(data.phone)}</span>`;
            if (data.location) html += `<span>📍 ${escapeHtml(data.location)}</span>`;
            html += '</div>';
        }
        
        html += '</div>';
        
        // Summary
        if (data.summary) {
            html += '<div class="preview-section">';
            html += '<h2 class="preview-section-title">Professional Summary</h2>';
            html += `<div class="preview-summary">${escapeHtml(data.summary)}</div>`;
            html += '</div>';
        }
        
        // Experience
        if (data.experience.length > 0) {
            html += '<div class="preview-section">';
            html += '<h2 class="preview-section-title">Work Experience</h2>';
            
            data.experience.forEach(exp => {
                html += '<div class="preview-experience-item">';
                html += '<div class="preview-job-header">';
                if (exp.title) html += `<div class="preview-job-title">${escapeHtml(exp.title)}</div>`;
                if (exp.start || exp.end) {
                    html += `<div class="preview-job-dates">${escapeHtml(exp.start)}${exp.start && exp.end ? ' - ' : ''}${escapeHtml(exp.end)}</div>`;
                }
                html += '</div>';
                if (exp.company) html += `<div class="preview-company">${escapeHtml(exp.company)}</div>`;
                if (exp.description) html += `<div class="preview-job-description">${escapeHtml(exp.description)}</div>`;
                html += '</div>';
            });
            
            html += '</div>';
        }
        
        // Education
        if (data.education.length > 0) {
            html += '<div class="preview-section">';
            html += '<h2 class="preview-section-title">Education</h2>';
            
            data.education.forEach(edu => {
                html += '<div class="preview-education-item">';
                html += '<div class="preview-edu-header">';
                if (edu.degree) html += `<div class="preview-degree">${escapeHtml(edu.degree)}</div>`;
                if (edu.start || edu.end) {
                    html += `<div class="preview-edu-dates">${escapeHtml(edu.start)}${edu.start && edu.end ? ' - ' : ''}${escapeHtml(edu.end)}</div>`;
                }
                html += '</div>';
                if (edu.school) html += `<div class="preview-school">${escapeHtml(edu.school)}</div>`;
                html += '</div>';
            });
            
            html += '</div>';
        }
        
        // Skills
        if (data.skills) {
            const skills = data.skills.split(',').map(s => s.trim()).filter(s => s);
            if (skills.length > 0) {
                html += '<div class="preview-section">';
                html += '<h2 class="preview-section-title">Skills</h2>';
                html += '<div class="preview-skills-list">';
                skills.forEach(skill => {
                    html += `<span class="preview-skill">${escapeHtml(skill)}</span>`;
                });
                html += '</div>';
                html += '</div>';
            }
        }
        
        return html;
    }
    
    /**
     * Cover Letter Builder Functions
     */
    function initializeCoverLetterBuilder() {
        if ($('#cover-preview-content').length === 0) return;
        
        // Listen to all form inputs
        $('#cover-fullname, #cover-email, #cover-phone, #cover-address, #cover-recipient-name, #cover-company, #cover-company-address, #cover-date, #cover-position, #cover-salutation, #cover-opening, #cover-body, #cover-closing, #cover-signoff').on('input', updateCoverLetterPreview);
        
        // Template change
        $('#cover-template').on('change', function() {
            $('#cover-preview-content').attr('data-template', $(this).val());
            updateCoverLetterPreview();
        });
        
        // Color change
        $('#cover-color').on('input', function() {
            $('#cover-preview-content').css('--primary-color', $(this).val());
        });
        
        // Font size change
        $('#cover-fontsize').on('change', function() {
            $('#cover-preview-content').attr('data-fontsize', $(this).val());
        });
        
        // Font family change
        $('#cover-fontfamily').on('change', function() {
            $('#cover-preview-content').css('font-family', $(this).val());
        });
        
        // Download PDF
        $('#cover-download-pdf').on('click', function() {
            downloadPDF('cover-letter');
        });
        
        // Initial preview
        updateCoverLetterPreview();
    }
    
    function updateCoverLetterPreview() {
        const data = {
            fullname: $('#cover-fullname').val(),
            email: $('#cover-email').val(),
            phone: $('#cover-phone').val(),
            address: $('#cover-address').val(),
            recipientName: $('#cover-recipient-name').val(),
            company: $('#cover-company').val(),
            companyAddress: $('#cover-company-address').val(),
            date: $('#cover-date').val(),
            position: $('#cover-position').val(),
            salutation: $('#cover-salutation').val(),
            opening: $('#cover-opening').val(),
            body: $('#cover-body').val(),
            closing: $('#cover-closing').val(),
            signoff: $('#cover-signoff').val()
        };
        
        // Generate preview HTML
        const template = $('#cover-template').val();
        const html = generateCoverLetterHTML(data, template);
        
        $('#cover-preview-content').html(html);
    }
    
    function generateCoverLetterHTML(data, template) {
        if (!data.fullname && !data.company && !data.opening) {
            return '<div class="preview-placeholder"><p>Start filling in your information to see the live preview</p></div>';
        }
        
        let html = '';
        
        // Sender info
        if (data.fullname || data.address || data.email || data.phone) {
            html += '<div class="preview-sender-info">';
            if (data.fullname) html += `<div class="preview-sender-name"><strong>${escapeHtml(data.fullname)}</strong></div>`;
            if (data.address) html += `<div>${escapeHtml(data.address)}</div>`;
            if (data.email) html += `<div>${escapeHtml(data.email)}</div>`;
            if (data.phone) html += `<div>${escapeHtml(data.phone)}</div>`;
            html += '</div>';
        }
        
        // Date
        if (data.date) {
            html += `<div class="preview-date">${escapeHtml(data.date)}</div>`;
        }
        
        // Recipient info
        if (data.recipientName || data.company || data.companyAddress) {
            html += '<div class="preview-recipient-info">';
            if (data.recipientName) html += `<div class="preview-recipient-name">${escapeHtml(data.recipientName)}</div>`;
            if (data.company) html += `<div class="preview-company-name">${escapeHtml(data.company)}</div>`;
            if (data.companyAddress) html += `<div>${escapeHtml(data.companyAddress)}</div>`;
            html += '</div>';
        }
        
        // Salutation
        if (data.salutation) {
            html += `<div class="preview-salutation">${escapeHtml(data.salutation)},</div>`;
        }
        
        // Letter body
        if (data.opening) {
            html += `<div class="preview-paragraph">${escapeHtml(data.opening)}</div>`;
        }
        
        if (data.body) {
            html += `<div class="preview-paragraph">${escapeHtml(data.body)}</div>`;
        }
        
        if (data.closing) {
            html += `<div class="preview-paragraph">${escapeHtml(data.closing)}</div>`;
        }
        
        // Sign-off
        if (data.signoff || data.fullname) {
            html += '<div class="preview-signoff">';
            if (data.signoff) html += `<div class="preview-signoff-text">${escapeHtml(data.signoff)},</div>`;
            if (data.fullname) html += `<div class="preview-signature">${escapeHtml(data.fullname)}</div>`;
            html += '</div>';
        }
        
        return html;
    }
    
    /**
     * Repeater Functions
     */
    window.rclbAddExperience = function() {
        const html = `
            <div class="rclb-repeater-item" data-index="${experienceCount}">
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
        `;
        $('#resume-experience-list').append(html);
        experienceCount++;
    };
    
    window.rclbAddEducation = function() {
        const html = `
            <div class="rclb-repeater-item" data-index="${educationCount}">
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
        `;
        $('#resume-education-list').append(html);
        educationCount++;
    };
    
    window.rclbRemoveItem = function(button) {
        $(button).closest('.rclb-repeater-item').remove();
        updateResumePreview();
    };
    
    /**
     * PDF Download Function
     */
    function downloadPDF(type) {
        const button = type === 'resume' ? $('#resume-download-pdf') : $('#cover-download-pdf');
        const previewContent = type === 'resume' ? $('#resume-preview-content') : $('#cover-preview-content');
        
        // Show loading state
        button.prop('disabled', true).text('Generating PDF...');
        
        // Get the HTML content
        const html = previewContent.html();
        
        // Get current color
        const primaryColor = previewContent.css('--primary-color') || '#2c3e50';
        
        // Get current font family
        const fontFamily = previewContent.css('font-family') || 'Arial, sans-serif';
        
        // Wrap content with styles for PDF
        const styledHtml = `
            <div class="${type === 'resume' ? 'resume' : 'cover-letter'}-preview" 
                 data-template="${previewContent.attr('data-template')}" 
                 data-fontsize="${previewContent.attr('data-fontsize')}"
                 style="--primary-color: ${primaryColor}; font-family: ${fontFamily};">
                ${html}
            </div>
        `;
        
        // Send AJAX request
        $.ajax({
            url: rclbAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'rclb_generate_pdf',
                nonce: rclbAjax.nonce,
                html: styledHtml,
                type: type
            },
            success: function(response) {
                if (response.success) {
                    // Open PDF in new tab
                    window.open(response.data.url, '_blank');
                    
                    // Show success message
                    showNotice('PDF generated successfully! Click "Print to PDF" in the new tab.', 'success');
                } else {
                    showNotice('Error: ' + response.data, 'error');
                }
            },
            error: function() {
                showNotice('Failed to generate PDF. Please try again.', 'error');
            },
            complete: function() {
                button.prop('disabled', false).text('Download PDF');
            }
        });
    }
    
    /**
     * Helper Functions
     */
    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, m => map[m]).replace(/\n/g, '<br>');
    }
    
    function showNotice(message, type) {
        const noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
        const notice = $(`
            <div class="notice ${noticeClass} is-dismissible" style="margin: 20px 0;">
                <p>${message}</p>
                <button type="button" class="notice-dismiss">
                    <span class="screen-reader-text">Dismiss this notice.</span>
                </button>
            </div>
        `);
        
        $('.rclb-container h1').after(notice);
        
        notice.find('.notice-dismiss').on('click', function() {
            notice.fadeOut(function() {
                notice.remove();
            });
        });
        
        setTimeout(function() {
            notice.fadeOut(function() {
                notice.remove();
            });
        }, 5000);
    }
});
