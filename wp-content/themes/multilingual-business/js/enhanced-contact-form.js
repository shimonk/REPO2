function initializeFormEnhancements() {
        // SUPPRIMÉ: Auto-focus sur le premier champ (causait le problème)
        // const firstInput = form.querySelector('input[type="text"], input[type="email"]');
        // if (firstInput) {
        //     setTimeout(() => firstInput.focus(), 500);
        // }
        
        // Animation des sections au scroll
        observeFormSections();
        
        // Amélioration de l'accessibilité
        enhanceAccessibility();
        
        // Indicateurs visuels de completion
        addCompletionIndicators();
    }
    
    // ========================================
    // VALIDATION DYNAMIQUE
    // ========================================
    
    function initializeValidation() {
        // Validation email en temps réel
        const emailInput = form.querySelector('input[type="email"]');
        if (emailInput) {
            emailInput.addEventListener('blur', validateEmail);
            emailInput.addEventListener('input', debounce(validateEmailFormat, 500));
        }
        
        // Validation téléphone
        const phoneInput = form.querySelector('input[type="tel"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', formatPhoneNumber);
            phoneInput.addEventListener('blur', validatePhone);
        }
        
        // Validation budget
        const budgetMin = form.querySelector('input[name="budget_min"]');
        const budgetMax = form.querySelector('input[name="budget_max"]');
        if (budgetMin && budgetMax) {
            budgetMin.addEventListener('input', validateBudgetRange);
            budgetMax.addEventListener('input', validateBudgetRange);
        }
        
        // Validation formulaire complet avant soumission - CORRIGÉ
        form.addEventListener('submit', validateFormSubmission);
    }
    
    function validateEmail(event) {
        const input = event.target;
        const email = input.value.trim();
        const isValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        
        updateFieldValidation(input, isValid, isValid ? '✅ Email valide' : '❌ Format email invalide');
        
        // Suggestion d'auto-complétion pour domaines courants
        if (email.includes('@') && !isValid) {
            suggestEmailDomain(input, email);
        }
    }
    
    function validateEmailFormat(event) {
        const input = event.target;
        const email = input.value;
        
        // Détection de domaines populaires
        const popularDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
        const currentDomain = email.split('@')[1];
        
        if (currentDomain && popularDomains.some(domain => domain.startsWith(currentDomain))) {
            showEmailSuggestion(input, email, popularDomains);
        }
    }
    
    function validatePhone(event) {
        const input = event.target;
        const phone = input.value.replace(/\D/g, '');
        const isValid = phone.length >= 8;
        
        updateFieldValidation(input, isValid, isValid ? '✅ Téléphone valide' : '❌ Numéro trop court');
    }
    
    function validateBudgetRange() {
        const budgetMin = parseInt(form.querySelector('input[name="budget_min"]').value) || 0;
        const budgetMax = parseInt(form.querySelector('input[name="budget_max"]').value) || 0;
        
        if (budgetMin > 0 && budgetMax > 0 && budgetMin > budgetMax) {
            showBudgetError('Le budget minimum ne peut pas être supérieur au maximum');
        } else {
            hideBudgetError();
        }
    }
    
    // ========================================
    // CHAMPS DYNAMIQUES
    // ========================================
    
    function initializeDynamicFields() {
        // Mise à jour des sous-types de propriété
        const propertyTypeSelect = form.querySelector('select[name="property_type"]');
        if (propertyTypeSelect) {
            propertyTypeSelect.addEventListener('change', updatePropertySubtypes);
        }
        
        // Affichage conditionnel des sections d'investissement
        const transactionTypeSelect = form.querySelector('select[name="transaction_type"]');
        if (transactionTypeSelect) {
            transactionTypeSelect.addEventListener('change', toggleInvestmentSection);
        }
        
        // Mise à jour dynamique des devises selon la localisation
        const locationSelect = form.querySelector('select[name="preferred_location"]');
        if (locationSelect) {
            locationSelect.addEventListener('change', updateCurrencyOptions);
        }
    }
    
    function updatePropertySubtypes(event) {
        const selectedType = event.target.value;
        const subtypeSelect = form.querySelector('select[name="property_subtype"]');
        
        if (!subtypeSelect) return;
        
        // Vider les options existantes
        subtypeSelect.innerHTML = '<option value="">Sélectionnez d\'abord le type...</option>';
        
        if (selectedType && propertySubtypes[selectedType]) {
            subtypeSelect.innerHTML = '<option value="">Sélectionnez...</option>';
            
            propertySubtypes[selectedType].forEach(subtype => {
                const option = document.createElement('option');
                option.value = subtype.value;
                option.textContent = subtype.text;
                subtypeSelect.appendChild(option);
            });
            
            // Animation du champ
            subtypeSelect.style.opacity = '0.5';
            setTimeout(() => {
                subtypeSelect.style.opacity = '1';
                subtypeSelect.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    subtypeSelect.style.transform = 'scale(1)';
                }, 200);
            }, 100);
        }
    }
    
    function toggleInvestmentSection(event) {
        const isInvestment = event.target.value === 'invest';
        const investmentSection = document.getElementById('section-investment');
        const financingSection = document.querySelector('.financing-section');
        
        if (investmentSection) {
            investmentSection.style.display = isInvestment ? 'block' : 'none';
            
            // Animation d'apparition
            if (isInvestment) {
                investmentSection.style.opacity = '0';
                investmentSection.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    investmentSection.style.transition = 'all 0.3s ease';
                    investmentSection.style.opacity = '1';
                    investmentSection.style.transform = 'translateY(0)';
                }, 50);
            }
        }
        
        // Afficher la section financement pour achats
        if (financingSection) {
            const showFinancing = ['buy', 'invest'].includes(event.target.value);
            financingSection.style.display = showFinancing ? 'block' : 'none';
        }
    }
    
    function updateCurrencyOptions(event) {
        const location = event.target.value;
        const currencySelect = form.querySelector('select[name="budget_currency"]');
        
        if (!currencySelect) return;
        
        // Suggestions de devise selon la localisation
        const currencyByLocation = {
            'Israel': 'ILS',
            'Tel Aviv': 'ILS',
            'Jerusalem': 'ILS',
            'Haifa': 'ILS',
            'France': 'EUR',
            'USA': 'USD',
            'UK': 'GBP'
        };
        
        if (currencyByLocation[location]) {
            currencySelect.value = currencyByLocation[location];
            
            // Animation de mise en évidence
            currencySelect.style.borderColor = '#10b981';
            setTimeout(() => {
                currencySelect.style.borderColor = '';
            }, 1500);
        }
    }
    
    // ========================================
    // INDICATEUR DE PROGRESSION
    // ========================================
    
    function initializeProgressTracker() {
        const progressBar = createProgressBar();
        updateFormProgress();
        
        // Mise à jour de la progression lors des changements
        form.addEventListener('input', debounce(updateFormProgress, 200));
        form.addEventListener('change', updateFormProgress);
    }
    
    function createProgressBar() {
        const existingProgress = document.querySelector('.form-progress');
        if (existingProgress) return existingProgress;
        
        const progressContainer = document.createElement('div');
        progressContainer.className = 'form-progress';
        progressContainer.innerHTML = `
            <div class="progress-header">
                <span class="progress-text">Progression: <span class="progress-percentage">0%</span></span>
                <span class="progress-fields"><span class="filled-fields">0</span>/<span class="total-fields">0</span> champs</span>
            </div>
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
        `;
        
        // Insérer après le header du formulaire
        const formHeader = form.querySelector('.form-header, .section-header');
        if (formHeader) {
            formHeader.parentNode.insertBefore(progressContainer, formHeader.nextSibling);
        } else {
            form.insertBefore(progressContainer, form.firstChild);
        }
        
        // Styles CSS
        addProgressStyles();
        
        return progressContainer;
    }
    
    function updateFormProgress() {
        const requiredFields = form.querySelectorAll('[required]');
        const allImportantFields = form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], select, textarea');
        
        let filledRequired = 0;
        let filledTotal = 0;
        
        // Compter les champs requis remplis
        requiredFields.forEach(field => {
            if (isFieldFilled(field)) filledRequired++;
        });
        
        // Compter tous les champs importants remplis
        allImportantFields.forEach(field => {
            if (isFieldFilled(field)) filledTotal++;
        });
        
        const progressPercentage = Math.round((filledTotal / allImportantFields.length) * 100);
        
        // Mise à jour de l'interface
        const progressFill = document.querySelector('.progress-fill');
        const progressText = document.querySelector('.progress-percentage');
        const filledFieldsSpan = document.querySelector('.filled-fields');
        const totalFieldsSpan = document.querySelector('.total-fields');
        
        if (progressFill) progressFill.style.width = progressPercentage + '%';
        if (progressText) progressText.textContent = progressPercentage + '%';
        if (filledFieldsSpan) filledFieldsSpan.textContent = filledTotal;
        if (totalFieldsSpan) totalFieldsSpan.textContent = allImportantFields.length;
        
        // Couleur dynamique
        if (progressFill) {
            if (progressPercentage < 30) {
                progressFill.style.backgroundColor = '#ef4444';
            } else if (progressPercentage < 70) {
                progressFill.style.backgroundColor = '#f59e0b';
            } else {
                progressFill.style.backgroundColor = '#10b981';
            }
        }
        
        // Animation de celebration à 100%
        if (progressPercentage === 100) {
            celebrateCompletion();
        }
    }
    
    function isFieldFilled(field) {
        const value = field.value.trim();
        if (field.type === 'checkbox') return field.checked;
        return value !== '';
    }
    
    // ========================================
    // SAUVEGARDE LOCALE (AUTO-SAVE)
    // ========================================
    
    function initializeLocalStorage() {
        const formData = loadFormData();
        if (formData) {
            populateFormWithData(formData);
            showAutoFillNotification();
        }
        
        // Sauvegarde automatique toutes les 30 secondes
        setInterval(saveFormData, 30000);
        
        // Sauvegarde lors des changements importants
        form.addEventListener('change', debounce(saveFormData, 2000));
        
        // Nettoyer après soumission réussie
        form.addEventListener('submit', () => {
            setTimeout(() => clearFormData(), 1000);
        });
    }
    
    function saveFormData() {
        const formData = new FormData(form);
        const dataObject = {};
        
        for (let [key, value] of formData.entries()) {
            if (value && key !== 'contact_nonce') {
                dataObject[key] = value;
            }
        }
        
        localStorage.setItem('alianow_form_data', JSON.stringify(dataObject));
        console.log('Alianow: Données sauvegardées localement');
    }
    
    function loadFormData() {
        try {
            const savedData = localStorage.getItem('alianow_form_data');
            return savedData ? JSON.parse(savedData) : null;
        } catch (e) {
            console.error('Erreur de chargement des données sauvegardées:', e);
            return null;
        }
    }
    
    function populateFormWithData(data) {
        Object.keys(data).forEach(key => {
            const field = form.querySelector(`[name="${key}"]`);
            if (field) {
                if (field.type === 'checkbox') {
                    field.checked = data[key] === '1';
                } else {
                    field.value = data[key];
                }
            }
        });
    }
    
    function clearFormData() {
        localStorage.removeItem('alianow_form_data');
    }
    
    function showAutoFillNotification() {
        const notification = document.createElement('div');
        notification.className = 'autofill-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-icon">💾</span>
                <span class="notification-text">Vos données précédentes ont été restaurées</span>
                <button class="notification-close" onclick="this.parentElement.parentElement.remove()">×</button>
            </div>
        `;
        
        form.insertBefore(notification, form.firstChild);
        
        // Auto-suppression après 5 secondes
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }
    
    // ========================================
    // ANIMATIONS ET TRANSITIONS
    // ========================================
    
    function initializeAnimations() {
        // Animation des sections au focus
        addFocusAnimations();
        
        // Effet de typing pour les placeholders
        animatePlaceholders();
        
        // Micro-interactions sur les boutons
        enhanceButtons();
        
        // Animation du submit - CORRIGÉ
        enhanceSubmitButton();
    }
    
    function addFocusAnimations() {
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('field-focused');
                
                // Animation de la section parente
                const section = this.closest('.form-section');
                if (section) {
                    section.style.transform = 'scale(1.01)';
                    section.style.boxShadow = '0 8px 25px rgba(59, 130, 246, 0.15)';
                }
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('field-focused');
                
                const section = this.closest('.form-section');
                if (section) {
                    section.style.transform = 'scale(1)';
                    section.style.boxShadow = '';
                }
            });
        });
    }
    
    function animatePlaceholders() {
        const inputs = form.querySelectorAll('input[placeholder], textarea[placeholder]');
        
        inputs.forEach(input => {
            const originalPlaceholder = input.placeholder;
            let animationInterval;
            
            input.addEventListener('focus', function() {
                if (this.value === '') {
                    typewriterPlaceholder(this, originalPlaceholder);
                }
            });
            
            input.addEventListener('blur', function() {
                clearInterval(animationInterval);
                this.placeholder = originalPlaceholder;
            });
        });
    }
    
    function typewriterPlaceholder(input, text) {
        input.placeholder = '';
        let i = 0;
        
        const typeInterval = setInterval(() => {
            input.placeholder += text.charAt(i);
            i++;
            
            if (i > text.length) {
                clearInterval(typeInterval);
            }
        }, 50);
    }
    
    function enhanceButtons() {
        const buttons = form.querySelectorAll('button, input[type="submit"]');
        
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.15)';
            });
            
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '';
            });
        });
    }
    
    function enhanceSubmitButton() {
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        
        if (submitBtn) {
            // Sauvegarder le texte original
            if (!submitBtn.dataset.originalText) {
                submitBtn.dataset.originalText = submitBtn.innerHTML || submitBtn.value;
            }
            
            submitBtn.addEventListener('click', function(e) {
                // CORRECTION: Ne pas empêcher la soumission, juste changer l'UI
                if (form.checkValidity()) {
                    this.innerHTML = '⏳ Envoi en cours...';
                    this.disabled = true;
                    this.classList.add('loading');
                    
                    // Restaurer après 10 secondes max (sécurité)
                    setTimeout(() => {
                        resetSubmitButton(this);
                    }, 10000);
                }
            });
        }
    }
    
    function observeFormSections() {
        const sections = form.querySelectorAll('.form-section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                } else {
                    entry.target.style.opacity = '0.7';
                    entry.target.style.transform = 'translateY(10px)';
                }
            });
        }, { 
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px'
        });
        
        sections.forEach(section => {
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });
    }
    
    // ========================================
    // AMÉLIORATION DE L'ACCESSIBILITÉ
    // ========================================
    
    function enhanceAccessibility() {
        // ARIA labels dynamiques
        addAriaLabels();
        
        // Navigation au clavier
        enhanceKeyboardNavigation();
        
        // Annonces pour les lecteurs d'écran
        addScreenReaderAnnouncements();
        
        // Support du mode sombre
        detectDarkMode();
    }
    
    function addAriaLabels() {
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            field.setAttribute('aria-required', 'true');
        });
        
        const sections = form.querySelectorAll('.form-section');
        sections.forEach((section, index) => {
            section.setAttribute('role', 'group');
            section.setAttribute('aria-labelledby', `section-title-${index}`);
            
            const title = section.querySelector('h2, h3, h4');
            if (title) {
                title.id = `section-title-${index}`;
            }
        });
    }
    
    function enhanceKeyboardNavigation() {
        // Tab navigation améliorée
        const focusableElements = form.querySelectorAll(
            'input, select, textarea, button, [tabindex]:not([tabindex="-1"])'
        );
        
        focusableElements.forEach((element, index) => {
            element.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && this.type !== 'submit' && this.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    
                    // Passer au champ suivant
                    const nextIndex = (index + 1) % focusableElements.length;
                    focusableElements[nextIndex].focus();
                }
            });
        });
    }
    
    function addScreenReaderAnnouncements() {
        const announcer = document.createElement('div');
        announcer.setAttribute('aria-live', 'polite');
        announcer.setAttribute('aria-atomic', 'true');
        announcer.className = 'sr-only';
        announcer.style.cssText = 'position: absolute; left: -10000px; top: auto; width: 1px; height: 1px; overflow: hidden;';
        
        form.appendChild(announcer);
        
        // Annoncer les changements de progression
        const originalUpdateProgress = updateFormProgress;
        window.updateFormProgress = function() {
            originalUpdateProgress();
            
            const percentage = parseInt(document.querySelector('.progress-percentage')?.textContent || '0');
            if (percentage % 25 === 0 && percentage > 0) {
                announcer.textContent = `Formulaire complété à ${percentage}%`;
            }
        };
    }
    
    // ========================================
    // INDICATEURS DE COMPLÉTION
    // ========================================
    
    function addCompletionIndicators() {
        const sections = form.querySelectorAll('.form-section');
        
        sections.forEach(section => {
            const indicator = document.createElement('div');
            indicator.className = 'section-completion-indicator';
            indicator.innerHTML = '<span class="completion-icon">○</span>';
            
            const header = section.querySelector('.section-header, h2, h3, h4');
            if (header) {
                header.appendChild(indicator);
            }
            
            // Vérifier la complétion de la section
            const inputs = section.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', () => updateSectionCompletion(section));
                input.addEventListener('change', () => updateSectionCompletion(section));
            });
        });
    }
    
    function updateSectionCompletion(section) {
        const inputs = section.querySelectorAll('input, select, textarea');
        const requiredInputs = section.querySelectorAll('[required]');
        
        let filledRequired = 0;
        let filledTotal = 0;
        
        requiredInputs.forEach(input => {
            if (isFieldFilled(input)) filledRequired++;
        });
        
        inputs.forEach(input => {
            if (isFieldFilled(input)) filledTotal++;
        });
        
        const indicator = section.querySelector('.completion-icon');
        if (indicator) {
            if (filledRequired === requiredInputs.length && requiredInputs.length > 0) {
                indicator.textContent = '✓';
                indicator.style.color = '#10b981';
            } else if (filledTotal > 0) {
                indicator.textContent = '◐';
                indicator.style.color = '#f59e0b';
            } else {
                indicator.textContent = '○';
                indicator.style.color = '#6b7280';
            }
        }
    }
    
    // ========================================
    // VALIDATION DE SOUMISSION - CORRIGÉ
    // ========================================
    
    function validateFormSubmission(event) {
        console.log('Validation du formulaire...');
        
        const errors = [];
        const submitButton = form.querySelector('button[type="submit"], input[type="submit"]');
        
        // Validation des champs requis
        const requiredFields = form.querySelectorAll('[required]');
        requiredFields.forEach(field => {
            if (!isFieldFilled(field)) {
                errors.push(`Le champ "${getFieldLabel(field)}" est requis`);
                highlightFieldError(field);
            }
        });
        
        // Validation de l'email
        const emailField = form.querySelector('input[type="email"]');
        if (emailField && emailField.value) {
            const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailField.value);
            if (!isValidEmail) {
                errors.push('Format d\'email invalide');
                highlightFieldError(emailField);
            }
        }
        
        // Validation du téléphone
        const phoneField = form.querySelector('input[type="tel"]');
        if (phoneField && phoneField.value) {
            const cleanPhone = phoneField.value.replace(/\D/g, '');
            if (cleanPhone.length < 8) {
                errors.push('Numéro de téléphone trop court');
                highlightFieldError(phoneField);
            }
        }
        
        // Validation du budget
        const budgetMin = parseInt(form.querySelector('input[name="budget_min"]')?.value) || 0;
        const budgetMax = parseInt(form.querySelector('input[name="budget_max"]')?.value) || 0;
        if (budgetMin > 0 && budgetMax > 0 && budgetMin > budgetMax) {
            errors.push('Le budget minimum ne peut pas être supérieur au maximum');
        }
        
        // Si des erreurs, afficher et arrêter
        if (errors.length > 0) {
            event.preventDefault(); // Empêcher la soumission
            showFormErrors(errors);
            resetSubmitButton(submitButton);
            return false;
        }
        
        // Si tout est valide, permettre la soumission
        console.log('Formulaire valide, soumission en cours...');
        
        // Changer l'état du bouton
        if (submitButton) {
            submitButton.innerHTML = '✅ Envoi en cours...';
            submitButton.disabled = true;
            submitButton.classList.add('loading');
        }
        
        // IMPORTANT: Laisser le formulaire se soumettre naturellement
        return true;
    }
    
    // ========================================
    // FONCTIONS UTILITAIRES
    // ========================================
    
    function updateFieldValidation(field, isValid, message) {
        let feedback = field.parentElement.querySelector('.field-feedback');
        
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'field-feedback';
            field.parentElement.appendChild(feedback);
        }
        
        feedback.textContent = message;
        feedback.className = `field-feedback ${isValid ? 'valid' : 'invalid'}`;
        
        field.style.borderColor = isValid ? '#10b981' : '#ef4444';
        
        setTimeout(() => {
            field.style.borderColor = '';
        }, 3000);
    }
    
    function formatPhoneNumber(event) {
        const input = event.target;
        let value = input.value.replace(/\D/g, '');
        
        // Format international
        if (value.startsWith('972')) {
            value = '+972-' + value.slice(3, 5) + '-' + value.slice(5, 8) + '-' + value.slice(8, 12);
        } else if (value.startsWith('33')) {
            value = '+33-' + value.slice(2, 3) + '-' + value.slice(3, 5) + '-' + value.slice(5, 7) + '-' + value.slice(7, 9) + '-' + value.slice(9, 11);
        } else if (value.length >= 10) {
            value = value.slice(0, 3) + '-' + value.slice(3, 5) + '-' + value.slice(5, 8) + '-' + value.slice(8, 12);
        }
        
        input.value = value;
    }
    
    function suggestEmailDomain(input, email) {
        const suggestions = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com'];
        const currentDomain = email.split('@')[1] || '';
        
        const suggestion = suggestions.find(domain => 
            domain.startsWith(currentDomain.toLowerCase()) && domain !== currentDomain.toLowerCase()
        );
        
        if (suggestion) {
            showEmailSuggestion(input, email, [suggestion]);
        }
    }
    
    function showEmailSuggestion(input, email, suggestions) {
        const existingSuggestion = input.parentElement.querySelector('.email-suggestion');
        if (existingSuggestion) existingSuggestion.remove();
        
        const suggestionDiv = document.createElement('div');
        suggestionDiv.className = 'email-suggestion';
        suggestionDiv.innerHTML = `
            <span>Vouliez-vous dire: </span>
            ${suggestions.map(domain => {
                const suggestedEmail = email.split('@')[0] + '@' + domain;
                return `<button type="button" class="suggestion-btn" data-email="${suggestedEmail}">${suggestedEmail}</button>`;
            }).join(' ')}
        `;
        
        input.parentElement.appendChild(suggestionDiv);
        
        // Event listeners pour les suggestions
        suggestionDiv.querySelectorAll('.suggestion-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                input.value = btn.dataset.email;
                suggestionDiv.remove();
                validateEmail({target: input});
            });
        });
        
        // Auto-suppression après 10 secondes
        setTimeout(() => {
            if (suggestionDiv.parentElement) {
                suggestionDiv.remove();
            }
        }, 10000);
    }
    
    function showBudgetError(message) {
        const budgetSection = form.querySelector('#section-budget, .form-section');
        let errorDiv = budgetSection?.querySelector('.budget-error');
        
        if (!errorDiv && budgetSection) {
            errorDiv = document.createElement('div');
            errorDiv.className = 'budget-error';
            budgetSection.appendChild(errorDiv);
        }
        
        if (errorDiv) {
            errorDiv.textContent = '⚠️ ' + message;
            errorDiv.style.color = '#ef4444';
            errorDiv.style.fontWeight = '500';
            errorDiv.style.marginTop = '10px';
        }
    }
    
    function hideBudgetError() {
        const errorDiv = form.querySelector('.budget-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    function celebrateCompletion() {
        // Animation confetti
        if (typeof confetti !== 'undefined') {
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
        }
        
        // Message de félicitations
        const celebrationMsg = document.createElement('div');
        celebrationMsg.className = 'celebration-message';
        celebrationMsg.innerHTML = `
            <div class="celebration-content">
                🎉 <strong>Parfait !</strong> Votre formulaire est complet.
                <button class="celebrate-close" onclick="this.parentElement.parentElement.remove()">×</button>
            </div>
        `;
        
        form.insertBefore(celebrationMsg, form.querySelector('.form-section'));
        
        setTimeout(() => {
            if (celebrationMsg.parentElement) {
                celebrationMsg.remove();
            }
        }, 5000);
    }
    
    function highlightFieldError(field) {
        field.style.borderColor = '#ef4444';
        field.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
        
        // Animation shake
        field.style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => {
            field.style.animation = '';
        }, 500);
        
        // Reset après 3 secondes
        setTimeout(() => {
            field.style.borderColor = '';
            field.style.boxShadow = '';
        }, 3000);
    }
    
    function getFieldLabel(field) {
        const label = form.querySelector(`label[for="${field.id}"]`);
        return label ? label.textContent.replace('*', '').trim() : field.name;
    }
    
    function showFormErrors(errors) {
        // Supprimer les anciennes erreurs
        const existingErrors = form.querySelector('.form-errors');
        if (existingErrors) existingErrors.remove();
        
        // Créer la liste d'erreurs
        const errorDiv = document.createElement('div');
        errorDiv.className = 'form-errors';
        errorDiv.innerHTML = `
            <div class="error-header">
                <span class="error-icon">❌</span>
                <strong>Veuillez corriger les erreurs suivantes :</strong>
            </div>
            <ul class="error-list">
                ${errors.map(error => `<li>${error}</li>`).join('')}
            </ul>
        `;
        
        form.insertBefore(errorDiv, form.firstChild);
        
        // Scroll vers les erreurs
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        
        // Auto-suppression après 10 secondes
        setTimeout(() => {
            if (errorDiv.parentElement) {
                errorDiv.remove();
            }
        }, 10000);
    }
    
    function resetSubmitButton(button) {
        if (button) {
            button.innerHTML = button.dataset.originalText || '📤 Envoyer ma demande';
            button.disabled = false;
            button.classList.remove('loading');
        }
    }
    
    function detectDarkMode() {
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.body.classList.add('dark-mode');
        }
        
        // Écouter les changements
        window.matchMedia('(prefers-color-scheme: dark)').addListener(e => {
            document.body.classList.toggle('dark-mode', e.matches);
        });
    }
    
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
    
    // ========================================
    // STYLES CSS INJECTÉS
    // ========================================
    
    function addProgressStyles() {
        const styles = `
            <style id="alianow-form-styles">
                .form-progress {
                    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
                    padding: 20px;
                    margin: 20px 0;
                    border-radius: 12px;
                    border: 1px solid #e2e8f0;
                }
                
                .progress-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 10px;
                    font-size: 14px;
                    color: #475569;
                }
                
                .progress-percentage {
                    font-weight: bold;
                    color: #1e40af;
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
                }
                
                .field-feedback {
                    font-size: 12px;
                    margin-top: 5px;
                    padding: 5px 10px;
                    border-radius: 4px;
                    transition: all 0.3s ease;
                }
                
                .field-feedback.valid {
                    background: #d4f4dd;
                    color: #166534;
                    border-left: 3px solid #10b981;
                }
                
                .field-feedback.invalid {
                    background: #fef2f2;
                    color: #dc2626;
                    border-left: 3px solid #ef4444;
                }
                
                .email-suggestion {
                    margin-top: 8px;
                    padding: 10px;
                    background: #f0f9ff;
                    border: 1px solid #bae6fd;
                    border-radius: 6px;
                    font-size: 13px;
                }
                
                .suggestion-btn {
                    background: #3b82f6;
                    color: white;
                    border: none;
                    padding: 4px 8px;
                    border-radius: 4px;
                    cursor: pointer;
                    margin-left: 5px;
                    font-size: 12px;
                }
                
                .suggestion-btn:hover {
                    background: #2563eb;
                }
                
                .section-completion-indicator {
                    display: inline-block;
                    margin-left: 10px;
                }
                
                .completion-icon {
                    display: inline-block;
                    width: 20px;
                    height: 20px;
                    border-radius: 50%;
                    text-align: center;
                    line-height: 20px;
                    font-size: 12px;
                    font-weight: bold;
                    transition: all 0.3s ease;
                }
                
                .autofill-notification {
                    background: linear-gradient(135deg, #eff6ff, #dbeafe);
                    border: 1px solid #93c5fd;
                    border-radius: 8px;
                    margin: 15px 0;
                    animation: slideInDown 0.3s ease-out;
                }
                
                .notification-content {
                    display: flex;
                    align-items: center;
                    padding: 12px 16px;
                    gap: 10px;
                }
                
                .notification-icon {
                    font-size: 18px;
                }
                
                .notification-text {
                    flex: 1;
                    color: #1e40af;
                    font-weight: 500;
                }
                
                .notification-close {
                    background: none;
                    border: none;
                    color: #64748b;
                    cursor: pointer;
                    font-size: 18px;
                    width: 24px;
                    height: 24px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 50%;
                    transition: all 0.2s ease;
                }
                
                .notification-close:hover {
                    background: rgba(100, 116, 139, 0.1);
                    color: #374151;
                }
                
                .form-errors {
                    background: #fef2f2;
                    border: 1px solid #fecaca;
                    border-radius: 8px;
                    padding: 16px;
                    margin: 20px 0;
                    animation: slideInDown 0.3s ease-out;
                }
                
                .error-header {
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    margin-bottom: 10px;
                    color: #dc2626;
                }
                
                .error-list {
                    margin: 0;
                    padding-left: 20px;
                    color: #991b1b;
                }
                
                .error-list li {
                    margin: 5px 0;
                }
                
                .celebration-message {
                    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
                    border: 1px solid #a3e635;
                    border-radius: 8px;
                    margin: 15px 0;
                    animation: bounceIn 0.5s ease-out;
                }
                
                .celebration-content {
                    display: flex;
                    align-items: center;
                    padding: 16px;
                    gap: 10px;
                    color: #166534;
                    font-size: 16px;
                }
                
                .celebrate-close {
                    margin-left: auto;
                    background: none;
                    border: none;
                    color: #64748b;
                    cursor: pointer;
                    font-size: 18px;
                }
                
                .field-focused {
                    transform: scale(1.02);
                    transition: transform 0.2s ease;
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
                
                @keyframes slideInDown {
                    from {
                        opacity: 0;
                        transform: translateY(-20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
                
                @keyframes bounceIn {
                    0% {
                        opacity: 0;
                        transform: scale(0.3);
                    }
                    50% {
                        opacity: 1;
                        transform: scale(1.05);
                    }
                    70% {
                        transform: scale(0.9);
                    }
                    100% {
                        opacity: 1;
                        transform: scale(1);
                    }
                }
                
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
                
                @keyframes shimmer {
                    0% { left: -100%; }
                    100% { left: 100%; }
                }
                
                .sr-only {
                    position: absolute !important;
                    width: 1px !important;
                    height: 1px !important;
                    padding: 0 !important;
                    margin: -1px !important;
                    overflow: hidden !important;
                    clip: rect(0, 0, 0, 0) !important;
                    white-space: nowrap !important;
                    border: 0 !important;
                }
                
                /* Responsive */
                @media (max-width: 768px) {
                    .progress-header {
                        flex-direction: column;
                        gap: 5px;
                        text-align: center;
                    }
                    
                    .notification-content {
                        flex-direction: column;
                        text-align: center;
                        gap: 8px;
                    }
                    
                    .email-suggestion {
                        text-align: center;
                    }
                    
                    .suggestion-btn {
                        display: block;
                        width: 100%;
                        margin: 5px 0;
                    }
                }
            </style>
        `;
        
        if (!document.getElementById('alianow-form-styles')) {
            document.head.insertAdjacentHTML('beforeend', styles);
        }
    }
    
    // ========================================
    // INITIALISATION FINALE
    // ========================================
    
    // Lancer les optimisations de performance
    optimizePerformance();
    
    // Marquer le formulaire comme initialisé
    form.setAttribute('data-alianow-enhanced', 'true');
    
    console.log('✅ Alianow Enhanced Form: Initialisation complète');
    
    // Event personnalisé pour signaler que le formulaire est prêt
    const readyEvent = new CustomEvent('alianowFormReady', {
        detail: {
            form: form,
            version: '2.1',
            features: [
                'dynamic-validation',
                'auto-save',
                'progress-tracking',
                'accessibility-enhanced',
                'spam-detection',
                'performance-optimized',
                'fixed-submission'
            ]
        }
    });
    
    document.dispatchEvent(readyEvent);
    
    function optimizePerformance() {
        // Optimisation des event listeners avec delegation
        setupEventDelegation();
        
        // Debounce des fonctions coûteuses
        optimizeExpensiveFunctions();
    }
    
    function setupEventDelegation() {
        // Un seul listener pour tous les inputs
        form.addEventListener('input', function(e) {
            const target = e.target;
            
            if (target.matches('input[type="email"]')) {
                debounce(() => validateEmailFormat(e), 300)();
            } else if (target.matches('input[type="tel"]')) {
                formatPhoneNumber(e);
            } else if (target.matches('input[name*="budget"]')) {
                debounce(validateBudgetRange, 500)();
            }
        });
    }
    
    function optimizeExpensiveFunctions() {
        // Optimiser la mise à jour de progression
        const originalUpdateProgress = updateFormProgress;
        updateFormProgress = debounce(originalUpdateProgress, 200);
        
        // Optimiser la sauvegarde locale
        const originalSaveData = saveFormData;
        saveFormData = debounce(originalSaveData, 3000);
    }
});

// ========================================
// API PUBLIQUE POUR INTÉGRATIONS EXTERNES
// ========================================

window.AlianowForm = {
    version: '2.1',
    
    // Sauvegarder manuellement
    save: function() {
        if (typeof saveFormData === 'function') {
            saveFormData();
        }
    },
    
    // Obtenir les données du formulaire
    getData: function() {
        const form = document.getElementById('enhanced-contact-form') || 
                     document.getElementById('enhanced-contact-form-shortcode');
        if (!form) return null;
        
        const formData = new FormData(form);
        const data = {};
        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }
        return data;
    },
    
    // Valider le formulaire
    validate: function() {
        const form = document.getElementById('enhanced-contact-form') || 
                     document.getElementById('enhanced-contact-form-shortcode');
        return form ? form.checkValidity() : false;
    },
    
    // Obtenir le pourcentage de completion
    getProgress: function() {
        const progressElement = document.querySelector('.progress-percentage');
        return progressElement ? parseInt(progressElement.textContent) : 0;
    },
    
    // Écouter les événements du formulaire
    on: function(eventName, callback) {
        document.addEventListener('alianow' + eventName, callback);
    }
};/**
 * JavaScript Enhanced pour Formulaire de Contact Alianow
 * Version: 2.1 - CORRIGÉ
 * Fonctionnalités: Validation dynamique, UX améliorée, soumission progressive
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Variables globales
    const form = document.getElementById('enhanced-contact-form') || document.getElementById('enhanced-contact-form-shortcode');
    const propertySubtypes = {
        apartment: [
            {value: 'studio', text: '🏠 Studio'},
            {value: '1br', text: '🏠 1 chambre'},
            {value: '2br', text: '🏠 2 chambres'},
            {value: '3br', text: '🏠 3 chambres'},
            {value: '4br', text: '🏠 4 chambres'},
            {value: '5br+', text: '🏠 5+ chambres'},
            {value: 'penthouse', text: '🏙️ Penthouse'}
        ],
        house: [
            {value: 'townhouse', text: '🏘️ Maison de ville'},
            {value: 'villa', text: '🏖️ Villa'},
            {value: 'cottage', text: '🏡 Cottage'},
            {value: 'mansion', text: '🏰 Propriété de luxe'}
        ],
        commercial: [
            {value: 'office', text: '🏢 Bureau'},
            {value: 'retail', text: '🏪 Commerce'},
            {value: 'warehouse', text: '🏭 Entrepôt'},
            {value: 'restaurant', text: '🍽️ Restaurant'}
        ],
        land: [
            {value: 'residential', text: '🏗️ Terrain résidentiel'},
            {value: 'commercial', text: '🏢 Terrain commercial'},
            {value: 'agricultural', text: '🌾 Terrain agricole'}
        ]
    };
    
    if (!form) {
        console.log('Alianow Enhanced Form: Formulaire non trouvé');
        return;
    }
    
    console.log('Alianow Enhanced Form: Initialisation...');
    
    // ========================================
    // INITIALISATION DES FONCTIONNALITÉS
    // ========================================
    
    initializeFormEnhancements();
    initializeValidation();
    initializeDynamicFields();
    initializeProgressTracker();
    initializeLocalStorage();
    initializeAnimations();
    
    // ========================================
    // AMÉLIORATION DE L'EXPÉRIENCE UTILISATEUR
    // ========================================
    
    function initializeFormEnhancements() {
        // SUPPRIMÉ: Auto-focus sur le premier champ (causait le problème)
        // const firstInput = form.querySelector('input[type="text"], input[type="email"]');
        // if (firstInput) {
        //     setTimeout(() => firstInput.