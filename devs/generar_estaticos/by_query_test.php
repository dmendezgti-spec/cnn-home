<?php
//EJECUTAR VIA SSH (PUTTY), YA QUE PUEDE DAR TIMEOUTS POR NAVEGADOR

include __DIR__."/../../wp-load.php";

@ini_set("memory_limit","1024M");

$user_id = 1;

$user = get_userdata( $user_id );

if ( ! $user || ! in_array( 'administrator', (array) $user->roles ) ) {
    die("No");
}

wp_set_current_user($user_id);//EL ADMIN, SI NO SETEAMOS UN USER POTENTE, PUEDE QUE EL UPDATE POST DE MAS ABAJO NO FUNCIONE

function update_posts_by_conditions(){

    //COMPROBAMOS QUE ESTE ACTIVO EL PLUGIN DE ESTATICOS
    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') ){
        return false;
    }

    $folder_out = get_option('dashboard_static_html_basepath_save', '');

    //COMPORBAMOS QUE ESTE SETEADA LA CARPETA DE SALIDA
    if( empty($folder_out) ){
        return false;
    }

    $it = new RecursiveDirectoryIterator($folder_out);

    $limit = 100;
    $count = 1;

    // Loop through files
    foreach(new RecursiveIteratorIterator($it) as $file) {

        //COMPROBAMOS QUE SEAN SOLO ARCHIVOS HTML LOS QUE SEGUIREMOS ANALIZANDO

        if ($file->getExtension() == 'html') {
            
            $path_name = $file->getPathname();
    
            $path_name = str_replace('\\','/',$path_name);
    
            //COMPROBAMOS QUE $path_name CORRESPONDA A NOTAS ( TIENEN YYYY/mm/dd en el path )

            $is_post = has_date($path_name);

            
            if($is_post){

                $content = file_get_contents($path_name);

                if (strpos($content, '.com') !== false && strpos($content, "var='url_redirect' value='0'") !== false) {
                    if (preg_match("/<!--#set\s+var='post_id'\s+value='(\d+)'/", $content, $matches)) {

                        if($count>$limit){
                            break;
                        }

                        $post_id = $matches[1];
                        
                        $post_data = array(
                            'ID' => $post_id,
                        );
                       
                        //wp_update_post($post_data);//COMO SOLO SE ESTA SEPARANDO UN WP ESTATICO, SOLO DEBEMOS ACTUALIZAR EL POST, YA QUE TIENE TODOS LOS DATOS ( CATEGORIA URL Y DEMAS )
                    
                        $avance++;
                    
                        echo $path_name;
                        break;

                        $count++;

                    }
                    //break;
                }


            }
    
    
        }
    }

}


function has_date($string) {
    preg_match('/[0-9]{4}\/[0-9]{2}\/[0-9]{2}/', $string, $output_array);

    if(count($output_array)){
        return true;
    }
    else{
        return false;
    }

}

update_posts_by_conditions();