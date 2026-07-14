<?php
/**
 * functions.php への追記内容
 *
 * ①メニュー登録
 * ②PC用 Walker：Header_Walker_Nav
 * ③スマホ用 Walker：SP_Walker_Nav
 *
 * 【サブメニュー画像の管理方法】
 *   WordPressの管理画面 > 外観 > メニュー で、
 *   各メニュー項目の「説明（Description）」欄に画像URLを入力します。
 *   ※「説明」欄が表示されていない場合は「表示オプション」から有効化してください。
 *
 *   入力例：
 *     https://example.com/wp-content/uploads/2024/engine-parts.jpg
 *
 *   画像が入力されている場合：画像 + テキストのサブメニュー項目が表示されます。
 *   画像が入力されていない場合：テキストのみの通常サブメニュー項目が表示されます。
 */


// ============================================================
//   ① メニュー登録
// ============================================================
function ohmimusicfes2026_register_menus() {
  register_nav_menus( array(
    'globalNavi' => 'グローバルナビゲーション',
  ));
}
add_action( 'after_setup_theme', 'ohmimusicfes2026_register_menus' );


// ============================================================
//   ② PC用 Walker：Header_Walker_Nav
//
//   【特徴】
//     - 第1階層：<li role="menuitem"> + <a> + サブメニューあれば <button>（▼）
//     - 第2階層：<ul class="header-nav__dropdown"> 内に
//                  - 画像ありの場合 → .dropdown-item--img（画像+テキスト）
//                  - 画像なしの場合 → .dropdown-item（テキストのみ）
//     - アクティブ：current-menu-item / current-menu-ancestor クラスを付与
//
//   【description の利用】
//     $item->description に画像URLが入っていれば画像付きリンクを生成
// ============================================================
class Header_Walker_Nav extends Walker_Nav_Menu {

  // --- 第1階層 <li> 開始 ---
  public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {

    $indent   = ( $depth ) ? str_repeat("\t", $depth) : '';
    $classes  = empty( $item->classes ) ? array() : (array) $item->classes;
    $classes[] = 'menu-item-' . $item->ID;

    // アクティブ判定
    $is_active  = in_array( 'current-menu-item', $classes )
               || in_array( 'current-menu-ancestor', $classes )
               || in_array( 'current-menu-parent', $classes );

    $class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
    $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

    $id_attr  = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
    $id_attr  = $id_attr ? ' id="' . esc_attr( $id_attr ) . '"' : '';

    if ( $depth === 0 ) {
      // 第1階層
      $has_children = in_array( 'menu-item-has-children', $classes );
      $active_attr  = $is_active ? ' aria-current="page"' : '';

      $output .= $indent . '<li' . $id_attr . $class_names . ' role="none">';

      // リンク出力
      $atts           = array();
      $atts['href']   = ! empty( $item->url ) ? $item->url : '';
      $atts['class']  = 'header-nav__link' . ( $has_children ? ' header-nav__link--has-child' : '' ) . ( $is_active ? ' is-active' : '' );
      $atts           = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

      $attrs = '';
      foreach ( $atts as $attr => $value ) {
        if ( ! empty($value) ) {
          $attrs .= ' ' . $attr . '="' . esc_attr($value) . '"';
        }
      }

      $title  = apply_filters( 'the_title', $item->title, $item->ID );
      $output .= '<a' . $attrs . ' role="menuitem"' . $active_attr . '>';
      $output .= '<span>' . esc_html($title) . '</span>';
      $output .= '</a>';

      // 子メニューがある場合：トグルボタン追加
      if ( $has_children ) {
        $output .= '<button class="header-nav__toggle" aria-expanded="false" aria-label="' . esc_attr($title) . 'のサブメニューを開く" tabindex="-1">';
        $output .= '<span class="material-symbols-outlined" aria-hidden="true">expand_more</span>';
        $output .= '</button>';
      }

    } else {
      // 第2階層以降
      $image_url  = ! empty( $item->description ) ? trim( $item->description ) : '';
      $has_image  = ! empty( $image_url ) && filter_var( $image_url, FILTER_VALIDATE_URL );
      $item_class = $has_image ? 'dropdown-item dropdown-item--img' : 'dropdown-item';

      $output .= $indent . '<li class="' . esc_attr($item_class) . '" role="none">';

      $href = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
      $title = apply_filters( 'the_title', $item->title, $item->ID );

      $output .= '<a href="' . $href . '" class="dropdown-item__link" role="menuitem">';

      if ( $has_image ) {
        $output .= '<figure class="dropdown-item__img">';
        $output .= '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr($title) . '" loading="lazy" width="200" height="130">';
        $output .= '</figure>';
      }

      $output .= '<span class="dropdown-item__text">' . esc_html($title) . '</span>';
      $output .= '</a>';
    }
  }

  // --- サブメニュー <ul> 開始 ---
  public function start_lvl( &$output, $depth = 0, $args = array() ) {
    $indent  = str_repeat("\t", $depth);
    $output .= "\n{$indent}<ul class=\"header-nav__dropdown\" role=\"menu\" aria-label=\"サブメニュー\">\n";
  }

  // --- サブメニュー <ul> 終了 ---
  public function end_lvl( &$output, $depth = 0, $args = array() ) {
    $indent  = str_repeat("\t", $depth);
    $output .= "{$indent}</ul>\n";
  }

  // --- <li> 終了 ---
  public function end_el( &$output, $item, $depth = 0, $args = array() ) {
    $output .= "</li>\n";
  }
}


// ============================================================
//   ③ スマホ用 Walker：SP_Walker_Nav
//
//   【特徴】
//     - 第1階層：<li> + <div class="sp-nav__item-wrap">
//                  - <a> テキストリンク
//                  - 子あり → <button class="sp-nav__toggle"> で accordion
//     - 第2階層：<ul class="sp-nav__child"> → 初期は非表示、toggle で開閉
// ============================================================
class SP_Walker_Nav extends Walker_Nav_Menu {

  public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {

    $indent   = ( $depth ) ? str_repeat("\t", $depth) : '';
    $classes  = empty( $item->classes ) ? array() : (array) $item->classes;

    $is_active    = in_array( 'current-menu-item', $classes )
                 || in_array( 'current-menu-ancestor', $classes )
                 || in_array( 'current-menu-parent', $classes );
    $has_children = in_array( 'menu-item-has-children', $classes );

    $class_names  = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter($classes), $item, $args, $depth ) );
    $class_names  = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

    $title = apply_filters( 'the_title', $item->title, $item->ID );
    $href  = ! empty( $item->url ) ? esc_url( $item->url ) : '#';

    if ( $depth === 0 ) {
      $output .= $indent . '<li' . $class_names . '>';
      $output .= '<div class="sp-nav__item-wrap">';
      $output .= '<a href="' . $href . '" class="sp-nav__link' . ($is_active ? ' is-active' : '') . '">';
      $output .= esc_html($title);
      $output .= '</a>';

      if ( $has_children ) {
        $output .= '<button class="sp-nav__toggle" aria-expanded="false" aria-label="' . esc_attr($title) . 'のサブメニューを開く">';
        $output .= '<span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>';
        $output .= '</button>';
      }

      $output .= '</div>';

    } else {
      // 第2階層（画像なし：スマホでは画像非表示）
      $output .= $indent . '<li>';
      $output .= '<a href="' . $href . '" class="sp-nav__child-link' . ($is_active ? ' is-active' : '') . '">';
      $output .= esc_html($title);
      $output .= '</a>';
    }
  }

  public function start_lvl( &$output, $depth = 0, $args = array() ) {
    $output .= "\n<ul class=\"sp-nav__child\" aria-hidden=\"true\">\n";
  }

  public function end_lvl( &$output, $depth = 0, $args = array() ) {
    $output .= "</ul>\n";
  }

  public function end_el( &$output, $item, $depth = 0, $args = array() ) {
    $output .= "</li>\n";
  }
}


// ============================================================
//   ④ メニュー description をAdmin UIで有効化
//   （デフォルトでは非表示のため、有効化することで管理画面から入力可能にする）
// ============================================================
function ohmimusicfes2026_menu_description( $item_output, $item, $depth, $args ) {
  // Walker側で処理するためここでは不要
  return $item_output;
}