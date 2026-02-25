<?php

if( function_exists('acf_add_options_page') ) {

        acf_add_options_sub_page(array(

            'page_title'    => 'Home',

            'menu_title'    => 'Home',

            'parent_slug'   => 'editar-bloques-dps',

            'menu_slug'     => 'acf-options-order-home',

        ));

    }

if( function_exists('acf_add_local_field_group') ):

acf_add_local_field_group(array(

                            'key' => 'group_62bb51cc48634_341',

                            'title' => 'Orden de los bloques',

                            'fields' => array(

                                array(

                                        'key' => 'field_62d1a830db8a5_1755792087_326100',

                                        'label' => 'Principal',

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

                                    ),array (
  'key' => 'field_67d9957c48b5d_1755792087_326100',
  'label' => 'Principal',
  'name' => 'field_67d9957c48b5d_1755792087_326100',
  'aria-label' => '',
  'prefix' => 'acf',
  'type' => 'group',
  'value' => NULL,
  'menu_order' => 7,
  'instructions' => '',
  'required' => 0,
  'class' => '',
  'conditional_logic' => 0,
  'wrapper' => 
  array (
    'width' => '',
    'class' => '',
    'id' => '',
  ),
  'layout' => 'block',
  'sub_fields' => 
  array (
    0 => 
    array (
      'key' => 'field_67d9957d48b5e_1755792087_326100_0',
      'label' => 'Activar Titulo Bloque',
      'name' => '_dps_bloque_j_activar_titulo_bloque',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 0,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => 'Muestra un titulo superior sobre el bloque',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    1 => 
    array (
      'key' => 'field_67d9957d48b5f_1755792087_326100_1',
      'label' => 'Titulo',
      'name' => '_dps_bloque_j_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 1,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9957d48b5e_1755792087_326100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    2 => 
    array (
      'key' => 'field_67d9957d48b60_1755792087_326100_2',
      'label' => 'Color Titulo',
      'name' => '_dps_bloque_j_color_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 2,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9957d48b5e_1755792087_326100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 'hsl(356, 83%, 51%)',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    3 => 
    array (
      'key' => 'field_67d9957e48b63_1755792087_326100_3',
      'label' => 'Enlace del Titulo',
      'name' => '_dps_bloque_j_enlace',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'url',
      'menu_order' => 3,
      'instructions' => 'Completar si se necesita que el titulo de la sección
<br/>
sea clickeable',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9957d48b5e_1755792087_326100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
    ),
    4 => 
    array (
      'key' => 'field_67d9957e48b66_1755792087_326100_4',
      'label' => 'Color Fondo',
      'name' => '_dps_bloque_j_color_fondo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 4,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    5 => 
    array (
      'key' => 'field_67d9957e48b67_1755792087_326100_5',
      'label' => 'Color Letra',
      'name' => '_dps_bloque_j_color_letra',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 5,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    6 => 
    array (
      'key' => 'field_67d9960148b72_1755792087_326100_6',
      'label' => 'Activar Minuto a Minuto',
      'name' => '_dps_bloque_j_activar_mm',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 6,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    7 => 
    array (
      'key' => 'field_67d9963a48b73_1755792087_326100_7',
      'label' => 'Codigo Minuto a Minuto',
      'name' => '_dps_bloque_j_codigo_mm',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 7,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9960148b72_1755792087_326100_6',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    8 => 
    array (
      'key' => 'field_67d9957e48b68_1755792087_326100_8',
      'label' => 'Categoria',
      'name' => '_dps_bloque_j_categoria',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'taxonomy',
      'menu_order' => 8,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'taxonomy' => 'category',
      'add_term' => 0,
      'save_terms' => 0,
      'load_terms' => 0,
      'return_format' => 'object',
      'field_type' => 'select',
      'allow_null' => 1,
      'multiple' => 0,
    ),
    9 => 
    array (
      'key' => 'field_67d9957e48b69_1755792087_326100_9',
      'label' => 'Activar Notas Manuales',
      'name' => '_dps_bloque_j_activar_notas_manuales',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 9,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    10 => 
    array (
      'key' => 'field_67d9957e48b6a_1755792087_326100_10',
      'label' => 'Completar Notas',
      'name' => '_dps_bloque_j_completar_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 10,
      'instructions' => 'Permite completar notas relacionadas a la categoría, Ej. Si el limite es 6 y hay 4 notas  manuales, se agregaran 2 notas para cumplir el bloque.',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9957e48b69_1755792087_326100_9',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    11 => 
    array (
      'key' => 'field_67d9957e48b6b_1755792087_326100_11',
      'label' => 'Notas',
      'name' => '_dps_bloque_j_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'relationship',
      'menu_order' => 11,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67d9957e48b69_1755792087_326100_9',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'post_type' => 
      array (
        0 => 'post',
      ),
      'post_status' => '',
      'taxonomy' => '',
      'filters' => 
      array (
        0 => 'search',
        1 => 'taxonomy',
      ),
      'return_format' => 'object',
      'min' => '',
      'max' => 4,
      'elements' => '',
    ),
    12 => 
    array (
      'key' => 'field_67d9957e48b6d_1755792087_326100_12',
      'label' => 'Margen Superior',
      'name' => '_dps_bloque_j_margen_superior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 12,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    13 => 
    array (
      'key' => 'field_67d9957f48b6e_1755792087_326100_13',
      'label' => 'Margen Inferior',
      'name' => '_dps_bloque_j_margen_inferior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 13,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    14 => 
    array (
      'key' => 'field_67d9957f48b6f_1755792087_326100_14',
      'label' => 'Margen Superior Mobile',
      'name' => '_dps_bloque_j_margen_superior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 14,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    15 => 
    array (
      'key' => 'field_67d9957f48b70_1755792087_326100_15',
      'label' => 'Margen Inferior Mobile',
      'name' => '_dps_bloque_j_margen_inferior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 15,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
  ),
  '_name' => '_dps_bloque_a_copy',
  '_valid' => 1,
),array(

                                        'key' => 'field_62d1a830db8a5_1755806755_88100',

                                        'label' => 'Publicidad',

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

                                    ),array (
  'key' => 'field_62d709526bf1d_1755806755_88100',
  'label' => 'Publicidad',
  'name' => 'field_62d709526bf1d_1755806755_88100',
  'aria-label' => '',
  'prefix' => 'acf',
  'type' => 'group',
  'value' => NULL,
  'menu_order' => 8,
  'instructions' => '',
  'required' => 0,
  'class' => '',
  'conditional_logic' => 0,
  'wrapper' => 
  array (
    'width' => '',
    'class' => '',
    'id' => '',
  ),
  'layout' => 'block',
  'sub_fields' => 
  array (
    0 => 
    array (
      'key' => 'field_62d9a098af36a_1755806755_88100_0',
      'label' => 'Script Banner',
      'name' => '_dps_bloque_publicidad_script_banner',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'textarea',
      'menu_order' => 0,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'maxlength' => '',
      'rows' => '',
      'new_lines' => '',
    ),
    1 => 
    array (
      'key' => 'field_62fe97621dd2a_1755806755_88100_1',
      'label' => 'Script Banner Mobile',
      'name' => '_dps_bloque_publicidad_script_banner_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'textarea',
      'menu_order' => 1,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'maxlength' => '',
      'rows' => '',
      'new_lines' => '',
    ),
    2 => 
    array (
      'key' => 'field_668ef1707599b_1755806755_88100_2',
      'label' => 'Clases Banner',
      'name' => '_dps_bloque_publicidad_clases_banner',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 2,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 'u-the-banner',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    3 => 
    array (
      'key' => 'field_62d9a0ebaf36b_1755806755_88100_3',
      'label' => 'Margen Superior',
      'name' => '_dps_bloque_publicidad_margen_superior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 3,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    4 => 
    array (
      'key' => 'field_62d9a14caf36c_1755806755_88100_4',
      'label' => 'Margen Inferior',
      'name' => '_dps_bloque_publicidad_margen_inferior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 4,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    5 => 
    array (
      'key' => 'field_62feb61ea7c8c_1755806755_88100_5',
      'label' => 'Margen Superior Mobile',
      'name' => '_dps_bloque_publicidad_margen_superior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 5,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    6 => 
    array (
      'key' => 'field_62feb64b8620f_1755806755_88100_6',
      'label' => 'Margen Inferior Mobile',
      'name' => '_dps_bloque_publicidad_margen_inferior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 6,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
  ),
  '_name' => '_dps_bloque_publicidad',
  '_valid' => 1,
),array(

                                        'key' => 'field_62d1a830db8a5_1755792092_474100',

                                        'label' => 'Actual',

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

                                    ),array (
  'key' => 'field_62c5eef4fb606_1755792092_474100',
  'label' => 'Actual',
  'name' => 'field_62c5eef4fb606_1755792092_474100',
  'aria-label' => '',
  'prefix' => 'acf',
  'type' => 'group',
  'value' => NULL,
  'menu_order' => 1,
  'instructions' => '',
  'required' => 0,
  'class' => '',
  'conditional_logic' => 0,
  'wrapper' => 
  array (
    'width' => '',
    'class' => '',
    'id' => '',
  ),
  'layout' => 'block',
  'sub_fields' => 
  array (
    0 => 
    array (
      'key' => 'field_669e59e869e8e_1755792092_474100_0',
      'label' => 'Activar Titulo Bloque',
      'name' => '_dps_bloque_a_activar_titulo_bloque',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 0,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => 'Muestra un titulo superior sobre el bloque',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    1 => 
    array (
      'key' => 'field_6463f7cb8cfff_1755792092_474100_1',
      'label' => 'Titulo',
      'name' => '_dps_bloque_a_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 1,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_669e59e869e8e_1755792092_474100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    2 => 
    array (
      'key' => 'field_669e5a6569e8f_1755792092_474100_2',
      'label' => 'Color Titulo',
      'name' => '_dps_bloque_a_color_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 2,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_669e59e869e8e_1755792092_474100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 'hsl(356, 83%, 51%)',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    3 => 
    array (
      'key' => 'field_669e5b29c2b6a_1755792092_474100_3',
      'label' => 'Enlace del Titulo',
      'name' => '_dps_bloque_a_enlace',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'url',
      'menu_order' => 3,
      'instructions' => 'Completar si se necesita que el titulo de la sección
<br/>
sea clickeable',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_669e59e869e8e_1755792092_474100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
    ),
    4 => 
    array (
      'key' => 'field_67fe846eef739_1755792092_474100_4',
      'label' => 'Activar Titulo Patrocinador',
      'name' => '_dps_bloque_a_activar_titulo_patrocinador',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 4,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => 'Activar para añadir banner de patrocinador',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    5 => 
    array (
      'key' => 'field_67fe84adef73a_1755792092_474100_5',
      'label' => 'banner Patrocinador (IZQUIERDA)',
      'name' => '_dps_bloque_a_banner_patrocinador_izq',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'image',
      'menu_order' => 5,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67fe846eef739_1755792092_474100_4',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'return_format' => 'url',
      'library' => 'all',
      'min_width' => '',
      'min_height' => '',
      'min_size' => '',
      'max_width' => '',
      'max_height' => '',
      'max_size' => '',
      'mime_types' => '',
      'preview_size' => 'medium',
    ),
    6 => 
    array (
      'key' => 'field_67fe84d3ef73b_1755792092_474100_6',
      'label' => 'banner Patrocinador (DERECHA)',
      'name' => '_dps_bloque_a_banner_patrocinador_der',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'image',
      'menu_order' => 6,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67fe846eef739_1755792092_474100_4',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'return_format' => 'url',
      'library' => 'all',
      'min_width' => '',
      'min_height' => '',
      'min_size' => '',
      'max_width' => '',
      'max_height' => '',
      'max_size' => '',
      'mime_types' => '',
      'preview_size' => 'medium',
    ),
    7 => 
    array (
      'key' => 'field_669e5d259a7a1_1755792092_474100_7',
      'label' => 'Color Fondo',
      'name' => '_dps_bloque_a_color_fondo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 7,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    8 => 
    array (
      'key' => 'field_669e5d489a7a2_1755792092_474100_8',
      'label' => 'Color Letra',
      'name' => '_dps_bloque_a_color_letra',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 8,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    9 => 
    array (
      'key' => 'field_6806975ab38ad_1755792092_474100_9',
      'label' => 'Mostrar Hora',
      'name' => '_dps_bloque_a_mostrar_hora',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 9,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => 'Activar para añadir hora a las notas',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    10 => 
    array (
      'key' => 'field_640a3b478012d_1755792092_474100_10',
      'label' => 'Categoria',
      'name' => '_dps_bloque_a_categoria',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'taxonomy',
      'menu_order' => 10,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'taxonomy' => 'category',
      'field_type' => 'select',
      'allow_null' => 1,
      'add_term' => 0,
      'save_terms' => 0,
      'load_terms' => 0,
      'return_format' => 'object',
      'multiple' => 0,
    ),
    11 => 
    array (
      'key' => 'field_62d70df1d4535_1755792092_474100_11',
      'label' => 'Activar Notas Manuales',
      'name' => '_dps_bloque_a_activar_notas_manuales',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 11,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui' => 1,
      'ui_on_text' => '',
      'ui_off_text' => '',
    ),
    12 => 
    array (
      'key' => 'field_62fd633cc989d_1755792092_474100_12',
      'label' => 'Completar Notas',
      'name' => '_dps_bloque_a_completar_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 12,
      'instructions' => 'Permite completar notas relacionadas a la categoría, Ej. Si el limite es 6 y hay 4 notas  manuales, se agregaran 2 notas para cumplir el bloque.',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_62d70df1d4535_1755792092_474100_11',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui' => 1,
      'ui_on_text' => '',
      'ui_off_text' => '',
    ),
    13 => 
    array (
      'key' => 'field_62d70c2142a9d_1755792092_474100_13',
      'label' => 'Notas',
      'name' => '_dps_bloque_a_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'relationship',
      'menu_order' => 13,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_62d70df1d4535_1755792092_474100_11',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'post_type' => 
      array (
        0 => 'post',
      ),
      'post_status' => '',
      'taxonomy' => '',
      'filters' => 
      array (
        0 => 'search',
        1 => 'taxonomy',
      ),
      'return_format' => 'object',
      'min' => '',
      'max' => 4,
      'elements' => '',
    ),
    14 => 
    array (
      'key' => 'field_65a0481acb88d_1755792092_474100_14',
      'label' => 'Banner',
      'name' => '_dps_bloque_a_banner',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'textarea',
      'menu_order' => 14,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'maxlength' => '',
      'rows' => '',
      'placeholder' => '',
      'new_lines' => '',
    ),
    15 => 
    array (
      'key' => 'field_659455f945d0c_1755792092_474100_15',
      'label' => 'Margen Superior',
      'name' => '_dps_bloque_a_margen_superior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 15,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    16 => 
    array (
      'key' => 'field_6594569245d0d_1755792092_474100_16',
      'label' => 'Margen Inferior',
      'name' => '_dps_bloque_a_margen_inferior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 16,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    17 => 
    array (
      'key' => 'field_659456a645d0e_1755792092_474100_17',
      'label' => 'Margen Superior Mobile',
      'name' => '_dps_bloque_a_margen_superior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 17,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    18 => 
    array (
      'key' => 'field_659456b345d0f_1755792092_474100_18',
      'label' => 'Margen Inferior Mobile',
      'name' => '_dps_bloque_a_margen_inferior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 18,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
  ),
  '_name' => '_dps_bloque_a',
  '_valid' => 1,
),array(

                                        'key' => 'field_62d1a830db8a5_1755806759_453100',

                                        'label' => 'Publicidad',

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

                                    ),array (
  'key' => 'field_62d709526bf1d_1755806759_453100',
  'label' => 'Publicidad',
  'name' => 'field_62d709526bf1d_1755806759_453100',
  'aria-label' => '',
  'prefix' => 'acf',
  'type' => 'group',
  'value' => NULL,
  'menu_order' => 8,
  'instructions' => '',
  'required' => 0,
  'class' => '',
  'conditional_logic' => 0,
  'wrapper' => 
  array (
    'width' => '',
    'class' => '',
    'id' => '',
  ),
  'layout' => 'block',
  'sub_fields' => 
  array (
    0 => 
    array (
      'key' => 'field_62d9a098af36a_1755806759_453100_0',
      'label' => 'Script Banner',
      'name' => '_dps_bloque_publicidad_script_banner',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'textarea',
      'menu_order' => 0,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'maxlength' => '',
      'rows' => '',
      'new_lines' => '',
    ),
    1 => 
    array (
      'key' => 'field_62fe97621dd2a_1755806759_453100_1',
      'label' => 'Script Banner Mobile',
      'name' => '_dps_bloque_publicidad_script_banner_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'textarea',
      'menu_order' => 1,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'maxlength' => '',
      'rows' => '',
      'new_lines' => '',
    ),
    2 => 
    array (
      'key' => 'field_668ef1707599b_1755806759_453100_2',
      'label' => 'Clases Banner',
      'name' => '_dps_bloque_publicidad_clases_banner',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 2,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 'u-the-banner',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    3 => 
    array (
      'key' => 'field_62d9a0ebaf36b_1755806759_453100_3',
      'label' => 'Margen Superior',
      'name' => '_dps_bloque_publicidad_margen_superior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 3,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    4 => 
    array (
      'key' => 'field_62d9a14caf36c_1755806759_453100_4',
      'label' => 'Margen Inferior',
      'name' => '_dps_bloque_publicidad_margen_inferior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 4,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    5 => 
    array (
      'key' => 'field_62feb61ea7c8c_1755806759_453100_5',
      'label' => 'Margen Superior Mobile',
      'name' => '_dps_bloque_publicidad_margen_superior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 5,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
    6 => 
    array (
      'key' => 'field_62feb64b8620f_1755806759_453100_6',
      'label' => 'Margen Inferior Mobile',
      'name' => '_dps_bloque_publicidad_margen_inferior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 6,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
      'min' => '',
      'max' => '',
      'step' => '',
    ),
  ),
  '_name' => '_dps_bloque_publicidad',
  '_valid' => 1,
),array(

                                        'key' => 'field_62d1a830db8a5_1755792100_823100',

                                        'label' => 'Otros',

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

                                    ),array (
  'key' => 'field_65a7f784fd3da_1755792100_823100',
  'label' => 'Otros',
  'name' => 'field_65a7f784fd3da_1755792100_823100',
  'aria-label' => '',
  'prefix' => 'acf',
  'type' => 'group',
  'value' => NULL,
  'menu_order' => 5,
  'instructions' => '',
  'required' => 0,
  'class' => '',
  'conditional_logic' => 0,
  'wrapper' => 
  array (
    'width' => '',
    'class' => '',
    'id' => '',
  ),
  'layout' => 'block',
  'sub_fields' => 
  array (
    0 => 
    array (
      'key' => 'field_66a8044313302_1755792100_823100_0',
      'label' => 'Activar Titulo Bloque',
      'name' => '_dps_bloque_e_activar_titulo_bloque',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 0,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => 'Muestra un titulo superior sobre el bloque',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    1 => 
    array (
      'key' => 'field_65a7f784fd3db_1755792100_823100_1',
      'label' => 'Titulo',
      'name' => '_dps_bloque_e_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'text',
      'menu_order' => 1,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'maxlength' => '',
      'placeholder' => '',
      'prepend' => '',
      'append' => '',
    ),
    2 => 
    array (
      'key' => 'field_65a7f9387822b_1755792100_823100_2',
      'label' => 'Enlace',
      'name' => '_dps_bloque_e_enlace',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'url',
      'menu_order' => 2,
      'instructions' => 'Completar si se necesita que el titulo de la sección
<br/>
sea clickeable',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'placeholder' => '',
    ),
    3 => 
    array (
      'key' => 'field_66a8048613303_1755792100_823100_3',
      'label' => 'Color Titulo',
      'name' => '_dps_bloque_e_color_titulo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 3,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_66a8044313302_1755792100_823100_0',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 'hsl(356, 83%, 51%)',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    4 => 
    array (
      'key' => 'field_67e71941f9203_1755792100_823100_4',
      'label' => 'Color Fondo',
      'name' => '_dps_bloque_e_color_fondo',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'color_picker',
      'menu_order' => 4,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => '',
      'enable_opacity' => 0,
      'return_format' => 'string',
    ),
    5 => 
    array (
      'key' => 'field_65a7f784fd3dc_1755792100_823100_5',
      'label' => 'Categoria',
      'name' => '_dps_bloque_e_categoria',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'taxonomy',
      'menu_order' => 5,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'taxonomy' => 'category',
      'add_term' => 0,
      'save_terms' => 0,
      'load_terms' => 0,
      'return_format' => 'object',
      'field_type' => 'select',
      'allow_null' => 1,
      'multiple' => 0,
    ),
    6 => 
    array (
      'key' => 'field_67e717c3f9200_1755792100_823100_6',
      'label' => 'Activar Notas Manuales',
      'name' => '_dps_bloque_e_activar_notas_manuales',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 6,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    7 => 
    array (
      'key' => 'field_67e7180df9201_1755792100_823100_7',
      'label' => 'Completar Notas',
      'name' => '_dps_bloque_e_completar_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'true_false',
      'menu_order' => 7,
      'instructions' => 'Permite completar notas relacionadas a la categoría, Ej. Si el limite es 6 y hay 4 notas  manuales, se agregaran 2 notas para cumplir el bloque.',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67e717c3f9200_1755792100_823100_6',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'message' => '',
      'default_value' => 0,
      'ui_on_text' => '',
      'ui_off_text' => '',
      'ui' => 1,
    ),
    8 => 
    array (
      'key' => 'field_67e7181ff9202_1755792100_823100_8',
      'label' => 'Notas',
      'name' => '_dps_bloque_e_notas',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'relationship',
      'menu_order' => 8,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'field' => 'field_67e717c3f9200_1755792100_823100_6',
            'operator' => '==',
            'value' => '1',
          ),
        ),
      ),
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'post_type' => 
      array (
        0 => 'post',
      ),
      'post_status' => '',
      'taxonomy' => '',
      'filters' => 
      array (
        0 => 'search',
        1 => 'taxonomy',
      ),
      'return_format' => 'object',
      'min' => '',
      'max' => 4,
      'elements' => '',
    ),
    9 => 
    array (
      'key' => 'field_65a7f8375ff4c_1755792100_823100_9',
      'label' => 'Margen Superior',
      'name' => '_dps_bloque_e_margen_superior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 9,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    10 => 
    array (
      'key' => 'field_65a7f784fd3e3_1755792100_823100_10',
      'label' => 'Margen Inferior',
      'name' => '_dps_bloque_e_margen_inferior',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 10,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    11 => 
    array (
      'key' => 'field_65a7f784fd3e4_1755792100_823100_11',
      'label' => 'Margen Superior Mobile',
      'name' => '_dps_bloque_e_margen_superior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 11,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
    12 => 
    array (
      'key' => 'field_65a7f8aa39148_1755792100_823100_12',
      'label' => 'Margen Inferior Mobile',
      'name' => '_dps_bloque_e_margen_inferior_mobile',
      'aria-label' => '',
      'prefix' => 'acf',
      'type' => 'number',
      'menu_order' => 12,
      'instructions' => '',
      'required' => 0,
      'class' => '',
      'conditional_logic' => 0,
      'wrapper' => 
      array (
        'width' => '',
        'class' => '',
        'id' => '',
      ),
      'default_value' => 20,
      'min' => '',
      'max' => '',
      'placeholder' => '',
      'step' => '',
      'prepend' => '',
      'append' => '',
    ),
  ),
  '_name' => '_dps_bloque_e',
  '_valid' => 1,
), 

                            ),

                            'location' => array(

                                array(

                                    array(

                                        'param' => 'options_page',

                                        'operator' => '==',

                                        'value' => 'acf-options-order-home',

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

                        ));

endif;