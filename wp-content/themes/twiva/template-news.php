<?php
/**
 * Template Name: News
 * @package PsychosocialIntervention
 */

get_header();

$blog_posts = new WP_Query( array( 'post_type' => 'post', 'post_status’' => 'publish', 'posts_per_page' => -1 ) );

?>

<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
            <?php the_excerpt(); ?>
        </div>
    </div>
</section>





<section class="section">
    <div class="wrap">
        <?php if ( $blog_posts->have_posts() ) : ?>
            <ul class = "news_events">
                <?php while ( $blog_posts->have_posts() ) : $blog_posts->the_post(); ?>
                    <li class="news_section_slider_item">
                        <a href="<?php the_permalink(); ?>" class="news_section_slider_col">
                            <span class="news_section_slider_col_content">
                                <span class="news_section_slider_col_content_date"><?php the_time('j F, Y'); ?></span>
                                <h4 class="news_section_slider_col_content_title"><?php the_title() ?></h4>
                            </span>
                            <span class="news_section_slider_col_image">
                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="">
                            </span>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
        <div class="notification error">
            <?php esc_html_e('Sorry, no posts found !'); ?>
        </div>
        <?php endif;
        wp_reset_postdata(); ?>
    </div>
</section>

<?php
get_footer();
