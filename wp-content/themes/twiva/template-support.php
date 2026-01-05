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
                <?php if ($_GET['success']) { ?>
                    <div class="success_message <?php if ($_GET['success']) { echo "form_submitted"; } ?>">
                        <div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/highfive.gif" alt="High Five Emoji">
                            <p>
                                Thank you for your message. <br>
                                One of our representative will get back to you shortly.
                            </p>
                        </div>
                    </div>
                <?php } ?>

                <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" id="contactForm" novalidate>
                    <?php if ($_GET['error']) { ?>
                        <div class="notification error">
                            Your details could not be sent. Please try again!
                        </div>
                    <?php } ?>
                    <div class="form_grid">
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="name" class="form_group_label">Name<span>*</span></label>
                                <input type="text" name="name" id="name" placeholder="Enter your name" aria-label="Enter your name">
                            </div>
                        </div>
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="email" class="form_group_label">Email<span>*</span></label>
                                <input type="email" name="email" id="email" placeholder="Enter email address" aria-label="Enter email address">
                            </div>
                        </div>
                    </div>

                    <div class="form_group">
                        <label for="phone_number" class="form_group_label">Phone Number<span>*</span></label>
                        <input type="tel" name="phone_number" id="phone_number" placeholder="Enter phone number" aria-label="Enter phone number">
                    </div>

                    <div class="form_group">
                        <label for="message" class="form_group_label">Message<span>*</span></label>
                        <textarea name="message" id="message" placeholder="Enter your message" aria-label="Enter your message"></textarea>
                    </div>

                    <div class="form_group">
                        <div class="g-recaptcha"
                             data-sitekey="6Led-zwqAAAAAJvhQ9caHzq5ifE_w1IhHmxQSXNr"
                             data-callback="onSubmit"
                             data-size="invisible"
                        ></div>
                    </div>

                    <input type="hidden" name="action" value="contact_form">

                    <div class="form_group">
                        <input type="submit" value="Send message">
                    </div>
                </form>
            </div>
            <div class="support_contacts_grid_content">
                <h3 class="contact_heading">Reach Out</h3>
                <?php
                $support_page = get_page_by_path('support');

                if ($support_page) {
                    $support_id = $support_page->ID;
                    $telephone = get_field('contact_us_telephone', $support_id);
                    $email     = get_field('contact_us_email', $support_id);
                    $address   = get_field('contact_us_address', $support_id);
                    $appstore  = get_field('apple_store_link', $support_id);
                    $playstore = get_field('google_playstore_link', $support_id);
                    $tiktok    = get_field('tiktok_page_link', $support_id);
                    $facebook  = get_field('facebook_page_link', $support_id);
                    $twitter   = get_field('twitter_page_link', $support_id);
                    $instagram = get_field('instagram_page_link', $support_id);
                    $linkedin  = get_field('linkedin_page_link', $support_id);
                    $pinterest = get_field('pinterest_page_link', $support_id);
                    $youtube   = get_field('youtube_page_link', $support_id);
                    $pin       = get_field('contact_us_map', $support_id);
                }
                ?>
                <p>
                    <?php if (!empty($telephone)) : ?>
                        <a href="tel:<?php echo esc_attr($telephone); ?>">
                            <?php echo esc_html($telephone); ?>
                        </a> <br>
                    <?php endif; ?>

                    <?php if (!empty($email)) : ?>
                        <a href="tel:<?php echo esc_attr($email); ?>">
                            <?php echo esc_html($email); ?>
                        </a>
                    <?php endif; ?>
                </p>


                <ul class="social_icons">
                    <?php if (!empty($tiktok)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($tiktok); ?>" title="Follow Twiva on TikTok" aria-label="Follow Twiva on TikTok" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#tiktok" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($facebook)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($facebook); ?>" title="Follow Twiva on Facebook" aria-label="Follow Twiva on Facebook" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#facebook" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>


                    <?php if (!empty($twitter)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($twitter); ?>" title="Follow Twiva on X" aria-label="Follow Twiva on X" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#twitter" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($instagram)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($instagram); ?>" title="Follow Twiva on Instagram" aria-label="Follow Twiva on Instagram" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#instagram" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($linkedin)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($linkedin); ?>" title="Follow Twiva on Linkedin" aria-label="Follow Twiva on Linkedin" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#linkedin" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($pinterest)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($pinterest); ?>" title="Follow Twiva on Pinterest" aria-label="Follow Twiva on Pinterest" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#pinterest" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (!empty($youtube)) : ?>
                        <li>
                            <a href="<?php echo esc_attr($youtube); ?>" title="Follow Twiva on Youtube" aria-label="Follow Twiva on Youtube" target="_blank">
                                <svg class="social_icons_svg"><use xlink:href="#youtube" xmlns:xlink="http://www.w3.org/1999/xlink"></use></svg>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <p>
                    <?php if (!empty($address)) : ?>
                        <?php echo esc_html($address); ?>
                    <?php endif; ?>
                </p>

                <?php if (!empty($pin)) : ?>
                    <a class="primary_cta" href="<?php echo esc_attr($pin); ?>" title="Get Directions" aria-label="Get Directions" target="_blank"><span>Get Directions</span></a>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<?php
$why_args = array( 'post_type' => 'faqs');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section support_faqs">
        <div class="wrap">
            <h3 class="section_title">FAQs</h3>
            <div class="accordion" id="faqsAccordion">
                <?php
                $i = 0;
                while ( $why_loop->have_posts() ) : $why_loop->the_post();
                    $slug = get_post_field('post_name', get_the_ID());
                    $is_first = ($i === 0);
                    ?>
                    <div class="accordion_item">
                        <h4 class="accordion_item_header <?php echo $is_first ? '' : 'collapsed'; ?>"
                            data-toggle="collapse"
                            data-target="#<?php echo $slug; ?>"
                            aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                            aria-controls="<?php echo $slug; ?>">
                            <?php the_title(); ?>
                        </h4>
                        <div id="<?php echo $slug; ?>"
                             class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                             aria-labelledby="<?php echo $slug; ?>"
                             data-parent="#faqsAccordion">
                            <div class="accordion_item_body">
                                <div class="wysiwyg">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $i++;
                endwhile;
                ?>
            </div>
        </div>
    </section>


<?php endif; ?>

    <div class="callout_section_tetris"></div>



<?php
get_footer();
