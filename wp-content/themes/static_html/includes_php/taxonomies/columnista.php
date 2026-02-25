<?php

add_action( 'init', 'create_columnista_taxonomies', 0 );
function create_columnista_taxonomies(){

  $labels = array(

    'name' => _x( 'Columnista', 'taxonomy general name' ),

    'singular_name' => _x( 'Columnista', 'taxonomy singular name' ),

    'search_items' =>  __( 'Buscar Columnista' ),

    'all_items' => __( 'Todos los Columnistas' ),

    // 'parent_item' => __( 'Columnista madre' ),

    // 'parent_item_colon' => __( 'Columnista madre:' ),

    'edit_item' => __( 'Editar Columnista' ), 

    'update_item' => __( 'Actualizar Columnista' ),

    'add_new_item' => __( 'Agregar Columnista' ),

    'new_item_name' => __( 'Nuevo Columnista' ),

    'menu_name' => __( 'Columnistas' ),

  );    



  register_taxonomy(
    
    'columnista',

    array('post'), 
    
    array(

      'hierarchical' => true,

      'labels' => $labels,

      'query_var' => true,

      'public' => true, // slug accesible por URL

      'show_ui' => true,

      'show_in_rest' => true,      // Habilitar para el editor de bloques (Gutenberg)

      'rewrite' => array( 
                          'slug' => 'columnista',
                          'with_front' => true
                        ),
    )
  );

}

add_action( 'enqueue_block_editor_assets', 'disable_add_new_columnista_button' );
function disable_add_new_columnista_button() {
    ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new MutationObserver(function() {
                const addButton = document.querySelector('.editor-post-taxonomies__hierarchical-terms-add');
                
                if (addButton) {
                    addButton.style.display = 'none';
                }
            });

            // Iniciar el observador en el cuerpo del documento
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
    <?php
}


add_filter('wpseo_meta_author', 'override_yoast_author_with_columnista');
function override_yoast_author_with_columnista($author) {
    if (is_singular('post')) {
        global $post;

        // Obtén el término de la taxonomía 'columnista'
        $terms = wp_get_post_terms($post->ID, 'columnista');

        if (!is_wp_error($terms) && !empty($terms)) {
            // Devuelve el nombre del columnista
            return $terms[0]->name;
        }
    }

    return $author; // Devuelve el autor original si no aplica
}

add_filter('wpseo_schema_person', 'override_yoast_schema_author_with_columnista', 10, 2);
function override_yoast_schema_author_with_columnista($data, $context) {
    if (is_singular('post')) {
        global $post;

        // Obtén el término de la taxonomía 'columnista'
        $terms = wp_get_post_terms($post->ID, 'columnista');

        if (!is_wp_error($terms) && !empty($terms)) {
            // Sobrescribe el nombre del autor en el Schema
            $data['name'] = $terms[0]->name;
        }
    }

    return $data;
}

// Reescribe los datos estructurados.
add_filter('wpseo_schema_graph', function ($data) {
    if (is_single()) {
        global $post;

        // Obtén los términos de la taxonomía 'columnista'.
        $terms = wp_get_post_terms($post->ID, 'columnista');

        // Verifica si el post pertenece a la categoría 'Opinión'.
        if (has_category('opinion', $post->ID) && !empty($terms)) {

            $avatar_autor 		= get_field('_columnista_foto', 'columnista_'.$terms[0]->term_id); 
			$avatar_autor 		= wp_get_attachment_image_src($avatar_autor,'large');

            foreach ($data as $key => $entry) {
                if (isset($entry['@type']) && $entry['@type'] === 'NewsArticle') {
                    $data[$key]['author']['name'] = $terms[0]->name;
                }

                if (isset($entry['@type']) && $entry['@type'] === 'Person') {
                    $data[$key]['url'] = home_url('/columnista/' . sanitize_title($terms[0]->name) . '/');
                    $data[$key]['image']['url'] = $avatar_autor[0];
                    $data[$key]['image']['contentUrl'] = $avatar_autor[0];
                    $data[$key]['image']['caption'] = $terms[0]->name;
                    unset($data[$key]['sameAs']);
                }
            }
        }
    }

    return $data;
});


?>