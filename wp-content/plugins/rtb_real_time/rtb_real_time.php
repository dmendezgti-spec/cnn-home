<?php
/*
Plugin Name: REAL TIME
Plugin URI: http://ratiboo.cl/
Description: Permite tener un registro de noticias en tiempo real, actualizando su contenido.
Version: 0.0.1
Author: @dpschile
Author URI: http://ratiboo.cl/
Licence: GPL2
*/

include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
define('RTB_REAL_TIME', dirname(__FILE__));
define('RTB_REAL_TIME_PATH_LOADING_GIF', get_site_url().'/wp-admin/images/spinner-2x.gif');


if(!class_exists('WP_List_Table')){
    require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}

// MODEL
@include_once RTB_REAL_TIME."/models/table_real_time.php";
@include_once RTB_REAL_TIME."/models/modeloRealTime.php";
@include_once RTB_REAL_TIME."/models/modeloRealTimeItems.php";


//AJAX
@include_once RTB_REAL_TIME."/actions/ajax-real-time.php";
@include_once RTB_REAL_TIME."/actions/ajax-real-time-item.php";

//HTML
@include_once RTB_REAL_TIME."/includes/htmlRealTime.php";

global $_folder_real_time;
global $_shorcode_real_time;
$_folder_real_time               = ABSPATH.'wp-content/uploads/real_time';
$_shorcode_real_time             = [];
$_shorcode_real_time['attrs']    = ['key'=>''];
$_shorcode_real_time['shorcode'] = '[rtb_real_time key="%s"][/rtb_real_time]';


//ACTIONS WP
add_action("admin_menu", "rtb_real_time_add_menu_option");//INICIALIZA EL MENU

//AL ACTIVAR/DESACTIVAR EL PLUGIN
register_activation_hook(__FILE__,'rtb_real_time_init_activation');//CREAMOS TABLAS NECESARIAS
// register_deactivation_hook(__FILE__, 'rtb_real_time_init_deactivation' );//
register_uninstall_hook(__FILE__, 'rtb_real_time_init_delete_plugin' );//ELIMINAMOS LA TABLAS Y LA CARPETA REAL TIME

// ADD SHORCODE
add_shortcode( 'rtb_real_time', 'rtb_real_time_content_media_code' );



//SE INICIALIZA EL PANEL DEL PLUGIN
if(!function_exists("rtb_real_time_add_menu_option")){

	function rtb_real_time_add_menu_option(){
		add_menu_page("En tiempo real", "En tiempo real", "edit_pages", "rtb_real_time", "rtb_real_time_listado", "dashicons-clock");//puede entrar el super admin, admin, y editor
		add_submenu_page("rtb_real_time",__("Listado"),__("Listado"), "edit_pages","rtb_real_time");
		add_submenu_page("rtb_real_time",__("Nuevo/Administrar"),__("Nuevo/Administrar"), "edit_pages","rtb_real_time_content", "rtb_real_time_content");
	}
}


//PAGINA CONFIGURACIÓN
if(!function_exists("rtb_real_time_listado")){
	function rtb_real_time_listado(){

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// STYLES
		wp_enqueue_style("font-awesome-min", plugins_url('public/font-awesome/css/font-awesome.min.css' , __FILE__ ) );
		wp_enqueue_style("sweetalert_css", plugins_url('public/css/sweetalert/sweetalert.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_grid", plugins_url('public/css/bootstrap-grid.min.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_form", plugins_url('public/css/bootstrap-form.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_btn_badge", plugins_url('public/css/bootstrap-btn-badge.css' , __FILE__ ) );
		wp_enqueue_style("real-time-css", plugins_url('public/css/real-time.css' , __FILE__ ) );

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		$r=rand(1,99999);
		wp_enqueue_script("validate", plugins_url('public/js/jquery-validation/jquery.validate.min.js' , __FILE__ ) );
		wp_enqueue_script("sweetalert_js", plugins_url('public/js/sweetalert/sweetalert.min.js' , __FILE__ ) );
		wp_enqueue_script("rt_handlebars-template", plugins_url('public/js/handlebars/handlebars-v3.0.0.js' , __FILE__ ) );
		wp_enqueue_script("clipboardjs", plugins_url('public/js/clipboard-js/clipboard.js' , __FILE__ ) );
		wp_enqueue_script("main_js", plugins_url('public/js/main.js?r='.$r , __FILE__ ) );



		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		$r=rand(1,99999);


		add_thickbox();
		$htmlFormRealTime = new htmlFormRealTime();
		$tableRealTime    = new tableRealTime();
    	$tableRealTime->prepare_items();




    	?>
    	<div class="wrap">
	        
	        <h3><span class="dashicons dashicons-menu"></span> Real Time <a class="page-title-action" title="Nuevo" href="?page=rtb_real_time_content" >Nuevo</a></h3>
	        <form method="get">
			    <input type="hidden" name="page" value="<?php echo $_REQUEST['page'] ?>" />
			  	<?php $tableRealTime->search_box('Buscar', 'search_real_time'); ?>
			</form>
	        <br/>
	        <?php $tableRealTime->display(); ?>

	    </div>

		
		<div id="myModalRealTime" style="display: none;">
			
			<?php $htmlFormRealTime->printFormRealTime(); ?>
					
		</div>


		<!-- ALERT TEMPLATE -->
		<script id="loading_template" type="text/x-handlebars-template">
			<div class="rtb_js_loading text-center"><img src="<?php echo RTB_REAL_TIME_PATH_LOADING_GIF; ?>" /></div>
		</script>

		<?php
	}
}



//PAGINA MENU
if(!function_exists("rtb_real_time_content")){
	function rtb_real_time_content(){
		global $_folder_real_time, $_shorcode_real_time;

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// STYLES
		wp_enqueue_style("font-awesome-min", plugins_url('public/font-awesome/css/font-awesome.min.css' , __FILE__ ) );
		wp_enqueue_style("sweetalert_css", plugins_url('public/css/sweetalert/sweetalert.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_grid", plugins_url('public/css/bootstrap-grid.min.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_form", plugins_url('public/css/bootstrap-form.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_btn_badge", plugins_url('public/css/bootstrap-btn-badge.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_datepicker_css", plugins_url('public/css/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css' , __FILE__ ) );
		wp_enqueue_style("bootstrap_clockpicker_css", plugins_url('public/css/clockpicker/jquery-clockpicker.css' , __FILE__ ) );
		wp_enqueue_style("real-time-css", plugins_url('public/css/real-time.css' , __FILE__ ) );

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		$r=rand(1,99999);
		wp_enqueue_script("validate", plugins_url('public/js/jquery-validation/jquery.validate.min.js' , __FILE__ ) );
		wp_enqueue_script("sweetalert_js", plugins_url('public/js/sweetalert/sweetalert.min.js' , __FILE__ ) );
		wp_enqueue_script("sortable_rubaxa", plugins_url('public/js/sortable_rubaxa/Sortable.min.js' , __FILE__ ) );
		wp_enqueue_script("bootstrap_datepicker_js", plugins_url('public/js/bootstrap-datepicker/bootstrap-datepicker.js' , __FILE__ ) );
		wp_enqueue_script("bootstrap_clockpicker_js", plugins_url('public/js/clockpicker/jquery-clockpicker.js' , __FILE__ ) );
		wp_enqueue_script("rt_handlebars-template", plugins_url('public/js/handlebars/handlebars-v3.0.0.js' , __FILE__ ) );
		wp_enqueue_script("clipboardjs", plugins_url('public/js/clipboard-js/clipboard.js' , __FILE__ ) );
		wp_enqueue_script("main_js", plugins_url('public/js/main.js?r='.$r , __FILE__ ) );

		$idrt         = 0;
		$is_real_time = true;
		if( !isset($_REQUEST['real_time']) || !is_numeric($_REQUEST['real_time']) || abs($_REQUEST['real_time'])<=0 )
			$is_real_time = false;
		if( isset($_REQUEST['real_time']) && is_numeric($_REQUEST['real_time']) && abs($_REQUEST['real_time'])>0 )
			$idrt = abs($_REQUEST['real_time']);

		$htmlFormRealTime    = new htmlFormRealTime();
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();
		$real_time           = $modeloRealTime->get( $idrt );
		$real_time_items     = $modeloRealTimeItems->all( $idrt );



    	?>
    	<div class="wrap">
	        <div id="icon-users" class="icon32"><br/></div>

	        <?php if($is_real_time): ?>

	        	<div class="row">
	        		<div class="col-md-5">
			        	<h3>
			        		<span>
			        			<?php echo stripslashes($real_time['real_time_title']); ?> 
			        		</span>
			        		<a 
			        			class="page-title-action thickbox js-edit-real-time" 
			        			data-id="<?php echo $idrt; ?>" 
			        			title="Editar" 
			        			href="#TB_inline?height=500&width=500&inlineId=myModalRealTime" ><i class="fa fa-pencil"></i> Editar</a>
			        			
			        	</h3>
	        		</div>
					<div class="col-md-5">
						<div class="form-group">
							<?php 
								$shorcode = $_shorcode_real_time['shorcode'];
								$shorcode = sprintf($shorcode, $real_time['real_time_key']);
							?>
							<label class="sr-only">Shorcode</label> <em>Copiar y pegar en el contenido del post</em>
							<input data-clipboard-target="#shorcode-<?php echo $real_time['idrt'];  ?>" id="shorcode-<?php echo $real_time['idrt'];  ?>" readonly type="text" class="form-control js-input-copy" value="<?php echo htmlentities($shorcode); ?>">
						</div>
					</div>
					<div>
						<?php 
							echo do_shortcode( '[rtb_real_time key="11bb24d893cc294f4833995e76920a0d"][/rtb_real_time]' );
						?>
					</div>
	        	</div>

				<div class="row">
            		<div class="col-md-5">
            			<hr>

						<?php $htmlFormRealTime->printFormItem(); ?>

					</div>
		            <div class="col-md-7">
		            	<div class="row">
		            		<div class="col-md-6">
		                		<h3><span class="dashicons dashicons-menu"></span> Listado</h3>
		            		</div>
		            		<div class="col-md-6">
		                		<button style="margin-top: 10px;" class="btn btn-primary btn-sm btnSaveOrderRealtime pull-right" ><i class="dashicons dashicons-editor-ol"></i> Guardar Orden</button>
		            		</div>
		            	</div>
		                <div class="table-responsive">

		                	<div class="real-time-list u-m30 js-content-items">
		                		<div class="loadingOrden" style="display:none;" >
	                                <p class="text-success">
	                                    <i class="fa fa-spinner fa-pulse fa-3x fa-fw"></i>
	                                    <br />
	                                    Guardando
	                                </p>
	                            </div>

	                            <?php if($real_time_items!=false && is_array($real_time_items) && count($real_time_items)>0 ): ?>
			                        <?php foreach ($real_time_items as $key => $value): ?>
			                            <div class="real-time-list__item real-time-item js-item" >
				                       		<div style="" class="real-time-item__title">
				                       			<div class="row">
				                       				<div class="col-md-1">
				                       					<span class="num_row real-time-item__hour" style="font-size: 21pt;"></span>
				                       				</div>
				                       				<div class="col-md-9" style="padding-left: 0px;">
				                       					<?php if( !empty($value['real_time_item_url'])): ?>
				                       						<a href="<?php echo stripslashes($value['real_time_item_url']); ?>" target="_blank"><?php echo stripslashes($value['real_time_item_title']); ?></a>
				                       					<?php else: ?>
						                                    <?php echo stripslashes($value['real_time_item_title']); ?>
						                                <?php endif; ?>

						                                <span class="js-open-close-item" title="Mostrar contenido"><i class="fa fa-arrow-down"></i></span>
				                       					<br>
				                       					<span class="real-time-item__date"><?php echo $value['real_time_item_time_event_f']; ?> - <?php echo $value['real_time_item_date_event_f']; ?></span>
				                       					<span class="real-time-item__date" style="color: #ca0000;"><?php echo stripslashes($value['real_time_item_source']); ?></span>

				                       				</div>
				                       				<div class="col-md-2">
				                       					<span class="js-move-item btn btn-sm" title="Mover"><i class="fa fa-arrows-alt"></i></span>
							                            <button class="btn btn-danger btn-sm js-remove-item" ><i class="fa fa-remove"></i></button>
				                       				</div>
				                       			</div>
				                       		</div>
				                       		<div class="real-time-item__content">
					                       		<div class="real-time-item__text js-item-content" style="display: none;">
								                    <?php echo apply_filters('the_content', stripslashes($value['real_time_item_content'])); ?>
					                       		</div>
					                       	</div>
					                       	<input type="hidden" name="real_time_order[]" value="<?php echo $value['idrti']; ?>">
				                       	</div>
				                    <?php endforeach; ?>
		                       	<?php endif; ?>
		                       	
				            </div>

		                    

		                </div>
		            </div>
		        </div>

		        <div id="myModalRealTime" style="display: none;">
			
					<?php $htmlFormRealTime->printFormRealTime(); ?>
							
				</div>


			<?php else: ?>

				<h3>
	        		Nuevo Real Time
	        	</h3>

	        	<div class="row">
            		<div class="col-md-6">

						<?php $htmlFormRealTime->printFormRealTime(); ?>

					</div>
				</div>


			<?php endif; ?>
			

			<!-- ALERT TEMPLATE -->
			<script id="loading_template" type="text/x-handlebars-template">
				<div class="rtb_js_loading text-center"><img src="<?php echo RTB_REAL_TIME_PATH_LOADING_GIF; ?>" /></div>
			</script>

			<script id="real-time-item-template" type="text/x-handlebars-template">
				<div class="real-time-list__item real-time-item js-item" >
               		<div style="" class="real-time-item__title">
               			<div class="row">
               				<div class="col-md-1">
               					<span class="num_row real-time-item__hour" style="font-size: 21pt;"></span>
               				</div>
               				<div class="col-md-9" style="padding-left: 0px;">
               					{{#if url}}
               						<a href="{{url}}" target="_blank">{{title}}</a>
               					
               					{{else}}
                                    {{title}}
               					{{/if}}

                                <span class="js-open-close-item" title="Mostrar contenido"><i class="fa fa-arrow-down"></i></span>
               					<br>
               					<span class="real-time-item__date">{{date}} - {{hour}}</span>
               					<span class="real-time-item__date" style="color: #ca0000;">{{source}}</span>

               				</div>
               				<div class="col-md-2">
               					<span class="js-move-item btn btn-sm" title="Mover"><i class="fa fa-arrows-alt"></i></span>
	                            <button class="btn btn-danger btn-sm js-remove-item" ><i class="fa fa-remove"></i></button>
               				</div>
               			</div>
               		</div>
               		<div class="real-time-item__content">
                   		<div class="real-time-item__text js-item-content" style="display: none;">
		                    {{{content}}}
                   		</div>
                   	</div>
                   	<input type="hidden" name="real_time_order[]" value="{{id}}">
               	</div>
			</script>

	    </div>
		<?php
	}
}



//**************************************************************************************
// ADD SHORTCODE_ATTS
function rtb_real_time_content_media_code( $atts ) {
	global $_shorcode_real_time;
	$defaul_atts = ['key'=>''];
	if( isset($_shorcode_real_time['attrs']) && is_array($_shorcode_real_time['attrs']) && count($_shorcode_real_time['attrs'])>0 )
		$defaul_atts = $_shorcode_real_time['attrs'];

	// ATRIBUTOS
	$atts = shortcode_atts(
		$defaul_atts,
		$atts,
		'rtb_real_time'
	);

	$html = '<div class="js-rtb-real-time" data-key="'. $atts['key'] .'"></div>';

	return $html;

}
//**************************************************************************************



//**************************************************************************************
// AL ACTIVAR PLUGIN
if(!function_exists('rtb_real_time_init_activation')){
	function rtb_real_time_init_activation(){
		global $wpdb, $_folder_real_time;
		$table_real_time       = $wpdb->prefix . "real_time";
		$table_real_time_items = $wpdb->prefix . "real_time_items";
		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );

		$charset_collate = $wpdb->get_charset_collate();
		// +++++++++++++++++++++++++++++++
		// crear tabla
		// +++++++++++++++++++++++++++++++
		$sql = "CREATE TABLE $table_real_time (
		  `idrt` int(11) NOT NULL AUTO_INCREMENT,
		  `id_author` int(11) NOT NULL,
		  `real_time_title` varchar(255) NOT NULL,
		  `real_time_key` varchar(100) NOT NULL,
		  `real_time_status` smallint(1) DEFAULT 0,
		  `real_time_date` DATETIME NOT NULL,
		  `real_time_update` DATETIME NOT NULL,
		  PRIMARY KEY (idrt),
		  INDEX id_author (id_author),
		  INDEX real_time_key (real_time_key)
		) $charset_collate;";
		dbDelta( $sql );

		$sql = "CREATE TABLE $table_real_time_items (
		  `idrti` int(11) NOT NULL AUTO_INCREMENT,
		  `idrt` int(11) NOT NULL,
		  `id_author` int(11) NOT NULL,
		  `real_time_item_title` varchar(255) NOT NULL,
		  `real_time_item_content` longtext NULL,
		  `real_time_item_url` varchar(255) NULL,
		  `real_time_item_source` varchar(255) NULL,
		  `real_time_item_order` MEDIUMINT(5) DEFAULT 1,
		  `real_time_item_date_event` DATE NULL,
		  `real_time_item_time_event` TIME NULL,
		  `real_time_item_date` DATETIME NOT NULL,
		  PRIMARY KEY (idrti),
		  INDEX id_author (id_author),
		  INDEX idrt (idrt)
		) $charset_collate;";
		dbDelta( $sql );

		// CREAMOS CARPETA
		wp_mkdir_p($_folder_real_time);
	}
}
//**************************************************************************************


//**************************************************************************************
// AL DESACTIVAR PLUGIN
// if(!function_exists('rtb_real_time_init_deactivation')){
// 	function rtb_real_time_init_deactivation(){
// 		// global $wpdb, $_folder_real_time;	//required global declaration of WP variable
		
// 	}
// }

//**************************************************************************************
// AL ELIMINAR PLUGIN
if(!function_exists('rtb_real_time_init_delete_plugin')){
	function rtb_real_time_init_delete_plugin(){
		global $wpdb, $_folder_real_time;	//required global declaration of WP variable
		$table_real_time       = $wpdb->prefix . "real_time";
		$table_real_time_items = $wpdb->prefix . "real_time_items";
		// +++++++++++++++++++++++++++++++
		// eliminar tabla
		// +++++++++++++++++++++++++++++++
		$sql = "DROP TABLE IF EXISTS ". $table_real_time;
		$wpdb->query($sql);
		$sql = "DROP TABLE IF EXISTS ". $table_real_time_items;
		$wpdb->query($sql);

		if(!empty($_folder_real_time)){
			rtb_real_time_delete_folder($_folder_real_time);
		}
	}
}

//------------------------------------
//elimina todos los archivos y directorios de una carpeta, de forma recursiva
if(!function_exists('rtb_real_time_delete_folder')){
    function rtb_real_time_delete_folder($carpeta){ 

        if( !file_exists($carpeta) or !is_dir($carpeta) )
            return false;

        foreach(glob($carpeta . "/*") as $archivos_carpeta)
        {
         
            if (is_dir($archivos_carpeta))
            {
                rtb_real_time_delete_folder($archivos_carpeta);
            }
            else
            {
                unlink($archivos_carpeta);
            }
        }
        
        @rmdir($carpeta);
        return true;
    }
}
//**************************************************************************************
