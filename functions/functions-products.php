<?php
/**
 * products と product_cat のURL衝突を完全に解消する最終スクリプト
 */
function my_custom_products_rewrite_rules() {
    // 1. カテゴリーページの交通整理
    add_rewrite_rule(
        '^products/([^/]+)/?$',
        'index.php?product_cat=$matches[1]',
        'top'
    );
    
    // 2. 個別記事ページの交通整理（最優先で「個別記事」として処理させる）
    add_rewrite_rule(
        '^products/([^/]+)/([^/]+)/?$',
        'index.php?post_type=products&name=$matches[2]',
        'top'
    );
}
add_action( 'init', 'my_custom_products_rewrite_rules', 99 ); // 優先度を99にして最優先で実行