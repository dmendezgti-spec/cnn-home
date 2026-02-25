<?php 


function mytheme_only_allow_logged_in_rest_access( $access ) {
	if( ! is_user_logged_in() || ! current_user_can( 'edit_others_posts' ) ) {
		return new WP_Error( 'rest_cannot_access', __( 'Only authenticated users can access the REST API.', 'disable-json-api' ), array( 'status' => rest_authorization_required_code() ) );
	}
	return $access;
}
add_filter( 'rest_authentication_errors', 'mytheme_only_allow_logged_in_rest_access' );



if (!is_admin()) {
	if(!wp_doing_cron()){

		// default URL format
		if (preg_match('/author=([0-9]*)/i', $_SERVER['QUERY_STRING'])) die();

		add_filter('redirect_canonical', 'shapeSpace_check_enum', 10, 2);
		
		function shapeSpace_check_enum($redirect, $request) {
			// permalink URL format
			if (preg_match('/\?author=([0-9]*)(\/*)/i', $request)) die();
			else return $redirect;
		}
	}

}

