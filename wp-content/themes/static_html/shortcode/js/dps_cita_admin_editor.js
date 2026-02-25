(function() {
    tinymce.create('tinymce.plugins.tinymce_cita', {
        /**
         * Initializes the plugin, this will be executed after the plugin has been created.
         * This call is done before the editor instance has finished it's initialization so use the onInit event
         * of the editor instance to intercept that event.
         *
         * @param {tinymce.Editor} ed Editor instance that the plugin is initialized in.
         * @param {string} url Absolute URL to where the plugin is located.
         */
        init : function(ed, url) {
            ed.addButton('dps_button_cita', {
                title : 'Agregar cita',
                text  : 'Cita',
                onclick: function() {
                    ed.windowManager.open( {
                        title: 'EXTERNAL LINK',
                        body: [
                        {
                            type: 'textbox',
                            name: 'contenido_cita',
                            placeholder: 'Contenido',
                            classes:'rtb-custom-title-red-external-link',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 100,
                        },
                        {
                            type: 'textbox',
                            name: 'title_autor',
                            placeholder: 'Autor',
                            classes:'rtb-custom-title-external-link',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 100,
                        },
                        ],
                        onsubmit: function( e ) {
                            var contenido   = e.data.contenido_cita;
                            var autor       = e.data.title_autor;
                            contenido       = contenido.replace(/\"/g, '\'');
                            autor           = autor.replace(/\"/g, '\'');

                            if(title=='' && autor=='') return false;

                            var html = '[dps_cita_admin contenido="'+contenido+'" autor="'+autor+'"][/dps_cita_admin]';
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
                longname : 'cita admin',
                author : '#',
                authorurl : '#',
                infourl : '#',
                version : "1.0"
            };
        }
    });

    // Register plugin
    tinymce.PluginManager.add( 'dps_button_cita', tinymce.plugins.tinymce_cita );

})();
