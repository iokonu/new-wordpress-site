<?php
$why_args = array( 'post_type' => 'callout_banner');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
        <section class="section callout_banner" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')">
            <div class="wrap">
                <div class="callout_banner_content">
                    <h3 class="section_title"><?php the_title() ?></h3>
                    <div class="section_excerpt">
                        <?php the_content(); ?>
                    </div>
                    <a href="<?php the_field('banner_link_url'); ?>" aria-label="Get Help Now" title="Get Help Now" class="primary_cta">
                        Get Help Now
                    </a>
                </div>
            </div>
        </section>
    <?php endwhile;?>
<?php endif; ?>