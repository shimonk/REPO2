<?php get_header(); ?>

<main class="main-content single-post-page">
    <div class="container">
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class('single-post-article'); ?>>
                <!-- Post Header -->
                <header class="post-header">
                    <div class="post-meta-top">
                        <span class="post-category">
                            <?php
                            $categories = get_the_category();
                            if (!empty($categories)) {
                                echo '🏠 ' . esc_html($categories[0]->name);
                            }
                            ?>
                        </span>
                        <span class="post-date">
                            📅 <?php echo get_the_date(); ?>
                        </span>
                    </div>
                    
                    <h1 class="post-title"><?php the_title(); ?></h1>
                    
                    <div class="post-meta">
                        <div class="author-info">
                            <span class="author-avatar">
                                <?php echo get_avatar(get_the_author_meta('ID'), 40); ?>
                            </span>
                            <div class="author-details">
                                <span class="author-name">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Par ' . get_the_author();
                                                break;
                                            case 'he':
                                                echo 'מאת ' . get_the_author();
                                                break;
                                            default:
                                                echo 'By ' . get_the_author();
                                        }
                                    } else {
                                        echo 'By ' . get_the_author();
                                    }
                                    ?>
                                </span>
                                <span class="reading-time">
                                    ⏱️ <?php echo alianow_reading_time(); ?>
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo ' min de lecture';
                                                break;
                                            case 'he':
                                                echo ' דקות קריאה';
                                                break;
                                            default:
                                                echo ' min read';
                                        }
                                    } else {
                                        echo ' min read';
                                    }
                                    ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="post-tags">
                            <?php
                            $tags = get_the_tags();
                            if ($tags) {
                                foreach ($tags as $tag) {
                                    echo '<span class="post-tag">#' . esc_html($tag->name) . '</span>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </header>

                <!-- Featured Image -->
                <?php if (has_post_thumbnail()) : ?>
                <div class="post-featured-image">
                    <?php the_post_thumbnail('large', array('class' => 'featured-img')); ?>
                    <?php if (get_post(get_post_thumbnail_id())->post_excerpt) : ?>
                        <div class="image-caption">
                            <?php echo get_post(get_post_thumbnail_id())->post_excerpt; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Post Content -->
                <div class="post-content">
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

                <!-- Post Footer -->
                <footer class="post-footer">
                    <div class="post-share">
                        <h4>
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo '📤 Partager cet article';
                                        break;
                                    case 'he':
                                        echo '📤 שתפו את המאמר';
                                        break;
                                    default:
                                        echo '📤 Share this article';
                                }
                            } else {
                                echo '📤 Share this article';
                            }
                            ?>
                        </h4>
                        <div class="share-buttons">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                               target="_blank" class="share-btn facebook" rel="noopener">
                                <span>📘 Facebook</span>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                               target="_blank" class="share-btn twitter" rel="noopener">
                                <span>🐦 Twitter</span>
                            </a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                               target="_blank" class="share-btn linkedin" rel="noopener">
                                <span>💼 LinkedIn</span>
                            </a>
                            <a href="whatsapp://send?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" 
                               class="share-btn whatsapp">
                                <span>💬 WhatsApp</span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="post-navigation">
                        <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                        ?>
                        
                        <?php if ($prev_post) : ?>
                        <div class="nav-previous">
                            <a href="<?php echo get_permalink($prev_post->ID); ?>" class="nav-link">
                                <span class="nav-direction">
                                    ← <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Article précédent';
                                                break;
                                            case 'he':
                                                echo 'מאמר קודם';
                                                break;
                                            default:
                                                echo 'Previous Post';
                                        }
                                    } else {
                                        echo 'Previous Post';
                                    }
                                    ?>
                                </span>
                                <span class="nav-title"><?php echo get_the_title($prev_post->ID); ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($next_post) : ?>
                        <div class="nav-next">
                            <a href="<?php echo get_permalink($next_post->ID); ?>" class="nav-link">
                                <span class="nav-direction">
                                    <?php 
                                    if (function_exists('pll_current_language')) {
                                        $current_lang = pll_current_language();
                                        switch($current_lang) {
                                            case 'fr':
                                                echo 'Article suivant';
                                                break;
                                            case 'he':
                                                echo 'מאמר הבא';
                                                break;
                                            default:
                                                echo 'Next Post';
                                        }
                                    } else {
                                        echo 'Next Post';
                                    }
                                    ?> →
                                </span>
                                <span class="nav-title"><?php echo get_the_title($next_post->ID); ?></span>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </footer>
            </article>

            <!-- Related Posts -->
            <?php 
            $related_posts = get_posts(array(
                'category__in' => wp_get_post_categories($post->ID),
                'numberposts' => 3,
                'post__not_in' => array($post->ID)
            ));
            
            if ($related_posts) : ?>
            <section class="related-posts">
                <h3>
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo '🔗 Articles similaires';
                                break;
                            case 'he':
                                echo '🔗 מאמרים דומים';
                                break;
                            default:
                                echo '🔗 Related Articles';
                        }
                    } else {
                        echo '🔗 Related Articles';
                    }
                    ?>
                </h3>
                <div class="related-posts-grid">
                    <?php foreach ($related_posts as $related_post) : ?>
                    <article class="related-post-item">
                        <?php if (has_post_thumbnail($related_post->ID)) : ?>
                        <div class="related-post-thumbnail">
                            <a href="<?php echo get_permalink($related_post->ID); ?>">
                                <?php echo get_the_post_thumbnail($related_post->ID, 'medium'); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        <div class="related-post-content">
                            <h4><a href="<?php echo get_permalink($related_post->ID); ?>"><?php echo get_the_title($related_post->ID); ?></a></h4>
                            <p class="related-post-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt($related_post->ID), 15, '...'); ?>
                            </p>
                            <span class="related-post-date">
                                📅 <?php echo get_the_date('', $related_post->ID); ?>
                            </span>
                        </div>
                    </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Call to Action -->
            <div class="post-cta">
                <div class="cta-content">
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '🏠 Intéressé par l\'immobilier en Israël ?';
                                    break;
                                case 'he':
                                    echo '🏠 מעוניינים בנדל"ן בישראל?';
                                    break;
                                default:
                                    echo '🏠 Interested in Israeli Real Estate?';
                            }
                        } else {
                            echo '🏠 Interested in Israeli Real Estate?';
                        }
                        ?>
                    </h3>
                    <p>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Contactez nos experts pour un conseil personnalisé sur votre projet immobilier.';
                                    break;
                                case 'he':
                                    echo 'צרו קשר עם המומחים שלנו לייעוץ אישי על הפרויקט הנדל"ני שלכם.';
                                    break;
                                default:
                                    echo 'Contact our experts for personalized advice on your real estate project.';
                            }
                        } else {
                            echo 'Contact our experts for personalized advice on your real estate project.';
                        }
                        ?>
                    </p>
                    <a href="<?php echo home_url('/#contact'); ?>" class="cta-button">
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo '📞 Contactez-nous';
                                    break;
                                case 'he':
                                    echo '📞 צרו קשר';
                                    break;
                                default:
                                    echo '📞 Contact Us';
                            }
                        } else {
                            echo '📞 Contact Us';
                        }
                        ?>
                    </a>
                </div>
            </div>

        <?php endwhile; ?>
    </div>
</main>

<style>
.single-post-page {
    padding: 2rem 0;
    margin-top: 80px;
    background: #f8fafc;
}

.single-post-article {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    overflow: hidden;
}

.post-header {
    padding: 2rem 2rem 1rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
}

.post-meta-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.post-category {
    background: #1e40af;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}

.post-date {
    color: #6b7280;
}

.post-title {
    font-size: 2.5rem;
    color: #1e40af;
    margin: 1rem 0;
    line-height: 1.2;
    font-weight: 700;
}

.post-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.author-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.author-avatar img {
    border-radius: 50%;
    width: 40px;
    height: 40px;
}

.author-details {
    display: flex;
    flex-direction: column;
}

.author-name {
    font-weight: 600;
    color: #374151;
}

.reading-time {
    font-size: 0.85rem;
    color: #6b7280;
}

.post-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.post-tag {
    background: #eff6ff;
    color: #1e40af;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.post-featured-image {
    position: relative;
    margin: 0;
}

.featured-img {
    width: 100%;
    height: 400px;
    object-fit: cover;
}

.image-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    color: white;
    padding: 2rem 2rem 1rem;
    font-size: 0.9rem;
    font-style: italic;
}

.post-content {
    padding: 2rem;
    line-height: 1.8;
    font-size: 1.1rem;
}

.post-content h2,
.post-content h3 {
    color: #1e40af;
    margin: 2rem 0 1rem;
}

.post-content p {
    margin-bottom: 1.5rem;
    text-align: justify;
}

.post-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1.5rem 0;
}

.post-footer {
    background: #f8fafc;
    padding: 2rem;
    border-top: 1px solid #e5e7eb;
}

.post-share h4 {
    color: #1e40af;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.share-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 2rem;
}

.share-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.75rem 1rem;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.share-btn.facebook { background: #1877f2; color: white; }
.share-btn.twitter { background: #1da1f2; color: white; }
.share-btn.linkedin { background: #0077b5; color: white; }
.share-btn.whatsapp { background: #25d366; color: white; }

.share-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.post-navigation {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.nav-link {
    display: block;
    padding: 1rem;
    background: white;
    border-radius: 8px;
    text-decoration: none;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.nav-link:hover {
    border-color: #1e40af;
    box-shadow: 0 4px 15px rgba(30, 64, 175, 0.1);
}

.nav-direction {
    font-size: 0.9rem;
    color: #6b7280;
    display: block;
    margin-bottom: 0.5rem;
}

.nav-title {
    color: #1e40af;
    font-weight: 600;
    display: block;
}

.related-posts {
    margin: 2rem auto;
    max-width: 800px;
    padding: 2rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.related-posts h3 {
    color: #1e40af;
    margin-bottom: 2rem;
    font-size: 1.5rem;
    text-align: center;
}

.related-posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.related-post-item {
    background: #f8fafc;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.related-post-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.related-post-thumbnail img {
    width: 100%;
    height: 150px;
    object-fit: cover;
}

.related-post-content {
    padding: 1rem;
}

.related-post-content h4 {
    margin: 0 0 0.5rem;
    font-size: 1.1rem;
}

.related-post-content a {
    color: #1e40af;
    text-decoration: none;
}

.related-post-excerpt {
    color: #6b7280;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.related-post-date {
    font-size: 0.8rem;
    color: #9ca3af;
}

.post-cta {
    margin: 2rem auto;
    max-width: 800px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    border-radius: 15px;
    overflow: hidden;
}

.cta-content {
    padding: 2rem;
    text-align: center;
}

.cta-content h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 2rem;
    opacity: 0.9;
}

.cta-button {
    display: inline-block;
    background: white;
    color: #1e40af;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .single-post-article {
        margin: 1rem;
        border-radius: 10px;
    }
    
    .post-header {
        padding: 1.5rem 1rem;
    }
    
    .post-title {
        font-size: 2rem;
    }
    
    .post-meta {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .post-content {
        padding: 1.5rem 1rem;
    }
    
    .share-buttons {
        justify-content: center;
    }
    
    .post-navigation {
        grid-template-columns: 1fr;
    }
    
    .related-posts-grid {
        grid-template-columns: 1fr;
    }
}

/* RTL Support */
.rtl .author-info {
    flex-direction: row-reverse;
}

.rtl .post-meta {
    flex-direction: row-reverse;
}

.rtl .post-content p {
    text-align: justify;
}
</style>

<?php 
// Fonction pour calculer le temps de lecture
if (!function_exists('alianow_reading_time')) {
    function alianow_reading_time() {
        $content = get_post_field('post_content', get_the_ID());
        $word_count = str_word_count(strip_tags($content));
        $reading_time = ceil($word_count / 200); // 200 mots par minute
        return max(1, $reading_time);
    }
}
?>

<?php get_footer(); ?>