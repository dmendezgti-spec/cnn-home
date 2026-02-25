<?php 

function current_cron_category_desktop(){

    global $wpdb, $folder_template, $folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories, $templateBlogOtros;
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

    $folder_includes_category_sections = $folder_template.'/sections/generated/category';
    if( !is_dir($folder_includes_category_sections) ){
        wp_mkdir_p($folder_includes_category_sections);
        @chmod($folder_includes_category_sections, 0755);
    }

    //**************************************

    // CATEGORIA - CONSTRUCCION POR BLOQUES
    $page_adm_home_id = 343;
    $orden_page = get_field('bloques_holos',$page_adm_home_id);
    

    // var_dump($orden_page); die();
    

    // $post__not_in   = array();
    $bloque = 0;

    // SE ESTABLECE LA RUTA PARA LOS ARCHIVOS
    $tmp_folder_out   = $folder_out;
    $tmp_file_content = $file_content;

    // VEFICA SI EXISTE CATEGORIAS
    if( count($categories_tmp)>0 ):

        // RECORRE TODAS LAS CATEGORIAS EXISTENTES
        foreach ($categories_tmp as $key => $val_categoria) {

            $post__not_in   = array();
            // if($val_categoria['term_id'] == 36): var_dump($post__not_in); die(); endif;
            // VALIDA SI LA CATEGORIA EXISTE

            $category_valdt = get_category($val_categoria['term_id']);
            if ($category_valdt && is_wp_error($category_valdt))
                continue;
            

            $html           = '';

            // OPTIENE LOS DATOS DE LA CATEGORIA
            $categoria    = (object)$val_categoria;
            $categoria    = get_category($categoria->term_id, OBJECT);
            // if($val_categoria['term_id'] == 36): var_dump($categoria); die(); endif;

            //OPTIENE CAMPOS EXTRAS DE LA CATEGORIA
            $extra_data = get_field('_extra_categoria','category_'.$categoria->term_id);

            // var_dump($extra_data); die();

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
                // $post__not_in         = array();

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
                    "item"     => $site_url."/" // O la URL de inicio que corresponda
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
                    // var_dump($child_categories); die();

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

                    // Reindexa el array
                    $child_categories = array_values($filtered_categories); 

                    // SE AGREGAN CATEGORIAS HIJAS PARA CONTRIUR MAS BLOQUES
                    $star_cat = 1;
                    if(!empty($child_categories)){

                        $contador = 0;
                        foreach ($orden_page as $item) {

                            if (isset($item['datos_bloques']['diseno_del_bloque']) && ($item['datos_bloques']['diseno_del_bloque'] === 'publicidad' || $item['datos_bloques']['diseno_del_bloque'] === 'anidado')) {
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

                    

                    // var_dump($bloq_category); die();
                    $nested_status = false;
                    $nested_block = '<div class="inner-section | _row | mob:py-start-20 mob:my-end-40 | desk:my-end-120" style="--col-gap: 1.25rem;">

                                        <div class="inner-section__content | _col-md-8">

                                            {{nested_content}}

                                        </div>

                                        <div class="inner-section__aside | _col-md-4">

                                            {{aside_content}}                            

                                        </div>

                                    </div> ';
                    $nested_block_aux = '';
                    $html_nested = '';
                    $show_title = 0;
                    $potition_bloq = 0;
                    $count_post = 0;
                    $first_block = false;
                    // var_dump($orden_page); die();

                    //SE RECORRE CADA UNO DE LOS BLOQUES
                    foreach ($orden_page as $key => $bloque) {

                        if ($bloque['datos_bloques']['activar']) {

                            // $name_block = strtolower(str_replace(' ','_',$bloque['datos_bloques']['titulo']));
                            // $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                            // REASIGNA VALORES DE CATEROGIA
                            if($bloque['datos_bloques']['diseno_del_bloque'] !== 'publicidad' && $bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado'){

                                if($first_block !== true){ $first_block = true; }

                                if(!empty($child_categories) && $first_block ){ $bloque['datos_bloques']['child_categories'] = $child_categories; }

                                $bloque['datos_bloques']['section'] = true;
                                if($key == 0 && $bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado'){ $show_title = 1; }

                                $bloque['datos_bloques']['categorias'] = array(new WP_Term((object) $bloq_category[$potition_bloq]));
                                if(empty($child_categories) && $key > 0 && $show_title == 1){ $bloque['datos_bloques']['mostrar_titulo'] = false; }

                                if($bloque['datos_bloques']['mostrar_titulo']){
                                    $bloque['datos_bloques']['titulo'] = $bloq_category[$potition_bloq]['name'];
                                    if(empty($child_categories) && $potition_bloq == 0 ){ 
                                        $bloque['datos_bloques']['enlace_del_titulo'] = '/'.$categoria_slug.'/';
                                    }else{
                                        if(!empty($child_categories) && $key < 1 ){ 
                                            $bloque['datos_bloques']['enlace_del_titulo'] = '/'.$categoria_slug.'/';
                                        }else{
                                           $bloque['datos_bloques']['enlace_del_titulo'] = $bloq_category[$potition_bloq]['slug'];
                                        }
                                    }
                                }

                                ++$potition_bloq;
                            }

            

                            $html_tmp   = '';
                            if($bloque['datos_bloques']['diseno_del_bloque'] == 'publicidad'){
                                $html_tmp = publicity_block($bloque['datos_bloques'] , $name_by_device, $post__not_in);
                            } else {
                                // if($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado' && $first_block !== true){ $first_block = true; }
                                $html_tmp = construction_block($bloque['datos_bloques'] , $name_by_device, $post__not_in, $first_block);
                            }

                            if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                                foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                                    $post__not_in[$id_not] = $id_not;
                                }
                            }

                            if(isset($html_tmp['hero_image']) && !empty($html_tmp['hero_image']) && empty($hero_image)){
                                $hero_image = $html_tmp['hero_image'];
                            }

                            if($bloque['datos_bloques']['diseno_del_bloque'] == 'anidado' ){
                                $bloque['datos_bloques']['incluir_en_bloque_anidado'] = false; // elimina bug
                                $nested_status = true;
                                $nested_block_aux = $nested_block;
                                $nested_block_aux = str_replace('{{aside_content}}', $html_tmp['html_item'], $nested_block_aux);
                                // var_dump($nested_block_aux); die();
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

                            if($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado' && $bloque['datos_bloques']['diseno_del_bloque'] !== 'publicidad'){
                                // var_dump($bloque['datos_bloques']); die();
                                $count_post += (int)$bloque['datos_bloques']['numero_de_notas'];
                            }

            

                            // $html .= $html_tmp['html_item'];
                            // if($key < (count($orden_page)-1) && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){

                            //     $html .= '<hr class="u-separator | all:my-start-16 all:my-end-36" />';
                            // }

                        }

                    }

    

                }

                if(!empty($nested_block_aux)){

                    // PAGINADOR
                    $category = get_category($categoria->term_id);
                    if($count_post > 0){
                        $t_pages = $category->count / $count_post;
                        $t_pages = ceil($category->count / $count_post);
                    }

                    $args_page                   = array();
                    $args_page['t_pages']        = $t_pages;
                    $args_page['page']           = 1;
                    $args_page['hide_ends']      = false;
                    $args_page['hide_dots']      = false;
                    $args_page['mid_right_left'] = 3;
                    $paginate_data               = dps_getPaginate($args_page);
                    $search_url = $site_url.'/'.$categoria->slug;
                    $paginacion = paginador($paginate_data, $name_by_device, $search_url);
                    

                    $html_nested .= $paginacion;
                    $nested_block_aux = str_replace('{{nested_content}}', $html_nested, $nested_block_aux);
                    $html .= $nested_block_aux;
                    $html_nested        = '';
                    $nested_block_aux   = ''; 

                }else{

                    // PAGINADOR
                    $category = get_category($categoria->term_id);
                    if($count_post > 0){
                        $t_pages = $category->count / $count_post;
                        $t_pages = ceil($category->count / $count_post);
                    }

                    $args_page                   = array();
                    $args_page['t_pages']        = $t_pages;
                    $args_page['page']           = 1;
                    $args_page['hide_ends']      = false;
                    $args_page['hide_dots']      = false;
                    $args_page['mid_right_left'] = 3;
                    $paginate_data               = dps_getPaginate($args_page);
                    $search_url = $site_url.'/'.$categoria->slug;

                    $paginacion = paginador($paginate_data, $name_by_device, $search_url);

                    $html .= $paginacion;
                }

                //AQUI ESCUPO EL ARCHIVO DE SALIDA
                $file_content = str_replace('{{hero_image}}', $hero_image , $file_content);
                $file_content = str_replace('{{html_content}}', $html , $file_content);
                $file_put_contents = @file_put_contents($file_index, $file_content);
                $file_put_contents = @file_put_contents($folder_out.'/index.html', $index_root_content);
                $file_content      = $tmp_file_content;
                $folder_out        = $tmp_folder_out;
            }

            

        }

    endif;
    //ASIDE SECCIONES

    $page_adm_home_id = 374;
    $notas_mas_vistas = get_field('_dps_notas_mas_vistas', $page_adm_home_id);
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
    // var_dump($notas_destacados); die();
    if (isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 1 ) {
        if( $notas_destacados['_notas_manuales_destacados']!=false && isset($notas_destacados['_notas_manuales_destacados']) && !empty($notas_destacados['_notas_manuales_destacados'])){
            foreach ($notas_destacados['_notas_manuales_destacados'] as $key => $value) {
                $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
            }
        }
    }elseif(isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 2){

        $args = array(
                        'posts_per_page' => 3,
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

        // $senales = get_field('_dps_notas_senales','option');
        // if($senales['_senal_superior'] && $senales['_senal_superior'] != 'Sin Señal Definida'){

        //     $nota_senal_superior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_superior']));
        //     $datos_extras['nota_senal_superior'] = $nota_senal_superior;
        // }

        // if($senales['_senal_inferior'] && $senales['_senal_inferior'] != 'Sin Señal Definida'){

        //     $nota_senal_inferior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_inferior']));
        //     $datos_extras['nota_senal_inferior'] = $nota_senal_inferior;
        // }

        $publicidad_aside = get_field('_dps_notas_publicidad', $page_adm_home_id);
        $datos_extras['banner']     = $publicidad_aside['_banner'];
        $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];
        $datos_extras['section']    = true;
        
        $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $name_by_device, $datos_extras);
        @file_put_contents($folder_includes_category_sections.'/sections-aside.html', $html_mas_vistas);
    // }

}

function current_cron_category_mobile(){

    global $wpdb, $folder_template, $folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories, $templateBlogOtros;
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

    $folder_includes_category_sections = $folder_template.'/sections/generated/category';
    if( !is_dir($folder_includes_category_sections) ){

        wp_mkdir_p($folder_includes_category_sections);
        @chmod($folder_includes_category_sections, 0755);
    }

    //**************************************

    // CATEGORIA - CONSTRUCCION POR BLOQUES

    $page_adm_home_id = 343;
    $orden_page = get_field('bloques_holos',$page_adm_home_id);
    

    // var_dump($orden_page); die();
    

    // $post__not_in   = array();
    $bloque = 0;
    // SE ESTABLECE LA RUTA PARA LOS ARCHIVOS

    $tmp_folder_out   = $folder_out;
    $tmp_file_content = $file_content;
 

    // VEFICA SI EXISTE CATEGORIAS

    if( count($categories_tmp)>0 ):

        // RECORRE TODAS LAS CATEGORIAS EXISTENTES

        foreach ($categories_tmp as $key => $val_categoria) {

            $post__not_in   = array();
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
                    "item"     => $site_url."/" // O la URL de inicio que corresponda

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
                    // Reindexa el array

                    $child_categories = array_values($filtered_categories); 

                    // SE AGREGAN CATEGORIAS HIJAS PARA CONTRIUR MAS BLOQUES

                    $star_cat = 1;
                    if(!empty($child_categories)){

                        $contador = 0;
                        foreach ($orden_page as $item) {

                            if (isset($item['datos_bloques']['diseno_del_bloque']) && ($item['datos_bloques']['diseno_del_bloque'] === 'publicidad' || $item['datos_bloques']['diseno_del_bloque'] === 'anidado')) {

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

                    $nested_status = false;
                    $nested_block = '<div class="inner-section | _row | mob:py-start-20 mob:my-end-40 | desk:my-end-120" style="--col-gap: 1.25rem;">

                                        <div class="inner-section__content | _col-md-8">

                                            {{nested_content}}

                                        </div>

                                        <div class="inner-section__aside | _col-md-4">

                                            {{aside_content}}                            

                                        </div>

                                    </div> ';
                    $nested_block_aux = '';
                    $html_nested = '';
                    $show_title = 0;
                    $potition_bloq = 0;
                    $count_post = 0;
                    $first_block = false;
    

                    // var_dump($orden_page); die();
                    //SE RECORRE CADA UNO DE LOS BLOQUES

                    foreach ($orden_page as $key => $bloque) {

    

                        if ($bloque['datos_bloques']['activar']) {

    

                            $name_block = strtolower(str_replace(' ','_',$bloque['datos_bloques']['titulo']));
            

                            // $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');
    

                            // REASIGNA VALORES DE CATEROGIA

                            if($bloque['datos_bloques']['diseno_del_bloque'] !== 'publicidad' && $bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado'){

                                if($first_block !== true){ $first_block = true; }

                                if(!empty($child_categories) && $first_block ){ $bloque['datos_bloques']['child_categories'] = $child_categories; }

                                $bloque['datos_bloques']['section'] = true;
                                if($key == 0 && $bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado'){ $show_title = 1; }

                                // var_dump($bloq_category[$potition_bloq]); die();
                                

                                $bloque['datos_bloques']['categorias'] = array(new WP_Term((object) $bloq_category[$potition_bloq]));
                                if(empty($child_categories) && $key > 0 && $show_title == 1){ $bloque['datos_bloques']['mostrar_titulo'] = false; }

                                if($bloque['datos_bloques']['mostrar_titulo']){

                                    $bloque['datos_bloques']['titulo'] = $bloq_category[$potition_bloq]['name'];
                                    if(empty($child_categories) && $potition_bloq == 0 ){ 

                                        $bloque['datos_bloques']['enlace_del_titulo'] = '/category/'.$categoria_slug.'/';
                                    }else{

                                        if(!empty($child_categories) && $key < 1 ){ 

                                            $bloque['datos_bloques']['enlace_del_titulo'] = '/category/'.$categoria_slug.'/';
                                        }else{

                                           $bloque['datos_bloques']['enlace_del_titulo'] = $bloq_category[$potition_bloq]['slug'];
                                        }

                                    }

                                }

                                ++$potition_bloq;
                            }

            

                            $html_tmp   = '';
                            if($bloque['datos_bloques']['diseno_del_bloque'] == 'publicidad'){

                                $html_tmp = publicity_block($bloque['datos_bloques'] , $name_by_device, $post__not_in);
                            } else {

                                // if($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado' && $first_block !== true){ $first_block = true; }

                                $html_tmp = construction_block($bloque['datos_bloques'] , $name_by_device, $post__not_in, $first_block);
                            }

                            if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {

                                foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {

                                    $post__not_in[$id_not] = $id_not;
                                }

                            }

                            if(isset($html_tmp['hero_image']) && !empty($html_tmp['hero_image']) && empty($hero_image)){

                                $hero_image = $html_tmp['hero_image'];
                            }

                            if($bloque['datos_bloques']['diseno_del_bloque'] == 'anidado' ){

                                $bloque['datos_bloques']['incluir_en_bloque_anidado'] = false; // elimina bug

                                $nested_status = true;
                                $nested_block_aux = $nested_block;
                                $nested_block_aux = str_replace('{{aside_content}}', $html_tmp['html_item'], $nested_block_aux);
                                // var_dump($nested_block_aux); die();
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

                            if($bloque['datos_bloques']['diseno_del_bloque'] !== 'anidado' && $bloque['datos_bloques']['diseno_del_bloque'] !== 'publicidad'){

                                // var_dump($bloque['datos_bloques']); die();
                                $count_post += (int)$bloque['datos_bloques']['numero_de_notas'];
                            }

            

                            // $html .= $html_tmp['html_item'];
                            // if($key < (count($orden_page)-1) && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Publicidad' && $bloque['_dmv_orden_bloques_nombre'] != 'Bloque Patrocinado'){

                            //     $html .= '<hr class="u-separator | all:my-start-16 all:my-end-36" />';
                            // }

                        }

                    }

    

                }

                if(!empty($nested_block_aux)){

                    // PAGINADOR

                    $category = get_category($categoria->term_id);
                    if($count_post > 0){

                        $t_pages = $category->count / $count_post;
                        $t_pages = ceil($category->count / $count_post);
                    }

                    $args_page                   = array();
                    $args_page['t_pages']        = $t_pages;
                    $args_page['page']           = 1;
                    $args_page['hide_ends']      = false;
                    $args_page['hide_dots']      = false;
                    $args_page['mid_right_left'] = 3;
                    $paginate_data               = dps_getPaginate($args_page);
                    $search_url = $site_url.'/'.$categoria->slug;
                    $paginacion = paginador($paginate_data, $name_by_device, $search_url);
                    

                    $html_nested .= $paginacion;
                    $nested_block_aux = str_replace('{{nested_content}}', $html_nested, $nested_block_aux);
                    $html .= $nested_block_aux;
                    $html_nested        = '';
                    $nested_block_aux   = ''; 

                }else{

                    // PAGINADOR

                    $category = get_category($categoria->term_id);
                    if($count_post > 0){

                        $t_pages = $category->count / $count_post;
                        $t_pages = ceil($category->count / $count_post);
                    }

        

                    $args_page                   = array();
                    $args_page['t_pages']        = $t_pages;
                    $args_page['page']           = 1;
                    $args_page['hide_ends']      = false;
                    $args_page['hide_dots']      = false;
                    $args_page['mid_right_left'] = 3;
                    $paginate_data               = dps_getPaginate($args_page);
                    $search_url = $site_url.'/'.$categoria->slug;
    

                    $paginacion = paginador($paginate_data, $name_by_device, $search_url);
                    

                    $html .= $paginacion;
                }

                

                

                //AQUI ESCUPO EL ARCHIVO DE SALIDA

                $file_content = str_replace('{{hero_image}}', $hero_image , $file_content);
                $file_content = str_replace('{{html_content}}', $html , $file_content);
                $file_put_contents = @file_put_contents($file_index, $file_content);
                $file_put_contents = @file_put_contents($folder_out.'/index.html', $index_root_content);
                $file_content      = $tmp_file_content;
                $folder_out        = $tmp_folder_out;
            }

            

        }

    endif;
    //ASIDE SECCIONES

    $page_adm_home_id = 374;
    $notas_mas_vistas = get_field('_dps_notas_mas_vistas', $page_adm_home_id);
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
    // var_dump($notas_destacados); die();
    if (isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 1 ) {

        if( $notas_destacados['_notas_manuales_destacados']!=false && isset($notas_destacados['_notas_manuales_destacados']) && !empty($notas_destacados['_notas_manuales_destacados'])){

            foreach ($notas_destacados['_notas_manuales_destacados'] as $key => $value) {

                $data_index_post['destacados'][] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
            }

        }

    }elseif(isset($notas_destacados['_activar_destacados']) && $notas_destacados['_activar_destacados'] == 2){

        $args = array(

                        'posts_per_page' => 3,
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

        // $senales = get_field('_dps_notas_senales','option');
        // if($senales['_senal_superior'] && $senales['_senal_superior'] != 'Sin Señal Definida'){

        //     $nota_senal_superior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_superior']));
        //     $datos_extras['nota_senal_superior'] = $nota_senal_superior;
        // }

        // if($senales['_senal_inferior'] && $senales['_senal_inferior'] != 'Sin Señal Definida'){

        //     $nota_senal_inferior = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senales['_senal_inferior']));
        //     $datos_extras['nota_senal_inferior'] = $nota_senal_inferior;
        // }

        $publicidad_aside = get_field('_dps_notas_publicidad', $page_adm_home_id);
        $datos_extras['banner']     = $publicidad_aside['_banner'];
        $datos_extras['banner_2']   = $publicidad_aside['_banner_2'];
        $datos_extras['section']    = true;
        // var_dump($datos_extras); die();
        

        $html_mas_vistas = $templateBlogOtros->bloque_mas_vistas_sidebar($data_index_post, $name_by_device, $datos_extras);
        @file_put_contents($folder_includes_category_sections.'/sections-aside.html', $html_mas_vistas);
    // }

}