<?php
session_start();

/*Functions Dev*/
function w366_dev_setup() {
	//Add New Size Media
	add_image_size( 'thumb_360x260', 360, 260, true );
	add_image_size( 'thumb_565x255', 565, 255, true );
	add_image_size( 'thumb_250x400', 250, 400, true );
}
add_action( 'after_setup_theme', 'w366_dev_setup' );


//Active do_shortcode for Text Widget
add_filter('widget_text','do_shortcode');

/*Your function here....*/
//show_admin_bar( false );
function hl_yoasttobottom() {
	return 'low';
}
add_filter( 'wpseo_metabox_prio', 'hl_yoasttobottom');


function hl_overrides_woocommerce_template() {
	add_theme_support( 'woocommerce', array(
		/*'thumbnail_image_width' => 150,
		'single_image_width'    => 300,

        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ),*/
	) );
}
add_action( 'after_setup_theme', 'hl_overrides_woocommerce_template' );


function hl_turn_one_gallery() {
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'hl_turn_one_gallery' );

add_filter( 'woocommerce_before_main_content', 'remove_breadcrumbs');
function remove_breadcrumbs() {
	remove_action( 'woocommerce_before_main_content','woocommerce_breadcrumb', 20, 0);
}


function hl_product_percentage( $product ){
   if ( ! $product->is_on_sale() ) return;
   if ( $product->is_type( 'simple' ) ) {
      $max_percentage = ( ( $product->get_regular_price() - $product->get_sale_price() ) / $product->get_regular_price() ) * 100;
   } elseif ( $product->is_type( 'variable' ) ) {
      $max_percentage = 0;
      foreach ( $product->get_children() as $child_id ) {
         $variation = wc_get_product( $child_id );
         $price = $variation->get_regular_price();
         $sale = $variation->get_sale_price();
         if ( $price != 0 && ! empty( $sale ) ) $percentage = ( $price - $sale ) / $price * 100;
         if ( $percentage > $max_percentage ) {
            $max_percentage = $percentage;
         }
      }
   }
   if ( $max_percentage > 0 ) echo "<span class='sale'>-" . round($max_percentage) . "%</span>"; 
}