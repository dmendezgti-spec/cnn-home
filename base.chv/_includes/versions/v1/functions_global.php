<?php 
    /*
        CONTENIDO ARCHIVO:
            -FUNCTIONS SUBCATEGORIAS - DATA - PAGINADOR (WORDPRESS Y PHP)
    */

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS DATA - PAGINADOR
    // *******************************************************************************************************
    // *******************************************************************************************************

    function rtb_return_subcategorias($cat_id=null){
        $sub_categorias = [];
        if($cat_id==null) return $sub_categorias;

        $args               = array();
        $args['orderby']    = 'name';
        $args['hide_empty'] = 0;
        $args['child_of']   = $cat_id;
        $term_list          = get_categories( $args );
        if($term_list!=null && is_array($term_list) && count($term_list)>0 ){
            foreach ($term_list as $key => $value) {
                $sub_categorias[] = [
                    'term_id'     => $value->term_id,
                    'name'        => $value->name,
                    'slug'        => $value->slug,
                    'description' => $value->description
                ];
            }
        }
        return $sub_categorias;
    }
    /*
        PARAMS:
            $POST (OBJECT)
            $IMAGE_SIZE (STRING)
            $SITE_URL (STRING)
            $IMAGE_URL (STRING)
        RETURN:
            ARRAY DATA POST
    */
    function rtb_return_array_data_post($post=null, $image_size='thumbnail', $site_url='', $image_url='',$domain_search="" ){


        // $folder_cats   = get_post_meta( $post->ID, '_dashboard_static_html_old_category', true );
        // $folder_date   = get_post_meta( $post->ID, '_dashboard_static_html_old_date', true );
        $post_slug        = $post->post_name;
        $post_url         = dashboard_static_html_create_url_output_format($post);
        $post_url         = $site_url.$post_url;

        $post_id          = $post->ID;
        
        $post_autor       = stripslashes(get_the_author_meta('display_name', $post->post_author));
        $post_autor_slug  = stripslashes(get_the_author_meta('user_nicename', $post->post_author));
        
        $date_post        = get_the_date('d-m-Y', $post->ID );
        $anio_post        = get_the_date('Y', $post->ID );
        // $mes_post      = get_the_date('m', $post->ID );
        $dia_post         = get_the_date('d', $post->ID );
        // $dia_post_text = get_the_date('l', $post->ID );//lunes, martes, etc
        $mes_post_text    = get_the_date('F', $post->ID );//enero, febrero, etc
        $hora_publicacion = get_the_date('H:i', $post->ID );//14:00

        $post_type        = $post->post_type; 

        

        //************************************************************************************
        //CATEGORIA PRINCIPAL
        $text_category       = '';
        $slug_category       = '';
        $categoria_principal = get_post_meta($post->ID, '_dashboard_static_html_category_url', true);
        if( is_numeric($categoria_principal) && absint($categoria_principal)>0 ):
            $category_url = get_category( absint($categoria_principal) );
            if( $category_url==null ):
                $categoria_principal = 1;//SIN CATEGORIA
                $category_url        = get_category( absint($categoria_principal) );
            endif;

            $text_category=stripslashes($category_url->name);
            $slug_category=$category_url->slug;
        endif;

        $extra_data_category = get_field('_extra_categoria','category_'.$categoria_principal);
		$color_categoria = !empty($extra_data_category['color_categoria']) ? $extra_data_category['color_categoria'] : '#fada38';

        // SLUG CATEGORIAS ANIDADAS
        $parent_categories = get_post_parent_categories($categoria_principal);

        //************************************************************************************

        

        //************************************************************************************
        //CATEGORIAS HIJAS
        $text_categoria_hija = '';
        $args                = array();
        $args['fields']      = 'names';
        $args['orderby']     = 'names';
        $args['hide_empty']  = 1;
        $args['child_of']    = $categoria_principal;
        $term_list = wp_get_object_terms( $post->ID, 'category', $args );
        if(is_array($term_list) && count($term_list)>0 ):
            $text_categoria_hija = @implode(' / ', $term_list);
        endif;
        //************************************************************************************


        //************************************************************************************
        switch ($slug_category) {
            case 'futuro360':
                $post_futuro360_url_post = get_post_meta($post->ID, 'post_futuro360_url_post', true );
                if(!empty($post_futuro360_url_post))
                    $post_url = $post_futuro360_url_post;
                break;
            
            default:
                # code...
                break;
        }
        //************************************************************************************


        $thumbID     = get_post_thumbnail_id( $post->ID );
        $imagen_post = wp_get_attachment_image_src( $thumbID, $image_size ); // Sustituir por thumbnail, medium, large o full
        if($imagen_post==false){
            $imagen_post        = wp_get_attachment_image_src( $thumbID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
        }

        if( $imagen_post!=false ){
            $imagen_post = wp_make_link_relative($imagen_post[0]);

            $root       = ABSPATH;
            $filepath = $root . $imagen_post.'.webp';
            $filepath = str_replace('//','/',$filepath);
			if(file_exists($filepath)){
                // var_dump($filepath); die();
				$imagen_post = $imagen_post.'.webp';
			}


            if(strtolower($site_url)!=strtolower($image_url) )
                $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );
            
            $imagen_post = $image_url.$imagen_post;
        }
        else{
            $imagen_post = $site_url.'/_templates/globals/img/placeholder.png';
        }

        // $post_autor    = str_replace(array('$', '\''), array('\$', '"'), $post_autor );
        // $text_category = str_replace(array('$', '\''), array('\$', '"'), $text_category );
        // $post_excerpt  = str_replace(array('$', '\''), array('\$', '"'), $post->post_excerpt );
        $post_excerpt  = stripslashes($post->post_excerpt);

        $post_url = str_replace("/cnnopinion/",'/opinion/',$post_url);

        //SETEO POR DEFECTO
        $tag_primario_name = $text_category;
        $tag_primario_url  = $site_url.'/'.$slug_category."/";
        //FIN SETEO POR DEFECTO

        if( class_exists('acf') ) {
            
            $tag_primario_field = get_field('post_tag_primario',$post_id);

            $tag_primario_name = $tag_primario_field ? ucfirst($tag_primario_field->name) : $tag_primario_name;

            $tag_primario_url  = $tag_primario_field ? rtb_tag_url($tag_primario_field->slug,$domain_search) : $tag_primario_url;
            
        }

        $today_date = date_i18n("d-m-Y");

        //SI EL POST ES DEL DIA, MOSTRAMOS LA HORA
        $fecha_o_hora_txt = $hora_publicacion;

        //SI EL POST ES DE OTRO DIA, MOSTRAMOS LA FECHA
        if($today_date!=$date_post){
            $fecha_o_hora_txt = $date_post;
        }

        //OBTENEMOS EL FORMATO DEL POST

        $post_format = get_post_format($post_id);

        if(!$post_format){
            $post_format = "standard";
        }

        $post_title = $post->post_title;

        $post_title = strip_tags($post_title);

        $data_index_post=array(
                'post_id'          => $post_id,
                'url'              => $post_url,
                'titulo'           => $post_title,
                'imagen_src'       => $imagen_post,
                'extracto'         => $post_excerpt,
                'categoria'        => $text_category,
                'categoria_hijas'  => $text_categoria_hija,
                'categoria_slug'   => $slug_category,
                'categoria_url'    => $site_url.$parent_categories,
                'categoria_color'  => $color_categoria,
                // 'tag_primario'     => $tag_primario_name,
                // 'tag_primario_url' => $tag_primario_url,
                'autor_id'         => $post->post_author,
                'autor'            => $post_autor,
                'autor_slug'       => $post_autor_slug,
                'fecha'            => $dia_post.' de '.$mes_post_text.' '.$anio_post,
                'fecha_post'       => $date_post,
                'hora'             => $hora_publicacion,
                'fecha_o_hora_txt' => $fecha_o_hora_txt,
                'post_format'      => $post_format,
        );

        $is_programs = strpos($post_url, '/programas/');

        if ($is_programs !== false) {
            $post_programas_n_capitulo = get_post_meta($post_id, '_dps_numero_de_capitulo' , true);
                if(!empty($post_programas_n_capitulo))
                    $data_index_post['n_capitulo'] = $post_programas_n_capitulo;
        }

        if($post_type=="noticieros-completos"){

            $noticieros_categories = get_the_terms($post_id,"noticieros-completos_categories");

            //ESTABLECEMOS VALORES POR DEFECTO

            $data_categoria_noticiero = array(
                "name" => "&#8205;",//ES UN CARACTER INVISIBLE PARA HTML
                "slug" => "",
            );

            //FIN VALORES POR DEFECTO

            if(is_array($noticieros_categories) && count($noticieros_categories)>0){

                $main_category_noticiero = $noticieros_categories[0];

                $data_categoria_noticiero = array(
                    "name" => $main_category_noticiero->name,
                    "slug" => $main_category_noticiero->slug
                );

                
            }
            $data_index_post["data_categoria_noticiero"] = $data_categoria_noticiero;

        }

        return $data_index_post;
    }

    function rtb_return_array_data_category($post=null, $image_size='thumbnail', $site_url='', $image_url='',$domain_search="" ){

        global $_dps_category;

        $id_padre   = $post->parent;
        $url_padre  = "";

        while ( $id_padre != 0) {
            $categoria_padre   = get_term( absint($id_padre), $_dps_category );
            $id_padre          = $categoria_padre->parent;
            $url_padre         = $categoria_padre->slug.'/'.$url_padre;
        }

        $post_slug        = $post->slug;

        if (!empty($url_padre)){
            $post_url               = $site_url.'/'.$url_padre.$post_slug;
        } 
        else{
            $post_url               = $site_url.'/'.$post_slug;
        }

        if (substr($post_url, -1) !== "/") {
            $post_url = $post_url.'/'; 
        }

        $post_id          = $post->term_id;


        $imagen_post        = $site_url.'/_templates/globals/img/placeholder.png';
        // $imagen_post_v      = $site_url.'/_templates/globals/img/placeholder_v.png';
        $color              = '';
        $horario            = '';

        if( class_exists('acf') ) {

            $extra_data = get_fields('category_'.$post->term_id);

            // var_dump($extra_data);

            if (isset($extra_data['_programa_imagen_landscape']['sizes'][$image_size]) && !empty($extra_data['_programa_imagen_landscape']['sizes'][$image_size])) {
                $imagen_post = wp_make_link_relative($extra_data['_programa_imagen_landscape']['sizes'][$image_size]); 
                $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );  
                
                // $root       = ABSPATH;
                $upload_dir = wp_upload_dir();
                $filepath = $upload_dir['basedir'] . $imagen_post.'.webp';
                $filepath = str_replace('//','/',$filepath);
                if(file_exists($filepath)){
                    // var_dump($filepath); die();
                    $imagen_post = $imagen_post.'.webp';
                }

                $extra_data['_programa_imagen_landscape'] = $image_url.$imagen_post;  
            }

            if (isset($extra_data['_programa_imagen_portrait']['sizes'][$image_size]) && !empty($extra_data['_programa_imagen_portrait']['sizes'][$image_size])) {
                $imagen_post = wp_make_link_relative($extra_data['_programa_imagen_portrait']['sizes'][$image_size]); 
                $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );  
                
                // $root       = ABSPATH;
                $upload_dir = wp_upload_dir();
                $filepath = $upload_dir['basedir'] . $imagen_post.'.webp';
                $filepath = str_replace('//','/',$filepath);
                if(file_exists($filepath)){
                    // var_dump($filepath); die();
                    $imagen_post = $imagen_post.'.webp';
                }

                $extra_data['_programa_imagen_portrait'] = $image_url.$imagen_post;  
            }

            if (isset($extra_data['_programa_imagen_full_screen']['sizes'][$image_size]) && !empty($extra_data['_programa_imagen_full_screen']['sizes'][$image_size])) {
                $imagen_post = wp_make_link_relative($extra_data['_programa_imagen_full_screen']['sizes'][$image_size]); 
                $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );  
                
                // $root       = ABSPATH;
                $upload_dir = wp_upload_dir();
                $filepath = $upload_dir['basedir'] . $imagen_post.'.webp';
                $filepath = str_replace('//','/',$filepath);
                if(file_exists($filepath)){
                    // var_dump($filepath); die();
                    $imagen_post = $imagen_post.'.webp';
                }

                $extra_data['_programa_imagen_full_screen'] = $image_url.$imagen_post;  
            }

            // if (isset($extra_data['_imagen_vertical']['sizes'][$image_size]) && !empty($extra_data['_imagen_vertical']['sizes'][$image_size])) {
            //     $imagen_post_v = wp_make_link_relative($extra_data['_imagen_vertical']['sizes'][$image_size]); 
            //     $imagen_post_v = str_replace('/wp-content/uploads', '', $imagen_post_v );  
            //     $imagen_post_v = $image_url.$imagen_post_v;  
            // }

            // $color = !empty($extra_data['_color']) ? $extra_data['_color'] : '';

            // $horario = $extra_data['_horario'];
        }

        $data_index_post=array(
                'post_id'               => $post_id,
                'url'                   => $post_url,
                'titulo'                => $post->name,
                'imagen_src'            => $extra_data['_programa_imagen_landscape'],
                'imagen_portrait_src'   => $extra_data['_programa_imagen_portrait'],
                'imagen_full_src'       => $extra_data['_programa_imagen_full_screen'],
                'extracto'              => $post->description,
                'categoria'             => '',
                'categoria_hijas'       => '',
                'categoria_slug'        => '',
                'categoria_url'         => '',
                // 'tag_primario'           => $tag_primario_name,
                // 'tag_primario_url'       => $tag_primario_url,
                'autor'                 => '',
                'fecha'                 => '',
                'fecha_post'            => '',
                'hora'                  => '',
                'fecha_o_hora_txt'      => '',
                'post_format'           => '',
                'presentador'           => $extra_data['_programa_presentador'],
                'horario'               => $extra_data['_programa_horario']

        );

        return $data_index_post;
    }

    function rtb_return_array_data_category_by_category($category=null, $image_size='thumbnail', $site_url='', $image_url='',$domain_search="" ){

        global $modelTerms,$_dps_category;

        if(!is_object($category)){
            return null;
        }

        $id_padre      = $category->parent;
        $url_category  = $category->slug;

        while ( $id_padre != 0) {
            $categoria_padre   = get_term( absint($id_padre), $_dps_category );
            $id_padre          = $categoria_padre->parent;
            $url_category      = $categoria_padre->slug.'/'.$url_category;
        }

        $url_category = "/".$url_category."/";

        $data_category = (array) $category;

        $data_category["url"] = $url_category;

        return $data_category;

    }

    function rtb_search_return_array_data_category_by_category($category=null, $image_size='thumbnail', $site_url='', $image_url='',$domain_search="" ){

        global $modelTerms;

        if(!is_array($category)){
            return null;
        }

        $data_category = $category;

        $id_padre   = (int)$category["parent"];
        $url_category  = $category["slug"];

        while ( $id_padre != 0) {
            $categoria_padre   = $modelTerms->get($id_padre,null, 'category' );
            $id_padre          = $categoria_padre["parent"];
            $url_category      = $categoria_padre["slug"].'/'.$url_category;
        }

        $url_category = "/".$url_category."/";

        $data_category["url"] = $url_category;

        return $data_category;

    }

    function rtb_search_return_array_data_post($post=null, $image_size='thumbnail', $site_url='', $image_url='',$domain_search="" ){
        global $modelPosts, $modelOptions, $modelTerms;
        global $path_image_site;
        $post_slug      = $post['post_name'];
        // $post_url    = $site_url.'/'.$folder_cats.$folder_date.'/'.$post_slug.'.html';
        $post_url       = rtb_create_url_output_format( $post );
        $post_url       = $site_url.$post_url;
        $post_autor     = (string)$post['display_name'];
        $post_autor_slug = (string)$post['user_nicename'];
        $post_excerpt   = stripslashes($post['post_excerpt']);        
        
        //************************************************************************************
        //CATEGORIA PRINCIPAL
        $text_category     = '';
        $slug_category     = '';
        $categoria_principal = $modelPosts->get_post_meta($post['ID'], '_dashboard_static_html_category_url' );
        if( is_numeric($categoria_principal) && abs($categoria_principal)>0 ):
            $category_url = $modelTerms->get( abs($categoria_principal), null, 'category' );
            if( $category_url==false ):
                $categoria_principal = 1;//SIN CATEGORIA
                $category_url        = $modelTerms->get( abs($categoria_principal), null, 'category' );
            endif;

            $text_category=$category_url['name'];
            $slug_category=$category_url['slug'];
        endif;

        $color_categoria = $modelTerms->get_term_meta($categoria_principal, '_extra_categoria_color_categoria');
		$color_categoria = !empty($color_categoria) ? $color_categoria : '#fada38';

        //************************************************************************************


        //************************************************************************************
        //CATEGORIAS HIJAS
        $text_categoria_hija = '';
        $term_list = $modelTerms->term_post(1, $post['ID'], 'category', $categoria_principal );
        if(is_array($term_list) && count($term_list)>0 ):
            $text_categoria_hija = stripslashes($term_list['name']);
        endif;
        //************************************************************************************


        //************************************************************************************
        //POST TYPE
        $datos_extras = [];
        if( !empty($post['post_type']) ){
            switch ($post['post_type']) {
                case 'chilecheck':

                    $categorias_post_type = $modelTerms->term_post(1,  $post['ID'], 'chilecheck_categories' );
                    if( $categorias_post_type!=false && is_array($categorias_post_type) ):
                        $datos_extras['veredicto'] = stripslashes($categorias_post_type['name']);
                    endif;
                    
                    break;
                default:
                    # code...
                    break;
            }
        }
        //************************************************************************************

        //************************************************************************************

        $is_programs = strpos($post_url, '/programas/');

        if ($is_programs !== false) {
            $post_programas_n_capitulo = $modelPosts->get_post_meta($post['ID'], '_dps_numero_de_capitulo' );
                if(!empty($post_programas_n_capitulo))
                    $datos_extras['n_capitulo'] = $post_programas_n_capitulo;
        }
        //************************************************************************************


        // OBTENEMOS IMAGEN
        $thumbID     = $modelPosts->get_post_meta( $post['ID'], '_thumbnail_id' );
        $imagen_post = $site_url.'/_templates/globals/img/placeholder.png';
        if($thumbID!==false){

            $imagen_post_aux = $modelPosts->get_post_meta( $thumbID, '_wp_attachment_metadata' );
            $imagen_post_aux = unserialize($imagen_post_aux);

            if(is_array($imagen_post_aux) && isset($imagen_post_aux['sizes']) && is_array($imagen_post_aux['sizes'])){

                $basename_image = pathinfo($imagen_post_aux["file"], PATHINFO_BASENAME );
                $imagen_post    = $basename_image;
                $imagen_post    = $imagen_post_aux['sizes']['thumbnail']['file'];

                if($key<=0){
                    if( isset($imagen_post_aux['sizes'][$image_size]) ){
                        $imagen_post = $imagen_post_aux['sizes'][$image_size]['file'];
                    }
                    else{
                        $imagen_post = $basename_image;
                    }
                }

                $imagen_post = str_replace( $basename_image, $imagen_post, $imagen_post_aux["file"]);
                $imagen_post = $image_url.'/'.$path_image_site.$imagen_post;
            }
        }

        $post_url = str_replace("/cnnopinion/",'/opinion/',$post_url);

        //OBTENEMOS EL FORMATO DEL POST

        $post_format = $modelPosts->getPostFormat($post['ID']);

        if(!$post_format){
            $post_format = "standard";
        }

        //SETEO POR DEFECTO
        // $tag_primario_name = $text_category;
        // $tag_primario_url  = $site_url.'/'.$slug_category."/";
        //FIN SETEO POR DEFECTO
            
        $tag_primario_field = $modelPosts->get_post_meta($post['ID'], 'post_tag_primario' );//get_field('post_tag_primario',$post_id);

        if($tag_primario_field){

            $tag_primario = $modelTerms->get( abs((int)$tag_primario_field), null, 'post_tag' );

            if( $tag_primario!==false ):
                $tag_primario_name = $tag_primario['name'];
                $tag_primario_url  = rtb_tag_url($tag_primario['slug'],$domain_search);
            endif;
        }
            

        //FIN OBTENEMOS TAG PRIMARIO


        $post_title = $post['post_title'];

        $post_title = strip_tags($post_title);

        $datos_post=array(
            'id'              => (int)$post['ID'],
            'url'             => $post_url,
            'titulo'          => $post_title,
            'imagen_src'      => $imagen_post,
            'extracto'        => $post_excerpt,
            'categoria'       => $text_category,
            'categoria_slug'  => $slug_category,
            'categoria_hijas' => $text_categoria_hija,
            'categoria_url'   => $site_url.'/'.$slug_category."/",
            'categoria_color' => $color_categoria,
            // 'tag_primario'     => $tag_primario_name,
            // 'tag_primario_url' => $tag_primario_url,
            'autor'           => $post_autor,
            'autor_slug'      => $post_autor_slug,
            'fecha_post'      => $post['post_date_date'],
            'fecha'           => $post['post_date_f'],
            'hora'            => $post['post_date_hora'],
            'post_format'     => $post_format,
            'datos_extras'    => $datos_extras
        );



        return $datos_post;
    }

    function rtb_custom_pagination($t_pages = 1, $page_range = 5, $paged=1, $domain_search=null) {
        if (empty($page_range) or $page_range< 3 ) {
            $page_range = 5;
        }

        if (empty($paged)) {
            $paged = 1;
        }
        if( empty($t_pages) ) {
            $t_pages = 1;
        }

        // if(!isset($domain_search) or empty($domain_search) or !filter_var($domain_search, FILTER_VALIDATE_URL)){
        //     // $domain_search= site_url();
        //     $domain_search = get_pagenum_link(1);
        // }


        $html_list = '';
        if($t_pages<=$page_range){

            $page_prev = $paged-1;
            $page_next = $paged+1;

            if($page_prev<1)
                $page_prev = 1;

            if($page_next>$t_pages)
                $page_next = $t_pages;

            $domain_search_tmp = add_query_arg('page', 1, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Primero</a>';

            $domain_search_tmp = add_query_arg('page', $page_prev, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button new-pagination__button--secondary">Anterior</a>';

            $domain_search_tmp = add_query_arg('page', $page_next, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button new-pagination__button--secondary">Siguiente</a>';

            $domain_search_tmp = add_query_arg('page', $t_pages, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Último</a>';

        }
        else{
            // DETERMINA EL RANGO DE DESLIZAMIENTO, CENTRADO ALREDEDOR DE LA PÁGINA ACTUAL.
            $num_adjacents = (int)floor(($page_range - 3) / 2);
            if ($paged + $num_adjacents > $t_pages) {
                $item_start = $t_pages - $page_range + 2;
            } else {
                $item_start = $paged - $num_adjacents;
            }

            if ($item_start < 2) 
                $item_start = 2;

            $item_end = $item_start + $page_range - 3;

            if ($item_end >= $t_pages) 
                $item_end = $t_pages - 1;



            $page_prev = $paged-1;
            $page_next = $paged+1;

            if($page_prev<1)
                $page_prev = 1;

            if($page_next>$t_pages)
                $page_next = $t_pages;

            $domain_search_tmp = add_query_arg('page', 1, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Primero</a>';

            $domain_search_tmp = add_query_arg('page', $page_prev, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button new-pagination__button--secondary">Anterior</a>';

            $domain_search_tmp = add_query_arg('page', $page_next, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button new-pagination__button--secondary">Siguiente</a>';

            $domain_search_tmp = add_query_arg('page', $t_pages, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Último</a>';

        }

        if( $t_pages<=1 ){
            $html_list = '';
        }

        $html = '<div class="new-pagination">
                    <div class="new-pagination__left">Página '.$paged.' de '.$t_pages.'</div>
                    <div class="new-pagination__right">
                        '.$html_list.'
                    </div>
                </div>';

        return $html;
    }

    function rtb_custom_pagination_2($t_pages = 1, $page_range = 5, $paged=1, $domain_search=null) {
        if (empty($page_range) or $page_range< 3 ) {
            $page_range = 5;
        }

        if (empty($paged)) {
            $paged = 1;
        }
        if( empty($t_pages) ) {
            $t_pages = 1;
        }

        // if(!isset($domain_search) or empty($domain_search) or !filter_var($domain_search, FILTER_VALIDATE_URL)){
        //     // $domain_search= site_url();
        //     $domain_search = get_pagenum_link(1);
        // }


        $html_list = '';
        if($t_pages<=$page_range){
            
            $page_prev = $paged-1;
            $page_next = $paged+1;

            if($page_prev<1)
                $page_prev = 1;

            if($page_next>$t_pages)
                $page_next = $t_pages;

            $domain_search_tmp = rtb_add_query_arg('page', 1, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL
            // $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Primero</a>';

            $domain_search_tmp = rtb_add_query_arg('page', $page_prev, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL

            if ($paged != 1)
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="main-pagination-buttons__item">
              <i class="main-pagination-buttons__icon | fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>';

            // $html_list         .= '<span class="d-the-pagination__item is-active">Página '.$paged.' de '.$t_pages.'</span>';

            $domain_search_tmp = rtb_add_query_arg('page', $page_next, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL

            if ($paged != $t_pages)
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="the-pagination__item the-pagination__item--arrow"> > </a>';

            $domain_search_tmp = rtb_add_query_arg('page', $t_pages, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL
            // $html_list         .= '<a href="'.$domain_search_tmp.'" class="new-pagination__button">Último</a>';
            
        }
        else{
            // DETERMINA EL RANGO DE DESLIZAMIENTO, CENTRADO ALREDEDOR DE LA PÁGINA ACTUAL.
            $num_adjacents = (int)floor(($page_range - 3) / 2);
            if ($paged + $num_adjacents > $t_pages) {
                $item_start = $t_pages - $page_range + 2;
            } else {
                $item_start = $paged - $num_adjacents;
            }

            if ($item_start < 2) 
                $item_start = 2;

            $item_end = $item_start + $page_range - 3;

            if ($item_end >= $t_pages) 
                $item_end = $t_pages - 1;

            
            $page_prev = $paged-1;
            $page_next = $paged+1;

            if($page_prev<1)
                $page_prev = 1;

            if($page_next>$t_pages)
                $page_next = $t_pages;

            $domain_search_tmp = rtb_add_query_arg('page', 1, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL
            // $html_list         .= '<a href="'.$domain_search_tmp.'" class="live-pagination__item">Primero</a>';

            $domain_search_tmp = rtb_add_query_arg('page', $page_prev, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL

            if ($paged != 1) 
            $html_list         .= '<a href="'.$domain_search_tmp.'" class="main-pagination-buttons__item">
              <i class="main-pagination-buttons__icon | fa-solid fa-arrow-left" aria-hidden="true"></i>
            </a>';

            // $html_list         .= '<a href="#" class="d-the-pagination__item is-active">'.$paged.'</a>';

            $domain_search_tmp = rtb_add_query_arg('page', $page_next, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL

            if ($paged != $t_pages)
                $html_list         .= '<a href="'.$domain_search_tmp.'" class="the-pagination__item the-pagination__item--arrow"> > </a>';

            $domain_search_tmp = rtb_add_query_arg('page', $t_pages, $domain_search );
            // AGREGADA PARA DEJAR URL CON BARRA (EJEMPLO category/pais)
            $domain_search_tmp = str_replace(['?','&','='], '/', $domain_search_tmp).'/';//AGREGADA BARRA AL FINAL
            // $html_list         .= '<a href="'.$domain_search_tmp.'" class="live-pagination__item">Último</a>';

        }

        if( $t_pages<=1 ){
            $html_list = '';
        }

        $html = '<div class="the-pagination | mobile:margin-block-20 | desktop:margin-block-44">
                    '.$html_list.'
                </div>';

        return $html;
    }

    function paginador($data='', $device='desktop', $url=''){
        ob_start();
        if($device=='desktop' && isset($data['pages']) && count($data['pages'])>0 ): ?>

            <div class="the-pagination">
                
                <a href="<?php echo $url.'/page/'.((int)$data['current']-1).'/'; ?>" class="the-pagination__item | the-pagination__arrow the-pagination__prev" title="Botón Página anterior"
                <?php if(!$data['prev_nav']): ?> data-status="disabled" <?php endif; ?>>
                    <svg
                      alt="Anterior"
                      aria-hidden="true"
                      class="the-pagination__icon | u-img"
                      height="22"
                      style="--width: 1.375rem;"
                      width="22"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#icon-arrow-left"></use>
                    </svg>
                </a>

                <?php foreach ($data['pages'] as $key => $value): ?>

                    <?php if( isset($value['current']) && $value['current']==true ): ?>
                        <a href="<?php echo $url.'/page/'.$value['num'].'/'; ?>" class="the-pagination__item | the-pagination__number | is-current" title="Botón Página <?php echo $value['num']; ?>" ><?php echo $value['num']; ?></a>
                    <?php elseif( isset($value['dots']) && $value['dots']==true ): ?>
                        <a class="the-pagination__item | the-pagination__number | mobile:hide" title="Página intermedias"><?php echo $value['num']; ?></a>
                    <?php else: ?>
                        <a href="<?php echo $url.'/page/'.$value['num'].'/'; ?>" class="the-pagination__item | the-pagination__number" title="Botón Página <?php echo $value['num']; ?>"><?php echo $value['num']; ?></a>
                    <?php endif; ?>

                <?php endforeach; ?>


                <a href="<?php echo $url.'/page/'.((int)$data['current']+1).'/'; ?>" class="the-pagination__item | the-pagination__arrow the-pagination__next" title="Botón Página siguiente"
                <?php if(!$data['next_nav']): ?> data-status="disabled" <?php endif; ?>>
                    <svg
                      alt="Anterior"
                      aria-hidden="true"
                      class="the-pagination__icon | u-img"
                      height="22"
                      style="--width: 1.375rem;"
                      width="22"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#icon-arrow-right"></use>
                    </svg>
                </a>
                
            </div>
            
        <?php elseif($device=='mobile' && isset($data['pages']) && count($data['pages'])>0 ): ?>


            <div class="the-pagination">
                
                <a href="<?php echo $url.'/page/'.((int)$data['current']-1).'/'; ?>" class="the-pagination__item | the-pagination__arrow the-pagination__prev" title="Botón Página anterior"
                <?php if(!$data['prev_nav']): ?> data-status="disabled" <?php endif; ?>>
                    <svg
                      alt="Anterior"
                      aria-hidden="true"
                      class="the-pagination__icon | u-img"
                      height="22"
                      style="--width: 1.375rem;"
                      width="22"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#icon-arrow-left"></use>
                    </svg>
                </a>

                <?php foreach ($data['pages'] as $key => $value): ?>

                    <?php if( isset($value['current']) && $value['current']==true ): ?>
                        <a href="<?php echo $url.'/page/'.$value['num'].'/'; ?>" class="the-pagination__item | the-pagination__number | is-current" title="Botón Página <?php echo $value['num']; ?>" ><?php echo $value['num']; ?></a>
                    <?php elseif( isset($value['dots']) && $value['dots']==true ): ?>
                        <a class="the-pagination__item | the-pagination__number | mobile:hide" title="Página intermedias"><?php echo $value['num']; ?></a>
                    <?php else: ?>
                        <a href="<?php echo $url.'/page/'.$value['num'].'/'; ?>" class="the-pagination__item | the-pagination__number" title="Botón Página <?php echo $value['num']; ?>"><?php echo $value['num']; ?></a>
                    <?php endif; ?>

                <?php endforeach; ?>


                <a href="<?php echo $url.'/page/'.((int)$data['current']+1).'/'; ?>" class="the-pagination__item | the-pagination__arrow the-pagination__next" title="Botón Página siguiente"
                <?php if(!$data['next_nav']): ?> data-status="disabled" <?php endif; ?>>
                    <svg
                      alt="Anterior"
                      aria-hidden="true"
                      class="the-pagination__icon | u-img"
                      height="22"
                      style="--width: 1.375rem;"
                      width="22"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#icon-arrow-right"></use>
                    </svg>
                </a>
                
            </div>

        <?php
        endif;
        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }

    function rtb_create_url_output_format($post=null){
        global $modelPosts, $modelOptions, $modelTerms;
        $_tags_avaible_permalink = [
            '%year%',
            '%monthnum%',
            '%day%',
            '%postname%',
            '%post_id%',
            '%category%'
        ];
        $permalink = $modelOptions->getValue( 'dashboard_static_html_url_output_format', '' );
        $category  = '';

        if (is_numeric($post)){
            $post = get_post( $post );
        }
        else if( is_array($post)){
            $post = (object)$post;
        }
        else if(empty($post)){
            return false;
        }

        if(empty($permalink)){
            $category  = $modelPosts->get_post_meta($post->ID, '_dashboard_static_html_old_category');
            $date      = $modelPosts->get_post_meta($post->ID, '_dashboard_static_html_old_date');
            $post_name = $post->post_name;
            $permalink = '/'.$category.$date.'/'.$post_name.'.html';
            return $permalink;
        }

        $fecha_post = strtotime($post->post_date);
        $fecha_post = explode(" ",date('Y m d H i s', $fecha_post));
        // $fecha_post    = get_the_date('Y m d H i s', $post->ID);
        // $fecha_post    = explode(' ', $fecha_post);

        if ( strpos($permalink, '%category%') !== false ) {
            $category      = $modelPosts->get_post_meta($post->ID, '_dashboard_static_html_old_category');
            $category_last = substr($category, -1);
            if($category_last=='/')
                $category = substr($category, 0,-1);
        }

        $rewritereplace = [
            $fecha_post[0],
            $fecha_post[1],
            $fecha_post[2],
            $post->post_name,
            $post->ID,
            $category,
        ];
        $permalink = str_replace($_tags_avaible_permalink, $rewritereplace, $permalink);

        return $permalink;
    }

    function rtb_tag_url($tag_slug,$domain_search){

        $tag_url = "";

        if($tag_slug){
            $tag_url = $domain_search."/tag/".$tag_slug."/";
        }

        return $tag_url;

    }

    function imprime($objeto){
        echo "<pre>";
        var_dump($objeto);
        echo "</pre>";

    }

    // DEVUELVE SLUG CATEGORIAS ANIDADAS
    function get_post_parent_categories($category_id) {

        // Array para almacenar los slugs de las categorías padre
        $parent_categories = array();
            
        // Obtener el ID del padre
        $parent_id = $category_id;
    
        // Recorrer hacia arriba hasta llegar a la raíz
        while ($parent_id != 0) {
            $parent_category = get_category($parent_id);
            $parent_categories[] = $parent_category->slug;
            $parent_id = $parent_category->parent;
        }
    
        // Invertir el orden de los slugs
        $parent_categories = array_reverse($parent_categories);
    
        // Construir la cadena final con slugs invertidos
        $parent_categories_str = '/' . implode('/', $parent_categories) . '/';
        
        return $parent_categories_str;
    }

    //CONSULTA POST
    function get_data_index_posts($categoria_padre, $slug_especifico='', $hijas=true, $limit='', $site_url='', $image_url='', $image_size){

        global $post__not_in;

        if($hijas){

            $child_categories = get_terms( array(
                'taxonomy' => 'category',
                'child_of' => $categoria_padre,
                'hide_empty' => true, // Cambia a true si solo quieres categorías con publicaciones
            ) );
        
            if(!empty($child_categories)){
                foreach ($child_categories as $key => $child_category) {
                    if($child_category->slug == $slug_especifico){
                       $categoria = $child_category->term_id;
                    }
                }

            }

        }else{
            $categoria = $categoria_padre;
        }
    
        $category_has_posts = get_category($categoria)->count > 0;

        $data_index_post = array();
    
        if ($category_has_posts) {
    
            $args = array(
                'posts_per_page' => $limit,
                'cat'            => $categoria,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post'
            );

            if($slug_especifico && $slug_especifico != 'noticias'){
                $args['tag'] = $slug_especifico;
            }

            if($slug_especifico && $slug_especifico == 'noticias'){
                $exclude_tags = array(
                    get_term_by('slug', 'podcast', 'post_tag')->term_id,
                    get_term_by('slug', 'episodios-completos', 'post_tag')->term_id,
                    get_term_by('slug', 'momentos', 'post_tag')->term_id,
                );

                $args['tag__not_in'] = $exclude_tags;
            }

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;
    
            // if($categoria_padre == 63){var_dump($args);}
    
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();
    
            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $post__not_in[]    = $value->ID;
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, $image_size, $site_url, $image_url,$search_url);
                }
            endif; 
        }

        return $data_index_post;
    }


    /**
    * Retorna la paginacion segun los parametros enviados
    * @param {array} $args Parametros con los datos minimos necesarios para paginar
    * @return {array}
    */
    if( !function_exists('dps_getPaginate') ){
        function dps_getPaginate($args=[]){

            $default = [
                't_pages'          => 1,
                'page'             => 1,
                'mid_right_left'   => 5,//cantidad de paginas a la izquierda y a la derecha de la pagina actual
                'force_page_count' => false,//agrega las paginas faltantes de un lado al otro lado, por ejemplo si esta en la pagina 2, y tenemos 5 paginas para mostrar a ambos lados, se agregan las paginas faltantes al lado derecho si corresponde despues de lapagina "7"
                'hide_ends'        => false,//oculta los extremos (primera y ultima pagina), por ejemplo si esta en paginando actualmente entre la pagina 3 - 10, y no queremos que se vea la primera y ultima pagina
                'hide_dots'        => false,//oculta los "..."
            ];
            $args = array_merge( $default, $args);

            $t_pages = (int)$args['t_pages'];
            $page    = (int)$args['page'];
            if($t_pages<=0)
                $t_pages = 1;
            
            if($page<=0)
                $page = 1;
            

            $prev_nav       = false;
            $next_nav       = false;
            $paginate       = [];
            $mid_right_left = abs($args['mid_right_left']);
            $paginate_start = $page - $mid_right_left;
            $paginate_end   = $page + $mid_right_left;

            //verificamos si no supera los limites
            if($paginate_start<=0) $paginate_start = 1;
            if($paginate_end>$t_pages) $paginate_end = $t_pages;

            if($args['force_page_count']){
                if( ($page - $mid_right_left)<=0 ){
                    $paginate_end = $paginate_end + abs($page - $mid_right_left);
                }
                if( ($page + $mid_right_left)>$t_pages ){
                    $paginate_start = $paginate_start - abs(($page + $mid_right_left) - $t_pages);
                }

                //volvemos a verificar si no supera los limites
                if($paginate_start<=0) $paginate_start = 1;
                if($paginate_end>$t_pages) $paginate_end = $t_pages;
            }

            if($paginate_start>1){
                $prev_nav   = true;

                if(!$args['hide_ends']){
                    $paginate[] = [
                        'num'     => 1,
                    ];
                }

                if(!$args['hide_dots']){
                    $paginate[] = [
                        'num'  => '...',
                        'dots' => true 
                    ];
                }
            }
            for ($i=$paginate_start; $i <=$paginate_end; $i++) { 
                $paginate[] = [
                    'num'     => $i,
                    'current' => ($i==$page)? true:false
                ];
            }
            if($paginate_end<$t_pages ){
                if(!$args['hide_dots']){
                    $paginate[] = [
                        'num'  => '...',
                        'dots' => true 
                    ];
                }
                if(!$args['hide_ends']){
                    $paginate[] = [
                        'num'     => $t_pages,
                    ];
                }
            }

            if($page>1)
                $prev_nav = true;
            if($page<$t_pages)
                $next_nav = true;

            return [
                'total_p'  => $t_pages,
                'prev_nav' => $prev_nav,
                'next_nav' => $next_nav,
                'current'  => $page,
                'pages'    => $paginate
            ];
        }
    }

    function metrics_mongo(){

        // URL del endpoint GET de tu API
        $url = "https://mongo_php.test/api.php";

        $token_api = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkRQUy1SYWRpb0FncmljdWx0dXJhIiwiaWF0IjoyMDI0MTEwNjk2MzI1ODc0MH0.9cvricvkJkgfgF_TVwyg8rkYubL_8Cdkyvq_ZvxlsDQ';

        // Inicializar cURL
        $ch = curl_init($url);

        // Configurar opciones de cURL
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Retornar la respuesta como un string
        curl_setopt($ch, CURLOPT_HTTPGET, true); // Usar el método GET
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        // Si necesitas enviar headers específicos, como un token de autorización, puedes añadirlo
        $headers = [
            "Origin: https://b.eldinamo.cl",
            "Authorization: ".$token_api,
        ];
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        // Ejecutar la solicitud
        $response = curl_exec($ch);

        // var_dump($response); die();

        if ($response === false) {
            echo "Error en cURL: " . curl_error($ch);
        } else {
            // Decodificar la respuesta JSON
            $data = json_decode($response, true);
        
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "Error al decodificar JSON: " . json_last_error_msg();
                $data = [];
            }
        }
        
        curl_close($ch);

        $post_ids = array_map(function($item) {
            return $item['post_id'];
        }, $data);

        return $post_ids;


    }

    function convertirFechaParaMySQL($fecha, $finDelDia = false) {
        $partes = explode('/', $fecha); // Separar por "/"
        if (count($partes) === 3) {
            // Reordenar a formato yyyy-mm-dd
            $fechaFormateada = sprintf('%04d-%02d-%02d', $partes[2], $partes[1], $partes[0]);
            // Si es el final del día, agregar hora máxima
            return $finDelDia ? $fechaFormateada . ' 23:59:59' : $fechaFormateada . ' 00:00:00';
        }
        return null; // formato inválido
    }

    
    function agregar_exclusion_espectaculos($args) {
        $exclusion = array(
            'taxonomy'         => 'category',
            'field'            => 'slug',
            'terms'            => array('espectaculos'),
            'operator'         => 'NOT IN',
            'include_children' => true,
        );

        if (isset($args['tax_query'])) {
            // Si ya existe tax_query, agregamos la exclusión
            if (isset($args['tax_query']['relation'])) {
                $args['tax_query'][] = $exclusion;
            } else {
                // Si tax_query existe pero no tiene 'relation'
                $args['tax_query'] = array_merge(
                    array('relation' => 'AND'),
                    $args['tax_query'],
                    array($exclusion)
                );
            }
        } else {
            // Si no existe tax_query, la creamos
            $args['tax_query'] = array(
                'relation' => 'AND',
                $exclusion
            );
        }
        return $args;
    }
    

    /*
    function agregar_exclusion_espectaculos($args) {
        $exclusion = array(
            'taxonomy'         => 'category',
            'field'            => 'slug',
            'terms'            => array('espectaculos'),
            // 'terms'            => array('politica'),
            'operator'         => 'NOT IN',
            'include_children' => true,
        );

        // Excluir posts con el postmeta _dashboard_static_html_category_url igual a 307034
        $meta_exclusion = array(
            'key'     => '_dashboard_static_html_category_url',
            // 'value'   => 24778,
            'value'   => array(307034),
            'compare' => 'NOT IN',
        );

        // tax_query
        if (isset($args['tax_query'])) {
            if (isset($args['tax_query']['relation'])) {
                $args['tax_query'][] = $exclusion;
            } else {
                $args['tax_query'] = array_merge(
                    array('relation' => 'AND'),
                    $args['tax_query'],
                    array($exclusion)
                );
            }
        } else {
            $args['tax_query'] = array(
                'relation' => 'AND',
                $exclusion
            );
        }

        // meta_query
        if (isset($args['meta_query'])) {
            if (isset($args['meta_query']['relation'])) {
                $args['meta_query'][] = $meta_exclusion;
            } else {
                $args['meta_query'] = array_merge(
                    array('relation' => 'AND'),
                    $args['meta_query'],
                    array($meta_exclusion)
                );
            }
        } else {
            $args['meta_query'] = array(
                'relation' => 'AND',
                $meta_exclusion
            );
        }

        return $args;
    }
    */

?>