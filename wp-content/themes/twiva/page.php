<?php
global $post;
get_header();


?>

<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php echo isset($post->post_title) ? $post->post_title : ""?></h1>
        </div>
    </div>
</section>

<section class="section single_page default_page">
    <div class="wrap">
        <div class="single_page_grid">
            <div class="single_page_grid_main">
                <?php echo apply_filters('the_content', $post->post_content);?>
            </div>
        </div>

    </div>
</section>

<?php get_footer();?>
