<?php

/**
 * 
 */
class HtmlDpsCategory
{
    
    function __construct()
    {
        
    }

    private function hideTaxonomy( $key='' ){
        return in_array( 
            $key, 
            [
                'dps_additional_covers',
                'nav_menu',
                'link_category',
                'post_format',
                'amp_validation_error'
            ]
        );
    }

    private function getTaxonomies(){
        $tmp = get_taxonomies([],'objects');
        if(empty($tmp) || !is_array($tmp) || count($tmp)==0 )
            return [];
        $aux = [];
        foreach ($tmp as $key => $value) {

            if( $this->hideTaxonomy( $value->name ) )
                continue;

            $aux[] = (object)[
                'name'  => $value->name,
                'label' => $value->label,
            ];
        }
        return $aux;
    }


    public function extraFieldsInCreateTerm($taxonomy){
        global $_dps_category;
        

        wp_enqueue_script('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/js/select2/select2.full.min.js', array('jquery') );
        wp_enqueue_script('dps-select2-lang-es', DASHBOARD_STATIC_HTML_URL.'public/js/select2/i18n/es.js', array('jquery') );
        wp_enqueue_script('dps-category-portada', DASHBOARD_STATIC_HTML_URL.'public/js/category_portada.js?r='.rand(1,9999), array('jquery') );
        wp_enqueue_style('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/css/select2/select2.min.css' );

        $dashboard_static_html_post_types = dpsDsh_getPostTypes();
        $taxonomies                       = $this->getTaxonomies();

        ?>
        
        <tr class="form-field">
            <th scope="row" valign="top" style="padding: 0;">
                <h4>Configuración</h4>
                <p>Programa manualmente la portada o lista en una portada generica los post</p>
            </th>
        </tr>
        <tr class="form-field" >
            <th scope="row" valign="top">
                <label for="_dps_front_type_relation"><?php _e('Tipo de relación'); ?></label>
            </th>
            <td>
                <div class="css-extra-fields__content" >
                    
                    <div class="css-extra-fields__box" >
                        <div class="css-extra-fields__field">
                            <label for="_dps_front_type_relation_default">
                                <input type="radio" name="_dps_front_type_relation" id="_dps_front_type_relation_default" value="" checked>Ninguna
                            </label>
                        </div>
                        <div class="css-extra-fields__field">
                            <label for="_dps_front_type_relation_especial">
                                <input type="radio" name="_dps_front_type_relation" id="_dps_front_type_relation_especial" value="query">Query adicional
                            </label>
                        </div>
                        <em>*Esto permite saber que datos desplegar en la portada</em>
                    </div>


                    <div class="css-extra-fields__field" style="display: none; margin-top: 10px;" >
                        <label for="_dps_front_post_type">Seleccione un <strong>post type</strong></label>
                        <select name="_dps_front_param_query[post_type]" disabled id="_dps_front_post_type" style="width:99%;max-width:25em;">
                            <option value="">--Ninguna--</option>
                            <?php foreach ($dashboard_static_html_post_types as $key => $value):?>
                                <option value="<?php echo $value; ?>"><?php echo $value; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <?php if(is_array($taxonomies) && count($taxonomies)>0 ): ?>
                    <?php foreach($taxonomies AS $value): ?>

                        <div class="css-extra-fields__field" style="display: none; margin-top: 10px;" >
                            <label for="_dps_front_category__<?php echo $value->name; ?>">Busque y seleccione una <strong><?php echo $value->label; ?></strong></label>
                            <select 
                                disabled 
                                multiple
                                name="_dps_front_param_query[taxonomies][<?php echo $value->name; ?>][]" 
                                class="js-taxonomy-select2" 
                                data-taxonomy="<?php echo $value->name; ?>"
                                id="_dps_front_category__<?php echo $value->name; ?>" 
                                style="width:99%;max-width:25em;">
                            </select>
                        </div>

                    <?php endforeach; ?>
                    <?php endif; ?>


                </div>
            </td>
        </tr>

        <style>
            .css-extra-fields__content{
                margin-bottom: 20px;
            }
            .css-extra-fields__box{
                margin-bottom: 10px; 
                display: block;
            }
            .css-extra-fields__field{
                display: block;
            }
        </style>


        <?php
    }

    public function extraFieldsInEditTerm( $term, $taxonomy ){
        global $_dps_category;
        

        wp_enqueue_script('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/js/select2/select2.full.min.js', array('jquery') );
        wp_enqueue_script('dps-select2-lang-es', DASHBOARD_STATIC_HTML_URL.'public/js/select2/i18n/es.js', array('jquery') );
        wp_enqueue_script('dps-category-portada', DASHBOARD_STATIC_HTML_URL.'public/js/category_portada.js?r='.rand(1,9999), array('jquery') );
        wp_enqueue_style('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/css/select2/select2.min.css' );

        $dashboard_static_html_post_types = dpsDsh_getPostTypes();
        $taxonomies                       = $this->getTaxonomies();
        $_dps_front_type_relation         = get_term_meta($term->term_id,'_dps_front_type_relation', true);
        $_dps_front_param_query           = get_term_meta($term->term_id,'_dps_front_param_query', true);
        $category                         = false;
        $post_type                        = false;
        $taxonomies_selected              = [];
        if(!empty($_dps_front_type_relation)){
            if($_dps_front_type_relation=='query'){
                if( isset($_dps_front_param_query['taxonomies']) && is_array($_dps_front_param_query['taxonomies']) ){
                    foreach ($_dps_front_param_query['taxonomies'] as $key => $value) {
                        $taxonomies_selected[$key] = get_terms([
                            'taxonomy'   => $key,
                            'hide_empty' => false,
                            'include'    => $value,
                            'number'     => '',
                        ]);
                    }
                }
                if( isset($_dps_front_param_query['post_type']) )
                    $post_type = (string)$_dps_front_param_query['post_type'];
            }
        }

        ?>
        <tr class="form-field">
            <th scope="row" valign="top" style="padding: 0;">
                <h4>Portadas - Configuración</h4>
                <p>Programa manualmente la portada o lista en una portada generica los post</p>
            </th>
        </tr>
        <tr class="form-field" >
            <th scope="row" valign="top">
                <label for="_dps_front_type_relation"><?php _e('Tipo de relación'); ?></label>
            </th>
            <td>
                <div class="css-extra-fields__content" >
                    
                    <div class="css-extra-fields__box" >
                        <div class="css-extra-fields__field">
                            <label for="_dps_front_type_relation_default">
                                <input type="radio" name="_dps_front_type_relation" id="_dps_front_type_relation_default" value="" checked>Ninguna
                            </label>
                        </div>
                        <div class="css-extra-fields__field">
                            <label for="_dps_front_type_relation_especial">
                                <input type="radio" name="_dps_front_type_relation" id="_dps_front_type_relation_especial" value="query">Query adicional
                            </label>
                        </div>
                        <em>*Esto permite saber que datos desplegar en la portada</em>
                    </div>
                    

                    <div class="css-extra-fields__field" style="display: none; margin-top: 10px;" >
                        <label for="_dps_front_post_type">Seleccione un <strong>post type</strong></label><br>
                        <select name="_dps_front_param_query[post_type]" disabled id="_dps_front_post_type" style="width:99%;max-width:25em;">
                            <option value="">--Ninguna--</option>
                            <?php foreach ($dashboard_static_html_post_types as $key => $value):?>
                            <?php if(!empty($post_type) && $post_type==$value ): ?>
                                <option value="<?php echo $value; ?>" selected><?php echo $value; ?></option>
                            <?php else: ?>
                                <option value="<?php echo $value; ?>" ><?php echo $value; ?></option>
                            <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>


                    <?php if(is_array($taxonomies) && count($taxonomies)>0 ): ?>
                    <?php foreach($taxonomies AS $value): ?>

                        <div class="css-extra-fields__field" style="display: none; margin-top: 10px;" >
                            <label for="_dps_front_category__<?php echo $value->name; ?>">Busque y seleccione una <strong><?php echo $value->label; ?></strong></label>
                            <select 
                                disabled 
                                multiple
                                name="_dps_front_param_query[taxonomies][<?php echo $value->name; ?>][]" 
                                class="js-taxonomy-select2" 
                                data-taxonomy="<?php echo $value->name; ?>"
                                id="_dps_front_category__<?php echo $value->name; ?>" 
                                style="width:99%;max-width:25em;">
                                <?php if(isset($taxonomies_selected[$value->name]) && is_array($taxonomies_selected[$value->name]) ): ?>
                                <?php foreach ($taxonomies_selected[$value->name] as $taxo): ?>
                                    <option value="<?php echo $taxo->term_id ?>" selected ><?php echo $taxo->name; ?></option>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                    <?php endforeach; ?>
                    <?php endif; ?>


                </div>
            </td>
        </tr>

        <style>
            .css-extra-fields__content{
                margin-bottom: 20px;
            }
            .css-extra-fields__box{
                margin-bottom: 10px; 
                display: block;
            }
            .css-extra-fields__field{
                display: block;
            }
        </style>

        <script>
            var _dps_front_type_relation = "<?php echo ( !empty($_dps_front_type_relation) )? $_dps_front_type_relation : ''; ?>";
        </script>
        <?php
    }
}

