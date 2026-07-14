<?php

/**
 * カテゴリーアーカイブテンプレート
 *
 * @package MyTheme
 */
get_header();
?>

<main id="main">
  <?php
  // ============================================================
  // ② アイキャッチ画像（背景）の取得処理
  // ============================================================
  $bg_image_url = get_template_directory_uri() . '/assets/images/common/page-title__bg.png';
  if (has_post_thumbnail()) {
    $bg_image_url = get_the_post_thumbnail_url(null, 'full');
  }
  ?>

  <section class="page-header <?php echo (!get_the_title()) ? 'is-empty' : ''; ?>">

    <div class="page-header__container l-container--width-b">

      <?php
      global $post;
      $ancestors = get_post_ancestors($post->ID);

      // ============================================================
      // ① メインタイトルエリア
      // ============================================================
      // ★変更点：動的な英語ラベル取得処理を削除しました。
      // ラベルのテキスト（例: SERVICE, NEWS 等）は、各テンプレートに直接記述してください。
      ?>

      <div class="c-section-head">
        <p class="c-section-head__label"><?php the_title(); ?></p>
        <h3 class="c-section-head__title"> <?php
                                            $slug = get_post_field('post_name', get_post());
                                            echo ucfirst($slug);
                                            ?></h3>
      </div>

      </h2>


      <?php
      // ============================================================
      // ② 手数料・書式・よくある質問 カスタムリンク取得処理
      // ============================================================
      $target_id = $post->ID;
      $check_ids = array($post->ID);
      if (!empty($ancestors)) {
        $check_ids = array_merge($check_ids, $ancestors);
      }

      $fee_url = '';
      $format_url = '';
      $faq_url = '';

      foreach ($check_ids as $id) {
        $fee_url    = get_post_meta($id, 'fee_url', true);
        $format_url = get_post_meta($id, 'format_url', true);
        $faq_url    = get_post_meta($id, 'faq_url', true);

        if (!empty($fee_url) || !empty($format_url) || !empty($faq_url)) {
          $target_id = $id;
          break;
        }
      }

      if ($target_id):
        $fee_url    = get_post_meta($target_id, 'fee_url', true);
        $format_url = get_post_meta($target_id, 'format_url', true);
        $faq_url    = get_post_meta($target_id, 'faq_url', true);

        if (!empty($fee_url) || !empty($format_url) || !empty($faq_url)) :
      ?>
          <ul class="page-header__custom-links">
            <?php if (!empty($fee_url)) : ?>
              <li class="page-header__custom-links-item">
                <a href="<?php echo esc_url($fee_url); ?>" class="page-header__custom-links-link page-header__custom-links-link--fee">
                  <span class="material-symbols-outlined page-header__custom-links-icon" aria-hidden="true">payments</span>
                  <span class="page-header__custom-links-text">手数料</span>
                </a>
              </li>
            <?php endif; ?>
            <?php if (!empty($format_url)) : ?>
              <li class="page-header__custom-links-item">
                <a href="<?php echo esc_url($format_url); ?>" class="page-header__custom-links-link page-header__custom-links-link--format">
                  <span class="material-symbols-outlined page-header__custom-links-icon" aria-hidden="true">description</span>
                  <span class="page-header__custom-links-text"><span class="page-header__custom-links-text-optional">書式</span>ダウンロード</span>
                </a>
              </li>
            <?php endif; ?>
            <?php if (!empty($faq_url)) : ?>
              <li class="page-header__custom-links-item">
                <a href="<?php echo esc_url($faq_url); ?>" class="page-header__custom-links-link page-header__custom-links-link--faq">
                  <span class="material-symbols-outlined page-header__custom-links-icon" aria-hidden="true">quiz</span>
                  <span class="page-header__custom-links-text">よくある質問</span>
                </a>
              </li>
            <?php endif; ?>
          </ul>
      <?php
        endif;
      endif;
      ?>
    </div>

    <div class="page-header__nav-wrapper">
      <div class="page-header__nav-bg"></div>
      <div class="page-header__nav-overlap"></div>

      <div class="page-header__nav-container l-container--width-b">
        <?php
        $top_parent_id = empty($post->post_parent) ? $post->ID : end(get_post_ancestors($post->ID));

        $children = get_children(array(
          'post_type' => 'service',
          'post_parent' => $top_parent_id,
          'orderby' => 'menu_order',
          'order' => 'ASC',
        ));

        if (!empty($children)) :
        ?>
          <nav id="localNavi" class="page-header__local-nav">
            <ul>
              <?php
              $class = ($post->ID == $top_parent_id) ? ' class="current"' : '';
              echo '<li' . $class . '><a href="' . get_permalink($top_parent_id) . '">' . get_the_title($top_parent_id) . '</a>';

              echo '<ul>';
              foreach ($children as $child) {
                $class = ($post->ID == $child->ID) ? ' class="current"' : '';
                echo '<li' . $class . '><a href="' . get_permalink($child->ID) . '">' . get_the_title($child->ID) . '</a>';

                $grandchildren = get_children(array(
                  'post_type' => 'service',
                  'post_parent' => $child->ID,
                  'orderby' => 'menu_order',
                  'order' => 'ASC',
                ));

                if (!empty($grandchildren)) {
                  echo '<ul>';
                  foreach ($grandchildren as $grandchild) {
                    $class = ($post->ID == $grandchild->ID) ? ' class="current"' : '';
                    echo '<li' . $class . '><a href="' . get_permalink($grandchild->ID) . '">' . get_the_title($grandchild->ID) . '</a></li>';
                  }
                  echo '</ul>';
                }
                echo '</li>';
              }
              echo '</ul>';
              ?>
            </ul>
          </nav>
        <?php endif; ?>
      </div>
    </div>
  </section>





  <section class="section">
    <div class="l-container l-container--width-b">
      <div class="l-twocolumn">

        <aside class="l-twocolumn__nav">
          <nav>
            <?php echo do_shortcode('[mokuji]'); ?>
          </nav>
        </aside>

        <main class="l-twocolumn__main">
          <article class="entry-content">
            <?php the_content(); ?>
          </article>
          <?php get_template_part('template-parts/footer-links-template'); ?>
        </main>

      </div>


    </div>
  </section>
</main>

<?php get_footer(); ?>