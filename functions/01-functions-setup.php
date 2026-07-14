<?php
/**
 * テーマ基本設定
 * - 定数定義
 * - テーマサポート
 * - コンテンツ幅
 *
 * @package ohmimusicfes2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// 定数定義
// ============================================================
define( 'ohmimusicfes2026_VERSION', '1.0.0' );
define( 'ohmimusicfes2026_DIR',     get_template_directory() );
define( 'ohmimusicfes2026_URI',     get_template_directory_uri() );


// ============================================================
// テーマサポート
// ============================================================
function ohmimusicfes2026_setup() {
    // --------------------------------------------------------
    // 翻訳サポート（/wp-content/languages/themes から優先読み込み）
    // --------------------------------------------------------
    $domain = 'ohmimusicfes2026'; // テキストドメイン名
    $locale = determine_locale(); // 現在表示しているサイトの言語を取得
    $mofile = WP_LANG_DIR . '/themes/' . $domain . '-' . $locale . '.mo';

    if ( file_exists( $mofile ) ) {
        // 1. まず /wp-content/languages/themes/ を見にいく
        load_textdomain( $domain, $mofile );
    } else {
        // 2. なければ保険として、親テーマ内の languages フォルダを見にいく
        load_theme_textdomain( $domain, get_template_directory() . '/languages' );
    }

    // タイトルタグをWordPressに管理させる
    add_theme_support( 'title-tag' );

    // アイキャッチ画像
    add_theme_support( 'post-thumbnails' );
    set_post_thumbnail_size( 1200, 675, true );
    add_image_size( 'card', 720, 405, true );
    add_image_size( 'hero', 1920, 1080, true );

    // カスタムロゴ
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    // HTMLでのフィードリンク自動出力
    add_theme_support( 'automatic-feed-links' );

    // Gutenberg: 幅広・フルワイドブロック
    add_theme_support( 'align-wide' );

    // Gutenberg: エディタースタイル
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor.css' );

    // HTML5マークアップ
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ] );

    // ナビゲーションメニュー登録（テキストドメインをohmimusicfes2026に統一）
    register_nav_menus( [
        'footer'   => __( 'フッターナビゲーション', 'ohmimusicfes2026' ),
        'footer_2' => __( 'フッターナビゲーション2', 'ohmimusicfes2026' ),
    ] );
}
add_action( 'after_setup_theme', 'ohmimusicfes2026_setup' );


// ============================================================
// その他の全体設定（過去functionsより移行）
// ============================================================
// WP5.3以降の巨大画像（2560px以上）の自動リサイズを無効化
add_filter( 'big_image_size_threshold', '__return_false' );

// WP5.5以降のサイトマップ自動生成機能を無効化
add_filter( 'wp_sitemaps_enabled', '__return_false' );

// ギャラリーのリンク先をデフォルトで「メディアファイル」に変更
function ohmimusicfes2026_image_gallery_default_link( $settings ) {
    $settings['galleryDefaults']['link'] = 'file';
    return $settings;
}
add_filter( 'media_view_settings', 'ohmimusicfes2026_image_gallery_default_link' );

// 画像の挿入タグを単純化（srcsetとsizesの削除）
add_filter( 'wp_calculate_image_sizes', '__return_false', 99 );
add_filter( 'wp_calculate_image_srcset', '__return_false', 99 );
add_filter( 'wp_get_attachment_image_attributes', function( $attr ) {
    if ( isset( $attr['sizes'] ) ) unset( $attr['sizes'] );
    if ( isset( $attr['srcset'] ) ) unset( $attr['srcset'] );
    return $attr;
}, 10, 1 );

// カスタムフィールドのクラス名を body_class に追加
function ohmimusicfes2026_add_custom_body_class( $classes ) {
    if ( is_page() ) {
        $custom_class = get_post_meta( get_the_ID(), 'body_class', true );
        if ( ! empty( $custom_class ) ) {
            $classes[] = esc_attr( $custom_class );
        }
    }
    return $classes;
}
add_filter( 'body_class', 'ohmimusicfes2026_add_custom_body_class' );