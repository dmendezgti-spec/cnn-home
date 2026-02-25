<?php 

/**
* 
*/
class newsLoadMore
{
	function __construct()
	{
	}

	public function getBlogIdBySite($site=null){
        switch ($site) {
            case 'chvn':
                return 1;
                break;
            default:
                return null;
                break;
        }
    }

	public function news(){
		global $conexionDB, $modelOptions, $modelTerms, $modelPosts, $modelUsers;

		if( !isset($_REQUEST['site']) || empty($_REQUEST['site']) ){
            $data_return           = [];
            $data_return['status'] = 'error';
            $data_return['msg']    = 'No tienes permitida esta opción.';
			echo json_encode($data_return);
			die;
		}

		$blog_id   = $this->getBlogIdBySite( strtolower($_REQUEST['site']) );
		if( $blog_id==null ){
			$data_return           = [];
            $data_return['status'] = 'error';
            $data_return['msg']    = 'No tienes permitida esta opción.';
			echo json_encode($data_return);
			die;
		}

		// ASIGNAMOS
	    $prefix          = 'wp_'; //PREFIJO DEL SITIO OTROS SITIOS "wp_1_"
	    $path_image_site = ''; // PARA SITIOS DISTINTO DEL BASE "sites/2/"
	    if($blog_id!=1){
	    	$prefix          = 'wp_'.$blog_id.'_'; //PREFIJO DEL SITIO OTROS SITIOS "wp_1_"
	    	$path_image_site = 'sites/'.$blog_id.'/'; // PARA SITIOS DISTINTO DEL BASE "sites/2/"
	    }
		
		$site_url                 = $modelOptions->getValue('dashboard_static_html_url_front', '');
		$search_url               = $modelOptions->getValue('dashboard_static_html_url_search', '');
		$image_url                = $modelOptions->getValue('dashboard_static_html_url_image', '');
		

	    if( empty($site_url) )
	        exit('El sitio no esta configurado aún.');
	    if( empty($image_url) )
	        $image_url  = $site_url;
	    if( empty($search_url) )
	        $search_url = $site_url;

		$limit                      = 4;

	    if (stripos($_SERVER['HTTP_USER_AGENT'],"iPhone")  !== false 
	            or stripos($_SERVER['HTTP_USER_AGENT'],"iPad") !== false 
	                or stripos($_SERVER['HTTP_USER_AGENT'],"iPod") !== false 
	                    or stripos($_SERVER['HTTP_USER_AGENT'],"Android")  !== false ) {
	        
			$limit = 4;
	    }

		$json                       = array();

		$paged                      = 1;
		$start                      = 0;
		$post_type                  = 'post';
		$tag                        = null;
		$taxonomy                   = null;
		$taxonomy_type              = null;
		$autor                      = null;
		$search                     = null;
		$post_not_id                = null;
		$program                    = null;

	    // RECUPERAMOS DE LA URL
	    if( isset($_REQUEST['type']) and !empty($_REQUEST['type']) )
	        $post_type = addslashes(strtolower($_REQUEST['type']));
	    if( isset($_REQUEST['taxonomy']) and !empty($_REQUEST['taxonomy']) && strlen($_REQUEST['taxonomy'])<=150 )
	        $taxonomy = (string)addslashes($_REQUEST['taxonomy']);
		if( isset($_REQUEST['taxonomy_type']) and !empty($_REQUEST['taxonomy_type']) && strlen($_REQUEST['taxonomy_type'])<=150 )
	        $taxonomy_type = (string)addslashes($_REQUEST['taxonomy_type']);
	    if( isset($_REQUEST['page']) and is_numeric($_REQUEST['page']) and (int)$_REQUEST['page']>0 )
	        $paged = (int)$_REQUEST['page'];
	    if( isset($_REQUEST['post_not_id']) and is_array($_REQUEST['post_not_id']) and count($_REQUEST['post_not_id'])>0 )
	        $post_not_id = array_unique($_REQUEST['post_not_id']);
		if( isset($_REQUEST['post_format']) and !empty($_REQUEST['post_format']) && strlen($_REQUEST['post_format'])<=150 )
	        $post_format = (string)addslashes($_REQUEST['post_format']);

		if( isset($_REQUEST['search']) and !empty($_REQUEST['search']) && strlen($_REQUEST['search'])<=255 ){
			$search = addslashes(stripslashes($_REQUEST['search']));//stripslashes para prevenir que ya vengan agregados
		}



	    // ASIGNAMOS
    	$start      = ($paged-1)*$limit;
	    $args_query = [];

	    //**************************************
	    if($post_not_id!=null)
	    	$args_query['post_not_id'] = $post_not_id;
	    //**************************************

	    //**************************************
	    // CATEGORIA
	    if($taxonomy!=null){

	        // SEGUN EL POST TYPE
	        switch ($post_type) {
	            // case 'programas':
	            //     $name_category = $modelTerms->get(null, (string)$category, 'programas_categories' );
	            //     break;
	            default:
	                # code...
	                $name_taxonomy = $modelTerms->get(null, (string)$taxonomy,$taxonomy_type);
	                break;
	        }


	        if( !empty($name_taxonomy) ){
	            $args_query['category_name'] = array( abs($name_taxonomy['term_id']) );
	        }
	    }
	    //**************************************

		if($post_format=="gallery"){

			$post_format_term = $modelTerms->get(null,"post-format-gallery","post_format");

			if( !empty($post_format_term) ){
	            $args_query['format_id'] = abs($post_format_term['term_id']);
	        }

		}

		if($search){
			$args_query['s'] = $search;
		}


	    //**************************************
	    // BUSCAMOS LOS POST
    	$posts_result = $modelPosts->all( $start, $limit, $post_type, $args_query );
    	$posts_found  = $modelPosts->found();
    	//**************************************


    	//**************************************
    	// ASIGNAMOS POST
	    $datos_post   = array();
	    $t_found_post = 0;
	    $t_pages      = 1;
	    if($posts_result!==false && is_array($posts_result) ){

	        $t_found_post = $posts_found;
	        $t_pages      = ceil($t_found_post/$limit);

	        foreach ($posts_result as $key => $post) {
				$datos_post[$key]        = rtb_search_return_array_data_post($post, 'thumbnail', $site_url, $image_url,$search_url);
	        }
	    }
	    //**************************************


		//**************************************
	    // CERRAMOS CONEXION
	    //$conexionDB->closeDB($conn);
	    //**************************************


	    //**************************************
	    // RETORNO DE DATOS
		// echo $html;
		$data_return                = [];
		$data_return['status']      = 'ok';
		$data_return['page']        = $paged;
		$data_return['next_page']   = $paged+1;
		$data_return['total_pages'] = $t_pages;
		$data_return['post_not_id'] = $post_not_id;
		$data_return['datos_posts'] = $datos_post;
		
		echo json_encode($data_return);
		die;
        //**************************************
	}

}
	
?>