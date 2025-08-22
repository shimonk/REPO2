<?php get_header(); ?>

<main class="main-content">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="blog-posts">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('blog-post'); ?>>
                        <header class="post-header">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            <div class="post-meta">
                                <span class="post-date"><?php echo get_the_date(); ?></span>
                                <span class="post-author">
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
                            </div>
                        </header>
                        
                        <div class="post-content">
                            <?php
                            if (has_post_thumbnail()) {
                                echo '<div class="post-thumbnail">';
                                the_post_thumbnail('medium');
                                echo '</div>';
                            }
                            
                            the_excerpt();
                            ?>
                        </div>
                        
                        <footer class="post-footer">
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <?php 
                                if (function_exists('pll_current_language')) {
                                    $current_lang = pll_current_language();
                                    switch($current_lang) {
                                        case 'fr':
                                            echo 'Lire la suite';
                                            break;
                                        case 'he':
                                            echo 'קרא עוד';
                                            break;
                                        default:
                                            echo 'Read more';
                                    }
                                } else {
                                    echo 'Read more';
                                }
                                ?>
                            </a>
                        </footer>
                    </article>
                <?php endwhile; ?>
                
                <!-- Pagination -->
                <div class="pagination-wrapper">
                    <?php
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => __('« Previous'),
                        'next_text' => __('Next »'),
                    ));
                    ?>
                </div>
            </div>
            
        <?php else : ?>
            <div class="no-posts">
                <h2>
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo 'Aucun article trouvé';
                                break;
                            case 'he':
                                echo 'לא נמצאו מאמרים';
                                break;
                            default:
                                echo 'No posts found';
                        }
                    } else {
                        echo 'No posts found';
                    }
                    ?>
                </h2>
                <p>
                    <?php 
                    if (function_exists('pll_current_language')) {
                        $current_lang = pll_current_language();
                        switch($current_lang) {
                            case 'fr':
                                echo 'Il semble qu\'il n\'y ait aucun contenu ici. Peut-être devriez-vous essayer l\'un des liens ci-dessous ou une recherche ?';
                                break;
                            case 'he':
                                echo 'נראה שאין כאן תוכן. אולי כדאי לנסות אחד מהקישורים למטה או חיפוש?';
                                break;
                            default:
                                echo 'It looks like nothing was found at this location. Maybe try one of the links below or a search?';
                        }
                    } else {
                        echo 'It looks like nothing was found at this location. Maybe try one of the links below or a search?';
                    }
                    ?>
                </p>
                
                <!-- Search Form -->
                <div class="search-form">
                    <form role="search" method="get" action="<?php echo home_url('/'); ?>">
                        <input type="search" 
                               placeholder="<?php 
                               if (function_exists('pll_current_language')) {
                                   $current_lang = pll_current_language();
                                   switch($current_lang) {
                                       case 'fr':
                                           echo 'Rechercher...';
                                           break;
                                       case 'he':
                                           echo 'חיפוש...';
                                           break;
                                       default:
                                           echo 'Search...';
                                   }
                               } else {
                                   echo 'Search...';
                               }
                               ?>" 
                               value="<?php echo get_search_query(); ?>" 
                               name="s" />
                        <button type="submit">
                            <?php 
                            if (function_exists('pll_current_language')) {
                                $current_lang = pll_current_language();
                                switch($current_lang) {
                                    case 'fr':
                                        echo 'Rechercher';
                                        break;
                                    case 'he':
                                        echo 'חפש';
                                        break;
                                    default:
                                        echo 'Search';
                                }
                            } else {
                                echo 'Search';
                            }
                            ?>
                        </button>
                    </form>
                </div>
                
                <!-- Recent Posts Widget -->
                <div class="recent-posts-widget">
                    <h3>
                        <?php 
                        if (function_exists('pll_current_language')) {
                            $current_lang = pll_current_language();
                            switch($current_lang) {
                                case 'fr':
                                    echo 'Articles récents';
                                    break;
                                case 'he':
                                    echo 'מאמרים אחרונים';
                                    break;
                                default:
                                    echo 'Recent Posts';
                            }
                        } else {
                            echo 'Recent Posts';
                        }
                        ?>
                    </h3>
                    <?php
                    $recent_posts = wp_get_recent_posts(array(
                        'numberposts' => 5,
                        'post_status' => 'publish'
                    ));
                    
                    if ($recent_posts) {
                        echo '<ul>';
                        foreach ($recent_posts as $post) {
                            echo '<li><a href="' . get_permalink($post['ID']) . '">' . $post['post_title'] . '</a></li>';
                        }
                        echo '</ul>';
                    }
                    ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<style>
/* Blog Posts Styles */
.blog-posts {
    max-width: 800px;
    margin: 2rem auto;
}

.blog-post {
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #eee;
}

.blog-post:last-child {
    border-bottom: none;
}

.post-header {
    margin-bottom: 1rem;
}

.post-title {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
}

.post-title a {
    color: #2c3e50;
    text-decoration: none;
    transition: color 0.3s ease;
}

.post-title a:hover {
    color: #3498db;
}

.post-meta {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.post-meta span {
    margin-right: 1rem;
}

.post-content {
    margin: 1.5rem 0;
}

.post-thumbnail {
    margin-bottom: 1rem;
}

.post-thumbnail img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
}

.read-more {
    display: inline-block;
    padding: 0.5rem 1rem;
    background-color: #3498db;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    transition: background-color 0.3s ease;
}

.read-more:hover {
    background-color: #2980b9;
}

/* No Posts Styles */
.no-posts {
    text-align: center;
    padding: 4rem 2rem;
    max-width: 600px;
    margin: 0 auto;
}

.no-posts h2 {
    color: #2c3e50;
    margin-bottom: 1rem;
}

.no-posts p {
    color: #7f8c8d;
    margin-bottom: 2rem;
    line-height: 1.6;
}

/* Search Form Styles */
.search-form {
    margin: 2rem 0;
}

.search-form form {
    display: flex;
    max-width: 400px;
    margin: 0 auto;
}

.search-form input[type="search"] {
    flex: 1;
    padding: 0.75rem;
    border: 2px solid #ddd;
    border-radius: 4px 0 0 4px;
    font-size: 1rem;
}

.search-form button {
    padding: 0.75rem 1.5rem;
    background-color: #3498db;
    color: white;
    border: 2px solid #3498db;
    border-radius: 0 4px 4px 0;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
}

.search-form button:hover {
    background-color: #2980b9;
}

/* Recent Posts Widget */
.recent-posts-widget {
    margin-top: 2rem;
}

.recent-posts-widget h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.recent-posts-widget ul {
    list-style: none;
    padding: 0;
}

.recent-posts-widget li {
    margin-bottom: 0.5rem;
}

.recent-posts-widget a {
    color: #3498db;
    text-decoration: none;
    transition: color 0.3s ease;
}

.recent-posts-widget a:hover {
    color: #2980b9;
}

/* Pagination */
.pagination-wrapper {
    margin-top: 3rem;
    text-align: center;
}

.page-numbers {
    display: inline-block;
    padding: 0.5rem 1rem;
    margin: 0 0.25rem;
    background-color: #f8f9fa;
    color: #333;
    text-decoration: none;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.page-numbers:hover,
.page-numbers.current {
    background-color: #3498db;
    color: white;
}

/* Responsive Design */
@media (max-width: 768px) {
    .post-title {
        font-size: 1.5rem;
    }
    
    .search-form form {
        flex-direction: column;
        max-width: 300px;
    }
    
    .search-form input[type="search"],
    .search-form button {
        border-radius: 4px;
        margin-bottom: 0.5rem;
    }
}
</style>

<?php get_footer(); ?>