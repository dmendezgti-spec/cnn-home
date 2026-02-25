<?php 
/**
 * Permite manejar los datos relacionados a rudo
 */
class dpsDshRudo
{
	
	/**
	* Url base de la api de rudo
	*/
	public $api_rudo_base      = 'https://api.rudo.video/api/';

	/**
	* Acción para obtener un video de rudo
	*/
	private $api_path_get_video = 'getvideo/{{key}}?callback=111111';


	
	/**
	* Obtiene el video/audio de Rudo del post (asignado a traves del plugin "rudo_vod_adm")
	*
	* @param {int} $post_id Id del post
	*
	* @return {array}
	*/
	public function get_rudo_data($post_id){
		global $wpdb;
		if ( !is_plugin_active('rudo_vod_adm/rudo_vod_adm.php') )
        	return '';



        //ASIGNAMOS PARA UTILIZAR MULTIPLES CAMPOS O NO
		$rudo_radio_multiple_fields = get_option('rudo_radio_multiple_fields', '');
		$data_return                = array();
	

		$rudo_radio_acf = false;
		if( get_option('rudo_radio_acf')=='y' ){
			$rudo_radio_acf=true;
			if (!is_plugin_active('advanced-custom-fields-pro/acf.php')) {
				return '';
			}
		}

		$rudo_name_custom_field = get_option('rudo_name_custom_field');
	    if( $rudo_name_custom_field==false or empty($rudo_name_custom_field) ){
	    	$rudo_name_custom_field = 'rudo_key';
	    }
		$rudo_name_custom_field_duration     = $rudo_name_custom_field;
		$rudo_name_custom_field_duration     .= '_duration';
		
		$rudo_name_custom_field_tipo_archivo = $rudo_name_custom_field;
		$rudo_name_custom_field_tipo_archivo .= '_type';
		
		$rudo_name_custom_field_download     = $rudo_name_custom_field;
		$rudo_name_custom_field_download     .= '_download';

		switch ($rudo_radio_acf) {
			case true:
				
			    $field_key=$rudo_name_custom_field;

			    if( $rudo_radio_multiple_fields!='n' ){
			    	// SI UTILIZA MULTIPLES CAMPOS
				    $rudo_name_sub_custom_field=get_option('rudo_name_sub_custom_field');
				    if( $rudo_name_sub_custom_field==false or empty($rudo_name_sub_custom_field) ){
				    	return '';
				    }

					$data_return             = array();
					$data_return['multiple'] = true;
					$data_return['videos']   = array();
					$result_keys             = get_field($field_key, $post_id);
					if( !empty($result_keys) && is_array($result_keys) && count($result_keys)>0 ){

						foreach ($result_keys as $key => $key_rudo) {
							$data_return['videos'][]   = array(
								'key'      => $key_rudo['key'],
								'duration' => '00:00:00',
								'type'     => 'video',
								'download' => '',
							);
						}
					}
				}
				else{
				
					$data_return             = array();
					$data_return['multiple'] = false;
					$data_return['videos']   = array();
					$key_rudo                = get_field($field_key, $post_id);
					if( !empty($key_rudo) ){
						$data_return['videos'][] = array(
							'key'      => $key_rudo,
							'duration' => '00:00:00',
							'type'     => 'video',
							'download' => '',
						);
					}
				}

				break;
			
			case false:

				if($rudo_radio_multiple_fields=='' or $rudo_radio_multiple_fields=='y' ){

				    $sql = "
				        SELECT pm.meta_key, pm.meta_value
				        FROM wp_postmeta as pm
				        WHERE pm.meta_key LIKE '".$rudo_name_custom_field."_%' AND pm.post_id='".$post_id."' 
				        ORDER BY pm.meta_id DESC";
					$result                  = $wpdb->get_results( $sql, 'ARRAY_A' );
					$data_return             = array();
					$data_return['multiple'] = true;
					$data_return['videos']   = array();
					$count_row               = 1;
					$limit_row               = 4;

				    if( is_array($result) && count($result)>0 ){
				    	foreach ($result as $key => $value) {
					    	if($key>0){
								$key_rudo      = '';
								$duration_rudo = '';
								$type_rudo     = '';
								$download_rudo = '';

					    		if( $count_row%$limit_row==0){
					    			if( isset($result[$count_row-1]['meta_value']) )
						    			$key_rudo = $result[$count_row-1]['meta_value'];

						    		if( isset($result[$count_row-2]['meta_value']) )
						    			$duration_rudo = $result[$count_row-2]['meta_value'];

						    		if( isset($result[$count_row-3]['meta_value']) )
						    			$type_rudo = $result[$count_row-3]['meta_value'];

						    		if( isset($result[$count_row-4]['meta_value']) )
						    			$download_rudo = $result[$count_row-4]['meta_value'];

					    			$data_return['videos'][] = array(
										'key'      => $key_rudo,
										'duration' => $duration_rudo,
										'type'     => $type_rudo,
										'download' => $download_rudo,
									);
					    		}
					    	}
					    	$count_row++;
					    }
				    }
				}
				else{
					//SI SE ESTA USANDO SOLO UN CAMPO
					$get_meta          = get_post_meta( $post_id, $rudo_name_custom_field, true );
					$get_meta_duration = get_post_meta( $post_id, $rudo_name_custom_field_duration, true );
					$get_meta_tipo     = get_post_meta( $post_id, $rudo_name_custom_field_tipo_archivo, true );
					$get_meta_download = get_post_meta( $post_id, $rudo_name_custom_field_download, true );
					$key_rudo          = '';
					$duration_rudo     = '';
					$type_rudo         = '';
					$download_rudo     = '';
			    	if( !empty($get_meta) ){
			    		$key_rudo = $get_meta;
			    	}
			    	if( !empty($get_meta_duration) ){
			    		$duration_rudo = $get_meta_duration;
			    	}
			    	if( !empty($get_meta_tipo) ){
			    		$type_rudo = $get_meta_tipo;
			    	}
			    	if( !empty($get_meta_download) ){
			    		$download_rudo = $get_meta_download;
			    	}

			    	$data_return = array();
					$data_return['multiple'] = false;
					$data_return['videos']   = array();
					if( !empty($key_rudo) ){
						$data_return['videos'][] = array(
							'key'      => $key_rudo,
							'duration' => (string)$duration_rudo,
							'type'     => (string)$type_rudo,
							'download' => (string)$download_rudo,
						);
					}
				}
				break;
			default:
				return '';
				break;
		}

		return $data_return;		
	}



	/**
	* Realiza peticion para obtener los datos de un video/audio de rudo a traves de la key de rudo asignada por medio del plugin "rudo_vod_adm"
	*
	* @param {object} $post Post de WP
	*
	* @return {boolean|array} False en caso de no cumplirse las validaciones o no poder realizar la petición, o array con los datos del video/audio de rudo
	*/
	public function get_video($post=false){

		if( empty($post) )
			return false;

		//obtiene el nombre del campo personalizado
		$rudo_name_custom_field = get_option('rudo_name_custom_field', false);//campo definido en el plugin "rudo_vod_adm"
	    if( empty($rudo_name_custom_field) )
	    	$rudo_name_custom_field = 'rudo_key'; //campo definido en el plugin "rudo_vod_adm"
	    
	    //consulta la meta key de rudo en el post
		$key_rudo = get_post_meta( $post->ID, $rudo_name_custom_field, true );
		if(empty($key_rudo))
			return false;
		

		//crea url y realiza peticion http
		$url      = $this->api_rudo_base.$this->api_path_get_video;
		$url      = str_replace('{{key}}', $key_rudo, $url);
		$response = wp_remote_request(
			$url,
			[
				'timeout' => 5, //segundos
			]
		);

		//valida la respuesta de la petición
		if( !is_array($response) || !isset($response['response']) || !isset($response['body']) || (int)$response['response']['code']!==200 )
			return false;
		

		//asignamos body
		$body_response = $response['body'];
		$body_response = str_replace( //reemplazamos callback (jsonp)
			[
				'111111({',
				'});'
			],
			[
				'{',
				'}',
			],
			$body_response
		);
		$body_response = @json_decode($body_response, true); // convertimos en array el json


		//si la respuesta de rudo es incorrecta
		if( !is_array($body_response) || $body_response['status']!=='ok' )
			return false;
		

		//retornamos los datos del video/audio
		return $body_response['video'];

	}
}