<?php get_header(); ?>

<main class="main-content page-content">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                <!-- Page Header -->
                <header class="page-header">
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="page-featured-image">
                        <?php the_post_thumbnail('large', array('class' => 'page-hero-img')); ?>
                        <div class="page-header-overlay">
                            <div class="page-header-content">
                                <h1 class="page-title"><?php the_title(); ?></h1>
                                <?php if (get_the_excerpt()) : ?>
                                <p class="page-subtitle"><?php the_excerpt(); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php else : ?>
                    <div class="page-header-simple">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                        <?php if (get_the_excerpt()) : ?>
                        <p class="page-subtitle"><?php the_excerpt(); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </header>

                <!-- Page Content -->
                <div class="page-content-body">
                    <?php the_content(); ?>
                    
                    <?php
                    wp_link_pages(array(
                        'before' => '<div class="page-links">Pages: ',
                        'after'  => '</div>',
                        'link_before' => '<span class="page-number">',
                        'link_after'  => '</span>',
                    ));
                    ?>
                </div>

                <!-- Page Footer (if needed) -->
                <?php if (get_post_meta(get_the_ID(), 'show_contact_form', true)) : ?>
                <div class="page-contact-section">
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '📞 Contactez-nous';
                                    break;
                                case 'he':
                                    echo '📞 צרו קשר איתנו';
                                    break;
                                default:
                                    echo '📞 Contact Us';
                            }
                        } else {
                            echo '📞 Contact Us';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Une question sur cette page ? Contactez notre équipe !';
                                    break;
                                case 'he':
                                    echo 'שאלה על הדף הזה? צרו קשר עם הצוות שלנו!';
                                    break;
                                default:
                                    echo 'Question about this page? Contact our team!';
                            }
                        } else {
                            echo 'Question about this page? Contact our team!';
                        }
                        ?>
                    </p>
                    <?php echo do_shortcode('[alianow_contact title="Envoyer un message"]'); ?>
                </div>
                <?php endif; ?>

                <!-- Page Meta Info -->
                <div class="page-meta">
                    <div class="page-info">
                        <span class="page-updated">
                            📅 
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
                        </span>
                        
                        <?php if (is_user_logged_in() && current_user_can('edit_posts')) : ?>
                        <a href="<?php echo get_edit_post_link(); ?>" class="edit-page-link">
                            ✏️ 
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo 'Modifier cette page';
                                        break;
                                    case 'he':
                                        echo 'ערוך את הדף הזה';
                                        break;
                                    default:
                                        echo 'Edit this page';
                                }
                            } else {
                                echo 'Edit this page';
                            }
                            ?>
                        </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="page-share">
                        <span class="share-label">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '📤 Partager :';
                                        break;
                                    case 'he':
                                        echo '📤 שתף :';
                                        break;
                                    default:
                                        echo '📤 Share:';
                                }
                            } else {
                                echo '📤 Share:';
                            }
                            ?>
                        </span>
                        <div class="share-buttons-simple">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                               target="_blank" class="share-btn-simple facebook" rel="noopener" title="Facebook">
                                📘
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                               target="_blank" class="share-btn-simple twitter" rel="noopener" title="Twitter">
                                🐦
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                               target="_blank" class="share-btn-simple linkedin" rel="noopener" title="LinkedIn">
                                💼
                            </a>
                            <a href="mailto:?subject=<?php echo urlencode(get_the_title()); ?>&body=<?php echo urlencode(get_permalink()); ?>" 
                               class="share-btn-simple email" title="Email">
                                📧
                            </a>
                        </div>
                    </div>
                </div>
            </article>

            <!-- Child Pages (if any) -->
            <?php 
            $child_pages = get_pages(array(
                'parent' => get_the_ID(),
                'sort_column' => 'menu_order'
            ));
            
            if ($child_pages) : ?>
            <section class="child-pages">
                <h3>
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo '📂 Pages liées';
                                break;
                            case 'he':
                                echo '📂 דפים קשורים';
                                break;
                            default:
                                echo '📂 Related Pages';
                        }
                    } else {
                        echo '📂 Related Pages';
                    }
                    ?>
                </h3>
                <div class="child-pages-grid">
                    <?php foreach ($child_pages as $child_page) : ?>
                    <div class="child-page-item">
                        <?php if (has_post_thumbnail($child_page->ID)) : ?>
                        <div class="child-page-thumbnail">
                            <a href="<?php echo get_permalink($child_page->ID); ?>">
                                <?php echo get_the_post_thumbnail($child_page->ID, 'medium'); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        <div class="child-page-content">
                            <h4>
                                <a href="<?php echo get_permalink($child_page->ID); ?>">
                                    <?php echo get_the_title($child_page->ID); ?>
                                </a>
                            </h4>
                            <?php if ($child_page->post_excerpt) : ?>
                            <p class="child-page-excerpt">
                                <?php echo $child_page->post_excerpt; ?>
                            </p>
                            <?php else : ?>
                            <p class="child-page-excerpt">
                                <?php echo wp_trim_words($child_page->post_content, 20, '...'); ?>
                            </p>
                            <?php endif; ?>
                            <a href="<?php echo get_permalink($child_page->ID); ?>" class="child-page-link">
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'En savoir plus →';
                                            break;
                                        case 'he':
                                            echo 'קרא עוד ←';
                                            break;
                                        default:
                                            echo 'Learn more →';
                                    }
                                } else {
                                    echo 'Learn more →';
                                }
                                ?>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Call to Action (pour pages de service) -->
            <?php if (is_page(array('services', 'about', 'properties')) || has_category('services')) : ?>
            <div class="page-cta">
                <div class="cta-content">
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '🚀 Prêt à démarrer votre projet ?';
                                    break;
                                case 'he':
                                    echo '🚀 מוכנים להתחיל את הפרויקט שלכם?';
                                    break;
                                default:
                                    echo '🚀 Ready to start your project?';
                            }
                        } else {
                            echo '🚀 Ready to start your project?';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Notre équipe d\'experts est là pour vous accompagner dans tous vos projets immobiliers en Israël.';
                                    break;
                                case 'he':
                                    echo 'צוות המומחים שלנו כאן כדי ללוות אתכם בכל הפרויקטים הנדל"ניים שלכם בישראל.';
                                    break;
                                default:
                                    echo 'Our team of experts is here to support you in all your real estate projects in Israel.';
                            }
                        } else {
                            echo 'Our team of experts is here to support you in all your real estate projects in Israel.';
                        }
                        ?>
                    </p>
                    <div class="cta-buttons">
                        <a href="<?php echo home_url('/#contact'); ?>" class="cta-button primary">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '📞 Consultation gratuite';
                                        break;
                                    case 'he':
                                        echo '📞 ייעוץ חינם';
                                        break;
                                    default:
                                        echo '📞 Free Consultation';
                                }
                            } else {
                                echo '📞 Free Consultation';
                            }
                            ?>
                        </a>
                        <a href="<?php echo home_url('/#services'); ?>" class="cta-button secondary">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '🏠 Nos services';
                                        break;
                                    case 'he':
                                        echo '🏠 השירותים שלנו';
                                        break;
                                    default:
                                        echo '🏠 Our Services';
                                }
                            } else {
                                echo '🏠 Our Services';
                            }
                            ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        <?php endwhile; ?>
    </div>
</main>

<style>
.page-content {
    padding: 2rem 0;
    margin-top: 80px;
}

.single-page {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

/* Page Header with Image */
.page-featured-image {
    position: relative;
    height: 400px;
    overflow: hidden;
}

.page-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.page-header-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.6));
    display: flex;
    align-items: center;
    justify-content: center;
}

.page-header-content {
    text-align: center;
    color: white;
    padding: 2rem;
}

.page-header-content .page-title {
    font-size: 3rem;
    margin-bottom: 1rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.page-header-content .page-subtitle {
    font-size: 1.3rem;
    opacity: 0.9;
    margin: 0;
}

/* Page Header without Image */
.page-header-simple {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    padding: 4rem 2rem 3rem;
    text-align: center;
}

.page-header-simple .page-title {
    font-size: 2.8rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.page-header-simple .page-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin: 0;
}

/* Page Content */
.page-content-body {
    padding: 3rem 2rem;
    line-height: 1.8;
    font-size: 1.1rem;
}

.page-content-body h2,
.page-content-body h3,
.page-content-body h4 {
    color: #1e40af;
    margin: 2rem 0 1rem;
    font-weight: 600;
}

.page-content-body h2 {
    font-size: 2rem;
    border-bottom: 3px solid #e2e8f0;
    padding-bottom: 0.5rem;
}

.page-content-body h3 {
    font-size: 1.5rem;
}

.page-content-body p {
    margin-bottom: 1.5rem;
    text-align: justify;
    color: #374151;
}

.page-content-body ul,
.page-content-body ol {
    margin: 1.5rem 0;
    padding-left: 2rem;
}

.page-content-body li {
    margin-bottom: 0.5rem;
    color: #374151;
}

.page-content-body img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    margin: 2rem 0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.page-content-body blockquote {
    background: #f8fafc;
    border-left: 4px solid #1e40af;
    padding: 1.5rem;
    margin: 2rem 0;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #4b5563;
}

/* Contact Form Section */
.page-contact-section {
    background: #f8fafc;
    padding: 3rem 2rem;
    border-top: 1px solid #e5e7eb;
    text-align: center;
}

.page-contact-section h3 {
    color: #1e40af;
    font-size: 2rem;
    margin-bottom: 1rem;
}

.page-contact-section p {
    font-size: 1.2rem;
    color: #6b7280;
    margin-bottom: 2rem;
}

/* Page Meta */
.page-meta {
    background: #f1f5f9;
    padding: 1.5rem 2rem;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.page-info {
    display: flex;
    gap: 1rem;
    align-items: center;
    flex-wrap: wrap;
}

.page-updated {
    color: #6b7280;
    font-size: 0.9rem;
}

.edit-page-link {
    color: #1e40af;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
}

.edit-page-link:hover {
    text-decoration: underline;
}

.page-share {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.share-label {
    color: #6b7280;
    font-size: 0.9rem;
}

.share-buttons-simple {
    display: flex;
    gap: 0.5rem;
}

.share-btn-simple {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    text-decoration: none;
    border-radius: 50%;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    background: #e5e7eb;
}

.share-btn-simple:hover {
    transform: scale(1.1);
    background: #1e40af;
}

/* Child Pages */
.child-pages {
    margin: 3rem auto 0;
    max-width: 900px;
    padding: 0 1rem;
}

.child-pages h3 {
    color: #1e40af;
    font-size: 1.8rem;
    text-align: center;
    margin-bottom: 2rem;
}

.child-pages-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.child-page-item {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.child-page-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.child-page-thumbnail img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.child-page-content {
    padding: 1.5rem;
}

.child-page-content h4 {
    margin: 0 0 1rem 0;
    font-size: 1.3rem;
}

.child-page-content h4 a {
    color: #1e40af;
    text-decoration: none;
}

.child-page-content h4 a:hover {
    color: #3b82f6;
}

.child-page-excerpt {
    color: #6b7280;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.child-page-link {
    color: #1e40af;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
}

.child-page-link:hover {
    text-decoration: underline;
}

/* Page CTA */
.page-cta {
    margin: 3rem auto;
    max-width: 900px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    border-radius: 15px;
    overflow: hidden;
}

.page-cta .cta-content {
    padding: 3rem 2rem;
    text-align: center;
}

.page-cta h3 {
    font-size: 2.2rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.page-cta p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.cta-button {
    display: inline-block;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    min-width: 180px;
    text-align: center;
}

.cta-button.primary {
    background: white;
    color: #1e40af;
}

.cta-button.secondary {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

.cta-button.secondary:hover {
    background: white;
    color: #1e40af;
}

/* Page Links (pagination) */
.page-links {
    background: #f8fafc;
    padding: 1rem;
    border-radius: 8px;
    margin: 2rem 0;
    text-align: center;
}

.page-number {
    display: inline-block;
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    background: #1e40af;
    color: white;
    border-radius: 4px;
    text-decoration: none;
}

.page-number:hover {
    background: #3b82f6;
}

/* Responsive Design */
@media (max-width: 768px) {
    .single-page {
        margin: 1rem;
        border-radius: 10px;
    }
    
    .page-header-content .page-title,
    .page-header-simple .page-title {
        font-size: 2.2rem;
    }
    
    .page-content-body {
        padding: 2rem 1rem;
    }
    
    .page-meta {
        flex-direction: column;
        align-items: flex-start;
        padding: 1rem;
    }
    
    .page-share {
        align-self: center;
    }
    
    .child-pages-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-button {
        width: 100%;
        max-width: 280px;
    }
    
    .page-cta .cta-content {
        padding: 2rem 1rem;
    }
}

/* RTL Support */
.rtl .page-content-body {
    text-align: right;
}

.rtl .page-content-body p {
    text-align: justify;
}

.rtl .page-content-body ul,
.rtl .page-content-body ol {
    padding-right: 2rem;
    padding-left: 0;
}

.rtl .page-content-body blockquote {
    border-left: none;
    border-right: 4px solid #1e40af;
    border-radius: 8px 0 0 8px;
}

.rtl .page-meta {
    flex-direction: row-reverse;
}

.rtl .page-share {
    flex-direction: row-reverse;
}

/* Print Styles */
@media print {
    .page-meta,
    .page-cta,
    .page-contact-section {
        display: none;
    }
    
    .page-content-body {
        padding: 1rem;
    }
    
    .single-page {
        box-shadow: none;
        max-width: 100%;
    }
}
</style>

<?php get_footer(); ?>