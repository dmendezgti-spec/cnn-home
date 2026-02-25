jQuery(document).ready(function($) {

	// function sendDataAjax(url, formData, $form)
 //    {
	// 	var source   = $('#loading_template').html();
	// 	var template = Handlebars.compile(source);
	// 	var $btn     = $form.find('.btnSaveMenu');
	// 	var $cargando= $form.find('.icon_cargando');

 //        $.ajax({
 //            url: url, 
 //            dataType: "json",
 //            type: 'POST',
 //            data: formData,
 //            cache: false,
 //            contentType: false,
 //            processData: false,
 //            beforeSend: function(){
 //                $btn.prop('disabled', true);
 //                $cargando.html(template);
 //            },
 //            success: function(data){
 //                $btn.prop('disabled', false);
 //                $cargando.empty();

 //                if(data.status=='ok'){
 //                	swal({title: "Actualizado!",text: data.msg, type: 'success'});
 //                }
 //                else{
 //                    swal({title: "Error!",text: data.msg, type: 'error'});
 //                }
 //            },
 //            error: function(){
 //            	$btn.prop('disabled', false);
 //            	$cargando.empty();
 //            	swal({title: "Error!",text: "Ocurrio un error procesando los datos", type: 'error'});
 //            }
            
 //        });
 //    }
 //    function addNumRow(){
 //    	// num_row
 //    	var wrapper = $(".js_rtb_form_dinamic"); //Fields wrapper
 //    	$.each( wrapper.find('.form-field'), function(i, item){
 //    		$(this).find('.num_row').text(i+1);
 //    	});
 //    }
 //    function addNumRowSubmenu(){
 //        // num_row
 //        var wrapper = $(".js_box_submenu"); //Fields wrapper
 //        $.each( wrapper, function(i, item){
 //            $.each( $(item).find('.form-field-submenu'), function(r, row){
 //                $(row).find('.num_row_submenu').text(r+1);
 //            });
 //        });
 //    }
 //    function validInputDinamic(){
 //    	// num_row
 //    	var wrapper = $(".js_rtb_form_dinamic"); //Fields wrapper
 //    	var cont_false = 0;
 //    	$.each( wrapper.find('input'), function(i, item){
 //    		if( $(this).valid() ==false ){
 //    			cont_false++;
 //    		}
 //    	});
 //    	return cont_false;
 //    }

 //    function createSortable(){
 //        $.each( $('.js_box_submenu'), function(i,item){
 //            var key = i;
 //            if( typeof $(item).parent().find('input:eq(0)').data('key')!='undefined' ){
 //                key = $(item).parent().find('input:eq(0)').data('key');
 //            }
 //            Sortable.create(item, {
 //                group: 'submenu_'+key,
 //                handle: ".js_change_position_field", // Restricts sort start click/touch to the specified element
 //                animation: 150,
 //                onSort: addNumRowSubmenu
 //            });
 //        });
 //    }


 //    var source          = $("#rtb_input_template").html();
 //    var template        = Handlebars.compile(source);
    
 //    var sourceSubmenu   = $("#rtb_submenu_input_template").html();
 //    var templateSubmenu = Handlebars.compile(sourceSubmenu);
    
 //    var max_fields         = 20; //maximum input boxes allowed
 //    var max_fields_submenu = 100; //maximum input boxes allowed
 //    var wrapper            = $(".js_rtb_form_dinamic"); //Fields wrapper
 //    var add_button         = $(".js_rtb_add_field"); //Add button ID
    
 //    var x               = wrapper.find('.form-field').length; //initlal text box count
 //    var global_key      = x;
 //    var global_sub_key  = wrapper.find('.form-field-submenu').length;

 //    //*******************************************************************
 //    //AGREGA UN OPCION AL MENU PRINCIPAL
 //    $(add_button).on('click', function(e){ //on add input button click
 //        e.preventDefault();
 //        if(x < max_fields){ //max input box allowed
 //            x++; //text box increment
 //            global_key ++;
 //            $(wrapper).append( template({key:global_key}) ); //add input box
 //            addNumRow();
 //        }
 //    });
 //    //*******************************************************************

    
    // //*******************************************************************
    // //ELIMINA UNA OPCION DEL MENU
    // $(wrapper).on("click",".js_remove_field", function(e){ //user click on remove text
    //     e.preventDefault(); 
    //     $(this).parent('div').remove(); 
    //     x--;
    //     addNumRow();
    //     addNumRowSubmenu();
    // });
    // //*******************************************************************



    // //*******************************************************************
    // //AGREGA NUMERO DE FILA 
    // addNumRowSubmenu();
    // //*******************************************************************

    // //*******************************************************************
    // //AGREGA UNA NUEVA FILA AL SUBMENU
    // $(document).on('click', '.js_add_submenu', function(e){ //on add input button click
    //     e.preventDefault();
    //     var content_submenu = $(this).parent().find('.js_box_submenu');
    //     var key             = $(this).data('key');
    //     var count_submenu   = content_submenu.find('.form-field-submenu').length;
    //     if(count_submenu < max_fields_submenu){ //max input box allowed
    //         global_sub_key++;
    //         $(content_submenu).append( templateSubmenu({key:key, sub_key: global_sub_key}) ); //add input box
    //         addNumRowSubmenu();
    //         createSortable();
    //     }
    // });
    // //*******************************************************************


    // // ++++++++++++++++++++++++++++++++++++++++++++++
    // // FORMULARIO
    // var optionRules={
    // };
    // var messagesRules={
    // 	// 'menu[name][]':{
    // 	// 	required: '-Debe ingresar un nombre para la opción.',
    // 	// },
    // 	// 'menu[url][]':{
    // 	// 	required: '-Debe ingresar la url de la opción.',
    // 	// }
    // };
    // var validate_form=$("#formMenu").validate({
    //     option:optionRules,
    //     messages:messagesRules,
    //     errorPlacement: function(error, element){
	   //   	$(".icon_cargando").append( error );
	   //  },
    //     highlight: function(element, errorClass){ 
    //         $(element).addClass('has-error');
    //     },
    //     unhighlight: function(element, errorClass){ 
    //         $(element).removeClass('has-error');
    //     },
    //     submitHandler: function(form){
    //     	if( validInputDinamic()>=1 ){
    //     		return false;
    //     	}

    //         var formData = new FormData( $("#formMenu")[0] );
    //         formData.append('action', 'dashboard_static_create_menu');
    //         sendDataAjax( ajaxurl , formData, $("#formMenu") );
    //     }
    // });


    // //===================================================================
    // //SORTABLE
    // var element_sort = document.querySelector(".js_rtb_form_dinamic");
    // var list_sortable=Sortable.create(element_sort, {
    //     handle: '.js_change_position_field',
    //     animation: 150,
    //     onMove: function(evt, originalEvent){
    //         // mientras se mueve el elemento
    //     },
    //     onSort: addNumRow
    //     // ghostClass: 'ghost'
    // }); // That's all.
    // $(document).on('click', '.js_change_position_field', function(e){
    //     e.preventDefault();
    // });
    // // //===================================================================

    // //===================================================================
    // //SORTABLE
    // createSortable();
    // //===================================================================

});