<?php 
/**
 * Filtros para los campos acf
 */
class acfHookFilters
{
	public function relationship_query( $args, $field, $post_id ) {
		
		$args['orderby']     = 'date';
		$args['order']       = 'DESC';
		$args['post_status'] = 'publish';
	  	return $args;
	    
	}

	public function post_object_query( $args, $field, $post_id ) {
		
		$args['orderby']     = 'date';
		$args['order']       = 'DESC';
		$args['post_status'] = 'publish';
	  	return $args;
	    
	}

	public function taxonomy_filter_query( $args, $field, $post_id ){

        //SI EL CAMPO DE TAXONOMIA ES EL QUE SE USARA PARA ORDENAR LOS PROGRAMAS
        if(is_array($field) && $field['name']==='_programs_portada_config__program'){
            
			$args['parent']     = 2;//id del programa
			$args['meta_query'] = [
				[
					'key'     => '_programas_es_programa',
					'compare' => '=',
					'value'   => 1
				]
			];
        }

        return $args;
    }
}