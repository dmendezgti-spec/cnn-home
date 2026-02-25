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
            $extra_data = get_fields('category_'.$categoria->term_id);

            if ($categoria->slug == 'programas') {
                $result = call_user_func('rtb_dps_category_programas', $name_by_device, $categoria );
            }
            elseif (isset($extra_data['_seccion_adminstrable']) && !empty($extra_data['_seccion_adminstrable'])) {
                $result = call_user_func('rtb_dps_category_portadas', $name_by_device, $categoria , $extra_data);
            }
            elseif(!empty($extra_data) && $extra_data['_programa_es_programa']){
                $result = call_user_func('rtb_dps_category_page_programa', $name_by_device, $categoria, $extra_data );
            }
            else{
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
                $categoria_name       = $categoria->name;
                $category_description = $categoria->description;
    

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

                $data_index_post = array();

                $args = array(
                    'posts_per_page' => 8,
                    'offset'         => 0,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_type'      => 'post',
                    'post_status'    => 'publish',
                    'cat'            => $categoria->term_id,
                );

                $query      = new WP_Query( $args );
                $post_query = $query;
                wp_reset_postdata();


                if( $post_query!=false && isset($post_query->posts) && is_object($post_query->post)){
                    foreach ($post_query->posts as $k => $post) {
                        $post__not_in[]    = $post->ID;
                        if ($k == 0) 
                            $data_index_post_tmp = rtb_return_array_data_post( (object)$post, 'medium', $site_url, $image_url,$search_url);
                        else
                            $data_index_post_tmp = rtb_return_array_data_post( (object)$post, 'medium', $site_url, $image_url,$search_url);

                        $data_index_post[] = $data_index_post_tmp;
                    }
                }

                $html_category = $templateBlogDPSCategories->category_default($data_index_post, $name_by_device, $value->slug);

                $file_content = str_replace('{{html_content}}', $html_category , $file_content);

                $count_post = count($data_index_post);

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

                $file_content = str_replace('{{html_paginador}}', $paginacion , $file_content);

                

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
            $extra_data = get_fields('category_'.$categoria->term_id);

            if ($categoria->slug == 'programas') {
                $result = call_user_func('rtb_dps_category_programas', $name_by_device, $categoria );
            }
            elseif (isset($extra_data['_seccion_adminstrable']) && !empty($extra_data['_seccion_adminstrable'])) {
                $result = call_user_func('rtb_dps_category_portadas', $name_by_device, $categoria , $extra_data);
            }
            elseif(!empty($extra_data) && $extra_data['_programa_es_programa']){
                $result = call_user_func('rtb_dps_category_page_programa', $name_by_device, $categoria, $extra_data );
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
                $categoria_name       = $categoria->name;
                $category_description = $categoria->description;
    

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

                $data_index_post = array();

                $args = array(
                    'posts_per_page' => 8,
                    'offset'         => 0,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_type'      => 'post',
                    'post_status'    => 'publish',
                    'cat'            => $categoria->term_id,
                );

                $query      = new WP_Query( $args );
                $post_query = $query;
                wp_reset_postdata();


                if( $post_query!=false && isset($post_query->posts) && is_object($post_query->post)){
                    foreach ($post_query->posts as $k => $post) {
                        $post__not_in[]    = $post->ID;
                        if ($k == 0) 
                            $data_index_post_tmp = rtb_return_array_data_post( (object)$post, 'medium', $site_url, $image_url,$search_url);
                        else
                            $data_index_post_tmp = rtb_return_array_data_post( (object)$post, 'medium', $site_url, $image_url,$search_url);

                        $data_index_post[] = $data_index_post_tmp;
                    }
                }

                $html_category = $templateBlogDPSCategories->category_default($data_index_post, $name_by_device, $value->slug);

                $file_content = str_replace('{{html_content}}', $html_category , $file_content);

                $count_post = count($data_index_post);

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

                $file_content = str_replace('{{html_paginador}}', $paginacion , $file_content);

                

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
}