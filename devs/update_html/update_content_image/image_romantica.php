<?php
// die();
include __DIR__."/../../../_includes/multisite_config_server.php";//SOLO EN MULTISITE (SE DEBE CARGAR ANTES QUE LAS FUNCIONES DE WORDPRESS)
include __DIR__."/../../../wp-load.php";
@ini_set("memory_limit","512M");
@ini_set('max_execution_time', 1800);

$id_blog = 3; // EN CASO DE SER UN MULTISITIO, ACTUALIZAMOS EN EL BLOG ESPECIFICO
switch_to_blog( $id_blog ); // CAMBIA DE BLOG AL INDICADO (EN CASO DE SER UN MULTISITIO, ACTUALIZAMOS EN EL BLOG ESPECIFICO)

die('die');


$root_path     = ABSPATH;
$arr_post_type = dpsDsh_getPostTypes();


if ( isset($argv[1]) && isset($argv[2]) ) {
    //Argumentos pasados por linea de comandos
    $anio = intval($argv[1]);
    $mes  = intval($argv[2]);

    $args = array(
        'posts_per_page' => -1,
        'orderby'        => 'post_date',
        'order'          => 'ASC',
        'post_type'      =>  $arr_post_type,
        'post_status'    => 'publish',
        'year'           => $anio,
        'monthnum'       => $mes
    );
}
else{
    $args = array(
        'posts_per_page' => -1,
        'orderby'        => 'post_date',
        'order'          => 'ASC',
        'post_type'      =>  $arr_post_type,
        'post_status'    => 'publish',
        'year'           => 2020,
        'monthnum'       => 11
    );
}

$query = new WP_Query( $args );
$posts = $query->posts;
wp_reset_postdata();

$ultima_procesada = '';
$total_agregadas  = 0;

foreach($posts as $post){

    $htmlDom = new DOMDocument;
 
    //Load the HTML string into our DOMDocument object.
    @$htmlDom->loadHTML($post->post_content);
    
    //Extract all img elements / tags from the HTML.
    $imageTags       = $htmlDom->getElementsByTagName('img');
    //Create an array to add extracted images to.
    $extractedImages = array();
    
    //Loop through the image tags that DOMDocument found.
    foreach($imageTags as $imageTag){
    
        //Get the src attribute of the image.
        $imgSrc = $imageTag->getAttribute('src');

        if (preg_match('/[0-9]+x[0-9]+/', $imgSrc, $match) == 1) {
            
            $dimensions           = explode("x", $match[0]);
            $width                = $dimensions[0];
            $height               = $dimensions[1];

            $full_size_image_path = str_replace("-".$match[0],'',$imgSrc);
            $parts_url            = parse_url($full_size_image_path);
            $file_path            = $root_path.$parts_url['path'];
            $parts_url_new        = parse_url($imgSrc);
            $new_file_path        = $root_path.$parts_url_new['path'];
            
            if( strpos($parts_url['host'],'romantica.cl')!==false || strpos($parts_url['host'],'cms.megamediaradios.fm')!==false && $parts_url['path']!==$parts_url_new['path'] ){

                $file_path     = str_replace(['//','/romantica/wp-content/uploads/'], ['/','/wp-content/uploads/'], $file_path);
                $new_file_path = str_replace(['//','/romantica/wp-content/uploads/'], ['/','/wp-content/uploads/'], $new_file_path);
                echo "--> ".$post->ID." - ".$width." - ".$height."\n";
                echo 'Img content: '.$imgSrc."\n";
                echo 'Path full: '.$file_path."\n";
                echo 'nuevo path: '.$new_file_path."\n";
                echo 'relative path full: '.$parts_url['path']."\n";
                echo 'relative nuevo path: '.$parts_url_new['path']."\n";

                $image = wp_get_image_editor($file_path);
                if ( ! is_wp_error( $image ) && !file_exists($new_file_path) ) {
                    
                    $image->resize( $width,$height, true );
                    $image->save($new_file_path);
                    $total_agregadas++;
                }
                else{
                    echo "error";
                    //var_dump(array($imgSrc));
                }

                echo "\n\n";

            }

        }

    }
}

echo "Total Agregadas : ".$total_agregadas;
echo "\n";





