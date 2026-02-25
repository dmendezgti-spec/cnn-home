<?php 
    /*
    ESTE ARCHIVO PERMITE LA CREACION/ACTUALIZACION POR MESES DE LOS ARCHIVOS HTML DE CADA POST 
    */
    // include __DIR__."/../../_includes/multisite_config_server.php";//SOLO EN MULTISITE (SE DEBE CARGAR ANTES QUE LAS FUNCIONES DE WORDPRESS)
    include __DIR__."/../../wp-load.php";
    include __DIR__."/../../_includes/versions/v1/functions_global.php";
    // @ini_set("memory_limit","256M");
    @ini_set("memory_limit","1024M");
    ini_set('default_socket_timeout', 1200);

    // $id_blog = 3; // EN CASO DE SER UN MULTISITIO, ACTUALIZAMOS EN EL BLOG ESPECIFICO
    // switch_to_blog( $id_blog ); // CAMBIA DE BLOG AL INDICADO (EN CASO DE SER UN MULTISITIO, ACTUALIZAMOS EN EL BLOG ESPECIFICO)

    // exit('Exit');


    // ASIGNAMOS
    global $wpdb;
    global $_dps_category;//VARIABLE DEFINIDA EN EL ARCHIVO PRINCIPAL DEL PLUGIN

    $update_posts = true; // true cuando los post ya existen previamente, false cuando es la primera vez que se crean
    $json         = array();
    $data         = array();
    $data_argv    = [
        //'year'     => 2024,
        // 'month'    => 07,
        'category' => false, //ID DE CATEGORIA
    ];

    if (isset($argv)) {
        //ARGUMENTOS PASADOS POR LINEA DE COMANDOS
        if($argv[1]){   $data_argv['year'] = intval($argv[1]);  }
        if($argv[2]){   $data_argv['month']    = intval($argv[2]);  }
            if($argv[3]){   $data_argv['category'] = (isset($argv[3]))? intval($argv[3]) : $data_argv['category'];  }
        // $data_argv['category'] = (isset($argv[2]))? intval($argv[2]) : $data_argv['category'];
    }
    // VARIABLES POR GET
    if( isset($_GET['year']) && is_numeric($_GET['year']) )
        $data_argv['year'] = intval($_GET['year']);

    if( isset($_GET['month']) && is_numeric($_GET['month']) )
        $data_argv['month'] = intval($_GET['month']);

    if( isset($_GET['category']) && is_numeric($_GET['category']) )
        $data_argv['category'] = intval($_GET['category']);//ID DE CATEGORIA


    $folder_out                           = get_option('dashboard_static_html_basepath_save', '');
    $folder_template                      = get_option('dashboard_static_html_path_templates', '');
    $site_url                             = dpsDsh_getFrontUrl();
    $image_url                            = dpsDsh_getImageUrl();
    $search_url                           = dpsDsh_getSearchUrl();
    $arr_post_type                        = dpsDsh_getPostTypes();
    // $dashboard_static_html_default_cat    = get_option('dashboard_static_html_default_cat', '' );
    // $dashboard_static_html_categories_url = get_option( 'dashboard_static_html_categories_url', '' );
    // $category_default                     = false;


    // // RECUPERA LAS CATEGORIAS QUE SON USADAS COMO URL
    // $dashboard_static_html_categories_url_arr = [];
    // if(!empty($dashboard_static_html_categories_url)){
    //     $dashboard_static_html_categories_url = unserialize($dashboard_static_html_categories_url);

    //     foreach ($dashboard_static_html_categories_url as $key_seleted => $value_selected){
    //         $dashboard_static_html_categories_url_arr[] = abs($value_selected['term_id']); 
    //     }
    // }


    if( empty($folder_out) )
        exit('Ruta de guardado no encontrada.');

    // if( !empty($dashboard_static_html_default_cat) ){
    //     $category_default = get_term( absint($dashboard_static_html_default_cat), $_dps_category );
    // }
    // if( empty($category_default) ){
    //     exit('La categoría url por defecto no es válida');
    // }


    // QUERY
    $args_query = array(
        // 'p'             => 254255,
        'orderby'     => 'date',
        'order'       => 'DESC',
        'post_status' => array('publish', 'private', 'future'),
        'nopaging'    => true,
        'post_type'   => $arr_post_type,
    );
    if(isset($data_argv['year']) && is_numeric($data_argv['year']) && (int)$data_argv['year']>0 )
        $args_query['year'] = (int)$data_argv['year'];

    if(isset($data_argv['month']) && is_numeric($data_argv['month']) && (int)$data_argv['month']>0 )
        $args_query['monthnum'] = (int)$data_argv['month'];
    
    if(isset($data_argv['category']) && is_numeric($data_argv['category']) && absint($data_argv['category'])>0 ){
        $tmp               = get_term( absint($data_argv['category']), 'category' );
        $args_query['cat'] = $tmp->term_id;
    }

    $posts          = new WP_Query( $args_query );
    $post_migrate   = array();
    // $datos_import   = array();
    wp_reset_query();

    if( $posts!=false && isset($posts->posts) && is_object($posts->post)):

        $cant_datos_import = count($posts->posts);

        foreach ($posts->posts as $key => $value):
            

            //****************************************************************************
            $post_migrate[] = $value->ID;
            $post_id        = $value->ID;
            $post_import    = $value;
            //****************************************************************************

            
            // //****************************************************************************
            // // OBTENEMOS CATEGORIAS PARA ASIGNAR A LA URL EN CASO DE NO ASIGNAR UNA ESPECIFICA ARRIBA
            // $portada_aux = array();

            // // SI ES FALSE, SIGNIFICA QUE NO TIENE UNA PORTADA URL ASIGNADA
            // // SI ES TRUE, SIGNIFICA QUE YA TIENE UNA PORTADA URL ASIGNADA
            // if($update_posts==false)
            //     $_dashboard_static_html_category_url = false;
            // else
            //     $_dashboard_static_html_category_url = get_post_meta($post_id, '_dashboard_static_html_category_url', true);//OBTENEMOS LA PORTADA URL ASIGNADA


            // // SE BUSCA LA PORTADA URL ASIGNADA ($update_posts=true)
            // if( !empty($_dashboard_static_html_category_url) && is_numeric($_dashboard_static_html_category_url) && absint($_dashboard_static_html_category_url)>0 ){
            //     // BUSCA LA PORTADA
            //     $portada_aux_tmp = get_term( absint($_dashboard_static_html_category_url), $_dps_category );
                
            //     // VERIFICAMOS SI LA PORTADA EXISTE, Y VERIFICAMOS SI ES VALIDA (CON LAS PORTADA QUE SON USADAS COMO URL) 
            //     if($portada_aux_tmp!=null && in_array($portada_aux_tmp->term_id, $dashboard_static_html_categories_url_arr)){
            //         $portada_aux = $portada_aux_tmp;
            //     }
            //     else{
            //         // EN CASO DE NO EXISTIR LA PORTADA, ASIGNA LA POR DEFECTO
            //         $portada_aux = $category_default;
            //     }
            // }
            // else{

            //     // SI NO TIENE UNA PORTADA URL SETEADA ($update_posts=false), RECUPERAMOS TODAS LAS PORTADA DEL POST
            //     $portada_aux = $category_default;


            //     // //*******************************************************
            //     // // EN CASO DE QUERER SETEAR UNA PORTADA URL ESPECIFICA SEGUN LA CATEGORIA DEL POST
            //     // // OBTENE LAS CATEGORIAS DEL POST
            //     // $categories_post = get_the_category($post_id);
            //     // // SI TIENE CATEGORIAS
            //     // if(!empty($categories_post) && is_array($categories_post)){
            //     //     // ASIGNA LA PRIMERA CATEGORIA
            //     //     $categoria_post = $categories_post[0];

            //     //     // SI LA PRIMERA CATEGORIA COINCIDE CON EL CASE, ASIGNA LA PORTADA URL ESPECIFICA
            //     //     switch ($categoria_post->term_id) {
            //     //         case 1:
            //     //             $portada_aux = get_term( 12, $_dps_category );//PORTADA
            //     //             break;
            //     //     }
            //     // }
            //     // //*******************************************************


            // }
            // //****************************************************************************
            


            // //****************************************************************************
            // // ASIGNAMOS LA CATEGORIA URL
            // $portada_slug_arr     = dashboard_static_html_get_category_slug($portada_aux);

            // if(isset($portada_slug_arr['term_id']) && is_numeric($portada_slug_arr['term_id']) ){
            //     $_REQUEST['_dashboard_static_html_category_url'] = $portada_slug_arr['term_id'];
            // }
            // //****************************************************************************



            // // EJEMPLO SI HAY OTROS POST TYPE, SETEAMOS LA CATEGORIA URL ESPECIFICA DE FORMA MANUAL
            // //****************************************************************************
            // // SI EL POST TYPE ES PROGRAMAS COMPLETOS, ASIGNAMOS LA CATEGORIA URL DE PROGRAMAS
            // if(isset($post_import->post_type) && $post_import->post_type=='otro-post-type' ){
            //     $_REQUEST['_dashboard_static_html_category_url'] = 100000;
            // }
            // //****************************************************************************


            //****************************************************************************
            // CREAMOS CONTENIDO HTML (ENVIAMOS DIRECTO A LA FUNCION DEL PLUGIN PARA CREAR EL HTML)
            dashboard_static_html_save_post($post_id, $post_import, $update_posts);
            echo $data_argv['year']."/".$data_argv['month']." Van ".($key+1)." estaticos creados de un total de ".$cant_datos_import."\n";
            if($key>0 && $key%500===0)
                sleep(4);

            //****************************************************************************


        endforeach;
    endif;


    // REGRESAR AL BLOG ANTERIOR (EN CASO DE SER UN MULTISITIO, ACTUALIZAMOS EN EL BLOG ESPECIFICO)
    // restore_current_blog(); 

