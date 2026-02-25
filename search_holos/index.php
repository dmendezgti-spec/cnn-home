<?php

    if(isset($_GET["show_only_request"]) && $_GET["show_only_request"]==1){

        unset($_REQUEST["show_only_request"]);
        var_dump($_REQUEST); die();
    }

     //ini_set('display_errors', 1);
     //ini_set('display_startup_errors', 1);
     //error_reporting(E_ALL);
    // INCLUIMOS ARCHIVOS

    @include_once __DIR__."/../config.php";
    @include_once __DIR__."/../_includes/libs/vendor/autoload.php";
    @include_once __DIR__."/../_includes/versions/v1/functions_global.php";
    @include_once __DIR__."/../_includes/config.php";
    @include_once __DIR__."/../_includes/constructor.php";
    @include_once __DIR__."/../_includes/models/Entity/options.php";
    @include_once __DIR__."/../_includes/models/Entity/terms.php";
    @include_once __DIR__."/../_includes/models/Entity/users.php";
    @include_once __DIR__."/../_includes/models/Entity/coauthors.php";
    @include_once __DIR__."/../_includes/models/Entity/posts.php";
    @ini_set("memory_limit","256M");
    // ASIGNAMOS

    $prefix          = 'wp_'; //PREFIJO DEL SITIO

    $path_image_site = '';
    $conexionDB      = new conexionDB();
    $db_adapter      = $conexionDB->getDBAdapter();
    $modelOptions    = new modelOptions($db_adapter, $prefix);
    $modelTerms      = new modelTerms($db_adapter, $prefix);
    $modelPosts      = new modelPosts($db_adapter, $prefix);
    $modelCoAuthors  = new modelCoAuthors($db_adapter, $prefix);
    $modelUsers      = new modelUsers($db_adapter);//USER, USA PREFIJO POR DEFECTO "WP_"

    // OBTENEMOS CONFIGURACION

    $site_url            = $modelOptions->getValue('dashboard_static_html_url_front', '');
    $search_url          = $modelOptions->getValue('dashboard_static_html_url_search', '');
    $image_url           = $modelOptions->getValue('dashboard_static_html_url_image', '');
    $path_globals_aux    = $modelOptions->getValue('dashboard_static_html_path_globals', '');
    $path_static         = $modelOptions->getValue('dashboard_static_html_basepath_save', '');
    $folder_template_aux = $modelOptions->getValue('dashboard_static_html_path_templates', '');
    $folder_banners      = $folder_template_aux.'/globals/banners_static';
    // var_dump($image_url); die();
    if( empty($site_url) )
        exit('El sitio no esta configurado aún.');

    if( empty($path_static) )
        exit('El sitio no esta configurado aún.');

    if( empty($image_url) )
        $image_url  = $site_url;

    // if( empty($search_url) )
    //     $search_url = $site_url;

    $search_url = $site_url;
    $search_url_tmp = $search_url;
    

    if( empty($path_globals_aux) )
        exit('El sitio no esta configurado aún.');

    $name_by_device  = 'desktop';
    $path_globals    = $path_globals_aux.'/desktop';
    $folder_template = $folder_template_aux.'/desktop';
    if (stripos($_SERVER['HTTP_USER_AGENT'],"iPhone")  !== false 
        or stripos($_SERVER['HTTP_USER_AGENT'],"iPad") !== false 
        or stripos($_SERVER['HTTP_USER_AGENT'],"iPod") !== false 
        or stripos($_SERVER['HTTP_USER_AGENT'],"Android")  !== false ) {

            $name_by_device  = 'mobile';
            $path_globals    = $path_globals_aux.'/mobile';
            $folder_template = $folder_template_aux.'/mobile';

    }

    // ARCHIVO QUE PROCESA LA QUERY
    @include_once __DIR__."/execute_query.php";

    // AGREGAMOS VARIABLES SSI IMPRIMIENDOLAS CON PHP
    echo '<!--#set var="query_vars" value="$QUERY_STRING" --><!--#set var="request_uri" value="$REQUEST_URI" --><!--#set var="user_agent_client" value="$HTTP_USER_AGENT" --><!--#set var="referer_uri" value="$HTTP_REFERER" -->';
    
    // INCLUIMOS EL SETTING PRINCIPAL
    @include_once $path_static."/settings.html";
    
    // INCLUIMOS EL TEMPLATE SEGUN EL DEVICE
    /*

    switch ($name_by_device) {

        case 'mobile':
            if( isset($name_category) && isset($name_category['parent']) && $name_category['parent'] == 9)
                @include_once $folder_template."/list_programs.php";
            elseif( isset($name_category) && isset($name_category['parent']) && $name_category['parent'] == 52)
                @include_once $folder_template."/list_programs.php";
            else
                @include_once $folder_template."/list.php";
        
        default:
            if( isset($name_category) && isset($name_category['parent']) && $name_category['parent'] == 9)
                @include_once $folder_template."/list_programs.php";
            elseif( isset($name_category) && isset($name_category['parent']) && $name_category['parent'] == 52)
                @include_once $folder_template."/list_programs.php";
            elseif(isset($type) && $type == 'avisos-legales')
                @include_once $folder_template."/avisos-legales.php";
            else
                @include_once $folder_template."/list.php";
            break;
    }

    */

    // INCLUIMOS EL TEMPLATE SEGUN EL DEVICE

    switch ($name_by_device) {

        case 'mobile':

            if( isset($category) && !empty($category) )
                @include_once $folder_template."/category.php";
            else
                @include_once $folder_template."/list.php";
            break;
        

        default:

            if( isset($category) && !empty($category) )
                @include_once $folder_template."/category.php";
            else
                @include_once $folder_template."/list.php";
            break;
    }

    //**************************************

    // CERRAMOS CONEXION

    //$conexionDB->closeDB($db_adapter);
    $db_adapter->getDriver()->getConnection()->disconnect();
    //**************************************

?>

