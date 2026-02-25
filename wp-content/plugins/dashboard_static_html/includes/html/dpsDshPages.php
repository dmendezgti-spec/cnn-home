<?php 
/**
 * 
 */
class dpsDshPages 
{
	
	function __construct()
	{
	}

	//PAGINA CONFIGURACIÓN
	public function config(){
		global $_tags_avaible_permalink, $_dps_category, $dpsDshUtils;

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		wp_enqueue_script("bootstrapTokenfield", DASHBOARD_STATIC_HTML_URL.'public/js/bootstrap-tokenfield/bootstrap-tokenfield.js' );
		wp_enqueue_script("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/js/sweetalert/sweetalert.min.js' );
		wp_enqueue_script('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/js/select2/select2.full.min.js', array('jquery') );
 

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// STYLES
		wp_enqueue_style("bootstrapTokenfield", DASHBOARD_STATIC_HTML_URL.'public/css/bootstrap-tokenfield/bootstrap-tokenfield.css' ); 
		wp_enqueue_style("bootstrapTokenfieldTypeahead", DASHBOARD_STATIC_HTML_URL.'public/css/bootstrap-tokenfield/tokenfield-typeahead.css' ); 
		wp_enqueue_style("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/css/sweetalert/sweetalert.css' );  
	    wp_enqueue_style('dps-select2', DASHBOARD_STATIC_HTML_URL.'public/css/select2/select2.min.css' );

	    // OBTENEMOS LAS CATEGORIAS URL/PORTADAS
		$categories_tmp      = get_categories(array('taxonomy'=>$_dps_category,'hide_empty'=>0));
		$categories          = array();
		$categories_children = array();
		if( count($categories_tmp)>0 ):
			foreach ($categories_tmp as $key => $value) {
				$categories[]=array(
					'term_id' 	=> $value->term_id,
					'name' 		=> $value->name,
					'slug' 		=> $value->slug,
					'folder'	=> '/'.dps_get_category_parents($value->term_id, false, '/', 'slug', $_dps_category)
				);
			}
		endif;

		//ordenamos por folder, de esta forma salen juntas las subcategorias con la misma categoria padre
		$categories = $dpsDshUtils->alphabetical_order_categories_full_url_slug($categories);

		// LISTAMOS LOS POST TYPE PUBLICOS
		$post_types          = [];
		$post_types_disabled = ['attachment','page'];
		$post_types_tmp      = get_post_types( ['public'=>true], 'names', 'and' );
		if(empty($post_types_tmp)){
			$post_types_tmp   = ['post'];
		}
		foreach ($post_types_tmp as $key => $value) {
			if( !in_array($key,$post_types_disabled) )
				$post_types[] = $key;
		}

    	?>
    	<div class="wrap">
	        <div id="icon-users" class="icon32"><br/></div>
	        <h3>CONFIGURACIÓN</h3>
	        <br/>
			
			<div class="col-container">
                <div class="col-left b-r">
			        <form action="options.php" method="post">
				        <?php 
				        	// LE INDICAMOS A WORDPRESS QUE USAREMOS LOS CAMPOS DEFINIDOS CON "dashboard_static_html_form", 
				        	// PARA QUE GUARDE AUTOMATICAMENTE ESTOS VALORES AL HACER SUBMIT DEL FORMULARIO
				        	settings_fields("dashboard_static_html_form");
				        	@do_settings_fields("STATIC_HTML","dashboard_static_html_form");

				        	// VALOR DE LOS CAMPOS DEL FORMULARIO
							$dashboard_static_html_basepath_save          = get_option( 'dashboard_static_html_basepath_save', '' );
							$dashboard_static_html_image_cuts             = get_option( 'dashboard_static_html_image_cuts', '' );
							$dashboard_static_html_hide_tags              = get_option( 'dashboard_static_html_hide_tags', '' );
							$dashboard_static_html_post_types             = get_option( 'dashboard_static_html_post_types', '' );
							$dashboard_static_html_url_front              = get_option( 'dashboard_static_html_url_front', '' );
							$dashboard_static_html_url_date_format        = get_option( 'dashboard_static_html_url_date_format', '' );
							$dashboard_static_html_url_output_format      = get_option( 'dashboard_static_html_url_output_format', '' );
							$dashboard_static_html_url_output_format_page = get_option( 'dashboard_static_html_url_output_format_page', '' );
							$dashboard_static_html_url_image              = get_option( 'dashboard_static_html_url_image', '' );
							$dashboard_static_html_url_search             = get_option( 'dashboard_static_html_url_search', '' );
							$dashboard_static_html_path_globals           = get_option( 'dashboard_static_html_path_globals', '' );
							$dashboard_static_html_path_templates         = get_option( 'dashboard_static_html_path_templates', '' );

							$dashboard_reference_html_basepath_save       = get_option('dashboard_reference_html_basepath_save', '');

							

							
							
							// NO PERTENECEN AL FORMULARIO COMO TAL (SE GUARDAN VIA AJAX)
							$dashboard_static_html_categories_url         = get_option( 'dashboard_static_html_categories_url', '' );
							$dashboard_static_html_categories_category    = get_option( 'dashboard_static_html_categories_category', '' );
							$dashboard_static_html_default_cat            = get_option( 'dashboard_static_html_default_cat', '' );

				        	if(!empty($dashboard_static_html_categories_url))
				        		$dashboard_static_html_categories_url 	= unserialize($dashboard_static_html_categories_url);

				        	if(!empty($dashboard_static_html_categories_category))
				        		$dashboard_static_html_categories_category 	= unserialize($dashboard_static_html_categories_category);

				        ?>

						<div class="form-group form-field">
							<label for="dashboard_reference_html_basepath_save" class="text-bold">Path donde se guardarán las referencias a los archivos estáticos</label><br />
							<input type="text" class="form-control" name="dashboard_reference_html_basepath_save" id="dashboard_reference_html_basepath_save" value="<?php echo $dashboard_reference_html_basepath_save ?>">
							<br />
							<em>*Ejemplo: /home/servidor/www/estaticos</em>
						</div>
						<br />

				        <div class="form-group form-field">
			        		<label for="dashboard_static_html_basepath_save" class="text-bold">Path donde se guardarán los archivos estáticos</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_basepath_save" id="dashboard_static_html_basepath_save" value="<?php echo $dashboard_static_html_basepath_save ?>" >
			        		<br />
			        		<em>*Ejemplo: /home/servidor/www/estaticos</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_path_templates" class="text-bold">Path donde se encuentran los templates</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_path_templates" id="dashboard_static_html_path_templates" value="<?php echo $dashboard_static_html_path_templates ?>" >
			        		<br />
			        		<em>*Ejemplo: /home/servidor/www/templates</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_path_globals" class="text-bold">Path de los archivos globales</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_path_globals" id="dashboard_static_html_path_globals" value="<?php echo $dashboard_static_html_path_globals ?>" >
			        		<br />
			        		<em>*Ejemplo: /home/servidor/www/globals</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<!-- UTILIZADO PARA DAR FORMATO DE FECHA AL PATH DONDE SE GUARDARA EL HTML-->
			        		<label for="dashboard_static_html_url_date_format" class="text-bold">Date format (path) to save the post</label><br />
			        		<input placeholder="Y/m/d" type="text" class="form-control" name="dashboard_static_html_url_date_format" id="dashboard_static_html_url_date_format" value="<?php echo $dashboard_static_html_url_date_format ?>" >
			        		<em>Example: /cat/<strong>Y/m/d</strong>/pagename.html</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<!-- UTILIZADO PARA DAR FORMATO A LA URL DE LA FECHA-->
			        		<label for="dashboard_static_html_url_output_format" class="text-bold">Output format of the url POST</label><br />
			        		<input placeholder="%year%-%postname%" type="text" class="form-control" name="dashboard_static_html_url_output_format" id="dashboard_static_html_url_output_format" value="<?php echo $dashboard_static_html_url_output_format ?>" >
			        		<em>Example: <strong>/%category%/%year%/%monthnum%/%day%/%postname%.html</strong></em>
			        		<br>
			        		<em>
			        			Tag disponibles:
			        			<ul style="display: inline-flex;">
				        			<?php if(is_array($_tags_avaible_permalink) && count($_tags_avaible_permalink) ): ?>
				        				<?php foreach ($_tags_avaible_permalink as $key => $value):?>
				        					<li style="margin-right: 5px; font"><strong><?php echo $value; ?></strong></li>
				        				<?php endforeach; ?>
				        			<?php endif; ?>
			        			</ul>
			        		</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<!-- UTILIZADO PARA DAR FORMATO A LA URL DE LA FECHA-->
			        		<label for="dashboard_static_html_url_output_format_page" class="text-bold">Output format of the url PAGE</label><br />
			        		<input placeholder="/page/%postname%.html" type="text" class="form-control" name="dashboard_static_html_url_output_format_page" id="dashboard_static_html_url_output_format_page" value="<?php echo $dashboard_static_html_url_output_format_page ?>" >
			        		<em>Example: <strong>/page/%postname%.html</strong></em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<!-- UTILIZADA PARA CAMBIAR LOS LINK DE CADA ENTRADA-->
			        		<label for="dashboard_static_html_url_front" class="text-bold">Url del sitio</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_url_front" id="dashboard_static_html_url_front" value="<?php echo $dashboard_static_html_url_front ?>" >
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_url_image" class="text-bold">Url de las imagenes</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_url_image" id="dashboard_static_html_url_image" value="<?php echo $dashboard_static_html_url_image ?>" >
			        		<br />
			        		<em>*Ejemplo: http://assets.wordpress.cl (El subdominio debe apuntar a la carpeta uploads)</em>
			        		<br />
			        		<em>*Nota: Si el campo esta vacío se usará la url del sitio</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_url_search" class="text-bold">Url buscador</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_url_search" id="dashboard_static_html_url_search" value="<?php echo $dashboard_static_html_url_search ?>" >
			        		<br />
			        		<em>*Ejemplo: http://search.wordpress.cl</em>
			        		<br />
			        		<em>*Nota: Si el campo esta vacío se usará la url del sitio</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_post_types" class="text-bold">Selecciona los post type que utilizará el plugin</label><br />
			        		<select name="dashboard_static_html_post_types[]" id="dashboard_static_html_post_types" multiple="multiple" style="width:99%;max-width:25em;">
			        			<?php foreach ($post_types as $key => $value): ?>
			        				<?php if(is_array($dashboard_static_html_post_types) && in_array($value, $dashboard_static_html_post_types)): ?>
			        					<option value="<?php echo $value; ?>" selected><?php echo $value; ?></option>
			        				<?php else: ?>
			        					<option value="<?php echo $value; ?>"><?php echo $value; ?></option>
			        				<?php endif; ?>
			        			<?php endforeach; ?>
			        		</select>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_image_cuts" class="text-bold">Ingresa los nombres de los recortes de imágenes que se utilizarán separados por comas (",")</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_image_cuts" id="dashboard_static_html_image_cuts" value="<?php echo $dashboard_static_html_image_cuts ?>" >
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_hide_tags" class="text-bold">Ingresa los tags (slug) que no se mostrarán (",")</label><br />
			        		<input type="text" class="form-control" name="dashboard_static_html_hide_tags" id="dashboard_static_html_hide_tags" value="<?php echo $dashboard_static_html_hide_tags ?>" >
			        	</div>
			        	<br />

			        	<?php @submit_button('Save') ?>
			        </form>
			    </div>
			    <div class="col-left">
			    	
			    	<form action="#" method="post" id="form_selected_categories">

			    		<div class="form-group form-field">
			    			<label for="dashboard_static_html_default_cat" class="text-bold">Categoría url por defecto (opcional)</label><br>
			    			<select name="dashboard_static_html_default_cat" id="dashboard_static_html_default_cat">
			    				<option value="">Seleccione una categoría</option>
			    				<?php foreach($categories AS $key=>$value): ?>

			    					<?php 
			    						$selected = '';
			    						if( !empty($dashboard_static_html_default_cat) && abs($dashboard_static_html_default_cat)==abs($value['term_id']) )
			    							$selected = 'selected';
			    					?>
									<option value="<?php echo $value['term_id'] ?>" <?php echo $selected ?> ><?php echo $value['name'] ?></option>
			    					

			    				<?php endforeach;  ?>
			    			</select>
			    		</div>
			    		<br>
			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_categories_url" class="text-bold">Categorías url</label><br />
			        		<ul class="">
			        			<?php foreach($categories AS $key=>$value): ?>

			        				<?php 
			        					$checked='';
			        					if(!empty($dashboard_static_html_categories_url)):
			        						foreach ($dashboard_static_html_categories_url as $key_seleted => $value_selected):
			        							if( $value['term_id']==$value_selected['term_id'] )
			        								$checked = 'checked';
			        						endforeach;
			        					endif;
			        				?>
			        				<li id="category-<?php echo $value['term_id'] ?>">
			        					<label class="selectit">
			        						<input <?php echo $checked; ?> value="<?php echo $value['term_id'] ?>" type="checkbox" name="dashboard_static_html_categories_url[]" id="in-category-<?php echo $value['term_id'] ?>"> 
			        						<strong><?php echo $value['name'].'</strong> - <em>URL: '.$value['folder'] ?></em>
			        					</label>
			        				</li>

			        			<?php endforeach; ?>
			        		</ul>
			        	</div>
			        	<input type="hidden" name="action" id="action_selected_categories" value="dashboard_static_selected_categories">
			        	<button class="button button-primary js-save-config" type="button">Save</button>
			        </form>
					

					<form action="#" method="post" id="form_selected_categories_html">

			    		<br>
			        	<div class="form-group form-field">
			        		<label for="dashboard_static_html_categories_category" class="text-bold">Categorías para crear portadas</label><br />
			        		<ul class="">
			        			<?php foreach($categories AS $key=>$value): ?>
			        				<?php 
			        					$checked='';
			        					if(!empty($dashboard_static_html_categories_category)):
			        						foreach ($dashboard_static_html_categories_category as $key_seleted => $value_selected):
			        							if( $value['term_id']==$value_selected['term_id'] )
			        								$checked = 'checked';
			        						endforeach;
			        					endif;
			        				?>
			        				<li id="category-<?php echo $value['term_id'] ?>">
			        					<label class="selectit">
			        						<input <?php echo $checked; ?> value="<?php echo $value['term_id'] ?>" type="checkbox" name="dashboard_static_html_categories_category[]" id="in-category-<?php echo $value['term_id'] ?>"> 
			        						<strong><?php echo $value['name'].'</strong> - <em>URL: '.$value['folder'] ?></em>
			        					</label>
			        				</li>
			        			<?php endforeach; ?>
			        		</ul>
			        	</div>
			        	<input type="hidden" name="action" id="action_selected_categories_html" value="dashboard_static_selected_categories_html">
			        	<button class="button button-primary js-save-config" type="button">Save</button>
			        </form>

			    </div>
			</div>
	        
	        <style>
				.tokenfield{
					border: 1px solid #afc4f2 !important;
					padding: 5px !important;
    				border-radius: 5px !important;
				}

				#dashboard_static_html_image_cuts-tokenfield,
				#dashboard_static_html_hide_tags-tokenfield{
					    border: 1px solid #b6b6b6 !important;
					    border-radius: 5px !important;
					    height: 25px !important;
				}
				.col-left{
					float: left;
					width: 45%;
					padding: 10px;
				}
				.col-right {
					float: right;
					width: 45%;
					padding: 10px;
				}
				@media screen and (max-width: 600px) {
					.col-left, .col-right {
						float: left;
						width: 100%;
					}
				}
				.b-r{
					border-right: 1px solid #cccccc;
				}
				.text-bold{
					font-weight: 500;
				}
	        </style>

	        <script>
	        	jQuery(document).ready(function($) {

	        		// ENVIA PETICION AJAX CON LOS DATOS DEL FORMULARIO
	        		function dashboard_static_html_save_selected_categories(datos){
		        		$.post(ajaxurl, datos, function(data){
		        			if(data.status=='ok'){
		        				swal({title: "Saved!",text: data.msg, type: 'success',timer:1500});
		        				// location.reload();
		        			}
		        			else{
		        				swal({title: "Error!",text: data.msg, type: 'error'});
		        			}
		        		},'json').fail(function(){
		        			console.log('Server error, please contact your administrator.');
		        			swal({title: "Error!",text: 'Server error, please contact your administrator.', type: 'error'});
		        		});
		        	}
		        	// EVENTO AL PRESIONAR EL BOTON DE GUARDAR DE CATEGORIAS URL/PORTADAS
	        		$(".js-save-config").on('click', function(){
	        			var $form = $(this).parents('form');
	        			var datos = $form.serialize();
	        			dashboard_static_html_save_selected_categories( datos );
	        		});

	        		// INIT TOKEN FIELDS
	        		$('#dashboard_static_html_image_cuts').tokenfield({
	        			minLength: 1,
	        			delimiter: ',',
	        			createTokensOnBlur: true,
	        			beautify: false,
	        		});
	        		$('#dashboard_static_html_hide_tags').tokenfield({
	        			minLength: 1,
	        			delimiter: ',',
	        			createTokensOnBlur: true,
	        			beautify: false,
	        		});
	        		
	        		// INIT SELECT2
		    		$('#dashboard_static_html_post_types').select2();
		    		

	        	});
	        </script>

	    </div>
		<?php
	}

	//PAGINA SETTING SSI
	public function setting(){
		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		$r=rand(1,99999);
		wp_enqueue_script("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/js/sweetalert/sweetalert.min.js' );
		wp_enqueue_script("validate", DASHBOARD_STATIC_HTML_URL.'public/js/jquery-validation/jquery.validate.min.js' );
		wp_enqueue_script("handlebars-template", DASHBOARD_STATIC_HTML_URL.'public/js/handlebars/handlebars-v3.0.0.js' );
		wp_enqueue_script("sortable_rubaxa", DASHBOARD_STATIC_HTML_URL.'public/js/sortable_rubaxa/Sortable.min.js' );
		wp_enqueue_script("codemirror-5.33.0", DASHBOARD_STATIC_HTML_URL.'public/js/codemirror-5.33.0/lib/codemirror.js?r='.$r );
		wp_enqueue_script("main_setting_js", DASHBOARD_STATIC_HTML_URL.'public/js/main_setting.js?r='.$r );

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// STYLES
		wp_enqueue_style("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/css/sweetalert/sweetalert.css' );  
		wp_enqueue_style("create_menu", DASHBOARD_STATIC_HTML_URL.'public/css/create_menu.css?r='.$r );  
		wp_enqueue_style("codemirror-5.33.0-css", DASHBOARD_STATIC_HTML_URL.'public/js/codemirror-5.33.0/lib/codemirror.css?r='.$r );  
		

		$dashboard_static_setting_if = get_option('dashboard_static_setting_if','');
		$dashboard_static_setting    = get_option('dashboard_static_setting','');
		if(!empty($dashboard_static_setting))
			$dashboard_static_setting = unserialize($dashboard_static_setting);

    	?>
    	<div class="wrap">
	        <div id="icon-users" class="icon32"><br/></div>
	        <h3>CREAR SETTING</h3>
	        <?php if( get_option( 'dashboard_static_html_path_globals', '' )=='' ): ?>
	        	<h4>No tienes definida una ruta para guardar los archivos estáticos</h4>
	        <?php else: ?>
	        	<div style="position: relative; float: right;">
		        	<form id="formMenuSettingImport">
		        		<strong>Importar setting ssi</strong><br>
				        <em>*Esta opción sobreescribe el setting actual</em>
		        		<div class="form-field">
				        	<input 
				        		placeholder="Nombre de la variable" 
				        		type="file" 
				        		name="dsh_file_setting_ssi" 
				        		class="" 
				        		accept="application/json" 
				        		required>
				        </div>
				        <button class="button button-primary btnSaveMenu" >Importar</button>
		        	</form>
	        	</div>
	        	<br>
	        	<br>
				
				<form id="formMenuSetting" action="" method="POST" >

					<button class="js_rtb_add_field_setting button" >Agregar nueva variable</button>
					<a target="_blank" href="<?php echo admin_url( 'admin.php?page=STATIC_HTML_CREATE_SETTING&export_setting_ssi=1' ); ?>" class="button" >Exportar setting</a>
					
					<div class="icon_cargando">
					</div>

					<div class="js_rtb_form_dinamic_setting">
						<h4>Variables</h4>
						
						<?php if(!empty($dashboard_static_setting) && is_array($dashboard_static_setting)): ?>
							<?php foreach($dashboard_static_setting AS $key=>$value): ?>
								<div class="form-field">
						        	<span class="num_row"><?php echo $key+1 ?></span>
						        	<input 
						        		placeholder="Nombre de la variable" 
						        		type="text" 
						        		data-key="<?php echo $key ?>" 
						        		name="settings[<?php echo $key ?>][name]" 
						        		class="" 
						        		value="<?php echo stripslashes($value['name']); ?>" 
						        		required>
						        	<input 
						        		placeholder="Valor de la variable" 
						        		type="text" 
						        		data-key="<?php echo $key ?>" 
						        		name="settings[<?php echo $key ?>][value]" 
						        		class="" 
						        		value="<?php echo stripslashes(esc_attr($value['value'])) ?>" >

									<a href="#" title="Mover" class="js_change_position_field_setting text_decoration_none"><span class="dashicons dashicons-move"></span></a>
									<a href="#" title="Eliminar" class="js_remove_field_setting text_decoration_none"><span class="dashicons dashicons-trash text-danger"></span></a>

						        </div>
							<?php endforeach; ?>
						<?php endif; ?>

					</div>
					<hr>

					<div class="js_rtb_content_if" >
						<h4>SSI personalizado</h4>
						<label>Ejemplo:</label>
						<div class="samples">
							<img src="<?php echo  plugins_url( 'public/img/sample_if.png', __FILE__ ) ?>" alt="">
						</div>
						<br>
						<div class="form-field">
							<textarea placeholder="Agregar condicional" name="settings_if" id="" cols="30" rows="10"><?php echo htmlspecialchars(stripslashes($dashboard_static_setting_if)); ?></textarea>
						</div>
					</div>

					<br />
			        <button class="button button-primary btnSaveMenu" >Save</button>
				</form>

	    	<?php endif; ?>

	        <script id="rtb_setting_input_template" type="text/x-handlebars-template">
	        	<div class="form-field">
	        		<span class="num_row"></span>
	        		
			        <input placeholder="Nombre de la variable" type="text" data-key="{{key}}" name="settings[{{key}}][name]" class="" required>
				    <input placeholder="Valor de la variable" type="text" data-key="{{key}}" name="settings[{{key}}][value]" class="" >

			        <a href="#" title="Mover" class="js_change_position_field_setting text_decoration_none"><span class="dashicons dashicons-move"></span></a>
			        <a href="#" title="Eliminar" class="js_remove_field_setting text_decoration_none"><span class="dashicons dashicons-trash text-danger"></span></a>
		        </div>
			</script>

			<!-- ALERT TEMPLATE -->
			<script id="loading_template" type="text/x-handlebars-template">
				<div class="rtb_js_loading"><img src="<?php echo DASHBOARD_STATIC_HTML_PATH_LOADING_GIF; ?>" /></div>
			</script>

	    </div>
		<?php
	}

	//PAGINA CONFIGURACIÓN SYNC INMEDIATO
	public function sync(){

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// SCRIPT
		wp_enqueue_script("bootstrapTokenfield", DASHBOARD_STATIC_HTML_URL.'public/js/bootstrap-tokenfield/bootstrap-tokenfield.js' );
		wp_enqueue_script("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/js/sweetalert/sweetalert.min.js' );

		//++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
		// STYLES
		wp_enqueue_style("bootstrapTokenfield", DASHBOARD_STATIC_HTML_URL.'public/css/bootstrap-tokenfield/bootstrap-tokenfield.css' ); 
		wp_enqueue_style("bootstrapTokenfieldTypeahead", DASHBOARD_STATIC_HTML_URL.'public/css/bootstrap-tokenfield/tokenfield-typeahead.css' ); 
		wp_enqueue_style("sweetalert", DASHBOARD_STATIC_HTML_URL.'public/css/sweetalert/sweetalert.css' );   

    	?>
    	<div class="wrap">
	        <div id="icon-users" class="icon32"><br/></div>
	        <h3>CONFIGURACIÓN SYNC INMEDIATO</h3>
	        <br/>
			
			<div class="col-container">
                <div class="col-left b-r">
			        <form action="options.php" method="post">
				        <?php 
				        	settings_fields("sync_inmediato_form");
				        	@do_settings_fields("STATIC_HTML","sync_inmediato_form");

				        	//ASIGNACION DE VALORES
							$sync_inmediato_usuario = get_option( 'sync_inmediato_usuario', '' );				
							$sync_inmediato_ip      = get_option( 'sync_inmediato_ip'     , '' );
							$sync_inmediato_puerto  = get_option( 'sync_inmediato_puerto' , '' );
							$sync_inmediato_path    = get_option( 'sync_inmediato_path'   , '' );
							// echo ini_get('disable_functions');

						?>
						
						<div class="form-group form-field">
			        		<label for="sync_inmediato_usuario" class="text-bold">Usuario</label><br />
			        		<input type="text" class="form-control" name="sync_inmediato_usuario" id="sync_inmediato_usuario" value="<?php echo $sync_inmediato_usuario ?>" >
							<br />
			        		<em>*Ejemplo: jgonzalez</em>
						</div>
			        	<br />

				        <div class="form-group form-field">
			        		<label for="sync_inmediato_ip" class="text-bold">IP</label><br />
			        		<input type="text" class="form-control" name="sync_inmediato_ip" id="sync_inmediato_ip" value="<?php echo $sync_inmediato_ip ?>" >
			        		<br />
			        		<em>*Ejemplo: 192.168.1.1</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="sync_inmediato_puerto" class="text-bold">Puerto</label><br />
			        		<input type="text" class="form-control" name="sync_inmediato_puerto" id="sync_inmediato_puerto" value="<?php echo $sync_inmediato_puerto ?>" >
			        		<br />
			        		<em>*Ejemplo: 8080</em>
			        	</div>
			        	<br />

			        	<div class="form-group form-field">
			        		<label for="sync_inmediato_path" class="text-bold">Path de los archivos</label><br />
			        		<input type="text" class="form-control" name="sync_inmediato_path" id="sync_inmediato_path" value="<?php echo $sync_inmediato_path ?>" >
			        		<br />
			        		<em>*Ejemplo: /home/servidor/www/globals/</em>
			        	</div>
			        	<br />

			        	<?php @submit_button('Guardar') ?>
			        </form>
			    </div>
			</div>
	        
	        <style>
				.tokenfield{
					border: 1px solid #afc4f2 !important;
					padding: 5px !important;
    				border-radius: 5px !important;
				}

				#dashboard_static_html_image_cuts-tokenfield,
				#dashboard_static_html_hide_tags-tokenfield{
					    border: 1px solid #b6b6b6 !important;
					    border-radius: 5px !important;
					    height: 25px !important;
				}
				.col-left{
					float: left;
					width: 45%;
					padding: 10px;
				}
				.col-right {
					float: right;
					width: 45%;
					padding: 10px;
				}
				@media screen and (max-width: 600px) {
					.col-left, .col-right {
						float: left;
						width: 100%;
					}
				}
				.text-bold{
					font-weight: 500;
				}
	        </style>

	        <script>
	        	jQuery(document).ready(function($) {

	        		function dashboard_static_html_save_selected_categories(datos){
		        		$.post(ajaxurl, datos, function(data){
		        			if(data.status=='ok'){
		        				swal({title: "Saved!",text: data.msg, type: 'success'});
		        			}
		        			else{
		        				swal({title: "Error!",text: data.msg, type: 'error'});
		        			}
		        		},'json').fail(function(){
		        			console.log('Server error, please contact your administrator.');
		        			swal({title: "Error!",text: 'Server error, please contact your administrator.', type: 'error'});
		        		});
		        	}
	        		$(".js-save-config").on('click', function(){
	        			var datos=$("#form_selected_categories").serialize();
	        			dashboard_static_html_save_selected_categories( datos );
	        		});

	        		$('#dashboard_static_html_image_cuts').tokenfield({
	        			minLength: 1,
	        			delimiter: ',',
	        			createTokensOnBlur: true,
	        			beautify: false,
	        		});
	        		$('#dashboard_static_html_hide_tags').tokenfield({
	        			minLength: 1,
	        			delimiter: ',',
	        			createTokensOnBlur: true,
	        			beautify: false,
	        		});
	        		
	        	});
	        </script>

	    </div>
		<?php
	}
}