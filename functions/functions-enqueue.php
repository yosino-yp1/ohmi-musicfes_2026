<?php

/**
 * スクリプト・スタイルの読み込み
 *
 * @package MyTheme
 */

if (! defined('ABSPATH')) exit;

// ============================================================
// Google Fontsの事前接続（Preconnect）を出力（W3C完全対応）
// ============================================================
add_action( 'wp_head', function() {
    echo '<link href="https://fonts.googleapis.com" rel="preconnect" crossorigin="anonymous">' . "\n";
    echo '<link href="https://fonts.gstatic.com" rel="preconnect" crossorigin="anonymous">' . "\n";
}, 5 );


// ============================================================
// スクリプトとスタイルの登録・エンキュー
// ============================================================
function mytheme_enqueue_scripts()
{

    // 1. Google Fonts（重複を排除し1つに統合）
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Infant:ital,wght@0,300..700;1,300..700&family=Zen+Kaku+Gothic+Antique:wght@300;400;500;700;900&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'google-fonts-icons',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined',
        [],
        null
    );

    // 2. プラグイン・ライブラリ系CSS (Swiper)
    wp_enqueue_style(
        'swiper-style',
        get_template_directory_uri() . '/assets/css/swiper-bundle.min.css',
        [],
        null
    );

    // 3. テーマ固有のCSS
    // Sass（コンパイル済みのメインCSS）
    wp_enqueue_style(
        'site-style',
        get_template_directory_uri() . '/assets/css/site.min.css',
        [],
        null
    );
    // メインスタイルシート (style.cssのルート)
 //   wp_enqueue_style(
 //       'mytheme-style',
 //       get_stylesheet_uri(),
 //       ['site-style'],
 //       kj2026_VERSION
 //   );

    // 4. プラグイン・ライブラリ系JS (Swiper)
    // WP 6.3以降の機能を利用し、defer属性を付与
    wp_enqueue_script(
        'swiper-script',
        get_template_directory_uri() . '/assets/js/swiper-bundle.min.js',
        [],
        null,
        ['strategy' => 'defer', 'in_footer' => false]
    );

    // 5. テーマ固有のJS（jQuery依存）
wp_enqueue_script(
    'mytheme-main',
    ohmimusicfes2026_URI . '/assets/js/main.js',
    ['jquery'],
    filemtime(get_template_directory() . '/assets/js/main.js'),
    true
);
wp_enqueue_script(
    'mytheme-common',
    ohmimusicfes2026_URI . '/assets/js/common.js',
    ['jquery'],
    ohmimusicfes2026_VERSION,
    true
);

// ★ ここに追加する
wp_enqueue_script(
    'mytheme-header-menu',
    ohmimusicfes2026_URI . '/assets/js/header_menu.js',
    ['jquery'],
    filemtime(get_template_directory() . '/assets/js/header_menu.js'),
    true
);

wp_enqueue_script(
    'mytheme-home-slider',
    ohmimusicfes2026_URI . '/assets/js/home_slider.js',
    ['jquery', 'swiper-script'], // Swiper依存なら追加
    filemtime(get_template_directory() . '/assets/js/home_slider.js'),
    true
);

//    wp_enqueue_script(
//        'mytheme-header',
//        ohmimusicfes2026_URI . '/assets/js/header.js',
//        ['jquery'],
//        ohmimusicfes2026_VERSION,
//        true
//    );

    // コメントリプライ
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    // AjaxなどJSに渡すデータ
    wp_localize_script('mytheme-main', 'mythemeData', [
        'ajaxUrl'  => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('mytheme_nonce'),
        'siteUrl'  => home_url(),
        'themeUri' => get_template_directory_uri(),
    ]);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_scripts');
