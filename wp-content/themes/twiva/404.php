<?php
get_header();
?>

<section class="section error_page">
    <div class="wrap">
        <h2 class="section_title">Ooops! <br>The page you are looking <br> for cannot be found.</h2>
        <div class="error_img">
            <img src="<?php echo get_template_directory_uri(); ?>/images/404.svg" alt="">
        </div>
        <a href="<?php echo home_url(); ?>" class="primary_cta"><span>Go Back to Homepage</span></a>
    </div>
</section>

<?php
get_footer('error');
?>