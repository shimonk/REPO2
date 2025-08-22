<?php
/*
Template Name: Privacy Policy
*/
get_header(); ?>

<main class="main-content legal-page privacy-page">
    <div class="container">
        <div class="legal-content">
            <?php while (have_posts()) : the_post(); ?>
                <header class="legal-header privacy-header">
                    <div class="privacy-icon">🔒</div>
                    <h1 class="legal-title">
                        <?php the_title(); ?>
                    </h1>
                    <p class="privacy-subtitle">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Nous respectons votre vie privée et protégeons vos données personnelles';
                                    break;
                                case 'he':
                                    echo 'אנו מכבדים את הפרטיות שלכם ומגינים על הנתונים האישיים שלכם';
                                    break;
                                default:
                                    echo 'We respect your privacy and protect your personal data';
                            }
                        } else {
                            echo 'We respect your privacy and protect your personal data';
                        }
                        ?>
                    </p>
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
                
                <!-- Résumé rapide -->
                <div class="privacy-summary">
                    <h2>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '📝 Résumé de notre politique';
                                    break;
                                case 'he':
                                    echo '📝 סיכום המדיניות שלנו';
                                    break;
                                default:
                                    echo '📝 Policy Summary';
                            }
                        } else {
                            echo '📝 Policy Summary';
                        }
                        ?>
                    </h2>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-icon">🔍</div>
                            <h4>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Collecte de données';
                                            break;
                                        case 'he':
                                            echo 'איסוף מידע';
                                            break;
                                        default:
                                            echo 'Data Collection';
                                    }
                                } else {
                                    echo 'Data Collection';
                                }
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Uniquement les informations nécessaires à nos services immobiliers';
                                            break;
                                        case 'he':
                                            echo 'רק מידע הדרוש לשירותי הנדל"ן שלנו';
                                            break;
                                        default:
                                            echo 'Only information necessary for our real estate services';
                                    }
                                } else {
                                    echo 'Only information necessary for our real estate services';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="summary-item">
                            <div class="summary-icon">🔒</div>
                            <h4>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Protection';
                                            break;
                                        case 'he':
                                            echo 'הגנה';
                                            break;
                                        default:
                                            echo 'Protection';
                                    }
                                } else {
                                    echo 'Protection';
                                }
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Chiffrement et sécurisation de toutes vos données';
                                            break;
                                        case 'he':
                                            echo 'הצפנה ואבטחה של כל הנתונים שלכם';
                                            break;
                                        default:
                                            echo 'Encryption and security of all your data';
                                    }
                                } else {
                                    echo 'Encryption and security of all your data';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="summary-item">
                            <div class="summary-icon">🚫</div>
                            <h4>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Pas de vente';
                                            break;
                                        case 'he':
                                            echo 'אין מכירה';
                                            break;
                                        default:
                                            echo 'No Selling';
                                    }
                                } else {
                                    echo 'No Selling';
                                }
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Nous ne vendons jamais vos données à des tiers';
                                            break;
                                        case 'he':
                                            echo 'אנו אף פעם לא מוכרים את הנתונים שלכם לצדדים שלישיים';
                                            break;
                                        default:
                                            echo 'We never sell your data to third parties';
                                    }
                                } else {
                                    echo 'We never sell your data to third parties';
                                }
                                ?>
                            </p>
                        </div>
                        <div class="summary-item">
                            <div class="summary-icon">⚖️</div>
                            <h4>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Vos droits';
                                            break;
                                        case 'he':
                                            echo 'הזכויות שלכם';
                                            break;
                                        default:
                                            echo 'Your Rights';
                                    }
                                } else {
                                    echo 'Your Rights';
                                }
                                ?>
                            </h4>
                            <p>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Accès, modification et suppression à tout moment';
                                            break;
                                        case 'he':
                                            echo 'גישה, שינוי ומחיקה בכל עת';
                                            break;
                                        default:
                                            echo 'Access, modify and delete at any time';
                                    }
                                } else {
                                    echo 'Access, modify and delete at any time';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="legal-content-body">
                    <?php the_content(); ?>
                </div>
                
                <!-- Section CRM -->
                <div class="crm-privacy-section">
                    <h2>🏠 Notre système CRM</h2>
                    <div class="crm-info">
                        <div class="crm-feature">
                            <h4>📊 Données collectées</h4>
                            <ul>
                                <li>Nom et coordonnées de contact</li>
                                <li>Préférences immobilières</li>
                                <li>Historique des interactions</li>
                                <li>Score de qualification automatique</li>
                            </ul>
                        </div>
                        <div class="crm-feature">
                            <h4>🎯 Utilisation des données</h4>
                            <ul>
                                <li>Suivi personnalisé de votre projet</li>
                                <li>Recommandations adaptées</li>
                                <li>Communication ciblée</li>
                                <li>Amélioration de nos services</li>
                            </ul>
                        </div>
                        <div class="crm-feature">
                            <h4>🔐 Sécurité CRM</h4>
                            <ul>
                                <li>Chiffrement de toutes les données</li>
                                <li>Accès restreint aux employés autorisés</li>
                                <li>Sauvegardes sécurisées régulières</li>
                                <li>Audit de sécurité trimestriel</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="privacy-actions">
                    <h2>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '🎯 Actions rapides';
                                    break;
                                case 'he':
                                    echo '🎯 פעולות מהירות';
                                    break;
                                default:
                                    echo '🎯 Quick Actions';
                            }
                        } else {
                            echo '🎯 Quick Actions';
                        }
                        ?>
                    </h2>
                    <div class="actions-grid">
                        <a href="mailto:privacy@alianow.com?subject=Data Access Request" class="action-button">
                            <span class="action-icon">📋</span>
                            <div>
                                <h4>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Accéder à mes données';
                                                break;
                                            case 'he':
                                                echo 'גישה לנתונים שלי';
                                                break;
                                            default:
                                                echo 'Access my data';
                                        }
                                    } else {
                                        echo 'Access my data';
                                    }
                                    ?>
                                </h4>
                                <p>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Demander une copie';
                                                break;
                                            case 'he':
                                                echo 'בקש עותק';
                                                break;
                                            default:
                                                echo 'Request a copy';
                                        }
                                    } else {
                                        echo 'Request a copy';
                                    }
                                    ?>
                                </p>
                            </div>
                        </a>
                        <a href="mailto:privacy@alianow.com?subject=Data Deletion Request" class="action-button">
                            <span class="action-icon">🗑️</span>
                            <div>
                                <h4>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Supprimer mes données';
                                                break;
                                            case 'he':
                                                echo 'מחק את הנתונים שלי';
                                                break;
                                            default:
                                                echo 'Delete my data';
                                        }
                                    } else {
                                        echo 'Delete my data';
                                    }
                                    ?>
                                </h4>
                                <p>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Droit à l\'oubli';
                                                break;
                                            case 'he':
                                                echo 'זכות להישכח';
                                                break;
                                            default:
                                                echo 'Right to be forgotten';
                                        }
                                    } else {
                                        echo 'Right to be forgotten';
                                    }
                                    ?>
                                </p>
                            </div>
                        </a>
                        <a href="mailto:privacy@alianow.com?subject=Data Correction Request" class="action-button">
                            <span class="action-icon">✏️</span>
                            <div>
                                <h4>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Corriger mes données';
                                                break;
                                            case 'he':
                                                echo 'תקן את הנתונים שלי';
                                                break;
                                            default:
                                                echo 'Correct my data';
                                        }
                                    } else {
                                        echo 'Correct my data';
                                    }
                                    ?>
                                </h4>
                                <p>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Mettre à jour';
                                                break;
                                            case 'he':
                                                echo 'עדכן';
                                                break;
                                            default:
                                                echo 'Update info';
                                        }
                                    } else {
                                        echo 'Update info';
                                    }
                                    ?>
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
                
                <div class="legal-footer">
                    <div class="contact-legal">
                        <h3>📞 Contact Privacy Officer</h3>
                        <div class="contact-methods">
                            <div class="contact-method">
                                <span class="contact-icon">📧</span>
                                <a href="mailto:privacy@alianow.com">privacy@alianow.com</a>
                            </div>
                            <div class="contact-method">
                                <span class="contact-icon">📱</span>
                                <a href="tel:+972501234567">+972-50-123-4567</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="legal-links">
                        <h4>📋 Documents connexes</h4>
                        <ul>
                            <li><a href="<?php echo home_url('/terms-of-service/'); ?>">Conditions d'utilisation</a></li>
                            <li><a href="<?php echo home_url('/'); ?>">Retour à l'accueil</a></li>
                        </ul>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<style>
.privacy-page .legal-header {
    background: linear-gradient(135deg, #059669 0%, #10b981 100%);
}

.privacy-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.privacy-subtitle {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    opacity: 0.9;
}

.privacy-summary {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    padding: 2rem;
    margin: 0;
    border-bottom: 1px solid #e5e7eb;
}

.privacy-summary h2 {
    color: #059669;
    text-align: center;
    margin-bottom: 2rem;
    font-size: 1.8rem;
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));