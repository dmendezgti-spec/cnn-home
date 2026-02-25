<?php 
//solamente usuarios logeados
add_action('wp_ajax_dashboard_static_selected_categories', 'ajax_dashboard_static_selected_categories');
add_action('wp_ajax_dashboard_static_selected_categories_html', 'ajax_dashboard_static_selected_categories_html');
add_action('wp_ajax_dashboard_static_create_setting', 'ajax_dashboard_static_create_setting');
add_action('wp_ajax_dashboard_static_create_setting_import', 'ajax_dashboard_static_create_setting_import');

if( !function_exists('ajax_dashboard_static_selected_categories') ){
	function ajax_dashboard_static_selected_categories(){
		global $wpdb, $_dps_category;
		$json                              = array();
		$data                              = array();
		$dashboard_static_html_default_cat = '';
		if(!current_user_can('create_users')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_POST['dashboard_static_html_categories_url']) or !is_array($_POST['dashboard_static_html_categories_url']) or count($_POST['dashboard_static_html_categories_url'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Wrong categories.';
	        wp_send_json($json);
	 	endif;

	 	// CATEGORIA POR DEFECTO
	 	if(isset($_POST['dashboard_static_html_default_cat']) && !empty($_POST['dashboard_static_html_default_cat']) ):
	 		$dashboard_static_html_default_cat = trim($_POST['dashboard_static_html_default_cat']);
	 	endif;

	 	$categories_tmp = (array)$_POST['dashboard_static_html_categories_url'];
		$categories 	= array();
		foreach ($categories_tmp as $key => $value) {
			if( is_numeric($value) && absint($value)>0 ):
				$category = get_term( absint($value), $_dps_category );
				if( $category!=null ):
					$categories[]=array(
						'term_id' 	=> $category->term_id,
						'name' 		=> $category->name,
					);
				endif;
			endif;
		}
		if(count($categories)<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Select a category.';
	        wp_send_json($json);
	 	endif;
		update_option('dashboard_static_html_categories_url', serialize($categories));
		update_option('dashboard_static_html_default_cat', $dashboard_static_html_default_cat);
		$json["status"]='ok';
		$json["msg"]='Categories updated';
		wp_send_json($json);
	}
}

if( !function_exists('ajax_dashboard_static_selected_categories_html') ){
	function ajax_dashboard_static_selected_categories_html(){
		global $wpdb, $_dps_category;

		$json = array();
		$data = array();
		if(!current_user_can('create_users')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// VALIDAMOS
	 	if(!isset($_POST['dashboard_static_html_categories_category']) or !is_array($_POST['dashboard_static_html_categories_category']) or count($_POST['dashboard_static_html_categories_category'])<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Wrong categories.';
	        wp_send_json($json);
	 	endif;

	 	$categories_tmp = (array)$_POST['dashboard_static_html_categories_category'];
		$categories 	= array();
		foreach ($categories_tmp as $key => $value) {
			if( is_numeric($value) && absint($value)>0 ):
				$category = get_term( absint($value), $_dps_category );
				if( $category!=null ):
					$categories[]=array(
						'term_id' 	=> $category->term_id,
						'name' 		=> $category->name,
					);
				endif;
			endif;
		}
		if(count($categories)<=0 ):
	 		$json["status"]='error';
	    	$json["msg"]='Select a category.';
	        wp_send_json($json);
	 	endif;
		update_option('dashboard_static_html_categories_category', serialize($categories));
		$json["status"] ='ok';
		$json["msg"]    ='Categorías para portada actualizadas.';
		wp_send_json($json);
	}
}

if( !function_exists('ajax_dashboard_static_create_setting') ){
	function ajax_dashboard_static_create_setting(){
		global $wpdb;
		$json 	=array();
		$data 	=array();
		if(!current_user_can('create_users')):
			$json["status"] ='error';
			$json["msg"]    ='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	$dashboard_static_html_basepath_save = get_option( 'dashboard_static_html_basepath_save', '' );
	 	if( empty($dashboard_static_html_basepath_save) ):
			$json["status"] ='error';
			$json["msg"]    ='No tienes definida la ruta de los archivos estáticos.';
	        wp_send_json($json);
	 	endif;

	 	if(!isset($_POST['settings']) or !is_array($_POST['settings']) or count($_POST['settings'])<=0 ):
			$json["status"] ='error';
			$json["msg"]    ='Debe ingresar al menos una opción para el menú.';
	        wp_send_json($json);
	 	endif;

		$setting_array = $_POST['settings'];
		$settings_var  = [];
		$settings_if   = '';

		if( isset($_POST['settings_if']) && !empty($_POST['settings_if']) && is_string($_POST['settings_if']) )
			$settings_if = (string)$_POST['settings_if'];
		
		// SETTING
		foreach ($setting_array as $key => $value_setting){
			if( isset($value_setting['name']) && !empty($value_setting['name']) && isset($value_setting['value']) ):

				$name  = sanitize_title(trim($value_setting['name']), '', 'save');
				$value = $value_setting['value'];

				$settings_var[] = array(
					'name'  => $name,
					'value' => $value,
				);

			endif;
		}

		//CREA HTML
		$conten_setting = dashboard_static_html_set_extra_data_ssi($settings_var);
		$conten_setting .= stripslashes($settings_if);

		// GUARDAMOS SETTING
		update_option('dashboard_static_setting', serialize($settings_var));
		update_option('dashboard_static_setting_if', $settings_if);
		
		if( !is_dir($dashboard_static_html_basepath_save) )
			wp_mkdir_p($dashboard_static_html_basepath_save);

		@file_put_contents($dashboard_static_html_basepath_save.'/settings.html', $conten_setting);
		$json["status"] ='ok';
		$json["msg"]    ='Setting actualizado';
		wp_send_json($json);
	}
}

if( !function_exists('ajax_dashboard_static_create_setting_import') ){
	function ajax_dashboard_static_create_setting_import(){
		global $wpdb;
		$json 	=array();
		$data 	=array();
		if(!current_user_can('create_users')):
			$json["status"] ='error';
			$json["msg"]    ='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// validate
		if( empty($_FILES['dsh_file_setting_ssi']) ) {
			
			$json["status"] ='error';
			$json["msg"]    ='No file selected';
			wp_send_json($json);
		}
		
		
		// vars
		$file = $_FILES['dsh_file_setting_ssi'];
		// validate error
		if( $file['error'] ) {
			
			$json["status"] ='error';
			$json["msg"]    ='Error uploading file. Please try again';
			wp_send_json($json);
		
		}
		
		
		// validate type
		if( pathinfo($file['name'], PATHINFO_EXTENSION) !== 'json' ) {
		
			$json["status"] ='error';
			$json["msg"]    ='Incorrect file type';
			wp_send_json($json);
		}
		
		
		// read file
		$json = file_get_contents( $file['tmp_name'] );
		
		
		// decode json
		$json = json_decode($json, true);
		
		
		// validate json
    	if( empty($json) || !isset($json['vars']) ) {
	    	$json["status"] ='error';
			$json["msg"]    ='Import file empty';
			wp_send_json($json);
    	}
    	

    	if( count($json['vars'])>0 || !empty($json['custom_ssi']) ){
			$_POST['settings']    = $json['vars'];
			$_POST['settings_if'] = $json['custom_ssi'];
    		ajax_dashboard_static_create_setting();
    	}
    	else{
    		$json["status"] ='error';
			$json["msg"]    ='No se importarón datos';
			wp_send_json($json);
    	}
	}
}