<?php 
//solamente usuarios logeados
add_action('wp_ajax_real_time_item_listado', 'ajax_real_time_item_listado');
add_action('wp_ajax_real_time_item_save', 'ajax_real_time_item_save');
add_action('wp_ajax_real_time_item_delete', 'ajax_real_time_item_delete');
add_action('wp_ajax_real_time_item_order', 'ajax_real_time_item_order');

if( !function_exists('ajax_real_time_item_listado') ){
	function ajax_real_time_item_listado(){
		global $wpdb;
		$json                = array();
		$data                = array();
		$listado             = [];
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();
		if(!current_user_can('edit_pages')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_REQUEST['real_time']) or !is_numeric($_REQUEST['real_time']) or abs($_REQUEST['real_time'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;
		$idrt      = abs($_REQUEST['real_time']);
		$real_time = $modeloRealTime->get( $idrt );

	 	if($real_time!=false){
	 		$listado_tmp = $modeloRealTimeItems->all( $real_time['idrt'] );
	 		if($listado_tmp!=false){
	 			foreach ($listado_tmp as $key => $value) {

	 				$content = stripslashes_deep($value['real_time_item_content']);
					$content = apply_filters('the_content', $content);
					// $content = preg_replace('#<!--(.*?)>(.*?)<!(.*?)-->#is', '', $content);
					
					
					$listado[] = [
						'id'      => abs($value['idrti']),
						'title'   => stripslashes_deep($value['real_time_item_title']),
						'content' => $content,
						'url'     => (string)$value['real_time_item_url'],
						'source'  => (string)stripslashes_deep($value['real_time_item_source']),
						'date'    => (string)$value['real_time_item_date_event_f'],
						'hour'    => (string)$value['real_time_item_time_event_f'],
					];
					
		 			// $listado[] = [
						// 'id'     => abs($value['idrti']),
						// 'fecha'  => (string)$value['real_time_item_date_event_f'],
						// 'hora'   => (string)$value['real_time_item_time_event_f'],
						// 'titulo' => stripslashes($value['real_time_item_title']),
		 			// ];
	 			}
	 		}
	 	}

		$json["status"]    = 'ok';
		$json["msg"]       = '';
		$json["t_listado"] = count($listado);
		$json["listado"]   = $listado;
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_item_save') ){
	function ajax_real_time_item_save(){
		global $wpdb;
		$json                =array();
		$data                =array();
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();
		if(!current_user_can('edit_pages')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_REQUEST['real_time']) or !is_numeric($_REQUEST['real_time']) or abs($_REQUEST['real_time'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;
	 	if(!isset($_REQUEST['real_time_item_title']) or empty($_REQUEST['real_time_item_title']) or strlen($_REQUEST['real_time_item_title'])>255 ):
	 		$json["status"]='error';
	    	$json["msg"]='Título no válido.';
	        wp_send_json($json);
	 	endif;

		$id_author                 = get_current_user_id();
		$idrt                      = abs($_REQUEST['real_time']);
		$real_time_item_title      = trim($_REQUEST['real_time_item_title']);
		$real_time_item_url        = null;
		$real_time_item_source     = null;
		$real_time_item_content    = null;
		$real_time_item_date_event = null;
		$real_time_item_time_event = null;
		$real_time_item_order      = 1;
		$real_time                 = $modeloRealTime->get( $idrt );

	 	if( $real_time==false || empty($real_time) ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;



	 	if( isset($_REQUEST['real_time_item_url']) && !empty($_REQUEST['real_time_item_url']) && strlen($_REQUEST['real_time_item_url'])<=255 )
	 		$real_time_item_url = trim($_REQUEST['real_time_item_url']);

	 	if( isset($_REQUEST['real_time_item_source']) && !empty($_REQUEST['real_time_item_source']) && strlen($_REQUEST['real_time_item_source'])<=255 )
	 		$real_time_item_source = trim($_REQUEST['real_time_item_source']);

	 	if( isset($_REQUEST['real_time_item_date_event']) && !empty($_REQUEST['real_time_item_date_event']) && strlen($_REQUEST['real_time_item_date_event'])==10 )
	 		$real_time_item_date_event = trim($_REQUEST['real_time_item_date_event']);

	 	if( isset($_REQUEST['real_time_item_time_event']) && !empty($_REQUEST['real_time_item_time_event']) && strlen($_REQUEST['real_time_item_time_event'])==5 )
	 		$real_time_item_time_event = trim($_REQUEST['real_time_item_time_event']).':00';

	 	if( isset($_REQUEST['real_time_item_content']) && !empty($_REQUEST['real_time_item_content']) ){
			$real_time_item_content =  $_REQUEST['real_time_item_content'];
	 	}


		$real_time_item_order                   = (int)$modeloRealTimeItems->count_items($idrt);
		$real_time_item_order                   = $real_time_item_order+1;
		$datos_add                              = [];
		$datos_add['idrt']                      = $real_time['idrt'];
		$datos_add['id_author']                 = $id_author;
		$datos_add['real_time_item_title']      = $real_time_item_title;
		$datos_add['real_time_item_content']    = $real_time_item_content;
		$datos_add['real_time_item_url']        = $real_time_item_url;
		$datos_add['real_time_item_source']     = $real_time_item_source;
		$datos_add['real_time_item_order']      = $real_time_item_order;
		$datos_add['real_time_item_date_event'] = $real_time_item_date_event;
		$datos_add['real_time_item_time_event'] = $real_time_item_time_event;
		$datos_add['real_time_item_date']       = current_time('Y-m-d H:i:s', 1);
		
		$last_id                                = $modeloRealTimeItems->add($datos_add);
		$return_data                            = [];
		if( !empty($last_id) && is_numeric($last_id) ){
			$datos_item = $modeloRealTimeItems->get($last_id);
			if( !empty($datos_item) ){
				$content = stripslashes_deep($datos_item['real_time_item_content']);
				$content = apply_filters('the_content', $content);
				
				
				$return_data = [
					'id'      => abs($datos_item['idrti']),
					'title'   => stripslashes_deep($datos_item['real_time_item_title']),
					'content' => $content,
					'url'     => (string)$datos_item['real_time_item_url'],
					'source'  => (string)stripslashes_deep($datos_item['real_time_item_source']),
					'date'    => (string)$datos_item['real_time_item_date_event_f'],
					'hour'    => (string)$datos_item['real_time_item_time_event_f'],
				];
			}

		}

		
		$json["status"]      = 'ok';
		$json["msg"]         = 'Registro ingresado';
		$json["return_data"] = $return_data;
		// $json["redirect"] = admin_url().'admin.php?page=rtb_real_time_content&real_time='.$real_time['idrt'];
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_item_delete') ){
	function ajax_real_time_item_delete(){
		global $wpdb;
		$json                = array();
		$data                = array();
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();
		if(!current_user_can('edit_pages')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_REQUEST['real_time_item']) or !is_numeric($_REQUEST['real_time_item']) or abs($_REQUEST['real_time_item'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Item no válido.';
	        wp_send_json($json);
	 	endif;

		$idrti          = abs($_REQUEST['real_time_item']);
		$real_time_item = $modeloRealTimeItems->get( $idrti );

	 	if( $real_time_item==false || empty($real_time_item) ):
	 		$json["status"]='error';
	    	$json["msg"]='Item no válido.';
	        wp_send_json($json);
	 	endif;


		// ELIMINAMOS
		$modeloRealTimeItems->delete($real_time_item['idrti']);

		
		$json["status"] ='ok';
		$json["msg"]    ='Registro eliminado';
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_item_order') ){
	function ajax_real_time_item_order(){
		global $wpdb;
		$json                = array();
		$data                = array();
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();
		if(!current_user_can('edit_pages')):
			$json["status"] ='error';
			$json["msg"]    ='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_REQUEST['real_time']) or !is_numeric($_REQUEST['real_time']) or abs($_REQUEST['real_time'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;


	 	if(!isset($_REQUEST['real_time_order']) or !is_array($_REQUEST['real_time_order']) or count($_REQUEST['real_time_order'])<=0 ):
			$json["status"] ='error';
			$json["msg"]    ='No hay items para ordenar.';
	        wp_send_json($json);
	 	endif;

		$idrt                  = abs($_REQUEST['real_time']);
		$real_time_order_array = $_REQUEST['real_time_order'];
		$real_time             = $modeloRealTime->get( $idrt );

	 	if( $real_time==false || empty($real_time) ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;
		
		// ORDER
		$real_time_item_order = 1;
		foreach ($real_time_order_array as $key => $value){
			if( is_numeric($value) && abs($value)>0 ):

				// ACTUALIZAMOS ORDER
				$datos_update                         = [];
				$datos_update['real_time_item_order'] = $real_time_item_order;
				$modeloRealTimeItems->update( $datos_update, $value );

				// AUMENTAMOS
				$real_time_item_order++;

			endif;
		}

		
		$json["status"] ='ok';
		$json["msg"]    ='Orden actualizado';
		wp_send_json($json);
	}
}