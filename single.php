<?php
/**
 * 投稿個別ページテンプレート
 *
 * @package MyTheme
 */
get_header();
?>

<main id="main">
  <?php /* Page Header */ ?>
  <div class="page-header is-empty">
    <?php /* ② 背景画像エリア（48pxの高さになります） */ ?>
    <div class="page-header__bg"></div>
    <?php /* ③ タイトルの文字が入る部分（空にすることで高さを0にし、非表示にします） */ ?>
    <div class="page-header__container"></div>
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
  <section class="full-width section single-section">
    <div class="l-container l-container--width-d">

      <?php while ( have_posts() ) : the_post(); ?>
      <article class="news-single">
      
        <?php /* ① 記事タイトル */ ?>
        <p class="page-header__label">NEWS</p>
        <span class="page-header__meta-divider" aria-hidden="true"></span>
        <h1 class="news-single__title">
          <?php the_title(); ?>
          <?php /* 改ページ対応 */ ?>
          <?php if ( $multipage ) : ?>
          <span class="news-single__page-count">(<?php echo (int) $page; ?>/<?php echo (int) $numpages; ?>)</span>
          <?php endif; ?>
          <?php /* ② NEWアイコン：公開日時が7日以内の場合に表示 */ ?>
          <?php
          $days = 7;
          $today = date_i18n('U');
          $entry_date = get_the_time('U');
          $kikan = date('U', ($today - $entry_date)) / 86400;
          if ( $kikan < $days ) : ?>
            <span class="news-list__new-badge font-bold">NEW</span>
          <?php endif; ?>
        </h1>

        <div class="news-single__meta">
          <?php /* ③ 公開日時 */ ?>
          <time class="news-single__date" datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date('Y年n月j日'); ?></time>

          <?php
          /* ④ 登録カテゴリー
          子カテゴリーの表示 (newsカテゴリー以外を表示) */
          $post_categories = get_the_category();
          if ( ! empty( $post_categories ) ) : ?>
          <div class="news-single__categories">
            <?php foreach ( $post_categories as $post_cat ) {
              if ( $post_cat->slug !== 'news' ) {
                // スラッグをクラス名として利用（n1, n2, n3, n4等）
                $slug_class = esc_attr( $post_cat->slug );
                // カテゴリー名が「n3」の場合は「研修・イベント」に置換
                $display_name = ( $post_cat->slug === 'n3' ) ? '研修・イベント' : $post_cat->name;
                // カテゴリーリンクURLを取得
                $cat_link = esc_url( get_category_link( $post_cat->term_id ) );
              
                echo '<a href="' . $cat_link . '" class="news-single__category news-single__category--' . $slug_class . '">' . esc_html( $display_name ) . '</a>';
              }
           } ?>
          </div>
          <?php endif; ?>

          <?php /* ⑤ 登録タグ */ ?>
          <?php
          $post_tags = get_the_tags();
          if ( $post_tags ) : ?>
          <ul class="news-single__tags">
            <?php foreach ( $post_tags as $tag ) : ?>
            <li class="news-single__tag">
              <a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"><?php echo esc_html( $tag->name ); ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </div>

        <?php /* アイキャッチ画像（改ページ2ページ目以降は非表示） 
        <?php if ( has_post_thumbnail() && ( ! $multipage || $page === 1 ) ) : ?>
        <figure class="news-single__thumbnail">
          <?php the_post_thumbnail( 'large', [ 'alt' => get_the_title() . 'のサムネイル画像' ] ); ?>
        </figure>
        <?php endif; ?> */ ?>

        <div class="entry-content">
          <?php
          /* 投稿欄 */
          // カスタムフィールド取得
          $url   = get_post_meta( get_the_ID(), 'url', true );
          $blank = get_post_meta( get_the_ID(), 'blank', true );
          $file  = get_post_meta( get_the_ID(), 'file', true );
          if ( is_numeric( $file ) ) { $file = wp_get_attachment_url( $file ); }
          // リンク先・targetを決定
          $href   = '';
          $target = '';
          if ( $url ){ $href = esc_url( $url ); }
          elseif ( $file ){ $href = esc_url( $file ); }
          if ( $href ) {
            if ( $blank ) { $target = ' target="_blank" rel="noopener noreferrer"'; }
            // PDFは必ず別ウィンドウ
            if ( $file && strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ) === 'pdf' ) { $target = ' target="_blank" rel="noopener noreferrer"'; }
          } ?>
          <?php if ( $href ) : ?>
          <ul>
            <li><a class="block text-left" href="<?php echo $href; ?>"<?php echo $target; ?>>詳しくはこちらのリンクをご確認ください。</a></li>
          </ul>
          <?php else : ?>
          <?php the_content(); ?>
          <?php
          /* クラシックエディターの「改ページ」タグ（<!--nextpage-->）用ナビゲーション */
          wp_link_pages( array(
            'before' => '<div class="news-single__page-links">' . esc_html__( 'ページ：', 'mytheme' ),
            'after'  => '</div>',
          ) );
          ?>
          <?php endif; ?>
        </div>

        <?php /* ⑦ 記事ナビゲーション */ ?>
        <nav class="news-single-nav font-medium" aria-label="記事ナビゲーション">
          <?php
          $prev_html = get_previous_post_link('%link', '<span>前の記事</span>');
          if ( $prev_html ) : ?>
          <div class="news-single-nav__prev">
            <?php echo str_replace('<a ', '<a class="link-arrow left text-center" ', $prev_html); ?>
          </div>
          <?php endif; ?>

          <div class="news-single-nav__index">
            <a href="<?php echo esc_url( home_url( '/news' ) ); ?> " class="news-single-nav__index-link link-arrow right text-center"><span>お知らせ一覧</span></a>
          </div>

          <?php
          $next_html = get_next_post_link('%link', '<span>次の記事</span>');
          if ( $next_html ) : ?>
          <div class="news-single-nav__next">
            <?php echo str_replace('<a ', '<a class="link-arrow right text-center" ', $next_html); ?>
          </div>
          <?php endif; ?>
        </nav>
      </article>
      <?php endwhile; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>