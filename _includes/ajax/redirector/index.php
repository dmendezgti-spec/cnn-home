<?php

$__url_default = 'https://www.eldinamo.cl';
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

if(file_exists($static_folder.$original_url."/index.html")){
    header("Location: ".$original_url."/");
    exit();
}

$manual_redirects = array(
    array (
    'old_url' => '/crecemos-juntos',
    'new_url' => '/archivo/crecemos-juntos/',
    ),
    array (
    'old_url' => '/crecemos-juntos/campana',
    'new_url' => '/archivo/crecemos-juntos/',
    ),
    array (
    'old_url' => '/entretenimiento/doctor-en-casa',
    'new_url' => '/archivo/doctor-en-casa/notas-doctor-en-casa/',
    ),
    array (
    'old_url' => '/juegos-suramericanos-asuncion-2022',
    'new_url' => '/archivo/juegos-suramericanos-asuncion-2022/',
    ),
    array (
    'old_url' => '/latina-play/ver-bloque-deportivo-de-90',
    'new_url' => '/archivo/latina-play/ver-bloque-deportivo-de-90/',
    ),
    array (
    'old_url' => '/latina-play/ver-punto-final',
    'new_url' => '/archivo/noticieros/punto-final/',
    ),
    array (
    'old_url' => '/latina-play/ver-reporte-semanal',
    'new_url' => '/archivo/noticieros/reporte-semanal/',
    ),
    array (
    'old_url' => '/latina-play/ver-sin-medias-tintas',
    'new_url' => '/archivo/noticieros/sin-medias-tintas/',
    ),
    array (
    'old_url' => '/latina-play/ver-90-central',
    'new_url' => '/archivo/noticieros/ver-90-central/',
    ),
    array (
    'old_url' => '/latina-play/ver-90',
    'new_url' => '/archivo/noticieros/ver-90/',
    ),
    array (
    'old_url' => '/entretenimiento/oscar-2018',
    'new_url' => '/archivo/oscar-2018/',
    ),
    array (
    'old_url' => '/peruanos-en-el-mundo',
    'new_url' => '/archivo/peruanos-en-el-mundo/',
    ),
    array (
    'old_url' => '/latina-play/ver-amor-amor-amor',
    'new_url' => '/archivo/programas-off/amor-amor-amor/',
    ),
    array (
    'old_url' => '/entretenimiento/cocina-en-un-minuto',
    'new_url' => '/archivo/programas-off/cocina-en-60/',
    ),
    array (
    'old_url' => '/latina-play/ver-cocina-en-60',
    'new_url' => '/archivo/programas-off/cocina-en-60/',
    ),
    array (
    'old_url' => '/latina-play/ver-cocina-en-un-minuto',
    'new_url' => '/archivo/programas-off/cocina-en-60/',
    ),
    array (
    'old_url' => '/entretenimiento/contigo-en-casa',
    'new_url' => '/archivo/programas-off/contigo-en-casa/',
    ),
    array (
    'old_url' => '/entretenimiento/el-poder-del-amor',
    'new_url' => '/archivo/programas-off/el-poder-del-amor/',
    ),
    array (
    'old_url' => '/latina-play/ver-el-show-del-futbol',
    'new_url' => '/archivo/programas-off/el-show-del-futbol/',
    ),
    array (
    'old_url' => '/entretenimiento/el-ultimo-hincha-peruano-en-rusia',
    'new_url' => '/archivo/programas-off/el-ultimo-hincha-peruano-en-rusia/',
    ),
    array (
    'old_url' => '/latina-play/ver-el-ultimo-hincha-peruano-en-rusia',
    'new_url' => '/archivo/programas-off/el-ultimo-hincha-peruano-en-rusia/',
    ),
    array (
    'old_url' => '/latina-play/ver-el-valor-de-la-verdad-2019',
    'new_url' => '/archivo/programas-off/el-valor-de-la-verdad-2019/',
    ),
    array (
    'old_url' => '/entretenimiento/el-valor-de-la-verdad',
    'new_url' => '/archivo/programas-off/el-valor-de-la-verdad/',
    ),
    array (
    'old_url' => '/entretenimiento/el-wasap-de-jb',
    'new_url' => '/archivo/programas-off/el-wasap-de-jb/',
    ),
    array (
    'old_url' => '/latina-play/ver-el-wasap-de-jb',
    'new_url' => '/archivo/programas-off/el-wasap-de-jb/',
    ),
    array (
    'old_url' => '/entretenimiento/en-casa',
    'new_url' => '/archivo/programas-off/en-casa/',
    ),
    array (
    'old_url' => '/latina-play/ver-en-casa',
    'new_url' => '/archivo/programas-off/en-casa/',
    ),
    array (
    'old_url' => '/latina-play/ver-fleischmaneadas',
    'new_url' => '/archivo/programas-off/fleischmaneadas/',
    ),
    array (
    'old_url' => '/entretenimiento/generacion-r',
    'new_url' => '/archivo/programas-off/generacion-r/',
    ),
    array (
    'old_url' => '/latina-play/ver-generacion-r',
    'new_url' => '/archivo/programas-off/generacion-r/',
    ),
    array (
    'old_url' => '/hablemos-de-nutricion',
    'new_url' => '/archivo/programas-off/hablemos-de-nutricion/',
    ),
    array (
    'old_url' => '/latina-play/ver-la-apuesta',
    'new_url' => '/archivo/programas-off/la-apuesta/',
    ),
    array (
    'old_url' => '/entretenimiento/la-mascara',
    'new_url' => '/archivo/programas-off/la-mascara/',
    ),
    array (
    'old_url' => '/latina-play/ver-la-mascara',
    'new_url' => '/archivo/programas-off/la-mascara/',
    ),
    array (
    'old_url' => '/latina-play/ver-la-previa-del-show',
    'new_url' => '/archivo/programas-off/la-previa-del-show/',
    ),
    array (
    'old_url' => '/entretenimiento/la-ruta-del-amor',
    'new_url' => '/archivo/programas-off/la-ruta-del-amor/',
    ),
    array (
    'old_url' => '/entretenimiento/los-reyes-del-playback',
    'new_url' => '/archivo/programas-off/los-reyes-del-playback/',
    ),
    array (
    'old_url' => '/latina-play/ver-los-reyes-del-playback',
    'new_url' => '/archivo/programas-off/los-reyes-del-playback/',
    ),
    array (
    'old_url' => '/entretenimiento/mas-vale-tarde',
    'new_url' => '/archivo/programas-off/mas-vale-tarde/',
    ),
    array (
    'old_url' => '/latina-play/ver-mas-vale-tarde',
    'new_url' => '/archivo/programas-off/mas-vale-tarde/',
    ),
    array (
    'old_url' => '/entretenimiento/mi-famoso-puede',
    'new_url' => '/archivo/programas-off/mi-famoso-puede/',
    ),
    array (
    'old_url' => '/entretenimiento/modo-espectaculos',
    'new_url' => '/archivo/programas-off/modo-espectaculos/',
    ),
    array (
    'old_url' => '/latina-play/ver-modo-espectaculos',
    'new_url' => '/archivo/programas-off/modo-espectaculos/',
    ),
    array (
    'old_url' => '/entretenimiento/modo-espectaculos/mejores-momentos-modo-espectaculos',
    'new_url' => '/archivo/programas-off/modo-espectaculos/mejores-momentos-modo-espectaculos/',
    ),
    array (
    'old_url' => '/entretenimiento/mujeres-al-mando',
    'new_url' => '/archivo/programas-off/mujeres-al-mando/',
    ),
    array (
    'old_url' => '/latina-play/ver-mujeres-al-mando',
    'new_url' => '/archivo/programas-off/mujeres-al-mando/',
    ),
    array (
    'old_url' => '/latina-play/ver-mundial-rusia-2018',
    'new_url' => '/archivo/programas-off/mundial-rusia-2018/',
    ),
    array (
    'old_url' => '/latina-play/ver-mundialitis',
    'new_url' => '/archivo/programas-off/mundialitis/',
    ),
    array (
    'old_url' => '/latina-play/ver-pasion-por-el-futbol',
    'new_url' => '/archivo/programas-off/pasion-por-el-futbol/',
    ),
    array (
    'old_url' => '/latina-play/ver-peru-decide-2018',
    'new_url' => '/archivo/programas-off/peru-decide-2018/',
    ),
    array (
    'old_url' => '/latina-play/ver-peru-decide',
    'new_url' => '/archivo/programas-off/peru-decide/',
    ),
    array (
    'old_url' => '/latina-play/ver-peru-festeja-2018',
    'new_url' => '/archivo/programas-off/peru-festeja-2018/',
    ),
    array (
    'old_url' => '/latina-digital/pescado-desconocido',
    'new_url' => '/archivo/programas-off/pescado-desconocido/',
    ),
    array (
    'old_url' => '/latina-play/ver-pescado-desconocido',
    'new_url' => '/archivo/programas-off/pescado-desconocido/',
    ),
    array (
    'old_url' => '/entretenimiento/sexo-con-sentido-entretenimiento',
    'new_url' => '/archivo/programas-off/sexo-con-sentido/',
    ),
    array (
    'old_url' => '/latina-digital/sexo-con-sentido',
    'new_url' => '/archivo/programas-off/sexo-con-sentido/',
    ),
    array (
    'old_url' => '/latina-play/ver-sexo-con-sentido',
    'new_url' => '/archivo/programas-off/sexo-con-sentido/',
    ),
    array (
    'old_url' => '/entretenimiento/snack-bamm',
    'new_url' => '/archivo/programas-off/snack-bamm/',
    ),
    array (
    'old_url' => '/latina-play/ver-snack-bamm',
    'new_url' => '/archivo/programas-off/snack-bamm/',
    ),
    array (
    'old_url' => '/latina-play/ver-sudamericano-sub-20-chile-2019',
    'new_url' => '/archivo/programas-off/sudamericano-sub-20-chile-2019/',
    ),
    array (
    'old_url' => '/entretenimiento/super-familias',
    'new_url' => '/archivo/programas-off/super-familias/',
    ),
    array (
    'old_url' => '/entretenimiento/super-familias/mejores-momentos-super-familias',
    'new_url' => '/archivo/programas-off/super-familias/',
    ),
    array (
    'old_url' => '/latina-play/ver-super-familias',
    'new_url' => '/archivo/programas-off/super-familias/',
    ),
    array (
    'old_url' => '/entretenimiento/tengo-algo-que-decirte',
    'new_url' => '/archivo/programas-off/tengo-algo-que-decirte/',
    ),
    array (
    'old_url' => '/latina-play/ver-tengo-algo-que-decirte',
    'new_url' => '/archivo/programas-off/tengo-algo-que-decirte/',
    ),
    array (
    'old_url' => '/entretenimiento/todo-por-amor',
    'new_url' => '/archivo/programas-off/todo-por-amor/',
    ),
    array (
    'old_url' => '/latina-play/ver-todos-somos-papa',
    'new_url' => '/archivo/programas-off/todos-somos-papa/',
    ),
    array (
    'old_url' => '/entretenimiento/tunait',
    'new_url' => '/archivo/programas-off/tunait/',
    ),
    array (
    'old_url' => '/latina-play/ver-tunait',
    'new_url' => '/archivo/programas-off/tunait/',
    ),
    array (
    'old_url' => '/entretenimiento/valgame-dios',
    'new_url' => '/archivo/programas-off/valgame-dios/',
    ),
    array (
    'old_url' => '/latina-play/ver-valgame-dios',
    'new_url' => '/archivo/programas-off/valgame-dios/',
    ),
    array (
    'old_url' => '/entretenimiento/valgame',
    'new_url' => '/archivo/programas-off/valgame/',
    ),
    array (
    'old_url' => '/latina-play/ver-camino-a-rusia',
    'new_url' => '/archivo/programas-off/ver-camino-a-rusia/',
    ),
    array (
    'old_url' => '/entretenimiento/vidas-secretas',
    'new_url' => '/archivo/programas-off/vidas-secretas/',
    ),
    array (
    'old_url' => '/vive-los-juegos',
    'new_url' => '/archivo/vive-los-juegos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-panamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-panamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-panamericanos/noticias-juegos-panamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-panamericanos/noticias-juegos-panamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-panamericanos/nuestros-representantes-juegos-panamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-panamericanos/nuestros-representantes-juegos-panamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-parapanamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-parapanamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-parapanamericanos/noticias-juegos-parapanamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-parapanamericanos/noticias-juegos-parapanamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-parapanamericanos/nuestros-representantes-juegos-parapanamericanos',
    'new_url' => '/archivo/vive-los-juegos/juegos-parapanamericanos/nuestros-representantes-juegos-parapanamericanos/',
    ),
    array (
    'old_url' => '/vive-los-juegos/juegos-parapanamericanos/nuestros-representantes',
    'new_url' => '/archivo/vive-los-juegos/juegos-parapanamericanos/nuestros-representantes/',
    ),
    array (
    'old_url' => '/entretenimiento',
    'new_url' => '/entretenimiento/',
    ),
    array (
    'old_url' => '/entretenimiento/bolsa-de-trabajo',
    'new_url' => '/entretenimiento/bolsa-de-trabajo/',
    ),
    array (
    'old_url' => '/entretenimiento/espectaculos',
    'new_url' => '/entretenimiento/espectaculos/',
    ),
    array (
    'old_url' => '/latina-play/ver-espectaculos',
    'new_url' => '/entretenimiento/espectaculos/',
    ),
    array (
    'old_url' => '/entretenimiento/espectaculos/internacional',
    'new_url' => '/entretenimiento/espectaculos/internacional/',
    ),
    array (
    'old_url' => '/entretenimiento/espectaculos/internacionales-espectaculos',
    'new_url' => '/entretenimiento/espectaculos/internacionales-espectaculos/',
    ),
    array (
    'old_url' => '/entretenimiento/espectaculos/virales-espectaculos',
    'new_url' => '/entretenimiento/espectaculos/virales-espectaculos/',
    ),
    array (
    'old_url' => '/latina-digital',
    'new_url' => '/latina-digital/',
    ),
    array (
    'old_url' => '/entretenimiento/amanda',
    'new_url' => '/entretenimiento/amanda/',
    ),
    array (
    'old_url' => '/corazon-de-nina',
    'new_url' => '/entretenimiento/corazon-de-nina/',
    ),
    array (
    'old_url' => '/latina-play/ver-doctor-milagro',
    'new_url' => '/entretenimiento/doctor_milagro/',
    ),
    array (
    'old_url' => '/el-costo-del-amor',
    'new_url' => '/entretenimiento/el-costo-del-amor/',
    ),
    array (
    'old_url' => '/entretenimiento/el-destino-de-melek',
    'new_url' => '/entretenimiento/el-destino-de-melek/',
    ),
    array (
    'old_url' => '/entretenimiento/el-es-mi-hijo',
    'new_url' => '/entretenimiento/el-es-mi-hijo/',
    ),
    array (
    'old_url' => '/entretenimiento/el-final-del-paraiso',
    'new_url' => '/entretenimiento/el-final-del-paraiso/',
    ),
    array (
    'old_url' => '/entretenimiento/el-valor-de-una-madre',
    'new_url' => '/entretenimiento/el-valor-de-una-madre/',
    ),
    array (
    'old_url' => '/fruto-prohibido',
    'new_url' => '/entretenimiento/fruto-prohibido/',
    ),
    array (
    'old_url' => '/latina-play/ver-fuerza-de-mujer',
    'new_url' => '/entretenimiento/fuerza-de-mujer/',
    ),
    array (
    'old_url' => '/latina-play/ver-hercai',
    'new_url' => '/entretenimiento/hercai/',
    ),
    array (
    'old_url' => '/latina-play/ver-iffet',
    'new_url' => '/entretenimiento/iffet/',
    ),
    array (
    'old_url' => '/latina-play/ver-jesus',
    'new_url' => '/entretenimiento/jesus/',
    ),
    array (
    'old_url' => '/entretenimiento/la-inquilina-novela-turca',
    'new_url' => '/entretenimiento/la-inquilina-novela-turca/lo-mejor-li/',
    ),
    array (
    'old_url' => '/entretenimiento/la-inquilina-novela-turca/mejores',
    'new_url' => '/entretenimiento/la-inquilina-novela-turca/lo-mejor-li/',
    ),
    array (
    'old_url' => '/entretenimiento/la-inquilina-novela-turca/personajes',
    'new_url' => '/entretenimiento/la-inquilina-novela-turca/personajes-li/',
    ),
    array (
    'old_url' => '/entretenimiento/la-inquilina-novela-turca/cap',
    'new_url' => '/entretenimiento/la-inquilina-novela-turca/repe-li/',
    ),
    array (
    'old_url' => '/entretenimiento/la-reina-del-sur-2',
    'new_url' => '/entretenimiento/la-reina-del-sur-2/',
    ),
    array (
    'old_url' => '/entretenimiento/los-otros-libertadores',
    'new_url' => '/entretenimiento/los-otros-libertadores/',
    ),
    array (
    'old_url' => '/entretenimiento/medcezir',
    'new_url' => '/entretenimiento/medcezir/',
    ),
    array (
    'old_url' => '/entretenimiento/melissa-novela-turca',
    'new_url' => '/entretenimiento/melissa-novela-turca/',
    ),
    array (
    'old_url' => '/entretenimiento/melissa-novela-turca/trend',
    'new_url' => '/entretenimiento/melissa-novela-turca/lo-mejor-mel/',
    ),
    array (
    'old_url' => '/entretenimiento/melissa-novela-turca/reparto',
    'new_url' => '/entretenimiento/melissa-novela-turca/reparto-mel/',
    ),
    array (
    'old_url' => '/entretenimiento/melissa-novela-turca/capitulo',
    'new_url' => '/entretenimiento/melissa-novela-turca/repe-mel/',
    ),
    array (
    'old_url' => '/entretenimiento/omer',
    'new_url' => '/entretenimiento/omer/',
    ),
    array (
    'old_url' => '/entretenimiento/papa-en-apuros',
    'new_url' => '/entretenimiento/papa-en-apuros/',
    ),
    array (
    'old_url' => '/entretenimiento/papa-en-apuros/papa-en-apuros-mejores-momentos',
    'new_url' => '/entretenimiento/papa-en-apuros/lo-mejor-pea/',
    ),
    array (
    'old_url' => '/entretenimiento/papa-en-apuros/personajes-papa-en-apuros',
    'new_url' => '/entretenimiento/papa-en-apuros/reparto-pea/',
    ),
    array (
    'old_url' => '/entretenimiento/papa-en-apuros/papa-en-apuros-capitulos',
    'new_url' => '/entretenimiento/papa-en-apuros/repe-pea/',
    ),
    array (
    'old_url' => '/entretenimiento/pasion-de-gavilanes',
    'new_url' => '/entretenimiento/pasion-de-gavilanes/',
    ),
    array (
    'old_url' => '/latina-play/ver-perdona-nuestros-pecados',
    'new_url' => '/entretenimiento/perdona-nuestros-pecados/',
    ),
    array (
    'old_url' => '/pituca-sin-lucas',
    'new_url' => '/entretenimiento/pituca-sin-lucas/lo-mejor-psl/',
    ),
    array (
    'old_url' => '/sanem-y-can',
    'new_url' => '/entretenimiento/sanem-y-can/',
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
    'old_url' => '/latina-play/ver-todo-por-mi-hija',
    'new_url' => '/entretenimiento/todo-por-mi-hija/',
    ),
    array (
    'old_url' => '/todo-por-mi-hija',
    'new_url' => '/entretenimiento/todo-por-mi-hija/',
    ),
    array (
    'old_url' => '/latina-play/ver-yo-soy-betty',
    'new_url' => '/entretenimiento/yo-soy-betty/',
    ),
    array (
    'old_url' => '/latina-play',
    'new_url' => '/entretenimiento/',
    ),
    array (
    'old_url' => '/entretenimiento/arriba-mi-gente',
    'new_url' => '/entretenimiento/arriba-mi-gente/lo-mejor-amg/',
    ),
    array (
    'old_url' => '/latina-play/ver-bravazo',
    'new_url' => '/entretenimiento/bravazo/',
    ),
    array (
    'old_url' => '/entretenimiento/duelo-de-campeones',
    'new_url' => '/entretenimiento/duelo-de-campeones/lo-mejor-ddc/',
    ),
    array (
    'old_url' => '/entretenimiento/ecommerce-nights-entretenimiento',
    'new_url' => '/entretenimiento/ecommerce-nights/',
    ),
    array (
    'old_url' => '/latina-digital/ecommerce-nights',
    'new_url' => '/entretenimiento/ecommerce-nights/',
    ),
    array (
    'old_url' => '/latina-play/ver-ecommerce-nights',
    'new_url' => '/entretenimiento/ecommerce-nights/',
    ),
    array (
    'old_url' => '/entretenimiento/el-gran-chef-famosos',
    'new_url' => '/entretenimiento/el-gran-chef-famosos/lo-mejor-egcf/',
    ),
    array (
    'old_url' => '/entretenimiento/el-gran-chef-famosos/el-gran-chef-famosos-mejores-momentos',
    'new_url' => '/entretenimiento/el-gran-chef-famosos/lo-mejor-egcf/',
    ),
    array (
    'old_url' => '/entretenimiento/el-gran-chef-famosos/el-gran-chef-famosos-noticias',
    'new_url' => '/entretenimiento/el-gran-chef-famosos/noticiasr-egcf/',
    ),
    array (
    'old_url' => '/entretenimiento/el-gran-chef-famosos/el-gran-chef-famosos-participantes',
    'new_url' => '/entretenimiento/el-gran-chef-famosos/participantes-egcf/',
    ),
    array (
    'old_url' => '/el-secretito-nutritivo',
    'new_url' => '/entretenimiento/el-secretito-nutritivo/',
    ),
    array (
    'old_url' => '/entretenimiento/en-tu-defensa',
    'new_url' => '/entretenimiento/en-tu-defensa/lo-mejor-etd/',
    ),
    array (
    'old_url' => '/entretenimiento/huella-digital',
    'new_url' => '/entretenimiento/huella-digital/',
    ),
    array (
    'old_url' => '/entretenimiento/jiron-del-humor',
    'new_url' => '/entretenimiento/jiron-del-humor/',
    ),
    array (
    'old_url' => '/entretenimiento/la-gran-sangre',
    'new_url' => '/entretenimiento/la-gran-sangre/',
    ),
    array (
    'old_url' => '/latina-play/ver-la-voz',
    'new_url' => '/entretenimiento/la-voz/',
    ),
    array (
    'old_url' => '/entretenimiento/la-voz',
    'new_url' => '/entretenimiento/la-voz/lo-mejor-lv/',
    ),
    array (
    'old_url' => '/entretenimiento/latina-te-cuenta',
    'new_url' => '/entretenimiento/latina-te-cuenta/',
    ),
    array (
    'old_url' => '/latina-play/ver-latina-te-cuenta',
    'new_url' => '/entretenimiento/latina-te-cuenta/',
    ),
    array (
    'old_url' => '/latina-play/ver-los-cuatro-finalistas-baile',
    'new_url' => '/entretenimiento/los-cuatro-finalistas-baile/',
    ),
    array (
    'old_url' => '/ver-los-cuatro-finalistas',
    'new_url' => '/entretenimiento/los-cuatro-finalistas/',
    ),
    array (
    'old_url' => '/entretenimiento/noche-de-patas',
    'new_url' => '/entretenimiento/noche-de-patas/',
    ),
    array (
    'old_url' => '/latina-play/ver-noche-de-patas',
    'new_url' => '/entretenimiento/noche-de-patas/',
    ),
    array (
    'old_url' => '/entretenimiento/peru-tiene-talento',
    'new_url' => '/entretenimiento/peru-tiene-talento/',
    ),
    array (
    'old_url' => '/entretenimiento/sabados-en-familia',
    'new_url' => '/entretenimiento/sabados-en-familia/lo-mejor-sef/',
    ),
    array (
    'old_url' => '/entretenimiento/super-kids',
    'new_url' => '/entretenimiento/super-kids/',
    ),
    array (
    'old_url' => '/latina-play/ver-super-kids',
    'new_url' => '/entretenimiento/super-kids/',
    ),
    array (
    'old_url' => '/entretenimiento/tierra-brava-en-vivo-peru-por-latina',
    'new_url' => '/entretenimiento/tierra-brava/lo-mejor-tb/',
    ),
    array (
    'old_url' => '/latina-play/ver-yo-soy-2018',
    'new_url' => '/entretenimiento/yo-soy-2018/',
    ),
    array (
    'old_url' => '/entretenimiento/yosoy',
    'new_url' => '/entretenimiento/yo-soy/',
    ),
    array (
    'old_url' => '/entretenimiento/yosoy/casting-2018',
    'new_url' => '/entretenimiento/yo-soy/casting-2018/',
    ),
    array (
    'old_url' => '/entretenimiento/yosoy/casting-2019',
    'new_url' => '/entretenimiento/yo-soy/casting-2019/',
    ),
    array (
    'old_url' => '/entretenimiento/yosoy/mejores-momentos',
    'new_url' => '/entretenimiento/yo-soy/lo-mejor-ys/',
    ),
    array (
    'old_url' => '/latina-play/ver-yo-soy',
    'new_url' => '/entretenimiento/yo-soy/nueva-generacion/',
    ),
    array (
    'old_url' => '/entretenimiento/yosoy/presentaciones',
    'new_url' => '/entretenimiento/yo-soy/presentaciones/',
    ),
    array (
    'old_url' => '/respuestas',
    'new_url' => '/respuestas/',
    ),
    array (
    'old_url' => '/tendencias',
    'new_url' => '/tendencias/',
    ),
    array (
    'old_url' => '/tendencias/estilo-de-vida',
    'new_url' => '/tendencias/estilo-de-vida/',
    ),
    array (
    'old_url' => '/tendencias/tiempo-libre',
    'new_url' => '/tendencias/tiempo-libre/',
    ),
    array (
        'old_url' => '/pituca-sin-lucas/capitulos-completos-psl',
        'new_url' => '/entretenimiento/pituca-sin-lucas/repe-psl/',
    ),
);

$index_arr_manual = array_search($original_url, array_column($manual_redirects, 'old_url'));

if ($index_arr_manual !== false) {
    $new_url = $manual_redirects[$index_arr_manual]['new_url'];
    header("HTTP/1.1 301 Moved Permanently");
    header("Location: ".$new_url);
    exit();
}

//NO QUERIAN EL .HTML EN LA URLS DE LAS PAGINAS  AL FINAL :(
// EJ tvenvivo.html

$file_content_path = $static_folder.$original_url.".html";

if(file_exists($file_content_path)){

    $cache_duration = 3600; // Duración del caché en segundos (1 hora)
    header("Cache-Control: max-age=$cache_duration, must-revalidate"); // Define el tiempo de caché

    // Opcional: Establecer la cabecera Last-Modified basada en la fecha de modificación del archivo
    $last_modified_time = filemtime($file_content_path);
    $last_modified = gmdate('D, d M Y H:i:s', $last_modified_time) . ' GMT';
    header("Last-Modified: $last_modified");

    // Opcional: Establecer la cabecera Expires
    $expires = gmdate('D, d M Y H:i:s', time() + $cache_duration) . ' GMT';
    header("Expires: $expires");

    $file_content = file_get_contents($file_content_path);
    echo $file_content;
    exit;
}

//LLAMAMOS AL REDIRECTOR POR BBDD RECIEN ACA

include __DIR__."/redirector_posts.php";