<?php

/*
Plugin Name: Holos Admin Pages
Description: Custom Post Type para secciones administrables, además de ajustes basicos para su uso en ACF
Version: 0.1
Author: DPS
*/

// Hook para registrar el Custom Post Type
add_action('init', 'registrar_cpt_administrativo');
function registrar_cpt_administrativo() {

    $labels = array(

        'name'               => 'Secciones Administrables',
        'singular_name'      => 'Sección Administrable',
        'menu_name'          => 'Secciones Administrables',
        'name_admin_bar'     => 'Sección Administrable',
        'add_new'            => 'Agregar Nueva',
        'add_new_item'       => 'Agregar Nueva Sección Administrable',
        'new_item'           => 'Nueva Sección Administrable',
        'edit_item'          => 'Editar Sección Administrable',
        'view_item'          => 'Ver Sección Administrable',
        'all_items'          => 'Todos las Secciones Administrables',
        'search_items'       => 'Buscar Secciones Administrables',
        'not_found'          => 'No se encontraron',
        'not_found_in_trash' => 'No se encontraron en la papelera'

    );
    $args = array(

        'labels'             => $labels,
        'public'             => false,  // No visible en front-end
        'show_ui'            => true,   // Visible en admin
        'show_in_menu'       => true,
        'capability_type'    => 'post',
        'hierarchical'       => false,
        'supports'           => array('title'), // Solo título
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-admin-post', // Icono del menú
        'show_in_rest'       => false,   // Para Gutenberg / REST API
        'exclude_from_search'=> true,
    );
    register_post_type('adm-sections', $args);
}

if( ! defined( 'ABSPATH' ) ) exit;
if ( ! class_exists( 'ACF_Location' ) ) exit; 

class My_ACF_Location_Administrable_Sections extends ACF_Location {

    public function initialize() {

        $this->name = 'adm-sections';
        $this->label = __( "Sección Administrable", 'acf' );
        $this->category = 'post';       // Se muestra dentro de "Post" en ACF
        $this->object_type = 'post';    // Tipo de objeto edit screen

    }

    // Obtener los valores disponibles (posts del CPT)
    public function get_values( $rule ) {

        $choices = array();
        $posts = get_posts(array(

            'post_type' => 'adm-sections',
            'posts_per_page' => -1,
            'orderby' => 'title',
            'order' => 'ASC',
        ));
        if( $posts ) {

            foreach( $posts as $post ) {
                $choices[ $post->ID ] = $post->post_title;
            }

        }

        return $choices;
    }

    // Comprobar si el post actual coincide con la regla
    public function match( $rule, $screen, $field_group ) {

        // Revisar si existe el post_id en la pantalla
        if( isset($screen['post_id']) ) {
            $post_id = $screen['post_id'];
        } else {
            return false;
        }

        $post = get_post( $post_id );
        if( !$post ) {
            return false;
        }

        // Solo coincidir si el post es del CPT "administrativo"
        if( $post->post_type !== 'adm-sections' ) {
            return false;
        }

        // Comparar ID del post con el valor de la regla
        $result = ( $post->ID == $rule['value'] );

        // Tomar en cuenta el operador
        if( $rule['operator'] == '!=' ) {
            return !$result;
        }

        return $result;
    }

}

// Registrar la clase como ubicación ACF

add_action('acf/init', function() {

    if( function_exists('acf_register_location_type') ) {
        acf_register_location_type( 'My_ACF_Location_Administrable_Sections' );
    }

});

function ordenar_cpt_por_titulo( $query ) {

    // Verifica si estamos en el área de administración y si es la consulta principal

    if ( ! is_admin() || ! $query->is_main_query() ) {
        return;
    }

    // Obtiene el tipo de contenido actual
    $pantalla = get_current_screen();

    if ( ! is_object( $pantalla ) ) {
        return;
    }

    // Reemplaza 'adm-sections' por el slug de tu CPT
    if ( 'adm-sections' === $pantalla->post_type ) {
        $query->set( 'orderby', 'title' );
        $query->set( 'order', 'ASC' );
    }

}

add_action( 'pre_get_posts', 'ordenar_cpt_por_titulo' );

add_action('acf/input/admin_footer', function() {

    global $post, $current_user;
    wp_get_current_user();

    if (!$post) return;

    if ($post->post_type !== 'adm-sections') {
        return;
    }

    // Pasamos el username al JS
    // $username = $current_user->user_login;
?>

<script type="text/javascript">

(function($){

    if (typeof acf === 'undefined') return;
    /**
    * Cuando cambia el campo "titulo" dentro de un bloque
    */

    acf.addAction('input', function($el){

        // Verificamos si el cambio ocurrió en un campo con data-name="titulo"
        const $field = $el.closest('.acf-field[data-name="titulo"]');

        if (!$field.length) return;

        // Obtenemos el valor del input
        const title = $field.find('input').val().trim() || 'Sin título';

        // Buscamos el contenedor .acf-row (la fila del repeater)
        const $row = $field.closest('.acf-row');

        if (!$row.length) return;

        // Encontramos el título del acordeón dentro de esa fila
        const $accordionTitle = $row.find('.acf-accordion-title:first');
        if ($accordionTitle.length) {
            $accordionTitle.text('Bloque: ' + title);
        }

    });
    /**

    * Al cargar o agregar nuevas filas del repeater,
    * sincronizamos los labels del acordeón con el valor actual del campo título.

    */

  function actualizarLabels($container) {

    $container.find('.acf-row').each(function(){

        const $row = $(this);
        
        const $statusBlock = $row.find('.acf-field[data-name="activar"] input[checked="checked"]');
        const status = $statusBlock.val() == 1 ? '' : ' (Desactivado)';
        const $blockType = $row.find('.acf-field[data-name="diseno_del_bloque"] option[selected="selected"]');
        var title = '';

        /*
        if($blockType.val() == 'publicidad' ){
        title = 'Publicidad';
        }else{
        const $titleField = $row.find('.acf-field[data-name="titulo"] input');
        title = $titleField.val().trim() || 'Sin título';
        }
        */

        if($blockType.val() == 'publicidad' ){
            title = 'Publicidad';
        }else{
            const $titleField = $row.find('.acf-field[data-name="titulo"] input');
            title = $titleField.val().trim() || 'Sin título';
            if($blockType.val() == 'anidado' ){
            title += ' (ANIDADO)'
            }
        }

        const $accordionTitle = $row.find('.acf-accordion-title:first');

        if ($accordionTitle.length) {
            $accordionTitle.find('label').text('Bloque: ' + title + status).attr('style', 'font-weight: bold;');
        }

    });
  }

  // Inicial al cargar la página
  acf.addAction('ready', function($el){
    actualizarLabels($(document));
  });

  // Cuando se agrega una nueva fila
  acf.addAction('append', function($el){
    actualizarLabels($el);
  });

})(jQuery);
</script>

<?php

});