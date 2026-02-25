(function() {
    tinymce.create('tinymce.plugins.related_post', {
        /**
         * Initializes the plugin, this will be executed after the plugin has been created.
         * This call is done before the editor instance has finished it's initialization so use the onInit event
         * of the editor instance to intercept that event.
         *
         * @param {tinymce.Editor} ed Editor instance that the plugin is initialized in.
         * @param {string} url Absolute URL to where the plugin is located.
         */
        init : function(ed, url) {
            // console.log(url);
            ed.addButton('dps_button_related', {
                title : 'Agregar posts al contenido',
                text  : 'Lee tambien',
                onclick: function() {
                    ed.windowManager.open({
                        // Open Popup
                        title: 'Agregar posts',
                        id: 'dsh_choose_table_related',
                        width: 600,
                        height: 600,
                        minWidth: 400,
                        minHeight: 400,
                        url: url+'/../html/dps_related_post_table.html?v='+(Math.floor((Math.random() * 100) + 1)),
                        buttons: [
                            { text: 'Close', onclick: 'close' },
                            // { text: 'Insert to content', onclick: 'submit' },
                        ],
                    },
                    {
                        editor: ed,
                        jQuery: jQuery,
                        ajaxurl: ajaxurl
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
                longname : 'Related posts',
                author : '#',
                authorurl : '#',
                infourl : '#',
                version : "1.0"
            };
        }
    });

    // Register plugin
    tinymce.PluginManager.add( 'dps_button_related', tinymce.plugins.related_post );


})();
