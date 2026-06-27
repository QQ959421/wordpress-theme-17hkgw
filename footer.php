<?php
/**
 * 页面底部模板
 */
?>

    <!-- 页脚 -->
    <footer>
        <div class="footer-contact">
            <div class="contact-section">
                <div class="contact-card">
                    <div class="contact-icon">🐧</div>
                    <div class="contact-details">
                        <h4><?php _e( '联系QQ', '172hkgw' ); ?></h4>
                        <div class="qrcode-wrapper">
                            <?php 
                            $qq_qr = get_theme_mod( 'hkgw_qq_qr', '' );
                            if ( $qq_qr ) {
                                ?><img src="<?php echo esc_url( $qq_qr ); ?>" alt="QQ" class="qrcode"><?php
                            } else {
                                ?><img src="<?php echo get_template_directory_uri(); ?>/images/placeholder.png" alt="QQ" class="qrcode"><?php
                            }
                            ?>
                            <p class="qrcode-desc"><?php _e( '扫码添加QQ', '172hkgw' ); ?></p>
                        </div>
                    </div>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">💬</div>
                    <div class="contact-details">
                        <h4><?php _e( '微信咨询', '172hkgw' ); ?></h4>
                        <div class="qrcode-wrapper">
                            <?php 
                            $wechat_qr = get_theme_mod( 'hkgw_wechat_qr', '' );
                            if ( $wechat_qr ) {
                                ?><img src="<?php echo esc_url( $wechat_qr ); ?>" alt="微信" class="qrcode"><?php
                            } else {
                                ?><img src="<?php echo get_template_directory_uri(); ?>/images/placeholder.png" alt="微信" class="qrcode"><?php
                            }
                            ?>
                            <p class="qrcode-desc"><?php _e( '扫码添加微信', '172hkgw' ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="footer-content">
                <div class="copyright">
                    <span><?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?> - <?php bloginfo( 'description' ); ?></span>
                    <span class="beian">
                        <a href="https://beian.miit.gov.cn/" target="_blank"><?php _e( '京ICP备2025133413号-1', '172hkgw' ); ?></a>
                    </span>
                </div>
                <div class="footer-links-box">
                    <h5><?php _e( '友情链接', '172hkgw' ); ?></h5>
                    <div class="footer-links">
                        <?php
                        wp_nav_menu( array(
                            'theme_location' => 'footer',
                            'fallback_cb'    => 'hkgw_default_footer_menu',
                            'echo'           => true,
                        ) );
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
