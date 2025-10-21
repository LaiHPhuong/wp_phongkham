<?php
$posttype = 'pp_dkphone';
$posttype_slug_use_frontend = 'dkphone';

/**
* Post type label, references https://developer.wordpress.org/reference/functions/get_post_type_labels/
*/	
$labels = array(
	'name' => __( 'Số điện thoại', PTS_TEXTDOMAIN ),
	'singular_name' => __( 'Số điện thoại' ),
	'add_new' => __( 'Thêm mới', PTS_TEXTDOMAIN ), //.....xem them : https://codex.wordpress.org/Function_Reference/register_post_type
);

/**
* Post type
*/			  
$posttypes = array(
	'labels' => $labels,
	'public' => true,
	'publicly_queryable' => false,
	'show_ui' => true,
	'show_in_menu' => true,
	'query_var' => false,
	'capability_type' => 'page',
	'has_archive' => false,
	//'rewrite' => array( 'slug' => $posttype_slug_use_frontend, 'with_front' => false  ),
	'rewrite' => false,
	'menu_icon'=>'dashicons-phone', //https://developer.wordpress.org/resource/dashicons/#media-text
	'supports' => array('title','editor', 'thumbnail') // title, editor, author, thumbnail, excerpt, trackbacks, custom-fields, comments, revisions
);
		

/**
* Post type columns
*/
$columns = array();
//$columns['featured_image'] = __( 'Hình', PTS_TEXTDOMAIN );
$columns['title'] = __( 'Tiêu đề', PTS_TEXTDOMAIN );
$columns['date'] = __( 'Ngày', PTS_TEXTDOMAIN );


/**
* Post type configs
*/
$arr_post_type[$posttype] = array(
	'post-type' => $posttypes, 
	'columns' =>$columns,
	'tag'=>$arrTags
);

?>