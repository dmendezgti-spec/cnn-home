<?php

/*

Plugin Name: Holos Admin Pages

Description: Custom Post Type para secciones administrables, además de ajustes basicos para su uso en ACF

Version: 0.1

Author: DPS

*/

$god_user = 1;

// Hook para registrar el Custom Post Type

add_action('init', 'registrar_cpt_administrativo');

function registrar_cpt_administrativo() {

    $labels = array(

        'name'               => 'Secciones Administrables',

        'singular_name'      => 'Sección Administrable',

        'menu_name'          => 'Secciones Administrables',

        'name_admin_bar'     => 'Sección Administrable',

        'add_new'            => 'Agregar Nueva',

        'add_new_item'       => 'Agregar Nueva Sección Administrable',

        'new_item'           => 'Nueva Sección Administrable',

        'edit_item'          => 'Editar Sección Administrable',

        'view_item'          => 'Ver Sección Administrable',

        'all_items'          => 'Todos las Secciones Administrables',

        'search_items'       => 'Buscar Secciones Administrables',

        'not_found'          => 'No se encontraron',

        'not_found_in_trash' => 'No se encontraron en la papelera'

    );

    $args = array(

        'labels'             => $labels,

        'public'             => false,  // No visible en front-end

        'show_ui'            => true,   // Visible en admin

        'show_in_menu'       => true,

        'capability_type'    => 'post',

        'hierarchical'       => true,

        'supports' => array(

            'title'

        ),

        'menu_position'      => 20,

        'menu_icon'          => 'dashicons-admin-post', // Icono del menú

        'show_in_rest'       => false,   // Para Gutenberg / REST API

        'exclude_from_search'=> true,

    );

    register_post_type('adm-sections', $args);

}

if( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'ACF_Location' ) ) exit; 

class My_ACF_Location_Administrable_Sections extends ACF_Location{

    public function initialize()

    {

        $this->name = 'adm-sections';

        $this->label = __("Sección Administrable", 'acf');

        $this->category = 'post';

        $this->object_type = 'post';

    }

    // CORRECCIÓN: Se agrega 'static' aquí

    public static function get_operators($rule)

    {

        return array(

            '==' => __('es igual a', 'acf'),

            '!=' => __('no es igual a', 'acf'),

            'child_of' => __('es hijo de', 'acf'),

            'non_child_of' => __('no es hijo de', 'acf')

        );

    }

    public function get_values($rule)

    {

        $choices = array();

        $posts = get_posts(array(

            'post_type' => 'adm-sections',

            'posts_per_page' => -1,

            'orderby' => 'title',

            'order' => 'ASC',

        ));

        if ($posts) {

            foreach ($posts as $post) {

                $choices[$post->ID] = $post->post_title;

            }

        }

        return $choices;

    }

    public function match($rule, $screen, $field_group)

    {

        if (!isset($screen['post_id']))

            return false;

        $post = get_post($screen['post_id']);

        if (!$post)

            return false;

        if ($post->post_type !== 'adm-sections')

            return false;

        $selected_val = (int) $rule['value'];

        switch ($rule['operator']) {

            case 'child_of':

                // Verificamos si el padre del post actual es el ID seleccionado

                return ($post->post_parent == $selected_val);

            case 'non_child_of':

                // Verificamos si el padre del post actual no es el ID seleccionado

                return ($post->post_parent != $selected_val);

            case '!=':

                return ($post->ID != $selected_val);

            case '==':

            default:

                return ($post->ID == $selected_val);

        }

    }

}

// Registrar la clase como ubicación ACF

add_action('acf/init', function() {

    if( function_exists('acf_register_location_type') ) {

        acf_register_location_type( 'My_ACF_Location_Administrable_Sections' );

    }

});

function ordenar_cpt_por_titulo( $query ) {

    // Verifica si estamos en el área de administración y si es la consulta principal

    if ( ! is_admin() || ! $query->is_main_query() ) {

        return;

    }

    // Obtiene el tipo de contenido actual

    $pantalla = get_current_screen();

    if ( ! is_object( $pantalla ) ) {

        return;

    }

    // Reemplaza 'adm-sections' por el slug de tu CPT

    if ( 'adm-sections' === $pantalla->post_type ) {

        $query->set( 'orderby', 'title' );

        $query->set( 'order', 'ASC' );

    }

}

//add_action( 'pre_get_posts', 'ordenar_cpt_por_titulo' );

//************************* AGREGADO POR ALEXANDER ***************************************

add_action('acf/input/admin_footer', function() {

    global $post, $current_user;

    wp_get_current_user();

    if (!$post) return;

    if ($post->post_type !== 'adm-sections') {

        return;

    }

    // Pasamos el username al JS

    $username = $current_user->user_login;

?>

<script type="text/javascript">

(function($){

  if (typeof acf === 'undefined') return;

  const allowedTitles = ["supertitular", "destacados", "actualidad", "entretención", "selección del editor", "por si te lo perdiste"];

  const currentUser = "<?php echo esc_js($username); ?>";

  /**

   * Cuando cambia el campo "titulo" dentro de un bloque

   */

  acf.addAction('input', function($el){

    // Verificamos si el cambio ocurrió en un campo con data-name="titulo"

    const $field = $el.closest('.acf-field[data-name="titulo"]');

    if (!$field.length) return;

    // Obtenemos el valor del input

    const title = $field.find('input').val().trim() || 'Sin título';

    // Buscamos el contenedor .acf-row (la fila del repeater)

    const $row = $field.closest('.acf-row');

    if (!$row.length) return;

    // Encontramos el título del acordeón dentro de esa fila

    const $accordionTitle = $row.find('.acf-accordion-title:first');

    if ($accordionTitle.length) {

      $accordionTitle.text('Bloque: ' + title);

    }

    aplicarRestricciones();

  });

  /**

   * Al cargar o agregar nuevas filas del repeater,

   * sincronizamos los labels del acordeón con el valor actual del campo título.

   */

  function actualizarLabels($container) {

    // return;

    $container.find('.acf-row').each(function(){

      const $row = $(this);

      

      const $statusBlock = $row.find('.acf-field[data-name="activar"] input[checked="checked"]');

      const status = $statusBlock.val() == 1 ? '' : ' (Desactivado)';

      const $blockType = $row.find('.acf-field[data-name="diseno_del_bloque"] option[selected="selected"]');

      var title = '';

      if($blockType.val() == 'publicidad' ){

        title = 'Publicidad';

      }else{

        const $titleField = $row.find('.acf-field[data-name="titulo"] input');

        console.log($titleField);

        if($titleField.length>0){

            title = $titleField.val().trim() || 'Sin título';

    

            if($blockType.val() == 'anidado' ){

                title += ' (ANIDADO)'

            }

        }

      }

      const $accordionTitle = $row.find('.acf-accordion-title:first');

      if ($accordionTitle.length) {

        $accordionTitle.find('label').text('Bloque: ' + title + status).attr('style', 'font-weight: bold;');

      }

    });

    aplicarRestricciones();

  }

  /**

   * Ocultar acordeones que NO están permitidos,

   * pero solo si el usuario NO es "core".

   */

    function aplicarRestricciones() {

        if (currentUser === "core") {

        // El usuario core ve todo

        $(".acf-row").show(); // Aseguramos mostrar todas

        return;

        }

        $(".acf-row").each(function(){

        const $row = $(this);

        const $titleField = $row.find('.acf-field[data-name="titulo"] input');

        if (!$titleField.length) return;

        // Normalizar título

        const title = ($titleField.val() || "").trim().toLowerCase();

        // Verificar si es permitido

        const isAllowed = allowedTitles.includes(title);

        if (!isAllowed) {

            $row.hide();   // Ocultar toda la fila <tr>

        } else {

            $row.show();   // Mostrar la fila permitida

        }

        });

    }

    function controlarBotones() {

        if (currentUser === "core") {

            // El usuario core ve todos los botones

            // $(".acf-repeater .acf-actions, .acf-button.add-row, .acf-row .acf-row-handle .acf-icon.-minus, .acf-row .acf-row-handle .acf-icon.-plus, .acf-row .acf-row-handle .acf-icon").show();

            return;

        }

        // Ocultar botón "Agregar fila" global (varias variantes de selector por compatibilidad)

        $(".acf-repeater .acf-actions").hide();              // contenedor de acciones del repeater

        $(".acf-button.add-row").hide();                     // botón con clase add-row

        $(".acf-repeater .acf-button").filter(function(){    // fallback: botones dentro de repeater que contengan texto "Agregar" (si aplica)

            return $(this).text().trim().toLowerCase().indexOf('agregar') !== -1;

        }).hide();

        // Ocultar cualquier icono "plus" / "add" que aparezca en cada fila (varias clases posibles)

        $(".acf-row .acf-row-handle .acf-icon.-plus").hide();

        $(".acf-row .acf-row-handle .acf-icon").each(function(){

            // si es icon pequeño con signo + en el title o aria-label, lo ocultamos

            const txt = ( $(this).attr('title') || '' ).toLowerCase();

            const aria = ( $(this).attr('aria-label') || '' ).toLowerCase();

            if (txt.indexOf('add') !== -1 || txt.indexOf('agregar') !== -1 || aria.indexOf('add') !== -1 || aria.indexOf('agregar') !== -1) {

            $(this).hide();

            }

        });

        // Ocultar botón "Remover fila" en cada fila (icono -)

        $(".acf-row .acf-row-handle .acf-icon.-minus").hide();

    }

    // Inicial al cargar la página

    acf.addAction('ready', function($el){

        actualizarLabels($(document));

        controlarBotones();

    });

    // Cuando se agrega una nueva fila

    acf.addAction('append', function($el){

        actualizarLabels($el);

        controlarBotones();

    });

})(jQuery);

</script>

<?php

});

add_filter('acf/prepare_field', function($field) {

    global $post;

    if (!$post) return $field;

    if ($post->post_type !== 'adm-sections') {

        return $field;

    }

    // 1) No tocar si no estamos en admin

    // if ( ! is_admin() ) {

    //     return $field;

    // }

    // 2) Usuario actual: si es el usuario autorizado, mostramos todo

    $user = wp_get_current_user();

    if ( $user && $user->user_login === 'core' ) {

        return $field;

    }

    // 3) Lista de campos restringidos (usa 'name' o 'key' según prefieras)

    $campos_restringidos_by_name = [

    ];

    // Si prefieres, usa keys (más seguro). Ejemplo: 'field_abc123'

    $campos_restringidos_by_key = [

        'field_68f138f8af706', //Diseño Bloque

        'field_68f6900e879fd', //incluir en bloque anidado

        'field_69021132dd674', //incluir lateral mas leidos

        'field_68f1083a5c81b', //Titulo

        'field_68f1377ee0e18', //color titulo

        'field_68f13745e0e17', //mostrar titulo

        'field_68f1360ce0e16', //Enlace del Titulo

        'field_68fa2da3cbeed', //mostrar categoria

        'field_68fa2de3cbeee', //mostrar fecha

        'field_68f6555dd1170', //numero de notas

        'field_690231bf05204', //sin notas

        'field_6925a586dfe39', //Comnpletar notas

        'field_68f13e935e595', //categorias

        'field_68f13f185e596', //tags

        'field_68f13f945e597', //script banner

        'field_69023030f0662', //script banner 2

        'field_68f13fda5e598', //script banner mobile

        'field_68f62ea9ec03a', //margen vertical desktop

        'field_68f62fbbec03b', //margen vertical mobile

        'field_69135a135bcb3', //identificador path

        'field_69146e72635bb', //section custom desktop

        'field_69146f1b235d0', //section custom mobile

    ];

    // 4) Determinar post_id robustamente (clásico, post editor, AJAX, ACF form)

    $post_id = false;

    if ( ! empty($_GET['post']) ) {

        $post_id = intval($_GET['post']);

    } elseif ( ! empty($_POST['post_ID']) ) {

        $post_id = intval($_POST['post_ID']);

    } elseif ( ! empty($_REQUEST['post_id']) ) {

        // ACF sometimes envía post_id en requests

        $maybe = $_REQUEST['post_id'];

        // puede venir como "post_123" o "123"

        if ( is_string($maybe) && preg_match('/(\d+)$/', $maybe, $m) ) {

            $post_id = intval($m[1]);

        } elseif ( is_numeric($maybe) ) {

            $post_id = intval($maybe);

        }

    } elseif ( function_exists('acf_get_form_data') ) {

        $acf_post = acf_get_form_data('post_id');

        if ( $acf_post ) {

            if ( is_string($acf_post) && preg_match('/(\d+)$/', $acf_post, $m) ) {

                $post_id = intval($m[1]);

            } elseif ( is_numeric($acf_post) ) {

                $post_id = intval($acf_post);

            }

        }

    }

    // 5) Si no conseguimos post_id, no ocultamos (evitamos ocultar por accidente)

    if ( ! $post_id ) {

        return $field;

    }

    // 6) Comprobar post_type

    $post_type = get_post_type($post_id);

    if ( $post_type !== 'adm-sections' ) {

        return $field;

    }

    // 7) Ocultar campos restringidos sin eliminarlos

    if (

        (!empty($field['key']) && in_array($field['key'], $campos_restringidos_by_key, true)) ||

        (!empty($field['name']) && in_array($field['name'], $campos_restringidos_by_name, true))

    ) {

        // Agregar clase CSS para ocultarlo

        if (!isset($field['wrapper'])) {

            $field['wrapper'] = [];

        }

        if (!isset($field['wrapper']['class'])) {

            $field['wrapper']['class'] = '';

        }

        $field['wrapper']['class'] .= ' acf-hidden-field-forbidden';

        return $field; // Importante: devolverlo, no eliminarlo

    }

    return $field;

});

add_action('admin_head', function() {

    global $post;

    if (!$post) return;

    if ($post->post_type !== 'adm-sections') {

        return;

    }

    echo '<style>

        .acf-hidden-field-forbidden {

            display: none !important;

        }

    </style>';

});

// Oculta boton (Agregar Nueva seccion Administrable)

add_action('admin_head', function () {

    if (wp_get_current_user()->user_login !== 'core') {

        $screen = get_current_screen();

        if ($screen && $screen->post_type === 'adm-sections') {

            echo '<style>

                /* Oculta botón superior "Añadir nueva" */

                .page-title-action { display:none !important; }

                /* Oculta botón "Añadir nueva" en listado */

                .wrap .page-title-action { display:none !important; }

            </style>';

        }

    }

});

// Oculta seccion administrable

add_action('admin_menu', function () {

    if (wp_get_current_user()->user_login !== 'core') {

        remove_menu_page('edit.php?post_type=adm-sections');

    }

}, 999); // prioridad alta para asegurar que esté creado

// Acceso directo a Config Portada

// 1) Crear el botón de menú

add_action('admin_menu', function () {

    if (current_user_can('administrator') || current_user_can('editor')) {

        add_menu_page(

            'Config Portada',

            'Config Portada',

            'edit_posts',

            'editar-adm-section-87',

            'config_portada_redirect_callback',

            'dashicons-edit',

            25

        );

    }

});

// 2) Callback normal (si WP lo ejecuta correctamente)

function config_portada_redirect_callback() {

    wp_safe_redirect( admin_url('post.php?post=87&action=edit') );

    exit;

}

// 3) BACKUP: redirección forzada si WP carga admin.php?page=editar-adm-section-87

add_action('admin_head', function() {

    if ( isset($_GET['page']) && $_GET['page'] === 'editar-adm-section-87' ) {

        // Esto se ejecuta incluso si otro plugin detuvo el callback

        ?>

        <script>

            window.location.href = "<?php echo admin_url('post.php?post=87&action=edit'); ?>";

        </script>

        <?php

        exit;

    }

});

// Evitar que usuarios NO-core accedan al editor cuando otro usuario toma control del post

// Evitar que usuarios NO-core accedan al editor cuando otro usuario toma control del post

add_action('admin_init', function() {

    // Si es el usuario "core" no aplicamos restricciones

    $current_user = wp_get_current_user();

    if ( isset( $current_user->user_login ) && $current_user->user_login === 'core' ) {

        return;

    }

    global $pagenow;

    // ⛔ Bloquear listado del CPT

    if ( $pagenow === 'edit.php' && isset($_GET['post_type']) && $_GET['post_type'] === 'adm-sections' ) {

        wp_safe_redirect( admin_url() );

        exit;

    }

    // ⛔ Bloquear acceso a edición directa

    if ( $pagenow === 'post.php' && isset($_GET['post']) && isset($_GET['action']) && $_GET['action'] === 'edit' ) {

        $post_id = intval( $_GET['post'] );

        if ( $post_id ) {

            $post = get_post( $post_id );

            if ( $post && $post->post_type === 'adm-sections' ) {

                // ✅ EXCEPCIÓN: permitir post 87

                if ($post_id == 87) {

                    return;

                }

                wp_safe_redirect( admin_url() );

                exit;

            }

        }

    }

    // ⛔ Bloquear crear nuevo

    if ( $pagenow === 'post-new.php' && isset($_GET['post_type']) && $_GET['post_type'] === 'adm-sections' ) {

        wp_safe_redirect( admin_url() );

        exit;

    }

});

//************************* FIN AGREGADO POR ALEXANDER ***************************************

function filtrar_entradas_adm_sections_por_usuario( $query ) {

    global $god_user;

    // 1. Asegurarnos de que estamos en el panel de administración y es la consulta principal

    if ( ! is_admin() || ! $query->is_main_query() ) {

        return;

    }

    // 2. Verificar que estamos en el post type correcto

    if ( $query->get( 'post_type' ) !== 'adm-sections' ) {

        return;

    }

    // 3. Obtener el ID del usuario actual

    $current_user_id = get_current_user_id();

    // 4. Si el usuario ES el Elegido, no hacemos nada (verá todo)

    if ( $current_user_id == $god_user ) {

        return;

    }

    // --- LÓGICA DE EXCLUSIÓN PARA EL RESTO DE USUARIOS ---

    // 5. Buscamos el ID de la entrada padre por su slug 'adm-home'

    $parent_slug = 'adm-home';

    // $parent_slug = $post->post_name;

    $parent_post = get_page_by_path( $parent_slug, OBJECT, 'adm-sections' );

    // Si no existe la entrada padre, terminamos para evitar errores

    if ( ! $parent_post ) {

        return;

    }

    $parent_id = $parent_post->ID;

    $ids_to_exclude = array( $parent_id );

    // 6. Busamos TODAS las entradas hijas (y nietas) de este padre

    // Usamos get_pages porque maneja bien la jerarquía para obtener todos los descendientes

    $children = get_pages( array(

        'child_of'    => $parent_id,

        'post_type'   => 'adm-sections',

        'hierarchy'   => 1, // Traer todo el árbol de descendientes

    ) );

    // Agregamos los IDs de los hijos al array de exclusión

    foreach ( $children as $child ) {

        $ids_to_exclude[] = $child->ID;

    }

    // 7. Modificamos la consulta para excluir esos IDs

    // Verificamos si ya hay exclusiones previas para no borrarlas

    $existing_exclusions = $query->get( 'post__not_in' );

    

    if ( is_array( $existing_exclusions ) ) {

        $ids_to_exclude = array_merge( $existing_exclusions, $ids_to_exclude );

    }

    $query->set( 'post__not_in', $ids_to_exclude );

}

add_action( 'pre_get_posts', 'filtrar_entradas_adm_sections_por_usuario' );

/**

 * Agrega un Meta Box con enlaces a los hijos solo en 'adm-sections' con slug 'adm-home'.

 */

function add_subsections_home(){

    global $post;

    // 1. Verificación de seguridad básica: que $post exista.

    if (!$post) {

        return;

    }

    // 2. Condición estricta:

    // - Que sea el CPT 'adm-sections'

    // - Que el slug (post_name) sea exactamente 'adm-home'

    $section_children = get_pages( array(

        'child_of'    => $post->ID,

        'post_type'   => 'adm-sections',

        'hierarchy'   => 1, // Traer todo el árbol de descendientes

    ) );

    if ('adm-sections' === $post->post_type && count($section_children) > 0 /* && 'adm-home' === $post->post_name*/ ) {

        add_meta_box(

            'box_list_home_sections',// ID del meta box

            'Secciones',// Título visible

            'show_sections_home_adm_callback', // Función que renderiza el contenido

            'adm-sections',// Post Type donde se muestra

            'normal',// Contexto: 'side' (barra lateral) o 'normal' (cuerpo principal)

            'high'// Prioridad

        );

    }

}

add_action('add_meta_boxes', 'add_subsections_home');

/**

 * Función Callback: Renderiza la lista de hijos con enlaces target blank.

 */

function show_sections_home_adm_callback($post){

    // Buscar los hijos directos de este post

    $args = array(

        'post_type' => 'adm-sections',

        'post_parent' => $post->ID,    // El ID del 'adm-home' actual

        'posts_per_page' => -1,           // Traer todos

        'orderby' => 'menu_order', // Ordenar por orden de menú o título

        'order' => 'ASC',

        // 'post_status'    => array('publish', 'draft', 'pending', 'future', 'private') // Incluir borradores etc.

        'post_status' => array('publish')

    );

    $hijos = get_posts($args);

    // Si hay hijos, listarlos

    if ($hijos) {

        echo '

        <style>

        .adm-home-sections-list {

            column-count: 2;

            column-gap: 1.5rem;

        }

        @media (min-width: 1024px) {

            .adm-home-sections-list {

            column-count: 3;

            }

        }

        </style>

        ';

        echo '<ul class="adm-home-sections-list" style="margin-top: 0;">';

        foreach ($hijos as $hijo) {

            // Obtener el enlace de edición

            $edit_link = get_edit_post_link($hijo->ID);

            // Verificar estado para añadir etiqueta (opcional, visualmente útil)

            $estado = '';

            if ($hijo->post_status != 'publish') {

                $estado = ' <span style="color:#888; font-size:0.85em;">(' . $hijo->post_status . ')</span>';

            }

            echo '<li style="margin-bottom: 8px; border-bottom: 1px solid #f0f0f0; padding-bottom: 5px;">';

            echo '<a href="' . esc_url($edit_link) . '" style="text-decoration: none; font-weight: 500;">';

            echo '✏️ ' . esc_html($hijo->post_title);

            echo '</a>';

            echo $estado;

            echo '</li>';

        }

        echo '</ul>';

        if (false) {

            // Botón opcional para crear un nuevo hijo directamente

            $add_new_link = admin_url('post-new.php?post_type=adm-sections&post_parent=' . $post->ID);

            echo '<div style="margin-top:15px; border-top:1px solid #ccc; padding-top:10px;">';

            echo '<a href="' . $add_new_link . '" class="button button-secondary" target="_blank">+ Añadir nuevo hijo</a>';

            echo '</div>';

        }

    } else {

        echo '<p>No se encontraron sub-secciones hijas para este elemento.</p>';

    }

}

add_action('acf/input/admin_head', 'custom_admin_js_logic');

function custom_admin_js_logic(){

    ?>

    <style>

        /* Cuando se alcanza el máximo, el contenedor de opciones (.choices) cambia */

        .acf-relationship.max-reached .choices {

            position: relative;

            /* Necesario para posicionar el bloqueo */

        }

        /* Esta es la capa que bloquea los clics */

        .acf-relationship.max-reached .choices::after {

            content: "Limite alcanzado";

            position: absolute;

            top: 0;

            left: 0;

            width: 100%;

            height: 100%;

            background-color: rgba(240, 240, 240, 0.7);

            z-index: 100;

            display: flex;

            justify-content: center;

            align-items: center;

            color: #333;

            font-weight: bold;

            font-size: 14px;

            cursor: not-allowed;

            backdrop-filter: blur(1px);

        }

    </style>

    <script type="text/javascript">

        (function ($) {

            // --- INTERCEPTOR AJAX ---

            if (typeof acf !== 'undefined') {

                acf.add_filter('relationship_ajax_data', function (data, field) {

                    var $el;

                    if (field.$el) { $el = field.$el; } else if (field instanceof jQuery) { $el = field; } else { $el = $(field); }

                    // Identificación robusta

                    var isMyField = false;

                    if ($el.attr('data-name') === '_entradas_manuales') isMyField = true;

                    if (isMyField) {

                        var $catSelect = $('.acf-taxonomy-field[data-taxonomy="category"] select');

                        var catVal = $catSelect.val();

                        if (!catVal) catVal = $('.acf-taxonomy-field[data-taxonomy="category"] input[type="hidden"]').val();

                        if (catVal) data.custom_category = catVal;

                    }

                    return data;

                });

            }

            $(document).ready(function () {

                // ---  Bloquea entradas disponibles cuando las seleccionadas alcanzan el maximo permitido

                function verificarBloqueo() {

                    // Obtener Máximo

                    var $inputMax = $('.acf-field[data-name="cantidad_maxima"] input[type="number"]');

                    var maxVal = parseInt($inputMax.val());

                    // Si no hay máximo o es inválido se desbloquea

                    if (isNaN(maxVal) || maxVal <= 0) {

                        $('.acf-field-69665113ee0e0 .acf-relationship').removeClass('max-reached');

                        return;

                    }

                    // Contar seleccionados

                    var $campoRelacion = $('.acf-field-69665113ee0e0');

                    var $contenedorRelacion = $campoRelacion.find('.acf-relationship');

                    var actuales = $contenedorRelacion.find('.values .values-list li').length;

                    // Aplica bloqueo

                    if (actuales >= maxVal) {

                        if (!$contenedorRelacion.hasClass('max-reached')) {

                            $contenedorRelacion.addClass('max-reached');

                        }

                    } else {

                        if ($contenedorRelacion.hasClass('max-reached')) {

                            $contenedorRelacion.removeClass('max-reached');

                        }

                    }

                }

                // --- OBSERVADOR, para detectar ---

                var targetNode = document.querySelector('.acf-field-69665113ee0e0 .values .values-list');

                if (targetNode) {

                    var observer = new MutationObserver(function (mutations) {

                        verificarBloqueo();

                    });

                    // Configuramos para detectar elementos añadidos/eliminados

                    observer.observe(targetNode, { childList: true });

                    // Ejecución inicial por si ya viene lleno

                    setTimeout(verificarBloqueo, 500);

                }

                // Detectar cambios en el input de cantidad máxima

                $(document).on('change keyup mouseup', '.acf-field[data-name="cantidad_maxima"] input', function () {

                    verificarBloqueo();

                });

                // --- Valida cantidad de entradas seleccionadas al momento de hacer submit ---

                $(document).on('click', '#publish', function (e) {

                    var $inputMin = $('.acf-field[data-name="cantidad_minima"] input[type="number"]');

                    var minVal = parseInt($inputMin.val());

                    if (!isNaN(minVal) && minVal > 0) {

                        var $campoRelacion = $('.acf-field-69665113ee0e0');

                        var seleccionados = $campoRelacion.find('.values .values-list li').length;

                        if (seleccionados < minVal) {

                            e.preventDefault(); e.stopImmediatePropagation();

                            alert('🛑 FALTAN ENTRADAS:\n\nRequeridas: ' + minVal + '\nSeleccionadas: ' + seleccionados);

                            $(this).removeClass('disabled button-disabled button-primary-disabled');

                            $('#major-publishing-actions .spinner').removeClass('is-active');

                            $('html, body').animate({ scrollTop: $campoRelacion.offset().top - 150 }, 500);

                            return false;

                        }

                    }

                });

                // --- DETONADOR DE RECARGA, cuando cambia la categoría se genera una busqueda por las categorias seleccionadas ---

                var selectorCat = '.acf-taxonomy-field[data-taxonomy="category"] select, .acf-taxonomy-field[data-taxonomy="category"] input';

                $(document).on('change', selectorCat, function () {

                    var relationshipField = acf.getField('field_69665113ee0e0');

                    if (!relationshipField) relationshipField = acf.getField({ name: '_entradas_manuales' });

                    if (relationshipField) {

                        var $el = relationshipField.$el;

                        var $search = $el.find('input[type="text"]').first();

                        if ($search.length > 0) {

                            var xhr = $el.find('.acf-relationship').data('xhr');

                            if (xhr) xhr.abort();

                            $search.val(' ').trigger('keyup');

                            setTimeout(function () {

                                $search.val('').trigger('keyup');

                                // Recalcular bloqueo tras filtrar

                                setTimeout(verificarBloqueo, 500);

                            }, 100);

                        }

                    }

                });

            });

        })(jQuery);

    </script>

    <?php

}

add_filter('acf/fields/relationship/query', 'filter_relationship', 50, 3);

function filter_relationship($args, $field, $post_id){

    $es_mi_campo = false;

    if ($field['key'] === 'field_69665113ee0e0') {

        $es_mi_campo = true;

    } elseif (strpos($field['name'], '_entradas_manuales') !== false) {

        $es_mi_campo = true;

    } elseif (strpos($field['_name'], '_entradas_manuales') !== false) {

        $es_mi_campo = true;

    }

    if (!$es_mi_campo) {

        return $args;

    }

    // Aplicar filtro si hay categoría seleccionada

    if (isset($_POST['custom_category']) && !empty($_POST['custom_category'])) {

        $datos_recibidos = $_POST['custom_category'];

        if (is_array($datos_recibidos)) {

            $cat_ids = array_map('intval', $datos_recibidos);

        } else {

            $cat_ids = array(intval($datos_recibidos));

        }

        $args['tax_query'] = array(

            'relation' => 'AND',

            array(

                'taxonomy' => 'category',

                'field' => 'term_id',

                'terms' => $cat_ids,

                'operator' => 'IN',

                'include_children' => true,

            ),

        );

    }

    return $args;

}

add_action('admin_init', function () {

    global $god_user;

    if ( get_current_user_id() !== $god_user ) {

        return;

    }

    add_post_type_support('adm-sections', 'page-attributes');

    // Agregar la columna al encabezado

    add_filter('manage_adm-sections_posts_columns', 'agregar_columna_orden_adm');

    function agregar_columna_orden_adm($columns){

        $columns['menu_order'] = 'Orden';

        return $columns;

    }

    // Mostrar el valor en la fila

    add_action('manage_adm-sections_posts_custom_column', 'mostrar_valor_orden_adm', 10, 2);

    function mostrar_valor_orden_adm($column, $post_id){

        if ($column === 'menu_order') {

            $post = get_post($post_id);

            echo (int) $post->menu_order;

        }

    }

});

add_action('acf/input/admin_head', 'bloquear_grupo_config_section');

function bloquear_grupo_config_section() {

    

    global $god_user;

    // 1. Si es el usuario 53, no hacemos nada (puede editar)

    if ( get_current_user_id() == $god_user ) {

        return;

    }

    // 2. Inyectamos CSS y JS para bloquear la sección "_config_section"

    ?>

    <style>

        

        <?php if(true): ?>

            div[id^="acf-group"]:has([data-name="_config_section"]) {
                display: none !important;
            }

            div[id^="acf-group_6978c6085f5af"] {
                display: none !important;
            }

        <?php else : ?>

            .acf-field[data-name="_config_section"] {

                opacity: 0.6;                 /* Se ve grisáceo */

                pointer-events: none;         /* No recibe clics del mouse */

                background-color: #f9f9f9;    /* Fondo para destacar que está inactivo */

            }

            /* Ocultar botones de acción si es un repetidor o grupo */

            .acf-field[data-name="_config_section"] .acf-actions,

            .acf-field[data-name="_config_section"] .acf-button {

                display: none !important;

            }

        <?php endif; ?>

    </style>

    <script type="text/javascript">

    (function($){

        // JS: Se ejecuta al cargar ACF para poner el atributo 'disabled' real

        // Esto previene navegación con teclado (TAB) y envíos de formulario

        acf.addAction('prepare', function(){

            var $group = $('.acf-field[data-name="_config_section"]');            

            // Busca todos los inputs, textareas y selects dentro del grupo y desactívalos
            $group.find('input, textarea, select, button').prop('disabled', true);            

            // Caso especial: Editores WYSIWYG o Select2
            $group.find('.select2-container').css('pointer-events', 'none');


            var $group2 = $('#acf-group_6978c6085f5af');
            $group2.find('input, textarea, select, button').prop('disabled', true);
            $group2.find('.select2-container').css('pointer-events', 'none');

        });

    })(jQuery);

    </script>

    <?php

}