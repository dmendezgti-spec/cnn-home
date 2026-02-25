<?php 
//solamente usuarios logeados
add_action('wp_ajax_real_time_save', 'ajax_real_time_save');
add_action('wp_ajax_real_time_get', 'ajax_real_time_get');
add_action('wp_ajax_real_time_update', 'ajax_real_time_update');
add_action('wp_ajax_real_time_delete', 'ajax_real_time_delete');


if( !function_exists('ajax_real_time_save') ){
	function ajax_real_time_save(){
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
	 	if(!isset($_REQUEST['real_time_title']) or empty($_REQUEST['real_time_title']) or strlen($_REQUEST['real_time_title'])>255 ):
	 		$json["status"]='error';
	    	$json["msg"]='Título no válido.';
	        wp_send_json($json);
	 	endif;

		$id_author        = get_current_user_id();
		$real_time_title  = trim($_REQUEST['real_time_title']);
		$real_time_key    = md5('key_'.microtime(true).rand(1,9999999));
		$real_time_status = 0;
		$real_time_date   = current_time('Y-m-d H:i:s', 1);
		$real_time_update = current_time('Y-m-d H:i:s', 1);


	 	if( isset($_REQUEST['real_time_status']) && (int)$_REQUEST['real_time_status']==1 )
	 		$real_time_status = 1;

	 	// GUARDAMOS
		$datos_add                     = [];
		$datos_add['id_author']        = $id_author;
		$datos_add['real_time_title']  = $real_time_title;
		$datos_add['real_time_key']    = $real_time_key;
		$datos_add['real_time_status'] = $real_time_status;
		$datos_add['real_time_date']   = $real_time_date;
		$datos_add['real_time_update'] = $real_time_update;
		
		$last_insert = $modeloRealTime->add($datos_add);

		
		$json["status"]   ='ok';
		$json["msg"]      ='Registro ingresado';
		// $json["redirect"] = admin_url().'admin.php?page=rtb_real_time_content&real_time='.(int)$last_insert;
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_update') ){
	function ajax_real_time_update(){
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
	 	if(!isset($_REQUEST['real_time_title']) or empty($_REQUEST['real_time_title']) or strlen($_REQUEST['real_time_title'])>255 ):
	 		$json["status"]='error';
	    	$json["msg"]='Título no válido.';
	        wp_send_json($json);
	 	endif;


		$idrt             = abs($_REQUEST['real_time']);
		$real_time_title  = trim($_REQUEST['real_time_title']);
		$real_time_status = 0;
		$real_time_update = current_time('Y-m-d H:i:s', 1);
		$real_time        = $modeloRealTime->get( $idrt );

	 	if( $real_time==false || empty($real_time) ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;


		if( isset($_REQUEST['real_time_status']) && (int)$_REQUEST['real_time_status']==1 )
	 		$real_time_status = 1;

	 	// GUARDAMOS
		$datos_update                     = [];
		$datos_update['real_time_title']  = $real_time_title;
		$datos_update['real_time_status'] = $real_time_status;
		$datos_update['real_time_update'] = $real_time_update;
		
		$modeloRealTime->update($datos_update, $real_time['idrt']);

		
		$json["status"] ='ok';
		$json["msg"]    ='Registro actualizado';
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_get') ){
	function ajax_real_time_get(){
		global $wpdb;
		$json                = array();
		$data                = array();
		$htmlFormRealTime    = new htmlFormRealTime();
		$modeloRealTime      = new modeloRealTime();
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

	 	// ASIGNAMOS
		$idrt      = abs($_REQUEST['real_time']);
		$real_time = $modeloRealTime->get( $idrt );

	 	if( $real_time==false || empty($real_time) ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;

		
	 	// DATOS DE RETORNO
		$datos_return           = [];
		$datos_return['id']     = abs($real_time['idrt']);
		$datos_return['title']  = $real_time['real_time_title'];
		$datos_return['status'] = (int)$real_time['real_time_status'];
		
		// JSON
		$json["status"]    = 'ok';
		$json["msg"]       = 'Registro actualizado';
		$json["real_time"] = $datos_return;
		wp_send_json($json);
	}
}


if( !function_exists('ajax_real_time_delete') ){
	function ajax_real_time_delete(){
		global $wpdb, $_folder_real_time;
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
	 	if(!isset($_REQUEST['real_time']) or !is_numeric($_REQUEST['real_time']) or abs($_REQUEST['real_time'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;

		$idrt      = abs($_REQUEST['real_time']);
		$real_time = $modeloRealTime->get( $idrt );
	 	if( $real_time==false || empty($real_time) ):
	 		$json["status"]='error';
	    	$json["msg"]='Real time no válido.';
	        wp_send_json($json);
	 	endif;


		// ELIMINAMOS
		$modeloRealTime->delete($real_time['idrt']);
		// ELIMINAMOS LOS ITEMS
		$modeloRealTimeItems->delete_items($real_time['idrt']);

		// ELIMINAMOS EL JSON
	 	$file_json = $_folder_real_time.'/'.$real_time['real_time_key'].'.json';
	 	if(file_exists($file_json) && is_file($file_json))
	 		@unlink($file_json);
		
		$json["status"] ='ok';
		$json["msg"]    ='Registro ingresado';
		wp_send_json($json);
	}
}

