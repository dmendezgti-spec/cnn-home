jQuery(document).ready(function($) {

    function sendDataAjaxSetting(url, formData, $form)
    {
        var source   = $('#loading_template').html();
        var template = Handlebars.compile(source);
        var $btn     = $form.find('.btnSaveMenu');
        var $cargando= $form.find('.icon_cargando');

        $.ajax({
            url: url, 
            dataType: "json",
            type: 'POST',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            beforeSend: function(){
                $btn.prop('disabled', true);
                $cargando.html(template);
            },
            success: function(data){
                $btn.prop('disabled', false);
                $cargando.empty();

                if(data.status=='ok'){
                    swal({title: "Actualizado!",text: data.msg, type: 'success'});
                    location.reload();
                }
                else{
                    swal({title: "Error!",text: data.msg, type: 'error'});
                }
            },
            error: function(){
                $btn.prop('disabled', false);
                $cargando.empty();
                swal({title: "Error!",text: "Ocurrio un error procesando los datos", type: 'error'});
            }
            
        });
    }
    function addNumRow(){
        // num_row
        var wrapper = $(".js_rtb_form_dinamic_setting"); //Fields wrapper
        $.each( wrapper.find('.form-field'), function(i, item){
            $(this).find('.num_row').text(i+1);
        });
    }

    function validInputDinamic(){
    	// num_row
    	var wrapper = $(".js_rtb_form_dinamic_setting"); //Fields wrapper
    	var cont_false = 0;
    	$.each( wrapper.find('input'), function(i, item){
    		if( $(this).valid() ==false ){
    			cont_false++;
    		}
    	});
    	return cont_false;
    }

    //===================================================================
    // HANDLEBARS
    var source         = $("#rtb_setting_input_template").html();
    var template       = Handlebars.compile(source);
    //===================================================================
    

    //===================================================================
    // VAR
    var max_fields     = 100; //maximum input boxes allowed
    var wrapper        = $(".js_rtb_form_dinamic_setting"); //Fields wrapper
    var add_button     = $(".js_rtb_add_field_setting"); //Add button ID
    
    var x              = wrapper.find('.form-field').length; //initlal text box count
    var global_key     = x;
    var global_sub_key = wrapper.find('.form-field-submenu').length;
    //===================================================================


    //*******************************************************************
    //AGREGA UN OPCION AL MENU PRINCIPAL
    $(add_button).on('click', function(e){ //on add input button click
        e.preventDefault();

        if(x < max_fields){ //max input box allowed
            x++; //text box increment
            global_key ++;
            $(wrapper).append( template({key:global_key}) ); //add input box
            addNumRow();
        }
    });
    //*******************************************************************

    
    //*******************************************************************
    //ELIMINA UNA OPCION DEL MENU
    $(wrapper).on("click",".js_remove_field_setting", function(e){ //user click on remove text
        e.preventDefault(); 
        $(this).parent('div').remove(); 
        x--;
        addNumRow();
    });
    //*******************************************************************


    // ++++++++++++++++++++++++++++++++++++++++++++++
    // FORMULARIO
    var optionRules={
    };
    var messagesRules={
    };
    var validate_form=$("#formMenuSetting").validate({
        option:optionRules,
        messages:messagesRules,
        errorPlacement: function(error, element){
	     	$(".icon_cargando").append( error );
	    },
        highlight: function(element, errorClass){ 
            $(element).addClass('has-error');
        },
        unhighlight: function(element, errorClass){ 
            $(element).removeClass('has-error');
        },
        submitHandler: function(form){
        	if( validInputDinamic()>=1 ){
        		return false;
        	}

            var formData = new FormData( $("#formMenuSetting")[0] );
            formData.append('action', 'dashboard_static_create_setting');
            sendDataAjaxSetting( ajaxurl , formData, $("#formMenuSetting") );
        }
    });


    // ++++++++++++++++++++++++++++++++++++++++++++++
    // FORMULARIO IMPORT
    var optionRules={
    };
    var messagesRules={
    };
    $("#formMenuSettingImport").validate({
        option:optionRules,
        messages:messagesRules,
        errorPlacement: function(error, element){
            $(element).append( error );
        },
        highlight: function(element, errorClass){ 
            $(element).addClass('has-error');
        },
        unhighlight: function(element, errorClass){ 
            $(element).removeClass('has-error');
        },
        submitHandler: function(form){
            
            var formData = new FormData( $("#formMenuSettingImport")[0] );
            formData.append('action', 'dashboard_static_create_setting_import');
            sendDataAjaxSetting( ajaxurl , formData, $("#formMenuSettingImport") );
        }
    });


    //===================================================================
    //SORTABLE
    var element_sort = document.querySelector(".js_rtb_form_dinamic_setting");
    var list_sortable=Sortable.create(element_sort, {
        handle: '.js_change_position_field_setting',
        animation: 150,
        onMove: function(evt, originalEvent){
            // mientras se mueve el elemento
        },
        onSort: addNumRow
        // ghostClass: 'ghost'
    }); // That's all.
    $(document).on('click', '.js_change_position_field_setting', function(e){
        e.preventDefault();
    });
    //===================================================================


    var editorCM = CodeMirror.fromTextArea( $('textarea[name="settings_if"]')[0], {
        lineNumbers: true,
        matchBrackets: true,
        styleActiveLine: true
    });
    function updateTextArea() {
        editorCM.save();
    }
    editorCM.on('change', updateTextArea);


});