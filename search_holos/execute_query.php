<?php 

    // ASIGNAMOS

    $json               = array();
    $fecha_dia          = date('d-m-Y');
    $limit              = 7;
    $paged              = 1;
    $start              = 0;
    $post_type          = 'post';
    $all_post_type      = ['post', 'eldinamo_avisos'];
    $tag                = null;
    $category           = null;
    $autor              = null;
    $search             = null;
    $text_search        = array();
    $description_search = [];
    $validat_search_cat = false;
    // $_REQUEST['autor'] = 'alex';
    // var_dump($_REQUEST); die();
    if( strtolower($name_by_device)=='mobile' ){
        $limit = 7;
    }

    if(isset($_REQUEST['autor']) and !empty($_REQUEST['autor'])){
        $_REQUEST['author'] = $_REQUEST['autor'];
    }

    if(isset($_REQUEST['category']) and !empty($_REQUEST['category'])){
        $_REQUEST['categoria'] = $_REQUEST['category'];
    }

    // var_dump($_REQUEST); die();
    // RECUPERAMOS DE LA URL

    if( isset($_REQUEST['type']) and !empty($_REQUEST['type']) )
        $type = addslashes(strtolower($_REQUEST['type']));

    if( isset($_REQUEST['tag']) and !empty($_REQUEST['tag']) && strlen($_REQUEST['tag'])<=150 )
        $tag = (string)addslashes($_REQUEST['tag']);

    if( isset($_REQUEST['temas']) and !empty($_REQUEST['temas']) && strlen($_REQUEST['temas'])<=150 )
        $tag = (string)addslashes($_REQUEST['temas']);

    if( isset($_REQUEST['categoria']) and !empty($_REQUEST['categoria']) && strlen($_REQUEST['categoria'])<=150 )
        $category = (string)addslashes($_REQUEST['categoria']);
    
    if( isset($_REQUEST['author']) and !empty($_REQUEST['author']) && strlen($_REQUEST['author'])<=150 )
        $autor = (string)addslashes($_REQUEST['author']);

    if( isset($_REQUEST['columnista']) and !empty($_REQUEST['columnista']) && strlen($_REQUEST['columnista'])<=150 )
        $autor = (string)addslashes($_REQUEST['columnista']);

    if( isset($_REQUEST['page']) and is_numeric($_REQUEST['page']) and (int)$_REQUEST['page']>0 )
        $paged = (int)$_REQUEST['page'];

    if( isset($_REQUEST['s']) and !empty($_REQUEST['s']) && strlen($_REQUEST['s'])<=255 ){
        $search = $_REQUEST['s'];
        $search = str_replace("+","%2B",$search);
        $search = (string)rawurldecode(addslashes($search));
    }

    if( isset($_REQUEST['search']) and !empty($_REQUEST['search']) && strlen($_REQUEST['search'])<=255 ){
        $search = $_REQUEST['search'];
        $search = str_replace("+","%2B",$search);
        $search = (string)rawurldecode(addslashes($search));
    }

    // if( isset($_REQUEST['episodios-completos']) and !empty($_REQUEST['episodios-completos']) && strlen($_REQUEST['episodios-completos'])<=150 ){

    //     $category = (string)addslashes($_REQUEST['episodios-completos']);
    //     $tag = (string)addslashes('episodios-completos');
    //     $podcast = true;
    //     $search_aux = $search_url;
    // }

    // if( isset($_REQUEST['momentos']) and !empty($_REQUEST['momentos']) && strlen($_REQUEST['momentos'])<=150 ){

    //     $category = (string)addslashes($_REQUEST['momentos']);
    //     $tag = (string)addslashes('momentos');
    //     $podcast = true;
    //     $search_aux = $search_url;
    // }

    // var_dump($paged); die();
    //$re = '/[^A-Za-z0-9![:space:]ñÑáéíóúÁÉÍÓÚ]/m';
    //$re = '/[^A-Za-z0-9![:space:],\-ñÑáéíóúÁÉÍÓÚ]/u';
    $re = '/[^A-Za-z0-9![:space:],\-&ñÑáéíóúÁÉÍÓÚ+]/u';
    $search = preg_replace($re, '', $search);
    if(isset($_GET["internal_search"]) && $_GET["internal_search"]==1){

        unset($_REQUEST["internal_search"]);
        var_dump([
            "request" => $_REQUEST,
            "search"  => $search
        ]); 
        
        die();
    }

    // ASIGNAMOS

    $start      = ($paged-1)*$limit;
    $args_query = array();
    // AUTOR

    if($autor!=null){

        echo '<!--#set var="ProfilePage" value="author" -->';
        //EL AUTOR SE TRABAJA COMO TAXONOMIA SEPARADA EN ESTE SITIO

        if(false){

            $search_url = rtb_add_query_arg('autor', $autor, $search_url );
            $user       = $modelUsers->get(null, (string)$autor );
            if ( !empty( $user ) ) {
                $args_query['author_name'] = abs($user['ID']);
                $text_search[]             = $user['display_name'];
            }

        }

        //NECESITAMOS CREAR LA DATA DESDE EL POSTTYPE PARA EL AUTOR
        //INTERNAMENTE EXISTE UNA TAXONOMIA OCULTA QUE USA EL TITULO EN VERSION SLUG PARA VINCULAR ENTRADA A POST

        $search_url       = rtb_add_query_arg('autores', $autor, $search_url );
        $autor_taxonomy   = $modelTerms->get(null, stripslashes($autor), 'coautores' );
        

        if( !empty($autor_taxonomy) ){

            $args_query['autor'] = abs($autor_taxonomy['term_id']);

            $authors = $modelPosts->getAuthorsBySlug($autor_taxonomy['name']);
            list($nombre, $apellido) = explode(" ", $authors[0]['post_title']);
            $text_search[]          = stripslashes($authors[0]['post_title']);
            $user_email             = $modelPosts->getMeta($authors[0]['ID'], '_data_email');
            $user_image             = $modelPosts->getMeta($authors[0]['ID'], '_data_imagen');
            $user['display_name']   = stripslashes($authors[0]['post_title']);
            $user['first_name']     = stripslashes($nombre);
            $user['last_name']      = stripslashes($apellido);
            $user['user_nicename']  = $authors[0]['post_name'];
            $user['description']    = $modelPosts->getMeta($authors[0]['ID'], '_data_cargo');
            $user['facebook']       = $modelPosts->getMeta($authors[0]['ID'], '_redes_sociales_facebook');
            // $user['linkedin']       = $modelUsers->get_post_meta(abs($user['ID']), 'linkedin' );
            $user['twitter-x']      = $modelPosts->getMeta($authors[0]['ID'], '_redes_sociales_twitter');
            $user['instagram']      = $modelPosts->getMeta($authors[0]['ID'], '_redes_sociales_instagram');
            // $user['youtube']        = $modelUsers->get_post_meta(abs($user['ID']), 'youtube' );
            // se obtiene en avatar de Gravatar

            $hash = md5(strtolower(trim($user['user_email'])));
            $avatar_url = "https://www.gravatar.com/avatar/{$hash}";
            $size = 300; // Tamaño en píxeles

            $user['avatar'] = "https://www.gravatar.com/avatar/{$hash}?s={$size}";
            
            $imagen_post_aux = $modelPosts->get_post_meta( $user_image, '_wp_attachment_metadata' );
            $imagen_post_aux = unserialize($imagen_post_aux);
            $imagen_post_user = '';
            if(is_array($imagen_post_aux) && isset($imagen_post_aux['sizes']) && is_array($imagen_post_aux['sizes'])){

                $basename_image = pathinfo($imagen_post_aux["file"], PATHINFO_BASENAME );
                $imagen_post    = $basename_image;
                $imagen_post_user    = $imagen_post_aux['sizes']['medium']['file'];
                if(empty($imagen_post_user) || $imagen_post_user === null){
                    $imagen_post_user    = $imagen_post;
                }

                $imagen_post_user = str_replace( $basename_image, $imagen_post_user, $imagen_post_aux["file"]);
                $imagen_post_user = $image_url.'/'.$path_image_site.$imagen_post_user;
                $user['avatar']   = $imagen_post_user;
            }

            // if(isset($_REQUEST["abc"]) && $_REQUEST["abc"]==1){
            //     var_dump([$user,$user_image,$imagen_post_aux]);
            // }

            echo '<!--#set var="post_autor_slug" value="'.stripslashes($user['user_nicename']).'" -->';
            echo '<!--#set var="post_autor" value="'.stripslashes($user['display_name']).'" -->';
            echo '<!--#set var="post_autor_avatar" value="'.stripslashes($user['avatar']).'" -->';
            echo '<!--#set var="post_autor_desc" value="'.stripslashes($user['description']).'" -->';
            // var_dump($authors); die();
            // $data          = $modelPosts->getMeta($authors[0]['ID'], '_data');
            // $redes         = $modelPosts->getMeta($authors[0]['ID'], '_redes_sociales');
            // $sitio_web     = $modelPosts->getMeta($authors[0]['ID'], '_sitio_web');
            // var_dump($sitio_web); die();
        }

    }

    // DESHABILITADO

    if(false && $autor != null){

        echo '<!--#set var="ProfilePage" value="author" -->';
        $user       = array();
        $search_url = rtb_add_query_arg('autores', $autor, $search_url );
        $user       = $modelUsers->get(null, (string)$autor );
        

        if ( !empty( $user ) ) {

            if ($autor != 'core'){
                $args_query['author_name'] = abs($user['ID']);
            }

            $text_search[]          = $user['display_name'];
            $user_email             = $modelUsers->get_post_meta(abs($user['ID']), '_correo_electronico_externo' );
            $user_image             = $modelUsers->get_post_meta(abs($user['ID']), '_datos_usuarios__avatar' );
            $user['first_name']     = $modelUsers->get_post_meta(abs($user['ID']), 'first_name' );
            $user['last_name']      = $modelUsers->get_post_meta(abs($user['ID']), 'last_name' );
            $user['description']    = $modelUsers->get_post_meta(abs($user['ID']), 'description' );
            $user['facebook']       = $modelUsers->get_post_meta(abs($user['ID']), 'facebook' );
            $user['linkedin']       = $modelUsers->get_post_meta(abs($user['ID']), 'linkedin' );
            $user['twitter-x']      = $modelUsers->get_post_meta(abs($user['ID']), 'twitter' );
            $user['instagram']      = $modelUsers->get_post_meta(abs($user['ID']), 'instagram' );
            $user['youtube']        = $modelUsers->get_post_meta(abs($user['ID']), 'youtube' );
            // se obtiene en avatar de Gravatar

            $hash = md5(strtolower(trim($user['user_email'])));
            $avatar_url = "https://www.gravatar.com/avatar/{$hash}";
            $size = 300; // Tamaño en píxeles

            $user['avatar'] = "https://www.gravatar.com/avatar/{$hash}?s={$size}";
           

            $imagen_post_aux = $modelPosts->get_post_meta( $user_image, '_wp_attachment_metadata' );
            $imagen_post_aux = unserialize($imagen_post_aux);
            $imagen_post_user = '';
            if(is_array($imagen_post_aux) && isset($imagen_post_aux['sizes']) && is_array($imagen_post_aux['sizes'])){

                $basename_image = pathinfo($imagen_post_aux["file"], PATHINFO_BASENAME );
                $imagen_post    = $basename_image;
                $imagen_post_user    = $imagen_post_aux['sizes']['medium']['file'];
                if(empty($imagen_post_user) || $imagen_post_user === null){
                    $imagen_post_user    = $imagen_post;
                }

                $imagen_post_user = str_replace( $basename_image, $imagen_post_user, $imagen_post_aux["file"]);
                $imagen_post_user = $image_url.'/'.$path_image_site.$imagen_post_user;
                $user['avatar']   = $imagen_post_user;
            }

            echo '<!--#set var="post_autor_slug" value="'.stripslashes($user['user_nicename']).'" -->';
            echo '<!--#set var="post_autor" value="'.stripslashes($user['display_name']).'" -->';
            echo '<!--#set var="post_autor_avatar" value="'.stripslashes($user['avatar']).'" -->';
            echo '<!--#set var="post_autor_desc" value="'.stripslashes($user['description']).'" -->';
        }

    }    

    if($type!=null){

        // $type_tmp   = preg_split('/--(\d+)$/', $type, -1, PREG_SPLIT_DELIM_CAPTURE);
        // $type       = $type_tmp[0];
        // $temporada  = $type_tmp[1];
        // // $search_url                  = rtb_add_query_arg('type', $type, $search_url );
        // // $seccion_programa            = $modelTerms->get(null, (string)$type, 'seccion_programa' );
        

        // // $args_query['seccion']       = $type;
        // if ($temporada > 0) {

        //     $args_query['temporada']     = $temporada;
        //     $text_search[]               = 'Temporada '.$temporada;
        // }

        // // else

        // //     $text_search[]               = $seccion_programa['name'];
        // *** AVISOS LEGALES

        // if($type == 'avisos-legales'){

        //     $post_type      = 'eldinamo_avisos';
        //     $search_url     = rtb_add_query_arg('avisos-legales', '', $search_url );
            

        //     $categories_list_avisos = $modelTerms->all('seccion-avisos');
        //     // var_dump($categories_list_avisos); die();
        //     if (isset($_REQUEST['from']) and !empty($_REQUEST['from'])){

        //         $args_query['avisos_date_from'] = convertirFechaParaMySQL($_REQUEST['from']);
        //     }

        //     if (isset($_REQUEST['until']) and !empty($_REQUEST['until'])){

        //         $args_query['avisos_date_until'] = convertirFechaParaMySQL($_REQUEST['until'], true);
        //     }

        // }

        // var_dump($search_url); die();
    }

    // CATEGORIA

    if($category!=null){

        // $search_url    = rtb_add_query_arg('categoria', $category, $search_url );
        $search_url    = rtb_add_query_arg('', $category, $search_url );
        // var_dump($search_url); die();
        // SEGUN EL POST TYPE

        switch ($post_type) {

            

            // case 'eldinamo_avisos':

            //     $taxonomy_cat = 'seccion-avisos';
            //     $name_category = $modelTerms->get(null, (string)$category, $taxonomy_cat );
            //     // var_dump($name_category); die();
            //     break;
            default:
                # code...
                $taxonomy_cat = 'category';
                $name_category = $modelTerms->get(null, (string)$category, $taxonomy_cat );
                break;
        }

        if( !empty($name_category) ){

            $args_query['category_name'] = array( abs($name_category['term_id']) );
            if (!$type) 
                // $text_search[] = 'Categoria : '.stripslashes($name_category['name']);
                $text_search[] = stripslashes($name_category['name']);
            else
                $text_search[] = stripslashes($name_category['name']);
            $description_search[0]       = stripslashes($name_category['description']);
            //*************************************************************************************

            //SI TIENE CATEGORIAS HIJAS

            $categories_children = $modelTerms->all($taxonomy_cat, $name_category['term_id'] );
            if( $categories_children!==false && is_array($categories_children) && count($categories_children)>0 ){

                foreach ($categories_children as $key => $value) {
                    $args_query['category_name'][] = abs($value['term_id']);
                }

            }

            //*************************************************************************************

        }        

        

    }

    // BUSCADOR

    if($search!=null){
        $args_query['s'] = $search;
        $search_url      = rtb_add_query_arg('buscador', $search, $search_url );
        $text_search[]   = stripslashes($search);
    }

       

    // TAGS

    if($tag!=null){
        $search_url = rtb_add_query_arg('tags', $tag, $search_url );
        $name_tag   = $modelTerms->get(null, stripslashes($tag), 'post_tag' );
        if( !empty($name_tag) ){

            $args_query['tag'] = abs($name_tag['term_id']);
            $text_search[]     = stripslashes($name_tag['name']);
            echo '<!--#set var="title_tag" value="'.stripslashes($name_tag['name']).'" -->';
            echo '<!--#set var="description_tag" value="'.stripslashes($name_tag['description']).'" -->';
            $title_seo_tag          = $modelTerms->get_term_meta($name_tag['term_id'], '_dps_tag_titulo_seo' );
            echo '<!--#set var="title_seo_tag" value="'.stripslashes($title_seo_tag).'" -->';
            $description_seo_tag    = $modelTerms->get_term_meta($name_tag['term_id'], '_dps_tag_descripcion' );
            echo '<!--#set var="description_seo_tag" value="'.stripslashes($description_seo_tag).'" -->';
            $thumbID                = $modelTerms->get_term_meta($name_tag['term_id'], '_dps_tag_imagen' );
            $imagen_tag = $site_url.'/_templates/globals/img/logo.png';
            $imagen_tag_height = 360;
            $imagen_tag_width  = 640;
            if($thumbID!==false){

                $imagen_tag_aux = $modelPosts->get_post_meta( $thumbID, '_wp_attachment_metadata' );
                $imagen_tag_aux = unserialize($imagen_tag_aux);
                if(is_array($imagen_tag_aux) && isset($imagen_tag_aux['sizes']) && is_array($imagen_tag_aux['sizes'])){

                    $basename_image = pathinfo($imagen_tag_aux["file"], PATHINFO_BASENAME );
                    $imagen_tag        = $basename_image;
                    $imagen_tag        = $imagen_tag_aux['sizes']['thumbnail']['file'];
                    $imagen_tag_height = $imagen_tag_aux['sizes']['thumbnail']["height"];
                    $imagen_tag_width  = $imagen_tag_aux['sizes']['thumbnail']['width'];
                    if( isset($imagen_tag_aux['sizes']['medium']) ){
                        $imagen_tag = $imagen_tag_aux['sizes']['medium']['file'];
                        $imagen_tag_height = $imagen_tag_aux['sizes']['medium']['height'];
                        $imagen_tag_width = $imagen_tag_aux['sizes']['medium']['width'];
                    }

                    $imagen_tag = str_replace( $basename_image, $imagen_tag, $imagen_tag_aux["file"]);
                    $imagen_tag = $image_url.'/'.$path_image_site.$imagen_tag;
                }

            }

            echo '<!--#set var="imagen_tag" value="'.stripslashes($imagen_tag).'" -->';
            echo '<!--#set var="imagen_tag_height" value="'.$imagen_tag_height.'" -->';
            echo '<!--#set var="imagen_tag_width" value="'.$imagen_tag_width.'" -->';
            $tag_relation = $modelTerms->get_term_meta($name_tag['term_id'], '_dps_tags_relacionados' );
            $keywords_tag = '';
            if (!empty(unserialize($tag_relation))) {
                $keywords_tag = implode(',', unserialize($tag_relation));
            }

            echo '<!--#set var="keywords_tag" value="'.stripslashes($keywords_tag).'" -->';
        }

    }

    // BUSCAMOS LOS POST

    if(isset($args_query['tag']) && is_numeric($args_query['tag']))
        $post_type = $all_post_type; //AL BUSCAR POR TAG ASIGNAMOS TODOS LOS POST TYPE

    

    if (!$validat_search_cat) {

        // BUSCAMOS LOS POST

        $posts_result = $modelPosts->all( $start, $limit, $post_type, $args_query );
        $posts_found  = $modelPosts->found();
        // if($search == 'fiscal nacional'): var_dump($posts_result); die(); endif;
        // ASIGNAMOS POST

        $datos_post   = array();
        $t_found_post = 0;
        $t_pages      = 1;
        if($posts_result!==false && is_array($posts_result) ){

            $t_found_post = $posts_found;
            $t_pages      = ceil($t_found_post/$limit);
            foreach ($posts_result as $key => $post) {

                if($name_by_device=="desktop"){
                    $tmp = rtb_search_return_array_data_post($post, 'medium_large', $site_url, $image_url);
                }
                else{
                    $tmp = rtb_search_return_array_data_post($post, 'medium', $site_url, $image_url);
                }

                // if($search == 'fiscal nacional'): var_dump($post); die(); endif;
                $tmp['template'] = $modelPosts->get_post_meta($post['ID'] , '_dps_single_template'); 

                $datos_post[]=$tmp;
                if($type == 'avisos-legales'){
                    $datos_post[$key]['url'] = $site_url.'/avisos-legales/'.$post['post_name'].'/';
                }

            }

        }

    }

    // if($podcast){

    //     $text = $tag == 'episodios-completos' ? 'Episodios Completos' : 'Momentos';
    //     $search_url = rtb_add_query_arg($tag, $category, $search_aux );
    //     $text_search = array();
    //     $text_search[] = 'Búsqueda por: <h5 class="u-fs-inherit u-display-inline u-fw-700">'.stripslashes($text).' de '.stripslashes($name_category['name']).'</h5>';
    // }

    

    if($t_pages>1){

        try {

            // VARIABLE CON LA SEGMENT URL

            $search_segment_url = $search_url;
            $search_segment_url = str_replace($search_url_tmp, '', $search_segment_url);
            $search_canonical = str_replace(['?','&', '='], '/', $search_segment_url); 
            $search_canonical = str_replace(' ', '%20', $search_canonical).'/'; 
            echo '<!--#set var="search_canonical" value="'.$search_canonical.'" -->';
            $search_segment_url = str_replace(['?','&', '='], '/', $search_segment_url).'/page/'.($paged).'/';
            $search_segment_url = str_replace('+', ' ', $search_segment_url);
            echo '<!--#set var="search_segment_url" value="'.$search_segment_url.'" -->';
            if($paged>=1 && $paged<$t_pages){
                $search_url_next = $search_url;
                $search_url_next = str_replace(['?','&', '='], '/', $search_url_next).'/page/'.((int)$paged+1).'/';
                $search_url_next = str_replace('+', ' ', $search_url_next);
                echo '<!--#set var="search_page_next" value="'.$search_url_next.'" -->';
            }

            if($paged>1 && $paged<=$t_pages){
                $search_url_prev = $search_url;
                $search_url_prev = str_replace(['?','&', '='], '/', $search_url_prev).'/page/'.((int)$paged-1).'/';
                $search_url_prev = str_replace('+', ' ', $search_url_prev);
                echo '<!--#set var="search_page_prev" value="'.$search_url_prev.'" -->';
            }

        } catch (Exception $e) {

        }

    }

    else{

        // VARIABLE CON LA SEGMENT URL
        $search_segment_url = $search_url;
        $search_segment_url = str_replace($search_url_tmp, '', $search_segment_url);
        $search_segment_url = str_replace(['?','&', '='], '/', $search_segment_url);
        $search_segment_url = str_replace('+', ' ', $search_segment_url);
        echo '<!--#set var="search_segment_url" value="'.$search_segment_url.'" -->';
    }

    if(empty($text_search)){
        $text_search[]     = 'No se encontraron resultados! pero te puede interesar:';
    }

    // VARIABLE CON LOS PARAMETROS DE BUSQUEDA

    if(is_array($text_search) && count($text_search)>0 ){
        echo '<!--#set var="search_term" value="'.str_replace(['\'','"'], '', strtolower(implode(', ', $text_search))).'" -->';
    }

    if(!empty($name_category) && is_array($name_category)){
        echo '<!--#set var="title_search" value="'.str_replace(['\'','"'], '',$name_category["name"]).'" -->';
    }

    elseif(!empty($name_tag) && is_array($name_tag) ){
        echo '<!--#set var="title_search" value="'.str_replace(['\'','"'], '',$name_tag["name"]).'" -->';
    }

    elseif(!empty($autor) && is_array($autor) ){
        echo '<!--#set var="title_search" value="'.str_replace(['\'','"'], '',$autor).'" -->';
    }

    else{
        echo '<!--#set var="title_search" value="'.str_replace(['\'','"'], '',stripslashes($search)).'" -->';
    }

    //******************************************************************

    //PAGINACIÓN

    $args_page                   = array();
    $args_page['t_pages']        = $t_pages;
    $args_page['page']           = $paged;
    $args_page['hide_ends']      = true;
    $args_page['hide_dots']      = true;
    $args_page['mid_right_left'] = 3;
    // var_dump( str_replace(['?=','?','&', '='], '/', $search_url)); die();
    $paginate_data               = dps_getPaginate($args_page);
    $search_url = str_replace('&','%26', $search_url);
    $pagination_html             = paginador($paginate_data, $name_by_device, str_replace(['?=','?','&', '='], '/', $search_url) );
    // //AGREGADO (ERROR EN EL SERVER)

    $pagination_html      = str_replace('+', '%20', $pagination_html);
    //******************************************************************

?>