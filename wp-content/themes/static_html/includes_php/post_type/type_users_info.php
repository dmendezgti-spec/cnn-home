<?php 

//CUSTOM POST FICHA USERS INFO
function rtb_custom_post_type_with_users_information() {
  $labels = array(
    'name'               => _x( 'Autores', 'Post Type General Name', 'text_domain' ),
    'singular_name'      => _x( 'Autores info', 'Post Type Singular Name', 'text_domain' ),
    'menu_name'          => __( 'Autores', 'text_domain' ),
    'parent_item_colon'  => __( 'Autor padre', 'text_domain' ),
    'all_items'          => __( 'Autores', 'text_domain' ),
    'view_item'          => __( 'Ver Autor', 'text_domain' ),
    'add_new_item'       => __( 'Añadir nuevo usuario', 'text_domain' ),
    'add_new'            => __( 'Añadir', 'text_domain' ),
    'edit_item'          => __( 'Editar usuario', 'text_domain' ),
    'update_item'        => __( 'Actualizar', 'text_domain' ),
    'search_items'       => __( 'Buscar usuario', 'text_domain' ),
    'not_found'          => __( 'Autor no encontrado', 'text_domain' ),
    'not_found_in_trash' => __( 'Autor no encontrado en Papelera', 'text_domain' ),
    );

  $rewrite = array(
    'slug'                => 'with-users-info',
    'with_front'          => true,
    'pages'               => true,
    'feeds'               => true,
    );

  $args = array(
    'label'               => __( 'with-users-info', 'text_domain' ),
    'description'         => __( 'Información del autor', 'text_domain' ),
    'labels'              => $labels,
    'supports'            => array( 'title', 'thumbnail', 'excerpt'),
    'taxonomies'          => array(),
    'hierarchical'        => false,
    'public'              => true,
    'show_ui'             => true,
    'show_in_menu'        => true,
    'show_in_nav_menus'   => true,
    'show_in_admin_bar'   => true,
    'menu_position'       => 7,
    'menu_icon'           => 'dashicons-businessman',
    'can_export'          => true,
    'has_archive'         => 'with-users-info',
    'exclude_from_search' => false,
    'query_var'           => 'with-users-info',
    'rewrite'             => $rewrite,
    'capability_type'     => 'post',
    // 'capability_type'     => ['with_user_information', 'with_user_informations'],
  );

  register_post_type('with-users-info', $args);
}

add_action('init', 'rtb_custom_post_type_with_users_information', 0);
