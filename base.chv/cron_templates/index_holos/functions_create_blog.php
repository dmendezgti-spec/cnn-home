<?php

function current_cron_desktop_index(){

    global $wpdb, $site_url, $image_url, $search_url;

    global $templateBlogHome, $templateBlogOtros;

    

    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') ){

        return false;

    }

    $dashboard_static_html_path_templates = get_option('dashboard_static_html_path_templates', false);

    if(empty($dashboard_static_html_path_templates)){

        return false;

    }

    //CONFIG FILE AND FOLDER INDEX

    $dashboard_static_html_path_templates = $dashboard_static_html_path_templates.'/desktop';

    $index_data                           = $dashboard_static_html_path_templates.'/index.html';

    $folder_out                           = get_option('dashboard_static_html_basepath_save', '');

    $blog_id                              = 1;

    $arr_post_type = ['post','noticieros-completos'];

    if( !file_exists($index_data) ){

        return false;

    }

  

    $file_content = @file_get_contents($index_data);

    if($file_content===false)

        return false;

    if( empty($folder_out) )

        return false;

    if( empty($site_url) )

        return false;

    if( empty($image_url) )

        $image_url = $site_url;

    if( empty($search_url) )

        $search_url = $site_url;

    if( !is_dir($folder_out) ){

        wp_mkdir_p($folder_out);

        @chmod($folder_out, 0775);

    }

    /**
     * Crea una carpeta si no existe, con permisos 0755
     */
    function ensure_directory($path) {
        if (!is_dir($path)) {
            wp_mkdir_p($path);
            @chmod($path, 0755);
        }
        return $path;
    }

    $folder_includes_sections          = ensure_directory($dashboard_static_html_path_templates . '/sections');
    $folder_includes_generated_sections = ensure_directory($folder_includes_sections . '/generated');
    $folder_includes_single_sections    = ensure_directory($folder_includes_generated_sections . '/singles');
    $folder_includes_signals_sections    = ensure_directory($folder_includes_generated_sections . '/signals');
    $folder_includes_adicional_sections    = ensure_directory($folder_includes_generated_sections . '/adicionales');


    $file_index   = 'desktop.html';

    $file_index   = $folder_out.'/'.$file_index;

    $post__not_in = array();

    $device       ='desktop';

    //**************************************

    //PROGRAMACION DE SEÑALES

    if(true){

        $html = "";

        $programacion = get_field('programacion_activa', 'options');

        if($programacion==true){

            $configuracion_programacion = get_field('configuracion_programacion', 'options');

            $time_now       = date_i18n('H:i:s');

            // $day_now        = date_i18n("l");
            $day_now        = date_i18n("N");

            $datos = array();

            // Recorrer el array de configuración de programación
            foreach ($configuracion_programacion as $programacion_bloque) {

                // Verificar si el bloque está activo
                if ($programacion_bloque['activar_bloque']) {

                // var_dump($day_now); var_dump($programacion_bloque['dias_emision']); die();
                    // Verificar si el día actual está en los días de emisión del bloque
                    if (in_array($day_now, $programacion_bloque['dias_emision'])) {

                        // Recorrer los bloques de horario del programa
                        foreach ($programacion_bloque['horario'] as $horario_bloque) {

                            // Obtener la hora de emisión y término del bloque
                            $hora_emision = $horario_bloque['hora_de_emision'];

                            $hora_termino = $horario_bloque['hora_de_termino'];

                            // Comparar la hora actual con el horario del bloque
                            if ($time_now >= $hora_emision && $time_now < $hora_termino) {

                                // Asignar el código de audio rudo correspondiente
                                $datos['nombre_senal'] = $programacion_bloque['nombre_senal'];

                                $datos['senal_en_vivo'] = $programacion_bloque['senal_en_vivo'];

                                $datos['origen'] = $programacion_bloque['origen'];

                                $datos['vinculo'] = $programacion_bloque['key_audio_rudo'];

                                $datos['detalle'] = $programacion_bloque['detalle_video'];

                                $datos['video_banner'] = $programacion_bloque['video_banner'];

                                $datos['video_footer'] = $programacion_bloque['video_footer'];

                                $datos['enlace_video_banner'] = $programacion_bloque['enlace_video_banner'];

                                $datos['enlace_video_footer'] = $programacion_bloque['enlace_video_footer'];

                                $html = $templateBlogOtros->player_single($datos,$device);

                            }

                        }

                    }

                }

                $archivo = str_replace(['ñ',' ','/'],['n','_','-'],$programacion_bloque['nombre_senal']);

                // die($folder_includes_signals_sections.'/'.$archivo.".html");

                @file_put_contents($folder_includes_signals_sections.'/'.$archivo.".html",$html);

                $html = "";

            }

        }

    }

    //GENERAMOS LA DATA DE LA PROGRAMACION
    if(true){
        $data_programacion = obtener_data_by_days_simple();


        $html_programacion = $templateBlogOtros->page_programacion($data_programacion, $device, 1);

        @file_put_contents($folder_includes_adicional_sections.'/programacion.html', $html_programacion);


        $html_programacion = $templateBlogOtros->page_programacion($data_programacion, $device, 2);

        @file_put_contents($folder_includes_adicional_sections.'/programacion_senal_online.html', $html_programacion);
        
    }

    date_default_timezone_set('UTC');

    // NEW HOME - CONSTRUCCION POR BLOQUES
    if(true):

        $page_adm_home_id = 6;
        $block_data = get_pages( array(
            'child_of'    => $page_adm_home_id,
            'post_type'   => 'adm-sections',
            'hierarchy'   => 1, // Traer todo el árbol de descendientes
            'post_status' => 'publish', // solo páginas publicadas
            // 'sort_column' => 'menu_order', // campo por el que se ordena
            // 'sort_order'  => 'ASC',        // ASC o DESC
        ) );

        $orden_page = structuring_data($block_data);

        $html           = '';

        $post__not_in   = array();

        $hero_image     = '';

        $html = block_html($orden_page, $device); 

        $file_content = str_replace('{{hero_image}}', $html['hero_image'] , $file_content);

        $file_content = str_replace('{{html_content}}', $html['html'] , $file_content);

        $excluir = array();

    endif;

    // HOME - CONSTRUCCION POR BLOQUES
    if(false):
        $html           = '';

        $post__not_in   = array();

        $hero_image     = '';

        $page_adm_home_id = 65;

        $orden_page = get_field('bloques_holos',$page_adm_home_id);

        // var_dump($orden_page); die();

        $html = block_html($orden_page, $device); 

        $file_content = str_replace('{{hero_image}}', $html['hero_image'] , $file_content);

        $file_content = str_replace('{{html_content}}', $html['html'] , $file_content);

        $excluir = array();
    endif;

    // $excluir = array("espectaculos", "juegos");

    //LATERAL
    if(true):

        $ids_lateral = array(446, 35172);

        foreach($ids_lateral as $page_adm_home_id): var_dump($page_adm_home_id); die();

            $notas_mas_vistas = get_field('_dps_notas_mas_vistas', $page_adm_home_id);
    
            $datos_extras['color_mas_vistos']   = $notas_mas_vistas['_color_mas_vistos'];
    
            $data_index_post  = array();
    
            if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 1 ) {
    
                if( $notas_mas_vistas['_notas_manuales_mas_vistas']!=false && isset($notas_mas_vistas['_notas_manuales_mas_vistas']) && !empty($notas_mas_vistas['_notas_manuales_mas_vistas'])){
    
                    foreach ($notas_mas_vistas['_notas_manuales_mas_vistas'] as $key => $value) {
    
                        $data_index_post['mas_vistos'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
    
                    }
    
                }
    
            }elseif(isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 2){
    
                $post_views =  metrics_mongo();
    
                // Configuración de la consulta de WordPress
    
                $args = array(
    
                    'post_type' => 'post',          // Tipo de post que quieres consultar
    
                    'post__in' => $post_views,      // IDs de los posts que quieres obtener
    
                    'orderby' => 'post__in',        // Mantiene el orden de los IDs como fueron recibidos
    
                    'posts_per_page' => -1          // Número de posts a devolver, -1 significa todos los especificados
    
                );
    
                
    
                $query = new WP_Query($args);
    
                $posts_mas_vistos = $query;
    
                wp_reset_postdata();
    
                foreach ($posts_mas_vistos->posts as $key => $value) {
    
                    $post__not_in[]    = $value->ID;
    
                    $data_index_post['mas_vistos'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
    
                }
    
            }
    
            $notas_destacados = get_field('_dps_notas_destacados', $page_adm_home_id);
    
            $datos_extras['color_destacados']  = $notas_destacados['_color_destacados'];
    
            // var_dump($notas_destacados); die();
    
            if (isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 1 ) {
    
                if( $notas_destacados['_notas_manuales_destacados']!=false && isset($notas_destacados['_notas_manuales_destacados']) && !empty($notas_destacados['_notas_manuales_destacados'])){
    
                    foreach ($notas_destacados['_notas_manuales_destacados'] as $key => $value) {
    
                        $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
    
                    }
    
                }
    
            }elseif(isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 2){
    
                $args = array(
    
                                'posts_per_page' => 5,
    
                                'orderby'        => 'post_date',
    
                                'order'          => 'DESC',
    
                                'post_status'    => 'publish',
    
                                'post_type'      => 'post'
    
                            );
    
                $query = new WP_Query($args);
    
                $posts_mas_vistos = $query;
    
                wp_reset_postdata();
    
                foreach ($posts_mas_vistos->posts as $key => $value) {
    
                    $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
    
                }
    
            }
    
            // var_dump($data_index_post); die();
    
            // if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] != 0 ) {
    
                $senal_lateral = get_field('senal_de_video_lateral', $page_adm_home_id);
    
                if($senal_lateral && $senal_lateral != 'Sin Señal Definida'){
                    $video = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senal_lateral));
                    $datos_extras['senal_lateral'] = $video;
                }
    
                $publicidad_aside = get_field('_dps_notas_publicidad', $page_adm_home_id);
    
                $datos_extras['banner']     = $publicidad_aside['_banner'];
    
                $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];
    
                // var_dump($datos_extras); die();
    
                // Formato Vertical
                $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $device, $datos_extras);
    
                @file_put_contents($folder_includes_single_sections.'/lateral.html', $html_mas_vistas);
    
                // Formato Horizontal
                $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_section($data_index_post, $device, $datos_extras);
    
                @file_put_contents($folder_includes_single_sections.'/section.html', $html_mas_vistas);
    
            // }
        endforeach;

    endif;
    
    // SINGLE - MAS NOTICIAS
    if(false):

        $id_page        = 330; // ID del orden del Bloque;

        $html           = '';

        $post__not_in   = array();

        $orden_page = get_field('bloques_holos',$id_page);

        $html = block_html($orden_page, $device); 

        $file_put_contents = @file_put_contents($folder_includes_single_sections."/mas-noticias.html",$html['html']);

    endif;

    // PROGRAMAS - SEÑAL EN VIVO
    if(true):

        $id_page        = 567; // ID del orden del Bloque;

        $html           = '';

        $post__not_in   = array();
        $block_data     = array();

        $block_data[] = get_post($id_page);

        $orden_page = structuring_data($block_data);

        $html = block_html($orden_page, $device);

        $file_put_contents = @file_put_contents($folder_includes_adicional_sections."/programas-senal-vivo.html",$html['html']);

    endif;

    // SEÑAL EN VIVO
    if(true):
        $senales_online = get_field('senales_online','option');

        $portadas = array(1 => 'default', 2 => 'deportes', 3 => 'noticias');
        // var_dump($senales_online);

        foreach($senales_online as $key => $value):

            $data_senal_online = array();
            $data_senal_online['señal'] = str_replace(['ñ',' ','/'],['n','_','-'],$value['senal_online']);
            $data_senal_online['portada'] = $portadas[$value['senal_para_portada']];

            // var_dump($data_senal_online['portada']); die();

            $html_senal_online = $templateBlogOtros->senal_online($data_senal_online, $device, $datos_extras);
            @file_put_contents($folder_includes_adicional_sections.'/senal_online_'.$data_senal_online['portada'].'.html', $html_senal_online);
        endforeach;
    endif;

    // CREAMOS ARCHIVO
    $file_put_contents = @file_put_contents($file_index, $file_content);
    

}

function current_cron_mobile_index(){

    global $wpdb, $site_url, $image_url, $search_url;

    global $templateBlogHome, $templateBlogOtros;

    

    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') ){

        return false;

    }

    $dashboard_static_html_path_templates = get_option('dashboard_static_html_path_templates', false);

    if(empty($dashboard_static_html_path_templates)){

        return false;

    }

    //CONFIG FILE AND FOLDER INDEX

    $dashboard_static_html_path_templates = $dashboard_static_html_path_templates.'/mobile';

    $index_data                           = $dashboard_static_html_path_templates.'/index.html';

    $folder_out                           = get_option('dashboard_static_html_basepath_save', '');

    $blog_id                              = 1;

    $arr_post_type = ['post','noticieros-completos'];

    if( !file_exists($index_data) ){

        return false;

    }

  

    $file_content = @file_get_contents($index_data);

    if($file_content===false)

        return false;

    if( empty($folder_out) )

        return false;

    if( empty($site_url) )

        return false;

    if( empty($image_url) )

        $image_url = $site_url;

    if( empty($search_url) )

        $search_url = $site_url;

    if( !is_dir($folder_out) ){

        wp_mkdir_p($folder_out);

        @chmod($folder_out, 0775);

    }

    /**
    * Crea una carpeta si no existe, con permisos 0755
    */
    function ensure_directory($path) {
        if (!is_dir($path)) {
            wp_mkdir_p($path);
            @chmod($path, 0755);
        }
        return $path;
    }

    $folder_includes_sections          = ensure_directory($dashboard_static_html_path_templates . '/sections');
    $folder_includes_generated_sections = ensure_directory($folder_includes_sections . '/generated');
    $folder_includes_single_sections    = ensure_directory($folder_includes_generated_sections . '/singles');
    $folder_includes_signals_sections    = ensure_directory($folder_includes_generated_sections . '/signals');
    $folder_includes_adicional_sections    = ensure_directory($folder_includes_generated_sections . '/adicionales');

    $file_index   = 'mobile.html';

    $file_index   = $folder_out.'/'.$file_index;

    $post__not_in = array();

    $device       ='mobile';

    //**************************************

    //PROGRAMACION DE SEÑALES

    if(true){

        $html = "";

        $programacion = get_field('programacion_activa', 'options');

        if($programacion==true){

            $configuracion_programacion = get_field('configuracion_programacion', 'options');

            $time_now       = date_i18n('H:i:s');

            // $day_now        = date_i18n("l");
            $day_now        = date_i18n("N");

            $datos = array();

            // Recorrer el array de configuración de programación
            foreach ($configuracion_programacion as $programacion_bloque) {

                // Verificar si el bloque está activo
                if ($programacion_bloque['activar_bloque']) {


                // var_dump($day_now); var_dump($programacion_bloque['dias_emision']); die();
                    // Verificar si el día actual está en los días de emisión del bloque
                    if (in_array($day_now, $programacion_bloque['dias_emision'])) {

                        // Recorrer los bloques de horario del programa
                        foreach ($programacion_bloque['horario'] as $horario_bloque) {

                            // Obtener la hora de emisión y término del bloque
                            $hora_emision = $horario_bloque['hora_de_emision'];

                            $hora_termino = $horario_bloque['hora_de_termino'];

                            // Comparar la hora actual con el horario del bloque
                            if ($time_now >= $hora_emision && $time_now < $hora_termino) {

                                // Asignar el código de audio rudo correspondiente
                                $datos['nombre_senal'] = $programacion_bloque['nombre_senal'];

                                $datos['senal_en_vivo'] = $programacion_bloque['senal_en_vivo'];

                                $datos['origen'] = $programacion_bloque['origen'];

                                $datos['vinculo'] = $programacion_bloque['key_audio_rudo'];

                                $datos['detalle'] = $programacion_bloque['detalle_video'];

                                $datos['video_banner'] = $programacion_bloque['video_banner'];

                                $datos['video_footer'] = $programacion_bloque['video_footer'];

                                $datos['enlace_video_banner'] = $programacion_bloque['enlace_video_banner'];

                                $datos['enlace_video_footer'] = $programacion_bloque['enlace_video_footer'];

                                $html = $templateBlogOtros->player_single($datos,$device);

                            }

                        }

                    }

                }

                $archivo = str_replace(['ñ',' ','/'],['n','_','-'],$programacion_bloque['nombre_senal']);

                // die($folder_includes_signals_sections.'/'.$archivo.".html");

                @file_put_contents($folder_includes_signals_sections.'/'.$archivo.".html",$html);

                $html = "";

            }

        }

    }

    //GENERAMOS LA DATA DE LA PROGRAMACION
    if(true){
        $data_programacion = obtener_data_by_days_simple();


        $html_programacion = $templateBlogOtros->page_programacion($data_programacion, $device, 1);

        @file_put_contents($folder_includes_adicional_sections.'/programacion.html', $html_programacion);


        $html_programacion = $templateBlogOtros->page_programacion($data_programacion, $device, 2);

        @file_put_contents($folder_includes_adicional_sections.'/programacion_senal_online.html', $html_programacion);
        
    }

    date_default_timezone_set('UTC');

    // NEW HOME - CONSTRUCCION POR BLOQUES
    if(true):

        $page_adm_home_id = 6;
        $block_data = get_pages( array(
            'child_of'    => $page_adm_home_id,
            'post_type'   => 'adm-sections',
            'hierarchy'   => 1, // Traer todo el árbol de descendientes
            'post_status' => 'publish', // solo páginas publicadas
            // 'sort_column' => 'menu_order', // campo por el que se ordena
            // 'sort_order'  => 'ASC',        // ASC o DESC
        ) );

        $orden_page = structuring_data($block_data);

        $html           = '';

        $post__not_in   = array();

        $hero_image     = '';

        $html = block_html($orden_page, $device); 

        $file_content = str_replace('{{hero_image}}', $html['hero_image'] , $file_content);

        $file_content = str_replace('{{html_content}}', $html['html'] , $file_content);

        $excluir = array();

    endif;

    // HOME - CONSTRUCCION POR BLOQUES
    if(false):
        $html           = '';

        $post__not_in   = array();

        $hero_image     = '';

        $page_adm_home_id = 65;

        $orden_page = get_field('bloques_holos',$page_adm_home_id);

        $html = block_html($orden_page, $device); 

        $file_content = str_replace('{{hero_image}}', $html['hero_image'] , $file_content);

        $file_content = str_replace('{{html_content}}', $html['html'] , $file_content);
    endif;

    //LATERAL
    if(true):    
        $page_adm_home_id = 446;

        $notas_mas_vistas = get_field('_dps_notas_mas_vistas', $page_adm_home_id);

        $datos_extras['color_mas_vistos']   = $notas_mas_vistas['_color_mas_vistos'];

        $data_index_post  = array();

        if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 1 ) {

            if( $notas_mas_vistas['_notas_manuales_mas_vistas']!=false && isset($notas_mas_vistas['_notas_manuales_mas_vistas']) && !empty($notas_mas_vistas['_notas_manuales_mas_vistas'])){

                foreach ($notas_mas_vistas['_notas_manuales_mas_vistas'] as $key => $value) {

                    $data_index_post['mas_vistos'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

                }

            }

        }elseif(isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 2){

            $post_views =  metrics_mongo();

            // Configuración de la consulta de WordPress

            $args = array(

                'post_type' => 'post',          // Tipo de post que quieres consultar

                'post__in' => $post_views,      // IDs de los posts que quieres obtener

                'orderby' => 'post__in',        // Mantiene el orden de los IDs como fueron recibidos

                'posts_per_page' => -1          // Número de posts a devolver, -1 significa todos los especificados

            );

            

            $query = new WP_Query($args);

            $posts_mas_vistos = $query;

            wp_reset_postdata();

            foreach ($posts_mas_vistos->posts as $key => $value) {

                $post__not_in[]    = $value->ID;

                $data_index_post['mas_vistos'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

            }

        }

        $notas_destacados = get_field('_dps_notas_destacados', $page_adm_home_id);

        $datos_extras['color_destacados']  = $notas_destacados['_color_destacados'];

        // var_dump($notas_destacados); die();

        if (isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 1 ) {

            if( $notas_destacados['_notas_manuales_destacados']!=false && isset($notas_destacados['_notas_manuales_destacados']) && !empty($notas_destacados['_notas_manuales_destacados'])){

                foreach ($notas_destacados['_notas_manuales_destacados'] as $key => $value) {

                    $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

                }

            }

        }elseif(isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 2){

            $args = array(

                            'posts_per_page' => 5,

                            'orderby'        => 'post_date',

                            'order'          => 'DESC',

                            'post_status'    => 'publish',

                            'post_type'      => 'post'

                        );

            $query = new WP_Query($args);

            $posts_mas_vistos = $query;

            wp_reset_postdata();

            foreach ($posts_mas_vistos->posts as $key => $value) {

                $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

            }

        }

        // var_dump($data_index_post); die();

        // if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] != 0 ) {

            $senal_lateral = get_field('senal_de_video_lateral', $page_adm_home_id);

            if($senal_lateral && $senal_lateral != 'Sin Señal Definida'){
                $video = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senal_lateral));
                $datos_extras['senal_lateral'] = $video;
            }

            $publicidad_aside = get_field('_dps_notas_publicidad', $page_adm_home_id);

            $datos_extras['banner']     = $publicidad_aside['_banner'];

            $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];

            // var_dump($datos_extras); die();

            $singel_mobile_video = '<!--#include virtual="${path_relative_templates}/sections/generated/signals/'.$datos_extras['senal_lateral'].'.html" -->';
            @file_put_contents($folder_includes_signals_sections.'/singel_mobile_video.html',$singel_mobile_video);

            // Formato Vertical
            $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $device, $datos_extras);

            @file_put_contents($folder_includes_single_sections.'/lateral.html', $html_mas_vistas);

            // Formato Horizontal
            $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_section($data_index_post, $device, $datos_extras);

            @file_put_contents($folder_includes_single_sections.'/section.html', $html_mas_vistas);

        // }
    endif;

    // SINGLE - MAS NOTICIAS
    if(false):

        $id_page        = 330; // ID del orden del Bloque;

        $html           = '';

        $post__not_in   = array();

        $orden_page = get_field('bloques_holos',$id_page);

        $html = block_html($orden_page, $device); 

        $file_put_contents = @file_put_contents($folder_includes_single_sections."/mas-noticias.html",$html['html']);

        // CREAMOS ARCHIVO

        $file_put_contents = @file_put_contents($file_index, $file_content);
    endif;

    // PROGRAMAS - SEÑAL EN VIVO
    if(true):

        $id_page        = 567; // ID del orden del Bloque;

        $html           = '';

        $post__not_in   = array();
        $block_data     = array();

        $block_data[] = get_post($id_page);

        $orden_page = structuring_data($block_data);

        $html = block_html($orden_page, $device);

        $file_put_contents = @file_put_contents($folder_includes_adicional_sections."/programas-senal-vivo.html",$html['html']);

    endif;

    // SEÑAL EN VIVO
    if(true):
        $senales_online = get_field('senales_online','option');

        $portadas = array(1 => 'default', 2 => 'deportes', 3 => 'noticias');
        // var_dump($senales_online);

        foreach($senales_online as $key => $value):

            $data_senal_online = array();
            $data_senal_online['señal'] = str_replace(['ñ',' ','/'],['n','_','-'],$value['senal_online']);
            $data_senal_online['portada'] = $portadas[$value['senal_para_portada']];

            // var_dump($data_senal_online['portada']); die();

            $html_senal_online = $templateBlogOtros->senal_online($data_senal_online, $device, $datos_extras);
            @file_put_contents($folder_includes_adicional_sections.'/senal_online_'.$data_senal_online['portada'].'.html', $html_senal_online);
        endforeach;
    endif;


    // CREAMOS ARCHIVO
    $file_put_contents = @file_put_contents($file_index, $file_content);

}

function block_html($orden_page, $device){

    $html = '';

    $result = array();

    $post__not_in   = array();

    $nested_status = false;

    $nested_block = '<section id="destacados-2" class="main-section | mobile:my-end-32 | desktop:my-end-136" >
                        <div class="main-section__container | main-grid">

                            <div class="main-grid__item | main-grid__content">
                                {{nested_content}}
                            </div>

                            <div class="main-grid__item | main-grid__aside | mobile:my-start-36" >
                                {{aside_content}}   
                            </div>

                        </div>
                    </section>';

    $nested_block_aux = '';

    $html_nested = '';

    $first_block = true;

    // var_dump($orden_page); die();

    if (isset($orden_page) && !empty($orden_page)) {

        foreach ($orden_page as $key => $bloque) {

            if ($bloque['datos_bloques']['activar']) {

                $html_tmp   = '';

                $dps_bloque_function_name = 'bloque_'.$bloque['datos_bloques']['diseno_del_bloque'];

                if($bloque['datos_bloques']['diseno_del_bloque'] == 'publicidad'){

                    $html_tmp = publicity_block($bloque['datos_bloques'] , $device, $post__not_in);

                } else {

                    // if($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado' && $first_block !== true){ $first_block = true; }

                    $html_tmp = construction_block($bloque['datos_bloques'] , $device, $post__not_in, $first_block);

                }

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {

                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {

                        $post__not_in[$id_not] = $id_not;

                    }

                }

                if(isset($html_tmp['hero_image']) && !empty($html_tmp['hero_image']) && empty($hero_image)){

                    $hero_image = $html_tmp['hero_image'];

                    $first_block = false;

                }

                if($bloque['datos_bloques']['diseno_del_bloque'] == 'anidado' ){

                    $bloque['datos_bloques']['incluir_en_bloque_anidado'] = false; // elimina bug

                    $nested_status = true;

                    $nested_block_aux = $nested_block;

                    $nested_block_aux = str_replace('{{aside_content}}', $html_tmp['html_item'], $nested_block_aux);

                } 

                if($nested_status && $bloque['datos_bloques']['incluir_en_bloque_anidado']){

                    $html_nested .= $html_tmp['html_item'];  

                } elseif($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado') {

                    

                    $nested_status = false;

                    $nested_block_aux = str_replace('{{nested_content}}', $html_nested, $nested_block_aux);

                    $html .= $nested_block_aux;

                    $html_nested        = '';

                    $nested_block_aux   = ''; 

                    $html .= $html_tmp['html_item'];

                }

            }

            

        }

        // var_dump($post__not_in); die();

        if(!empty($nested_block_aux)){

            $nested_block_aux = str_replace('{{nested_content}}', $html_nested, $nested_block_aux);

            $html .= $nested_block_aux;

            $html_nested        = '';

            $nested_block_aux   = ''; 

        }

    }

    $result['html'] = $html;

    $result['hero_image'] = $hero_image;

    return $result;

}

function structuring_data($block_data){

    $structure = array();
    $datos_bloques = array(
        'activar' => '',
        'diseno_del_bloque' => '',
        'incluir_en_bloque_anidado' => '',
        'incluir_lateral_mas_leidos' => '',
        'titulo' => '',
        'mostrar_titulo' => '',
        'tipo_de_titulo' => '',
        'color_titulo' => '',
        'enlace_del_titulo' => '',
        'imagen_titulo' => '',
        'id_svg' => '',
        'mostrar_categoria' => '',
        'mostrar_fecha_y_hora' => '',
        'numero_de_notas' => '',
        'entradas_manuales' => '',
        'invertir_bloque' => '',
        'programas' => '',

        'activar_destacado' => '',
        'tipo_destacado' => '',
        'senal_de_video' => '',
        'entrada_destacada' => '',
        'url_destacado' => '',

        'categorias' => '',
        'script_banner' => '',
        'script_banner_mobile' => '',
        'margen_superior_desktop' => '',
        'margen_inferior_desktop' => '',
        'margen_superior_mobile' => '',
        'margen_inferior_mobile' => '',
        'color_fondo' => '', 
        'color_texto' => '', 
        'color_box_post' => '', 
        'ultra_width' => '', 
        'imagen_fondo_desk' => '',
        'imagen_fondo_mob' => '',

    );

    foreach($block_data as $key => $value):
        $datos_bloques_aux = $datos_bloques;
        $fields = get_fields($value->ID);

        if(!$fields) continue;

        $datos_bloques_aux['titulo'] = $value->post_title;

        // if($value->post_title == 'Bloque 3'): var_dump($fields); die(); endif;

        foreach($fields as $key2 => $value2):
            if(isset($datos_bloques_aux[$key2])):
                $datos_bloques_aux[$key2] =  $value2;
            endif;
        endforeach;

        $datos_bloques_aux['entradas_manuales'] = $fields['_entradas_manuales'];
        $datos_bloques_aux['categorias'] = $fields['_config_section']['categoria'];
        $datos_bloques_aux['numero_de_notas'] = $fields['_config_section']['cantidad_maxima'];

        if(!isset($structure[$value->menu_order]) && empty($structure[$value->menu_order])):
            $structure[$value->menu_order]['datos_bloques'] = $datos_bloques_aux;
        else:
            $structure[]['datos_bloques'] = $datos_bloques_aux;
        endif;

    endforeach;

    ksort($structure);

    return $structure;

}