<?php 
/**
 * ROMANTICA id -> 3
 * Clase creada con el fin de manejar las funciones exclusivas para el sitio en cuestion, ya que, la instalación de este wordpress es multisite, 
 * por lo cual al guardar ayudara a separar los llamados a funciones o datos que son exclusivos de cada sitio
 */
class dpsDshFunctionsSiteRomantica
{
	
	function __construct()
	{
	}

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
			'posts_per_page' => 3,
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
					'post_date'     => get_the_date('d/m/Y', $value),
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

				//video sitio antiguo
				$_video_principal_rudo = get_post_meta($post->ID, '_video_principal_rudo', true);
				if( !empty($_video_principal_rudo) )
					$extras[] = ['name'=>'_video_principal_rudo', 'value'=>$_video_principal_rudo ];


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

				}
				break;

			case 'horoscopo':


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

					//DATOS DEL HOROSCOPO
					$horoscopo_data = $this->horoscopo_data($post);
					if(!empty($horoscopo_data) && is_array($horoscopo_data) ){
						foreach ($horoscopo_data as $value) {
							$extras[] = $value;
						}
					}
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
	* Agrega contenido adicional a los datos extras retornados en el estatico
	*
	* @param {object} $post Post de WP
	*
	* @global {model} $dpsDshUtils Modelo con clases utiles para el plugin
	*
	* @return {boolean|array} False en caso de no cumplirse las validaciones, o array con los datos para agregar al SSI
	*/
	public function horoscopo_data($post = null){
		global $dpsDshUtils;
		$return_data = [];

		if( empty($post) )
			return false;

		$site_url     = $dpsDshUtils->site_url;
		$image_url    = $dpsDshUtils->image_url;
		$array_signos = [
			'aries'       => 'Aries',
			'tauro'       => 'Tauro',
			'geminis'     => 'Géminis',
			'cancer'      => 'Cáncer',
			'leo'         => 'Leo',
			'virgo'       => 'Virgo',
			'libra'       => 'Libra',
			'escorpio'    => 'Escorpio',
			'sagitario'   => 'Sagitario',
			'capricornio' => 'Capricornio',
			'acuario'     => 'Acuario',
			'piscis'      => 'Piscis'
		];


		$scripts_amp = [];
		foreach ($array_signos as $signo_key => $nombre) {
			
			$name_var_ssi = '_horoscopo_signo_'.$signo_key;
			$data_signo   = get_field('_horoscopo_config__signo_'.$signo_key, $post->ID);

			$return_data[] = [
				'name'  => $name_var_ssi, 
				'value' => $nombre 
			];
			if( isset($data_signo['_signo_attr_amor']) && !empty($data_signo['_signo_attr_amor']) ){
				$return_data[] = [
					'name'  => $name_var_ssi.'__attr_amor', 
					'value' => dashboard_static_html_sanitize_string($data_signo['_signo_attr_amor'])
				];
			}
			if( isset($data_signo['_signo_attr_riqueza']) && !empty($data_signo['_signo_attr_riqueza']) ){
				$return_data[] = [
					'name'  => $name_var_ssi.'__attr_riqueza', 
					'value' => dashboard_static_html_sanitize_string($data_signo['_signo_attr_riqueza'])
				];
			}
			if( isset($data_signo['_signo_attr_bienestar']) && !empty($data_signo['_signo_attr_bienestar']) ){
				$return_data[] = [
					'name'  => $name_var_ssi.'__attr_bienestar', 
					'value' => dashboard_static_html_sanitize_string($data_signo['_signo_attr_bienestar'])
				];
			}
			if( isset($data_signo['_signo_descripcion']) && !empty($data_signo['_signo_descripcion']) ){

				//descripcion
				$_signo_descripcion = apply_filters('the_content', $data_signo['_signo_descripcion']);
				$_signo_descripcion = str_replace(array('$', '\''), array('&#36;', '&#39;'), $_signo_descripcion );
				$_signo_descripcion = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $_signo_descripcion);//QUITAMOS COMENTARIOS
				if(strtolower($site_url)!=strtolower($image_url) ){
	            	$_signo_descripcion = str_replace($site_url.'/static', $image_url, $_signo_descripcion );
	            	$_signo_descripcion = str_replace($site_url.'/wp-content/uploads', $image_url, $_signo_descripcion );
				}
				$return_data[]      = [
					'name'  => $name_var_ssi.'__descripcion', 
					'value' => $_signo_descripcion
				];

				//descripcion en amp
				$post_aux = [
					'post_content' => $data_signo['_signo_descripcion']
				];
				$amp             = dashboard_static_html_amp_content( (object)$post_aux );
				$description_amp = $amp['content'];
				$scripts_amp_tmp     = $amp['scripts'];
				$description_amp = str_replace(array('$', '\''), array('&#36;', '"'), stripslashes($description_amp));
				//REEMPLAZAMOS LA URL DE LAS IMAGENES EN EL CONTENIDO
				if(strtolower($site_url)!=strtolower($image_url) ){
	            	$description_amp = str_replace($site_url.'/static', $image_url, $description_amp );
	            	$description_amp = str_replace($site_url.'/wp-content/uploads', $image_url, $description_amp );
				}
				$return_data[]      = [
					'name'  => $name_var_ssi.'__descripcion_amp', 
					'value' => $description_amp
				];

				//parcea las etiquetas script y los agrega a un array global (ya que al obtener etiquetas script por cada signo del horoscopo es posible que se repitan y de errores en amp)
				if(!empty($scripts_amp_tmp)){
					preg_match_all('/custom-element="([^"]*)"/i',$scripts_amp_tmp, $result_scripts);
					if( is_array($result_scripts) && isset($result_scripts[1]) )
						$scripts_amp = array_merge($scripts_amp, $result_scripts[1]);
					
				}
			}
		}


		//si hay elementos en el array quita los repetidos y genera los tag script de cada elemento que se necesita
		$scripts_amp_tag = '';
		if(is_array($scripts_amp) && count($scripts_amp)>0 ){
			$scripts_amp = array_unique($scripts_amp);
			foreach ($scripts_amp as $value) {
				$src  = sprintf(
					'https://cdn.ampproject.org/v0/%s-0.1.js',
					$value
				);
				$scripts_amp_tag.='<script async custom-element="'.$value.'" src="'.$src.'"></script> ';
			}
			
			//agrega el script de amp
			$return_data[]      = [
				'name'  => '_horoscopo_signo__script_amp', 
				'value' => $scripts_amp_tag
			];
		}


		return $return_data;
		
	}
}