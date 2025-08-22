/**
 * Alianow Enhanced AJAX Form Handler
 * File: js/ajax-form.js
 */

jQuery(document).ready(function($) {
    
    // Form submission handler
    $('#contact-form').on('submit', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $submitBtn = $form.find('.submit-btn');
        const originalText = $submitBtn.text();
        
        // Validate form before submission
        if (!validateForm($form)) {
            return false;
        }
        
        // Show loading state
        $submitBtn.text(alianow_ajax.messages.sending)
                  .prop('disabled', true)
                  .addClass('loading');
        
        // Prepare form data
        const formData = new FormData(this);
        formData.append('action', 'alianow_contact_form');
        formData.append('contact_nonce', alianow_ajax.nonce);
        
        // Submit via AJAX
        $.ajax({
            url: alianow_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showMessage(response.data.message || alianow_ajax.messages.success, 'success');
                    $form[0].reset();
                    clearFormStorage();
                    
                    // Track conversion
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'conversion', {
                            'send_to': 'AW-CONVERSION_ID/CONVERSION_LABEL'
                        });
                    }
                    
                    // Facebook Pixel
                    if (typeof fbq !== 'undefined') {
                        fbq('track', 'Lead');
                    }
                    
                } else {
                    showMessage(response.data || alianow_ajax.messages.error, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Form submission error:', error);
                showMessage(alianow_ajax.messages.error, 'error');
            },
            complete: function() {
                // Reset button
                $submitBtn.text(originalText)
                          .prop('disabled', false)
                          .removeClass('loading');
            }
        });
    });
    
    // Real-time validation
    $('#contact-form input, #contact-form select, #contact-form textarea').on('blur', function() {
        validateField($(this));
    });
    
    // Auto-save form data
    $('#contact-form input, #contact-form select, #contact-form textarea').on('change input', debounce(function() {
        saveFormData();
    }, 1000));
    
    // Load saved form data
    loadFormData();
    
    // Form validation function
    function validateForm($form) {
        let isValid = true;
        const $inputs = $form.find('input[required], select[required], textarea[required]');
        
        $inputs.each(function() {
            if (!validateField($(this))) {
                isValid = false;
            }
        });
        
        return isValid;
    }
    
    // Individual field validation
    function validateField($field) {
        const value = $field.val().trim();
        const fieldType = $field.attr('type');
        const fieldName = $field.attr('name');
        let isValid = true;
        let errorMessage = '';
        
        // Remove existing errors
        $field.removeClass('error');
        $field.siblings('.field-error').remove();
        
        // Required field check
        if ($field.prop('required') && !value) {
            isValid = false;
            errorMessage = 'This field is required.';
        }
        
        // Email validation
        else if (fieldType === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid email address.';
            }
        }
        
        // Phone validation
        else if (fieldType === 'tel' && value) {
            const phoneRegex = /^[\+]?[0-9\s\-\(\)]{8,}$/;
            if (!phoneRegex.test(value)) {
                isValid = false;
                errorMessage = 'Please enter a valid phone number.';
            }
        }
        
        // Budget validation
        else if (fieldName === 'budget_max' && value) {
            const minBudget = $('input[name="budget_min"]').val();
            if (minBudget && parseInt(value) < parseInt(minBudget)) {
                isValid = false;
                errorMessage = 'Maximum budget must be greater than minimum budget.';
            }
        }
        
        // Show/hide error
        if (!isValid) {
            $field.addClass('error');
            $field.after('<div class="field-error">' + errorMessage + '</div>');
        }
        
        return isValid;
    }
    
    // Show success/error messages
    function showMessage(message, type) {
        // Remove existing messages
        $('.form-message').remove();
        
        const messageHtml = `
            <div class="form-message alert alert-${type}">
                <span>${message}</span>
                <button type="button" class="close-message" onclick="$(this).parent().remove()">×</button>
            </div>
        `;
        
        $('#contact-form').prepend(messageHtml);
        
        // Auto-remove after 10 seconds
        setTimeout(function() {
            $('.form-message').fadeOut();
        }, 10000);
        
        // Scroll to message
        $('html, body').animate({
            scrollTop: $('.form-message').offset().top - 100
        }, 500);
    }
    
    // Auto-save form data to localStorage
    function saveFormData() {
        const formData = {};
        
        $('#contact-form input, #contact-form select, #contact-form textarea').each(function() {
            const $field = $(this);
            const name = $field.attr('name');
            
            if (name && name !== 'contact_nonce') {
                if ($field.attr('type') === 'checkbox') {
                    if (!formData[name]) formData[name] = [];
                    if ($field.is(':checked')) {
                        formData[name].push($field.val());
                    }
                } else {
                    formData[name] = $field.val();
                }
            }
        });
        
        localStorage.setItem('alianow_form_data', JSON.stringify(formData));
    }
    
    // Load saved form data from localStorage
    function loadFormData() {
        try {
            const savedData = localStorage.getItem('alianow_form_data');
            if (savedData) {
                const formData = JSON.parse(savedData);
                
                Object.keys(formData).forEach(function(name) {
                    const value = formData[name];
                    const $field = $(`[name="${name}"]`);
                    
                    if ($field.length > 0) {
                        if ($field.attr('type') === 'checkbox') {
                            if (Array.isArray(value)) {
                                value.forEach(function(val) {
                                    $(`input[name="${name}"][value="${val}"]`).prop('checked', true);
                                });
                            }
                        } else {
                            $field.val(value);
                        }
                    }
                });
                
                // Show restoration notification
                showRestorationNotification();
            }
        } catch (e) {
            console.error('Error loading saved form data:', e);
        }
    }
    
    // Clear saved form data
    function clearFormStorage() {
        localStorage.removeItem('alianow_form_data');
    }
    
    // Show notification that data was restored
    function showRestorationNotification() {
        const notification = `
            <div class="form-restoration-notice">
                <span class="restore-icon">💾</span>
                <span>Your previous form data has been restored</span>
                <button type="button" onclick="$(this).parent().remove()">×</button>
            </div>
        `;
        
        $('#contact-form').prepend(notification);
        
        setTimeout(function() {
            $('.form-restoration-notice').fadeOut();
        }, 5000);
    }
    
    // Debounce function for performance
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Progress tracking
    function updateFormProgress() {
        const $allFields = $('#contact-form input, #contact-form select, #contact-form textarea');
        const $filledFields = $allFields.filter(function() {
            return $(this).val().trim() !== '';
        });
        
        const progress = Math.round(($filledFields.length / $allFields.length) * 100);
        
        // Update progress bar if exists
        $('.progress-fill').css('width', progress + '%');
        $('.progress-percentage').text(progress + '%');
        
        // Change color based on progress
        if (progress < 30) {
            $('.progress-fill').css('background-color', '#ef4444');
        } else if (progress < 70) {
            $('.progress-fill').css('background-color', '#f59e0b');
        } else {
            $('.progress-fill').css('background-color', '#10b981');
        }
    }
    
    // Update progress on field changes
    $('#contact-form input, #contact-form select, #contact-form textarea').on('input change', debounce(updateFormProgress, 200));
    
    // Initial progress update
    updateFormProgress();
    
    // Smart form enhancements
    initSmartFormFeatures();
    
    function initSmartFormFeatures() {
        // Phone number formatting
        $('input[type="tel"]').on('input', function() {
            let value = $(this).val().replace(/\D/g, '');
            
            // Format Israeli numbers
            if (value.startsWith('972')) {
                value = '+972-' + value.slice(3, 5) + '-' + value.slice(5, 8) + '-' + value.slice(8);
            } else if (value.length >= 10) {
                value = value.slice(0, 3) + '-' + value.slice(3, 5) + '-' + value.slice(5, 8) + '-' + value.slice(8);
            }
            
            $(this).val(value);
        });
        
        // Email suggestions
        $('input[type="email"]').on('blur', function() {
            const email = $(this).val();
            const commonDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
            
            if (email.includes('@') && !email.includes('.')) {
                const emailParts = email.split('@');
                if (emailParts[1]) {
                    const suggestion = commonDomains.find(domain => 
                        domain.startsWith(emailParts[1].toLowerCase())
                    );
                    
                    if (suggestion) {
                        showEmailSuggestion($(this), emailParts[0] + '@' + suggestion);
                    }
                }
            }
        });
        
        // Budget range validation
        $('input[name="budget_min"], input[name="budget_max"]').on('change', function() {
            const minBudget = parseInt($('input[name="budget_min"]').val()) || 0;
            const maxBudget = parseInt($('input[name="budget_max"]').val()) || 0;
            
            if (minBudget > 0 && maxBudget > 0 && minBudget > maxBudget) {
                showFieldError($(this), 'Maximum budget must be greater than minimum budget');
            }
        });
        
        // Transaction type dependent fields
        $('select[name="transaction_type"]').on('change', function() {
            const transactionType = $(this).val();
            
            // Show/hide budget fields based on transaction type
            if (transactionType === 'sell') {
                $('.budget-fields').hide();
            } else {
                $('.budget-fields').show();
            }
            
            // Update form labels based on context
            updateFormLabels(transactionType);
        });
    }
    
    function showEmailSuggestion($field, suggestion) {
        // Remove existing suggestions
        $field.siblings('.email-suggestion').remove();
        
        const suggestionHtml = `
            <div class="email-suggestion">
                Did you mean: 
                <button type="button" class="suggestion-btn" data-email="${suggestion}">
                    ${suggestion}
                </button>
            </div>
        `;
        
        $field.after(suggestionHtml);
        
        // Handle suggestion click
        $('.suggestion-btn').on('click', function() {
            $field.val($(this).data('email'));
            $(this).parent().remove();
            validateField($field);
        });
        
        // Auto-remove after 10 seconds
        setTimeout(function() {
            $('.email-suggestion').fadeOut();
        }, 10000);
    }
    
    function showFieldError($field, message) {
        $field.siblings('.field-error').remove();
        $field.addClass('error');
        $field.after('<div class="field-error">' + message + '</div>');
    }
    
    function updateFormLabels(transactionType) {
        const labels = {
            'buy': {
                'budget': 'Your Budget Range',
                'location': 'Where would you like to buy?',
                'timeline': 'When do you want to buy?'
            },
            'sell': {
                'budget': 'Expected Price Range',
                'location': 'Property Location',
                'timeline': 'When do you want to sell?'
            },
            'rent': {
                'budget': 'Monthly Rent Budget',
                'location': 'Preferred Area',
                'timeline': 'When do you need to move?'
            },
            'invest': {
                'budget': 'Investment Budget',
                'location': 'Investment Location',
                'timeline': 'Investment Timeline'
            }
        };
        
        if (labels[transactionType]) {
            const typeLabels = labels[transactionType];
            
            $('label[for*="budget"]').text(typeLabels.budget);
            $('label[for*="location"]').text(typeLabels.location);
            $('label[for*="timeline"]').text(typeLabels.timeline);
        }
    }
    
    // Keyboard navigation improvements
    $('#contact-form input, #contact-form select, #contact-form textarea').on('keydown', function(e) {
        if (e.key === 'Enter' && this.tagName !== 'TEXTAREA') {
            e.preventDefault();
            
            const $fields = $('#contact-form input, #contact-form select, #contact-form textarea, #contact-form button');
            const currentIndex = $fields.index(this);
            const nextIndex = currentIndex + 1;
            
            if (nextIndex < $fields.length) {
                $fields.eq(nextIndex).focus();
            }
        }
    });
    
    // Form analytics tracking
    function trackFormInteraction(action, field) {
        // Google Analytics 4
        if (typeof gtag !== 'undefined') {
            gtag('event', 'form_interaction', {
                'form_name': 'contact_form',
                'action': action,
                'field': field
            });
        }
        
        // Facebook Pixel
        if (typeof fbq !== 'undefined') {
            fbq('trackCustom', 'FormInteraction', {
                action: action,
                field: field
            });
        }
    }
    
    // Track form start
    $('#contact-form input, #contact-form select, #contact-form textarea').one('focus', function() {
        trackFormInteraction('form_start', $(this).attr('name'));
    });
    
    // Track field completion
    $('#contact-form input, #contact-form select, #contact-form textarea').on('blur', function() {
        if ($(this).val().trim() !== '') {
            trackFormInteraction('field_complete', $(this).attr('name'));
        }
    });
    
    // Enhanced error handling with retry mechanism
    function submitFormWithRetry(formData, retryCount = 0) {
        const maxRetries = 3;
        
        return $.ajax({
            url: alianow_ajax.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            timeout: 30000 // 30 second timeout
        }).fail(function(xhr, status, error) {
            if (retryCount < maxRetries && (status === 'timeout' || xhr.status >= 500)) {
                console.log(`Retrying form submission (attempt ${retryCount + 1})`);
                setTimeout(function() {
                    submitFormWithRetry(formData, retryCount + 1);
                }, 1000 * Math.pow(2, retryCount)); // Exponential backoff
            } else {
                throw error;
            }
        });
    }
    
    // Offline support
    function handleOfflineSubmission(formData) {
        if (!navigator.onLine) {
            // Store form data for when connection is restored
            const offlineData = {
                data: Object.fromEntries(formData.entries()),
                timestamp: Date.now()
            };
            
            localStorage.setItem('alianow_offline_submission', JSON.stringify(offlineData));
            
            showMessage('You appear to be offline. Your form will be submitted when connection is restored.', 'warning');
            
            return true;
        }
        return false;
    }
    
    // Check for offline submissions when coming back online
    window.addEventListener('online', function() {
        const offlineData = localStorage.getItem('alianow_offline_submission');
        
        if (offlineData) {
            try {
                const data = JSON.parse(offlineData);
                
                // Check if submission is not too old (24 hours)
                if (Date.now() - data.timestamp < 24 * 60 * 60 * 1000) {
                    const formData = new FormData();
                    
                    Object.keys(data.data).forEach(key => {
                        formData.append(key, data.data[key]);
                    });
                    
                    formData.append('action', 'alianow_contact_form');
                    formData.append('contact_nonce', alianow_ajax.nonce);
                    
                    submitFormWithRetry(formData).then(function(response) {
                        if (response.success) {
                            showMessage('Your offline form submission has been sent successfully!', 'success');
                            localStorage.removeItem('alianow_offline_submission');
                        }
                    });
                }
            } catch (e) {
                console.error('Error processing offline submission:', e);
            }
        }
    });
    
    // Add CSS for new elements
    const additionalCSS = `
        <style>
        .field-error {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            animation: slideDown 0.3s ease;
        }
        
        .form-input.error {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1) !important;
        }
        
        .email-suggestion {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 6px;
            padding: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }
        
        .suggestion-btn {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 0.5rem;
        }
        
        .suggestion-btn:hover {
            background: #2563eb;
        }
        
        .form-restoration-notice {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: slideDown 0.3s ease;
        }
        
        .restore-icon {
            font-size: 1.25rem;
        }
        
        .form-restoration-notice button {
            background: none;
            border: none;
            color: #6b7280;
            cursor: pointer;
            margin-left: auto;
            font-size: 1.25rem;
        }
        
        .form-message {
            margin-bottom: 1.5rem;
            animation: slideDown 0.3s ease;
        }
        
        .close-message {
            background: none;
            border: none;
            color: inherit;
            cursor: pointer;
            float: right;
            font-weight: bold;
            font-size: 1.25rem;
            line-height: 1;
            opacity: 0.7;
        }
        
        .close-message:hover {
            opacity: 1;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .progress-container {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }
        
        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #3b82f6;
            border-radius: 4px;
            transition: width 0.3s ease, background-color 0.3s ease;
            width: 0%;
        }
        
        .loading {
            position: relative;
            overflow: hidden;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        @media (max-width: 768px) {
            .form-restoration-notice {
                flex-direction: column;
                text-align: center;
            }
            
            .progress-header {
                flex-direction: column;
                gap: 0.25rem;
                text-align: center;
            }
        }
        </style>
    `;
    
    $('head').append(additionalCSS);
    
    // Add progress bar to form if not exists
    if ($('.progress-container').length === 0) {
        const progressBar = `
            <div class="progress-container">
                <div class="progress-header">
                    <span>Form Progress: <span class="progress-percentage">0%</span></span>
                    <span class="progress-fields"><span class="filled-fields">0</span>/<span class="total-fields">${$('#contact-form input, #contact-form select, #contact-form textarea').length}</span> fields</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
            </div>
        `;
        
        $('#contact-form .form-header').after(progressBar);
    }
    
    console.log('Alianow Enhanced AJAX Form Handler initialized successfully');
});