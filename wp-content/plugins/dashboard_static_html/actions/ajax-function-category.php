<?php 
//solamente usuarios logeados
add_action('wp_ajax_dashboard_static_filter_category', 'ajax_dashboard_static_filter_category');

if( !function_exists('ajax_dashboard_static_filter_category') ){
	function ajax_dashboard_static_filter_category(){
		global $wpdb;

		$json             = array();
		$taxonomy_default = 'category';
		if(!current_user_can('create_users')):
	 		$json["status"]='error';
	    	$json["msg"]='You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// ASIGNAMOS TAXONOMIA ESPECIAL EN CASO DE ESTAR PRESENTE
	 	if(isset($_POST['taxonomy']) && !empty($_POST['taxonomy']) && strlen($_POST['taxonomy'])<=32 ):
			$taxonomy_default = $_POST['taxonomy'];
	 	endif;

	 	// VALIDAMOS PARAMETRO DE BUSQUEDA
	 	if(!isset($_POST['search']) or empty($_POST['search']) or strlen($_POST['search'])>150 ):
			$json["status"] = 'ok';
			$json["msg"]    = '';
			$json["return"] = [];
	        wp_send_json($json);
	 	endif;


	 	// OBTENEMOS LAS CATEGORIAS URL/PORTADAS
		$categories_tmp = get_categories(array(
			'number'     => 10,
			'name__like' => $_POST['search'],
			'taxonomy'   => $taxonomy_default,
			'hide_empty' => 0
		));


		$categories = array();
		if(is_array($categories_tmp) && count($categories_tmp)>0 ){
			foreach ($categories_tmp as $key => $value) {
				$categories[]=array(
					'id'   => $value->term_id,
					'name' => $value->name,
				);
			}
		}

		$json["status"] = 'ok';
		$json["msg"]    = '';
		$json["return"] = $categories;
		wp_send_json($json);
	}
}

