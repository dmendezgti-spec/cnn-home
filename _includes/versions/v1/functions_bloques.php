<?php 
    /*
        CONTENIDO ARCHIVO:
            -FUNCTIONS BLOQUES DINAMICOS
    */

    $excluir = array();
    // $excluir = array("entretencion", "cultura", "panoramas");

    // BLOQUE PATROCINADO
    function bloque_field_654e4ba184e18($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        ////////////////////////////////////////////////////////////////////////////

        $bloque_prefix = "_dps_bloque_p";

        $extras =  array(
            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
            'subtitulo_bloque'      => $bloque[$bloque_prefix."_subtitulo"],
            'enlace_bloque'         => $bloque[$bloque_prefix."_enlace"],
            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
            // 'logo'                  => $bloque[$bloque_prefix."_logo"],
            'margen_up'             => $margen_up,
            'margen_down'           => $margen_down,
            'margen_m_up'           => $margen_m_up,
            'margen_m_down'         => $margen_m_down
        );

        $image_logo = '';
        if (isset($bloque[$bloque_prefix.'_logo']) && !empty($bloque[$bloque_prefix.'_logo'])) {
            $image_logo = wp_make_link_relative($bloque[$bloque_prefix.'_logo']); 
            $image_logo = str_replace('/wp-content/uploads', '', $image_logo );  
            $image_logo = $image_url.$image_logo;
        }

        $extras["logo"] =  $image_logo;

        $html_items = $templateBlogHome->bloque_patrocinado($data_index_post, $device, $extras);

        return  array(
            'html_item'   => $html_items
            // 'post_not_in' => $post__not_in
        );

        ////////////////////////////////////////////////////////////////////

        

        $html_items = "";

        $data_index_post = array();

        if(is_numeric($bloque["_dps_bloque_patrocinado_post"])){
            $dps_bloque_patrocinado_post_id = $bloque["_dps_bloque_patrocinado_post"];
            
            $args = array(
                'posts_per_page' => 1,
                'post_status'    => 'publish',
                'post_type'      => 'post',
                'post__in'       => array($dps_bloque_patrocinado_post_id),
            );

            // if( count($post__not_in) > 0 )
            //     $args['post__not_in'] = $post__not_in;
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $post__not_in[]    = $value->ID;
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                }
            endif;
            
            $margen_up      = $bloque['_dps_bloque_p_margen_superior']?$bloque['_dps_bloque_p_margen_superior']:20;
            $margen_down    = $bloque['_dps_bloque_p_margen_inferior']?$bloque['_dps_bloque_p_margen_inferior']:20;
            $margen_m_up    = $bloque['_dps_bloque_p_margen_superior_mobile']?$bloque['_dps_bloque_p_margen_superior_mobile']:20;
            $margen_m_down  = $bloque['_dps_bloque_p_margen_inferior_mobile']?$bloque['_dps_bloque_p_margen_inferior_mobile']:20;

            $extras =  array(
                                'margen_up'             => $margen_up,
                                'margen_down'           => $margen_down,
                                'margen_m_up'           => $margen_m_up,
                                'margen_m_down'         => $margen_m_down,
                            );

            $html_items = $templateBlogHome->bloque_patrocinado($data_index_post, $device, $extras);

        }
        
        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE A
    function bloque_field_62c5eef4fb606($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_a";

        $data_index_post = array();
        $limit           = 4;
        $rest            = 0;
        $category        = 0;

        if(!empty($bloque[$bloque_prefix."_banner"])){
            --$limit;
        }

        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;   
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {

                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }

                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {

                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }

                    $data_index_post = array_values($data_index_post);

                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            // var_dump($posts_tmp->posts); die();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }

                }

                $data_index_post = array_values($data_index_post);

            endif; 

            // var_dump($data_index_post); die();

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'mostrar_hora'          => $bloque[$bloque_prefix."_mostrar_hora"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                            'banner'                => $bloque[$bloque_prefix."_banner"]
                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        $extras["titulo_patrocinador"] =  $bloque[$bloque_prefix.'_activar_titulo_patrocinador'];

        if($bloque[$bloque_prefix.'_activar_titulo_patrocinador']){
            $image_logo = '';
            if (isset($bloque[$bloque_prefix.'_banner_patrocinador_izq']) && !empty($bloque[$bloque_prefix.'_banner_patrocinador_izq'])) {
                $image_logo = wp_make_link_relative($bloque[$bloque_prefix.'_banner_patrocinador_izq']); 
                $image_logo = str_replace('/wp-content/uploads', '', $image_logo );  
                $image_logo = $image_url.$image_logo;
            }

            $extras["banner_izq"] =  $image_logo;
        }

        if($bloque[$bloque_prefix.'_activar_titulo_patrocinador']){
            $image_logo = '';
            if (isset($bloque[$bloque_prefix.'_banner_patrocinador_der']) && !empty($bloque[$bloque_prefix.'_banner_patrocinador_der'])) {
                $image_logo = wp_make_link_relative($bloque[$bloque_prefix.'_banner_patrocinador_der']); 
                $image_logo = str_replace('/wp-content/uploads', '', $image_logo );  
                $image_logo = $image_url.$image_logo;
            }

            $extras["banner_der"] =  $image_logo;
        }

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        $html_items = $templateBlogHome->bloque_A($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE B
    function bloque_field_656a08ea3554b($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_b";

        $data_index_post = array();
        $limit           = 3; //$bloque[$bloque_prefix."_num_notas_mostrar"];
        $rest            = 0;
        $category        = 0;

        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;   

            $extra_data_category = get_field('_extra_categoria','category_'.$category);
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }

                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post',
                    'meta_key'       => '_thumbnail_id'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }

                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
                'meta_key'       => '_thumbnail_id'
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            endif; 

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'mostrar_hora'          => $bloque[$bloque_prefix."_mostrar_hora"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],

                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        $html_items = $templateBlogHome->bloque_B($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE C
    function bloque_field_6595b9ddf2590($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_c";

        $data_index_post = array();
        $limit           = 3;
        $rest            = 0;
        $category        = 0;

        // var_dump($bloque[$bloque_prefix.'_categoria']); die();
        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;  
            $extra_data_category = get_field('_extra_categoria','category_'.$category);
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post',
                    'meta_key'       => '_thumbnail_id'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }
                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
                'meta_key'       => '_thumbnail_id'
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            endif; 

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        $html_items = $templateBlogHome->bloque_C($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE D
    function bloque_field_6596c91a6f165($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_d";

        $data_index_post = array();
        $limit           = 5;
        $rest            = 0;
        $category        = 0;

        // var_dump($bloque[$bloque_prefix.'_categoria']); die();
        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;  
            $extra_data_category = get_field('_extra_categoria','category_'.$category);
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post',
                    'meta_key'       => '_thumbnail_id'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }
                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
                'meta_key'       => '_thumbnail_id'
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                   $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            endif; 

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }
        
        $html_items = $templateBlogHome->bloque_D($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE E
    function bloque_field_65a7f784fd3da($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_e";

        $data_index_post = array();
        $limit           = 4;
        $rest            = 0;
        $category        = 0;

        if(!empty($bloque[$bloque_prefix."_banner"])){
            --$limit;
        }

        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;   
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }
                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            endif; 

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                            'banner'                => $bloque[$bloque_prefix."_banner"]
                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        $html_items = $templateBlogHome->bloque_E($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE F
    function bloque_field_65a83fcd78834($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_f";

        $data_index_post = array();
        $limit           = 8;
        $rest            = 0;
        $category        = 0;

        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;   
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }

                }
                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }
                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post'
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }

                }
                $data_index_post = array_values($data_index_post);
            endif; 

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                        );

        
        $extras["activar_ver_mas"] = $bloque[$bloque_prefix."_activar_ver_mas"];
        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        $html_items = $templateBlogHome->bloque_F($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE J
    function bloque_field_67d9957c48b5d($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $bloque_prefix = "_dps_bloque_j";

        $data_index_post = array();
        $limit           = 4;
        $rest            = 0;
        $category        = 0;

        if($bloque[$bloque_prefix."_activar_mm"] === true){
            $limit = 1;
        }

        if (isset($bloque[$bloque_prefix.'_categoria']->term_id) && !empty($bloque[$bloque_prefix.'_categoria']->term_id) ) {
            $category  = $bloque[$bloque_prefix.'_categoria']->term_id;   
        }

        if ($bloque[$bloque_prefix.'_activar_notas_manuales']) {

            if( $bloque[$bloque_prefix.'_notas']!=false && isset($bloque[$bloque_prefix.'_notas']) && !empty($bloque[$bloque_prefix.'_notas'])){
                foreach ($bloque[$bloque_prefix.'_notas'] as $key => $value) {
                    $post__not_in[]    = $value->ID;
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                }
                $data_index_post = array_values($data_index_post);
            }

            $rest = $limit - count($bloque[$bloque_prefix.'_notas']);

            if ($rest > 0 && isset($bloque[$bloque_prefix.'_completar_notas']) && $bloque[$bloque_prefix.'_completar_notas']) {
                $args = array(
                    'posts_per_page' => $rest * 2,
                    'orderby'        => 'post_date',
                    'order'          => 'DESC',
                    'post_status'    => 'publish',
                    'post_type'      => 'post'
                ); 

                if($category)
                    $args['cat'] = $category;

                if( count($post__not_in) > 0 )
                    $args['post__not_in'] = $post__not_in;

                if( isset($bloque[$bloque_prefix.'_tag'])){
                    $args['tax_query']    = array(
                                            'relation' => 'AND',
                                            array(
                                                'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                                'field'    => 'term_id',
                                                'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                                'operator' => 'IN',
                                            )
                                        );
                }
                
                // $args = agregar_exclusion_espectaculos($args);
                
                $query           = new WP_Query( $args );
                $posts_tmp       = $query;
                wp_reset_postdata();

                if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                    foreach( $posts_tmp->posts as $key => $value ) {
                        $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                        if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                                unset($data_index_post[$key]);
                        }

                        $post__not_in[]    = $value->ID;

                        // SE AGREGA DATOS DEL COLUMNISTA
                        if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                            $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                        }

                        if( count($data_index_post) >= $limit ){
                            break; // Limitar a 4 posts
                        }
                    }
                    $data_index_post = array_values($data_index_post);
                endif; 
            }

        }
        else{
            $args = array(
                'posts_per_page' => $limit * 2,
                'orderby'        => 'post_date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
                'post_type'      => 'post',
            );

            if($category)
                $args['cat'] = $category;

            if( count($post__not_in) > 0 )
                $args['post__not_in'] = $post__not_in;

            if( isset($bloque[$bloque_prefix.'_tag'])){
                $args['tax_query']    = array(
                                        'relation' => 'AND',
                                        array(
                                            'taxonomy' => 'post_tag',  // Excluir posts con ciertos tags
                                            'field'    => 'term_id',
                                            'terms'    => array($bloque[$bloque_prefix.'_tag']),
                                            'operator' => 'IN',
                                        )
                                    );
            }
            
            // $args = agregar_exclusion_espectaculos($args);
            
            $query           = new WP_Query( $args );
            $posts_tmp       = $query;
            wp_reset_postdata();

            if( $posts_tmp!=false && isset($posts_tmp->posts) && is_array($posts_tmp->posts) ):
                foreach( $posts_tmp->posts as $key => $value ) {
                    $data_index_post[] = rtb_return_array_data_post( (object)$value, 'large', $site_url, $image_url,$search_url);
                    
                    if(in_array($data_index_post[$key]['categoria_slug'], $excluir)){
                        unset($data_index_post[$key]);
                    }

                    $post__not_in[]    = $value->ID;

                    // SE AGREGA DATOS DEL COLUMNISTA
                    if($data_index_post[$key]['categoria_slug'] == 'opinion'){
                        $data_index_post[$key] = autor_columnista($value->ID, $data_index_post[$key], $image_url);
                    }

                    if( count($data_index_post) >= $limit ){
                        break; // Limitar a 4 posts
                    }
                }
                $data_index_post = array_values($data_index_post);
            endif; 

            // var_dump($data_index_post); die();

        }

        $margen_up      = $bloque[$bloque_prefix.'_margen_superior']?$bloque[$bloque_prefix.'_margen_superior']:20;
        $margen_down    = $bloque[$bloque_prefix.'_margen_inferior']?$bloque[$bloque_prefix.'_margen_inferior']:20;
        $margen_m_up    = $bloque[$bloque_prefix.'_margen_superior_mobile']?$bloque[$bloque_prefix.'_margen_superior_mobile']:20;
        $margen_m_down  = $bloque[$bloque_prefix.'_margen_inferior_mobile']?$bloque[$bloque_prefix.'_margen_inferior_mobile']:20;

        // Extraer el valor de key usando una expresión regular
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

        $extras =  array(
                            'activar_titulo_bloque' => $bloque[$bloque_prefix."_activar_titulo_bloque"],
                            'titulo_bloque'         => $bloque[$bloque_prefix."_titulo"],
                            'color_titulo'          => $bloque[$bloque_prefix."_color_titulo"],
                            'margen_up'             => $margen_up,
                            'margen_down'           => $margen_down,
                            'margen_m_up'           => $margen_m_up,
                            'margen_m_down'         => $margen_m_down,
                            'color_fondo'           => $bloque[$bloque_prefix."_color_fondo"],
                            'color_letra'           => $bloque[$bloque_prefix."_color_letra"],
                            'activar_mm'            => $bloque[$bloque_prefix."_activar_mm"],
                            'codigo_mm'             => $file,
                            'json_mm'               => $json_content
                        );

        $enlace_bloque = $bloque[$bloque_prefix."_enlace"];

        if(!empty($enlace_bloque)){
            $extras["enlace_bloque"] = $enlace_bloque;
        }

        if(!empty($bloque[$bloque_prefix.'_child_categories'])){
            // var_dump($bloque[$bloque_prefix.'_child_categories']); die();
            $extras["child_categories"] = $bloque[$bloque_prefix.'_child_categories'];
            $extras["parent_category"] = $bloque[$bloque_prefix.'_categoria']->slug;
            // var_dump($categories_tmp); die();
        }

        $html_items = $templateBlogHome->bloque_J($data_index_post, $device, $extras);

        return  array(
                        'html_item'   => $html_items, 
                        'post_not_in' => $post__not_in
                    );
    }

    // BLOQUE PUBLICIDAD
    function bloque_field_62d709526bf1d($bloque=array(), $device='desktop',$post__not_in=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        global $templateBlogHome;
        global $excluir;

        $data_index_post = array();
        $limit           = 6;
        $rest            = 0;
        $category        = 0;

        $class_banner   = $bloque['_dps_bloque_publicidad_clases_banner'];
        $margen_up      = $bloque['_dps_bloque_publicidad_margen_superior'];
        $margen_down    = $bloque['_dps_bloque_publicidad_margen_inferior'];
        $margen_m_up    = $bloque['_dps_bloque_publicidad_margen_superior_mobile'];
        $margen_m_down  = $bloque['_dps_bloque_publicidad_margen_inferior_mobile'];

        $data =  array(
                        'banner_d'          => $bloque['_dps_bloque_publicidad_script_banner'],
                        'banner_m'          => $bloque['_dps_bloque_publicidad_script_banner_mobile'],
                        'class_banner'      => $class_banner,
                        'margen_up'         => $margen_up,
                        'margen_down'       => $margen_down,
                        'margen_m_up'       => $margen_m_up,
                        'margen_m_down'     => $margen_m_down,
                    );

        $html_items = $templateBlogHome->bloque_publicidad($data, $device);

        return array(
                    'html_item'   => $html_items, 
                    'post_not_in' => null
                );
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
                $columnista_avatar = str_ireplace('https://b.eldinamo.cl/wp-content/uploads', $image_url, $columnista_avatar[0]);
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