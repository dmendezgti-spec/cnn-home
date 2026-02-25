<?php 

function rtb_dps_category_custom_program($device='desktop', $categoria=null, $extra_data=[]){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;

    $category_description = $categoria->description;
    
    $post__not_in           = array();

    $id_padre   = $categoria->parent;
    $url_padre  = "";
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

    if (!empty($url_padre)){
        $folder_out_page_tmp               = $folder_out.'/'.$url_padre;
    } 
    else{
        $folder_out_page_tmp               = $folder_out;
    }

    $folder_out_page_custom = $folder_out_page_tmp.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/programas.html';
    $template_page          = @file_get_contents($template_page);


    $slug_all = '';
    foreach ($array_parent_category as $key => $value) {
        $slug_all .= '/'.$value['slug'];
    }
    $slug_all .= '/'.$categoria_slug;


    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }


    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    if (isset($extra_data['_imagen_horizontal']['sizes']['large']) && !empty($extra_data['_imagen_horizontal']['sizes']['large'])) {
        $image_category = wp_make_link_relative($extra_data['_imagen_horizontal']['sizes']['large']); 
        $image_category = str_replace('/wp-content/uploads', '', $image_category );  
        $image_category = $image_url.$image_category;
    }

    $imagen_category_height = 360;
    $imagen_category_width  = 640;

    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;
    foreach (array_reverse($array_parent_category) as $key => $data_cat) {

        $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';

        $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
        $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   

        $data_between_category_ld_json[] = array(
                                    "@type"     => "ListItem", 
                                    "position"  => $count_list++,
                                    "item"=> array(
                                        "@id"   => $name_site_tmp,
                                        "name"  => $data_name_tmp
                                    )
                                );
    }

    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $style_color = '';
    if (isset($extra_data['_color']) && !empty($extra_data['_color'])) {
        $style_color = 'style="background-color:'.$extra_data['_color'].'"';
    }

    $template_page = str_replace('{{rtb_category_style}}', $style_color, $template_page);


    $dias_semana = [
                        1 => "Lunes",
                        2 => "Martes",
                        3 => "Miércoles",
                        4 => "Jueves",
                        5 => "Viernes",
                        6 => "Sábado",
                        7 => "Domingo"
                    ];

    $horario = '';

    if($extra_data['_horario'] && is_array($extra_data['_horario'])){

        foreach ($extra_data['_horario'] as $key => $value) {
    
            if ($value['dia_inicial'] == $value['dia_final'])
                $horario .= strtoupper($dias_semana[$value['dia_inicial']]);    
            else
                $horario .= strtoupper($dias_semana[$value['dia_inicial']]).' a '.strtoupper($dias_semana[$value['dia_final']]);
    
            $horario .= '<span class="u-bar-separator"> | </span>'.strtoupper($value['hora']);
    
            if ($key != count($extra_data['_horario']) - 1) 
                $horario .= '<br>';
        }
    }


    $template_page = str_replace('{{rtb_category_horario}}', $horario, $template_page);


    // 0 : Mejores momentos
    // 1 : Capítulos
    // 2 : Noticias
    // 3 : Personajes
    // 4 : Avances

    $html_menu = '';


    // Obtén todas las categorías hijas
    $child_categories = get_categories(array(
        'parent' => $term_id,
        'hide_empty' => false,
    ));


    if (isset($child_categories) && !empty($child_categories)) {
        
        foreach ($child_categories as $key => $value) {

            $sub_cat_name   = $value->name;

            $extra_data_sub = get_field('_extra_categoria','category_'.$value->term_id);

            if(isset($extra_data_sub["_nombre_alternativo"]) && !empty($extra_data_sub["_nombre_alternativo"])){
                $sub_cat_name = $extra_data_sub["_nombre_alternativo"];
            }

            $html_menu .= '<h2 class="main-program-hero-menu__button" style="padding: 0;"><a href="'.$slug_all.'/'.$value->slug.'/" class="main-program-hero-menu__button {{is_actived_'.$value->slug.'}}">'.$sub_cat_name.'</a></h2>';

            $secciones[$value->slug] = $sub_cat_name;

        }
    }    

    $template_page = str_replace('{{rtb_category_menu}}', $html_menu, $template_page);

    // $secciones = [
    //                 0 =>"mejores-momentos",
    //                 1 =>"capitulos",
    //                 2 =>"noticias",
    //                 3 =>"personajes",
    //                 4 =>"avances",
    //             ];

    $html_category_base = '';
    
    if(!$child_categories){
        $child_categories = array($categoria);
    }


    foreach ($child_categories as $key => $value) {

        $data_category = rtb_return_array_data_category_by_category($value);

        $extra_data_sub = get_field('_extra_categoria','category_'.$value->term_id);

        

        $template_page_tmp = $template_page;
        $data_between_category_ld_json_tmp = $data_between_category_ld_json;

        $html_category = '';

        $data_index_post = array();

        $args = array(
            'posts_per_page' => $extra_data_sub['tipo_categoria'] == 'personajes' ? 40 : 8,
            'offset'         => 0,
            'orderby'        => 'post_date',
            'order'          => 'DESC',
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'cat'            => $value->term_id,
        );

        if ($extra_data_sub['tipo_categoria'] == 'personajes') {
            $args['meta_key'] = '_opciones_singles_personajes_orden';
            $args['orderby']  = 'meta_value_num';
        }

        if ($extra_data_sub['tipo_categoria'] == 'capitulos' && $extra_data['_numero_de_temporada'] > 1) {
            $args['meta_query'] = array(
                array(
                    'key'     => '_temporada_capitulo',
                    'value'   => $extra_data['_numero_de_temporada'],
                    'compare' => '=',
                ),
            );
        }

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

                if ($extra_data_sub['tipo_categoria'] == 'personajes') {
                    $data_personaje_tmp = get_field('_opciones_singles_personajes', $post->ID);

                    $image_personaje = $site_url.'/_templates/globals/img/placeholder_v.png';
                    if (isset($data_personaje_tmp['imagen_personaje']['sizes']['large']) && !empty($data_personaje_tmp['imagen_personaje']['sizes']['large'])) {
                        $image_personaje = wp_make_link_relative($data_personaje_tmp['imagen_personaje']['sizes']['large']); 
                        $image_personaje = str_replace('/wp-content/uploads', '', $image_personaje );  
                        $image_personaje = $image_url.$image_personaje;
                    }

                    $data_personaje = array(
                                        'nombre_personaje'      => $data_personaje_tmp['nombre_personaje'], 
                                        'descripcion_personaje' => $data_personaje_tmp['descripcion_personaje'], 
                                        'imagen_personaje'      => $image_personaje, 
                                    );

                    $data_index_post_tmp['data_personaje'] = $data_personaje;
                }

                $data_index_post[] = $data_index_post_tmp;
            }
        }

        if ($extra_data_sub['tipo_categoria'] == 'personajes')
            $html_category = $templateBlogDPSCategories->programas_personajes($data_index_post, $name_by_device);
        elseif($extra_data_sub['tipo_categoria'] == 'capitulos')
            $html_category = $templateBlogDPSCategories->programas_default($data_index_post, $name_by_device, true, $extra_data['_numero_de_temporada'], 'capitulos', $value->slug);
        else{
            $category_more_url = $data_category["url"]."page/1/";
            $html_category = $templateBlogDPSCategories->programas_default($data_index_post, $name_by_device, false, 1 , $category_more_url, $value->slug);
        }

        $template_page_tmp = str_replace('{{is_actived_'.$value->slug.'}}', 'is-actived' , $template_page_tmp);

        if ($key == 0) {
            $html_category_base = $html_category;
            $template_page_base = str_replace('{{is_actived_'.$value->slug.'}}', 'is-actived' , $template_page);
        }
        
        $template_page_tmp = preg_replace('/{{is_actived_[a-zA-Z0-9_-]+}}/', '', $template_page_tmp);
        
        $template_page_tmp = str_replace('{{rtb_category_data}}', $html_category , $template_page_tmp);

        $folder_out_page_custom_tmp = $folder_out_page_custom.'/'.$value->slug;


        //SET NOMBRE DE LA CATEGORIA

        $template_page_tmp = str_replace('{{rtb_program_name}}', $categoria_name, $template_page_tmp);
        $template_page_tmp = str_replace('{{rtb_category_name}}', $value->name, $template_page_tmp);
        $template_page_tmp = str_replace('{{rtb_category_slug}}', $value->slug, $template_page_tmp);
        $template_page_tmp = str_replace('{{rtb_category_url}}', $data_category["url"], $template_page_tmp);

        $template_page_tmp = str_replace('{{rtb_category_title_seo}}', $value->name, $template_page_tmp);
        $template_page_tmp = str_replace('{{rtb_category_description_seo}}', $value->description, $template_page_tmp);
        
        //SET DESCRIPCION DE LA CATEGORIA
        $template_page_tmp = str_replace('{{rtb_category_description}}', $value->description, $template_page_tmp);



        $data_between_category_ld_json_tmp[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp.$value->slug.'/',
                                            "name"  => $value->name
                                        )
                                    );



        $template_page_tmp = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json_tmp, JSON_PRETTY_PRINT), $template_page_tmp);



        $file_out_tmp = $folder_out_page_custom_tmp.'/'.$name_by_device.'.html';

        if( !is_dir($folder_out_page_custom_tmp) ){
            wp_mkdir_p($folder_out_page_custom_tmp);
            @chmod($folder_out_page_custom_tmp, 0755);
        }

        //GENERAMOS ARCHIVO
        @file_put_contents($file_out_tmp, $template_page_tmp);
        @file_put_contents($folder_out_page_custom_tmp.'/index.html', $index_root_content);
    }

    $template_page = str_replace('{{rtb_category_data}}', $html_category_base , $template_page_base);

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_program_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);

    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);


    // $html_category = $templateBlogDPSCategories->category_ultimo_capitulo($data_index_post, $name_by_device);
    // $template_page = str_replace('{{rtb_post_last}}', $html_category , $template_page);

    // $html_category = $templateBlogDPSCategories->category_capitulos($data_index_post, $name_by_device);
    // $template_page = str_replace('{{rtb_posts}}', $html_category , $template_page);

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}

/*
//PROGRAMAS
function rtb_dps_category_id_16($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/'.$term_id.'.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    $id_page        = 4236;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {
            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];
            }
            
        }
    }

    $template_page = str_replace('{{html_content}}', $html , $template_page);
    

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}

//NOVELAS
function rtb_dps_category_id_18($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/'.$term_id.'.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    $id_page        = 4237;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {
            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];
            }
            
        }
    }

    $template_page = str_replace('{{html_content}}', $html , $template_page);
    

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}

//CAPITULOS
function rtb_dps_category_id_2986($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/'.$term_id.'.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    $id_page        = 4253;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {
            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];
            }
            
        }
    }

    $template_page = str_replace('{{html_content}}', $html , $template_page);
    

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}

//PATROCINADOS
function rtb_dps_category_id_28($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/'.$term_id.'.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);

    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }

    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    $id_page        = 89807;
    $html           = '';
    $post__not_in   = array();

    $orden_page = get_field('_dmv_orden_bloques',$id_page);

    if (isset($orden_page) && !empty($orden_page)) {
        foreach ($orden_page as $key => $bloque) {
            if ($bloque['_dmv_orden_bloques_activo']) {

                $sub_bloque = get_field($bloque['_dmv_orden_bloques_tipo'].'_'.$bloque['_dmv_orden_bloques_key'], 'option');

                $html_tmp = call_user_func('bloque_'.$bloque['_dmv_orden_bloques_tipo'], $sub_bloque , $device, $post__not_in);

                if (isset($html_tmp['post_not_in']) && count($html_tmp['post_not_in']) > 0) {
                    foreach ($html_tmp['post_not_in'] as $key2 => $id_not) {
                        $post__not_in[$id_not] = $id_not;
                    }
                }

                $html .= $html_tmp['html_item'];
            }
            
        }
    }

    $template_page = str_replace('{{html_content}}', $html , $template_page);
    

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}
*/

//PROGRAMAS PORTADAS
function rtb_dps_category_programas($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date, $post__not_in;
    global $templateBlogDPSCategories;

    //var_dump('*** PROGRAMAS ***'); // die();

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/portadas.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    $html           = '';
    $post__not_in   = array();


    $data_programs = get_fields(384);

    // var_dump($data_programs);

    $data_tmp = [];

    if (isset($data_programs['portada_programa']) && !empty($data_programs['portada_programa'])) {
        foreach ($data_programs['portada_programa'] as $key => $value) {
            if ($value['activar']) {

                $data_post = [];
                
                if( $value['programas']!=false && isset($value['programas'])){
                    foreach ($value['programas'] as $k => $post) {

                        $data_index_post_tmp = rtb_return_array_data_category( (object)$post, 'large', $site_url, $image_url,$search_url);
                        $data_post[] = $data_index_post_tmp;
                    }
                } 

                $data_tmp[$key]['title'] =  $value['titulo'];
                $data_tmp[$key]['data']  =  $data_post;

            }
        }
    }

    $html_tmp = $templateBlogDPSCategories->programs_list($data_tmp, $name_by_device);

    $template_page = str_replace('{{class_add}}', 'mobile:py-start-40 mobile:py-end-40 | desktop:py-start-64 desktop:py-end-92', $template_page);
    $template_page = str_replace('{{html_content}}', $html_tmp, $template_page);

    $template_page = str_replace('{{html_signal}}', '' , $template_page);

    

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}

function rtb_dps_category_portadas($device='desktop', $categoria=null, $extra_data=[] ){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date, $post__not_in;
    global $templateBlogDPSCategories;

    //var_dump('*** PROGRAMAS ***'); // die();

    if($categoria==null){
        return false;
    }
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = $categoria->description;
    
    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.'/'.$categoria_slug;
    $template_page          = $folder_template.'/categories/portadas.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.'/'.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);


    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 2;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;


    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    //BUSCAMOS LAS SUBCATEGORIAS
    // $categories_children = rtb_return_subcategorias($term_id);


    if(true):

        $page_adm_home_id = $extra_data['_seccion_adminstrable'];
        $block_data = get_pages( array(
            'child_of'    => $page_adm_home_id,
            'post_type'   => 'adm-sections',
            'hierarchy'   => 1, // Traer todo el árbol de descendientes
            'post_status' => 'publish', // solo páginas publicadas
            // 'sort_column' => 'menu_order', // campo por el que se ordena
            // 'sort_order'  => 'ASC',        // ASC o DESC
        ) );

        // var_dump($block_data); die();

        $orden_page = array();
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

            if(!isset($orden_page[$value->menu_order]) && empty($orden_page[$value->menu_order])):
                $orden_page[$value->menu_order]['datos_bloques'] = $datos_bloques_aux;
            else:
                $orden_page[]['datos_bloques'] = $datos_bloques_aux;
            endif;

        endforeach;

        ksort($orden_page);

        // var_dump($orden_page); die();

        $html           = '';

        $post__not_in   = array();

        $hero_image     = '';

        $html = block_html($orden_page, $device); 

        $template_page = str_replace('{{class_add}}', 'mobile:py-start-40 mobile:py-end-40 | desktop:py-start-64 desktop:py-end-92', $template_page);
        $template_page = str_replace('{{hero_image}}', $html['hero_image'] , $template_page);
        $template_page = str_replace('{{html_content}}', $html['html'] , $template_page);


        $html_tmp_live = '';
        $senal_lateral = $extra_data['_senal_de_video_lateral'];
        if($senal_lateral && $senal_lateral != 'Sin Señal Definida'){
            $video = str_replace(['ñ',' ','/'],['n','_','-'],str_replace('ñ','n',$senal_lateral));
            $html_tmp_live = $templateBlogDPSCategories->portadas_signals($video, $name_by_device);
        }

        $template_page = str_replace('{{html_signal}}', $html_tmp_live , $template_page);


        $excluir = array();

    endif;

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}


//PROGRAMAS PAGE PROGRAMA
function rtb_dps_category_page_programa($device='desktop', $categoria=null, $extra_data){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date;
    global $templateBlogDPSCategories;
    global $post__not_in;

    if($categoria==null){
        return false;
    }
    
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = esc_html($categoria->description);

    // $category_parent      = get_category($categoria->parent );
    // $category_slug_parent = '/'.$category_parent->slug;
    $category_slug_parent = get_post_parent_categories($term_id);

    $post__not_in           = array();


    $folder_out_page_custom = $folder_out_page.$category_slug_parent;
    $template_page          = $folder_template.'/categories/page-programa.html';
    $template_page          = @file_get_contents($template_page);
    $template_page_sub      = $template_page;       

    $array_parent_category  = array(); 

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    $folder_includes_menus = $folder_template.'/sections/generated/menus';
    if( !is_dir($folder_includes_menus) ){
        wp_mkdir_p($folder_includes_menus);
        @chmod($folder_includes_menus, 0755);
    }

    $data_between_category_ld_json  = array();
    $name_site_tmp                  = 'https://www.chilevision.cl/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 1,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $name_site_tmp = $name_site_tmp.'programas/';

    $data_between_category_ld_json[] = array(
                                            "@type"     => "ListItem", 
                                            "position"  => 2,
                                            "item"=> array(
                                                "@id"   => $name_site_tmp,
                                                "name"  => "Inicio"
                                            )
                                        );

    $count_list = 3;

    if(is_array($array_parent_category) && count($array_parent_category)>0){
        foreach (array_reverse($array_parent_category) as $key => $data_cat) {
    
            $name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';
    
            $data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
            $data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);                   
    
            $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $data_name_tmp
                                        )
                                    );
        }
    }


    $name_site_tmp = $name_site_tmp.$categoria_slug.'/'; 

    $portada_url_name = $categoria_name;
    $portada_url_name = $portada_url_name;

    $data_between_category_ld_json[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list++,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp,
                                            "name"  => $portada_url_name
                                        )
                                    );

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);



    //IMAGEN PRICIPAL
    $imagen_portada = '';

    if (isset($extra_data['_programa_imagen_full_screen']['url']) && !empty($extra_data['_programa_imagen_full_screen']['url'])) {
        $imagen_post = wp_make_link_relative($extra_data['_programa_imagen_full_screen']['url']); 
        $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );  
        
        $upload_dir = wp_upload_dir();
        $filepath = $upload_dir['basedir'] . $imagen_post.'.webp';
        $filepath = str_replace('//','/',$filepath);
        if(file_exists($filepath)){
            $imagen_post = $imagen_post.'.webp';
        }

        $imagen_portada = $image_url.$imagen_post;  
    }

    if (!empty($imagen_portada)) {
        $html_imagen = '<div
                          class="the-section__media | the-section-media | mobile:-my-start-24 | desktop:-my-start-52"
                        >
                          <picture class="the-section__picture">
                            <source
                              srcset="'.$imagen_portada.'"
                              media="(max-width: 767px)"
                            >
                            <img
                              loading="lazy"
                              src="'.$imagen_portada.'"
                              alt="{title}"
                              width="1440"
                              height="468"
                              class="the-section__image | u-aspect-ratio"
                              style="--mobile-aspect-ratio: 390/136; --desktop-aspect-ratio: 1440/468;"
                            >
                          </picture>
                        </div>';
    }

    $template_page = str_replace('{{rtb_imagen_portada}}', $html_imagen, $template_page);

    // CREACION DE MENUS
    $html_menu_portada = generar_menu_html($category_slug_parent, $extra_data, '');
    $template_page = str_replace('{{rtb_menu_portada}}', $html_menu_portada, $template_page);
    @file_put_contents($folder_includes_menus."/menu_programa_".$categoria_slug.".html",$html_menu_portada);

    // CREACION DE SECCIONES INTERNAS
    if( $extra_data!=false && isset($extra_data['_seccion_menu_programas']) && !empty($extra_data['_seccion_menu_programas']) ):
        foreach( $extra_data['_seccion_menu_programas'] as $key => $value ) {

            $data_between_category_ld_json_tmp = $data_between_category_ld_json;

            $template_page_tmp = $template_page_sub;

            $new_slug   = sanitize_title($value['titulo']);

            $html_menu_interno = generar_menu_html($category_slug_parent, $extra_data, $new_slug);

            $template_page_tmp = str_replace('{{rtb_menu_portada}}', $html_menu_interno, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_imagen_portada}}', $html_imagen, $template_page_tmp);

            $folder_out_page_custom_tmp = $folder_out_page_custom.'/'.$new_slug;

            $file_out_tmp = $folder_out_page_custom_tmp.'/'.$name_by_device.'.html';

            if( !is_dir($folder_out_page_custom_tmp) ){
                wp_mkdir_p($folder_out_page_custom_tmp);
                @chmod($folder_out_page_custom_tmp, 0755);
            }

            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 8,
                'post_status'    => 'publish',
            );

            if ($value['tipo'] == 'subcategoria' && !empty($value['subcategoria'])) {
                $args['cat'] = $value['subcategoria'];
            } 
            elseif ($value['tipo'] == 'seccion_temporada') {
                
                $tax_query = array('relation' => 'AND');

                $tax_query[] = array(
                    'taxonomy' => 'category',
                    'field'    => 'term_id',
                    'terms'    => $term_id,
                );

                if (!empty($value['seccion_temporada'])) {
                    $tax_query[] = array(
                        'taxonomy' => 'seccion_programa',
                        'field'    => 'term_id',
                        'terms'    => $value['seccion_temporada']->term_id,
                    );
                }

                if (!empty($value['temporada'])) {
                    $tax_query[] = array(
                        'taxonomy' => 'temporada',
                        'field'    => 'term_id',
                        'terms'    => $value['temporada']->term_id,
                    );
                }

                $args['tax_query'] = $tax_query;
            }
            elseif ($value['tipo'] == 'libre') {
                $html_secciones_tmp = $value['contenido'];    
            }

            if ($value['tipo'] != 'libre') {
                
                $posts_data = new WP_Query($args);
                wp_reset_postdata();

                $data_index_post = array();
                if( $posts_data!=false && isset($posts_data->posts) && is_array($posts_data->posts) ):
                    foreach( $posts_data->posts as $k => $val ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$val, 'medium', $site_url, $image_url,$search_url);
                    }
                endif; 

                $html_secciones_tmp = $templateBlogDPSCategories->program_default($data_index_post, $name_by_device, $value['titulo']);


            }

            $data_between_category_ld_json_tmp[] = array(
                                        "@type"     => "ListItem", 
                                        "position"  => $count_list,
                                        "item"=> array(
                                            "@id"   => $name_site_tmp.$new_slug.'/',
                                            "name"  => $value['titulo']
                                        )
                                    );

            $template_page_tmp = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json_tmp, JSON_PRETTY_PRINT), $template_page_tmp);

            $template_page_tmp = str_replace('{{rtb_category_name}}', $categoria_name, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_slug_parent}}', $category_slug_parent.$new_slug.'/', $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_description}}', $category_description, $template_page_tmp);

            $template_page_tmp = str_replace('{{rtb_category_principal}}', '', $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_content}}', $html_secciones_tmp, $template_page_tmp);


            $template_page_tmp = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page_tmp);

            $template_page_tmp = str_replace('{{rtb_category_url}}', $category_slug_parent.$new_slug.'/', $template_page_tmp);

            $image_category         = !empty($imagen_portada) ? $imagen_portada : $site_url.'/_templates/globals/img/placeholder.png';
            $imagen_category_height = 360;
            $imagen_category_width  = 640;

            $template_page_tmp = str_replace('{{rtb_category_image}}', $image_category, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page_tmp);
            $template_page_tmp = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page_tmp);

            @file_put_contents($file_out_tmp, $template_page_tmp);
            @file_put_contents($folder_out_page_custom_tmp.'/index.html', $index_root_content);
        }
    endif;


    // NOTAS DESTACADAS
    $data_index_post = array();

    if( $extra_data!=false && isset($extra_data['_programa_nota_destacadas']) && !empty($extra_data['_programa_nota_destacadas']) ):
        foreach( $extra_data['_programa_nota_destacadas'] as $key => $value ) {
            // $post__not_in[]    = $value->ID;
            $data_index_post[] = rtb_return_array_data_post( (object)$value, 'medium', $site_url, $image_url,$search_url);
        }
    endif;

    $html_tmp = $templateBlogDPSCategories->program_principal($data_index_post, $name_by_device);

    $template_page = str_replace('{{rtb_category_principal}}', $html_tmp, $template_page);


    // SECCIONES EN EL MENU DE INICIO
    $html_secciones = '';

    if( $extra_data!=false && isset($extra_data['_seccion_inicio_programas']) && !empty($extra_data['_seccion_inicio_programas']) ):
        
        foreach( $extra_data['_seccion_inicio_programas'] as $key => $value ) {
            
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 8,
                'post_status'    => 'publish',
            );

            if ($value['tipo'] == 'subcategoria' && !empty($value['subcategoria'])) {
                $args['cat'] = $value['subcategoria']->term_id;
            } 
            elseif ($value['tipo'] == 'seccion_temporada') {
                
                $tax_query = array('relation' => 'AND');

                $tax_query[] = array(
                    'taxonomy' => 'category',
                    'field'    => 'term_id',
                    'terms'    => $term_id,
                );

                if (!empty($value['seccion_temporada'])) {
                    $tax_query[] = array(
                        'taxonomy' => 'seccion_programa',
                        'field'    => 'term_id',
                        'terms'    => $value['seccion_temporada']->term_id,
                    );
                }

                if (!empty($value['temporada'])) {
                    $tax_query[] = array(
                        'taxonomy' => 'temporada',
                        'field'    => 'term_id',
                        'terms'    => $value['temporada']->term_id,
                    );
                }

                $args['tax_query'] = $tax_query;
            }

            $posts_data = new WP_Query($args);
            wp_reset_postdata();

            $data_index_post = array();
            if( $posts_data!=false && isset($posts_data->posts) && is_array($posts_data->posts) ):
                foreach( $posts_data->posts as $k => $val ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$val, 'large', $site_url, $image_url,$search_url);
                }
            endif; 

            // var_dump($data_index_post);


            $formato = isset($value['formato']) ? $value['formato'] : 'horizontal';
        
            if (!empty($data_index_post)) {
                switch ($formato) {
                    case 'vertical':
                        $html_secciones .= $templateBlogDPSCategories->program_vertical($data_index_post, $name_by_device, $value['titulo'], );
                        break;
                    case 'destacada':
                        $html_secciones .= $templateBlogDPSCategories->program_destacada($data_index_post, $name_by_device, $value['titulo']);
                        break;
                    case 'horizontal':
                    default:
                        $html_secciones .= $templateBlogDPSCategories->program_horizontal($data_index_post, $name_by_device, $value['titulo']);
                        break;
                }
            }
        }

        // Finalmente reemplazas en tu template principal
        $template_page = str_replace('{{rtb_category_content}}', $html_secciones, $template_page);

    endif;

    


    // //SET DATA DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    $template_page = str_replace('{{rtb_category_slug_parent}}', $category_slug_parent, $template_page);
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);

    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);

    $template_page = str_replace('{{rtb_category_url}}', $category_slug_parent, $template_page);

    $image_category         = !empty($imagen_portada) ? $imagen_portada : $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;

    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);
    
    // //SET DATA EXTRA CATEGORIA
    // $template_page = str_replace('{{rtb_programa_horario}}', $extra_data['_programa_horario'], $template_page);
    // $template_page = str_replace('{{rtb_programa_mostrar_presentador}}', $extra_data['_programa_mostrar_presentador'], $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador}}', $extra_data['_programa_presentador'], $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_biografia_presentador}}', $extra_data['_programa_presentador_biografia_presentador'], $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss}}', $extra_data['_programa_presentador_rrss'], $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_sitio_web_presentador}}', $extra_data['_programa_presentador_sitio_web_presentador'], $template_page);
    // $template_page = str_replace('{{rtb_category_url_video}}', $extra_data['_programa_url_video'], $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador}}', $extra_data['_programa_presentador'], $template_page);

    
    // $rrss_url = array(
    //     "linkedin" => "https://cl.linkedin.com/in/",
        
    //     "facebook" => "https://www.facebook.com/",
        
    //     "twitter" => "https://x.com/",
        
    //     "instagram" => "https://www.instagram.com/",
        
    //     "youtube" => "https://www.youtube.com/channel/",
        
    //     "tiktok" => "https://www.tiktok.com/"
    // );

    // $rrss_icon = array(
    //     "linkedin" => "fa-linkedin",
    //     "facebook" => "fa-facebook-f",
    //     "twitter" => "fa-x-twitter",
    //     "instagram" => "fa-instagram",
    //     "youtube" => "fa-youtube",
    //     "tiktok" => "fa-tiktok"
    // );

    // if(!empty($extra_data['_programa_presentador_rrss'])){
    //     // var_dump(($extra_data['_programa_presentador_imagen']['url']));
    //     $block_rrss = '';
    //     foreach($extra_data['_programa_presentador_rrss'] as $rrss){
    //         $block_rrss = ' <li class="author-card-list__item">
    //                             <a href="'.$rrss_url[$rrss['_programa_presentador_select_red_social']].$rrss['_programa_presentador_red_social'].'" target="_blank" class="author-card-list__icon | fa-brands '.$rrss_icon[$rrss['_programa_presentador_select_red_social']].'"></a>
    //                         </li>';

    //         $rrss_search = '{{rtb_programa_presentador_rrss_'.$rrss['_programa_presentador_select_red_social'].'}}';

    //         // var_dump($rrss_search);
    //         $template_page = str_replace($rrss_search, $block_rrss, $template_page);

    //     }
    // }


    // // var_dump($extra_data);

    // // SE REMPLAZA CON VACIO SE ALGUNA RED SOCIAL NO FUE AGREGADA
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_facebook}}', '', $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_instagram}}', '', $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_linkedin}}', '', $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_twitter}}', '', $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_tiktok}}', '', $template_page);
    // $template_page = str_replace('{{rtb_programa_presentador_rrss_youtube}}', '', $template_page);

    // $image_fondo = $site_url.'/_templates/globals/img/agricultura-favicon.png';
    // if (isset($extra_data['_programa_presentador_imagen']['url']) && !empty($extra_data['_programa_presentador_imagen']['url'])) {
    //     $image_fondo = wp_make_link_relative($extra_data['_programa_presentador_imagen']['url']); 
    //     $image_fondo = str_replace('/wp-content/uploads', '', $image_fondo );  
    //     $image_fondo = $image_url.$image_fondo;
    // }

    // $template_page = str_replace('{{rtb_programa_presentador_imagen}}', $image_fondo, $template_page);


    // $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    // if (isset($extra_data['_programa_imagen_portada']['url']) && !empty($extra_data['_programa_imagen_portada']['url'])) {
    //     $image_category = wp_make_link_relative($extra_data['_programa_imagen_portada']['url']); 
    //     $image_category = str_replace('/wp-content/uploads', '', $image_category );  
    //     $image_category = $image_url.$image_category;
    // }
    // $imagen_category_height = 360;
    // $imagen_category_width  = 640;

    // $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    // $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    // $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    // $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    // $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    // $extra= array();
    // $count_post = 5;

    // // SECCIONES DE PAGE PROGRAMA
    // $html = '';
    // $extra['slug_categoria']    = $categoria_slug;
    // $extra['programa_name']     = $categoria_name;
    
    // // EPISODIOS COMPLETOS
    // $extra['title'] = 'Episodios Completos';
    // $extra['img_programa'] = $image_category;
    // $data_index_post = get_data_index_posts($term_id, 'episodios-completos', false, 5, $site_url, $image_url);
    // // if($term_id == '63'){ var_dump($data_index_post); die();}
    // $html = $templateBlogDPSCategories->category_list($data_index_post, $name_by_device, $extra);
    // $template_page = str_replace('{{html_episodios_completos}}', $html , $template_page);

    // // MOMENTOS
    // $extra['title'] = 'Momentos';
    // $data_index_post = get_data_index_posts($term_id, 'momentos', false, 6, $site_url, $image_url);
    // // if($term_id == '63'){ var_dump($data_index_post); die();}
    // $html = $templateBlogDPSCategories->programa_momentos($data_index_post, $name_by_device, $extra);
    // $template_page = str_replace('{{html_momentos}}', $html , $template_page);

    // // NOTICIAS
    // $extra['title'] = 'Noticias';
    // $data_index_post = get_data_index_posts($term_id, 'noticias', false, $count_post, $site_url, $image_url, 'thumbnail');
    // // var_dump($data_index_post); die();
    // $html = $templateBlogDPSCategories->programa_noticias($data_index_post, $name_by_device,$extra);
    // $template_page = str_replace('{{html_noticias}}', $html , $template_page);

    // // PAGINADOR
    // $category = get_category($term_id);
    // if($count_post > 0){
    //     $t_pages = $category->count / $count_post;
    //     $t_pages = ceil($category->count / $count_post);
    // }

    // $args_page                   = array();
    // $args_page['t_pages']        = $t_pages;
    // $args_page['page']           = 1;
    // $args_page['hide_ends']      = false;
    // $args_page['hide_dots']      = false;
    // $args_page['mid_right_left'] = 3;
    // $paginate_data               = dps_getPaginate($args_page);
    $search_url = $site_url.'/'.$categoria_slug;
    $paginacion = paginador($paginate_data, $name_by_device, $search_url);
    $template_page = str_replace('{{html_paginador}}', $paginacion , $template_page);

    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'index.html', $index_root_content);


    return true;
}

//CATEGORIA - LISTA NOTAS
function rtb_dps_category_list_note($device='desktop', $categoria=null){

    global $wpdb, $folder_template,$folder_out_page,$folder_out, $site_url, $image_url, $search_url, $index_root, $_dps_category;
    global $today_date, $post__not_in;
    global $templateBlogDPSCategories;

    // var_dump($categoria);

    if($categoria==null){
        return false;
    }
    
    $t_pages              = 1;
    $term_id              = $categoria->term_id;
    $categoria_slug       = $categoria->slug;
    $categoria_name       = $categoria->name;
    $category_description = esc_html($categoria->description);

    $category_parent      = get_category($categoria->parent );
    $category_slug_parent = get_post_parent_categories($term_id);
    // $category_slug_parent = '/'.$category_parent->slug;

    $post__not_in           = array();
    $folder_out_page_custom = $folder_out_page.$category_slug_parent;
    $template_page          = $folder_template.'/categories/list.html';
    $template_page          = @file_get_contents($template_page);

    if($template_page===false){
        return false;
    }

    $index_root_content = @file_get_contents($index_root);
    if($index_root_content===false){
        return false;
    }

    $name_by_device = 'desktop';
    if(strtolower($device=='mobile')){
        $name_by_device = 'mobile';
    }

    $file_out = $folder_out_page_custom.$name_by_device.'.html';

    if( !is_dir($folder_out_page_custom) ){
        wp_mkdir_p($folder_out_page_custom);
        @chmod($folder_out_page_custom, 0755);
    }

    //SET NOMBRE DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_name}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_slug}}', $categoria_slug, $template_page);
    $template_page = str_replace('{{rtb_category_slug_parent}}', $category_slug_parent, $template_page);
    
    //SET DESCRIPCION DE LA CATEGORIA
    $template_page = str_replace('{{rtb_category_description}}', $category_description, $template_page);

    $extra_data_category = get_field('_extra_categoria','category_'.$term_id);
    $template_page = str_replace('{{rtb_programa_presentador}}', $extra_data_category['_programa_presentador'], $template_page);
    // var_dump($extra_data_category); die();


    $array_parent_category  = array();
    $id_padre               = $categoria->parent;

    while ( $id_padre != 0) {
        $categoria_padre   = get_term( absint($id_padre), $_dps_category );
        $id_padre          = $categoria_padre->parent;
        $url_padre         = $categoria_padre->slug.'/'.$url_padre;

        $array_parent_category[] = array(
                                        'name' => $categoria_padre->name, 
                                        'slug' => $categoria_padre->slug
                                    );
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

    $template_page = str_replace('{{data_between_category_ld_json}}', json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT), $template_page);

    $image_category = $site_url.'/_templates/globals/img/placeholder.png';
    $imagen_category_height = 360;
    $imagen_category_width  = 640;

    $template_page = str_replace('{{rtb_category_title_seo}}', $categoria_name, $template_page);
    $template_page = str_replace('{{rtb_category_description_seo}}', $category_description, $template_page);
    $template_page = str_replace('{{rtb_category_image}}', $image_category, $template_page);
    $template_page = str_replace('{{rtb_category_image_height}}', $imagen_category_height, $template_page);
    $template_page = str_replace('{{rtb_category_image_width}}', $imagen_category_width, $template_page);

    $titulo = mb_convert_case($categoria_name, MB_CASE_TITLE, "UTF-8");
    $template_page = str_replace('{{rtb_category_title}}', $titulo, $template_page);

    $extra= array();
    
    // SECCIONES DE PAGE PROGRAMA
    $html = '';
    
    // var_dump($post__not_in); die();
    // EPISODIOS COMPLETOS
    $extra['title'] = 'Episodios Completos';
    $extra['category_slug'] = $categoria_slug;
    $count_post = 12;
    $data_index_post = get_data_index_posts($term_id, '', false, $count_post, $site_url, $image_url, 'medium');
    $html = $templateBlogDPSCategories->category_list($data_index_post, $name_by_device, $extra);
    $template_page = str_replace('{{hero_image}}', $data_index_post[0]['imagen_src'] , $template_page);
    $template_page = str_replace('{{html_posts_category_list}}', $html , $template_page);

    // PAGINADOR
    $category = get_category($term_id);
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
    $search_url = $site_url.'/'.$categoria_slug;
    $paginacion = paginador($paginate_data, $name_by_device, $search_url);
    $template_page = str_replace('{{html_paginador}}', $paginacion , $template_page);


    //GENERAMOS ARCHIVO
    @file_put_contents($file_out, $template_page);
    @file_put_contents($folder_out_page_custom.'/index.html', $index_root_content);


    return true;
}


function generar_menu_html($categoria_slug, $extra_data, $current_slug = '') {
    // Si el current_slug está vacío, asumimos que estamos en el "Inicio"
    $is_inicio = (empty($current_slug)) ? 'is-current' : '';
    
    $html = '<a href="'.$categoria_slug.'" class="main-header-nav__permalink | '.$is_inicio.'">Inicio</a>';

    if( $extra_data != false && isset($extra_data['_seccion_menu_programas']) && !empty($extra_data['_seccion_menu_programas']) ) {
        foreach( $extra_data['_seccion_menu_programas'] as $value ) {
            $new_slug = sanitize_title($value['titulo']);
            
            // Verificamos si este ítem es el actual
            $active_class = ($current_slug === $new_slug) ? 'is-current' : '';
            
            $html .= '<a href="'.$categoria_slug.''.$new_slug.'" class="main-header-nav__permalink | '.$active_class.'">'.$value['titulo'].'</a>';
        }
    }
    return $html;
}


function block_html($orden_page, $device){

    $html = '';

    $result = array();

    $post__not_in   = array();

    $nested_status = false;

    $nested_block = '<section id="destacados-2" class="main-section" >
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