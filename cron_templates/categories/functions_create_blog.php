<?php 
/*
**************************************************************
**************************************************************
**************************************************************
*/


function current_cron_category_desktop(){

    global $wpdb, $folder_template, $folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    $json           = array();
    $data           = array();
    $paged          = 1;
    $name_by_device = 'desktop';
    $arr_post_type  = ['post','noticieros-completos'];

    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        return false;

    if(empty($folder_template))
        return false;

    $dashboard_static_html_categories_category   = get_option( 'dashboard_static_html_categories_category', '' );
    if(empty($dashboard_static_html_categories_category))
        return false;

    //CONFIG FILE AND FOLDER INDEX
    $folder_template = $folder_template.'/'.$name_by_device;
    $index_data      = $folder_template.'/category.html';
    $categories_tmp  = unserialize($dashboard_static_html_categories_category);
    $tmp_categories_child = [];

    if( !file_exists($index_data) )
        return false;
    if( !file_exists($index_root) )
        return false;

    $file_content = @file_get_contents($index_data);
    if($file_content===false)
        return false;

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false)
        return false;

    if( empty($folder_out) )
        return false;
    if( empty($site_url) )
        return false;
    if( empty($image_url) )
        $image_url = $site_url;
    if( empty($search_url) )
        $search_url = $site_url;


    $folder_includes_sections_script = $folder_template.'/sections/scripts_categories';
    if( !is_dir($folder_includes_sections_script) ){
        wp_mkdir_p($folder_includes_sections_script);
        @chmod($folder_includes_sections_script, 0755);
    }

    //**************************************

    // CATEGORIA - CONSTRUCCION POR BLOQUES
    $id_page        = 373; // ID del orden del Bloque CATEGORIA;
    // $id_page        = 1577859; // ID del orden del Bloque CATEGORIA;
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    $bloque = 0;

    // SE ESTABLECE LA RUTA PARA LOS ARCHIVOS
    $tmp_folder_out   = $folder_out;
    $tmp_file_content = $file_content;

    // VEFICA SI EXISTE CATEGORIAS
    if( count($categories_tmp)>0 ):

        // RECORRE TODAS LAS CATEGORIAS EXISTENTES
        foreach ($categories_tmp as $key => $val_categoria) {

            // VALIDA SI LA CATEGORIA EXISTE
            $category_valdt = get_category($val_categoria['term_id']);
            if ($category_valdt && is_wp_error($category_valdt))
                continue;
            
            $html           = '';

            // OPTIENE LOS DATOS DE LA CATEGORIA
            $categoria    = (object)$val_categoria;
            $categoria    = get_category($categoria->term_id, OBJECT);

            //OPTIENE CAMPOS EXTRAS DE LA CATEGORIA
            $extra_data = get_field('_extra_categoria','category_'.$categoria->term_id);

            // VERIFICA SI LA CATEGORIA ES UN PROGRAMA
            if(!empty($extra_data) && $extra_data['_programa_es_programa']){
                if($extra_data['_programa_es_portada_programa']){
                    // PORTADA DE PROGRAMAS
                    $result = call_user_func('rtb_dps_category_portada', $name_by_device, $categoria );
                }else{
                    // CONTENIDO DE PROGRAMA
                    $result = call_user_func('rtb_dps_category_page_programa', $name_by_device, $categoria, $extra_data );
                }
            }elseif(!empty($extra_data) && $extra_data['_categoria_listado']){
                // CATEGORIA COMO LISTA.
                $result = call_user_func('rtb_dps_category_list_note', $name_by_device, $categoria );
            }else{

                // CONTRUCCION DEL SLUG PARA LAS CATEGORIAS ANIDADAS
                $id_padre               = $categoria->parent;
                $url_padre              = "";
                $array_parent_category  = array(); 

                while ( $id_padre != 0) {
                    $categoria_padre   = get_term( absint($id_padre), $_dps_category );
                    $id_padre          = $categoria_padre->parent;
                    $url_padre         = $categoria_padre->slug.'/'.$url_padre;
    
                    $array_parent_category[] = array(
                                                    'name' => $categoria_padre->name, 
                                                    'slug' => $categoria_padre->slug
                                                );
                }

                $categoria_slug       = $categoria->slug;
    
                if (!empty($url_padre)){
                    $folder_out               = $tmp_folder_out.'/'.$url_padre;
                } 
                else{
                    $folder_out               = $tmp_folder_out.'/';
                }

                $url_category         = $url_padre ? "/".$url_padre : '/';
                $url_category         = $url_category.$categoria_slug."/";
    
                $file_content = str_replace('{{rtb_category_url}}', $url_category, $file_content);
                
                $folder_out           = $folder_out.$categoria_slug;
                $file_index           = $name_by_device.'.html';
                $file_index           = $folder_out.'/'.$file_index;
                $post__not_in         = array();

                // CREAMOS LA CARPETA DE SALIDA EN BASE AL SLUG CONTRUIDO
                if( !is_dir($folder_out) ){
                    wp_mkdir_p($folder_out);
                    @chmod($folder_out, 0755);
                }

                // Construcción del array de breadcrumbs
                $data_between_category_ld_json = array();

                // Paso 1: Agrega el inicio
                $data_between_category_ld_json[] = array(
                    "@type"    => "ListItem",
                    "position" => 1,
                    "name"     => "Portada",
                    "item"     => $site_url."/page/portada/" // O la URL de inicio que corresponda
                );

                // Paso 2: Agrega los padres (en orden correcto)
                $position = 2;
                if (!empty($array_parent_category)) {
                    // Los padres están en orden del más cercano al más lejano, así que los invertimos
                    $array_parent_category = array_reverse($array_parent_category);
                    $parent_url = $site_url . '/category/';
                    foreach ($array_parent_category as $parent_cat) {
                        $parent_url .= $parent_cat['slug'] . '/';
                        $data_between_category_ld_json[] = array(
                            "@type"    => "ListItem",
                            "position" => $position,
                            "name"     => $parent_cat['name'],
                            "item"     => $parent_url
                        );
                        $position++;
                    }
                }

                // Paso 3: Agrega la categoría actual
                $data_between_category_ld_json[] = array(
                    "@type"    => "ListItem",
                    "position" => $position,
                    "name"     => $categoria->name,
                    "item"     => $site_url . $url_category
                );

                $file_content = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json), $file_content);

                // var_dump($data_between_category_ld_json); //die();

                //SET NOMBRE DE LA CATEGORIA
                $file_content = str_replace('{{rtb_category_name}}', $categoria_name, $file_content);
                $file_content = str_replace('{{rtb_category_slug}}', $categoria_slug, $file_content);

                //SET DESCRIPCION DE LA CATEGORIA
                $file_content = str_replace('{{rtb_category_description}}', $category_description, $file_content);
    
                // ASIGNAMOS VALORES A VARIABLE SSI EN EL ARCHIVO DE TEMPLATE
                $file_content = str_replace('{{rtb_category_title_seo}}', $categoria->name, $file_content);
                $file_content = str_replace('{{rtb_category_description_seo}}', $categoria->description, $file_content);
    
    
                $image_category         = $site_url.'/_templates/globals/img/placeholder.png';
                $imagen_category_height = 360;
                $imagen_category_width  = 640;
    
                $file_content = str_replace('{{rtb_category_image}}', $image_category, $file_content);
                $file_content = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $file_content);
                $file_content = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $file_content);
    
                // iNICIA LA CONTRUCCION DE LOS BLOQUES
                if (isset($orden_page) && !empty($orden_page)) {
    
                    $bloq_category = array();
    
                    // CATEGORIA INICIAL (LA DEL FOREACH DE ARRIBA)
                    $bloq_category[0] = array(
                                                'term_id' => $categoria->term_id,
                                                'name'         => $categoria->name,
                                                'slug'          => $url_category
                                            );
                    
                    $parent_category_id = $categoria->term_id;
    
                    // Obtener las categorías hijas
                    $child_categories = get_terms( array(
                        'taxonomy' => 'category',
                        'child_of' => $parent_category_id,
                        'hide_empty' => true, // Cambia a true si solo quieres categorías con publicaciones
                    ) );

                    // Ordenar manualmente las categorías según el meta '_orden_categoria'
                    if (!is_wp_error($child_categories) && !empty($child_categories)) {
                        usort($child_categories, function($a, $b) {
                            // Obtener el valor del meta '_orden_categoria_hija'
                            $meta_a = get_term_meta($a->term_id, '_orden_categoria', true);
                            $meta_b = get_term_meta($b->term_id, '_orden_categoria', true);

                            // Asignar 0 si no tienen un valor
                            $meta_a = $meta_a !== '' ? (int) $meta_a : PHP_INT_MAX; // Orden por defecto (al final)
                            $meta_b = $meta_b !== '' ? (int) $meta_b : PHP_INT_MAX;

                            // Comparar los valores para ordenar
                            return $meta_a - $meta_b;
                        });
                    }

                    // Extrae los term_id de $categories_tmp
                    $valid_term_ids = array_column($categories_tmp, 'term_id');

                    // Filtra $child_categories para dejar solo los que estén en $valid_term_ids
                    $filtered_categories = array_filter($child_categories, function($cat) use ($valid_term_ids) {
                        return in_array($cat->term_id, $valid_term_ids);
                    });

                    // Si quieres reasignar:
                    $child_categories = array_values($filtered_categories); // Reindexa el array

                    // SE AGREGAN CATEGORIAS HIJAS PARA CONTRIUR MAS BLOQUES
                    $star_cat = 1;
                    if(!empty($child_categories)){

                        $contador = 0;

                        foreach ($orden_page as $item) {
                            if (isset($item['_dmv_orden_bloques_nombre']) && $item['_dmv_orden_bloques_nombre'] === 'Bloque Publicidad') {
                                $contador++;
                            }
                        }

                        if(count($child_categories) < count($orden_page)-$contador){

                            $principal_add = (count($orden_page)-$contador) - count($child_categories) -1;

                            if ($principal_add > 0) {
                                $i = 0;
                                while ($i < $principal_add) {
                                    
                                    $bloq_category[$star_cat] = array(
                                        'term_id'      => $categoria->term_id,
                                        'name'         => $categoria->name,
                                        'slug'         => $url_category
                                    );
                                    ++$star_cat;
                                    ++$i;
                                }
                            }

                        }

                        foreach ($child_categories as $key => $child_category) {
                            $bloq_category[$star_cat] = array(
                                'term_id' => $child_category->term_id,
                                'name'         => $child_category->name,
                                'slug'          => $url_category.$child_category->slug.'/'
                            );
                            ++$star_cat;
                        }

                    } else {
                        foreach ($orden_page as $key => $duplic) {
                            // if($duplic['_dmv_orden_bloques_nombre'] != "Bloque Publicidad" ){
                            if($key > 0 ){
                                $bloq_category[$star_cat] = array(
                                    'term_id'      => $categoria->term_id,
                                    'name'         => $categoria->name,
                                    'slug'         => $url_category
                                );
                                ++$star_cat;
                            }
                        }
                    }

                    $potition_bloq = 0;
    
                    //SE RECORRE CADA UNO DE LOS BLOQUES
                    foreach ($orden_page as $key => $bloque) {
    
                        if ($bloque['_dmv_orden_bloques_activo']) {
    
                            $name_block = strtolower(str_replace(' ','_',$bloque['_dmv_orden_bloques_nombre']));
            
                            $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');
    
                            // REASIGNA VALORES DE CATEROGIA
                            if($bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){

                                if(!empty($child_categories) && $key == 0 ){ $sub_bloque['_dps_'.$name_block.'_child_categories'] = $child_categories; }
                                
                                $sub_bloque['_dps_'.$name_block.'_categoria'] = new WP_Term((object) $bloq_category[$potition_bloq]);
                                if(empty($child_categories) && $key > 0 ){ $sub_bloque['_dps_'.$name_block.'_activar_titulo_bloque'] = false; }
                                if($sub_bloque['_dps_'.$name_block.'_activar_titulo_bloque']){
                                    $sub_bloque['_dps_'.$name_block.'_titulo'] = $bloq_category[$potition_bloq]['name'];
                                    if(empty($child_categories) && $potition_bloq == 0 ){ 
                                        $sub_bloque['_dps_'.$name_block.'_enlace'] = '/category/'.$categoria_slug.'/';
                                    }else{
                                        if(!empty($child_categories) && $key < 1 ){ 
                                            $sub_bloque['_dps_'.$name_block.'_enlace'] = '/category/'.$categoria_slug.'/';
                                        }else{
                                            $sub_bloque['_dps_'.$name_block.'_enlace'] = $bloq_category[$potition_bloq]['slug'];
                                        }
                                    }
                                }
                                ++$potition_bloq;
                            }
            
                            $html_tmp   = '';
            
                            $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];
            
                            if(function_exists($dps_bloque_function_name)){
                                $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $name_by_device, $post__not_in);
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
                
                //AQUI ESCUPO EL ARCHIVO DE SALIDA
                $file_content = str_replace('{{html_content}}', $html , $file_content);
                $file_put_contents = @file_put_contents($file_index, $file_content);
                $file_put_contents = @file_put_contents($folder_out.'/index.html', $index_root_content);
                $file_content      = $tmp_file_content;
                $folder_out        = $tmp_folder_out;

            }
            
        }

    endif;

}

function current_cron_category_mobile(){

    global $wpdb, $folder_template, $folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    $json           = array();
    $data           = array();
    $paged          = 1;
    $name_by_device = 'mobile';
    $arr_post_type  = ['post','noticieros-completos'];

    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        return false;

    if(empty($folder_template))
        return false;

    $dashboard_static_html_categories_category   = get_option( 'dashboard_static_html_categories_category', '' );
    if(empty($dashboard_static_html_categories_category))
        return false;

    //CONFIG FILE AND FOLDER INDEX
    $folder_template = $folder_template.'/'.$name_by_device;
    $index_data      = $folder_template.'/category.html';
    $categories_tmp  = unserialize($dashboard_static_html_categories_category);
    $tmp_categories_child = [];

    if( !file_exists($index_data) )
        return false;
    if( !file_exists($index_root) )
        return false;

    $file_content = @file_get_contents($index_data);
    if($file_content===false)
        return false;

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false)
        return false;

    if( empty($folder_out) )
        return false;
    if( empty($site_url) )
        return false;
    if( empty($image_url) )
        $image_url = $site_url;
    if( empty($search_url) )
        $search_url = $site_url;


    $folder_includes_sections_script = $folder_template.'/sections/scripts_categories';
    if( !is_dir($folder_includes_sections_script) ){
        wp_mkdir_p($folder_includes_sections_script);
        @chmod($folder_includes_sections_script, 0755);
    }

    //**************************************

     // CATEGORIA - CONSTRUCCION POR BLOQUES
    //  $id_page        = 1589262; // ID del orden del Bloque CATEGORIA;
     $id_page        = 373; // ID del orden del Bloque CATEGORIA;
     $post__not_in   = array();
 
     $orden_page = get_field('_dmv_orden_bloques',$id_page);
 
     $bloque = 0;
 
     // SE ESTABLECE LA RUTA PARA LOS ARCHIVOS
     $tmp_folder_out   = $folder_out;
     $tmp_file_content = $file_content;
 
     // VEFICA SI EXISTE CATEGORIAS
     if( count($categories_tmp)>0 ):
 
         // RECORRE TODAS LAS CATEGORIAS EXISTENTES
         foreach ($categories_tmp as $key => $val_categoria) {

            // VALIDA SI LA CATEGORIA EXISTE
            $category_valdt = get_category($val_categoria['term_id']);
            if ($category_valdt && is_wp_error($category_valdt))
                continue;
 
             $html           = '';
 
             // OPTIENE LOS DATOS DE LA CATEGORIA
             $categoria    = (object)$val_categoria;
             $categoria    = get_category($categoria->term_id, OBJECT);
 
             //OPTIENE CAMPOS EXTRAS DE LA CATEGORIA
             $extra_data = get_field('_extra_categoria','category_'.$categoria->term_id);
 
             // VERIFICA SI LA CATEGORIA ES UN PROGRAMA
             if(!empty($extra_data) && $extra_data['_programa_es_programa']){
                 if($extra_data['_programa_es_portada_programa']){
                     // PORTADA DE PROGRAMAS
                     $result = call_user_func('rtb_dps_category_portada', $name_by_device, $categoria );
                 }else{
                     // CONTENIDO DE PROGRAMA
                     $result = call_user_func('rtb_dps_category_page_programa', $name_by_device, $categoria, $extra_data );
                 }
             }elseif(!empty($extra_data) && $extra_data['_categoria_listado']){
                 // CATEGORIA COMO LISTA.
                 $result = call_user_func('rtb_dps_category_list_note', $name_by_device, $categoria );
             }else{
 
                 // CONTRUCCION DEL SLUG PARA LAS CATEGORIAS ANIDADAS
                 $id_padre               = $categoria->parent;
                 $url_padre              = "";
                 $array_parent_category  = array(); 
 
                 while ( $id_padre != 0) {
                     $categoria_padre   = get_term( absint($id_padre), $_dps_category );
                     $id_padre          = $categoria_padre->parent;
                     $url_padre         = $categoria_padre->slug.'/'.$url_padre;
     
                     $array_parent_category[] = array(
                                                     'name' => $categoria_padre->name, 
                                                     'slug' => $categoria_padre->slug
                                                 );
                 }
 
                 $categoria_slug       = $categoria->slug;
     
                 if (!empty($url_padre)){
                     $folder_out               = $tmp_folder_out.'/'.$url_padre;
                 } 
                 else{
                     $folder_out               = $tmp_folder_out.'/';
                 }
 
                 $url_category         = $url_padre ? "/".$url_padre : '/';
                 $url_category         = $url_category.$categoria_slug."/";
     
                 $file_content = str_replace('{{rtb_category_url}}', $url_category, $file_content);
                 
                 $folder_out           = $folder_out.$categoria_slug;
                 $file_index           = $name_by_device.'.html';
                 $file_index           = $folder_out.'/'.$file_index;
                 $post__not_in         = array();
 
                 // CREAMOS LA CARPETA DE SALIDA EN BASE AL SLUG CONTRUIDO
                 if( !is_dir($folder_out) ){
                     wp_mkdir_p($folder_out);
                     @chmod($folder_out, 0755);
                 }

                 // Construcción del array de breadcrumbs
                $data_between_category_ld_json = array();

                // Paso 1: Agrega el inicio
                $data_between_category_ld_json[] = array(
                    "@type"    => "ListItem",
                    "position" => 1,
                    "name"     => "Inicio",
                    "item"     => $site_url // O la URL de inicio que corresponda
                );

                // Paso 2: Agrega los padres (en orden correcto)
                $position = 2;
                if (!empty($array_parent_category)) {
                    // Los padres están en orden del más cercano al más lejano, así que los invertimos
                    $array_parent_category = array_reverse($array_parent_category);
                    $parent_url = $site_url . '/category/';
                    foreach ($array_parent_category as $parent_cat) {
                        $parent_url .= $parent_cat['slug'] . '/';
                        $data_between_category_ld_json[] = array(
                            "@type"    => "ListItem",
                            "position" => $position,
                            "name"     => $parent_cat['name'],
                            "item"     => $parent_url
                        );
                        $position++;
                    }
                }

                // Paso 3: Agrega la categoría actual
                $data_between_category_ld_json[] = array(
                    "@type"    => "ListItem",
                    "position" => $position,
                    "name"     => $categoria->name,
                    "item"     => $site_url . $url_category
                );

                $file_content = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json), $file_content);
 
                 //SET NOMBRE DE LA CATEGORIA
                 $file_content = str_replace('{{rtb_category_name}}', $categoria_name, $file_content);
                 $file_content = str_replace('{{rtb_category_slug}}', $categoria_slug, $file_content);
 
                 //SET DESCRIPCION DE LA CATEGORIA
                 $file_content = str_replace('{{rtb_category_description}}', $category_description, $file_content);
     
                 // ASIGNAMOS VALORES A VARIABLE SSI EN EL ARCHIVO DE TEMPLATE
                 $file_content = str_replace('{{rtb_category_title_seo}}', $categoria->name, $file_content);
                 $file_content = str_replace('{{rtb_category_description_seo}}', $categoria->description, $file_content);
     
     
                 $image_category         = $site_url.'/_templates/globals/img/placeholder.png';
                 $imagen_category_height = 360;
                 $imagen_category_width  = 640;
     
                 $file_content = str_replace('{{rtb_category_image}}', $image_category, $file_content);
                 $file_content = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $file_content);
                 $file_content = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $file_content);
     
                 // iNICIA LA CONTRUCCION DE LOS BLOQUES
                 if (isset($orden_page) && !empty($orden_page)) {
     
                     $bloq_category = array();
     
                     // CATEGORIA INICIAL (LA DEL FOREACH DE ARRIBA)
                     $bloq_category[0] = array(
                                                 'term_id' => $categoria->term_id,
                                                 'name'         => $categoria->name,
                                                 'slug'          => $url_category
                                             );
                     
                     $parent_category_id = $categoria->term_id;
     
                     // Obtener las categorías hijas
                     $child_categories = get_terms( array(
                         'taxonomy' => 'category',
                         'child_of' => $parent_category_id,
                         'hide_empty' => true, // Cambia a true si solo quieres categorías con publicaciones
                     ) );

                     // Ordenar manualmente las categorías según el meta '_orden_categoria'
                    if (!is_wp_error($child_categories) && !empty($child_categories)) {
                        usort($child_categories, function($a, $b) {
                            // Obtener el valor del meta '_orden_categoria_hija'
                            $meta_a = get_term_meta($a->term_id, '_orden_categoria', true);
                            $meta_b = get_term_meta($b->term_id, '_orden_categoria', true);

                            // Asignar 0 si no tienen un valor
                            $meta_a = $meta_a !== '' ? (int) $meta_a : PHP_INT_MAX; // Orden por defecto (al final)
                            $meta_b = $meta_b !== '' ? (int) $meta_b : PHP_INT_MAX;

                            // Comparar los valores para ordenar
                            return $meta_a - $meta_b;
                        });
                    }

                    // Extrae los term_id de $categories_tmp
                    $valid_term_ids = array_column($categories_tmp, 'term_id');

                    // Filtra $child_categories para dejar solo los que estén en $valid_term_ids
                    $filtered_categories = array_filter($child_categories, function($cat) use ($valid_term_ids) {
                        return in_array($cat->term_id, $valid_term_ids);
                    });

                    // Si quieres reasignar:
                    $child_categories = array_values($filtered_categories); // Reindexa el array
     
                    // SE AGREGAN CATEGORIAS HIJAS PARA CONTRIUR MAS BLOQUES
                    $star_cat = 1;
                    if(!empty($child_categories)){

                        $contador = 0;

                        foreach ($orden_page as $item) {
                            if (isset($item['_dmv_orden_bloques_nombre']) && $item['_dmv_orden_bloques_nombre'] === 'Bloque Publicidad') {
                                $contador++;
                            }
                        }

                        if(count($child_categories) < count($orden_page)-$contador){

                            $principal_add = (count($orden_page)-$contador) - count($child_categories) -1;

                            if ($principal_add > 0) {
                                $i = 0;
                                while ($i < $principal_add) {
                                    
                                    $bloq_category[$star_cat] = array(
                                        'term_id'      => $categoria->term_id,
                                        'name'         => $categoria->name,
                                        'slug'         => $url_category
                                    );
                                    ++$star_cat;
                                    ++$i;
                                }
                            }

                        }

                        foreach ($child_categories as $key => $child_category) {
                            $bloq_category[$star_cat] = array(
                                'term_id' => $child_category->term_id,
                                'name'         => $child_category->name,
                                'slug'          => $url_category.$child_category->slug.'/'
                            );
                            ++$star_cat;
                        }

                    } else {
                        foreach ($orden_page as $key => $duplic) {
                            if($key > 0 ){
                                $bloq_category[$star_cat] = array(
                                    'term_id'      => $categoria->term_id,
                                    'name'         => $categoria->name,
                                    'slug'         => $url_category
                                );
                                ++$star_cat;
                            }
                        }
                    }
      
                     $potition_bloq = 0;
     
                     //SE RECORRE CADA UNO DE LOS BLOQUES
                     foreach ($orden_page as $key => $bloque) {
     
                         if ($bloque['_dmv_orden_bloques_activo']) {
     
                             $name_block = strtolower(str_replace(' ','_',$bloque['_dmv_orden_bloques_nombre']));
             
                             $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');
     
                             // REASIGNA VALORES DE CATEROGIA
                             if($bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){
                                 $sub_bloque['_dps_'.$name_block.'_categoria'] = new WP_Term((object) $bloq_category[$potition_bloq]);
                                 if(empty($child_categories) && $key > 0 ){ $sub_bloque['_dps_'.$name_block.'_activar_titulo_bloque'] = false; }
                                 if($sub_bloque['_dps_'.$name_block.'_activar_titulo_bloque']){
                                     $sub_bloque['_dps_'.$name_block.'_titulo'] = $bloq_category[$potition_bloq]['name'];
                                     if(empty($child_categories) && $potition_bloq == 0 ){ 
                                         $sub_bloque['_dps_'.$name_block.'_enlace'] = '/category/'.$categoria_slug.'/';
                                     }else{
                                         if(!empty($child_categories) && $key < 1 ){ 
                                             $sub_bloque['_dps_'.$name_block.'_enlace'] = '/category/'.$categoria_slug.'/';
                                         }else{
                                             $sub_bloque['_dps_'.$name_block.'_enlace'] = $bloq_category[$potition_bloq]['slug'];
                                         }
                                     }
                                 }
                                 ++$potition_bloq;
                             }
             
                             $html_tmp   = '';
             
                             $dps_bloque_function_name = 'bloque_'.$bloque['_dmv_orden_bloques_tipo'];
             
                             if(function_exists($dps_bloque_function_name)){
                                 $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $name_by_device, $post__not_in);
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
                 
                 //AQUI ESCUPO EL ARCHIVO DE SALIDA
                 $file_content = str_replace('{{html_content}}', $html , $file_content);
                 $file_put_contents = @file_put_contents($file_index, $file_content);
                 $file_put_contents = @file_put_contents($folder_out.'/index.html', $index_root_content);
                 $file_content      = $tmp_file_content;
                 $folder_out        = $tmp_folder_out;
 
             }
             
         }
 
    endif;

}