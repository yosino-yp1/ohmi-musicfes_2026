<?php
/**
 * フィルター・ショートコード・コンテンツ操作系の機能
 * - 画像キャプションのショートコード改修
 * - 自動スラッグ生成
 * - 画像リンクへのズームアイコン追加
 *
 * @package ohmimusicfes2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ============================================================
// 1. 画像キャプションのショートコード改修（不要なwidthスタイルを削除）
// ============================================================
/**
 * デフォルトのcaptionショートコードを上書きし、不要なwidthのインラインスタイルを削除します。
 * (PHP 8.0 対応: extract() を廃止)
 */
function ohmimusicfes2026_img_caption_shortcode( $attr, $content = null ) {
    if ( ! isset( $attr['caption'] ) ) {
        // 元のコードで消えていた \s を修正
        if ( preg_match( '#((?:<a [^>]+>\s*)?<img [^>]+>(?:\s*</a>)?)(.*)#is', $content, $matches ) ) {
            $content = $matches[1];
            $attr['caption'] = trim( $matches[2] );
        }
    }

    // 他のプラグイン等がフックしている場合はそちらを優先
    $output = apply_filters( 'img_caption_shortcode', '', $attr, $content );
    if ( $output !== '' ) {
        return $output;
    }

    $atts = shortcode_atts( [
        'id'      => '',
        'align'   => 'alignnone',
        'width'   => '',
        'caption' => ''
    ], $attr, 'caption' );

    $id      = $atts['id'];
    $align   = $atts['align'];
    $width   = (int) $atts['width'];
    $caption = $atts['caption'];

    if ( 1 > $width || empty( $caption ) ) {
        return $content;
    }

    $id_attr = $id ? 'id="' . esc_attr( $id ) . '" ' : '';

    return '<div ' . $id_attr . 'class="wp-caption ' . esc_attr( $align ) . '">' . do_shortcode( $content ) . '<p class="wp-caption-text">' . $caption . '</p></div>';
}

add_action( 'init', function() {
    remove_shortcode( 'caption' );
    add_shortcode( 'caption', 'ohmimusicfes2026_img_caption_shortcode' );
});


// ============================================================
// 2. 自動スラッグ生成（日本語スラッグを「投稿タイプ-ID」に自動変換）
// ============================================================
/**
 * 記事保存時にスラッグが日本語（URLエンコードされた状態）の場合、自動的に投稿タイプ+IDに変更します。
 */
function ohmimusicfes2026_auto_post_slug( $slug, $post_ID, $post_status, $post_type ) {
    // スラッグがURLエンコードされた日本語（%xx%xxのような形式）になっているか判定
    if ( preg_match( '/(%[0-9a-f]{2})+/i', $slug ) ) {
        $slug = utf8_uri_encode( $post_type ) . '-' . $post_ID;
    }
    return $slug;
}
add_filter( 'wp_unique_post_slug', 'ohmimusicfes2026_auto_post_slug', 10, 4 );


// ============================================================
// 3. 画像リンクへのズームアイコン追加（アクセシビリティ・alt属性の保持を考慮）
// ============================================================
/**
 * コンテンツ内の画像リンク（.jpg, .png 等）に自動でズームアイコン(SVG)を付与します。
 * メディアライブラリのalt属性も適切に補完します。
 */
function ohmimusicfes2026_add_image_icon_zoom( $content ) {
    // 投稿、固定ページ、カスタム投稿タイプのみで実行（フィードや添付ファイルページは除外）
    if ( is_singular() && ! is_feed() && ! is_attachment() ) {
        // imgタグを含むaタグを正規表現で検索
        $pattern = '/<a href="([^"]+)"([^>]*)><img([^>]*)src="([^"]+)"([^>]*?)(\/?)><\/a>/i';

        $content = preg_replace_callback( $pattern, function ( $matches ) {
            $link_url                  = $matches[1];
            $link_attributes           = $matches[2];
            $img_attributes_before_src = $matches[3];
            $img_url                   = $matches[4];
            $img_attributes_after_src  = $matches[5];

            // 画像の添付IDを取得し、管理画面で設定されたALTテキストを取得
            $attachment_id = attachment_url_to_postid( $img_url );
            $meta_alt_text = $attachment_id ? get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) : '';

            $current_img_tag_attrs = $img_attributes_before_src . ' src="' . $img_url . '"' . $img_attributes_after_src;

            // 既存のalt属性を抽出
            preg_match( '/alt="([^"]*)"/i', $current_img_tag_attrs, $existing_alt_matches );
            $existing_alt = isset( $existing_alt_matches[1] ) ? $existing_alt_matches[1] : '';

            $final_alt_text_to_use = $existing_alt;
            // 既存のaltが空で、かつメディアライブラリからのaltが存在する場合
            if ( empty( $existing_alt ) && ! empty( $meta_alt_text ) ) {
                $final_alt_text_to_use = $meta_alt_text;
            }

            // imgタグのalt属性を更新または追加
            if ( strpos( $current_img_tag_attrs, 'alt="' ) === false ) {
                $img_tag_attrs_with_alt = trim( $current_img_tag_attrs ) . ' alt="' . esc_attr( $final_alt_text_to_use ) . '"';
            } else {
                $img_tag_attrs_with_alt = preg_replace( '/alt="[^"]*"/i', 'alt="' . esc_attr( $final_alt_text_to_use ) . '"', $current_img_tag_attrs );
            }

            $img_tag = '<img ' . trim( $img_tag_attrs_with_alt ) . '>';

            // 画像ファイルへのリンクかどうか判定
            if ( preg_match( '/\.(jpg|jpeg|png|gif|bmp|webp)$/i', $link_url ) ) {
                $svg_path = get_template_directory() . '/img/common/icon_zoom.svg';

                // SVGファイルが存在するか確認
                if ( file_exists( $svg_path ) ) {
                    $svg_icon = file_get_contents( $svg_path );
                    if ( $svg_icon !== false ) {
                        // SVGにアクセシビリティのためのaria-labelを追加
                        $svg_icon = str_replace( '<svg', '<svg aria-label="画像を拡大"', $svg_icon );
                        return '<a href="' . $link_url . '" class="img_zoom"' . $link_attributes . '>' . $img_tag . '<div class="icon_zoom">' . $svg_icon . '</div></a>';
                    }
                }
            }

            // 画像リンクではない、またはSVGがない場合は元のaタグを返す
            return '<a href="' . $link_url . '"' . $link_attributes . '>' . $img_tag . '</a>';

        }, $content );
    }
    return $content;
}
add_filter( 'the_content', 'ohmimusicfes2026_add_image_icon_zoom' );


// ============================================================
// W3Cバリデーション対応: void要素の不要な末尾スラッシュ( />)を削除
// ============================================================
function ohmimusicfes2026_remove_trailing_slashes( $html ) {
    return str_replace( ' />', '>', $html );
}

// スクリプトとスタイルのタグから削除
add_filter( 'style_loader_tag', 'ohmimusicfes2026_remove_trailing_slashes' );
add_filter( 'script_loader_tag', 'ohmimusicfes2026_remove_trailing_slashes' );

// 画像系タグから削除（アイキャッチやコンテンツ内の画像用）
add_filter( 'post_thumbnail_html', 'ohmimusicfes2026_remove_trailing_slashes' );
add_filter( 'get_image_tag', 'ohmimusicfes2026_remove_trailing_slashes' );