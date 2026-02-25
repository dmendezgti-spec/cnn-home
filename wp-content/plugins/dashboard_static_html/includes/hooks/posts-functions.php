<?php 

if (!function_exists('holos_cross_yoast_category_url')) {

	function holos_cross_yoast_category_url($post_id){

		//REVISAREMOS SI ANTES TENIA UNA CATEGORIA URL NORMAL

		$main_cat_id = null;

		if(isset($_REQUEST["yoast_wpseo_primary_category_term"]) && !empty($_REQUEST["yoast_wpseo_primary_category_term"])){

			$primary_cat_id = absint($_REQUEST['yoast_wpseo_primary_category_term']);

		}

		else {

			$primary_cat_id = get_post_meta($post_id, '_dashboard_static_html_category_url', true);

			if(!$primary_cat_id){

				$primary_cat_id = get_post_meta( $post_id, '_yoast_wpseo_primary_category', true );

			}

		}

		// 1. Categorías del post

		$categories = get_the_category( $post_id );

		// Esto casi nunca pasa en save_post, solo si el post es de un tipo sin taxonomías.

		if ( empty( $categories ) ) {

			$categories = array();

		}

		// 3. Validar que la categoría principal exista y esté asignada

		if ( $primary_cat_id ) {

			foreach ( $categories as $cat ) {

				if ( (int) $cat->term_id === (int) $primary_cat_id ) {

					$main_cat_id = $cat->term_id;

					break;

				}

			}

		}

		else{

			// 4. Si no hay categoría principal válida → usar la primera categoría asignada

			$main_cat_id = $categories[0]->term_id;

		}

		return $main_cat_id;

	}

}

if (!function_exists('holos_vanilla_category_url')) {

	function holos_vanilla_category_url($post_id){

		global $dashboard_static_html_default_cat;

		$_dashboard_static_html_category_url = $dashboard_static_html_default_cat;

		if (isset($_REQUEST['_dashboard_static_html_category_url'])) {

			$_dashboard_static_html_category_url = absint($_REQUEST['_dashboard_static_html_category_url']);

		} else {

			$_dashboard_static_html_category_url = get_post_meta($post_id, '_dashboard_static_html_category_url', true);

		}

		return $_dashboard_static_html_category_url;

	}

}

// Crea archivo de referencia SSI en frontend-posts-paths
if (!function_exists('dashboard_static_html_create_ssi_reference')) {

	function dashboard_static_html_create_ssi_reference($categoria_slug_folder, $slug_post, $segment_url, $relative_path, $es_redirect = false, $post_id = null, $old_categoria_slug_folder = null, $old_slug_post = null)

	{

		// $referencia_base_path = "C:/laragon/www/p7-newfront/static/frontend-posts-paths";

		$referencia_base_path = get_option('dashboard_reference_html_basepath_save', '');

		// var_dump($referencia_base_path); die();

		$referencia_folder_path = $referencia_base_path . '/' . $categoria_slug_folder;

		// Limpiar las barras dobles/triples

		$referencia_folder_path = str_replace(['////', '///', '//'], '/', $referencia_folder_path);

		// CREAR EL DIRECTORIO SI NO EXISTE (incluye subcarpetas)

		if (!wp_mkdir_p($referencia_folder_path)) {

				error_log("ERROR dashboard_static_html_create_ssi_reference - No se pudo crear directorio: " . $referencia_folder_path);

			return false;

		}

		// Generar contenido según tipo

		if ($es_redirect) {

			// ELIMINAR ARCHIVO ANTIGUO si existe

			if ($old_categoria_slug_folder !== null && $old_slug_post !== null) {

				$old_referencia_folder_path = $referencia_base_path . '/' . $old_categoria_slug_folder;

				$old_referencia_folder_path = str_replace(['////', '///', '//'], '/', $old_referencia_folder_path);

				$old_file_path = $old_referencia_folder_path . '/' . $old_slug_post . '.html';

				if (file_exists($old_file_path)) {

					if (@unlink($old_file_path)) {

						// Archivo antiguo eliminado

					} else {

						error_log("ERROR - No se pudo eliminar archivo antiguo: " . $old_file_path);

					}

				}

			}

			// GUARDAR/ACTUALIZAR REDIRECCIÓN EN LA BASE DE DATOS (CON CASCADA)

			if ($post_id !== null && $old_categoria_slug_folder !== null && $old_slug_post !== null) {

				global $wpdb;

				// Construir URL antigua (con valores ANTIGUOS) y nueva (con valores ACTUALES)

				// AMBAS SIN FECHA - Formato consistente

				$old_url = '/' . $old_categoria_slug_folder . '/' . $old_slug_post . '/';

				$new_url = '/' . $categoria_slug_folder . '/' . $slug_post . '/';				// Limpiar URLs

				$old_url = str_replace(['////', '///', '//'], '/', $old_url);

				$new_url = str_replace(['////', '///', '//'], '/', $new_url);

				error_log("REDIRECT PROCESSING - OLD: " . $old_url . " → NEW: " . $new_url);

				// PASO 1: Verificar si old_url == new_url (redirección redundante)

				if ($old_url === $new_url) {

					// Eliminando entrada si existe

					// Eliminar entrada redundante de la base de datos

					$wpdb->delete(

						'holos_redirections',

						array('old_uri' => sanitize_text_field($old_url)),

						array('%s')

					);

					// NO crear archivo de referencia, salir del bloque

					return true;

				}

				// PASO 2: Actualizar redirecciones en cascada

				// Si existen URLs que apuntan a $old_url O a la versión sin fecha, actualizarlas para que apunten a $new_url

				// Ejemplo: A→B existe, ahora B→C, entonces actualizar A→C

				// Buscar por URL completa con fecha

				$redirects_to_update = $wpdb->get_results($wpdb->prepare(

					"SELECT old_uri FROM holos_redirections WHERE new_uri = %s",

					$old_url

				));				// También buscar por URL corta sin fecha (segment_url previo)

				// Construir la URL corta anterior

				$old_url_short = '/' . $old_categoria_slug_folder . '/' . $old_slug_post . '/';

				$old_url_short = str_replace(['////', '///', '//'], '/', $old_url_short);

				$redirects_to_update_short = $wpdb->get_results($wpdb->prepare(

					"SELECT old_uri FROM holos_redirections WHERE new_uri = %s AND new_uri != old_uri",

					$old_url_short

				));				// Combinar ambos resultados

				$all_redirects_to_update = array_merge(

					is_array($redirects_to_update) ? $redirects_to_update : [],

					is_array($redirects_to_update_short) ? $redirects_to_update_short : []

				);

				// Eliminar duplicados basados en 'old'

				$seen = [];

				$all_redirects_to_update = array_filter($all_redirects_to_update, function ($item) use (&$seen) {

					if (in_array($item->old_uri, $seen)) {

						return false;

					}

					$seen[] = $item->old_uri;

					return true;

				});

				if (!empty($all_redirects_to_update)) {

					error_log("🔄 CASCADA: Encontradas " . count($all_redirects_to_update) . " redirecciones que apuntan a " . $old_url);

					foreach ($all_redirects_to_update as $redirect_item) {

						// Actualizar cada entrada para que apunte a la nueva URL

						$updated = $wpdb->update(

							'holos_redirections',

							array('new_uri' => sanitize_text_field($new_url)),

							array('old_uri' => $redirect_item->old_uri),

							array('%s'),

							array('%s')

						);

						if ($updated !== false) {

							error_log("  ✅ Actualizado: " . $redirect_item->old_uri . " → " . $new_url);

						} else {

							error_log("  ❌ Error actualizando: " . $redirect_item->old_uri);

						}

					}

				}			// PASO 3: Verificar si ya existe una entrada para old_url

				$existing_redirect = $wpdb->get_row($wpdb->prepare(

					"SELECT * FROM holos_redirections WHERE old_uri = %s",

					$old_url

				));

				if ($existing_redirect) {

					// Ya existe, actualizar

					error_log("📝 ACTUALIZANDO redirección existente: " . $old_url);

					$wpdb->update(

						'holos_redirections',

						array(

							'post_id' => absint($post_id),

							'new_uri' => sanitize_text_field($new_url),

							'user_id' => absint(get_current_user_id()),

						),

						array('old_uri' => sanitize_text_field($old_url)),

						array('%d', '%s', '%d', '%d'),

						array('%s')

					);

					if ($wpdb->last_error) {

						error_log("❌ ERROR actualizando redirección: " . $wpdb->last_error);

					} 

				} else {

					// No existe, insertar nueva

					$wpdb->insert(

						'holos_redirections',

						array(

							'post_id' => absint($post_id),

							'old_uri' => sanitize_text_field($old_url),

							'new_uri' => sanitize_text_field($new_url),

							'user_id' => absint(get_current_user_id()),

						),

						array('%d', '%s', '%s', '%d', '%d')

					);

					if ($wpdb->last_error) {

						error_log("❌ ERROR insertando redirección: " . $wpdb->last_error);

					} else {

						error_log("✅ Redirección insertada: " . $old_url . " → " . $new_url);

					}

				}

				// PASO 4: Limpiar posibles redirecciones redundantes generadas

				// Si old_url apuntaba a algún lugar, eliminar esa entrada (ya no es necesaria)

				$wpdb->delete(

					'holos_redirections',

					array('new_uri' => sanitize_text_field($old_url)),

					array('%s')

				);

			}

			// Obtener tipo de contenido

			$post_obj = get_post($post_id);

			$post_type = $post_obj->post_type;

			$tipo_contenido = ($post_type === 'attachment') ? 'medio' : 'noticia';

			// Obtener ID del usuario actual

			$current_user_id = get_current_user_id();

			// Insertar en tabla holos_logs

			global $wpdb;

			$old_reference_file_path = $referencia_base_path . '/' . $old_categoria_slug_folder . '/' . $old_slug_post . '.html';

			// Limpiar rutas con barras dobles

			$old_reference_file_path = str_replace(['////', '///', '//'], '/', $old_reference_file_path);

			$wpdb->insert(

				'holos_logs',

				array(

					'post_id' => $post_id,

					'tipo_contenido' => $tipo_contenido,

					'tipo_accion' => 'actualizacion',

					'path_archivo' => $old_reference_file_path,

					'usuario_id' => $current_user_id,

					'estatus' => 0

				),

				array('%d', '%s', '%s', '%s', '%d', '%d')

			);

			if ($wpdb->last_error) {

				error_log("ERROR dashboard_static_html_create_ssi_reference - No se pudo insertar en holos_logs: " . $wpdb->last_error);

			}

		}

		// Determinar el contenido del archivo de referencia

		if (!isset($referencia_content)) {

			// SSI include completo para archivos normales (y también para redirects)

			$referencia_content = '

				<!--#include virtual="/' . $relative_path . '/' . $slug_post . '.html?$QUERY_STRING" -->';

			//error_log("DEBUG: Contenido generado: " . $referencia_content);

		}

		$result = file_put_contents($referencia_folder_path . '/' . $slug_post . '.html', $referencia_content);

		if ($result === false) {

			error_log("ERROR dashboard_static_html_create_ssi_reference - No se pudo escribir archivo: " .

				$referencia_folder_path . '/' . $slug_post . '.html');

			return false;

		}

		// GUARDAR LOG SI NO ES REDIRECT (redirect ya tiene su propio log)

		if (!$es_redirect && isset($post_id) && !empty($post_id)) {

			global $wpdb;

			

			// Obtener tipo de contenido

			$post_obj = get_post($post_id);

			$post_type = $post_obj ? $post_obj->post_type : 'post';

			$tipo_contenido = ($post_type === 'attachment') ? 'medio' : 'noticia';

			

			// Obtener ID del usuario actual

			$current_user_id = get_current_user_id();

			

			// Construir path del archivo

			$file_path = $referencia_folder_path . '/' . $slug_post . '.html';

			$file_path = str_replace(['////', '///', '//'], '/', $file_path);

			

			// Insertar en tabla holos_logs

			$wpdb->insert(

				'holos_logs',

				array(

					'post_id' => $post_id,

					'tipo_contenido' => $tipo_contenido,

					'tipo_accion' => 'creacion_referencia',

					'path_archivo' => $file_path,

					'usuario_id' => $current_user_id,

					'estatus' => 0

				),

				array('%d', '%s', '%s', '%s', '%d', '%d')

			);

			

			if ($wpdb->last_error) {

				error_log("ERROR dashboard_static_html_create_ssi_reference - No se pudo insertar en holos_logs: " . $wpdb->last_error);

			}

		}

		return true;

	}

}

// CREA VARIABLES HTML SSI
if(!function_exists('dashboard_static_html_create_html')){

	function dashboard_static_html_create_html($data){

		// VARIABLES BASE

		$html='';

		// $html.="<!--#include file='/device_checker_ssi.html.html' -->\n";

		$html.='<!--#set var="query_vars" value="$QUERY_STRING" -->';

		$html.="\n";

		$html.='<!--#set var="request_uri" value="$REQUEST_URI" -->';

		$html.="\n";

		$html.='<!--#set var="user_agent_client" value="$HTTP_USER_AGENT" -->';

		$html.="\n";

		$html.='<!--#set var="referer_uri" value="$HTTP_REFERER" -->';

		$html.="\n";

		$html.="<!--#set var='post_id' value='".$data['post_id']."' -->\n";

		$html.="<!--#set var='post_type' value='".$data['post_type']."' -->\n";

		$html.="<!--#set var='post_slug' value='".$data['post_slug']."' -->\n";

		// Usar title_seo si existe, sino usar post_title

		$html .= "<!--#set var='post_title' value='" . $data['post_title'] . "' -->\n";

		// AGREGAMOS LOS BLOQUES DE CONTENIDO

		// Si existe post_content_array (JSON), lo usamos; sino, usamos post_content original

		if (isset($data['post_content_array']) && !empty($data['post_content_array'])) {

			// Guardamos el array JSON en una variable separada

			$html .= "<!--#set var='post_content_array' value='" . $data['post_content_array'] . "' -->\n";

			// Para retrocompatibilidad, también guardamos post_content con el HTML original

			if (isset($data['post_content']) && !empty($data['post_content'])) {

				$html .= "<!--#set var='post_content' value='" . $data['post_content'] . "' -->\n";

			}

		} else {

			// Fallback: usar post_content original si no hay array

			if (isset($data['post_content']) && !empty($data['post_content'])) {

				$html .= "<!--#set var='post_content' value='" . $data['post_content'] . "' -->\n";

			}

		}

		$html.="<!--#set var='post_scripts_amp' value='".$data['post_scripts_amp']."' -->\n";

		$html.="<!--#set var='post_content_amp' value='".$data['post_content_amp']."' -->\n";

		$html.="<!--#set var='post_excerpt' value='".$data['post_excerpt']."' -->\n";

		$html.="<!--#set var='post_excerpt_auto' value='".$data['post_excerpt_auto']."' -->\n";

		$html.="<!--#set var='post_autor' value='".$data['post_autor']."' -->\n";

		$html.="<!--#set var='post_autor_slug' value='".$data['post_autor_slug']."' -->\n";

		$html.="<!--#set var='post_autor_avatar' value='".$data['post_autor_avatar']."' -->\n";

		$html.="<!--#set var='post_autor_correo' value='".$data['post_autor_correo']."' -->\n";

		$html.="<!--#set var='post_fecha_raw' value='".$data['post_fecha_raw']."' -->\n";

		$html.="<!--#set var='post_fecha' value='".$data['post_fecha']."' -->\n";

		$html.="<!--#set var='post_image_alt' value='".$data['post_image_alt']."' -->\n";//IMAGEN Y ALT POR DEFECTO

		$html.="<!--#set var='post_image' value='".$data['post_image']."' -->\n";//IMAGEN Y ALT POR DEFECTO

		$html.="<!--#set var='image_post_title' value='".$data['image_post_title']."' -->\n";//TITLE DE LA IMAGEN

		$html .= "<!--#set var='image_caption' value='" . $data['image_caption'] . "' -->\n"; //CAPTION DE LA IMAGEN
		
		$html.="<!--#set var='related_posts' value='".$data['related_posts']."' -->\n";

		$html.="<!--#set var='post_year' value='".$data['post_year']."' -->\n";

		$html.="<!--#set var='post_month' value='".$data['post_month']."' -->\n";

		$html.="<!--#set var='post_month_text' value='".$data['post_month_text']."' -->\n";

		$html.="<!--#set var='post_day' value='".$data['post_day']."' -->\n";

		$html.="<!--#set var='post_hora' value='".$data['post_hora']."' -->\n";

		$html.="<!--#set var='category_url_name' value='".$data['category_url_name']."' -->\n";

		$html.="<!--#set var='category_url_slug' value='".$data['category_url_slug']."' -->\n";

		$html.="<!--#set var='portada_url_name' value='".$data['portada_url_name']."' -->\n";

		$html.="<!--#set var='portada_url_slug' value='".$data['portada_url_slug']."' -->\n";

		$html .= "<!--#set var='portada_url_folder' value='" . $data['portada_url_folder'] . "' -->\n";
		
		$html.="<!--#set var='portada_url_id' value='".$data['portada_url_id']."' -->\n";

		$html.="<!--#set var='post_categories' value='".$data['post_categories']."' -->\n";

		$html.="<!--#set var='url_redirect' value='".(int)$data['redirect']."' -->\n";

		$html.="<!--#set var='post_keywords' value='".$data['post_keywords']."' -->\n";		

		if(!empty($data['post_tags']))

			$html .= "<!--#set var='post_tags' value='" . $data['post_tags'] . "' -->\n";

		$html .= "<!--#set var='segment_url' value='" . $data['segment_url'] . "' -->\n";

		if (isset($data['_dpsia_titulo_seoaio']) && !empty($data['_dpsia_titulo_seoaio'])) {

			$html .= "<!--#set var='title_seo' value='" . dashboard_static_html_sanitize_ssi_field($data['_dpsia_titulo_seoaio']) . "' -->\n";

		}

		if (isset($data['_dpsia_resumen_seoaio']) && !empty($data['_dpsia_resumen_seoaio'])) {

			$html .= "<!--#set var='summary' value='" . dashboard_static_html_sanitize_ssi_field($data['_dpsia_resumen_seoaio']) . "' -->\n";

		}

		//original title

		$html .= "<!--#set var='original_title' value='" . $data['post_title'] . "' -->\n";

		//AGREGAMOS RUDO SOLO SI LA NOTA TIENE VIDEO DE RUDO Y

		// NO TIENE VIDEO YT SELECCIONADO PARA MOSTRAR

		$evaluate_rudo = true;

		$found_yt = array_filter($data["extra_data_ssi"], function ($item) {

			return isset($item['name']) && $item['name'] === 'key_video_destacado_yt';

		});

		$found_yt = !empty($found_yt);

		if ($found_yt) {

			$evaluate_rudo = false;

		}

		$dps_rudo = array();

		if ($evaluate_rudo) {

			$dps_rudo = dashboard_static_html_get_rudo_data($data['post_id']);

		}

		if(is_array($dps_rudo) && count($dps_rudo)>0){

			// var_dump($dps_rudo);

			// die;

			if( isset($dps_rudo['multiple']) && is_array($dps_rudo['videos']) && count($dps_rudo['videos'])>0 ){

				$html     .= "<!--#set var='dps_rudo' value='".json_encode($dps_rudo, true)."' -->\n";

				$html_amp = dashboard_static_html_dps_rudo_embed_amp($dps_rudo, $data['post_scripts_amp']);

				if(!empty($html_amp))

					$html.= $html_amp;

				if (isset($dps_rudo['videos'][0]['key']) && !empty($dps_rudo['videos'][0]['key'])) {

					$html     .= "<!--#set var='dps_rudo_key' value='".$dps_rudo['videos'][0]['key']."' -->\n";

				}

			}

		}

		//*************************************************************

		//*************************************************************

		//AGREGAMOS LAS IMAGENES ADICIONALES (CUTS), SI ES QUE HAY

		$html.=dashboard_static_html_image_cuts($data['thumbID']);

		//*************************************************************

		if (isset($data['extra_data_ssi']) && is_array($data['extra_data_ssi'])) {

			$html.=dashboard_static_html_set_extra_data_ssi($data['extra_data_ssi']);

		}

		// INCLUDE ARCHIVO SETTING

		$html .= "<!--#include virtual='/settings.html' -->\n";

		// GUARDAR LOG EN holos_logs

		if (isset($data['post_id']) && !empty($data['post_id'])) {

			global $wpdb;

			

			// Obtener tipo de contenido

			$post_obj = get_post($data['post_id']);

			$post_type = $post_obj ? $post_obj->post_type : 'post';

			$tipo_contenido = ($post_type === 'attachment') ? 'medio' : 'noticia';

			

			// Obtener ID del usuario actual

			$current_user_id = get_current_user_id();

			

			// Construir path del archivo

			$path_archivo = get_option('dashboard_reference_html_basepath_save', '') . '/' . $data['segment_url'] . '.html';

			$path_archivo = str_replace(['////', '///', '//'], '/', $path_archivo);

			

			// Insertar en tabla holos_logs

			$wpdb->insert(

				'holos_logs',

				array(

					'post_id' => $data['post_id'],

					'tipo_contenido' => $tipo_contenido,

					'tipo_accion' => 'creacion',

					'path_archivo' => $path_archivo,

					'usuario_id' => $current_user_id,

					'estatus' => 0

				),

				array('%d', '%s', '%s', '%s', '%d', '%d')

			);

			

			if ($wpdb->last_error) {

				error_log("ERROR dashboard_static_html_create_html - No se pudo insertar en holos_logs: " . $wpdb->last_error);

			}

		}

		return $html;

	}

}

// CARGA VARIABLES SSI DE UN ARRAY
if(!function_exists('dashboard_static_html_set_extra_data_ssi')){

	function dashboard_static_html_set_extra_data_ssi($extras){

		// VARIABLES

		$html = '';

		if(is_array($extras) && count($extras)>0 ):

			foreach ($extras as $key => $value) {

				if(isset($value['name']) && isset($value['value']))

					$html.="<!--#set var='".trim($value['name'])."' value='".$value['value']."' -->\n";

			}

		endif;

		return $html;

	}

}

// CARGA IMAGENES (RECORTES) DEL POST EN VARIABLES SSI
if(!function_exists('dashboard_static_html_image_cuts')){

	function dashboard_static_html_image_cuts($thumbID){

		global $dpsDshUtils;

		// VARIABLES

		$html           = '';

		$multisite_bool = is_multisite();

		$site_url       = $dpsDshUtils->site_url;

		$image_url      = $dpsDshUtils->image_url;

		$cuts           = get_option('dashboard_static_html_image_cuts', false);

		if( empty($image_url) )

			$image_url = $site_url;

		if($cuts!=false and !empty($thumbID) ):

			$cuts = @explode(',', $cuts);

			if(is_array($cuts) && count($cuts)>0 ):

				foreach ($cuts as $key => $value) {

					$imagen_post = wp_get_attachment_image_src( $thumbID, trim($value) ); // Sustituir por thumbnail, medium, large o full

					if ($imagen_post == false)

						$imagen_post = wp_get_attachment_image_src( $thumbID, 'full' ); // Sustituir por thumbnail, medium, large o full

					
					if ($imagen_post != false) {

						$imagen_post = $imagen_post[0];

						$imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post, $site_url, $image_url);

					} else {

						$imagen_post = '';

			        }

					$upload_dir = wp_upload_dir();

					$filepath = $upload_dir['basedir'] .$imagen_post.'.webp';

					// var_dump($filepath); die();

					

					if(file_exists($filepath)){

						$imagen_post = $imagen_post.'.webp';

					}

					$html.="<!--#set var='".trim($value)."' value='".$imagen_post."' -->\n";

					

				}

			endif;

		endif;

		

		return $html;

	}

}

// CREAR URL DATE
if(!function_exists('dashboard_static_html_create_path_date')){

	function dashboard_static_html_create_path_date($post_id=null){

		$url_date_format_default = 'Y/m/d';

		if( empty($post_id) or $post_id===null )

			return false;

		$url_date_format = get_option( 'dashboard_static_html_url_date_format', '' );

		if(empty($url_date_format))

			$url_date_format = $url_date_format_default;

		$url_date_format = get_the_date($url_date_format, $post_id);

		if(empty($url_date_format) || $url_date_format==false )

			$url_date_format = get_the_date($url_date_format_default, $post_id);

		// verificamos la posición 0 del string

		if($url_date_format[0]=='/')

			$url_date_format = substr($url_date_format, 1 );

		return $url_date_format;

	}

}

// CREAR URL DE SALIDA DE LOS POSTS
if(!function_exists('dashboard_static_html_create_url_output_format')){

	function dashboard_static_html_create_url_output_format($post=null, $url='' ){

		global $_tags_avaible_permalink;//VARIABLE DEFINIDA EN EL ARCHIVO PRINCIPAL DEL PLUGIN

		$permalink = get_option( 'dashboard_static_html_url_output_format', '' );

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

		$post_name = $post->post_name;

		if (!empty($url) && false !== strpos( $url, '%postname%' ) ) {

         	$post_name = '%postname%';

      	}

      	if( $post->post_type!='post' && !empty($url) && false !== strpos( $url, '%'.$post->post_type.'%' ) ){

      		$post_name = '%'.$post->post_type.'%';

      	}

		if(empty($permalink)){

			$category  = get_post_meta($post->ID, '_dashboard_static_html_old_category', true);

			$date      = get_post_meta($post->ID, '_dashboard_static_html_old_date', true);

			$permalink = '/'.$category.$date.'/'.$post_name.'.html';

			return $permalink;

		}

		$fecha_post = strtotime($post->post_date);

		$fecha_post = explode(" ",date('Y m d H i s', $fecha_post));

		if ( strpos($permalink, '%category%') !== false ) {

			$category           = get_post_meta($post->ID, '_dashboard_static_html_old_category', true);

			$category_last_char = substr($category, -1);

			if($category_last_char=='/')

				$category = substr($category, 0,-1);

		}

			// file_put_contents(
			// 	__DIR__ . "/dev_logs/this_debug.log",
			// 	json_encode($_REQUEST,JSON_PRETTY_PRINT) . PHP_EOL,
			// 	FILE_APPEND | LOCK_EX
			// );

		// DEBE TENER EL MISMO ORDEN QUE LA VARIABLE $_tags_avaible_permalink

		$rewritereplace = [

			$fecha_post[0],

			$fecha_post[1],

			$fecha_post[2],

			$post_name,

			$post->ID,

			$category,

		];

		$permalink = str_replace($_tags_avaible_permalink, $rewritereplace, $permalink);

		return $permalink;

	}

}

// CREAR URL DE SALIDA DE LOS POSTS
if (!function_exists('gt_dashboard_static_html_create_url_output_format')) {

	function gt_dashboard_static_html_create_url_output_format($post = null, $url = ''){

		global $_tags_avaible_permalink; //VARIABLE DEFINIDA EN EL ARCHIVO PRINCIPAL DEL PLUGIN

		$permalink = get_option('dashboard_static_html_url_output_format', '');

		$category  = '';

		if (is_numeric($post)) {

			$post = get_post($post);

		} else if (is_array($post)) {

			$post = (object)$post;

		} else if (empty($post)) {

			return false;

		}

		$post_name = $post->post_name;

		if (!empty($url) && false !== strpos($url, '%postname%')) {

			$post_name = '%postname%';

		}

		if ($post->post_type != 'post' && !empty($url) && false !== strpos($url, '%' . $post->post_type . '%')) {

			$post_name = '%' . $post->post_type . '%';

		}

		if (empty($permalink)) {

			$category  = get_post_meta($post->ID, '_dashboard_static_html_old_category', true);

			$date      = get_post_meta($post->ID, '_dashboard_static_html_old_date', true);

			$permalink = '/' . $category . $date . '/' . $post_name . '.html';

			return $permalink;

		}

		$fecha_post = strtotime($post->post_date);

		$fecha_post = explode(" ", date('Y m d H i s', $fecha_post));

		if (strpos($permalink, '%category%') !== false) {

			// $category           = get_post_meta($post->ID, '_dashboard_static_html_old_category', true);

			// $category_last_char = substr($category, -1);

			// if ($category_last_char == '/'){

			// 	$category = substr($category, 0, -1);

			// }

			// 1. Intentar obtener la categoría primaria de Yoast

			$primary_category_id = get_post_meta($post->ID, '_yoast_wpseo_primary_category', true);

			if ($primary_category_id) {

				$category = get_category($primary_category_id);

			}

			// 2. Si no existe primaria, tomar la primera categoría real del post

			if (empty($category) || !isset($category->term_id)) {

				$categories = get_the_category($post->ID);

				if (!empty($categories)) {

					$category = $categories[0];

				}

			}

			// 3. Si aún no hay, usar la categoría por defecto de WordPress

			if (empty($category) || !isset($category->term_id)) {

				$default_cat_id = get_option('default_category');

				$category = get_category($default_cat_id);

			}

			// Y obtienes el slug incluyendo la estructura padre/hijo

			$category_path = get_category_parents($category, false, '/', true);

			// Sin slash al final

			$category_path = rtrim($category_path, '/');

			$category = $category_path;

		}

		// DEBE TENER EL MISMO ORDEN QUE LA VARIABLE $_tags_avaible_permalink

		$rewritereplace = [

			$fecha_post[0],

			$fecha_post[1],

			$fecha_post[2],

			$post_name,

			$post->ID,

			$category,

		];

		$permalink = str_replace($_tags_avaible_permalink, $rewritereplace, $permalink);

		return $permalink;

	}

}

// CREAR URL DE SALIDA DE LAS PAGES
/*
if(!function_exists('dashboard_static_html_create_url_output_format_page')){

	function dashboard_static_html_create_url_output_format_page($post=null, $url='' ){

		global $_tags_avaible_permalink, $_path_page_save;//VARIABLES DEFINIDAS EN EL ARCHIVO PRINCIPAL DEL PLUGIN

		$permalink = get_option( 'dashboard_static_html_url_output_format_page', '' );

		$category  = '';

		$path_page = $_path_page_save;

		if (is_numeric($post)){

			$post = get_post( $post );

		}

		else if( is_array($post)){

			$post = (object)$post;

		}

		else if(empty($post)){

			return false;

		}

		$post_name = $post->post_name;

		if (!empty($url) && false !== strpos( $url, '%pagename%' ) ) {

         	$post_name = '%pagename%';

      	}

		if(empty($permalink)){

			$permalink = '/'.$path_page.'/'.$post_name.'.html';

			return $permalink;

		}

		else{

			if( strpos($permalink, '/'.$path_page.'/')!==0 ){

				if($permalink[0]=='/')

					$permalink = '/'.$path_page.$permalink;

				else

					$permalink = '/'.$path_page.'/'.$permalink;

			}

		}

		$fecha_post = strtotime($post->post_date);

		$fecha_post = explode(" ",date('Y m d H i s', $fecha_post));

		// DEBE TENER EL MISMO ORDEN QUE LA VARIABLE $_tags_avaible_permalink

		$rewritereplace = [

			$fecha_post[0],

			$fecha_post[1],

			$fecha_post[2],

			$post_name,

			$post->ID,

			$category,

		];

		$permalink = str_replace($_tags_avaible_permalink, $rewritereplace, $permalink);

		return $permalink;

	}

}
*/

// CARGA DATOS ADICIONALES DEL POST
/*
if(!function_exists('dashboard_static_html_data_by_type')){
	function dashboard_static_html_data_by_type($type, $post = null){
		if($post==null)
			return array();

		$site_url       = site_url();
		$image_url      = get_option('dashboard_static_html_url_image', '');
		$multisite_bool = is_multisite();
		$type           = strtolower($type);
		$extras         = array();
		switch ($type) {
			
			case 'post':
				if (isset($_REQUEST['_dashboard_static_html_amp_google'])) {
					$extras[] = ['name'=>'show_note_amp', 'value'=>1];
				}

				$rudo_key = get_post_meta($post->ID,'rudo_key', true);
				if(!empty($rudo_key)){
					$rudo_key_duration_sec = 0;
					$rudo_key_duration     = get_post_meta($post->ID,'rudo_key_duration', true);
					$rudo_key_type         = get_post_meta($post->ID,'rudo_key_type', true);
					$rudo_key_download     = get_post_meta($post->ID,'rudo_key_download', true);

					$rudo_key_duration_arr = date_parse($rudo_key_duration);
					if( isset($rudo_key_duration_arr['hour']) && isset($rudo_key_duration_arr['minute']) && isset($rudo_key_duration_arr['second']) )
						$rudo_key_duration_sec = ((int)$rudo_key_duration_arr['hour']*3600) + ((int)$rudo_key_duration_arr['minute']*60) + ((int)$rudo_key_duration_arr['second']);

					$extras[] = ['name'=>'dps_rudo_key', 'value'=>$rudo_key];
					$extras[] = ['name'=>'dps_rudo_key_duration', 'value'=>$rudo_key_duration];
					$extras[] = ['name'=>'dps_rudo_key_duration_sec', 'value'=>$rudo_key_duration_sec];
					$extras[] = ['name'=>'dps_rudo_key_type', 'value'=>$rudo_key_type];
					$extras[] = ['name'=>'dps_rudo_key_download', 'value'=>$rudo_key_download];
				}


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {

					// SEGUNDO AUTOR
					$post_con_informacion_de = get_field('post_con_informacion_de', $post->ID );
					if(!empty($post_con_informacion_de) && is_object($post_con_informacion_de)){
						$con_informacion_de_name = $post_con_informacion_de->post_title;
						$con_informacion_de_slug = $post_con_informacion_de->post_name;

						$con_informacion_de_name = wptexturize($con_informacion_de_name);
						$con_informacion_de_name = convert_chars( $con_informacion_de_name );

						$extras[]                = ['name' => 'con_informacion_de_name', 'value' => $con_informacion_de_name ];
						$extras[]                = ['name' => 'con_informacion_de_slug', 'value' => $con_informacion_de_slug ];
						$extras[]                = ['name' => 'con_informacion_de_name_lower', 'value' => strtolower($con_informacion_de_name) ];
						// $con_informacion_de_name = $post_con_informacion_de['display_name'];
						// $con_informacion_de_slug = $post_con_informacion_de['user_nicename'];
						// $extras[]                = ['name' => 'con_informacion_de_name', 'value' => $con_informacion_de_name ];
						// $extras[]                = ['name' => 'con_informacion_de_slug', 'value' => $con_informacion_de_slug ];
					}

					$post_tags_tmp = get_field('post_tag_primario', $post->ID );
					if($post_tags_tmp!=false && is_object($post_tags_tmp) ){
						$primer_tag_name = $post_tags_tmp->name;
						$primer_tag_slug = $post_tags_tmp->slug;
						// SI NO ESTA EL TAG, LO AGREGAMOS
						if( !has_tag($post_tags_tmp->term_id, $post->ID) ){
							wp_set_post_tags( $post->ID, $post_tags_tmp->slug, true );
						}
					}
					else{
						$post_tags_tmp = dashboard_static_html_get_tags_post( $post->ID );
						if($post_tags_tmp!=false && is_array($post_tags_tmp) && count($post_tags_tmp)>0 && isset($post_tags_tmp[0]) ){
							$primer_tag_name = $post_tags_tmp[0]['name'];
							$primer_tag_slug = $post_tags_tmp[0]['slug'];
						}
					}
					if(!empty($primer_tag_name) && !empty($primer_tag_slug) ){
						$primer_tag_name = wptexturize($primer_tag_name);
						$primer_tag_name = convert_chars( $primer_tag_name );
						$extras[]        = ['name'=>'primer_tag_name', 'value'=>$primer_tag_name ];
						$extras[]        = ['name'=>'primer_tag_slug', 'value'=>$primer_tag_slug ];
						$extras[]        = ['name'=>'primer_tag_name_lower', 'value'=>strtolower($primer_tag_name) ];
					}

					$agregar_marcaje = get_field('marcaje_agregar', $post->ID);
					if($agregar_marcaje==true){

						$marcaje_titulo     = get_field('marcaje_titulo', $post->ID);
						$marcaje_titulo     = dashboard_static_html_sanitize_string( $marcaje_titulo );
						$marcaje_enlace     = get_field('marcaje_enlace', $post->ID);
						$marcaje_logo       = get_field('marcaje_logo', $post->ID);
						$marcaje_color_bool = get_field('marcaje_seleccionar_otro_color', $post->ID);
						if($marcaje_color_bool==true){
							// DESDE LA PALETA (CODIGO)
							$marcaje_color = get_field('marcaje_seleccione_color_barra_picker', $post->ID);
						}else{
							// COLOR PRESTABLECIDO (CLASE)
							$marcaje_color = get_field('marcaje_seleccione_color_barra', $post->ID);
						}

						// ASIGNAMOS EXTRAS
						$extras[] = ['name'=>'marcaje_agregar', 'value'=>1];
						$extras[] = ['name'=>'marcaje_titulo', 'value'=>$marcaje_titulo];
						$extras[] = ['name'=>'marcaje_enlace', 'value'=>$marcaje_enlace];
						$extras[] = ['name'=>'marcaje_color_bool', 'value'=>$marcaje_color_bool];
						$extras[] = ['name'=>'marcaje_color', 'value'=>$marcaje_color];

						if(!empty($marcaje_logo)){
							// SI ES MULTISITIO, REEMPLAZAMOS LA URL POR VACIO (http://sitio.com/sitio1/... -> '' )
							if($multisite_bool==true && !empty($image_url) ){
				            	$marcaje_logo = str_replace($site_url, '', $marcaje_logo );
							}

				            $marcaje_logo = wp_make_link_relative($marcaje_logo);

				            if(strtolower($site_url)!=strtolower($image_url) )
				            	$marcaje_logo = str_replace('/wp-content/uploads', '', $marcaje_logo );
							
							
							$marcaje_logo = str_replace(array("/cnn/sites/","/futuro360/sites/"),"/sites/",$marcaje_logo);
				            // AGREGAMOS SOLO SI TIENE CONTENIDO
							$extras[] = ['name'=>'marcaje_logo', 'value'=>$marcaje_logo];
				        }

					}

					// AGREGAMOS PORTADA DEL SUPER DESTACADO
					$super_destacado       = get_field('super_destacado', $post->ID);
					if( $super_destacado==true ){
						$has_asignar_contenido     = have_rows('asignar_contenido', $post->ID);
						if($has_asignar_contenido){
							$asignar_contenido_row  = get_field('asignar_contenido', $post->ID);
							$asignar_contenido_row  = $asignar_contenido_row[0];
							$asignar_contenido_tipo = $asignar_contenido_row['asignar_contenido_tipo'];
							switch ($asignar_contenido_tipo) {
								case 'content_multimedia':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_biblioteca'];
									$contenido_superdestacado = dashboard_static_html_replace_url_multimedia($contenido_superdestacado, $site_url, $image_url);

									if(strpos($contenido_superdestacado, '.mp4')!==false){
			                            $contenido_superdestacado = '<video src="'.$image_url.$contenido_superdestacado.'" width="100%" controls></video>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.mp3')!==false){
			                            $contenido_superdestacado = '<audio src="'.$image_url.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        else{
			                            $contenido_superdestacado = '';
			                        }
                        
									break;
								case 'content_embed_redes':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_embed_redes'];
									$contenido_superdestacado = do_shortcode( $contenido_superdestacado );
									$contenido_superdestacado = str_replace('feature=oembed', 'autoplay=1', $contenido_superdestacado );
									$contenido_superdestacado = str_replace(array('$', '\''), array('&#36;','"'), $contenido_superdestacado );
									$contenido_superdestacado = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $contenido_superdestacado);
									break;
								case 'content_url':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_url'];
									if(strpos($contenido_superdestacado, '.mp4')!==false){
			                            $contenido_superdestacado = '<video src="'.$contenido_superdestacado.'" width="100%" controls></video>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.mp3')!==false){
			                            $contenido_superdestacado = '<audio src="'.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.audio')!==false){
										$contenido_superdestacado = '<audio src="'.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        else{
										if( !empty($contenido_superdestacado) )
											$contenido_superdestacado = '<iframe src="'.$contenido_superdestacado.'" width="600" height="338" allowfullscreen/></iframe>';
									}

									break;
							}

							// AGREGAMOS SOLO SI TIENE CONTENIDO
							if( !empty($contenido_superdestacado) )
								$extras[] = ['name'=>'contenido_superdestacado', 'value'=>$contenido_superdestacado];

						}
					}

					// AUTOR DE LA OPINIÓN
					$autor_opinion_subcategoria = get_field('autor_opinion_subcategoria', $post->ID);
					if( !empty($autor_opinion_subcategoria) )
						$extras[] = ['name'=>'autor_opinion_subcategoria', 'value'=>$autor_opinion_subcategoria];

					// MOSTRAR/OCULTAR AUTOR
					$post_mostrar_autor = get_field('post_mostrar_autor', $post->ID);
					// var_dump($post_mostrar_autor);
					// die;
					if( $post_mostrar_autor==true )
						$extras[] = ['name'=>'post_mostrar_autor', 'value'=>1];


					if( get_current_blog_id()==2 ){
						$post_veredicto_chilecheck = get_field('post_veredicto_chilecheck', $post->ID);
			            if(is_array($post_veredicto_chilecheck))
			            	$extras[] = ['name'=>'post_veredicto_chilecheck', 'value'=>$post_veredicto_chilecheck['label']];
					}


					if($multisite_bool==true && get_current_blog_id()==1 ){
						$post_agregar_notas_relacionadas = get_field('post_agregar_notas_relacionadas', $post->ID);
						if($post_agregar_notas_relacionadas==true){
							$post_notas_relacionadas = get_field('post_notas_relacionadas', $post->ID);
							

							$relacionados_html = '';
							foreach ($post_notas_relacionadas as $key => $value) {
								$post_value  = $value['post_notas_relacionadas_selected'];
								$post_title  = get_the_title($post_value);//SANITIZA EL TITULO
								$post_title  = str_replace(array('$', '"',), array('&#36;', '&#34;'), $post_title );
								$segment_url = dashboard_static_html_create_url_output_format($post_value);
								$imagen_post = '';

		                        //****************************************************************************
		                        //ASIGNAMOS LA IMAGEN POR DEFECTO
								$imageID = get_post_thumbnail_id( $post_value->ID );
		                        if( !empty($imageID) ){
		                            $imagen_post = wp_get_attachment_image_src( $imageID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
		                            if($imagen_post ==false){
		                                $imagen_post = wp_get_attachment_image_src( $imageID, 'medium' ); // Sustituir por thumbnail, medium, large o full
		                            }
		                            

		                            if( is_array($imagen_post) && $imagen_post[0]!=false ){
		                                $imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post[0], $site_url, $image_url);
		                                $imagen_post = $image_url.$imagen_post;
		                            }
		                            
		                        }
		                        $relacionados_html .='<div class="related-section-list__item">
			                                            <figure class="related-section-item">
			                                                <a href="'.$segment_url.'" class="related-section-item__media"><img src="'.$imagen_post.'" class="related-section-item__image"></a>
			                                                <figcaption class="related-section-item__caption">
			                                                    <h4 class="related-section-item__title"><a href="'.$segment_url.'">'.$post_title.'</a></h4>
			                                                </figcaption>
			                                            </figure>
			                                        </div>';
							}
							if( !empty($relacionados_html) ){
								$relacionados_html = '<section class="related-section">
						                                <div class="related-section__header">Notas relacionadas</div>
						                                <div class="related-section__body">
						                                    <div class="related-section-list">'.$relacionados_html.'</div>
						                                </div>
						                            </section>';
						        $extras[] = ['name'=>'post_agregar_notas_relacionadas', 'value'=>1];
						        $extras[] = ['name'=>'post_notas_relacionadas_selected', 'value'=>$relacionados_html];
						    }
						}
					}

				}
				break;

			case 'mas-programas':
			case 'archivos':
			case 'programas-completos':
			case 'noticieros-completos':

				if (isset($_REQUEST['_dashboard_static_html_amp_google'])) {
					$extras[] = ['name'=>'show_note_amp', 'value'=>1];
				}

				$rudo_key = get_post_meta($post->ID,'rudo_key', true);
				if(!empty($rudo_key)){
					$rudo_key_duration_sec = 0;
					$rudo_key_duration     = get_post_meta($post->ID,'rudo_key_duration', true);
					$rudo_key_type         = get_post_meta($post->ID,'rudo_key_type', true);
					$rudo_key_download     = get_post_meta($post->ID,'rudo_key_download', true);

					$rudo_key_duration_arr = date_parse($rudo_key_duration);
					if( isset($rudo_key_duration_arr['hour']) && isset($rudo_key_duration_arr['minute']) && isset($rudo_key_duration_arr['second']) )
						$rudo_key_duration_sec = ((int)$rudo_key_duration_arr['hour']*3600) + ((int)$rudo_key_duration_arr['minute']*60) + ((int)$rudo_key_duration_arr['second']);

					$extras[] = ['name'=>'dps_rudo_key', 'value'=>$rudo_key];
					$extras[] = ['name'=>'dps_rudo_key_duration', 'value'=>$rudo_key_duration];
					$extras[] = ['name'=>'dps_rudo_key_duration_sec', 'value'=>$rudo_key_duration_sec];
					$extras[] = ['name'=>'dps_rudo_key_type', 'value'=>$rudo_key_type];
					$extras[] = ['name'=>'dps_rudo_key_download', 'value'=>$rudo_key_download];
				}
				
				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {

					// SEGUNDO AUTOR
					$post_con_informacion_de = get_field('post_con_informacion_de', $post->ID );
					if(!empty($post_con_informacion_de) && is_object($post_con_informacion_de)){
						$con_informacion_de_name = $post_con_informacion_de->post_title;
						$con_informacion_de_slug = $post_con_informacion_de->post_name;
						
						$con_informacion_de_name = wptexturize($con_informacion_de_name);
						$con_informacion_de_name = convert_chars( $con_informacion_de_name );
						
						$extras[]                = ['name' => 'con_informacion_de_name', 'value' => $con_informacion_de_name ];
						$extras[]                = ['name' => 'con_informacion_de_slug', 'value' => $con_informacion_de_slug ];
						$extras[]                = ['name' => 'con_informacion_de_name_lower', 'value' => strtolower($con_informacion_de_name) ];
						// $con_informacion_de_name = $post_con_informacion_de['display_name'];
						// $con_informacion_de_slug = $post_con_informacion_de['user_nicename'];
						// $extras[]                = ['name' => 'con_informacion_de_name', 'value' => $con_informacion_de_name ];
						// $extras[]                = ['name' => 'con_informacion_de_slug', 'value' => $con_informacion_de_slug ];
					}

					// MOSTRAR/OCULTAR AUTOR
					$post_mostrar_autor = get_field('post_mostrar_autor', $post->ID);
					if( $post_mostrar_autor==true )
						$extras[] = ['name'=>'post_mostrar_autor', 'value'=>1];

					// TAG PRIMARIO
					$post_tags_tmp = get_field('post_tag_primario', $post->ID );
					if($post_tags_tmp!=false && is_object($post_tags_tmp) ){
						$primer_tag_name = $post_tags_tmp->name;
						$primer_tag_slug = $post_tags_tmp->slug;
						// SI NO ESTA EL TAG, LO AGREGAMOS
						if( !has_tag($post_tags_tmp->term_id, $post->ID) ){
							wp_set_post_tags( $post->ID, $post_tags_tmp->slug, true );
						}
					}
					else{
						$post_tags_tmp = dashboard_static_html_get_tags_post( $post->ID );
						if($post_tags_tmp!=false && is_array($post_tags_tmp) && count($post_tags_tmp)>0 && isset($post_tags_tmp[0]) ){
							$primer_tag_name = $post_tags_tmp[0]['name'];
							$primer_tag_slug = $post_tags_tmp[0]['slug'];
						}
					}
					if(!empty($primer_tag_name) && !empty($primer_tag_slug) ){
						$primer_tag_name = wptexturize($primer_tag_name);
						$primer_tag_name = convert_chars( $primer_tag_name );
						$extras[]        = ['name'=>'primer_tag_name', 'value'=>$primer_tag_name ];
						$extras[]        = ['name'=>'primer_tag_slug', 'value'=>$primer_tag_slug ];
						$extras[]        = ['name'=>'primer_tag_name_lower', 'value'=>strtolower($primer_tag_name) ];
					}

					$agregar_marcaje = get_field('marcaje_agregar', $post->ID);
					if($agregar_marcaje==true){

						$marcaje_titulo     = get_field('marcaje_titulo', $post->ID);
						$marcaje_titulo     = dashboard_static_html_sanitize_string( $marcaje_titulo );
						$marcaje_enlace     = get_field('marcaje_enlace', $post->ID);
						$marcaje_logo       = get_field('marcaje_logo', $post->ID);
						$marcaje_color_bool = get_field('marcaje_seleccionar_otro_color', $post->ID);
						if($marcaje_color_bool==true){
							// DESDE LA PALETA (CODIGO)
							$marcaje_color = get_field('marcaje_seleccione_color_barra_picker', $post->ID);
						}else{
							// COLOR PRESTABLECIDO (CLASE)
							$marcaje_color = get_field('marcaje_seleccione_color_barra', $post->ID);
						}

						// ASIGNAMOS EXTRAS
						$extras[] = ['name'=>'marcaje_agregar', 'value'=>1];
						$extras[] = ['name'=>'marcaje_titulo', 'value'=>$marcaje_titulo];
						$extras[] = ['name'=>'marcaje_enlace', 'value'=>$marcaje_enlace];
						$extras[] = ['name'=>'marcaje_color_bool', 'value'=>$marcaje_color_bool];
						$extras[] = ['name'=>'marcaje_color', 'value'=>$marcaje_color];

						if(!empty($marcaje_logo)){
							// SI ES MULTISITIO, REEMPLAZAMOS LA URL POR VACIO (http://sitio.com/sitio1/... -> '' )
							if($multisite_bool==true && !empty($image_url) ){
				            	$marcaje_logo = str_replace($site_url, '', $marcaje_logo );
							}

				            $marcaje_logo = wp_make_link_relative($marcaje_logo);

				            if(strtolower($site_url)!=strtolower($image_url) )
				            	$marcaje_logo = str_replace('/wp-content/uploads', '', $marcaje_logo );
							
				            // AGREGAMOS SOLO SI TIENE CONTENIDO
							$extras[] = ['name'=>'marcaje_logo', 'value'=>$marcaje_logo];
				        }

					}

					// AGREGAMOS PORTADA DEL SUPER DESTACADO
					$super_destacado       = get_field('super_destacado', $post->ID);
					if( $super_destacado==true ){
						$has_asignar_contenido     = have_rows('asignar_contenido', $post->ID);
						if($has_asignar_contenido){
							$asignar_contenido_row  = get_field('asignar_contenido', $post->ID);
							$asignar_contenido_row  = $asignar_contenido_row[0];
							$asignar_contenido_tipo = $asignar_contenido_row['asignar_contenido_tipo'];
							switch ($asignar_contenido_tipo) {
								case 'content_multimedia':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_biblioteca'];
									$contenido_superdestacado = dashboard_static_html_replace_url_multimedia($contenido_superdestacado, $site_url, $image_url);

									if(strpos($contenido_superdestacado, '.mp4')!==false){
			                            $contenido_superdestacado = '<video src="'.$image_url.$contenido_superdestacado.'" width="100%" controls></video>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.mp3')!==false){
			                            $contenido_superdestacado = '<audio src="'.$image_url.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        else{
			                            $contenido_superdestacado = '';
			                        }
                        
									break;
								case 'content_embed_redes':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_embed_redes'];
									$contenido_superdestacado = do_shortcode( $contenido_superdestacado );
									$contenido_superdestacado = str_replace(array('$', '\''), array('&#36;','"'), $contenido_superdestacado );
									$contenido_superdestacado = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $contenido_superdestacado);
									break;
								case 'content_url':
									$contenido_superdestacado = $asignar_contenido_row['asignar_contenido_tipo_url'];
									if(strpos($contenido_superdestacado, '.mp4')!==false){
			                            $contenido_superdestacado = '<video src="'.$contenido_superdestacado.'" width="100%" controls></video>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.mp3')!==false){
			                            $contenido_superdestacado = '<audio src="'.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        elseif(strpos($contenido_superdestacado, '.audio')!==false){
										$contenido_superdestacado = '<audio src="'.$contenido_superdestacado.'" width="100%" controls></audio>';
			                        }
			                        else{
										if( !empty($contenido_superdestacado) )
											$contenido_superdestacado = '<iframe src="'.$contenido_superdestacado.'" width="600" height="338" allowfullscreen/></iframe>';
									}

									break;
							}

							// AGREGAMOS SOLO SI TIENE CONTENIDO
							if( !empty($contenido_superdestacado) )
								$extras[] = ['name'=>'contenido_superdestacado', 'value'=>$contenido_superdestacado];

						}
					}


					if($multisite_bool==true && get_current_blog_id()==1 ){
						$post_agregar_notas_relacionadas = get_field('post_agregar_notas_relacionadas', $post->ID);
						if($post_agregar_notas_relacionadas==true){
							$post_notas_relacionadas = get_field('post_notas_relacionadas', $post->ID);
							

							$relacionados_html = '';
							foreach ($post_notas_relacionadas as $key => $value) {
								$post_value  = $value['post_notas_relacionadas_selected'];
								$post_title  = get_the_title($post_value);//SANITIZA EL TITULO
								$post_title  = str_replace(array('$', '"',), array('&#36;', '&#34;'), $post_title );
								$segment_url = dashboard_static_html_create_url_output_format($post_value);
								$imagen_post = '';

		                        //****************************************************************************
		                        //ASIGNAMOS LA IMAGEN POR DEFECTO
								$imageID = get_post_thumbnail_id( $post_value->ID );
		                        if( !empty($imageID) ){
		                            $imagen_post = wp_get_attachment_image_src( $imageID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
		                            if($imagen_post ==false){
		                                $imagen_post = wp_get_attachment_image_src( $imageID, 'medium' ); // Sustituir por thumbnail, medium, large o full
		                            }
		                            

		                            if( is_array($imagen_post) && $imagen_post[0]!=false ){
		                                $imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post[0], $site_url, $image_url);
		                                $imagen_post = $image_url.$imagen_post;
		                            }
		                            
		                        }
		                        $relacionados_html .='<div class="related-section-list__item">
			                                            <figure class="related-section-item">
			                                                <a href="'.$segment_url.'" class="related-section-item__media"><img src="'.$imagen_post.'" class="related-section-item__image"></a>
			                                                <figcaption class="related-section-item__caption">
			                                                    <h4 class="related-section-item__title"><a href="'.$segment_url.'">'.$post_title.'</a></h4>
			                                                </figcaption>
			                                            </figure>
			                                        </div>';
							}
							if( !empty($relacionados_html) ){
								$relacionados_html = '<section class="related-section">
						                                <div class="related-section__header">Notas relacionadas</div>
						                                <div class="related-section__body">
						                                    <div class="related-section-list">'.$relacionados_html.'</div>
						                                </div>
						                            </section>';
						        $extras[] = ['name'=>'post_agregar_notas_relacionadas', 'value'=>1];
						        $extras[] = ['name'=>'post_notas_relacionadas_selected', 'value'=>$relacionados_html];
						    }
						}
					}

				}

				break;

			case 'page':
				
				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {

					$page_tipo_de_pagina    = get_field('page_tipo_de_pagina', $post->ID);
					$contenido_en_vivo_tipo = '';
					if( !empty($page_tipo_de_pagina) ){

						switch ($page_tipo_de_pagina) {
							case 'page_en_vivo':

								$tipo_de_contenido_en_vivo = get_field('tipo_de_contenido_en_vivo', $post->ID);
								if(!empty($tipo_de_contenido_en_vivo)){
									switch ($tipo_de_contenido_en_vivo) {
										case 'content_multimedia':
											$contenido_en_vivo = get_field('en_vivo_desde_biblioteca', $post->ID);
											$contenido_en_vivo = dashboard_static_html_replace_url_multimedia($contenido_en_vivo, $site_url, $image_url);

											if(strpos($contenido_en_vivo, '.mp4')!==false){
					                            $contenido_en_vivo = '<video src="'.$image_url.$contenido_en_vivo.'" width="100%" controls></video>';
					                        }
					                        elseif(strpos($contenido_en_vivo, '.mp3')!==false){
												$contenido_en_vivo      = '<audio src="'.$image_url.$contenido_en_vivo.'" width="100%" controls></audio>';
												$contenido_en_vivo_tipo = 'audio';
					                        }
					                        else{
					                            $contenido_en_vivo = '';
					                        }
		                        
											break;
										case 'content_embed_redes':
											$contenido_en_vivo = get_field('en_vivo_embed_redes', $post->ID);
											$contenido_en_vivo = do_shortcode( $contenido_en_vivo );
											$contenido_en_vivo = str_replace(array('$', '\''), array('&#36;','"'), $contenido_en_vivo );
											$contenido_en_vivo = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $contenido_en_vivo);
											break;
										case 'content_url':
											$contenido_en_vivo = get_field('en_vivo_url', $post->ID);
											if(strpos($contenido_en_vivo, '.mp4')!==false){
					                            $contenido_en_vivo = '<video src="'.$contenido_en_vivo.'" width="100%" controls></video>';
					                        }
					                        elseif(strpos($contenido_en_vivo, '.mp3')!==false){
												$contenido_en_vivo      = '<audio src="'.$contenido_en_vivo.'" width="100%" controls></audio>';
												$contenido_en_vivo_tipo = 'audio';
					                        }
					                        elseif(strpos($contenido_en_vivo, '.audio')!==false){
												$contenido_en_vivo      = '<audio src="'.$contenido_en_vivo.'" width="100%" controls></audio>';
												$contenido_en_vivo_tipo = 'audio';
					                        }
					                        else{
												if( !empty($contenido_en_vivo) )
													$contenido_en_vivo = '<iframe src="'.$contenido_en_vivo.'" width="600" height="338" allowfullscreen allow="autoplay; fullscreen"></iframe>';
											}

											break;
									}

									// AGREGAMOS SOLO SI TIENE CONTENIDO
									if( !empty($contenido_en_vivo) )
										$extras[] = ['name'=>'contenido_en_vivo', 'value'=>$contenido_en_vivo];
									// AGREGAMOS SOLO SI TIENE UN TIPO
									if( !empty($contenido_en_vivo_tipo) )
										$extras[] = ['name'=>'contenido_en_vivo_tipo', 'value'=>$contenido_en_vivo_tipo];

								}


								// PROGRAMACION
								$programacion_json              = [];
								$programacion_json['lunes']     = [];
								$programacion_json['martes']    = [];
								$programacion_json['miercoles'] = [];
								$programacion_json['jueves']    = [];
								$programacion_json['viernes']   = [];
								$programacion_json['sabado']    = [];
								$programacion_json['domingo']   = [];
								$has_en_vivo_programacion       = have_rows('en_vivo_programacion', $post->ID);
								$horario_1 = [];
								$horario_2 = [];
								$horario_3 = [];
								$horario_4 = [];
								$horario_5 = [];
								$horario_6 = [];
								$horario_7 = [];

								if($has_en_vivo_programacion){

									$en_vivo_programacion     = get_field('en_vivo_programacion', $post->ID);
									$en_vivo_programacion     = $en_vivo_programacion[0];
									// $en_vivo_programacion_dia = $en_vivo_programacion['en_vivo_programacion_dia'];

									// LUNES
									$horario_1 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_1']);

									// MARTES
									$horario_2 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_2']);

									// MIERCOLES
									$horario_3 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_3']);

									// JUEVES
									$horario_4 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_4']);

									// VIERNES
									$horario_5 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_5']);

									// SABADO
									$horario_6 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_6']);

									// DOMINGO
									$horario_7 = dashboard_static_html_return_programacion_dia($en_vivo_programacion['en_vivo_programacion_horario_7']);

								}
								$programacion_json['lunes'] = [
									'text'    => 'Lunes',
									'value'   => 1,
									'horario' => $horario_1
								];
								$programacion_json['martes'] = [
									'text'    => 'Martes',
									'value'   => 2,
									'horario' => $horario_2
								];
								$programacion_json['miercoles'] = [
									'text'    => 'Miércoles',
									'value'   => 3,
									'horario' => $horario_3
								];
								$programacion_json['jueves'] = [
									'text'    => 'Jueves',
									'value'   => 4,
									'horario' => $horario_4
								];
								$programacion_json['viernes'] = [
									'text'    => 'viernes',
									'value'   => 5,
									'horario' => $horario_5
								];
								$programacion_json['sabado'] = [
									'text'    => 'Sábado',
									'value'   => 6,
									'horario' => $horario_6
								];
								$programacion_json['domingo'] = [
									'text'    => 'Domingo',
									'value'   => 7,
									'horario' => $horario_7
								];

								$extras[] = ['name'=>'programacion_json', 'value'=>json_encode($programacion_json, true) ];

								break;
							
								case 'page_zonas_transmision_digital':
									$extras[] = ['name'=>'page_complete', 'value'=>1];
									break;

							default:
								# code...
								break;
						}

						// TIPO DE PAGINA
						if( !empty($page_tipo_de_pagina) )
							$extras[] = ['name'=>'page_tipo_de_pagina', 'value'=>$page_tipo_de_pagina];

					}

				}
				break;

			default:
				# code...
				break;
		}
		return $extras;
	}
}
*/

// CREAR URL DE SALIDA DE LAS PAGES - ***NUEVA***
if(!function_exists('dashboard_static_html_create_url_output_format_page')){
	function dashboard_static_html_create_url_output_format_page($post=null, $url='' ){
		global $_tags_avaible_permalink, $_path_page_save;//VARIABLES DEFINIDAS EN EL ARCHIVO PRINCIPAL DEL PLUGIN

		//$permalink = get_option( 'dashboard_static_html_url_output_format_page', '' );
		$permalink = '';
		$category  = '';
		$path_page = $_path_page_save;

		$ancestors = get_post_ancestors($post->ID);

		foreach (array_reverse($ancestors) as $ancestor_id) {
			$path_page .= '/' . str_replace("/page/","",get_post($ancestor_id)->post_name);
		}

		if (is_numeric($post)){
			$post = get_post( $post );
		}
		else if( is_array($post)){
			$post = (object)$post;
		}
		else if(empty($post)){
			return false;
		}

		$post_name = $post->post_name;
		if (!empty($url) && false !== strpos( $url, '%pagename%' ) ) {
         	$post_name = '%pagename%';
      	}		  

		if(empty($permalink)){
			$permalink = '/'.$path_page.'/'.$post_name.'/';
			return $permalink;
		}
	}
}

// CREAMOS AMP DEL EMBED DE RUDO
if(!function_exists('dashboard_static_html_dps_rudo_embed_amp')){

	function dashboard_static_html_dps_rudo_embed_amp($dps_rudo, $script_content_amp=''){

		// VARIABLES

		$html      = '';

		if( !isset($dps_rudo['multiple']) )

			return $html;

		if( !isset($dps_rudo['videos']) || !is_array($dps_rudo['videos']) || count($dps_rudo['videos'])<=0 )

			return $html;

		foreach ($dps_rudo['videos'] as $key => $value) {

			$type = 'vod';

			$url  = 'https://rudo.video/';

			if(isset($value['type']) && strtolower($value['type'])=='podcast' )

				$type = 'podcast';

			$url  = $url.'/'.$type.'/'.$value['key'];

			$html .= '<iframe id="vrudo" class="vrudo" src="'.$url.'" width="700" height="394" allowscriptaccess="always" allowfullscreen="true" webkitallowfullscreen="true" frameborder="0" scrolling="no" allow="autoplay; fullscreen"></iframe><br>';

		}

		//CREAMOS CONTENT AMP

		$post_convert                 = [];

		$post_convert['post_content'] = $html;

		$content_amp                  = dashboard_static_html_amp_content( (object)$post_convert );

		$extra_ssi                    = [];

		$extra_ssi[]                  = ['name'=>'dps_rudo_amp','value'=>$content_amp['content']];

		if( strpos($script_content_amp, 'amp-iframe')===false )

			$extra_ssi[] = ['name'=>'dps_rudo_amp_script','value'=>$content_amp['scripts']];

		

		// CREAMOS DATA SSI

		$html = dashboard_static_html_set_extra_data_ssi($extra_ssi);

		return $html;

	}

}

// CAMBIA CARACTERES POR SU CODIFICACIÓN HTML
if(!function_exists('dashboard_static_html_sanitize_string')){

	function dashboard_static_html_sanitize_string($string=''){

		$string         = wptexturize($string);

		$string         = convert_chars($string);

		$caracteres_old = ['"', '$', '%', '\'', '’', '‘'];

		$caracteres_new = ['&#34;','&#36;','&#37;','&#39;','&#8217;','&#8216;'];

		$string         = str_replace( $caracteres_old, $caracteres_new, $string);

		return $string;

	}

}

if (!function_exists('dashboard_static_html_sanitize_ssi_field')) {

	function dashboard_static_html_sanitize_ssi_field($string = '')

	{

		if (empty($string)) return '';

		// 1. Limpiar caracteres de control y espacios múltiples

		$string = trim($string);

		$string = preg_replace('/\s+/', ' ', $string); // múltiples espacios → uno solo

		// 2. Eliminar saltos de línea, tabs, returns

		$string = str_replace(["\r\n", "\r", "\n", "\t"], ' ', $string);

		// 3. Eliminar tags HTML/scripts

		$string = strip_tags($string);

		// 4. Aplicar sanitización estándar de WordPress

		$string = wptexturize($string);

		$string = convert_chars($string);

		// 5. Reemplazar caracteres que rompen SSI

		$caracteres_old = [

			'"',

			'\'',

			'`',

			'$',

			'%',

			'\\',

			'\'',     // comilla tipográfica escapada

			'\'',

			'"',

			'"',

			'–',

			'—',

			'<',

			'>',

		];

		$caracteres_new = [

			'&#34;',  // "

			'&#39;',  // '

			'&#96;',  // `

			'&#36;',  // $

			'&#37;',  // %

			'&#92;',  // \

			'&#8217;', // '

			'&#8216;', // '

			'&#8221;', // "

			'&#8220;', // "

			'&#8211;', // –

			'&#8212;', // —

			'&#60;',  // 

			'&#62;',  // >

		];

		$string = str_replace($caracteres_old, $caracteres_new, $string);

		// 6. Eliminar cualquier secuencia --> que pueda cerrar el comentario SSI

		$string = str_replace('-->', '&#45;&#45;&#62;', $string);

		$string = str_replace('<!--', '&#60;&#33;&#45;&#45;', $string);

		// 7. Eliminar caracteres de control invisibles

		$string = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $string);

		return $string;

	}

}

// CARGA LOS TAG DE UN POST
if(!function_exists('dashboard_static_html_get_tags_post')){

	function dashboard_static_html_get_tags_post($post_id){

		// TAGS QUE NO DEBEN APARECER

		$dashboard_static_html_hide_tags = get_option( 'dashboard_static_html_hide_tags', '' );

		$hide                            = explode(',', $dashboard_static_html_hide_tags);

		if(!is_array($hide))

			$hide = array();

		$tags          = array();

		$not_show_tags = $hide;

		$tags_tmp      = wp_get_post_tags($post_id);

		$tag_primario = get_field('_tag_primario', $post_id );
		$tag_primario = $tag_primario!=false && is_object($tag_primario) ? $tag_primario : false;

		foreach ($tags_tmp as $key => $value) {

			if( !in_array($value->slug, $not_show_tags) ){

				$name   = $value->name;

				$name   = dashboard_static_html_sanitize_string( $name );

				$tags[] = array(

					'id'	=> $value->term_id,

					'slug'	=> $value->slug,

					'name'	=> $name,

				);

				if($tag_primario && ($value->term_id == $tag_primario->term_id)){
					$tags[$key]['primary'] = true;
				}

			}

		}

		return $tags;

	}

}

/**
* Obtiene los post relacionados en base a los tags del post padre
* @param {int} $post_id Id del post padre
* @param {array} $tags_post Tags del post padre
*
* @return {array} posts relacionados
*/

//OBTIENE LOS POSTS RELACIONADOS QUE SE MUESTRAN DENTRO DEL SINGLE DE LA NOTA
if(!function_exists('dashboard_static_html_get_related_posts')){
	function dashboard_static_html_get_related_posts($post_id, $tags_tmp=array() ){
		global $wpdb;
		$related   = array();
		$site_url  = site_url();

		if(strpos($site_url,"http://") === false){
			$site_url_another_protocol         = str_replace("https://","http://",$site_url);
		}
		else{
			$site_url_another_protocol         = str_replace("http://","https://",$site_url);
		}

		$image_url = get_option('dashboard_static_html_url_image', '');
		if( empty($image_url) )
			$image_url = $site_url;

		if( !is_array($tags_tmp))
			return $related;
		if( !isset($post_id) or !is_numeric($post_id) or abs($post_id)<=0 )
			return $related;

		$tags=array();
		foreach ($tags_tmp as $key => $value) {
			$tags[] = $value['id'];
		}

		$post__not_in = array();
		$post__not_in[] = $post_id;

		$relateds_posts_ids = array();
		$limit = 5;
		if(count($tags)>0){
			$args = array(
				'fields'         => 'ids',
				'tag__in'        => $tags,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'post__not_in'   => $post__not_in
			);

			
			$query = new WP_Query( $args );
			wp_reset_query();
	
			if( $query!=false && isset($query->posts) && is_array($query->posts) ){
				foreach( $query->posts as $key => $value ) {
					$post__not_in[]       = $value;
					$relateds_posts_ids[] = $value;
				}
			}
		}

		$faltantes = $limit-count($relateds_posts_ids);

		if($faltantes>0){
			//OBTENEMOS LAS CATEGORIAS
			$categories_ids = wp_get_post_categories($post_id,array('fields'=>'ids'));
			if(count($categories_ids)>0){

				$args = array(
					'fields'         => 'ids',
					'category__in'   => $categories_ids,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'post_status'    => 'publish',
					'posts_per_page' => $faltantes,
					'post__not_in'   => $post__not_in
				);
		
				$query = new WP_Query( $args );
				wp_reset_query();
		
				if( $query!=false && isset($query->posts) && is_array($query->posts) ){
					foreach( $query->posts as $key => $value ) {
						$post__not_in[]       = $value;
						$relateds_posts_ids[] = $value;
					}
				}

			} 
		}

		$posts = false;

		if(count($relateds_posts_ids)>0){

			$args = array(
				'post__in'       => $relateds_posts_ids,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post_status'    => 'publish',
				'posts_per_page' => count($relateds_posts_ids),
			);
	
			$posts = new WP_Query( $args );
			wp_reset_query();
		}

		if( $posts!=false && isset($posts->posts) && is_array($posts->posts) ):
			// var_dump($posts->posts); die();
	        foreach( $posts->posts as $key => $value ) {
				$id           = $value->ID;
				$post_title   = get_the_title($id);//SANITIZA EL TITULO
				$post_title   = strip_tags($post_title);
				$post_title   = str_replace(array('$'), array('&#36;'), $post_title );
				$extracto = 
				$segment_url  = dashboard_static_html_create_url_output_format($value);
				if( !empty($segment_url) && $segment_url[0]=='/' )
					$segment_url = substr($segment_url, 1);

				$con_informacion_de_name = '';
				$autor_post              = get_the_author_meta('display_name', $value->post_author);
				$autor_post              = wptexturize($autor_post);
				$autor_post              = convert_chars( $autor_post );
				$autor_post              = str_replace(array('$'), array('&#36;'), $autor_post );

				$thumbID     = get_post_thumbnail_id( $id );
				$imagen_post = wp_get_attachment_image_src( $thumbID, $image_size ); // Sustituir por thumbnail, medium, large o full
				if($imagen_post==false){
					$imagen_post        = wp_get_attachment_image_src( $thumbID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
				}

				if( $imagen_post!=false ){
					$imagen_post = wp_make_link_relative($imagen_post[0]);

					if(strtolower($site_url)!=strtolower($image_url) )
						$imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );
					
					$imagen_post = $imagen_post;
				}
				else{
					$imagen_post = "";

				}

				$upload_dir = wp_upload_dir();

				$filepath = $upload_dir['basedir'] .$imagen_post.'.webp';

				// var_dump($filepath); die();

				

				if(file_exists($filepath)){

					$imagen_post = $imagen_post.'.webp';

				}

				$post_format  = get_post_format($id);

				$category_url = get_post_meta( $value->ID, '_dashboard_static_html_category_url', true);
				$category = get_category( $category_url );

				$extra_data_category = get_field('_extra_categoria','category_'.$category_url);
				$color = !empty($extra_data_category['color_categoria']) ? $extra_data_category['color_categoria'] : '#fada38';

				$get_the_date          = get_the_date('Y m d F H:i', $value);
				$get_the_date          = explode(' ', $get_the_date);

				// var_dump($category); die();

				$related[]=array(
					'id_post'     	=> $value->ID,
					'post_title'  	=> $post_title,
					'extracto'		=> htmlspecialchars($value->post_excerpt, ENT_QUOTES, 'UTF-8'),
					'post_link'   	=> $segment_url,
					'autor'       	=> $autor_post,
					'imagen_post' 	=> $imagen_post,
					'format_video' 	=> $post_format ? true : false,
					'category_name'	=> $category->name,
					'category_slug'	=> $category->slug,
					'category_color' => $color,
					'post_fecha'	=> $get_the_date[2].' de '.$get_the_date[3].' de '.$get_the_date[0]
				);
	        }
	    endif;
		return $related;
	}
}

// RETORNA LA RUTA DE LAS CARPETAS EN BASE A LA CATEGORIA
if(!function_exists('dps_get_category_parents')){

	function dps_get_category_parents($id=null, $link=false, $separator='/', $format='slug', $taxonomy='category'){

		if(!isset($id) || !is_numeric($id) )

			return '';

		$format = strtolower($format);

		if( !in_array($format,['slug','name']) )

			$format = 'slug';

		$args = array(

	        'separator' => $separator,

	        'link'      => $link,

	        'format'    => $format,

	    );

	    $result = get_term_parents_list( $id, $taxonomy, $args );

	    if( is_wp_error( $result ) ) {

		    return '';

		}

	    return $result;

	}

}

// RETORNA LA CATEGORIA URL PRINCIPAL (LA PRIMERA POSICIÓN) DEL POST EN BASE A LAS CATEGORIAS DEL POST
if(!function_exists('dashboard_static_html_get_category_slug')){

	function dashboard_static_html_get_category_slug($categoria_url=array()){

		global $_dps_category;

		$categoria_url_slug = array();

		if( !is_object($categoria_url) || !isset($categoria_url->term_id) )

			return false;

		

		$categoria_slug_folder                       = dps_get_category_parents($categoria_url->term_id, false, '/', 'slug', $_dps_category);

		$categoria_url_slug['term_id']               = $categoria_url->term_id;

		$categoria_url_slug['categoria_slug_folder'] = $categoria_slug_folder;

		$categoria_url_slug['categoria_slug']        = $categoria_url->slug;

		$categoria_url_slug['categoria_name']        = stripslashes($categoria_url->name);

		$categoria_url_slug['categoria_name']        = dashboard_static_html_sanitize_string($categoria_url_slug['categoria_name']);

		return $categoria_url_slug;

	}

}

/**
* Obtiene la el video de rudo del post
*
* @param {int} $post_id Id del post
*
* @return {array}
*/
if(!function_exists('dashboard_static_html_get_rudo_data')){

	function dashboard_static_html_get_rudo_data($post_id){

		$dpsDshRudo = new dpsDshRudo();

		return $dpsDshRudo->get_rudo_data($post_id);		

	}

}

/**
* Quita de la url (de imagen) el dominio y los path innecesarios segun corresponda
*
* @param {int} $post_id Id del post
*
* @return {void}
*/
if(!function_exists('dashboard_static_html_replace_url_multimedia')){

	function dashboard_static_html_replace_url_multimedia($url_replace='', $site_url='', $image_url=''){

		$multisite_bool = is_multisite();

		if(!empty($url_replace)){

			// SI ES MULTISITIO, REEMPLAZAMOS LA URL POR VACIO (http://sitio.com/sitio1/... -> '' )

			if($multisite_bool==true && !empty($image_url) ){

            	$url_replace = str_replace($site_url, '', $url_replace );

			}

            $url_replace = wp_make_link_relative($url_replace);

            if(strtolower($site_url)!=strtolower($image_url) )

            	$url_replace = str_replace('/wp-content/uploads', '', $url_replace );

			

        }

        return $url_replace;

	}

}

/**
* Retorna datos adicionales del post/post type/page para ser cargados en variables ssi
* @param {string} $type Tipo de dato que se desea recuperar
* @param {object} $post Datos del post actual
*
* @return {array} Datos extras
*/
if(!function_exists('dashboard_static_html_data_by_type')){

	function dashboard_static_html_data_by_type($type, $post = null){

		if($post==null)

			return [];

		$multisite_bool = is_multisite();

		$extras        = [];

		//si es multisite, carga los relacionados segun el sitio

		if($multisite_bool){

			$blog_id = get_current_blog_id();

			if($blog_id==1){

				$dpsDshFunctionsSite = new dpsDshFunctionsSiteCarolina();

				$extras              = $dpsDshFunctionsSite->extra_data($type, $post);

			}

			else if($blog_id==2){

				$dpsDshFunctionsSite = new dpsDshFunctionsSiteInfinita();

				$extras              = $dpsDshFunctionsSite->extra_data($type, $post);

			}

			else if($blog_id==3){

				$dpsDshFunctionsSite = new dpsDshFunctionsSiteRomantica();

				$extras              = $dpsDshFunctionsSite->extra_data($type, $post);

			}

		}

		return $extras;

	}

}

/**
* Retorna contenido amp y script
* @param {object} $post Datos del post
* @param {string} $extra_html Contenido adicional para ser agregado al content del post al momento de convertir en amp
*
* @return {array} contenido y script de amp [script,content]
*/
if(!function_exists('dashboard_static_html_amp_content')){

	function dashboard_static_html_amp_content($post, $extra_html=''){

		// SI ESTA ACTIVO EL PLUGIN DE AMP (EXTERNO)

		if(dps_dsh_is_active_amp_plugin()){

			return dps_dsh_convert_content_to_amp_external($post, $extra_html);

		}

		else{

			// SI SE ESTA USANDO EL PLUGIN DE AMP INTERNO

			return dps_dsh_convert_content_to_amp_internal($post, $extra_html);

		}

	}

}

if(!function_exists('get_category_parent_array')){
	function get_category_parent_array( $category_id, $category_taxonomy = 'category') {
	    $category_id = abs((int)$category_id);
	    $category_taxonomy = sanitize_key( $category_taxonomy);

	    // Sanity check for top parent - ( id = 0 )
	    if( 0 == $category_id ) {
	        return array();
	    }

	    $child_category = get_term( $category_id, $category_taxonomy);
	    if( empty($child_category) ) {
	        return array();
	    }

	    $parent_category_id = $child_category->parent;
	    if( 0 == $parent_category_id ) {
	        return array(); // We can't get category 0.
	    }

	    // We have checked if the parent_id is 0 but double check here for other issues causing empty parent category
	    $parent_category = get_term( $parent_category_id, $category_taxonomy);
	    if ( empty ( $parent_category ) ) {
	        return array();
	    }

	    // Prepare the return array
	    $parent_array = array();
	    $parent_array['id'] =   $parent_category_id;
	    $parent_array['slug'] = esc_attr($parent_category->slug);
	    $parent_array['name'] = esc_attr($parent_category->name);
	    $parent_array['url'] =  esc_url(get_term_link( $parent_category));

	    if ( 0 == $parent_category_id ) {
	        return array($parent_array);
	    } else {
	        $new_parent = get_category_parent_array($parent_category_id, $category_taxonomy);
	        if (!empty($new_parent) && isset($new_parent[0])) {
	            array_unshift($new_parent, $parent_array);
	            return $new_parent;
	        } else {
	            return array($parent_array);
	        }
	    }
	}
}

if (!function_exists('dashboard_static_html_get_yt_id_from_url')) {
	function dashboard_static_html_get_yt_id_from_url($url){
		$id_yt = false;

		//Ejemplos de URLS SOPORTADAS

		//"http://www.youtube.com/watch?v=C4kxS1ksqtw&feature=relate"
		//"https://www.youtube.com/watch?v=C4kxS1ksqtw&feature=relate"
		//"http://youtu.be/dQw4w9WgXcQ"
		//"http://www.youtube.com/embed/dQw4w9WgXcQ"
		//"http://www.youtube.com/watch?v=dQw4w9WgXcQ"
		//"http://www.youtube.com/?v=dQw4w9WgXcQ"
		//"http://www.youtube.com/v/dQw4w9WgXcQ"
		//"http://www.youtube.com/e/dQw4w9WgXcQ"
		//"http://www.youtube.com/user/username#p/u/11/dQw4w9WgXcQ"
		//"http://www.youtube.com/sandalsResorts#p/c/54B8C800269D7C1B/0/dQw4w9WgXcQ"
		//"http://www.youtube.com/watch?feature=player_embedded&v=dQw4w9WgXcQ"
		//"http://www.youtube.com/?feature=player_embedded&v=dQw4w9WgXcQ"

		if(preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $url, $match_id_yt)){
			$id_yt = $match_id_yt[1];   
		}

		return $id_yt;

	}
}

if(!function_exists('get_category_page_url')){
	function get_category_page_url($category,$categories_url,$site_url,$domain_search){

		$category_id   = $category->term_id;
		$category_slug = $category->slug; 

		$term_ids = array_column($categories_url, 'term_id');

		//ES PORTADA
		if (in_array($category_id, $term_ids)) {
			
			$id_padre   = $category->parent;
			$url_padre  = "";

			while ( $id_padre != 0) {
				$categoria_padre   = get_category(absint($id_padre));
				$id_padre          = $categoria_padre->parent;
				$url_padre         = $categoria_padre->slug.'/'.$url_padre;
			}

			$url_category_total    = $site_url."/".$url_padre.$category_slug."/";

		}
		else{
			$url_category_total = $domain_search."/category/".$category_slug."/";
		}

		return $url_category_total;

	}
}

if(!function_exists('get_tag_page_url')){
	function get_tag_page_url($tag,$site_url){

		$tag_id   = $tag->term_id;
		$tag_slug = $tag->slug; 

		$url_tag_total    = $site_url."/tag/".$tag_slug."/";

		return $url_tag_total;

	}

}

//funcion para descomponer el post y crear las variables ssi
if (!function_exists('dashboard_static_html_array_post_content')) {

	function dashboard_static_html_array_post_content($post_content)

	{

		if (empty($post_content)) {

			return array();

		}

		$elements = array();

		$length = strlen($post_content);

		$i = 0;

		$accumulated_content = ''; // Acumulador para texto + inline tags

		while ($i < $length) {

			// Detectar comentarios HTML

			if (substr($post_content, $i, 4) === '<!--') {

				$comment_end = strpos($post_content, '-->', $i);

				if ($comment_end !== false) {

					$comment = substr($post_content, $i, $comment_end - $i + 3);

					// Buscar el siguiente elemento después del comentario

					$next_pos = $comment_end + 3;

					// Saltar espacios en blanco

					while ($next_pos < $length && preg_match('/\s/', $post_content[$next_pos])) {

						$next_pos++;

					}

					// Si hay un elemento siguiente, unirlo con el comentario

					if ($next_pos < $length && $post_content[$next_pos] === '<') {

						$next_element = dashboard_static_html_extract_tag($post_content, $next_pos);

						if ($next_element !== false) {

							// Guardar acumulado antes del comentario

							if (!empty($accumulated_content)) {

								$accumulated_content = trim($accumulated_content);

								if ($accumulated_content !== '') {

									$elements[] = $accumulated_content;

								}

								$accumulated_content = '';

							}

							// Unir comentario + espacios entre medio + elemento siguiente

							$whitespace_between = substr($post_content, $comment_end + 3, $next_pos - ($comment_end + 3));

							$elements[] = $comment . $whitespace_between . $next_element['content'];

							$i = $next_element['end'];

							continue;

						}

					}

					// Guardar acumulado antes del comentario

					if (!empty($accumulated_content)) {

						$accumulated_content = trim($accumulated_content);

						if ($accumulated_content !== '') {

							$elements[] = $accumulated_content;

						}

						$accumulated_content = '';

					}

					// Si no hay elemento siguiente o no es una etiqueta, guardar solo el comentario

					$elements[] = $comment;

					$i = $comment_end + 3;

					continue;

				}

			}

			// Detectar shortcodes de WordPress

			if ($post_content[$i] === '[') {

				$shortcode = dashboard_static_html_extract_shortcode($post_content, $i);

				if ($shortcode !== false) {

					// Guardar acumulado antes del shortcode

					if (!empty($accumulated_content)) {

						$accumulated_content = trim($accumulated_content);

						if ($accumulated_content !== '') {

							$elements[] = $accumulated_content;

						}

						$accumulated_content = '';

					}

					$elements[] = $shortcode['content'];

					$i = $shortcode['end'];

					continue;

				}

			}

			// Detectar etiquetas HTML

			if ($post_content[$i] === '<') {

				$tag = dashboard_static_html_extract_tag($post_content, $i);

				if ($tag !== false) {

					// Verificar si es inline o block

					if (dashboard_static_html_is_inline_tag($tag['content'])) {

						// Es inline: acumular con el texto

						$accumulated_content .= $tag['content'];

						$i = $tag['end'];

						continue;

					} else {

						// Es block: guardar acumulado y crear elemento separado

						if (!empty($accumulated_content)) {

							$accumulated_content = trim($accumulated_content);

							if ($accumulated_content !== '') {

								$elements[] = $accumulated_content;

							}

							$accumulated_content = '';

						}

						$elements[] = $tag['content'];

						$i = $tag['end'];

						continue;

					}

				}

			}

			// Extraer texto suelto (no dentro de etiquetas)

			$text_start = $i;

			while ($i < $length && $post_content[$i] !== '<' && $post_content[$i] !== '[') {

				$i++;

			}

			if ($i > $text_start) {

				$text = substr($post_content, $text_start, $i - $text_start);

				// Solo acumular si hay contenido real (no solo espacios/saltos de línea)

				// O si ya hay contenido acumulado (para preservar espacios entre inline elements)

				if (trim($text) !== '' || !empty($accumulated_content)) {

					$accumulated_content .= $text;

				}

			}

			// Evitar bucle infinito

			if ($i === $text_start) {

				$i++;

			}

		}

		// Guardar cualquier contenido acumulado al final

		if (!empty($accumulated_content) && trim($accumulated_content) !== '') {

			// Limpiar saltos de línea al inicio y final del bloque

			$accumulated_content = trim($accumulated_content);

			$elements[] = $accumulated_content;

		}

		return $elements;

	}

}

// Función para convertir el array de elementos en variables SSI
if (!function_exists('dashboard_static_html_elements_to_ssi')) {

	function dashboard_static_html_elements_to_ssi($elements)

	{

		$html = '';

		if (!is_array($elements) || count($elements) === 0) {

			return $html;

		}

		// Codificar el array completo en JSON para pasarlo como una variable SSI

		$elements_json = json_encode($elements, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

		$elements_base64 = base64_encode($elements_json);

		// Crear variable SSI con el array completo

		$html .= "<!--#set var='post_content_blocks' value='" . $elements_base64 . "' -->\n";

		// Crear variables SSI individuales para cada bloque (opcional, para acceso directo)

		$total_blocks = count($elements);

		$html .= "<!--#set var='post_content_blocks_count' value='" . $total_blocks . "' -->\n";

		// Guardar cada bloque individualmente (útil si quieres acceder a bloques específicos)

		foreach ($elements as $index => $element) {

			$element_safe = str_replace(array('$', '\''), array('&#36;', '&#39;'), $element);

			$element_base64 = base64_encode($element_safe);

			$html .= "<!--#set var='post_content_block_" . $index . "' value='" . $element_base64 . "' -->\n";

		}

		return $html;

	}

}

// Función auxiliar para determinar si una etiqueta es inline
if (!function_exists('dashboard_static_html_is_inline_tag')) {

	function dashboard_static_html_is_inline_tag($tag_content)

	{

		// Etiquetas inline que se deben agrupar con el texto

		$inline_tags = array(

			'a',

			'abbr',

			'b',

			'bdi',

			'bdo',

			'br',

			'cite',

			'code',

			'data',

			'dfn',

			'em',

			'i',

			'kbd',

			'mark',

			'q',

			's',

			'samp',

			'small',

			'span',

			'strong',

			'sub',

			'sup',

			'time',

			'u',

			'var',

			'wbr',

			'del',

			'ins',

			'img'

		);

		// Extraer el nombre de la etiqueta

		if (preg_match('/<\/?([a-zA-Z0-9]+)/', $tag_content, $matches)) {

			$tag_name = strtolower($matches[1]);

			return in_array($tag_name, $inline_tags);

		}

		return false;

	}

}

// Función auxiliar para extraer una etiqueta HTML completa con todo su contenido
if (!function_exists('dashboard_static_html_extract_tag')) {

	function dashboard_static_html_extract_tag($content, $start_pos)

	{

		$length = strlen($content);

		// Verificar que inicia con <

		if ($content[$start_pos] !== '<') {

			return false;

		}

		// Detectar si es una etiqueta de cierre (no debería pasar si parseamos bien)

		if (isset($content[$start_pos + 1]) && $content[$start_pos + 1] === '/') {

			return false;

		}

		// Encontrar el final de la etiqueta de apertura

		$tag_end = strpos($content, '>', $start_pos);

		if ($tag_end === false) {

			return false;

		}

		$opening_tag = substr($content, $start_pos, $tag_end - $start_pos + 1);

		// Verificar si es una etiqueta void (autocontenida)

		$void_tags = array('br', 'img', 'hr', 'input', 'meta', 'link', 'area', 'base', 'col', 'embed', 'param', 'source', 'track', 'wbr');

		// Extraer el nombre de la etiqueta

		if (preg_match('/<([a-zA-Z0-9]+)[\s\/>]/', $opening_tag, $matches)) {

			$tag_name = strtolower($matches[1]);

			// Si es void o self-closing

			if (in_array($tag_name, $void_tags) || substr($opening_tag, -2) === '/>') {

				return array(

					'content' => $opening_tag,

					'end' => $tag_end + 1

				);

			}

			// Buscar la etiqueta de cierre correspondiente

			$closing_tag = '</' . $tag_name . '>';

			$depth = 1;

			$search_pos = $tag_end + 1;

			while ($depth > 0 && $search_pos < $length) {

				// Buscar siguiente apertura o cierre de la misma etiqueta

				$next_open = stripos($content, '<' . $tag_name, $search_pos);

				$next_close = stripos($content, $closing_tag, $search_pos);

				// Si no hay cierre, etiqueta mal formada

				if ($next_close === false) {

					break;

				}

				// Verificar que el siguiente open es realmente una apertura (no parte de otro string)

				if ($next_open !== false && $next_open < $next_close) {

					// Verificar que es una etiqueta completa

					if (preg_match('/<' . $tag_name . '[\s\/>]/i', substr($content, $next_open, 20))) {

						$depth++;

						$search_pos = $next_open + 1;

					} else {

						$search_pos = $next_open + 1;

					}

				} else {

					$depth--;

					if ($depth === 0) {

						$end_pos = $next_close + strlen($closing_tag);

						return array(

							'content' => substr($content, $start_pos, $end_pos - $start_pos),

							'end' => $end_pos

						);

					}

					$search_pos = $next_close + strlen($closing_tag);

				}

			}

		}

		// Si no encontramos cierre, devolver solo la etiqueta de apertura

		return array(

			'content' => $opening_tag,

			'end' => $tag_end + 1

		);

	}

}

// Función auxiliar para extraer shortcodes de WordPress completos
if (!function_exists('dashboard_static_html_extract_shortcode')) {

	function dashboard_static_html_extract_shortcode($content, $start_pos)

	{

		$length = strlen($content);

		// Verificar que inicia con [

		if ($content[$start_pos] !== '[') {

			return false;

		}

		// Buscar el final del shortcode de apertura

		$bracket_end = strpos($content, ']', $start_pos);

		if ($bracket_end === false) {

			return false;

		}

		$opening_shortcode = substr($content, $start_pos, $bracket_end - $start_pos + 1);

		// Extraer el nombre del shortcode

		if (preg_match('/\[([a-zA-Z0-9_-]+)/', $opening_shortcode, $matches)) {

			$shortcode_name = $matches[1];

			// Verificar si es un shortcode auto-cerrado [shortcode /]

			if (substr($opening_shortcode, -2) === '/]') {

				return array(

					'content' => $opening_shortcode,

					'end' => $bracket_end + 1

				);

			}

			// Buscar el shortcode de cierre

			$closing_shortcode = '[/' . $shortcode_name . ']';

			$depth = 1;

			$search_pos = $bracket_end + 1;

			while ($depth > 0 && $search_pos < $length) {

				$next_open = strpos($content, '[' . $shortcode_name, $search_pos);

				$next_close = strpos($content, $closing_shortcode, $search_pos);

				if ($next_close === false) {

					// No hay cierre, asumir shortcode auto-contenido

					return array(

						'content' => $opening_shortcode,

						'end' => $bracket_end + 1

					);

				}

				if ($next_open !== false && $next_open < $next_close) {

					// Verificar que es un shortcode completo

					if (preg_match('/\[' . $shortcode_name . '[\s\]]/', substr($content, $next_open, 20))) {

						$depth++;

						$search_pos = $next_open + 1;

					} else {

						$search_pos = $next_open + 1;

					}

				} else {

					$depth--;

					if ($depth === 0) {

						$end_pos = $next_close + strlen($closing_shortcode);

						return array(

							'content' => substr($content, $start_pos, $end_pos - $start_pos),

							'end' => $end_pos

						);

					}

					$search_pos = $next_close + strlen($closing_shortcode);

				}

			}

		}

		// Si no encontramos un patrón válido, devolver solo hasta el primer ]

		return array(

			'content' => $opening_shortcode,

			'end' => $bracket_end + 1

		);

	}

}

