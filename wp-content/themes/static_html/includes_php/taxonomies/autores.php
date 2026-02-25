<?php

// CUSTOM TAXONOMY AUTORES
function rtb_custom_taxonomy_autores() {

  $labels = array(
    'name'              => _x( 'Autores', 'taxonomy general name', 'text_domain' ),
    'singular_name'     => _x( 'Autor', 'taxonomy singular name', 'text_domain' ),
    'search_items'      => __( 'Buscar autores', 'text_domain' ),
    'all_items'         => __( 'Todos los autores', 'text_domain' ),
    // 'parent_item'       => __( 'Autor padre', 'text_domain' ),
    // 'parent_item_colon' => __( 'Autor padre:', 'text_domain' ),
    'edit_item'         => __( 'Editar autor', 'text_domain' ),
    'update_item'       => __( 'Actualizar autor', 'text_domain' ),
    'add_new_item'      => __( 'Añadir nuevo autor', 'text_domain' ),
    'new_item_name'     => __( 'Nombre del nuevo autor', 'text_domain' ),
    'menu_name'         => __( 'Autores', 'text_domain' ),
  );

  $rewrite = array(
    'slug'         => 'autor',
    'with_front'  => true,
    // 'hierarchical'=> true,
  );

  $args = array(
    'labels'            => $labels,
    'hierarchical'      => false, // false = tipo tags
    'public'            => true,
    'show_ui'           => true,
    'show_admin_column' => true,
    'show_in_nav_menus' => true,
    'show_tagcloud'     => false,
    'query_var'         => true,
    'rewrite'           => $rewrite,
    
    'meta_box_cb'       => 'post_categories_meta_box',
    'show_in_rest'      => true, // Gutenberg / REST API
  );

  // Asocia la taxonomía a uno o más post types
  register_taxonomy(
    'autor',
    array( 'post' ), // aquí puedes agregar otros CPTs
    $args
  );
}

add_action( 'init', 'rtb_custom_taxonomy_autores', 0 );


?>