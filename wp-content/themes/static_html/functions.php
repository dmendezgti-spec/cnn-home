<?php 


//**************************************************************************************
//INCLUDE
include_once __DIR__."/includes_php/secure_url.php";
include_once __DIR__."/includes_php/ajax/dps_ajax_related_post_table.php";
include_once __DIR__."/includes_php/dps_buttons_editor.php";
include_once __DIR__."/includes_php/theme_support.php";
include_once __DIR__."/includes_php/metaBoxes.php";
include_once __DIR__."/includes_php/hookSavePostTheme.php";
include_once __DIR__."/includes_php/acfHookFilters.php";
// include_once __DIR__."/shortcode/dps_buttons_editor.php";

// require_once('includes_php/customblocks.php');
require_once('includes_php/customposttypes.php');
require_once('includes_php/customposttaxonomy.php');

// TAXONOMIES
// include_once __DIR__."/includes_php/taxonomies/categorias_concurso.php";
include_once __DIR__."/includes_php/taxonomies/columnista.php";
include_once __DIR__."/includes_php/taxonomies/autores.php";

//POST TYPE
include_once __DIR__."/includes_php/post_type/type_users_info.php";

// **************************************************************************************
// CAMBIA LOGO DE WORDPRESS POR HOLOS MEDIAPRESS

function replace_wp_to_holos($translated_text)
{

    //LA IDEA ES QUE SEAN FRASES PARA EVITAR CAMBIOS INNECESARIOS
    $arr_frases = array(
        "bienvenida a WordPress" => "bienvenida a Holos MediaPress",
        "bienvenida a WordPress" => "bienvenida a Holos MediaPress",
    );

    $translated_text = str_ireplace(array_keys($arr_frases), array_values($arr_frases), $translated_text);

    //$translated_text = preg_replace('/WordPress\s[\d\.]+/', 'Holos Media Press', $translated_text);

    return $translated_text;
}
add_filter('gettext', 'replace_wp_to_holos');
add_filter('ngettext', 'replace_wp_to_holos');

function agregar_noindex_wp_admin()
{
    if (is_admin()) {
        echo '<meta name="robots" content="noindex, nofollow">';
    }
}
add_action('admin_head', 'agregar_noindex_wp_admin');

// Cambiar favicon del admin
function custom_admin_favicon()
{
    echo '<link rel="shortcut icon" href="' . get_stylesheet_directory_uri() . '/holos-favicon.svg" />';
}
add_action('admin_head', 'custom_admin_favicon');

// Cambiar logo de la barra de admin
function custom_admin_bar_logo()
{
    echo '
    <style>
        #wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon:before {
            background-image: url(' . get_stylesheet_directory_uri() . '/holos-admin.svg) !important;
            background-position: center;
            background-size: contain;
            color: transparent;
        }
    </style>
    ';
}
add_action('admin_head', 'custom_admin_bar_logo');

// Cambiar logo de login
function custom_login_logo()
{
    echo '<link rel="shortcut icon" href="' . get_stylesheet_directory_uri() . '/holos-favicon.svg" />';
    echo '
    <style type="text/css">
        #login h1 a {
            background-image: url(' . get_stylesheet_directory_uri() . '/holos-login.svg);
            background-size: contain;
            width: 100%;
            height: 80px;
        }
    </style>
    ';
}
add_action('login_head', 'custom_login_logo');

// **************************************************************************************

// POST TYPE
//include_once __DIR__."/includes_php/post_type/type_programas.php";
// include_once __DIR__."/includes_php/post_type/type_participantes.php";
//**************************************************************************************


add_filter('acf/settings/remove_wp_meta_box','__return_false');

add_theme_support('post-formats', array('video','image'));




//**************************************************************************************
//HOOK META BOXES
add_action('add_meta_boxes', [new metaBoxesTheme, 'init'], 10, 2 );// AGREGAMOS EL BOX
//**************************************************************************************


//**************************************************************************************
//HOOK SAVE POST
add_action(	'save_post_post', [new hookSavePostTheme, 'post'], 11,3 );
//**************************************************************************************


//**************************************************************************************
// ORDENA LOS RESULTADOS DEL BOX DE RELACION DE FORMA DESCENDENTE (MAS NUEVOS PRIMEROS)
if( class_exists('ACF') ) {
	add_filter('acf/fields/relationship/query', [new acfHookFilters, 'relationship_query'], 10, 3);
	add_filter('acf/fields/post_object/query', [new acfHookFilters, 'post_object_query'], 10, 3);
    add_filter('acf/fields/taxonomy/query', [new acfHookFilters, 'taxonomy_filter_query'], 11, 3);
}
//**************************************************************************************



//**************************************************************************************
// DESHABILITA FILTROS PARA LOS QUE TIENEN PERMISO "unfiltered_html" (EDITORES HACIA ARRIBA)
// Remove KSES if user has unfiltered_html cap
if(!function_exists('um_kses_init')){
	function um_kses_init() {
		if ( current_user_can( 'unfiltered_html' ) )
			kses_remove_filters();
	}

	add_action( 'init', 'um_kses_init', 11 );
	add_action( 'set_current_user', 'um_kses_init', 11 );
}

// Add the unfiltered_html capability back in to WordPress 3.0 multisite.
if(!function_exists('um_unfilter_multisite')){
	function um_unfilter_multisite( $caps, $cap, $user_id, $args ) {
		if ( $cap == 'unfiltered_html' ) {
			unset( $caps );
			$caps[] = $cap;
		}
		return $caps;
	}
	add_filter( 'map_meta_cap', 'um_unfilter_multisite', 10, 4 );
}
//**************************************************************************************

function filter_ptags_on_images_or_iframes($content)
{
    $content = preg_replace('/<p>\s*(<a .*>)?\s*(<img .* \/>)\s*(<\/a>)?\s*<\/p>/iU', '\1\2\3', $content);
    return preg_replace('/<p>\s*(<iframe .*>*.<\/iframe>)\s*<\/p>/iU', '\1', $content);
}
add_filter('the_content', 'filter_ptags_on_images_or_iframes');

//**************************************************************************************
// PAGINAS OPCIONES ACF
//**************************************************************************************

if( function_exists('acf_add_options_page') ) {

    $parent = acf_add_options_page(array(
        'page_title'    => 'Opciones Extras',
        'menu_title'    => 'Opciones Extras',
        'redirect'      => true,
        'position'      => 8,
    )); 
    
    acf_add_options_page(array(
        'page_title'    => 'Opciones Sitio',
        'menu_title'    => 'Opciones Sitio',
        'menu_slug'     => 'opciones_site',
        'capability'    => 'edit_posts',
        'parent_slug'   => $parent['menu_slug'],
        'redirect'      => false,
    ));
    
    acf_add_options_page(array(
        'page_title'    => 'Generador de feeds',
        'menu_title'    => 'Generador de feeds',
        'menu_slug'     => 'feeds_generator',
        'redirect'      => true,
        'position'      => 20,
    ));
}

add_filter('gettext_with_context', 'dcms_change_quotes_traduction_text', 20, 4);

function dcms_change_quotes_traduction_text($translation, $text, $context, $domain){
    if ( $translation == '«' && $context='opening curly double quote' ) {
        $translation = '“';
    }
    else if ( $translation == '»' && $context='closing curly double quote' ) {
        $translation = '”';
    }
    return $translation;   
}

//**********************************************************************************************
// FILTRO POST POR PROGRAMA
//**********************************************************************************************
// CREA EL INPUT CON EL VALOR OCULTO DEL PROGRAMA PARA QUE SE PUEDAN APLICAR OTROS FILTRO ADEMAS DEL PROGRAMA
add_action('restrict_manage_posts', 'dps_post_form_filter');
function dps_post_form_filter() {
    global $typenow;
    $in_post_type   = 'post'; // change to your post type
    $filter_program = '';
    $program_name = '';
    if( isset($_REQUEST['filter_program']) && is_numeric($_REQUEST['filter_program']) ) {
        $filter_program = (string)strtolower($_REQUEST['filter_program']);
        $program_name   = get_the_title($filter_program);
    }
    if ($typenow == $in_post_type && !empty($filter_program)) {
        ?>
            <input type="hidden" name="filter_program" value="<?php echo $filter_program; ?>">
            <label class="js-content-program-name"><?php echo $program_name; ?> <span class="dashicons dashicons-no js-remove-program"></span></label>

            <script>
                jQuery(document).ready(function($){
                    $('.js-remove-program').click(function(){
                        $('input[name="filter_program"]').val('');
                        $('.js-content-program-name').empty();
                    });
                });
            </script>

        <?php 
    };
}

// AGREGA PARAMETROS A LA QUERY
add_filter('parse_query', 'dps_post_form_in_query');
function dps_post_form_in_query($query) {
    global $pagenow, $post_type;
    $in_post_type = 'post'; // change to your post type
    if ( $pagenow == 'edit.php' && isset($post_type) && $post_type == $in_post_type && isset($_REQUEST['filter_program']) && is_numeric($_REQUEST['filter_program']) ) {
        $query->query_vars['meta_query'][] = [
            'key'     => '_post_asociar_programa',
            'value'   => $_REQUEST['filter_program'],
            'compare' => '=',
        ];
    }
}

// AGREGA ENLACE EN EL LISTADO DE PROGRAMAS
add_filter( 'post_row_actions', 'dps_add_link_search_program_in_post', 10, 2 );
if(!function_exists('dps_add_link_search_program_in_post')){
    function dps_add_link_search_program_in_post( $actions, $id ) {
        global $post, $current_screen, $mode, $typenow;
         $in_post_type = 'programas'; // change to your post type
        if($typenow==$in_post_type){
            $actions['dps_action_link_search_program_in_post'] = '<a href="'.admin_url('/edit.php?filter_program='.$post->ID).'" class="" title="'
                    . esc_attr( __( 'Buscar posts relacionados al programa'  ) ) 
                    . '"><span class="dashicons dashicons-admin-links dashicons-size-x1"></span> ' . __( 'Buscar posts' ) . '</a>';
        }

        return $actions;
    }
}

// Agregar la taxonomía personalizada
function crear_taxonomia_personalizada() {

    // Etiquetas para la taxonomía
    $labels = array(
        'name'              => _x( 'Secciones de Programas', 'taxonomy general name' ),
        'singular_name'     => _x( 'Sección de Programa', 'taxonomy singular name' ),
        'search_items'      => __( 'Buscar Secciones de Programas' ),
        'all_items'         => __( 'Todas las Secciones de Programas' ),
        'edit_item'         => __( 'Editar Sección de Programa' ),
        'update_item'       => __( 'Actualizar Sección de Programa' ),
        'add_new_item'      => __( 'Agregar Nueva Sección de Programa' ),
        'new_item_name'     => __( 'Nombre de la Nueva Sección de Programa' ),
        'menu_name'         => __( 'Secciones de Programas' ),
    );

    // Configuración de la taxonomía
    $args = array(
        'labels'            => $labels,
        'hierarchical'      => true,
        'public'            => true,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'secciones-programas' ),
        'capabilities'      => array(
            'manage_terms' => 'manage_categories', // Capacidad para gestionar términos
            'edit_terms'   => 'edit_posts',        // Capacidad para editar términos (cambiado a edit_posts)
            'delete_terms' => 'manage_categories', // Capacidad para eliminar términos
            'assign_terms' => 'edit_posts'         // Capacidad para asignar términos a entradas
        ),
    );

    // Registrar la taxonomía
    register_taxonomy( 'seccion_programa', array( 'post' ), $args );

}
//add_action( 'init', 'crear_taxonomia_personalizada', 0 );


function get_menu_items_by_registered_slug($menu_slug) {

    $menu_items = array();
  
    if ( ( $locations = get_nav_menu_locations() ) && isset( $locations[ $menu_slug ] ) ) {
  
  
        $menu = get_term( $locations[ $menu_slug ] );
  
        if(isset($menu->term_id)){
            $menu_items = wp_get_nav_menu_items($menu->term_id);
  
            //GENERAMOS LA JERARQUIA DE MENUS Y SUBMENUS ( DOS NIVELES)
  
            $menu_items = array_values(buildmenuTree($menu_items));
  
        }
  
  
  
    }
  
    return $menu_items;
  
}
  
function buildmenuTree(array &$flatNav, $parentId = 0) {
    $branch = [];

    foreach ($flatNav as &$navItem) {
    if($navItem->menu_item_parent == $parentId) {
        $children = buildmenuTree($flatNav, $navItem->ID);
        if($children) {
        $navItem->children = $children;
        }

        $branch[$navItem->menu_order] = $navItem;
        unset($navItem);
    }
    }

    return $branch;
} 


// Deshabilitar el formulario de añadir nuevas secciones
function deshabilitar_formulario_agregar_secciones() {
    global $pagenow;

    // Verificar si estamos en la pantalla de edición de entradas y si es el momento adecuado
    if ( $pagenow === 'post.php' || $pagenow === 'post-new.php' ) {
        ?>
        <style>
            #seccion_programa-adder {
                display: none !important;
            }
        </style>
        <?php
    }
}
//add_action( 'admin_head', 'deshabilitar_formulario_agregar_secciones' );


function dps_estandarizar_atributos_iframe($content) {

    $iframePattern = '/<iframe[^>]*><\/iframe>/i';

    // Encuentra todos los iframes
    preg_match_all($iframePattern, $content, $matches);

    $iframes = $matches[0];

    if(is_array($iframes) && count($iframes)>0){

        $doc = new DOMDocument();

        libxml_use_internal_errors(true);

        foreach ($iframes as $iframe) {

            @$doc->loadHTML($iframe);
            $iframeElement = $doc->getElementsByTagName('iframe')->item(0);
            $new_iframe = $doc->saveHTML($iframeElement);

            $content = str_replace($iframe,$new_iframe,$content);

        }

        $doc = null;

        unset($doc);

    }


    return $content;

}

// Añadir el filtro para aplicar la función a cada entrada
add_filter('the_content', 'dps_estandarizar_atributos_iframe');


function rss_noiframe($content) {
    $content = preg_replace( '/<iframe(.*)\/iframe>/is', '', $content );

    return $content;
}

add_filter('the_excerpt_rss', 'rss_noiframe');

add_post_type_support( 'page', 'excerpt' );


// Añadir un nuevo tipo de campo a ACF
add_action('acf/include_field_types', 'register_custom_field_type');
function register_custom_field_type($version) {
    include_once(__DIR__."/includes_php/custom-field-type.php");
}


function convertir_x_a_twitter_embed_v2($content) {
    // Expresión regular para encontrar URLs de X
    $pattern = '/https?:\/\/(www\.)?x\.com\/([^\s]+)/i';

    // Reemplaza cada URL de X por su equivalente en Twitter
    $content = preg_replace_callback($pattern, function($matches) {
        // Reemplaza 'x.com' con 'twitter.com' en la URL
        $twitter_url = str_replace('x.com', 'twitter.com', $matches[0]);

        // Genera el embed de Twitter usando la URL convertida
        return wp_oembed_get($twitter_url) ?: $matches[0]; // Si no genera el embed, devuelve la URL original
    }, $content);

    return $content;
}
add_filter('the_content', 'convertir_x_a_twitter_embed_v2');

// function transformar_instagram_en_embed( $content ) {
//     // Busca los enlaces de Instagram en el contenido, ignorando cualquier parámetro adicional en la URL
//     $pattern = '/https?:\/\/(?:www\.)?instagram\.com\/p\/([a-zA-Z0-9_-]+)\/?.*?(?=\s|$)/i';

//     // Reemplaza los enlaces por el código de incrustación
//     $content = preg_replace_callback( $pattern, function( $matches ) {
//         $post_id = $matches[1]; // Extrae solo el ID del post de Instagram
//         $embed_code = '<blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/p/' . $post_id . '/" data-instgrm-version="14" style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/p/' . $post_id . '/" target="_blank">Ver esta publicación en Instagram</a></div></blockquote>';

//         return $embed_code;
//     }, $content );

//     return $content;
// }

// // Añade el filtro para aplicar la transformación al contenido de los posts
// add_filter( 'the_content', 'transformar_instagram_en_embed' );


add_action('init', function() {
    add_rewrite_rule('^api_app/?', 'wp-content/themes/static_html/api_app.php', 'top');
});

add_action('wp_loaded', function() {
    flush_rewrite_rules(false); // Asegúrate de que las reglas de reescritura se actualicen
});


// Agregar un campo al formulario de edición de categorías
function agregar_campo_orden_categoria($term) {
    $orden = get_term_meta($term->term_id, '_orden_categoria', true); 
    ?>
    <tr class="form-field">
        <th scope="row" valign="top">
            <label for="orden_categoria"><?php _e('Orden de la Categoría'); ?></label>
        </th>
        <td>
            <input type="number" name="_orden_categoria" id="orden_categoria" value="<?php echo esc_attr($orden); ?>" />
            <p class="description"><?php _e('Define el orden en que se mostrará esta categoría.'); ?></p>
        </td>
    </tr>
    <?php
}
add_action('category_edit_form_fields', 'agregar_campo_orden_categoria');

// Guardar el valor del campo personalizado
function guardar_orden_categoria($term_id) {
    if (isset($_POST['_orden_categoria'])) {
        update_term_meta($term_id, '_orden_categoria', intval($_POST['_orden_categoria']));
    }
}
add_action('edited_category', 'guardar_orden_categoria');

//oculta el select de autor en el editor de entradas
function ocultar_selector_autor_para_editores() {
    if (current_user_can('editor') && !current_user_can('administrator')) {
        echo '<style>
            #post_author_meta_box, #post_author {
                display: none !important;
            }
        </style>';
    }
}
add_action('admin_head', 'ocultar_selector_autor_para_editores');

// Elimina la opcion de guardad autor para los editores
function remover_metabox_autor_para_editores() {
    if (current_user_can('editor') && !current_user_can('administrator')) {
        remove_meta_box('authordiv', 'post', 'normal'); // Elimina el metabox de autor
    }
}
add_action('add_meta_boxes', 'remover_metabox_autor_para_editores');

//Oculta select de autor en "edicion rapida"
function ocultar_autor_edicion_rapida() {
    if (current_user_can('editor') && !current_user_can('administrator')) {
        echo '<style>
            .inline-edit-author {
                display: none !important;
            }
        </style>';
    }
}
add_action('admin_head', 'ocultar_autor_edicion_rapida');


add_action('wp_set_comment_status', 'update_comment_status_in_mongo', 10, 2);

function update_comment_status_in_mongo($comment_id, $comment_status) {
    // Recuperar el `mongo_id` del comentario
    $mongo_id = get_comment_meta($comment_id, 'mongo_id', true);

    if (empty($mongo_id)) {
        error_log("No se encontró mongo_id para el comentario: $comment_id");
        return;
    }

    // Mapear el estado de WordPress al campo `status` en MongoDB
    $mongo_status = '';
    if (!empty($comment_status)) {
        $mongo_status = $comment_status;
    }

    if (!empty($mongo_status)) {
        // Llama a tu API para actualizar el estado en MongoDB
        $api_url = 'http://mongo_php.test/api_comment.php?action=status';
        
        $payload = json_encode([
            'comment_id' => $mongo_id,       // ID del comentario
            'status_cm'  => $mongo_status        // Estado actualizado en MongoDB
        ]);

        $token_api = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkRQUy1SYWRpb0FncmljdWx0dXJhIiwiaWF0IjoyMDI0MTEwNjk2MzI1ODc0MH0.9cvricvkJkgfgF_TVwyg8rkYubL_8Cdkyvq_ZvxlsDQ';

        $response = wp_remote_request($api_url, [
            'method'    => 'PUT',
            'headers'   => [
                            'Content-Type' => 'application/json',
                            'Origin' => 'https://backend.agricultura.test',
                            'Authorization' => $token_api,
                           ],
            'body'      => $payload
        ]);

        // Manejo de errores en la respuesta
        if (is_wp_error($response)) {
            error_log("Error actualizando el comentario en MongoDB: " . $response->get_error_message());
        } else {
            error_log("Comentario actualizado en MongoDB con éxito: " . $comment_id);
        }
    }
}

function cambiar_clases_imagen($content) {
    // Cambia la clase de <figure>
    $content = str_replace('wp-block-image size-large', 'the-article__media the-article-media | all:my-48', $content);

    // Cambia la clase de <figcaption>
    $content = str_replace('wp-element-caption', 'the-article-media__caption | all:my-start-12', $content);

    return $content;
}
add_filter('the_content', 'cambiar_clases_imagen');

// Función para obtener el título corto del post
function titulo_corto($post_id=null) {

    if(!$post_id){
      $post_id = get_the_ID();
    }
  
      if (get_post_meta($post_id,'titulo_corto', true)) {
  
          $titulo = get_post_meta($post_id,'titulo_corto', true);
  
      } else {
  
          $titulo = get_the_title($post_id);
  
      }
  
      return $titulo;
  
  }

// Convierte enlaces de x.com a twitter.com al guardar el post (para el editor clásico)
add_filter('content_save_pre', function($content) {
    $pattern = '/https?:\/\/(www\.)?x\.com\/([^\s]+)/i';
    return preg_replace_callback($pattern, function($matches) {
        return str_replace('x.com', 'twitter.com', $matches[0]);
    }, $content);
});

// Convierte enlaces de Instagram a su formato de embed al guardar el post
add_filter('the_content', function($content) {
    $pattern = '/https?:\/\/(?:www\.)?instagram\.com\/p\/([a-zA-Z0-9_-]+)\/?.*?(?=\s|$)/i';
    return preg_replace_callback($pattern, function($matches) {
        $post_id = $matches[1];
        $embed_code = '<blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/p/' . $post_id . '/" data-instgrm-version="14" style="background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/p/' . $post_id . '/" target="_blank">Ver esta publicación en Instagram</a></div></blockquote><script async src="//www.instagram.com/embed.js"></script>';
        return $embed_code;
    }, $content);
});