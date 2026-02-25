jQuery(document).ready(function($) {

    var function_generic = {
        valid_form : function($formulario, reglas, mensajes, function_send, function_response){
            var optionRules   = {};
            var messagesRules = {};

            if(typeof $formulario=='undefined' || !$formulario[0] ) return false;
            if(typeof reglas!='undefined' && typeof reglas=='object' ) optionRules = reglas;
            if(typeof mensajes!='undefined' && typeof mensajes=='object' ) messagesRules = mensajes;

            $formulario.validate({
                rules: optionRules,
                messages: messagesRules,
                errorPlacement: function(error, element) {
                    $(element).closest('.form-group').append(error);
                },
                highlight: function(element, errorClass){ 
                    $(element).closest('.form-group').addClass('has-error');
                },
                unhighlight: function(element, errorClass){ 
                    $(element).closest('.form-group').removeClass('has-error');
                },
                submitHandler: function(form){
                    var formData = new FormData( $formulario[0] );

                    if(typeof function_response!='function') function_response = false;

                    // if(typeof tinyMCE=='object'){
                    //     var editores = tinyMCE.get();
                    //     for (var i = 0; i < editores.length; i++) {
                    //         if(typeof tinyMCE.get(editores[i].id)=='object'){
                    //             var content_editor = tinyMCE.get(editores[i].id).getContent();
                    //             formData.append(editores[i].id, content_editor);
                    //         }
                    //     }
                    // }

                    if(typeof function_send=='function'){
                        
                        function_send($formulario, formData, function_response );
                    }
                    else{
                        function_generic.send($formulario, formData, function_response);
                    }
                }
            });
        },
        send : function($formulario, formData, function_response){

            var url  = $formulario.attr('action');
            var $btn = $formulario.find(".js-submit");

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
                },
                success: function(data){
                    $btn.prop('disabled', false);
                    if(typeof function_response=='function'){
                        function_response($formulario, data);
                    }
                    else{
                        if(data.status=='ok'){
                            $formulario[0].reset();
                        }else{
                            alert(data.msg);
                        }
                    }
                },
                error: function(){
                    $btn.prop('disabled', false);
                    var data = {status:'error', msg: 'Ocurrio un error procesando los datos'};
                    if(typeof function_response=='function'){
                        function_response($formulario, data);
                    }
                    else{
                        alert(data.msg);
                    }
                }
                
            });
        }
    };


    // PERMITE PROCESAR LA RESPUESTA DEL FORMULARIO ITEM
    var real_time_item_procesar_respuesta = function($formulario, data){
        if(data.status=='ok'){
            swal({title:'Guardado', text:data.msg, type:"success", timer:1200});
            $formulario[0].reset();
            if(typeof data.redirect!='undefined') location.href = data.redirect;

            if(typeof data.return_data=='object' && typeof data.return_data.id!='undefined'){
                var source   = $('#real-time-item-template').html();
                var template = Handlebars.compile(source);

                
                $(template(data.return_data)).insertAfter('.js-content-items .loadingOrden');
                setTimeout(saveOrdenCapsulas,500);
            }
        }
        else{
            swal({title:'Error', text:data.msg, type:"error", timer:1200});
        }
    }
    // PERMITE PROCESAR LA RESPUESTA DEL FORMULARIO DEL REAL TIME
    var real_time_procesar_respuesta = function($formulario, data){
        if(data.status=='ok'){
            swal({title:'Guardado', text:data.msg, type:"success", timer:1200});
            $formulario[0].reset();
            if(typeof data.redirect!='undefined') location.href = data.redirect;
            else location.reload();
        }
        else{
            swal({title:'Error', text:data.msg, type:"error", timer:1200});
        }
    }

    // MUESTRA Y OCULTA EL LOADING DE LOS ITEMS
    var show_hide_loading = function(type, $element){
        if( typeof type=='undefined' ) return false;

        if(type=='show')
            $element.fadeIn();
        else
            $element.fadeOut();
    }

    // OBTIENE LOS ELEMENTOS Y SU ORDEN
    function getOrdenItems(){
        var arr_orden=new Array();
        $.each( $('.js-content-items .js-item'), function(){
            var elemento        = $(this);
            var real_time_order = elemento.find('input[name="real_time_order[]"]').val();

            arr_orden.push(real_time_order);
        });
        return arr_orden;
    }

    // GUARDA EL ORDEN
    function saveOrdenCapsulas(){
        var datos={
            real_time_order : getOrdenItems(),
            real_time : $('input[name="real_time"]').val(),
            action : 'real_time_item_order'
        };

        list_sortable.option("disabled", true); // set
        $('.btnSaveOrderRealtime').prop('disabled', true);
        show_hide_loading('show', $(".loadingOrden"));
        $.post(ajaxurl, datos, function(data){

            $('.btnSaveOrderRealtime').prop('disabled', false);
            list_sortable.option("disabled", false); // set
            show_hide_loading('hide', $(".loadingOrden"));

            if(data.status=='ok'){
                addNumRow();
                swal({title:'Guardado', text:data.msg, type:"success", timer:1200});
            }
            else{
                swal({title:'Error', text:data.msg, type:"error", timer:1200});
            }

        }, 'json').fail(function(){
            console.log('error');
            $('.btnSaveOrderRealtime').prop('disabled', false);
        });
    }

   // AGREGA NUMEROS A LOS ITEMS
    function addNumRow(){
    	// num_row
    	var wrapper = $(".js-content-items"); //Fields wrapper
    	$.each( wrapper.find('.js-item'), function(i, item){
    		$(this).find('.num_row').text(i+1);
    	});
    }
    
    //*******************************************************************
    //ELIMINA UNA OPCION DEL ITEM
    $(".js-content-items").on("click",".js-remove-item", function(e){ //user click on remove text
        e.preventDefault(); 
        var $this      = $(this);
        var $parent    = $this.parents('.js-item');
        var value_item = $parent.find('input[name="real_time_order[]"]').val();
        
        var datos      = {
            real_time_item : value_item,
            action : 'real_time_item_delete'
        };
        $this.prop('disabled', true);

        show_hide_loading('show', $(".loadingOrden"));
        $.post(ajaxurl, datos, function(data){
            $this.prop('disabled', false);
            show_hide_loading('hide', $(".loadingOrden"));
            if(data.status=='ok'){
                $parent.remove(); 
                saveOrdenCapsulas();
                swal({title:'Eliminado', text:data.msg, type:"success", timer:1200});
            }
            else{
                swal({title:'Error', text:data.msg, type:"error", timer:1200});
            }

        }, 'json').fail(function(){
            console.log('error');
            $this.prop("disabled", false);
        });

    });
    //*******************************************************************


    //*******************************************************************
    //VER SHORCODE REAL TIME
    $(".rtbRealTimeBtnShowShorcode").on("click", function(e){ //user click on remove text
        e.preventDefault(); 
        var $this     = $(this);
        var $parent   = $this.parents('tr');
        var $shorcode = $parent.find('.js-shorcode');
        
        if( $shorcode.hasClass('open-shorcode') ){
            $this.find('i').removeClass('fa-eye-slash').addClass('fa-eye');
            $shorcode.removeClass('open-shorcode');
            $shorcode.fadeOut();
        }
        else{
            $this.find('i').removeClass('fa-eye').addClass('fa-eye-slash');
            $shorcode.addClass('open-shorcode');
            $shorcode.fadeIn();
        }
    });
    //*******************************************************************


    //*******************************************************************
    //ELIMINA REAL TIME
    $('.rtbRealTimeBtnDelete').on('click',function () {
        var id=$(this).data('id');
        var datos = {
            real_time: id,
            action : 'real_time_delete'
        };

        var text               = "¿Estas seguro de eliminar este registro?";
        var confirmButtonText  = "Si, Eliminar";
        var confirmButtonColor = "#DD6B55";
        var title              = '¿Eliminar?';
        var titleExito         = "Eliminado!";
        swal({
            title: title,
            text: text,
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: confirmButtonColor,
            confirmButtonText: confirmButtonText,
            cancelButtonText: "Cancelar",
            closeOnConfirm: false,
            showLoaderOnConfirm: true,
        }, function (isConfirm) {
            if (isConfirm) {
                $.post( ajaxurl, datos, function( data ) {
                    if (data.status=="ok") {

                        swal({title:titleExito, text:data.msg, type:"success", timer:1200});
                        location.reload();
                    }
                    else{
                        swal("Error", data.msg, "error");
                    }
                    

                }, "json").fail(function(){
                    console.log('Error en el server');
                    swal("Error", 'Error en el servidor (contacte a su administrador).', "error");
                });
            }
            
        });
    });
    //*******************************************************************


    //===================================================================
    //SORTABLE
    if( $('.js-content-items')[0] ){
        var element_sort = document.querySelector(".js-content-items");
        var list_sortable=Sortable.create(element_sort, {
            handle: '.js-move-item',
            animation: 150,
            onMove: function(evt, originalEvent){
                // mientras se mueve el elemento
            },
            onSort: addNumRow
            // ghostClass: 'ghost'
        }); // That's all.
        $(document).on('click', '.js-move-item', function(e){
            e.preventDefault();
        });
        addNumRow();
    }
    //===================================================================


    // INICIALIZAMOS FORM ITEM REAL TIME
    var optionRules={
        real_time_item_title:{
            required:true
        },
    };
    var messagesRules={
        real_time_item_title:{
            required: 'Debe ingresar el titular.',
        },
        real_time_item_url:{
            url: 'Debe ingresar una url válida.',
        },
    };
    function_generic.valid_form( $("form.formRealTimeItem"), optionRules, messagesRules, false, real_time_item_procesar_respuesta );

    $('.btnSaveOrderRealtime').on('click', function(){
        saveOrdenCapsulas();
    });

    $('.js-submit').mousedown( function() {
        if(typeof tinyMCE=='object'){
            tinyMCE.triggerSave();
        }
    });



    // AL PRESIONAR NUEVO REAL TIME
    $('.js-add-real-time').on('click', function(e){
        e.preventDefault();
        var $form = $('form.formRealTime');
        if( $form[0] ){
            $form[0].reset();
            $form.find('input[name="real_time"]').val(0);
            $form.find('input[name="action"]').val('real_time_save');
        }
        $('.icon_cargando').empty();
    });

    // AL PRESIONAR EDITAR UN REAL TIME
    $('.js-edit-real-time').on('click', function(e){
        e.preventDefault();
        var source   = $('#loading_template').html();
        var template = Handlebars.compile(source);
        var $this    = $(this);
        var id       = $this.data('id');
        var $form    = $('form.formRealTime');
        var datos    = {
            real_time : id,
            action : 'real_time_get'
        };
        // RESETEAMOS FORM
        if( $form[0] ){
            $form[0].reset();
            $form.find('.icon_cargando').html(template);
        }

        

        $.post(ajaxurl, datos, function(data){

            $this.prop('disabled', false);
            $('.icon_cargando').empty();

            if(data.status=='ok'){
                setTimeout(function(){
                    $form = $('form.formRealTime');
                    if( $form[0] ){
                        $form.find('input[name="real_time_title"]').val(data.real_time.title);
                        $form.find('select[name="real_time_status"]').val(data.real_time.status);
                        $form.find('input[name="real_time"]').val(data.real_time.id);
                        $form.find('input[name="action"]').val('real_time_update');
                    }
                },500);
            }
            else{
                $("#TB_closeWindowButton").trigger('click');
                alert(data.msg);
            }
        }, 'json').fail(function(){
            console.log('error');
            $this.prop("disabled", false);
            $('.icon_cargando').empty();
        });
    });

    // INICIALIZAMOS FORM REAL TIME
    var optionRules={
        real_time_title:{
            required:true
        },
    };
    var messagesRules={
        real_time_title:{
            required: 'Debe ingresar un nombre para el real time.',
        },
    };
    function_generic.valid_form( $("form.formRealTime"), optionRules, messagesRules, false, real_time_procesar_respuesta );


    // DATE PICKER
    if( $("#real_time_item_date_event")[0] ){
        $('#real_time_item_date_event').datepicker({
            autoclose : true,
            format : 'yyyy-mm-dd',
            todayBtn : true,
        });
    }

    // TIME PICKER
    if( $("#real_time_item_time_event")[0] ){
        $('#real_time_item_time_event').clockpicker({
            align: 'left',
            autoclose: true
            // donetext: 'Listo'
        });
    }


    // COPY EVENT
    if( $('.js-input-copy')[0] ){
        new ClipboardJS('.js-input-copy');
    }



    // AL PRESIONAR EDITAR UN REAL TIME
    $(document).on('click', '.js-open-close-item', function(e){
        e.preventDefault();
        var $this    = $(this);
        var $parent  = $this.parents('.js-item');
        var $content = $parent.find('.js-item-content');
        
        if( $content.is(':visible') ){
            $this.prop('title', 'Mostrar contenido');
            $this.find('i').removeClass('fa-arrow-up').addClass('fa-arrow-down');
            $content.fadeOut();
        }
        else{
            $this.prop('title', 'Ocultar contenido');
            $this.find('i').removeClass('fa-arrow-down').addClass('fa-arrow-up');
            $content.fadeIn();
        }
        
    });
    
});