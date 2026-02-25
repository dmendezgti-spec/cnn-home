<?php

class htmlFormRealTime{
    function __construct(){
    }

    public function printFormRealTime(){
        
        $idrt             = 0;
        $real_time_item   = 0;
        $real_time_title  = '';
        $real_time_status = 0;
        $action_ajax      = 'real_time_save';
        $modeloRealTime   = new modeloRealTime();
        if( isset($_REQUEST['real_time']) && is_numeric($_REQUEST['real_time']) && abs($_REQUEST['real_time'])>0 )
            $idrt = abs($_REQUEST['real_time']);

        $real_time = $modeloRealTime->get( $idrt );
        if($real_time!=false){
            $action_ajax      = 'real_time_update';
            $real_time_title  = stripslashes($real_time['real_time_title']);
            $real_time_status = abs($real_time['real_time_status']);
        }
        ?>

        <div class="row">
            <div class="col-md-12">
                
                <form class="formRealTime" action="<?php echo admin_url('admin-ajax.php'); ?>" method="POST" >

                    <div class="icon_cargando">
                    </div>

                    <div class="form-group">
                        <label for="">Título</label><br>
                        <input type="text" class="form-control" maxlength="150" name="real_time_title" value="<?php echo $real_time_title; ?>">
                    </div>

                    <div class="form-group">
                        <label for="">Estado</label><br>
                        <select name="real_time_status" class="form-control">
                            <option value="0" <?php echo ($real_time_status==0)? 'selected': ''; ?> >No Publicar</option>
                            <option value="1" <?php echo ($real_time_status==1)? 'selected': ''; ?> >Publicar</option>
                        </select>
                    </div>

                    <input type="hidden" value="<?php echo $idrt; ?>" name="real_time">
                    <input type="hidden" value="<?php echo $action_ajax; ?>" name="action">

                    <br />
                    <button class="btn btn-primary btn-sm js-submit" ><i class="fa fa-save"></i> Guardar</button>
                </form>
            </div>
        </div>

        <?php
    }

    public function printFormItem(){
        
        $idrt                      = 0;
        $idrti                     = 0;
        $real_time_item_title      = '';
        $real_time_item_content    = '';
        $real_time_item_url        = '';
        $real_time_item_source     = '';
        $real_time_item_date_event = current_time( 'Y-m-d', 0 );
        $real_time_item_time_event = current_time( 'H:i', 0 );
        $action_ajax               = 'real_time_item_save';
        $wp_editor_options         = [
            'drag_drop_upload' =>false,
        ];
        $modeloRealTimeItems   = new modeloRealTimeItems();

        if( isset($_REQUEST['real_time']) && is_numeric($_REQUEST['real_time']) && abs($_REQUEST['real_time'])>0 )
            $idrt = abs($_REQUEST['real_time']);
        if( isset($_REQUEST['real_time_item']) && is_numeric($_REQUEST['real_time_item']) && abs($_REQUEST['real_time_item'])>0 )
            $idrti = abs($_REQUEST['real_time_item']);

        $real_time_item = $modeloRealTimeItems->get( $idrti );
        if($real_time_item!=false){
            $real_time_item_title      = stripslashes($real_time_item['real_time_item_title']);
            $real_time_item_content    = stripslashes($real_time_item['real_time_item_content']);
            $real_time_item_url        = stripslashes($real_time_item['real_time_item_url']);
            $real_time_item_source     = stripslashes($real_time_item['real_time_item_source']);
            $real_time_item_date_event = stripslashes($real_time_item['real_time_item_date_event']);
            $real_time_item_time_event = stripslashes($real_time_item['real_time_item_time_event']);
        }

        ?>

            <h3>Agregar ítem al time line</h3>
            
            <form class="formRealTimeItem" action="<?php echo admin_url('admin-ajax.php'); ?>" method="POST" >

                <div class="icon_cargando">
                    
                </div>

                <div class="form-group">
                    <label for=""><i class="fa fa-tag"></i> Título</label><br>
                    <input type="text" class="form-control" maxlength="150" name="real_time_item_title" id="real_time_item_title" value="<?php echo $real_time_item_title; ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""><i class="fa fa-calendar"></i> Fecha</label>
                            <input type="text" class="form-control" maxlength="10" name="real_time_item_date_event" id="real_time_item_date_event" value="<?php echo $real_time_item_date_event; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""><i class="fa fa-clock-o"></i> Hora</label><br>
                            <input type="text" class="form-control" name="real_time_item_time_event" id="real_time_item_time_event" value="<?php echo $real_time_item_time_event; ?>">
                        </div>
                    </div>
                </div>
                

                <div class="form-group">
                    <label for=""><i class="fa fa-link"></i> Url de redirección</label><br>
                    <input placeholder="http://enlace.com/noticia" maxlength="200" type="url" class="form-control" name="real_time_item_url" id="real_time_item_url" value="<?php echo $real_time_item_url; ?>">
                </div>

                <div class="form-group">
                    <label for=""><i class="fa fa-user"></i> Fuente/Autor</label><br>
                    <input placeholder="Juan perez" maxlength="150" type="text" class="form-control" name="real_time_item_source" id="real_time_item_source" value="<?php echo $real_time_item_source; ?>">
                </div>
                <br>

                <?php wp_editor( $real_time_item_content, 'real_time_item_content', $wp_editor_options ); ?> 

                <input type="hidden" value="<?php echo $idrt; ?>" name="real_time">
                <input type="hidden" value="<?php echo $idrti; ?>" name="real_time_item">
                <input type="hidden" value="<?php echo $action_ajax; ?>" name="action">

                <br />
                <button class="btn btn-primary btn-sm js-submit" ><i class="fa fa-save"></i> Guardar</button>
            </form>
            

        <?php
    }
}

