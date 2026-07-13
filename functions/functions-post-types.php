<?php
/**
 * 投稿タイプ・タクソノミー・ウィジェット・抜粋
 *
 * @package skj2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// ウィジェットエリア登録
// ============================================================
function skj2026_widgets_init() {
    register_sidebar( [
        'name'          => __( 'サイドバー', 'skj2026' ),
        'id'            => 'sidebar-1',
        'description'   => __( '記事一覧ページのサイドバー', 'skj2026' ),
        'before_widget' => '<div class="widget" id="%1$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );

    register_sidebar( [
        'name'          => __( 'フッターウィジェット', 'skj2026' ),
        'id'            => 'footer-1',
        'description'   => __( 'フッターエリアのウィジェット', 'skj2026' ),
        'before_widget' => '<div class="widget" id="%1$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
}
add_action( 'widgets_init', 'skj2026_widgets_init' );

// ============================================================
// 抜粋文字数
// ============================================================
function skj2026_excerpt_length( $length ) {
    return 80;
}
add_filter( 'excerpt_length', 'skj2026_excerpt_length' );

function skj2026_excerpt_more( $more ) {
    return '…';
}
add_filter( 'excerpt_more', 'skj2026_excerpt_more' );

// ============================================================
// カテゴリー別年別アーカイブ
// ============================================================
function custom_register_query_vars( $vars ) {
    $vars[] = 'archive_year'; // year の代わりに独自の名前を登録
    return $vars;
}
add_filter( 'query_vars', 'custom_register_query_vars' );
