<?php

$use_real_date = false;

function get_nearby_dates(){

    date_default_timezone_set('America/Lima');

    $fecha = date('Y-m-d');

    //$fecha = "2024-02-16";

    $fechasSemana = array();

    $fechaObj = new DateTime($fecha);

    // Obtener el día de la semana de la fecha dada (1 para lunes, 7 para domingo)

    $diaSemana = $fechaObj->format('N');

    // Restar días para llegar al lunes de esa semana

    $fechaObj->modify('-' . ($diaSemana - 1) . ' days');

    // Agregar las fechas de los próximos 7 días

    for ($i = 0; $i < 7; $i++) {

        $fechasSemana[strtolower($fechaObj->format('D'))] = $fechaObj->format('Y-m-d');

        $fechaObj->modify('+1 day');

    }

    return $fechasSemana;

}

function csv_get_data($egp_path){

    global $use_real_date;

    date_default_timezone_set('America/Lima');

    $skipped_first_row = false;

    $nearby_dates = get_nearby_dates();

    $data = array();

    if (($gestor = fopen($egp_path, 'r')) !== FALSE) {

        

        // Itera sobre cada fila del archivo

        while (($row = fgetcsv($gestor, 1000, ';')) !== FALSE) {

            $row = array_map("utf8_encode", $row);

            if(!$skipped_first_row){

                $skipped_first_row = true;

                continue;

            }

            $original_date = $row[0];

            if(!$use_real_date){

                $original_day_short = strtolower(date("D",strtotime($original_date)));    

                $new_date = $nearby_dates[$original_day_short]." ".date("H:i:s",strtotime($original_date));

            }

            else{

                $new_date = $original_date;

            }

            $data[] = array(

                "date"  => $new_date,

                "title" => $row[1],

            );

        }

        usort($data, function ($a, $b) {

            $fechaA = strtotime($a['date']);

            $fechaB = strtotime($b['date']);

        

            return $fechaA - $fechaB;

        });

    }

    return $data;

}

function egp_get_data($egp_path){

    global $use_real_date ;

    $current_date = null;

    date_default_timezone_set('America/Lima');

    

    $current_date = date("Y-m-d H:i:s");

    $current_day_short  = strtolower(date("D"));

    $data = csv_get_data($egp_path);

    $epg_out_data = array();

    foreach($data as $key=>$value){

        $date_full = $value["date"];

        $date_short_ck = strtolower(date("D",strtotime($date_full)));

        $date_ck = date("Y-m-d",strtotime($date_full));

        $date_full_final = isset($data[$key+1]) ? $data[$key+1]["date"] : $data[0]["date"] ;

        if(!$use_real_date){

            $inicio_ck = date("Y-m-d")." ".date("H:i:s",strtotime($date_full));

            $final_ck  = date("Y-m-d")." ".date("H:i:s",strtotime($date_full_final));

        }

        else{

            $inicio_ck = date("Y-m-d H:i:s",strtotime($date_full));

            $final_ck  = date("Y-m-d H:i:s",strtotime($date_full_final));

        }

        //ESTE CASO PARASARIA SI EL PROGRAMA TERMINA EL DIA SIGUIENTE

        if (strtotime($final_ck) < strtotime($inicio_ck)) {

            $final_ck = date("Y-m-d H:i:s", strtotime($final_ck . " +1 day"));

        }

        // Crear objetos DateTime

        $inicio_dt = new DateTime($inicio_ck);

        $fin_dt = new DateTime($final_ck);

        $comparar_dt = new DateTime($current_date);

        $is_now = false;

        if ($current_day_short == $date_short_ck  && $comparar_dt >= $inicio_dt && $comparar_dt <= $fin_dt) {

            $is_now = true;

        }

        $epg_out_data[] = array(

            "date"    => $date_full,

            "name"    => $value["title"],

            "day_num" => strtolower(date("N",strtotime($date_full))),

            "dm"      => strtolower(date("a",strtotime($date_full))),

            "inicio"  => date("H:i",strtotime($date_full)),

            "final"   => date("H:i",strtotime($date_full_final)),

            "is_now"  => $is_now,

        );

    }

    // Nuevo array para almacenar las agrupaciones

    $data_by_days = array();

    $data_by_days_and_dm = array();

    // Iterar sobre los datos originales

    foreach ($epg_out_data as $dato) {

        // Agrupar por 'day'

        $day_num = $dato['day_num'];

        // Agrupar por 'dm' dentro de 'day'

        $dm = $dato['dm'];

        // Verificar si ya existe la agrupación por 'day'

        if (!isset($data_by_days[$day_num])) {

            $data_by_days[$day_num] = array();

            $data_by_days_and_dm[$day_num] = array();

        }

        // Verificar si ya existe la agrupación por 'dm' dentro de 'day'

        if (!isset($data_by_days_and_dm[$day_num][$dm])) {

            $data_by_days_and_dm[$day_num][$dm] = array();

        }

        unset($dato['day_num']);

        // Agregar el dato al grupo correspondiente

        $data_by_days_and_dm[$day_num][$dm][] = $dato;

        $data_by_days[$day_num][] = $dato;

    }

    ksort($data_by_days);

    ksort($data_by_days_and_dm);

    $salida = array(

        "data_by_days"        => array_values($data_by_days),

        "data_by_days_and_dm" => array_values($data_by_days_and_dm),

        "current_day_num"     => date("N")-1,

    );

    return $salida;

}

function generate_programacion(){
    global $site_url,$image_url;
    global $folder_out;
    // $dias_x_nums = obtenerNumerosDias();
    
    $horarios_by_days = array(
        "1" => [],
        "2" => [],
        "3" => [],
        "4" => [],
        "5" => [],
        "6" => [],
        "7" => [],
    );
    
    //SE VA A USAR LA HORA LOCAL DEL WORDPRESS
    $current_time = current_time('timestamp');

    //EL NUMERO DEL DIA ACTUAL, SIENDO 1 PARA LUNES Y 7 PARA DOMINGO
    $current_day_N = strtolower(date("N",$current_time));

    // Obtener la hora actual en formato de 24 horas
    $current_hour = (int) date('G', $current_time);

    
    $current_date_full = date("Y-m-d H:i:s",$current_time);
    
    $today_date    = date("Y-m-d",$current_time);
    $tomorrow_date = date('Y-m-d',strtotime('+1 day',$current_time));
    
    
    $data_programs_imgs = array();

    $meta_query = [
        'relation' => 'AND',
        [
            'key'   => '_programa_es_programa',
            'value' => true,
        ],
    ];

    // Consulta para la taxonomía "category"
    $categorias = get_terms([
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'child_of'   => $programas_cat_id,
        'meta_query' => $meta_query,
    ]);

    $programacion = get_field('_horario_programacion', 'category_'.$categorias[2]->term_id);

    // var_dump($categorias); die();

    // Unir resultados
    $programas = array_filter(
        array_merge($categorias ?? [], $anexos ?? []),
        fn($item) => !is_null($item)
    );
       
    // var_dump($programas); die();

    
    foreach($programas as $key=>$programa){

        $horarios = [];

        $horarios = get_field('_horario_programacion', 'category_'.$programa->term_id);

        var_dump($horarios); die();


        foreach($horarios as $data_horario){

            $horarios_hora = $data_horario["horario"];

            $es_parte_sgte_dia = $horarios_hora["es_parte_sgte_dia"];
            
            //EL NUMERO DEL DIA DEL HORARIO, SIENDO 1 PARA LUNES Y 7 PARA DOMINGO
            foreach($data_horario["dias"] as $dia){

                $date_to_order = ($es_parte_sgte_dia ? $tomorrow_date : $today_date)." ".$horarios_hora["inicio"];

                $inicio_ck = ($es_parte_sgte_dia ? $tomorrow_date : $today_date)." ".$horarios_hora["inicio"];
                $final_ck  = ($es_parte_sgte_dia || $horarios_hora["termino"] < $horarios_hora["inicio"] ? $tomorrow_date : $today_date)." ".$horarios_hora["termino"];

                $inicio_dt = new DateTime($inicio_ck);
                $fin_dt = new DateTime($final_ck);
                $comparar_dt = new DateTime($current_date_full);

                $is_now = false;

                if ($current_day_N == $dia  && $comparar_dt >= $inicio_dt && $comparar_dt <= $fin_dt) {
                    $is_now = true;
                }
                
                $is_later = false;
                if(!$is_now && $current_day_N == $dia  && $comparar_dt <= $fin_dt){
                    $is_later = true;
                }

                $dps_portada_category_data = dps_portada_category_data($programa,$folder_out);

                $url = $programa->taxonomy == "programas_anexos" ? "javascript:void(0)" : $dps_portada_category_data["url"];
                
                $new_data = array(
                    "titulo"        => $programa->name,
                    "url"           => $url,
                    "image_src"     => $extras_programa["image_hor_medium_card"],
                    "inicio"        => $horarios_hora["inicio"],
                    "fin"           => $horarios_hora["termino"],
                    "date_to_order" => $date_to_order,
                    "is_now"        => $is_now,
                    "is_later"      => $is_later,
                    "descripcion"   => $programa->description,
                    "type"          => $programa->taxonomy
                );
                
                $horarios_by_days[$dia][] = $new_data;

            }

        }

    }

    if(count($horarios_by_days)){

        foreach($horarios_by_days as $key=>&$value){

            //ORDENAMOS CADA DIA POR LA FECHA PARA ORDENAR
            usort($value, function ($a, $b) {
                $fechaA = strtotime($a['date_to_order']);
                $fechaB = strtotime($b['date_to_order']);
            
                return $fechaA - $fechaB;
            });

        }

    }
    
    
    //SE ORDENAN PARA QUE QUEDE EL ORDEN DE LA SEMANA DEL 1 AL 7
    ksort($horarios_by_days);
    
    //COMO ESTO ES PHP, AHORA LAS DEJAMOS DEL 0 AL 6 AL QUITAR LAS KEYS NUMERICAS ORIGINALES
    $horarios_by_days = array_values($horarios_by_days);
    
    $daysOfWeek = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    
    //UNA VEZ TODO ORDENADO, CAMBIAMOS LAS KEYS POR LA VERSION CORTA DEL NOMBRE DEL DIA
    //POR EJEMPLO [0] => [mon] , [1] => [tue] Y ASI SUCESIVAMENTE
    $horarios_by_days = array_combine($daysOfWeek, $horarios_by_days);
    
    $salida = array(
        "current_day_short"   => $daysOfWeek[date("N",$current_time)-1],//NOS PUEDE SERVIR EN EL FRONT PARA TENER LA KEY DEL DIA ACTUAL
        "tomorrow_day_short"  => $daysOfWeek[date("N",$current_time)],
        // "dias_x_nums"         => $dias_x_nums,
    );

    $salida["horarios_cercanos"] = obtenerProgramasCercanos($horarios_by_days[$salida["current_day_short"]]);
    $salida["horarios_today"]    = $horarios_by_days[$salida["current_day_short"]];
    $salida["horarios_tomorrow"] = $horarios_by_days[$salida["tomorrow_day_short"]];
    $salida["data_by_days"]      = $horarios_by_days;

    setlocale(LC_TIME, 'es_ES.UTF-8');
    $current_time = current_time('timestamp');
    $formatted_date = strftime('%A %d', $current_time);

    $formatted_date = ucfirst($formatted_date);

    $salida["today_txt"] = $formatted_date;
    
    

    $formatted_date = strftime('%A %d',strtotime('+1 day',$current_time));

    $formatted_date = ucfirst($formatted_date);

    $salida["tomorrow_txt"] = $formatted_date;

    return $salida;
}

function obtener_data_by_days_simple($programas_cat_id='') {

    global $site_url,$image_url;

    // Hora local WP
    $current_timestamp = current_time('timestamp');
    $current_date_full = date("Y-m-d H:i:s",$current_timestamp);
    $current_day_num   = (int) date('N', $current_timestamp); // 1 (lun) - 7 (dom)
    $current_time_his  = date('H:i:s', $current_timestamp);

    // Inicializamos estructura de la semana
    $days_map = [
        1 => 'mon',
        2 => 'tue',
        3 => 'wed',
        4 => 'thu',
        5 => 'fri',
        6 => 'sat',
        7 => 'sun',
    ];

    $data_by_days = [
        'mon' => [],
        'tue' => [],
        'wed' => [],
        'thu' => [],
        'fri' => [],
        'sat' => [],
        'sun' => [],
    ];

    // Obtener categorías hijas que sean programas
    $programas = get_terms([
        'taxonomy'   => 'category',
        'hide_empty' => false,
        'child_of'   => $programas_cat_id,
        'meta_query' => [
            [
                'key'     => '_programa_es_programa',
                'value'   => true,
                'compare' => '='
            ]
        ]
    ]);

    // var_dump($programas); die();

    if (empty($programas) || is_wp_error($programas)) {
        return $data_by_days;
    }

    foreach ($programas as $programa) {

        $rtb_categoria = rtb_return_array_data_category( (object)$programa, 'medium', $site_url, $image_url,$search_url);

        $horario = get_field('_horario_programacion', 'category_' . $programa->term_id);

        if (!$horario || empty($horario['_programa_activo'])) {
            continue;
        }

        foreach ($horario['_dias_programacion'] as $dia_num) {

            $dia_num = (int) $dia_num;

            if (!isset($days_map[$dia_num])) {
                continue;
            }

            $day_key = $days_map[$dia_num];

            $inicio = $horario['_hora_emision_programa'];
            $fin    = $horario['_hora_termino_programa'];

            $is_now   = false;
            $is_later = false;

            // Solo evaluamos "now" y "later" si es el día actual
            if ($dia_num === $current_day_num) {

                // is_now → hora actual entre inicio y fin
                if ($current_time_his >= $inicio && $current_time_his <= $fin) {
                    $is_now = true;
                }

                // is_later → aún no empieza
                if ($current_time_his < $inicio) {
                    $is_later = true;
                }
            }

            $data_by_days[$day_key][] = [
                'titulo'        => $programa->name,
                'url'           => $rtb_categoria['url'],
                'imagen_src'    => $rtb_categoria['imagen_portrait_src'],
                'slug'          => $programa->slug,
                'descripcion'   => $programa->description,
                'inicio'        => $inicio,
                'fin'           => $fin,
                'date_to_order' => date("Y-m-d H:i:s", $current_timestamp),
                'is_now'        => $is_now,
                'is_later'      => $is_later,
                'type'          => $programa->taxonomy
            ];
        }
    }

    // Ordenar cada día por hora de inicio
    foreach ($data_by_days as &$day_programs) {
        usort($day_programs, function ($a, $b) {
            return strcmp($a['inicio'], $b['inicio']);
        });
    }

    // var_dump($data_by_days); die();

    return $data_by_days;
}
