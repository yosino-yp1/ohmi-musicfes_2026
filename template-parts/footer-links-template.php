<?php
/**
 * フッタ関連リンク 出力テンプレート
 * footer.php （または各テンプレートのフッタ部分）に配置してください。
 *
 * 前提: 「footer-links-acf.json」をACF管理画面からインポート済みで、
 * 対象ページに「フッタ関連リンク」フィールドグループ（link_1?link_10）が
 * 表示されていること。
 */

$footer_links = [];

for ( $i = 1; $i <= 10; $i++ ) {
    $item = get_field( 'link_' . $i ); // 現在の投稿(ページ)から取得

    if ( ! $item || empty( $item['enabled'] ) ) {
        continue; // 未使用・無効なリンクはスキップ
    }

    $label = $item['label'] ?: '';
    $type  = $item['link_type'] ?: 'internal';
    $url   = '';
    $target_blank = false;

    switch ( $type ) {
        case 'internal':
            if ( ! empty( $item['internal_page'] ) ) {
                // page_linkフィールドはデフォルトでURL文字列を返す（IDではない）
                $url = esc_url( $item['internal_page'] );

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
                $url = esc_url( $item['external_url'] );
                $target_blank = true;
            }
            break;

        case 'file':
            if ( ! empty( $item['file'] ) && is_array( $item['file'] ) ) {
                $url = esc_url( $item['file']['url'] );
                if ( ! $label ) {
                    $label = $item['file']['title'];
                }
                $target_blank = true;
            }
            break;
    }

    // URLもラベルも無ければ表示しない
    if ( ! $url || ! $label ) {
        continue;
    }

    $footer_links[] = [
        'order'  => isset( $item['order'] ) ? (int) $item['order'] : ( $i * 10 ),
        'label'  => $label,
        'url'    => $url,
        'blank'  => $target_blank,
        'type'   => $type,
    ];
}

// 「表示順」フィールドの数値で並び替え（小さい順）
usort( $footer_links, function( $a, $b ) {
    return $a['order'] <=> $b['order'];
} );
?>

<?php if ( ! empty( $footer_links ) ) : // 1件もない場合は枠ごと非表示 ?>
<section id="related-links" class="footer-related-links">
    <div class="footer-related-links__heading">
        <p class="footer-related-links__eyebrow">RELATED LINKS</p>
        <h2 class="footer-related-links__title">関連リンク</h2>
    </div>

    <div class="footer-related-links__grid">
        <?php foreach ( $footer_links as $link ) : ?>
            <a
                href="<?php echo esc_url( $link['url'] ); ?>"
                class="footer-related-links__card"
                <?php if ( 'file' === $link['type'] ) : ?>aria-label="<?php echo esc_attr( $link['label'] ); ?>（PDF等ファイル）"<?php endif; ?>
                <?php if ( $link['blank'] ) : ?>target="_blank" rel="noopener noreferrer"<?php endif; ?>
            >
                <span class="footer-related-links__label"><?php echo esc_html( $link['label'] ); ?></span>
                <span class="footer-related-links__arrow" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 10H16M16 10L11 5M16 10L11 15" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>