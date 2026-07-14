<?php
/**
 * OGP / SNS metaタグ（プラグインなしの簡易版）
 *
 * @package ohmimusicfes2026
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function ohmimusicfes2026_ogp_tags() {
    global $post;

    $title       = wp_get_document_title();
    $description = get_bloginfo( 'description' );
    $url         = home_url( $_SERVER['REQUEST_URI'] );
    $image       = ohmimusicfes2026_URI . '/assets/images/ogp-default.jpg';
    $type        = 'website';

    if ( is_singular() && isset( $post ) ) {
        $description = has_excerpt()
            ? strip_tags( get_the_excerpt() )
            : wp_trim_words( strip_tags( $post->post_content ), 60, '…' );
        $url  = get_permalink();
        $type = 'article';
        if ( has_post_thumbnail() ) {
            $image = get_the_post_thumbnail_url( $post->ID, 'large' );
        }
    }

    echo '<meta property="og:title" content="'       . esc_attr( $title )                  . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr( $description )             . '">' . "\n";
    echo '<meta property="og:url" content="'         . esc_url( $url )                      . '">' . "\n";
    echo '<meta property="og:image" content="'       . esc_url( $image )                    . '">' . "\n";
    echo '<meta property="og:type" content="'        . esc_attr( $type )                    . '">' . "\n";
    echo '<meta property="og:site_name" content="'   . esc_attr( get_bloginfo( 'name' ) )   . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">'                               . "\n";
    echo '<meta name="description" content="'        . esc_attr( $description )             . '">' . "\n";
}
add_action( 'wp_head', 'ohmimusicfes2026_ogp_tags' );
