(function() {
    function rtbValidExtension(archivo, extensiones){
        permitida = false; 
        extension = (archivo.substring(archivo.lastIndexOf("."))).toLowerCase();
        for (var i = 0; i < extensiones.length; i++) { 
            if (extensiones[i] == extension) { 
                permitida = true; 
                break; 
            } 
        }
        return permitida;
    }
    var _globals_ids = [];
    var _globals_format = 0;
    tinymce.create('tinymce.plugins.dps_gallery_modal', {
        /**
         * Initializes the plugin, this will be executed after the plugin has been created.
         * This call is done before the editor instance has finished it's initialization so use the onInit event
         * of the editor instance to intercept that event.
         *
         * @param {tinymce.Editor} ed Editor instance that the plugin is initialized in.
         * @param {string} url Absolute URL to where the plugin is located.
         */
        init : function(ed, url) {
            ed.addButton('dps_gallery', {
                title : 'Galería',
                text  : 'Galería',
                onclick: function() {
                    ed.windowManager.open( {
                        title: 'Insertar fotos en contenido',
                        body: [
                            {
                                title: 'Tabpanels',
                                type: 'tabpanel',                    
                                items: [
                                    {
                                        title: 'Fotos en galeria',
                                        type: "form",
                                        items: [
                                                                                        {
                                                type: 'button',
                                                name: 'button_image_gallery',
                                                classes: 'sidetag-media-button',
                                                text: 'Seleccione las imagenes',
                                                minWidth: 700,
                                                minHeight: 40,
                                                // style:"display :none",
                                                onclick: function( e ) {

                                                    jQuery(function($){

                                                        // Set all variables to be used in scope
                                                        var frame;

                                                        // ADD IMAGE LINK
                                                        // event.preventDefault();

                                                        // If the media frame already exists, reopen it.
                                                        if ( frame ) {
                                                            frame.open();
                                                            return;
                                                        }

                                                        // Create a new media frame
                                                        frame = wp.media({
                                                            title: 'Seleccione una imagen de la galeria',
                                                            library: {type: 'image'},
                                                            button: {
                                                              text: 'Usar esta imagen'
                                                            },
                                                            multiple: true  // Set to true to allow multiple files to be selected
                                                        });
                                                        _globals_ids = [];

                                                        jQuery('.dps-panel-b').html('');
                                                        // When an image is selected in the media frame...
                                                        frame.on( 'select', function() {
                                                            // GET MEDIA ATTACHMENT DETAILS FROM THE FRAME STATE
                                                            var selection = frame.state().get('selection');
                                                                                                                        
                                                            selection.map( function( attachment ) {                                                                
                                                                var attachment = attachment.toJSON();
                                                                _globals_ids.push(attachment.sizes.full.url);
                                                                jQuery('.dps-panel-b').append('<img src="'+attachment.sizes.thumbnail.url+'" style="height: 80px; margin-right: 5px;">');
                                                                
                                                            });

                                                        });

                                                        // FINALLY, OPEN THE MODAL ON CLICK
                                                        frame.open();
                                                    });
                                                    return false;
                                                }
                                            },
                                            {
                                                type: 'panel',
                                                classes:'rtb-custom-div-shortcode-container',
                                                minHeight: 100,
                                                style:"display :flex",
                                                onPostRender: function() {
                                                    jQuery('.mce-rtb-custom-div-shortcode-container').html('</div><div class="dps-panel-b" style="width: 100%;"></div>');
                                                    jQuery('.mce-label').removeClass('mce-disabled');
                                                },
                                            },
                                        ]
                                    },
                            
                                ]
                            }
                        ],
                        
                        onsubmit: function( e ) {
                    
                            if(_globals_ids.length<=0){
                                alert('No selecciono ninguna imagen');
                                return false;
                            }
                            var image = _globals_ids.toString(); 


                            var html = '[dps_gallery image="'+image+'"][/dps_gallery]';
                            ed.insertContent( html );
                        }
                    });
                }
            });
        },

        /**
         * Creates control instances based in the incomming name. This method is normally not
         * needed since the addButton method of the tinymce.Editor class is a more easy way of adding buttons
         * but you sometimes need to create more complex controls like listboxes, split buttons etc then this
         * method can be used to create those.
         *
         * @param {String} n Name of the control to create.
         * @param {tinymce.ControlManager} cm Control manager to use inorder to create new control.
         * @return {tinymce.ui.Control} New control instance or null if no control was created.
         */
        createControl : function(n, cm) {
            return null;
        },

        /**
         * Returns information about the plugin as a name/value array.
         * The current keys are longname, author, authorurl, infourl and version.
         *
         * @return {Object} Name/value array containing information about the plugin.
         */
        getInfo : function() {
            return {
                longname : 'Gallery in post',
                author : '#',
                authorurl : '#',
                infourl : '#',
                version : "1.0"
            };
        }
    });

    // Register plugin
    tinymce.PluginManager.add( 'dps_gallery', tinymce.plugins.dps_gallery_modal );

})();
