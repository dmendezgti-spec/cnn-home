<?php

function menu_item_data($item,$categories_portadas){


    global $search_url,$site_url;

    $url = $item->url;

    if(isset($item->object) && $item->object=='category'){
       //OBTENEMOS LA CATEGORIA
       $id_category = abs((int)$item->object_id);
       $category = get_category($id_category);

       $url = get_category_page_url($category,$categories_portadas,$site_url,$search_url);
    }

    if(isset($item->object) && $item->object=='post_tag'){
        //OBTENEMOS LA CATEGORIA
        $id_tag = abs((int)$item->object_id);
        $tag = get_tag($id_tag);
 
        $url = get_tag_page_url($tag,$site_url,$search_url);
    }


    if (substr($url, -1) != '/') {
        $url = rtrim($url) . '/';
    }

    $data = array(
        "name"   => $item->title,
        "url"    => $url,
        "target" => $item->target,
    );

    return $data;

}

function cron_menu_desktop(){
    global $wpdb;
    global $templateBlogElmoMenus;
    global $site_url, $image_url, $search_url, $folder_out, $folder_global_out;

    $backend_site_url = site_url();
  
    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        return false;

    $dashboard_static_html_path_templates = get_option('dashboard_static_html_path_templates', false);
    if(empty($dashboard_static_html_path_templates))
        return false;
    if( empty($folder_global_out) )
        return false;

    //CONFIG FILE AND FOLDER INDEX
    $dashboard_static_html_path_templates = $dashboard_static_html_path_templates.'/desktop';
    $folder_global_out                    = $folder_global_out.'/desktop';

    $device                               = 'desktop';

    if( empty($folder_out) )
        return false;

    if( empty($site_url) )
        return false;

    if( empty($image_url) )
        $image_url = $site_url;

    if( empty($search_url) )
        $search_url = $site_url;

    if( !is_dir($folder_out) ){
        wp_mkdir_p($folder_out);
        @chmod($folder_out, 0755);
    }

    if( !is_dir($folder_global_out) ){
        wp_mkdir_p($folder_global_out);
        @chmod($folder_global_out, 0755);
    }

    $folder_includes_sections = $dashboard_static_html_path_templates.'/sections';
    if( !is_dir($folder_includes_sections) ){
        wp_mkdir_p($folder_includes_sections);
        @chmod($folder_includes_sections, 0755);
    }

    $folder_includes_menus = $folder_includes_sections.'/generated/menus';
    if( !is_dir($folder_includes_menus) ){
        wp_mkdir_p($folder_includes_menus);
        @chmod($folder_includes_menus, 0755);
    }

    $dashboard_static_html_categories_category   = get_option( 'dashboard_static_html_categories_category', '' );
    if(empty($dashboard_static_html_categories_category))
        return false;

    $categories_url  = unserialize($dashboard_static_html_categories_category);

    $all_menus = array();

    //MENU PRINCIPAL
    $main_menu = get_menu_items_by_registered_slug("main-menu");
    $all_menus['menu_main'] = $main_menu;

    //MENU PRINCIPAL DEPORTES
    $main_menu = get_menu_items_by_registered_slug("deportes-menu");
    $all_menus['menu_deportes'] = $main_menu;

    //MENU PRINCIPAL NOTICIAS
    $main_menu = get_menu_items_by_registered_slug("noticias-menu");
    $all_menus['menu_noticias'] = $main_menu;

    //MENU FOOTER
    $footer_menu = get_menu_items_by_registered_slug("main-footer");
    $all_menus['footer_main'] = $footer_menu;

    //MENU FOOTER DEPORTES
    $footer_menu = get_menu_items_by_registered_slug("deportes-footer");
    $all_menus['footer_deportes'] = $footer_menu;

    //MENU FOOTER NOTICIAS
    $footer_menu = get_menu_items_by_registered_slug("noticias-footer");
    $all_menus['footer_noticias'] = $footer_menu;
    
    if(!$all_menus){
        die("Error al obtener menu");
    }

    $tag_base = get_option('tag_base');
    $tag_base = $tag_base ? $tag_base : "tag";

    $tag_base_url = $backend_site_url."/".$tag_base."/";

    //OBTENEMOS LAS CATEGORIAS DE PORTADAS

    foreach ($all_menus as $key => $item_menu) {

        $menu_items = array();

        foreach($item_menu as $item){

            $childrens = array();

            if(isset($item->children) && count($item->children)>0){
                foreach($item->children as $children){

                    $child_item = menu_item_data($children,$categories_url);

                    $childrens[] = $child_item;
                }
            }

            $menu_item = menu_item_data($item,$categories_url);

            $menu_item["childrens"] = $childrens;

            $menu_items[] = $menu_item;

        }

        $section = explode('_',$key);

        if (str_contains($key, 'menu')) {
            $html_items = $templateBlogElmoMenus->menu_principal($menu_items,"desktop", $section[1]);
        } elseif (str_contains($key, 'footer')) {
            $html_items = $templateBlogElmoMenus->menu_footer($menu_items,"desktop", $section[1]);
        }

        @file_put_contents($folder_includes_menus."/$key.html",$html_items);

    }


    $data_index_post = array();

    $header_marquee = get_field('header_marquee','option');

    foreach($header_marquee as $key => $marquee):
        if( (int)$marquee['tipo_marquee']=== 1 ):
            $data_index_post[] = array(
                                        'titulo' => $marquee['texto_marquee'], 
                                        'url' => $marquee['enlace_marquee']
                                    );
        else:
            foreach($marquee['entradas_marquee'] as $key2 => $nota):
                $post_data = rtb_return_array_data_post( (object)$nota, 'thumdnail', $site_url, $image_url,$search_url);
                $data_index_post[] = array(
                                        'titulo' => $post_data['titulo'], 
                                        'url' => $post_data['url']
                                    );
            endforeach;
        endif; 
    endforeach;

    $html_items = $templateBlogElmoMenus->header_marquee($data_index_post,"desktop");

    @file_put_contents($folder_includes_menus."/marquee.html",$html_items);
    
    return true;
}


function cron_menu_mobile(){
    global $wpdb;
    global $templateBlogElmoMenus;
    global $site_url, $image_url, $search_url, $folder_out, $folder_global_out;

    $backend_site_url = site_url();
  
    if ( !is_plugin_active('dashboard_static_html/dashboard_static_html.php') )
        return false;

    $dashboard_static_html_path_templates = get_option('dashboard_static_html_path_templates', false);
    if(empty($dashboard_static_html_path_templates))
        return false;
    if( empty($folder_global_out) )
        return false;

    //CONFIG FILE AND FOLDER INDEX
    $dashboard_static_html_path_templates = $dashboard_static_html_path_templates.'/mobile';
    $folder_global_out                    = $folder_global_out.'/mobile';

    $device                               = 'mobile';

    if( empty($folder_out) )
        return false;

    if( empty($site_url) )
        return false;

    if( empty($image_url) )
        $image_url = $site_url;

    if( empty($search_url) )
        $search_url = $site_url;

    if( !is_dir($folder_out) ){
        wp_mkdir_p($folder_out);
        @chmod($folder_out, 0755);
    }

    if( !is_dir($folder_global_out) ){
        wp_mkdir_p($folder_global_out);
        @chmod($folder_global_out, 0755);
    }

    $folder_includes_sections = $dashboard_static_html_path_templates.'/sections';
    if( !is_dir($folder_includes_sections) ){
        wp_mkdir_p($folder_includes_sections);
        @chmod($folder_includes_sections, 0755);
    }

    $folder_includes_menus = $folder_includes_sections.'/generated/menus';
    if( !is_dir($folder_includes_menus) ){
        wp_mkdir_p($folder_includes_menus);
        @chmod($folder_includes_menus, 0755);
    }

    $dashboard_static_html_categories_category   = get_option( 'dashboard_static_html_categories_category', '' );
    if(empty($dashboard_static_html_categories_category))
        return false;

    $categories_url  = unserialize($dashboard_static_html_categories_category);

    $all_menus = array();

    //MENU PRINCIPAL
    $main_menu = get_menu_items_by_registered_slug("main-menu");
    $all_menus['menu_main'] = $main_menu;

    //MENU PRINCIPAL DEPORTES
    $main_menu = get_menu_items_by_registered_slug("deportes-menu");
    $all_menus['menu_deportes'] = $main_menu;

    //MENU PRINCIPAL NOTICIAS
    $main_menu = get_menu_items_by_registered_slug("noticias-menu");
    $all_menus['menu_noticias'] = $main_menu;

    //MENU FOOTER
    $footer_menu = get_menu_items_by_registered_slug("main-footer");
    $all_menus['footer_main'] = $footer_menu;

    //MENU FOOTER DEPORTES
    $footer_menu = get_menu_items_by_registered_slug("deportes-footer");
    $all_menus['footer_deportes'] = $footer_menu;

    //MENU FOOTER NOTICIAS
    $footer_menu = get_menu_items_by_registered_slug("noticias-footer");
    $all_menus['footer_noticias'] = $footer_menu;

    // var_dump($all_menus); die();
    
    if(!$main_menu){
        die("Error al obtener menu");
    }

    $tag_base = get_option('tag_base');
    $tag_base = $tag_base ? $tag_base : "tag";

    $tag_base_url = $backend_site_url."/".$tag_base."/";

    //OBTENEMOS LAS CATEGORIAS DE PORTADAS



    //OBTENEMOS LAS CATEGORIAS DE PORTADAS

    foreach ($all_menus as $key => $item_menu) {

        $menu_items = array();

        foreach($item_menu as $item){

            $childrens = array();

            if(isset($item->children) && count($item->children)>0){
                foreach($item->children as $children){

                    $child_item = menu_item_data($children,$categories_url);

                    $childrens[] = $child_item;
                }
            }

            $menu_item = menu_item_data($item,$categories_url);

            $menu_item["childrens"] = $childrens;

            $menu_items[] = $menu_item;

        }

        $section = explode('_',$key);

        if (str_contains($key, 'menu')) {
            $html_items = $templateBlogElmoMenus->menu_principal($menu_items,"desktop", $section[1]);
        } elseif (str_contains($key, 'footer')) {
            $html_items = $templateBlogElmoMenus->menu_footer($menu_items,"desktop", $section[1]);
        }

        @file_put_contents($folder_includes_menus."/$key.html",$html_items);

    }

    $data_index_post = array();

    $header_marquee = get_field('header_marquee','option');

    foreach($header_marquee as $key => $marquee):
        if( (int)$marquee['tipo_marquee']=== 1 ):
            $data_index_post[] = array(
                                        'titulo' => $marquee['texto_marquee'], 
                                        'url' => $marquee['enlace_marquee']
                                    );
        else:
            foreach($marquee['entradas_marquee'] as $key2 => $nota):
                $post_data = rtb_return_array_data_post( (object)$nota, 'thumdnail', $site_url, $image_url,$search_url);
                $data_index_post[] = array(
                                        'titulo' => $post_data['titulo'], 
                                        'url' => $post_data['url']
                                    );
            endforeach;
        endif; 
    endforeach;

    $html_items = $templateBlogElmoMenus->header_marquee($data_index_post,"desktop");

    @file_put_contents($folder_includes_menus."/marquee.html",$html_items);
    
    return true;
}

