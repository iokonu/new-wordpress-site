<?php
/**
 * Template Name: Contact Us
 * @package PsychosocialIntervention
 */

get_header();

?>

<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
        </div>
    </div>
</section>

<section class="section contact_page">
    <div class="wrap">
        <div class="contact_grid">
            <div class="contact_details">
                <h2>Contact information</h2>
                <div class="address_detail">
                    <h3>Address</h3>
                    <?php if( get_field('office_address') ): ?>
                        <p><?php the_field('office_address'); ?></p>
                    <?php endif; ?>
                </div>
                <div class="address_detail">
                    <h3>Telephone</h3>
                    <?php if( get_field('office_telephone') ): ?>
                        <p><?php the_field('office_telephone'); ?></p>
                    <?php endif; ?>
                </div>
                <div class="address_detail">
                    <h3>Email</h3>
                    <?php if( get_field('office_email') ): ?>
                        <p><?php the_field('office_email'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="contact_form">
                <h2>Leave us a message</h2>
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
                <?php if ($_GET['error']) { ?>
                    <div class="notification error">
                        Your details could not be sent. Please try again!
                    </div>
                <?php } ?>


                <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" id="contactForm">
                    <div class="form_group">
                        <input type="text" name="name" id="name" placeholder="Enter your name" aria-label="Enter your name" required>
                    </div>
                    <div class="form_group">
                        <input type="email" name="email" id="email" placeholder="Enter email address" aria-label="Enter email address" required>
                    </div>
                    <div class="form_group">
                        <input type="tel" name="phone_number" id="phone_number" placeholder="Enter phone number" aria-label="Enter phone number" required>
                    </div>
                    <div class="form_group">
                        <textarea name="message" id="message" placeholder="Enter your message" aria-label="Enter your message" required></textarea>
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
        </div>
    </div>
</section>


<?php
get_footer();
