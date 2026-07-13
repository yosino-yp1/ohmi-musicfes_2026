/**
 * MyTheme - common.js
 */

jQuery(function ($) {
  // ============================================================
  //   1. リンクアイコン自動付与
  //
  //   対象：画像を含まない a タグ（:has(img) を除外）
  //   除外：href なし・# のみ・javascript: のリンク
  //
  //   アイコン種別（優先順位順）：
  //     1. .pdf              → PDFアイコン画像
  //     2. .xls / .xlsx      → Excelアイコン画像
  //     3. .doc / .docx      → Wordアイコン画像
  //     4. target="_blank"   → blankアイコン画像
  //        ただしファイルアイコンが付与済みの場合は blank アイコンを出さない
  //
  //   ダークカラー対応：
  //     祖先要素に .is-dark がある場合、白色アイコン（_white.svg）を使用
  // ============================================================


  // ※ front-page.php の Products（services__grid）内「手数料」「書式」ボタンは
  //    アイコン付与の対象外とする（.services__btn を除外）
  $('a:not(:has(img)):not(.services__btn)').each(function () {
    var $this = $(this);
    var href = $this.attr('href');
    var hrefLower, hasFileIcon, isDark, isBtnBNormal, suffix;

    // href がない・# のみ・javascript: は対象外
    if (!href || href === '#' || href.indexOf('javascript:') === 0) {
      return;
    }

    hrefLower = href.toLowerCase();
    hasFileIcon = false;

    // ダーク背景判定
    isDark = $this.closest('.is-dark').length > 0;

    // ボタンB 通常色判定（.btnB または .btnB-lg の中で .is-dark でない場合）
    isBtnBNormal = $this.closest('.btnB, .btnB-lg').length > 0 && !isDark;

    // 白アイコンを使用するか
    var iconBase = mythemeData.themeUri + '/assets/images/common/';
    suffix = (isDark || isBtnBNormal) ? '_white.svg' : '.svg';

    // --- ファイル種別アイコン ---
    if (hrefLower.endsWith('.pdf')) {
      $this
        .addClass('pdf-link link-icon')
        .append('<img src="' + iconBase + 'icon_pdf' + suffix + '" alt="PDFファイル" class="icon">');
      hasFileIcon = true;

    } else if (hrefLower.endsWith('.xls') || hrefLower.endsWith('.xlsx')) {
      $this
        .addClass('excel-link link-icon')
        .append('<img src="' + iconBase + 'icon_xls' + suffix + '" alt="Excelファイル" class="icon">');
      hasFileIcon = true;

    } else if (hrefLower.endsWith('.doc') || hrefLower.endsWith('.docx')) {
      $this
        .addClass('word-link link-icon')
        .append('<img src="' + iconBase + 'icon_doc' + suffix + '" alt="Wordファイル" class="icon">');
      hasFileIcon = true;
    } else {
      // リンク先が上記以外（＝通常の内部リンク）の場合
      // ▼「target="_blank" ではない場合」という条件（ $this.attr('target') !== '_blank' ）を追加
      if ($this.attr('target') !== '_blank') {
        // ニュースリスト内、または該当クラスを持つリンクのみに限定
        if ($this.closest('.card__title').length > 0 || $this.hasClass('news-list__link')) {
          $this.append('<img src="' + iconBase + 'link_arrow_blue' + suffix + '" alt="サイト内リンク" class="icon">');
        }
      }
    }
    // --- 別ウィンドウアイコン（target="_blank"）---
    // ファイルアイコンが付与済みの場合は表示しない
    if ($this.attr('target') === '_blank' && !hasFileIcon) {
      $this
        .addClass('blank-link link-icon')
        .append(
          '<img src="' + iconBase + 'icon_blank' + suffix + '" alt="新しいウィンドウで開く" class="icon">'
        );
    }

    // ニュースティッカーのアイコンをタイトルの横に移動
    $('.news-ticker__inner a').each(function () {
      var $a = $(this);
      var $content = $a.find('.news-ticker__content');
      var $icons = $a.children('.icon, .material-symbols-outlined');

      if ($icons.length && $content.length) {
        $icons.appendTo($content);
      }
    });

  });

  // ============================================================
  //   2. entry-content 内「.link」の a タグ専用処理
  //
  //   対象：.entry-content .link > a
  //   処理：
  //     ・上記 1. で img.icon が付与済みの場合 → icon-circle(span) で囲む
  //     ・img.icon が無い場合                 → デフォルトアイコンを
  //                                              icon-circle(span) で囲んで追加
  //
  //   ※ 1. の共通ロジックには一切影響を与えない、独立した追加処理
  // ============================================================
  $('.entry-content .link > a').each(function () {
    var $this = $(this);
    var $existingIcon = $this.children('img.icon');

    if ($existingIcon.length > 0) {
      // 既にアイコンが付与されている場合 → icon-circle で囲む
      $existingIcon.wrap('<span class="icon-circle"></span>');
    } else {
      // アイコンが無い場合 → デフォルトアイコンを icon-circle 付きで追加
      var isDark = $this.closest('.is-dark').length > 0;
      var iconBase = mythemeData.themeUri + '/assets/images/common/';
      var suffix = isDark ? '_white.svg' : '.svg';

      $this
        .addClass('default-link link-icon')
        .append(
          '<span class="icon-circle"><img src="' + iconBase + 'link_arrow_blue' + suffix + '" alt="サイト内リンク" class="icon"></span>'
        );
    }
  });

});