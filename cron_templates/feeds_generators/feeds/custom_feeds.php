<?php

$categories_feeds_folder = $feeds_folder.'/category';
//$categories_feeds_folder = $feeds_folder.'/2023/04/25/category';
if( !is_dir($categories_feeds_folder) ){
    wp_mkdir_p($categories_feeds_folder);
    @chmod($categories_feeds_folder, 0755);
}


$categories_data = get_field('_feed_categories', 'option');

if(!is_array($categories_data) || count($categories_data)==0)
    return;

$categories_slugs = array();

foreach($categories_data as $category_acf_data){

    $category = get_term_by('id',$category_acf_data["_category_id"],'category');

    $count_posts = 0;

    $post_status = array();

    $post_status[] = "publish";

    if($category){

        //CONSULTA
        $args = array(
            'posts_per_page' => 20,
            'post_type'      => ['post'],
            'post_status'    => $post_status,
            'offset'         => 0,
            'orderby'        => 'post_date',
            'order'          => 'DESC',
            'cat'            => $category->term_id,
            // 'date_query' => array(
            //     'year'  => 2023,
            //     'month' => 4,
            //     'day'   => 25,
            // )

        );	
        $posts = new WP_Query( $args );
    
        // INICIAMOS CARGA DE CONTENIDO
        ob_start();
        // header('Content-Type: ' . feed_content_type('rss2') . '; charset=' . get_option('blog_charset'), true);
        echo '<?xml version="1.0" encoding="'.get_option('blog_charset').'"?'.'>';
        ?>
        <rss version="2.0"
            xmlns:content="http://purl.org/rss/1.0/modules/content/"
            xmlns:wfw="http://wellformedweb.org/CommentAPI/"
            xmlns:dc="http://purl.org/dc/elements/1.1/"
            xmlns:atom="http://www.w3.org/2005/Atom"
            xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"
            xmlns:slash="http://purl.org/rss/1.0/modules/slash/"
            xmlns:media="http://search.yahoo.com/mrss/" 
            <?php do_action( 'rss2_ns' ); ?>
        >
            <channel>
                <title>El Dinamo</title>
                <atom:link href="{{feed_front_url}}" rel="self" type="application/rss+xml" />
                <link><?php echo $home_url; ?></link>
                <description><?php bloginfo_rss("description") ?></description>
                <lastBuildDate><?php echo mysql2date('D, d M Y H:i:s +0000', get_lastpostmodified('GMT'), false); ?></lastBuildDate>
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
                        $post_url    = dashboard_static_html_create_url_output_format($posts->post);
                        $post_url    = $home_url.$post_url;
                        $autor_post  = get_the_author_meta('display_name', $posts->post->post_author);

                        $post_content = get_the_content_feed('rss2');
                        if(strtolower($site_url)!=strtolower($image_url) ){	            				
                            $post_content = str_replace($site_url.'/wp-content/uploads', $image_url, $post_content );
                        }
                    ?>

                    <item>

                        <title><?php the_title_rss() ?></title>
                        <link><?php echo $post_url; ?></link>
                        <pubDate><?php echo mysql2date('D, d M Y H:i:s +0000', get_post_time('Y-m-d H:i:s', true), false); ?></pubDate>
                        <dc:creator><![CDATA[<?php echo $autor_post; ?>]]></dc:creator>
                        <?php the_category_rss('rss2') ?>
                        <guid isPermaLink="false"><?php echo $post_url; ?></guid>
                        <?php if ($imageID = get_post_thumbnail_id(get_the_ID())): ?>
                            <?php 

                                $type = get_post_mime_type($imageID);

                                $attachment_postdata = get_post( $imageID );

                                $image_description = $attachment_postdata->post_content != "" ? $attachment_postdata->post_content : get_the_title_rss();

                                $image_description = ucfirst($image_description);

                            ?>
                            <media:description type="html">
                                <![CDATA[<?=$image_description;?>]]>
                            </media:description>

                            <?php if ($thumb = wp_get_attachment_image_src($imageID, 'thumbnail')): ?>
                                <?php

                                    $has_thumnail = false;

                                    if(isset($thumb[0])){
                                        $url = $thumb[0];

                                        if(strtolower($site_url)!=strtolower($image_url) ){	            				
                                            $url = str_replace(array($site_url.'/wp-content/uploads','/wp-content/uploads'), $image_url, $url );
                                        }

                                        $width_attr = $thumb[1];
                                        $height_attr = $thumb[2];

                                        $has_thumnail = true;
                                    }

                                ?>

                                <?php if($has_thumnail): ?>
                                    <media:thumbnail url="<?=$url;?>" width="<?=$width_attr;?>" height="<?=$height_attr;?>"/>
                                <?php endif; ?>

                            <?php endif;?>
								
                            <?php if ($full = wp_get_attachment_image_src($imageID, 'full')): ?>
                                <?php

                                    $has_thumnail = false;

                                    if(isset($full[0])){
                                        $url = $full[0];

                                        if(strtolower($site_url)!=strtolower($image_url) ){	            				
                                            $url = str_replace($site_url.'/wp-content/uploads', $image_url, $url );
                                        }

                                        $width_attr = $full[1];
                                        $height_attr = $full[2];

                                        $has_thumnail = true;
                                    }

                                ?>

                                <?php if($has_thumnail): ?>
                                    <media:content type="<?php echo $type ?>" url="<?php echo $url ?>"/>
                                <?php endif; ?>

                            <?php endif;?>

                        <?php endif; ?>
                        <?php if (get_option('rss_use_excerpt')) : ?>
                            <description><![CDATA[<?php the_excerpt_rss(); ?>]]></description>
                        <?php else : ?>
                            <description><![CDATA[<?php the_excerpt_rss(); ?>]]></description>
                            <?php if ( strlen( $post_content ) > 0 ) : ?>
                                <content:encoded><![CDATA[<?php echo rss_noiframe($post_content); ?>]]></content:encoded>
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
            
            wp_reset_postdata();

            $filename = $category->slug.".xml";

            $file_path      = $categories_feeds_folder."/".$filename;
            $feed_front_url = $home_url.str_replace($folder_out,"",$categories_feeds_folder)."/".$filename;

            $salida = str_replace(array("https://media-front","http://media-front"),"//media-front",$salida);
            $salida = str_replace("//media-front","https://media-front",$salida);

            $salida = str_replace(array("https://media","http://media"),"//media",$salida);
            $salida = str_replace("//media","https://media",$salida);
            
            $salida = str_replace("{{feed_front_url}}",$feed_front_url,$salida);

            @file_put_contents($file_path, $salida);

            $all_feeds_urls_data[] = array(
                "name" => $category->name,
                "url"  => $feed_front_url
            );
    
    }
}

