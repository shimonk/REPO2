/**
 * JavaScript principal pour le thème Multilingual Business
 * Main JavaScript file for Multilingual Business theme
 */

(function($) {
    'use strict';

    // Variables globales
    let isScrolled = false;
    let mobileMenuOpen = false;

    /**
     * Initialisation du thème
     */
    function initTheme() {
        initMobileMenu();
        initSmoothScrolling();
        initScrollEffects();
        initContactForm();
        initLanguageSwitcher();
        initAccessibility();
        initAnimations();
        
        // Événements de redimensionnement
        $(window).on('resize', debounce(handleResize, 250));
        
        console.log('Multilingual Business Theme initialized');
    }

    /**
     * Menu mobile
     */
    function initMobileMenu() {
        const $toggleButton = $('.mobile-menu-toggle');
        const $navigation = $('.main-navigation');
        
        $toggleButton.on('click', function(e) {
            e.preventDefault();
            toggleMobileMenu();
        });

        // Fermer le menu en cliquant sur un lien
        $('.main-navigation a').on('click', function() {
            if (mobileMenuOpen) {
                closeMobileMenu();
            }
        });

        // Fermer le menu avec Escape
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && mobileMenuOpen) {
                closeMobileMenu();
            }
        });
    }

    function toggleMobileMenu() {
        if (mobileMenuOpen) {
            closeMobileMenu();
        } else {
            openMobileMenu();
        }
    }

    function openMobileMenu() {
        $('.mobile-menu-toggle').addClass('active');
        $('.main-navigation').addClass('mobile-active');
        $('body').addClass('mobile-menu-open');
        mobileMenuOpen = true;
        
        // Gérer le focus
        $('.main-navigation a:first').focus();
    }

    function closeMobileMenu() {
        $('.mobile-menu-toggle').removeClass('active');
        $('.main-navigation').removeClass('mobile-active');
        $('body').removeClass('mobile-menu-open');
        mobileMenuOpen = false;
    }

    /**
     * Défilement fluide pour les ancres
     */
    function initSmoothScrolling() {
        $('a[href*="#"]').not('[href="#"]').not('[href="#0"]').on('click', function(event) {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && 
                location.hostname == this.hostname) {
                
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                
                if (target.length) {
                    event.preventDefault();
                    
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800, 'swing', function() {
                        // Gérer le focus pour l'accessibilité
                        var $target = $(target);
                        $target.focus();
                        if ($target.is(":focus")) {
                            return false;
                        } else {
                            $target.attr('tabindex', '-1');
                            $target.focus();
                        }
                    });
                }
            }
        });
    }

    /**
     * Effets de défilement
     */
    function initScrollEffects() {
        $(window).on('scroll', throttle(handleScroll, 16));
        
        // Animation d'entrée pour les éléments
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observer les éléments à animer
        document.querySelectorAll('.service-item, .hero-content, .contact-info').forEach(el => {
            observer.observe(el);
        });
    }

    function handleScroll() {
        const scrolled = $(window).scrollTop() > 50;
        
        if (scrolled !== isScrolled) {
            isScrolled = scrolled;
            $('.site-header').toggleClass('scrolled', isScrolled);
        }
    }

    /**
     * Formulaire de contact
     */
    function initContactForm() {
        $('.basic-contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $submitBtn = $form.find('input[type="submit"], button[type="submit"]');
            const originalText = $submitBtn.val() || $submitBtn.text();
            
            // Animation de chargement
            $submitBtn.prop('disabled', true);
            $submitBtn.val('Envoi en cours...');
            
            // Simuler l'envoi (remplacer par votre logique d'envoi)
            setTimeout(() => {
                showNotification('Message envoyé avec succès!', 'success');
                $form[0].reset();
                $submitBtn.prop('disabled', false);
                $submitBtn.val(originalText);
            }, 1500);
        });
    }

    /**
     * Sélecteur de langue
     */
    function initLanguageSwitcher() {
        $('.language-switcher a').on('click', function(e) {
            // Ajouter une classe de transition lors du changement de langue
            $('body').addClass('language-switching');
            
            // Sauvegarder la position de défilement
            localStorage.setItem('scrollPosition', $(window).scrollTop());
        });

        // Restaurer la position de défilement après changement de langue
        if (localStorage.getItem('scrollPosition')) {
            $(window).scrollTop(localStorage.getItem('scrollPosition'));
            localStorage.removeItem('scrollPosition');
            $('body').removeClass('language-switching');
        }
    }

    /**
     * Améliorations d'accessibilité
     */
    function initAccessibility() {
        // Navigation au clavier pour le menu mobile
        $('.mobile-menu-toggle').on('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleMobileMenu();
            }
        });

        // Piégeage du focus dans le menu mobile
        if (mobileMenuOpen) {
            const focusableElements = $('.main-navigation a, .language-switcher a');
            const firstElement = focusableElements.first();
            const lastElement = focusableElements.last();

            $(document).on('keydown', function(e) {
                if (e.key === 'Tab') {
                    if (e.shiftKey) {
                        if (document.activeElement === firstElement[0]) {
                            e.preventDefault();
                            lastElement.focus();
                        }
                    } else {
                        if (document.activeElement === lastElement[0]) {
                            e.preventDefault();
                            firstElement.focus();
                        }
                    }
                }
            });
        }

        // Annonces pour les lecteurs d'écran
        const announcements = $('<div>', {
            'aria-live': 'polite',
            'aria-atomic': 'true',
            'class': 'sr-only'
        }).appendTo('body');

        window.announceToScreenReader = function(message) {
            announcements.text(message);
            setTimeout(() => announcements.empty(), 1000);
        };
    }

    /**
     * Animations d'entrée
     */
    function initAnimations() {
        // Ajouter les styles d'animation si pas déjà présents
        if (!$('#theme-animations').length) {
            $('<style id="theme-animations">').text(`
                .service-item, .hero-content, .contact-info {
                    opacity: 0;
                    transform: translateY(30px);
                    transition: opacity 0.8s ease, transform 0.8s ease;
                }
                
                .service-item.animate-in, .hero-content.animate-in, .contact-info.animate-in {
                    opacity: 1;
                    transform: translateY(0);
                }
                
                .site-header.scrolled {
                    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
                    backdrop-filter: blur(20px);
                }
                
                .mobile-menu-toggle {
                    display: none;
                    flex-direction: column;
                    justify-content: center;
                    width: 30px;
                    height: 30px;
                    background: none;
                    border: none;
                    cursor: pointer;
                }
                
                .mobile-menu-toggle span {
                    display: block;
                    height: 3px;
                    width: 100%;
                    background-color: #333;
                    margin: 3px 0;
                    transition: 0.3s;
                }
                
                .mobile-menu-toggle.active span:nth-child(1) {
                    transform: rotate(-45deg) translate(-5px, 6px);
                }
                
                .mobile-menu-toggle.active span:nth-child(2) {
                    opacity: 0;
                }
                
                .mobile-menu-toggle.active span:nth-child(3) {
                    transform: rotate(45deg) translate(-5px, -6px);
                }
                
                .language-switching {
                    pointer-events: none;
                }
                
                .sr-only {
                    position: absolute !important;
                    width: 1px !important;
                    height: 1px !important;
                    padding: 0 !important;
                    margin: -1px !important;
                    overflow: hidden !important;
                    clip: rect(0,0,0,0) !important;
                    white-space: nowrap !important;
                    border: 0 !important;
                }
                
                @media (max-width: 768px) {
                    .mobile-menu-toggle {
                        display: flex;
                    }
                    
                    .main-navigation {
                        display: none;
                        position: absolute;
                        top: 100%;
                        left: 0;
                        right: 0;
                        background: white;
                        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                        padding: 2rem;
                    }
                    
                    .main-navigation.mobile-active {
                        display: block;
                    }
                    
                    .main-navigation ul {
                        flex-direction: column;
                        gap: 1rem;
                    }
                    
                    .body.mobile-menu-open {
                        overflow: hidden;
                    }
                }
            `).appendTo('head');
        }
    }

    /**
     * Redimensionnement de la fenêtre
     */
    function handleResize() {
        // Fermer le menu mobile si on revient à une taille d'écran plus grande
        if ($(window).width() > 768 && mobileMenuOpen) {
            closeMobileMenu();
        }
    }

    /**
     * Notifications
     */
    function showNotification(message, type = 'info') {
        const notification = $('<div>', {
            class: `notification notification-${type}`,
            text: message,
            css: {
                position: 'fixed',
                top: '20px',
                right: '20px',
                background: type === 'success' ? '#10b981' : '#3b82f6',
                color: 'white',
                padding: '1rem 2rem',
                borderRadius: '8px',
                boxShadow: '0 4px 20px rgba(0,0,0,0.15)',
                zIndex: 10000,
                transform: 'translateX(400px)',
                opacity: 0
            }
        }).appendTo('body');

        // Animation d'entrée
        notification.animate({
            transform: 'translateX(0)',
            opacity: 1
        }, 300);

        // Suppression automatique
        setTimeout(() => {
            notification.animate({
                transform: 'translateX(400px)',
                opacity: 0
            }, 300, function() {
                $(this).remove();
            });
        }, 4000);
    }

    /**
     * Fonctions utilitaires
     */
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this, args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    function throttle(func, limit) {
        let lastFunc;
        let lastRan;
        return function() {
            const context = this;
            const args = arguments;
            if (!lastRan) {
                func.apply(context, args);
                lastRan = Date.now();
            } else {
                clearTimeout(lastFunc);
                lastFunc = setTimeout(function() {
                    if ((Date.now() - lastRan) >= limit) {
                        func.apply(context, args);
                        lastRan = Date.now();
                    }
                }, limit - (Date.now() - lastRan));
            }
        };
    }

    /**
     * Initialisation au chargement du DOM
     */
    $(document).ready(function() {
        initTheme();
    });

    /**
     * Actions après chargement complet de la page
     */
    $(window).on('load', function() {
        // Animer les éléments déjà visibles
        $('.hero-content').addClass('animate-in');
        
        // Masquer le loader si présent
        $('.page-loader').fadeOut();
        
        console.log('Multilingual Business Theme fully loaded');
    });

})(jQuery);