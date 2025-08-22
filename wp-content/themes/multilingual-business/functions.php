<?php
/**
 * Fonctions du Thème Multilingual Business avec CRM intégré AMÉLIORÉ
 * Fichier: functions.php
 * Version: 2.1 - CRM Enhanced & Fixed
 */

// Empêcher l'accès direct
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Configuration du thème
 */
function multilingual_theme_setup() {
    // Support pour les traductions
    load_theme_textdomain('multilingual-business', get_template_directory() . '/languages');

    // Support des flux RSS
    add_theme_support('automatic-feed-links');

    // Laisser WordPress gérer le titre
    add_theme_support('title-tag');

    // Support des images à la une
    add_theme_support('post-thumbnails');

    // Support du logo personnalisé
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 240,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Support HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Enregistrer les menus de navigation
    register_nav_menus(array(
        'primary' => esc_html__('Menu Principal', 'multilingual-business'),
        'footer'  => esc_html__('Menu Pied de Page', 'multilingual-business'),
    ));
}
add_action('after_setup_theme', 'multilingual_theme_setup');

/**
 * Charger les styles et scripts
 */
function multilingual_scripts() {
    // Feuille de style principale
    wp_enqueue_style('multilingual-style', get_stylesheet_uri(), array(), '2.1.0');

    // Feuille de style RTL pour l'hébreu
    if (is_rtl()) {
        wp_enqueue_style('multilingual-rtl', get_template_directory_uri() . '/rtl.css', array('multilingual-style'), '2.1.0');
    }

    // JavaScript principal
    wp_enqueue_script('multilingual-script', get_template_directory_uri() . '/js/main.js', array('jquery'), '2.1.0', true);

    // JavaScript pour le formulaire AJAX
    if (is_front_page() || is_page('contact') || is_page('contact-us')) {
        wp_enqueue_script('alianow-ajax-form', get_template_directory_uri() . '/js/ajax-form.js', array('jquery'), '2.1.0', true);
        
        // Localiser script avec AJAX URL et traductions
        wp_localize_script('alianow-ajax-form', 'alianow_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('alianow_enhanced_contact_nonce'),
            'messages' => array(
                'sending' => __('⏳ Envoi en cours...', 'multilingual-business'),
                'success' => __('✅ Merci ! Nous vous contacterons dans les 24 heures.', 'multilingual-business'),
                'error' => __('❌ Erreur lors de l\'envoi. Veuillez réessayer.', 'multilingual-business'),
                'validation_required' => __('Veuillez remplir tous les champs obligatoires.', 'multilingual-business'),
                'validation_email' => __('Veuillez entrer une adresse email valide.', 'multilingual-business'),
                'validation_phone' => __('Veuillez entrer un numéro de téléphone valide.', 'multilingual-business'),
            ),
            'current_language' => function_exists('pll_current_language') ? pll_current_language() : 'en',
        ));
    }

    // Données pour JavaScript général
    wp_localize_script('multilingual-script', 'multilingualAjax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'current_language' => function_exists('pll_current_language') ? pll_current_language() : 'en',
    ));
}
add_action('wp_enqueue_scripts', 'multilingual_scripts');

/**
 * Fonction pour le sélecteur de langue Polylang
 */
function get_polylang_language_switcher() {
    if (function_exists('pll_the_languages')) {
        $languages = pll_the_languages(array(
            'dropdown' => 0,
            'show_names' => 1,
            'show_flags' => 1,
            'hide_if_empty' => 0,
            'echo' => 0,
        ));
        
        if ($languages) {
            echo '<div class="language-switcher">';
            echo $languages;
            echo '</div>';
        }
    }
}

/**
 * Types de contenu personnalisés
 */
function multilingual_custom_post_types() {
    // Type de contenu Services
    register_post_type('services', array(
        'labels' => array(
            'name' => esc_html__('Services', 'multilingual-business'),
            'singular_name' => esc_html__('Service', 'multilingual-business'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-admin-tools',
        'show_in_rest' => true,
    ));
}
add_action('init', 'multilingual_custom_post_types');

/**
 * Personnalisation WordPress
 */
function multilingual_customize_register($wp_customize) {
    // Section informations de contact
    $wp_customize->add_section('contact_info', array(
        'title' => esc_html__('Informations de Contact', 'multilingual-business'),
        'priority' => 30,
    ));

    // Numéro de téléphone
    $wp_customize->add_setting('contact_phone', array(
        'default' => '+972-50-123-4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_phone', array(
        'label' => esc_html__('Numéro de Téléphone', 'multilingual-business'),
        'section' => 'contact_info',
        'type' => 'text',
    ));

    // Adresse email
    $wp_customize->add_setting('contact_email', array(
        'default' => 'info@alianow.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    $wp_customize->add_control('contact_email', array(
        'label' => esc_html__('Adresse Email', 'multilingual-business'),
        'section' => 'contact_info',
        'type' => 'email',
    ));

    // Adresse
    $wp_customize->add_setting('contact_address', array(
        'default' => 'Tel Aviv, Israël',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('contact_address', array(
        'label' => esc_html__('Adresse', 'multilingual-business'),
        'section' => 'contact_info',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'multilingual_customize_register');

/**
 * Obtenir les informations de contact
 */
function multilingual_get_contact_info($field) {
    $defaults = array(
        'phone' => '+972-50-123-4567',
        'email' => 'info@alianow.com',
        'address' => 'Tel Aviv, Israël',
    );
    
    $value = get_theme_mod('contact_' . $field, $defaults[$field]);
    return $value;
}

/**
 * Classes body spécifiques à la langue
 */
function multilingual_body_classes($classes) {
    if (function_exists('pll_current_language')) {
        $current_lang = pll_current_language();
        $classes[] = 'lang-' . $current_lang;
        
        // Ajouter classe RTL pour l'hébreu
        if ($current_lang === 'he') {
            $classes[] = 'rtl';
        }
    }
    
    return $classes;
}
add_filter('body_class', 'multilingual_body_classes');

/**
 * Menu de secours
 */
function multilingual_fallback_menu() {
    echo '<ul class="menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Accueil', 'multilingual-business') . '</a></li>';
    
    $pages = get_pages(array('sort_column' => 'menu_order'));
    foreach ($pages as $page) {
        echo '<li><a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_html($page->post_title) . '</a></li>';
    }
    
    echo '</ul>';
}

/**
 * Améliorations de sécurité
 */
function multilingual_security_enhancements() {
    // Supprimer la version WordPress de l'en-tête
    remove_action('wp_head', 'wp_generator');
    
    // Désactiver XML-RPC
    add_filter('xmlrpc_enabled', '__return_false');
}
add_action('init', 'multilingual_security_enhancements');

// ===================================================================
// SYSTÈME CRM INTÉGRÉ AMÉLIORÉ POUR ALIANOW
// ===================================================================

/**
 * Créer les tables CRM améliorées lors de l'activation du thème
 */
function alianow_create_enhanced_crm_tables() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        
        -- Informations personnelles
        first_name varchar(100) NOT NULL,
        last_name varchar(100) NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20),
        phone_secondary varchar(20),
        
        -- Localisation
        current_country varchar(50),
        current_city varchar(100),
        preferred_location varchar(100),
        preferred_neighborhoods text,
        
        -- Projet immobilier
        transaction_type varchar(20), -- buy, sell, rent, invest
        property_type varchar(50), -- apartment, house, commercial, land
        property_subtype varchar(50), -- studio, 2br, 3br, villa, etc.
        budget_min int(11),
        budget_max int(11),
        budget_currency varchar(10) DEFAULT 'USD',
        rooms_min int(2),
        rooms_max int(2),
        size_min int(6), -- m2
        size_max int(6), -- m2
        
        -- Préférences spécifiques
        floor_preference varchar(20), -- ground, high, penthouse, any
        parking_required boolean DEFAULT 0,
        balcony_required boolean DEFAULT 0,
        elevator_required boolean DEFAULT 0,
        furnished varchar(20), -- furnished, unfurnished, partial, any
        pets_allowed boolean DEFAULT 0,
        immediate_availability boolean DEFAULT 0,
        
        -- Financement
        financing_needed boolean DEFAULT 0,
        mortgage_approved boolean DEFAULT 0,
        cash_buyer boolean DEFAULT 0,
        first_time_buyer boolean DEFAULT 0,
        
        -- Timeline
        timeline varchar(50), -- immediate, 1-3months, 3-6months, 6-12months, 1year+
        viewing_availability text, -- preferred days/times
        
        -- Investment specifique
        investment_purpose varchar(50), -- rental, resale, personal, business
        rental_yield_expected varchar(20),
        hold_period varchar(50), -- 1year, 2-5years, 5-10years, 10years+
        
        -- Communication
        preferred_contact varchar(20), -- email, phone, whatsapp, any
        preferred_language varchar(5) DEFAULT 'en',
        marketing_consent boolean DEFAULT 0,
        newsletter_consent boolean DEFAULT 0,
        
        -- Message et notes
        message text,
        special_requirements text,
        notes text, -- notes internes
        
        -- Système CRM
        status varchar(20) DEFAULT 'new',
        priority varchar(10) DEFAULT 'medium', -- low, medium, high, urgent
        source varchar(50) DEFAULT 'website',
        utm_source varchar(100),
        utm_medium varchar(100),
        utm_campaign varchar(100),
        lead_score int(3) DEFAULT 0,
        assigned_to int,
        
        -- Tracking
        date_created datetime DEFAULT CURRENT_TIMESTAMP,
        date_modified datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        last_contact_date datetime,
        next_followup_date datetime,
        ip_address varchar(45),
        user_agent text,
        referrer_url text,
        
        PRIMARY KEY (id),
        KEY email (email),
        KEY status (status),
        KEY transaction_type (transaction_type),
        KEY property_type (property_type),
        KEY budget_range (budget_min, budget_max),
        KEY location (preferred_location),
        KEY timeline (timeline),
        KEY lead_score (lead_score),
        KEY date_created (date_created),
        KEY assigned_to (assigned_to)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Table des interactions
    $interactions_table = $wpdb->prefix . 'alianow_interactions';
    
    $sql2 = "CREATE TABLE $interactions_table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        lead_id mediumint(9) NOT NULL,
        interaction_type varchar(50) NOT NULL,
        interaction_date datetime DEFAULT CURRENT_TIMESTAMP,
        notes text,
        user_id int,
        follow_up_required boolean DEFAULT 0,
        follow_up_date datetime,
        PRIMARY KEY (id),
        KEY lead_id (lead_id),
        KEY interaction_date (interaction_date),
        KEY follow_up_date (follow_up_date)
    ) $charset_collate;";
    
    dbDelta($sql2);
}

/**
 * Handler AJAX pour le formulaire de contact
 */
function alianow_ajax_contact_handler() {
    // Vérification de sécurité
    if (!wp_verify_nonce($_POST['contact_nonce'], 'alianow_enhanced_contact_nonce')) {
        wp_send_json_error('Erreur de sécurité');
        return;
    }
    
    // Collecter et nettoyer les données du formulaire
    $lead_data = array(
        // Informations personnelles
        'first_name' => sanitize_text_field($_POST['first_name'] ?? ''),
        'last_name' => sanitize_text_field($_POST['last_name'] ?? ''),
        'email' => sanitize_email($_POST['email'] ?? ''),
        'phone' => sanitize_text_field($_POST['phone'] ?? ''),
        
        // Détails du projet
        'transaction_type' => sanitize_text_field($_POST['transaction_type'] ?? ''),
        'preferred_location' => sanitize_text_field($_POST['location'] ?? ''),
        'message' => sanitize_textarea_field($_POST['message'] ?? ''),
        
        // Champs système
        'preferred_language' => sanitize_text_field($_POST['preferred_language'] ?? 'en'),
        'source' => 'website_form',
        'marketing_consent' => !empty($_POST['marketing_consent']) ? 1 : 0,
        
        // Valeurs par défaut pour compatibilité CRM
        'budget_currency' => 'USD',
        'timeline' => 'immediate',
        'property_type' => 'apartment',
        'status' => 'new',
        'priority' => 'medium',
    );
    
    // Validation des champs requis
    $required_fields = ['first_name', 'last_name', 'email', 'phone', 'transaction_type'];
    $errors = array();
    
    foreach ($required_fields as $field) {
        if (empty($lead_data[$field])) {
            $errors[] = "Le champ {$field} est requis";
        }
    }
    
    // Validation email
    if (!empty($lead_data['email']) && !is_email($lead_data['email'])) {
        $errors[] = 'Format email invalide';
    }
    
    // Validation téléphone
    if (!empty($lead_data['phone'])) {
        $clean_phone = preg_replace('/[^0-9+\-\s\(\)]/', '', $lead_data['phone']);
        if (strlen($clean_phone) < 8) {
            $errors[] = 'Numéro de téléphone trop court';
        }
    }
    
    // Retourner les erreurs s'il y en a
    if (!empty($errors)) {
        wp_send_json_error(implode(', ', $errors));
        return;
    }
    
    // Sauvegarder dans le système CRM
    $lead_id = alianow_save_lead($lead_data);
    
    if ($lead_id) {
        // Utiliser le système de notification existant
        alianow_send_notification_email($lead_id);
        
        // Retourner une réponse de succès
        wp_send_json_success(array(
            'message' => alianow_get_success_message($lead_data['preferred_language']),
            'lead_id' => $lead_id
        ));
    } else {
        wp_send_json_error('Erreur de base de données. Veuillez réessayer.');
    }
}

// Enregistrer les handlers AJAX
add_action('wp_ajax_alianow_contact_form', 'alianow_ajax_contact_handler');
add_action('wp_ajax_nopriv_alianow_contact_form', 'alianow_ajax_contact_handler');

/**
 * Sauvegarder un lead
 */
function alianow_save_lead($lead_data) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    
    // Calculer le score du lead
    $lead_score = alianow_calculate_lead_score($lead_data);
    $lead_data['lead_score'] = $lead_score;
    $lead_data['priority'] = alianow_determine_lead_priority($lead_score);
    
    // Ajouter les données de tracking
    $lead_data['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
    $lead_data['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $lead_data['referrer_url'] = $_SERVER['HTTP_REFERER'] ?? '';
    $lead_data['date_created'] = current_time('mysql');
    
    $result = $wpdb->insert($table_name, $lead_data);
    
    if ($result !== false) {
        $lead_id = $wpdb->insert_id;
        
        // Enregistrer l'interaction initiale
        alianow_log_interaction($lead_id, 'form_submission', 'Soumission formulaire de contact');
        
        return $lead_id;
    }
    
    return false;
}

/**
 * Calculer le score d'un lead
 */
function alianow_calculate_lead_score($lead_data) {
    $score = 0;
    
    // Informations de contact complètes (+20 points)
    if (!empty($lead_data['phone'])) $score += 15;
    if (!empty($lead_data['first_name']) && !empty($lead_data['last_name'])) $score += 10;
    
    // Type de transaction (+15 points)
    $transaction_scores = [
        'buy' => 15,
        'invest' => 12,
        'sell' => 10,
        'rent' => 5
    ];
    $score += $transaction_scores[$lead_data['transaction_type'] ?? ''] ?? 0;
    
    // Localisation spécifique (+10 points)
    if (!empty($lead_data['preferred_location'])) $score += 10;
    
    // Message détaillé (+10 points)
    if (!empty($lead_data['message']) && strlen($lead_data['message']) > 50) $score += 10;
    
    // Consentements (+5 points)
    if (!empty($lead_data['marketing_consent'])) $score += 5;
    
    return min($score, 100); // Maximum 100 points
}

/**
 * Déterminer la priorité du lead
 */
function alianow_determine_lead_priority($score) {
    if ($score >= 70) return 'urgent';
    if ($score >= 50) return 'high';
    if ($score >= 30) return 'medium';
    return 'low';
}

/**
 * Envoyer email de notification
 */
function alianow_send_notification_email($lead_id) {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    $lead = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $lead_id));
    
    if (!$lead) return false;
    
    $admin_email = get_option('admin_email');
    $site_name = get_bloginfo('name');
    
    $subject = "🏠 Nouveau lead - {$lead->first_name} {$lead->last_name} (Score: {$lead->lead_score}/100)";
    
    $message = "
    <h2>🏠 Nouveau lead qualifié</h2>
    
    <h3>👤 Informations personnelles</h3>
    <p><strong>Nom:</strong> {$lead->first_name} {$lead->last_name}</p>
    <p><strong>Email:</strong> <a href=\"mailto:{$lead->email}\">{$lead->email}</a></p>
    <p><strong>Téléphone:</strong> <a href=\"tel:{$lead->phone}\">{$lead->phone}</a></p>
    <p><strong>Langue:</strong> {$lead->preferred_language}</p>
    
    <h3>🏠 Projet immobilier</h3>
    <p><strong>Transaction:</strong> " . ucfirst($lead->transaction_type) . "</p>
    <p><strong>Localisation:</strong> {$lead->preferred_location}</p>
    <p><strong>Message:</strong> {$lead->message}</p>
    
    <h3>📊 Évaluation</h3>
    <p><strong>Score:</strong> {$lead->lead_score}/100</p>
    <p><strong>Priorité:</strong> " . ucfirst($lead->priority) . "</p>
    
    <p><a href=\"" . admin_url('admin.php?page=alianow-crm') . "\">Voir dans le CRM</a></p>
    ";
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
    );
    
    wp_mail($admin_email, $subject, $message, $headers);
    
    // Email de confirmation au client
    alianow_send_confirmation_email($lead);
}

/**
 * Email de confirmation au client
 */
function alianow_send_confirmation_email($lead) {
    $site_name = get_bloginfo('name');
    
    $subject = "🏠 Merci pour votre demande - {$site_name}";
    
    $message = "
    <h2>🏠 Merci pour votre demande !</h2>
    
    <p>Bonjour {$lead->first_name},</p>
    
    <p>Merci pour votre demande concernant votre projet immobilier en Israël. 
    Nous avons bien reçu vos informations et notre équipe d'experts vous contactera dans les 24 heures.</p>
    
    <h3>📋 Résumé de votre recherche</h3>
    <ul>
        <li><strong>Transaction:</strong> " . ucfirst($lead->transaction_type) . "</li>
        <li><strong>Localisation:</strong> {$lead->preferred_location}</li>
    </ul>
    
    <p>📞 Besoin d'aide immédiate ? Contactez-nous :</p>
    <p>Téléphone : <a href=\"tel:+972-50-123-4567\">+972-50-123-4567</a><br>
    Email : <a href=\"mailto:info@alianow.com\">info@alianow.com</a></p>
    
    <p>Cordialement,<br>L'équipe {$site_name}</p>
    ";
    
    $headers = array(
        'Content-Type: text/html; charset=UTF-8',
        'From: ' . $site_name . ' <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
    );
    
    wp_mail($lead->email, $subject, $message, $headers);
}

/**
 * Enregistrer une interaction
 */
function alianow_log_interaction($lead_id, $type, $notes = '') {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_interactions';
    
    $wpdb->insert(
        $table_name,
        array(
            'lead_id' => $lead_id,
            'interaction_type' => $type,
            'notes' => $notes,
            'user_id' => get_current_user_id(),
            'interaction_date' => current_time('mysql')
        ),
        array('%d', '%s', '%s', '%d', '%s')
    );
}

/**
 * Obtenir le message de succès selon la langue
 */
function alianow_get_success_message($language = 'en') {
    $messages = array(
        'en' => 'Thank you! Your consultation request has been received. We\'ll contact you within 24 hours.',
        'fr' => 'Merci ! Votre demande de consultation a été reçue. Nous vous contacterons dans les 24 heures.',
        'he' => 'תודה! קיבלנו את בקשתכם לייעוץ. ניצור איתכם קשר תוך 24 שעות.'
    );
    
    return $messages[$language] ?? $messages['en'];
}

/**
 * Page d'administration CRM
 */
function alianow_crm_admin_menu() {
    add_menu_page(
        'CRM Alianow',
        'CRM Leads',
        'manage_options',
        'alianow-crm',
        'alianow_crm_admin_page',
        'dashicons-groups',
        30
    );
    
    add_submenu_page(
        'alianow-crm',
        'Statistiques',
        'Statistiques',
        'manage_options',
        'alianow-crm-stats',
        'alianow_crm_stats_page'
    );
}
add_action('admin_menu', 'alianow_crm_admin_menu');

/**
 * Page d'administration des leads
 */
function alianow_crm_admin_page() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    
    // Gestion des actions
    if (isset($_GET['action']) && isset($_GET['id'])) {
        $action = sanitize_text_field($_GET['action']);
        $id = intval($_GET['id']);
        
        if ($action === 'delete' && wp_verify_nonce($_GET['_wpnonce'], 'delete_lead_' . $id)) {
            $wpdb->delete($table_name, array('id' => $id), array('%d'));
            echo '<div class="notice notice-success"><p>Lead supprimé avec succès.</p></div>';
        } elseif ($action === 'update_status' && isset($_GET['status'])) {
            $new_status = sanitize_text_field($_GET['status']);
            $wpdb->update(
                $table_name, 
                array('status' => $new_status, 'date_modified' => current_time('mysql')), 
                array('id' => $id), 
                array('%s', '%s'), 
                array('%d')
            );
            echo '<div class="notice notice-success"><p>Statut mis à jour.</p></div>';
        }
    }
    
    // Filtres
    $status_filter = sanitize_text_field($_GET['status'] ?? '');
    $priority_filter = sanitize_text_field($_GET['priority'] ?? '');
    
    $where_clauses = array();
    if ($status_filter) $where_clauses[] = $wpdb->prepare("status = %s", $status_filter);
    if ($priority_filter) $where_clauses[] = $wpdb->prepare("priority = %s", $priority_filter);
    
    $where_clause = !empty($where_clauses) ? ' WHERE ' . implode(' AND ', $where_clauses) : '';
    
    $leads = $wpdb->get_results("SELECT * FROM $table_name $where_clause ORDER BY date_created DESC LIMIT 50");
    
    ?>
    <div class="wrap">
        <h1>🏠 CRM Alianow - Gestion des Leads</h1>
        
        <div class="tablenav top">
            <div class="alignleft actions">
                <select name="status_filter" onchange="updateFilter('status', this.value)">
                    <option value="">Tous les statuts</option>
                    <option value="new" <?php selected($status_filter, 'new'); ?>>🆕 Nouveau</option>
                    <option value="contacted" <?php selected($status_filter, 'contacted'); ?>>📞 Contacté</option>
                    <option value="qualified" <?php selected($status_filter, 'qualified'); ?>>✅ Qualifié</option>
                    <option value="closed" <?php selected($status_filter, 'closed'); ?>>🏁 Fermé</option>
                </select>
                
                <select name="priority_filter" onchange="updateFilter('priority', this.value)">
                    <option value="">Toutes priorités</option>
                    <option value="urgent" <?php selected($priority_filter, 'urgent'); ?>>🚨 Urgent</option>
                    <option value="high" <?php selected($priority_filter, 'high'); ?>>🔥 Haute</option>
                    <option value="medium" <?php selected($priority_filter, 'medium'); ?>>⭐ Moyenne</option>
                    <option value="low" <?php selected($priority_filter, 'low'); ?>>📝 Basse</option>
                </select>
                
                <a href="?alianow_export=csv" class="button">📊 Exporter CSV</a>
            </div>
        </div>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Contact</th>
                    <th>Projet</th>
                    <th>Score</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leads as $lead): ?>
                <tr class="priority-<?php echo $lead->priority; ?>">
                    <td><strong>#<?php echo $lead->id; ?></strong></td>
                    <td>
                        <strong><?php echo esc_html($lead->first_name . ' ' . $lead->last_name); ?></strong><br>
                        <small style="color: #666;"><?php echo esc_html($lead->preferred_location); ?></small>
                    </td>
                    <td>
                        <a href="mailto:<?php echo esc_attr($lead->email); ?>"><?php echo esc_html($lead->email); ?></a><br>
                        <?php if ($lead->phone): ?>
                            <a href="tel:<?php echo esc_attr($lead->phone); ?>"><?php echo esc_html($lead->phone); ?></a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?php echo ucfirst($lead->transaction_type); ?></strong><br>
                        <small><?php echo ucfirst($lead->property_type); ?></small>
                    </td>
                    <td>
                        <span class="lead-score score-<?php echo $lead->lead_score >= 70 ? 'high' : ($lead->lead_score >= 40 ? 'medium' : 'low'); ?>">
                            <?php echo $lead->lead_score; ?>/100
                        </span>
                    </td>
                    <td>
                        <?php 
                        $priority_icons = [
                            'urgent' => '🚨',
                            'high' => '🔥',
                            'medium' => '⭐',
                            'low' => '📝'
                        ];
                        echo $priority_icons[$lead->priority] ?? '';
                        echo ' ' . ucfirst($lead->priority); 
                        ?>
                    </td>
                    <td>
                        <select onchange="window.location.href='?page=alianow-crm&action=update_status&id=<?php echo $lead->id; ?>&status=' + this.value">
                            <option value="new" <?php selected($lead->status, 'new'); ?>>🆕 Nouveau</option>
                            <option value="contacted" <?php selected($lead->status, 'contacted'); ?>>📞 Contacté</option>
                            <option value="qualified" <?php selected($lead->status, 'qualified'); ?>>✅ Qualifié</option>
                            <option value="closed" <?php selected($lead->status, 'closed'); ?>>🏁 Fermé</option>
                        </select>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($lead->date_created)); ?></td>
                    <td>
                        <a href="?page=alianow-crm&action=view&id=<?php echo $lead->id; ?>" class="button button-small">👁️</a>
                        <a href="?page=alianow-crm&action=delete&id=<?php echo $lead->id; ?>&_wpnonce=<?php echo wp_create_nonce('delete_lead_' . $lead->id); ?>" 
                           class="button button-small" 
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce lead ?')"
                           style="color: #d63638;">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($leads)): ?>
        <div style="text-align: center; padding: 2rem;">
            <p style="font-size: 1.2em; color: #666;">🔭 Aucun lead trouvé pour les critères sélectionnés.</p>
            <p>Les nouveaux contacts apparaîtront ici automatiquement.</p>
        </div>
        <?php endif; ?>
    </div>
    
    <style>
    .lead-score {
        padding: 3px 8px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 11px;
        display: inline-block;
    }
    .score-high { background: #d4edda; color: #155724; }
    .score-medium { background: #fff3cd; color: #856404; }
    .score-low { background: #f8d7da; color: #721c24; }
    .priority-urgent { border-left: 4px solid #dc3545; }
    .priority-high { border-left: 4px solid #fd7e14; }
    .priority-medium { border-left: 4px solid #ffc107; }
    .priority-low { border-left: 4px solid #6c757d; }
    </style>
    
    <script>
    function updateFilter(param, value) {
        const url = new URL(window.location);
        if (value) {
            url.searchParams.set(param, value);
        } else {
            url.searchParams.delete(param);
        }
        window.location = url;
    }
    </script>
    <?php
}

/**
 * Page de statistiques CRM
 */
function alianow_crm_stats_page() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    
    // Statistiques générales
    $total_leads = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    $leads_this_month = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE date_created >= %s", 
        date('Y-m-01')
    ));
    $avg_score = $wpdb->get_var("SELECT AVG(lead_score) FROM $table_name");
    $high_priority_leads = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE priority IN ('urgent', 'high')");
    
    ?>
    <div class="wrap">
        <h1>📊 CRM Alianow - Statistiques</h1>
        
        <div class="stats-grid">
            <div class="stat-box urgent">
                <div class="stat-icon">🎯</div>
                <h3>Total Leads</h3>
                <div class="stat-number"><?php echo number_format($total_leads); ?></div>
                <small>Base de données complète</small>
            </div>
            
            <div class="stat-box high">
                <div class="stat-icon">🚀</div>
                <h3>Ce mois</h3>
                <div class="stat-number"><?php echo number_format($leads_this_month); ?></div>
                <small>Nouveaux prospects</small>
            </div>
            
            <div class="stat-box medium">
                <div class="stat-icon">⭐</div>
                <h3>Score moyen</h3>
                <div class="stat-number"><?php echo round($avg_score, 1); ?><span>/100</span></div>
                <small>Qualité globale</small>
            </div>
            
            <div class="stat-box low">
                <div class="stat-icon">🔥</div>
                <h3>Haute priorité</h3>
                <div class="stat-number"><?php echo number_format($high_priority_leads); ?></div>
                <small>Urgent + High</small>
            </div>
        </div>
    </div>
    
    <style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }
    .stat-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        border-top: 4px solid;
    }
    .stat-box.urgent { border-top-color: #dc3545; }
    .stat-box.high { border-top-color: #fd7e14; }
    .stat-box.medium { border-top-color: #ffc107; }
    .stat-box.low { border-top-color: #28a745; }
    .stat-icon {
        font-size: 2.5em;
        margin-bottom: 15px;
    }
    .stat-box h3 {
        margin: 10px 0;
        color: #1e40af;
        font-size: 1.2em;
    }
    .stat-number {
        font-size: 2.5em;
        font-weight: bold;
        color: #1e40af;
        line-height: 1;
    }
    .stat-number span {
        font-size: 0.6em;
        color: #666;
    }
    </style>
    <?php
}

/**
 * Widget Dashboard pour le CRM
 */
function alianow_crm_dashboard_widget() {
    wp_add_dashboard_widget(
        'alianow_crm_widget',
        '🏠 CRM Alianow - Dashboard',
        'alianow_crm_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'alianow_crm_dashboard_widget');

function alianow_crm_dashboard_widget_content() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'alianow_leads';
    $recent_leads = $wpdb->get_results("SELECT * FROM $table_name ORDER BY date_created DESC LIMIT 5");
    $urgent_leads = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE priority = 'urgent' AND status = 'new'");
    $today_leads = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE DATE(date_created) = %s", 
        date('Y-m-d')
    ));
    
    ?>
    <div class="crm-dashboard-widget">
        <!-- Stats rapides -->
        <div class="quick-stats">
            <div class="quick-stat urgent">
                <div class="stat-value"><?php echo $urgent_leads; ?></div>
                <div class="stat-label">🚨 Urgent</div>
            </div>
            <div class="quick-stat today">
                <div class="stat-value"><?php echo $today_leads; ?></div>
                <div class="stat-label">📅 Aujourd'hui</div>
            </div>
            <div class="quick-stat total">
                <div class="stat-value"><?php echo count($recent_leads); ?></div>
                <div class="stat-label">📊 Récents</div>
            </div>
        </div>
        
        <?php if ($urgent_leads > 0): ?>
        <div class="urgent-alert">
            ⚠️ <strong><?php echo $urgent_leads; ?> lead(s) urgent(s)</strong> nécessitent une attention immédiate!
        </div>
        <?php endif; ?>
        
        <!-- Leads récents -->
        <?php if (!empty($recent_leads)): ?>
        <div class="recent-leads-table">
            <table>
                <thead>
                    <tr>
                        <th>Contact</th>
                        <th>Projet</th>
                        <th>Score</th>
                        <th>Priorité</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_leads as $lead): ?>
                    <tr class="priority-<?php echo $lead->priority; ?>">
                        <td>
                            <strong><?php echo esc_html($lead->first_name . ' ' . $lead->last_name); ?></strong><br>
                            <small><?php echo esc_html($lead->email); ?></small>
                        </td>
                        <td>
                            <?php echo ucfirst($lead->transaction_type); ?><br>
                            <small><?php echo esc_html($lead->preferred_location); ?></small>
                        </td>
                        <td>
                            <span class="mini-score score-<?php echo $lead->lead_score >= 70 ? 'high' : ($lead->lead_score >= 40 ? 'medium' : 'low'); ?>">
                                <?php echo $lead->lead_score; ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            $icons = ['urgent' => '🚨', 'high' => '🔥', 'medium' => '⭐', 'low' => '📝'];
                            echo $icons[$lead->priority] ?? '';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="dashboard-actions">
            <a href="<?php echo admin_url('admin.php?page=alianow-crm'); ?>" class="button button-primary">
                👁️ Voir tous les leads
            </a>
            <a href="<?php echo admin_url('admin.php?page=alianow-crm&priority=urgent'); ?>" class="button button-secondary">
                🚨 Urgents uniquement
            </a>
        </div>
        <?php else: ?>
        <div class="no-leads">
            <p>🔭 Aucun lead récent</p>
            <a href="<?php echo admin_url('admin.php?page=alianow-crm'); ?>" class="button">Accéder au CRM</a>
        </div>
        <?php endif; ?>
    </div>
    
    <style>
    .crm-dashboard-widget {
        padding: 10px;
    }
    .quick-stats {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
    }
    .quick-stat {
        text-align: center;
        padding: 15px 10px;
        border-radius: 8px;
        background: #f8fafc;
    }
    .quick-stat.urgent { background: #fee; border-left: 3px solid #dc3545; }
    .quick-stat.today { background: #efe; border-left: 3px solid #28a745; }
    .quick-stat.total { background: #eef; border-left: 3px solid #007cba; }
    .stat-value {
        font-size: 1.8em;
        font-weight: bold;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.85em;
        color: #666;
        margin-top: 5px;
    }
    .urgent-alert {
        background: #f8d7da;
        color: #721c24;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        border: 1px solid #f5c6cb;
    }
    .recent-leads-table table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }
    .recent-leads-table th,
    .recent-leads-table td {
        padding: 8px 4px;
        text-align: left;
        border-bottom: 1px solid #eee;
        font-size: 12px;
    }
    .recent-leads-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #1e40af;
    }
    .mini-score {
        padding: 2px 6px;
        border-radius: 10px;
        font-weight: bold;
        font-size: 10px;
    }
    .dashboard-actions {
        text-align: center;
    }
    .dashboard-actions .button {
        margin: 2px;
        font-size: 12px;
        padding: 6px 12px;
        height: auto;
    }
    .no-leads {
        text-align: center;
        padding: 20px;
        color: #666;
    }
    </style>
    <?php
}

/**
 * Export CSV des leads
 */
function alianow_export_leads_csv() {
    if (!current_user_can('manage_options')) {
        wp_die('Accès non autorisé');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'alianow_leads';
    
    $leads = $wpdb->get_results("SELECT * FROM $table_name ORDER BY date_created DESC", ARRAY_A);
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="alianow_leads_' . date('Y-m-d_H-i') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // BOM pour Excel UTF-8
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    
    // En-têtes CSV
    fputcsv($output, array(
        'ID', 'Prénom', 'Nom', 'Email', 'Téléphone', 'Transaction', 
        'Localisation', 'Message', 'Score', 'Priorité', 'Statut', 'Date', 'Langue'
    ));
    
    // Données
    foreach ($leads as $lead) {
        fputcsv($output, array(
            $lead['id'],
            $lead['first_name'],
            $lead['last_name'], 
            $lead['email'],
            $lead['phone'],
            $lead['transaction_type'],
            $lead['preferred_location'],
            $lead['message'],
            $lead['lead_score'],
            $lead['priority'],
            $lead['status'],
            $lead['date_created'],
            $lead['preferred_language']
        ));
    }
    
    fclose($output);
    exit;
}

// Hook pour l'export
if (isset($_GET['alianow_export']) && $_GET['alianow_export'] === 'csv') {
    add_action('admin_init', 'alianow_export_leads_csv');
}

/**
 * Activation du thème - créer les tables
 */
add_action('after_switch_theme', 'alianow_create_enhanced_crm_tables');

/**
 * Fonction de temps de lecture pour les articles
 */
if (!function_exists('alianow_reading_time')) {
    function alianow_reading_time() {
        $content = get_post_field('post_content', get_the_ID());
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // 200 mots par minute
        return max(1, $reading_time);
    }
}

/**
 * Améliorations de performance
 */
function alianow_performance_optimizations() {
    // Supprimer les emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Désactiver l'auto-embed
    remove_filter('the_content', array($GLOBALS['wp_embed'], 'autoembed'), 8);
}
add_action('init', 'alianow_performance_optimizations');

/**
 * Nettoyage du header
 */
function alianow_cleanup_header() {
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
}
add_action('init', 'alianow_cleanup_header');

?>