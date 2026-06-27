<?php
/**
 * 主题辅助函数
 */

/**
 * 默认菜单
 */
function hkgw_default_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . __( '首页', '172hkgw' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/news/' ) ) . '">' . __( '新闻', '172hkgw' ) . '</a></li>';
    echo '<li><a href="#">' . __( '关于我们', '172hkgw' ) . '</a></li>';
    echo '</ul>';
}

/**
 * 默认页脚菜单
 */
function hkgw_default_footer_menu() {
    echo '<a href="https://www.wadh.cn/" style="color:#ccc;margin:0 8px;text-decoration:none;">我爱导航</a>';
    echo '<a href="https://www.wapay.cn/" style="color:#ccc;margin:0 8px;text-decoration:none;">我爱易支付</a>';
}
