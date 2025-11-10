<?php
$why_args = array( 'post_type' => 'impact');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section section_impact">
        <div class="wrap">
            <h3 class="section_title">What we have done with your help</h3>
            <ul class="our_impact">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <li>
                        <h4><?php the_title() ?></h4>
                        <?php the_content(); ?>
                    </li>
                <?php endwhile;?>
            </ul>
        </div>
    </section>
<?php endif; ?>