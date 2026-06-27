<?php
/**
 * 单篇文章页模板
 */
get_header();
?>

<div class="container" style="padding: 60px 0;">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
        <!-- 主内容 -->
        <main>
            <?php
            if ( have_posts() ) {
                while ( have_posts() ) {
                    the_post();
                    ?>
                    <article>
                        <h1><?php the_title(); ?></h1>
                        <div style="font-size: 14px; color: #999; margin: 20px 0;">
                            <?php _e( '发布于：', '172hkgw' ); ?><?php echo get_the_date( 'Y-m-d H:i' ); ?>
                            | <?php _e( '作者：', '172hkgw' ); ?><?php the_author(); ?>
                        </div>
                        <div style="margin: 30px 0;">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'large', array( 'style' => 'max-width: 100%; height: auto; border-radius: 8px;' ) );
                            }
                            ?>
                        </div>
                        <div style="color: #555; line-height: 1.8; font-size: 16px;">
                            <?php the_content(); ?>
                        </div>
                    </article>

                    <!-- 文章导航 -->
                    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #eee; display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <?php 
                            $prev_post = get_previous_post();
                            if ( $prev_post ) {
                                ?>
                                <strong><?php _e( '上一篇', '172hkgw' ); ?>:</strong><br>
                                <a href="<?php echo get_permalink( $prev_post->ID ); ?>" style="color: #0066ff; text-decoration: none;"><?php echo get_the_title( $prev_post->ID ); ?></a>
                                <?php
                            }
                            ?>
                        </div>
                        <div style="text-align: right;">
                            <?php 
                            $next_post = get_next_post();
                            if ( $next_post ) {
                                ?>
                                <strong><?php _e( '下一篇', '172hkgw' ); ?>:</strong><br>
                                <a href="<?php echo get_permalink( $next_post->ID ); ?>" style="color: #0066ff; text-decoration: none;"><?php echo get_the_title( $next_post->ID ); ?></a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </main>

        <!-- 侧边栏 -->
        <aside style="background: #f8f9fa; padding: 24px; border-radius: 12px;">
            <h3 style="margin-bottom: 20px;"><?php _e( '相关文章', '172hkgw' ); ?></h3>
            <ul style="list-style: none;">
                <?php
                $tags = get_the_tags();
                if ( $tags ) {
                    $tag_ids = wp_list_pluck( $tags, 'term_id' );
                    $related_args = array(
                        'tag__in' => $tag_ids,
                        'post__not_in' => array( get_the_ID() ),
                        'posts_per_page' => 5,
                    );
                } else {
                    $related_args = array(
                        'posts_per_page' => 5,
                        'post__not_in' => array( get_the_ID() ),
                    );
                }
                $related = new WP_Query( $related_args );
                if ( $related->have_posts() ) {
                    while ( $related->have_posts() ) {
                        $related->the_post();
                        ?>
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #ddd;">
                            <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #0066ff;"><?php the_title(); ?></a>
                            <div style="font-size: 12px; color: #999; margin-top: 5px;"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                        </li>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    ?><p style="color: #999;"><?php _e( '暂无相关文章', '172hkgw' ); ?></p><?php
                }
                ?>
            </ul>
        </aside>
    </div>
</div>

<?php
get_footer();
