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