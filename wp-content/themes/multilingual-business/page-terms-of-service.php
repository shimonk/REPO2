<?php
/*
Template Name: Terms of Service
*/
get_header(); ?>

<main class="main-content legal-page">
    <div class="container">
        <div class="legal-content">
            <?php while (have_posts()) : the_post(); ?>
                <header class="legal-header">
                    <h1 class="legal-title">
                        <?php the_title(); ?>
                    </h1>
                    <div class="last-updated">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Dernière mise à jour : ' . get_the_modified_date('d/m/Y');
                                    break;
                                case 'he':
                                    echo 'עדכון אחרון: ' . get_the_modified_date('d/m/Y');
                                    break;
                                default:
                                    echo 'Last updated: ' . get_the_modified_date('m/d/Y');
                            }
                        } else {
                            echo 'Last updated: ' . get_the_modified_date('m/d/Y');
                        }
                        ?>
                    </div>
                </header>
                
                <div class="legal-content-body">
                    <?php the_content(); ?>
                </div>
                
                <div class="legal-footer">
                    <div class="contact-legal">
                        <h3>
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '📞 Questions ?';
                                        break;
                                    case 'he':
                                        echo '📞 שאלות?';
                                        break;
                                    default:
                                        echo '📞 Questions?';
                                }
                            } else {
                                echo '📞 Questions?';
                            }
                            ?>
                        </h3>
                        <p>
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo 'Pour toute question concernant ces conditions d\'utilisation :';
                                        break;
                                    case 'he':
                                        echo 'לכל שאלה בנוגע לתנאי השימוש הללו:';
                                        break;
                                    default:
                                        echo 'For any questions regarding these terms of service:';
                                }
                            } else {
                                echo 'For any questions regarding these terms of service:';
                            }
                            ?>
                        </p>
                        <div class="contact-methods">
                            <div class="contact-method">
                                <span class="contact-icon">📧</span>
                                <a href="mailto:legal@alianow.com">legal@alianow.com</a>
                            </div>
                            <div class="contact-method">
                                <span class="contact-icon">📱</span>
                                <a href="tel:+972501234567">+972-50-123-4567</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="legal-links">
                        <h4>
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '📋 Documents légaux';
                                        break;
                                    case 'he':
                                        echo '📋 מסמכים משפטיים';
                                        break;
                                    default:
                                        echo '📋 Legal Documents';
                                }
                            } else {
                                echo '📋 Legal Documents';
                            }
                            ?>
                        </h4>
                        <ul>
                            <li>
                                <a href="<?php echo home_url('/privacy-policy/'); ?>">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Politique de Confidentialité';
                                                break;
                                            case 'he':
                                                echo 'מדיניות פרטיות';
                                                break;
                                            default:
                                                echo 'Privacy Policy';
                                        }
                                    } else {
                                        echo 'Privacy Policy';
                                    }
                                    ?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo home_url('/'); ?>">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Retour à l\'accueil';
                                                break;
                                            case 'he':
                                                echo 'חזרה לעמוד הבית';
                                                break;
                                            default:
                                                echo 'Back to Home';
                                        }
                                    } else {
                                        echo 'Back to Home';
                                    }
                                    ?>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<style>
.legal-page {
    padding: 2rem 0;
    margin-top: 80px;
    min-height: 70vh;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.legal-content {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.legal-header {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    padding: 3rem 2rem 2rem;
    text-align: center;
}

.legal-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.last-updated {
    opacity: 0.9;
    font-style: italic;
    background: rgba(255,255,255,0.1);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    display: inline-block;
}

.legal-content-body {
    padding: 3rem 2rem;
    line-height: 1.8;
}

.legal-content-body h2 {
    color: #1e40af;
    font-size: 1.5rem;
    margin: 2rem 0 1rem;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 0.5rem;
}

.legal-content-body h3 {
    color: #374151;
    font-size: 1.3rem;
    margin: 1.5rem 0 1rem;
}

.legal-content-body p {
    margin-bottom: 1.5rem;
    text-align: justify;
    color: #4b5563;
}

.legal-content-body ul,
.legal-content-body ol {
    margin: 1rem 0 1.5rem 2rem;
}

.legal-content-body li {
    margin-bottom: 0.5rem;
    color: #4b5563;
}

.legal-footer {
    background: #f8fafc;
    padding: 2rem;
    border-top: 1px solid #e5e7eb;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.contact-legal h3,
.legal-links h4 {
    color: #1e40af;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.contact-methods {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.contact-method {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.contact-icon {
    font-size: 1.2rem;
}

.contact-method a {
    color: #1e40af;
    text-decoration: none;
    font-weight: 500;
}

.contact-method a:hover {
    text-decoration: underline;
}

.legal-links ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.legal-links li {
    margin-bottom: 0.5rem;
}

.legal-links a {
    color: #1e40af;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.legal-links a:hover {
    color: #3b82f6;
    text-decoration: underline;
}

/* RTL Support */
.rtl .legal-content-body {
    text-align: right;
}

.rtl .legal-content-body p {
    text-align: justify;
}

.rtl .legal-content-body ul,
.rtl .legal-content-body ol {
    margin: 1rem 2rem 1.5rem 0;
}

.rtl .contact-method {
    flex-direction: row-reverse;
}

/* Responsive */
@media (max-width: 768px) {
    .legal-content {
        margin: 1rem;
        border-radius: 10px;
    }
    
    .legal-header {
        padding: 2rem 1rem;
    }
    
    .legal-title {
        font-size: 2rem;
    }
    
    .legal-content-body {
        padding: 2rem 1rem;
    }
    
    .legal-footer {
        grid-template-columns: 1fr;
        padding: 1.5rem 1rem;
    }
    
    .contact-methods {
        gap: 1rem;
    }
}

/* Print Styles */
@media print {
    .legal-page {
        background: white;
        margin-top: 0;
    }
    
    .legal-content {
        box-shadow: none;
        max-width: 100%;
    }
    
    .legal-header {
        background: #f8fafc !important;
        color: #1e40af !important;
    }
    
    .legal-footer {
        display: none;
    }
}
</style>

<?php get_footer(); ?>