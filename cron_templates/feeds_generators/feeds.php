<?php

// include __DIR__."/../../_includes/multisite_config_server.php";//SOLO EN MULTISITE (SE DEBE CARGAR ANTES QUE LAS FUNCIONES DE WORDPRESS)
include __DIR__."/../../wp-load.php";

$multisite_bool = is_multisite();


if($multisite_bool):

    $blogs_ids = get_sites();
    foreach( $blogs_ids as $b ){
        // CAMBIA EL BLOG
        switch_to_blog( $b->blog_id );

        // RSS SEGUN EL SITE
        currents_feeds();

        //Do stuff
        restore_current_blog();
    }

else:

    // RSS SEGUN EL SITE
    currents_feeds();

endif;


function currents_feeds(){
    global $wpdb;
    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        exit('El plugin "dashboard_static_html" no esta instalado/activado.');

    //LAS FUNCIONES SITEURL  Y SIMILARES NO ESTAN RETORNANDO EL VALOR CORRECTO AL EJECUTARSE POR CRON JOB, POR LO QUE HACEMOS LA CONSULTA DIRECTA A LA BBDD
    $backend_url_row = $wpdb->get_row( $wpdb->prepare( "SELECT option_value FROM $wpdb->options WHERE option_name = %s LIMIT 1", 'siteurl' ) );

    if($backend_url_row){
        $backend_site_url = $backend_url_row->option_value;
    }
    else{
        return;
    }

    $site_url                            = $backend_site_url;

    $home_url                            = get_option('dashboard_static_html_url_front', '');
    $folder_out                          = get_option('dashboard_static_html_basepath_save', '');
    if(empty($home_url))
        $home_url = site_url( '/' );

    $image_url = get_option('dashboard_static_html_url_image', '');
        if( empty($image_url) )
            $image_url = $home_url;

    if( empty($folder_out) )
        return false;

    $feeds_folder = $folder_out.'/_feeds';
    if( !is_dir($feeds_folder) ){
        wp_mkdir_p($feeds_folder);
        @chmod($feeds_folder, 0755);
    }

    $feeds_front_folder = $home_url.str_replace($folder_out,"",$feeds_folder);

    $rand = strtotime("now");

    $all_feeds_urls_data = array();

    $date_wp = get_lastpostmodified( 'GMT' );
    $date_wp = $date_wp ? mysql2date( 'r', $date_wp, false ) : date( 'r' );

    $title_wp       = get_bloginfo('name');
    $description_wp = get_bloginfo('description');

    if(true){

        //CONSULTA
        $args = array(
            'posts_per_page' => 20,
            'post_type'      => ['post'],
            'post_status'    => 'publish',
            // 'date_query' => array(
            //     'year'  => 2023,
            //     'month' => 4,
            //     'day'   => 25,
            // )
            // 'date_query' => array(
            //     array(
            //         'after'  => array(
            //             'year'  => 2023,
            //             'month' => 4,
            //             'day'   => 22,
            //             ),
            //         'before' => array(
            //             'year'  => 2023,
            //             'month' => 4,
            //             'day'   => 25,
            //             ),
            //         'inclusive' => true,
            //     ),
            // ),
        );	
        $posts = new WP_Query( $args );

        //COMPARTEN LAS MISMAS NOTAS

        include __DIR__."/feeds/rss2.php";
        include __DIR__."/feeds/msn.php"; 
        
        wp_reset_postdata();
    }

    include __DIR__."/feeds/custom_feeds.php";

    $feeds_urls_content = file_get_contents(__DIR__."/feeds_urls.html");

    @$fecha = date_i18n(get_option('date_format') . ' ' . get_option('time_format') . ' (P)', strtotime($dt));

    $feeds_urls_content = str_replace("{{fecha}}",$fecha,$feeds_urls_content);

    $urls_html = "";

    foreach($all_feeds_urls_data as $value){
        $urls_html.= '<li>'.$value["name"].' <a target="_blank" href="'.$value["url"].'">'.$value["url"].'</a></li>';
    }

    $feeds_urls_content = str_replace("{{listado}}",$urls_html,$feeds_urls_content);

    file_put_contents($feeds_folder."/feeds_urls.html",$feeds_urls_content);

}