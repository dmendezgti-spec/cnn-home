<?php

include __DIR__."/../wp-load.php";

$programaciones = get_field('configuracion_programacion', 'options');

var_dump($programaciones); die();

?>