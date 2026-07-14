<?php

/**
 * ファイル名: footer.php
 * 概要: フッターテンプレート（BEM設計・セマンティックHTML）
 */
?>

<footer class="footer">
    <div class="footer__inner u-max-w-1920">

        <div class="footer__top">

            <?php // ①ブランドエリア：ロゴ＋お問い合わせ先 
            ?>
            <div class="footer__brand">
                <a class="footer__logo-link" href="<?php echo esc_url(home_url('/')); ?>">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/common/logo.svg" alt="<?php bloginfo('name'); ?> ロゴ" class="footer__logo-img">
                </a>

                <address class="footer__contact">
                    近江八幡音楽祭　実行委員会 事務局<br>
                    〒xxx-xxxx<br>
                    滋賀県近江八幡市●●町●●<br>
                    TEL: XXXX-XX-XXXX（平日X:00 - X:00）<br>
                    Mail: <a href="mailto:sample@example.jp">sample@example.jp</a>
                </address>

                        <?php // ③SNSリンク：既存サイトのSNS一式を使用 
        ?>
        <div class="footer__sns">
            <a href="#" class="footer__sns-link footer__sns-link--x" aria-label="X"></a>
            <a href="#" class="footer__sns-link footer__sns-link--instagram" aria-label="Instagram"></a>
            <a href="#" class="footer__sns-link footer__sns-link--youtube" aria-label="YouTube"></a>
        </div> 

            </div>

            <?php // ②ナビゲーション：header.php の常設ナビ＋メニュー内リンクと同項目 
            ?>
            <nav class="footer__nav" aria-label="フッターナビゲーション">
                <p>お問い合わせ</p>
                <address class="footer__contact">
                    近江八幡音楽祭　実行委員会 事務局<br>
                    〒xxx-xxxx<br>
                    滋賀県近江八幡市●●町●●<br>
                    TEL: XXXX-XX-XXXX（平日X:00 - X:00）<br>
                    Mail: <a href="mailto:sample@example.jp">sample@example.jp</a>
                    <p>開催期間中、各種メディアによる取材活用、</p>
                </address>
                <ul class="footer__nav-list">
                    <li class="footer__nav-item"><a href="<?php echo esc_url(home_url('/sitemap/')); ?>" class="footer__nav-link">サイトマップ</a></li>
                    <li class="footer__nav-item"><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="footer__nav-link">プライバシーポリシー</a></li>
                </ul>
            </nav>

        </div>



        <?php // ④コピーライト 
        ?>
        <div class="footer__bottom">
            <small class="footer__copyright">&copy; <?php echo esc_html(date('Y')); ?> Oumihachiman Music Festival. Allrights Reserved.</small>
        </div>

    </div>
</footer>
<?php wp_footer(); ?>
</body>

</html>