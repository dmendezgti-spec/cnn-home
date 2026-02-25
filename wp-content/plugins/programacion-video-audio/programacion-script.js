jQuery(document).ready(function($) {
    // Capturar el evento de envío del formulario con ID #programacion-form
    $('#programacion-form').on('submit', function(e) {
        e.preventDefault(); // Prevenir el envío estándar del formulario

        ObjProg = ArmaObjValidar(this);
        if (ValidarForm(ObjProg)) {

            // Crear un objeto FormData para enviar los datos del formulario
            var formData = new FormData(this);
            // Añadir datos adicionales requeridos para la solicitud AJAX
            formData.append('action', 'programacion_save'); // Nombre de la acción para WordPress AJAX
            formData.append('security', programacion_ajax_object.nonce); // Nonce para seguridad

            // Realizar la solicitud AJAX usando jQuery
            $.ajax({
                url: programacion_ajax_object.ajax_url, // URL del archivo admin-ajax.php
                type: 'POST', // Método HTTP POST
                data: formData, // Datos del formulario a enviar
                processData: false, // Evitar que jQuery procese los datos automáticamente
                contentType: false, // No establecer automáticamente el tipo de contenido
                success: function(response) { // Función que se ejecuta cuando la solicitud tiene éxito
                    // Mostrar mensaje en todos los elementos que empiezan con 'response-message'
                    $('[id^="response-message"]').each(function() {
                        $(this).html('<div class="notice notice-success is-dismissible"><p>' + response.data + '</p></div>').fadeIn().delay(5000).fadeOut();
                    });
                }
            });

        }

    });


    $(document).ready(function() {
        $('#programacion-form').on('click', 'input[type="checkbox"]', function() {
            if ($(this).is(':checked')) {
                $(this).attr('checked', 'checked');
            } else {
                $(this).removeAttr('checked');
            }
        });
    });
    

});

  


function ArmaObjValidar(form) {

    var key_audio_rudo = [];
    var dias_emision = [];
    var horario = [];

    var programacion = [];

    // **SE OBTIENE CODIGO RUDO**
    const contenedor_key = form.querySelectorAll('[data-name="key_audio_rudo"]');
    contenedor_key.forEach(function(contenedor) {
        const key_rudo = contenedor.querySelectorAll('input');
        key_rudo.forEach(function(elemento) {
            // if (elemento.value !== "") {
                key_audio_rudo.push({
                    input_name: elemento.getAttribute('name'),
                    value: elemento.value
                });
            // }
        });
    });

    // ** SE OBTIENE LOS DIAS **
    const contenedores_dias = form.querySelectorAll('[data-name="dias_emision"]');
    contenedores_dias.forEach(function(contenedor) {
        const dias = contenedor.querySelectorAll('input[checked="checked"]');
        var agrupar = [];
        dias.forEach(function(elemento) {
            agrupar.push(elemento.value);
        });
        if (agrupar.length > 0) {
            dias_emision.push(agrupar);
        }
    });

    // ** SE OBTIENE el horario **
    const contenedores_horario = form.querySelectorAll('[data-name="horario"]');
    contenedores_horario.forEach(function(contenedor) {
        const horas = contenedor.querySelectorAll('[data-id^="row-"]');
        var agrupar2 = [];
        horas.forEach(function(elemento) {
            const hora = elemento.querySelectorAll('input[type="hidden"]');
            var horarios = [];
            hora.forEach(function(elemento2) {
                if (elemento2.value !== "") {
                    horarios.push({
                        input_name: elemento2.getAttribute('name'),
                        value: elemento2.value
                    });
                }
            });
            if (horarios.length > 0) {
                agrupar2.push(horarios);
            }
        });
        if (agrupar2.length > 0) {
            horario.push(agrupar2);
        }
    });

    // Iterar para construir las programaciones
    for (var i = 0; i < key_audio_rudo.length; i++) {
        var agrupar = {
            key_audio_rudo: key_audio_rudo[i] || { input_name: "", value: "" },
            dias_emision: dias_emision[i] || [],
            horario: horario[i] || []
        };
        programacion.push(agrupar);
    }

    return programacion;
}


function ValidarForm(programacion) {

    const errorMessages = [];

    programacion.pop(); // Elimina el último registro ya que está vacío por defecto.

    // Ciclo para los Bloques de Programación
    programacion.forEach((programa, index) => {
        
        const msg = [];

        if (programa.key_audio_rudo.value == "") {
            var error = `   * Key de audio está vacío.`;
            msg.push(error);
        }

        if (programa.dias_emision.length === 0) {
            var error = `   * No se han seleccionado los días de Emisión.`;
            msg.push(error);
        }

        if (programa.horario.length === 0) {
            var error = `   * No se han establecido horarios.`;
            msg.push(error);
        }

        const bloques = programa.horario;

        // Ciclo para los Bloques de Horario
        bloques.forEach((bloque_horas, i) => {
            const start1 = bloque_horas[0].value.substring(0, 5); // hh:mm Hora de Emisión
            const end1 = bloque_horas[1].value.substring(0, 5); // hh:mm Hora de Término

            const start1Minutes = parseInt(start1.split(':')[0]) * 60 + parseInt(start1.split(':')[1]);
            const end1Minutes = parseInt(end1.split(':')[0]) * 60 + parseInt(end1.split(':')[1]);

            // Primera Validación
            if (start1 === end1) {
                var error = `   * Error en bloque de horarios ${i + 1}: Hora de Emisión y Término son iguales`;
                msg.push(error);
            }

            // Validación: Hora de término no puede ser menor que la hora de inicio
            if (end1Minutes <= start1Minutes) {
                var error = `   * Error en bloque de horarios ${i + 1}: Hora de término no puede ser menor o igual que la hora de inicio.`;
                msg.push(error);
            }

            for (let j = i + 1; j < bloques.length; j++) {
                const start2 = bloques[j][0].value.substring(0, 5); // hh:mm
                const end2 = bloques[j][1].value.substring(0, 5); // hh:mm

                if (start1 === start2 || end1 === end2) {
                    var error = `   * Error en bloque de horarios ${i + 1}: Hora de Emisión y Término son iguales en el bloque de horarios ${j + 1}`;
                    msg.push(error);
                }

                const start2Minutes = parseInt(start2.split(':')[0]) * 60 + parseInt(start2.split(':')[1]);
                const end2Minutes = parseInt(end2.split(':')[0]) * 60 + parseInt(end2.split(':')[1]);

                const overlap = (start1Minutes < end2Minutes && start2Minutes < end1Minutes);

                if (overlap) {
                    error = `   * Error en bloque de programación ${index + 1}: Bloque de horarios ${i + 1} solapando Bloque de horarios ${j + 1}`;
                    msg.push(error);
                }
            }
        });

        // Validación adicional: Asegurarse de que los bloques de horarios no se solapen con otros bloques de programación en los mismos días
        // programacion.forEach((otro_programa, otro_index) => {
        //     if (index !== otro_index && programa.horario.length !== 0) {
        //         programa.dias_emision.forEach(dia => {
        //             if (otro_programa.dias_emision.includes(dia)) {
        //                 otro_programa.horario.forEach((otro_bloque_horas, otro_i) => {
        //                     const start1 = bloques[0][0].value.substring(0, 5); // hh:mm Hora de Emisión
        //                     const end1 = bloques[0][1].value.substring(0, 5); // hh:mm Hora de Término
        //                     const start2 = otro_bloque_horas[0].value.substring(0, 5); // hh:mm
        //                     const end2 = otro_bloque_horas[1].value.substring(0, 5); // hh:mm

        //                     const start1Minutes = parseInt(start1.split(':')[0]) * 60 + parseInt(start1.split(':')[1]);
        //                     const end1Minutes = parseInt(end1.split(':')[0]) * 60 + parseInt(end1.split(':')[1]);
        //                     const start2Minutes = parseInt(start2.split(':')[0]) * 60 + parseInt(start2.split(':')[1]);
        //                     const end2Minutes = parseInt(end2.split(':')[0]) * 60 + parseInt(end2.split(':')[1]);

        //                     const overlap = (start1Minutes < end2Minutes && start2Minutes < end1Minutes);

        //                     if (overlap) {
        //                         var error = `   * Error: Bloque de horarios de la programación ${index + 1} (${start1} - ${end1}) solapa con el bloque de horarios de la programación ${otro_index + 1} (${start2} - ${end2}) en el día ${dia}`;
        //                         msg.push(error);
        //                     }
        //                 });
        //             }
        //         });
        //     }
        // });

        if (msg.length > 0) {
            errorMessages.push({
                bloque_error: `- Bloque de Programación ${index + 1}`,
                msg: msg
            });
        }
    });

    if (errorMessages.length > 0) {
        const blocks = errorMessages.map(error => `${error.bloque_error}: \n ${error.msg.join('. \n')}`).join('\n\n');
        alert(blocks);
        return false; // Validación fallida
    } else {
        return true; // Validación exitosa
    }
}



