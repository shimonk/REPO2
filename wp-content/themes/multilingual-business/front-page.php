<?php
/**
 * The front page template for the Alianow website
 * Modern, responsive design with enhanced contact form
 */

get_header(); ?>

<main class="main-content">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="container">
                <h1 class="hero-title">
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo 'Votre Partenaire Immobilier en Israël';
                                break;
                            case 'he':
                                echo 'השותף הנדל"ני שלכם בישראל';
                                break;
                            default:
                                echo 'Your Gateway to Israeli Real Estate';
                        }
                    } else {
                        echo 'Your Gateway to Israeli Real Estate';
                    }
                    ?>
                </h1>
                <p class="hero-subtitle">
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo 'Découvrez des propriétés premium et des opportunités d\'investissement en Israël avec notre expertise et service personnalisé.';
                                break;
                            case 'he':
                                echo 'גלו נכסי פרמיום והזדמנויות השקעה בישראל עם המומחיות והשירות המותאם שלנו.';
                                break;
                            default:
                                echo 'Discover premium properties and investment opportunities in Israel with our expert guidance and personalized service.';
                        }
                    } else {
                        echo 'Discover premium properties and investment opportunities in Israel with our expert guidance and personalized service.';
                    }
                    ?>
                </p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn btn-primary">
                        🏠 <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Commencer Votre Projet';
                                    break;
                                case 'he':
                                    echo 'התחילו את המסע שלכם';
                                    break;
                                default:
                                    echo 'Start Your Journey';
                            }
                        } else {
                            echo 'Start Your Journey';
                        }
                        ?>
                    </a>
                    <a href="#services" class="btn btn-secondary">
                        📋 <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Nos Services';
                                    break;
                                case 'he':
                                    echo 'השירותים שלנו';
                                    break;
                                default:
                                    echo 'Our Services';
                            }
                        } else {
                            echo 'Our Services';
                        }
                        ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Indicators -->
    <section class="trust-section" style="padding: 4rem 0; background: #f8fafc; border-bottom: 1px solid #e5e7eb;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
                <div class="fade-in" style="padding: 1.5rem;">
                    <span style="font-size: 2.5rem; font-weight: 800; color: #2563eb; display: block; line-height: 1;">500+</span>
                    <span style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr': echo 'Propriétés Vendues'; break;
                                case 'he': echo 'נכסים שנמכרו'; break;
                                default: echo 'Properties Sold';
                            }
                        } else {
                            echo 'Properties Sold';
                        }
                        ?>
                    </span>
                </div>
                <div class="fade-in delay-1" style="padding: 1.5rem;">
                    <span style="font-size: 2.5rem; font-weight: 800; color: #2563eb; display: block; line-height: 1;">1000+</span>
                    <span style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr': echo 'Clients Satisfaits'; break;
                                case 'he': echo 'לקוחות מרוצים'; break;
                                default: echo 'Happy Clients';
                            }
                        } else {
                            echo 'Happy Clients';
                        }
                        ?>
                    </span>
                </div>
                <div class="fade-in delay-2" style="padding: 1.5rem;">
                    <span style="font-size: 2.5rem; font-weight: 800; color: #2563eb; display: block; line-height: 1;">15+</span>
                    <span style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr': echo 'Années d\'Expérience'; break;
                                case 'he': echo 'שנות ניסיון'; break;
                                default: echo 'Years Experience';
                            }
                        } else {
                            echo 'Years Experience';
                        }
                        ?>
                    </span>
                </div>
                <div class="fade-in delay-3" style="padding: 1.5rem;">
                    <span style="font-size: 2.5rem; font-weight: 800; color: #2563eb; display: block; line-height: 1;">98%</span>
                    <span style="font-size: 0.875rem; color: #6b7280; margin-top: 0.5rem;">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr': echo 'Taux de Satisfaction'; break;
                                case 'he': echo 'שיעור שביעות רצון'; break;
                                default: echo 'Satisfaction Rate';
                            }
                        } else {
                            echo 'Satisfaction Rate';
                        }
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">
                <?php 
                if (function_exists('pll_current_language')) {
                    $current_lang = pll_current_language();
                    switch($current_lang) {
                        case 'fr':
                            echo 'Nos Services Immobiliers';
                            break;
                        case 'he':
                            echo 'השירותים הנדל"ניים שלנו';
                            break;
                        default:
                            echo 'Our Real Estate Services';
                    }
                } else {
                    echo 'Our Real Estate Services';
                }
                ?>
            </h2>
            <div class="services-grid">
                <div class="service-card fade-in">
                    <span class="service-icon">🏠</span>
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Achat & Vente';
                                    break;
                                case 'he':
                                    echo 'קנייה ומכירה';
                                    break;
                                default:
                                    echo 'Property Sales & Purchases';
                            }
                        } else {
                            echo 'Property Sales & Purchases';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Accompagnement expert dans chaque étape de l\'achat ou de la vente de votre propriété sur le marché dynamique d\'Israël.';
                                    break;
                                case 'he':
                                    echo 'ליווי מומחה בכל שלב של קנייה או מכירה של הנכס שלכם בשוק הדינמי של ישראל.';
                                    break;
                                default:
                                    echo 'Expert guidance through every step of buying or selling your property in Israel\'s dynamic market.';
                            }
                        } else {
                            echo 'Expert guidance through every step of buying or selling your property in Israel\'s dynamic market.';
                        }
                        ?>
                    </p>
                </div>
                
                <div class="service-card fade-in delay-1">
                    <span class="service-icon">🔑</span>
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Gestion Locative';
                                    break;
                                case 'he':
                                    echo 'ניהול השכרות';
                                    break;
                                default:
                                    echo 'Rental Management';
                            }
                        } else {
                            echo 'Rental Management';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Solutions locatives complètes de la recherche de locataires à la gestion immobilière et maintenance.';
                                    break;
                                case 'he':
                                    echo 'פתרונות השכרה מלאים מחיפוש שוכרים ועד ניהול נכסים ותחזוקה.';
                                    break;
                                default:
                                    echo 'Complete rental solutions from finding tenants to property management and maintenance.';
                            }
                        } else {
                            echo 'Complete rental solutions from finding tenants to property management and maintenance.';
                        }
                        ?>
                    </p>
                </div>
                
                <div class="service-card fade-in delay-2">
                    <span class="service-icon">💎</span>
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Conseil en Investissement';
                                    break;
                                case 'he':
                                    echo 'ייעוץ השקעות';
                                    break;
                                default:
                                    echo 'Investment Consulting';
                            }
                        } else {
                            echo 'Investment Consulting';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Conseils d\'investissement stratégique pour maximiser vos rendements sur le marché immobilier en croissance d\'Israël.';
                                    break;
                                case 'he':
                                    echo 'ייעוץ השקעות אסטרטגי למקסום התשואות שלכם בשוק הנדל"ן הצומח של ישראל.';
                                    break;
                                default:
                                    echo 'Strategic investment advice to maximize your returns in Israel\'s growing real estate market.';
                            }
                        } else {
                            echo 'Strategic investment advice to maximize your returns in Israel\'s growing real estate market.';
                        }
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info fade-in">
                    <h2>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Discutons de Vos Objectifs Immobiliers';
                                    break;
                                case 'he':
                                    echo 'בואו נדבר על המטרות הנדל"ניות שלכם';
                                    break;
                                default:
                                    echo 'Let\'s Discuss Your Real Estate Goals';
                            }
                        } else {
                            echo 'Let\'s Discuss Your Real Estate Goals';
                        }
                        ?>
                    </h2>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div>
                            <h3>Email</h3>
                            <p><a href="mailto:info@alianow.com">info@alianow.com</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📱</div>
                        <div>
                            <h3>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Téléphone'; break;
                                        case 'he': echo 'טלפון'; break;
                                        default: echo 'Phone';
                                    }
                                } else {
                                    echo 'Phone';
                                }
                                ?>
                            </h3>
                            <p><a href="tel:+972501234567">+972-50-123-4567</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h3>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Localisation'; break;
                                        case 'he': echo 'מיקום'; break;
                                        default: echo 'Location';
                                    }
                                } else {
                                    echo 'Location';
                                }
                                ?>
                            </h3>
                            <p>Tel Aviv, Israel</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">🕒</div>
                        <div>
                            <h3>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Horaires'; break;
                                        case 'he': echo 'שעות פעילות'; break;
                                        default: echo 'Office Hours';
                                    }
                                } else {
                                    echo 'Office Hours';
                                }
                                ?>
                            </h3>
                            <p>
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Dim-Jeu: 9h-18h'; break;
                                        case 'he': echo 'א\'-ה\': 9:00-18:00'; break;
                                        default: echo 'Sun-Thu: 9am-6pm';
                                    }
                                } else {
                                    echo 'Sun-Thu: 9am-6pm';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form fade-in delay-1">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <h3 style="font-size: 1.75rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem;">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr': echo 'Obtenez Votre Consultation Gratuite'; break;
                                    case 'he': echo 'קבלו ייעוץ חינם'; break;
                                    default: echo 'Get Your Free Consultation';
                                }
                            } else {
                                echo 'Get Your Free Consultation';
                            }
                            ?>
                        </h3>
                        <p style="color: #6b7280; font-size: 1rem;">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr': echo 'Parlez-nous de vos besoins immobiliers'; break;
                                    case 'he': echo 'ספרו לנו על הצרכים הנדל"ניים שלכם'; break;
                                    default: echo 'Tell us about your real estate needs';
                                }
                            } else {
                                echo 'Tell us about your real estate needs';
                            }
                            ?>
                        </p>
                    </div>
                    
                    <form id="contact-form" method="post" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
                        <?php wp_nonce_field('alianow_enhanced_contact_nonce', 'contact_nonce'); ?>
                        <input type="hidden" name="action" value="alianow_contact_form">
                        <input type="hidden" name="preferred_language" value="<?php echo function_exists('pll_current_language') ? pll_current_language() : 'en'; ?>">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'Prénom'; break;
                                            case 'he': echo 'שם פרטי'; break;
                                            default: echo 'First Name';
                                        }
                                    } else {
                                        echo 'First Name';
                                    }
                                    ?> *
                                </label>
                                <input type="text" class="form-input" name="first_name" required placeholder="<?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Votre prénom'; break;
                                        case 'he': echo 'השם הפרטי שלכם'; break;
                                        default: echo 'Your first name';
                                    }
                                } else {
                                    echo 'Your first name';
                                }
                                ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'Nom'; break;
                                            case 'he': echo 'שם משפחה'; break;
                                            default: echo 'Last Name';
                                        }
                                    } else {
                                        echo 'Last Name';
                                    }
                                    ?> *
                                </label>
                                <input type="text" class="form-input" name="last_name" required placeholder="<?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Votre nom'; break;
                                        case 'he': echo 'שם המשפחה שלכם'; break;
                                        default: echo 'Your last name';
                                    }
                                } else {
                                    echo 'Your last name';
                                }
                                ?>">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-input" name="email" required placeholder="<?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'votre@email.com'; break;
                                        case 'he': echo 'הדואל שלכם'; break;
                                        default: echo 'your@email.com';
                                    }
                                } else {
                                    echo 'your@email.com';
                                }
                                ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'Téléphone'; break;
                                            case 'he': echo 'טלפון'; break;
                                            default: echo 'Phone';
                                        }
                                    } else {
                                        echo 'Phone';
                                    }
                                    ?> *
                                </label>
                                <input type="tel" class="form-input" name="phone" required placeholder="+972-50-XXX-XXXX">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'Type de Transaction'; break;
                                            case 'he': echo 'סוג עסקה'; break;
                                            default: echo 'Transaction Type';
                                        }
                                    } else {
                                        echo 'Transaction Type';
                                    }
                                    ?> *
                                </label>
                                <select class="form-input" name="transaction_type" required>
                                    <option value="">
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Sélectionnez...'; break;
                                                case 'he': echo 'בחרו...'; break;
                                                default: echo 'Select...';
                                            }
                                        } else {
                                            echo 'Select...';
                                        }
                                        ?>
                                    </option>
                                    <option value="buy">🏠 
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Acheter'; break;
                                                case 'he': echo 'קנייה'; break;
                                                default: echo 'Buy Property';
                                            }
                                        } else {
                                            echo 'Buy Property';
                                        }
                                        ?>
                                    </option>
                                    <option value="sell">💰 
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Vendre'; break;
                                                case 'he': echo 'מכירה'; break;
                                                default: echo 'Sell Property';
                                            }
                                        } else {
                                            echo 'Sell Property';
                                        }
                                        ?>
                                    </option>
                                    <option value="rent">🔑 
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Louer'; break;
                                                case 'he': echo 'השכרה'; break;
                                                default: echo 'Rent Property';
                                            }
                                        } else {
                                            echo 'Rent Property';
                                        }
                                        ?>
                                    </option>
                                    <option value="invest">💎 
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Investir'; break;
                                                case 'he': echo 'השקעה'; break;
                                                default: echo 'Investment';
                                            }
                                        } else {
                                            echo 'Investment';
                                        }
                                        ?>
                                    </option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'Localisation Préférée'; break;
                                            case 'he': echo 'מיקום מועדף'; break;
                                            default: echo 'Preferred Location';
                                        }
                                    } else {
                                        echo 'Preferred Location';
                                    }
                                    ?>
                                </label>
                                <select class="form-input" name="location">
                                    <option value="">
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Sélectionnez...'; break;
                                                case 'he': echo 'בחרו...'; break;
                                                default: echo 'Select...';
                                            }
                                        } else {
                                            echo 'Select...';
                                        }
                                        ?>
                                    </option>
                                    <option value="tel-aviv">🏙️ Tel Aviv</option>
                                    <option value="jerusalem">🕊️ Jerusalem</option>
                                    <option value="haifa">⚓ Haifa</option>
                                    <option value="netanya">🏖️ Netanya</option>
                                    <option value="herzliya">💎 Herzliya</option>
                                    <option value="other">🌍 
                                        <?php 
                                        if (function_exists('pll_current_language')) {
                                            $current_lang = pll_current_language();
                                            switch($current_lang) {
                                                case 'fr': echo 'Autre'; break;
                                                case 'he': echo 'אחר'; break;
                                                default: echo 'Other';
                                            }
                                        } else {
                                            echo 'Other';
                                        }
                                        ?>
                                    </option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr': echo 'Détails Supplémentaires'; break;
                                        case 'he': echo 'פרטים נוספים'; break;
                                        default: echo 'Additional Details';
                                    }
                                } else {
                                    echo 'Additional Details';
                                }
                                ?>
                            </label>
                            <textarea class="form-input" name="message" rows="4" placeholder="<?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr': echo 'Parlez-nous de vos besoins spécifiques, budget, timeline...'; break;
                                    case 'he': echo 'ספרו לנו על הצרכים הספציפיים שלכם, תקציב, לוח זמנים...'; break;
                                    default: echo 'Tell us about your specific requirements, budget, timeline...';
                                }
                            } else {
                                echo 'Tell us about your specific requirements, budget, timeline...';
                            }
                            ?>"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; background: #f8fafc; border-radius: 8px; cursor: pointer; border: 2px solid transparent; transition: all 0.3s ease;" onmouseover="this.style.background='#e0f2fe'; this.style.borderColor='#2563eb'" onmouseout="this.style.background='#f8fafc'; this.style.borderColor='transparent'">
                                <input type="checkbox" id="consent" name="marketing_consent" required style="margin: 0;">
                                <label for="consent" style="margin: 0; cursor: pointer; font-size: 0.875rem; line-height: 1.4;">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr': echo 'J\'accepte d\'être contacté par Alianow concernant ma demande immobilière *'; break;
                                            case 'he': echo 'אני מסכים שאליאנו תיצור איתי קשר בנוגע לבקשה הנדל"נית שלי *'; break;
                                            default: echo 'I agree to be contacted by Alianow regarding my real estate inquiry *';
                                        }
                                    } else {
                                        echo 'I agree to be contacted by Alianow regarding my real estate inquiry *';
                                    }
                                    ?>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="submit-btn">
                            📤 
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr': echo 'Obtenir Ma Consultation Gratuite'; break;
                                    case 'he': echo 'קבלו את הייעוץ החינם שלי'; break;
                                    default: echo 'Get My Free Consultation';
                                }
                            } else {
                                echo 'Get My Free Consultation';
                            }
                            ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>