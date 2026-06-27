<?php
/**
 * 首页模板
 */
get_header();
?>

<!-- Banner区域 -->
<section class="banner">
    <div class="container banner-container">
        <div class="banner-content">
            <h1><?php bloginfo( 'name' ); ?></h1>
            <p class="subtitle"><?php bloginfo( 'url' ); ?></p>
            <p class="invite-code">
                <?php _e( '172号卡官方邀请码：', '172hkgw' ); ?>
                <span id="inviteCode"><?php echo esc_html( hkgw_get_option( 'hkgw_invite_code', '959421' ) ); ?></span>
            </p>
            <div style="display:flex; gap:24px; margin-top:20px;">
                <a href="#" class="btn btn-primary btn-pulse"><?php _e( '在线选号', '172hkgw' ); ?></a>
                <a href="#" class="btn btn-primary btn-pulse"><?php _e( '申请加盟', '172hkgw' ); ?></a>
            </div>
        </div>
        <div class="banner-image">
            <?php 
            if ( has_post_thumbnail() ) {
                the_post_thumbnail();
            } else {
                ?><img src="<?php echo get_template_directory_uri(); ?>/images/banner.png" alt="<?php bloginfo( 'name' ); ?>"><?php
            }
            ?>
        </div>
    </div>
</section>

<!-- 流量卡商品展示区域 -->
<section class="product-list" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '最新上架流量卡套餐', '172hkgw' ); ?></h2>
            <p><?php _e( '多款正规运营商套餐，低月租大流量，全国均可办理', '172hkgw' ); ?></p>
        </div>

        <div class="product-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 30px;">
            <?php
            $products = hkgw_get_products( 6 );
            $count = 0;
            if ( $products->have_posts() ) {
                while ( $products->have_posts() ) {
                    $products->the_post();
                    $count++;
                    $is_extra = $count > 3 ? ' extra-product' : '';
                    ?>
                    <div class="product-item<?php echo esc_attr( $is_extra ); ?>" style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 12px rgba(0,0,0,0.06); transition:0.3s; display:flex; flex-direction:column;">
                        <div class="product-img" style="width:100%; overflow:hidden; height: 200px;">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: 100%; object-fit: cover; display: block;' ) );
                            }
                            ?>
                        </div>
                        <div style="padding:20px; flex: 1; display: flex; flex-direction: column; justify-content: flex-end;">
                            <h4 style="font-size:16px; margin:0 0 12px; color:#111; font-weight:bold; line-height:1.5; height:48px; overflow:hidden; display:flex; align-items:center;">
                                <?php the_title(); ?>
                            </h4>
                            <div style="display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap; height:32px; align-items:center; overflow:hidden;">
                                <?php
                                $status = get_post_meta( get_the_ID(), '_product_status', true );
                                if ( $status ) {
                                    $statuses = explode( ',', $status );
                                    $colors = array( '#ffeccb', '#e6ffe6', '#ffe6f2' );
                                    $text_colors = array( '#e67700', '#2da44e', '#ff54a7' );
                                    foreach ( $statuses as $key => $stat ) {
                                        $color_key = $key % count( $colors );
                                        ?>
                                        <span style="background:<?php echo esc_attr( $colors[$color_key] ); ?>; color:<?php echo esc_attr( $text_colors[$color_key] ); ?>; padding:5px 12px; border-radius:6px; font-size:13px;"><?php echo esc_html( trim( $stat ) ); ?></span>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                            <div style="display:grid; grid-template-columns: 1fr 1fr 1fr 1fr; border:1px solid #eee; border-radius:8px; margin-bottom:18px; height:80px;">
                                <?php
                                $price = get_post_meta( get_the_ID(), '_product_price', true );
                                $flow = get_post_meta( get_the_ID(), '_product_flow', true );
                                $target_flow = get_post_meta( get_the_ID(), '_product_target_flow', true );
                                $calls = get_post_meta( get_the_ID(), '_product_calls', true );
                                ?>
                                <div style="text-align:center; padding:0 6px; border-right:1px solid #eee; display:flex; flex-direction:column; justify-content:center;">
                                    <div style="font-size:20px; color:#f43f5e; font-weight:bold;">¥<?php echo esc_html( $price ); ?></div>
                                    <div style="font-size:12px; color:#777; margin-top:4px;"><?php _e( '月租费用', '172hkgw' ); ?></div>
                                </div>
                                <div style="text-align:center; padding:0 6px; border-right:1px solid #eee; display:flex; flex-direction:column; justify-content:center;">
                                    <div style="font-size:20px; color:#007bff; font-weight:bold;"><?php echo esc_html( $flow ); ?>G</div>
                                    <div style="font-size:12px; color:#777; margin-top:4px;"><?php _e( '通用流量', '172hkgw' ); ?></div>
                                </div>
                                <div style="text-align:center; padding:0 6px; border-right:1px solid #eee; display:flex; flex-direction:column; justify-content:center;">
                                    <div style="font-size:20px; color:#007bff; font-weight:bold;"><?php echo esc_html( $target_flow ); ?>G</div>
                                    <div style="font-size:12px; color:#777; margin-top:4px;"><?php _e( '定向流量', '172hkgw' ); ?></div>
                                </div>
                                <div style="text-align:center; padding:0 6px; display:flex; flex-direction:column; justify-content:center;">
                                    <div style="font-size:20px; color:#007bff; font-weight:bold;"><?php echo esc_html( $calls ); ?></div>
                                    <div style="font-size:12px; color:#777; margin-top:4px;"><?php _e( '通话分钟', '172hkgw' ); ?></div>
                                </div>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; height:40px;">
                                <span style="font-size:14px; color:#333; white-space:nowrap;">
                                    👥 <?php _e( '年龄：', '172hkgw' ); ?>
                                    <?php echo esc_html( get_post_meta( get_the_ID(), '_product_age_range', true ) ); ?>
                                </span>
                                <a href="#" style="padding:9px 22px; background:#0066ff; color:#fff; border-radius:30px; text-decoration:none; font-size:15px; font-weight:bold; white-space:nowrap;"><?php _e( '立即办理', '172hkgw' ); ?></a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                ?><p><?php _e( '暂无产品', '172hkgw' ); ?></p><?php
            }
            ?>
        </div>

        <!-- 展开/收起按钮 -->
        <div style="text-align:center; margin-top:40px;">
            <button id="toggleProductBtn" style="padding:10px 28px; border:1px solid #007bff; background:#fff; color:#007bff; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s;"><?php _e( '查看更多套餐', '172hkgw' ); ?></button>
        </div>
    </div>
</section>

<!-- 商品数量统计模块 -->
<section class="product-stats" style="padding: 60px 0; background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '平台商品统计', '172hkgw' ); ?></h2>
            <p><?php _e( '实时更新的商品数据统计', '172hkgw' ); ?></p>
        </div>
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-top: 30px;">
            <div class="stat-item" style="background: linear-gradient(135deg, #0066ff 0%, #00ccff 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="totalProducts"><?php echo esc_html( wp_count_posts( 'product' )->publish ); ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;">款</span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '在线流量卡套餐', '172hkgw' ); ?></div>
            </div>

            <div class="stat-item" style="background: linear-gradient(135deg, #00cc88 0%, #00ff99 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="avgPrice"><?php 
                        $avg_price = 0;
                        $products = hkgw_get_products( -1 );
                        $total_price = 0;
                        $product_count = 0;
                        if ( $products->have_posts() ) {
                            while ( $products->have_posts() ) {
                                $products->the_post();
                                $price = get_post_meta( get_the_ID(), '_product_price', true );
                                if ( $price ) {
                                    $total_price += floatval( $price );
                                    $product_count++;
                                }
                            }
                            wp_reset_postdata();
                            $avg_price = $product_count > 0 ? round( $total_price / $product_count, 2 ) : 0;
                        }
                        echo esc_html( $avg_price );
                    ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;">元</span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '平均月租价格', '172hkgw' ); ?></div>
            </div>

            <div class="stat-item" style="background: linear-gradient(135deg, #ff6b6b 0%, #ff9999 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="avgFlow"><?php 
                        $avg_flow = 0;
                        $products = hkgw_get_products( -1 );
                        $total_flow = 0;
                        $flow_count = 0;
                        if ( $products->have_posts() ) {
                            while ( $products->have_posts() ) {
                                $products->the_post();
                                $flow = get_post_meta( get_the_ID(), '_product_flow', true );
                                if ( $flow ) {
                                    $total_flow += floatval( $flow );
                                    $flow_count++;
                                }
                            }
                            wp_reset_postdata();
                            $avg_flow = $flow_count > 0 ? round( $total_flow / $flow_count, 0 ) : 0;
                        }
                        echo esc_html( $avg_flow );
                    ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;">GB</span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '平均流量配置', '172hkgw' ); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- 最新文章展示区域 -->
<section class="articles-section" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '最新资讯', '172hkgw' ); ?></h2>
            <p><?php _e( '了解最新的号卡资讯和行业动态', '172hkgw' ); ?></p>
        </div>

        <div class="articles-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; margin-top: 30px;">
            <?php
            $articles = hkgw_get_latest_articles( 3 );
            if ( $articles->have_posts() ) {
                while ( $articles->have_posts() ) {
                    $articles->the_post();
                    ?>
                    <div class="article-card" style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s; display: flex; flex-direction: column;">
                        <div class="article-image" style="width: 100%; height: 200px; overflow: hidden;">
                            <?php 
                            if ( has_post_thumbnail() ) {
                                the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: 100%; object-fit: cover;' ) );
                            } else {
                                ?><img src="<?php echo get_template_directory_uri(); ?>/images/placeholder.png" alt="<?php the_title(); ?>"><?php
                            }
                            ?>
                        </div>
                        <div class="article-content" style="padding: 24px; flex: 1; display: flex; flex-direction: column;">
                            <div class="article-date" style="font-size: 12px; color: #999; margin-bottom: 8px;"><?php echo get_the_date( 'Y-m-d' ); ?></div>
                            <h3 class="article-title" style="font-size: 18px; color: #111; font-weight: bold; margin-bottom: 12px; line-height: 1.4; flex-grow: 1;"><a href="<?php the_permalink(); ?>" style="text-decoration: none; color: #111;"><?php the_title(); ?></a></h3>
                            <p class="article-excerpt" style="font-size: 14px; color: #666; line-height: 1.6; margin-bottom: 16px;"><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                            <a href="<?php the_permalink(); ?>" class="article-link" style="color: #0066ff; text-decoration: none; font-weight: bold; font-size: 14px;"><?php _e( '阅读更多 →', '172hkgw' ); ?></a>
                        </div>
                    </div>
                    <?php
                }
                wp_reset_postdata();
            } else {
                ?><p><?php _e( '暂无文章', '172hkgw' ); ?></p><?php
            }
            ?>
        </div>
    </div>
</section>

<!-- 特性区域 -->
<section class="features" style="padding: 60px 0; background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '为什么选择172号卡？', '172hkgw' ); ?></h2>
            <p><?php _e( '我们提供最优质的流量卡分销服务，助力您的业务增长', '172hkgw' ); ?></p>
        </div>
        <div class="features-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 30px;">
            <div class="feature-card" style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <div class="feature-icon" style="font-size: 48px; margin-bottom: 20px;">💰</div>
                <h3 style="font-size: 20px; margin-bottom: 12px; color: #111;"><?php _e( '全网最高的佣金', '172hkgw' ); ?></h3>
                <p style="color: #777; font-size: 14px; line-height: 1.6;"><?php _e( '全网最高佣金，注册即享一级代理分佣，赢在起跑线', '172hkgw' ); ?></p>
            </div>
            <div class="feature-card" style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <div class="feature-icon" style="font-size: 48px; margin-bottom: 20px;">📦</div>
                <h3 style="font-size: 20px; margin-bottom: 12px; color: #111;"><?php _e( '零库存压力', '172hkgw' ); ?></h3>
                <p style="color: #777; font-size: 14px; line-height: 1.6;"><?php _e( '所有流量卡品平台一键分销，没有压货库存烦恼，创业路上轻装上阵', '172hkgw' ); ?></p>
            </div>
            <div class="feature-card" style="background: white; padding: 30px; border-radius: 12px; text-align: center; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <div class="feature-icon" style="font-size: 48px; margin-bottom: 20px;">⭐</div>
                <h3 style="font-size: 20px; margin-bottom: 12px; color: #111;"><?php _e( '金牌代理', '172hkgw' ); ?></h3>
                <p style="color: #777; font-size: 14px; line-height: 1.6;"><?php _e( '日均推广号卡10万单！运营商金牌合作伙伴！安全稳定！', '172hkgw' ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- 数据统计区域 -->
<section class="stats" style="padding: 60px 0; background: #f8f9fa;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '当前服务数据', '172hkgw' ); ?></h2>
            <p><?php _e( '持续增长的数字见证我们的实力与信誉', '172hkgw' ); ?></p>
        </div>
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; margin-top: 30px;">
            <div class="stat-item" style="background: linear-gradient(135deg, #0066ff 0%, #00ccff 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="partnersCount"><?php echo esc_html( hkgw_get_option( 'hkgw_partners_count', '0' ) ); ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;"><?php _e( '万', '172hkgw' ); ?></span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '合作商数量', '172hkgw' ); ?></div>
            </div>
            <div class="stat-item" style="background: linear-gradient(135deg, #0066ff 0%, #00ccff 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="fundingCount"><?php echo esc_html( hkgw_get_option( 'hkgw_funding_count', '0' ) ); ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;"><?php _e( '亿', '172hkgw' ); ?></span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '累计垫资', '172hkgw' ); ?></div>
            </div>
            <div class="stat-item" style="background: linear-gradient(135deg, #0066ff 0%, #00ccff 100%); padding: 40px 30px; border-radius: 12px; color: white; text-align: center;">
                <div class="stat-number" style="font-size: 48px; font-weight: bold; margin-bottom: 10px;">
                    <span id="salesCount"><?php echo esc_html( hkgw_get_option( 'hkgw_sales_count', '0' ) ); ?></span>
                    <span class="stat-unit" style="font-size: 24px; margin-left: 5px;"><?php _e( '亿', '172hkgw' ); ?></span>
                </div>
                <div class="stat-text" style="font-size: 16px; opacity: 0.9;"><?php _e( '累计销售卡量', '172hkgw' ); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- 常见问题区域 -->
<section class="home-news" style="padding: 60px 0; background: #fff;">
    <div class="container">
        <div class="section-title">
            <h2><?php _e( '常见问题', '172hkgw' ); ?></h2>
            <p><?php _e( '了解172号卡平台常见问题与解答', '172hkgw' ); ?></p>
        </div>
        <div class="news-grid" style="display: grid; gap: 24px; margin-top: 30px;">
            <div class="news-item" style="background: #fff; padding: 20px 24px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <h4 style="font-size: 18px; color: #007bff; margin-bottom: 12px;"><?php _e( '代理加盟需要什么条件？', '172hkgw' ); ?></h4>
                <p style="font-size: 15px; line-height: 1.7; color: #555;"><?php _e( '平台0门槛加盟，无需囤货，注册即可成为一级代理，拿全网顶级佣金。', '172hkgw' ); ?></p>
            </div>
            <div class="news-item" style="background: #fff; padding: 20px 24px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <h4 style="font-size: 18px; color: #007bff; margin-bottom: 12px;"><?php _e( '流量卡套餐是否长期有效？', '172hkgw' ); ?></h4>
                <p style="font-size: 15px; line-height: 1.7; color: #555;"><?php _e( '全部运营商官方正规套餐，合约清晰，无隐性扣费，结算稳定不冻结。', '172hkgw' ); ?></p>
            </div>
            <div class="news-item" style="background: #fff; padding: 20px 24px; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: 0.3s;">
                <h4 style="font-size: 18px; color: #007bff; margin-bottom: 12px;"><?php _e( '流量卡包邮吗？多久发货？', '172hkgw' ); ?></h4>
                <p style="font-size: 15px; line-height: 1.7; color: #555;"><?php _e( '平台所有流量卡均免费包邮、全程顺丰/EMS速递，审核通过后24小时内极速发货，全国可发，到货快、激活简单。', '172hkgw' ); ?></p>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
