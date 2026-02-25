jQuery(function($) {
    $(document).ready(function(){
            $('#insertar-pdf').click(open_media_window);
        });

        function open_media_window() {
            if (this.window === undefined) {
                this.window = wp.media({
                        title: 'Insertar un PDF',
                        library: {type: 'application/pdf'},
                        multiple: false,
                        button: {text: 'Insertar'}
                    });
        
                var self = this; // Needed to retrieve our variable in the anonymous function below
                this.window.on('select', function() {
                        var first = self.window.state().get('selection').first().toJSON();
                        if(first.subtype!="pdf"){
                            alert("Atención, el archivo debe ser pdf");
                        }
                        else{
                            console.log(first.url);
                            wp.media.editor.insert('\n[dps_pdf url="' + first.url + '"][/dps_pdf]\n');
                        }
                    });
            }
        
            this.window.open();
            return false;
        }
});