<?php 
//solamente usuarios logeados
add_action('wp_ajax_dashboard_static_html_get_category_site', 'ajax_dashboard_static_html_get_category_site');


if( !function_exists('ajax_dashboard_static_html_get_category_site') ){
	function ajax_dashboard_static_html_get_category_site(){
		global $wpdb;
		$json                    = array();
		$is_multisite            = is_multisite();
		$_dsh_blog_clone_post_to = '';
		$blog_id                 = 0;
		$categorias              = [];
		$categorias_url          = [];
		$users                   = [];
		if(!current_user_can('publish_posts')):
			$json["status"] = 'error';
			$json["msg"]    = 'You are not allowed this option.';
	        wp_send_json($json);
	 	endif;

	 	// SITIO AL CUAL SE CLONARA
	 	if(isset($_REQUEST['_dsh_blog_clone_post_to']) && is_numeric($_REQUEST['_dsh_blog_clone_post_to']) && abs($_REQUEST['_dsh_blog_clone_post_to'])>0 )
	 		$_dsh_blog_clone_post_to = trim($_REQUEST['_dsh_blog_clone_post_to']);
	 	

	 	// SI ES MULTISITIO
	 	if($is_multisite){
	 		$blog_id = get_current_blog_id();

	 		// CAMBIAMOS EL BLOG SI EXISTE
	 		if(!empty($_dsh_blog_clone_post_to))
	 			switch_to_blog($_dsh_blog_clone_post_to);
	 	}


	 	// ASIGNAMOS
		$dashboard_static_html_categories_url = get_option( 'dashboard_static_html_categories_url', '' );
		$dashboard_static_html_categories     = get_categories(['hide_empty'=>false]);
		// $all_post_type                        = get_post_types([], 'objects');
		if($is_multisite && !empty($_dsh_blog_clone_post_to))
			$users_tmp = get_users( ['blog_id' => $_dsh_blog_clone_post_to] );
		else
			$users_tmp = get_users();


		// CATEGORIA URL
	 	if(!empty($dashboard_static_html_categories_url) ):
	 		$dashboard_static_html_categories_url = unserialize($dashboard_static_html_categories_url);
    		foreach ($dashboard_static_html_categories_url as $key => $value) {
    			$categorias_url[] = [
					'id'   => abs($value["term_id"]),
					'name' => $value["name"],
    			];
    		} 
    	endif;


    	// CATEGORIA
	 	if(!empty($dashboard_static_html_categories) && count($dashboard_static_html_categories)>0 ):
    		foreach ($dashboard_static_html_categories as $key => $value) {
    			$children = [];
    			if($value->parent==0){
					$children_tmp = get_categories(['hide_empty'=>false, 'child_of'=>abs($value->term_id)]);
					if(!empty($children_tmp) && count($children_tmp)>0){
						foreach ($children_tmp as $key_child => $value_child) {
							$children[] = [
								'id'   => abs($value_child->term_id),
								'name' => $value_child->name,
			    			];
						}
					}
					$categorias[] = [
						'id'       => abs($value->term_id),
						'name'     => $value->name,
						'children' => $children,
	    			];
    			}
    		} 
    	endif;


    	// USERS
	 	if(!empty($users_tmp) && count($users_tmp)>0 ):
    		foreach ($users_tmp as $key => $value) {
    			$users[] = [
					'id'   => abs($value->ID),
					'name' => ($value->first_name)? $value->first_name ." ". $value->last_name : '' . $value->user_login,
    			];
    		} 
    	endif;


    	// SI ES MULTISITIO
    	if($is_multisite){
	 		// RESETEAMOS BLOG
	 		if(!empty($_dsh_blog_clone_post_to))
	 			restore_current_blog();
	 	}
	 	
		$json["status"]         = 'ok';
		$json["msg"]            = '';
		$json["categorias"]     = $categorias;
		$json["categorias_url"] = $categorias_url;
		$json["users"]          = $users;
		wp_send_json($json);
	}
}

