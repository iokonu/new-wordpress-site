<?php
/**
 * The template for displaying the footer
**/

?>
<div class="modal fade" id="bookDemoModal" tabindex="-1" data-keyboard="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="exampleModalLabel">Book a Demo</h3>
                <p>Our team will walk you through the product and show you how it can help you achieve your goals</p>
                <button type="button" class="close_modal" data-dismiss="modal" aria-label="Close">
                    &times;
                </button>
            </div>
            <div class="modal-body">
                <?php if ($_GET['book-success']) { ?>
                    <div class="success_message <?php if ($_GET['book-success']) { echo "form_submitted"; } ?>">
                        <div>
                            <img src="<?php echo get_template_directory_uri(); ?>/images/highfive.gif" alt="High Five Emoji">
                            <p>
                                Thank you for your interest! <br>
                                One of our representatives will contact you shortly to schedule your demo.
                            </p>
                        </div>
                    </div>
                <?php } ?>

                <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="post" id="bookDemoForm" novalidate>
                    <?php if ($_GET['error']) { ?>
                        <div class="notification error">
                            Your request could not be sent. Please try again!
                        </div>
                    <?php } ?>

                    <div class="form_grid">
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="first_name" class="form_group_label">First Name<span>*</span></label>
                                <input type="text" name="first_name" id="first_name" placeholder="Enter your first name" aria-label="Enter your first name">
                            </div>
                        </div>
                        <div class="form_grid_col">
                            <div class="form_group">
                                <label for="last_name" class="form_group_label">Last Name<span>*</span></label>
                                <input type="text" name="last_name" id="last_name" placeholder="Enter your last name" aria-label="Enter your last name">
                            </div>
                        </div>
                    </div>

                    <div class="form_group">
                        <label for="email" class="form_group_label">Email Address<span>*</span></label>
                        <input type="email" name="email" id="email" placeholder="Enter email address" aria-label="Enter email address">
                    </div>

                    <div class="form_group">
                        <label for="phone_number" class="form_group_label">Phone Number<span>*</span></label>
                        <input type="tel" name="phone_number" id="phone_number" placeholder="Enter phone number" aria-label="Enter phone number">
                    </div>

                    <div class="form_group">
                        <div class="g-recaptcha"
                             data-sitekey="6Led-zwqAAAAAJvhQ9caHzq5ifE_w1IhHmxQSXNr"
                             data-callback="onSubmitDemo"
                             data-size="invisible"
                        ></div>
                    </div>

                    <input type="hidden" name="action" value="book_demo_form">

                    <div class="form_group marginbtm-0">
                        <input type="submit" value="Book Demo">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

      <footer class="footer">
          <div class="footer_upper">
              <div class="wrap">
                  <div class="footer_upper_grid">
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle active">Who We Serve</h4>
                          <div class="footer_acc_content active">
                              <ul class="footer_nav">
                                  <li><a href="<?php echo home_url('/for-creators'); ?>">Creators</a></li>
                                  <li><a href="<?php echo home_url('/for-brands-agencies'); ?>">Brands & Agencies</a></li>
                              </ul>
                          </div>
                      </div>
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle">Our Ecosystem</h4>
                          <div class="footer_acc_content">
                              <ul class="footer_nav">
                                  <li><a href="<?php echo home_url('/twiva-influence'); ?>">Twiva Influence</a></li>
                                  <li><a href="<?php echo home_url('/twiva-pay'); ?>">Twiva Pay</a></li>
                                  <li><a href="<?php echo home_url('/twiva-commerce'); ?>">Twiva Commerce</a></li>
                                  <li><a href="<?php echo home_url('/twiva-academy'); ?>">Twiva Academy</a></li>
                                  <li><a href="<?php echo home_url('/twiva-livestream'); ?>">Twiva Livestream</a></li>
                              </ul>
                          </div>
                      </div>
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle">Newsroom</h4>
                          <div class="footer_acc_content">
                              <ul class="footer_nav">
                                  <li><a href="<?php echo home_url('/blogs'); ?>">Blogs</a></li>
                              </ul>
                          </div>
                      </div>
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle">About Us</h4>
                          <div class="footer_acc_content">
                              <ul class="footer_nav">
                                  <li><a href="<?php echo home_url('/about-us/#our-story'); ?>">Our Story</a></li>
                                  <li><a href="<?php echo home_url('/about-us/#our-mission'); ?>">Our Mission & Vision</a></li>
                                  <li><a href="<?php echo home_url('/about-us/#our-partners'); ?>">Our Partners</a></li>
                                  <li><a href="<?php echo home_url('/about-us/#our-values'); ?>">Our Values</a></li>
                              </ul>
                          </div>
                      </div>
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle">Support/Legal</h4>
                          <div class="footer_acc_content">
                              <ul class="footer_nav">
                                  <li><a href="<?php echo home_url('/support'); ?>">FAQs</a></li>
                                  <li><a href="<?php echo home_url('/support'); ?>">Contact Us</a></li>
                                  <li><a href="<?php echo home_url('/privacy-policy'); ?>">Privacy Policy</a></li>
                                  <li><a href="<?php echo home_url('/terms-conditions'); ?>">Terms & Conditions</a></li>
                                  <li><a href="<?php echo home_url('/banned-products'); ?>">Banned Products</a></li>
                              </ul>
                          </div>
                      </div>
                      <div class="footer_upper_grid_col">
                          <h4 class="accordion_toggle">Reach Out</h4>
                          <div class="footer_acc_content">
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
                                  $pinterest  = get_field('pinterest_page_link', $support_id);
                                  $youtube  = get_field('youtube_page_link', $support_id);
                              }
                              ?>

                              <ul class="footer_nav">

                                  <?php if (!empty($telephone)) : ?>
                                      <li>
                                          <a href="tel:<?php echo esc_attr($telephone); ?>">
                                              <?php echo esc_html($telephone); ?>
                                          </a>
                                      </li>
                                  <?php endif; ?>

                                  <?php if (!empty($email)) : ?>
                                      <li>
                                          <a href="mailto:<?php echo esc_attr($email); ?>">
                                              <?php echo esc_html($email); ?>
                                          </a>
                                      </li>
                                  <?php endif; ?>

                              </ul>

                              <p>
                                  <?php if (!empty($address)) : ?>
                                      <?php echo esc_html($address); ?>
                                  <?php endif; ?>
                              </p>


                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="footer_bottom">
             <div class="wrap">
                 <div class="footer_bottom_grid">
                     <div class="footer_bottom_grid_left">
                         <h4>Get the App</h4>
                         <ul class="app_download">
                             <?php if (!empty($appstore)) : ?>
                                 <li>
                                     <a href="<?php echo esc_attr($appstore); ?>" title="Download the Twiva IOS app today" aria-label="Download the Twiva IOS app today" target="_blank">
                                         <img src="<?php echo get_template_directory_uri(); ?>/images/appstore.svg" alt="Download the Twiva IOS app today">
                                     </a>
                                 </li>
                             <?php endif; ?>

                             <?php if (!empty($playstore )) : ?>
                                 <li>
                                     <a href="<?php echo esc_attr($playstore); ?>" title="Download the Twiva Android app today" aria-label="Download the Twiva Android app today" target="_blank">
                                         <img src="<?php echo get_template_directory_uri(); ?>/images/playstore.svg" alt="Download the Twiva Android app today">
                                     </a>
                                 </li>
                             <?php endif; ?>

                         </ul>
                         <h4>Follow Us</h4>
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
                     </div>
                     <div class="footer_bottom_grid_right">
                         <div class="footer_logo"><img src="<?php echo get_template_directory_uri(); ?>/images/twiva.svg" alt=""></div>
                         <div class="copyright">&copy; 2025. All rights reserved.</div>
                     </div>
                 </div>
             </div>
          </div>
      </footer>
        <div class="svg_hidden">
            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                <symbol id="tiktok" viewBox="0 0 21 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.0725 0H11.0278V16.3478C11.0278 18.2957 9.47219 19.8957 7.53626 19.8957C5.60034 19.8957 4.04469 18.2957 4.04469 16.3478C4.04469 14.4348 5.56577 12.8695 7.43257 12.8V8.69567C3.31872 8.7652 0 12.1391 0 16.3478C0 20.5913 3.38786 24 7.57085 24C11.7538 24 15.1416 20.5565 15.1416 16.3478V7.9652C16.6627 9.07827 18.5295 9.73913 20.5 9.77393V5.66957C17.4579 5.56522 15.0725 3.06087 15.0725 0Z"/>
                </symbol>
                <symbol id="facebook" viewBox="0 0 10 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.014 3.865V6.613H0V9.973H2.014V19.959H6.148V9.974H8.923C8.923 9.974 9.183 8.363 9.309 6.601H6.165V4.303C6.165 3.96 6.615 3.498 7.061 3.498H9.315V0H6.251C1.911 0 2.014 3.363 2.014 3.865Z"/>
                </symbol>
                <symbol id="twitter" viewBox="0 0 20 16" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 1.89203C19.2504 2.2194 18.4565 2.43406 17.644 2.52903C18.4968 2.02826 19.138 1.23413 19.448 0.295027C18.64 0.765355 17.7587 1.09663 16.841 1.27503C16.4545 0.870233 15.9897 0.548415 15.4748 0.329206C14.9598 0.109996 14.4056 -0.00200735 13.846 2.72293e-05C11.58 2.72293e-05 9.743 1.81003 9.743 4.04003C9.743 4.35603 9.779 4.66503 9.849 4.96003C8.22358 4.88272 6.63212 4.46743 5.17617 3.74067C3.72022 3.0139 2.43176 1.99161 1.393 0.739027C1.02883 1.35343 0.837415 2.05481 0.839 2.76903C0.839697 3.43699 1.00683 4.09426 1.32529 4.68142C1.64375 5.26858 2.1035 5.76714 2.663 6.13203C2.01248 6.11103 1.37602 5.93735 0.805 5.62503V5.67503C0.805 7.63303 2.22 9.26603 4.095 9.63803C3.74261 9.73153 3.37958 9.77892 3.015 9.77903C2.75 9.77903 2.493 9.75403 2.242 9.70403C2.51008 10.512 3.02311 11.2163 3.70982 11.7194C4.39653 12.2224 5.22284 12.4991 6.074 12.511C4.61407 13.6356 2.82182 14.2431 0.979 14.238C0.647 14.238 0.321 14.218 0 14.182C1.88125 15.3727 4.06259 16.0033 6.289 16C13.836 16 17.962 9.84303 17.962 4.50403L17.948 3.98103C18.7529 3.4147 19.4481 2.70687 20 1.89203Z"/>
                </symbol>
                <symbol id="instagram" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14.0166 0C15.5933 0.00158784 17.1056 0.628391 18.2207 1.74316C19.3358 2.85807 19.963 4.37042 19.9648 5.94727V14.0166C19.9633 15.5934 19.3365 17.1056 18.2217 18.2207C17.1068 19.3358 15.5944 19.963 14.0176 19.9648H5.94824C4.37142 19.9633 2.85923 19.3366 1.74414 18.2217C0.629047 17.1068 0.00185307 15.5944 0 14.0176V5.94824C0.00158788 4.37146 0.628342 2.85922 1.74316 1.74414C2.85807 0.629047 4.37042 0.00185307 5.94727 0H14.0166ZM5.94824 2.00781C4.90346 2.00781 3.90097 2.42343 3.16211 3.16211C2.42347 3.90075 2.00808 4.90265 2.00781 5.94727V14.0166C2.00781 15.0614 2.42343 16.0639 3.16211 16.8027C3.90076 17.5414 4.90262 17.9568 5.94727 17.957H14.0166C14.5339 17.957 15.0465 17.8551 15.5244 17.6572C16.0024 17.4592 16.4369 17.1686 16.8027 16.8027C17.1686 16.4369 17.4592 16.0024 17.6572 15.5244C17.8551 15.0465 17.957 14.5339 17.957 14.0166V5.94824C17.957 4.90349 17.5424 3.90097 16.8037 3.16211C16.065 2.42324 15.0624 2.00808 14.0176 2.00781H5.94824ZM9.98242 4.82031C11.3512 4.82173 12.6637 5.3654 13.6318 6.33301C14.6 7.3006 15.1452 8.61269 15.1475 9.98145C15.1459 11.3505 14.6009 12.6637 13.6328 13.6318C12.6648 14.5998 11.3523 15.1438 9.9834 15.1455C8.61448 15.1437 7.30186 14.5989 6.33398 13.6309C5.36622 12.6628 4.8219 11.3503 4.82031 9.98145C4.82227 8.61302 5.36645 7.30073 6.33398 6.33301C7.3016 5.36533 8.61396 4.82145 9.98242 4.81934V4.82031ZM9.98242 6.82812C9.14566 6.82813 8.34265 7.16028 7.75098 7.75195C7.15946 8.34352 6.82726 9.14586 6.82715 9.98242C6.82715 10.8192 7.15932 11.6222 7.75098 12.2139C8.34265 12.8055 9.14566 13.1377 9.98242 13.1377C10.819 13.1376 11.6213 12.8054 12.2129 12.2139C12.8046 11.6222 13.1367 10.8192 13.1367 9.98242C13.1366 9.14582 12.8045 8.34353 12.2129 7.75195C11.6213 7.16038 10.819 6.82822 9.98242 6.82812ZM15.1562 3.62109C15.8393 3.62126 16.3926 4.17532 16.3926 4.8584C16.3924 5.54133 15.8392 6.09456 15.1562 6.09473C14.4732 6.09473 13.9191 5.54143 13.9189 4.8584C13.9189 4.17522 14.4731 3.62109 15.1562 3.62109Z"/>
                </symbol>
                <symbol id="linkedin" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.959 11.693V19.072H15.681V12.187C15.681 10.457 15.062 9.277 13.514 9.277C12.332 9.277 11.628 10.073 11.319 10.842C11.206 11.117 11.177 11.5 11.177 11.885V19.072H6.897C6.897 19.072 6.955 7.412 6.897 6.203H11.177V8.027L11.149 8.069H11.177V8.027C11.745 7.152 12.76 5.901 15.033 5.901C17.848 5.901 19.959 7.741 19.959 11.693V11.693ZM2.421 0C0.958 0 0 0.96 0 2.223C0 3.458 0.93 4.447 2.365 4.447H2.393C3.886 4.447 4.813 3.458 4.813 2.223C4.787 0.96 3.887 0 2.422 0H2.421ZM0.254 19.072H4.532V6.203H0.254V19.072Z"/>
                </symbol>
                <symbol id="pinterest" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0C5.37188 0 0 5.37188 0 12C0 17.0859 3.16406 21.4266 7.62656 23.175C7.52344 22.2234 7.425 20.7703 7.66875 19.7344C7.88906 18.7969 9.075 13.7719 9.075 13.7719C9.075 13.7719 8.71406 13.0547 8.71406 11.9906C8.71406 10.3219 9.67969 9.075 10.8844 9.075C11.9062 9.075 12.4031 9.84375 12.4031 10.7672C12.4031 11.7984 11.7469 13.3359 11.4094 14.7609C11.1281 15.9562 12.0094 16.9313 13.1859 16.9313C15.3187 16.9313 16.9594 14.6812 16.9594 11.4375C16.9594 8.56406 14.8969 6.55313 11.9484 6.55313C8.53594 6.55313 6.52969 9.1125 6.52969 11.7609C6.52969 12.7922 6.92812 13.8984 7.425 14.4984C7.52344 14.6156 7.5375 14.7234 7.50937 14.8406C7.42031 15.2203 7.21406 16.0359 7.17656 16.2C7.125 16.4203 7.00313 16.4672 6.77344 16.3594C5.27344 15.6609 4.33594 13.4719 4.33594 11.7094C4.33594 7.92188 7.0875 4.44844 12.2625 4.44844C16.425 4.44844 19.6594 7.41563 19.6594 11.3813C19.6594 15.5156 17.0531 18.8438 13.4344 18.8438C12.2203 18.8438 11.0766 18.2109 10.6828 17.4656C10.6828 17.4656 10.0828 19.7578 9.9375 20.3203C9.66562 21.3609 8.93437 22.6688 8.44687 23.4656C9.57187 23.8125 10.7625 24 12 24C18.6281 24 24 18.6281 24 12C24 5.37188 18.6281 0 12 0Z"/>
                </symbol>
                <symbol id="youtube" viewBox="0 0 24 17" xmlns="http://www.w3.org/2000/svg">
                    <path d="M23.7609 3.64219C23.7609 3.64219 23.5266 1.9875 22.8047 1.26094C21.8906 0.304688 20.8688 0.3 20.4 0.24375C17.0438 -1.3411e-07 12.0047 0 12.0047 0H11.9953C11.9953 0 6.95625 -1.3411e-07 3.6 0.24375C3.13125 0.3 2.10938 0.304688 1.19531 1.26094C0.473438 1.9875 0.24375 3.64219 0.24375 3.64219C0.24375 3.64219 0 5.5875 0 7.52813V9.34687C0 11.2875 0.239062 13.2328 0.239062 13.2328C0.239062 13.2328 0.473437 14.8875 1.19062 15.6141C2.10469 16.5703 3.30469 16.5375 3.83906 16.6406C5.76094 16.8234 12 16.8797 12 16.8797C12 16.8797 17.0438 16.8703 20.4 16.6313C20.8688 16.575 21.8906 16.5703 22.8047 15.6141C23.5266 14.8875 23.7609 13.2328 23.7609 13.2328C23.7609 13.2328 24 11.2922 24 9.34687V7.52813C24 5.5875 23.7609 3.64219 23.7609 3.64219ZM9.52031 11.5547V4.80937L16.0031 8.19375L9.52031 11.5547Z"/>
                </symbol>
                <symbol id="user" viewBox="0 0 20 22" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.94446 13.5869C7.49825 11.4711 12.002 11.4711 15.5558 13.5869C16.1817 13.9596 17.6003 14.6743 18.507 15.5615C18.9686 16.0134 19.4077 16.6093 19.4874 17.3389C19.5722 18.1146 19.2337 18.8424 18.5548 19.4893C17.3834 20.6053 15.9776 21.5 14.1593 21.5H5.34094C3.52272 21.4999 2.11685 20.6053 0.945435 19.4893C0.266605 18.8424 -0.0719316 18.1146 0.0128174 17.3389C0.0925596 16.6093 0.53164 16.0134 0.993286 15.5615C1.89988 14.6743 3.31849 13.9596 3.94446 13.5869ZM14.7892 14.876C11.708 13.0414 7.79221 13.0413 4.71106 14.876C3.92232 15.3456 2.77898 15.9125 2.04211 16.6338C1.68203 16.9863 1.52859 17.2773 1.50403 17.502C1.48459 17.6803 1.53019 17.9742 1.98059 18.4033C3.01635 19.3901 4.06862 19.9999 5.34094 20H14.1593C15.4316 20 16.4839 19.3901 17.5197 18.4033C17.9701 17.9742 18.0157 17.6803 17.9962 17.502C17.9717 17.2773 17.8182 16.9863 17.4581 16.6338C16.7212 15.9125 15.5779 15.3456 14.7892 14.876ZM9.75012 0C12.6496 3.22139e-08 15.0001 2.35051 15.0001 5.25C15.0001 8.14949 12.6496 10.5 9.75012 10.5C6.85068 10.4999 4.50012 8.14946 4.50012 5.25C4.50012 2.35054 6.85068 6.39108e-05 9.75012 0ZM9.75012 1.5C7.67911 1.50006 6.00012 3.17897 6.00012 5.25C6.00012 7.32103 7.67911 8.99994 9.75012 9C11.8212 9 13.5001 7.32107 13.5001 5.25C13.5001 3.17893 11.8212 1.5 9.75012 1.5Z" fill="#F844CE"/>
                </symbol>

                <symbol id="arrow-right" viewBox="0 0 19 12" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.4966 11.5751C12.277 11.7947 11.9208 11.7947 11.7011 11.5751C11.4815 11.3554 11.4815 10.9992 11.7011 10.7796L16.1723 6.30837L0.562125 6.31113C0.251506 6.31113 7.96308e-05 6.05966 2.99713e-05 5.74903C2.89071e-05 5.43841 0.251494 5.18699 0.562125 5.18694L16.0156 5.18349L11.1397 0.988492C10.9043 0.78583 10.8784 0.43052 11.081 0.195069C11.2837 -0.0401325 11.6384 -0.0668956 11.8738 0.135683L17.8966 5.32021C18.0152 5.42229 18.0862 5.56919 18.092 5.72556C18.0978 5.88184 18.0383 6.03343 17.9277 6.14402L12.4966 11.5751Z"/>
                </symbol>

            </svg>
        </div>

        </div>
    </div>
</div>
        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery-3.6.0.js" type="text/javascript"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/bootstrap.min.js" type="text/javascript"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/slick.min.js" type="text/javascript"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.scrollToStyle.js" type="text/javascript"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/jquery.validate.min.js" type="text/javascript"></script>
        <script src="<?php echo get_template_directory_uri(); ?>/js/main.js" type="text/javascript"></script>
	</body>
</html>
