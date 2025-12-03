<?php
/**
 * Template Name: About Us
 * @package Twiva
 */

get_header();
?>
<div class="about_page">

    <div class="about_sections">
        <div class="wrap">
            <ul class="about_nav">
                <li><a href="#our-story" class="active">Our Story</a></li>
                <li><a href="#our-mission">Our Mission & Vision</a></li>
                <li><a href="#our-partners">Our Partners</a></li>
                <li><a href="#our-values">Our Values</a></li>
            </ul>
        </div>
        <div id="our-story" class="about_page_story">
            <div class="wrap">

                <div class="parallax_grid">
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/our-story.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">Welcome to the creator revolution </h4>
                        <div class="parallax_grid_content_wysiwyg">
                            <p>
                                Twiva is the only creator-first ecosystem built to turn creativity into lasting value powered by technology, fuelled by community, and designed for the long game.
                            </p>
                            <p>
                                We don’t just connect creators to opportunities; we equip them with the tools, networks, and financial infrastructure to learn, earn, grow, and scale.
                            </p>
                            <p>
                                From skills t hat sharpen their craft to technology t hat powers t heir next move, Twiva creates the conditions for influence to become impact.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="our-mission" class="about_page_mission">
            <div class="wrap">
                <div class="mission_grid">
                    <div class="mission_sticker"></div>
                    <div class="mission_grid_col">
                        <div class="mission_grid_col_icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/vision.svg" alt="">
                        </div>
                        <h4>Our Vision</h4>
                        <p>
                            To unlock lasting value at every stage of the creator journey, building a trusted, tech-enabled ecosystem where creators, brands, and agencies thrive together
                        </p>
                    </div>
                    <div class="mission_grid_col">
                        <div class="mission_grid_col_icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/mission.svg" alt="">
                        </div>
                        <h4>Our Mission</h4>
                        <p>
                            To empower creators with enduring access to opportunities, tools, and support that help them grow, scale, and build lasting success
                        </p>
                    </div>
                    <div class="mission_grid_col">
                        <div class="mission_grid_col_icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/compass.svg" alt="">
                        </div>
                        <h4>Our Core Purpose</h4>
                        <p>
                            Twiva exists to unlock the true value of the creator economy, empowering creators with a connected ecosystem and full stack of support to build sustainable growth
                        </p>
                    </div>
                    <div class="mission_grid_col">
                        <div class="mission_grid_col_icon">
                            <img src="<?php echo get_template_directory_uri(); ?>/images/target.svg" alt="">
                        </div>
                        <h4>Our BHAG (Big Hairy Audacious Goal)</h4>
                        <p>
                            Achieve $50 million in annual recurring revenue by 2030 by empowering over 50,000 brands with market access and enabling 1,000,000 online creator entrepreneurs.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div id="our-partners" class="about_page_partners">
            <div class="wrap">
                <div class="accordion" id="partnersAccordion">
                    <div class="partners_sticker"></div>
                    <div class="accordion_item">
                        <h4 class="accordion_item_header" data-toggle="collapse" data-target="#strategicPartners" aria-expanded="true" aria-controls="strategicPartners">
                            Strategic Partners
                        </h4>
                        <div id="strategicPartners" class="accordion-collapse collapse show" aria-labelledby="strategicPartners" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/safaricom.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/microsoft.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/aliexpress.svg" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#impactInvestors" aria-expanded="true" aria-controls="impactInvestors">
                            Impact Investors
                        </h4>
                        <div id="impactInvestors" class="accordion-collapse collapse" aria-labelledby="impactInvestors" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/CFYE.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/mastercard.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/foreign-commonwealth.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/KCJF.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/world-bank.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/giz.png" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#institutionalInvestors" aria-expanded="true" aria-controls="institutionalInvestors">
                            Institutional Investors
                        </h4>
                        <div id="institutionalInvestors" class="accordion-collapse collapse" aria-labelledby="institutionalInvestors" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/frontend.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/kua-ventures.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/sony.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/engenesis.svg" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#programsAccelerators" aria-expanded="true" aria-controls="programsAccelerators">
                            Programs Accelerators
                        </h4>
                        <div id="programsAccelerators" class="accordion-collapse collapse" aria-labelledby="programsAccelerators" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/visa-accelerator-program.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/d4d.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/ESP.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/Haus.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/estdev.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/spark-accelerator.png" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>


                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#paymentGateways" aria-expanded="true" aria-controls="paymentGateways">
                            Payment Gateways
                        </h4>
                        <div id="paymentGateways" class="accordion-collapse collapse" aria-labelledby="paymentGateways" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/mpesa.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/flutterwave.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/spotit.svg" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/pesapal.svg" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#logisticFulfilment" aria-expanded="true" aria-controls="logisticFulfilment">
                            Logistics & Fulfilment
                        </h4>
                        <div id="logisticFulfilment" class="accordion-collapse collapse" aria-labelledby="logisticFulfilment" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/g4s.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/ebee.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/sga.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/fargo.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/standard.png" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion_item">
                        <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#financialInstitutions" aria-expanded="true" aria-controls="financialInstitutions">
                            Financial Institutions
                        </h4>
                        <div id="financialInstitutions" class="accordion-collapse collapse" aria-labelledby="financialInstitutions" data-parent="#partnersAccordion">
                            <div class="accordion_item_body">
                                <ul class="partner_logo">
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/equity.png" alt=""></li>
                                    <li><img src="<?php echo get_template_directory_uri(); ?>/images/partners/DTB.png" alt=""></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div id="our-values" class="about_page_values">
            <div class="wrap">
                <div class="parallax_grid">
                    <div class="values_sticker"></div>
                    <div class="parallax_grid_image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/our-values.png" alt="">
                    </div>
                    <div class="parallax_grid_content">
                        <h4 class="parallax_grid_content_title">We Are a Dolphin, This Is How We Show Up</h4>
                        <div class="values_slider">
                            <div class="values_slider_item">
                                <div class="values_slider_item_header">
                                    <div class="values_slider_item_header_icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/wings.svg" alt="">
                                    </div>
                                    <div class="values_slider_item_header_content">
                                        <h4>The Caretaker</h4>
                                        <p>Customer Centricity:</p>
                                    </div>
                                </div>
                                <div class="values_slider_item_content">
                                    <h4>Dolphins aren't just crowd-pleasers; they're caretakers. </h4>
                                    <p>
                                        Known for their protective instincts, they guide swimmers to safety and alert people to danger. At Twiva, we carry the same instinct for care.
                                    </p>
                                    <p>
                                        We're deeply committed to the success of our creators and brands—going beyond the surface to delight, support, and empower our community at every turn.
                                    </p>
                                </div>
                            </div>
                            <div class="values_slider_item">
                                <div class="values_slider_item_header">
                                    <div class="values_slider_item_header_icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/wings.svg" alt="">
                                    </div>
                                    <div class="values_slider_item_header_content">
                                        <h4>The Caretaker</h4>
                                        <p>Customer Centricity:</p>
                                    </div>
                                </div>
                                <div class="values_slider_item_content">
                                    <h4>Dolphins aren't just crowd-pleasers; they're caretakers. </h4>
                                    <p>
                                        Known for their protective instincts, they guide swimmers to safety and alert people to danger. At Twiva, we carry the same instinct for care.
                                    </p>
                                    <p>
                                        We're deeply committed to the success of our creators and brands—going beyond the surface to delight, support, and empower our community at every turn.
                                    </p>
                                </div>
                            </div>
                            <div class="values_slider_item">
                                <div class="values_slider_item_header">
                                    <div class="values_slider_item_header_icon">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/wings.svg" alt="">
                                    </div>
                                    <div class="values_slider_item_header_content">
                                        <h4>The Caretaker</h4>
                                        <p>Customer Centricity:</p>
                                    </div>
                                </div>
                                <div class="values_slider_item_content">
                                    <h4>Dolphins aren't just crowd-pleasers; they're caretakers. </h4>
                                    <p>
                                        Known for their protective instincts, they guide swimmers to safety and alert people to danger. At Twiva, we carry the same instinct for care.
                                    </p>
                                    <p>
                                        We're deeply committed to the success of our creators and brands—going beyond the surface to delight, support, and empower our community at every turn.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section callout_section">
        <div class="wrap">
            <h3 class="section_title">Join the Pod. Where We Move with Purpose, Not Just Pace.</h3>
            <p class="section_excerpt">Explore open roles and build what's next.</p>
            <a href="https://www.linkedin.com/company/twiva/" target="_blank" class="primary_cta"><span>Join The Team</span></a>
        </div>
    </div>
    <div class="callout_section_tetris"></div>

</div>
<?php
get_footer();
