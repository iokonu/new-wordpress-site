<?php
$why_args = array( 'post_type' => 'our_partners');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section our_partners">
        <div class="wrap">
            <h3 class="section_title">Our Partners</h3>
            <div class="our_partners_slider">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <div class="our_partners_slider_item">
                        <div class="our_partners_slider_slide">
                            <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>">
                        </div>
                    </div>
                <?php endwhile;?>
            </div>
        </div>
    </section>
<?php endif; ?>
