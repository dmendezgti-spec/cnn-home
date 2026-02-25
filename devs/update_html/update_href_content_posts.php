<?php
// Incluye el archivo de carga de WordPress para acceder a las funciones nativas
include __DIR__ . "/../../wp-load.php";

wp_set_current_user(1); // El usuario admin

$site_url = get_option('dashboard_static_html_url_front', '');

// Instancia global de $wpdb
global $wpdb;

// Nombre de la tabla (incluyendo el prefijo)
$table_name = 'redirects_post';

// Establecer mes y año a filtrar (valores por defecto)
$month = '08'; // Mes (formato de dos dígitos)
$year = '2024'; // Año

// var_dump($year.' / '.$month); die();

// Establecer valores dependiendo del método de ejecución
if (isset($argv) && is_array($argv)) {
    // Argumentos pasados por línea de comandos
    $year  = !empty(intval($argv[1])) ? intval($argv[1]) : null;
    $month = !empty(intval($argv[2])) ? intval($argv[2]) : null;
} elseif (isset($_GET["year"]) && isset($_GET["month"])) {
    $year  = !empty($_GET["year"]) ? $_GET["year"] : null;
    $month = !empty($_GET["month"]) ? $_GET["month"] : null;
}

// var_dump($year.' / '.$month); die();

// Consultar los posts del mes y año especificados usando WP_Query
$args = array(
    // 'p'             => 254334,
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'date_query'     => array(),
    'posts_per_page' => -1, // Obtener todos los posts
);

if ($year) {
    $args['date_query']['year'] = $year;
}

if ($month) {
    $args['date_query']['month'] = $month;
}

// var_dump($args); die();

$posts = get_posts($args);

$total  = count($posts);
$avance = 1;
$procesados = 0;
$last_percentaje = null;

// var_dump($total); die();

// Función para modificar la URL de los enlaces del contenido
function modificar_href_urls($content, $site_url, $table_name, $wpdb) {
    // var_dump($table_name); die();
    // Detectar enlaces que comiencen con 'https://www.radioagricultura.cl'
    return preg_replace_callback(
        '/https:\/\/www\.radioagricultura\.cl([^\s"]+)/', 
        function($matches) use ($site_url, $table_name, $wpdb) {
            // Obtener el slug de la URL
            $old_slug = $matches[1]; // El slug es la parte capturada en $matches[1]

            // Buscar el nuevo URL en la tabla de redirecciones
            $new_url_row = $wpdb->get_row(
                $wpdb->prepare("SELECT new_url FROM $table_name WHERE old_url = %s", $old_slug),
                ARRAY_A
            );
            
            if ($new_url_row && !empty($new_url_row['new_url'])) {
                $new_url = $site_url . $new_url_row['new_url']; // Generar la nueva URL
                return $new_url; // Reemplazar la URL vieja por la nueva
            }

            // Si no se encuentra una nueva URL, devolver la URL original
            return $matches[0];
        }, 
        $content
    );
}

// Iterar sobre los posts y actualizar el contenido
foreach ($posts as $post) {
    $post_content = $post->post_content;

    // Modificar el contenido
    $post_content_modificado = modificar_href_urls($post_content, $site_url, $table_name, $wpdb);

    // Solo actualizar si hubo cambios en el contenido
    if ($post_content !== $post_content_modificado) {
        // Crear un array con los datos del post actualizado
        $updated_post = array(
            'ID'           => $post->ID,
            'post_content' => $post_content_modificado
        );

        // Actualizar el post usando la función nativa de WordPress
        wp_update_post($updated_post);
    }

    $procesados++;

    // Mostrar avance en CLI
    // if (php_sapi_name() == 'cli') {
    //     $percentaje = intdiv($avance * 100, $total);

    //     if ($last_percentaje != $percentaje) {
    //         echo chr(27).chr(91).'H'.chr(27).chr(91).'J'; // Limpiar consola
    //         echo "\n Avance {$year}/{$month} : ".$percentaje."% - {$procesados} notas de {$total}";
    //         $last_percentaje = $percentaje;
    //     }

    //     if ($avance == $total) {
    //         echo "\n";
    //     }

    //     $avance++;
    // }

    //****************************************************************************
    // CREAMOS CONTENIDO HTML (ENVIAMOS DIRECTO A LA FUNCION DEL PLUGIN PARA CREAR EL HTML)
    // dashboard_static_html_save_post($post_id, $post_import, $update_posts);
    echo $year."/".$month." Van ".($procesados)." estaticos actualizados de un total de ".$total."\n";
    // if($key>0 && $key%500===0)
    //     sleep(4);

    //****************************************************************************
}

// Restaurar el objeto global $post
wp_reset_postdata();
