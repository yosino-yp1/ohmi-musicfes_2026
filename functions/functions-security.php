<?php
/**
 * セキュリティ強化
 *
 * @package ohmimusicfes2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// WordPressバージョン、不要なheadタグ、RSSフィードリンク削除
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'adjacent_posts_rel_link_wp_head' );
remove_action( 'wp_head', 'feed_links', 2 );
remove_action( 'wp_head', 'feed_links_extra', 3 );

// 絵文字スクリプトの完全削除
function ohmimusicfes2026_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );     
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );  
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}
add_action( 'init', 'ohmimusicfes2026_disable_emojis' );

// 管理者（Author）ユーザーページの非表示（?author=1 などのアクセスを404へ）
add_filter( 'author_rewrite_rules', '__return_empty_array' );
function ohmimusicfes2026_disable_author_archive() {
    if ( ! is_admin() && ( isset($_GET['author']) || preg_match('#/author/.+#', $_SERVER['REQUEST_URI']) ) ) {
        wp_redirect( home_url( '/404' ) );
        exit;
    }
}
add_action( 'init', 'ohmimusicfes2026_disable_author_archive' );

// REST APIの制限（非ログインユーザーのみ投稿一覧、ユーザー情報の取得を無効化）
function ohmimusicfes2026_filter_rest_endpoints( $endpoints ) {
    // ログイン済みの場合は制限しない（投稿記事詳細が表示されない不具合が発生したため追加 20260609）
    if ( is_user_logged_in() ) {
        return $endpoints;
    }
    if ( isset( $endpoints['/wp/v2/posts'] ) ) unset( $endpoints['/wp/v2/posts'] );
    if ( isset( $endpoints['/wp/v2/posts/(?P<id>[\d]+)'] ) ) unset( $endpoints['/wp/v2/posts/(?P<id>[\d]+)'] );
    if ( isset( $endpoints['/wp/v2/users'] ) ) unset( $endpoints['/wp/v2/users'] );
    if ( isset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] ) ) unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    return $endpoints;
}
add_filter( 'rest_endpoints', 'ohmimusicfes2026_filter_rest_endpoints', 10, 1 );

// メディアページをnoindexに設定
function ohmimusicfes2026_add_noindex_attachment() {
    if ( is_attachment() ) {
        echo '<meta name="robots" content="noindex,follow" >' . "\n";
    }
}
add_action( 'wp_head', 'ohmimusicfes2026_add_noindex_attachment' );


// ============================================================
// head内のさらなる整理（不要なタグの出力停止）
// ============================================================
// DNSプリフェッチ（s.w.org）を削除
add_filter( 'wp_resource_hints', function( $hints, $relation_type ) {
    if ( 'dns-prefetch' === $relation_type ) {
        return array_diff( wp_list_pluck( $hints, 'href' ), [ 'https://s.w.org/images/core/emoji/11.0.0/svg/' ] );
    }
    return $hints;
}, 10, 2 );

// wp-global-stylesのインラインCSSやSVGフィルタを削除（テーマ独自のCSSのみで制御する場合）
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );

// REST APIのリンクタグ (<link rel="https://api.w.org/" ...>) をheadから削除
remove_action( 'wp_head', 'rest_output_link_wp_head' );

// oEmbedのリンクタグ (<link rel="alternate" type="application/json+oembed" ...>) をheadから削除
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );


// ============================================================
// W3C対応: WordPress標準の robots メタタグの /> を > に置換
// （「検索エンジンがサイトをインデックスしないようにする」設定時など）
// ============================================================
// 標準の出力をキャンセル
remove_action( 'wp_head', 'wp_robots', 1 );
remove_action( 'wp_head', 'wp_no_robots' ); // 念のため古いフックも解除

function ohmimusicfes2026_custom_wp_robots() {
    $robots = apply_filters( 'wp_robots', [] );

    // 「検索エンジンがサイトをインデックスしないようにする」にチェックが入っている場合
    if ( ! get_option( 'blog_public' ) ) {
        $robots['noindex']  = true;
        $robots['nofollow'] = true;
    }

    if ( empty( $robots ) ) {
        return;
    }

    $robots_strings = [];
    foreach ( $robots as $directive => $value ) {
        if ( is_string( $value ) ) {
            $robots_strings[] = "{$directive}:{$value}";
        } elseif ( $value ) {
            $robots_strings[] = $directive;
        }
    }

    $robots_str = implode( ', ', $robots_strings );
    
    // シングルクォーテーションをダブルクォーテーションに統一し、末尾の /> を > に変更して出力
    echo '<meta name="robots" content="' . esc_attr( $robots_str ) . '">' . "\n";
}
add_action( 'wp_head', 'ohmimusicfes2026_custom_wp_robots', 1 );