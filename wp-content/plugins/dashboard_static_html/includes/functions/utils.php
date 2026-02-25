<?php 
/**
 * Metodos utiles para realizar acciones que son exclusivas del plugin
 */
class dpsDshUtils
{

	/**
	* Url del backend
	*/
	public $site_url  = '';

	/**
	* Url del dominio de imagenes
	*/
	public $image_url = '';

	/**
	* Url del front del sitio (visible al publico)
	*/
	public $front_url = '';

	/**
	* Url del buscador del sitio
	*/
	public $search_url = '';

	function __construct()
	{
		$this->site_url   = site_url();//back url
		$this->front_url  = dpsDsh_getFrontUrl();
		$this->image_url  = dpsDsh_getImageUrl();
		$this->search_url = dpsDsh_getSearchUrl();
	}

	/**
	* Guarda si el post debe ser agregado al xml de Instan Article de Facebook o no
	* @param {int} $post_id Id del post actual
	*/
	public function save_check_ia_facebook($post_id=0){
		if(empty($post_id))
			return;

		if (isset($_REQUEST['_dashboard_static_html_ia_facebook'])) {
	        update_post_meta($post_id, '_dashboard_static_html_ia_facebook', $_REQUEST['_dashboard_static_html_ia_facebook']);
	    } else {
	        update_post_meta($post_id, '_dashboard_static_html_ia_facebook', 0);
	    }
	}

	/**
	* Guarda si el post debe mostrar la url del amp de la nota o no
	* @param {int} $post_id Id del post actual
	*/
	public function save_check_amp_facebook($post_id=0){
		if(empty($post_id))
			return;
		
		if (isset($_REQUEST['_dashboard_static_html_amp_google'])) {
	        update_post_meta($post_id, '_dashboard_static_html_amp_google', $_REQUEST['_dashboard_static_html_amp_google']);
	    } else {
	        update_post_meta($post_id, '_dashboard_static_html_amp_google', 0);
	    }
	}


	/**
	* Cambia el permiso de una carpeta por 755
	* @param {string} $folder_path Path base de la raiz hasta la carpeta padre contenedora ej. /home/user/public_html
	* @param {string} $relative_path Path relative, hasta la carpeta que se quiere modificar el permiso ej. /folder/folder2
	*
	* @return {bool}
	*/
	public function change_permissions_folder($folder_path='', $relative_path=''){
		$permiso = 0755;
		// PATH BASE
		if( empty($folder_path) or $folder_path===null )
			return false;

		// RELATIVE_PATH (EJ: $folder_path.'/'.$relative_path ---> /public_html/folder_base/folder_relative)
		if( empty($relative_path) or $relative_path===null )
			return false;

		$relative_path = explode('/', $relative_path);
		if(is_array($relative_path) && count($relative_path)>0){
			foreach ($relative_path as $key => $value) {
				$folder_path = $folder_path.'/'.$value;
				if(is_dir($folder_path))
					@chmod($folder_path, $permiso);
			}
		}
		return true;
	}


	/**
	* Retorna los datos de la portada url seleccionada, si no tiene, retorna la portada por defecto
	* @param {int} $portada_id Id de la portada que se usara como url
	*
	* @return {object} datos de la portada
	*/
	public function get_data_portada_url($portada_id){
		global $_dps_category;
		$category_url = null;
		if( is_numeric($portada_id) && absint($portada_id)>0 ):
			$category_url = get_term( absint($portada_id), $_dps_category );
		endif;

		if( $category_url==null ):
			$portada_id   = abs(get_option('dashboard_static_html_default_cat', 0));
			$category_url = get_term( absint($portada_id), $_dps_category );
		endif;

		return $category_url;
	}


	/**
	* Busca un datos en particular en el array de datos extras del post (dashboard_static_html_data_by_type()) 
	* con el fin de evitar realizar una consulta nueva (si es que el dato ya fue agregado en dicho array)
	*
	* @param {array} $extra_data Datos extras del post que seran agregados en el archivo html del post (variables con datos del post)
	* @param {string} $find Nombre de la variable que se busca
	*
	* @return {string} valor que contiene la variable
	*/
	public function find_in_extra_data($extra_data=[], $find='' ){
		$return = null;
		if(empty($find)) return $return;
		if(!is_array($extra_data) || count($extra_data)<=0 ) return $return;

		foreach ($extra_data as $key => $value) {
			if( $value['name']==$find ){
				$return = $value['value'];
			}
		}
        return $return;
	}



	/** 
	* Retorna las categorias ordenadas en base al folder, de esta forma, salen agrupadas las categorias con sus categorias hijas.
	*
	* @param {array} $categories_url_folders Listado de categorias a ordenar
	*
	* @global {string} $_dps_category Slug de la taxnomia utilizada como url
	*
	* @return {array} Listado de categorias ordenadas
	*/
	public function alphabetical_order_categories_full_url_slug($categories_url_folders=null){

		global $_dps_category;

		if( !is_array($categories_url_folders) || count($categories_url_folders)===0 )
			return $categories_url_folders;


		$new_categories_url_folders = array();
		foreach($categories_url_folders as $key=>$value){
			$tmp                          = (array)$value;
			$tmp['folder']                = dps_get_category_parents($value['term_id'], false, '/', 'slug', $_dps_category);
			$new_categories_url_folders[] = $tmp;
		}

		$sortArray = array();
		foreach ($new_categories_url_folders as $category_url) {
			foreach ($category_url as $key => $value) {
				if (!isset($sortArray[$key])) {
					$sortArray[$key] = array();
				}
				$sortArray[$key][] = $value;
			}
		}
	
		$orderby = "folder";
		array_multisort($sortArray[$orderby], SORT_ASC, $new_categories_url_folders);


		return $new_categories_url_folders;
		
	}



	/**
	* Sincroniza el archivo en el servidor front
	*
	* @param {string} $opcion Accion a realizar
	* @param {string} $path_origen Ruta completa de la carpeta contenedora del archivo
	* @param {string} $slug_post nombre del archivo del post (el slug se usa como nombre de archivo)
	*
	* @return {void}
	*/
	public function sincronizacion_inmediata($opcion,$path_origen,$slug_post)
	{
		if(empty($opcion)|| empty($path_origen) ||empty($slug_post)){
			return;
		}

		$usuario 		 = get_option( 'sync_inmediato_usuario', '' );
		$ip      		 = get_option( 'sync_inmediato_ip'     , '' );
		$puerto          = get_option( 'sync_inmediato_puerto' , '' );
		$path_destino    = get_option( 'sync_inmediato_path'   , '' );

		if(empty($usuario)||empty($ip)||empty($puerto)||empty($path_destino)){
			return;
		}

		$path_destino.=explode("public_html/",$path_origen)[1];

		if($opcion=='sincroniza'){

			$dps_cmd = "rsync -a --rsh='ssh -p{port}' --rsync-path='mkdir -p -m 755 {folder_destino} && rsync' {path_origen} {user}@{ip}:{path_destino}";

			$dps_cmd = str_replace('{folder_destino}',$path_destino,$dps_cmd);
			$dps_cmd = str_replace('{path_origen}',$path_origen."/".$slug_post.".html",$dps_cmd);
			$dps_cmd = str_replace('{path_destino}',$path_destino."/".$slug_post.".html",$dps_cmd);

			$dps_cmd = str_replace(['{port}','{user}','{ip}'],[$puerto,$usuario,$ip],$dps_cmd);

			shell_exec($dps_cmd);

			//shell_exec("rsync -a --rsh='ssh -p".$puerto."' ".$path_origen."/".$slug_post.".html ".$usuario."@".$ip.":".$path_destino."/".$slug_post.".html");
		}
		elseif($opcion=='elimina'){
			$path_origen  = str_replace($slug_post.'.html', '', $path_origen);
			$path_destino = str_replace($slug_post.'.html', '', $path_destino);
			// echo "<br/>";
			// echo("rsync -a --rsh='ssh -p".$puerto."' --delete ".$path_origen." ".$usuario."@".$ip.":".$path_destino);
			shell_exec("rsync -a --rsh='ssh -p".$puerto."' --delete ".$path_origen." ".$usuario."@".$ip.":".$path_destino);
			// echo "<br/>";
		}
	}


}