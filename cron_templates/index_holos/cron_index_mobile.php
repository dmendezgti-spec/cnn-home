<?php



    // $search="ps axww | grep -Fw 'cron_index_mobile.php' |grep -v 'sh -c'| grep -v 'editor' | grep -v 'grep' | grep -v 'bash' | grep -v 'execIfMaster'| wc -l";

    // exec($search, $result);

    // //print_r($result);

    // if ($result[0] >1) {

    // //echo "exit";

    //     exit;

    // }



    include __DIR__."/../../wp-load.php";

    include __DIR__."/../../_includes/versions/v1/functions_global.php";

    include __DIR__."/../../_includes/versions/v1/functions_template_home_v2.php";

    include __DIR__."/../../_includes/versions/v1/functions_template_otros.php";

    include __DIR__."/../../_includes/versions/v1/functions_bloques_holos.php";

    include __DIR__."/../../_includes/versions/v1/functions_template_categories.php";

    //include __DIR__."/../../_includes/models/stats.php";

    include __DIR__."/functions.php";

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

    // MODELO TEMPLATE



    $templateBlogHome  = new templateBlogHome();

    $templateBlogOtros = new templateBlogOtros();

    // *****************************************





    $site_url   = get_option('dashboard_static_html_url_front', '');

    $image_url  = get_option('dashboard_static_html_url_image', '');

    $search_url = get_option('dashboard_static_html_url_search', '');



    current_cron_mobile_index();