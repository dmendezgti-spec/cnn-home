<?php
/**
 * 
 * ACCIONES DE WORDPRESS
 *
 */
add_action(	'save_post', 'dashboard_static_html_clone_post', 100,3 );
add_action( 'admin_notices', 'dsh_clone_admin_notices' ); 

/**
 * 
 * DESPLIEGA UN MENSAJE DE ALERTA EN LA NOTA, SI EL POST ES UNO CLONADO
 *
 * @return null
 *
 */
if(!function_exists('dsh_clone_admin_notices')){
	function dsh_clone_admin_notices(){  
	    global $current_screen;  
	    if ( $current_screen->post_type == 'post' && $current_screen->base == 'post' && isset($_GET['post']) ){
			$post_id   = absint($_GET['post']);
			$is_cloned = get_post_meta( $post_id, '_dashboard_static_html_is_cloned', true);
	     	if(!empty($is_cloned) && (int)$is_cloned==1 ){
	         	echo '<div class="notice notice-warning is-dismissible"><p>Esta es un nota clonada, por favor editela antes de publicarla.</p></div>';  
	     	}
	     }
	}
}

/**
 * 
 * PERMITE CLONAR UN POST DENTRO DEL MISMO WORDPRESS
 *
 * @param int $post_id id post
 * @param object $post post data
 * @param bool $update status post
 * 
 * @return bool
 *
 */
if(!function_exists('dashboard_static_html_clone_post')){
	function dashboard_static_html_clone_post( $post_id, $post, $update ) {

		// ***************************************************
		// VALIDAMOS SI EL POST SE CLONARA O NO
		if( !isset($_REQUEST['_dsh_blog_clone_post_enable']) || !is_numeric($_REQUEST['_dsh_blog_clone_post_enable']) || (int)$_REQUEST['_dsh_blog_clone_post_enable']!=1 )
			return false;
		// ***************************************************

		// ASIGNAMOS
		$dashboard_static_html_post_types    = dpsDsh_getPostTypes();
		$is_multisite                        = is_multisite();
		$dashboard_static_html_default_cat   = abs(get_option('dashboard_static_html_default_cat', 1));
		$_dashboard_static_html_category_url = get_post_meta( $post_id, '_dashboard_static_html_category_url', true);
		$array_post_type                     = $dashboard_static_html_post_types;
		$array_status_post                   = array('publish', 'future', 'private', 'draft');
		$post_status_new_post                = 'draft';
		$post_type_new_post                  = 'post';
		
		$current_blog_id                     = null;
		$_dsh_blog_clone_post_to             = null;
		$_dsh_blog_clone_post_prefix         = '';
		$_dsh_blog_clone_post_cat_url        = 0;
		$_dsh_blog_clone_post_user           = get_current_user_id();
		$_dsh_blog_clone_post_cats           = [1];
		$attached_images                     = null;
		$attached_images_alt_tags            = null;
		$get_the_category                    = get_the_category($post_id);

		// ***************************************************
		// SI ESTA VACIA LA CATEGORIA POR DEFECTO, ASIGNAMOS EL ID "1"
		if( empty($dashboard_static_html_default_cat) )
			$dashboard_static_html_default_cat = 1;
		// ***************************************************

		// ***************************************************
		// SI NO TIENE CATEGORIA URL, ASIGNAMOS POR DEFECTO
		if( empty($_dashboard_static_html_category_url) )
			$_dashboard_static_html_category_url = $dashboard_static_html_default_cat;
		// ***************************************************

		
		// ***************************************************
		// VERIFICAMOS SI EL POST ESTA EN REVISION Y NO SEA UNO DE LOS ESTADOS ASIGNADOS ARRIBA
		$post_status = strtolower(get_post_status($post_id));
		if ( wp_is_post_revision( $post_id ) 
				|| wp_is_post_autosave($post_id) 
					|| !in_array($post_status, $array_status_post )  
						|| !in_array($post->post_type, $array_post_type ) ):

			return false;
		endif;
		// ***************************************************

		
		// ***************************************************
		// VALIDAMOS LA ACTION
		if( (isset($_REQUEST['action']) and (string)strtolower($_REQUEST['action'])=='untrash') or 
				(isset($_REQUEST['action2']) and (string)strtolower($_REQUEST['action2'])=='untrash') )
			return false;
		// ***************************************************

		// ***************************************************
		// ASIGNAMOS
		if( isset($_REQUEST['_dsh_blog_clone_post_prefix']) && !empty($_REQUEST['_dsh_blog_clone_post_prefix']) && strlen($_REQUEST['_dsh_blog_clone_post_prefix'])<=14 )
			$_dsh_blog_clone_post_prefix = $_REQUEST['_dsh_blog_clone_post_prefix'];
		// ***************************************************

		// ***************************************************
		// SI ES MULTISITIO
		if( $is_multisite ){
			if( !isset($_REQUEST['_dsh_blog_clone_post_to']) || !is_numeric($_REQUEST['_dsh_blog_clone_post_to']) || (int)$_REQUEST['_dsh_blog_clone_post_to']<=0 )
				return false;

			if( !isset($_REQUEST['_dsh_blog_clone_post_cat_url']) || !is_numeric($_REQUEST['_dsh_blog_clone_post_cat_url']) || abs($_REQUEST['_dsh_blog_clone_post_cat_url'])<=0 )
				return false;

			if( isset($_REQUEST['_dsh_blog_clone_post_cats']) && is_array($_REQUEST['_dsh_blog_clone_post_cats']) && count($_REQUEST['_dsh_blog_clone_post_cats'])>0 )
				$_dsh_blog_clone_post_cats    = (array)$_REQUEST['_dsh_blog_clone_post_cats'];

			if( isset($_REQUEST['_dsh_blog_clone_post_user']) && is_numeric($_REQUEST['_dsh_blog_clone_post_user']) && abs($_REQUEST['_dsh_blog_clone_post_user'])>0 )
				$_dsh_blog_clone_post_user = abs($_REQUEST['_dsh_blog_clone_post_user']);

			$_dsh_blog_clone_post_to      = abs($_REQUEST['_dsh_blog_clone_post_to']);
			$_dsh_blog_clone_post_cat_url = abs($_REQUEST['_dsh_blog_clone_post_cat_url']);
			$current_blog_id              = get_current_blog_id();

			
			// ***************************************************
			if( $current_blog_id!=$_dsh_blog_clone_post_to ){
				$post_type_new_post = 'post';
			}
			else{
				$post_type_new_post = $post->post_type;
			}
			// ***************************************************

		}
		else{

			// ***************************************************
			$post_type_new_post = $post->post_type;
			// ***************************************************

			$_dsh_blog_clone_post_cat_url = abs($_dashboard_static_html_category_url);

			if($get_the_category!=null && is_array($get_the_category)){
				$_dsh_blog_clone_post_cats = [];
				foreach ($get_the_category as $key => $value) {
					$_dsh_blog_clone_post_cats[] = abs($value->term_id);
				}
			}
		}
		// ***************************************************

		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// OBTENEMOS LOS DATOS FALTANTES DEL POST
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		//TAGS
		$sourcetags     = wp_get_post_tags( $post_id, array( 'fields' => 'names' ) );
		
		//POST META
		$meta_values    = dsh_get_all_meta_keys($post_id);
		
		//THUMB DEL POST
		$featured_image = dsh_get_featured_image_from_source($post_id);

		// IMAGENES DEL CONTENIDO, SOLO SI ES DISTINTO DEL BLOG ACTUAL
		if( $current_blog_id!=null && $current_blog_id!=$_dsh_blog_clone_post_to ){
			$attached_images = dsh_get_images_from_the_content($post_id);
	        if($attached_images){
	            $attached_images_alt_tags = dsh_get_image_alt_tags( $attached_images );
	        }
	    }
	    // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	    // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

	    // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// CAMBIAMOS EL BLOG (DE SER NECESARIO) E INGRESAMOS LA NUEVA DATA
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

	    // ***************************************************
	    // SI ES MULTISITIO
    	if($is_multisite && !empty($_dsh_blog_clone_post_to)){
    		// CAMBIAMOS DE BLOG
			switch_to_blog($_dsh_blog_clone_post_to);
    	}
    	// ***************************************************

	    // ***************************************************
	    // REMOVEMOS ACTION CLONADOR
	    remove_action ('save_post', 'dashboard_static_html_clone_post', 100, 3);
	    // ***************************************************

    	// ***************************************************
	    // AGREGAMOS DATOS DEL NUEVO POST
	    $post_name = $_dsh_blog_clone_post_to == $current_blog_id ? null : $mdp_post->post_name;
	    $dsh_post = array(
			'post_title'   => $_dsh_blog_clone_post_prefix . $post->post_title,
			'post_status'  => $post_status_new_post,
			'post_type'    => $post_type_new_post,
			'post_author'  => $_dsh_blog_clone_post_user,
			'post_content' => $post->post_content,
			'post_excerpt' => $post->post_excerpt,
			'post_name'    => $post_name
	    );
    	$post_id_destino = wp_insert_post($dsh_post);
	    // ***************************************************

    	// AGREGAMOS META PARA IDENTIFICAR QUE ES UNA NOTA CLONADA
	    update_post_meta( $post_id_destino, '_dashboard_static_html_is_cloned', 1 );

    	// AGREGAMOS LOS META VALUE
    	if($meta_values){
	    	dsh_agregar_meta($post_id_destino, $meta_values);
	    }

		//AGREGAMOS IMAGENES DEL CONTENIDO
	    if($attached_images){
	    	if($current_blog_id!=$_dsh_blog_clone_post_to)
	        	dsh_process_post_media_attachements($post_id_destino, $attached_images, $attached_images_alt_tags, $current_blog_id, $_dsh_blog_clone_post_to);
	    }

	    //AGREGAMOS THUMB
	    if($featured_image){
	        dsh_set_featured_image_to_destination( $post_id_destino, $featured_image, $current_blog_id, $_dsh_blog_clone_post_to ); 
	    }

	    //AGREGAMOS TAG
	    if($sourcetags){
	        wp_set_post_tags( $post_id_destino, $sourcetags );
	    }

	    //AGREGAMOS CATEGORIA
	    if(is_array($_dsh_blog_clone_post_cats)){
	        wp_set_post_categories($post_id_destino, $_dsh_blog_clone_post_cats);
	    }

	    // AGREGAMOS CATEGORIA URL
	    if(!empty($_dsh_blog_clone_post_cat_url)){
	    	update_post_meta( $post_id_destino, '_dashboard_static_html_category_url', $_dsh_blog_clone_post_cat_url );
	    }

	    // ELIMINAMOS POST META
	    delete_post_meta($post_id_destino, '_dashboard_static_html_ia_facebook');
	    delete_post_meta($post_id_destino, '_dashboard_static_html_old_category');
	    delete_post_meta($post_id_destino, '_dashboard_static_html_old_date');
	    delete_post_meta($post_id_destino, '_dashboard_static_html_old_post_slug');
	    // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
	    // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

	 	// ***************************************************
	 	// AGREGAMOS ACTION CLONADOR NUEVAMENTE
	 	add_action(	'save_post', 'dashboard_static_html_clone_post', 100,3 );
	 	// ***************************************************

	    // ***************************************************
		// SI ES MULTISITIO
    	if($is_multisite && !empty($_dsh_blog_clone_post_to)){
    		// REGRESAMOS AL BLOG ANTERIOR
	 		restore_current_blog();
	 	}
	 	// ***************************************************

	}
}

// RECUPERA LAS IMAGENES DEL CONTENIDO DEL POST
function dsh_get_images_from_the_content($post_id){

    //Collect the sourse content
    $html   = get_post_field( 'post_content', $post_id);
    $doc    = new DOMDocument();

    @$doc->loadHTML($html);
    //Now just focus on the image(s) within that post content
    $tags   = $doc->getElementsByTagName('img');

    if($tags){

        $images_objects_from_post = array();

        foreach ($tags as $tag) {
            //For all the images in that content get the class attribute and get the specific class
            //that WordPress adds to an image that indicates its ID.
            preg_match("/(?<=wp-image-)\d+/", $tag->getAttribute('class'),$matches);
            //Get the post object for the collected ID
            $image_obj = get_post($matches[0]);
            //Push this object into an array.
            // Save all elements needed to the duplication process
            $images_objects_from_post[ $matches[0] ] = array(
                'attached_file_path' => get_attached_file( $matches[0] ),
                'object'             => $image_obj
             );

        }
        //Deliver the array of attachment objects to the core
        return $images_objects_from_post;
    }

}

/**
 * ESTA FUNCION TRABAJA CON dsh_get_images_from_the_content() Y PRODUCE ALT TAGS ASOCIADOS AL ARRAY DE IMAGENES RECUPERADOS
 *
 * @param object $post_media_attachments Probably generated from dsh_get_images_from_the_content()
 * @return array List of alt tags to be copied in core matching the array order of dsh_get_images_from_the_content()
 *
 */
function dsh_get_image_alt_tags($post_media_attachments){

    if($post_media_attachments){

        $alt_tags_to_be_copied = array();

        $attachement_count = 0;

        foreach ($post_media_attachments as $post_media_attachment) {

        	$object_imagen = $post_media_attachment;
        	if(isset($post_media_attachment['object']) && !empty($post_media_attachment['object']))
        		$object_imagen = $post_media_attachment['object'];

            $alt_tag = get_post_meta($object_imagen->ID, '_wp_attachment_image_alt', true);

            $alt_tags_to_be_copied[$attachement_count] = $alt_tag;

            $attachement_count++;

        }

        return $alt_tags_to_be_copied;

    }

}

/**
 * 
 * OBTIENE LA URL DEL ARCHIVO SEGUN EL BLOG
 *
 * @param int $ID The ID of the media we want the URL of
 * @param int $source_blog The blog id this media file resides.
 * 
 * @return string The URL of the media file
 *
 */
function dsh_wp_get_attachment_url($ID, $source_blog){
	$is_multisite = is_multisite();

	if($is_multisite) switch_to_blog($source_blog);

    $attachment_url = wp_get_attachment_url($ID);

    if($is_multisite) restore_current_blog();

    return $attachment_url;

}

/**
 * ESTA FUNCION ES PARA GENERAR LA URL DE LA IMAGEN DESDE LA LIBRERIA (MEDIA) PARA USAR EN LAS FUNCIONES BASICAS DE BUSCAR Y REEMPLAZAR
 *
 * @param int $attach_id The ID of the new image
 * @param int $source_id The ID of the blog the image has come from
 * @param int $new_blog_id The ID of the blog the image is going to
 * @param string $new_file_url The previously generated URL for the new image
 * @return string
 *
 */
function dsh_get_image_new_url_without_extension($attach_id, $siteurl_origen, $siteurl_destino, $new_file_url){

        //Break the of the new image into segments
        $new_image_URL_with_EXT     = pathinfo($new_file_url);
        //Just get the url without the filename extension...we are doing this because this will be the standard URL
        //for all the thumbnails attached to this image and we can therefore 'find and replace' all the possible
        //intermediate image sizes later down the line. See: https://codex.wordpress.org/Function_Reference/get_intermediate_image_sizes
        $new_image_URL_without_EXT  = $new_image_URL_with_EXT['dirname'] ."/". $new_image_URL_with_EXT['filename'];
        //Do the find and replace for the site path
        // ie   http://www.somesite.com/source_blog_path/uploads/10/10/file... will become
        //      http://www.somesite.com/destination_blog_path/uploads/10/10/file...
        // This step is not required if the source site is the network main site
        if(network_site_url() != $siteurl_origen . "/"){
            $new_image_URL_without_EXT  = str_replace($siteurl_origen, $siteurl_destino, $new_image_URL_without_EXT);
        }

        return $new_image_URL_without_EXT;

}

/**
 * Esta función realiza la acción de copiar las imágenes de medios adjuntas a la publicación recién creada en la función principal.
 *
 * @param int $destination_post_id The ID of the post we are copying the media to
 * @param array $post_media_attachments An array of media library IDs to copy. Probably generated from dsh_get_images_from_the_content()
 * @param array $attached_images_alt_tags An array of alt tags associated with the images in $post_media_attachments array. Mirrors the array order of this for association. Probably generated from dsh_get_image_alt_tags()
 * @param int $source_id The ID of the blog these images are being copied from.
 * @param int $new_blog_id The ID of the blog these images are going to.
 * @return null
 *
 */
function dsh_process_post_media_attachements($destination_post_id, $post_media_attachments, $attached_images_alt_tags, $source_id, $new_blog_id ){

	// Variable to return the count of images we have processed and also to patch the source keys with the destination keys
	$image_count     = 0;
	// Get array of the IDs of the source images pulled from the source content
	$old_image_ids   = array_keys($post_media_attachments);
	$is_multisite    = is_multisite();
	$siteurl         = site_url();
	$siteurl_origen  = $siteurl;
	$siteurl_destino = $siteurl;
	if( $is_multisite ){
		$siteurl_origen  = get_blog_details($source_id)->siteurl;
		$siteurl_destino = get_blog_details($new_blog_id)->siteurl;
	}

   //Do stuff with each image from the source post content
   foreach ($post_media_attachments as $post_media_img_data) {

        // Get all the data inside a file and attach it to a variable
        $post_media_attachment  = $post_media_img_data['object'];
        $file_fullpath          = $post_media_img_data['attached_file_path'];

        if($file_fullpath && file_exists($file_fullpath)){

            // Break up the source URL into targetable sections
            $image_URL_info         = pathinfo(dsh_wp_get_attachment_url($post_media_attachment->ID, $source_id));
            //Just get the url without the filename extension...we are doing this because this will be the standard URL
            //for all the thumbnails attached to this image and we can therefore 'find and replace' all the possible
            //intermediate image sizes later down the line. See: https://codex.wordpress.org/Function_Reference/get_intermediate_image_sizes
            $image_URL_without_EXT  = $image_URL_info['dirname'] ."/". $image_URL_info['filename'];
            //Do the find and replace for the site path
            // ie   http://www.somesite.com/source_blog_path/uploads/10/10/file... will become
            //      http://www.somesite.com/destination_blog_path/uploads/10/10/file...
            $image_URL_without_EXT  = str_replace($siteurl_destino, $siteurl_origen, $image_URL_without_EXT);

            $filename = basename($file_fullpath);

            // Get the upload directory for the current site
            $upload_dir = wp_upload_dir();
            // Make the path to the desired path to the new file we are about to create
            if( wp_mkdir_p( $upload_dir['path'] ) ) {

                $file = $upload_dir['path'] . '/' . $filename;

            } else {

                $file = $upload_dir['basedir'] . '/' . $filename;

            }

             // Get the URL (not the URI) of the new file
            $new_file_url = $upload_dir['url'] . '/' . $filename;
            $new_file_url = str_replace($siteurl_origen, $siteurl_destino, $new_file_url);

            // Add the file contents to the new path with the new filename
            copy($file_fullpath, $file);
            // Get the mime type of the new file extension
            $wp_filetype = wp_check_filetype( $filename, null );

            $attachment = array(
                'post_mime_type' => $wp_filetype['type'],
                'post_title'     => sanitize_file_name( $filename ),
                'post_content'   => $post_media_attachment->post_content,
                'post_status'    => 'inherit',
                'post_excerpt'   => $post_media_attachment->post_excerpt,
                'post_name'      => $post_media_attachment->post_name,
                'guid'           => $new_file_url
            );

            // Attach the new file and its information to the database
            $attach_id = wp_insert_attachment( $attachment, $file, $destination_post_id );

            // Add alt text to the destination image
            if($attached_images_alt_tags && isset($attached_images_alt_tags[$image_count])){

                update_post_meta($attach_id,'_wp_attachment_image_alt', $attached_images_alt_tags[$image_count]);

            }

            // Include code to process functions below:
            require_once(ABSPATH . 'wp-admin/includes/image.php');

            // Define attachment metadata
            $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

            // Assign metadata to attachment
            wp_update_attachment_metadata( $attach_id, $attach_data );

            
            // Now that we have all the data for the newly created file and its post we need to manipulate the old content so that
            // it now reflects the destination post
            $new_image_URL_without_EXT  = dsh_get_image_new_url_without_extension($attach_id, $siteurl_origen, $siteurl_destino, $new_file_url);

            $old_content                = get_post_field('post_content', $destination_post_id);
            $middle_content             = str_replace($image_URL_without_EXT, $new_image_URL_without_EXT, $old_content);
            $update_content             = str_replace('wp-image-'. $old_image_ids[$image_count], 'wp-image-' . $attach_id, $middle_content);

            $post_update = array(
                'ID'           => $destination_post_id,
                'post_content' => $update_content
            );

            wp_update_post( $post_update );

            $image_count++;

        }

   }

}

/**
 * Obtiene información sobre la imagen destacada adjunta a una publicación
 *
 * Esta función obtendrá los metadatos y otra información sobre la imagen destacada de las publicaciones; Incluyendo la url a la versión de tamaño completo de la imagen.
 *
 * @param int $post_id The ID of the post that the featured image is attached to.
 * @return array
 * Example
 *
 *          id => '23',
 *          url => 'http://www.example.com/image/image.jpg',
 *          alt => 'Image Alt Tag',
 *          description => 'Probably a big string of text here',
 *          caption => 'A nice caption for the image hopefully'
 *
 */
function dsh_get_featured_image_from_source($post_id){

    $thumbnail_id   = get_post_thumbnail_id($post_id);
    $image          = wp_get_attachment_image_src($thumbnail_id, 'full' );

    if($image){

        $image_details = array(
            'id'            => $thumbnail_id,
            'url'           => get_attached_file($thumbnail_id),
            'alt'           => get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true ),
            'post_title'    => get_post_field('post_title', $thumbnail_id),
            'description'   => get_post_field('post_content', $thumbnail_id),
            'caption'       => get_post_field('post_excerpt', $thumbnail_id),
            'post_name'     => get_post_field('post_name', $thumbnail_id)

        );

        return $image_details;

    }
    return false;

}

/**
 * Esta función realiza la acción de copiar la imagen destacada en la publicación recién creada en la función principal.
 *
 * @param int $destination_id The ID of the newly created post
 * @param array $image_details The details of the featured image to be copied. Linked to: dsh_get_featured_image_from_source()
 * which will generate the correct array structure for use here.
 * @return null
 *
 */
function dsh_set_featured_image_to_destination($destination_id, $image_details, $source_blog_id, $new_blog_id=null){
    
    // Get the upload directory for the current site
	$upload_dir   = wp_upload_dir();
	// Get all the data inside a file and attach it to a variable
	
	// Get the file name of the source file
	$filename     = basename($image_details['url']);
	
	$is_multisite = is_multisite();

    // Make the path to the desired path to the new file we are about to create
    if( wp_mkdir_p( $upload_dir['path'] ) ) {

        $file = $upload_dir['path'] . '/' . $filename;

    } else {

        $file = $upload_dir['basedir'] . '/' . $filename;

    }

    // SI NO ES MULTISITO, O SI EL BLOG ES EL MISMO
    if( $is_multisite==false || $source_blog_id==$new_blog_id ){

        // SETEAMOS EL THUMBNAIL
        set_post_thumbnail( $destination_id, $image_details['id'] );
    }
    else{

	    if($image_details['url'] && $file){

	        copy($image_details['url'], $file);

	    }
	    
	    // Get the mime type of the new file extension
	    $wp_filetype    = wp_check_filetype( $filename, null );
	    // Get the URL (not the URI) of the new file
	    $new_file_url   = $upload_dir['url'] . '/' . $filename;

	    // Create the database information for this new image
	    $attachment = array(
	        'post_mime_type' => $wp_filetype['type'],
	        'post_title'     => $image_details['post_title'],
	        'post_content'   => $image_details['description'],
	        'post_status'    => 'inherit',
	        'post_excerpt'   => $image_details['caption'],
	        'post_name'      => $image_details['post_name']
	    );

	    // Attach the new file and its information to the database
	    $attach_id = wp_insert_attachment( $attachment, $file, $destination_id );

	    // Add alt text from the destination image
	    if($image_details['alt']){

	        update_post_meta($attach_id,'_wp_attachment_image_alt', $image_details['alt']);

	    }

	    // Include code to process functions below:
	    require_once(ABSPATH . 'wp-admin/includes/image.php');

	    // Define attachment metadata
	    $attach_data = wp_generate_attachment_metadata( $attach_id, $file );

	    // Assign metadata to attachment
	    wp_update_attachment_metadata( $attach_id, $attach_data );

	    // And finally assign featured image to post
	    set_post_thumbnail( $destination_id, $attach_id );
    }

}

/**
 * 
 * Esta función trae los postmeta de un post
 *
 * @param $post_meta_array The source post post_meta
 * 
 * @return array A filtered array without the keys as specified in 'keys to ignore' in mpd settings
 *
 */
function dsh_get_all_meta_keys($post_id){
	
	$post_meta_array = get_post_meta($post_id);
	$new_post_meta   = array();
	
	foreach($post_meta_array as $meta_key => $meta_value){
		
		$new_post_meta[$meta_key] = $meta_value;
	}
	
	return $new_post_meta;
	
}

/**
 * 
 * Esta función inserta los meta
 *
 * @param int $post_id id post
 * @param array $meta_values array of postmeta
 * 
 * @return null
 *
 */
function dsh_agregar_meta($post_id, $meta_values=null){

    if(is_array($meta_values)){

        foreach ($meta_values as $key => $values) {

            foreach ($values as $value) {

                //If the data is serialised we need to unserialise it before adding or WordPress will serialise the serialised data
                //...which is bad

                if(is_serialized($value)){
                 
                    update_post_meta( $post_id, $key, unserialize($value));

                }else{

                    update_post_meta( $post_id, $key, $value );

                }
           
            }

        }
        
    }
    
}
