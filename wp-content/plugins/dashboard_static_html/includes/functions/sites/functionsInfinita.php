<?php 
/**
 * Infinita id -> 2
 * Clase creada con el fin de manejar las funciones exclusivas para el sitio en cuestion, ya que, la instalación de este wordpress es multisite, 
 * por lo cual al guardar ayudara a separar los llamados a funciones o datos que son exclusivos de cada sitio
 */
class dpsDshFunctionsSiteInfinita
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
	public function related_posts( $post_id, $tags_post=array() ){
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

				$image          = get_the_post_thumbnail_url($value, 'medium');
				$_tag_principal = get_field('_tag_principal', $value->ID ); //(object)
				$tag_principal  = false;
				if(!empty($_tag_principal)){
					$tag_principal = wptexturize($_tag_principal->name);
					$tag_principal = convert_chars($tag_principal);
					$tag_principal = dashboard_static_html_sanitize_string($tag_principal);
					// $tag_principal = str_replace(array('$',"'"), array('&#36;','&#8217;'), $tag_principal );
				}

				if(!empty($image))
					$image = dashboard_static_html_replace_url_multimedia($image, $dpsDshUtils->site_url, $dpsDshUtils->image_url);

				$related[]=array(
					'id_post'       => $value->ID,
					'post_title'    => $post_title,
					'post_link'     => $segment_url,
					'post_date'     => get_the_date('M d Y', $value),
					'image'         => $image,
					'tag_principal' => $tag_principal,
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

				//galeria sitio antiguo
				$_dps_old_site_gallery = get_post_meta($post->ID, '_dps_old_site_gallery', true);
				if( !empty($_dps_old_site_gallery) && is_array($_dps_old_site_gallery) )
					$extras[] = ['name'=>'_dps_old_site_gallery', 'value'=>json_encode($_dps_old_site_gallery) ];


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

					// AGREGA AL ARRAY LOS DATOS DEL VIDEO PRINCIPAL
					$extras = array_merge($extras, $this->getMainVideo($post));
					
				}
				break;

			case 'podcasts':

				//galeria sitio antiguo
				$_dps_old_site_gallery = get_post_meta($post->ID, '_dps_old_site_gallery', true);
				if( !empty($_dps_old_site_gallery) && is_array($_dps_old_site_gallery) )
					$extras[] = ['name'=>'_dps_old_site_gallery', 'value'=>json_encode($_dps_old_site_gallery) ];


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

					// AGREGA AL ARRAY LOS DATOS DEL VIDEO PRINCIPAL
					$extras = array_merge($extras, $this->getMainVideo($post));

				}
				break;

			case 'que-hacer':

				//galeria sitio antiguo
				$_dps_old_site_gallery = get_post_meta($post->ID, '_dps_old_site_gallery', true);
				if( !empty($_dps_old_site_gallery) && is_array($_dps_old_site_gallery) )
					$extras[] = ['name'=>'_dps_old_site_gallery', 'value'=>json_encode($_dps_old_site_gallery) ];


				if (is_plugin_active('advanced-custom-fields-pro/acf.php')) {
					// ---AQUI CODIGO PARA OBTENER VALORES UTILIZANDO ACF---

					// AGREGA AL ARRAY LOS DATOS DEL VIDEO PRINCIPAL
					$extras = array_merge($extras, $this->getMainVideo($post));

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

	public function getMainVideo($post=false){
		$extras = [];

		if( empty($post) )
			return $extras;

		$_embed_redes__tipo = get_field('_embed_redes__tipo', $post->ID);
		$extras[]           = ['name'=>'_embed_redes__tipo', 'value'=>$_embed_redes__tipo ];
		if( $_embed_redes__tipo==='rudo' ){
			$_video_principal = get_field('_embed_redes__key_rudo', $post->ID);
			$extras[]         = ['name'=>'_video_principal', 'value'=>$_video_principal ];
		}
		else if( $_embed_redes__tipo==='mdstrm' ){
			$_video_principal = get_field('_embed_redes__id_mdstrm', $post->ID);
			$extras[]         = ['name'=>'_video_principal', 'value'=>$_video_principal ];
		}
		else if( $_embed_redes__tipo==='redes_sociales' ){
			$_video_principal = get_field('_embed_redes__url_redes_sociales', $post->ID);
			$extras[]         = ['name'=>'_video_principal', 'value'=>$_video_principal ];

			//GENERAMOS AMP DEL EMBED DE REDES SOCIALES
			$post_video_amp = [
				'ID'           => 0,
				'post_content' => $_video_principal
			];
			$amp = dashboard_static_html_amp_content( (object)$post_video_amp );
			if(!empty($amp) && is_array($amp)){
				$extras[]         = ['name'=>'_video_principal_amp_script', 'value'=>$amp['scripts'] ];
				$extras[]         = ['name'=>'_video_principal_amp_iframe', 'value'=>str_replace(array('$', '\''), array('&#36;', '&#39;'), $amp['content']) ];
			}

		}

		return $extras;
        
    }

}