<?php
/**
 * 管理画面・ログイン画面のカスタマイズ
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ログイン画面のロゴ変更
function ohmimusicfes2026_login_logo() {
    echo '<style type="text/css">
        .login h1 a {
            background-image: url(' . esc_url( get_template_directory_uri() ) . '/assets/images/common/logo.png) !important;
            width: 324px !important;
            height: 56px !important;
            background-size: contain !important;
        }
    </style>';
}
add_action( 'login_head', 'ohmimusicfes2026_login_logo' );

// 特定のユーザー（kanri, kanri_ohmi-musicfes）以外からメニューを隠す
function ohmimusicfes2026_remove_admin_menus() {
    if ( ! is_user_logged_in() ) return;
    $current_user = wp_get_current_user();
    if ( ! in_array( $current_user->user_login, [ 'kanri','kanri_ohmi-musicfes' ], true ) ) { 
        // メインメニューの非表示
        remove_menu_page( 'edit-comments.php' ); // コメント
        remove_menu_page( 'plugins.php' );       // プラグイン
        remove_menu_page( 'tools.php' );         // ツール
        remove_menu_page( 'options-general.php' ); // 設定
        remove_menu_page( 'zipaddr-config' );    // zipaddr-jp
        remove_menu_page( 'cptui_main_menu' );   // CPT UI
        remove_menu_page( 'password-protected' ); // Password Protected
        remove_menu_page( 'ai1wm_export' );      // All-in-One WP Migration
        remove_menu_page( 'wpcf7' );             // Contact Form 7
        remove_menu_page( 'aiowpsec' );          // All In One WP Security

        // サブメニューの非表示
        remove_submenu_page( 'themes.php', 'themes.php' ); // テーマ
        remove_submenu_page( 'themes.php', 'widgets.php' ); // ウィジェット
        remove_submenu_page( 'themes.php', 'theme-editor.php' ); // テーマエディター
        remove_submenu_page( 'edit.php', 'edit-tags.php?taxonomy=post_tag' ); // タグ
        remove_submenu_page( 'index.php', 'update-core.php' ); // 更新
        remove_submenu_page( 'upload.php', 'ewww-image-optimizer-bulk' ); // EWWW
    }
}
add_action( 'admin_menu', 'ohmimusicfes2026_remove_admin_menus', 999 );

// 管理者以外からダッシュボードウィジェットと「ようこそ」を隠す
function ohmimusicfes2026_remove_dashboard_widgets() {
    if ( ! is_user_logged_in() ) return;
    $current_user = wp_get_current_user();
    if ( ! in_array( $current_user->user_login, [ 'kanri','kanri_ohmi-musicfes' ], true ) ) {
        remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' ); // 概要
        remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );  // アクティビティ
        remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' ); // クイックドラフト
        remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );     // WPニュース
        remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' ); // サイトヘルス
    }
}
add_action( 'wp_dashboard_setup', 'ohmimusicfes2026_remove_dashboard_widgets' );

function ohmimusicfes2026_hide_welcome_panel() {
    if ( ! is_user_logged_in() ) return;
    $current_user = wp_get_current_user();
    if ( ! in_array( $current_user->user_login, [ 'kanri','kanri_ohmi-musicfes' ], true ) ) {
        $user_id = get_current_user_id();
        if ( get_user_meta( $user_id, 'show_welcome_panel', true ) ) {
            update_user_meta( $user_id, 'show_welcome_panel', 0 );
        }
    }
}
add_action( 'load-index.php', 'ohmimusicfes2026_hide_welcome_panel' );

// 管理バーのカスタマイズ（ロゴ、コメント、新規追加の削除）
function ohmimusicfes2026_remove_admin_bar_menus( $wp_admin_bar ) {
    $wp_admin_bar->remove_menu( 'wp-logo' );
    $wp_admin_bar->remove_menu( 'comments' );
    $wp_admin_bar->remove_menu( 'new-content' );
}
add_action( 'admin_bar_menu', 'ohmimusicfes2026_remove_admin_bar_menus', 999 );

// ログイン時フロントでツールバー非表示
add_filter( 'show_admin_bar', '__return_false' );