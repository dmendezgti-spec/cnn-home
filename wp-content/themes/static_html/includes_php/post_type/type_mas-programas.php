<?php 



//CUSTOM POST FICHA DE MAS PROGRAMAS
function custom_post_type_mas_programas() {
  $labels = array(
    'name'               => _x( 'Más Programas', 'Post Type General Name', 'text_domain' ),
    'singular_name'      => _x( 'Más Programas', 'Post Type Singular Name', 'text_domain' ),
    'menu_name'          => __( 'Más Programas', 'text_domain' ),
    'parent_item_colon'  => __( 'Programa padre', 'text_domain' ),
    'all_items'          => __( 'Más Programas', 'text_domain' ),
    'view_item'          => __( 'Ver Más Programas', 'text_domain' ),
    'add_new_item'       => __( 'Añadir nuevo programa', 'text_domain' ),
    'add_new'            => __( 'Añadir', 'text_domain' ),
    'edit_item'          => __( 'Editar Programa', 'text_domain' ),
    'update_item'        => __( 'Actualizar', 'text_domain' ),
    'search_items'       => __( 'Buscar programa', 'text_domain' ),
    'not_found'          => __( 'Programa no encontrado', 'text_domain' ),
    'not_found_in_trash' => __( 'Programa no encontrado en Papelera', 'text_domain' ),
    );

  $rewrite = array(
    'slug'                => 'mas-programas',
    'with_front'          => true,
    'pages'               => true,
    'feeds'               => true,
    );

  $args = array(
    'label'               => __( 'mas-programas', 'text_domain' ),
    'description'         => __( 'Información del programa', 'text_domain' ),
    'labels'              => $labels,
    'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions', 'excerpt'),
    'taxonomies'          => array('mas-programas_categories', 'post_tag'),
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 6,
    'can_export'          => true,
    'has_archive'         => 'mas-programas',
    'exclude_from_search' => false,
    'query_var'           => 'mas-programas',
    'rewrite'             => $rewrite,
    'capability_type'     => 'post',
  );

  register_post_type('mas-programas', $args);
}

//TAXONOMIA FICHA PROGRAMAS
function taxonomy_mas_programas_init() {
    // create a new taxonomy
    register_taxonomy(
      'mas-programas_categories', 
      'mas-programas', 
      array(
      'hierarchical' => true, 
      'label'        => 'Categorías',
      'query_var'    => true, 
      'rewrite'      => true
    )
  );
}
add_action('init', 'custom_post_type_mas_programas', 0);
add_action( 'init', 'taxonomy_mas_programas_init', 0 );
