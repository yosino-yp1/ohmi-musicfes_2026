<?php

/**
 * ファイル名: footer.php
 * 概要: フッターテンプレート（BEM設計・セマンティックHTML・ACF無料版対応）
 */

// 共通項目を持つ固定ページID（定義されていない場合のフォールバックとして48334を指定）
$common_page_id = defined('COMMON_PAGE_ID') ? COMMON_PAGE_ID : 48334;
?>

<footer class="footer">
    <div class="footer__inner">

        <?php // ▼▼▼ 追加：footer__bottom（メタ・オフィス・コピーライトを内包） ▼▼▼ 
        ?>
        <div class="footer__bottom u-max-w-1920">
            <?php
            // カスタムフィールドの値を事前に取得
            $footer_opening_hours = display_common_custom_field('footer_opening_hours');
            $footer_opening_days  = display_common_custom_field('footer_opening_days');

            // 【全体の出力条件】営業時間、または営業日の「どちらか片方でも」値があればブロックを表示します
            if (! empty($footer_opening_hours) || ! empty($footer_opening_days)) :
            ?>

                <?php // ①静的なHTML：サイト名で、サイトのトップへリンクする 
                ?>
                <div class="footer__top">
                    <div class="footer__brand">
                        <a class="header__logo-link" href="<?php echo esc_url(home_url('/')); ?>">
                            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/common/logo_white.svg" alt="<?php bloginfo('name'); ?> ロゴ" class="header__logo-img">
                        </a>
                    </div>

                    <?php // ②静的なHTML：ナビゲーション 
                    ?>
                    <nav class="footer__nav">
                        <ul class="footer__nav-list">
                            <li class="footer__nav-item">
                                <a href="#" class="footer__nav-link">情報公開</a>
                            </li>
                            <li class="footer__nav-item">
                                <a href="#" class="footer__nav-link">リンク集</a>
                            </li>
                            <li class="footer__nav-item">
                                <a href=".pdf" class="footer__nav-link footer__nav-link--pdf">個人情報保護方針</a>
                            </li>
                            <li class="footer__nav-item">
                                <a href="#" class="footer__nav-link">サイトマップ</a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="footer__meta">

                    <?php // ③営業時間：値がある場合のみ独立して出力（空なら見出しごと非表示） 
                    ?>
                    <?php if (! empty($footer_opening_hours)) : ?>
                        <div class="footer__meta-row">
                            <span class="footer__meta-label">営業時間</span>
                            <div class="footer__meta-content">
                                <?php echo $footer_opening_hours; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php // ④営業日：値がある場合のみ独立して出力（空なら見出しごと非表示） 
                    ?>
                    <?php if (! empty($footer_opening_days)) : ?>
                        <div class="footer__meta-row">
                            <span class="footer__meta-label">営業日</span>
                            <div class="footer__meta-content">
                                <?php echo $footer_opening_days; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

            <?php // ⑤～⑧：本部および事務所情報（ACF無料版のグループフィールドをループ出力） 
            ?>
            <div class="footer__offices">
                <?php
                // 無料版ACFに対応するため、4つのグループフィールドキーを配列で定義
                // ⑤草津本部（1件目）には、CSSでの差別化を容易にするモディファイアクラスをマッピング
                $office_fields = [
                    'office_kusatsu'  => 'footer__office-card--headquarter', // ⑤ 草津本部
                    'office_otsu'     => '',                                // ⑥ 大津事務所
                    'office_hikone'   => '',                                // ⑦ 彦根事務所
                    'office_hachiman' => '',                                // ⑧ 近江八幡事務所
                ];

                foreach ($office_fields as $field_key => $modifier_class) :
                    // ACFのグループフィールドからデータを配列として一括取得
                    $office_data = get_field($field_key, $common_page_id);

                    if (empty($office_data)) {
                        continue;
                    }

                    // サブフィールドの値を変数に格納（安全性の担保）
                    $name    = isset($office_data['name']) ? $office_data['name'] : '';
                    $address = isset($office_data['address']) ? $office_data['address'] : '';
                    $tel     = isset($office_data['tel']) ? $office_data['tel'] : '';
                    $email   = isset($office_data['email']) ? $office_data['email'] : '';

                    // 保留および未来拡張用の項目（d, f, g, h）もデータとして変数化（他ページ等で再利用可能）
                    $fax         = isset($office_data['fax']) ? $office_data['fax'] : '';
                    $map_embed   = isset($office_data['map_embed']) ? $office_data['map_embed'] : '';
                    $map_url     = isset($office_data['map_url']) ? $office_data['map_url'] : '';
                    $parking_pdf = isset($office_data['parking_pdf']) ? $office_data['parking_pdf'] : '';

                    // 【追加条件】「a:事務所名称」がない場合は、該当のブロック（section）ごと非表示（スキップ）
                    if (empty($name)) {
                        continue;
                    }
                ?>
                    <section class="footer__office-card <?php echo esc_attr($modifier_class); ?>">
                        <h3 class="footer__office-name"><?php echo esc_html($name); ?></h3>

                        <?php // 住所：値がない場合はタグごと非表示 
                        ?>
                        <?php if (! empty($address)) : ?>
                            <p class="footer__office-address"><?php echo esc_html($address); ?></p>
                        <?php endif; ?>

                        <?php // TEL：値がない場合は見出し・ラベルごと非表示 
                        ?>
                        <?php if (! empty($tel)) : ?>
                            <p class="footer__office-tel">
                                TEL : <a href="tel:<?php echo esc_attr(str_replace('-', '', $tel)); ?>"><?php echo esc_html($tel); ?></a>
                            </p>
                        <?php endif; ?>

                        <?php // E-mail：値がない場合は見出し・ラベルごと非表示 ＆ リンク・スパム対策付きに変更 
                        ?>
                        <?php if (! empty($email)) : ?>
                            <p class="footer__office-email">
                                mail : <a href="mailto:<?php echo antispambot($email); ?>"><?php echo antispambot($email); ?></a>
                            </p>
                        <?php endif; ?>

                        <div class="footer__office-action">
                            <?php // 交通アクセスのボタン（一旦保留のためリンクは#） 
                            ?>
                            <a href="#" class="footer__btn">交通アクセス</a>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>

            <?php // ⑨静的なHTML：コピーライト 
            ?>
            <div class="footer__copyright">
                <small class="footer__copyright-text">&copy; Shigaken Kenchiku Jutaku center, All Rights Reserved.</small>
            </div>
        </div>
        <?php // ▲▲▲ 追加ここまで ▲▲▲ 
        ?>

    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>