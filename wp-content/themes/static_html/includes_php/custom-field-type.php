<?php 

if( ! class_exists('ACF_Field_Programacion_Nombre_Senal') ) :

class ACF_Field_Programacion_Nombre_Senal extends acf_field {
    
    function __construct($settings) {
        $this->name = 'programacion_nombre_senal';
        $this->label = __('Programación Nombre Señal', 'acf');
        $this->category = 'choice';
        $this->defaults = array();
        $this->settings = $settings;
        parent::__construct();
    }
    
    function render_field($field) {

        // Obtener la configuración de programación desde las opciones
        $programaciones = get_field('configuracion_programacion', 'options');

        if ($programaciones) {
            echo '<select name="' . esc_attr($field['name']) . '">';
            echo '<option value="Sin Señal Definida">Sin Señal Definida</option>';
            foreach ($programaciones as $programacion) {
                $nombre_senal = $programacion['nombre_senal'];
                if ($nombre_senal && $programacion['activar_bloque']) {
                    $selected = selected($field['value'], $nombre_senal, false);
                    echo '<option value="' . esc_attr($nombre_senal) . '"' . $selected . '>' . esc_html($nombre_senal) . '</option>';
                }
            }
            echo '</select>';
        }
    }

    function render_field_settings($field) {
        // No necesitamos opciones adicionales en este caso
    }

    function input_admin_enqueue_scripts() {
        // Añadir cualquier script o estilo necesario
    }
}

// Inicializar el nuevo campo
new ACF_Field_Programacion_Nombre_Senal(array());

endif; // class_exists check

?>
