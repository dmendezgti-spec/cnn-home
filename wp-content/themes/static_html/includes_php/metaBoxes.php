<?php 



/**

 * 

 */

class metaBoxesTheme

{

	

	function __construct()

	{

	}



	public function init($current_post_type, $post ){

		//POST TYPE EN LOS QUE ESTA HABILITADO
		if (function_exists('dpsDsh_getPostTypes')) {
			$post_type = dpsDsh_getPostTypes();
		}
		else{
			$post_type = array('post');
		}

		//SI NO TIENE UNA URL DE VIDEO NO MUESTRA EL BOX

		$_video_principal_rudo = get_post_meta( $post->ID, '_video_principal_rudo', true );

		if(empty($_video_principal_rudo))

			return;



		// BOX URL IFRAME (SITIO ANTIGUO)

		add_meta_box(

		    'url_iframe_old_site_box',      					// Unique ID

		    esc_html__( 'URL Iframe', 'URL Iframe' ),		// TITLE

		    [ $this, 'boxUrlIframeOldSite'],   			// CALLBACK FUNCTION

		    $post_type,         								// ADMIN PAGE (OR POST TYPE)

		    'side',         									// CONTEXT

		    'low'         										// PRIORITY

		);

	}

	



	// HTML DEL BOX CATEGORIA URL

	public function boxUrlIframeOldSite($object, $box){

		$_video_principal_rudo = get_post_meta( $object->ID, '_video_principal_rudo', true );

		?>

		

	  	<p>

	    	<label for="smashing-post-class"><?php _e( "Url Iframe", 'Url Iframe' ); ?></label>

	    	<br />

	    	<input type="url" value="<?php echo $_video_principal_rudo; ?>" name="_video_principal_rudo" id="_video_principal_rudo" style="width: 100%;">

	    </p>

	    <p>

	    	Url de video utilizada en el sitio antiguo. Este video se mostrará en lugar de la imagen en el single.

	    	<br>

	    	Si quitas la url, ya no podras volver a agregarla

	    </p>

		

	    <?php

	}



}

		



