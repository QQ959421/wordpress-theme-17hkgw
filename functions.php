<?php
/**
 * 172号卡官网 WordPress 主题函数
 * Theme functions and definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 主题版本
define( 'THEME_VERSION', '1.0.0' );

/**
 * 主题设置
 */
function hkgw_setup() {
	// 添加主题支持
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );

	// 注册菜单
	register_nav_menus( array(
		'primary' => __( '主菜单', '172hkgw' ),
		'footer'  => __( '页脚菜单', '172hkgw' ),
	) );
}
add_action( 'after_setup_theme', 'hkgw_setup' );

/**
 * 加载样式和脚本
 */
function hkgw_enqueue_assets() {
	// 主样式
	wp_enqueue_style( 'hkgw-style', get_stylesheet_uri(), array(), THEME_VERSION );
	wp_enqueue_style( 'hkgw-responsive', get_template_directory_uri() . '/css/responsive.css', array(), THEME_VERSION );

	// Font Awesome
	wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0' );

	// 主脚本
	wp_enqueue_script( 'hkgw-main', get_template_directory_uri() . '/js/main.js', array(), THEME_VERSION, true );
	wp_enqueue_script( 'hkgw-menu', get_template_directory_uri() . '/js/menu.js', array(), THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'hkgw_enqueue_assets' );

/**
 * 自定义产品文章类型
 */
function hkgw_register_product_post_type() {
	register_post_type( 'product', array(
		'labels' => array(
			'name'               => __( '产品', '172hkgw' ),
			'singular_name'      => __( '产品', '172hkgw' ),
			'add_new'            => __( '添加新产品', '172hkgw' ),
			'add_new_item'       => __( '添加新产品', '172hkgw' ),
			'edit_item'          => __( '编辑产品', '172hkgw' ),
			'new_item'           => __( '新产品', '172hkgw' ),
			'view_item'          => __( '查看产品', '172hkgw' ),
			'search_items'       => __( '搜索产品', '172hkgw' ),
			'not_found'          => __( '未找到产品', '172hkgw' ),
			'not_found_in_trash' => __( '回收站中未找到产品', '172hkgw' ),
		),
		'public'             => true,
		'has_archive'        => true,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-cart',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest'       => true,
	) );
}
add_action( 'init', 'hkgw_register_product_post_type' );

/**
 * 为产品添加自定义字段
 */
function hkgw_add_product_meta_box() {
	add_meta_box(
		'product_details',
		__( '产品详情', '172hkgw' ),
		'hkgw_product_meta_box_callback',
		'product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'hkgw_add_product_meta_box' );

function hkgw_product_meta_box_callback( $post ) {
	$price = get_post_meta( $post->ID, '_product_price', true );
	$flow = get_post_meta( $post->ID, '_product_flow', true );
	$target_flow = get_post_meta( $post->ID, '_product_target_flow', true );
	$calls = get_post_meta( $post->ID, '_product_calls', true );
	$age_range = get_post_meta( $post->ID, '_product_age_range', true );
	$status = get_post_meta( $post->ID, '_product_status', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="product_price"><?php _e( '月租费用（¥）', '172hkgw' ); ?></label></th>
			<td><input type="number" step="0.01" id="product_price" name="product_price" value="<?php echo esc_attr( $price ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="product_flow"><?php _e( '通用流量（GB）', '172hkgw' ); ?></label></th>
			<td><input type="number" step="0.01" id="product_flow" name="product_flow" value="<?php echo esc_attr( $flow ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="product_target_flow"><?php _e( '定向流量（GB）', '172hkgw' ); ?></label></th>
			<td><input type="number" step="0.01" id="product_target_flow" name="product_target_flow" value="<?php echo esc_attr( $target_flow ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="product_calls"><?php _e( '通话分钟', '172hkgw' ); ?></label></th>
			<td><input type="number" id="product_calls" name="product_calls" value="<?php echo esc_attr( $calls ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="product_age_range"><?php _e( '年龄范围', '172hkgw' ); ?></label></th>
			<td><input type="text" id="product_age_range" name="product_age_range" value="<?php echo esc_attr( $age_range ); ?>" placeholder="如：18-50周岁" /></td>
		</tr>
		<tr>
			<th><label for="product_status"><?php _e( '状态标签（逗号分隔）', '172hkgw' ); ?></label></th>
			<td><input type="text" id="product_status" name="product_status" value="<?php echo esc_attr( $status ); ?>" placeholder="如：无需选号,需传照片" /></td>
		</tr>
	</table>
	<?php
}

/**
 * 保存产品元数据
 */
function hkgw_save_product_meta( $post_id ) {
	if ( isset( $_POST['product_price'] ) ) {
		update_post_meta( $post_id, '_product_price', sanitize_text_field( $_POST['product_price'] ) );
	}
	if ( isset( $_POST['product_flow'] ) ) {
		update_post_meta( $post_id, '_product_flow', sanitize_text_field( $_POST['product_flow'] ) );
	}
	if ( isset( $_POST['product_target_flow'] ) ) {
		update_post_meta( $post_id, '_product_target_flow', sanitize_text_field( $_POST['product_target_flow'] ) );
	}
	if ( isset( $_POST['product_calls'] ) ) {
		update_post_meta( $post_id, '_product_calls', sanitize_text_field( $_POST['product_calls'] ) );
	}
	if ( isset( $_POST['product_age_range'] ) ) {
		update_post_meta( $post_id, '_product_age_range', sanitize_text_field( $_POST['product_age_range'] ) );
	}
	if ( isset( $_POST['product_status'] ) ) {
		update_post_meta( $post_id, '_product_status', sanitize_text_field( $_POST['product_status'] ) );
	}
}
add_action( 'save_post', 'hkgw_save_product_meta' );

/**
 * 获取最新文章
 */
function hkgw_get_latest_articles( $count = 3 ) {
	$args = array(
		'post_type'      => 'post',
		'posts_per_page' => $count,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	return new WP_Query( $args );
}

/**
 * 获取所有产品
 */
function hkgw_get_products( $per_page = -1 ) {
	$args = array(
		'post_type'      => 'product',
		'posts_per_page' => $per_page,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	return new WP_Query( $args );
}

/**
 * 主题定制选项
 */
function hkgw_customize_register( $wp_customize ) {
	// 站点信息
	$wp_customize->add_section( 'hkgw_site_info', array(
		'title'    => __( '172号卡设置', '172hkgw' ),
		'priority' => 30,
	) );

	// 邀请码
	$wp_customize->add_setting( 'hkgw_invite_code', array(
		'default'           => '959421',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hkgw_invite_code', array(
		'label'       => __( '官方邀请码', '172hkgw' ),
		'section'     => 'hkgw_site_info',
		'type'        => 'text',
	) );

	// 合作商数量
	$wp_customize->add_setting( 'hkgw_partners_count', array(
		'default'           => '3',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hkgw_partners_count', array(
		'label'       => __( '合作商数量（万）', '172hkgw' ),
		'section'     => 'hkgw_site_info',
		'type'        => 'text',
	) );

	// 累计垫资
	$wp_customize->add_setting( 'hkgw_funding_count', array(
		'default'           => '10',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hkgw_funding_count', array(
		'label'       => __( '累计垫资（亿）', '172hkgw' ),
		'section'     => 'hkgw_site_info',
		'type'        => 'text',
	) );

	// 累计销售卡量
	$wp_customize->add_setting( 'hkgw_sales_count', array(
		'default'           => '20',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'hkgw_sales_count', array(
		'label'       => __( '累计销售卡量（亿）', '172hkgw' ),
		'section'     => 'hkgw_site_info',
		'type'        => 'text',
	) );
}
add_action( 'customize_register', 'hkgw_customize_register' );

/**
 * 获取主题选项
 */
function hkgw_get_option( $option_name, $default = '' ) {
	return get_theme_mod( $option_name, $default );
}
