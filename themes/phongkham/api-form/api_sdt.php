<?php
$abs_path= __FILE__;
$get_path=explode('wp-content',$abs_path);
$path=$get_path[0].'wp-load.php';
include($path);

header('Access-Control-Allow-Origin: *');

if(isset($_GET['sodienthoai'])){
	$sdt = $_GET['sodienthoai'];
	$ghichu = $_GET['ghichu'];
	$ip = $_GET['ip'];

	$post = array(
		'post_type' => 'pp_dkphone',
		'post_title'    => wp_strip_all_tags($sdt),
		'post_content'  => $ghichu,
		'post_status'   => 'pending',
	);
	$post_id = wp_insert_post($post);
	update_post_meta($post_id, 'p2u_field_textip', $ip);
}
?>