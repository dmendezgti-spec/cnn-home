<?php



/*

Plugin Name:Ordena los home del sitio

Plugin URI: https://digitalproserver.com/

Description: Añade una opción personalizada para ordenar el home

Version: 0.0.1

Author: David Martinez Villalobos

*/



include __DIR__.'/acf/acf.php';

include __DIR__.'/dir_script.php';



//**************************************************************************************

/*MENU PARA INGRESAR LOS POST DE PLANTILLAS A EXPORTAR"*/

//**************************************************************************************

add_action( 'admin_menu', 'wp_register_menu_orden_bloques_dps' );

function wp_register_menu_orden_bloques_dps() {

    add_menu_page(

        __( 'Orden Páginas', 'textdomain' ),

        'Orden Páginas',

        // 'manage_options',
        'edit_posts',

        'editar-bloques-dps',

        '',

        'dashicons-editor-kitchensink',

        8

    );

}



add_action( 'init', 'cpt_orden_bloques_dps' );

function cpt_orden_bloques_dps() {

    $args = array(

        'public' => true,

        'label' => 'Administrar orden páginas',

        'menu_icon' => 'dashicons-bank',

        'supports' => array('title'),

        'publicly_queryable' => false, //quita vista previa, enlaces permanentes

        'show_in_menu' => 'editar-bloques-dps'

    );

    register_post_type( 'bloques_dps', $args );

}







//**************************************************************************************

/*TRAE LOS CUSTOM POST AL SELECTOR"*/

//**************************************************************************************



function load_type_post_select( $field ) {



    $group = acf_get_field_group(9);
    // $group = acf_get_field_group(1585692);

    $fields = acf_get_fields($group);



    $type_post_edit = array();



    foreach ($fields as $key => $value) {

        $type_post_edit[$value['key']] = $value['label'];

    }



    $field['required'] = true;

    $field['choices'] = $type_post_edit;

    return $field;

}



add_filter('acf/load_field/name=_dps_selector_de_tipo_bloque', 'load_type_post_select');



//**************************************************************************************

/*AGREGA LA FUNCIONALIDAD DE LLENAR EL SELECT CON LOS CAMPOS PERSONALIZADO"*/

//**************************************************************************************





add_action('acf/input/admin_footer', 'my_acf_input_admin_footer');

function my_acf_input_admin_footer() {

    $screen = get_current_screen();



    if ( $screen->post_type == "bloques_dps") {



    	?>

			<script type="text/javascript">

				var admin_ajax = '<?php echo admin_url('admin-ajax.php'); ?>';

                var plugin_dir = '<?php echo plugin_dir_url(__FILE__); ?>';

			</script>

		<?php



        echo '<script src="'.plugin_dir_url(__FILE__).'public/js/getFieldsPost.js?r='.rand(1,9999).'"></script>';

    }

}



//**************************************************************************************

/*AL GUARDAR SE CREA LA MAGIA"*/

//**************************************************************************************



function generate_load_script(){



    $args = array(

          'posts_per_page' => -1,

          'orderby'        => 'post_date',

          'order'          => 'DESC',

          'post_status'    => 'publish',

          'post_type'      => 'bloques_dps'

    ); 



    $query    = new WP_Query( $args );

    $posts    = $query->posts;

    wp_reset_postdata(); 



    $php_content = "<?php";



    if (isset($posts) && !empty($posts)) {

        foreach ($posts as $key => $value) {

            $php_content.= "\ninclude __DIR__.\"/function_script/".$value->post_name.".php\";";

        }

    }



    file_put_contents(__DIR__."/dir_script.php",$php_content);

}



add_action('save_post','save_post_callback' , 10, 3);

function save_post_callback($post_id, $post, $update){

    if ($post->post_type != 'bloques_dps' || $post->post_status != 'publish'){

        return;

    }



    generate_load_script();



    $post_actual = $post;



    $php_content = "<?php";



    $php_content .= "\n\nif( function_exists('acf_add_options_page') ) {

        acf_add_options_sub_page(array(

            'page_title'    => '".$post_actual->post_title."',

            'menu_title'    => '".$post_actual->post_title."',

            'parent_slug'   => 'editar-bloques-dps',

            'menu_slug'     => 'acf-options-order-".$post_actual->post_name."',

        ));

    }";



    $php_content .= "\n\nif( function_exists('acf_add_local_field_group') ):";





    $table_content  = get_field('_dmv_orden_bloques', $post_id);

    $php_tab        = "";

    $subfields_tmp  = array();



    if (isset($table_content) && !empty($table_content)) {

        foreach ($table_content as $key => $value) {



            $tmp_bloque = acf_get_field($value['_dmv_orden_bloques_tipo']);



            if (isset($tmp_bloque) && !empty($tmp_bloque)) {



                $name_tab = $tmp_bloque['label'];



                if (!empty($value['_dmv_orden_bloques_nombre_alt']))

                    $name_tab = $value['_dmv_orden_bloques_nombre_alt'];



                if ($value['_dmv_orden_bloques_activo'] == 0)

                    $name_tab = $name_tab.' (DESACTIVADO)';

                

                $php_tab    .=  "array(

                                        'key' => 'field_62d1a830db8a5_".$value['_dmv_orden_bloques_key']."',

                                        'label' => '".$name_tab."',

                                        'name' => '',

                                        'type' => 'tab',

                                        'instructions' => '',

                                        'required' => 0,

                                        'conditional_logic' => 0,

                                        'wrapper' => array(

                                            'width' => '',

                                            'class' => '',

                                            'id' => '',

                                        ),

                                        'placement' => 'left',

                                        'endpoint' => 0,

                                    ),"; 



                $count = 0;

                $subfield = array();



                foreach ($tmp_bloque['sub_fields'] as $key_field => $value_field) {



                    $subfields_tmp[$value_field['key']] = $value_field['key'].'_'.$value['_dmv_orden_bloques_key'].'_'.$count;



                    $value_field['key'] = $value_field['key'].'_'.$value['_dmv_orden_bloques_key'].'_'.$count;

                    $count++;

                    unset($value_field['ID']);

                    unset($value_field['parent']);

                    unset($value_field['id']);

                    unset($value_field['_name']);

                    unset($value_field['value']);

                    unset($value_field['_valid']);



                    if (isset($value['_dmv_orden_bloques_categoria']) && !empty($value['_dmv_orden_bloques_categoria'])) {

                        foreach ($value['_dmv_orden_bloques_categoria'] as $key_cat => $categorias) {

                            if ($categorias['_dmv_slug_category_group_post'] == $value_field['name']) {

                                $category_tmp_filter = array(); 

                                foreach ($categorias['_dmv_slug_category_name'] as $key_c => $categoria) {

                                    $category_tmp_filter[] =  'category:'.$categoria->slug;

                                }

                                $value_field['taxonomy'] = $category_tmp_filter;

                            }

                        }

                    }



                    $subfield[] = $value_field;

                }  





                unset($tmp_bloque['ID']);

                unset($tmp_bloque['parent']);

                unset($tmp_bloque['id']);

                $tmp_bloque['key']        = $tmp_bloque['key'].'_'.$value['_dmv_orden_bloques_key'];

                $tmp_bloque['name']       = $tmp_bloque['key'];

                $tmp_bloque['label']      = $name_tab;

                $tmp_bloque['sub_fields'] = $subfield;



                $php_tab_tmp = var_export($tmp_bloque,true).",";



                foreach ($subfields_tmp as $key => $field) {

                    $php_tab_tmp = str_replace("'".$key."'", "'".$field."'" , $php_tab_tmp);

                }



                $php_tab .= $php_tab_tmp;

            }

 

        }

    }



    $php_content .= "\n\nacf_add_local_field_group(array(

                            'key' => 'group_62bb51cc48634_".$post_id."',

                            'title' => 'Orden de los bloques',

                            'fields' => array(

                                ".$php_tab." 

                            ),

                            'location' => array(

                                array(

                                    array(

                                        'param' => 'options_page',

                                        'operator' => '==',

                                        'value' => 'acf-options-order-".$post_actual->post_name."',

                                    ),

                                ),

                            ),

                            'menu_order' => 0,

                            'position' => 'normal',

                            'style' => 'default',

                            'label_placement' => 'top',

                            'instruction_placement' => 'label',

                            'hide_on_screen' => '',

                            'active' => true,

                            'description' => '',

                        ));";



    $php_content .= "\n\nendif;";



    file_put_contents(__DIR__."/function_script/".$post_actual->post_name.".php",$php_content);

    

}



add_action( 'before_delete_post', 'delete_post_order', 99, 2 );

function delete_post_order( $postid, $post ) {

  

    if ( 'bloques_dps' !== $post->post_type ) {

        return;

    }



    // ACTUALIZA EL ARCHIVO PRINCIPAL DE LLAMADOS

    generate_load_script();



    // ELIMINA EL PHP QUE TIENE LAS FUNCIONES DE ACF



    if (isset($post->post_name) && !empty($post->post_name)) {

        $name_tmp = str_replace('__trashed', '', $post->post_name);

        unlink(__DIR__."/function_script/".$name_tmp.".php");

    }

    return;

}

