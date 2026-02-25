<?php

//add_action('save_post', 'dashboard_static_html_save_post', 10, 3);

add_action('save_post', 'dashboard_static_html_save_post', 999, 3);

add_action('before_delete_post', 'dashboard_static_html_delete_post', 10);

add_action('attachment_updated', 'dashboard_static_html_log_media_update', 10, 3);

add_filter( 'post_link' , 'dashboard_static_html_change_post_links', 10, 2 );

add_filter( 'post_type_link', 'dashboard_static_html_change_post_links', 10, 2 );

add_filter( 'post_gallery', 'dashboard_static_html_new_template_gallery', 10, 2 );

// SE EJECUTA CADA VEZ QUE SE GUARDA UN POST, Y RECUPERA TODOS LOS DATOS NECESARIOS PARA GENERAR EL ARCHIVO SSI

if(!function_exists('dashboard_static_html_save_post')){

	function dashboard_static_html_save_post( $post_id, $post, $update) {

		global $_dps_category;

		global $dpsDshUtils;

		$dashboard_static_html_post_types  = dpsDsh_getPostTypes();

		$multisite_bool                    = is_multisite();

		$site_url                          = site_url();

		$site_url_other_protocol           = $site_url;

		if (strpos($site_url, 'https://') !== false) {

			$site_url_other_protocol = str_replace('https://', 'http://', $site_url_other_protocol);

		} elseif (strpos($site_url, 'http://') !== false) {

			$site_url_other_protocol = str_replace('http://', 'https://', $site_url_other_protocol);

		}

		$main_site_url                       = network_site_url();

		$main_site_url                       = substr($main_site_url, -1) === '/' ?  substr($main_site_url, 0, -1) : $main_site_url;

		$image_url                         = get_option('dashboard_static_html_url_image', '');

		$front_url                         = get_option('dashboard_static_html_url_front', '');

		$dashboard_static_html_default_cat = abs(get_option('dashboard_static_html_default_cat', 1));

		$array_post_type                   = $dashboard_static_html_post_types;

		$array_status_post                 = array('publish', 'future', 'private', 'draft');

		if( empty($image_url) )

			$image_url = $site_url;

		if( empty($dashboard_static_html_default_cat) )

			$dashboard_static_html_default_cat = 1;

		//****************************************************************************

		// VERIFICAMOS SI EL POST ES UNA REVISION O ES DISTINTO DE PUBLISH, O FUTURE, O PRIVATE, O DRAFT

		$post_status = strtolower(get_post_status($post_id));

		if (

			wp_is_post_revision($post_id)

			|| wp_is_post_autosave($post_id) 

			|| !in_array($post_status, $array_status_post)

			|| !in_array($post->post_type, $array_post_type)

		):

			if (in_array($post->post_type, $array_post_type) && $post_status == 'inherit') {

				// $_dashboard_static_html_category_url = holos_cross_yoast_category_url($post_id);
				$_dashboard_static_html_category_url = holos_vanilla_category_url($post_id);

				//AGREGAMOS CATEGORY URL

				update_post_meta($post_id, '_dashboard_static_html_category_url', $_dashboard_static_html_category_url);

				//IA FACEBOOK

				$dpsDshUtils->save_check_ia_facebook($post_id);

				//AMP GOOGLE

				$dpsDshUtils->save_check_amp_facebook($post_id);

			    //****************************************************************************

			}

			return false;

		endif;

		//****************************************************************************

		// Verificar si ya existe el meta 'creador_original'

		if (!get_post_meta($post_id, '_original_creator', true)) {

			// Obtener el ID del usuario actual

			$current_user_id = get_current_user_id();

			// Guardar el ID del usuario en un postmeta

			if ($current_user_id) {

				update_post_meta($post_id, '_original_creator', $current_user_id);

			}

		}

		$this_allowed_post_status = array(

			"publish",

			"future"

		);

		// Verificar si ya existe el meta 'creador_original'

		if (in_array($post_status, $this_allowed_post_status) && !get_post_meta($post_id, '_first_author', true)) {

			// Obtener el ID del usuario actual

			$current_user_id = get_current_user_id();

			// Guardar el ID del usuario en un postmeta

			if ($current_user_id) {

				update_post_meta($post_id, '_first_author', $post->post_author);

			}

		}

		//****************************************************************************

		if( (isset($_REQUEST['action']) and (string)strtolower($_REQUEST['action'])=='untrash') or 

				(isset($_REQUEST['action2']) and (string)strtolower($_REQUEST['action2'])=='untrash') )

			return false;

		//****************************************************************************

		//****************************************************************************

		// SI ES UNA NOTA CLONADA BORRAMOS TAG AL PUBLICAR

		$is_cloned = get_post_meta( $post_id, '_dashboard_static_html_is_cloned', true);

		if(!empty($is_cloned))

			delete_post_meta($post_id, '_dashboard_static_html_is_cloned');

		//****************************************************************************

		//****************************************************************************

		// ASIGNAMOS CATEGORY URL

		// $_dashboard_static_html_category_url = holos_cross_yoast_category_url($post_id);
		$_dashboard_static_html_category_url = holos_vanilla_category_url($post_id);

		// GET DATA PORTADA URL

		$portada_url = $dpsDshUtils->get_data_portada_url($_dashboard_static_html_category_url);

		// file_put_contents(

		// 	__DIR__ . "/dev_logs/this_debug.log",

		// 	json_encode($_REQUEST,JSON_PRETTY_PRINT) . PHP_EOL,

		// 	FILE_APPEND | LOCK_EX

		// );

		// file_put_contents(

		// 	__DIR__ . "/dev_logs/this_debug.log",

		// 	json_encode($portada_url,JSON_PRETTY_PRINT) . PHP_EOL,

		// 	FILE_APPEND | LOCK_EX

		// );

		if(empty($portada_url))

			return false;

		// RELACIONA EL POST CON EL TERMINO (PORTADA ID)

		// wp_set_post_terms( $post_id, [$portada_url->term_id], $_dps_category );

		//****************************************************************************

		//****************************************************************************

		//IA FACEBOOK

		$dpsDshUtils->save_check_ia_facebook($post_id);

	    //****************************************************************************

	    //****************************************************************************

		//AMP GOOGLE

		$dpsDshUtils->save_check_amp_facebook($post_id);

	    //****************************************************************************

		//****************************************************************************

		//AGREGAMOS CATEGORY URL

		update_post_meta( $post_id, '_dashboard_static_html_category_url', $_dashboard_static_html_category_url );

		//****************************************************************************

		$categoria_principal = get_post_meta($post_id, '_dashboard_static_html_category_url', true);

		if (is_numeric($categoria_principal) && absint($categoria_principal) > 0):

			$category_url = get_category(absint($categoria_principal));

			if ($category_url == null):

				$categoria_principal = 1; //SIN CATEGORIA

				$category_url        = get_category(absint($categoria_principal));

			endif;

			$text_category = stripslashes($category_url->name);

			$slug_category = $category_url->slug;

		endif;

		$portada_url_folder = "/" . dps_get_category_parents($category_url->term_id, false, '/', 'slug');

		//****************************************************************************

		//ASIGNAMOS RUTA DE GUARDADO

		$base_path_save = get_option('dashboard_static_html_basepath_save', false);

		//****************************************************************************

		//****************************************************************************

		// ASIGNAMOS DATOS DEL POST

		$slug_post             = $post->post_name;

		$categoria_slug        = false;

		

		$post_fecha_update_raw = get_the_modified_date('c', $post);

		$post_fecha_raw        = get_the_date('c', $post);

		$get_the_date          = get_the_date('Y m d F H:i', $post);

		$get_the_date          = explode(' ', $get_the_date);

		$anio_post             = $get_the_date[0];

		$mes_post              = $get_the_date[1];

		$dia_post              = $get_the_date[2];

		$mes_post_text         = $get_the_date[3];//enero, febrero, etc

		$post_hora             = $get_the_date[4];//hora:minuto

		//****************************************************************************

		//****************************************************************************

		//ASIGNAMOS DATOS DEL AUTOR

		// if (new DateTime($anio_post.'-'.$mes_post.'-'.$dia_post) < new DateTime('2024-01-24')) 
		// 	$post->post_author = 21;//REDACCION LATINA

			$autor_post        = get_the_author_meta('display_name', $post->post_author);

			$slug_autor_post   = get_the_author_meta('user_nicename', $post->post_author);
	
			$post_autor_correo = get_the_author_meta('user_email', $post->post_author);
	
			$avatar_autor	   = '';
	
			$autor_post        = dashboard_static_html_sanitize_string( $autor_post );
	
			// $imagen_post 	   = $image_url.'/avatar-default.png';

			$imagen_post 	   = get_avatar_url($post->post_author, array('size' => 100));

	
	
			if( class_exists('acf') ) {
	
				$avatar_autor = get_field('_datos_usuarios', 'user_'.$post->post_author);
	
				if (isset($avatar_autor['_avatar']) && !empty($avatar_autor['_avatar'])) {
					$imagen_post = wp_make_link_relative($avatar_autor['_avatar']); 
					$imagen_post = str_replace('/wp-content/uploads', '', $imagen_post ); 
					$imagen_post = $image_url.$imagen_post;  
				}
	
			}
	
			$avatar_autor = $imagen_post;

		//****************************************************************************

		//****************************************************************************

		//ASIGNAMOS LA IMAGEN POR DEFECTO

		$thumbID           = get_post_thumbnail_id( $post_id );

		$imagen_post       = '/placeholder.png';

		$imagen_post_alt   = '';

		$imagen_post_title = '';

		$imagen_caption    = '';

		if( !empty($thumbID) ){

			$imagen_post       = dpsDsh_getImagePostByIdImage($thumbID, 'large', $site_url, $image_url, false);

			$upload_dir = wp_upload_dir();

			$filepath = $upload_dir['basedir'] . '/' .$imagen_post.'.webp';

			if(file_exists($filepath)){

				$imagen_post = $imagen_post.'.webp';

			}

			$imagen_post_alt   = get_post_meta($thumbID, '_wp_attachment_image_alt', true);

			$imagen_post_title = get_post_field('post_title', $thumbID);

			$imagen_post_alt   = dashboard_static_html_sanitize_string( stripslashes($imagen_post_alt) );

			$imagen_post_title = dashboard_static_html_sanitize_string( stripslashes($imagen_post_title) );

			$imagen_caption    =  wp_get_attachment_caption( $thumbID );

			$imagen_caption = dashboard_static_html_sanitize_string(stripslashes($imagen_caption));

		}

		//****************************************************************************

		//****************************************************************************
		// EXTRA DATA POST TYPE
		$extra_data_ssi = dashboard_static_html_data_by_type($post->post_type, $post);
		//****************************************************************************
		

		//****************************************************************************

		//ASIGNAMOS LOS TAGS

		$post_tags_tmp = dashboard_static_html_get_tags_post( $post_id );

		$post_tags     = null;

		if(is_array($post_tags_tmp) && count($post_tags_tmp)>0 )

			$post_tags = json_encode($post_tags_tmp, true);

		//****************************************************************************

		//****************************************************************************

		//KEYWORDS POST

		$keywords = '';

		if(is_array($post_tags_tmp) and count($post_tags_tmp)>0 ):

			$keywords_tmp 		= array();

			foreach ($post_tags_tmp as $key => $value):

				$keywords_tmp[] = stripslashes($value['name']);

			endforeach;

			if(count($keywords_tmp)>0)

				$keywords = @implode(',', $keywords_tmp);

		endif;

		//****************************************************************************

		//****************************************************************************

		$related_posts = dashboard_static_html_get_related_posts($post_id, $post_tags_tmp, $limit = 4);

		$related_posts = json_encode($related_posts);

		$related_posts = base64_encode($related_posts);

		//****************************************************************************

		//****************************************************************************

		// ASIGNAMOS LA CATEGORIA PADRE

		// LE PASAMOS EL ARRAY CON LA CATEGORIA PADRE

		$categoria_slug_arr     = dashboard_static_html_get_category_slug($portada_url);

		$categoria_slug_folder 	= false;

		$portada_url_name 		= '';

		$portada_url_slug 		= '';

		$portada_url_id 		= '';

		if ($categoria_slug_arr != false):

			$categoria_slug_folder = $categoria_slug_arr['categoria_slug_folder'];

			$portada_url_slug     = $categoria_slug_arr['categoria_slug'];

			$portada_url_name     = $categoria_slug_arr['categoria_name'];

			$portada_url_id       = $categoria_slug_arr['term_id'];

			

		endif;

		//****************************************************************************

		//****************************************************************************

		//GET ALL CATEGORIES

		$all_categories_tmp 	= get_the_category( $post_id );

		$all_categories 		= array();

		if(is_array($all_categories_tmp) and count($all_categories_tmp)>0 ):

			foreach ($all_categories_tmp as $key => $value):

				

				$all_categories[] = array(

					'id'	=> $value->term_id,

					'name'	=> dashboard_static_html_sanitize_string( $value->name ),

					'slug'	=> $value->slug,

				);

			endforeach;

		endif;

		$all_categories = json_encode($all_categories, true);
		$all_categories = base64_encode($all_categories);

		//****************************************************************************

		//****************************************************************************

		// RETORNAMOS EL FORMATO DEL PATH DE LA FECHA PARA GUARDAR EL HTML DESPUES DE LA CATEGORIA --> STATIC/CATEGORIA/Y/M/D

		$url_date_format = dashboard_static_html_create_path_date($post_id);

		//****************************************************************************

		//DEJAMOS EL ENLACE PARA QUE SEA DE TIPO /draft/post_id/
		if($post_status=="draft"){
			$slug_post = (string)$post_id;
			$categoria_slug_folder = "draft/";
			$url_date_format = "";

		}

		if ($base_path_save != false && $slug_post != false && $categoria_slug_folder != false && ($post_status == "draft" || $url_date_format != false)) {

			//CREAMOS LA CARPETA

			$relative_path = $categoria_slug_folder.'/'.$url_date_format;

			$folder        = $base_path_save.'/'.$categoria_slug_folder.'/'.$url_date_format;

			$folder        = str_replace(['////', '///', '//'], '/', $folder);

			$relative_path = str_replace(['////', '///', '//'], '/', $relative_path);

			$folder_padre  = wp_mkdir_p( $folder );

			// CAMBIAMOS EL PERMISO DE LA CARPETA

			$dpsDshUtils->change_permissions_folder($base_path_save, $relative_path);

			

			if( $folder_padre ){

				// SANITIZE POST TITLE - POST CONTENT

				$post_title = get_the_title($post); //SANITIZA EL TITULO

				$post_title = strip_tags($post_title);

				$post_title = dashboard_static_html_sanitize_string($post_title);

				// $post_title = str_replace("'","’",$post_title);

				// $post_title   = str_replace(array('$'), array('&#36;'), stripslashes($post_title) );

				$post_content = stripslashes($post->post_content);

				$post_content = apply_filters('the_content', $post_content);

				$post_content = str_replace(array('$', '\''), array('&#36;', '&#39;'), $post_content );

				$post_content = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $post_content);//QUITAMOS COMENTARIOS

				// SANITIZE POST EXCERPT

				$post_excerpt = stripslashes($post->post_excerpt);

				$post_excerpt = dashboard_static_html_sanitize_string( stripslashes($post_excerpt) );

				// CREAMOS POST EXCERPT

				$post_excerpt_auto = $post_excerpt;

				if(empty($post_excerpt_auto)){

					$post_excerpt_auto = strip_shortcodes( $post->post_content );

					$post_excerpt_auto = apply_filters( 'the_content', $post_excerpt_auto );

					$post_excerpt_auto = str_replace(']]>', ']]&gt;', $post_excerpt_auto);

					$excerpt_length    = apply_filters( 'excerpt_length', 20 );

					$excerpt_more      = apply_filters( 'excerpt_more', '' );

					$post_excerpt_auto = wp_trim_words( $post_excerpt_auto, $excerpt_length, $excerpt_more );

					$post_excerpt_auto = dashboard_static_html_sanitize_string( stripslashes($post_excerpt_auto) );

				}

				//REEMPLAZAMOS LA URL DE LAS IMAGENES EN EL CONTENIDO

				if(strtolower($site_url)!=strtolower($image_url) ){

					$post_content = str_replace($site_url.'/static', $image_url, $post_content );

					$post_content = str_replace($site_url . '/wp-content/uploads', $image_url, $post_content);

					$post_content = str_replace($site_url_other_protocol . '/wp-content/uploads', $image_url, $post_content);

				}

					

	            //CREAMOS CONTENT AMP

				$post_amp         = dashboard_static_html_amp_content($post);

				$post_content_amp = convert_embeds_to_amp($post_amp['content']);

				$post_content_amp = add_ads_content_amp($post_content_amp, 3);

				// $post_content_amp = $post_amp['content'];

				$post_scripts_amp = $post_amp['scripts'];

				$embed_script = add_amp_scripts_if_needed($post_content_amp, $post_scripts_amp);

				$post_scripts_amp = $embed_script['scripts_string'];

				$post_content_amp = str_replace(array('$', '\''), array('&#36;', '"'), stripslashes($post_content_amp));

				//REEMPLAZAMOS LA URL DE LAS IMAGENES EN EL CONTENIDO

				if(strtolower($site_url)!=strtolower($image_url) ){

	            	$post_content_amp = str_replace($site_url.'/static', $image_url, $post_content_amp );

					$post_content_amp = str_replace($site_url . '/wp-content/uploads', $image_url, $post_content_amp);

					$post_content_amp = str_replace($site_url_other_protocol . '/wp-content/uploads', $image_url, $post_content_amp);

				}

	            // RECUPERAMOS CATEGORIA, DATE, SLUG POST

	            if($update==true){

					//SI SE EDITO LA CATEGORIA, LA FECHA DE PUBLICACION, O EL SLUG DEL POST SOBREESCRIBIMOS EL ARCHIVO

					$old_category 	= get_post_meta($post_id, '_dashboard_static_html_old_category', true);

					$old_date 		= get_post_meta($post_id, '_dashboard_static_html_old_date', true);

					$old_post_slug 	= get_post_meta($post_id, '_dashboard_static_html_old_post_slug', true);

					$old_post_title = get_post_meta($post_id, '_dashboard_static_html_old_post_title', true);

					// VERIFICAR SI ES REALMENTE UNA EDICIÓN (existen datos antiguos) O ES PRIMERA PUBLICACIÓN

					$es_edicion_real = !empty($old_category) || !empty($old_date) || !empty($old_post_slug);

				}

				if ($post_status != "draft") {

					// ACTUALIZAMOS CATEGORIA, DATE, SLUG, TITLE POST

					update_post_meta($post_id, '_dashboard_static_html_old_category', $categoria_slug_folder);

					update_post_meta($post_id, '_dashboard_static_html_old_date', $url_date_format);

					update_post_meta($post_id, '_dashboard_static_html_old_post_slug', $slug_post);

					update_post_meta($post_id, '_dashboard_static_html_old_post_title', $post_title);

				}

				// // ACTUALIZAMOS CATEGORIA, DATE, SLUG POST

				// update_post_meta( $post_id, '_dashboard_static_html_old_category', $categoria_slug_folder );

				// update_post_meta( $post_id, '_dashboard_static_html_old_date', $url_date_format );

				// update_post_meta( $post_id, '_dashboard_static_html_old_post_slug', $slug_post );

				// ASIGNAMOS URL DESPUES DE ACTUALIZAR LOS META NECESARIOS

				$segment_url = dashboard_static_html_create_url_output_format($post);

				// ************************************************************

				// EN CASO DE ASIGNAR MAS DATOS ADICIONALES A LA VARIABLE $extra_data_ssi FUERA DE LA FUNCION, 

				// SE PUEDE HACER DE ESTA FORMA: SE CREA UN NUEVO ARRAY Y SE HACE EL MERGE CON EL ARRAY ANTERIOR

				$extra_data_ssi_aux   = [];

				foreach ($embed_script['embed_add'] as $key => $value) {
					$extra_data_ssi_aux[] = ['name'=>$key, 'value'=>$value];
				}

				if ($post_status == "draft") {

					update_post_meta($post_id, '_dps_draft_path', $folder . '/' . $slug_post . '.html');

					$extra_data_ssi_aux[] = ['name' => 'is_draft_preview', 'value' => "1"];

				}

				$extra_data_ssi_aux[] = ['name'=>'post_fecha_update_raw', 'value'=>$post_fecha_update_raw];

				// Contar palabras del contenido del post
				$word_count = str_word_count(strip_tags($post_content));
				$extra_data_ssi_aux[] = ['name'=>'post_word_count', 'value'=>$word_count];

				// caption de imagen destacada
				$lectura_foto = get_post_meta(get_the_ID(),'lectura_foto', true);
				$extra_data_ssi_aux[] = ['name'=>'lectura_foto', 'value'=>$lectura_foto];

				// TITULO Y DESCRIPCION SEO
				$destacados_single = get_field('_post_destacados_single',$post_id);
				if (isset($destacados_single) && !empty($destacados_single)) {

					$post_destacado = array();

					foreach ($destacados_single as $key => $dest) {

						$titulo_corto = get_field('_dps_single_titulo_corto',$dest->ID);

						if (isset($titulo_corto) && !empty($titulo_corto)) 
							$post_destado_titulo = $titulo_corto;
						else	
							$post_destado_titulo = $dest->post_title;

						$post_destado_titulo = dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $post_destado_titulo ));

						$imageID           = get_post_thumbnail_id( $dest->ID );
						$imagen_post_destacada = '';
						if( !empty($imageID) ){
							$imagen_post_destacada = wp_get_attachment_image_src( $imageID, 'medium' ); // Sustituir por thumbnail, medium, large o full
							if( is_array($imagen_post_destacada) && $imagen_post_destacada[0]!=false ){
								$imagen_post_destacada = dashboard_static_html_replace_url_multimedia($imagen_post_destacada[0], $site_url, $image_url);
								$imagen_post_destacada = $image_url.$imagen_post_destacada;
							}
						}

						$post_destacado[] = array(
												'image' => $imagen_post_destacada, 
												'title' => $post_destado_titulo, 
												'url' 	=>  dashboard_static_html_create_url_output_format($dest)
											);
						
						
					}

					$extra_data_ssi_aux[] = ['name'=>'destacados_single', 'value'=>json_encode($post_destacado)]; 
				}

				$single_titulo_corto = get_field('_dps_single_titulo_corto',$post_id);
				if (isset($single_titulo_corto) && !empty($single_titulo_corto)) {
					$extra_data_ssi_aux[] = ['name'=>'titulo_corto', 'value'=>dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $single_titulo_corto ))]; 
				}

				$single_titulo_seo = get_field('_dps_single_titulo_seo',$post_id);
				if (isset($single_titulo_seo) && !empty($single_titulo_seo)) {
					$extra_data_ssi_aux[] = ['name'=>'titulo_seo', 'value'=>dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $single_titulo_seo ))]; 
				}

				$single_descripcion_seo = get_field('_dps_single_descripcion_seo',$post_id);
				if (isset($single_descripcion_seo) && !empty($single_descripcion_seo)) {
					$extra_data_ssi_aux[] = ['name'=>'descripcion_seo', 'value'=>dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $single_descripcion_seo ))]; 
				}
				//******************************************************

				if(is_array($all_categories_tmp) and count($all_categories_tmp)>0 ):

					foreach ($all_categories_tmp as $key => $value):

						if ($value->slug == 'programas' || $value->slug == 'canalpais-tv') {

							$extra_data_ssi_aux[] = ['name'=>'is_program_single', 'value'=>true];

							$meta_num_cap = get_post_meta( $post_id, '_dps_numero_de_capitulo', true);

							if ($meta_num_cap) {

								$extra_data_ssi_aux[] = ['name'=>'number_cap', 'value'=>$meta_num_cap]; 

							}

				            //FOTOS DESTACADA 16:9

							$extra_data = get_field('_dps_extra_categoria','category_'.$portada_url_id);

				            if (isset($extra_data['_imagen_portada']['url']) && !empty($extra_data['_imagen_portada']['url'])) {

				            	$image_category = $extra_data['_imagen_portada']['url'];

				            	$image_category = str_replace($site_url.'/wp-content/uploads', $image_url, $image_category );

				                $extra_data_ssi_aux[] = ['name'=>'imagen_category', 'value'=>$image_category]; 

				            }

						}

						if ($value->slug == 'destacados') {

							$extra_data_ssi_aux[] = ['name'=>'is_momento_single', 'value'=>true];

							$pos = strpos($portada_url_slug, 'destacados-');

							if ($pos !== false) {

								$program_destacado_tmp = str_replace('destacados-', '', $portada_url_slug);

								$extra_data_ssi_aux[] = ['name'=>'program_destacado', 'value'=>$program_destacado_tmp];

							}

							//FOTOS DESTACADA 16:9

							$extra_data = get_field('_dps_extra_categoria','category_'.$portada_url_id);

				            if (isset($extra_data['_imagen_portada']['url']) && !empty($extra_data['_imagen_portada']['url'])) {

				            	$image_category = $extra_data['_imagen_portada']['url'];

				            	$image_category = str_replace($site_url.'/wp-content/uploads', $image_url, $image_category );

				                $extra_data_ssi_aux[] = ['name'=>'imagen_category', 'value'=>$image_category]; 

				            }

						}

					endforeach;

				endif;

				// FECHA DE ACTUALIZACIÓN POST
				if(get_the_time('YmdHi',$post->ID)!=get_the_modified_time('YmdHi',$post->ID)){
					$update_day_text = get_the_modified_date('l', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_day_text', 'value'=>$update_day_text];

					$update_day = get_the_modified_date('d', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_day', 'value'=>$update_day];

					$update_month = get_the_modified_date('m', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_month', 'value'=>$update_month];

					$update_month_short_text = get_the_modified_date('M', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_month_short_text', 'value'=>$update_month_short_text];

					$update_month_text = get_the_modified_date('F', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_month_text', 'value'=>$update_month_text];

					$update_year = get_the_modified_date('Y', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_year', 'value'=>$update_year];

					$update_short_year = get_the_modified_date('y', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_short_year', 'value'=>$update_short_year];

					$update_time = get_the_modified_time('H:i', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_time', 'value'=>$update_time];

					$update_time_am_or_pm = get_the_modified_time('h:i a', $post->ID);
					$extra_data_ssi_aux[] = ['name'=>'update_time_am_or_pm', 'value'=>$update_time_am_or_pm];
				}

				if($portada_url_slug == 'reportajes'){
					$post_format = 'image';
				} else {
					$post_format = get_post_format($post->ID);
					$post_format = $post_format ? $post_format : "standard";
				}

				$extra_data_ssi_aux[] = ['name'=>'post_format', 'value'=>$post_format];

				$key_video_destacado_yt = get_post_meta($post_id,'_key_video_destacado_yt',true);

				if($key_video_destacado_yt && $key_video_destacado_yt!=''){
					$extra_data_ssi_aux[] = ['name'=>'key_video_destacado_yt', 'value'=>$key_video_destacado_yt];
				}

				$data_categories_all 	= array();
				$category_tmp           = '';

	         	$categories_parent_post = get_category_parent_array( $_dashboard_static_html_category_url );

	         	if (isset($categories_parent_post) && !empty($categories_parent_post)) {
	         		foreach (array_reverse($categories_parent_post) as $key => $data_cat) {

	         			$data_categories_all[] =  array('slug' => $category_tmp.$data_cat['slug'].'/', 'name' => $data_cat['name']);

	         			$category_tmp = $data_cat['slug'].'/';
	         		}
	         	}

	         	$data_categories_all[] = array('slug' => $category_tmp.$portada_url_slug.'/', 'name' => $portada_url_name); 

	         	$extra_data_ssi_aux[] = ['name'=>'data_categories_all', 'value'=>json_encode($data_categories_all)]; 

	         	$post_autor_correo 		= get_field('_correo_electronico_externo', 'user_'.$post->post_author);
	         	$extra_data_ssi_aux[] 	= ['name'=>'post_autor_correo', 'value'=>$post_autor_correo]; 

	         	$imagen_autor 			= get_field('_foto_usuario','user_'.$post->post_author);

				$blog_id = get_current_blog_id();

				$acf_name_user_extra = "_extra_usuarios_blog_" . $blog_id;

				$wp_user_extra_data  = get_field($acf_name_user_extra, 'user_' . $post->post_author);

				if ($wp_user_extra_data && is_array($wp_user_extra_data) && count($wp_user_extra_data) > 0) {

					if (isset($wp_user_extra_data["_foto_usuario"]) && $wp_user_extra_data["_foto_usuario"]["ID"]) {

	         	$imagen_autor_tmp 		= wp_get_attachment_image_src($imagen_autor['ID'], 'thumbnail');
            	if( is_array($imagen_autor_tmp) && $imagen_autor_tmp[0]!=false ){
					$imagen_autor_front = dashboard_static_html_replace_url_multimedia($imagen_autor_tmp[0], $site_url, $image_url);
                	$extra_data_ssi_aux[] = ['name'=>'post_autor_image', 'value'=>$imagen_autor_front]; 

						}

					}

				}

				$arr_sites_urls = array(
					$front_url,
				);

				$home_seo_url = $arr_sites_urls[$blog_id - 1];

				//OBTENER LOS ELEMENTOS PADRES PARA LOS DATOS ESTRUCTURADOS

				$name_site_tmp 					= $home_seo_url . '/';

	            $tmp_count 						= 2;
	            $data_between_category_ld_json 	= array();
	            $url_all_category               = '';
	         	
	         	$data_between_category_ld_json[] = array(
	         										"@type" 	=> "ListItem", 
	         										"position" 	=> 1,
	         										"item"=> array(
									                    "@id" 	=> $name_site_tmp,
									                    "name" 	=> "Inicio"
									                )
	         									);

	         	$categories_parent_post = get_category_parent_array( $_dashboard_static_html_category_url );

	         	if (isset($categories_parent_post) && !empty($categories_parent_post)) {
	         		foreach (array_reverse($categories_parent_post) as $key => $data_cat) {

	         			$name_site_tmp = $name_site_tmp.$data_cat['slug'].'/';

	         			$data_name_tmp = str_replace('Programa ', '', $data_cat['name']);
	         			$data_name_tmp = str_replace('Podcast ', '', $data_name_tmp);         			

	         			$data_between_category_ld_json[] = array(
	         										"@type" 	=> "ListItem", 
	         										"position" 	=> $tmp_count++,
	         										"item"=> array(
									                    "@id" 	=> $name_site_tmp,
									                    "name" 	=> $data_name_tmp
									                )
	         									);

	         			$url_all_category .= '/'.$data_cat['slug'];
	         		}
	         	}

	         	$name_site_tmp = $name_site_tmp.$portada_url_slug.'/'; 

	         	$portada_url_name = str_replace('Programa ', '', $portada_url_name);
	            $portada_url_name = str_replace('Podcast ', '', $portada_url_name);

	         	$data_between_category_ld_json[] = array(
	         										"@type" 	=> "ListItem", 
	         										"position" 	=> $tmp_count++,
	         										"item"=> array(
									                    "@id" 	=> $name_site_tmp,
									                    "name" 	=> $portada_url_name
									                )
	         									);

	         	$url_all_category .= '/'.$portada_url_slug;
	         	$extra_data_ssi_aux[] = ['name'=>'url_all_category', 'value'=>$url_all_category]; 

				$extra_data_category = get_field('_extra_categoria','category_'.$portada_url_id);
				$color = !empty($extra_data_category['color_categoria']) ? $extra_data_category['color_categoria'] : '#fada38';
				$extra_data_ssi_aux[] = ['name'=>'category_color', 'value'=>$color]; 

				// AJUSTE DE AUTOR DE OPINION
				if($portada_url_slug == 'opinion'){

					$columnista 		= wp_get_post_terms($post_id, 'columnista');

					// var_dump($columnista); die();

					$columnista_name   = $columnista[0]->name;

					$columnista_slug   = $columnista[0]->slug;

					$columnista_desc   = $columnista[0]->description;
			
					$columnista_avatar = get_field('_columnista_foto', 'columnista_'.$columnista[0]->term_id);
					$columnista_avatar = wp_get_attachment_image_src($columnista_avatar,'medium'); 

					if(!empty($columnista_avatar[0])){ 
						$columnista_avatar = str_ireplace($site_url_other_protocol.'/wp-content/uploads', $image_url, $columnista_avatar[0]);
					} else {
						$columnista_avatar = get_avatar_url($post->post_author, array('size' => 200));
						//'https://secure.gravatar.com/avatar/5799a82c2f1c90b5d7bfee4dbdb65400?s=200&d=mm&r=g';
					} 

					$extra_data_ssi_aux[] = ['name'=>'columnista_name', 'value'=>$columnista_name];
					$extra_data_ssi_aux[] = ['name'=>'columnista_slug', 'value'=>$columnista_slug]; 
					$extra_data_ssi_aux[] = ['name'=>'columnista_desc', 'value'=>$columnista_desc]; 
					$extra_data_ssi_aux[] = ['name'=>'columnista_avatar', 'value'=>$columnista_avatar]; 

				}

				// AJUSTE DE AUTOR ADICIONALES
				if(true){
					$autores_alt = array();
					$autores_aux = array();

					$autores_alt = wp_get_post_terms($post_id, 'autor');

					if(!empty($autores_alt)):
						
						foreach($autores_alt as $key => $value):
							$autores_aux[] = array(
												'term_id' => $value->term_id,
												'name' => $value->name,
												'slug' => $value->slug
											);
						endforeach;

						$autores_aux = json_encode($autores_aux, true);
						$autores_aux = base64_encode($autores_aux);
						$extra_data_ssi_aux[] = ['name'=>'autores_adicionales', 'value'=>$autores_aux];

					endif;
				
				}

				//BLOQUEA LA PUBLICIDAD
				$extra_data_ssi_aux[] = ['name'=>'no_ads', 'value'=>get_post_meta($post_id,'no_ads',true)]; 
									

	         	$title_seo_tmp = $post_title;
	         	if (isset($single_titulo_seo) && !empty($single_titulo_seo))
	         		$title_seo_tmp = $single_titulo_seo;

	         	$title_seo_tmp = dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $title_seo_tmp ));

	         	$data_between_category_ld_json[] = array(
	         										"@type" 	=> "ListItem", 
	         										"position" 	=> $tmp_count,
	         										"item"=> array(
									                    "@id" 	=> $front_url.$segment_url,
									                    "name" 	=> $title_seo_tmp
									                )
	         									);

	         	$extra_data_ssi_aux[] = ['name'=>'item_list_element', 'value'=>json_encode($data_between_category_ld_json, JSON_PRETTY_PRINT)]; 

				$video_destacado_youtube = get_field('_video_destacado_youtube',$post_id);

				$main_player = get_field("_tipo_player",$post_id);

				//EL VIDEO DE YT SOLO SE SETEA SI TIENE VALOR Y EL SELECTOR DE VIDEO TMBN ES YT
				if($video_destacado_youtube && $main_player=="youtube"){
					$key_video_destacado_yt = dashboard_static_html_get_yt_id_from_url($video_destacado_youtube);

					if($key_video_destacado_yt){
						$extra_data_ssi_aux[] = ['name'=>'key_video_destacado_yt', 'value'=>$key_video_destacado_yt];
					}
				}

				$extra_data_ssi       = array_merge($extra_data_ssi, $extra_data_ssi_aux);

				if ($thumbID && !empty($thumbID) && is_numeric($thumbID)) {

					$image_meta = wp_get_attachment_metadata($thumbID);

					$image_tmp = image_downsize($thumbID, 'discover_large');

					if ($image_tmp) {

						list($url, $width, $height) = $image_tmp;

						if (is_numeric($width)) {

							$extra_data_ssi_aux[] = ['name' => 'discover_large_w', 'value' => $width];

						}

						if (is_numeric($height)) {

							$extra_data_ssi_aux[] = ['name' => 'discover_large_h', 'value' => $height];

						}

					}

				}

				$volanta = get_field('_volanta', $post_id);

				if ($volanta && $volanta != "") {

					$volanta = dashboard_static_html_sanitize_string(str_replace(array('$'), array('&#36;'), $volanta));

					$extra_data_ssi_aux[] = ['name' => 'volanta', 'value' => $volanta];

				}

				

				// ************************************************************

				if($post_id==154411){
					// var_dump(array($post_content));
					//file_put_contents(__DIR__."/to_delete.html",$post_content);
					//die();
				}

				// ASIGNAMOS BASICOS NECESARIOS PARA CREAR EL ARCHIVO CON VARIABLES SSI

				$datos_post                      = array();

				$datos_post["post_id"]           = $post_id;

				$datos_post["post_type"]         = $post->post_type;

				$datos_post["post_slug"]         = $slug_post;

				$datos_post["thumbID"]           = $thumbID;

				$datos_post["post_title"]        = $post_title;

				$datos_post["post_content"]       = $post_content;

				//llamar a dashboard_static_html_array_post_content para obtener el array con los bloques y dump

				$datos_post["post_content_array"] = dashboard_static_html_array_post_content($post_content);

				$datos_post["post_scripts_amp"]  = $post_scripts_amp;

				$datos_post["post_content_array"] = json_encode($datos_post["post_content_array"]);

				$datos_post["post_scripts_amp"]   = $post_scripts_amp;

				$datos_post["post_content_amp"]  = $post_content_amp;

				$datos_post["post_excerpt"]      = $post_excerpt;

				$datos_post["post_excerpt_auto"] = $post_excerpt_auto;

				$datos_post["post_autor"]        = $autor_post;

				$datos_post["post_autor_slug"]   = $slug_autor_post;

				$datos_post["post_autor_avatar"] = $avatar_autor;

				$datos_post["post_autor_correo"] = $post_autor_correo;

				$datos_post["post_fecha_raw"]    = $post_fecha_raw;

				$datos_post["post_fecha"]        = $dia_post.' de '.$mes_post_text.' '.$anio_post;

				$datos_post["post_image_alt"]    = $imagen_post_alt;

				$datos_post["post_image"]        = $imagen_post;

				$datos_post["image_post_title"]  = $imagen_post_title;

				$datos_post["post_tags"]         = $post_tags;

				$datos_post["segment_url"]       = $segment_url;

				$datos_post["redirect"]          = 0;

				$datos_post["related_posts"]     = $related_posts;

				$datos_post["post_keywords"]     = $keywords;

				$datos_post["post_year"]         = $anio_post;

				$datos_post["post_month"]        = $mes_post;

				$datos_post["post_month_text"]   = $mes_post;

				$datos_post["post_day"]          = $dia_post;

				$datos_post["post_hora"]         = $post_hora;

				$datos_post["post_month_text"]   = $mes_post_text;

				$datos_post["category_url_slug"] = $portada_url_slug;//se borrara a futuro, no usar

				$datos_post["category_url_name"] = $portada_url_name;//se borrara a futuro, no usar

				$datos_post["portada_url_slug"]  = $portada_url_slug;//variable que se usara a partir de ahora para referirse a la que se usara de url

				$datos_post["portada_url_name"]   = $portada_url_name; //variable que se usara a partir de ahora para referirse a la que se usara de url

				$datos_post["portada_url_folder"] = $portada_url_folder;

				$datos_post["portada_url_id"]    = $portada_url_id;//variable que se usara a partir de ahora para referirse a la que se usara de url

				$datos_post["post_categories"]   = $all_categories;

				$datos_post["extra_data_ssi"]    = $extra_data_ssi;

				$datos_post["_dpsia_titulo_seoaio"] = get_field('_dpsia_titulo_seoaio', $post_id);

				$datos_post["_dpsia_resumen_seoaio"] = get_field('_dpsia_resumen_seoaio', $post_id);

				// CREAMOS EL ARCHIVO EN LA RUTA ESPECIFICADA

				@file_put_contents($folder . '/' . $slug_post . '.html', dashboard_static_html_create_html($datos_post));

				// Crear archivo de referencia SSI en frontend-posts-paths

				$cambio_slug_o_categoria = $es_edicion_real && ($old_category != $categoria_slug_folder || $old_post_slug != $slug_post);

				dashboard_static_html_create_ssi_reference(

					$categoria_slug_folder,

					$slug_post,

					$segment_url,

					$relative_path,

					$cambio_slug_o_categoria,

					$post_id,

					$old_category,

					$old_post_slug

				);

				// file_put_contents(__DIR__."/url.txt",$folder . '/' . $slug_post . '.html');

				$dpsDshUtils->sincronizacion_inmediata("sincroniza", $folder, $slug_post);


	
				if($post_status!="draft"){
					$draft_path = get_post_meta($post_id, '_dps_draft_path', true);
					if($draft_path && file_exists($draft_path)){
						unlink($draft_path);
						delete_post_meta($post_id,'_dps_draft_path');
					}
				}

				// SI SE EDITO VERIFICAMOS QUE EL PATH SEA EL MISMO

				if($update==true){

					// SI TIENE DATOS ANTERIORES

					if($old_category!=false && $old_date!=false && $old_post_slug!=false ){

						// SI LOS DATOS ACTUALES SON DISTINTOS A LOS ANTERIORES

						$old_folder = $base_path_save.'/'.$old_category.$old_date;

						$old_folder = str_replace(['////', '///', '//'], '/', $old_folder);

						if( $old_category != $categoria_slug_folder || $old_post_slug != $slug_post || $old_date != $url_date_format ){

							// ACTUALIZAMOS EL VALOR DE REDIRECT PARA QUE AL ENTRAR A LA NOTA VIEJA, SE VAYA A LA NUEVA
							if($post_status!="draft"){

								$datos_post["redirect"]	= 1;

								// CREAMOS EL ARCHIVO EN LA RUTA ESPECIFICADA

								file_put_contents($old_folder.'/'.$old_post_slug.'.html', dashboard_static_html_create_html($datos_post) );

								$dpsDshUtils->sincronizacion_inmediata("sincroniza",$old_folder,$slug_post);
							}
							elseif($post_status=="draft" && file_exists($old_folder.'/'.$old_post_slug.'.html')){
								unlink($old_folder.'/'.$old_post_slug.'.html');
							}

							

						}

					}

				}

			}

		}

	}

}

// CADA VEZ QUE SE ELIMINA UN POST

if(!function_exists('dashboard_static_html_delete_post')){

	function dashboard_static_html_delete_post( $post_id ) {

	    global $wpdb; // VARIABLE GLOBAL DE WORDPRESS

	    global $post_type, $_path_page_save; //VARIABLES DEFINIDAS EN EL ARCHIVO PRINCIPAL DEL PLUGIN

	    global $dpsDshUtils;

		$path_page     = $_path_page_save;

		$path_file     = '';

		$path_file_aux = '';

		$logs_base_path = get_option('dashboard_static_html_path_globals', '');
		
		$logs_path = $logs_base_path . 'logs';

		//ASIGNATION

		$dashboard_static_html_post_types = dpsDsh_getPostTypes();

		$base_path_save                   = get_option('dashboard_static_html_basepath_save', false);

		if ( in_array($post_type, $dashboard_static_html_post_types) ){

		    $category 		= get_post_meta($post_id, '_dashboard_static_html_old_category', true);

			$date 			= get_post_meta($post_id, '_dashboard_static_html_old_date', true);

			$post_slug 		= get_post_meta($post_id, '_dashboard_static_html_old_post_slug', true);

			if($base_path_save!=false and !empty($category) and !empty($date) and !empty($post_slug) ):

				$path_file     = $base_path_save.'/'.$category.$date.'/'.$post_slug.'.html';

				$path_file_aux = $base_path_save.'/'.$category.$date.'/';

			endif;

		}

		elseif( $post_type == 'page' ){

			$post_slug     = get_post_meta($post_id, '_dashboard_static_html_old_post_slug', true);

			$path_file     = $base_path_save.'/'.$path_page.'/'.$post_slug.'.html';

			$path_file_aux = $base_path_save.'/'.$path_page.'/';

		}

		$path_file     = str_replace(['////', '///', '//'], '/', $path_file);

		$path_file_aux = str_replace(['////', '///', '//'], '/', $path_file_aux);

		//DELETE FILE

		if( !empty($path_file) && file_exists($path_file) ):

			@unlink($path_file);

			$dpsDshUtils->sincronizacion_inmediata("elimina",$path_file,$post_slug);

		endif;

		//REVISAMOS EL PATH DEL BORRADOR SI AUN EXISTE

		$draft_path = $base_path_save . "/draft/" . $post_id . ".html";

		if (!empty($draft_path) && file_exists($draft_path)):

			@unlink($draft_path);

			$dpsDshUtils->sincronizacion_inmediata("elimina", $draft_path, $post_id);

		endif;

		//GUARDAR LOG DE ELIMINACIÓN - SOLO SI HAY RUTA DE ARCHIVO

		if (!empty($path_file) && (file_exists($path_file) || !empty($path_file))) {

			// Obtener tipo de contenido (siempre es noticia)

			$tipo_contenido = 'noticia';

			// Obtener ID del usuario actual

			$current_user_id = get_current_user_id();

			// Limpiar rutas con barras dobles

			$path_file_clean = str_replace(['////', '///', '//'], '/', $path_file);

			// Insertar en tabla holos_logs

			global $wpdb;

			$wpdb->insert(

				'holos_logs',

				array(

					'post_id' => $post_id,

					'tipo_contenido' => $tipo_contenido,

					'tipo_accion' => 'eliminacion',

					'path_archivo' => $path_file_clean,

					'usuario_id' => $current_user_id,

					'estatus' => 0

				),

				array('%d', '%s', '%s', '%s', '%d', '%d')

			);

			if ($wpdb->last_error) {

				error_log("ERROR dashboard_static_html_delete_post - No se pudo insertar en holos_logs: " . $wpdb->last_error);

			}

		}

	}

}

/**

 * CHANGES ALL POST LINKS TO THE FORMAT 'NEWSROOM/NEWS/YYYY/MM/DD/%POSTNAME%'

 *

 * @param  STRING  $URL  THE POST URL.

 * @param  WP_POST $POST THE POST.

 * @return STRING  $URL  THE MODIFIED URL.

 */

if(!function_exists('dashboard_static_html_change_post_links')){

	function dashboard_static_html_change_post_links( $url, $post ){

		$post_status = $post->post_status;
		$site_frontend_url = get_option( 'dashboard_static_html_url_front', '' );

		$dashboard_static_html_post_types = dpsDsh_getPostTypes();

		if(($post_status == "draft" || $post_status == "pending" ) && in_array($post->post_type, $dashboard_static_html_post_types) ){
			$url = $site_frontend_url."/draft/".$post->ID.".html";
			$segment_url       = dashboard_static_html_create_url_output_format($post, $url );
		}

		// elseif($post->post_type == "eldinamo_avisos" && $post_status != "draft" && in_array($post->post_type, $dashboard_static_html_post_types) ){

		// 	$url = $site_frontend_url."/avisos-legales/".$post->post_name.".html";

		// 	$segment_url       = dashboard_static_html_create_url_output_format($post, $url );

		// }

		
		
		elseif ( in_array($post->post_type, $dashboard_static_html_post_types) ){
			$segment_url       = dashboard_static_html_create_url_output_format($post, $url );

			//A LOS SITEMAP DE LOS PLUGINS DE SEO LES DA ANSIEDAD SINO SE DEJA LA URL DEL BACKEND
			if (strpos($_SERVER['REQUEST_URI'], 'sitemap') !== false && strpos($_SERVER['REQUEST_URI'], '.xml') !== false ) {
				$url               = site_url('').$segment_url;
			}
			else{
				$url               = $site_frontend_url.$segment_url;
			}
		}

	   return $url;

	}

}

/**

 * resetea el html por defecto de la galeria de wp

 *

 * @param  STRING  $string

 * @param  ARRAY $ATTR Atritbutos del shorcode de galeria.

 *

 * @return HTML GALERIA DE WP

 */

if(!function_exists('dashboard_static_html_new_template_gallery')){

	function dashboard_static_html_new_template_gallery($string, $attr){

		global $dpsDshUtils;

		$site_url = site_url();

		$html     = '';

		// consulta las imagenes

		// $posts = get_posts([

		// 	'include'   => $attr['ids'], 

		// 	'post_type' => 'attachment'

		// ]);

		$ids     = explode(',', $attr['ids']);

		$gallery = new WP_Query([

			'post__in'       => $ids, 

			'posts_per_page' => count($ids),

			'post_type'      => 'attachment',

			'post_status'    => 'inherit',

			'orderby'        => 'post__in'

		]);

		if(is_array($gallery->posts) && count($gallery->posts)>0):

			ob_start();

			?>

				<div class="gallery-wp gallery-wp-size-thumbnail">

					<?php foreach($gallery->posts as $media): ?>

						<?php 

							$thumb   = $dpsDshUtils->image_url.dpsDsh_getImagePostByIdImage($media->ID, 'thumbnail', $site_url, $dpsDshUtils->image_url );

							$full    = $dpsDshUtils->image_url.dpsDsh_getImagePostByIdImage($media->ID, 'large', $site_url, $dpsDshUtils->image_url );

							$caption = wp_get_attachment_caption($media->ID);

						?>

						<dl class="gallery-wp-item">

							<dt class="gallery-wp-icon landscape">

								<a href="<?php echo $full; ?>" >

									<img width="200" height="200" src="<?php echo $thumb; ?>" class="attachment-thumbnail size-thumbnail" alt="<?php echo esc_attr($caption); ?>" loading="lazy" />

								</a>

							</dt>

							<dd class="wp-caption-text gallery-wp-caption">

								<?php echo $caption; ?>

							</dd>

						</dl>

					<?php endforeach; ?>

					<br style="clear: both" />

				</div>

			<?php

			$html = ob_get_contents();

			ob_end_clean();

		endif;

		return $html;

	}

}

/**

 * Log media attachment updates

 *

 * @param int $post_id Attachment post ID

 * @param WP_Post $post_after Post object after update

 * @param WP_Post $post_before Post object before update

 */

function dashboard_static_html_log_media_update($post_id, $post_after, $post_before)

{

	// Obtener leyenda (excerpt es la leyenda de la imagen)

	$excerpt_before = $post_before->post_excerpt;

	$excerpt_after = $post_after->post_excerpt;

	// Verificar si hubo cambios en título, leyenda o descripción

	$title_changed = ($post_before->post_title !== $post_after->post_title);

	$excerpt_changed = ($excerpt_before !== $excerpt_after);

	$description_changed = ($post_before->post_content !== $post_after->post_content);

	// Si no hay cambios en estos campos, no crear log

	if (!$title_changed && !$excerpt_changed && !$description_changed) {

		return;

	}

	// Obtener rutas y nombres de archivo

	// get_attached_file con true retorna ruta completa, no necesita concatenar

	$full_path = get_attached_file($post_id, true);

	// Obtener ID del usuario actual

	$current_user_id = get_current_user_id();

	// Limpiar rutas con barras dobles

	$full_path = str_replace(['////', '///', '//'], '/', $full_path);

	// Insertar en tabla holos_logs

	global $wpdb;

	$wpdb->insert(

		'holos_logs',

		array(

			'post_id' => $post_id,

			'tipo_contenido' => 'medio',

			'tipo_accion' => 'actualizacion',

			'path_archivo' => $full_path,

			'usuario_id' => $current_user_id,

			'estatus' => 0

		),

		array('%d', '%s', '%s', '%s', '%d', '%d')

	);

	if ($wpdb->last_error) {

		error_log("ERROR dashboard_static_html_log_media_update - No se pudo insertar en holos_logs: " . $wpdb->last_error);

	}

}

if(!function_exists('add_ads_content_amp')){
    // Agrega div de publicidad para los amp. @Params:
    // $content= contenido de la nota. 
    // $spacing= indica cada cuantos bloques se agregara la publicidad, sino se define por defecto sera 1.
    function add_ads_content_amp($content, $spacing = 1){
        // Divide el contenido en bloques HTML principales (p, div, blockquote, amp-tiktok, amp-instagram, amp-twitter, amp-iframe, etc.)
        $pattern = '/(<(?:p|div|blockquote|h[1-6]|amp-tiktok|amp-instagram|amp-twitter|amp-iframe)[^>]*>.*?<\/(?:p|div|blockquote|h[1-6]|amp-tiktok|amp-instagram|amp-twitter|amp-iframe)>)/is';
        preg_match_all($pattern, $content, $matches);

        $bloques = $matches[0];
        $result = [];
        $ads_box = 0;

        foreach ($bloques as $i => $bloque) {
            $result[] = $bloque;
            // Inserta publicidad cada $spacing bloques
            if (($i + 1) % $spacing === 0) {
                $ads_box++;
                $result[] = '
                    <div class="the-banner">
                        <amp-ad 
                        width=336 height=280
                        type="doubleclick"
                        data-slot="<!--#echo encoding="none" var="ad_amp" default="" -->'.$ads_box.'"
                        data-multi-size="300x250">
                        </amp-ad>
                    </div>
                ';
            }
        }

        // Si quedaron partes fuera de los bloques principales, añádelas al final
        $resto = preg_split($pattern, $content);
        if (count($resto) > 1) {
            // El primer elemento es antes del primer bloque, los siguientes son entre bloques
            for ($j = 1; $j < count($resto); $j++) {
                $result[$j-1] .= $resto[$j];
            }
        }

        return implode("\n", $result);
    }
}

function convert_embeds_to_amp($content) {
    // Twitter
    $content = preg_replace_callback(
        '#<blockquote class="twitter-tweet".*?<a href="https://twitter\.com/[^/]+/status/(\d+)[^"]*".*?</blockquote>#is',
        function($matches) {
            $tweet_id = $matches[1];
            return '<amp-twitter width="375" height="472" layout="responsive" data-tweetid="' . $tweet_id . '"></amp-twitter>';
        },
        $content
    );

    // Instagram (nuevo formato con data-instgrm-permalink)
    $content = preg_replace_callback(
        '#<blockquote class="instagram-media"[^>]*data-instgrm-permalink="https://www\.instagram\.com/(?:p|reel)/([^/?]+)/?.*?"[^>]*>.*?</blockquote>#is',
        function($matches) {
            $shortcode = $matches[1];
            return '<amp-instagram data-shortcode="' . $shortcode . '" width="400" height="400" layout="responsive"></amp-instagram>';
        },
        $content
    );

    // Instagram (formato antiguo con <a href>)
    $content = preg_replace_callback(
        '#<blockquote class="instagram-media".*?<a href="https://www\.instagram\.com/(?:p|reel)/([^/]+)/".*?</blockquote>#is',
        function($matches) {
            $shortcode = $matches[1];
            return '<amp-instagram data-shortcode="' . $shortcode . '" width="400" height="400" layout="responsive"></amp-instagram>';
        },
        $content
    );

	// TikTok: acepta cualquier clase que contenga "tiktok-embed"
    $content = preg_replace_callback(
        '#<blockquote[^>]+class="[^"]*\btiktok-embed\b[^"]*"[^>]*data-video-id="(\d+)"[^>]*>.*?</blockquote>#is',
        function($matches) {
            $video_id = $matches[1];
            return '<amp-tiktok data-src="' . $video_id . '" width="325" height="575" layout="responsive"></amp-tiktok>';
        },
        $content
    );

    return $content;
}

function add_amp_scripts_if_needed($content, $scripts_string) {
    // 1. Detectar etiquetas AMP de redes sociales
    $amp_tags = [
        'amp-twitter'   => '<script async custom-element="amp-twitter" src="https://cdn.ampproject.org/v0/amp-twitter-0.1.js"></script>',
        'amp-instagram' => '<script async custom-element="amp-instagram" src="https://cdn.ampproject.org/v0/amp-instagram-0.1.js"></script>',
        'amp-tiktok'    => '<script async custom-element="amp-tiktok" src="https://cdn.ampproject.org/v0/amp-tiktok-0.1.js"></script>',
    ];

    $script_to_add = [];

    foreach ($amp_tags as $tag => $script) {
        if (stripos($content, '<' . $tag) !== false) {
            $script_to_add[$tag] = $script;

			$embed = str_replace('amp-', 'embed_', $tag);
			$embed_add[$embed] = 1;
        }
    }

    // 2. Verificar si los scripts ya están presentes en $scripts_string, si no, agregarlos
    foreach ($script_to_add as $tag => $script) {
        if (stripos($scripts_string, $script) === false) {
            $scripts_string .= "\n" . $script;
        }
    }

	// var_dump($embed_add); die();

	$response = array(
		'scripts_string' => $scripts_string,
		'embed_add'      => $embed_add
	);

    return $response;
}