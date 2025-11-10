<?php
/**
 * The main template file
 * Template Name: Homepage
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twiva
 * @since Psychosocial Intervention Kenya 1.0
 */

get_header();
?>

<div class="hero">
    <div class="wrap">
        <div class="hero_grid">
        <?php
        $queried_object = get_queried_object();
        /** @var $queried_object WP_Post */
        $banner_args = array( 'post_type' => 'home_banner' );
        $hero_banner = new WP_Query( $banner_args );
        if ( $hero_banner->have_posts() ):?>
        <?php while ( $hero_banner->have_posts() ) : $hero_banner->the_post(); ?>
            <div class="hero_grid_image">
                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>">
            </div>
            <div class="hero_grid_content">
                <h1 class="hero_grid_content_title"><?php the_title() ?></h1>
                <?php the_content(); ?>
                <div class="hero_grid_content_btn">
                    <?php if( get_field('banner_primary_link') ): ?>
                        <a href="<?php the_field('banner_primary_link'); ?>" title="<?php the_title() ?>" aria-label="<?php the_title() ?>" class="hero_grid_content_btn_primary">
                            <?php the_field('banner_primary_link_text'); ?>
                        </a>
                    <?php endif; ?>

                    <?php if( get_field('banner_secondary_link') ): ?>
                        <a href="<?php the_field('banner_secondary_link'); ?>" title="<?php the_title() ?>" aria-label="<?php the_title() ?>" class="hero_grid_content_btn_tertiary">
                            <?php the_field('banner_secondary_link_text'); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
        </div>
    </div>
</div>

<section class="section">
    <div class="wrap">
        Lorem
    </div>
</section>

<?php
get_footer();
