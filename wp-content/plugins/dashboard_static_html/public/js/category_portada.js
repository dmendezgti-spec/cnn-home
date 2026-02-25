jQuery(document).ready(function($) {

    function changeItemsByRelation(value){
        var $taxonomy             = $('.js-taxonomy-select2');
        var $_dps_front_post_type = $('#_dps_front_post_type');
        if(value=='query'){
            $taxonomy.prop('disabled',false).parent().show();
            $_dps_front_post_type.prop('disabled',false).parent().show();
        }
        else{
            $taxonomy.prop('disabled',true).parent().hide();
            $_dps_front_post_type.prop('disabled',true).parent().hide();
        }
    }

    function initSelect2(  ){
        // INIT SELECT2
        $('.js-taxonomy-select2').select2({
            placeholder : 'Escriba para buscar una taxonomia',
            language: "es",
            allowClear: true,
            ajax: {
                url: ajaxurl, // AJAX URL is predefined in WordPress admin
                dataType: 'json',
                type: 'post',
                delay: 250, // delay in ms while typing when to perform a AJAX search
                data: function (params) {
                    return {
                        search      : params.term, // search query
                        taxonomy    : $(this).data('taxonomy'),
                        action      : 'dashboard_static_filter_category' // AJAX action for admin-ajax.php
                    };
                },
                processResults: function( data ) {
                    var options = [];
                    if ( data ) {
     
                        // data is the array of arrays, and each of them contains ID and the Label of the option
                        $.each( data.return, function( index, text ) { // do not forget that "index" is just auto incremented value
                            options.push( { id: text.id, text: text.name  } );
                        });
     
                    }
                    return {
                        results: options
                    };
                },
                cache: false
            },
            minimumInputLength: 1
        });
    }

    $('input[name="_dps_front_type_relation"]').on('change', function(e){
        var value = $(this).val();
        changeItemsByRelation(value);
    });

    if(typeof _dps_front_type_relation!='undefined' ){
        // INICIALIZAMOS SEGUN LA RELACION
        $('input[name="_dps_front_type_relation"][value="'+_dps_front_type_relation+'"]').prop('checked',true);
        changeItemsByRelation(_dps_front_type_relation);
    }

    initSelect2(  );
    // $('.js-taxonomy-select2').each(function(i,item){
    //     initSelect2( $(item) );
    // });

});