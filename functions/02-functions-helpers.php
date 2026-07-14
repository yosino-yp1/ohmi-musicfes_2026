<?php
/**
 * テンプレートタグ・ユーティリティ関数
 * - ohmimusicfes2026_breadcrumb()
 * - ohmimusicfes2026_reading_time()
 * - ohmimusicfes2026_site_logo()
 * - ohmimusicfes2026_pagination()
 *
 * @package ohmimusicfes2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * パンくずリストを出力する
 */
function ohmimusicfes2026_breadcrumb() {
    $separator = '<span class="breadcrumb__sep">›</span>';
    $home_text = __( 'ホーム', 'ohmimusicfes2026' );
    $output    = '<nav class="breadcrumb" aria-label="パンくずリスト">';
    $output   .= '<a href="' . home_url() . '">' . esc_html( $home_text ) . '</a>';

    $add_sep = function() use ( &$output, $separator ) {
        $output .= $separator;
    };

    /*--------------------------------
     * 固定ページ（親子対応）
     --------------------------------*/
    if ( is_page() && !is_front_page() ) {
        $add_sep();

        $parents = get_post_ancestors( get_the_ID() );
        if ( $parents ) {
            $parents = array_reverse( $parents );
            foreach ( $parents as $parent_id ) {
                $output .= '<a href="' . get_permalink( $parent_id ) . '">' . esc_html( get_the_title( $parent_id ) ) . '</a>';
                $add_sep();
            }
        }

        $output .= '<span>' . esc_html( get_the_title() ) . '</span>';
        $output .= '</nav>';
        echo $output;
        return;
    }

    /*--------------------------------
     * カスタム投稿タイプ（階層あり）
     --------------------------------*/
    if ( is_singular() ) {
        $post_type = get_post_type();
        $post_type_obj = get_post_type_object( $post_type );

        // 固定ページ以外の階層型 CPT
        if ( $post_type !== 'post' && $post_type_obj->hierarchical ) {
            $add_sep();

            // CPT のアーカイブ（有効ならリンク）
            if ( $post_type_obj->has_archive ) {
                $output .= '<a href="' . esc_url( get_post_type_archive_link( $post_type ) ) . '">' . esc_html( $post_type_obj->labels->name ) . '</a>';
            } else {
                $output .= '<span>' . esc_html( $post_type_obj->labels->name ) . '</span>';
            }

            // 親投稿
            $parents = get_post_ancestors( get_the_ID() );
            if ( $parents ) {
                $add_sep();
                $parents = array_reverse( $parents );
                foreach ( $parents as $parent_id ) {
                    $output .= '<a href="' . get_permalink( $parent_id ) . '">' . esc_html( get_the_title( $parent_id ) ) . '</a>';
                    $add_sep();
                }
            }

            // 現在の投稿
            $output .= '<span>' . esc_html( get_the_title() ) . '</span>';

            $output .= '</nav>';
            echo $output;
            return;
        }
    }

    /*--------------------------------
     * カスタム投稿タイプ（階層なし）
     --------------------------------*/
    if ( is_singular() && !is_page() ) {
        $post_type = get_post_type();
        $post_type_obj = get_post_type_object( $post_type );

        if ( $post_type !== 'post' && !$post_type_obj->hierarchical ) {
            $add_sep();

            if ( $post_type_obj->has_archive ) {
                $output .= '<a href="' . esc_url( get_post_type_archive_link( $post_type ) ) . '">' . esc_html( $post_type_obj->labels->name ) . '</a>';
            } else {
                $output .= '<span>' . esc_html( $post_type_obj->labels->name ) . '</span>';
            }

            $add_sep();
            $output .= '<span>' . esc_html( get_the_title() ) . '</span>';

            $output .= '</nav>';
            echo $output;
            return;
        }
    }

    /*--------------------------------
     * 通常投稿（カテゴリ）
     --------------------------------*/
    if ( is_single() ) {
        $add_sep();

        $categories = get_the_category();
        if ( $categories ) {
            $cat = $categories[0];
            $output .= '<a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
            $add_sep();
        }

        $output .= '<span>' . esc_html( get_the_title() ) . '</span>';
    }

    /*--------------------------------
     * タグ
     --------------------------------*/
    elseif ( is_tag() ) {
        $add_sep();
        $output .= '<span>' . single_tag_title( '', false ) . '</span>';
    }

    /*--------------------------------
     * アーカイブ
     --------------------------------*/
    elseif ( is_archive() ) {
        $add_sep();
        $output .= '<span>' . esc_html( get_the_archive_title() ) . '</span>';
    }

    /*--------------------------------
     * 検索
     --------------------------------*/
    elseif ( is_search() ) {
        $add_sep();
        $output .= '<span>' . sprintf( __( '「%s」の検索結果', 'ohmimusicfes2026' ), get_search_query() ) . '</span>';
    }

    /*--------------------------------
     * 404
     --------------------------------*/
    elseif ( is_404() ) {
        $add_sep();
        $output .= '<span>404 Not Found</span>';
    }

    $output .= '</nav>';
    echo $output;
}




/**
 * 読了時間を返す
 */
function ohmimusicfes2026_reading_time() {
    $content    = get_post_field( 'post_content', get_the_ID() );
    $word_count = mb_strlen( strip_tags( $content ) );
    $minutes    = max( 1, (int) ceil( $word_count / 500 ) ); // 日本語: 500字/分
    return $minutes . __( '分で読めます', 'ohmimusicfes2026' );
}


/**
 * カスタムロゴまたはサイト名を出力する
 */
function ohmimusicfes2026_site_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        echo '<span class="site-logo">' . esc_html( get_bloginfo( 'name' ) ) . '</span>';
    }
}
