<?php
    include 'base_define.php';
    include 'check_mobile.php';
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js no-svg">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<meta name="generator" content="Developed by DEVSINBAD.COM - DEVSINBAD CO.,LTD" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">

<?php 
if( 'pp_dkphone' === get_post_type() ){
    print '<META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW">';
}
?>

<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/bootstrap.min.css">
<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/js/slick/slick.css">
<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/reset.css">
<link rel="preload" as="style" onload="this.rel='stylesheet'" type="text/css" href="<?php echo bloginfo('template_directory') ?>/css/style.css">

<?php wp_head(); ?>

<!-- GG console -->
<!-- GG analytics -->
    
</head>

<body <?php body_class(); ?>>

    <!-- <style>
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.3); 
            -webkit-border-radius: 10px;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            -webkit-border-radius: 10px;
            border-radius: 10px;
            background: rgba(105,105,105,0.8); 
            -webkit-box-shadow: inset 0 0 6px rgba(0,0,0,0.5); 
        }
        ::-webkit-scrollbar-thumb:window-inactive {
            background: rgba(105,105,105,0.4); 
        }
    </style> -->

<div id="page" class="site">
    <?php get_template_part( 'template-parts/header/header', 'mobile' ); ?>
    
    <header class="header p2u_header">
        <?php get_template_part( 'template-parts/header/header', 'main' ); ?>
        <?php get_template_part( 'template-parts/header/header', 'bot' ); ?>
    </header>
    
    <div style="clear:both;"></div>
    
    <div class="website_body">
    	

    	