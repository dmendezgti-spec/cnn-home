<?php
/*
**************************************************************
**************************************************************
*/

function current_cron_autor($device_cron='desktop'){
    global $wpdb, $folder_out, $site_url, $image_url, $search_url, $dashboard_static_html_path_templates;
    global $templateBlogOtros;
    
    //**************************************
    $name_by_device = 'desktop';
    if( strtolower($device_cron)=='mobile'){
        $name_by_device = 'mobile';
    }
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
    $folder_authors_boxes               = ensure_directory($folder_includes_single_sections . '/authors_boxes');


    $args = array(
        'number'  => 100,       // cantidad de usuarios a obtener
        'offset'  => 0,         // desplazamiento
        'orderby' => 'ID',      // ordenar por ID
        'order'   => 'DESC',     // orden descendente
        'fields'  => 'all',
    );

    $autores = get_users($args);

    while (!empty($autores)) {

        foreach($autores as $autor){

            $user['ID']             = $autor->data->ID;
            $user['display_name']   = get_the_author_meta('display_name', $autor->data->ID);
			$user['user_nicename']  = get_the_author_meta('user_nicename', $autor->data->ID);
			$user['user_email']     = get_the_author_meta('user_email', $autor->data->ID);
            $user['description']    = get_the_author_meta('description', $autor->data->ID);
            $user['cargo']          = get_field('cargo', 'user_'.$autor->data->ID);

            // se obtiene en avatar de Gravatar
            $hash = md5(strtolower(trim($autor->data->user_email)));
            $avatar_url = "https://www.gravatar.com/avatar/{$hash}";
            $size = 300; // Tamaño en píxeles
            $imagen_post = "https://www.gravatar.com/avatar/{$hash}?s={$size}";

            if( class_exists('acf') ) {
	
				$avatar_autor = get_field('_datos_usuarios', 'user_'.$autor->data->ID);

                $user['cargo'] =    $avatar_autor['cargo'];
	
				if (isset($avatar_autor['_avatar']) && !empty($avatar_autor['_avatar'])) {

                    // Convertir URL a ID
                    $attachment_id = attachment_url_to_postid($avatar_autor['_avatar']);

                    if ($attachment_id) {

                        // TAMAÑO deseado
                        $size = 'thumbnail';

                        $img_data = wp_get_attachment_image_src($attachment_id, $size);

                        if ($img_data) {
                            $imagen_post = $img_data[0];
                        }
                    }

                    
					$imagen_post = wp_make_link_relative($imagen_post); 
					$imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );
                    // var_dump($imagen_post); die();

                    $upload_dir = wp_upload_dir();
                    $filepath = $upload_dir['basedir'] . $imagen_post.'.webp';
                    $filepath = str_replace('//','/',$filepath);
                    if(file_exists($filepath)){
                        $imagen_post = $imagen_post.'.webp';
                    }

                    $extra_data['_programa_imagen_portada'] = $image_url.$imagen_post; 

					$imagen_post = $image_url.$imagen_post;  
				}
	
			}

            $user['avatar'] =   $imagen_post;
    
            $author_data = array(
                "id"          => $user['ID'],
                "name"        => ucfirst($user['display_name']),
                "slug"        => $user['user_nicename'],
                "url"         => $search_url."/author/".$user['user_nicename']."/",
                "description" => $user['description'],
                "cargo"       => $user['cargo'],
                "imagen"      => $user['avatar'], 
            );
    
            $html_items = $templateBlogOtros->rtb_box_user( $author_data, $name_by_device);
    
            file_put_contents($folder_authors_boxes.'/'.$user['user_nicename'].'.html', $html_items);

    
        }

        // Obtén los siguientes 1000 términos
        $args['offset'] += 100;
        $autores = get_terms($args);
    }



    return true;
}
