<?php
    //include __DIR__."/../../_includes/multisite_config_server.php";
    include __DIR__."/../../wp-load.php";
    include __DIR__."/../../_includes/versions/v1/functions_global.php";
    include __DIR__."/../../_includes/versions/v1/functions_template_otros.php";
    include __DIR__."/functions_create_blog.php";

    $device_cron    = 'mobile';


    // *****************************************
    // ARG CRON
    $mode_dev=true;
    if($mode_dev==true)
        $argv[1]='dev';
    if( !isset($argv[1]) and empty($argv[1]) )
        exit('No tienes permitida esta acción');
    // *****************************************

    // *****************************************
    // MODELO TEMPLATE
    $templateBlogOtros = new templateBlogOtros();
    // *****************************************



    //CONFIG FILE AND FOLDER INDEX
    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        exit('Plugin dashboard_static_html no instalado');

    $dashboard_static_html_path_templates = get_option('dashboard_static_html_path_templates', false);
    if(empty($dashboard_static_html_path_templates))
        exit('Plugin dashboard_static_html no configurado.');

    $dashboard_static_html_path_templates = $dashboard_static_html_path_templates.'/'.$device_cron;
    $folder_out                           = get_option('dashboard_static_html_basepath_save', '');
    $site_url                             = get_option('dashboard_static_html_url_front', '');
    $image_url                            = get_option('dashboard_static_html_url_image', '');
    $search_url                           = get_option('dashboard_static_html_url_search', '');

    current_cron_autor($device_cron);