<?php 
/**
 * Carolina id -> 1
 * Clase creada con el fin de manejar las funciones exclusivas para el sitio en cuestion, ya que, la instalación de este wordpress es multisite, 
 * por lo cual al guardar ayudara a separar los llamados a funciones o datos que son exclusivos de cada sitio
 */
class dpsDshFunctionsSiteCarolina
{

	/**
	* Obtiene los post relacionados en base a los tags del post padre
	* @param {int} $post_id Id del post padre
	* @param {array} $tags_post Tags del post padre
	*
	* @global {model} $dpsDshUtils Modelo con clases utiles para el plugin
	*
	* @return {array} posts relacionados
	*/
	public function related_posts( $post_id, $tags_post=[] ){
		global $dpsDshUtils;

		$related = array();

		if( !is_array($tags_post) or count($tags_post)<=0 )
			return $related;
		if( !isset($post_id) or !is_numeric($post_id) or abs($post_id)<=0 )
			return $related;

		$tags_ids = array();
		foreach ($tags_post as $key => $value) {
			$tags_ids[] = $value['id'];
		}


		$args = array(
			'tag__in'        => $tags_ids,
			'orderby'        => 'date',
			'post_type'      => get_post_type($post_id),
			'order'          => 'DESC',
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'post__not_in'   => array($post_id)
		);
		$posts = new WP_Query( $args );
		wp_reset_query();

		if( $posts!=false && isset($posts->posts) && is_array($posts->posts) ):
	        foreach( $posts->posts as $key => $value ) {
				$id          = $value->ID;
				$post_title  = get_the_title($value);//SANITIZA EL TITULO
				$post_title  = str_replace(array('$',"'"), array('&#36;','&#8217;'), $post_title );//despues de encodear el titulo si queda una comilla la cerramos (problemas de wordpress con comillas simples dentro de comillas doble)
				$segment_url = dashboard_static_html_create_url_output_format($value);
				$image       = get_the_post_thumbnail_url($value, 'medium');

				if(!empty($image))
					$image = dashboard_static_html_replace_url_multimedia($image, $dpsDshUtils->site_url, $dpsDshUtils->image_url);

				//portada name
				$portada_principal = get_post_meta($value->ID, '_dashboard_static_html_category_url', true);
	            $portada_principal = $dpsDshUtils->get_data_portada_url($portada_principal);

				$related[]=array(
					'id_post'       => $value->ID,
					'post_title'    => $post_title,
					'post_link'     => $segment_url,
					'portada_name' 	=> dashboard_static_html_sanitize_string($portada_principal->name),
					'image'         => $image,
				);
	        }
	    endif;
		return $related;
	}


	/**
	* Retorna datos adicionales del post/post type/page para ser cargados en variables ssi
	* @param {string} $type Tipo de dato que se desea recuperar
	* @param {object} $post Datos del post actual
	*
	* @global {model} $dpsDshUtils Modelo con clases utiles para el plugin
	*
	* @return {array} Datos extras
	*/
	public function extra_data($type, $post = null){
		global $dpsDshUtils;

		if($post==null)
			return [];

		$site_url       = $dpsDshUtils->site_url;
		$image_url      = $dpsDshUtils->image_url;
		$multisite_bool = is_multisite();
		$type           = strtolower($type);
		$extras         = [];
		$dpsDshRudo     = new dpsDshRudo();




		// ****************************
		// FECHA DEL POST
		$get_the_date = get_the_date('l D M F', $post);
		$get_the_date = explode(' ', $get_the_date);
		$extras[]     = ['name'=>'post_fecha_full_day_text', 'value'=> $get_the_date[0] ];//lunes, martes, etc
		$extras[]     = ['name'=>'post_fecha_short_day_text', 'value'=> $get_the_date[1] ];//lun, mar
		$extras[]     = ['name'=>'post_fecha_short_month_text', 'value'=> $get_the_date[2] ];//ene, feb
		$extras[]     = ['name'=>'post_fecha_full_month_text', 'value'=> $get_the_date[3] ];//enero, febrero
		// ****************************


		// ****************************
		// FECHA DE ACTUALIZACIÓN POST
		$get_the_time          = get_the_time('YmdHi',$post);
		$get_the_modified_time = get_the_modified_time('YmdHi',$post);
		if( $get_the_time!=$get_the_modified_time ){
			$get_the_modified_date = get_the_modified_date('l d M Y H i s', $post);
			$get_the_modified_date = explode(' ', $get_the_modified_date);
			$extras[]              = ['name'=>'update_date_day_text', 'value'=>$get_the_modified_date[0] ];
			$extras[]              = ['name'=>'update_date_day', 'value'=>$get_the_modified_date[1] ];
			$extras[]              = ['name'=>'update_date_month_short_text', 'value'=>$get_the_modified_date[2] ];
			$extras[]              = ['name'=>'update_date_year', 'value'=>$get_the_modified_date[3] ];
			$extras[]              = ['name'=>'update_time_hour', 'value'=>$get_the_modified_date[4] ];
			$extras[]              = ['name'=>'update_time_min', 'value'=>$get_the_modified_date[5] ];
			$extras[]              = ['name'=>'update_time_sec', 'value'=>$get_the_modified_date[6] ];
		}
		// ****************************


		if (isset($_REQUEST['_dashboard_static_html_amp_google'])) {
			$extras[] = ['name'=>'show_note_amp', 'value'=>1];
		}


		switch ($type) {
			
			case 'post':

				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

				}
				break;

			case 'yo-veo-carolina':

				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

					//consultamos el programa que tiene asociado el post (traemos solo el primer resultado)
					$programa = get_terms([
						'taxonomy'   => 'category',//taxonomy
						'object_ids' => [$post->ID],//solo la categoria asociada a este post
						'hide_empty' => false,
						'parent'     => 22,//id de programa
						'number'     => 1
					]);
					if( is_array($programa) && isset($programa[0]) ){
						$programa            = $programa[0];
						$_program__title     = dashboard_static_html_sanitize_string($programa->name);
						$_program__schedule  = dashboard_static_html_sanitize_string( get_field('_programas_horario', 'category_'.$programa->term_id) );
						$_program__announcer = dashboard_static_html_sanitize_string( get_field('_programas_conductores', 'category_'.$programa->term_id) );
						$extras[]            = ['name'=>'_program__title', 'value'=>$_program__title ];
						$extras[]            = ['name'=>'_program__schedule', 'value'=>$_program__schedule ];
						$extras[]            = ['name'=>'_program__announcer', 'value'=>$_program__announcer ];
						$extras[]            = ['name'=>'_program__slug', 'value'=>$programa->slug ];
					}


					//*****************
					// Consulta el video de rudo (si tiene asignado uno en los post meta), y guarda datos de rudo en el post, ademas retorna los necesarios para agregarlos al ssi
					$response  = $dpsDshRudo->get_video($post);
					$data_rudo = $this->setAndReturnDataRudoInPost($post, $response);
					if( !empty($data_rudo) && is_array($data_rudo) ){
						foreach ($data_rudo as $value_extra ) 
							$extras[] = $value_extra;
						
					}
					//*****************

				}
				break;

			case 'page':

				
				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {

					// CODIGO PARA OBTENER VALORES UTILIZANDO ACF

				}
				break;

		}

		return $extras;
		
	}


	/**
	* Guarda y retorna datos de rudo en el post
	*
	* @param {object} $post Post de WP
	* @param {array} $video_data Datos de un video/audio de rudo
	*
	* @return {boolean|array} False en caso de no cumplirse las validaciones, o array con los datos de rudo para agregar al SSI
	*/
	public function setAndReturnDataRudoInPost($post=false, $video_data=false){


		$return_data = [];
		if( empty($post) || empty($video_data) || !isset($video_data['key']) ){
			delete_post_meta( $post->ID, '_image_rudo_post_video' ); // eliminamos post meta en caso de existir
			return false;
		}


		//si existe el array imagenes y no es la imagen por defecto de rudo
		if( 
			is_array($video_data['imagenes']) 
			&& !empty($video_data['imagenes']['high']) 
			&& strpos($video_data['imagenes']['high'], 'novideo.jpg')===false 
		){

			//asignamos la imagen y guarda el post meta
			$_image_rudo_post_video = $video_data['imagenes']['high'];
			update_post_meta($post->ID, '_image_rudo_post_video', $_image_rudo_post_video );

			//retornamos en el formato que acepta el array de datos extras para el SSI
			$return_data[] = [
				'name'  => '_image_rudo_post_video',
				'value' => $_image_rudo_post_video,
			];
			return $return_data;

		}

		//si no hay imagen eliminamos el post meta
		delete_post_meta( $post->ID, '_image_rudo_post_video' );
		return false;
		
	}
}