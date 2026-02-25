<?php
/*
Plugin Name: Programación Plugin
Description: Plugin para agregar una página de configuración de Programación, REQUIERE DE ACF.
Version: 1.0
Author: Alexander Martinez
*/



// Función para cargar e importar los campos ACF desde un archivo .json
function programacion_acf_import() {
    // Verificar si ACF está activo
    if (function_exists('acf_import_field_group')) {
        // Ruta al archivo .json
        $json_file = plugin_dir_path(__FILE__) . '/acf-programacion.json';

        // Verificar si el archivo existe
        if (file_exists($json_file)) {
            // Leer el contenido del archivo .json
            $json_data = file_get_contents($json_file);

            // Decodificar el JSON a un array
            $field_groups = json_decode($json_data, true);

            // Importar cada grupo de campos
            foreach ($field_groups as $field_group) {
                acf_import_field_group($field_group);
            }
        }
    }
}

// Hook para importar los campos ACF al activar el plugin
register_activation_hook(__FILE__, 'programacion_acf_import');



// Añadir un nuevo tipo de regla de ubicación en ACF
add_filter('acf/location/rule_types', 'my_acf_rule_type');
function my_acf_rule_type($choices) {
    // Añadir una opción 'Programación Page' en el grupo 'Forms'
    $choices['Forms']['programacion_page'] = 'Programación Page';
    return $choices;
}



// Añadir valores específicos para la nueva regla de ubicación
add_filter('acf/location/rule_values/programacion_page', 'my_acf_rule_values_programacion_page');
function my_acf_rule_values_programacion_page($choices) {
    // Añadir una opción 'Programación' para la regla 'programacion_page'
    $choices['programacion'] = 'Programación';
    return $choices;
}



// Definir la lógica para hacer coincidir la nueva regla de ubicación
add_filter('acf/location/rule_match/programacion_page', 'my_acf_rule_match_programacion_page', 10, 3);
function my_acf_rule_match_programacion_page($match, $rule, $options) {
    // Comprobar si el parámetro 'page' en la URL es 'programacion'
    if (isset($_GET['page']) && $_GET['page'] == 'programacion') {
        // Si coincide, establecer $match a true
        $match = true;
    } else {
        // Si no coincide, establecer $match a false
        $match = false;
    }
    return $match;
}



// Crear el menú de administración
function programacion_menu() {
    // Añadir una página al menú de administración
    add_menu_page(
        'Programación',        // Título de la página
        'Programación',        // Título del menú
        'manage_options',      // Capacidad requerida para acceder a esta página
        'programacion',        // Slug (identificador único) de la página del menú
        'programacion_page',   // Función que mostrará el contenido de la página
        'dashicons-welcome-widgets-menus', // Icono del menú
        6                      // Posición en el menú
    );
}

// Añadir la acción para registrar el menú de administración cuando WordPress cargue
add_action('admin_menu', 'programacion_menu');



// Mostrar los campos ACF en la página personalizada
function programacion_page() {
    // Comprobar si la función acf_form_head() existe y llamarla si es así
    if (function_exists('acf_form_head')) {
        acf_form_head();
    }

    ?>
    
    <div class="wrap">
        <h1>Configuración de Programación</h1>
        <div id="response-message"></div> <!-- Div para mostrar mensajes de respuesta -->
        <form id="programacion-form">
            <?php
            // Comprobar si la función acf_form() existe y llamarla si es así
            if (function_exists('acf_form')) {
                acf_form(array(
                    'post_id' => 'options', // Utilizar 'options' para guardar los datos en la página de opciones
                    'field_groups' => array('group_668459772ffc9'), // ID del grupo de campos de ACF
                    'html_submit_button' => '<input type="submit" class="button button-primary" value="Actualizar" />' // Personalizar el botón de envío
                ));
            }
            ?>
        </form>
        <div id="response-message"></div> <!-- Div para mostrar mensajes de respuesta -->
    </div>
    <?php
}



// Función para inicializar la configuración de opciones de programación
function programacion_settings_init() {
    // Registrar la opción 'activa' en el grupo de opciones 'programacion_options_group'
    register_setting('programacion_options_group', 'activa');
    
    // Registrar la opción 'configuracion_programacion' en el grupo de opciones 'programacion_options_group'
    register_setting('programacion_options_group', 'configuracion_programacion');
}

// Añadir la acción para inicializar la configuración de opciones cuando se cargue el área de administración
add_action('admin_init', 'programacion_settings_init');



// Función para manejar la solicitud AJAX de guardar configuración
function programacion_ajax_save() {
    // Verificar nonce para seguridad
    check_ajax_referer('programacion_nonce', 'security');

    // Comprobar si la función acf_save_post() de ACF existe
    if (function_exists('acf_save_post')) {
        // Guardar los datos en las opciones usando 'options' como post_id
        acf_save_post('options');
        // Enviar una respuesta JSON de éxito si se guarda correctamente
        wp_send_json_success('Configuración guardada correctamente.');
    } else {
        // Enviar una respuesta JSON de error si no se puede guardar
        wp_send_json_error('Error al guardar la configuración.');
    }
}

// Añadir la acción para manejar la solicitud AJAX 'wp_ajax_programacion_save'
add_action('wp_ajax_programacion_save', 'programacion_ajax_save');



// Función para encolar los scripts necesarios
function programacion_enqueue_scripts() {
    // Encolar el script 'programacion-script'
    wp_enqueue_script(
        'programacion-script', // Nombre único para el script
        plugins_url('/programacion-script.js', __FILE__), // URL del script
        array('jquery'), // Dependencias (en este caso, jQuery)
        null, // Versión del script (null para que WordPress la gestione automáticamente)
        true // Cargar el script en el pie de página (true) o en la cabecera (false)
    );

    // Localizar objetos para el script 'programacion-script'
    wp_localize_script(
        'programacion-script', // Nombre del script al que se va a localizar
        'programacion_ajax_object', // Nombre del objeto JavaScript
        array(
            'ajax_url' => admin_url('admin-ajax.php'), // URL del archivo admin-ajax.php para las solicitudes AJAX
            'nonce' => wp_create_nonce('programacion_nonce') // Crear un nonce para seguridad
        )
    );
}

// Añadir la acción para encolar los scripts en el área de administración
add_action('admin_enqueue_scripts', 'programacion_enqueue_scripts');

?>
