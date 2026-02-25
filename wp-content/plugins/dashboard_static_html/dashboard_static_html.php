<?php
/*
Plugin Name: DASHBOARD Static html
Plugin URI: http://ratiboo.cl/
Description: Permite publicar contenido dinamico de forma estatica...
Version: 0.0.1
Author: @dpschile
Author URI: http://ratiboo.cl/
Licence: GPL2
*/

include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
define('DASHBOARD_STATIC_HTML', dirname(__FILE__));
define('DASHBOARD_STATIC_HTML_URL', plugin_dir_url(__FILE__));
define('DASHBOARD_STATIC_HTML_PATH_LOADING_GIF', get_site_url().'/wp-admin/images/spinner-2x.gif');


if(!class_exists('WP_List_Table')){
    require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}

// ***************************************************************************************
//FUNCIONES GLOBALES
@include_once DASHBOARD_STATIC_HTML."/includes/functions/globals.php";
@include_once DASHBOARD_STATIC_HTML."/includes/functions/amp.php";
@include_once DASHBOARD_STATIC_HTML."/includes/functions/utils.php";
@include_once DASHBOARD_STATIC_HTML."/includes/functions/rudo.php";
// ***************************************************************************************


// ***************************************************************************************
//AJAX
dpsDshIncludesFile(DASHBOARD_STATIC_HTML."/actions");
// ***************************************************************************************


// ***************************************************************************************
//HTML
dpsDshIncludesFile(DASHBOARD_STATIC_HTML."/includes");
dpsDshIncludesFile(DASHBOARD_STATIC_HTML."/includes/html");
// ***************************************************************************************



// ***************************************************************************************
//HOOKS
dpsDshIncludesFile(DASHBOARD_STATIC_HTML."/includes/hooks");
// ***************************************************************************************


// ***************************************************************************************
// INCLUYE LOS MODELOS QUE CONTIENEN LAS FUNCIONES EXCLUSIVAS DE CADA SITIO (MULTISITE)
dpsDshIncludesFile(DASHBOARD_STATIC_HTML."/includes/functions/sites");
// ***************************************************************************************



// ***************************************************************************************
// VARIABLES GLOBALES

//CARGA LA CLASE QUE CONTIENES FUNCIONES UTILES PARA EL SITIO
$dpsDshUtils = new dpsDshUtils();

// SLUG CATEGORIA URL/PORTADAS 
// $_dps_category = 'dps-category';
$_dps_category         = 'category';
$_dps_additional_cover = 'dps_additional_covers';

// // RUTA RELATIVA DE LOS TEMPLATES
// global $PATH_RELATIVE_TEMPLATES;
// $PATH_RELATIVE_TEMPLATES = '/_templates';

// PATH SAVE PAGE
$_path_page_save = 'page';

// TAGS DISPONIBLES PARA FORMATEAR URL DE SALIDA (NO CAMBIAR ORDEN)
$_tags_avaible_permalink = [
	'%year%',
	'%monthnum%',
	'%day%',
	'%postname%',
	'%post_id%',
	'%category%'
];

// POST TYPE POR DEFECTO
$_post_types_enable = [
	'post',
];
// ***************************************************************************************


//ACTIONS WP
add_action( 'init', 'dps_dsh_init_config_plugin');
add_action("admin_menu", "dashboard_static_html_add_menu_option");//INICIALIZA EL MENU
add_action("admin_init", "dashboard_static_html_add_field_init");//INICIALIZA LOS CAMPOS QUE SE UTILIZARAN
add_action('add_meta_boxes', [new dpsDshMetaBoxes, 'init'] );// AGREGAMOS EL BOX

/**
* Si acf esta declarado
*/
// if( class_exists('ACF') ) {
// 	add_action('acf/init', [new dpsDshAcfOptionPage, 'init']);
// }


//ADD EXTRA FIELDS TO CATEGORY (ADDITIONAL COVER) ADD/EDIT FORM HOOK
// add_action($_dps_additional_cover.'_add_form_fields', [new HtmlDpsCategory,'extraFieldsInCreateTerm']);
// add_action($_dps_additional_cover.'_edit_form_fields', [new HtmlDpsCategory,'extraFieldsInEditTerm'],10,2);


//AL ACTIVAR/DESACTIVAR EL PLUGIN
register_activation_hook(__FILE__,'dashboard_static_html_on_install');//ENTRAR EN ESTA FUNCION AL INSTALLAR EL PLUGIN
register_deactivation_hook(__FILE__, 'dashboard_static_html_on_uninstall' );//ENTRAR EN ESTA FUNCION AL DESINSTALAR EL PLUGIN



//FUNCION INICIAL DEL PLUGIN
if(!function_exists('dps_dsh_init_config_plugin')){
	function dps_dsh_init_config_plugin() {

		global $_dps_category;


		// ***************************************************************************************
		// AGREGA SI CORRESPONDE EL PLUGIN INTERNO DE AMP (EL QUE ESTA DENTRO DE ESTE PLUGIN)
		dps_dsh_load_includes_internal_amp();
		// ***************************************************************************************

		/* SE COMENTA PORQUE CREA CONFLICTOS CON GUTENBERG
		$labels = array(
			'name'          => _x( 'Categorías - URL', 'Categorías - URL' ),
			'singular_name' => _x( 'Categorías - URL', 'Categorías - URL' ),
			'all_items'     => __( 'All Topics' ),
			'menu_name'     => __( 'Categorías - URL' ),
		);    

		
		// Now register the taxonomy
		register_taxonomy($_dps_category,
			dpsDsh_getPostTypes(), 
			array(
			'hierarchical'       => true,
			'labels'             => $labels,
			'show_admin_column'  => true,
			// 'query_var'          => true,
			// 'rewrite'            => array( 'slug' => '/' ),//quitamos el "path" inicial de la taxonomia (https://url-sitio.com/"path"/taxonomy)
			// 'show_ui'            => true,
			// 'show_in_menu'       => true,
			// 'meta_box_cb'        => false,
			// 'show_in_quick_edit' => false
		));
		*/

		//portadas adicionales
		custom_taxonomy_additional_covers();


		// *********************************************
		// EXPORTAR SSI
		$rtbExportSSI = new rtbExportSSI();
		$rtbExportSSI->create();
		// *********************************************


	}
}


/**
* Taxonomia para crear las portadas adicionales del sitio
*/
if(!function_exists("custom_taxonomy_additional_covers")){
	function custom_taxonomy_additional_covers(){

		global $_dps_additional_cover;

		// TAXONOMIA
		$labels = array(
			'name'          => _x( 'Portadas adicionales', 'Portadas adicionales' ),
			'singular_name' => _x( 'Portada adicional', 'Portada adicional' ),
			'all_items'     => __( 'All Topics' ),
			'menu_name'     => __( 'Portadas adicionales' ),
			'add_new_item'  => 'Nueva portada adicional',
			'new_item_name' => 'Nueva portada adicional',
			'edit_item'     => 'Editar portada adicional',
			'update_item'   => 'Editar portada adicional',
			'search_items'  => 'Buscar portada',
			'not_found'     => 'Portada no encontrada',
			'no_terms'      => 'No hay portadas adicionales creadas',
			'back_to_items' => 'Volver a portadas'
		);    
		 
		// Now register the taxonomy
		register_taxonomy($_dps_additional_cover,
			// dpsDsh_getPostTypes(),  
			[],
			array(
			'hierarchical'       => false,
			'labels'             => $labels,
			'show_admin_column'  => false,
			'query_var'          => false,
			'rewrite'            => array( 'slug' => '/' ),//quitamos el "path" inicial de la taxonomia (https://url-sitio.com/"path"/taxonomy)
			'show_ui'            => true,
			'show_in_menu'       => false,
			'meta_box_cb'        => false,
			'show_in_quick_edit' => false,
			'show_tagcloud'      => false
		));
	}
}






//SE AGREGAN LOS ITEMS AL MENU DEL PANEL DE WORDPRESS
if(!function_exists("dashboard_static_html_add_menu_option")){
	function dashboard_static_html_add_menu_option(){

		global $_dps_additional_cover;

		$allowed_users = array(
			1, // Super Admin
		);
		$current_user_id = get_current_user_id();

		add_menu_page("Dps Dashboard", "Dps Dashboard", "create_users", "STATIC_HTML", [new dpsDshPages, 'config'], "dashicons-menu");//puede entrar el super admin, admin, y editor
		add_submenu_page("STATIC_HTML",__("Configuración"),__("Configuración"), "create_users","STATIC_HTML");

		if (!in_array($current_user_id, $allowed_users)) {
			return;
		}

		add_submenu_page("STATIC_HTML",__("Crear Setting"),__("Crear Setting"), "create_users","STATIC_HTML_CREATE_SETTING", [new dpsDshPages, 'setting']);
		add_submenu_page("STATIC_HTML",__("Portadas adicionales"),__("Portadas adicionales"), "create_users","/edit-tags.php?taxonomy=".$_dps_additional_cover);
		add_submenu_page("STATIC_HTML",__("Configurar sync inmediato"),__("Config. sync inmediato"), "create_users","STATIC_HTML_CONFIG_SYNC_INMEDIATO", [new dpsDshPages, 'sync']);

	}
}



//SE REGISTRAN LOS CAMPOS QUE UTILIZARA EL PLUGIN
if(!function_exists("dashboard_static_html_add_field_init")){
	function dashboard_static_html_add_field_init(){

		$sanitize_callback = array(
	        'type'              => 'text',
	        'group'             => 'dashboard_static_html_form',
	        'description'       => '',
	        'sanitize_callback' => 'function_add_dash_cut_image',
	        'show_in_rest'      => true,
	    );
		register_setting("dashboard_static_html_form", "dashboard_static_html_basepath_save");
		register_setting("dashboard_static_html_form", "dashboard_static_html_image_cuts", $sanitize_callback);
		register_setting("dashboard_static_html_form", "dashboard_static_html_hide_tags", $sanitize_callback);
		register_setting("dashboard_static_html_form", "dashboard_static_html_post_types");
		register_setting('dashboard_static_html_form', 'dashboard_reference_html_basepath_save');
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_front");
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_date_format");
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_output_format");
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_output_format_page");
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_image");
		register_setting("dashboard_static_html_form", "dashboard_static_html_url_search");
		register_setting("dashboard_static_html_form", "dashboard_static_html_path_globals");
		register_setting("dashboard_static_html_form", "dashboard_static_html_path_templates");

		register_setting("sync_inmediato_form", "sync_inmediato_usuario");
		register_setting("sync_inmediato_form", "sync_inmediato_ip");
		register_setting("sync_inmediato_form", "sync_inmediato_puerto");
		register_setting("sync_inmediato_form", "sync_inmediato_path");
	}
}




// AL INSTALAR EL PLUGIN REALIZA LAS ACCIONES DEFINIDAS DENTRO DE LA FUNCION
if(!function_exists('dashboard_static_html_on_install')){
	function dashboard_static_html_on_install(){
		global $_post_types_enable;

		// RECUEPARA EL VALOR DE LOS CAMPOS (EN CASO SE HABER SIDO INSTALADO ANTES EL PLUGIN)
		$dashboard_static_html_url_output_format      = get_option( 'dashboard_static_html_url_output_format', '' );
		$dashboard_static_html_url_output_format_page = get_option( 'dashboard_static_html_url_output_format_page', '' );
		$dashboard_static_html_post_types             = get_option( 'dashboard_static_html_post_types', '' );

		// SI NO TIENEN VALOR ALGUNO, SE SETEAN VALORES PREDEFINIDOS
		if(empty($dashboard_static_html_url_output_format))
			update_option('dashboard_static_html_url_output_format','/%category%/%year%/%monthnum%/%day%/%postname%.html');
		if(empty($dashboard_static_html_url_output_format_page))
			update_option('dashboard_static_html_url_output_format_page','/page/%postname%.html');
		if(empty($dashboard_static_html_post_types))
			update_option('dashboard_static_html_post_types', $_post_types_enable );

	}
}


// AL DESINTALAR EL PLUGIN REALIZA LAS ACCIONES QUE SE DEFINEN EN LA FUNCION
if(!function_exists('dashboard_static_html_on_uninstall')){
	function dashboard_static_html_on_uninstall(){
		// code

	}

}

// Deshabilitar soporte de comentarios en todos los tipos de post

function disable_comments_support() {

    $post_types = get_post_types();

    foreach ($post_types as $post_type) {

        if (post_type_supports($post_type, 'comments')) {

            remove_post_type_support($post_type, 'comments');

            remove_post_type_support($post_type, 'trackbacks');

        }

    }

}

add_action('admin_init', 'disable_comments_support');

// Cerrar comentarios existentes

function disable_comments_status() {

    return false;

}

add_filter('comments_open', 'disable_comments_status', 20, 2);

add_filter('pings_open', 'disable_comments_status', 20, 2);

// Ocultar comentarios existentes

function disable_comments_hide_existing($comments) {

    return [];

}

add_filter('comments_array', 'disable_comments_hide_existing', 10, 2);

// Eliminar menú de comentarios del admin

function disable_comments_admin_menu() {

    remove_menu_page('edit-comments.php');

}

add_action('admin_menu', 'disable_comments_admin_menu');

// Redirigir cualquier intento de acceder a la página de comentarios

function disable_comments_admin_redirect() {

    global $pagenow;

    if ($pagenow === 'edit-comments.php') {

        wp_redirect(admin_url());

        exit;

    }

}

add_action('admin_init', 'disable_comments_admin_redirect');

// Eliminar el widget del panel

function disable_comments_dashboard() {

    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');

}

add_action('wp_dashboard_setup', 'disable_comments_dashboard');