<?php 

add_action('wp_ajax_dps_related_post_table_list', 'ajax_dps_related_post_table_list');

if( !function_exists('ajax_dps_related_post_table_list') ){
	function ajax_dps_related_post_table_list(){
		global $wpdb;
		$json        = array();
		$post_return = [];
		$page        = 1;
		$search      = '';
		if( isset($_REQUEST['search']) && !empty($_REQUEST['search']) && strlen($_REQUEST['search'])<=255 ){
			$search = trim($_REQUEST['search']);
		}

		$args                = [];
		$args['s']           = $search;
		$args['post_type']   = 'post';
		$args['post_status'] = 'publish';
		$query               = new WP_Query( $args );
		if( $query!=false && isset($query->posts)){
			foreach ($query->posts as $post) {
				$thumb         = get_the_post_thumbnail($post->ID, 'thumbnail');
				$post_return[] = [
					'id'    => $post->ID,
					'title' => $post->post_title,
					'thumb' => $thumb,
					'date'  => $post->post_date
			    ];
			}
		}

		$json           = [];
		$json["status"] = 'ok';
		$json["msg"]    = '';
		$json["posts"]  = $post_return;
		wp_send_json($json);
	}
}

//**************************************************************************************
/**
 *  AGREGAMOS BOTON CITE
 *  AGREGAMOS BOTON EXTERNAL LINK
 */
if(!function_exists('rtb_custom_mce_buttons_functions')){
	function rtb_custom_mce_buttons_functions() {
	    // Check if WYSIWYG is enabled
	    if ( get_user_option( 'rich_editing' ) == 'true' ) {
	        add_filter( 'mce_buttons', 'dps_register_mce_buttons_functions' );
	        add_filter( 'mce_external_plugins', 'dps_functions_post_content_js' );
	    }
	}
	add_action('admin_head', 'rtb_custom_mce_buttons_functions');
}


if(!function_exists('dps_functions_post_content_js')){
	// agregamos los script js para cada boton
	function dps_functions_post_content_js( $plugin_array ) {
		$plugin_array['dps_button_related'] 			= URI_THEME .'/shortcode/js/dps_related_admin_editor.js';
		$plugin_array['dps_gallery']        			= URI_THEME .'/shortcode/js/dps_gallery.js';
		$plugin_array['dps_button_external_link'] 		= URI_THEME .'/shortcode/js/dps_external_link_admin_editor.js';
		$plugin_array['dps_button_cita'] 		        = URI_THEME .'/shortcode/js/dps_cita_admin_editor.js';
	    return $plugin_array;
	}
}

if(!function_exists('dps_register_mce_buttons_functions')){
	// registramos los botones
	function dps_register_mce_buttons_functions( $buttons ) {
	    array_push( $buttons, 'dps_button_related' );
	    array_push( $buttons, 'dps_gallery' );
	    // array_push( $buttons, 'dps_button_external_link' );
	    array_push( $buttons, 'dps_button_cita' );
	    return $buttons;
	}
}
//**************************************************************************************


//**************************************************************************************
// ADD SHORTCODE_ATTS
if(!function_exists('dps_related_content_post')){
	function dps_related_content_post( $atts ) {

		// ATRIBUTOS
		$atts = shortcode_atts(
			['ids'=>''],
			$atts,
			'dps_related_post'
		);

		$html      = '';
		$site_url  = site_url();
		$image_url = get_option('dashboard_static_html_url_image', '');
		$ids       = $atts['ids'];
		$item_html = '';
		$html_code_tmp  = array();
		if( !empty($ids) ){
			$ids = explode(',', $ids);
			if(is_array($ids)){
				foreach ($ids as $key => $value) {
					$args      = [];
					$args['p'] = $value;
					$query     = new WP_Query( $args );
					wp_reset_query();
					if( $query!=false && isset($query->post) && is_object($query->post) ){
						$value_post                          = $query->post;
						$id                                  = $value_post->ID;
						$post_title                          = $value_post->post_title;//SANITIZA EL TITULO
						$segment_url                         = get_permalink($value_post);
						$imagen_post                         = '';
						$image_html                          = '';
						$fecha_post                          = get_the_date('D d M Y', $id);
						$fecha_post_attr                     = get_the_date('Y-m-d', $id);
						
						$post_title                          = wptexturize($post_title);
						$post_title                          = convert_chars( $post_title );
						$post_title                          = str_replace(array('$'), array('&#36;'), $post_title );
						
						$cat                                 = category_child(get_the_category());;
						$cat_name                            = '';
						if(isset($cat['nombre']))
							$cat_name = $cat['nombre'];

						//****************************************************************************
						//ASIGNAMOS LA IMAGEN POR DEFECTO
						$imageID           = get_post_thumbnail_id( $id );
						if( !empty($imageID) ){
							if (count($ids) == 1) 
								$imagen_post = wp_get_attachment_image_src( $imageID, 'large' ); // Sustituir por thumbnail, medium, large o full	
							else
								$imagen_post = wp_get_attachment_image_src( $imageID, 'medium' ); // Sustituir por thumbnail, medium, large o full
							if( is_array($imagen_post) && $imagen_post[0]!=false )
								$imagen_post = $imagen_post[0];
							else
					        	$imagen_post = IMG_DEFAULT;
						}
						//****************************************************************************

						$html_code_tmp[] = array(
												'post_imagen' 			=>  $imagen_post,
												'post_link' 				=>  $segment_url,
												'post_title' 				=>  $post_title,
												'post_date' 				=>  $fecha_post,
												'post_cat'          =>  $cat_name
											);
				    }
				}

				if(is_array($html_code_tmp) && count($html_code_tmp)> 0 ){

					$html = '<div class="_row main-single-text-cards common:margin-bottom-45 common:margin-top-45">';

					foreach ($html_code_tmp as $key => $value) {

						$fix_one_post = '';
						if (count($html_code_tmp) == 1) {
							$fix_one_post = 'alt-article-card--lateral';
						}
						
						$html .= '<figure class="_col-md-'. 12/count($html_code_tmp).' main-single-text-cards__item alt-article-card '.$fix_one_post.'">
			                      <div class="alt-article-card__wrapper">
			                        
			                        <a href="'.$value['post_link'].'" class="alt-article-card__media">
			                          <img src="'.$value['post_imagen'].'" alt="'.$value['post_title'].'" class="alt-article-card__image" />
			                        </a>
			                      </div>

			                      <figcaption class="alt-article-card__caption">
			                        <strong class="alt-article-card__title">
			                          <a href="'.$value['post_link'].'" class="alt-article-card__permalink u-dots-4">
			                            '.$value['post_title'].'
			                          </a>
			                        </strong>
			                      </figcaption>
			                    </figure>';
					}

			        $html .='</div>';
				}
			}
		}

		return $html;
	}
	add_shortcode( 'dps_related_post', 'dps_related_content_post' );
}


if(!function_exists('dps_create_gallery')){
	function dps_create_gallery( $atts, $content=false ) {

		// ATRIBUTOS
		$atts = shortcode_atts(
			['image'=>''],
			$atts,
			'dps_gallery'
		);

		$html      = '';
		$site_url  = site_url();
		$image_url = get_option('dashboard_static_html_url_image', '');
		$url_image      = $atts['image'];
		$item_html = '';
		$title_gallery = '';
		if(!empty($content)){
			$title_gallery = wptexturize($content);
			$title_gallery = convert_chars( $title_gallery );
			$title_gallery = str_replace(array('$'), array('&#36;'), $title_gallery );
			$title_gallery = '<div class="the-single-widget__header">'.$title_gallery.'</div>';
		}

		if( !empty($url_image) ){
			$url_image 			= explode(',', $url_image);
			$html_code_tmp  = array();
			$html_code 		= '';
			if(is_array($url_image)){

				$html = '<div class="main-single-header__wrapper">
                <div class="main-single__gallery main-single-gallery common:margin-bottom-35">
                  <a href="#" class="main-single-gallery__permalink js-show-gallery" data-gallery-items=\'[';

				foreach ($url_image as $key => $value) {

					$html .= '{"src":"'.$value.'","thumb":"'.$value.'"}';
					
					if ($key+1 < count($url_image)) {
						$html .= ',';
					}
				    
				}

                $html .= ']\'>
				            <img src="'.$url_image[0].'" class="main-single-gallery__image" />
				          </a>
				          <div class="main-single-gallery__overlay">
				            <i class="main-single-gallery__icon fa-solid fa-images" aria-hidden="true"></i>
				            <span class="main-single-gallery__label">Ver galería</span>
				          </div>
				        </div>';

			}


		}

		return $html;
	}
	add_shortcode( 'dps_gallery', 'dps_create_gallery' );
}


if(!function_exists('dps_create_external_link')){
	function dps_create_external_link( $atts ) {

		// ATRIBUTOS
		$atts = shortcode_atts(
			['url'=>'', 'title'=>'', 'title_red'=>''],
			$atts,
			'dsh_external_link'
		);

		$html      = '';

		$title_red    		= $atts['title_red'];
		$title    		    = $atts['title'];
		$url    			= $atts['url'];

		$html_code_tmp[] = array(
								'post_link' 		=>  $url,
								'post_title_red'    =>  $title_red,
								'post_title' 		=>  $title,
							);

		if(is_array($html_code_tmp) && count($html_code_tmp)>0 ){
			$html_code = json_encode($html_code_tmp, true);

			$html = "<div 
                        class='js_post_external_link'
                        data-external='".$html_code."'>
                    </div>";
		}


		return $html;
	}
	add_shortcode( 'dps_external_link', 'dps_create_external_link' );
}

if(!function_exists('dps_create_cita_admin')){
	function dps_create_cita_admin( $atts ) {

		// ATRIBUTOS
		$atts = shortcode_atts(
			['contenido'=>'', 'autor'=>''],
			$atts,
			'dsh_external_link'
		);

		$html      = '';

		$contenido    		= $atts['contenido'];
		$autor    		    = $atts['autor'];


		$html = '<blockquote class="main-single-text__quote main-single-text-quote">
                    <div class="main-single-text-quote__wrapper">
                      <i class="rel-icon-quote main-single-text-quote__icon" aria-hidden="true"></i>

                      <p class="main-single-text-quote__body">
                        '.$contenido.'
                      </p>

                      <span class="main-single-text-quote__by">'.$autor.'</span>
                    </div>
                  </blockquote>';
		


		return $html;
	}
	add_shortcode( 'dps_cita_admin', 'dps_create_cita_admin' );
}

//**************************************************************************************