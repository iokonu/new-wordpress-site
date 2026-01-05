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
    <div class="home_page">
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

<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'creative-toolbox',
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
            'terms'    => 'twiva-commerce',
        )
    )
);

$why_loop = new WP_Query( $why_args );
if ( $why_loop->have_posts() ): ?>
        <div class="custom-screen-v parallax_twiva_commerce">
           <div class="wrap">
                <div class="parallax_grid">
              <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="parallax_grid_content">
                        <?php if ( get_field('homepage_highlights_logo') ) : ?>
                            <div class="parallax_grid_content_logo"> <img src="<?php the_field('homepage_highlights_logo'); ?>" alt="<?php the_title(); ?>"></div>
                        <?php endif; ?>

                        <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                        <?php the_content(); ?>
                        <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                            <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                        <?php endif; ?>
                    </div>
            <?php endwhile; ?>
                </div>
            </div>
        </div>

<?php endif; wp_reset_postdata(); ?>

<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'twiva-influence',
        )
    )
);

$why_loop = new WP_Query( $why_args );
if ( $why_loop->have_posts() ): ?>

        <div class="custom-screen-v parallax_twiva_influence">
            <div class="wrap">
                <div class="parallax_grid">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="parallax_grid_content">
                        <?php if ( get_field('homepage_highlights_logo') ) : ?>
                            <div class="parallax_grid_content_logo"> <img src="<?php the_field('homepage_highlights_logo'); ?>" alt="<?php the_title(); ?>"></div>
                        <?php endif; ?>
                        <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                        <?php the_content(); ?>
                        <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                            <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>
<?php endif; wp_reset_postdata(); ?>

<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'twiva-pay',
        )
    )
);

$why_loop = new WP_Query( $why_args );
if ( $why_loop->have_posts() ): ?>
        <div class="custom-screen-v parallax_twiva_pay">
            <div class="wrap">
                <div class="parallax_grid">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="parallax_grid_content">
                        <?php if ( get_field('homepage_highlights_logo') ) : ?>
                            <div class="parallax_grid_content_logo"> <img src="<?php the_field('homepage_highlights_logo'); ?>" alt="<?php the_title(); ?>"></div>
                        <?php endif; ?>
                        <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                        <?php the_content(); ?>
                        <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                            <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>
<?php endif; wp_reset_postdata(); ?>

<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'twiva-academy',
        )
    )
);

$why_loop = new WP_Query( $why_args );
if ( $why_loop->have_posts() ): ?>
        <div class="custom-screen-v parallax_twiva_academy">
            <div class="wrap">
                <div class="parallax_grid">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                    </div>
                    <div class="parallax_grid_content">
                        <?php if ( get_field('homepage_highlights_logo') ) : ?>
                            <div class="parallax_grid_content_logo"> <img src="<?php the_field('homepage_highlights_logo'); ?>" alt="<?php the_title(); ?>"></div>
                        <?php endif; ?>
                        <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                        <?php the_content(); ?>
                        <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                            <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>
<?php endif; wp_reset_postdata(); ?>

<?php
$why_args = array(
    'post_type' => 'homepage_highlights',
    'tax_query' => array(
        array(
            'taxonomy' => 'homepage_category',
            'field'    => 'slug',
            'terms'    => 'creators-economy',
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
<?php endif; wp_reset_postdata(); ?>


        <div class="home_page_segments">
            <div class="wrap">
                <ul class="segments_nav">
                    <li><a href="#for-creators" class="active">For Creators</a></li>
                    <li><a href="#for-brands">For Brands & Agencies</a></li>
                </ul>
            </div>


            <div id="for-creators" class="home_page_creators">
                <div class="wrap">
                    <?php
                    $why_args = array(
                        'post_type' => 'homepage_highlights',
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'homepage_category',
                                'field'    => 'slug',
                                'terms'    => 'for-creators',
                            )
                        )
                    );

                    $why_loop = new WP_Query( $why_args );
                    if ( $why_loop->have_posts() ): ?>
                    <div class="parallax_grid">
                    <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                            <?php the_content(); ?>
                            <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                                <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                    </div>
                    <?php endif; wp_reset_postdata(); ?>

                    <?php
                    $why_args = array(
                        'post_type'      => 'callout_banners',
                        'posts_per_page' => 1, // optional
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'callout_category',
                                'field'    => 'slug',
                                'terms'    => 'for-creators-homepage',
                            ),
                        ),
                    );

                    $why_loop = new WP_Query($why_args);

                    if ($why_loop->have_posts()) :
                        while ($why_loop->have_posts()) : $why_loop->the_post(); ?>

                            <div class="callout_section">
                                <h3 class="section_title"><?php the_title(); ?></h3>
                                <p class="section_excerpt">
                                    <?php echo wp_strip_all_tags(get_the_content()); ?>
                                </p>
                                <div class="callout_section_cta">
                                    <?php if ( get_field('callout_external_link') ) : ?>
                                        <a href="<?php the_field('callout_external_link'); ?>" class="primary_cta">
                                            <span><?php the_field('homepage_highlights_button_text'); ?></span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php endwhile;
                    endif;

                    wp_reset_postdata();
                    ?>
                </div>
            </div>

            <div id="for-brands" class="home_page_brands">
                <div class="wrap">
                    <?php
                    $why_args = array(
                        'post_type' => 'homepage_highlights',
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'homepage_category',
                                'field'    => 'slug',
                                'terms'    => 'for-brands',
                            )
                        )
                    );

                    $why_loop = new WP_Query( $why_args );
                    if ( $why_loop->have_posts() ): ?>
                    <div class="parallax_grid">
                        <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                            <div class="parallax_grid_image">
                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
                            </div>
                            <div class="parallax_grid_content">
                                <h4 class="parallax_grid_content_title"><?php the_title(); ?></h4>
                                <?php the_content(); ?>
                                <?php if ( get_field('homepage_highlights_button_link') ) : ?>
                                    <a href="<?php the_field('homepage_highlights_button_link'); ?>" class="inline_link"><?php the_field('homepage_highlights_button_text'); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; wp_reset_postdata(); ?>

                    <?php
                    $why_args = array(
                        'post_type'      => 'callout_banners',
                        'posts_per_page' => 1, // optional
                        'tax_query'      => array(
                            array(
                                'taxonomy' => 'callout_category',
                                'field'    => 'slug',
                                'terms'    => 'for-brands-homepage',
                            ),
                        ),
                    );

                    $why_loop = new WP_Query($why_args);

                    if ($why_loop->have_posts()) :
                        while ($why_loop->have_posts()) : $why_loop->the_post(); ?>

                            <div class="callout_section">
                                <h3 class="section_title"><?php the_title(); ?></h3>
                                <p class="section_excerpt">
                                    <?php echo wp_strip_all_tags(get_the_content()); ?>
                                </p>
                                <div class="callout_section_cta">
                                    <?php if ( get_field('callout_external_link') ) : ?>
                                        <a href="<?php the_field('callout_external_link'); ?>" class="primary_cta">
                                            <span><?php the_field('homepage_highlights_button_text'); ?></span>
                                        </a>
                                    <?php endif; ?>
                                    <?php if ( get_field('has_book_a_demo') ) : ?>
                                        <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
                                    <?php endif; ?>
                                </div>
                            </div>

                        <?php endwhile;
                    endif;

                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </div>
        <div class="callout_section_tetris"></div>
    </div>

<?php
get_footer();
