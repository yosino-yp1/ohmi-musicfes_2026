<?php
// ショートコードのP除去（クラシック・ブロック両対応）
add_filter('the_content', 'tgm_io_shortcode_empty_paragraph_fix');
function tgm_io_shortcode_empty_paragraph_fix($content) {
    $replacements = array(
        '<p>['    => '[',
        ']</p>'   => ']',
        ']<br />' => ']',
        ']<br>'   => ']',
    );
    return strtr($content, $replacements);
}

// 共通：安全な属性処理
function clm_attr($atts) {
    $atts = shortcode_atts(array('class' => ''), $atts);
    return esc_attr($atts['class']);
}

// 2列
function CLM2_short($atts){
    $class = clm_attr($atts);
    return trim('<div class="clm2 '.$class.'"><div class="wrap">');
}
add_shortcode('CLM2', 'CLM2_short');

// 3列
function CLM3_short($atts){
    $class = clm_attr($atts);
    return trim('<div class="clm3 '.$class.'"><div class="wrap">');
}
add_shortcode('CLM3', 'CLM3_short');

// 4列
function CLM4_short($atts){
    $class = clm_attr($atts);
    return trim('<div class="clm4 '.$class.'"><div class="wrap">');
}
add_shortcode('CLM4', 'CLM4_short');

// 1:2列
function CLM1_2_short($atts){
    $class = clm_attr($atts);
    return trim('<div class="clm1-2 '.$class.'"><div class="wrap">');
}
add_shortcode('CLM1_2', 'CLM1_2_short');

// 2:1列
function CLM2_1_short($atts){
    $class = clm_attr($atts);
    return trim('<div class="clm2-1 '.$class.'"><div class="wrap">');
}
add_shortcode('CLM2_1', 'CLM2_1_short');

// 区切り
function CLMSEP_short() {
    return '</div><div class="wrap">';
}
add_shortcode('CLMSEP', 'CLMSEP_short');

// 終了
function CLMEND_short() {
    return '</div></div>';
}
add_shortcode('CLMEND', 'CLMEND_short');
////メールのエンティティ化
function antispambot_short($atts) {
    extract(shortcode_atts(array(
        'mail' => '',
    ), $atts));
    $mail = antispambot($mail);
return '<a href="&#109;ai&#108;&#116;&#111;&#58;' .$mail . '">' .$mail .'</a>';
}
add_shortcode('maillink', 'antispambot_short');
////テーブルスクロール
function ScrollTableST_short() {
    return '<div class="js-scrollable">';
}
add_shortcode('ScrollTableST', 'ScrollTableST_short');
////【終了】テーブルスクロール
function ScrollTableEND_short() {
    return '</div>';
}
add_shortcode('ScrollTableEND', 'ScrollTableEND_short');
////テーブルレスポンシブ
function ResponsiveTableST_short() {
    return '<div class="responsivetable">';
}
add_shortcode('ResponsiveTableST', 'ResponsiveTableST_short');
////【終了】テーブルレスポンシブ
function ResponsiveTableEND_short() {
    return '</div>';
}
add_shortcode('ResponsiveTableEND', 'ResponsiveTableEND_short');
////左はみだし画像
function leftImgST_short() {
    return '<div class="leftImg">';
}
add_shortcode('leftImgST', 'leftImgST_short');
////【終了】leftImg
function leftImgEND_short() {
    return '</div>';
}
add_shortcode('leftImgEND', 'leftImgEND_short');
////Googlemap
function googlemapST_short() {
    return '<div class="ggmap">';
}
add_shortcode('googlemapST', 'googlemapST_short');
////【終了】Googlemap
function googlemapEND_short() {
    return '</div>';
}
add_shortcode('googlemapEND', 'googlemapEND_short');
////youtube
function youtubeST_short() {
    return '<div class="youtube">';
}
add_shortcode('youtubeST', 'youtubeST_short');
////【終了】youtube
function youtubeEND_short() {
    return '</div>';
}
add_shortcode('youtubeEND', 'youtubeEND_short');
////リンクボタン
function linkBtn_short($atts){
	extract(shortcode_atts(array(
		'class' => 'btnM btnB',
		'text' => '',
		'url' => '',
		'target' => '_self',
	), $atts));
	return '<p class="btn '.$class.'"><a href="'.$url.'" target="'.$target.'" rel="noopener noreferrer"><span>'.$text.'</span></a></p>';
}
add_shortcode('linkBtn', 'linkBtn_short');
////リンク
function link_short($atts){
	extract(shortcode_atts(array(
		'text' => '',
		'url' => '',
	), $atts));
	return '<p class="textLink"><a href="'.$url.'" target="_blank" rel="noopener noreferrer">'.$text.'</a></p>';
}
add_shortcode('link', 'link_short');
////セクション開始
function sectionST_short($atts){
	extract(shortcode_atts(array(
		'id' => '',
	), $atts));
	return '<section id="'.$id.'" class="section">';
}
add_shortcode('sectionST', 'sectionST_short');
////【終了】セクション
function sectionEND_short() {
    return '</section>';
}
add_shortcode('sectionEND', 'sectionEND_short');
////メリットデメリット開始
function meridemeST_short() {
    return '<div class="merideme"><div class="wrap meri">';
}
add_shortcode('meridemeST', 'meridemeST_short');
////メリットデメリット　区切り
function meridemeSEP_short() {
    return '</div><div class="wrap deme">';
}
add_shortcode('meridemeSEP', 'meridemeSEP_short');
////【終了】メリットデメリット
function meridemeEND_short() {
    return '</div></div>';
}
add_shortcode('meridemeEND', 'meridemeEND_short');
////見出し2
function H2_short($atts){
	extract(shortcode_atts(array(
		'en' => '',
		'jp' => '',
	), $atts));
	return '<h2><span class="en">'.$en.'</span><span class="jp">'.$jp.'</span></h2>';
}
add_shortcode('H2', 'H2_short');
////見出し2 アーカイブページ用
function H2arch_short($atts){
	extract(shortcode_atts(array(
		'en' => '',
		'jp' => '',
	), $atts));
	return '<h2 class="arch"><span class="jp">'.$jp.'</span><span class="en">'.$en.'</span></h2>';
}
add_shortcode('H2arch', 'H2arch_short');
////グレー半分
function BKgrayST_short() {
    return '<div class="bk_gray">';
}
add_shortcode('BKgrayST', 'BKgrayST_short');
////【終了】グレー半分
function BKgrayEND_short() {
    return '</div>';
}
add_shortcode('BKgrayEND', 'BKgrayEND_short');
//カスタムフィールドの値を投稿欄に表示
//function get_custom_field_value($atts) {
//    $atts = shortcode_atts(array(
//        'field' => '',
//        'post_id' => get_the_ID(),
//    ), $atts);
//
//    $value = get_post_meta($atts['post_id'], $atts['field'], true);
//    return $value;
//}
//add_shortcode('custom_field', 'get_custom_field_value');
//////タブ型ボタン
//function TabST_short() {
//    return '<div class="tabList">';
//}
//add_shortcode('TabST', 'TabST_short');
//////【終了】タブ型ボタン
//function TabEND_short() {
//    return '</div>';
//}
//add_shortcode('TabEND', 'TabEND_short');
//////ネットショップ
//function shopST_short() {
//    return '<div class="shopWrap"><h3><i class="fa-solid fa-cart-shopping"></i>ご注文</h3><p>本製品はインターネットショッピングでご購入いただくことが可能です。<br>購入数をご入力いただき、サイズを選択し、[カートに入れる]をクリックしてください。</p>';
//}
//add_shortcode('shopST', 'shopST_short');
//////【終了】ネットショップ
//function shopEND_short() {
//    return '</div>';
//}
//add_shortcode('shopEND', 'shopEND_short');

////リンクボタン囲み開始
function LINKST_short() {
    return '<div class="btn_a_s">';
}
add_shortcode('LINKST', 'LINKST_short');
////【終了】リンクボタン囲み
function LINKEND_short() {
    return '</div>';
}
add_shortcode('LINKEND', 'LINKEND_short');
////リンクボタン囲み開始
function LINKST2_short() {
    return '<div class="btn_a_s clm2">';
}
add_shortcode('LINKST2', 'LINKST2_short');
////【終了】リンクボタン囲み2
function LINKEND2_short() {
    return '</div>';
}
add_shortcode('LINKEND2', 'LINKEND2_short');