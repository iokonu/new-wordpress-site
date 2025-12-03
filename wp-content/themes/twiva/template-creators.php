<?php
/**
 * The main template file
 * Template Name: For Creators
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
    <div class="for_creator">
        <div class="hero_banner">
            <div class="hero_banner_item" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
                <div class="wrap">
                    <h1 class="hero_banner_item_title"><?php the_title() ?></h1>
                    <div class="hero_banner_item_excerpt">
                        <?php the_content(); ?>
                        <a href="https://twiva.com/login" class="primary_cta"><span>Join The Twiva Community</span></a>
                    </div>

                </div>
            </div>
    </div>
        <section class="section parallax_creative_box">
            <div class="wrap">
                <h2 class="section_subtitle">Your Journey to a Limitless Career Starts Here.</h2>
                <h3 class="section_title">Our Tools And Support Systems Empower You At Every Stage.</h3>
            </div>
        </section>
        <div class="home_page_segments">
            <div class="wrap">
                <ul class="segments_nav">
                    <li><a href="#learn" class="active">Learn</a></li>
                    <li><a href="#earn">Earn</a></li>
                    <li><a href="#grow">Grow</a></li>
                </ul>
            </div>
            <div id="learn" class="for_creator_learn">
                <div class="wrap">
                    <div class="parallax_grid">
                        <div class="letter_sticker"></div>
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/great-creators-are-made-not-born.png" alt="">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title">Great creators are made, not born.</h4>
                            <p class="parallax_grid_content_excerpt">
                                Twiva Academy is your dedicated space to master new skills, unlock advanced strategies, and accelerate your journey from passionate creator to respected professional.
                            </p>
<!--                            <a href="" class="inline_link">Explore Twiva Academy</a>-->
                        </div>
                    </div>
                </div>
            </div>
            <div id="earn" class="for_creator_earn">
                <div class="wrap">
                    <div class="parallax_grid">
                        <div class="letter_sticker"></div>
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/Turn-Your-Influence-Into-Your-Income.png" alt="">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title">Turn Your Influence Into Your Income</h4>
                            <p class="parallax_grid_content_excerpt">
                                Get matched with premium brand campaigns and launch your own social storefront to sell products, earn affiliate commissions, and create multiple revenue streams from your content
                            </p>
<!--                            <a href="" class="inline_link">Explore Twiva Influence</a>-->
                        </div>
                    </div>
                </div>
            </div>
            <div id="grow" class="for_creator_grow">
                <div class="wrap">
                    <div class="parallax_grid">
                        <div class="letter_sticker"></div>
                        <div class="parallax_grid_image">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/Secure-Your-Financial-Future.png" alt="">
                        </div>
                        <div class="parallax_grid_content">
                            <h4 class="parallax_grid_content_title">Secure Your Financial Future</h4>
                            <p class="parallax_grid_content_excerpt">
                                Twiva Pay is your financial partner, designed to protect your earnings, maximize your income, and unlock opportunities that let you invest in your career.
                            </p>
<!--                            <a href="" class="inline_link">Explore Twiva Pay</a>-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <section class="testimonials">
            <div class="wrap">
                <h2 class="section_title">Real Stories, Real Success.</h2>
                <h3 class="section_subtitle">Don't just take our word for it. Meet the creators building thriving careers and shaping Africa's digital economy with Twiva.</h3>
            </div>
            <div class="testimonial_slider">
                <div class="testimonial_slider_card">
                    <p>
                        I had a very nice experience with Twiva platform, it has helped me enhance my knowledge and awareness as a creator through trainings tailored every Tuesdays and Thursdays. Most important to note, Twiva connected me with brands as campaigns, increasing income and strengthening my skills as a Creator.
                    </p>
                    <div class="testimonial_slider_card_name">Maurice Obuya</div>
                </div>
                <div class="testimonial_slider_card">
                    <p>
                        Being part of Twiva has been an incredible 1 year 3 months journey of growth, learning, and opportunity. Overall, Twiva has not only helped me monetize my influence but has also shaped me into a more skilled, confident, and goal-driven digital marketer. I’m proud to be part of this community that empowers young people to turn their passion into income.
                    </p>
                    <div class="testimonial_slider_card_name">Esther Kangethe</div>
                </div>
                <div class="testimonial_slider_card">
                    <p>
                        I knew about Twiva via Instagram. My experience with Twiva has been one of a kind. I've got to learn skills in marketing, content creation and networking. My highlights include the fact that Twiva links influencers with brands to work with. I'm also glad that via Twiva, I'm able to increase my income as a reseller.
                    </p>
                    <div class="testimonial_slider_card_name">Michael Oduor</div>
                </div>
                <div class="testimonial_slider_card">
                    <p>
                        Twiva has helped me grow as a content creator, digital marketer, and businessperson. I’d definitely recommend it to anyone who wants to turn their influence into real value. I’ve also learned how to create more impactful, brand driven content a skill that’s helped me grow my online presence and attract even more opportunities.
                    </p>
                    <div class="testimonial_slider_card_name">Dickson Murage</div>
                </div>
                <div class="testimonial_slider_card">
                    <p>
                        My experience with Twiva has been great, I've learned to create an eShop, add products and resell, I've acquired basic digital marketing skills that has enabled me to work with several brands like Deed Technologies, Fragrance Kenya,Armco and Zentech Electronics.This has made me increase my income apart from the commission from reselling products.
                    </p>
                    <div class="testimonial_slider_card_name">Mercyline Nekesa Wamwana </div>
                </div>
                <div class="testimonial_slider_card">
                    <p>
                        My experience working with Twiva has been awesome. I recall a campaign we did in February about mental health and it not only helped me but also my friends and family who were around me.
                    </p>
                    <div class="testimonial_slider_card_name">Adika Lwegado</div>
                </div>
            </div>
        </section>
        <section class="callout_section">
            <div class="wrap">
                <h3 class="section_title">Ready To Turn Your Creativity Into Your Career?</h3>
                <p class="section_excerpt">You're not just signing up for a platform—you're joining a movement. Become part of Africa's most powerful creator ecosystem.</p>
                <div class="callout_section_cta">
                    <a href="https://twiva.com/login" class="primary_cta"><span>Join the Community</span></a>
                </div>
            </div>
        </section>
        <div class="callout_section_tetris"></div>
    </div>


<?php
get_footer();
