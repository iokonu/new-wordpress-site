<?php
/**
 * Template Name: Blogs
 * @package Twiva
 */

get_header();

$blog_posts = new WP_Query( array( 'post_type' => 'post', 'post_status’' => 'publish', 'posts_per_page' => -1 ) );

?>

<?php
// Query for Main category - 1 post
$main_posts = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 1,
    'category_name' => 'main-article'
));
?>

<?php if ($main_posts->have_posts()) : ?>
    <?php while ($main_posts->have_posts()) : $main_posts->the_post(); ?>
        <div class="blog_hero_banner" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
            <div class="wrap">
                <h1 class="blog_hero_banner_title"><?php the_title(); ?></h1>
                <div class="blog_hero_banner_excerpt">
                    <a href="<?php the_permalink(); ?>" class="primary_cta">
                        <span>Read More</span>
                    </a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php endif; wp_reset_postdata(); ?>

<?php
$featured_posts = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 4,
    'category_name' => 'featured'
));
?>

<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$uncategorized_posts = new WP_Query(array(
    'post_type' => 'post',
    'posts_per_page' => 12,
    'category_name' => 'uncategorized',
    'paged' => $paged
));
?>

<div class="section">
    <div class="wrap">
         <div class="featured_blogs">
             <?php if ($featured_posts->have_posts()) : ?>
                 <h2 class="section_title">Featured</h2>
                 <ul class="blogs">
                     <?php while ($featured_posts->have_posts()) : $featured_posts->the_post(); ?>
                         <li class="blogs_item">
                             <a href="<?php the_permalink(); ?>" class="blogs_item_link">
                                 <?php if (has_post_thumbnail()) : ?>
                                     <span class="blogs_item_image">
                                <?php the_post_thumbnail(); ?>
                            </span>
                                 <?php endif; ?>
                                 <span class="blogs_item_content">
                                <h4 class="blogs_item_content_title"><?php the_title(); ?></h4>
                                <?php the_excerpt(); ?>
                            </span>
                                 <span class="blogs_item_footer">
                                <span class="blogs_item_content_cta"><svg class="blogs_item_content_cta_svg"><use xlink:href="#arrow-right" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg></span>
                            </span>
                             </a>
                         </li>
                     <?php endwhile; ?>
                 </ul>
             <?php endif; wp_reset_postdata(); ?>
         </div>
         <div class="uncategorized_blogs">
             <div class="styled_select">
                 <select name="" id="">
                     <option value="">2025</option>
                     <option value="">2024</option>
                 </select>
             </div>
             <?php if ($uncategorized_posts->have_posts()) : ?>
                 <ul class="blogs">
                     <?php while ($uncategorized_posts->have_posts()) : $uncategorized_posts->the_post(); ?>
                         <li class="blogs_item">
                             <a href="<?php the_permalink(); ?>" class="blogs_item_link">
                                 <?php if (has_post_thumbnail()) : ?>
                                     <span class="blogs_item_image">
                                <?php the_post_thumbnail('thumbnail'); ?>
                            </span>
                                 <?php endif; ?>
                                 <span class="blogs_item_content">
                                <h4 class="blogs_item_content_title"><?php the_title(); ?></h4>
                                <?php the_excerpt(); ?>
                            </span>
                                 <span class="blogs_item_footer">
                                <span class="blogs_item_content_cta"><svg class="blogs_item_content_cta_svg"><use xlink:href="#arrow-right" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg></span>
                            </span>
                             </a>
                         </li>
                     <?php endwhile; ?>
                 </ul>
                 <?php if ($uncategorized_posts->max_num_pages > 1) : ?>
                     <div class="load-more-wrapper">
                         <?php if ($paged < $uncategorized_posts->max_num_pages) : ?>
                             <a href="<?php echo get_pagenum_link($paged + 1); ?>" class="primary_cta">
                                 <span>Load More</span>
                             </a>
                         <?php endif; ?>
                     </div>
                 <?php endif; ?>
             <?php endif; wp_reset_postdata(); ?>
         </div>
    </div>
</div>







<!--<section class="section">-->
<!--    <div class="wrap">-->
<!--        --><?php //if ( $blog_posts->have_posts() ) : ?>
<!--            <ul class = "blogs">-->
<!--                --><?php //while ( $blog_posts->have_posts() ) : $blog_posts->the_post(); ?>
<!--                    <li class="blogs_item">-->
<!--                        <a href="--><?php //the_permalink(); ?><!--" class="blogs_item_link">-->
<!--                            <span class="blogs_item_image">-->
<!--                                <img src="--><?php //echo get_the_post_thumbnail_url(); ?><!--" alt="">-->
<!--                            </span>-->
<!--                            <span class="blogs_item_content">-->
<!--                                <h4 class="blogs_item_content_title">--><?php //the_title(); ?><!--</h4>-->
<!--                                <p class="blogs_item_content_excerpt">--><?php //the_excerpt(); ?><!--</p>-->
<!--                                <span class="blogs_item_content_cta"></span>-->
<!--                            </span>-->
<!--                        </a>-->
<!--                    </li>-->
<!--                --><?php //endwhile; ?>
<!--            </ul>-->
<!--        --><?php //else: ?>
<!--        <div class="notification error">-->
<!--            --><?php //esc_html_e('Sorry, no posts found !'); ?>
<!--        </div>-->
<!--        --><?php //endif;
//        wp_reset_postdata(); ?>
<!--    </div>-->
<!--</section>-->

<?php
get_footer();
