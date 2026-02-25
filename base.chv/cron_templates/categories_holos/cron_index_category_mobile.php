<?php

    // $search="ps axww | grep -Fw 'cron_index_category_mobile.php' |grep -v 'sh -c'| grep -v 'editor' | grep -v 'grep' | grep -v 'bash' | grep -v 'execIfMaster'| wc -l";
    // exec($search, $result);
    // //print_r($result);
    // if ($result[0] >1) {
    // //echo "exit";
    //     exit;
    // }

    include __DIR__."/../../wp-load.php";
    include __DIR__."/../../_includes/versions/v1/functions_global.php";
    include __DIR__."/../../_includes/versions/v1/functions_template_categories.php";
    include __DIR__."/../../_includes/versions/v1/functions_template_home_v2.php";
    include __DIR__."/../../_includes/versions/v1/functions_template_otros.php";
    include __DIR__."/../../_includes/versions/v1/functions_bloques_holos.php";
    include __DIR__."/create_pages_mobile_dps.php";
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
    // MODELO TEMPLATE;
    $templateBlogHome           = new templateBlogHome();
    $templateBlogOtros          = new templateBlogOtros();
    $templateBlogDPSCategories  = new templateBlogDPSCategories();
    // *****************************************

    $site_url        = get_option('dashboard_static_html_url_front', '');
    $image_url       = get_option('dashboard_static_html_url_image', '');
    $search_url      = get_option('dashboard_static_html_url_search', '');
    $folder_template = get_option('dashboard_static_html_path_templates', '');
    $folder_out      = get_option('dashboard_static_html_basepath_save', '');
    $index_root      = __DIR__.'/index.html';
    $folder_out_page = $folder_out;

    current_cron_category_mobile($device_cron);