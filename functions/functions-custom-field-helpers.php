<?php
/**
 * ファイル名: functions-custom-field-helpers.php
 * 概要: カスタムフィールド共通管理・出力処理 ＆ ショートコード登録
 * * 【テンプレート（PHPファイル）での呼び出し例】
 * $postal_code = display_common_custom_field( 'postal_code' );
 * * 【投稿・固定ページ本文でのショートコード呼び出し例】
 * 1. 共通項目（ページID:2）から取得する場合（page_id="common"）
 * [custom_field field="email" page_id="common"]
 * [custom_field field="tel" page_id="common"]
 * * 2. 別の特定のページ（例: ID 5）から取得する場合
 * [custom_field field="siteurl" page_id="5"]
 * * 3. 現在表示しているページ・記事自身から取得する場合
 * [custom_field field="any_field_name"]
 */

// 共通項目の固定ページIDを定数として定義（IDが変わったらここだけ変更すればOK）
if ( ! defined( 'COMMON_PAGE_ID' ) ) {
    define( 'COMMON_PAGE_ID', 48334 );
}

// 1. カスタムフィールドの生の値を取得する基本関数
if ( ! function_exists( 'get_custom_field_value' ) ) {
    function get_custom_field_value( $field_name, $page_id ) {
        $value = get_post_meta( $page_id, $field_name, true );
        return ! empty( $value ) ? $value : null;
    }
}

// 2. 共通項目（ページID:2）の生の値を取得する関数
if ( ! function_exists( 'get_common_custom_field_value' ) ) {
    function get_common_custom_field_value( $field_name ) {
        return get_custom_field_value( $field_name, COMMON_PAGE_ID );
    }
}

// 3. フィールド名に応じて出力HTMLを整形・エスケープする共通関数
// フィールド名に email や tel、siteurl という文字列が含まれていれば、自動的にリンク構造へと整形
if ( ! function_exists( 'format_custom_field_output' ) ) {
    function format_custom_field_output( $field_name, $value ) {
        if ( $value === null || $value === '' ) {
            return '';
        }

        // フィールド名に各キーワードが含まれているかで判定（部分一致に対応）
        if ( strpos( $field_name, 'tel' ) !== false ) {
            // 属性値と表示テキストをそれぞれ安全に処理
            return '<a href="tel:' . esc_attr( $value ) . '">' . esc_html( $value ) . '</a>';

        } elseif ( strpos( $field_name, 'email' ) !== false ) {
            // antispambot関数を使用してメールアドレスをエンティティ化
            $entity_email = antispambot( $value );
            return '<a href="mailto:' . $entity_email . '">' . $entity_email . '</a>';

        } elseif ( strpos( $field_name, 'siteurl' ) !== false ) {
            // URLとして安全な形に整形して出力
            return '<a href="' . esc_url( $value ) . '" target="_blank" rel="noopener">' . esc_html( $value ) . '</a>';

        } else {
            // 住所などに<br>などのHTMLタグが含まれる可能性を考慮し、不要なタグやスクリプトだけを除去
            return wp_kses_post( $value );
        }
    }
}

// 4. テンプレート用：共通項目の出力（表示用）関数
if ( ! function_exists( 'display_common_custom_field' ) ) {
    function display_common_custom_field( $field_name ) {
        $value = get_common_custom_field_value( $field_name );
        return format_custom_field_output( $field_name, $value );
    }
}

// 5. 投稿記事・固定ページ用：ショートコードの定義
if ( ! function_exists( 'custom_field_shortcode' ) ) {
    function custom_field_shortcode( $atts ) {
        $atts = shortcode_atts(
            array(
                'field'   => '',
                'page_id' => get_the_ID(), // デフォルトは現在のページID
            ),
            $atts
        );

        if ( empty( $atts['field'] ) ) {
            return '';
        }

        // page_id="common" と指定された場合は、共通ID（2）に差し替える
        if ( $atts['page_id'] === 'common' ) {
            $atts['page_id'] = COMMON_PAGE_ID;
        }

        $value = get_custom_field_value( $atts['field'], $atts['page_id'] );
        return format_custom_field_output( $atts['field'], $value );
    }
}
add_shortcode( 'custom_field', 'custom_field_shortcode' );

/* ==========================================================================
   ショートコード記述例（エディタに貼り付けて使用）
   ==========================================================================
   ■ 共通のメールアドレス（リンク付き＋スパム対策）を表示
   [custom_field field="email" page_id="common"]

   ■ 共通の電話番号（telリンク付き）を表示
   [custom_field field="tel" page_id="common"]

   ■ 固定ページID「5」に紐づくWebサイトURL（リンク付き）を表示
   [custom_field field="siteurl" page_id="5"]

   ■ この記事（または固定ページ）自身のカスタムフィールド「shop_name」を表示
   [custom_field field="shop_name"]
   ========================================================================== */