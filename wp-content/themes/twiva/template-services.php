<?php
/**
 * Template Name: Services
 * @package PsychosocialIntervention
 */

get_header();
?>


<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
            <?php the_content(); ?>
        </div>
    </div>
</section>


<?php
$why_args = array( 'post_type' => 'services');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="services_page section">
        <div class="wrap">
            <div class="services_page_grid">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <a href="<?php the_permalink() ?>" class="section_services_slider_slide">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>">
                        <h4><?php the_title() ?></h4>
                        <?php the_excerpt(); ?>
                        <span class="section_services_slider_slide_link" aria-label="Learn more about the <?php the_title() ?>" title="Learn more about the <?php the_title() ?>">Learn More</span>
                    </a>
                <?php endwhile;?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_template_part('template-parts/call-out-banner'); ?>

<?php
get_footer();
