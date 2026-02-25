<?php

function ApiVotosConcursos(){

    //REVISAMOS SI ID_DPS VIENE CON DATOS, SI VIENE CON DATOS LO CONSIDERAMOS COMO SPAM
    //YA QUE ES UN CAMPO OCULTO QUE NO DEBERIA LLENARSE
    //DEVOLVEMOS UN MENSAJE DE EXITO SOLO PARA DESPISTAR

    $trampa_dps = isset($_POST['id_dps']) ? $_POST['id_dps'] : '' ;

    if($trampa_dps!=''){
        $data_return = [
            'status' => 'ok',
            'msg'    => 'El voto fue ingresado correctamente',
        ];
    
        wp_send_json($data_return);
        return;
    }


    //REVISAMOS QUE EL VOTO ESTE EN FECHA

    $hoy = date_i18n("Y-m-d H:i");
    $fecha_inicio_votacion  = "2022-11-18 00:00";
    $fecha_termino_votacion = "2022-11-25 17:00";

    $voto_en_fecha =  ( $hoy >= $fecha_inicio_votacion && $hoy <= $fecha_termino_votacion ) ? true : false ;

    if($voto_en_fecha==false){
        $data_return = [
            'status' => 'error',
            'msg'    => 'No se aceptan votos para este concurso en esta fecha',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE ID DEL SITIO SEA CORRECTO

    $site_id = $_POST['site'];
    if ($site_id!=1) {
        $data_return = [
            'status' => 'error',
            'msg'    => 'Datos Incorrectosss',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE VENGA EL MAIL DEL VOTANTE
    if( !isset($_POST['email_votante']) || empty($_POST['email_votante']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'No email',
        ];
        wp_send_json($data_return);
        return;
    }
    
    //REVISAMOS QUE VENGA EL ID DEL PARTICIPANTE
    if( !isset($_POST['id_participante']) || empty($_POST['id_participante']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Faltan datos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE VENGA EL ID DEL CONCURSO
    if( !isset($_POST['id_concurso']) || empty($_POST['id_concurso']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Faltan datos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE EL EMAIL TENGA LA ESTRUCTURA CORRECTA

    $email = $_POST['email_votante'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $data_return = [
            'status' => 'error',
            'msg'    => 'Datos Incorrectos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE EL PARTICIPANTE EXISTA

    $id_participante = $_POST['id_participante'];
    $id_participante = is_numeric($id_participante) ? (int) $id_participante : false;

    if($id_participante==false || get_post_status($id_participante)==false){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Datos Incorrectos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE EL CONCURSO EXISTA

    $id_concurso = $_POST['id_concurso'];
    $id_concurso = is_numeric($id_concurso) ? (int) $id_concurso : false;

    if($id_concurso==false || !term_exists($id_concurso, 'categoria_concurso')){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Datos Incorrectos',
        ];
        wp_send_json($data_return);
        return;
    }

    global $wpdb;

    $table_name = 'contest_votes';

    //VALIDAMOS QUE SEA EL PRIMER VOTO DEL EMAIL EN EL CONCURSO

    $voto_unico = true;

    $email_voto_anterior = $wpdb->get_var(
        $wpdb->prepare(
            "
                SELECT email_voter
                FROM $table_name
                WHERE site_id = %d
                AND category_contest_id = %d
                AND email_voter = %s
                LIMIT 1
            ",
            array(
                $site_id,
                $id_concurso,
                $email
            )
        )
    );

    if($email==$email_voto_anterior){
        $data_return = [
            'status' => 'error',
            'msg'    => 'No se acepta otro voto',
        ];
        wp_send_json($data_return);
        return;
    }

    //INGRESAMOS EL VOTO

    $data = array(
        "site_id"             => $site_id,
        "category_contest_id" => $id_concurso,
        "email_voter"         => $email,
        "id_competitor"       => $id_participante,
    );
    
    $format = array('%d','%d','%s','%d');
    
    $result_check = $wpdb->insert($table_name,$data,$format);

    if($result_check){
        $data_return = [
            'status' => 'ok',
            'msg'    => 'El voto fue ingresado correctamente',
        ];
    }
    else{
        $data_return = [
            'status' => 'error',
            'msg'    => 'Hubo un error al ingresar el voto, favor intentar nuevamente',
        ];
    }

    wp_send_json($data_return);
    return;

}

$multisite_bool = is_multisite();

if($multisite_bool){
    switch_to_blog(1);//ESTO ES SOLO EN CAROLINA
}

ApiVotosConcursos();

if($multisite_bool){
    restore_current_blog();
}