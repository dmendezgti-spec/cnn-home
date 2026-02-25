var field = acf.getField('field_6129213479b113');
var select_acf = jQuery('[data-key="field_6129213479b113"] select');

//**************************************************************************************
/*ESTABLECE EL FUNCIONAMIENTO Y COMPLETA EL SELECTOR POR MEDIO DE AJAX*/
//**************************************************************************************

field.on('change', function( e ){
    loadACF();
});

jQuery( document ).ready(function() {
    loadACF();
})

var loadACF = function(data){
    var name_field = field.val();
    jQuery(".pre-image-bloque").html('<img style="max-width: 400px;" src="'+plugin_dir+'/public/img-bloques/'+name_field+'.jpg?rand='+Math.floor(Math.random() * 900)+'"/>'); 
}

//**************************************************************************************
/*AGREGA FUNCIONALIDAD CUANDO SE AGREGA NUEVO CONTENIDO EN LAS TABLAS.*/
//**************************************************************************************

acf.add_action('append', function( $el ){

    //**************************************************************************************
    /*ESTABLECE LA INFO DEL SELECTOR EN EL CAMPO DEL REPETIDOR.*/
    //**************************************************************************************

    var name_field = field.val();

    var $fila_type = $el.find('.acf-field-612e9d942b03b6').find("input");
    $fila_type.val(name_field);

    var $fila_texto = $el.find('.acf-field-612d198cca5987').find("input");
    $fila_texto.val(select_acf.children("option").filter(":selected").text());

    var $fila_key = $el.find('.acf-field-612d1964ca5978').find("input");

    $fila_key.val(Math.floor(new Date().getTime()/1000.0)+'_'+Math.floor(Math.random() * 900)+100);
        
    
});
    
