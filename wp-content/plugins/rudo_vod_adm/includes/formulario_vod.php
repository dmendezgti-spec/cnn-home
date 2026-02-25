<?php

class Formulario_Vod {

	//se agrega el formulario html
	function print_formulario_vod($folders=array(), $data=array(), $action='ingresar'){
		$video_data=array();
		$video_data["title"]		='';
		$video_data["description"]	='';
		$video_data["id_carpeta"]	='';
		$video_data["key_video"]	='';
		$form_name					='formVodWP';
		$title_form					='Nuevo VOD';
		if( is_array($data) and count($data)>0 and $action=='editar' ){
			$video_data["title"]		=$data["video"]["titulo"];
			$video_data["description"]	=$data["video"]["descripcion"];
			$video_data["id_carpeta"]	=$data["video"]["categoria"]["id"];
			$video_data["key_video"]	=$data["video"]["key"];
			$form_name					='formVodWPEdit';
			$title_form					='Editar VOD';
		}

		?>

    	<div class="wrap">
	        <div id="icon-users" class="icon32"><br/></div>
	        <h3><?php echo $title_form; ?></h3>

			<?php if($action!='modal'): ?>
			<div id="col-container">
		       	<div id="col-left">
		    <?php endif; ?>

					<div class="rudo_progress_content" style="display:none;">
						<label></label>
						<div id="rudo-progressbar" ></div>
					</div>


		       		<div class="cargandoIcon text-center">
		       		</div>

			        <div class="form-wrap">
				        <form action="" method="post" id="<?php echo $form_name; ?>" enctype="multipart/form-data">

				        	<div class="form-group form-field">
				        		<label for="rudo_title_vod">Título *</label>
				        		<input type="text" class="form-control" name="title" id="rudo_title_vod" value="<?php echo $video_data['title'] ?>" maxlength="200" required>
				        	</div>

				        	<div class="form-group form-field">
				        		<label for="rudo_folder_vod">Carpeta *</label>
				        		<select name="cats" id="rudo_folder_vod" required>
				        			<option value="">Seleccione Carpeta</option>
				        			<?php
				        				if(is_array($folders) and count($folders)>0):
					        				foreach ($folders as $value):
					        					$selected='';
					        					if(!empty($video_data["id_carpeta"]) and $value["id"]==$video_data["id_carpeta"] )
					        						$selected='selected';

					        					printf( '<option value="%1$s" '.$selected.'>%2$s</option>',
										            esc_attr( $value["id"] ),
										            esc_html( $value["nombre"] )
										        );
					        				endforeach;
					        			endif;
				        			?>
				        		</select>
				        	</div>
							
							<!-- SOLO VALIDO SI ES UN NUEVO VIDEO -->
							<?php if($action=='ingresar' or $action=='modal'): ?>
	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkYT">
	                            		<input type="radio" name="plataforma" id="rudo_checkYT" value="url_yt">
	                            		Video de Youtube
	                            	</label>
	                            </div>
	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkUrlDownYT">
	                            		<input type="radio" name="plataforma" id="rudo_checkUrlDownYT" value="yt">
	                            		Descargar desde Youtube
	                            	</label>
	                            </div>

	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkUrlDownTW">
	                            		<input type="radio" name="plataforma" id="rudo_checkUrlDownTW" value="tw">
	                            		Descargar desde Twitter
	                            	</label>
	                            </div>
	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkUrlDownFB">
	                            		<input type="radio" name="plataforma" id="rudo_checkUrlDownFB" value="fb">
	                            		Descargar desde Facebook
	                            	</label>
	                            </div>

	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkUrlDown">
	                            		<input type="radio" name="plataforma" id="rudo_checkUrlDown" value="url">
	                            		Descargar desde Url
	                            	</label>
	                            </div>

	                            <div class="radio radio-primary">
	                            	<label for="rudo_checkVodUp">
	                            		<input type="radio" name="plataforma" id="rudo_checkVodUp" value="up_file" checked>
	                            		Subir Archivo
	                            	</label>
	                            </div>

								<div class="form-group form-field">
					        		<label for="rudo_type_file">Tipo de Archivo</label>
					        		<select name="type" id="rudo_type_file" required>
					        			<option value="v">Video</option>
					        			<option value="a">Audio</option>
					        		</select>
					        	</div>

					        	<div class="form-group form-field">
					        		<label for="rudo_file_vod">Archivo *</label>
					        		<input type="file" class="form-control" name="file_name" id="rudo_file_vod" accept="" required>
					        	</div>

					        <?php endif; ?>
							<!-- .-FIN SOLO VALIDO SI ES UN NUEVO VIDEO -->


				        	<div class="form-group form-field">
				        		<label for="rudo_image_vod">Imagen</label>
				        		<input type="file" class="form-control" name="image" id="rudo_image_vod" accept=".png, .jpeg, .jpg">
				        	</div>

							
							<!-- SOLO VALIDO SI ES UN NUEVO VIDEO -->
							<?php if($action=='ingresar' or $action=='modal'): ?>

					        	<!-- EN CASO DE SELECCIONAR URL DE YOUTUBE -->
					        	<div class="form-group form-field dual-form-field" style="display:none;">
									<label>URL Youtube *</label>
									<div class="input-group" data-autoclose="true">
		                                <input type="text" maxlength="250" name="url_file_yt" id="rudo_urlYoutube" class="form-control" placeholder="https://www.youtube.com/watch?v=ypVxH15-HRM" >
		                                <span class="input-group-btn">
		                                	<button type="button" class="btn btn-primary rudo_btn_import_yt" data-toggle="tooltip" data-placement="top" title="Cargar datos de Youtube">
		                                		<i class="fa fa-cloud-download"></i>
	                                		</button>
	                                	</span>
		                            </div>
		                        </div>

								<!-- EN CASO DE SELECCIONAR URL DIRECTA -->
		                        <div class="form-group form-field" style="display:none;">
	                                <label>URL Directa *</label>
	                                <input type="text" maxlength="250" name="url_file" id="rudo_urlDown" class="form-control" placeholder="https://example.com/video.mp4" >
	                            </div>

								<!-- EN CASO DE SELECCIONAR URL TWITTER O FACEBOOK -->
	                            <div class="form-group form-field dual-form-field" style="display:none;">
	                                <label>URL *</label>
	                                <div class="input-group" data-autoclose="true">
	                                    <input type="text" maxlength="250" name="url_file_tw_fb" id="rudo_urlTwFb" class="form-control" placeholder="" >
	                                    <span class="input-group-btn">
	                                        <button type="button" class="btn btn-primary rudo_btn_import_twfb" data-toggle="tooltip" data-placement="top" title="Cargar información">
	                                            <i class="fa fa-cloud-download"></i>
	                                        </button>
	                                    </span>
	                                </div>
	                                <em>El video debe ser publico</em>
	                            </div>

					        	<!-- ==================== -->
				                <!-- tags -->
				                <label for="mySingleField">Tags</label> <em>(para agregar el tag, presione "Enter")</em>
				                <input type="hidden" name="tags" id="mySingleField" value="" >
				                <ul id="myTags">
				                </ul>
							<?php endif; ?>
							<!-- .-FIN SOLO VALIDO SI ES UN NUEVO VIDEO -->


				        	<div class="form-group form-field">
				        		<label for="rudo_description_vod">Descripción</label>
				        		<textarea name="description" id="rudo_description_vod" cols="30" rows="10"><?php echo strip_tags($video_data['description']) ?></textarea>
				        	</div>
				        	<input type="hidden" class="" name="action" id="action" value="rudo_upload_vod">
				        	<input type="hidden" class="" name="token_upload" id="token_upload" value="">
				        	<input type="hidden" class="" name="key_video" id="key_video" value="<?php echo $video_data['key_video']; ?>">

				        	<?php @submit_button('Guardar') ?>
				        	<!-- <button id="submit" type="button" class="button button-primary">Guardar</button> -->
				        </form>
			        </div>

			<?php if($action!='modal'): ?>
		        </div>
	        </div>
	    	<?php endif; ?>

	        <br/>
	    </div>

	    <script id="cargando-template" type="text/x-handlebars-template">
		  <div class="text-center" ><i class="fa fa-circle-o-notch fa-spin fa-3x"></i></div>
		</script>

		<script id="alert-template" type="text/x-handlebars-template">
		  <div id="message" class="updated {{tipo}}">
		  	<p>{{msj}}</p>
		  </div>
		</script>

		<?php
	}
}
