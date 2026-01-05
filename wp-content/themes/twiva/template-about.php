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
        <?php
        $why_args = array( 'post_type' => 'our_story');
        $why_loop = new WP_Query($why_args );
        if ( $why_loop->have_posts() ):	?>
            <div id="our-story" class="about_page_story">
                <div class="wrap">
                    <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                        <div class="parallax_grid">
                            <div class="parallax_grid_image">
                                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>">
                            </div>
                            <div class="parallax_grid_content">
                                <h4 class="parallax_grid_content_title"><?php the_title() ?></h4>
                                <div class="parallax_grid_content_wysiwyg">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;?>
                </div>
            </div>
        <?php endif; ?>

        <?php
        $why_args = array( 'post_type' => 'our_mission');
        $why_loop = new WP_Query($why_args );
        if ( $why_loop->have_posts() ):	?>
            <div id="our-mission" class="about_page_mission">
                <div class="wrap">
                    <div class="mission_grid">
                        <div class="mission_sticker"></div>
                            <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                                <div class="mission_grid_col">
                                    <div class="mission_grid_col_icon">
                                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>">
                                    </div>
                                    <h4><?php the_title() ?></h4>
                                    <?php the_content(); ?>
                                </div>
                            <?php endwhile;?>
                        </div>
                    </div>
                </div>
        <?php endif; ?>


        <?php
        $categories = get_terms(array(
            'taxonomy'   => 'partners_category',
            'hide_empty' => false
        ));

        if (!empty($categories) && !is_wp_error($categories)) : ?>
            <section id="our-partners" class="about_page_partners">
                <div class="wrap">
                    <div class="accordion" id="partnersAccordion">
                        <div class="partners_sticker"></div>

                        <?php
                        $i = 0;
                        foreach ($categories as $cat) :
                            $is_first = ($i === 0);
                            $cat_slug = $cat->slug;
                            $cat_id   = $cat->term_id;
                            ?>

                            <div class="accordion_item">
                                <h4 class="accordion_item_header <?php echo $is_first ? '' : 'collapsed'; ?>"
                                    data-toggle="collapse"
                                    data-target="#collapse-<?php echo $cat_slug; ?>"
                                    aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>"
                                    aria-controls="collapse-<?php echo $cat_slug; ?>">
                                    <?php echo $cat->name; ?>
                                </h4>

                                <div id="collapse-<?php echo $cat_slug; ?>"
                                     class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>"
                                     aria-labelledby="header-<?php echo $cat_slug; ?>"
                                     data-parent="#partnersAccordion">

                                    <div class="accordion_item_body">
                                        <ul class="partner_logo">

                                            <?php
                                            // Query posts for this category
                                            $posts = new WP_Query(array(
                                                'post_type' => 'our_partners',
                                                'tax_query' => array(
                                                    array(
                                                        'taxonomy' => 'partners_category',
                                                        'field'    => 'slug',
                                                        'terms'    => $cat_slug
                                                    )
                                                )
                                            ));

                                            if ($posts->have_posts()) :
                                                while ($posts->have_posts()) : $posts->the_post(); ?>

                                                    <li>
                                                        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID()); ?>"
                                                             alt="<?php the_title(); ?>">
                                                    </li>

                                                <?php endwhile;
                                                wp_reset_postdata();
                                            else : ?>
                                                <li>No partners found.</li>
                                            <?php endif; ?>

                                        </ul>
                                    </div>

                                </div>
                            </div>

                            <?php
                            $i++;
                        endforeach;
                        ?>

                    </div>
                </div>
            </section>

        <?php endif; ?>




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
                            <?php
                            $why_args = array( 'post_type' => 'our_values');
                            $why_loop = new WP_Query($why_args );
                            if ( $why_loop->have_posts() ):	?>
                                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                                    <div class="values_slider_item">
                                        <div class="values_slider_item_content">
                                            <h4><?php the_title() ?></h4>
                                            <?php the_content(); ?>
                                        </div>
                                    </div>
                                <?php endwhile;?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <?php
    $why_args = array(
        'post_type'      => 'callout_banners',
        'posts_per_page' => 1,
        'tax_query'      => array(
            array(
                'taxonomy' => 'callout_category',
                'field'    => 'slug',
                'terms'    => 'about-us',
            ),
        ),
    );

    $why_loop = new WP_Query($why_args);

    if ($why_loop->have_posts()) :
        while ($why_loop->have_posts()) : $why_loop->the_post(); ?>

            <section class="section callout_section">
                <div class="wrap">
                    <h3 class="section_title"><?php the_title(); ?></h3>
                    <p class="section_excerpt">
                        <?php echo wp_strip_all_tags(get_the_content()); ?>
                    </p>
                    <div class="callout_section_cta">
                        <?php if ( get_field('has_book_a_demo') ) : ?>
                            <a href="javascript:void(0)" class="primary_cta" data-toggle="modal" data-target="#bookDemoModal"><span>Book A Demo</span></a>
                        <?php endif; ?>
                        <?php if ( get_field('callout_external_link') ) : ?>
                            <a href="<?php the_field('callout_external_link'); ?>" class="primary_cta" target="_blank">
                                <span><?php the_field('homepage_highlights_button_text'); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

        <?php endwhile;
    endif;

    wp_reset_postdata();
    ?>
    <div class="callout_section_tetris"></div>

</div>
<?php
get_footer();
