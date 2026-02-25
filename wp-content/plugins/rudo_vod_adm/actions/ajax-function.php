<?php 

//solamente usuarios logeados
add_action('wp_ajax_rudo_upload_vod', 'ajax_rudo_upload_vod');
add_action('wp_ajax_rudo_load_more_vod', 'ajax_rudo_load_more_vod');
add_action('wp_ajax_rudo_associate_vod_post', 'ajax_rudo_associate_vod_post');


if( !function_exists('getIpRudoWp') ){
	function getIpRudoWp()
	{
	    $ip="unknown";
	    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {  
	        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];  
	    }  
	    elseif (isset($_SERVER['HTTP_VIA'])) {  
	        $ip = $_SERVER['HTTP_VIA'];  
	    }  
	    elseif (isset($_SERVER['REMOTE_ADDR'])) {  
	        $ip = $_SERVER['REMOTE_ADDR'];  
	    }
	    elseif (isset($_SERVER['HTTP_CLIENT_IP'])) {
	        $ip=$_SERVER['HTTP_CLIENT_IP'];
	    }  
	    else {  
	       $ip=$_SERVER['REMOTE_ADDR']; 
	    }  
	    return $ip;
	}
}
function ajax_rudo_upload_vod(){

	$json=array();
	$data=array();

	if(!current_user_can('publish_pages')){
 		$json["status"]='error';
    	$json["msj"]='No tienes permitida esta opción.';
        wp_send_json($json);
 	}

	//INSTANCIAMOS MODELO DE PETICIONES CURL
    $peticiones_Curl = new Peticiones_Curl();
    //FIN INSTANCIA ------------------------

	
	$myIp=getIpRudoWp();
	$data["ip"]=$myIp;
	if(isset($_POST["key_video"]) and !empty($_POST["key_video"]) and strlen($_POST["key_video"])<=20){
		$data["key_video"]=$_POST["key_video"];
	}

	$url_post=$GLOBALS['RUDO_VOD_API'].'/api2/v3/videos-public/get-token-tmp';
	$result_post=$peticiones_Curl->get_token( $url_post,  $data );
	if($result_post==false or $result_post->status=='error'){
		$json["status"]='error';
		$json["msj"]=( isset($result_post->msj) )?$result_post->msj: 'Error al enviar el formulario.';
		wp_send_json($json);
	}

	$json["status"]='ok';
	$json["msj"]='';
	$json["content"]["token_tmp"]=$result_post->content->token_tmp;
	$json["content"]["url"]=$result_post->content->url;
	wp_send_json($json);
}

function ajax_rudo_load_more_vod() {
 	
 	$json=array();
	$data=array();

 	if(!current_user_can('publish_pages')){
 		$json["status"]='error';
    	$json["msj"]='No tienes permitida esta opción.';
        wp_send_json($json);
 	}

 	//INSTANCIAMOS MODELO DE PETICIONES CURL
    $peticiones_Curl = new Peticiones_Curl();
    //FIN INSTANCIA ------------------------

	
	$page_number=1;
	$limit=10;
	$search='';
	if( isset($_POST["rudo_page"]) and is_numeric($_POST["rudo_page"]) and $_POST["rudo_page"]>=0 ){
		$page_number=(int)$_POST["rudo_page"];
	}
	if( isset($_POST["rudo_search"]) and !empty($_POST["rudo_search"]) ){
		$search=(string)$_POST["rudo_search"];
	}


	$start=( $page_number - 1 ) * $limit;
	$url_list=$GLOBALS['RUDO_VOD_API'].'/public_files/wp_api.php?action=files&start='.$start.'&limit='.$limit.'&search='.urlencode($search);
	
	//PETICION CURL
    $listado_vod=$peticiones_Curl->get_resource($url_list, null);
    if( $listado_vod==false ){
    	$json["status"]='error';
    	$json["msj"]='Error en la peticion de recursos';
        wp_send_json($json);
    }

    //RETORNAMOS ARRAY CON LOS DATOS DE VIDEO
    $arr_return=array();
    if(is_object($listado_vod) and isset($listado_vod->videos) and count($listado_vod->videos)>0):
	    foreach ($listado_vod->videos as $key => $value) {
	        $arr_return[]=array(
				'key'       =>$value->key,
				'titulo'    =>$value->titulo,
				'publico'   =>mb_strtolower($value->publico),
				'duracion'  =>$value->duracion,
				'estado'    =>mb_strtolower($value->estado),
				'imagen'    =>$value->imagenes->medium,
				'fecha_f'   =>$value->fecha_f,
				'tipo'      =>$value->tipo,
				'podcast'   =>$value->podcast,
				'download'  =>$value->download,
				'is_square' =>( isset($value->is_square) )? (int)$value->is_square:0,
	        );
	    }
	endif;

	$json["status"]      ='ok';
	$json["msj"]         ='';
	$json["page_number"] =(int)$listado_vod->page_next;
	$json["total_user"]  =$listado_vod->totalRecords;
	$json["total_list"]  =$listado_vod->totalDisplayRecords;
	$json["vods"]        =$arr_return;
    wp_send_json($json);
}


function _rudo_row_post_meta($last_id, $rudo_name_custom_field, $total_key, $rudo_value_field){
	// $update_meta=wp_create_nonce( 'add-meta' );

	if( (int)$total_key==0 )
		$name_field_post_meta=$rudo_name_custom_field;
	else
		$name_field_post_meta=$rudo_name_custom_field.(int)$total_key;

	return '<tr id="meta-'.$last_id.'">
			<td class="left">
				<label class="screen-reader-text" for="meta-'.$last_id.'-key">Clave</label><input name="meta['.$last_id.'][key]" id="meta-'.$last_id.'-key" type="text" size="20" value="'.$name_field_post_meta.'" />
				<div class="submit"><input type="submit" name="deletemeta['.$last_id.']" id="deletemeta['.$last_id.']" class="button deletemeta button-small" value="Eliminar" data-wp-lists="delete:the-list:meta-'.$last_id.'::_ajax_nonce='.wp_create_nonce('delete-meta_'.$last_id).'"  />
				'.wp_nonce_field( 'change-meta', '_ajax_nonce', false, false ).'
				
			<td>
				<label class="screen-reader-text" for="meta-'.$last_id.'-value">Valor</label>
				<textarea name="meta['.$last_id.'][value]" id="meta-'.$last_id.'-value" rows="2" cols="30">'.$rudo_value_field.'</textarea>
				</td>
		</tr>';
}

function get_mid_by_key( $post_id, $meta_key ) {
  global $wpdb;
  $mid = $wpdb->get_var( $wpdb->prepare("SELECT meta_id FROM $wpdb->postmeta WHERE post_id = %d AND meta_key = %s limit 1", $post_id, $meta_key) );
  if( $mid != '' )
    return (int)$mid;
 
  return false;
}

function ajax_rudo_associate_vod_post() {
 	
	$json=array();
	$data=array();

	if(!current_user_can('publish_pages')){
 		$json["status"]='error';
    	$json["msj"]='No tienes permitida esta opción.';
        wp_send_json($json);
 	}

 	if( get_option('rudo_radio_auto_save_options')=='n' ){
 		$json["status"]='error';
    	$json["msj"]='Esta opcion esta deshabilitada.';
        wp_send_json($json);
 	}

 	//ASIGNAMOS PARA UTILIZAR MULTIPLES CAMPOS O NO
 	$rudo_radio_multiple_fields = get_option('rudo_radio_multiple_fields');


	$rudo_key          = '';
	$rudo_duration     = '00:00:00';
	$rudo_tipo_archivo = 'video';
	$rudo_post_id      = 0;
	$rudo_download     = '';
	if( isset($_POST["rudo_post_id"]) and is_numeric($_POST["rudo_post_id"]) and $_POST["rudo_post_id"]>=0 ){
		$rudo_post_id=(int)$_POST["rudo_post_id"];
	}
	if( isset($_POST["rudo_key"]) and !empty($_POST["rudo_key"]) ){
		$rudo_key=(string)$_POST["rudo_key"];
	}
	if( isset($_POST["rudo_duration"]) and !empty($_POST["rudo_duration"]) ){
		$rudo_duration=(string)$_POST["rudo_duration"];
	}
	if( isset($_POST["tipo"]) and !empty($_POST["tipo"]) and strtolower($_POST["tipo"])=='audio' ){
		$rudo_tipo_archivo='audio';
		if( isset($_POST["podcast"]) and (int)$_POST["podcast"]==1 )
			$rudo_tipo_archivo='podcast';
	}
	if( isset($_POST["download"]) and !empty($_POST["download"]) ){
		$rudo_download=filter_var($_POST["download"], FILTER_SANITIZE_URL);
	}

	$rudo_radio_acf=false;
	if( get_option('rudo_radio_acf')=='y' ){
		$rudo_radio_acf=true;
		if (!is_plugin_active('advanced-custom-fields-pro/acf.php')) {
			$json["status"]='error';
			$json["msj"]='Imposible agregar el video, No se encontro el plugin Advance Custom Field Pro (ACF), o no esta activado.';
			wp_send_json($json);
		}
	}

	$data_post = get_post($rudo_post_id);
	if($data_post==null ){
		$json["status"]='error';
	    $json["msj"]='El post no existe.';
	    wp_send_json($json);
    }
    
    if( $data_post->post_type=='page' ){
        $json["status"]='error';
	    $json["msj"]='Debe seleccionar un post válido.';
	    wp_send_json($json);
    }


    switch ($rudo_radio_acf) {
    	case true:
    		$rudo_name_custom_field=get_option('rudo_name_custom_field');
		    if( $rudo_name_custom_field==false or empty($rudo_name_custom_field) ){
		    	$json["status"]='error';
			    $json["msj"]='Imposible agregar el video, no se encontró ningún custom field (ACF) asociado al nombre ingresado en la seccion de Configuración.';
			    wp_send_json($json);
		    }

		    $field_key=$rudo_name_custom_field;
			$post_id = $data_post->ID;

		    if( $rudo_radio_multiple_fields!='n' ){
		    	// SI UTILIZA MULTIPLES CAMPOS
			    $rudo_name_sub_custom_field=get_option('rudo_name_sub_custom_field');
			    if( $rudo_name_sub_custom_field==false or empty($rudo_name_sub_custom_field) ){
			    	$json["status"]='error';
				    $json["msj"]='Imposible agregar el video, no se encontró ningún sub custom field (ACF) asociado al campo repeater ingresado en la seccion RUDO->Configuración.';
				    wp_send_json($json);
			    }

			    $tmp_value=get_field($field_key, $post_id);
				if( $tmp_value==false or empty($tmp_value) )
					$tmp_value=array();


				$value=$tmp_value;
				$value[] = array($rudo_name_sub_custom_field => $rudo_key);
				update_field( $field_key, $value, $post_id );
			}
			else{
			
				// SI SOLO UTILIZA UN CAMPO
				update_field( $field_key, $rudo_key, $post_id );
			}
		    

			

			//RETORNAMOS EL ROW META VACIO EN ESTA OPCION
			$return_row_meta='';
			$last_id='';
			$last_id_time='';

    		break;
    	case false:

    		$rudo_name_custom_field=get_option('rudo_name_custom_field');
		    if( $rudo_name_custom_field==false or empty($rudo_name_custom_field) ){
		    	$rudo_name_custom_field='rudo_key';
		    }
		    $rudo_name_custom_field_duration=$rudo_name_custom_field;
		    $rudo_name_custom_field_duration.='_duration';

		    $rudo_name_custom_field_tipo_archivo=$rudo_name_custom_field;
		    $rudo_name_custom_field_tipo_archivo.='_type';

		    $rudo_name_custom_field_download=$rudo_name_custom_field;
		    $rudo_name_custom_field_download.='_download';

		    //SI SE ESTAN USANDO MULTIPLES CAMPOS
		    if($rudo_radio_multiple_fields=='' or $rudo_radio_multiple_fields=='y' ){
				$rudo_name_custom_field              .='_';
				$rudo_name_custom_field_duration     .='_';
				$rudo_name_custom_field_tipo_archivo .='_';
				$rudo_name_custom_field_download     .='_';

		    	global $wpdb;
			    $sql = "
			        SELECT count(*) as total_key
			        FROM wp_postmeta as pm
			        WHERE pm.meta_key LIKE '".$rudo_name_custom_field_duration."%' AND post_id='$data_post->ID' ";
			    $result = $wpdb->get_results( $sql, 'ARRAY_A' );
			    $total_key=(int)$result[0]["total_key"];
			    $total_key++;

				$last_id          =add_post_meta($data_post->ID, $rudo_name_custom_field.(int)$total_key, $rudo_key );
				$last_id_time     =add_post_meta($data_post->ID, $rudo_name_custom_field_duration.(int)$total_key, $rudo_duration );
				$last_id_tipo     =add_post_meta($data_post->ID, $rudo_name_custom_field_tipo_archivo.(int)$total_key, $rudo_tipo_archivo );
				$last_id_download =add_post_meta($data_post->ID, $rudo_name_custom_field_download.(int)$total_key, $rudo_download );
		    }
		    else{

		    	//SI SE ESTA USANDO SOLO UN CAMPO
		    	$last_id='';
		    	$get_meta=get_post_meta( $data_post->ID, $rudo_name_custom_field, true );
		    	if( $get_meta==false ){
		    		$last_id=add_post_meta( $data_post->ID, $rudo_name_custom_field, $rudo_key );
		    	}
		    	else{
		    		update_post_meta( $data_post->ID, $rudo_name_custom_field, $rudo_key );
		    		$last_id=get_mid_by_key($data_post->ID, $rudo_name_custom_field);
		    	}

		    	$last_id_time='';
		    	$get_meta_duration=get_post_meta( $data_post->ID, $rudo_name_custom_field_duration, true );
		    	if( $get_meta_duration==false ){
		    		$last_id_time=add_post_meta( $data_post->ID, $rudo_name_custom_field_duration, $rudo_duration );
		    	}
		    	else{
		    		update_post_meta( $data_post->ID, $rudo_name_custom_field_duration, $rudo_duration );
		    		$last_id_time=get_mid_by_key($data_post->ID, $rudo_name_custom_field_duration);
		    	}

		    	$last_id_tipo='';
		    	$get_meta_tipo=get_post_meta( $data_post->ID, $rudo_name_custom_field_tipo_archivo, true );
		    	if( $get_meta_tipo==false ){
		    		$last_id_tipo=add_post_meta( $data_post->ID, $rudo_name_custom_field_tipo_archivo, $rudo_tipo_archivo );
		    	}
		    	else{
		    		update_post_meta( $data_post->ID, $rudo_name_custom_field_tipo_archivo, $rudo_tipo_archivo );
		    		$last_id_tipo=get_mid_by_key($data_post->ID, $rudo_name_custom_field_tipo_archivo);
		    	}

		    	$last_id_download='';
		    	$get_meta_download=get_post_meta( $data_post->ID, $rudo_name_custom_field_download, true );
		    	if( $get_meta_download===false ){
		    		$last_id_download=add_post_meta( $data_post->ID, $rudo_name_custom_field_download, $rudo_download );
		    	}
		    	else{
		    		update_post_meta( $data_post->ID, $rudo_name_custom_field_download, $rudo_download );
		    		$last_id_download=get_mid_by_key($data_post->ID, $rudo_name_custom_field_download);
		    	}

		    	$total_key=0;
		    }
		   	
		   	//entregamos la row que se agregara en el listado de post meta (campos personalizados)
		    $return_row_meta=_rudo_row_post_meta($last_id, $rudo_name_custom_field, $total_key, $rudo_key);
		    $return_row_meta.=_rudo_row_post_meta($last_id_time, $rudo_name_custom_field_duration, $total_key, $rudo_duration);
		    $return_row_meta.=_rudo_row_post_meta($last_id_tipo, $rudo_name_custom_field_tipo_archivo, $total_key, $rudo_tipo_archivo);
		    $return_row_meta.=_rudo_row_post_meta($last_id_download, $rudo_name_custom_field_download, $total_key, $rudo_download);

    		break;
    }
    

	$json["status"]           ='ok';
	$json["msj"]              ='Se ha agregado al post.';
	$json["return_row_meta"]  =$return_row_meta;
	$json["acf"]              =$rudo_radio_acf;
	$json["meta_id"]          =$last_id;
	$json["meta_id_time"]     =$last_id_time;
	$json["meta_id_tipo"]     =$last_id_tipo;
	$json["meta_id_download"] =$last_id_download;
    wp_send_json($json);
}



