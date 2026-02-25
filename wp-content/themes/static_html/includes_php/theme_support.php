<?php 

if(!function_exists('init_static_theme')){
	function init_static_theme(){

		add_theme_support( 'post-thumbnails' );
		// add_theme_support( 'post-formats', array( 'video', 'gallery', 'audio', 'quote' ) );
		// add_theme_support( 'title-tag' );
		// add_theme_support( 'html5', array( 'search-form','gallery', 'caption' ) );

		// NEW TEMPLATE
		//posts
		// add_image_size('image_293x293', 293, 293, true);
		//add_image_size('medium_large', 974, 547, true );//MODIFICAMOS EL TAMAÑO POR DEFECTO DE MEDIUM_LARGE
		add_image_size('imagen_300x300', 300, 300, true);


		// HABILIAMOS LA OPCION DE CREAR MENUS EN WORDPRESS
		register_nav_menus(
			array(
				// 'main-menu'               => 'menú principal',
				// 'footer-menu-red-sitios'  => 'Footer Red de Sitios',
				// 'footer-menu-corporativo' => 'Footer Corporativo',
				// 'footer-menu-programas'   => 'Footer Programas',

				'main-menu-top-desktop'   => 'Menú Top',
				'main-menu-desktop'   => 'Menú principal',
				'main-menu-bottom-desktop'   => 'Menú Bottom',
				'main-menu-hamburguesa-desktop'   => 'Menú Desplegable',
				'footer-menu-desktop'   => 'Footer',
			)
		);



		// HABILITA EL BOX DE CAMPOS PERSONALIZADOS
		if( class_exists('ACF') ) {

			// OCULTA EL ADMIN ACF (SE PUEDE ENTRAR POR URL IGUALMENTE "/wp-admin/edit.php?post_type=acf-field-group")
			// O COMENTAR PARA INGRESAR AL LISTADO Y UNA VEZ REALIZADA LA MODIFICACIÓN DESCOMENTAR
			// add_filter('acf/settings/show_admin', '__return_false');

			add_filter( 'acf/settings/remove_wp_meta_box', '__return_false' );
		}

	}
}
// CONFIGURA EL TEMA
add_action( 'after_setup_theme', 'init_static_theme' );
//**************************************************************************************

