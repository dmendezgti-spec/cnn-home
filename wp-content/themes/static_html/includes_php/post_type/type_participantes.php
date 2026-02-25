<?php

function create_participante_post_type() {
	$labels = array(
		'name'               => __( 'Participantes' ),
		'singular_name'      => __( 'Participante' ),
		'all_items'          => __( 'Todos los Participantes' ),
		'add_new'            => _x( 'Agregar Nuevo Participante', 'Participantes' ),
		'add_new_item'       => __( 'Agregar Nuevo Participante' ),
		'edit_item'          => __( 'Editar Participante' ),
		'new_item'           => __( 'Nuevo Participante' ),
		'view_item'          => __( 'Ver Participante' ),
		'search_items'       => __( 'Buscar en Participantes' ),
		'not_found'          => __( 'No encontrado' ),
		'not_found_in_trash' => __( 'No encontrado en papelera' ),
		'parent_item_colon'  => ''
	);
	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'has_archive'        => false, // Set to false hides Archive Pages
		'menu_icon'          => 'dashicons-awards', //pick one here ~> https://developer.wordpress.org/resource/dashicons/
        'rewrite'            => array( 'slug' => 'participante' ),
        // 'taxonomies'         => array( 'category', 'post_tag' ),
		'query_var'          => true,
		'menu_position'      => 5,
		'publicly_queryable' => false, // Set to false hides Single Pages
		'supports'           => array('title','custom-fields','thumbnail','editor','excerpt'),
	);
	register_post_type( 'participante', $args );

}

add_action( 'init', 'create_participante_post_type' );

// function placeholders_titles($title , $post){

//     $post_type = $post->post_type;

//     switch ($post_type) {
//         case 'colaborador':
//             $title = "Agregar Nombre";
//             break;
//     }
// 	return $title;

// }

// add_filter('enter_title_here', 'placeholders_titles' , 20 , 2 );