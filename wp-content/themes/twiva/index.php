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
        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_subtitle">The Creative Toolbox</h2>
                <h3 class="section_title">Everything you need to build, monetise, and grow your audience.</h3>
            </div>
        </section>
        <div class="custom-screen-v parallax_twiva_commerce">
           <div class="wrap">
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-commerce.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <div class="parallax_grid_content_logo"> <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-commerce.svg" alt=""></div>
                        <h4 class="parallax_grid_content_title">Open Your Social Storefront</h4>
                        <p class="parallax_grid_content_excerpt">Sell products directly to your audience with your own customisable digital store, affiliate programs, and stoppable content.</p>
                        <a href="" class="inline_link">Discover Twiva Commerce</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="custom-screen-v parallax_twiva_influence">
            <div class="wrap">
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-influence.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <div class="parallax_grid_content_logo"> <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-influence-logo.svg" alt=""></div>
                        <h4 class="parallax_grid_content_title">Find Brand Deals That Fit Your Voice.</h4>
                        <p class="parallax_grid_content_excerpt">Our smart-matching technology ensures you collaborate on projects you truly love, building your portfolio and your income.</p>
                        <a href="" class="inline_link">Discover Twiva Influence</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="custom-screen-v parallax_twiva_pay">
            <div class="wrap">
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-pay.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <div class="parallax_grid_content_logo"> <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-pay-logo.svg" alt=""></div>
                        <h4 class="parallax_grid_content_title">Get Paid Faster, Keep More.</h4>
                        <p class="parallax_grid_content_excerpt">Enjoy instant, secure payouts, track your earnings, and unlock exclusive financial products like tax optimization and credit—all designed for the creator economy.</p>
                        <a href="" class="inline_link">Discover Twiva Pay</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="custom-screen-v parallax_twiva_academy">
            <div class="wrap">
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-academy.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <div class="parallax_grid_content_logo"> <img src="<?php echo get_template_directory_uri(); ?>/images/twiva-academy-logo.svg" alt=""></div>
                        <h4 class="parallax_grid_content_title">Go Pro, Not Slow.</h4>
                        <p class="parallax_grid_content_excerpt">Master your craft with courses designed by top creators and industry experts. Learn content strategy, branding, monetization, and more to build a sustainable career.</p>
                        <a href="" class="inline_link">Discover Twiva Academy</a>
                    </div>
                </div>
            </div>
        </div>
        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_subtitle">Powering Every Side of the Creator Economy</h2>
                <h3 class="section_title">Whether you're creating content, building a brand, or managing campaigns, we're here to fuel your success.</h3>
            </div>
        </section>
        <div class="home_page_segments">
            <div class="wrap">
                <ul class="about_nav">
                    <li><a href="#for-creators" class="active">For Creators</a></li>
                    <li><a href="#for-brands">For Brands & Agencies</a></li>
                </ul>
            </div>
            <div id="for-creators" class="home_page_creators">
                <div class="wrap">
                    <div class="parallax_grid">
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/for-creators.png" alt="">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title">Create Brilliantly, Earn Wisely</h4>
                            <p class="parallax_grid_content_excerpt">
                                Master your craft with courses designed by top creators and industry experts. Learn content strategy, branding, monetization, and more to build a sustainable career.
                            </p>
                            <a href="" class="inline_link">Learn More</a>
                        </div>
                    </div>
                    <div class="callout_section">
                        <h3 class="section_title">Ready to Make Your Creativity Work for You?</h3>
                        <p class="section_excerpt">Join thousands of creators already growing with Twiva.</p>
                        <div class="callout_section_cta">
                            <a href="" class="primary_cta">Join As A Creator</a>
                        </div>
                    </div>
                </div>
            </div>
            <div id="for-brands" class="home_page_brands">
                <div class="wrap">
                    <div class="parallax_grid">
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/for-brands.png" alt="">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title">Skip the chaos. Control the outcome.</h4>
                            <div class="parallax_grid_content_wysiwyg">
                                <p>
                                    Our platform manages the entire process, from finding the perfect creator match to delivering clear performance data.
                                </p>
                            </div>
                            <a href="" class="inline_link">Learn More</a>
                        </div>
                    </div>
                    <div class="callout_section">
                        <h3 class="section_title">Move Beyond Vanity Metrics To Achieve Real ROI.</h3>
                        <p class="section_excerpt">Get cutting-edge influencer marketing and social commerce solutions for your brand.</p>
                        <div class="callout_section_cta">
                            <a href="" class="primary_cta">Sign Up</a>
                            <a href="" class="primary_cta">Book A Demo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="callout_section_tetris"></div>
<!--    <div class="segments">-->
<!--        <div class="wrap">-->
<!--            <ul class="segments_tabs nav" id="segmentTab" role="tablist">-->
<!--                <li class="nav-item" role="presentation">-->
<!--                    <a class="nav-link active"-->
<!--                       id="creators-tab"-->
<!--                       data-toggle="tab"-->
<!--                       href="#creators"-->
<!--                       role="tab"-->
<!--                       aria-controls="creators"-->
<!--                       aria-selected="true">-->
<!--                        For Creators-->
<!--                    </a>-->
<!--                </li>-->
<!---->
<!--                <li class="nav-item" role="presentation">-->
<!--                    <a class="nav-link"-->
<!--                       id="brands-tab"-->
<!--                       data-toggle="tab"-->
<!--                       href="#brands"-->
<!--                       role="tab"-->
<!--                       aria-controls="brands"-->
<!--                       aria-selected="false">-->
<!--                        For Brands & Agencies-->
<!--                    </a>-->
<!--                </li>-->
<!--            </ul>-->
<!--            <div class="segments_tab_content tab-content" id="segmentTabContent">-->
<!--                <div class="tab-pane fade show active"-->
<!--                     id="creators"-->
<!--                     role="tabpanel"-->
<!--                     aria-labelledby="creators-tab">-->
<!--                    <div class="parallax_grid">-->
<!--                        <div class="parallax_grid_image">-->
<!--                            <img src="--><?php //echo get_template_directory_uri(); ?><!--/images/for-creators.png" alt="">-->
<!--                        </div>-->
<!--                        <div class="parallax_grid_content">-->
<!--                            <h4 class="parallax_grid_content_title">Create Brilliantly, Earn Wisely</h4>-->
<!--                            <p class="parallax_grid_content_excerpt">Master your craft with courses designed by top creators and industry experts. Learn content strategy, branding, monetization, and more to build a sustainable career.</p>-->
<!--                            <a href="" class="inline_link">Learn More</a>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="callout_section">-->
<!--                        <h3 class="section_title">Ready to Make Your Content Work for You?</h3>-->
<!--                        <p class="section_excerpt">Join thousands of creators already growing with Twiva.</p>-->
<!--                        <a href="" class="primary_cta">Join As A Creator</a>-->
<!--                    </div>-->
<!--                </div>-->
<!--                <div class="tab-pane fade"-->
<!--                     id="brands"-->
<!--                     role="tabpanel"-->
<!--                     aria-labelledby="brands-tab">-->
<!--                    <div class="parallax_grid">-->
<!--                        <div class="parallax_grid_image">-->
<!--                            <img src="--><?php //echo get_template_directory_uri(); ?><!--/images/for-brands.png" alt="">-->
<!--                        </div>-->
<!--                        <div class="parallax_grid_content">-->
<!--                            <h4 class="parallax_grid_content_title">Skip the chaos. Control the outcome.</h4>-->
<!--                            <p class="parallax_grid_content_excerpt">Our platform manages the entire process, from finding the perfect creator match to delivering clear performance data. </p>-->
<!--                            <a href="" class="inline_link">Learn More</a>-->
<!--                        </div>-->
<!--                    </div>-->

<!--                </div>-->
<!---->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->

<!--    <main id="main-content">-->
<!--        --><?php
//    while ( have_posts() ) : the_post();
//        the_content();
//    endwhile;
//    ?>
<!--    </main>-->
<?php
get_footer();
