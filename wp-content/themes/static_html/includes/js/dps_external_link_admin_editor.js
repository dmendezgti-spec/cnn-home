(function() {
    tinymce.create('tinymce.plugins.tinymce_external_link', {
        /**
         * Initializes the plugin, this will be executed after the plugin has been created.
         * This call is done before the editor instance has finished it's initialization so use the onInit event
         * of the editor instance to intercept that event.
         *
         * @param {tinymce.Editor} ed Editor instance that the plugin is initialized in.
         * @param {string} url Absolute URL to where the plugin is located.
         */
        init : function(ed, url) {
            ed.addButton('dps_button_external_link', {
                title : 'Agregar enlace externo',
                text  : 'Link Externo',
                onclick: function() {
                    ed.windowManager.open( {
                        title: 'EXTERNAL LINK',
                        body: [
                        {
                            type: 'textbox',
                            name: 'title_external_link_red',
                            placeholder: 'Título Rojo  (max. 100 caracteres)',
                            classes:'rtb-custom-title-red-external-link',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 100,
                        },
                        {
                            type: 'textbox',
                            name: 'title_external_link',
                            placeholder: 'Título  (max. 100 caracteres)',
                            classes:'rtb-custom-title-external-link',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 100,
                        },
                        {
                            type: 'textbox',
                            name: 'url_external_link',
                            placeholder: 'url (max. 200 caracteres)',
                            classes:'rtb-custom-sinopsis-external-link',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 200,
                        },
                        ],
                        onsubmit: function( e ) {
                            var title_red    = e.data.title_external_link_red;
                            var title        = e.data.title_external_link;
                            var url = e.data.url_external_link;
                            title_red     = title_red.replace(/\"/g, '\'');
                            title         = title.replace(/\"/g, '\'');

                            if(title=='' && url=='') return false;
                            if(url.indexOf("http:")==-1 && url.indexOf("https:")==-1){
                                alert('Debe especificar el protocolo "http" o "https"');
                                return false;
                            }

                            var html = '[dps_external_link url="'+url+'" title_red="'+title_red+'" title="'+title+'"][/dps_external_link]';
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
                longname : 'external-link posts',
                author : '#',
                authorurl : '#',
                infourl : '#',
                version : "1.0"
            };
        }
    });

    // Register plugin
    tinymce.PluginManager.add( 'dps_button_external_link', tinymce.plugins.tinymce_external_link );

})();
