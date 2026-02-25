
var $modal_participante_name = $("#modal_participante_name");

// var $form_to_send_vote = $("#js_form_to_send");

var $form_to_send_message = $("#js_form_to_send");

var last_clicked_participante_id = false;

var $mensaje_modal = $("#mensaje_modal");

// var ajax_url = "https://carolina-qa.megamediaradios.fm/interactive/ajax.php";
// var ajax_url = "https://www.radioagricultura.cl/interactive/ajax.php";
var ajax_url = "https://backend.agricultura.test/_includes/ajax/ajax.php";

var concurso_id = $('#id_concurso').val();

var redirect = $('#redirect').val();


// var site_id     = 3;

// FUNCION QUE ENVIA REQUEST AL SERVIDOR
function dps_sendDataAjax(url, datos, callback_before, callback_result){

    var ajaxConfig = {
        url: url,
        dataType: "json",
        type: 'POST',
        data: datos,
        cache: false,
        beforeSend: function(){
            // Muestra la pantalla de carga
            document.getElementById('loading-screen').style.display = 'flex';

            if(typeof callback_before=='function') callback_before();
        },
        success: function(data){
            if(typeof callback_result=='function') callback_result(data);
        },
        error: function(){
            var context = {msg: "Ocurrio un error procesando los datos.", status: "error" };
            if(typeof callback_result=='function') callback_result(context);
        },
        complete: function () {
            // Oculta la pantalla de carga después de completar
            document.getElementById('loading-screen').style.display = 'none';

            if(redirect){
                window.location.href = redirect;
            }
        }
    }
    if( (datos instanceof FormData)==true ){
        ajaxConfig.contentType = false;
        ajaxConfig.processData = false;
    }

    $.ajax(ajaxConfig);
}

function show_modal_result(data){

    let msg = data.msg;

    alert(msg);

    // $mensaje_modal.html(msg);

    // MicroModal.show('result-modal');
}

// function initEnviarFormularioMensaje(){
//     $form_to_send_message.submit(function( event ) {
//         event.preventDefault();

//         let $this = $(this);

//         let $name  = $this.find("#nombre");
//         let $email = $this.find("#email");
//         let $tel   = $this.find("#telefono");
//         let $rut   = $this.find("#rut");
//         let id_dps = $this.find("#id_dps").val();

//         let data = {
//             // "site"            : site_id,
//             "action"          : "concurso",
//             "nombre"          : $name.val(), 
//             "email"           : $email.val(),
//             "telefono"        : $tel.val(),
//             "rut"             : $rut.val(),
//             "id_concurso"     : concurso_id,
//             "id_dps"          : id_dps,
//         }

        
//         // $name.val('');
//         // $email.val('');
//         // $tel.val('');
//         // $rut.val('');

//         dps_sendDataAjax(ajax_url,data,null,show_modal_result);

//     });
// }

function initEnviarFormularioMensaje() {
    $form_to_send_message.submit(function(event) {
        event.preventDefault();

        let $this = $(this);
        let data = {};

        // Recorremos todos los campos del formulario
        $this.find("input, select, textarea").each(function() {
            let $field = $(this);
            let fieldName = $field.attr("name"); // Usamos el atributo 'name' como clave
            if (fieldName) { // Aseguramos que tenga un 'name' válido
                data[fieldName] = $field.val();
            }
        });

        // Agregar propiedades adicionales si es necesario
        data["action"] = "concurso";
        data["id_concurso"] = concurso_id;

        console.log(data);

        // Envía los datos usando la función existente
        dps_sendDataAjax(ajax_url, data, null, show_modal_result);
    });
}



function soloNumeros(event) {
  var charCode = event.which ? event.which : event.keyCode;
  if (charCode > 31 && (charCode < 48 || charCode > 57)) {
    event.preventDefault();
    return false;
  }
  return true;
}


$( document ).ready(function() {

    initEnviarFormularioMensaje();

    $(document).on('keypress', '#telefono', function(event) {
        return soloNumeros(event);
    });

    $('input.disablecopypaste').bind('copy paste', function (e) {
        e.preventDefault();
    });

});