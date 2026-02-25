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


    $folder_includes_sections = $dashboard_static_html_path_templates.'/sections';
    if( !is_dir($folder_includes_sections) ){
        wp_mkdir_p($folder_includes_sections);
        @chmod($folder_includes_sections, 0755);
    }

    $folder_includes_generated_sections = $folder_includes_sections.'/generated';
    if( !is_dir($folder_includes_generated_sections) ){
        wp_mkdir_p($folder_includes_generated_sections);
        @chmod($folder_includes_generated_sections, 0755);
    }

    $folder_includes_home_sections = $folder_includes_generated_sections.'/home';
    if( !is_dir($folder_includes_home_sections) ){
        wp_mkdir_p($folder_includes_home_sections);
        @chmod($folder_includes_home_sections, 0755);
    }

    $folder_includes_single_sections = $folder_includes_generated_sections.'/singles';
    if( !is_dir($folder_includes_single_sections) ){
        wp_mkdir_p($folder_includes_single_sections);
        @chmod($folder_includes_single_sections, 0755);
    }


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
            $day_now        = date_i18n("l");

            $datos = array();

            // Recorrer el array de configuración de programación
            foreach ($configuracion_programacion as $programacion_bloque) {
                // Verificar si el bloque está activo
                if ($programacion_bloque['activar_bloque']) {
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
                @file_put_contents($folder_includes_generated_sections."/signals/".$archivo.".html",$html);
                $html = "";
            }
        }
    }

    date_default_timezone_set('UTC');


    // HOME - CONSTRUCCION POR BLOQUES
    $id_page        = 341; // ID del orden del Bloque;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {

            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp   = '';

                $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];

                if(function_exists($dps_bloque_function_name)){
                    $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);
                }
                else{
                    echo $dps_bloque_function_name."<br/>";
                }

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];

                if($key < (count($orden_page)-1) && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){
                    $html .= '<hr class="u-separator | all:my-start-16 all:my-end-36" />';
                }
            }
            
        }
    }

    $file_content = str_replace('{{html_content}}', $html , $file_content);

    $excluir = array();
    // $excluir = array("espectaculos", "juegos");

    //ASIDE NOTAS
    $notas_mas_vistas = get_field('_dps_notas_mas_vistas','option');
    $data_index_post  = array();
    if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 1 ) {
        if( $notas_mas_vistas['_notas_manuales_mas_vistas']!=false && isset($notas_mas_vistas['_notas_manuales_mas_vistas']) && !empty($notas_mas_vistas['_notas_manuales_mas_vistas'])){
            foreach ($notas_mas_vistas['_notas_manuales_mas_vistas'] as $key => $value) {
                $data_index_post[] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
            }
        }
    }elseif(isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 2){
        $args = array(
                        'posts_per_page' => 4,
                        'orderby'        => 'post_date',
                        'order'          => 'DESC',
                        'post_status'    => 'publish',
                        'post_type'      => 'post'
                    );
        
        $args = agregar_exclusion_espectaculos($args);

        $query = new WP_Query($args);
        $posts_mas_vistos = $query;
        wp_reset_postdata();

        foreach ($posts_mas_vistos->posts as $key => $value) {
            $data_index_post[] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

            if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                unset($data_index_post[$key]);
            }
        }

    }

    if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] != 0 ) {

        $senales = get_field('_dps_notas_senales','option');

        if($senales['_senal_superior'] && $senales['_senal_superior'] != 'Sin Señal Definida'){
            $nota_senal_superior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_superior']));
            $datos_extras['nota_senal_superior'] = $nota_senal_superior;
        }

        if($senales['_senal_inferior'] && $senales['_senal_inferior'] != 'Sin Señal Definida'){
            $nota_senal_inferior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_inferior']));
            $datos_extras['nota_senal_inferior'] = $nota_senal_inferior;
        }

        $publicidad_aside = get_field('_dps_notas_publicidad','option');
        $datos_extras['banner']     = $publicidad_aside['_banner'];
        $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];
        
        $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $device, $datos_extras);
        @file_put_contents($folder_includes_single_sections.'/single-aside.html', $html_mas_vistas);
    }


    
    // SINGLE - MAS NOTICIAS
    $id_page        = 1589149; // ID del orden del Bloque;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {

            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp   = '';

                $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];

                if(function_exists($dps_bloque_function_name)){
                    $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);
                }
                else{
                    echo $dps_bloque_function_name."<br/>";
                }

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];

                if($key < (count($orden_page)-1)){
                    $html .= '<hr class="u-separator | all:my-start-16 all:my-end-20" />';
                }
            }
            
        }
    }

    $file_put_contents = @file_put_contents($folder_includes_single_sections."/mas-noticias.html",$html);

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


    $folder_includes_sections = $dashboard_static_html_path_templates.'/sections';
    if( !is_dir($folder_includes_sections) ){
        wp_mkdir_p($folder_includes_sections);
        @chmod($folder_includes_sections, 0755);
    }

    $folder_includes_generated_sections = $folder_includes_sections.'/generated';
    if( !is_dir($folder_includes_generated_sections) ){
        wp_mkdir_p($folder_includes_generated_sections);
        @chmod($folder_includes_generated_sections, 0755);
    }

    $folder_includes_home_sections = $folder_includes_generated_sections.'/home';
    if( !is_dir($folder_includes_home_sections) ){
        wp_mkdir_p($folder_includes_home_sections);
        @chmod($folder_includes_home_sections, 0755);
    }

    $folder_includes_single_sections = $folder_includes_generated_sections.'/singles';
    if( !is_dir($folder_includes_single_sections) ){
        wp_mkdir_p($folder_includes_single_sections);
        @chmod($folder_includes_single_sections, 0755);
    }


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
            $day_now        = date_i18n("l");

            $datos = array();

            // Recorrer el array de configuración de programación
            foreach ($configuracion_programacion as $programacion_bloque) {
                // Verificar si el bloque está activo
                if ($programacion_bloque['activar_bloque']) {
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
                @file_put_contents($folder_includes_generated_sections."/signals/".$archivo.".html",$html);
                $html = "";
            }
        }
    }


    
    date_default_timezone_set('UTC');

    // HOME - CONSTRUCCION POR BLOQUES
    $id_page        = 341;
    
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {

            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp   = '';

                $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];

                if(function_exists($dps_bloque_function_name)){
                    $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);
                }
                else{
                    echo $dps_bloque_function_name."<br/>";
                }

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];

                if($key < (count($orden_page)-1) && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){
                    $html .= '<hr class="u-separator | mob:my-start-12 mob:my-end-12 " />';
                }
                
            }

        }
    }

    $file_content = str_replace('{{html_content}}', $html , $file_content);   


    // SINGLE - MAS NOTICIAS
    $id_page        = 1589149; // ID del orden del Bloque;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {

            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp   = '';

                $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];

                if(function_exists($dps_bloque_function_name)){
                    $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);
                }
                else{
                    echo $dps_bloque_function_name."<br/>";
                }

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];

                if($key < (count($orden_page)-1)){
                    $html .= '<hr class="u-separator | all:my-start-16 all:my-end-20" />';
                }
            }
            
        }
    }

    $file_put_contents = @file_put_contents($folder_includes_single_sections."/mas-noticias.html",$html);

    $excluir = array();
    // $excluir = array("espectaculos", "juegos");

    //ASIDE NOTAS
    $notas_mas_vistas = get_field('_dps_notas_mas_vistas','option');
    $data_index_post  = array();
    if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 1 ) {
        if( $notas_mas_vistas['_notas_manuales_mas_vistas']!=false && isset($notas_mas_vistas['_notas_manuales_mas_vistas']) && !empty($notas_mas_vistas['_notas_manuales_mas_vistas'])){
            foreach ($notas_mas_vistas['_notas_manuales_mas_vistas'] as $key => $value) {
                $data_index_post[] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
            }
        }
    }elseif(isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] == 2){
        $args = array(
                        'posts_per_page' => 4,
                        'orderby'        => 'post_date',
                        'order'          => 'DESC',
                        'post_status'    => 'publish',
                        'post_type'      => 'post'
                    );
        
        $args = agregar_exclusion_espectaculos($args);

        $query = new WP_Query($args);
        $posts_mas_vistos = $query;
        wp_reset_postdata();

        foreach ($posts_mas_vistos->posts as $key => $value) {
            $data_index_post[] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);

            if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                unset($data_index_post[$key]);
            }
        }

    }

    if (isset($notas_mas_vistas['_activar_mas_vistas']) && $notas_mas_vistas['_activar_mas_vistas'] != 0 ) {

        $senales = get_field('_dps_notas_senales','option');

        if($senales['_senal_superior'] && $senales['_senal_superior'] != 'Sin Señal Definida'){
            $nota_senal_superior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_superior']));
            $datos_extras['nota_senal_superior'] = $nota_senal_superior;
        }

        if($senales['_senal_inferior'] && $senales['_senal_inferior'] != 'Sin Señal Definida'){
            $nota_senal_inferior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_inferior']));
            $datos_extras['nota_senal_inferior'] = $nota_senal_inferior;
        }

        $publicidad_aside = get_field('_dps_notas_publicidad','option');
        $datos_extras['banner']     = $publicidad_aside['_banner'];
        $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];
        
        $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $device, $datos_extras);
        @file_put_contents($folder_includes_single_sections.'/single-aside.html', $html_mas_vistas);
    }


    // CREAMOS ARCHIVO
    $file_put_contents = @file_put_contents($file_index, $file_content);
    
}