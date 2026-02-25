<?php

include __DIR__."/../_include/config.php";
include __DIR__."/models/post_url.php";
include __DIR__."/controllers/post_url.php";

$conexionDB    = new conexionDB();
$conexion      = $conexionDB->conexionDB();
if($conexion==false){
    header("HTTP/1.0 404 Not Found");
    echo "404: Page not found.";
    exit();

}

if (preg_match('/\/amp$/', $original_url)) {
    // Eliminamos "/amp" de la URL
    $original_url = preg_replace('/\/amp$/', '', $original_url);
    $_REQUEST["goamp"] = 1;
}

$_REQUEST["key"] = $original_url;



$controllerPostUrl = new controllerPostUrl($conexion);
$result        = $controllerPostUrl->get();
$conexionDB->closeDB($conexion);


if($result==false || !is_array($result)){
    $controllerPostUrl->error();
}

$controllerPostUrl->redirect( $result['url'] );

exit();