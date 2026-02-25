<?php
/** Template Name:  API APP */

// include __DIR__."/../wp-load.php";

global $wpdb; 

$site_url        = get_option('dashboard_static_html_url_front', '');
$image_url       = get_option('dashboard_static_html_url_image', '');

global  $site_url, $image_url, $search_url;


if($_GET['action'] == 'podcastlist'){

    $arreglo = array();

    $child_categories = get_categories(array(
        'parent'     => 5,
        'hide_empty' => false,
    ));

    if ($child_categories) {
        foreach ($child_categories as $category) {

            // Obtener los campos personalizados de ACF para la categoría
            $extra_categoria = get_field('_extra_categoria', 'category_' . $category->term_id);

            if (strpos($category->name, 'PODCAST – ') !== false || strpos($category->name, 'PODCAST - ') !== false ) {
                $arreglo['item'] = array('idProgramacion' => "".$category->term_id."",
                                    'programa' => str_replace('PODCAST – ','', str_replace("PODCAST - ","", $category->name)),
                                    'horario' => $extra_categoria['_programa_horario'],
                                    'imgSlider' => str_replace('https://backend.agricultura.test/wp-content/uploads/', '', $extra_categoria['_programa_imagen_portada']['url'])
                                );
                        
                $arreglomaster []= $arreglo ;
            } 
        }
    }

    echo json_encode($arreglomaster,  JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE  | JSON_UNESCAPED_SLASHES );

    /*
    //$result = $wpdb->get_results( "SELECT * FROM wp_posts WHERE post_type = 'ficha-programas' AND post_status = 'publish' LIMIT 10000");

    $terms = get_terms( 'category', array(
        'hide_empty' => false,
    ) );
    //print_r($terms);

    foreach($terms as $rs){
    
   // print_r($rs);
        $img = '';
       
        preg_match_all("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i",utf8_encode($rs->description), $img);
        if($img[0]){
            //$img = str_replace('i0.wp.com/', '', get_the_post_thumbnail_url($rs->term_id));
            $img2= str_replace('https://www.radioagricultura.cl/wp-content/uploads/', '', $img[0][0]);
        $arreglo = array();
        $arreglo['item'] = array('idProgramacion' => "".$rs->term_id."",
        'programa' => $rs->name,
        'horario' => '',
        'imgSlider' => $img2);
        
    // print_r($rs->post_content);
        $arreglomaster []= $arreglo ;
        }
        

    }
    echo json_encode($arreglomaster,  JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE  | JSON_UNESCAPED_SLASHES );

    */
}
else if($_GET['action'] == 'programpodcastlistV3' && $_GET['data']){
    //$result = $wpdb->get_results( "SELECT * FROM wp_posts WHERE post_type = 'ficha-programas' AND post_status = 'publish' LIMIT 10000");

    $posts_array = get_posts(
        array(
            'posts_per_page' => 50,
            // 'posts_per_page' => -1,
            'post_type' => 'post',
            'tax_query' => array(
                'relation' => 'AND',
                array(
                    'taxonomy' => 'category',
                    'field' => 'term_id',
                    'terms' => $_GET['data'],
                ),
                array(
                    'taxonomy' => 'post_tag',
                    'field'    => 'slug',
                    'terms'    => array('podcast', 'episodios-completos'),
                ),
            )
        )
    );
    
    /*
    var_dump($posts_array); die();

    $posts_array = get_posts(
        array(
            'posts_per_page' => -1,
            'post_type' => 'podcast',
            'tax_query' => array(
                array(
                    'taxonomy' => 'podcast_programas',
                    'field' => 'term_id',
                    'terms' => $_GET['data'],
                )
            )
        )
    );
    */

    //print_r($posts_array);
    foreach($posts_array as $rs){
    
        $arreglo = array();
        $mp3 = array();
        $mp3String = $mp3String2  = '';
        $arr_rs =  (array)$rs;
        preg_match_all("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-zÀ-ÿ0-9+&@#\/%?=~_|!:,.;]*[-a-zÀ-ÿ0-9+&@#\/%=~_|]/i",utf8_encode($arr_rs['post_content']), $mp3);
       // print_r();
        
        if($mp3[0]){

            $post_url         = dashboard_static_html_create_url_output_format($rs->ID);
            $post_url         = $site_url.$post_url;
            
            $mp3String = str_replace('mp3\"][/audio', 'mp3', $mp3[0][0]);
            $mp3String2 = str_replace('https://dev.agricultura.cl/wp-content/uploads', '', $mp3String);
            $mp3String3 = str_replace('https://backend.radioagricultura.cl/wp-content/uploads', '', $mp3String2);
            
            $arreglo['item'] = array('idPodcast' => "".$rs->ID."",
            'titulo' => $rs->post_title,
            'fecha' => $rs->post_date,
            'podcast' => utf8_decode($mp3String3),
            'imgSlider' => str_replace('https://backend.agricultura.test/wp-content/uploads/', '', get_the_post_thumbnail_url($rs->ID)),
            'url' => $post_url);
            $arreglomaster []= $arreglo ;
        }
       
    

        
    // print_r($rs->post_content);
       

    }

    //print_r($posts_array);
    
    echo json_encode($arreglomaster,  JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}


?>