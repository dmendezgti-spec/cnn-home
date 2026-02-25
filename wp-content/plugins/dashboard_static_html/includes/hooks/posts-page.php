<?php

add_action(	'save_post', 'dashboard_static_html_save_post_page', 11,3 );
add_filter( 'page_link', 'dashboard_static_html_change_page_links', 10, 2 );

// SE EJECUTA CADA VEZ QUE SE GUARDA UNA PAGINA, Y RECUPERA TODOS LOS DATOS NECESARIOS PARA GENERAR EL ARCHIVO SSI
if(!function_exists('dashboard_static_html_save_post_page')){
	function dashboard_static_html_save_post_page( $post_id, $post, $update ) {
		global $_path_page_save;//VARIABLE ASIGNADA EN EL ARCHIVO PRINCIPAL DEL PLUGIN
		global $dpsDshUtils;

		$multisite_bool                    = is_multisite();
		$site_url                          = site_url();
		$image_url                         = get_option('dashboard_static_html_url_image', '');
		$front_url                         = get_option('dashboard_static_html_url_front', '');
		$dashboard_static_html_default_cat = abs(get_option('dashboard_static_html_default_cat', 1));
		$array_post_type                   = ['page'];
		$array_status_post                 = array('publish', 'future', 'private', 'draft');
		$path_page                         = $_path_page_save;
		if( empty($image_url) )
			$image_url = $site_url;
		if( empty($dashboard_static_html_default_cat) )
			$dashboard_static_html_default_cat = 1;
		
		
		//****************************************************************************
		// VERIFICAMOS SI EL POST ESTA EN REVISION Y NO SEA PUBLISH, FUTURE, PRIVATE, DRAFT
		$post_status = strtolower(get_post_status($post_id));
		if ( wp_is_post_revision( $post_id ) 
				|| wp_is_post_autosave($post_id) 
					|| !in_array($post_status, $array_status_post )  
						|| !in_array($post->post_type, $array_post_type ) ):

			return false;
		endif;
		//****************************************************************************

		
		//****************************************************************************
		if( (isset($_REQUEST['action']) and (string)strtolower($_REQUEST['action'])=='untrash') or 
				(isset($_REQUEST['action2']) and (string)strtolower($_REQUEST['action2'])=='untrash') )
			return false;
		//****************************************************************************

		//****************************************************************************
		//ASIGNAMOS RUTA DE GUARDADO
		$base_path_save = get_option('dashboard_static_html_basepath_save', false);
		//****************************************************************************
		
		
		//****************************************************************************
		//ASIGNAMOS DATOS DEL AUTOR
		$autor_post        = get_the_author_meta('display_name', $post->post_author);
		$slug_autor_post   = get_the_author_meta('user_nicename', $post->post_author);
		$post_autor_correo = get_the_author_meta('user_email', $post->post_author);
		$autor_post        = dashboard_static_html_sanitize_string( $autor_post );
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
		//ASIGNAMOS LA IMAGEN POR DEFECTO
		$thumbID           = get_post_thumbnail_id( $post_id );
		$imagen_post       = '';
		$imagen_post_alt   = '';
		$imagen_post_title = '';
		if( !empty($thumbID) ){
			$imagen_post = wp_get_attachment_image_src( $thumbID, 'large' ); // Sustituir por thumbnail, medium, large o full
			if($imagen_post==false){
				$imagen_post = wp_get_attachment_image_src( $thumbID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
			}
			$imagen_post_alt   = get_post_meta($thumbID, '_wp_attachment_image_alt', true);
			$imagen_post_title = get_post_field('post_title', $thumbID);

			$imagen_post_alt   = dashboard_static_html_sanitize_string( stripslashes($imagen_post_alt) );
			$imagen_post_title = dashboard_static_html_sanitize_string( stripslashes($imagen_post_title) );

			if( $imagen_post!=false ){
				$imagen_post = $imagen_post[0];
				$imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post, $site_url, $image_url);
	        }
	        else{
	            $imagen_post = '';
	        }
		}
		//****************************************************************************

		// DATOS EXTRAS (AFC)
		if( class_exists('acf') ) {

			$page_comercial = array();

            $datos_comercial = get_field('_dps_page_comercial', $post_id);

			// var_dump($datos_comercial); die();

			// VERIFICA QUE NO ESTE VACIO
			if(!empty($datos_comercial)){

				// VERIFICA QUE LA OPCION ESTE ACTIVO
				if($datos_comercial['_pagina_comercial']){

					// OBTENERMOS LA LA IMAGEN
					if (isset($datos_comercial['_imagen_brochure_principal']) && !empty($datos_comercial['_imagen_brochure_principal'])) {
						$imagen_b_com = wp_make_link_relative($datos_comercial['_imagen_brochure_principal']); 
						$imagen_b_com = str_replace('/wp-content/uploads', '', $imagen_b_com ); 
						$imagen_b_com = $image_url.$imagen_b_com;  
					}
					$page_comercial['imagen'] = $imagen_b_com;

					// OBTENEMOS EL ARCHIVO
					if (isset($datos_comercial['_archivo_brochure_principal']) && !empty($datos_comercial['_archivo_brochure_principal'])) {
						$archivo_b_com = wp_make_link_relative($datos_comercial['_archivo_brochure_principal']); 
						$archivo_b_com = str_replace('/wp-content/uploads', '', $archivo_b_com ); 
						$archivo_b_com = $image_url.$archivo_b_com;  
					}

					$page_comercial['archivo'] = $archivo_b_com;

					if (isset($datos_comercial['_brochure_por_programas']) && !empty($datos_comercial['_brochure_por_programas'])) {
						$programas = array();
						foreach($datos_comercial['_brochure_por_programas'] as $key => $programa){

							if($programa['_brochure_por_programas_mostrar']){

								$imagen_b_pro = wp_make_link_relative( $programa['_brochure_por_programas_imagen']); 
								$imagen_b_pro = str_replace('/wp-content/uploads', '', $imagen_b_pro ); 
								$imagen_b_pro = $image_url.$imagen_b_pro; 
								$programas['imagen'] = $imagen_b_pro;
	
								$archivo_b_pro = wp_make_link_relative( $programa['_brochure_por_programas_archivo']); 
								$archivo_b_pro = str_replace('/wp-content/uploads', '', $archivo_b_pro ); 
								$archivo_b_pro = $image_url.$archivo_b_pro;  
								$programas['archivo'] = $archivo_b_pro;
	
								// Agregar $programas al array $page_comercial sin perder los datos anteriores
								$page_comercial['programas'][] = $programas;
							}							

						}
					}

				}

			}

			// var_dump($page_comercial); die();

        }

		//****************************************************************************
		// EXTRA DATA POST TYPE
		$extra_data_ssi = dashboard_static_html_data_by_type($post->post_type, $post);
		//****************************************************************************

		if($base_path_save!=false && $slug_post!=false ){

			//CREAMOS LA CARPETA
			$folder       = $base_path_save.'/'.$path_page;

			$ancestors = get_post_ancestors($post_id);
			foreach (array_reverse($ancestors) as $ancestor_id) {
				$folder .= '/' . get_post($ancestor_id)->post_name;
			}

			$folder       = str_replace(['//','///','////'], '/', $folder);
			$folder_padre = wp_mkdir_p( $folder );

			// CAMBIAMOS EL PERMISO DE LA CARPETA
			$dpsDshUtils->change_permissions_folder($base_path_save, $path_page);
			

			if( $folder_padre ){

				// SANITIZE POST TITLE - POST CONTENT
				$post_title    = get_the_title($post); //SANITIZA EL TITULO
				$post_title    = dashboard_static_html_sanitize_string($post_title);
				// $post_title = str_replace(array('$'), array('&#36;'), stripslashes($post_title) );

				$post_content = stripslashes($post->post_content);
				$post_content = apply_filters('the_content', $post_content);
				$post_content = str_replace(array('$', '\''), array('&#36;', '&#39;'), $post_content );
				$post_content = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $post_content);//QUITAMOS COMENTARIOS

				// SANITIZE POST EXCERPT
				$post_excerpt = stripslashes($post->post_excerpt);
				$post_excerpt = dashboard_static_html_sanitize_string( stripslashes($post_excerpt) );

				// CREAMOS POST EXCERT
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

				//REEMPLAZAMOS LA URL DE LAS IMAGENES
				if(strtolower($site_url)!=strtolower($image_url) )
	            	$post_content = str_replace($site_url.'/wp-content/uploads', $image_url, $post_content );
	  

	            // RECUPERAMOS CATEGORIA, DATE, SLUG POST
	            if($update==true){
					//SI SE EDITO EL SLUG DEL POST, ACTUALIZAMOS
					$old_post_slug 	= get_post_meta($post_id, '_dashboard_static_html_old_post_slug', true);
				}

				// ACTUALIZAMOS SLUG POST
				update_post_meta( $post_id, '_dashboard_static_html_old_post_slug', $slug_post );

				// ASIGNAMOS URL DESPUES DE ACTUALIZAR LOS META NECESARIOS
				$segment_url = dashboard_static_html_create_url_output_format_page($post);

				$segment_url = str_replace("//","/",$segment_url);

				// ************************************************************
				// EN CASO DE ASIGNAR MAS DATOS ADICIONALES A LA VARIABLE $extra_data_ssi FUERA DE LA FUNCION, 
				// SE PUEDE HACER DE ESTA FORMA: SE CREA UN NUEVO ARRAY Y SE HACE EL MERGE CON EL ARRAY ANTERIOR
				$extra_data_ssi_aux   = [];
				$extra_data_ssi_aux[] = ['name'=>'post_fecha_update_raw', 'value'=>$post_fecha_update_raw];

				//PAGINA COMERCIAL
				$extra_data_ssi_aux[] = ['name'=>'page_comercial_imagen', 'value'=>$page_comercial['imagen']];
				$extra_data_ssi_aux[] = ['name'=>'page_comercial_archivo', 'value'=>$page_comercial['archivo']];
				$extra_data_ssi_aux[] = ['name'=>'page_comercial_programas', 'value'=>json_encode($page_comercial['programas'], true)];
				

				$extra_data_ssi       = array_merge($extra_data_ssi, $extra_data_ssi_aux);
				// ************************************************************

				// ASIGNAMOS BASICOS NECESARIOS PARA CREAR EL ARCHIVO CON VARIABLES SSI
				$datos_post                      = array();
				$datos_post["post_id"]           = $post_id;
				$datos_post["post_type"]         = $post->post_type;
				$datos_post["post_slug"]         = $slug_post;
				$datos_post["thumbID"]           = $thumbID;
				$datos_post["post_title"]        = $post_title;
				$datos_post["post_content"]      = $post_content;
				$datos_post["post_scripts_amp"]  = '';
				$datos_post["post_content_amp"]  = '';
				$datos_post["post_excerpt"]      = $post_excerpt;
				$datos_post["post_excerpt_auto"] = $post_excerpt_auto;
				$datos_post["post_autor"]        = $autor_post;
				$datos_post["post_autor_slug"]   = $slug_autor_post;
				$datos_post["post_autor_correo"] = $post_autor_correo;
				$datos_post["post_fecha_raw"]    = $post_fecha_raw;
				$datos_post["post_fecha"]        = $dia_post.' de '.$mes_post_text.' '.$anio_post;
				$datos_post["post_image_alt"]    = $imagen_post_alt;
				$datos_post["post_image"]        = $imagen_post;
				$datos_post["image_post_title"]  = $imagen_post_title;
				$datos_post["post_tags"]         = '';
				$datos_post["segment_url"]       = $segment_url;
				$datos_post["redirect"]          = 0;
				$datos_post["related_posts"]     = '[]';
				$datos_post["post_keywords"]     = '';
				$datos_post["post_year"]         = $anio_post;
				$datos_post["post_month"]        = $mes_post;
				$datos_post["post_day"]          = $dia_post;
				$datos_post["post_hora"]         = $post_hora;
				$datos_post["category_url_slug"] = '';
				$datos_post["category_url_name"] = '';
				$datos_post["post_categories"]   = '';
				$datos_post["extra_data_ssi"]    = $extra_data_ssi;
				// CREAMOS EL ARCHIVO EN LA RUTA ESPECIFICADA
				@file_put_contents($folder.'/'.$slug_post.'.html', dashboard_static_html_create_html($datos_post) );

				// SI SE EDITO VERIFICAMOS QUE EL PATH SEA EL MISMO
				if($update==true){
					// SI TIENE DATOS ANTERIORES
					if($old_post_slug!=false ){
						// SI LOS DATOS ACTUALES SON DISTINTOS A LOS ANTERIORES
						$old_folder = $base_path_save.'/'.$path_page;
						$old_folder = str_replace(['//','///','////'], '/', $old_folder);
						if( $old_post_slug != $slug_post ){
							// ACTUALIZAMOS EL VALOR DE REDIRECT PARA QUE AL ENTRAR A LA NOTA VIEJA, SE VAYA A LA NUEVA
							$datos_post["redirect"]	= 1;
							// CREAMOS EL ARCHIVO EN LA RUTA ESPECIFICADA
							@file_put_contents($old_folder.'/'.$old_post_slug.'.html', dashboard_static_html_create_html($datos_post) );
						}
					}
				}

			}
		}
	}
}

// CHANGES ALL PAGE LINKS TO THE FORMAT 'page/slug-page.html'
if(!function_exists('dashboard_static_html_change_page_links')){
	function dashboard_static_html_change_page_links( $url, $post_id ) {
		global $_path_page_save;//VARIABLES DEFINIDAS EN EL ARCHIVO PRINCIPAL DEL PLUGIN
		$site_frontend_url = get_option( 'dashboard_static_html_url_front', '' );
		$segment_url       = dashboard_static_html_create_url_output_format_page($post_id, $url );
		$segment_url       = str_replace("//","/",$segment_url);

		//A LOS SITEMAP DE LOS PLUGINS DE SEO LES DA ANSIEDAD SINO SE DEJA LA URL DEL BACKEND
		if (strpos($_SERVER['REQUEST_URI'], 'sitemap') !== false && strpos($_SERVER['REQUEST_URI'], '.xml') !== false ) {
			$url               = site_url('').$segment_url;
		}
		else{
			$url               = $site_frontend_url.$segment_url;
		}

	    return $url;
	}
}
