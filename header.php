<?php
/**
 * 页面头部模板
 */
?>
<!DOCTYPE html>
<html lang="<?php language_attributes(); ?>">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <!-- 导航栏 -->
    <header>
        <div class="header-container">
            <div class="logo">
                <?php 
                if ( has_custom_logo() ) {
                    the_custom_logo();
                } else {
                    ?>
                    <div class="logo-text"><?php bloginfo( 'name' ); ?></div>
                    <?php
                }
                ?>
            </div>

            <!-- 导航菜单 -->
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'fallback_cb'    => 'hkgw_default_menu',
            ) );
            ?>

            <!-- 汉堡菜单按钮 -->
            <button class="hamburger" id="hamburger">
                <span class="hamburger-icon"><i class="fas fa-bars"></i></span>
                <span class="close-icon"><i class="fas fa-times"></i></span>
            </button>
        </div>
    </header>
