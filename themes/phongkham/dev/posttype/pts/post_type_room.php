<?php
$posttype = 'pp_room';
$posttype_slug_use_frontend = 'room';

/**
* Post type label, references https://developer.wordpress.org/reference/functions/get_post_type_labels/
*/	
$labels = array(
	'name' => __( 'Room', PTS_TEXTDOMAIN ),
	'singular_name' => __( 'Room' ),
	'add_new' => __( 'Thêm mới', PTS_TEXTDOMAIN ), //.....xem them : https://codex.wordpress.org/Function_Reference/register_post_type
);

/**
* Post type
*/			  
$posttypes = array(
	'labels' => $labels,
	'public' => true,
	'publicly_queryable' => true,
	'show_ui' => true,
	'show_in_menu' => true,
	'query_var' => false,
	'capability_type' => 'page',
	'has_archive' => false,
	'rewrite' => array( 'slug' => $posttype_slug_use_frontend, 'with_front' => false  ), 
	'menu_icon'=>'dashicons-home', //https://developer.wordpress.org/resource/dashicons/#media-text
	'supports' => array('title','editor', 'thumbnail') // title, editor, author, thumbnail, excerpt, trackbacks, custom-fields, comments, revisions
);

/**
* Post type taxonomy
*/		
$slug_tax_use_admin = 'cat_room';
$slug_tax_use_frontend = 'cat_room'; //$slug_tax_use_frontend = 'danh-muc-mau';	/ => remove slug from url
$taxonomy = array(	$slug_tax_use_admin,
	array(
		'hierarchical' => true,
		'label' =>  __('Chi nhánh', PTS_TEXTDOMAIN),
		'query_var' => true,
		'rewrite' => array( 'slug' => $slug_tax_use_frontend, 'with_front' => false ),
		'show_ui' => true,
		'singular_name' => 'cat_room_Category'
	)
);

/**
* Post type columns
*/
$columns = array();
$columns['featured_image'] = __( 'Hình', PTS_TEXTDOMAIN );
$columns['title'] = __( 'Tiêu đề', PTS_TEXTDOMAIN );
$columns['cat_room'] = __( 'Danh mục', PTS_TEXTDOMAIN );
$columns['date'] = __( 'Ngày', PTS_TEXTDOMAIN );
	

/**
* Post type configs
*/
$arr_post_type[$posttype] = array(
	'post-type' => $posttypes, 
	'taxonomy' => $taxonomy, 
	'columns' =>$columns,
	'tag'=>$arrTags
);

