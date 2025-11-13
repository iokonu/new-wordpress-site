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
 * @since Twiva 1.0
 */

get_header();
?>

<div class="hero_banner">
    <?php
        $queried_object = get_queried_object();
        /** @var $queried_object WP_Post */
        $banner_args = array( 'post_type' => 'home_banner' );
        $hero_banner = new WP_Query( $banner_args );
        if ( $hero_banner->have_posts() ):?>
        <?php while ( $hero_banner->have_posts() ) : $hero_banner->the_post(); ?>
        <div class="hero_banner_item" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
            <div class="wrap">
                <h1 class="hero_banner_item_title"><?php the_title() ?></h1>
                <div class="hero_banner_item_excerpt">
                    <?php the_content(); ?>
                    <?php if( get_field('banner_link') ): ?>
                        <a href="<?php the_field('banner_link'); ?>" aria-label="<?php the_field('banner_link_text'); ?>" class="primary_cta">
                           <span><?php the_field('banner_link_text'); ?></span>
                        </a>
                    <?php endif; ?>
                </div>


            </div>
        </div>
            <?php endwhile; ?>
        <?php endif; ?>
</div>


<main id="main-content">
    <?php
    while ( have_posts() ) : the_post();
        the_content();
    endwhile;
    ?>
</main>

<section class="callout_section">
    <div class="wrap">
        <h3 class="section_title">Ready to Make Your Creativity Work for You?</h3>
        <p class="section_excerpt">
            Join thousands of creators already growing with Twiva.
        </p>
        <a href="" class="primary_cta"><span>Join As A Creator</span></a>
    </div>
</section>

<?php
get_footer();
