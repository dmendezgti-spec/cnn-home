<?php

include __DIR__."/../../wp-load.php";
include __DIR__."/../../_includes/versions/v1/functions_global.php";
include __DIR__."/../../_includes/versions/v1/functions_template_menu.php";
// include __DIR__."/../../_includes/models/stats.php";
include __DIR__."/functions_create_blog.php";


// *****************************************
// ARG CRON
$mode_dev=true;
if($mode_dev==true)
    $argv[1]='dev';
if( !isset($argv[1]) and empty($argv[1]) )
    exit('No tienes permitida esta acción');
// *****************************************

// *****************************************

$templateBlogElmoMenus = new templateBlogElmoMenus();

// *****************************************


$site_url   = get_option('dashboard_static_html_url_front', '');
$image_url  = get_option('dashboard_static_html_url_image', '');
$search_url = get_option('dashboard_static_html_url_search', '');
$folder_out        = get_option('dashboard_static_html_basepath_save', '');
$folder_global_out = get_option('dashboard_static_html_path_globals', '');


cron_menu_desktop();
