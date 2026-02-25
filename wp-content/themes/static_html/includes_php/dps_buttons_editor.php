<?php 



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

		$plugin_array['dps_button_related'] 			= get_template_directory_uri() .'/includes/js/dps_related_admin_editor.js';

		// $plugin_array['dps_gallery']        			= get_template_directory_uri() .'/shortcode/js/dps_gallery.js';

		$plugin_array['dps_button_external_link'] 		= get_template_directory_uri() .'/shortcode/js/dps_external_link_admin_editor.js';

		// $plugin_array['dps_button_cita'] 		        = get_template_directory_uri() .'/shortcode/js/dps_cita_admin_editor.js';

	    return $plugin_array;

	}

}



if(!function_exists('dps_register_mce_buttons_functions')){

	// registramos los botones

	function dps_register_mce_buttons_functions( $buttons ) {

	    array_push( $buttons, 'dps_button_related' );

	    // array_push( $buttons, 'dps_gallery' );

	    // array_push( $buttons, 'dps_button_external_link' );

	    // array_push( $buttons, 'dps_button_cita' );

	    return $buttons;

	}

}

//**************************************************************************************



//**************************************************************************************
// ADD SHORTCODE_ATTS
if(!function_exists('dps_related_content_post')){
	function dps_related_content_post( $atts ) {

		$data_index_post = array();

		// ATRIBUTOS
		$atts = shortcode_atts(
			['ids'=>''],
			$atts,
			'dps_related_post'
		);

		$html      = '';
		$site_url  = site_url();
		$image_url = dpsDsh_getImageUrl();
		$ids       = $atts['ids'];

		if( !empty($ids) ){
			$ids = explode(',', $ids);
			if(is_array($ids) || is_numeric($ids)){

				if (is_numeric($ids)) {
					$ids[]= $ids;
				}

				$count_posts = count($ids);
				foreach ($ids as $key => $value) {
					$args      = [];
					$args['p'] = $value;
					$query     = new WP_Query( $args );
					wp_reset_query();


					if( $query!=false && isset($query->post) && is_object($query->post) ){

						$value_post    = $query->post;
						$id            = $value_post->ID;
						$segment_url   = dashboard_static_html_create_url_output_format($value_post);
						$imagen_post   = '';
						$image_html    = '';
						$post_title    = get_the_title($value_post);//SANITIZA EL TITULO
						// $post_title = wptexturize($post_title);
						// $post_title = convert_chars( $post_title );
						$post_title    = str_replace(array('$'), array('&#36;'), $post_title );
						$fecha         = get_the_date( 'd/m/Y H:i' );
						

						//****************************************************************************
						//ASIGNAMOS LA IMAGEN
						$imageID           = get_post_thumbnail_id( $id );
						if( !empty($imageID) ){
							$imagen_post = wp_get_attachment_image_src( $imageID, 'medium' ); // Sustituir por thumbnail, medium, large o full
							if( is_array($imagen_post) && $imagen_post[0]!=false ){
								$imagen_post = dashboard_static_html_replace_url_multimedia($imagen_post[0], $site_url, $image_url);
								$imagen_post = $image_url.$imagen_post;
								// $image_html  = '<img src="'.$imagen_post.'" alt="Imagen post" style="width:94px; height:94px;">';
							}
					        
						}
						//****************************************************************************

						$data_index_post[] = array(
							"url"         => $segment_url,
							"imagen_src"  => $imagen_post,
							"titulo"      => $post_title,
							"fecha"       => $fecha,
						);
						
				    }
				}

			}

		}

		$datos64_posts = base64_encode(json_encode($data_index_post));

		$skeleton = '<div class="the-box">
						<div class="the-box__header | all:my-end-16">
						<div class="skeleton-rect" style="width: 150px; min-height: 16px;"></div>
						</div>

						<div class="the-box__body">
						<article class="the-box__card | main-card" data-orientation="lateral" >
						<div class="main-card__media">
							<div class="skeleton-rect" style="width: 128px; min-height: 68px;"></div>
						</div>

						<h2 class="main-card__title">
							<div class="skeleton-rect" style="width: 350px; min-height: 16px; margin-bottom: 5px;"></div>
							<div class="skeleton-rect" style="width: 300px; min-height: 16px; margin-bottom: 5px;"></div>
							<div class="skeleton-rect" style="width: 200px; min-height: 16px; margin-bottom: 5px;"></div>
						</h2>
						</article>
						</div>
					</div>';


		$html = '<div class="js_inline_content_lee_tambien" data-posts="'.$datos64_posts.'">'.$skeleton.'</div>';

		return $html;
	}
	add_shortcode( 'dps_related_post', 'dps_related_content_post' );
}
//**************************************************************************************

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



				$html = '<div class="swiper the-content-gallery js-single-gallery common:margin-bottom-15 common:margin-top-15">

                    <div class="the-content-gallery__wrapper swiper-wrapper">';



				foreach ($url_image as $key => $value) {



					$html .= '<div class="the-content-gallery__item swiper-slide">

		                        <a href="#" class="the-content-gallery__permalink">

		                          <img src="'.$value.'" class="the-content-gallery__image" />

		                        </a>

		                      </div>';

				    

				}



                $html .= '</div>

		                    <div class="the-content-gallery__button the-content-gallery__button--prev swiper-button-prev fa-solid fa-angle-left"></div>

		                    <div class="the-content-gallery__button the-content-gallery__button--next swiper-button-next fa-solid fa-angle-right"></div>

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



		$html = '<blockquote>

                      <p >

                        '.$contenido.'

                      </p>

                      <cite>'.$autor.'</cite>

                  </blockquote>';

		





		return $html;

	}

	add_shortcode( 'dps_cita_admin', 'dps_create_cita_admin' );

}







