<?php 
	//include __DIR__."/../../_includes/multisite_config_server.php";
    include __DIR__."/../../wp-load.php";
	include __DIR__."/../../_includes/OpenGraph.php";


	// if(!isset($_GET["probando"])){
	// 	return;
	// }

	$folder_og_tags_cache = __DIR__."/og_tags_data_cache/";

	// REAL TIME
	current_real_time();


    // INIT FUNCTION
    function current_real_time(){

    	global $wpdb, $_folder_real_time;
		$modeloRealTime      = new modeloRealTime();
		$modeloRealTimeItems = new modeloRealTimeItems();

	    if ( !is_plugin_active('rtb_real_time/rtb_real_time.php') )
	        exit('El plugin "rtb_real_time" no esta instalado/activado.');

		$site_url           = site_url();
		$home_url           = "";
		$image_url          = "";
		$url_assets         = [];
		$url_replace_assets = [];
		if(empty($home_url))
			$home_url = $site_url;

		if( empty($image_url) )
			$image_url = $home_url;


		$url_assets[]         = $site_url;
		$url_replace_assets[] = $image_url;

		$arg_query                     = [];
		$arg_query['real_time_status'] = 1;
		$real_time                     = $modeloRealTime->all($arg_query);
		// var_dump($real_time);
		if($real_time!=false && is_array($real_time) ){
			foreach ($real_time as $key => $value) {
				
				$name_json               = $value['real_time_key'].'.json';
				$json_real_time          = [];
				$json_real_time['key']   = stripslashes_deep($value['real_time_key']);
				$json_real_time['title'] = stripslashes_deep($value['real_time_title']);
				$json_real_time['date']  = (string)$value['real_time_date_fecha'];
				$json_real_time['hour']  = (string)$value['real_time_date_hora'];
				$json_real_time['items'] = [];

				$real_time_items = $modeloRealTimeItems->all($value['idrt']);
				if($real_time_items!=false && is_array($real_time_items) ){
					$items_tmp = [];
					foreach ($real_time_items as $key_item => $value_item) {

						$content = $value_item['real_time_item_content'];

						$content = stripslashes_deep($content);

						$content = html_entity_decode($content);
						
						$content = apply_filters('the_content', $content);

						
						if( is_array($url_assets) && count($url_assets)>0 ){
							if( is_array($url_replace_assets) && count($url_replace_assets)>0 ){
	            				$content = str_replace($url_assets, $url_replace_assets, $content );
							}
						}

						$content = url_to_card_html($content);

						
						$items_tmp[] = [
							'title'   => stripslashes_deep($value_item['real_time_item_title']),
							'content' => $content,
							'url'     => (string)$value_item['real_time_item_url'],
							'source'  => (string)stripslashes_deep($value_item['real_time_item_source']),
							'date'    => (string)$value_item['real_time_item_date_event_f'],
							'hour'    => (string)$value_item['real_time_item_time_event_f'],
						];
					}

					//LO VAMOS A USAR DESDE EL FRONT PARA SABER SI ACTUALIZAMOS EL CONTENIDO O NO
					$json_real_time['total'] = strlen(json_encode($items_tmp));

					// AGREGAMOS LOS ITEMS
					$json_real_time['items'] = $items_tmp;

				}


				//var_dump($json_real_time);

				// CREAMOS EL ARCHIVO JSON
				var_dump($_folder_real_time.'/'.$name_json);
				@file_put_contents($_folder_real_time.'/'.$name_json, json_encode($json_real_time, true));
			}
		}


    }
    // ./FIN FUNCTION


	function url_to_card_html($content){

		global $folder_og_tags_cache;
		
		// Crear un objeto DOMDocument
		$dom = new DOMDocument();
		@$dom->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));

		// Crear un objeto DOMXPath
		$xpath = new DOMXPath($dom);

		// Consulta XPath para obtener todos los enlaces que no son descendientes de iframe o blockquote
		$enlaces = $xpath->query('//a[not(ancestor::iframe) and not(ancestor::blockquote) and not(ancestor::div) and not(ancestor::table) and not(ancestor::figure)]');

		// Recorrer y reemplazar los enlaces
		foreach ($enlaces as $enlace) {
			$enlaceText = $enlace->nodeValue;
			$enlaceHref = $enlace->getAttribute('href');

			$cardHTML = "";

			$parsed_url = parse_url($enlaceHref);

			if ($parsed_url !== false) {
				// Obtenemos el path de la URL
				$path = $parsed_url['host'].$parsed_url['path'];

				$path = str_replace("www.","",$path);

				// Dividimos el path en partes usando '/'
				$path_parts = explode('/', trim($path, '/'));

				// El último elemento del array es el nombre de archivo
				$filename = array_pop($path_parts).".json";

				// El resto del path se convierte en la estructura de directorios
				$folder_cache_og_file_folder = $folder_og_tags_cache.implode('/', $path_parts);

				if( !is_dir($folder_cache_og_file_folder) ){
					wp_mkdir_p($folder_cache_og_file_folder);
					@chmod($folder_cache_og_file_folder, 0755);
				}

				$cache_file_path = $folder_cache_og_file_folder."/".$filename;

				$data_enlace = null;
				
				if(!file_exists($cache_file_path)){
					$graph_data = OpenGraph::fetch($enlaceHref);
					if($graph_data){

						$data_enlace = array(
							"url"         => $enlaceHref,
							"titulo"      => $graph_data->title,
							"descripcion" => $graph_data->description,
							"imagen_src"  => $graph_data->image,
						);

						file_put_contents($cache_file_path,json_encode($data_enlace,JSON_PRETTY_PRINT));

					}
				}
				else{
					$data_enlace = json_decode(file_get_contents($cache_file_path),true);

					//LO GUARDAMOS SOLO PARA QUE SE ACTUALIZE LA FECHA DE ACTUALIZACION DEL ARCHIVO
					//ESTO PORQUE A FUTURO SE CREARA UN SCRIPT QUE LIMPIARA LOS ARCHIVOS DE CACHE MUY VIEJOS
					//(CUANDO SE DESACTIVE EL CORRESPONDIENTE MINUTO A MINUTO POR EJ. )
					file_put_contents($cache_file_path,json_encode($data_enlace,JSON_PRETTY_PRINT));
				}


				if($data_enlace){
					// Crear la tarjeta HTML
					$cardHTML = card_html_template($data_enlace);

					// echo htmlentities($cardHTML);
					// echo "<br/><br/>";

				}


			}

			if($cardHTML){
				// Reemplazar el enlace por la tarjeta HTML
				$newNode = $dom->createDocumentFragment();
				$newNode->appendXML($cardHTML);
				$enlace->parentNode->replaceChild($newNode, $enlace);

			}

		}

		// Obtener el HTML modificado
		$bodyContent = '';
		$bodyNode = $dom->getElementsByTagName('body')->item(0);
		if ($bodyNode) {
			foreach ($bodyNode->childNodes as $node) {
				$bodyContent .= $dom->saveHTML($node);
			}
		}

		// Imprimir el HTML modificado
		//echo $bodyContent;

		libxml_clear_errors();
		$dom = null;
		unset($dom);
		$xpath = null;
		unset($xpath);

		return $bodyContent;
	}

	function card_html_template($data){
		$html      = '';

        ob_start();

		?>

			<figure class="minuto-a-minuto-box-description-item">

				<?php if($data["imagen_src"]): ?>

					<a href="<?=$data["url"];?>" target="_blank" class="minuto-a-minuto-box-description-item__media">
						<img 
							src="<?=$data["imagen_src"];?>" 
							alt="<?=esc_attr($data['titulo']); ?>" 
							class="minuto-a-minuto-box-description-item__image"
							loading="lazy" 
						/>
					</a>

				<?php endif; ?>


				<figcaption class="minuto-a-minuto-box-description-item__caption">
					<strong class="minuto-a-minuto-box-description-item__title">
						<a href="<?=$data["url"];?>" target="_blank" class="minuto-a-minuto-box-description-item__permalink u-dots-3"><?=$data["titulo"];?></a>
					</strong>

					<div class="minuto-a-minuto-box-description-item__text">
						<p>
							<a href="<?=$data["url"];?>" target="_blank" class="u-dots-3" style="text-decoration: none;color: inherit;">
								<?=$data["descripcion"];?>
							</a>
						</p>
					</div>
				</figcaption>
			</figure>

		<?php

        $html = ob_get_contents();
        ob_end_clean();
        return $html;
	}