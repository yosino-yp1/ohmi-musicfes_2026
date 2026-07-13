<?php 
/* --------------------------------------------------------------
 * h2 の直前にアンカーを1つだけ付与する
 * -------------------------------------------------------------- */
function add_heading_id($content) {
    if (is_single() || is_page() || is_post_type_archive()) {

        // codeタグ内のh2タグは無効
        $pattern_code = '/<code[^>]*>[\s\S]*?<\/code>/i';
        preg_match_all($pattern_code, $content, $matches_code, PREG_SET_ORDER);

        // h2タグ
        $pattern_h2 = '/<h2( class="[^"]*")?>(.*?)<\/h2>/i';

        $i = 0;

        // preg_replace_callback で順番に処理
        $content = preg_replace_callback($pattern_h2, function($matches) use (&$i) {

            $i++;
            $id = 'heading' . $i;

            // 元の h2 タグ
            $original = $matches[0];

            // h2 の前にアンカーを付ける
            return '<div id="'.$id.'" class="anchor"></div>' . $original;

        }, $content);
    }

    return $content;
}
add_action('the_content', 'add_heading_id');


/* --------------------------------------------------------------
 * 関連リンク（ACFカスタムフィールド link_1〜link_10）が
 * 1件でも有効に登録されているか判定する
 * ※footer-links-template.php 側の判定ロジックと揃えている
 * -------------------------------------------------------------- */
function has_related_links( $post_id ) {
    if ( ! $post_id || ! function_exists( 'get_field' ) ) {
        return false;
    }

    for ( $i = 1; $i <= 10; $i++ ) {
        $item = get_field( 'link_' . $i, $post_id );

        if ( ! $item || empty( $item['enabled'] ) ) {
            continue;
        }

        $label = $item['label'] ?: '';
        $type  = $item['link_type'] ?: 'internal';
        $url   = '';

        switch ( $type ) {
            case 'internal':
                if ( ! empty( $item['internal_page'] ) ) {
                    $url = $item['internal_page'];
                    if ( ! $label ) {
                        $page_id = url_to_postid( $item['internal_page'] );
                        if ( $page_id ) {
                            $label = get_the_title( $page_id );
                        }
                    }
                }
                break;

            case 'external':
                if ( ! empty( $item['external_url'] ) ) {
                    $url = $item['external_url'];
                }
                break;

            case 'file':
                if ( ! empty( $item['file'] ) && is_array( $item['file'] ) ) {
                    $url = $item['file']['url'];
                    if ( ! $label ) {
                        $label = $item['file']['title'];
                    }
                }
                break;
        }

        if ( $url && $label ) {
            return true; // 有効なリンクが1件でもあればOK
        }
    }

    return false;
}


/* --------------------------------------------------------------
 * 目次ショートコード [mokuji]
 * -------------------------------------------------------------- */
function add_index_of_contents() {
    global $post;
    $content = $post->post_content;

    // codeタグ内のh2タグは無効
    $pattern_code = '/<code[^>]*>[\s\S]*?<\/code>/i';
    preg_match_all($pattern_code, $content, $matches_code, PREG_SET_ORDER);

    // h2タグ
    $pattern_h2 = '/<h2( class="[^"]*")?>(.*?)<\/h2>/i';

    // 全てのh2タグを取得
    preg_match_all($pattern_h2, $content, $matches_h2, PREG_SET_ORDER);

    $list = '<div class="mokuji"><ul>';
    $i = 0;

    foreach ($matches_h2 as $element) {

        if (strpos($element[0], '<h2') === 0) {
            $i++;
            $id = 'heading' . $i;

            $list .= '<li><a href="' . esc_url(get_permalink()) . '#'.$id.'"><span>' 
                   . $element[2] 
                   . '</span></a></li>';
        }
    }

    // 関連リンクが登録されている場合のみ、目次の最後に「関連リンク」を追加
    // ※関連リンクは footer.php 側（footer-links-template.php）で出力しており、
    //   本文(post_content)には含まれないため、上のh2スキャンでは検出できない。
    //   そのためACFフィールドを直接判定してここで追加している。
    if ( has_related_links( $post->ID ) ) {
        $list .= '<li><a href="' . esc_url(get_permalink()) . '#related-links"><span>関連リンク</span></a></li>';
    }

    $list .= '</ul></div>';

    return $list;
}
add_shortcode('mokuji', 'add_index_of_contents');

?>