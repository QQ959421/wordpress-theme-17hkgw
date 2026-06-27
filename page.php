<?php
/**
 * 页面模板
 */
get_header();
?>

<div class="container" style="padding: 60px 0;">
    <article>
        <?php
        if ( have_posts() ) {
            while ( have_posts() ) {
                the_post();
                ?>
                <h1><?php the_title(); ?></h1>
                <div style="margin: 20px 0;">
                    <?php 
                    if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', array( 'style' => 'max-width: 100%; height: auto; border-radius: 8px;' ) );
                    }
                    ?>
                </div>
                <div style="color: #555; line-height: 1.8;">
                    <?php the_content(); ?>
                </div>
                <?php
            }
        }
        ?>
    </article>
</div>

<?php
get_footer();
