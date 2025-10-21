<?php
/*Define*/
$devDir = dirname(__FILE__);
define('DEV_DIR',$devDir);
define('REGISTER_POSTTYPE_DIR', DEV_DIR . '/posttype' );
define('REGISTER_W366_ADMIN_CUSTOM', DEV_DIR . '/admin-custom' );
define('REGISTER_NAV_WALKER_DIR', DEV_DIR . '/walker' );

//CUSTOM POST TYPE
$posttype_file = REGISTER_POSTTYPE_DIR . '/posttype-custom.php';
if( file_exists($posttype_file) ){
	require_once ( $posttype_file );
}

$functions_file = DEV_DIR . '/functions.php';
if( file_exists($functions_file) ){
	require_once ( $functions_file );
}

//Nav Walker
$walker_file = REGISTER_NAV_WALKER_DIR . '/index.php';
if( file_exists($walker_file) ){
	require_once ( $walker_file );
}

//w366_admin_custom
add_action('login_head', 'w366_custom_login_logo');
function w366_custom_login_logo(){
?>
<!-- <style type="text/css">                                                                                   
	body.login div#login h1 a {
		background-image: url("<?php echo get_theme_file_uri( '/dev/admin-custom/assets/css/images/logo.png' ); ?>");
		padding: 0;
		background-size: cover;
		background-position: center center;
		background-repeat: no-repeat;
		background-color: #fff;
		width: 100%;
		max-height: 200px;
	}
</style> -->
<?php
}
if( is_admin() ){
	$w366_admin_custom_file = REGISTER_W366_ADMIN_CUSTOM . '/w366_admin_custom.php';
	if( file_exists($w366_admin_custom_file) ){
		require_once ( $w366_admin_custom_file );
	}
}

