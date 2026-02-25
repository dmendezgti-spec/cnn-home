<?php 
if(!function_exists('dps_dsh_is_active_amp_plugin')){
	function dps_dsh_is_active_amp_plugin(){
		return is_plugin_active('amp/amp.php');
	}
}

function dps_dsh_hide_amp_plugin_action() {
	?>
	<style>
		/*status amp en editar post*/
		#misc-publishing-actions .misc-pub-section.misc-amp-status,
		/*menu amp*/
		#adminmenu #toplevel_page_amp-options,
		/*sub menu amp en menu apariencia*/
		#adminmenu #menu-appearance .wp-submenu-wrap li a[href="customize.php?url&autofocus[panel]=amp_panel"]{
			display: none !important;
		}
	</style>
	<?php
}

if(!function_exists('dps_dsh_load_includes_internal_amp')){
	function dps_dsh_load_includes_internal_amp(){
		

		if(dps_dsh_is_active_amp_plugin() || defined('AMP__VERSION')) {
			add_action( 'admin_enqueue_scripts', 'dps_dsh_hide_amp_plugin_action' );
		   	return false;
		}

		define( 'AMP__VERSION', '0.4.2' );

		// ***************************************************************************************
		// AMP INCLUIDO EN EL PLUGIN
		require_once( DASHBOARD_STATIC_HTML . '/amp/utils/class-amp-dom-utils.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/utils/class-amp-html-utils.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/utils/class-amp-string-utils.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/utils/class-amp-wp-utils.php' );

		require_once( DASHBOARD_STATIC_HTML . '/amp/class-amp-content.php' );

		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-style-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-blacklist-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-tag-and-attribute-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-img-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-video-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-iframe-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-audio-sanitizer.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/sanitizers/class-amp-playbuzz-sanitizer.php' );

		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-twitter-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-youtube-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-dailymotion-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-vimeo-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-soundcloud-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-gallery-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-instagram-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-vine-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-facebook-embed.php' );
		require_once( DASHBOARD_STATIC_HTML . '/amp/embeds/class-amp-pinterest-embed.php' );
		// ***************************************************************************************
		return true;
	}
}


if(!function_exists('dps_dsh_convert_content_to_amp_external')){
	function dps_dsh_convert_content_to_amp_external($post, $extra_html=''){

		$post_content = apply_filters('the_content', $post->post_content);

		if(!empty($extra_html))
			$post_content = $extra_html.'<br>'.$post_content;

		$AMP_Allowed_Tags_Generated = new AMP_Allowed_Tags_Generated;
		$amp_content                = new AMP_Content($post_content, amp_get_content_embed_handlers($post), amp_get_content_sanitizers($post), ['content_max_width'=>340] );
		$scripts_tags               = $AMP_Allowed_Tags_Generated->get_extension_specs();
		$post_content_amp           = $amp_content->get_amp_content();
		$post_scripts_amp           = $amp_content->get_amp_scripts();

		if($post_content_amp===null || empty($post_content_amp) ) 
			$post_content_amp = '';
		
		$scripts_amp      = '';
		if( is_array($post_scripts_amp) && count($post_scripts_amp)>0 ){

			// RECORRE LOS SCRIPT PERMITIDOS YA SIGNA EL SRC PERTENECIENTE A LA LIBRERIA QUE SE ESTA USANDO
			foreach ( $post_scripts_amp as $key => $value) {
				if( isset($scripts_tags[ $key ]) ){
					$data = $scripts_tags[ $key ];
					$src  = sprintf(
						'https://cdn.ampproject.org/v0/%s-%s.js',
						$key,
						end( $data['version'] )
					);
					$scripts_amp.='<script async custom-element="'.$key.'" src="'.$src.'"></script> ';
				}
			}
			
		} 


		// $AMP_Allowed_Tags_Generated = new AMP_Allowed_Tags_Generated;
		// $AMP_Content_Sanitizer      = new AMP_Content_Sanitizer();
		// $result                     = $AMP_Content_Sanitizer->sanitize($post_content, amp_get_content_sanitizers());
		// $scripts                    =  $AMP_Allowed_Tags_Generated->get_extension_specs();


		// $scripts_amp      = '';
		// $post_content_amp = '';
		// if(!empty($result) && is_array($result) && isset($result[0]) ) 
		// 	$post_content_amp = $result[0];

		// if(!empty($result) && is_array($result) && isset($result[1]) && is_array($result[1]) ){
		// 	foreach ( $result[1] as $key => $value) {
		// 		if( isset($scripts[ $key ]) ){
		// 			$data = $scripts[ $key ];
		// 			$src  = sprintf(
		// 				'https://cdn.ampproject.org/v0/%s-%s.js',
		// 				$key,
		// 				end( $data['version'] )
		// 			);
		// 			$scripts_amp.='<script async custom-element="'.$key.'" src="'.$src.'"></script> ';
		// 		}
		// 	}
		// } 
		

		return array('scripts'=>$scripts_amp, 'content'=>$post_content_amp);

	}
}

if(!function_exists('dps_dsh_convert_content_to_amp_internal')){
	function dps_dsh_convert_content_to_amp_internal($post, $extra_html=''){

		$post_content = $post->post_content;

		if(!empty($extra_html))
			$post_content = $extra_html.'<br>'.$post_content;

		
        $amp_content = new AMP_Content( $post_content,
			apply_filters( 'amp_content_embed_handlers', array(
				'AMP_Twitter_Embed_Handler'     => array(),
				'AMP_YouTube_Embed_Handler'     => array(),
				'AMP_DailyMotion_Embed_Handler' => array(),
				'AMP_Vimeo_Embed_Handler'       => array(),
				'AMP_SoundCloud_Embed_Handler'  => array(),
				'AMP_Instagram_Embed_Handler'   => array(),
				'AMP_Vine_Embed_Handler'        => array(),
				'AMP_Facebook_Embed_Handler'    => array(),
				'AMP_Pinterest_Embed_Handler'   => array(),
				'AMP_Gallery_Embed_Handler'     => array(),
			), $post ),
			apply_filters( 'amp_content_sanitizers', array(
				'AMP_Style_Sanitizer'        => array(),
				'AMP_Blacklist_Sanitizer' => array(),
				'AMP_Img_Sanitizer'          => array(),
				'AMP_Video_Sanitizer'        => array(),
				'AMP_Audio_Sanitizer'        => array(),
				'AMP_Playbuzz_Sanitizer'     => array(),
				'AMP_Iframe_Sanitizer'       => array(
					'add_placeholder' => true,
			 	),
			 	'AMP_Tag_And_Attribute_Sanitizer' => array(),
			), $post ),
			array('content_max_width'=>340)
		);

		$post_content_amp = $amp_content->get_amp_content();
		$post_scripts_amp = $amp_content->get_amp_scripts();
		if($post_content_amp===null) 
			$post_content_amp = '';
		
		// QUITAMOS DEL CONTENIDO AMP ETIQUETAS SCRIPTS NO PERMITIDAS
		$post_content_amp = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $post_content_amp);
		$scripts_amp      = '';
		if($post_scripts_amp!==null && is_array($post_scripts_amp)){
			foreach ($post_scripts_amp as $key => $value) {
				$scripts_amp.='<script async custom-element="'.$key.'" src="'.$value.'"></script> ';
			}
		}

		return array('scripts'=>$scripts_amp, 'content'=>$post_content_amp);

	}
}