<?php

/**
 * front-page.php
 * トップページ専用テンプレート
 *
 * @package ohmimusicfes2026
 */

get_header();
?>

<main id="home">

  <!-- ============================================
       Hero: 自動切替スライダー + 丸型プログレスバー
       スライド背景は pc_main_slide-01〜03.jpg を使用
       （assets/images/home/ 配下に配置。パスは _home.scss 側で指定）
       ============================================ -->
  <section class="hero u-max-w-1920 l-container--width-b">
    <div
      class="hero__slider js-hero-slider"
      role="region"
      aria-roledescription="carousel"
      aria-label="トップページ ビジュアルスライド">
      <ul class="hero__list">
        <li class="hero__slide hero__slide--1 is-active" aria-hidden="false"></li>
        <li class="hero__slide hero__slide--2" aria-hidden="true"></li>
        <li class="hero__slide hero__slide--3" aria-hidden="true"></li>
      </ul>

      <!-- スクリーンリーダー向け現在スライド通知 -->
      <p class="sr-only js-hero-live" aria-live="polite"></p>
    </div>

    <!-- Hero 右カラム：会員向けリンクカード（変更なし） -->
    <div class="hero__cards">
      <img src="<?php echo get_theme_file_uri('/assets/images/home/catch.png'); ?>" alt="城下の饗宴" class="hero__card-badge">

    </div>
  </section>

  <?php
  /* ============================================================
     NEWS：お知らせ
     ※ category.php / _news.scss の取得ロジック・構造・スタイルを
       最大限使い回し、front-page.php には最新5件のみを表示する。
     ============================================================ */

  // 「news」カテゴリー（親）とその子カテゴリーを取得（category.php の①CATEGORYと同じ処理）
  $news_parent_category = get_category_by_slug('news');
  $news_term_ids   = array();
  $news_child_cats = array();
  if ($news_parent_category) {
    $news_term_ids[] = $news_parent_category->term_id;
    $news_child_cats = get_categories(array(
      'child_of'   => $news_parent_category->term_id,
      'hide_empty' => 1,
    ));
    foreach ($news_child_cats as $child_cat) {
      $news_term_ids[] = $child_cat->term_id;
    }
  }

  // ⑥「重要なお知らせ」（スラッグ：n4）記事を優先取得
  $important_news_query = new WP_Query(array(
    'post_type'           => 'post',
    'category_name'       => 'n4',
    'posts_per_page'      => 5,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
  ));
  $important_news_ids = wp_list_pluck($important_news_query->posts, 'ID');

  // 通常のお知らせ記事（重要なお知らせを除く）
  $regular_news_query = new WP_Query(array(
    'post_type'           => 'post',
    'category__in'        => $news_term_ids,
    'posts_per_page'      => 5,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'post__not_in'        => $important_news_ids,
    'ignore_sticky_posts' => true,
  ));

  // ⑥ 重要なお知らせを最新記事より上に表示しつつ、最新5件のみに絞り込む
  $news_posts = array_slice(
    array_merge($important_news_query->posts, $regular_news_query->posts),
    0,
    5
  );

  // ⑨ 投稿日が最も新しい記事のIDを判定（NEW表示は最新1件のみに付与）
  $latest_news_id = 0;
  if (!empty($news_posts)) {
    $posts_by_date = $news_posts;
    usort($posts_by_date, function ($a, $b) {
      return strtotime($b->post_date) - strtotime($a->post_date);
    });
    $latest_news_id = $posts_by_date[0]->ID;
  }

  /* ============================================================
     TOPICS：トピックス（ドラッグ操作対応の横スクロールスライダー）
     ※「topics」カテゴリーが付与された記事のうち、最新4件を表示する。
       NEWS セクション内の新しい行として表示するため、
       独自の見出し・一覧ボタンは持たない（デザインに準拠）。
     ============================================================ */

  $topics_category = get_category_by_slug('topics');

  $topics_query = new WP_Query(array(
    'post_type'           => 'post',
    'category_name'       => 'topics',
    'posts_per_page'      => 4,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
  ));
  $topics_posts = $topics_query->posts;
  ?>
  <section class="news category-section">
    <div class="container news__inner l-container--width-b u-max-w-1920">

      <?php /* ①②③ 左カラム：見出し・カテゴリー一覧・お知らせ一覧ボタン */ ?>
      <div class="news__aside">
        <?php /* ① 見出し（header.php dropdown__label / dropdown__title と同フォント・同字間） */ ?>
<div class="c-section-head">
        <p class="c-section-head__label">お知らせ</p>
        <h3 class="c-section-head__title">News</h3>
      </div>
      </div>


      <a href="<?php echo $news_parent_category ? esc_url(get_category_link($news_parent_category->term_id)) : esc_url(home_url('/news/')); ?>" class="news__all-btn c-link-arrow">
        <span class="c-link-arrow__text">お知らせ一覧</span>
        <span class="c-link-arrow__icon" aria-hidden="true"></span>
      </a>

      <?php /* ④〜⑪ 右カラム：記事一覧（category.php の記事ループ・処理を使い回し） */ ?>
      <div class="news__main">
        <div class="news-list">
          <?php if (!empty($news_posts)) : ?>
            <?php foreach ($news_posts as $post) : setup_postdata($post); ?>
              <?php
              // ⑤⑥⑦ 記事に登録されたカテゴリー・タグを取得
              $post_categories = get_the_category();
              $is_important     = false;
              foreach ($post_categories as $post_cat) {
                if ($post_cat->slug === 'n4') {
                  $is_important = true;
                }
              }

              // ⑩ ACFのURL・ファイル設定によるリンク先の出し分け
              $acf_url   = get_field('url');
              $acf_blank = get_field('blank');
              $acf_file  = get_field('file');

              $link_href   = get_permalink();
              $link_target = '';

              if (!empty($acf_url)) {
                $link_href = esc_url($acf_url);
                if ($acf_blank) {
                  $link_target = ' target="_blank" rel="noopener noreferrer"';
                }
              } elseif (!empty($acf_file)) {
                $file_url = is_array($acf_file) && isset($acf_file['url']) ? $acf_file['url'] : (is_string($acf_file) ? $acf_file : '');
                if ($file_url) {
                  $link_href = esc_url($file_url);
                  if (preg_match('/\.pdf$/i', $file_url)) {
                    $link_target = ' target="_blank" rel="noopener noreferrer"';
                  }
                }
              }
              ?>

              <article class="news-list__item<?php echo $is_important ? ' is-important' : ''; ?>">
                <div class="news-list__content">
                  <div class="news-list__meta">
                    <time class="news-list__date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
                      <?php echo get_the_date('Y.m.d'); ?>
                    </time>

                    <?php
                    foreach ($post_categories as $post_cat) {
                      if ($post_cat->slug !== 'news') {
                        $slug_class   = esc_attr($post_cat->slug);
                        $display_name = ($post_cat->slug === 'n3') ? '研修・イベント' : $post_cat->name;
                        echo '<span class="news-list__category news-list__category--' . $slug_class . '">' . esc_html($display_name) . '</span>';
                      }
                    }
                    ?>

                    <div class="news-list__tag">
                      <?php
                      $post_tags = get_the_tags();
                      if (!empty($post_tags)) {
                        foreach ($post_tags as $post_tag) {
                          echo '<span>' . esc_html($post_tag->name) . '</span>';
                        }
                      }
                      ?>
                    </div>
                  </div>

                  <h3 class="news-list__title">
                    <a href="<?php echo esc_url($link_href); ?>" <?php echo $link_target; ?> class="news-list__link">

                      <span class="news-list__link-text">
                        <?php the_title(); ?>

                      </span>
                    </a>
                  </h3>
                </div>

                <?php /* ⑥矢印：サムネイルの有無に関わらず常にカード右端に表示するため、
                         .news-list__content / .news-list__thumbnail と同階層
                         （.news-list__item 直下の最後の要素）に配置する（_home.scss参照） */ ?>
                <span class="news-list__arrow icon" aria-hidden="true"></span>

              </article>
            <?php endforeach;
            wp_reset_postdata(); ?>
          <?php else : ?>
            <p class="news-list__empty">お知らせはありません。</p>
          <?php endif; ?>
        </div>
      </div>

      <?php /* ⑫ NEWS セクション内の新しい行：トピックス（横スライダー） */ ?>
      <div class="news__topics">
        <?php if (!empty($topics_posts)) : ?>
          <ul class="topics-slider js-topics-slider" aria-label="トピックス スライダー">
            <?php foreach ($topics_posts as $post) : setup_postdata($post); ?>
              <?php
              $post_categories  = get_the_category();
              $display_category = '';
              foreach ($post_categories as $post_cat) {
                if ($post_cat->slug !== 'topics') {
                  $display_category = $post_cat->name;
                  break;
                }
              }
              if ($display_category === '' && $topics_category) {
                $display_category = $topics_category->name;
              }
              ?>
              <li class="topics-slider__item">
                <a href="<?php echo esc_url(get_permalink()); ?>" class="topics-slider__link">
                  <?php if (has_post_thumbnail()) : ?>
                    <div class="topics-slider__thumbnail">
                      <?php the_post_thumbnail('large', array(
                        'class' => 'topics-slider__image',
                        'alt'   => get_the_title(),
                      )); ?>
                    </div>
                  <?php endif; ?>

                  <div class="topics-slider__body">
                    <div class="topics-slider__meta">
                      <time class="topics-slider__date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
                        <?php echo get_the_date('Y.m.d'); ?>
                      </time>
                      <?php if ($display_category !== '') : ?>
                        <span class="topics-slider__category"><?php echo esc_html($display_category); ?></span>
                      <?php endif; ?>
                    </div>
                    <h3 class="topics-slider__title"><?php the_title(); ?></h3>
                  </div>
                </a>
              </li>
            <?php endforeach;
            wp_reset_postdata(); ?>
          </ul>
        <?php else : ?>
          <p class="topics-slider__empty">トピックスはありません。</p>
        <?php endif; ?>
      </div>

    </div>
  </section>

  <?php

  /* ============================================================
     カスタム投稿タイプ「service」（取扱業務）の親ページを取得。
     ACFフィールドグループ「取扱業務【親ページのみ有効】」は
     post_type = service の親ページにのみ適用されるため、
     post_parent = 0 で親記事だけを取得する。
     並び順は管理画面（並び替え）の menu_order に準拠。
     ============================================================ */
  $service_query = new WP_Query(array(
    'post_type'           => 'service',
    'post_parent'         => 0,
    'posts_per_page'      => -1,
    'orderby'             => 'menu_order',
    'order'               => 'ASC',
    'ignore_sticky_posts' => true,
  ));
  ?>
  <!-- ============================================
       ABOUT：近江八幡音楽祭について
       ============================================ -->
  <section class="about">
    <div class="about__bg" aria-hidden="true"></div>
    <div class="container access__inner u-max-w-1920 l-container--width-b u-max-w-1920">
      <div class="c-section-head">
        <p class="c-section-head__label">近江八幡音楽祭について</p>
        <h3 class="c-section-head__title">About</h3>
      </div>
      <p class="about__text">
        近江八幡という美しい歴史都市で、<br>
        一年に二日だけ現れる特別な文化体験
      </p>
      <a href="#" class="access__btn">近江八幡音楽祭について<span class="access__arrow" aria-hidden="true">→</span></a>
      <a href="#" class="access__btn">Youtubeで動画を見る<span class="access__arrow" aria-hidden="true">→</span></a>
    </div>
  </section>
  <!-- ============================================
       THEME：近江八幡音楽祭について
       ============================================ -->
  <!-- <section class="theme">
    <div class="theme__bg" aria-hidden="true"></div>
    <div class="container access__inner u-max-w-1920 l-container--width-b u-max-w-1920">
      <p class="theme__label">近江八幡音楽祭について</p>
      <h2 class="theme__title">About</h2>
      <p class="theme__text">
        近江八幡という美しい歴史都市で、<br>
        一年に二日だけ現れる特別な文化体験
      </p>
    </div>
  </section> -->
  <!-- ============================================
       PROGRAM：近江八幡音楽祭について
       ============================================ -->
  <!-- <section class="program">
    <div class="program__bg" aria-hidden="true"></div>
    <div class="container program__inner u-max-w-1920 l-container--width-b u-max-w-1920">
      <p class="program__label">近江八幡音楽祭について</p>
      <h2 class="program__title">About</h2>
      <p class="program__text">
        近江八幡という美しい歴史都市で、<br>
        一年に二日だけ現れる特別な文化体験
          </p>
    </div>
  </section> -->
  <!-- ============================================
       Partners：協賛企業
       ============================================ -->
  <section class="partners">
    <div class="container access__inner u-max-w-1920 l-container--width-b u-max-w-1920">
      <div class="c-section-head">
        <p class="c-section-head__label">協賛企業</p>
        <h3 class="c-section-head__title">Partners</h3>
      </div>
      <ul>
        <li><a href="#" class="partners__bnr"><img src="" alt=""></a></li>
        <li><a href="#" class="partners__bnr"><img src="" alt=""></a></li>
        <li><a href="#" class="partners__bnr"><img src="" alt=""></a></li>
        <li><a href="#" class="partners__bnr"><img src="" alt=""></a></li>
        <li><a href="#" class="partners__bnr"><img src="" alt=""></a></li>
      </ul>
    </div>
  </section>
  <!-- ============================================
       ACCESS：会場アクセス
       ============================================ -->
  <section class="access">
    <div class="access__bg" aria-hidden="true"></div>
    <div class="container access__inner u-max-w-1920 l-container--width-b u-max-w-1920">
      <div class="c-section-head">
        <p class="c-section-head__label">会場アクセス</p>
        <h3 class="c-section-head__title">Access</h3>
      </div>
      <p class="access__text">
        近江八幡音楽祭2026は、メインコンサートを日牟禮八幡宮、プレコンサートを市内各所で開催いたします。
      </p>
      <a href="#" class="access__btn">会場アクセス<span class="access__arrow" aria-hidden="true">→</span></a>
    </div>

  </section>

</main>

<?php get_footer(); ?>

<!-- ============================================================
     TOPICS スライダー：ドラッグ（PC）／タッチ（SP）で横スクロール
     させるための最小限のスクリプト。
     ※ front-page.php 単体で完結させるため、この場に記述しています。
     ============================================================ -->
<script>
  (function () {
    var sliders = document.querySelectorAll('.js-topics-slider');
    if (!sliders.length) return;

    sliders.forEach(function (slider) {
      var isDown = false;
      var startX = 0;
      var scrollLeftStart = 0;
      var moved = false;

      var onPointerDown = function (clientX) {
        isDown = true;
        moved = false;
        slider.classList.add('is-dragging');
        startX = clientX;
        scrollLeftStart = slider.scrollLeft;
      };

      var onPointerMove = function (clientX, e) {
        if (!isDown) return;
        var walk = clientX - startX;
        if (Math.abs(walk) > 5) {
          moved = true;
          if (e && e.cancelable) e.preventDefault();
        }
        slider.scrollLeft = scrollLeftStart - walk;
      };

      var onPointerUp = function () {
        isDown = false;
        slider.classList.remove('is-dragging');
      };

      // PC：マウスドラッグ
      slider.addEventListener('mousedown', function (e) {
        onPointerDown(e.pageX);
      });
      window.addEventListener('mousemove', function (e) {
        onPointerMove(e.pageX, e);
      });
      window.addEventListener('mouseup', onPointerUp);
      slider.addEventListener('mouseleave', onPointerUp);

      // ドラッグ後のクリック（リンク遷移）誤爆防止
      slider.addEventListener('click', function (e) {
        if (moved) {
          e.preventDefault();
          e.stopPropagation();
        }
      }, true);

      // SP：タッチドラッグ
      slider.addEventListener('touchstart', function (e) {
        onPointerDown(e.touches[0].pageX);
      }, { passive: true });
      slider.addEventListener('touchmove', function (e) {
        onPointerMove(e.touches[0].pageX, e);
      }, { passive: false });
      slider.addEventListener('touchend', onPointerUp);
    });
  })();
</script>