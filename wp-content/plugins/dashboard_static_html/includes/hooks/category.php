<?php
// HOOK PARA GUARDAR DATOS ADICIONALES DEL FORMULARIO DE PORTADAS ADICIONALES
// add_action(	'create_dps_additional_covers', 'dashboard_static_html_save_extra_data_additional_cover', 10, 2 );
// add_action(	'edited_dps_additional_covers', 'dashboard_static_html_save_extra_data_additional_cover', 10, 2 );

// SE EJECUTA CADA VEZ QUE SE GUARDA UNA PORTADA ADICIONAL
if(!function_exists('dashboard_static_html_save_extra_data_additional_cover')){
	function dashboard_static_html_save_extra_data_additional_cover( $term_id, $tt_id ) {

		// ELIMINAMOS LOS TERM META
		delete_term_meta($term_id, "_dps_front_type_relation" );
		delete_term_meta($term_id, "_dps_front_param_query" );
		

		// SI NO ES UNA RELACION VALIDA, RETORNAMOS
		if( !isset($_REQUEST['_dps_front_type_relation']) || !in_array($_REQUEST['_dps_front_type_relation'],['query']) )
			return false;

		// ASIGNAMOS
		$_dps_front_type_relation = strtolower($_REQUEST['_dps_front_type_relation']);
		$extra_query              = false;
		update_term_meta($term_id, "_dps_front_type_relation", $_dps_front_type_relation );

		// SI SE GUARDA UNA QUERY EXTRA PARA LA PAGINA
		if($_dps_front_type_relation=='query'){
			if( isset($_REQUEST['_dps_front_param_query']) && is_array($_REQUEST['_dps_front_param_query']) ){

				$extra_query            = [];
				$_dps_front_param_query = (array)$_REQUEST['_dps_front_param_query'];

				if(isset($_dps_front_param_query['taxonomies']) && is_array($_dps_front_param_query['taxonomies']) && count($_dps_front_param_query['taxonomies'])>0 )
					$extra_query['taxonomies'] = (array)$_dps_front_param_query['taxonomies'];

				if(isset($_dps_front_param_query['post_type']) && !empty($_dps_front_param_query['post_type']) && is_string($_dps_front_param_query['post_type']) )
					$extra_query['post_type'] = (string)$_dps_front_param_query['post_type'];

			}
		}

		// GUARDAMOS LA QUERY EXTRA
		if(is_array($extra_query) && count($extra_query)>0 )
			update_term_meta($term_id, "_dps_front_param_query", $extra_query );
		
	}
}

