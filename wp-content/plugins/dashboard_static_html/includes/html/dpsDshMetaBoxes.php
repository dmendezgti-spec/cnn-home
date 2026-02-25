<?php 

/**

 * 

 */

class dpsDshMetaBoxes 

{

	

	function __construct()

	{



	}



	// INICIALIZA LOS BOX

	public function init(){

		$post_type = dpsDsh_getPostTypes();



		// BOX CATEGORIA URL

		add_meta_box(

		    'selected_category_url_box',      					// Unique ID

		    esc_html__( 'Categoría url', 'Categoría url' ),		// TITLE

		    [ $this, 'boxPostSelectCategoryUrl'],   			// CALLBACK FUNCTION

		    $post_type,         								// ADMIN PAGE (OR POST TYPE)

		    'side',         									// CONTEXT

		    'high'         										// PRIORITY

		);



		// // BOX CLONE

		// add_meta_box(

		//     'dsh_clone_post_box',      								// Unique ID

		//     esc_html__( 'Clonador de post', 'Clonador de post' ),	// TITLE

		//     [ $this, 'boxCloneContent'],   							// CALLBACK FUNCTION

		//     $post_type, 											// ADMIN PAGE (OR POST TYPE)

		//     'side',         										// CONTEXT

		//     'default'         										// PRIORITY

		// );

	}





	// HTML DEL BOX CATEGORIA URL

	public function boxPostSelectCategoryUrl($object, $box){



		global $dpsDshUtils;



		$dashboard_static_html_categories_url = get_option( 'dashboard_static_html_categories_url', '' );

		$_dashboard_static_html_ia_facebook   = get_post_meta( $object->ID, '_dashboard_static_html_ia_facebook', true );

		$_dashboard_static_html_amp_google    = get_post_meta( $object->ID, '_dashboard_static_html_amp_google', true );

		$_dashboard_static_html_category_url  = esc_attr( get_post_meta( $object->ID, '_dashboard_static_html_category_url', true ) );

		$dashboard_static_html_default_cat    = get_option( 'dashboard_static_html_default_cat', '' );



		// si es una nota nueva, deja el check marcado por defecto

		if ($_dashboard_static_html_ia_facebook=='') 

			$_dashboard_static_html_ia_facebook = false;

		else{

			//asigna true false, segun el valor guardado

			if( (int)$_dashboard_static_html_ia_facebook===0 ) 

				$_dashboard_static_html_ia_facebook = false;

			else

				$_dashboard_static_html_ia_facebook = true;

		}



		// si es una nota nueva, deja el check marcado por defecto

		if ($_dashboard_static_html_amp_google=='') 

			$_dashboard_static_html_amp_google = false;

		else{

			//asigna true false, segun el valor guardado

			if( (int)$_dashboard_static_html_amp_google===0 ) 

				$_dashboard_static_html_amp_google = false;

			else

				$_dashboard_static_html_amp_google = true;

		}

		



		// REGISTRO DE SCRIPTS

		wp_register_style( 'rtb_chosencss', DASHBOARD_STATIC_HTML_URL.'public/css/chosen/chosen.min.css', false, '1.6.2', 'all' );

	    wp_register_script( 'rtb_chosen', DASHBOARD_STATIC_HTML_URL.'public/js/chosen/chosen.jquery.min.js', false, '1.6.2', true );

	    wp_enqueue_style( 'rtb_chosencss' );

	    wp_enqueue_script( 'rtb_chosen' );



		?>

		

		<?php if(!empty($dashboard_static_html_categories_url)): ?>

			<?php $cat_url_exist_in_html_categories_url = false; ?>

			<?php if(!empty($_dashboard_static_html_category_url)):

				$_dashboard_static_html_category_url = abs($_dashboard_static_html_category_url);

				if(strpos($dashboard_static_html_categories_url,'term_id";i:'.$_dashboard_static_html_category_url.';') !== false){
    				$cat_url_exist_in_html_categories_url = true;
				}

			endif; ?>

	    	<?php $dashboard_static_html_categories_url 	= unserialize($dashboard_static_html_categories_url); ?>

		  	<p>

		  		<style>

		  			._dps_full_category_path_option{

		  				font-size: 0.9em;

		  			}

		  		</style>

		    	<label for="smashing-post-class">Seleccione una Url</label>

		    	<br />

		    	<select name="_dashboard_static_html_category_url" id="_dashboard_static_html_category_url">

		    		<?php 

		    			if(count($dashboard_static_html_categories_url)>0):

							if(!$cat_url_exist_in_html_categories_url){
								$lost_cat_name = get_cat_name($_dashboard_static_html_category_url);
								if($lost_cat_name){
									$dashboard_static_html_categories_url[] = array(
										"term_id" => $_dashboard_static_html_category_url,
										"name"    => $lost_cat_name
									);
								}
							}

		    				//ordenamos las categorias

		    				$dashboard_static_html_categories_url = $dpsDshUtils->alphabetical_order_categories_full_url_slug($dashboard_static_html_categories_url);



				    		foreach ($dashboard_static_html_categories_url as $key => $value) {

				    			$selected='';



				    			if(!empty($_dashboard_static_html_category_url)){

					    			if( abs($value["term_id"])==abs($_dashboard_static_html_category_url) )

					    				$selected='selected';

					    		}

					    		else{

					    			if(!empty($dashboard_static_html_default_cat) && abs($value['term_id'])==abs($dashboard_static_html_default_cat) )

					    				$selected='selected';

					    		}



				    			echo '<option class="_dps_full_category_path_option" value="'.$value["term_id"].'" '.$selected.'>'.$value["folder"].'</option>';

				    		} 

				    	endif; 

		    		?>

		    	</select>

		    	<script>

		    		jQuery(document).ready(function($){

		    			$("#_dashboard_static_html_category_url").chosen({no_results_text: "Sin resultados",width: "95%"});

		    		});

		    	</script>

		    </p>

		<?php 

		else: 

			_e( 'Wrong categories.' );

		endif; 

		?>

		
		<?php if(false): ?>

			<div class="misc-pub-section misc-pub-section-last">

				<label><input type="checkbox" value="1" <?php checked($_dashboard_static_html_ia_facebook, true); ?> name="_dashboard_static_html_ia_facebook" /><?php _e('Enviar artículo a facebook'); ?></label>

			</div>



			<div class="misc-pub-section misc-pub-section-last">

				<label><input type="checkbox" value="1" <?php checked($_dashboard_static_html_amp_google, true); ?> name="_dashboard_static_html_amp_google" /><?php _e('Publicar amp de la nota'); ?></label>

			</div>

		<?php endif; ?>

	    <?php

	}





	// HTML DEL BOX CLONAR POST

	public function boxCloneContent($object, $box){



		if(!current_user_can('publish_posts')):

			echo '<p>--No puedes utilizar esta función--</p>';

			return false;

	 	endif;



		$prefix       = 'Copia: ';

		$is_multisite = is_multisite();

		$blog_destino = '';

		$blogs_ids    = [];

		if($is_multisite){

			$blogs_ids = get_sites();

		}

		?>

		<div class="misc-pub-section misc-pub-section-last">

	        <label>

	        	<input type="checkbox" value="1" name="_dsh_blog_clone_post_enable" id="_dsh_blog_clone_post_enable" /><?php _e('¿Hacer una copia de este post?'); ?>

	        </label>

	    </div>



	    <p>

	    	<label for="_dsh_blog_clone_post_prefix">Prefijo del post</label>

	    	<br />

	    	<input disabled maxlength="14" type="text" class="dsh_js_clone_input" name="_dsh_blog_clone_post_prefix" id="_dsh_blog_clone_post_prefix" value="<?php echo $prefix; ?>">

	    </p>



	  	<p>

	  		<?php if($is_multisite): ?>

		    	<label for="_dsh_blog_clone_post_to"><?php _e( "Copiar post en:", 'Copiar post en:' ); ?></label>

		    	<br />

		    	<select disabled class="dsh_js_clone_input" name="_dsh_blog_clone_post_to" id="_dsh_blog_clone_post_to">

		    		<?php 

		    			if(count($blogs_ids)>0):

				    		foreach ($blogs_ids as $key => $site) {

								$blog_details     = get_blog_details($site->blog_id);

								$blog_actual_text = '';

								$selected         = '';

				    			if($site->blog_id==get_current_blog_id()){

									$blog_actual_text = ' [Sitio Actual]';

									$selected         = 'selected';

				    			}



				    			echo '<option value="'.$site->blog_id.'" '.$selected.' >'.$blog_details->blogname.$blog_actual_text.'</option>';

				    		} 

				    	endif; 

		    		?>

		    	</select>

		    <?php else: ?>

		    	<label for="_dsh_blog_clone_post_to"><?php _e( "Se copiará en el sitio actual", 'Se copiará en el sitio actual' ); ?></label>

		    	<br />

		    	<input type="hidden" name="_dsh_blog_clone_post_to" id="_dsh_blog_clone_post_to">

		    <?php endif; ?>

	    </p>





	    <?php if($is_multisite): ?>

		    <p>

		    	<label for="_dsh_blog_clone_post_cat_url"><?php _e( "Categoría principal:", 'Categoría principal:' ); ?></label>

		    	<br />

		    	<select disabled class="dsh_js_clone_input" name="_dsh_blog_clone_post_cat_url" id="_dsh_blog_clone_post_cat_url">

		    		<option value="">Seleccione categoría</option>

		    	</select>

		    </p>



		    <p>

		    	<label for="_dsh_blog_clone_post_cats"><?php _e( "Seleccione categorías:", 'Seleccione categorías:' ); ?></label>

		    	<br />

		    	<div class="_dsh_js_clone_content_categories_to">

		    	</div>

		    </p>



		    <p>

		    	<label for="_dsh_blog_clone_post_user"><?php _e( "Autor del post:", 'Autor del post:' ); ?></label>

		    	<br />

		    	<select disabled class="dsh_js_clone_input" name="_dsh_blog_clone_post_user" id="_dsh_blog_clone_post_user">

		    		<option value="">Seleccione autor</option>

		    	</select>

		    </p>



		<?php endif; ?>



		<style>

			.css-child-category{

				margin-left: 10px !important;

			}

		</style>



		<script>

			var $categorias     = jQuery('._dsh_js_clone_content_categories_to');

			var $categorias_url = jQuery('#_dsh_blog_clone_post_cat_url');

			var $post_autor     = jQuery('#_dsh_blog_clone_post_user');

			jQuery(document).ready(function($){

				var dshLoadSelectorCategories = function(data){

					// SI ESTA CHECKEADO

					if( $('#_dsh_blog_clone_post_enable').is(':checked') )

						$('.dsh_js_clone_input').prop('disabled', false);



					$categorias.empty();

					$categorias_url.empty();

					$post_autor.empty();

					if(data.status!='error'){



						// CATEGORIAS URL

						if( typeof data.categorias_url!='undefined' ){

							for (var i = 0; i < data.categorias_url.length; i++) {

								var cat = data.categorias_url[i];

								$categorias_url.append('<option value="'+cat.id+'">'+cat.name+'</option>');

							}



						}



						// CATEGORIAS

						if( typeof data.categorias!='undefined' ){

							for (var i = 0; i < data.categorias.length; i++) {

								var cat      = data.categorias[i];

								var disabled = 'disabled';

								// SI ESTA CHECKEADO

								if( $('#_dsh_blog_clone_post_enable').is(':checked') )

									disabled = '';



								$categorias.append('<input '+disabled+' class="dsh_js_clone_input" type="checkbox" value="'+cat.id+'" name="_dsh_blog_clone_post_cats[]" />'+cat.name+'<br>');



								if( typeof cat.children=='object' && cat.children.length>0 ){

									for (var c = 0; c < cat.children.length; c++) {

										var child = cat.children[c];

										$categorias.append('<input '+disabled+' class="dsh_js_clone_input css-child-category" type="checkbox" value="'+child.id+'" name="_dsh_blog_clone_post_cats[]" />'+child.name+'<br>');

									}

								}

							}

						}



						// AUTOR

						if( typeof data.users!='undefined' ){

							for (var i = 0; i < data.users.length; i++) {

								var user = data.users[i];

								$post_autor.append('<option value="'+user.id+'">'+user.name+'</option>');

							}



						}



					}

					else{

						alert(data.msg);

					}

				}

				var dshGetData = function(url, datos, call_function ){

					$.post(url, datos, function(data){

						call_function(data);

					},'json').fail(function(){

						var data = {status:'error', msg:'Error en el servidor.'};

						call_function(data);

					});

				}



				$('#_dsh_blog_clone_post_enable').change(function(){

					if($(this).is(':checked')){

						$('.dsh_js_clone_input').prop('disabled', false);

					}

					else{

						$('.dsh_js_clone_input').prop('disabled', true);

					}

				});



				$('#_dsh_blog_clone_post_to').change(function(){

					if( $(this).val()!='' ){

						$('.dsh_js_clone_input').prop('disabled', true);

						$categorias.empty();

						$categorias_url.empty();

						$post_autor.empty();



						var datos = {

							'_dsh_blog_clone_post_to' : $('#_dsh_blog_clone_post_to').val(),

							'action' : 'dashboard_static_html_get_category_site',

						};

						dshGetData(ajaxurl, datos, dshLoadSelectorCategories);

					}

				});

				$('#_dsh_blog_clone_post_to').trigger('change');

			});

		</script>



		<?php

	}

}