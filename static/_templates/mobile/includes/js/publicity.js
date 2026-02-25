function cargarPublicidad() {

    if(global_section === "single"){
        if(post_noAds === '1'){
            return;
        }
    }

    //Verifica si en la vista hay div's con la clase rtb_slot ya que aqui se carga la publicidad
    if (!$(".rtb_slot")[0]) return false;

    // Se verifica si googletag esta inicializado
    if (typeof googletag == 'undefined') return false;

    //Se inicia con la contruccion de la publicidad.
    googletag.cmd.push(function() {

        if(global_section === "single"){
            add_box_ads_content();
        }

        //Se buscan todos los elemntos que contenga la clase "rtb_slot" y a su vez que no tengan las clases ".loaded,.only-focus"
        // con el each empizo a iterar sobre acada elemento encontrado que cumpla con la condicion anterior.
        $(".rtb_slot:not(.loaded,.only-focus)").each(function() {

            //Se agrega la clase "Loaded" al elemento iterado para que en la siguiente vuelta no sea considerado.
            $(this).addClass("loaded");

            //Se optiene los datos del elemento que esta como atributos
            var slot = $(this).data("slot");
            var id = $(this).data("adunit");
            var dimensions = $(this).data("dimensions");
            // var div_ads_name = $(this).attr('id');

            //Se definen los tamaños de la publicidad que puede mostrar cada bloque, en funcion del tamaño de la pantalla.
            switch (true) {

                case id.includes('Box'):
                    mappingSize =  googletag.sizeMapping()
                                    .addSize([992, 0], [[300, 250], [336, 280]])
                                    .addSize([768, 0], [[300, 250], [336, 280]])
                                    .addSize([320, 0], [[300, 250], [336, 280]])
                                    .addSize([0, 0], [[300, 250], [336, 280]])
                                    .build();
                break;

                case id.includes('Top3'):
                    mappingSize = googletag.sizeMapping()
                                    .addSize([992, 0], [[728, 90],[728, 180],[728, 250]])
                                    .addSize([768, 0], [[728, 90],[728, 180],[728, 250]])
                                    .addSize([320, 0], [[320, 100], [320, 50], [300, 100], [300, 50]])
                                    .addSize([0, 0], [[320, 100], [320, 50], [300, 100], [300, 50]]).build();

                break;

                case id.includes('Top'):
                    mappingSize = googletag.sizeMapping()
                                    .addSize([992, 0], [[728, 90],[960, 90],[960, 180],[960, 250],[970, 90], [970,250]])
                                    .addSize([768, 0], [[728, 90]])
                                    .addSize([320, 0], [[320, 100], [320, 50], [300, 100], [300, 50]])
                                    .addSize([0, 0], [[320, 100], [320, 50], [300, 100], [300, 50]]).build();

                break;

                case id.includes('Lateral'):                    
                    mappingSize = googletag.sizeMapping()
                                    .addSize([992, 0], [[120, 600],[160, 600]])
                                    .addSize([768, 0], [[120, 600],[160, 600]])
                                    .addSize([320, 0], [])
                                    .addSize([0, 0], []).build();

                break;
            
                default:
                    mappingSize = null;
                break;
            }

            var valid = true;
            var slot_ads;

            if (valid == true) {
                
                var REFRESH_KEY = "refresh";
                var REFRESH_VALUE = "true";

                // Create a div for the slot
                var slotDiv = document.createElement('div');
                slotDiv.id = id; // Id must be the same as slotName
                $(this).html(slotDiv);

                //Se define el espacio publicitario.
                slot_ads = googletag.defineSlot(slot, dimensions, id);

                // if(id.includes('slider_ad')){
                //     googletag.defineOutOfPageSlot('/21634495618/tvu/bottom-anchor',googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR).addService(googletag.pubads());
                // }

                //Establece las dimenciones de la publicidad que puede mostrar el espacio publicitario.
                if(mappingSize !== null){
                    slot_ads.defineSizeMapping(mappingSize);
                }

                //???????????????????????????????????????????
                slot_ads.setTargeting(REFRESH_KEY, REFRESH_VALUE);

                //SI ES NOTA, AGREGAMOS EL ID,CATEGORIAS Y TAGS A LA SECMENTACION
                if(typeof global_post_id !== 'undefined' && global_post_id !=''){

                    //CATEGORIES
                    var categories_targeting_slugs = [];
                    global_post_categories.forEach(function(value,index){
                        categories_targeting_slugs.push(value.slug);
                    });
                    slot_ads.setTargeting('Seccion',categories_targeting_slugs);

                    //TAGS
                    var tags_targeting_slugs = [];
                    global_post_tags.forEach(function(value,index){
                        tags_targeting_slugs.push(value.slug);
                    });
                    slot_ads.setTargeting('Tipo',tags_targeting_slugs);

                    //ID
                    slot_ads.setTargeting('Nota',global_post_id);

                    //Demo
                    slot_ads.setTargeting('Demo',dfp_demo);

                }

                //Indica que el espacio publicitario definido debe ser gestionado por el servicio de publicidad de Google Ad Manager.
                slot_ads.addService(googletag.pubads());

                //Inicia la solicitud de toda la puplicidad de la pagina en una solo peticion.
                // googletag.pubads().enableSingleRequest();

                //Oculta los espacion publicitarios que estan vacios. (No se recomienda usarlo cuando se usa el refresh)
                // googletag.pubads().collapseEmptyDivs(true, true);

                //Centra la publicitadad en el div que lo contiene.
                googletag.pubads().setCentering(true);

                //Especifica la URL de la página asociada a los anuncios que se están gestionando con Google Ad Manager.
                // googletag.pubads().set('page_url', 'https://www.diarioconcepcion.cl/');
                // googletag.pubads().set('page_url', 'https://latinanoticias.pe');

                //Habilitar los servicios de publicidad de Google Ad Manager
                googletag.enableServices();

                //Se muestra el anuncio en el contenedor específicado en el "id"
                googletag.cmd.push(function() { 
                    googletag.display(id); 
                });

                global_ads_refresh = true;

                //Verifica si en dicha seccion del sitio se debe refrescar la publicidad
                if(global_ads_refresh === "true"){

                    //Se actualiza los anuncios que tengan REFRESH_KEY = "refresh"
                    var SECONDS_TO_WAIT_AFTER_VIEWABILITY = 30; // 30 seconds
                    googletag.pubads().addEventListener("impressionViewable", function (event) {
                        var slot = event.slot;
                          if (slot.getTargeting(REFRESH_KEY).indexOf(REFRESH_VALUE) > -1) {
                            setTimeout(function () {
                              if (slot.getTargeting("refreshed_slot")) {
                                slot.setTargeting("refreshed_slot", "true");
                              }
                              googletag.pubads().refresh([slot]);
                            }, SECONDS_TO_WAIT_AFTER_VIEWABILITY * 1000);
                          }
                        });
                    //End refresh

                    var SECONDS_TO_RETRY_IF_EMPTY = 10; // 10 segundos para reintentar si no cargó nada
                    googletag.pubads().addEventListener("slotRenderEnded", function(event) {
                        var slot = event.slot;
                        // Verifica si el slot no cargó anuncio y si debe refrescarse
                        if (event.isEmpty && slot.getTargeting(REFRESH_KEY).indexOf(REFRESH_VALUE) > -1) {
                            setTimeout(function() {
                                googletag.pubads().refresh([slot]);
                            }, SECONDS_TO_RETRY_IF_EMPTY * 1000);
                        }
                    });

                }


            }


        });
    });
}

// Cuando inclueye contenido generado por IA
function add_box_ads_content() {
    // Se obtienen todos los elementos que tienen la clase '.main-article__content'
    var elementos = document.querySelectorAll('.the-article__body');

    // Se crea el div base para los box de publicidad
    var adsDiv = document.createElement('div');
    adsDiv.setAttribute('class', 'rtb_slot');
    adsDiv.setAttribute('data-dimensions', '[[300, 250], [336, 280]]');
    adsDiv.setAttribute('data-section', 'single_page');

    // Iterar sobre cada elemento
    elementos.forEach(function(elemento) {
        if (!elemento.classList.contains("ads_content_succes")) {
            elemento.classList.add("ads_content_succes");

            var id_post_input = elemento.querySelector('.post_id_by_ads');
            var id_post = id_post_input ? id_post_input.value : Date.now();

            // Buscar todos los <p> dentro del contenido (descendientes, no solo hijos directos)
            var parrafos = elemento.querySelectorAll('p');

            if (parrafos.length === 0) return; // No hay párrafos -> no insertar ads

            // Calcular cada cuántos párrafos insertar publicidad
            var p_proporcional = Math.floor(parrafos.length / 3);

            var box = 0;
            var contador = 0;

            // Iterar sobre todos los párrafos encontrados
            parrafos.forEach(function(parrafo, index) {
                contador++;

                if (contador === p_proporcional && box < 2) {
                    box++;

                    // Clonar el bloque de publicidad
                    var adClone = adsDiv.cloneNode(true);
                    adClone.setAttribute('data-slot', '/2901631/WEB-ED-CONTENIDO-'+box);
                    adClone.setAttribute('data-adunit', 'web-ed-contend-'+box+'_ad_'+id_post);

                    // Insertar después del párrafo actual
                    if (parrafo.parentNode) {
                        parrafo.parentNode.insertBefore(adClone, parrafo.nextSibling);
                    }

                    contador = 0; // reiniciar contador
                }
            });
        }
    });
}