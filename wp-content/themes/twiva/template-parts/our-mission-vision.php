<?php
$why_args = array( 'post_type' => 'mission');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section section_mission">
        <div class="wrap">
            <div class="section_mission_grid">
                <div class="section_mission_grid_image" style="background-image:url('<?php echo get_template_directory_uri(); ?>/images/about-psychosocial-intervention.jpg')"></div>
                <div class="section_mission_grid_content">
                    <div class="overview_grid">
                        <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                            <div class="overview_grid_col">
                                <h2><?php the_title() ?></h2>
                                <?php the_content(); ?>
                            </div>
                        <?php endwhile;?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>