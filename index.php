<?php
/**
 * Template Name: Vista Realty
 */

get_header(); ?>

<div class="container">
    <div class="section">
        <?php if (have_posts()) : ?>
            
            <header class="section-header">
                <?php if (is_home() && !is_front_page()) : ?>
                    <h1><?php single_post_title(); ?></h1>
                <?php elseif (is_search()) : ?>
                    <h1><?php printf(esc_html__('Search Results for: %s', 'modern-real-estate-landing'), '<span>' . get_search_query() . '</span>'); ?></h1>
                <?php elseif (is_archive()) : ?>
                    <h1><?php the_archive_title(); ?></h1>
                    <?php the_archive_description('<div class="lead">', '</div>'); ?>
                <?php else : ?>
                    <h1><?php esc_html_e('Latest Posts', 'modern-real-estate-landing'); ?></h1>
                <?php endif; ?>
            </header>

            <div class="listings-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="card-image">
                                <?php the_post_thumbnail('large', array('class' => 'listing-image')); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="listing-content">
                            <h2 class="listing-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <div class="listing-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <div class="listing-meta">
                                <span class="listing-date"><?php echo get_the_date(); ?></span>
                                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                    <?php esc_html_e('Read More', 'modern-real-estate-landing'); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => esc_html__('Previous', 'modern-real-estate-landing'),
                'next_text' => esc_html__('Next', 'modern-real-estate-landing'),
            ));
            ?>

        <?php else : ?>
            
            <div class="section-header">
                <h1><?php esc_html_e('Nothing Found', 'modern-real-estate-landing'); ?></h1>
                <p class="lead"><?php esc_html_e('It looks like nothing was found at this location. Maybe try a search?', 'modern-real-estate-landing'); ?></p>
            </div>
            
            <div class="form">
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>