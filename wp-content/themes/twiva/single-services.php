<?php
/**
 * Template Name: Single Services
 * @package PsychosocialIntervention
 */

get_header();
?>

    <div class="inner_page_hero">
        <div class="wrap">
            <div>
                <h1 class="section_title"><?php the_title(); ?></h1>
            </div>
        </div>
    </div>

    <section class="section single_page">
        <div class="wrap">
            <div class="single_page_grid">
                <div class="single_page_grid_main">
                    <div class="single_page_grid_main_banner">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <?php the_content(); ?>
                </div>
                <div class="single_page_grid_aside">
                    <div class="single_page_grid_aside_inner">
                        <h3>Related Services</h3>
                        <?php
                        query_posts(array(
                            'post_type' => 'services',
                            'post__not_in' => array(get_the_ID())
                        )); ?>
                        <ul class="other_services">
                            <?php
                            while (have_posts()) : the_post(); ?>
                                <li>
                                    <a href="<?php the_permalink() ?>" class="other_services_grid" title="Read more about <?php the_title() ?>" aria-label="Read more about <?php the_title() ?>">
                                        <span class="other_services_grid_image" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')"></span>
                                        <span class="other_services_grid_content">
                                            <h4><?php the_title() ?></h4>
                                            <?php the_excerpt(); ?>
                                        </span>
                                    </a>
                                </li>
                            <?php endwhile;
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
get_footer();
