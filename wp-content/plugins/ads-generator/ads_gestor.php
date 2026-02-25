<?php
/*
Plugin Name: Gestor de Ads.txt
Description: Permite ver y editar el archivo ads.txt desde el administrador de WordPress.
Version: 1.0
Author: Digitalproserver
*/

if (!defined('ABSPATH')) exit; // Evitar acceso directo

class GestorAdsTxt {

    private $ruta_ads;

    public function __construct() {
        // Definir ruta del archivo ads.txt (en la raíz de WP)
        $this->ruta_ads = ABSPATH . 'static/ads.txt';

        // Crear menú en el administrador
        add_action('admin_menu', [$this, 'crear_menu']);
    }

    public function crear_menu() {
        add_menu_page(
            'Gestor Ads.txt',
            'Ads.txt',
            // 'edit_posts',
            'manage_options',
            'gestor-ads-txt',
            [$this, 'pagina_configuracion'],
            'dashicons-media-text',
            80
        );
    }

    public function pagina_configuracion() {
        // Guardar cambios si el formulario fue enviado
        if (isset($_POST['guardar_ads_txt']) && check_admin_referer('guardar_ads_txt_nonce')) {
            $contenido = sanitize_textarea_field($_POST['contenido_ads']);
            file_put_contents($this->ruta_ads, $contenido);
            echo '<div class="updated"><p>Archivo ads.txt actualizado correctamente.</p></div>';
        }

        // Cargar contenido actual del archivo ads.txt
        $contenido_actual = '';
        if (file_exists($this->ruta_ads)) {
            $contenido_actual = file_get_contents($this->ruta_ads);
        }

        ?>
        <div class="wrap">
            <h1>Editar Ads.txt</h1>
            <form method="post">
                <?php wp_nonce_field('guardar_ads_txt_nonce'); ?>
                <textarea name="contenido_ads" rows="35" style="width:100%;"><?php echo esc_textarea($contenido_actual); ?></textarea>
                <p><input type="submit" name="guardar_ads_txt" class="button-primary" value="Guardar cambios"></p>
            </form>
        </div>
        <?php
    }
}

new GestorAdsTxt();
