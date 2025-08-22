<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header id="masthead" class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()) :
                        the_custom_logo();
                    else :
                    ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <?php bloginfo('name'); ?>
                            </a>
                        </h1>
                        <?php
                        $description = get_bloginfo('description', 'display');
                        if ($description || is_customize_preview()) :
                        ?>
                            <p class="site-description"><?php echo $description; ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div><!-- .site-branding -->

                <nav id="site-navigation" class="main-navigation" role="navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => 'multilingual_fallback_menu',
                    ));
                    ?>
                </nav><!-- #site-navigation -->

                <div class="header-actions">
                    <?php
                    // Afficher le sélecteur de langue Polylang
                    if (function_exists('get_polylang_language_switcher')) {
                        get_polylang_language_switcher();
                    }
                    ?>
                    
                    <button class="mobile-menu-toggle" aria-label="Menu Mobile">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div><!-- .header-actions -->
            </div><!-- .header-content -->
        </div><!-- .container -->
    </header><!-- #masthead -->

    <div id="content" class="site-content">