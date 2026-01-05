<?php
global $post;
get_header();


?>

<div class="default_page">
    <div class="default_page_banner">
        <div class="wrap">
            <h2 class="section_title"><?php echo the_title()?></h2>
        </div>
    </div>
    <section class="section">
        <div class="wrap">
            <div class="wysiwyg">
                <?php echo apply_filters('the_content', $post->post_content);?>
            </div>
        </div>
    </section>
</div>



<?php get_footer();?>
