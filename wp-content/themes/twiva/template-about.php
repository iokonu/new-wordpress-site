<?php
/**
 * Template Name: About Us
 * @package PsychosocialIntervention
 */

get_header();
?>


<section class="inner_page_hero">
    <div class="wrap">
        <div>
            <h1 class="section_title"><?php the_title() ?></h1>
        </div>
    </div>
</section>


<section class="section">
    <div class="wrap">
        <div class="about_page_grid">
            <div class="about_page_grid_image"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>"></div>
            <div class="about_page_grid_content">
                <?php the_content(); ?>
            </div>
        </div>
    </div>
</section>

<?php
$why_args = array( 'post_type' => 'our_values');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section our_values_section">
        <div class="wrap">
            <h3 class="section_title">Our Values</h3>
            <ul class="our_values">
                <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
                    <li class="our_values_item">
                        <div class="our_values_icon"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>"></div>
                        <h4><?php the_title() ?></h4>
                        <?php the_content(); ?>
                    </li>
                <?php endwhile;?>
            </ul>
        </div>
    </section>
<?php endif; ?>


<?php get_template_part('template-parts/our-mission-vision'); ?>



<?php
$why_args = array( 'post_type' => 'our_team');
$why_loop = new WP_Query($why_args );
if ( $why_loop->have_posts() ):	?>
    <section class="section our_team">
    <div class="wrap">
    <h3 class="section_title">Our Team</h3>
        <ul class="our_team_member">
        <?php while ( $why_loop->have_posts() ) : $why_loop->the_post(); ?>
            <li>
                <a href="" data-toggle="modal" data-target="#team-<?php echo $id; ?>" title="Click to learn more about <?php the_title() ?>" aria-label="Click to learn more about <?php the_title() ?>">
                    <div class="our_team_member_image"><img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title() ?>"></div>
                    <div class="our_team_member_info">
                        <h4><?php the_title() ?></h4>
                        <?php the_excerpt(); ?>
                    </div>
                </a>
            </li>
        <?php endwhile;?>
    </ul>
    </div>
    </section>
<?php endif; ?>


<?php
query_posts(array(
    'post_type' => 'our_team'
));
while (have_posts()) : the_post(); ?>
    <div class="modal fade in" id="team-<?php echo $id; ?>">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <a href="" class="close_modal" data-dismiss="modal"></a>
                    <h4><?php the_title() ?> - <?php the_excerpt(); ?></h4>
                </div>
                <div class="modal-body">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>

<?php get_template_part('template-parts/our-partners'); ?>


<?php
get_footer();
