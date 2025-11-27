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
                            <li>
                                <div class="for_brands_stats_metric">Upto</div>
                                <div class="for_brands_stats_number">4.5X</div>
                                <div class="for_brands_stats_metric">ROI</div>
                            </li>
                            <li>
                                <div class="for_brands_stats_metric">Over</div>
                                <div class="for_brands_stats_number">70,000</div>
                                <div class="for_brands_stats_metric">Creators Available</div>
                            </li>
                            <li>
                                <div class="for_brands_stats_metric">Over</div>
                                <div class="for_brands_stats_number">1,200</div>
                                <div class="for_brands_stats_metric">Campaigns Managed</div>
                            </li>
                        </ul>
                        <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
                    </div>

                </div>
            </div>
    </div>
        <section class="section parallax_creative_box">
            <div class="wrap">
                <h3 class="section_title">We don't just run campaigns; we provide a predictive growth engine.</h3>
            </div>
        </section>

        <section class="section_growth_engine">
            <div class="wrap">
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/seamless-influencer-discovery.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Seamless Influencer Discovery</h4>
                        <p class="parallax_grid_content_excerpt">
                            Twiva Influence grants instant access to Africa's largest, most diverse network of high-performing creators vetted and segmented for authentic reach.
                        </p>
                    </div>
                </div>
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/digital-contract-management.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Digital Contract Management</h4>
                        <p class="parallax_grid_content_excerpt">
                            Manage the entire signing process seamlessly with your creators, ensuring full transparency and zero legal headaches.
                        </p>
                    </div>
                </div>
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/realtime-performance-tracking.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Real-Time Performance Tracking</h4>
                        <p class="parallax_grid_content_excerpt">
                            Our integrated dashboard provides real-time sales velocity, creator performance metrics, and audience sentiment—giving you the intelligence to optimize campaigns instantly, not retrospectively.
                        </p>
                    </div>
                </div>
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/cohesive-campaign-mission.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Your Campaigns, Cohesive & On-Mission</h4>
                        <p class="parallax_grid_content_excerpt">
                            From creator briefings and content coordination to centralized communication, we ensure every piece of your campaign works in harmony, delivered on time and on brand.
                        </p>
                    </div>
                </div>
                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/campaign-lpo-financing.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Campaign LPO Financing</h4>
                        <p class="parallax_grid_content_excerpt">
                            Unlock your marketing potential without tying up capital. Our flexible LPO financing covers campaign costs with terms up to 90 days, so you can scale your influencer efforts and pay later.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_title">From Partnership to Proven Impact</h2>
                <h3 class="section_subtitle">Explore how leading brands are achieving unprecedented growth with Twiva.</h3>
            </div>
        </section>

        <section class="case_study">
            <div class="wrap">
                <div class="case_study_item">
                    <div class="case_study_item_header">
                        <div class="case_study_item_header_left">
                            <div>
                                <h4>Rebranding a Traditional Industry for a Younger Audience</h4>
                                <p>ICEA LION</p>
                            </div>
                        </div>
                        <div class="case_study_item_header_right">
                            <a href="" class="view_more_btn">View More</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_title">Leaders Fuelling the Future</h2>
                <h3 class="section_subtitle">Align your ambition with the market's most definitive leaders. All trusting Twiva's engine for measurable ROI and strategic scale.</h3>
            </div>
            <div class="logo_section">
                <div class="logo_section_row left-scroll">
                    <div class="logo_section_track">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/bolt.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/cocacola.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/hotpoint.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/icea-lion.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kam.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kapa-oil.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kepsa.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kra.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/mediamax.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/odi.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ramtons.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/sarit.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/sollatek.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/taptap.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/unhcr.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/wfp.png" />
                    </div>
                </div>
                <div class="logo_section_row right-scroll">
                    <div class="logo_section_track">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ajira.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/alliance-media.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/arizonta-university.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/bic.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/dstv.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/equity.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/happybox.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/honda.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/lg.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/odi.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/masoko.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ministry-of-env.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/novartis.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ola.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/total.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/viya.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/wingi.png" />
                    </div>
                </div>
            </div>
        </section>


        <section class="callout_section">
            <div class="wrap">
                <h3 class="section_title">Proof is Not Optional</h3>
                <p class="section_excerpt">Unlock the Master Strategy. Demand Audited Success.</p>
                <div class="callout_section_cta">
                    <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
                    <a href="" class="primary_cta"><span>Reach Out</span></a>
                </div>
            </div>
        </section>
        <div class="callout_section_tetris"></div>
    </div>



<!--    <main id="main-content">-->
<!--        --><?php
//    while ( have_posts() ) : the_post();
//        the_content();
//    endwhile;
//    ?>
<!--    </main>-->
<?php
get_footer();
