<?php 

    /*
        CONTENIDO ARCHIVO:
        -FUNCTIONS BLOQUES DINAMICOS
    */

    $excluir = array();
    // $excluir = array("entretencion", "cultura", "panoramas");

    // BLOQUE CONTENIDO

    function construction_block($bloque=array(), $device='desktop',$post__not_in_param=[], $first_block=false){

        global $wpdb, $site_url, $image_url, $search_url, $post__not_in, $block_style;

        global $templateBlogHome;

        $post__not_in = $post__not_in_param;

        $block_style = $bloque['diseno_del_bloque'];

        $data_index_post = array();

        $limit           = !empty($bloque['numero_de_notas']) ? $bloque['numero_de_notas'] : 4;

        $rest            = 0;

        $category        = array();

        if($bloque['activar_mm'] === true){

            $limit = 1;

        }

        // var_dump($block_style); die();

        if($block_style === "1" ){

            if($limit > 4): $limit = 4; endif;

            if($bloque["activar_senal_de_video"] && $bloque["senal_de_video"] != 'Sin Señal Definida'){
                --$limit;
            }else{
                $bloque["activar_senal_de_video"] = false;
            }

        }

        if($block_style !== 'anidado'){

            $bloque['sin_notas'] = false; //elimina bug

        }

        if($block_style === 'anidado'){

            // var_dump($bloque); die();

        }

        if($block_style == "99" || $bloque['programas'] ){

            if ($bloque['categorias']!=false && isset($bloque['categorias']) && !empty($bloque['categorias'])) {

                foreach ($bloque['categorias'] as $key => $value) {

                    $img_size = size_image($device, $key);

                    $data_index_post[] = rtb_return_array_data_category( (object)$value, $img_size, $site_url, $image_url,$search_url);

                    // var_dump($data_index_post); die();

                }

            }

        } elseif($block_style !== 'anidado' || !$bloque['sin_notas'] ) {

            if (isset($bloque['categorias']) && !empty($bloque['categorias']) ) {

                foreach ($bloque['categorias'] as $key => $value) {

                    $category[]  = $value->term_id;   

                }

            };

            if (!empty($bloque['entradas_manuales'])) {

                $data_index_post = formating_data_post($bloque['entradas_manuales'], $limit, $device);

                $rest = $limit - count($bloque['entradas_manuales']);

                if ($rest > 0 ) {

                    $qdata['limit']         = $rest;

                    $qdata['category']      = $category;

                    $qdata['post__not_in']  = $post__not_in;

                    $qdata['tag']           = $tag;

                    $posts_tmp = query_wp($qdata);

                    if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) && !empty($posts_tmp->posts) ):

                        $data_index_post_aux = formating_data_post($posts_tmp->posts, $limit, $device);

                        foreach ($data_index_post_aux as $key => $value) {

                                $data_index_post[] = $value;

                        }

                    endif; 

                }

            } else {

                $qdata['limit']         = $limit;

                $qdata['category']      = $category;

                $qdata['post__not_in']  = $post__not_in;

                $qdata['tag']           = $tag;

                $posts_tmp = query_wp($qdata);

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) && !empty($posts_tmp->posts) ):

                    $data_index_post = formating_data_post($posts_tmp->posts, $limit, $device);

                endif; 

    

            }

        }

        // var_dump($data_index_post); die();

        $margen_sup_desk    = $bloque['margen_superior_desktop'] >= 0 ? 'my-start-'.$bloque['margen_superior_desktop'] : '-my-start'.$bloque['margen_superior_desktop'];
        $margen_inf_desk    = $bloque['margen_inferior_desktop'] >= 0 ? 'my-end-'.$bloque['margen_inferior_desktop']   : '-my-end'.$bloque['margen_inferior_desktop'];
        $margen_sup_mobi    = $bloque['margen_superior_mobile']  >= 0 ? 'my-start-'.$bloque['margen_superior_mobile']  : '-my-start'.$bloque['margen_superior_mobile'];
        $margen_inf_mobi    = $bloque['margen_inferior_mobile']  >= 0 ? 'my-end-'.$bloque['margen_inferior_mobile']    : '-my-end'.$bloque['margen_inferior_mobile'];

        // Imagen Titulo
        $image_titulo = '';
        if (isset($bloque['imagen_titulo']) && !empty($bloque['imagen_titulo'])) {
            $image_titulo = wp_make_link_relative($bloque['imagen_titulo']); 
            $image_titulo = str_replace('/wp-content/uploads', '', $image_titulo );  
            $image_titulo = $image_url.$image_titulo;
        }


        // Extraer el valor de key usando una expresión regular

        /*

        preg_match('/key="([^"]+)"/', $bloque[$bloque_prefix."_codigo_mm"], $matches);

        $file = $matches[1];

        $ruta_archivo = ABSPATH . 'wp-content/uploads/real_time/'.$file.'.json';

        if (file_exists($ruta_archivo)) {

            // Obtener el contenido del archivo JSON

            $json_content = file_get_contents($ruta_archivo);

            // Decodificar el contenido JSON

            $datos_json = json_decode($json_content, true);

            // var_dump($datos_json);

        }

            */

        $extras =  array(
                            'diseño_bloque'         => $block_style,

                            'activar_titulo_bloque' => $bloque['mostrar_titulo'],

                            'tipo_titulo'           => (int)$bloque['tipo_de_titulo'],

                            'titulo_bloque'         => $bloque['titulo'],

                            'color_titulo'          => $bloque['color_titulo'],

                            'imagen_titulo'         => $image_titulo,

                            'id_svg_titulo'         => $bloque['id_svg'],

                            'mostrar_cat'           => $bloque['mostrar_categoria'],

                            'mostrar_hr_fc'         => $bloque['mostrar_fecha_y_hora'],

                            'senal_en_vivo'         => $bloque["activar_senal_de_video"],

                            'banner_d'              => $bloque['script_banner'],

                            'banner_m'              => $bloque['script_banner_mobile'],

                            'margen_sup_desk'       => $margen_sup_desk,

                            'margen_inf_desk'       => $margen_inf_desk,

                            'margen_sup_mobi'       => $margen_sup_mobi,

                            'margen_inf_mobi'       => $margen_inf_mobi,

                            'color_fondo'           => $bloque['color_fondo'], 

                            'color_texto'           => $bloque['color_texto'], 

                            'color_box_post'        => $bloque['color_box_post'], 

                            'invertir_bloque'        => $bloque['invertir_bloque'], 

                            'programas'        => $bloque['programas'], 


                            'activar_destacado'     => $bloque['activar_destacado'],

                            'tipo_destacado'        => (int)$bloque['tipo_destacado'],

                            // 'activar_mm'            => $bloque[$bloque_prefix."_activar_mm"],

                            // 'codigo_mm'             => $file,

                            // 'json_mm'               => $json_content

                        );

        if(!empty($bloque['enlace_del_titulo'])){

            $extras["enlace_bloque"] = $bloque['enlace_del_titulo'];

        }

        if($bloque['ultra_width']){
            $extras["ultra_width"] = 'u-full-width';
        }

        $image_fondo_desk = '';
        if (isset($bloque['imagen_fondo_desk']) && !empty($bloque['imagen_fondo_desk'])) {
            $image_fondo_desk = wp_make_link_relative($bloque['imagen_fondo_desk']);
            $image_fondo_desk = str_replace('/wp-content/uploads', '', $image_fondo_desk['url'] );
            $image_fondo_desk = $image_url.$image_fondo_desk;
            $extras['image_fondo_desk'] = $image_fondo_desk;
        }

        $image_fondo_mob = '';
        if (isset($bloque['imagen_fondo_mob']) && !empty($bloque['imagen_fondo_mob'])) {
            $image_fondo = wp_make_link_relative($bloque['imagen_fondo_mob']);
            $image_fondo = str_replace('/wp-content/uploads', '', $image_fondo['url'] );
            $image_fondo = $image_url.$image_fondo;
            $extras['image_fondo_mob'] = $image_fondo;
        }

        if(!$bloque['activar_destacado'] && $bloque['tipo_destacado'] == 2){
        $senal = str_replace(['ñ',' ','/'],['n','_','-'],$bloque["senal_de_video"]);
        $extras["senal"] = $senal;
        }

        if(!empty($bloque['section'])){

            $extras["section"] = $bloque['section'];

        }

        if(!empty($bloque['script_banner_block'])){

            $extras["script_banner_block"] = $bloque['script_banner_block'];

        }

        if(!empty($bloque['script_banner_block_2'])){

            $extras["script_banner_block_2"] = $bloque['script_banner_block_2'];

        }

        if(!empty($bloque['child_categories'])){

            $extras["child_categories"] = $bloque['child_categories'];

            $extras["parent_category"] = $bloque['categorias']->slug;

        }

        if($block_style == 'anidado' && $bloque['incluir_lateral_mas_leidos']){

            $extras['incluir_lateral_mas_leidos'] = true;

        }

        if ($bloque['activar_destacado'] && $bloque['tipo_destacado'] == 1 ) {

            if( $bloque['entrada_destacada']!=false && isset($bloque['entrada_destacada']) && !empty($bloque['entrada_destacada'])){
                // foreach ($bloque['entrada_destacada'] as $key => $value) {
                    $post__not_in[]    = $value->ID;
                    $extras['entrada_destacada'] = formating_data_post($bloque['entrada_destacada'], 1, $device);
                    // var_dump($extras['destacada']); die();
                // }
            }
        }elseif($bloque['activar_destacado'] && $bloque['tipo_destacado'] == 2 ){
            $senal = str_replace(['ñ',' ','/'],['n','_','-'],$bloque["senal_de_video"]);
            $extras["senal_de_video_destacado"] = $senal;
        }elseif($bloque['activar_destacado'] && $bloque['tipo_destacado'] == 3 ){
            // var_dump($bloque); die();
            $extras["url_destacado"] = $bloque['url_destacado'];
        }

        if($bloque['incluir_en_bloque_anidado']){

            $extras['incluir_en_bloque_anidado'] = true;

        }

        $extras['first_block'] = $first_block;

        $image_fondo = '';
        if($device == 'desktop'):
            $image_fondo = $extras['image_fondo_desk'];
        else:
            $image_fondo = $extras['image_fondo_mob'];
        endif;

        $home_bloque_function_name = 'bloque_'.$bloque['diseno_del_bloque'];

        $html_items = $templateBlogHome->$home_bloque_function_name($data_index_post, $device, $extras);

        return  array(

                        'html_item'   => $html_items, 

                        'post_not_in' => $post__not_in,

                        'hero_image'  => $first_block && empty($image_fondo) ? $data_index_post[0]['imagen_src'] : $image_fondo

                        // 'hero_image'  => $first_block && isset($data_index_post[0]) ? $data_index_post[0]['imagen_src'] : null

                    );

    }

    // BLOQUE PUBLICIDAD

    function publicity_block($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;

        global $templateBlogHome;

        global $excluir;

        // var_dump($bloque); die();

        // $data_index_post = array();

        // $limit           = 6;

        // $rest            = 0;

        // $category        = 0;

        $margen_sup_desk    = $bloque['margen_superior_desktop'] >= 0 ? 'my-start-'.$bloque['margen_superior_desktop'] : '-my-start'.$bloque['margen_superior_desktop'];
        $margen_inf_desk    = $bloque['margen_inferior_desktop'] >= 0 ? 'my-end-'.$bloque['margen_inferior_desktop']   : '-my-end'.$bloque['margen_inferior_desktop'];
        $margen_sup_mobi    = $bloque['margen_superior_mobile']  >= 0 ? 'my-start-'.$bloque['margen_superior_mobile']  : '-my-start'.$bloque['margen_superior_mobile'];
        $margen_inf_mobi    = $bloque['margen_inferior_mobile']  >= 0 ? 'my-end-'.$bloque['margen_inferior_mobile']    : '-my-end'.$bloque['margen_inferior_mobile'];

        $data =  array(

                        'banner_d'          => $bloque['script_banner'],

                        'banner_m'          => $bloque['script_banner_mobile'],

                        'margen_sup_desk'   => $margen_sup_desk,

                        'margen_inf_desk'   => $margen_inf_desk,

                        'margen_sup_mobi'   => $margen_sup_mobi,

                        'margen_inf_mobi'   => $margen_inf_mobi,

                    );

        $html_items = $templateBlogHome->bloque_publicidad($data, $device);

        return array(

                    'html_item'   => $html_items, 

                    'post_not_in' => null

                );

    }

    function query_wp($qdata = array()){

        if(empty($qdata))

            return false;

        $args = array(

                    'posts_per_page' => $qdata['limit'],

                    'orderby'        => 'post_date',

                    'order'          => 'DESC',

                    'post_status'    => 'publish',

                    'post_type'      => 'post'

                ); 

        if($qdata['category'])

            $args['cat'] = $qdata['category'];

        if(isset($qdata['post__not_in']) && count($qdata['post__not_in']) > 0 )

            $args['post__not_in'] = $qdata['post__not_in'];

        if(isset($qdata['tag'])){

            $args['tax_query']    = array(

                                    'relation' => 'AND',

                                    array(

                                        'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags

                                        'field'    => 'term_id',

                                        'terms'    => array($qdata['tag']),

                                        'operator' => 'IN',

                                    )

                                );

        }

        

        $query           = new WP_Query( $args );

        wp_reset_postdata();

        return $query;

    }

    function formating_data_post($posts_tmp, $limit, $device){

        global $wpdb, $site_url, $image_url, $search_url;

        global $excluir, $post__not_in;

        // var_dump($posts_tmp); die();

        foreach( $posts_tmp as $key => $value ) {

            $img_size = size_image($device, $key);

            $data_index_post[] = rtb_return_array_data_post( (object)$value, $img_size, $site_url, $image_url,$search_url);

            // var_dump($data_index_post); die();

            // $filepath = $upload_dir['basedir'] . '/' .$imagen_post.'.webp';

			// if(file_exists($filepath)){
			// 	$imagen_post = $imagen_post.'.webp';
			// }

            $time_elapsed = get_time_elapsed($data_index_post[$key]);

            $data_index_post[$key]['tiempo_publicacion'] = $time_elapsed;

            $data_index_post[$key]['post_format'] = get_post_format($value->ID);

            if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){

                    unset($data_index_post[$key]);

            }

            $post__not_in[]    = $value->ID;

            // SE AGREGA DATOS DEL COLUMNISTA

            if($data_index_post[$key]['categoria_slug'] == 'opinion'){

                $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);

            }

            if( count($data_index_post) >= $limit ){

                break; // Limitar los posts

            }

        }

        $data_index_post = array_values($data_index_post);

        return $data_index_post;

    }

    function get_time_elapsed ($post_data){

        $post_datetime_str = $post_data["fecha_post"] . " " . $post_data["hora"];

        $post_datetime = DateTime::createFromFormat('d-m-Y H:i', $post_datetime_str);

        $current_datetime = date_i18n('d-m-Y H:i');

        $current_datetime = DateTime::createFromFormat('d-m-Y H:i', $current_datetime);

        $interval = $current_datetime->diff($post_datetime);

        $elapsed_message = '';

        if($interval->d > 0){

            $time_unit = $interval->d > 1 ? ' Días' : ' Día';

            $elapsed_message = 'Publicado hace ' . $interval->d . $time_unit;

        }elseif($interval->d == 0 && $interval->h > 0){

            $time_unit = $interval->h > 1 ? ' Horas' : ' Hora';

            $elapsed_message = 'Publicado hace ' . $interval->h . $time_unit;

        }elseif($interval->d == 0 && $interval->h == 0 && $interval->i > 0){

            $time_unit = $interval->i > 1 ? ' Minutos' : ' Minuto';

            $elapsed_message = 'Publicado hace ' . $interval->i . $time_unit;

        }

        return $elapsed_message;

    }

    function size_image($device, $key) {

        global $block_style;

        $config = [
            'group_1' => [
                'styles' => ['1', '5', 'superespecial'],
                'sizes'  => [
                    'desktop' => ['medium_large', 'medium'],
                    'mobile'  => ['medium_large', 'thumbnail'],
                ],
            ],
            'group_2' => [
                'styles' => ['2', '4'],
                'sizes'  => [
                    'desktop' => ['medium'],
                    'mobile'  => ['medium'],
                ],
            ],
            'group_3' => [
                'styles' => ['3'],
                'sizes'  => [
                    'desktop' => ['large'],
                    'mobile'  => ['medium'],
                ],
            ],
            'group_4' => [
                'styles' => ['6', '7', '8', '9'],
                'sizes'  => [
                    'desktop' => ['medium_large', 'medium'],
                    'mobile'  => ['medium_large'],
                ],
            ],
        ];

        foreach ($config as $group) {

            if (!in_array($block_style, $group['styles'], true)) {
                continue;
            }

            $sizes = $group['sizes'][$device] ?? [];

            // Si hay más de un tamaño, el primero es para la primera imagen
            if (count($sizes) > 1) {
                return $key === 0 ? $sizes[0] : $sizes[1];
            }

            // Si solo hay un tamaño
            return $sizes[0] ?? 'medium';
        }

        // Fallback seguro
        return 'medium';
    }

    function autor_columnista($post_id, $data_index_post, $image_url){

        $columnista 		= wp_get_post_terms($post_id, 'columnista');

        if(!empty($columnista)){

            $columnista_name   = $columnista[0]->name;

            $columnista_slug   = $columnista[0]->slug;

            $columnista_desc   = $columnista[0]->description;

    

            $columnista_avatar = get_field('_columnista_foto', 'columnista_'.$columnista[0]->term_id); 

            $columnista_avatar = wp_get_attachment_image_src($columnista_avatar,'medium');

            if(!empty($columnista_avatar[0])){ 

                $columnista_avatar = str_ireplace('https://b.universo.cl/wp-content/uploads', $image_url, $columnista_avatar[0]);

            } else {

                $columnista_avatar = 'https://secure.gravatar.com/avatar/5799a82c2f1c90b5d7bfee4dbdb65400?s=200&d=mm&r=g';

            } 

            $data_index_post['autor']         = $columnista_name;

            $data_index_post['autor_slug']    = $columnista_slug;

            $data_index_post['autor_avatar']  = $columnista_avatar;

        } else {

            $imagen_post 	   = get_avatar_url($data_index_post['autor_id'], array('size' => 50));

            if( class_exists('acf') ) {

                $avatar_autor = get_field('_datos_usuarios', 'user_'.$data_index_post['autor_id']);

                if (isset($avatar_autor['_avatar']) && !empty($avatar_autor['_avatar'])) {

                    $imagen_post = wp_make_link_relative($avatar_autor['_avatar']); 

                    $imagen_post = str_replace('/wp-content/uploads', '', $imagen_post ); 

                    $imagen_post = $image_url.$imagen_post;  

                }

            }

            $data_index_post['autor_avatar']  = $imagen_post;

        }

        return $data_index_post;

    }

?>