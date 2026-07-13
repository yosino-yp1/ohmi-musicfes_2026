<?php
//自作クラスをプルダウンメニューで追加
add_filter( 'tiny_mce_before_init', 'my_tiny_mce_before_init' );
function my_tiny_mce_before_init( $init_array ) {
$style_formats = array (
	array( 'title' => 'リンク', 'block' => 'p', 'classes' => 'link' ),
	array( 'title' => '※付きの注意事項', 'block' => 'p', 'classes' => 'note' ),
	array( 'title' => 'アドレス', 'block' => 'div', 'classes' => 'address' )
	);

$init_array['style_formats'] = json_encode( $style_formats );

$init['style_formats_merge'] = false;

return $init_array;
}
add_filter( 'tiny_mce_before_init', 'my_tiny_mce_before_init' );