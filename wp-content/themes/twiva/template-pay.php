<?php
/**
 * The main template file
 * Template Name: Twiva Pay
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
    <div class="for_creator for_brands">
        <div class="hero_banner">
            <div class="hero_banner_item" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
                <div class="wrap">
                    <h1 class="hero_banner_item_title"><?php the_title() ?></h1>
                    <div class="hero_banner_item_excerpt">
                        <?php the_content(); ?>
                        <a href="https://twiva.com/login" class="primary_cta"><span>SignUp</span></a>
                    </div>

                </div>
            </div>
    </div>

    <?php
    $why_args = array(
        'post_type' => 'homepage_highlights',
        'tax_query' => array(
            array(
                'taxonomy' => 'homepage_category',
                'field'    => 'slug',
                'terms'    => 'twiva-pay-intro',
            )
        )
    );

    $why_loop = new WP_Query( $why_args );

    if ( $why_loop->have_posts() ): ?>
        <section class="section parallax_creative_box">
            <div class="wrap">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <h2 class="section_title"><?php the_title(); ?></h2>
                    <h3 class="section_excerpt"><?php echo strip_tags(get_the_content()); ?></h3>
                <?php endwhile; ?>
            </div>
        </section>
    <?php
    endif;
    wp_reset_postdata();
    ?>


<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'our-ecosystem-twiva-pay',
        )
    )
);

$why_loop = new WP_Query( $why_args );
if ( $why_loop->have_posts() ): ?>
        <section class="section_growth_engine">
            <div class="wrap">
            <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                        <p class="parallax_grid_content_excerpt">
                            <?php echo wp_strip_all_tags(get_the_content()); ?>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        </section>
<?php endif; wp_reset_postdata(); ?>


        <section class="section parallax_creative_box twivapay_metrics">
            <div class="wrap">
                <?php
                $why_args = array(
                    'post_type' => 'homepage_highlights',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'homepage_category',
                            'field'    => 'slug',
                            'terms'    => 'this-isnt-just-a-wallet',
                        )
                    )
                );

                $why_loop = new WP_Query( $why_args );

                if ( $why_loop->have_posts() ): ?>
                    <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                        <h2 class="section_title"><?php the_title(); ?></h2>
                        <h3 class="section_subtitle"><?php echo strip_tags(get_the_content()); ?></h3>
                    <?php endwhile; ?>
                <?php
                endif;
                wp_reset_postdata();
                ?>
                <div class="twivapay_metrics_grid">
                    <?php if( get_field('twiva_pay_1st_stat_title') ): ?>
                        <div class="twivapay_metrics_grid_col">
                            <div class="twivapay_metrics_grid_col_title"><?php the_field('twiva_pay_1st_stat_title'); ?></div>
                            <div class="twivapay_metrics_grid_col_desc"><?php the_field('twiva_pay_1st_stat_desc'); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if( get_field('twiva_pay_2nd_stat_title') ): ?>
                        <div class="twivapay_metrics_grid_col">
                            <div class="twivapay_metrics_grid_col_title"><?php the_field('twiva_pay_2nd_stat_title'); ?></div>
                            <div class="twivapay_metrics_grid_col_desc"><?php the_field('twiva_pay_2nd_stat_desc'); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if( get_field('twiva_pay_3rd_stat_title') ): ?>
                        <div class="twivapay_metrics_grid_col">
                            <div class="twivapay_metrics_grid_col_title"><?php the_field('twiva_pay_3rd_stat_title'); ?></div>
                            <div class="twivapay_metrics_grid_col_desc"><?php the_field('twiva_pay_3rd_stat_desc'); ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if( get_field('twiva_pay_4th_stat_title') ): ?>
                        <div class="twivapay_metrics_grid_col">
                            <div class="twivapay_metrics_grid_col_title"><?php the_field('twiva_pay_4th_stat_title'); ?></div>
                            <div class="twivapay_metrics_grid_col_desc"><?php the_field('twiva_pay_4th_stat_desc'); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>


        <?php
        $why_args = array(
            'post_type'      => 'callout_banners',
            'posts_per_page' => 1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'callout_category',
                    'field'    => 'slug',
                    'terms'    => 'twiva-pay',
                ),
            ),
        );

        $why_loop = new WP_Query($why_args);

        if ($why_loop->have_posts()) :
            while ($why_loop->have_posts()) : $why_loop->the_post(); ?>

                <section class="callout_section brand_partnership">
                    <div class="wrap">
                        <h3 class="section_title"><?php the_title(); ?></h3>
                        <p class="section_excerpt">
                            <?php echo wp_strip_all_tags(get_the_content()); ?>
                        </p>
                        <div class="callout_section_cta">
                            <?php if ( get_field('has_book_a_demo') ) : ?>
                                <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
                            <?php endif; ?>
                            <?php if ( get_field('callout_external_link') ) : ?>
                                <a href="<?php the_field('callout_external_link'); ?>" class="primary_cta">
                                    <span><?php the_field('homepage_highlights_button_text'); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </section>

            <?php endwhile;
        endif;

        wp_reset_postdata();
        ?>
        <div class="callout_section_tetris"></div>
    </div>

<?php
get_footer();
