<?php
/**
 * カテゴリーアーカイブテンプレート
 *
 * @package MyTheme
 */
get_header();
$category = get_queried_object();

/* 独自の年別パラメータがある場合、メインクエリの年条件を上書き */
$archive_year = get_query_var( 'archive_year' );
if ( ! empty( $archive_year ) ) {
    global $wp_query;
    $args = array_merge( $wp_query->query_vars, array(
        'year' => intval( $archive_year )
    ) );
    query_posts( $args ); // メインクエリを独自の年で再実行
}
?>

<main id="main">
  
  <?php /* Page Header */ ?>
  <div class="page-header">

    <div class="page-header__container l-container--width-b">
      <div class="page-header__meta">
        <p class="page-header__label">NEWS</p>
        <span class="page-header__meta-divider" aria-hidden="true"></span>
      </div>
      <h1 class="page-header__heading">お知らせ</h1>
    </div>
    <?php /* ④ ナビゲーションエリア */ ?>
    <div class="page-header__nav-wrapper">
      <?php /* ⑤ ナビゲーションの背景レイヤー（自動的に 48px + 16px = 64px の高さになります） */ ?>
      <div class="page-header__nav-bg"></div>
      <?php /* ⑤ ④の上にかぶさる装飾レイヤー */ ?>
      <div class="page-header__nav-overlap"></div>
      <?php /* ナビゲーションのコンテンツ枠（空にすることで高さを0にします） */ ?>
      <div class="page-header__nav-container"></div>
    </div>
  </div>

  <?php /* Content */ ?>
  <section class="full-width section category-section">
    <div class="container">
      
      <?php /* Main Content (2カラムレイアウト構成) */ ?>
      <div class="l-container l-container--width-b l-twocolumn-news">
        
        <?php /* サイドバー領域 (①, ②, ③) */ ?>
        <aside class="l-twocolumn-news__nav sidebar">
          
          <?php /* ① CATEGORY */ ?>
          <section class="sidebar__widget widget-category mb-xl">
           
            <ul class="widget-category__list">
              <?php
              // スラッグ「news」のカテゴリー情報を取得
              $news_category = get_category_by_slug( 'news' );
              if ( $news_category ) {
                  // 「すべて」のリンク表示（現在の表示が「news」直下の場合は is-active を付与）
                  $is_all_active = ( is_category( $news_category->term_id ) ) ? ' is-active' : '';
                  echo '<li class="widget-category__item' . $is_all_active . '"><a href="' . esc_url( get_category_link( $news_category->term_id ) ) . '">ALL</a></li>';

                  // 子カテゴリーの取得
                  $args = array(
                      'child_of'   => $news_category->term_id,
                      'hide_empty' => 1, // 登録記事がない場合は非表示
                  );
                  $child_categories = get_categories( $args );
                  
                  if ( $child_categories ) {
                      foreach ( $child_categories as $child_cat ) {
                          // 該当カテゴリーを選択している場合に is-active を付与
                          $is_active = ( get_queried_object_id() === $child_cat->term_id ) ? ' is-active' : '';
                          echo '<li class="widget-category__item' . $is_active . '"><a href="' . esc_url( get_category_link( $child_cat->term_id ) ) . '">' . esc_html( $child_cat->name ) . '</a></li>';
                      }
                  }
              }
              ?>
            </ul>
          </section>
          
          <input type="checkbox" id="sidebar-toggle" class="l-twocolumn-news__toggle-input sr-only" aria-hidden="true">
          <div class="l-twocolumn-news__accordion-wrapper">
            <label for="sidebar-toggle" class="l-twocolumn-news__toggle-btn text-center">
              <span>期間、タグで絞り込む</span>
            </label>

            <div class="l-twocolumn-news__accordion-content">
              <div class="l-twocolumn-news__accordion-inner">

          

              <label for="sidebar-toggle" class="l-twocolumn-news__toggle-close mt-md text-center">
                <span>とじる</span>
              </label>
              </div>
            </div>
          </div>
        </aside>

        <?php /* メインコンテンツ領域 (④, ⑤) */ ?>
        <div class="l-twocolumn-news__main">

          <?php
          /* 絞り込み状態の見出し表示（カテゴリー・年別アーカイブ・タグ） */
          $filter_labels = array();

          // カテゴリー絞り込み（「news」自体＝すべて表示の場合は対象外）
          if ( is_category() ) {
              $current_cat = get_queried_object();
              if ( $current_cat && $current_cat->slug !== 'news' ) {
                  $filter_labels[] = 'カテゴリー：' . esc_html( $current_cat->name );
              }
          }
 
          // 年別アーカイブ絞り込み
          $archive_year = get_query_var( 'archive_year' );
          if ( ! empty( $archive_year ) ) {
              $filter_labels[] = 'アーカイブ：' . esc_html( $archive_year ) . '年';
          }
 
          // タグ絞り込み
          if ( is_tag() ) {
              $current_tag = get_queried_object();
              if ( $current_tag ) {
                  $filter_labels[] = 'タグ：' . esc_html( $current_tag->name );
              }
          }
 
          if ( ! empty( $filter_labels ) ) : ?>
          <div class="news-list__filter-heading entry-content">
            <?php foreach ( $filter_labels as $filter_label ) : ?>
            <h2><?php echo $filter_label; ?></h2>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
          
          <?php /* ④ 記事一覧 */ ?>
          <div class="news-list">
            <?php if ( have_posts() ) : ?>
              <?php while ( have_posts() ) : the_post(); ?>
                <?php
                // 先頭固定表示（Sticky Post）かどうかの判定クラス
                $is_sticky_class = is_sticky() ? ' is-sticky' : '';
                
                // Advanced Custom Fields (ACF) から値を取得
                $acf_url   = get_field( 'url' );
                $acf_blank = get_field( 'blank' );
                $acf_file  = get_field( 'file' );
                
                // デフォルトのリンク先設定
                $link_href   = get_permalink();
                $link_target = '';
                
                // リンク先の出し分け処理
                if ( ! empty( $acf_url ) ) {
                    // (1) URLに入力がある場合
                    $link_href = esc_url( $acf_url );
                    if ( $acf_blank ) {
                        // (2) blankチェックがある場合は別ウィンドウ
                        $link_target = ' target="_blank" rel="noopener noreferrer"';
                    }
                } elseif ( ! empty( $acf_file ) ) {
                    // (3) ファイルアップロードがある場合
                    // ACFの返り値形式（配列 or URL文字列）に対応
                    $file_url = is_array( $acf_file ) && isset( $acf_file['url'] ) ? $acf_file['url'] : ( is_string( $acf_file ) ? $acf_file : '' );
                    
                    if ( $file_url ) {
                        $link_href = esc_url( $file_url );
                        // PDFファイルの場合は別ウィンドウで開く
                        if ( preg_match( '/\.pdf$/i', $file_url ) ) {
                            $link_target = ' target="_blank" rel="noopener noreferrer"';
                        }
                    }
                }
                ?>
                
                <article class="news-list__item<?php echo $is_sticky_class; ?>">
                  
                  <?php /* ① テキストエリア：公開日時・カテゴリー・タグ・タイトル */ ?>
                  <div class="news-list__content">
                    <div class="news-list__meta">
                      <time class="news-list__date" datetime="<?php echo get_the_date('Y-m-d'); ?>">
                        <?php echo get_the_date('Y年n月j日'); ?>
                      </time>
                    
                      <?php
                      // 子カテゴリーの表示 (newsカテゴリー以外を表示)
                      $post_categories = get_the_category();
                      if ( ! empty( $post_categories ) ) {
                        foreach ( $post_categories as $post_cat ) {
                          if ( $post_cat->slug !== 'news' ) {
                            // スラッグをクラス名として利用（n1, n2, n3, n4等）
                            $slug_class = esc_attr( $post_cat->slug );
                            // カテゴリー名が「n3」の場合は「研修・イベント」に置換
                            $display_name = ( $post_cat->slug === 'n3' ) ? '研修・イベント' : $post_cat->name;
                            echo '<span class="news-list__category news-list__category--' . $slug_class . '">' . esc_html( $display_name ) . '</span>';
                          }
                        }
                      }
                      ?>

                      <div class="news-list__tag">
                        <?php
                        // タグの表示
                        $post_tags = get_the_tags();
                        if ( ! empty( $post_tags ) ) {
                            foreach ( $post_tags as $post_tag ) {
                              echo '<span>' . esc_html( $post_tag->name ) . '</span>';
                            }
                        }
                        ?>
                      </div>
                    </div>
                  
                    <h3 class="news-list__title">
                      <a href="<?php echo esc_url($link_href); ?>"<?php echo $link_target; ?> class="news-list__link">
                        <?php the_title(); ?>
                        <?php
                        // 公開日時が1週間（7日）以内の場合、NEWアイコンを表示
                        $post_time = get_the_time('U');
                        $one_week_seconds = 7 * DAY_IN_SECONDS; // 7日分を秒数で計算
                        if ( ( current_time('timestamp') - $post_time ) < $one_week_seconds ) : ?>
                        <span class="news-list__new-badge font-bold">NEW</span>
                        <?php endif; ?>
                      </a>
                    </h3>
                  </div>
                  
                  <?php /* ② アイキャッチ画像（登録されている場合のみ表示） */ ?>
                  <?php if ( has_post_thumbnail() ) : ?>
                  <div class="news-list__thumbnail">
                    <a href="<?php echo esc_url( $link_href ); ?>"<?php echo $link_target; ?> tabindex="-1" aria-hidden="true" class="news-list__thumbnail-link">
                      <?php the_post_thumbnail( 'large', array( 'class' => 'news-list__image', 'alt' => get_the_title() ) ); ?>
                    </a>
                  </div>
                  <?php endif; ?>

                </article>
              <?php endwhile; else : ?>
              <p class="news-list__empty">記事が見つかりませんでした。</p>
            <?php endif; ?>
          </div>

          <?php /* ⑤ ページ送り */ ?>
          <div class="pagination font-bold">
            <?php
            if ( function_exists( 'wp_pagenavi' ) ) {
                wp_pagenavi();
            }
            ?>
          </div>

        </div>

      </div><?php /* /.l-twocolumn-news */ ?>
      
    </div>
  </section>
</main>

<?php get_footer(); ?>