<?php
/**
 * @package Digitalproserver
 */
/*
Plugin Name: DPS Disable or Hide Updates and Some Mails
Description: Plugin para desactivar y/o ocultar actualizaciones de wp, ademas de desactivar el envio de mails al Administrador cuando se crean nuevos usuarios.
Version: 0.0.1
Author: Digitalproserver
*/

//DESABILITA ACTUALIZACIONES AUTOMATICAS
add_filter( 'auto_update_plugin', '__return_false' );

add_filter( 'auto_update_theme', '__return_false' );
//./DESABILITA ACTUALIZACIONES AUTOMATICAS

//DESABILITA NOTIFICACIONES SOBRE ACTUALIZACIONES
// hide update notifications
function remove_core_updates(){
	global $wp_version;return(object) array('last_checked'=> time(),'version_checked'=> $wp_version,);
}

add_filter('pre_site_transient_update_core','remove_core_updates'); //hide updates for WordPress itself
add_filter('pre_site_transient_update_plugins','remove_core_updates'); //hide updates for all plugins
add_filter('pre_site_transient_update_themes','remove_core_updates'); //hide updates for all themes
//./DESABILITA NOTIFICACIONES SOBRE ACTUALIZACIONES

//Disable the new user notification sent to the site admin
function smartwp_disable_new_user_notifications() {
	//Remove original use created emails
	remove_action( 'register_new_user', 'wp_send_new_user_notifications' );
	remove_action( 'edit_user_created_user', 'wp_send_new_user_notifications', 10, 2 );
	
	//Add new function to take over email creation
	add_action( 'register_new_user', 'smartwp_send_new_user_notifications' );
	add_action( 'edit_user_created_user', 'smartwp_send_new_user_notifications', 10, 2 );
}
function smartwp_send_new_user_notifications( $user_id, $notify = 'user' ) {
	if ( empty($notify) || $notify == 'admin' ) {
	  return;
	}elseif( $notify == 'both' ){
    	//Only send the new user their email, not the admin
		$notify = 'user';
	}
	wp_send_new_user_notifications( $user_id, $notify );
}
add_action( 'init', 'smartwp_disable_new_user_notifications' );


//OCULTAMOS LA CAJA DE ALERTA DE ACTUALIZAR PHP
function remove_update_php_nag() {
	remove_meta_box( 'dashboard_php_nag', 'dashboard', 'normal' );
}
add_action( 'wp_dashboard_setup', 'remove_update_php_nag' );

//OCULTAMOS EL SUBMENU DE UPDATES EN EL INICIO
add_action( 'admin_init', 'wpse_38111' );
function wpse_38111() {
    remove_submenu_page( 'index.php', 'update-core.php' );
}