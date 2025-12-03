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
                <div class="accordion" id="caseStudyAccordion">
                    <div class="case_study_item">
                        <div class="case_study_item_header"  data-toggle="collapse" data-target="#caseStudy1" aria-expanded="true" aria-controls="caseStudy1">
                            <div>
                                <h4>Rebranding a Traditional Industry for a Younger Audience</h4>
                                <p>ICEA LION</p>
                            </div>
                        </div>
                        <div id="caseStudy1" class="collapse show" aria-labelledby="caseStudy1" data-parent="#caseStudyAccordion">
                            <div class="case_study_item_body">
                                <div class="case_study_item_body_grid">
                                    <div class="case_study_item_body_grid_left">
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>272K</h4>
                                            <p>Unique Users Reached</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>152K</h4>
                                            <p>Overall Impressions</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>18K+</h4>
                                            <p>Inspired Engagements</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <p>Successfully positioned ICEA LION as a bold, forward-thinking brand for the next generation.</p>
                                        </div>
                                    </div>

                                    <div class="case_study_item_body_grid_right">
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Challenge:</h4>
                                            <p>Shake up the financial services space by breaking free from the stiff, traditional tone of insurance marketing and connect with a younger, digitally native audience.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Twiva Solution:</h4>
                                            <p>A youth-targeted campaign blending hype with heart. We leveraged a mega-influencer as a magnetic cultural voice, supported by a trusted financial educator. Together, they turned future planning into a relatable lifestyle conversation.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="case_study_item_body_summary">
                                    "Twiva helped us humanize our brand and start a genuine conversation about the future with an audience we had previously struggled to reach."
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="case_study_item">
                        <h4 class="case_study_item_header collapsed" data-toggle="collapse" data-target="#caseStudy2" aria-expanded="true" aria-controls="caseStudy2">
                            <div>
                                <h4>Driving Mass Awareness for a New Product</h4>
                                <p>Safaricom</p>
                            </div>
                        </h4>
                        <div id="caseStudy2" class="collapse" aria-labelledby="caseStudy2" data-parent="#caseStudyAccordion">
                            <div class="case_study_item_body">
                                <div class="case_study_item_body_grid">
                                    <div class="case_study_item_body_grid_left">
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>+325% ROI</h4>
                                            <p>On the total campaign investment.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>64% New Creators</h4>
                                            <p>Creators had never worked with Safaricom before, bringing fresh audiences</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>12.5M Impressions</h4>
                                            <p>Generated across social platforms</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>11% Saved</h4>
                                            <p>on campaign costs through Twiva Pay's tax efficiency.</p>
                                        </div>
                                    </div>

                                    <div class="case_study_item_body_grid_right">
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Challenge</h4>
                                            <p>Generate authentic, widespread buzz for a new, youth-focused service, moving beyond traditional advertising to connect with Gen Z and Millennials.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Twiva Solution:</h4>
                                            <p>Twiva’s AI-matchmaking technology identified and onboarded a cohort of 500+ relatable micro-creators across Kenya. We managed the entire campaign, from contracts and creative briefings to seamless payment processing.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="case_study_item_body_summary">
                                    "Twiva enabled us to tap into authentic voices at scale, driving unprecedented reach and engagement for our new product launch."
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="case_study_item">
                        <h4 class="case_study_item_header collapsed" data-toggle="collapse" data-target="#caseStudy3" aria-expanded="true" aria-controls="caseStudy3">
                            <div>
                                <h4>Sparking a Cultural Conversation</h4>
                                <p>Humangle (for the #StatshaRadia Campaign)</p>
                            </div>
                        </h4>
                        <div id="caseStudy3" class="collapse" aria-labelledby="caseStudy3" data-parent="#caseStudyAccordion">
                            <div class="case_study_item_body">
                                <div class="case_study_item_body_grid">
                                    <div class="case_study_item_body_grid_left">
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>140</h4>
                                            <p>No. of influencers engaged</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>19M</h4>
                                            <p>Overall impressions</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>1.8M</h4>
                                            <p>Current No. of unique users reached</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>54K+</h4>
                                            <p>Current No. of inspired engagements</p>
                                        </div>
                                    </div>

                                    <div class="case_study_item_body_grid_right">
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Challenge</h4>
                                            <p>Kenyan masculinity is shifting, with young men navigating tradition and modernity. By engaging relatable role models, we can spark honest, impactful conversations.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Twiva Solution:</h4>
                                            <p>Our approach was twofold: we engaged influential mega and macro creators to spark the conversation and set a powerful cultural tone, then amplified that momentum through a dynamic network of nano creators who brought the message home, embedding it within the everyday lives, circles, and communities where Kenyan men connect, reflect, and speak most freely.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="case_study_item_body_summary">
                                    The campaign went beyond expectations, sparking a shift in how masculinity is
                                    perceived and discussed in Kenya. It wasn’t just about numbers; it was about
                                    creating a cultural shift.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="case_study_item">
                        <h4 class="case_study_item_header collapsed" data-toggle="collapse" data-target="#caseStudy4" aria-expanded="true" aria-controls="caseStudy4">
                            <div>
                                <h4>Rapid Market Entry via Creator-Centric Products</h4>
                                <p>Cameras Africa</p>
                            </div>
                        </h4>
                        <div id="caseStudy4" class="collapse" aria-labelledby="caseStudy4" data-parent="#caseStudyAccordion">
                            <div class="case_study_item_body">
                                <div class="case_study_item_body_grid">
                                    <div class="case_study_item_body_grid_left">
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>+325% ROI</h4>
                                            <p>On the total campaign investment.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>64% New Creators</h4>
                                            <p>Creators had never worked with Safaricom before, bringing fresh audiences</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>12.5M Impressions</h4>
                                            <p>Generated across social platforms</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>11% Saved</h4>
                                            <p>on campaign costs through Twiva Pay's tax efficiency.</p>
                                        </div>
                                    </div>

                                    <div class="case_study_item_body_grid_right">
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Challenge</h4>
                                            <p>Cameras Africa needed to establish rapid traction and generate significant sales following their sign-up on Twiva.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Twiva Solution:</h4>
                                            <p>Cameras Africa's inventory—cameras and related gear—is inherently creator-centric. Creators are the primary users of these products, making them intimately familiar with the features, benefits, and required verbiage for promotion. This organic fit dramatically reduced the barrier to entry and the time needed for creator education. By simply listing their products with fair commissions, the intrinsic alignment with the creator economy drove rapid adoption and promotion.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="case_study_item_body_summary">
                                    "Twiva enabled us to tap into authentic voices at scale, driving unprecedented reach and engagement for our new product launch."
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="case_study_item">
                        <h4 class="case_study_item_header collapsed" data-toggle="collapse" data-target="#caseStudy5" aria-expanded="true" aria-controls="caseStudy5">
                            <div>
                                <h4>Launching a New Platform with Unstoppable Hype</h4>
                                <p>Shabiki.com</p>
                            </div>
                        </h4>
                        <div id="caseStudy5" class="collapse" aria-labelledby="caseStudy5" data-parent="#caseStudyAccordion">
                            <div class="case_study_item_body">
                                <div class="case_study_item_body_grid">
                                    <div class="case_study_item_body_grid_left">
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>280</h4>
                                            <p>No. of influencers engaged</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>102M</h4>
                                            <p>Overall impressions</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>180M</h4>
                                            <p>Current No. of unique users reached</p>
                                        </div>
                                        <div class="case_study_item_body_grid_left_col">
                                            <h4>5K+</h4>
                                            <p>Current No. of inspired engagements</p>
                                        </div>
                                    </div>

                                    <div class="case_study_item_body_grid_right">
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Challenge</h4>
                                            <p>We launched Shabiki.com with a high-impact campaign aimed at Kenya’s mobile-first youth, driving massive awareness, FOMO, and traffic through month-long reach and hype.</p>
                                        </div>
                                        <div class="case_study_item_body_grid_right_col">
                                            <h4>The Twiva Solution:</h4>
                                            <p>We ran a strategic, trend-driven campaign on X (formerly Twitter), activating a network of 280 nano-influencers to create a groundswell of conversation and hype around the launch of Shabiki.com. The rollout was built for virality: we engineered trending moments through coordinated posts, timely hashtag pushes, and smart sequencing that amplified visibility across the platform.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="case_study_item_body_summary">
                                    The result? A campaign that felt organic yet everywhere, cutting through the noise and making Shabiki.com the name on everyone's lips.
                                </div>
                            </div>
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
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/mastercard-foundation.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/WFP.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/KAM.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ICEA.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/Taptap.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/KRA.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/mediamax.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/hotpoint.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/UNHCR.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/odi.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/sollatek.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kepsa.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/kapa-oil-refineries.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ramtons.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/bolt.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/coke.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/sarit.png" />
                    </div>
                </div>
                <div class="logo_section_row right-scroll">
                    <div class="logo_section_track">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ministry-of-environment.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/total.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/arizona-state-university.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/ajira.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/wingi.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/alliance-for-science.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/novartis.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/masoko.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/happybox.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/viya.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/Honda.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/LG.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/OLA.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/Bic.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/DSTV.png" />
                        <img src="<?php echo get_template_directory_uri(); ?>/images/client-logos/equity.png" />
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
                    <a href="<?php echo home_url('/support'); ?>" class="primary_cta"><span>Reach Out</span></a>
                </div>
            </div>
        </section>
        <div class="callout_section_tetris"></div>
    </div>

<?php
get_footer();
