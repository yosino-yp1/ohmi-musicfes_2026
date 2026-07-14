<?php
/**
 * エディタ（Gutenberg / Classic）の設定
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ブロックエディターの利用可能ブロックを制限
add_filter( 'allowed_block_types_all', function( $allowed_block_types, $block_editor_context ) {
    return [
        'core/paragraph', 'core/heading', 'core/list', 'core/list-item', 'core/freeform', // ← 'core/list-item' を追加
        'core/image', 'core/gallery', 'core/column', 'core/columns',
        'core/separator', 'core/shortcode', 'core/button', 'core/buttons', 'core/spacer'
    ];
}, 10, 2 );

// デフォルトのブロックパターンを非表示
add_action( 'after_setup_theme', function() {
    remove_theme_support( 'core-block-patterns' );
} );

// TinyMCE Advancedの設定（フォントサイズ変更と表のスタイル自動付与防止）
function ohmimusicfes2026_customize_tinymce_settings( $mceInit ) {
    $mceInit['fontsize_formats'] = "小さい(S)=75% 普通(M)=100% やや大きい(L)=125% 大きい(XL)=150%";
    
    $invalid_style = [
        'table' => 'width height',
        'th'    => 'width height',
        'td'    => 'width height'
    ];
    $mceInit['table_default_styles'] = wp_json_encode( $invalid_style );
    $mceInit['table_resize_bars']    = false;
    $mceInit['object_resizing']      = "img";

    return $mceInit;
}
add_filter( 'tiny_mce_before_init', 'ohmimusicfes2026_customize_tinymce_settings', 5 );