/**
 * Public JavaScript for Resume & Cover Letter Builder
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        bindEvents();
    });
    
    /**
     * Bind events
     */
    function bindEvents() {
        // PDF download
        $(document).on('click', '.rclb-download-pdf-btn', function() {
            downloadPDF($(this));
        });
    }
    
    /**
     * Download PDF
     */
    function downloadPDF(button) {
        const type = button.data('type');
        const id = button.data('id');
        
        if (!type || !id) {
            showMessage('Invalid document parameters.', 'error');
            return;
        }
        
        // Show loading state
        const originalText = button.text();
        button.text('Generating PDF...').prop('disabled', true);
        
        $.ajax({
            url: rclb_public_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'rclb_download_pdf',
                nonce: rclb_public_ajax.nonce,
                type: type,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    // Create a temporary link to download the PDF
                    const link = document.createElement('a');
                    link.href = response.data.url;
                    link.download = '';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showMessage('PDF downloaded successfully!', 'success');
                } else {
                    showMessage(response.data.message, 'error');
                }
            },
            error: function() {
                showMessage('Error generating PDF. Please try again.', 'error');
            },
            complete: function() {
                // Reset button state
                button.text(originalText).prop('disabled', false);
            }
        });
    }
    
    /**
     * Show message
     */
    function showMessage(message, type) {
        // Remove existing messages
        $('.rclb-message').remove();
        
        const messageHtml = `<div class="rclb-message ${type}">${message}</div>`;
        $('.rclb-resume-display, .rclb-cover-letter-display').first().prepend(messageHtml);
        
        setTimeout(function() {
            $('.rclb-message').fadeOut(function() {
                $(this).remove();
            });
        }, 3000);
    }
    
})(jQuery);