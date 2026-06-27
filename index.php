<?php
/**
 * 文章列表页模板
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
                    <article style="margin-bottom: 40px; padding-bottom: 40px; border-bottom: 1px solid #eee;">
                        <h2><a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #111;"><?php the_title(); ?></a></h2>
                        <div style="font-size: 14px; color: #999; margin: 10px 0;">
                            <?php _e( '发布于：', '172hkgw' ); ?><?php echo get_the_date( 'Y-m-d' ); ?>
                            | <?php _e( '作者：', '172hkgw' ); ?><?php the_author(); ?>
                        </div>
                        <div style="margin: 20px 0;">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'large', array( 'style' => 'max-width: 100%; height: auto; border-radius: 8px;' ) );
                            }
                            ?>
                        </div>
                        <div style="color: #555;">
                            <?php the_excerpt(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" style="color: #0066ff; text-decoration: none; font-weight: bold;"><?php _e( '阅读全文 →', '172hkgw' ); ?></a>
                    </article>
                    <?php
                }
                ?>
                <!-- 分页 -->
                <div style="text-align: center; padding: 20px 0;">
                    <?php
                    the_posts_pagination( array(
                        'mid_size' => 2,
                        'prev_text' => __( '← 上一页', '172hkgw' ),
                        'next_text' => __( '下一页 →', '172hkgw' ),
                    ) );
                    ?>
                </div>
                <?php
            } else {
                ?>
                <p><?php _e( '暂无文章', '172hkgw' ); ?></p>
                <?php
            }
            ?>
        </main>

        <!-- 侧边栏 -->
        <aside style="background: #f8f9fa; padding: 24px; border-radius: 12px;">
            <h3 style="margin-bottom: 20px;"><?php _e( '最新文章', '172hkgw' ); ?></h3>
            <ul style="list-style: none;">
                <?php
                $recent = hkgw_get_latest_articles( 5 );
                if ( $recent->have_posts() ) {
                    while ( $recent->have_posts() ) {
                        $recent->the_post();
                        ?>
                        <li style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #ddd;">
                            <a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #0066ff;"><?php the_title(); ?></a>
                            <div style="font-size: 12px; color: #999; margin-top: 5px;"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                        </li>
                        <?php
                    }
                    wp_reset_postdata();
                }
                ?>
            </ul>
        </aside>
    </div>
</div>

<?php
get_footer();
