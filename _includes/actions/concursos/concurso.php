<?php

function ApiGuardarEnFlamigno(){

    wp_set_current_user(1);//EL ADMIN

    //REVISAMOS SI ID_DPS VIENE CON DATOS, SI VIENE CON DATOS LO CONSIDERAMOS COMO SPAM
    //YA QUE ES UN CAMPO OCULTO QUE NO DEBERIA LLENARSE
    //DEVOLVEMOS UN MENSAJE DE EXITO SOLO PARA DESPISTAR

    $trampa_dps = $_POST['id_dps'];

    if($trampa_dps!=''){
        $data_return = [
            'status' => 'ok',
            'msg'    => 'El voto fue ingresado correctamente',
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

    $concurso = get_term_by("id",$id_concurso,"categoria_concurso");
    
    //REVISAMOS QUE EL FORMULARIO ESTE EN FECHA

    $hoy = date_i18n("Y-m-d H:i");

    $fecha_inicio_ingreso  = get_term_meta($concurso->term_id, '_fecha_inicio', true);
    $fecha_termino_ingreso = get_term_meta($concurso->term_id, '_fecha_termino', true);

    $ingreso_en_fecha = ( $hoy >= $fecha_inicio_ingreso && $hoy <= $fecha_termino_ingreso ) ? true : false ;

    if($ingreso_en_fecha==false){
        $data_return = [
            'status' => 'error',
            'msg'    => 'No se aceptan formularios para este concurso en esta fecha',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE ID DEL SITIO SEA CORRECTO

    // $site_id = $_POST['site'];
    // $allowed_values = [1, 3];

    // if (!in_array($site_id, $allowed_values)) {
    //     $data_return = [
    //         'status' => 'error',
    //         'msg'    => 'Datos Incorrectos',
    //     ];
    //     wp_send_json($data_return);
    //     return;
    // }

    //REVISAMOS QUE VENGA EL MAIL 
    if( !isset($_POST['email']) || empty($_POST['email']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'No email',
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

    //REVISAMOS QUE VENGA EL NOMBRE
    if( !isset($_POST['nombre']) || empty($_POST['nombre']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Faltan datos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE VENGA EL TELEFONO
    if( !isset($_POST['telefono']) || empty($_POST['telefono']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Faltan datos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE VENGA EL RUT
    if( !isset($_POST['rut']) || empty($_POST['rut']) ){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Faltan datos',
        ];
        wp_send_json($data_return);
        return;
    }

    //REVISAMOS QUE EL EMAIL TENGA LA ESTRUCTURA CORRECTA

    $email = $_POST['email'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $data_return = [
            'status' => 'error',
            'msg'    => 'Datos Incorrectos',
        ];
        wp_send_json($data_return);
        return;
    }

    
    //VALIDAMOS QUE SEA EL PRIMER FORMULARIO DEL EMAIL EN EL CONCURSO

    $rut = $_POST['rut'];

    $args = array(
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'offset'         => 0,
        'post_type'      => 'flamingo_inbound',
        'post_status'    => 'publish',
        'meta_query'     => array(
            array(
                'key'   => '_field_rut',
                'value' => $rut, // El valor de RUT
            ),
        ),
        'tax_query'      => array(
            array(
                'taxonomy' => 'flamingo_inbound_channel', // Nombre de la taxonomía
                'field'    => 'slug',                    // Usamos el slug del término
                'terms'    => $concurso->slug,         // Slug del término
            ),
        ),
    );
    
    
    $query      = new WP_Query( $args );
    $post_query = $query;
    wp_reset_postdata();

    $total = $post_query->found_posts;

    if($total>0){
        $data_return = [
            'status' => 'error',
            'msg'    => 'Usted ya habia ingresado un formulario con anterioridad',
        ];
        wp_send_json($data_return);
        return;
    }


    //CREAMOS EL CONTENIDO PARA FLAMINGO

    $subject = "e-mail de ".$email." para el concurso : ".$concurso->name;

    $postarr = array(
        'post_type'    => "flamingo_inbound",
        'post_status'  => "publish",
        'post_title'   => $subject,
        'post_content' => "",
    );

    $post_id = wp_insert_post($postarr);

    $from = $_POST['nombre']." <".$email.">";

    update_post_meta($post_id,'_subject',$subject);
    update_post_meta($post_id,'_from',$from);

    //SETEAMOS EL TEMPLATE DE LOS FIELDS

    $fields = array(
        "nombre"   => "N",
        "email"    => "N",
        "asunto"   => "N",
        "telefono" => "N",
        "rut"  => "N",
    );

    update_post_meta($post_id,'_fields',$fields);

    //DEBEN TENER DESPUES DE _field_ EL MISMO NOMBRE QUE EN FIELDS
    update_post_meta($post_id,'_field_nombre',$_POST['nombre']);
    update_post_meta($post_id,'_field_email',$email);
    update_post_meta($post_id,'_field_asunto',$subject);
    update_post_meta($post_id,'_field_telefono',$_POST['telefono']);
    update_post_meta($post_id,'_field_rut',$_POST['rut']);


    //SETEAMOS LOS VALORES DE LOS META

    $metas_values = array(
        "remote_ip"     => $_SERVER['REMOTE_ADDR'],
        "user_agent"    => $_SERVER['HTTP_USER_AGENT'],
        "url"           => $_SERVER['REQUEST_SCHEME']."//".$_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"],
        "date"          => date_i18n("d F, Y"),
        "time"          => date_i18n("H:i:s a"),

    );

    update_post_meta($post_id,'_meta',$metas_values);


    $flamingo_channel_taxonomy = "flamingo_inbound_channel";

    if($concurso){
        $concurso_channel = get_term_by("slug",$concurso->slug,$flamingo_channel_taxonomy);
        if(!$concurso_channel){
            //CREAMOS EL CHANNEL PARA EL CONCURSO

            $args = array(
                "slug" => $concurso->slug
            );

            $concurso_channel = wp_insert_term($concurso->name,$flamingo_channel_taxonomy,$args);
        }
        else{
            $concurso_channel = $concurso_channel->term_id;
        }

    }

    wp_set_object_terms( $post_id,$concurso_channel,$flamingo_channel_taxonomy);

    //REVISAMOS EL ESTADO DEL EMAIL EN EL DIRECTORIO DE FLAMINGO

    $args = array(
        'fields'         => 'ids',
        'posts_per_page' => 1,
        'offset'         => 0,
        'post_type'      => 'flamingo_contact',
        'post_status'    => 'publish',
        'meta_query' => array(
            array(
                'key' => '_email',
                'value' => $email,
            )
        )
    );
    
    $query      = new WP_Query( $args );
    $post_query = $query;
    wp_reset_postdata();

    $total = $post_query->found_posts;

    if($total>0){
        $contact_id = $post_query->posts[0];//YA QUE SOLO TRAJIMOS EL ID EN FIELDS EN LA QUERY
    }
    else{
        //CREAMOS EL CONTACTO USANDO EL EMAIL
        //ACTUALIZAMOS EL CONTACTO EMAIL
        $postarr = array(
            'post_type'    => "flamingo_contact",
            'post_status'  => "publish",
            'post_title'   => $email,
            'post_content' => "",
        );
    
        $contact_id = wp_insert_post($postarr);

        update_post_meta($contact_id,'_email',$email);

    }

    update_post_meta($contact_id,'_props',[]);
    update_post_meta($contact_id,'_name',$_POST['nombre']);
    update_post_meta($contact_id,'_last_contacted',date_i18n("Y-m-d H:i:s"));

   
    $data_return = [
        'status' => 'ok',
        'msg'    => 'Listo! Ya estás participando en el '.$concurso->name,
    ];

    wp_send_json($data_return);
    return;

}

$multisite_bool = is_multisite();

if($multisite_bool){
    switch_to_blog($_POST['site']);//ESTO ES SOLO EN CAROLINA
}

ApiGuardarEnFlamigno();

if($multisite_bool){
    restore_current_blog();
}