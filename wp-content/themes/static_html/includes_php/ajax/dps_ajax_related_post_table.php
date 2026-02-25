<?php 
add_action('wp_ajax_dps_related_post_table_list', 'ajax_dps_related_post_table_list');

if( !function_exists('ajax_dps_related_post_table_list') ){
	function ajax_dps_related_post_table_list(){
		global $wpdb;
		$json        = array();
		$post_return = [];
		$page        = 1;
		$search      = '';
		if( isset($_REQUEST['search']) && !empty($_REQUEST['search']) && strlen($_REQUEST['search'])<=255 ){
			$search = trim($_REQUEST['search']);
		}

		$args                = [];
		$args['s']           = $search;
		$args['post_type']   = 'post';
		$args['post_status'] = 'publish';
		$query               = new WP_Query( $args );
		if( $query!=false && isset($query->posts)){
			foreach ($query->posts as $post) {
				$thumb         = get_the_post_thumbnail($post->ID, 'thumbnail');
				$post_return[] = [
					'id'    => $post->ID,
					'title' => get_the_title($post),
					'thumb' => $thumb,
					'date'  => $post->post_date
			    ];
			}
		}

		$json           = [];
		$json["status"] = 'ok';
		$json["msg"]    = '';
		$json["posts"]  = $post_return;
		wp_send_json($json);
	}
}
