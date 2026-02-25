<?php

function categoria_concurso_taxonomy() {

	$labels = array(
        'name'              => _x( 'Concursos', 'taxonomy general name', 'textdomain' ),
        'singular_name'     => _x( 'Concurso', 'taxonomy singular name', 'textdomain' ),
        'search_items'      => __( 'Buscar Concurso', 'textdomain' ),
        'all_items'         => __( 'Todos los Concursos', 'textdomain' ),
        'edit_item'         => __( 'Editar Concurso', 'textdomain' ),
        'update_item'       => __( 'Actualizar Concurso', 'textdomain' ),
        'add_new_item'      => __( 'Agregar Concurso', 'textdomain' ),
        'new_item_name'     => __( 'Nuevo Concurso', 'textdomain' ),
        'menu_name'         => __( 'Concursos', 'textdomain' ),
    );

    register_taxonomy(
        'categoria_concurso',  // The name of the taxonomy. Name should be in slug form (must not contain capital letters or spaces).
        'participante',        // post type name
        array(
            'hierarchical' => true,
			'labels'       => $labels,
            'query_var' => false,
            'rewrite' => array(
                'slug' => 'categoria-concurso',    // This controls the base slug that will display before each term
                'with_front' => false  // Don't display the category base before
            ),
            'show_admin_column' => true
        )
    );
}
add_action( 'init', 'categoria_concurso_taxonomy');


// Agregar campos personalizados al formulario de edición de términos
function agregar_campos_categoria_concurso($term) {
    // Obtener los valores almacenados para los campos
    $fecha_inicio = get_term_meta($term->term_id, '_fecha_inicio', true);
    $fecha_termino = get_term_meta($term->term_id, '_fecha_termino', true);
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="fecha_inicio"><?php _e('Fecha de Inicio', 'textdomain'); ?></label>
        </th>
        <td>
            <input type="date" name="_fecha_inicio" id="fecha_inicio" value="<?php echo esc_attr($fecha_inicio); ?>" />
            <p class="description"><?php _e('Define la fecha de inicio para este concurso.', 'textdomain'); ?></p>
        </td>
    </tr>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="fecha_termino"><?php _e('Fecha de Término', 'textdomain'); ?></label>
        </th>
        <td>
            <input type="date" name="_fecha_termino" id="fecha_termino" value="<?php echo esc_attr($fecha_termino); ?>" />
            <p class="description"><?php _e('Define la fecha de término para este concurso.', 'textdomain'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('categoria_concurso_edit_form_fields', 'agregar_campos_categoria_concurso');

// Guardar los valores de los campos personalizados
function guardar_campos_categoria_concurso($term_id) {
    if (isset($_POST['_fecha_inicio'])) {
        update_term_meta($term_id, '_fecha_inicio', sanitize_text_field($_POST['_fecha_inicio']));
    }
    if (isset($_POST['_fecha_termino'])) {
        update_term_meta($term_id, '_fecha_termino', sanitize_text_field($_POST['_fecha_termino']));
    }
}
add_action('edited_categoria_concurso', 'guardar_campos_categoria_concurso');
