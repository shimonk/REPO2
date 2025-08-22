</div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3><?php esc_html_e('Liens Rapides', 'multilingual-business'); ?></h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_id'        => 'footer-menu',
                        'container'      => 'nav',
                        'container_class' => 'footer-nav',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    ));
                    ?>
                </div>
                
                <div class="footer-section">
                    <h3><?php esc_html_e('Informations de Contact', 'multilingual-business'); ?></h3>
                    <div class="contact-item">
                        <strong><?php esc_html_e('Téléphone:', 'multilingual-business'); ?></strong>
                        <span><?php echo esc_html(multilingual_get_contact_info('phone')); ?></span>
                    </div>
                    <div class="contact-item">
                        <strong><?php esc_html_e('Email:', 'multilingual-business'); ?></strong>
                        <span><a href="mailto:<?php echo esc_attr(multilingual_get_contact_info('email')); ?>"><?php echo esc_html(multilingual_get_contact_info('email')); ?></a></span>
                    </div>
                    <div class="contact-item">
                        <strong><?php esc_html_e('Adresse:', 'multilingual-business'); ?></strong>
                        <span><?php echo esc_html(multilingual_get_contact_info('address')); ?></span>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3><?php esc_html_e('Langues', 'multilingual-business'); ?></h3>
                    <?php
                    // Afficher le sélecteur de langue Polylang
                    if (function_exists('get_polylang_language_switcher')) {
                        get_polylang_language_switcher();
                    }
                    ?>
                    
                    <div class="business-hours">
                        <h4><?php esc_html_e('Horaires d\'Ouverture', 'multilingual-business'); ?></h4>
                        <p><?php esc_html_e('Dimanche-Jeudi: 9h00 - 17h00', 'multilingual-business'); ?></p>
						 <p><?php esc_html_e('Vendredi: 9h00 - 12h00', 'multilingual-business'); ?></p>
                        <p><?php esc_html_e('Samedi: Fermé', 'multilingual-business'); ?></p>
                     </div>
                </div>
            </div><!-- .footer-content -->
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. 
                   <?php esc_html_e('Tous droits réservés.', 'multilingual-business'); ?>
                </p>
            </div><!-- .footer-bottom -->
        </div><!-- .container -->
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>