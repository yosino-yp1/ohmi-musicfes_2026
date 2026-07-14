<?php

/**
 * メインインデックステンプレート（固定ページ・フォールバック用）
 *
 * @package ohmimusicfes2026
 */
get_header();
?>

<main id="main">
  <?php
  if (have_posts()) :
    while (have_posts()) :
      the_post();
  ?>
<br><br><br><br><br>




  <?php
  // ============================================================
  // ② アイキャッチ画像（背景）の取得処理
  // ============================================================
  $bg_image_url = get_template_directory_uri() . '/assets/images/common/page-title__bg.png';
  if (has_post_thumbnail()) {
    $bg_image_url = get_the_post_thumbnail_url(null, 'full');
  }
  ?>
  <div class="page-header is-empty">
  <!-- ② 背景画像エリア（48pxの高さになります） -->
    <div class="page-header__bg" style="background-image: url('<?php echo esc_url($bg_image_url); ?>');"></div>

  <!-- ③ タイトルの文字が入る部分（空にすることで高さを0にし、非表示にします） -->
  <div class="page-header__container"></div>

  <!-- ④・⑤ ナビゲーションエリア -->
  <div class="page-header__nav-wrapper">
    <!-- ④ ナビゲーションの背景レイヤー（自動的に 48px + 16px = 64px の高さになります） -->
    <div class="page-header__nav-bg"></div>
    
    <!-- ⑤ ④の上にかぶさる装飾レイヤー -->
    <div class="page-header__nav-overlap"></div>

    <!-- ナビゲーションのコンテンツ枠（空にすることで高さを0にします） -->
    <div class="page-header__nav-container"></div>
  </div>
</div>  

      <section class="section">
        <div class="container">
          <div class="entry-content">
            <?php the_content(); ?>
          </div>
        </div>
      </section>

    <?php
    endwhile;
  else :
    // ページが存在しない、または記事が見つからない場合のフォールバック表示
    ?>
    <div class="page-header page-header--no-image">
      <div class="container">
        <h1 class="page-header__title"><?php esc_html_e('記事が見つかりませんでした', 'ohmimusicfes2026'); ?></h1>
      </div>
    </div>

    <section class="page404">
      <div class="container">
        <div class="entry-content">
          <p class="not-found__desc"><?php esc_html_e('お探しのキーワード、またはカテゴリーに該当する記事はありません。別のキーワードでお試しください。', 'ohmimusicfes2026'); ?></p>
          <p class="btnB is-dark">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn--primary"><?php esc_html_e('ホームへ戻る', 'ohmimusicfes2026'); ?></a>
          </p>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>

<?php get_footer(); ?>