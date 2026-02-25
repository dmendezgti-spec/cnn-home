(function() {
    tinymce.create('tinymce.plugins.custom_tinymce', {
        /**
         * Initializes the plugin, this will be executed after the plugin has been created.
         * This call is done before the editor instance has finished it's initialization so use the onInit event
         * of the editor instance to intercept that event.
         *
         * @param {tinymce.Editor} ed Editor instance that the plugin is initialized in.
         * @param {string} url Absolute URL to where the plugin is located.
         */
        init : function(ed, url) {
            ed.addButton('dsh_button_tumblelog', {
                title : 'Agregar al contenido',
                text  : 'TUMBLELOG',
                // icon : 'insertdatetime',
                // image : url + '../../images/nested-tables.png',
                onclick: function() {
                    ed.windowManager.open( {
                        title: 'TUMBLELOG',
                        body: [
                        {
                            type: 'textbox',
                            name: 'title_tumblelog',
                            placeholder: 'Título  (max. 100 caracteres)',
                            classes:'rtb-custom-title-tumblelog',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 100,
                        },
                        {
                            type: 'textbox',
                            name: 'sinopsis_tumblelog',
                            placeholder: 'Sinopsis (max. 150 caracteres)',
                            classes:'rtb-custom-sinopsis-tumblelog',
                            multiline: false,
                            minWidth: 700,
                            minHeight: 40,
                            maxLength: 150,
                        },
                        {
                            type: 'listbox',
                            name: 'select_tumblelog_type_content',
                            label: 'Selecciona el tipo de contenido',
                            classes:'rtb-select-tumblelog-type-content',
                            values: [
                                {text: 'Texto', value: 'text'},
                                {text: 'Url de una red social', value: 'url_social'}
                            ],
                            value : 'text',
                            onselect: function( ) {
                                // console.log(tinymce.activeEditor );
                                // console.log(tinymce.activeEditor.windowManager );
                                // console.log(ed.url_tumblelog_social);
                                if (this.value() == 'text') {
                                    $(ed.windowManager.windows[0].getEl(0)).find('#content_tumblelog').show();
                                    $(ed.windowManager.windows[0].getEl(0)).find('#url_tumblelog_social').hide();
                                } else {
                                    $(ed.windowManager.windows[0].getEl(0)).find('#content_tumblelog').hide();
                                    $(ed.windowManager.windows[0].getEl(0)).find('#url_tumblelog_social').show();
                                }
                            },
                            // onPostRender: function(){
                            //     document.getElementById("url_tumblelog_social").style.display = 'none';
                            //     document.getElementById("content_tumblelog").style.display = 'block';
                            // }
                        },
                        {
                            type: 'textbox',
                            name: 'url_tumblelog_social',
                            id: 'url_tumblelog_social',
                            placeholder: 'Url de la red social (twitter, youtube, facebook)',
                            classes:'rtb-url-tumblelog-social',
                            minWidth: 700,
                            // minHeight: 40,
                            height: 40,
                            maxHeight: 40,
                            style: 'display:none;',
                            maxLength: 200,
                        },
                        {
                            type: 'textbox',
                            name: 'content_tumblelog',
                            id: 'content_tumblelog',
                            placeholder: 'Contenido',
                            classes:'rtb-content-tumblelog',
                            multiline: true,
                            minWidth: 700,
                            minHeight: 100,
                        },
                        ],
                        onsubmit: function( e ) {
                            var title    = e.data.title_tumblelog;
                            var sinopsis = e.data.sinopsis_tumblelog;
                            var content  = e.data.content_tumblelog;
                            var type     = e.data.select_tumblelog_type_content;
                            if(type=='url_social'){
                                content = e.data.url_tumblelog_social;
                            }
                            title    = title.replace(/\"/g, '\'');
                            sinopsis = sinopsis.replace(/\"/g, '\'');

                            if(title=='' && content=='' && sinopsis=='') return false;

                            var html = '[dsh_tumblelog title="'+title+'" sinopsis="'+sinopsis+'"]'+content+'[/dsh_tumblelog]';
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
                longname : 'tumblelog posts',
                author : '#',
                authorurl : '#',
                infourl : '#',
                version : "1.0"
            };
        }
    });

    // Register plugin
    tinymce.PluginManager.add( 'dsh_button_tumblelog', tinymce.plugins.custom_tinymce );

})();
