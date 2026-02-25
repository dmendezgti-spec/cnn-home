<?php

// @include_once __DIR__."/../config.php";
// @include_once __DIR__."/../libs/vendor/autoload.php";
// @include_once __DIR__."/../versions/v1/functions_global.php";
// @include_once __DIR__."/../constructor.php";
// @include_once __DIR__."/../models/Entity/options.php";
// @include_once __DIR__."/../models/Entity/terms.php";
// @include_once __DIR__."/../models/Entity/users.php";
// @include_once __DIR__."/../models/Entity/posts.php";
// @include_once __DIR__."/../models/Entity/stats.php";

// include __DIR__."/../../wp-load.php";
// include __DIR__."/../actions/newsLoadMore.php";
header("access-control-allow-origin: *");

@ini_set("memory_limit","256M");

// ASIGNAMOS
// $prefix          = 'wp_'; //PREFIJO DEL SITIO
// $path_image_site = '';
// $conexionDB      = new conexionDB();
// $db_adapter      = $conexionDB->getDBAdapter();
// if(empty($db_adapter))
//     die('No se proporcionó el adaptador');

// $modelOptions = new modelOptions($db_adapter, $prefix);
// $modelTerms   = new modelTerms($db_adapter, $prefix);
// $modelUsers   = new modelUsers($db_adapter);//USER, USA PREFIJO POR DEFECTO "WP_"
// $modelPosts   = new modelPosts($db_adapter, $prefix);
// $modelStats   = new modelStats($db_adapter);

// return var_dump($_POST);

if( !isset($_POST['action']) || empty($_POST['action']) ){
    $data_return = [
        'status' => 'ok',
        'msg'    => 'No action',
    ];
    echo json_encode($data_return, true);
    exit();
}

$action           = strtolower($_POST['action']);
$data_return      = [];

switch ($action) {

    case 'count_post':

        include_once __DIR__."/../actions/post_views_count.php";

        break;

    case 'comment_post':

        include_once __DIR__."/../actions/post_comments.php";

        break;
    
    case 'comment_get':

        include_once __DIR__."/../actions/get_comments.php";

        break;

    case 'concurso':

        include __DIR__."/../../wp-load.php";

        if(isset($_POST["id_concurso"]) && !empty($_POST["id_concurso"])){

            include(__DIR__."/../actions/concursos/concurso.php");

        } else {
            $data_return = [
                'status' => 'error',
                'msg'    => 'No se puedo registrar tu participación.',
            ];
            wp_send_json($data_return);
        }


        break;
    
    default:
        $data_return = [
            'status' => 'messeg',
            'msg'    => 'No pasa nada de nada!.',
        ];
        wp_send_json($data_return);
        break;
}
