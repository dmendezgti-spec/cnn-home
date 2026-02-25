<?php

add_action('init', 'avisos_register_post_type');



function avisos_register_post_type() {

    register_post_type('eldinamo_avisos', array(

        'labels' => array(

            'name' => 'Avisos legales',

            'singular_name' => 'Aviso',

            'add_new' => 'Agregar aviso',

                  'add_new_item' => 'Nuevo aviso',

            'edit_item' => 'Editar aviso',

            'new_item' => 'Nuevo aviso',

            'view_item' => 'Ver aviso',

            'search_items' => 'Buscar avisos',

            'not_found' => 'No se encuentra',

            'not_found_in_trash' => 'No found in Trash'

        ),

        'public' => true,

        'capability_type' => 'post',

        'hierarchical' => false,

        'has_archive' => true,

        'rewrite' => array('slug' => 'avisos-legales'),

        'show_in_rest' => true, // Habilitar el editor de bloques (Gutenberg)

        'query_var' => true,

        'show_in_menu' => true,

        'description' => '',

        'menu_position' => 9,

        'supports' => array(

            'title',

            'editor',

            'excerpt',

            'custom-fields',

            'thumbnail',

            'author'

        ),

        'taxonomies' => array('seccion-avisos','tags-avisos')

    ));

}

add_action( 'init', 'create_avisos_taxonomies', 0 );

function create_avisos_taxonomies(){

  $labels = array(

    'name' => _x( 'Categorias Avisos Legales', 'taxonomy general name' ),

    'singular_name' => _x( 'Categoria Avisos Legales', 'taxonomy singular name' ),

    'search_items' =>  __( 'Buscar Categoria' ),

    'all_items' => __( 'Todas' ),

    'parent_item' => __( 'Categoria madre' ),

    'parent_item_colon' => __( 'Categoria madre:' ),

    'edit_item' => __( 'Editar' ), 

    'update_item' => __( 'Actualizar' ),

    'add_new_item' => __( 'Nueva' ),

    'new_item_name' => __( 'Nueva categoria nombre' ),

    'menu_name' => __( 'Categorias de avisos legales' ),

  );    



  register_taxonomy('seccion-avisos',array('eldinamo_avisos'), array(

    'hierarchical' => true,

    'labels' => $labels,

    'show_ui' => true,

    'query_var' => true,

    'rewrite' => array( 'slug' => 'seccion-avisos' ),

  ));

}

function registrar_taxonomia_tags_avisos() {
  $args = array(
      'hierarchical' => false, // Cambiado a false para etiquetas no jerárquicas
      'labels' => array(
          'name' => 'Etiquetas Avisos Legales',
          'singular_name' => 'Etiquetas Avisos Legales',
      ),
      'show_ui' => true,
      'show_admin_column' => true,
      'query_var' => true,
      'rewrite' => array( 'slug' => 'tags-avisos' ),
  );
  register_taxonomy( 'tags-avisos', 'eldinamo_avisos', $args );
}
add_action( 'init', 'registrar_taxonomia_tags_avisos' );


?>