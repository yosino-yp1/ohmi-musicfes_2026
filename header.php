<?php

/**
 * header.php
 * サイト共通ヘッダー
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <?php wp_body_open(); ?>

  <?php // ①ロゴ：追従させない（ページ内の通常フローに配置。スクロールで流れる）
        // ②ナビ＋ハンバーガー＋SNS：常にスクロール追従（position:fixed）
        // JSで .is-scrolled（#js-header）／ .is-active（.js-hamburger）／ .is-open（#js-nav）を付与する想定
  ?>
  <header class="header" id="js-header">

    <div class="header__inner u-max-w-1920">
      <h1 class="header__logo">
        <a class="header__logo-link" href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/common/logo.svg" alt="<?php bloginfo('name'); ?> ロゴ" class="header__logo-img">
        </a>
      </h1>
    </div>

    <?php // ここから下（ナビ＋ハンバーガー＋SNS）のみ position:fixed で追従 ?>
    <div class="header__nav-fixed">
      <div class="header__nav-fixed-inner u-max-w-1920">

        <?php // PC専用：常設ナビ＋チケットボタン（768px以下ではハンバーガーメニューに集約し非表示）
        ?>
        <div class="header__nav">
          <ul class="header__nav-list">
            <li class="header__nav-item"><a href="<?php echo esc_url(home_url('/')); ?>/about" class="header__nav-link">音楽祭について</a></li>
            <li class="header__nav-item"><a href="#" class="header__nav-link">テーマ</a></li>
            <li class="header__nav-item"><a href="#" class="header__nav-link">プログラム</a></li>
            <li class="header__nav-item"><a href="#" class="header__nav-link">出演者</a></li>
            <li class="header__nav-item"><a href="<?php echo esc_url(home_url('/')); ?>/access" class="header__nav-link">会場アクセス</a></li>
            <li class="header__nav-item"><a href="<?php echo esc_url(home_url('/')); ?>/news" class="header__nav-link">お知らせ</a></li>
          </ul>
          <a href="#" class="header__ticket-btn">チケット情報</a>
        </div>

        <?php // ハンバーガーメニュー＋SNSアイコン（PC専用・常設表示）をまとめて1つの縦並びブロックに集約
              // ハンバーガーはJSで .is-active（自身）／#js-nav の .is-open を制御（開閉共通の1個に統合）
        ?>
        <div class="header__toggle">
          <button
            type="button"
            class="header__hamburger js-hamburger"
            aria-expanded="false"
            aria-controls="js-nav"
            aria-label="メニューを開閉する">
            <span class="header__hamburger-line"></span>
            <span class="header__hamburger-line"></span>
            <span class="header__hamburger-line"></span>
          </button>

          <?php // SNSリンク：ハンバーガーの下に常設表示（既存サイトのSNS一式を使用／PCのみ。SPはメニュー内に集約） ?>
          <div class="header__sns">
            <a href="#" class="header__sns-link header__sns-link--x" aria-label="X"></a>
            <a href="#" class="header__sns-link header__sns-link--instagram" aria-label="Instagram"></a>
            <a href="#" class="header__sns-link header__sns-link--youtube" aria-label="YouTube"></a>
          </div>
        </div>

      </div>
    </div>

  </header>

  <?php // ハンバーガーメニュー展開時の全画面パネル（PC_menu.png／SP_menu.png準拠）
  ?>
  <nav class="nav" id="js-nav">
    <div class="nav__inner">

      <?php // PC専用：左側の半透明黒オーバーレイ（画像は使用しない。SPでは非表示） ?>
      <div class="nav__visual">
        <p class="nav__visual-logo">
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/common/logo.svg" alt="<?php bloginfo('name'); ?> ロゴ">
        </p>
      </div>

      <div class="nav__body">

        <ul class="nav__list">
          <?php // SP／Tablet専用：トップページへのリンク（PCでは非表示）
          ?>
          <li class="nav__item nav__item--top">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="nav__link">
              <span class="nav__link-en">Top</span>
              <span class="nav__link-ja">トップページ</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Program</span>
              <span class="nav__link-ja">公演プログラム</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">access</span>
              <span class="nav__link-ja">音楽祭について</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Theme</span>
              <span class="nav__link-ja">★フォーマット</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Program</span>
              <span class="nav__link-ja">公演プログラム</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Artist</span>
              <span class="nav__link-ja">出演者</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Access</span>
              <span class="nav__link-ja">会場アクセス</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Tickets</span>
              <span class="nav__link-ja">チケット情報</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">FAQ</span>
              <span class="nav__link-ja">よくある質問</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Partners</span>
              <span class="nav__link-ja">開催パートナー</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">News</span>
              <span class="nav__link-ja">お知らせ</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Archive</span>
              <span class="nav__link-ja">アーカイブ</span>
            </a>
          </li>
          <li class="nav__item">
            <a href="#" class="nav__link">
              <span class="nav__link-en">Experience</span>
              <span class="nav__link-ja">体験</span>
            </a>
          </li>
        </ul>

        <?php // SP／Tablet専用：SNSアイコン（PCはヘッダー常設の .header__sns と重複するため非表示）
        ?>
        <div class="nav__sns">
          <a href="#" class="nav__sns-link nav__sns-link--x" aria-label="X"></a>
          <a href="#" class="nav__sns-link nav__sns-link--instagram" aria-label="Instagram"></a>
          <a href="#" class="nav__sns-link nav__sns-link--youtube" aria-label="YouTube"></a>
        </div>

        <div class="nav__foot">
          <p class="nav__foot-title">お問い合わせ</p>
          <p class="nav__foot-text">
            近江八幡音楽祭　実行委員会 事務局<br>
            〒xxx-xxxx<br>
            滋賀県近江八幡市●●町●●<br>
            TEL: XXXX-XX-XXXX<br>
            （平日X:00 - X:00）<br>
            Mail: sample@example.jp
          </p>
          <ul class="nav__foot-links">
            <li>
              <a href="<?php echo esc_url(home_url('/sitemap/')); ?>" class="nav__foot-link">サイトマップ</a>
            </li>
            <li>
              <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" class="nav__foot-link">プライバシーポリシー</a>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </nav>