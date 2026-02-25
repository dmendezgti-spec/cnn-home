<?php 



//CUSTOM POST FICHA DE PROGRAMAS COMPLETOS
function custom_post_type_programas_completos() {
  $labels = array(
    'name'               => _x( 'Programas completos', 'Post Type General Name', 'text_domain' ),
    'singular_name'      => _x( 'Programa completo', 'Post Type Singular Name', 'text_domain' ),
    'menu_name'          => __( 'Programas completos', 'text_domain' ),
    'parent_item_colon'  => __( 'Programa completo padre', 'text_domain' ),
    'all_items'          => __( 'Programas completos', 'text_domain' ),
    'view_item'          => __( 'Ver Programas completos', 'text_domain' ),
    'add_new_item'       => __( 'Añadir nuevo programa', 'text_domain' ),
    'add_new'            => __( 'Añadir', 'text_domain' ),
    'edit_item'          => __( 'Editar Programa', 'text_domain' ),
    'update_item'        => __( 'Actualizar', 'text_domain' ),
    'search_items'       => __( 'Buscar programa', 'text_domain' ),
    'not_found'          => __( 'Programa no encontrado', 'text_domain' ),
    'not_found_in_trash' => __( 'Programa no encontrado en Papelera', 'text_domain' ),
    );

  $rewrite = array(
    'slug'                => 'programas-completos',
    'with_front'          => true,
    'pages'               => true,
    'feeds'               => true,
    );

  $args = array(
    'label'               => __( 'programas-completos', 'text_domain' ),
    'description'         => __( 'Información del programa', 'text_domain' ),
    'labels'              => $labels,
    'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions', 'excerpt'),
    'taxonomies'          => array('programas-completos_categories', 'post_tag'),
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 5,
    'can_export'          => true,
    'has_archive'         => 'programas-completos',
    'exclude_from_search' => false,
    'query_var'           => 'programas-completos',
    'rewrite'             => $rewrite,
    'capability_type'     => 'post',
  );

  register_post_type('programas-completos', $args);
}

//TAXONOMIA FICHA PROGRAMAS
function taxonomy_programas_completos_init() {
    // create a new taxonomy
    register_taxonomy(
      'programas-completos_categories', 
      'programas-completos', 
      array(
      'hierarchical' => true, 
      'label'        => 'Categorías',
      'query_var'    => true, 
      'rewrite'      => true
    )
  );
}
add_action('init', 'custom_post_type_programas_completos', 0);
add_action( 'init', 'taxonomy_programas_completos_init', 0 );


// //CUSTOM POST FICHA DE CONCURSOS
// function custom_post_type_nettv_concursos() {
//     $labels = array(
//        'name'               => _x( 'Concursos', 'Post Type General Name', 'text_domain' ),
//        'singular_name'      => _x( 'Concurso', 'Post Type Singular Name', 'text_domain' ),
//        'menu_name'          => __( 'Concursos', 'text_domain' ),
//        'parent_item_colon'  => __( 'Concurso padre', 'text_domain' ),
//        'all_items'          => __( 'Concursos', 'text_domain' ),
//        'view_item'          => __( 'Ver Concursos', 'text_domain' ),
//        'add_new_item'       => __( 'Añadir nuevo Concurso', 'text_domain' ),
//        'add_new'            => __( 'Añadir', 'text_domain' ),
//        'edit_item'          => __( 'Editar concurso', 'text_domain' ),
//        'update_item'        => __( 'Actualizar', 'text_domain' ),
//        'search_items'       => __( 'Buscar concurso', 'text_domain' ),
//        'not_found'          => __( 'Concurso no encontrado', 'text_domain' ),
//        'not_found_in_trash' => __( 'Concurso no encontrado en Papelera', 'text_domain' ),
//     );

//     $rewrite = array(
//        'slug'                => 'nettv-concursos',
//        'with_front'          => true,
//        'pages'               => true,
//        'feeds'               => true,
//     );

//     $args = array(
//        'label'               => __( 'nettv-concursos', 'text_domain' ),
//        'description'         => __( 'Información del Concurso', 'text_domain' ),
//        'labels'              => $labels,
//        'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions', 'excerpt'),
//        'taxonomies'          => array('nettv-concursos_cat'),
//        'hierarchical'        => false,
//        'public'              => true,
//        'show_ui'             => true,
//        'show_in_menu'        => true,
//        'show_in_nav_menus'   => true,
//        'show_in_admin_bar'   => true,
//        'menu_position'       => 5,
//        'can_export'          => true,
//        'has_archive'         => 'nettv-concursos',
//        'exclude_from_search' => false,
//        'query_var'           => 'nettv-concursos',
//        'rewrite'             => $rewrite,
//        'capability_type'     => 'post',
//     );

//     register_post_type('nettv-concursos', $args);
// }

// //TAXONOMIA FICHA CONCURSOS
// function taxonomy_nettv_concursos_init() {
//      // create a new taxonomy
//      register_taxonomy(
//      'nettv-concursos_cat', 
//      'nettv-concursos', 
//      array(
//          'hierarchical' => true, 
//          'label'        => 'Categorías',
//          'query_var'    => true, 
//          'rewrite'      => true
//      )
//  );
// }
// add_action('init', 'custom_post_type_nettv_concursos', 0);
// add_action( 'init', 'taxonomy_nettv_concursos_init', 0 );


// function delete_post_type(){
//     var_dump(unregister_post_type( 'nettv-concursos' ));
//     var_dump(unregister_taxonomy('nettv-concursos_cat'));
// }
// add_action('init','delete_post_type');