<?php 
/**
 * modelo para utilizar con el hook de save post, para evitar actualizar variables que no pertenecen al plugin de estaticos
 */
class hookSavePostTheme
{

	//save post -> post, Solo estan permitido que actulice los datos del post type post
	public function post($post_id, $post, $update){

		//solo los post ya creados
		if(!$update)
			return;

		//SI SE GUARDA UNA URL DE VIDEO (URL IFRAME DEL SITIO ANTIGUO)
		if (isset($_REQUEST['_video_principal_rudo'])) {

			//si tiene contenido, actualiza la actual url
			if(!empty($_REQUEST['_video_principal_rudo']) && filter_var($_REQUEST['_video_principal_rudo'], FILTER_VALIDATE_URL))
	        	update_post_meta($post_id, '_video_principal_rudo', $_REQUEST['_video_principal_rudo']);
	        else
	        	delete_post_meta($post_id, '_video_principal_rudo');//si esta vacia, elimina el meta key

	    }


	    return;
	}
}