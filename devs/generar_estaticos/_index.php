<?php
//die();
include __DIR__."/../../wp-load.php";

@ini_set("memory_limit","1024M");

wp_set_current_user(1);//EL ADMIN, SI NO SETEAMOS UN USER POTENTE, PUEDE QUE EL UPDATE POST DE MAS ABAJO NO FUNCIONE

if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') ){
    return false;
}

$folder_out = get_option('dashboard_static_html_basepath_save', '');


if( empty($folder_out) ){
    return false;
}

if( !is_dir($folder_out) ){
    return false;
}

$anio = 2025;
$mes  = 6;

$data_argv = [];
    
if (isset($argc)) {
    //Argumentos pasados por linea de comandos
    $anio = intval($argv[1]);
    $mes = intval($argv[2]);

    $data_argv['year']        = $anio;
    $data_argv['month']       = $mes;
}
else{
    $data_argv['year']        = $anio;
    $data_argv['month']       = $mes;//1,2,10....
}

$year=null;
if(isset($data_argv['year']) 
        and is_numeric($data_argv['year']) 
            and (int)$data_argv['year']>0 ):
    $year = (int)$data_argv['year'];
endif;

$month=null;
if(isset($data_argv['month']) 
        and is_numeric($data_argv['month']) 
            and (int)$data_argv['month']>0 ):
    $month = (int)$data_argv['month'];
endif;

$posts_de_pruebas = array(
    411046
);

$arr_post_types = array(
    "post",
    "noticieros-completos",
    "page"
);

$args_query = array(
    'posts_per_page' => -1,
    'fields'         => 'ids',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'post_status'    => array('publish', 'private', 'future'),
    'nopaging'       => true,
    'post_type'      => $arr_post_types,
    //'post__in'       => $posts_de_pruebas,
);


if(!isset($args_query['post__in'])){
    if($year!=null){
        $args_query['year'] = $year;
    }
    if($month!=null){
        $args_query['monthnum'] = $month;
    }
}

$query          = new WP_Query( $args_query );
$posts_ids      = $query->posts;

$total          = $query->found_posts;

wp_reset_postdata();

$avance = 0;

foreach($posts_ids as $post_id){
    
    $post_data = array(
        'ID' => $post_id,
    );
   
    wp_update_post($post_data);//COMO SOLO SE ESTA SEPARANDO UN WP ESTATICO, SOLO DEBEMOS ACTUALIZAR EL POST, YA QUE TIENE TODOS LOS DATOS ( CATEGORIA URL Y DEMAS )

    $avance++;

    echo "Van ".$avance." elementos de un total de ".$total."<br/>\n";

}