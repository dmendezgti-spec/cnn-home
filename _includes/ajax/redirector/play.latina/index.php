<?php

$__url_default = 'https://www.latina.pe';
$static_folder = __DIR__."/../../../static/";


if(!isset($_REQUEST["url"]) || $_REQUEST["url"]==''){
    header("Location: ".$__url_default);
    exit();
}

$original_url = $_REQUEST["url"];//LA URL RELATIVA ORIGINAL

$original_url = parse_url($original_url);

$original_url = $original_url['path'];

if (substr($original_url, 0, 1) !== '/') {
    $original_url = '/' . $original_url;
}

if ($original_url != '' && substr($original_url, -1) == '/') {
    $original_url = substr($original_url, 0, -1);
}

if(file_exists($static_folder.$original_url."/index.html")){
    header("Location: ".$original_url."/");
    exit();
}

$manual_redirects = array(
    array (
    'old_url' => '/90',
    'new_url' => '/archivo/noticieros/90/',
    ),
    array (
    'old_url' => '/punto-final',
    'new_url' => '/archivo/noticieros/punto-final/',
    ),
    array (
    'old_url' => '/reporte-semanal',
    'new_url' => '/archivo/noticieros/reporte-semanal/',
    ),
    array (
    'old_url' => '/sin-medias-tintas',
    'new_url' => '/archivo/noticieros/sin-medias-tintas/',
    ),
    array (
    'old_url' => '/chapa-tus-tabas',
    'new_url' => '/archivo/programas-off/chapa-tus-tabas/',
    ),
    array (
    'old_url' => '/cocina-en-60',
    'new_url' => '/archivo/programas-off/cocina-en-60/',
    ),
    array (
    'old_url' => '/el-poder-del-amor',
    'new_url' => '/archivo/programas-off/el-poder-del-amor/',
    ),
    array (
    'old_url' => '/generacion-r',
    'new_url' => '/archivo/programas-off/generacion-r/',
    ),
    array (
    'old_url' => '/mas-vale-tarde',
    'new_url' => '/archivo/programas-off/mas-vale-tarde/',
    ),
    array (
    'old_url' => '/mujeres-al-mando',
    'new_url' => '/archivo/programas-off/mujeres-al-mando/',
    ),
    array (
    'old_url' => '/super-familias',
    'new_url' => '/archivo/programas-off/super-familias/',
    ),
    array (
    'old_url' => '/amanda',
    'new_url' => '/entretenimiento/amanda/',
    ),
    array (
    'old_url' => '/corazon-de-nina',
    'new_url' => '/entretenimiento/corazon-de-nina/',
    ),
    array (
    'old_url' => '/doctor_milagro',
    'new_url' => '/entretenimiento/doctor_milagro/',
    ),
    array (
    'old_url' => '/dr-milagro',
    'new_url' => '/entretenimiento/doctor_milagro/',
    ),
    array (
    'old_url' => '/el-costo-del-amor',
    'new_url' => '/entretenimiento/el-costo-del-amor/',
    ),
    array (
    'old_url' => '/el-destino-de-melek',
    'new_url' => '/entretenimiento/el-destino-de-melek/',
    ),
    array (
    'old_url' => '/el-es-mi-hijo',
    'new_url' => '/entretenimiento/el-es-mi-hijo/',
    ),
    array (
    'old_url' => '/el-valor-de-una-madre',
    'new_url' => '/entretenimiento/el-valor-de-una-madre/',
    ),
    array (
    'old_url' => '/fruto-prohibido',
    'new_url' => '/entretenimiento/fruto-prohibido/',
    ),
    array (
    'old_url' => '/hercai',
    'new_url' => '/entretenimiento/hercai/',
    ),
    array (
    'old_url' => '/la-inquilina-novela-turca',
    'new_url' => '/entretenimiento/la-inquilina-novela-turca/repe-li/',
    ),
    array (
    'old_url' => '/la-sra-fazilet-y-sus-hijas',
    'new_url' => '/entretenimiento/la-sra-fazilet-y-sus-hijas/',
    ),
    array (
    'old_url' => '/los-otros-libertadores',
    'new_url' => '/entretenimiento/los-otros-libertadores/',
    ),
    array (
    'old_url' => '/madre',
    'new_url' => '/entretenimiento/madre/',
    ),
    array (
    'old_url' => '/melissa-novela-turca',
    'new_url' => '/entretenimiento/melissa-novela-turca',
    ),
    array (
    'old_url' => '/melissa-novela-turca/',
    'new_url' => '/entretenimiento/melissa-novela-turca',
    ),
    array (
    'old_url' => '/narcos',
    'new_url' => '/entretenimiento/narcos/',
    ),
    array (
    'old_url' => '/omer',
    'new_url' => '/entretenimiento/omer/',
    ),
    array (
    'old_url' => '/papa-en-apuros',
    'new_url' => '/entretenimiento/papa-en-apuros/repe-pea/',
    ),
    array (
    'old_url' => '/rosa-negra',
    'new_url' => '/entretenimiento/rosa-negra/',
    ),
    array (
    'old_url' => '/sanem-y-can-la-novela',
    'new_url' => '/entretenimiento/sanem-y-can-la-novela/',
    ),
    array (
    'old_url' => '/sobrevivientes',
    'new_url' => '/entretenimiento/sobrevivientes/',
    ),
    array (
    'old_url' => '/todo-por-mi-familia',
    'new_url' => '/entretenimiento/todo-por-mi-familia/lo-mejor-tpmf/',
    ),
    array (
    'old_url' => '/todo-por-mi-familia/',
    'new_url' => '/entretenimiento/todo-por-mi-familia/lo-mejor-tpmf/',
    ),
    array (
    'old_url' => '/todo-por-mi-hija',
    'new_url' => '/entretenimiento/todo-por-mi-hija/',
    ),
    array (
    'old_url' => '/toma-mi-mano',
    'new_url' => '/entretenimiento/toma-mi-mano/',
    ),
    array (
    'old_url' => '/traicionada',
    'new_url' => '/entretenimiento/traicionada/',
    ),
    array (
    'old_url' => '/arriba-mi-gente',
    'new_url' => '/entretenimiento/arriba-mi-gente/',
    ),
    array (
    'old_url' => '/arriba-mi-gente/',
    'new_url' => '/entretenimiento/arriba-mi-gente/',
    ),
    array (
    'old_url' => '/duelo-de-campeones',
    'new_url' => '/entretenimiento/duelo-de-campeones/',
    ),
    array (
    'old_url' => '/ecommerce-nights',
    'new_url' => '/entretenimiento/ecommerce-nights/',
    ),
    array (
    'old_url' => '/ecommerce',
    'new_url' => '/entretenimiento/ecommerce-nights/',
    ),
    array (
    'old_url' => '/el-gran-chef-famosos',
    'new_url' => '/entretenimiento/el-gran-chef-famosos/',
    ),
    array (
    'old_url' => '/en-tu-defensa',
    'new_url' => '/entretenimiento/en-tu-defensa/repe-etd/',
    ),
    array (
    'old_url' => '/huella-digital',
    'new_url' => '/entretenimiento/huella-digital/',
    ),
    array (
    'old_url' => '/jiron-del-humor',
    'new_url' => '/entretenimiento/jiron-del-humor/repe-jdh/',
    ),
    array (
    'old_url' => '/la-gran-sangre-la-serie',
    'new_url' => '/entretenimiento/la-gran-sangre/',
    ),
    array (
    'old_url' => '/la-voz',
    'new_url' => '/entretenimiento/la-voz/',
    ),
    array (
    'old_url' => '/latina-40-anos-contigo',
    'new_url' => '/entretenimiento/latina-40-anos-contigo/',
    ),
    array (
    'old_url' => '/noche-de-patas',
    'new_url' => '/entretenimiento/noche-de-patas/',
    ),
    array (
    'old_url' => '/partidos-completos-qatar-2022',
    'new_url' => '/entretenimiento/partidos-completos-qatar-2022/',
    ),
    array (
    'old_url' => '/peru-tiene-talento',
    'new_url' => '/entretenimiento/peru-tiene-talento/',
    ),
    array (
    'old_url' => '/sabados-en-familia',
    'new_url' => '/entretenimiento/sabados-en-familia/repe-sef/',
    ),
    array (
    'old_url' => '/tierra-brava',
    'new_url' => '/entretenimiento/tierra-brava/repe-tb/',
    ),
    array (
    'old_url' => '/yosoy',
    'new_url' => '/entretenimiento/yo-soy/',
    ),
    array (
        'old_url' => '/golden-boy',
        'new_url' => '/entretenimiento/golden-boy/',
    ),
    array (
        'old_url' => '/pituca-sin-lucas',
        'new_url' => '/entretenimiento/pituca-sin-lucas/',
    ),
    array (
        'old_url' => '/el-gran-chef-famosos',
        'new_url' => '/entretenimiento/el-gran-chef-famosos/',
    ),
    array (
        'old_url' => '/la-inquilina-novela-turca',
        'new_url' => '/entretenimiento/la-inquilina-novela-turca/',
    ),
);

$index_arr_manual = array_search($original_url, array_column($manual_redirects, 'old_url'));

if ($index_arr_manual !== false) {
    $new_url = $__url_default.$manual_redirects[$index_arr_manual]['new_url'];
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: ".$new_url);
    exit();
}

//LLAMAMOS AL REDIRECTOR POR BBDD RECIEN ACA

include __DIR__."/redirector_posts.php";