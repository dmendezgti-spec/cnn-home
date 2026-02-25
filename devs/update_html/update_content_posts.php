<?php
// Incluye el archivo de carga de WordPress para acceder a las funciones nativas
include __DIR__ . "/../../wp-load.php";

wp_set_current_user(1);//EL ADMIN

$image_url  = get_option('dashboard_static_html_url_image', '');

// var_dump($image_url); die();

// Establecer el mes y año a filtrar (Valores por defecto)
$month = '07'; // Mes (formato de dos dígitos)
$year = '2024'; // Año

// Estable valores dependiendo el metodo de ejecucion
if (isset($argv) && is_array($argv)) {
    //Argumentos pasados por linea de comandos
    $year  = !empty(intval($argv[1])) ? intval($argv[1]) : null;
    $month = !empty(intval($argv[2])) ? intval($argv[2]) : null;
}
elseif(isset($_GET["year"]) && isset($_GET["month"])){
    $year  = !empty($_GET["year"]) ? $_GET["year"] : null;
    $month = !empty($_GET["month"]) ? $_GET["month"] : null;
}

// Consultar los posts del mes y año especificados usando WP_Query
$args = array(
    // 'p'             => 254275,
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'date_query'     => array(),
    'posts_per_page' => -1, // Obtener todos los posts
);

if($year){
    $args['date_query']['year'] = $year;
}

if($month){
    $args['date_query']['month'] = $month;
}

$posts = get_posts($args);

// var_dump($posts); die();

$total  = count($posts);
$avance = 1;
$procesados = 0;
$last_percentaje = null;

// var_dump($total); die();

// Función para modificar la URL de las imágenes en el contenido
function modificar_img_urls($content, $image_url) {
    return preg_replace(
        '/(<img [^>]*src=")https:\/\/www\.radioagricultura\.cl\/wp-content\/uploads\//',
        '$1' . $image_url . '/',
        $content
    );
}

// Iterar sobre los posts y actualizar el contenido
foreach ($posts as $post) {
    $post_content = $post->post_content;

    // Modificar el contenido si hay imágenes que reemplazar
    $post_content_modificado = modificar_img_urls($post_content, $image_url);
    // var_dump($post_content_modificado); die();

    // Solo actualizar si hubo cambios en el contenido
    if ($post_content !== $post_content_modificado) {
        // Crear un array con los datos del post actualizado
        $updated_post = array(
            'ID'           => $post->ID,
            'post_content' => $post_content_modificado
        );

        // Actualizar el post usando la función nativa de WordPress
        wp_update_post($updated_post);

        // echo "Post con ID {$post->ID} actualizado correctamente.<br>";
        
    }

    $procesados++;

    //SOLO LINEA DE COMANDOS, PARA TENER UNA IDEA DEL AVANCE DE EJECUCION
    if (php_sapi_name() == 'cli') {
        $percentaje = intdiv($avance*100,$total);
    
        if($last_percentaje!=$percentaje){

            //PARA LIMPIAR LA CONSOLA DE LOS TEXTOS ANTERIORES
            echo chr(27).chr(91).'H'.chr(27).chr(91).'J';   //^[H^[J  

            echo "\n Avance {$year}/{$month} : ".$percentaje."% - {$procesados} notas de {$total}";

            $last_percentaje = $percentaje;
        }

        //echo $post_id."\n";

        if($avance==$total){
            echo "\n";
        }

        $avance++;
    }
}

// Restaurar el objeto global $post
wp_reset_postdata();

?>
