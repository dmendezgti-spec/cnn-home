<?php 



//CUSTOM POST FICHA DE ARCHIVO
function rtb_custom_post_type_archivos() {
  $labels = array(
    'name'               => _x( 'Archivos', 'Post Type General Name', 'text_domain' ),
    'singular_name'      => _x( 'Archivos', 'Post Type Singular Name', 'text_domain' ),
    'menu_name'          => __( 'Archivos', 'text_domain' ),
    'parent_item_colon'  => __( 'Archivo padre', 'text_domain' ),
    'all_items'          => __( 'Archivos', 'text_domain' ),
    'view_item'          => __( 'Ver Archivos', 'text_domain' ),
    'add_new_item'       => __( 'Añadir nuevo archivo', 'text_domain' ),
    'add_new'            => __( 'Añadir', 'text_domain' ),
    'edit_item'          => __( 'Editar Archivo', 'text_domain' ),
    'update_item'        => __( 'Actualizar', 'text_domain' ),
    'search_items'       => __( 'Buscar archivo', 'text_domain' ),
    'not_found'          => __( 'Archivo no encontrado', 'text_domain' ),
    'not_found_in_trash' => __( 'Archivo no encontrado en Papelera', 'text_domain' ),
    );

  $rewrite = array(
    'slug'                => 'archivos',
    'with_front'          => true,
    'pages'               => true,
    'feeds'               => true,
  );

  $args = array(
    'label'               => __( 'archivos', 'text_domain' ),
    'description'         => __( 'Información del archivo', 'text_domain' ),
    'labels'              => $labels,
    'supports'            => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'revisions', 'excerpt'),
    'taxonomies'          => array('archivos_categories', 'post_tag'),
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 6,
    'can_export'          => true,
    'has_archive'         => 'archivos',
    'exclude_from_search' => false,
    'query_var'           => 'archivos',
    'rewrite'             => $rewrite,
    'capability_type'     => 'post',
  );

  register_post_type('archivos', $args);
}

//TAXONOMIA FICHA ARCHIVOS
function rtb_taxonomy_archivos_init() {
    // create a new taxonomy
    register_taxonomy(
      'archivos_categories', 
      'archivos', 
      array(
      'hierarchical' => true, 
      'label'        => 'Categorías',
      'query_var'    => true, 
      'rewrite'      => true
    )
  );
}
add_action('init', 'rtb_custom_post_type_archivos', 0);
add_action( 'init', 'rtb_taxonomy_archivos_init', 0 );
