<?php
global $post;
get_header();


?>

<section class="article_hero_banner" style="background-image:url('<?php echo get_the_post_thumbnail_url(); ?>')">
</section>

<section class="single_page">
    <div class="wrap">
        <h2 class="section_title"><?php echo apply_filters('the_content', $post->post_title);?></h2>
        <div class="wysiwyg">
            <?php echo apply_filters('the_content', $post->post_content);?>
        </div>
    </div>
</section>

<?php get_footer();?>
