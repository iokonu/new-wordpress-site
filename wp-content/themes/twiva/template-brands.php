<?php
/**
 * The main template file
 * Template Name: For Brands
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
                        <ul class="for_brands_stats">
                            <?php if ( get_field('brand_and_agency_1st_title') ) : ?>
                                <li>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_1st_title'); ?></div>
                                    <div class="for_brands_stats_number"><?php the_field('brand_and_agency_1st_desc'); ?></div>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_1st_footer'); ?></div>
                                </li>
                            <?php endif; ?>

                            <?php if ( get_field('brand_and_agency_2nd_title') ) : ?>
                                <li>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_2nd_title'); ?></div>
                                    <div class="for_brands_stats_number"><?php the_field('brand_and_agency_2nd_desc'); ?></div>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_2nd_footer'); ?></div>
                                </li>
                            <?php endif; ?>

                            <?php if ( get_field('brand_and_agency_3rd_title') ) : ?>
                                <li>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_3rd_title'); ?></div>
                                    <div class="for_brands_stats_number"><?php the_field('brand_and_agency_3rd_desc'); ?></div>
                                    <div class="for_brands_stats_metric"><?php the_field('brand_and_agency_3rd_footer'); ?></div>
                                </li>
                            <?php endif; ?>
                        </ul>
                        <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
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
                    'terms'    => 'for-brands-page-intro',
                )
            )
        );

        $why_loop = new WP_Query( $why_args );

        if ( $why_loop->have_posts() ): ?>
            <section class="section parallax_creative_box">
                <div class="wrap">
                    <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                        <h2 class="section_subtitle"><?php the_title(); ?></h2>
                        <h3 class="section_title"><?php echo strip_tags(get_the_content()); ?></h3>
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
            'terms'    => 'for-brands-and-agencies',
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
                        <?php echo wp_strip_all_tags(get_the_content()); ?>
                    </div>
                </div>
            <?php endwhile; ?>
            </div>
        </section>
<?php endif; wp_reset_postdata(); ?>



        <?php
        $why_args = array(
            'post_type' => 'portfolio',
            'tax_query' => array(
                array(
                    'taxonomy' => 'portfolio_category',
                    'field'    => 'slug',
                    'terms'    => 'for-brands',
                )
            )
        );
        $why_loop = new WP_Query($why_args);

        if ( $why_loop->have_posts() ): ?>
            <section class="section parallax_creative_box">
                <div class="wrap">
                    <h2 class="section_title">From Partnership to Proven Impact</h2>
                    <h3 class="section_subtitle">Explore how leading brands are achieving unprecedented growth with Twiva.</h3>
                </div>
            </section>
            <section class="case_study">
                <div class="wrap">
                    <div class="accordion" id="caseStudyAccordion">
                        <?php
                        $i = 0;
                        while ( $why_loop->have_posts() ) : $why_loop->the_post();
                            $slug = get_post_field('post_name', get_the_ID());
                            $is_first = ($i === 0);
                            ?>

                            <div class="case_study_item">
                                <div class="case_study_item_header <?php echo $is_first ? '' : 'collapsed'; ?>"
                                     data-toggle="collapse"
                                     data-target="#<?php echo $slug; ?>"
                                     aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                     aria-controls="<?php echo $slug; ?>">
                                    <div>
                                        <h4><?php echo wp_strip_all_tags( get_the_content() ); ?></h4>
                                        <p><?php the_title(); ?></p>
                                    </div>
                                </div>
                                <div id="<?php echo $slug; ?>"
                                     class="collapse <?php echo $is_first ? 'show' : ''; ?>"
                                     aria-labelledby="<?php echo $slug; ?>"
                                     data-parent="#caseStudyAccordion">
                                    <div class="case_study_item_body">
                                        <div class="case_study_item_body_grid">
                                            <div class="case_study_item_body_grid_left">
                                                <?php if ( get_field('metric_one') ) : ?>
                                                    <div class="case_study_item_body_grid_left_col">
                                                        <?php the_field('metric_one'); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ( get_field('metric_two') ) : ?>
                                                    <div class="case_study_item_body_grid_left_col">
                                                        <?php the_field('metric_two'); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ( get_field('metric_three') ) : ?>
                                                    <div class="case_study_item_body_grid_left_col">
                                                        <?php the_field('metric_three'); ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ( get_field('metric_four') ) : ?>
                                                    <div class="case_study_item_body_grid_left_col">
                                                        <?php the_field('metric_four'); ?>
                                                    </div>
                                                <?php endif; ?>

                                            </div>
                                            <div class="case_study_item_body_grid_right">
                                                <?php if ( get_field('the_challenge') ) : ?>
                                                    <div class="case_study_item_body_grid_right_col">
                                                        <h4>The Challenge:</h4>
                                                        <p><?php the_field('the_challenge'); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if ( get_field('twiva_solution') ) : ?>
                                                    <div class="case_study_item_body_grid_right_col">
                                                        <h4>The Twiva Solution:</h4>
                                                        <p><?php the_field('twiva_solution'); ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <?php if ( get_field('the_outcome') ) : ?>
                                            <div class="case_study_item_body_summary">
                                                <?php the_field('the_outcome'); ?>
                                            </div>
                                        <?php endif; ?>


                                    </div>
                                </div>

                            </div>

                            <?php $i++; endwhile; ?>

                    </div>
                </div>
            </section>
        <?php endif; ?>

        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_title">Leaders Fuelling the Future</h2>
                <h3 class="section_subtitle">Align your ambition with the market's most definitive leaders. All trusting Twiva's engine for measurable ROI and strategic scale.</h3>
            </div>
            <div class="logo_section">
                <?php
                $why_args = array(
                    'post_type' => 'clients',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'clients_category',
                            'field'    => 'slug',
                            'terms'    => 'primary-clients',
                        )
                    )
                );
                $why_loop = new WP_Query($why_args);

                if ( $why_loop->have_posts() ): ?>
                    <div class="logo_section_row left-scroll">
                        <div class="logo_section_track">
                            <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>" />
                            <?php endwhile;?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                $why_args = array(
                    'post_type' => 'clients',
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'clients_category',
                            'field'    => 'slug',
                            'terms'    => 'secondary-clients',
                        )
                    )
                );
                $why_loop = new WP_Query($why_args);

                if ( $why_loop->have_posts() ): ?>
                        <div class="logo_section_row right-scroll">
                            <div class="logo_section_track">
                                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                                    <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>" />
                                <?php endwhile;?>
                            </div>
                        </div>
                <?php endif; ?>
            <div>
        </section>



        <?php
        $why_args = array(
            'post_type'      => 'callout_banners',
            'posts_per_page' => 1,
            'tax_query'      => array(
                array(
                    'taxonomy' => 'callout_category',
                    'field'    => 'slug',
                    'terms'    => 'for-brands',
                ),
            ),
        );

        $why_loop = new WP_Query($why_args);

        if ($why_loop->have_posts()) :
            while ($why_loop->have_posts()) : $why_loop->the_post(); ?>

                <section class="callout_section">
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
