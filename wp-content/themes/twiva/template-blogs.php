<?php
/**
 * Template Name: Blogs
 * @package Twiva
 */

get_header();

$blog_categories = [
    'inside-twiva'    => 'Inside Twiva',
    'product-news'    => 'Product News',
    'case-studies'    => 'Case Studies',
    'testimonials'    => 'Testimonials',
    'events'          => 'Events',
    'press'           => 'Press'
];

$current_cat = isset($_GET['category']) ? sanitize_text_field($_GET['category']) : 'inside-twiva';

$args = [
    'post_type' => 'post',
    'posts_per_page' => 9,
    'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
    'category_name' => $current_cat
];

$query = new WP_Query($args);
?>

<div class="blog_hero_banner" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
    <div class="wrap">
        <h1 class="hero_banner_item_title"><?php the_title(); ?></h1>
        <div class="hero_banner_item_excerpt">
            <?php the_excerpt(); ?>
        </div>
    </div>
</div>


<div class="section">
    <div class="wrap">
        <ul class="blog_menu">
            <?php foreach ($blog_categories as $slug => $name): ?>
                <li>
                    <a
                            href="?category=<?php echo $slug; ?>"
                            class="<?php echo ($slug === $current_cat) ? 'active' : ''; ?>"
                    >
                        <?php echo $name; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

         <div class="blogs_category">
             <div class="blog-list">
                 <?php
                 $cat_obj = get_category_by_slug($current_cat);
                 $cat_description = category_description($cat_obj->term_id);
                 ?>
                 <h3 class="blogs_category_excerpt"><?php echo $cat_description; ?></h3>
                 <ul class="blogs">
                     <?php if ($query->have_posts()) : ?>
                         <?php while ($query->have_posts()) : $query->the_post(); ?>
                             <li class="blogs_item">
                                 <a href="<?php the_permalink(); ?>" class="blogs_item_link">
                                     <?php if (has_post_thumbnail()) : ?>
                                         <span class="blogs_item_image">
                                            <?php the_post_thumbnail('large'); ?>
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
                     <?php else : ?>
                         <div class="no_post_found">
                             <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M35 0C54.33 0 70 15.67 70 35C70 54.33 54.33 70 35 70C15.67 70 0 54.33 0 35C0 15.67 15.67 0 35 0ZM34.8477 48.4697C32.9055 48.47 31.332 50.0437 31.332 51.9873C31.3323 53.9289 32.9056 55.5026 34.8477 55.5029C36.7895 55.5029 38.365 53.9291 38.3652 51.9873C38.3652 50.0439 36.7896 48.4702 34.8477 48.4697ZM34.8486 14.502C33.3883 14.5002 32.0546 15.2393 31.1572 16.3604C30.5243 17.1511 30.1077 18.1325 30.0166 19.1777C29.9925 19.4537 29.9952 19.7533 30.0166 20.0215L32.0176 42.9326C32.0782 43.6239 32.381 44.2349 32.835 44.6895C33.3542 45.2092 34.0711 45.5252 34.8486 45.5244C35.548 45.5253 36.1982 45.2691 36.6992 44.8398C37.2425 44.3744 37.6111 43.7026 37.6787 42.9326L39.6797 20.0215C39.7015 19.7533 39.7038 19.4537 39.6797 19.1777C39.5927 18.1783 39.2078 17.237 38.6211 16.4648C37.7242 15.2851 36.3536 14.4998 34.8486 14.502Z" fill="#38081D"/>
                             </svg>
                             No posts found in this category.
                         </div>
                     <?php endif; ?>
                 </ul>
             </div>

             <!-- Pagination -->
             <div class="pagination">
                 <?php
                 echo paginate_links([
                     'total' => $query->max_num_pages
                 ]);
                 ?>
             </div>
         </div>
    </div>
</div>
    <div class="section callout_section">
        <div class="wrap">
            <h3 class="section_title">Stories from the Frontline</h3>
            <p class="section_excerpt">Whether you’re a creator, brand, or agency, investor, or just curious about the future of digital commerce, the Twiva Newsroom is your inside track. Bookmark this page and check back often, as the Twiva story is just getting started.</p>
        </div>
    </div>
    <div class="callout_section_tetris"></div>


<?php
wp_reset_postdata();
get_footer();
