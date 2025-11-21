<?php
/**
 * Template Name: Support
 * @package Twiva
 */

get_header();

?>

<div class="inner_page_hero_banner" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
        </div>
    </div>
</div>

<section class="section support_contacts">
    <div class="wrap">
        <div class="support_contacts_grid">
            <div class="support_contacts_grid_form">
                <h3 class="contact_heading">Send Us A Message</h3>
                <form action="">
                    <div class="form_grid">
                        <div class="form_grid_col">
                           <div class="form_group">
                               <label for="purpose" class="form_group_label">Purpose of Reaching Out</label>
                               <div class="styled_select">
                                   <select name="" id="purpose">
                                       <option value="">Book A Demo</option>
                                       <option value="">Lorem Ipsum</option>
                                   </select>
                               </div>
                           </div>
                        </div>
                    </div>
                    <div class="form_grid">
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="name" class="form_group_label">Name<span>*</span></label>
                                <input id="name" type="text" placeholder="Your Name">
                            </div>
                        </div>
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="email" class="form_group_label">Email<span>*</span></label>
                                <input id="email" type="email" placeholder="Your Email">
                            </div>
                        </div>
                    </div>
                    <div class="form_group">
                        <label for="message" class="form_group_label">Message<span>*</span></label>
                        <textarea id="message" placeholder="Your Message..."></textarea>
                    </div>
                    <div class="form_group">
                        <input type="submit" value="Submit">
                    </div>
                </form>
            </div>
            <div class="support_contacts_grid_content">
                <h3 class="contact_heading">Reach Out</h3>
                <p>
                    <a href="tel:+254715819949">+254715819949</a> <br> <a href="mailto:info@twiva.co.ke">info@twiva.co.ke</a>
                </p>
                <ul class="social_icons">
                    <li>
                        <a href="https://www.tiktok.com/@twiva_influence" target="_blank" title="Follow Twiva on TikTok" aria-label="Follow Twiva on TikTok">
                            <svg class="social_icons_svg"><use xlink:href="#tiktok" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/Twiva/" target="_blank" title="Follow Twiva on Facebook" aria-label="Follow Twiva on Facebook">
                            <svg class="social_icons_svg"><use xlink:href="#facebook" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://x.com/Twiva_influence" target="_blank" title="Follow Twiva on X" aria-label="Follow Twiva on X">
                            <svg class="social_icons_svg"><use xlink:href="#twitter" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.instagram.com/twiva_influence" target="_blank" title="Follow Twiva on Instagram" aria-label="Follow Twiva on Instagram">
                            <svg class="social_icons_svg"><use xlink:href="#instagram" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.linkedin.com/company/twiva/" target="_blank" title="Follow Twiva on Linkedin" aria-label="Follow Twiva on Linkedin">
                            <svg class="social_icons_svg"><use xlink:href="#linkedin" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://pinterest.com/Twiva_Influence/" target="_blank" title="Follow Twiva on Pinterest" aria-label="Follow Twiva on Pinterest">
                            <svg class="social_icons_svg"><use xlink:href="#pinterest" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/channel/UC2B-2juL3EjZVaOzreJ9Iow" target="_blank" title="Follow Twiva on Youtube" aria-label="Follow Twiva on Youtube">
                            <svg class="social_icons_svg"><use xlink:href="#youtube" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                        </a>
                    </li>
                </ul>
                <p>
                    Kose Heights, Argwings Kodhek Road,
                    Hurlingham, Nairobi, Kenya Office
                    No. W.3.2B on 3rd Floor
                </p>
                <a href="https://maps.app.goo.gl/xg3WVu8eBEg2eZ577" class="primary_cta" target="_blank"><span>Get Directions</span></a>
            </div>
        </div>
    </div>
</section>

    <section class="section support_faqs">
        <div class="wrap">
            <div class="support_faqs_header">
                <h3 class="section_title">FAQs</h3>
                <div class="support_faqs_header_col">
                    <label for="" class="form_group_label">Select Subject</label>
                    <div class="styled_select">
                        <select name="" id="">
                            <option value="">Twiva Influence</option>
                            <option value="">Twiva Influence</option>
                            <option value="">Twiva Commerce</option>
                            <option value="">General Inquiries</option>
                            <option value="">Twiva Pay</option>
                        </select>
                    </div>
                </div>


            </div>

            <div class="accordion" id="faqsAccordion">
                <div class="accordion_item">
                    <h4 class="accordion_item_header" data-toggle="collapse" data-target="#faq1" aria-expanded="true" aria-controls="faq1">
                        How can I get started as a creator?
                    </h4>
                    <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ol>
                                    <li>Go to <strong>www.twiva.com</strong> or the <b>Twiva App</b></li>
                                    <li>Click on <strong>Start Earning</strong> and sign up as an influencer.</li>
                                    <li>Connect your social media accounts via "connect social media accounts."</li>
                                    <li>Check the <strong>Twiva Community</strong> on the app for campaign updates</li>
                                    <li>Apply to open campaigns posted on the Twiva Community or Twiva Whatsapp Stories.</li>
                                    <li>Set up your <strong>Twiva Wallet</strong> to ensure timely payments for campaigns.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq2" aria-expanded="true" aria-controls="faq2">
                        How do I connect my social media accounts?
                    </h4>
                    <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faq2" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ol>
                                    <li>Login to your <strong>influencer</strong> account on Twiva</li>
                                    <li>Click on <strong>connect social media accounts</strong></li>
                                    <li>Select connect now for the accounts you'd like to link</li>
                                    <li>
                                        <strong>Please Note:</strong> For Facebook, you must first create a <strong>Facebook Page</strong>. Personal Facebook profiles cannot be connected.
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq3" aria-expanded="true" aria-controls="faq3">
                        How does influencer marketing work?
                    </h4>
                    <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faq3" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>Our platform enables brands to: </p>
                                <ul>
                                    <li>Access a database of <strong>50,000+ influencers</strong> to find the best fit.</li>
                                    <li>Seamlessly discover, hire, and manage the right influencers.</li>
                                    <li>Manage the entire process end-to-end within the platform (discovery, negotiations, hiring, and payments).</li>
                                    <li>Receive comprehensive social listening reports after campaigns, providing insights into audience perception and effectiveness.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq4" aria-expanded="true" aria-controls="faq4">
                        What type of influencers do you have on the platform?
                    </h4>
                    <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faq4" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>Twiva has over 50,000 creators across various niches (lifestyle, fashion, food, beauty, tech, fitness, finance, and more). Our segments include:</p>
                                <ul>
                                    <li><strong>Nano-influencers:</strong> 3K – 10K followers</li>
                                    <li><strong>Micro-influencers:</strong> 10K – 50K followers</li>
                                    <li><strong>Mid-tier influencers:</strong> 50K – 500K followers</li>
                                    <li><strong>Macro-influencers:</strong> 500K – 1M followers</li>
                                    <li><strong>Mega-influencers / Celebrities:</strong> 1M+ followers</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq5" aria-expanded="true" aria-controls="faq5">
                        What is commerce?
                    </h4>
                    <div id="faq5" class="accordion-collapse collapse" aria-labelledby="faq5" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>Commerce refers to the buying and selling of products and services online. Twiva Commerce enables brands and creators to market and sell products directly on their social media channels.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq6" aria-expanded="true" aria-controls="faq6">
                        How do I benefit as a creator on Twiva Commerce?
                    </h4>
                    <div id="faq6" class="accordion-collapse collapse" aria-labelledby="faq6" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>Creators gain access to:</p>
                                <ul>
                                    <li><strong>Free commerce store:</strong> Promote products without handling stock or logistics.</li>
                                    <li><strong>Commissions:</strong> Earn from every successful sale made on your Twiva Storefront.</li>
                                    <li><strong>Wide product variety:</strong> Choose from a catalog of products from local and global brands.</li>
                                    <li><strong>Seamless payments & Credit:</strong> Receive timely payouts, build your credit profile, and gain access to invoice financing.</li>
                                    <li><strong>Community & training:</strong> Learn social selling best practices and grow your skills.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq7" aria-expanded="true" aria-controls="faq7">
                        How do I benefit as a merchant?
                    </h4>
                    <div id="faq7" class="accordion-collapse collapse" aria-labelledby="faq7" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>As a merchant, you benefit from: </p>
                                <ul>
                                    <li><strong>Creator-powered sales:</strong> Access thousands of creators who actively promote your products.</li>
                                    <li><strong>Pay only for results:</strong> Our ROI-driven model ensures costs are incurred only after a successful sale.</li>
                                    <li><strong>Free e-commerce store:</strong> Get an online storefront linked to your website.</li>
                                    <li><strong>Seamless payments & financing:</strong> Enjoy timely payouts and access to LPO financing.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq8" aria-expanded="true" aria-controls="faq8">
                        What are the requirements for listing products?
                    </h4>
                    <div id="faq8" class="accordion-collapse collapse" aria-labelledby="faq8" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ul>
                                    <li><strong>Compliance:</strong> Products must comply with Twiva's policy and cannot include banned items.</li>
                                    <li><strong>Product Information:</strong> Clear product images, detailed descriptions, and specifications.</li>
                                    <li><strong>Pricing Details:</strong> Negotiable commission rates per category.</li>
                                    <li><strong>Inventory Availability:</strong> Confirmation that you can fulfill orders reliably and on time.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq9" aria-expanded="true" aria-controls="faq9">
                        What is Twiva Pay?
                    </h4>
                    <div id="faq9" class="accordion-collapse collapse" aria-labelledby="faq9" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>
                                    Twiva Pay is a financial tool that empowers brands and creators to seamlessly manage their money, process transactions, and access credit and lending services, all in one secure platform.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq10" aria-expanded="true" aria-controls="faq10">
                        What are the benefits of Twiva Pay for Creators?
                    </h4>
                    <div id="faq10" class="accordion-collapse collapse" aria-labelledby="faq10" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <p>As a Creator, Twiva Pay allows you to:</p>
                                <ul>
                                    <li><strong>Withdraw instantly:</strong> Access your money immediately after a campaign or sale.</li>
                                    <li><strong>Send, receive, and save money:</strong> Manage your finances directly on the app.</li>
                                    <li><strong>Create and share invoices:</strong> Send invoices to brands or other creators with ease.</li>
                                    <li><strong>Access invoice financing:</strong> Get up to 80% of your campaign payment in advance.</li>
                                    <li><strong>Credit scoring:</strong> Build your credit score with every transaction.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq11" aria-expanded="true" aria-controls="faq11">
                        How do I activate my Twiva Wallet?
                    </h4>
                    <div id="faq11" class="accordion-collapse collapse" aria-labelledby="faq11" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ol>
                                    <li>Log in to your account on the Twiva App</li>
                                    <li>Click <strong>Wallet Setup</strong>, and select <strong>"New"</strong></li>
                                    <li>Proceed with the registration and fill in your details accurately</li>
                                    <li>When taking a selfie, ensure to smile and put a thumbs up</li>
                                    <li>Take a photo of the front and back of your ID as shown on the App</li>
                                    <li>Once your documents are submitted fully, proceed to activate your wallet and set up your pin.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq12" aria-expanded="true" aria-controls="faq12">
                        What do I need to set up a Twiva Wallet?
                    </h4>
                    <div id="faq12" class="accordion-collapse collapse" aria-labelledby="faq12" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                               <p>To create a Twiva Wallet, you require a valid Kenyan ID and KRA Pin.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq13" aria-expanded="true" aria-controls="faq13">
                        What is Twiva, and how does it work?
                    </h4>
                    <div id="faq13" class="accordion-collapse collapse" aria-labelledby="faq13" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                               <p>Twiva is a creator-first platform that gives creators the tools and opportunities to learn, earn, and grow. We offer influencer marketing, skill development, financial solutions, and social commerce in one place. </p>
                                <ul>
                                    <li><strong>For Creators:</strong> Collaborate with brands, promote products, build skills, grow your credit score, and earn from campaigns/sales.</li>
                                    <li><strong>For Brands:</strong> List products, hire influencers, access LPO financing, and drive sales.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq14" aria-expanded="true" aria-controls="faq14">
                        What are the benefits of joining as a creator?
                    </h4>
                    <div id="faq14" class="accordion-collapse collapse" aria-labelledby="faq14" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ul>
                                    <li><strong>Earn from your influence:</strong> Work with local and global brands and get paid for brand campaigns, product sales, and referrals.</li>
                                    <li><strong>Access financial tools:</strong> Unlock Invoice financing, instant payouts, savings, and build your credit score.</li>
                                    <li><strong>Build your skills:</strong> Learn, grow, and build your digital marketing skills through the Twiva Creator Academy.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq15" aria-expanded="true" aria-controls="faq15">
                        Who can join Twiva?
                    </h4>
                    <div id="faq15" class="accordion-collapse collapse" aria-labelledby="faq15" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ul>
                                    <li><strong>Creators:</strong> Must be 18 years and above, have at least 1,000 followers on any social media platform, and maintain at least one active social media account.</li>
                                    <li><strong>Brands/Merchants:</strong> Medium & large businesses and agencies looking to run influencer marketing campaigns. For product listing, Twiva's platform is open to businesses in the fashion, health & beauty, home & living, electronics, and appliances categories.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion_item">
                    <h4 class="accordion_item_header collapsed" data-toggle="collapse" data-target="#faq16" aria-expanded="true" aria-controls="faq16">
                        Are there any fees for using Twiva?
                    </h4>
                    <div id="faq16" class="accordion-collapse collapse" aria-labelledby="faq16" data-parent="#faqsAccordion">
                        <div class="accordion_item_body">
                            <div class="wysiwyg">
                                <ul>
                                    <li><strong>For creators</strong>, signing up on Twiva is <strong>Free</strong>.</li>
                                    <li><strong>For brands or agencies</strong>, we charge a subscription or management fees for influencer marketing.</li>
                                    <li><strong>For merchants/vendors</strong>, we charge commissions on each product sold through the platform.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <div class="callout_section_tetris"></div>

<!--<section class="section contact_page">-->
<!--    <div class="wrap">-->
<!--        <div class="contact_grid">-->
<!--            <div class="contact_details">-->
<!--                <h2>Contact information</h2>-->
<!--                <div class="address_detail">-->
<!--                    <h3>Address</h3>-->
<!--                    --><?php //if( get_field('office_address') ): ?>
<!--                        <p>--><?php //the_field('office_address'); ?><!--</p>-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!--                <div class="address_detail">-->
<!--                    <h3>Telephone</h3>-->
<!--                    --><?php //if( get_field('office_telephone') ): ?>
<!--                        <p>--><?php //the_field('office_telephone'); ?><!--</p>-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!--                <div class="address_detail">-->
<!--                    <h3>Email</h3>-->
<!--                    --><?php //if( get_field('office_email') ): ?>
<!--                        <p>--><?php //the_field('office_email'); ?><!--</p>-->
<!--                    --><?php //endif; ?>
<!--                </div>-->
<!--            </div>-->
<!--            <div class="contact_form">-->
<!--                <h2>Leave us a message</h2>-->
<!--                --><?php //if ($_GET['success']) { ?>
<!--                    <div class="success_message --><?php //if ($_GET['success']) { echo "form_submitted"; } ?><!--">-->
<!--                        <div>-->
<!--                            <img src="--><?php //echo get_template_directory_uri(); ?><!--/images/highfive.gif" alt="High Five Emoji">-->
<!--                            <p>-->
<!--                                Thank you for your message. <br>-->
<!--                                One of our representative will get back to you shortly.-->
<!--                            </p>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                --><?php //} ?>
<!--                --><?php //if ($_GET['error']) { ?>
<!--                    <div class="notification error">-->
<!--                        Your details could not be sent. Please try again!-->
<!--                    </div>-->
<!--                --><?php //} ?>
<!---->
<!---->
<!--                <form action="--><?php //echo esc_url( admin_url('admin-post.php') ); ?><!--" method="post" id="contactForm">-->
<!--                    <div class="form_group">-->
<!--                        <input type="text" name="name" id="name" placeholder="Enter your name" aria-label="Enter your name" required>-->
<!--                    </div>-->
<!--                    <div class="form_group">-->
<!--                        <input type="email" name="email" id="email" placeholder="Enter email address" aria-label="Enter email address" required>-->
<!--                    </div>-->
<!--                    <div class="form_group">-->
<!--                        <input type="tel" name="phone_number" id="phone_number" placeholder="Enter phone number" aria-label="Enter phone number" required>-->
<!--                    </div>-->
<!--                    <div class="form_group">-->
<!--                        <textarea name="message" id="message" placeholder="Enter your message" aria-label="Enter your message" required></textarea>-->
<!--                    </div>-->
<!---->
<!--                    <div class="form_group">-->
<!--                        <div class="g-recaptcha"-->
<!--                             data-sitekey="6Led-zwqAAAAAJvhQ9caHzq5ifE_w1IhHmxQSXNr"-->
<!--                             data-callback="onSubmit"-->
<!--                             data-size="invisible"-->
<!--                        ></div>-->
<!--                    </div>-->
<!---->
<!--                    <input type="hidden" name="action" value="contact_form">-->
<!---->
<!--                    <div class="form_group">-->
<!--                        <input type="submit" value="Send message">-->
<!--                    </div>-->
<!--                </form>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</section>-->


<?php
get_footer();
