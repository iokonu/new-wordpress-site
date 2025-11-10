<?php
/**
 * Template Name: Get Involved
 * @package GemOutfittersLtd
 */

get_header();
?>


<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="about_grid">
            <div class="about_grid_image"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>"></div>
            <div class="about_grid_content">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</section>

<?php get_template_part('template-parts/our-impact'); ?>

<?php
get_footer();
