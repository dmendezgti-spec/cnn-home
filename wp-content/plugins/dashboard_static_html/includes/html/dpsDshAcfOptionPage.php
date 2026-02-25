<?php 
/**
 * Funciones para crear paginas de opciones adiciones.
 *
 * Lo anterior gracias a la funcionalidad de acf para crear dichas paginas de opciones
 */
class dpsDshAcfOptionPage
{
	
	function __construct()
	{

	}

	/**
	* carga las funciones que permiten crear grupos de opcion page adicionales
	*
	* @return {void}
	*/
	public function init(){
		if( !function_exists('acf_add_options_page') ) 
			return;


		$this->siteSetting();
	}

	private function siteSetting(){
		
		
		acf_add_options_page(array(
			'page_title' 	=> 'Configuración del Sitio',
			'menu_title'	=> 'Config. Sitio',
			'menu_slug' 	=> 'dps-additional-config-site',
			'capability'	=> 'edit_posts',
			'redirect'		=> false //redirigue a la primera sub pagina
		));

		acf_add_options_sub_page(array(
			'page_title'    => 'Generador de Feeds',
			'menu_title'    => 'Generador de Feeds',
			'menu_slug'     => 'dps-additional-config-feed-generator',
			'parent_slug'   => 'dps-additional-config-site',
			'update_button' => 'Guardar'
		));

	}

}