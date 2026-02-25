<?php 

// INICIAMOS CARGA DE CONTENIDO
ob_start();
echo '<?xml version="1.0" encoding="'.get_option('blog_charset').'"?'.'>';
?>
<rss version="2.0"
	xmlns:media="https://search.yahoo.com/mrss/"
	xmlns:content="http://purl.org/rss/1.0/modules/content/"
	xmlns:wfw="http://wellformedweb.org/CommentAPI/"
	xmlns:dc="http://purl.org/dc/elements/1.1/"
	xmlns:atom="http://www.w3.org/2005/Atom"
	xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
	xmlns:slash="http://purl.org/rss/1.0/modules/slash/" 
	<?php do_action( 'rss2_ns' ); ?>
>
	<channel>
		<title>El Dinamo</title>
		<atom:link href="{{feed_front_url}}" rel="self" type="application/rss+xml" />
		<link><?php echo $home_url; ?></link>
		<description><?php bloginfo_rss("description") ?></description>
		<lastBuildDate><?php
			$date = get_lastpostmodified( 'GMT' );
			echo $date ? mysql2date( 'r', $date, false ) : date( 'r' );
		?></lastBuildDate>
		<language><?php bloginfo_rss( 'language' ); ?></language>
		<sy:updatePeriod><?php
			$duration = 'hourly';
			echo apply_filters( 'rss_update_period', $duration );
		?></sy:updatePeriod>
		<sy:updateFrequency><?php
			$frequency = '1';
			echo apply_filters( 'rss_update_frequency', $frequency );
		?></sy:updateFrequency>
		
		<?php do_action( 'rss2_head'); ?>


		<?php while( $posts->have_posts()) : $posts->the_post(); ?>
			<?php 

				$id          = get_the_ID();
				$post_slug   = $posts->post->post_name;

				// URL
				$post_url    = dashboard_static_html_create_url_output_format($posts->post);
				$post_url    = $home_url.$post_url;
				$autor_post  = get_the_author_meta('display_name', $posts->post->post_author);

				// RECUPERA IMAGEN
				$thumbID              = get_post_thumbnail_id( $id );
				$imagen_post          = wp_get_attachment_image_src( $thumbID, 'large' ); // Sustituir por thumbnail, medium, large o full
				$imagen_post_url      = '';
				$imagen_mime_post_url = '';
				$imagen_credit        = '';
				if($imagen_post==false){
					$imagen_post = wp_get_attachment_image_src( $thumbID, 'thumbnail' ); // Sustituir por thumbnail, medium, large o full
				}
				if( $imagen_post!=false ){
					$imagen_mime_post_url = get_post_mime_type( $thumbID );
					$imagen_credit        = get_post_field('post_content', $thumbID);
					$imagen_post          = wp_make_link_relative($imagen_post[0]);

					if(strtolower($site_url)!=strtolower($image_url) )
						$imagen_post = str_replace('/wp-content/uploads', '', $imagen_post );
					
					$imagen_post_url = $image_url.$imagen_post;
				}

				$post_content = get_the_content_feed('rss2');
				if(strtolower($site_url)!=strtolower($image_url) ){	            				
					$post_content = str_replace($site_url.'/wp-content/uploads', $image_url, $post_content );
				}


				// // EJEMPLO PARA ELIMINAR ELEMENTOS DEL CONTENT DE WORDPRESS CON DOMDOCUMENT (XML)
				// if(!empty($post_content)){
				// 	// QUITAMOS ELEMENTOS QUE NO SON NECESARIOS DEL CONTENIDO
				// 	$libxml_previous_state = libxml_use_internal_errors( true );
				// 	$post_content_dom      = new DOMDocument;
				// 	$result_post_content   = $post_content_dom->loadHTML( '<!DOCTYPE html><html><head><meta http-equiv="content-type" content="text/html; charset=utf-8"></head><body>' . $post_content . '</body></html>' );
				// 	$domNodeList           = $post_content_dom->getElementsByTagname('div'); 
				// 	$domElemsToRemove      = array(); 

				// 	foreach ( $domNodeList as $domElement ) { 
				// 		if($domElement->getAttribute('class')=='relationed-box'){
				// 	  		$domElemsToRemove[] = $domElement; 
				// 		}
				// 	} 
				// 	if(count($domElemsToRemove)>0 ){
				// 		foreach( $domElemsToRemove as $domElement ){ 
				// 		  	$domElement->parentNode->removeChild($domElement); 
				// 		} 
				// 	}
				// 	$out_tmp           = '';
				// 	$body_post_content = $post_content_dom->getElementsByTagName( 'body' )->item( 0 );

				// 	foreach ( $body_post_content->childNodes as $node ) {
				// 		$out_tmp .= $post_content_dom->saveXML( $node );
				// 	}
				// 	libxml_clear_errors();
				// 	$post_content = $out_tmp;
				// }

			?>
			<item>
				<title><?php the_title_rss() ?></title>
				<link><?php echo $post_url; ?></link>
				<pubDate><?php echo mysql2date('D, d M Y H:i:s +0000', get_post_time('Y-m-d H:i:s', true), false); ?></pubDate>
				<dc:modified><?php echo mysql2date('D, d M Y H:i:s +0000', get_post_modified_time('Y-m-d H:i:s', true), false); ?></dc:modified>
				<?php if(!empty($imagen_post_url)): ?>
					<media:content url="<?php echo $imagen_post_url; ?>" type="<?php echo $imagen_mime_post_url; ?>" medium="image">
						<?php if(!empty($imagen_credit)): ?>
							<media:credit><?php echo $imagen_credit; ?></media:credit>
						<?php endif; ?>
					</media:content>
				<?php endif; ?>
				<guid isPermaLink="false"><?php echo $post_url; ?></guid>
				<?php if (get_option('rss_use_excerpt')) : ?>
					<description><![CDATA[<?php the_excerpt_rss(); ?>]]></description>
				<?php else : ?>
					<description><![CDATA[<?php the_excerpt_rss(); ?>]]></description>
					<?php if ( strlen( $post_content ) > 0 ) : ?>
						<content:encoded><![CDATA[<?php echo $post_content; ?>]]></content:encoded>
					<?php else : ?>
						<content:encoded><![CDATA[<?php the_excerpt_rss(); ?>]]></content:encoded>
					<?php endif; ?>
				<?php endif; ?>

				<?php //rss_enclosure(); ?>
				<?php do_action( 'rss2_item' ); ?>
			</item>
		<?php endwhile; ?>
	</channel>
</rss>

<?php 
    // OBTENEMOS CONTENIDO Y LIMPIAMOS
    $salida = ob_get_contents();
    ob_end_clean(); 

    $filename = "msn.xml";

    $file_path      = $feeds_folder."/".$filename;
    $feed_front_url = $feeds_front_folder."/".$filename;

	$salida = str_replace("{{feed_front_url}}",$feed_front_url,$salida);

    @file_put_contents($file_path, $salida);

	$all_feeds_urls_data[] = array(
		"name" => $filename,
		"url"  => $feed_front_url
	);
