<?php 

/**
* Recorre los archivos de una carpeta e incluye los archivos .php
* @param {string} $folder Ruta de la carpeta a recorrer
* @return {void}
*/
if( !function_exists('dpsDshIncludesFile') ){
    function dpsDshIncludesFile($folder){
        foreach (glob("{$folder}/*.php") as $filename)
        {
            include_once $filename;
        }
    }
}


if( !function_exists('dpsDsh_getPostTypes') ){
	function dpsDsh_getPostTypes(){

		global $_post_types_enable; //VARIABLE ASIGNADA EN EL ARCHIVO PRINCIPAL DEL PLUGIN

		$dashboard_static_html_post_types = get_option( 'dashboard_static_html_post_types', '' );
		if(empty($dashboard_static_html_post_types))
			$dashboard_static_html_post_types = $_post_types_enable;

		return $dashboard_static_html_post_types;
	}
}



if( !function_exists('dpsDsh_getExtraParamsPortada') ){
	function dpsDsh_getExtraParamsPortada($term=false){
		if( empty($term) || !is_numeric($term) || absint($term)<=0 ) 
			return false;

		$_dps_front_type_relation = get_term_meta($term,'_dps_front_type_relation', true);
		$_dps_front_param_query   = get_term_meta($term,'_dps_front_param_query', true);

		if($_dps_front_type_relation==='query'){
			$arg_query = [];
			if( isset($_dps_front_param_query['cat']) )
				$arg_query['cat'] = absint($_dps_front_param_query['cat']);

			if( isset($_dps_front_param_query['post_type']) )
				$arg_query['post_type'] = (string)$_dps_front_param_query['post_type'];

			return [
				'relation' => $_dps_front_type_relation,
				'query'    => $arg_query
			];
		}

		return false;

	}
}


if( !function_exists('dpsDsh_getExtraParamsPortadaQuery') ){
	function dpsDsh_getExtraParamsPortadaQuery($term=false){

		if( empty($term) || !is_numeric($term) || absint($term)<=0 ) 
			return false;

		$result = dpsDsh_getExtraParamsPortada( $term );
		if(!empty($result) && is_array($result) && isset($result['relation']) && $result['relation']==='query'){
			return $result['query'];
		}
		return false;

	}
}


if( !function_exists('dpsDsh_getFrontUrl') ){
	function dpsDsh_getFrontUrl(){

		$site_url = get_option('dashboard_static_html_url_front', '');
		if( empty($site_url) )
        	$site_url = site_url();

        return $site_url;
	}
}

if( !function_exists('dpsDsh_getImageUrl') ){
	function dpsDsh_getImageUrl(){

		$image_url = get_option('dashboard_static_html_url_image', '');
		if( empty($image_url) )
        	$image_url = dpsDsh_getFrontUrl();

        return $image_url;
	}
}

if( !function_exists('dpsDsh_getSearchUrl') ){
	function dpsDsh_getSearchUrl(){

		$search_url = get_option('dashboard_static_html_url_search', '');
		if( empty($search_url) )
        	$search_url = dpsDsh_getFrontUrl();

        return $search_url;
	}
}


if( !function_exists('dpsDsh_getDefaultCategoryPortada') ){
	function dpsDsh_getDefaultCategoryPortada(){

		// OBTIENE PORTADA/URL POR DEFECTO
		$value = get_option('dashboard_static_html_default_cat', false);
		if(!empty($value))
			$value = get_term( absint($value), 'dps-category' );

		
		
		// EN CASO DE ESTAR VACIO
		if( empty($value) ){
			$value = (object)[
                'name' => '',
                'slug' => '',
            ];
		}

        return $value;
	}
}

if( !function_exists('dpsDsh_getFeaturedImagePost') ){
	function dpsDsh_getFeaturedImagePost($post_id=0, $image_size='thumbnail', $site_url='', $image_url=''){

        // $thumbID     = get_post_thumbnail_id( $post_id );
        // $imagen_post = wp_get_attachment_image_src( $thumbID, $image_size ); //Sustituir por thumbnail, medium, large o full
        $imagen_post = get_the_post_thumbnail_url($post_id, $image_size);
        if( empty($imagen_post) )
            $imagen_post = get_the_post_thumbnail_url( $post_id, 'thumbnail' ); //Sustituir por thumbnail, medium, large o full
        

        if( $imagen_post!=false ){
            // FUNCION EN EL PLUGIN DPS DASHBOARD STATIC
            // RETORNA LA IMAGEN SIN LA URL, SOLO EL PATH
            $imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post, $site_url, $image_url);
        }
        else{
            $imagen_post = '';
        }

        return $imagen_post;
    }
}


if( !function_exists('dpsDsh_getImagePostByIdImage') ){
	function dpsDsh_getImagePostByIdImage($thumbID=0, $image_size='thumbnail', $site_url='', $image_url=''){

        $imagen_post = wp_get_attachment_image_src( $thumbID, $image_size ); //Sustituir por thumbnail, medium, large o full
        if( empty($imagen_post) )
        	$imagen_post = wp_get_attachment_image_src( $thumbID, 'thumbnail' ); //Sustituir por thumbnail, medium, large o full
        

        if( $imagen_post!=false ){
        	$imagen_post = $imagen_post[0];
            // FUNCION EN EL PLUGIN DPS DASHBOARD STATIC
            // RETORNA LA IMAGEN SIN LA URL, SOLO EL PATH
            $imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post, $site_url, $image_url);
        }
        else{
            $imagen_post = '';
        }

        return $imagen_post;
    }
}



if( !function_exists('dpsDsh_getPlaceholderImage') ){
	function dpsDsh_getPlaceholderImage(){
        return '/_templates/globals/img/placeholder.png';
        
    }
}

