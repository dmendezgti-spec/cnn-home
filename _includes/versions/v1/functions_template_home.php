<?php

/**
* TEMPLATE AGRICULTURA HOME
*/
class templateBlogHome
{
    function __construct()
    {
    }

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS HOME HTML BOX
    // *******************************************************************************************************
    // *******************************************************************************************************

    function home_video_signals($home_signals=[],$device=''){

        $html      = '';
        ob_start();
        ?>
  
          <?php if($device=='desktop' && count($home_signals)>0 ): ?>

            <section class="main-hero-section | u-bg-darken u-overflow-hidden u-full-width | all:padding-block-start-24 all:padding-block-end-24">
                <div class="main-hero-section__container banner-container | u-container">
                    <div class="main-hero-section__content">
                        <div class="main-hero-section__menu main-hero-section-menu | u-text-uppercase | all:margin-block-end-16">

                            <?php foreach($home_signals["datos_signal"] as $key => $value): ?>

                                <?php if(false && $key==0): ?>

                                    <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark main-hero-section-menu-mark js_signal_button" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                        <span class="main-hero-section-menu-mark__wrapper">
                                            <?=$value["titulo"];?>
                                            <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="23" style="--width: 1.4375rem;" />
                                        </span>

                                        <?php if($value["subtitulo"]): ?>
                                            <small class="main-hero-section-menu__subtitle">
                                                <?=$value["subtitulo"];?>
                                            </small>
                                        <?php endif; ?>
                                    </a>

                                <?php else: ?>

                                    <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_signal_button" style="--direction:column;" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                        <?=$value["titulo"];?>
                                        <?php if($value["subtitulo"]): ?>
                                            <small class="main-hero-section-menu__subtitle">
                                                <?=$value["subtitulo"];?>
                                            </small>
                                        <?php endif; ?>
                                    </a>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                        <div class="main-hero-section__media | all:margin-block-end-20">
                            <?=$home_signals["datos_signal"][0]["iframe"];?>
                        </div>

                        <div id="programacion_today"></div>

                    </div>

                    <aside class="main-hero-section__sidebar">
                        <div class="u-the-banner | u-hide-in-mobile">
                          <div
                            class="rtb_slot" 
                            data-adunit="Middle"
                            data-slot="/267164699/latina/Middle"
                            <!--#if expr="$is_home" -->
                            data-section="portada"
                            <!--#else -->
                            data-section="tvenvivo"
                            <!--#endif -->
                            data-tipo="portada"
                            data-refresh="true"
                            data-dimensions="[300, 250]"
                            data-sizemapping="mappingbox"
                          ></div>
                        </div>
                    </aside>
                </div>
            </section>

            <!--#if expr="$post_id = 4179" -->
              <!-- en vivo page -->

              <div class="main__block main-block | u-full-width u-bg-darken | all:padding-block-start-16 all:padding-block-end-40">
                <div class="main-block__container | u-container">
                  <h1 class="main-block__title | all:margin-block-end-16">TV EN VIVO</h1>

                  <p class="main-block__text | u-text-center">
                    Disfruta de la tv en vivo gratis del canal 2 de toda la vida (ex Frecuencia Latina). Revisa la programación y no te pierdas de nuestras noticias de hoy, programas, novelas y series favoritas.
                  </p>
                </div>
              </div>

            <!--#endif -->
    
          <?php elseif($device=='mobile' && count($home_signals)>0 ): ?>
            
            <section class="main-hero-section | u-bg-darken u-overflow-hidden u-full-width | all:padding-block-start-24 all:padding-block-end-24">
                <div class="main-hero-section__container banner-container | u-container">
                    <div class="main-hero-section__content">
                        <div class="main-hero-section__menu main-hero-section-menu | u-text-uppercase | all:margin-block-end-16">

                            <?php foreach($home_signals["datos_signal"] as $key => $value): ?>

                                <?php if(false && $key==0): ?>

                                    <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark main-hero-section-menu-mark js_signal_button" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                        <span class="main-hero-section-menu-mark__wrapper">
                                            <?=$value["titulo"];?>
                                            <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="23" style="--width: 1.4375rem;" />
                                        </span>

                                        <?php if($value["subtitulo"]): ?>
                                            <small class="main-hero-section-menu__subtitle">
                                                <?=$value["subtitulo"];?>
                                            </small>
                                        <?php endif; ?>
                                    </a>

                                <?php else: ?>

                                    <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_signal_button" style="--direction:column;" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                        <?=$value["titulo"];?>
                                        <?php if($value["subtitulo"]): ?>
                                            <small class="main-hero-section-menu__subtitle">
                                                <?=$value["subtitulo"];?>
                                            </small>
                                        <?php endif; ?>
                                    </a>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </div>

                        <!--#set var="show_leaders_ads" value="0" -->
                        <!--#if expr="$is_home_page" -->
                          <!--#set var="show_leaders_ads" value="1" -->
                        <!--#elif expr="$post_id = 4179" -->
                          <!-- en vivo page -->
                          <!--#set var="leaders_section" value="tvenvivo" -->
                          <!--#set var="show_leaders_ads" value="1" -->
                        <!--#endif -->

                        <!--#if expr="$show_leaders_ads = 1" -->
                          <div class="u-the-banner u-negative-margin | mobile:margin-block-end-16 mobile:margin-block-start-16">
                            <div
                              class="rtb_slot" 
                              data-adunit="Leader1"
                              data-slot="/267164699/latina/Leader1"
                              data-section="<!--#echo encoding='none' var='leaders_section' default='portada' -->"
                              data-tipo="portada"
                              data-refresh="true"
                              data-dimensions="[[320, 100], [320, 50], [300, 100]]"
                              data-sizemapping="mappingmbl"
                            ></div>
                          </div>
                        <!--#endif -->
                        <div class="main-hero-section__media | all:margin-block-end-20">
                            <?=$home_signals["datos_signal"][0]["iframe"];?>
                        </div>
                        <!--#if expr="$show_leaders_ads = 1" -->
                          <div class="u-the-banner u-negative-margin | mobile:margin-block-end-16 mobile:margin-block-start-16">
                            <div
                              class="rtb_slot" 
                              data-adunit="Leader2"
                              data-slot="/267164699/latina/Leader2"
                              data-section="<!--#echo encoding='none' var='leaders_section' default='portada' -->"
                              data-tipo="portada"
                              data-refresh="true"
                              data-dimensions="[[320, 100], [320, 50], [300, 100]]"
                              data-sizemapping="mappingmbl"
                            ></div>
                          </div>
                        <!--#endif -->

                        <div id="programacion_today"></div>

                    </div>
                </div>
            </section>

            <!--#if expr="$post_id = 4179" -->
              <!-- en vivo page -->

              <div class="main__block main-block | u-full-width u-bg-darken | all:padding-block-start-16 all:padding-block-end-40">
                <div class="main-block__container | u-container">
                  <h1 class="main-block__title | all:margin-block-end-16">TV EN VIVO</h1>

                  <p class="main-block__text | u-text-center">
                    Disfruta de la tv en vivo gratis del canal 2 de toda la vida (ex Frecuencia Latina). Revisa la programación y no te pierdas de nuestras noticias de hoy, programas, novelas y series favoritas.
                  </p>
                </div>
              </div>

            <!--#endif -->

          <?php
          endif;
  
          $html = ob_get_contents();
          ob_end_clean();
          return $html;
  
    }

    function home_video_signals_full($home_signals=[],$device=''){

        $html      = '';
        ob_start();
        ?>
  
          <?php if($device=='desktop' && count($home_signals)>0 ): ?>

            <section class="main-hero-section main-hero-section--full-width | u-bg-darken u-overflow-hidden u-full-width | all:padding-block-start-24 all:padding-block-end-24">
              <div class="main-hero-section__container banner-container | u-container">

                <div class="main-hero-section__content">
                  <div class="main-hero-section__menu main-hero-section-menu main-hero-section-menu--smaller | u-text-uppercase | all:margin-block-end-16">


                    <?php foreach($home_signals["datos_signal"] as $key => $value): ?>

                        <?php if(false && $key==0): ?>

                            <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark main-hero-section-menu-mark js_signal_button" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                <span class="main-hero-section-menu-mark__wrapper">
                                    <?=$value["titulo"];?>
                                    <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="23" style="--width: 1.4375rem;" />
                                </span>

                                <?php if($value["subtitulo"]): ?>
                                    <small class="main-hero-section-menu__subtitle">
                                        <?=$value["subtitulo"];?>
                                    </small>
                                <?php endif; ?>
                            </a>

                        <?php else: ?>

                            <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_signal_button" style="--direction:column;" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                <?=$value["titulo"];?>
                                <?php if($value["subtitulo"]): ?>
                                    <small class="main-hero-section-menu__subtitle">
                                        <?=$value["subtitulo"];?>
                                    </small>
                                <?php endif; ?>
                            </a>

                        <?php endif; ?>

                    <?php endforeach; ?>

                  </div>

                  <div
                    class="main-hero-section__media main-hero-section__media--pub | all:margin-block-end-8">

                    <div class="main-hero-section__bg"><?=$home_signals["script_full_player"];?></div>

                    <?=$home_signals["datos_signal"][0]["iframe"];?>
                  </div>

                  <div id="programacion_today"></div>
                  
                </div>
              </div>
            </section>

            <!--#if expr="$post_id = 4179" -->
              <!-- en vivo page -->

              <div class="main__block main-block | u-full-width u-bg-darken | all:padding-block-start-16 all:padding-block-end-40">
                <div class="main-block__container | u-container">
                  <h1 class="main-block__title | all:margin-block-end-16">TV EN VIVO</h1>

                  <p class="main-block__text | u-text-center">
                    Disfruta de la tv en vivo gratis del canal 2 de toda la vida (ex Frecuencia Latina). Revisa la programación y no te pierdas de nuestras noticias de hoy, programas, novelas y series favoritas.
                  </p>
                </div>
              </div>

            <!--#endif -->
    
          <?php elseif($device=='mobile' && count($home_signals)>0 ): ?>
            
            <section class="main-hero-section main-hero-section--full-width | u-bg-darken u-overflow-hidden u-full-width | all:padding-block-start-24 all:padding-block-end-24">
              <div class="main-hero-section__container banner-container | u-container">

                <div class="main-hero-section__content">
                  <div class="main-hero-section__menu main-hero-section-menu main-hero-section-menu--smaller | u-text-uppercase | all:margin-block-end-16">


                    <?php foreach($home_signals["datos_signal"] as $key => $value): ?>

                        <?php if(false && $key==0): ?>

                            <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark main-hero-section-menu-mark js_signal_button" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                <span class="main-hero-section-menu-mark__wrapper">
                                    <?=$value["titulo"];?>
                                    <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="23" style="--width: 1.4375rem;" />
                                </span>

                                <?php if($value["subtitulo"]): ?>
                                    <small class="main-hero-section-menu__subtitle">
                                        <?=$value["subtitulo"];?>
                                    </small>
                                <?php endif; ?>
                            </a>

                        <?php else: ?>

                            <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_signal_button" style="--direction:column;" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                                <?=$value["titulo"];?>
                                <?php if($value["subtitulo"]): ?>
                                    <small class="main-hero-section-menu__subtitle">
                                        <?=$value["subtitulo"];?>
                                    </small>
                                <?php endif; ?>
                            </a>

                        <?php endif; ?>

                    <?php endforeach; ?>

                  </div>

                  <!--#set var="show_leaders_ads" value="0" -->
                  <!--#if expr="$is_home_page" -->
                      <!--#set var="show_leaders_ads" value="1" -->
                  <!--#elif expr="$post_id = 4179" -->
                    <!-- en vivo page -->
                    <!--#set var="leaders_section" value="tvenvivo" -->
                    <!--#set var="show_leaders_ads" value="1" -->
                  <!--#endif -->

                  <!--#if expr="$show_leaders_ads = 1" -->
                    <div class="u-the-banner u-negative-margin | mobile:margin-block-end-16 mobile:margin-block-start-16">
                      <div
                        class="rtb_slot" 
                        data-adunit="Leader1"
                        data-slot="/267164699/latina/Leader1"
                        data-section="<!--#echo encoding='none' var='leaders_section' default='portada' -->"
                        data-tipo="portada"
                        data-refresh="true"
                        data-dimensions="[[320, 100], [320, 50], [300, 100]]"
                        data-sizemapping="mappingmbl"
                      ></div>
                    </div>
                  <!--#endif -->

                  <div class="main-hero-section__media main-hero-section__media--pub | all:margin-block-end-8">

                    <!-- <div class="main-hero-section__bg"><?=$home_signals["script_full_player"];?></div> -->

                    <?=$home_signals["datos_signal"][0]["iframe"];?>
                  </div>

                  <!--#if expr="$show_leaders_ads = 1" -->
                    <div class="u-the-banner u-negative-margin | mobile:margin-block-end-16 mobile:margin-block-start-16">
                      <div
                        class="rtb_slot" 
                        data-adunit="Leader2"
                        data-slot="/267164699/latina/Leader2"
                        data-section="<!--#echo encoding='none' var='leaders_section' default='portada' -->"
                        data-tipo="portada"
                        data-refresh="true"
                        data-dimensions="[[320, 100], [320, 50], [300, 100]]"
                        data-sizemapping="mappingmbl"
                      ></div>
                    </div>
                  <!--#endif -->

                  <div id="programacion_today"></div>
                  
                </div>
              </div>
            </section>

            <!--#if expr="$post_id = 4179" -->
              <!-- en vivo page -->

              <div class="main__block main-block | u-full-width u-bg-darken | all:padding-block-start-16 all:padding-block-end-40">
                <div class="main-block__container | u-container">
                  <h1 class="main-block__title | all:margin-block-end-16">TV EN VIVO</h1>

                  <p class="main-block__text | u-text-center">
                    Disfruta de la tv en vivo gratis del canal 2 de toda la vida (ex Frecuencia Latina). Revisa la programación y no te pierdas de nuestras noticias de hoy, programas, novelas y series favoritas.
                  </p>
                </div>
              </div>

            <!--#endif -->
          <?php
          endif;
  
          $html = ob_get_contents();
          ob_end_clean();
          return $html;
  
    }

    function bloque_patrocinado($data=[],$device='',$extra=[]){

        $html      = '';
        ob_start();
        ?>
  
        <?php if($device=='desktop' /*&& count($data)>0 */ ): ?>

          <div id="suscribete-a-nuestro-newsletter-aqui" class="main-hero | u-full-width | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"
          style="--clr-bg: <?php echo $extra['color_fondo']; ?>; <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          >
            <div class="main-hero__container">
              <img src="<?php echo $extra['logo']; ?>" class="main-hero__logo | u-img" width="313" height="54" style="--desk-w: 19.5625rem;" />

              <div class="main-hero__caption">
                <strong class="main-hero__title">
                  <a href="<?= $extra["enlace_bloque"]; ?>" class="main-hero__permalink" target="_blank">
                    <?php echo $extra['titulo_bloque']; ?>
                  </a>
                </strong>

                <span class="main-hero__text | mob:my-start-4">
                  <?php echo $extra['subtitulo_bloque']; ?>
                </span>
              </div>
            </div>
          </div>

        <?php elseif($device=='mobile'): ?>

          <div id="suscribete-a-nuestro-newsletter-aqui" class="main-hero | u-full-width | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"
          style="--clr-bg: <?php echo $extra['color_fondo']; ?>; <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          >
            <div class="main-hero__container">
              <img src="<?php echo $extra['logo']; ?>" class="main-hero__logo | u-img" width="313" height="54" style="--mob-w: 3.25rem;" />

              <div class="main-hero__caption">
                <strong class="main-hero__title">
                  <a href="<?= $extra["enlace_bloque"]; ?>" class="main-hero__permalink" target="_blank">
                    <?php echo $extra['titulo_bloque']; ?>
                  </a>
                </strong>

                <span class="main-hero__text | mob:my-start-4">
                  <?php echo $extra['subtitulo_bloque']; ?>
                </span>
              </div>
            </div>
          </div>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;
  
    }

    function bloque_A($data=[],$device='',$extra=[]){

        $html      = '';
        $i_for     = 0;
        // var_dump($data); die();
        ob_start();
        ?>

        <!-- bloque_A -->

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <section id="politica" class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"
            <?php if(!empty($extra['color_fondo'])){ ?>
              style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
            <?php } ?>
          >

            <div class="main-section__container | u-container">

              <?php if ($extra["titulo_patrocinador"] && !$extra["activar_titulo_bloque"]): ?>
                <!-- TITULO PATROCINADOR-->
                <div class="main-hero__container | all:my-end-16">

                  <?php if (!empty($extra["banner_izq"])){ ?>
                    <img src="<?php echo $extra['banner_izq']; ?>" class="main-hero__logo | u-img" width="313" height="54" style="--desk-w: auto; height: 5rem;" />
                  <?php } else { ?>
                    <div></div>
                  <?php } ?>
                  
                  <?php if (!empty($extra["banner_der"])){ ?>
                    <img src="<?php echo $extra['banner_der']; ?>" class="main-hero__logo | u-img | mob:hide" width="313" height="54" style="--desk-w: auto; height: 5rem;" />
                  <?php } else { ?>
                    <div></div>
                  <?php } ?>

                </div>
              <?php endif ?>

              <!-- TITULO -->
              <?php if (!$extra["titulo_patrocinador"] && $extra["activar_titulo_bloque"]): ?>
              <header class="main-section__header | all:my-end-20">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
              <?php endif ?>

              <div class="main-section__body | _row" data-bordered-child style="--gap: 3rem;">

                <?php for($i = $i_for; $i < count($data); $i++){ ?>

                <?php if(!empty($data[$i])) { ?>

                  <?php 
                    if($data[$i]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>

                <article class="main-section__item | _col-x-sm-6 _col-md-3 | main-card" data-orientation="vertical"
                <?php if(!empty($extra['color_letra'])){ ?>
                  style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                <?php } ?>
                >
                  <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media">
                    <picture>
                      <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="309" height="209" class="main-card__image | u-img" style="--mob-aspect: 173/117; --desk-aspect: 309/209; width: 301px; height: 170px; object-fit: cover;">
                    </picture>
                  </a>

                  <div class="main-card__caption">
                    <?php if(!$extra['mostrar_hora']){ ?>
                    <time datetime="" class="main-card__date | align-end | all:-my-start-12"><?php echo $data[$i]['fecha']; ?></time>
                    <?php } ?>

                    <div class="main-card__wrapper">
                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>
                      <?php if($extra['mostrar_hora']){ ?>
                      <div class="main-card__hour | mob:hide"><?php echo $data[$i]['hora']; ?></div>
                      <?php } ?>
                    </div>

                    <h2 class="main-card__title">
                      <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                        <?php echo $data[$i]['titulo']; ?>
                      </a>
                    </h2>

                    <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                      <?php echo $data[$i]['extracto']; ?>
                    </p>

                    <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                      <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                        <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                        <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                      </a>
                    <?php  } else { ?>
                      <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                        <?php echo $data[$i]['autor']; ?>
                      </a>
                    <?php } ?>

                  </div>
                </article>

                <?php } ?>

                  <?php if($i == 1){ ?>
                    <hr class="u-separator | _col-md-12 | desk:hide" />
                  <?php } ?>
                  
                <?php } ?>

              </div>
            </div>
          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section id="politica" class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"
            <?php if(!empty($extra['color_fondo'])){ ?>
              style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
            <?php } ?>
          >

            <div class="main-section__container | u-container">

              <?php if ($extra["titulo_patrocinador"] && !$extra["activar_titulo_bloque"]): ?>
                <!-- TITULO PATROCINADOR-->
                <div class="main-hero__container | all:my-end-16">

                  <?php if (!empty($extra["banner_izq"])){ ?>
                    <img src="<?php echo $extra['banner_izq']; ?>" class="main-hero__logo | u-img" width="313" height="54" style="--desk-w: auto; height: 5rem;" />
                  <?php } else { ?>
                    <div></div>
                  <?php } ?>
                  
                  <?php if (!empty($extra["banner_der"])){ ?>
                    <img src="<?php echo $extra['banner_der']; ?>" class="main-hero__logo | u-img | mob:hide" width="313" height="54" style="--desk-w: auto; height: 5rem;" />
                  <?php } else { ?>
                    <div></div>
                  <?php } ?>

                </div>
              <?php endif ?>

              <!-- TITULO -->
              <?php if (!$extra["titulo_patrocinador"] && $extra["activar_titulo_bloque"]): ?>
              <header class="main-section__header | all:my-end-20">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
              <?php endif ?>

              <div class="main-section__body | _row" data-bordered-child style="--gap: 3rem;">

                <?php for($i = $i_for; $i < count($data); $i++){ ?>

                <?php if(!empty($data[$i])) { ?>

                  <?php 
                    if($data[$i]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>

                  <article class="main-section__item | _col-x-sm-6 _col-md-3 | main-card" data-orientation="vertical"
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media">
                      <picture>
                        <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="309" height="209" class="main-card__image | u-img" style="--mob-aspect: 173/117; --desk-aspect: 309/209; width: 301px; height: 170px; object-fit: cover;">
                      </picture>
                    </a>

                    <div class="main-card__caption">
                      <time datetime="" class="main-card__date | align-end | all:-my-start-12"><?php echo $data[$i]['fecha']; ?></time>

                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                        <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $data[$i]['autor']; ?>
                        </a>
                      <?php } ?>

                    </div>
                  </article>

                <?php } ?>

                  <?php if($i == 1){ ?>
                    <hr class="u-separator | _col-md-12 | desk:hide" />
                  <?php } ?>
                  
                <?php } ?>

              </div>
            </div>
          </section>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function bloque_B($data=[],$device='',$extra=[]){

        global $wpdb, $site_url, $image_url, $search_url;
        $html      = '';

        ob_start();
        ?>

        <!-- bloque_B -->

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <section id="lo-ultimo" 
          class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"
            <?php if(!empty($extra['color_fondo'])){ ?>
              style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
            <?php } ?>
          >

            <div class="main-section__container | u-container">

              <!-- TITULO -->
              <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header | all:my-end-20">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
              <?php endif ?>

              <div class="main-section__body | _row" data-bordered-child style="--gap: 3rem;">
                <?php foreach($data as $key=>$value): ?>

                  <?php 
                    if($value['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>
                
                  <?php if($key < 3 ){ ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-mob-lateral
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <a href="<?php echo $value['url']; ?>" class="main-card__media">
                        <img loading="lazy" src="<?php echo $value['imagen_src']; ?>" alt="<?php echo $value['titulo']; ?>" width="415" height="212" class="main-card__image | u-img " style="--desk-aspect: 415/212; width: 415px; height: 212px; object-fit: cover;" />
                      </a>

                      <div class="main-card__caption">
                        <div class="main-card__wrapper">
                          <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                          <?php if($extra['mostrar_hora']){ ?>
                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                          <?php } ?>
                        </div>

                        <time datetime="" class="main-card__date | mob:-my-start-4 | desk:hide"><?php echo $value['fecha']; ?></time>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                          <?php echo $value['extracto']; ?>
                        </p>

                        <?php  if($value['categoria_slug'] == 'opinion'){ ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                            <img loading="lazy" src="<?php echo $value['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                            <span class="main-card-about__label"><?php echo $value['autor']; ?></span>
                          </a>
                        <?php  } else { ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                            <?php echo $value['autor']; ?>
                          </a>
                        <?php } ?>
                        
                      </div>
                    </article>

                  <?php } else { ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-no-img
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <div class="main-card__caption">
                        <div class="main-card__wrapper">
                          <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                        </div>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                          <?php echo $value['extracto']; ?>
                        </p>

                        <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $value['autor']; ?>
                        </a>
                      </div>
                    </article>

                  <?php } ?>

                  <?php if($key != 2){ ?>
                    <hr class="u-separator | _col-md-12 | mob:-my-4 | desk:hide" />
                  <?php } ?>

                <?php endforeach; ?>
              </div>
            
            </div>

          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section id="lo-ultimo" 
          class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"
            <?php if(!empty($extra['color_fondo'])){ ?>
              style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
            <?php } ?>
          >

            <div class="main-section__container | u-container">

              <!-- TITULO -->
              <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header | all:my-end-20">

               <?php if($extra["titulo_bloque"] == 'Buen Dato') { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                    <svg class="inline-flex | u-img" width="200" height="41" style="--mob-w: 6.9375rem; --desk-w: 12.5rem;">
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                    </svg>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } else { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                  <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                    <?= $extra["titulo_bloque"] ;?>
                  </h2>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } ?>

              </header>
              <?php endif ?>

              <div class="main-section__body | _row" data-bordered-child style="--gap: 3rem;">
                <?php foreach($data as $key=>$value): ?>

                  <?php 
                    if($value['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>
                
                  <?php if($key < 3 ){ ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-mob-lateral
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <a href="<?php echo $value['url']; ?>" class="main-card__media">
                        <img loading="lazy" src="<?php echo $value['imagen_src']; ?>" alt="<?php echo $value['titulo']; ?>" width="157" height="119" class="main-card__image | u-img " style="--mob-aspect: 157/119; width: 157px; height: 119px; object-fit: cover;" />
                      </a>

                      <div class="main-card__caption">
                        <div class="main-card__wrapper">

                          <?php if($value['categoria'] == 'Buen Dato') { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                              <svg class="u-img" width="200" height="41" style="--mob-w: 4rem; --desk-w: 4.5rem;">
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                              </svg>
                            </a>
                          <?php } else { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                          <?php } ?>

                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                        </div>

                        <time datetime="" class="main-card__date | mob:-my-start-4 | desk:hide"><?php echo $value['fecha']; ?></time>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                          <?php echo $value['extracto']; ?>
                        </p>

                        <?php  if($value['categoria_slug'] == 'opinion'){ ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                            <img loading="lazy" src="<?php echo $value['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                            <span class="main-card-about__label"><?php echo $value['autor']; ?></span>
                          </a>
                        <?php  } else { ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                            <?php echo $value['autor']; ?>
                          </a>
                        <?php } ?>

                      </div>
                    </article>

                  <?php } else { ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-no-img
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <div class="main-card__caption">
                        <div class="main-card__wrapper">
                          <?php if($value['categoria'] == 'Buen Dato') { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                              <svg class="u-img" width="200" height="41" style="--mob-w: 4rem; --desk-w: 4.5rem;">
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                              </svg>
                            </a>
                          <?php } else { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                            <!-- <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag the-bag | all:my-end-8" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>" ><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a> -->
                          <?php } ?>
                          <!-- <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a> -->
                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                        </div>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $value['autor']; ?>
                        </a>
                      </div>
                    </article>

                  <?php } ?>

                  <?php if($key != 2){ ?>
                    <hr class="u-separator | _col-md-12 | mob:-my-4 | desk:hide" />
                  <?php } ?>

                <?php endforeach; ?>
              </div>
            
            </div>

          </section>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function bloque_C($data=[],$device='',$extra=[]){

        $html      = '';
        $i_for     = 0;
        // $aux       = 0;
        ob_start();
        ?>

        <!-- bloque_C -->

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <section id="pais" class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"
          <?php if(!empty($extra['color_fondo'])){ ?>
            style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          <?php } ?>
          >

            <div class="main-section__container | u-container">
            
              <!-- TITULO -->
              <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header | all:my-end-20">

                <?php if($extra["titulo_bloque"] == 'Buen Dato') { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                    <svg class="inline-flex | u-img" width="200" height="41" style="--mob-w: 6.9375rem; --desk-w: 12.5rem;">
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                    </svg>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } else { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                  <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                    <?= $extra["titulo_bloque"] ;?>
                  </h2>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } ?>

              </header>
              <?php endif ?>

              <div class="main-section__body highlight-section" data-highlight-section="alt" data-bordered-child>
                <div class="highlight-section__item">

                  <?php 
                    if($data[$i_for]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>

                  <article class="highlight-card" data-size="medium" data-mob-lateral
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__media">
                      <picture>
                        <!-- <source srcset="https://placehold.co/157x119" media="(max-width: 767px)"> -->
                        <img loading="lazy" src="<?php echo $data[$i_for]['imagen_src']; ?>" alt="<?php echo $data[$i_for]['titulo']; ?>" width="725" height="328" class="highlight-card__image | u-aspect-ratio" style="--mob-aspect: 157/119; --desk-aspect: 725/328; width: 725px; height: 328px; object-fit: cover;">
                      </picture>
                    </a>

                    <div class="highlight-card__caption">
                      <div class="highlight-card__info | all:my-start-8 all:my-end-4 | mob:hide">
                        <time datetime="" class="highlight-card__date"><?php echo $data[$i_for]['fecha']; ?></time>
                        <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                          <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                            <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                            <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                          </a>
                        <?php  } else { ?>
                          <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/" class="highlight-card__author"><?php echo $data[$i_for]['autor']; ?></a>
                        <?php } ?>
                      </div>

                      <?php if($data[$i_for]['categoria'] == 'Buen Dato') { ?>

                        <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                          <svg class="u-img" width="200" height="41" style="--mob-w: 2.4375rem; --desk-w: 4.5rem;">
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                          </svg>
                        </a>

                      <?php } else { ?>

                        <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag the-bag | all:my-end-8" data-color="yellow" style="--border-color: <?php echo $data[$i_for]['categoria_color']; ?>" ><?php if($data[$i_for]['categoria'] == 'Espectáculos'){ echo 'Entretención';}else{echo $data[$i_for]['categoria'];} ?></a>

                      <?php } ?>

                      <time datetime="" class="highlight-card__date | mob:-my-start-4 mob:my-end-4 | desk:hide"><?php echo $data[$i_for]['fecha']; ?></time>

                      <h1 class="highlight-card__title | desk:px-32">
                        <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__permalink">
                          <?php echo $data[$i_for]['titulo']; ?>
                        </a>
                      </h1>

                      <p class="highlight-card__excerpt | mob:my-start-8 | desk:my-start-16">
                        <?php echo $data[$i_for]['extracto']; ?>
                      </p>
                    </div>
                  </article>
                  <?php ++$i_for; ?>
                </div>

                <hr class="u-separator | desk:hide">

                <div class="highlight-section__item">
                  <?php for($i = $i_for; $i < count($data); $i++){ ?>

                    <?php 
                      if($data[$i]['categoria_slug'] == 'opinion'){ 
                        $search_frag = '/columnista/';
                      } else {
                        $search_frag = '/author/';
                      }
                    ?>
                    
                  <article class="main-card" data-img="medium" data-mob-text data-mob-lateral
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media">
                      <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="348" height="233" class="main-card__image | u-img" style="--aspect: 348/233; width: 348px; height: 233px; object-fit: cover;">
                    </a>

                    <div class="main-card__caption">

                      <?php if($data[$i]['categoria'] == 'Buen Dato') { ?>

                        <a href="<?php echo $data[$i]['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                          <svg class="u-img" width="200" height="41" style="--mob-w: 2.4375rem; --desk-w: 4.5rem;">
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                          </svg>
                        </a>

                      <?php } else { ?>

                          <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>" ><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <?php } ?>

                      
                      <time datetime="" class="main-card__date | mob:hide"><?php echo $data[$i]['fecha']; ?></time>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | desk:my-start-4 | mob:hide" data-lines="5">
                        <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <small class="main-card__author | mob:hide">
                          <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/">
                            <?php echo $data[$i_for]['autor']; ?>
                          </a>
                        </small>
                      <?php } ?>


                      <time datetime="" class="main-card__date | desk:hide"><?php echo $data[$i]['fecha']; ?></time>
                    </div>
                  </article>

                  <?php if($i < count($data)-1 ){ ?>
                    <hr class="u-separator | all:my-20" />
                  <?php } ?>

                  <?php } ?>

                </div>
              </div>
            </div>
          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section id="lo-ultimo" 
          class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"
            <?php if(!empty($extra['color_fondo'])){ ?>
              style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
            <?php } ?>
          >

            <div class="main-section__container | u-container">

              <!-- TITULO -->
              <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header | all:my-end-20">

               <?php if($extra["titulo_bloque"] == 'Buen Dato') { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                    <svg class="inline-flex | u-img" width="200" height="41" style="--mob-w: 6.9375rem; --desk-w: 12.5rem;">
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                    </svg>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } else { ?>

                  <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                  <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                    <?= $extra["titulo_bloque"] ;?>
                  </h2>
                  <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

                <?php } ?>

              </header>
              <?php endif ?>

              <div class="main-section__body | _row" data-bordered-child style="--gap: 3rem;">
                <?php foreach($data as $key=>$value): ?>

                  <?php 
                    if($value['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>
                
                  <?php if($key < 3 ){ ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-mob-lateral
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <a href="<?php echo $value['url']; ?>" class="main-card__media">
                        <img loading="lazy" src="<?php echo $value['imagen_src']; ?>" alt="<?php echo $value['titulo']; ?>" width="157" height="119" class="main-card__image | u-img " style="--mob-aspect: 157/119; width: 157px; height: 119px; object-fit: cover;" />
                      </a>

                      <div class="main-card__caption">
                        <div class="main-card__wrapper">

                          <?php if($value['categoria'] == 'Buen Dato') { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                              <svg class="u-img" width="200" height="41" style="--mob-w: 4rem; --desk-w: 4.5rem;">
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                              </svg>
                            </a>
                          <?php } else { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                          <?php } ?>

                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                        </div>

                        <time datetime="" class="main-card__date | mob:-my-start-4 | desk:hide"><?php echo $value['fecha']; ?></time>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <p class="main-card__excerpt | u-lines | all:my-start-8" data-lines="5">
                          <?php echo $value['extracto']; ?>
                        </p>

                        <?php  if($value['categoria_slug'] == 'opinion'){ ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                            <img loading="lazy" src="<?php echo $value['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                            <span class="main-card-about__label"><?php echo $value['autor']; ?></span>
                          </a>
                        <?php  } else { ?>
                          <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                            <?php echo $value['autor']; ?>
                          </a>
                        <?php } ?>

                      </div>
                    </article>

                  <?php } else { ?>

                    <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-no-img
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                    >
                      <div class="main-card__caption">
                        <div class="main-card__wrapper">
                          <?php if($value['categoria'] == 'Buen Dato') { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="highlight-card__bag | mob:my-end-8 | desk:my-end-8">
                              <svg class="u-img" width="200" height="41" style="--mob-w: 4rem; --desk-w: 4.5rem;">
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#buen-dato"></use>
                              </svg>
                            </a>
                          <?php } else { ?>
                            <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                            <!-- <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag the-bag | all:my-end-8" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>" ><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a> -->
                          <?php } ?>
                          <!-- <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a> -->
                          <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                        </div>

                        <h2 class="main-card__title">
                          <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                            <?php echo $value['titulo']; ?>
                          </a>
                        </h2>

                        <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $value['autor']; ?>
                        </a>
                      </div>
                    </article>

                  <?php } ?>

                  <?php if($key != 2){ ?>
                    <hr class="u-separator | _col-md-12 | mob:-my-4 | desk:hide" />
                  <?php } ?>

                <?php endforeach; ?>
              </div>
            
            </div>

          </section>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function bloque_D($data=[],$device='',$extra=[]){

        $html      = '';
        ob_start();
        ?>

        <!-- bloque_D -->

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <section id="reportajes" class="main-section |all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
            <?php endif ?>

            <div class="main-section__body | u-full-width | mob:my-start-12 | desk:my-start-32">
              <div class="overlay-slide | swiper | js-overlay-slide">
                <div class="overlay-slide__wrapper | swiper-wrapper">

                  <?php foreach($data as $key=>$value): ?>    

                    <?php 
                      if($value['categoria_slug'] == 'opinion'){ 
                        $search_frag = '/columnista/';
                      } else {
                        $search_frag = '/author/';
                      }
                    ?>

                    <div class="overlay-slide__item | swiper-slide">
                      <article class="overlay-card" style="--min-block-size: 50.55rem;">
                        <picture class="overlay-card__image">
                          <!-- <source srcset="https://placehold.co/406x553" media="(max-width: 767px)"> -->
                          <img loading="lazy" src="<?php echo $value['imagen_src']; ?>" alt="<?=esc_attr($value['titulo']); ?>" width="1633" height="697" class="overlay-card__image" />
                        </picture>

                        <div class="overlay-card__caption">
                          <div class="overlay-card__container | u-container">
                            <header class="overlay-card__header | mob:hide">
                              <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="overlay-card__author"><?php echo $value['autor']; ?></a>
                              <time datetime="" class="overlay-card__date"><?php echo $value['fecha']; ?></time>
                            </header>

                            <div class="overlay-card__body">
                              <a href="<?php echo $value['categoria_url']; ?>" class="overlay-card__bag the-bag | mob:my-end-8 | desk:my-end-16" data-color="red" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>

                              <time datetime="" class="overlay-card__date | mob:-my-start-4 mob:my-end-8 | desk:hide"><?php echo $value['fecha']; ?></time>

                              <h2 class="overlay-card__title">
                                <a href="<?php echo $value['url']; ?>" class="overlay-card__permalink">
                                  <?php echo $value['titulo']; ?>
                                </a>
                              </h2>

                              <p class="overlay-card__text | mob:my-start-8 | desk:my-start-20">
                                <?php echo $value['extracto']; ?>
                              </p>
                            </div>
                          </div>
                        </div>
                      </article>
                    </div>
                  <?php endforeach; ?>

                </div>

                <div class="overlay-slide__pagination | the-dots | swiper-pagination | all:my-16 | mob:hide"></div>
              </div>
            </div>
          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section id="reportajes" class="main-section |all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
            <?php endif ?>

            <div class="main-section__body | u-full-width | mob:my-start-12 | desk:my-start-32">
              <div class="overlay-slide | swiper | js-overlay-slide">
                <div class="overlay-slide__wrapper | swiper-wrapper">

                  <?php foreach($data as $key=>$value): ?>    

                    <?php 
                      if($value['categoria_slug'] == 'opinion'){ 
                        $search_frag = '/columnista/';
                      } else {
                        $search_frag = '/author/';
                      }
                    ?>

                    <div class="overlay-slide__item | swiper-slide">
                      <article class="overlay-card" style="--min-block-size: 50.55rem;">
                        <picture class="overlay-card__image">
                          <!-- <source srcset="https://placehold.co/406x553" media="(max-width: 767px)"> -->
                          <img loading="lazy" src="<?php echo $value['imagen_src']; ?>" alt="<?=esc_attr($value['titulo']); ?>" width="1633" height="697" class="overlay-card__image" />
                        </picture>

                        <div class="overlay-card__caption">
                          <div class="overlay-card__container | u-container">
                            <header class="overlay-card__header | mob:hide">
                              <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="overlay-card__author"><?php echo $value['autor']; ?></a>
                              <time datetime="" class="overlay-card__date"><?php echo $value['fecha']; ?></time>
                            </header>

                            <div class="overlay-card__body">
                              <a href="<?php echo $value['categoria_url']; ?>" class="overlay-card__bag the-bag | mob:my-end-8 | desk:my-end-16" data-color="red" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>

                              <time datetime="" class="overlay-card__date | mob:-my-start-4 mob:my-end-8 | desk:hide"><?php echo $value['fecha']; ?></time>

                              <h2 class="overlay-card__title">
                                <a href="<?php echo $value['url']; ?>" class="overlay-card__permalink">
                                  <?php echo $value['titulo']; ?>
                                </a>
                              </h2>

                              <p class="overlay-card__text | mob:my-start-8 | desk:my-start-20">
                                <?php echo $value['extracto']; ?>
                              </p>
                            </div>
                          </div>
                        </div>
                      </article>
                    </div>
                  <?php endforeach; ?>

                </div>

                <div class="overlay-slide__pagination | the-dots | swiper-pagination | all:my-16 | mob:hide"></div>
              </div>
            </div>
          </section>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function bloque_E($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $aux       = 0;
      ob_start();
      ?>

      <!-- bloque_E -->

      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="sociedad" class="main-section | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"
        <?php if(!empty($extra['color_fondo'])){ ?>
          style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
        <?php } ?>
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <header class="main-section__header">
              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                <?= $extra["titulo_bloque"] ;?>
              </h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
            </header>
          <?php endif ?>

          <div class="main-section__body | mob:my-start-20 | desk:my-start-32">

            <div class="_row" data-bordered-child style="--gap: 5rem;">
              <?php for($i = $i_for; $i < $i_for+2; $i++){ ?>

                <?php 
                  if($data[$i]['categoria_slug'] == 'opinion'){ 
                    $search_frag = '/columnista/';
                  } else {
                    $search_frag = '/author/';
                  }
                ?>

                <div class="_col-x-sm-6 _col-md-6">
                  <article class="main-card" data-orientation="vertical" data-size="bigger"
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media">
                      <picture>
                        <!-- <source srcset="https://placehold.co/173x117" media="(max-width: 767px)"> -->
                        <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="633" height="319" class="main-card__image | u-aspect-ratio" style="--aspect: 633/319; width: 633px; height: 319px; object-fit: cover;">
                      </picture>
                    </a>

                    <div class="main-card__caption">
                      <time datetime="" class="main-card__date | align-end | all:-my-start-12"><?php echo $data[$i]['fecha']; ?></time>

                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="orange" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | desk:my-start-8" data-lines="5">
                        <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $data[$i]['autor']; ?>
                        </a>
                      <?php } ?>

                    </div>
                  </article>
                </div>
                <?php ++$aux; ?>
              <?php } ?>
            </div>

            <?php if(count($data) > 2 ){ ?>

              <?php $i_for = $i_for + $aux; $aux=0;?>

              <hr class="u-separator | all:my-16">

              <div class="_row" data-bordered-child style="--gap: 5rem;">

                <?php for($i = $i_for; $i < $i_for+2; $i++){ ?>

                  <?php 
                    if($data[$i]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>

                <div class="_col-x-sm-6 _col-md-6">
                  <article class="main-card" data-img="bigger" data-mob-vertical
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media">
                      <picture>
                        <!-- <source srcset="https://placehold.co/173x117" media="(max-width: 767px)"> -->
                        <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="366" height="233" class="main-card__image | u-aspect-ratio" style="--aspect: 366/233; width: 366px; height: 233px; object-fit: cover;" >
                      </picture>
                    </a>

                    <div class="main-card__caption">
                      <time datetime="" class="main-card__date | align-end | mob:-my-start-12 | desk:hide"><?php echo $data[$i]['fecha']; ?></time>

                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="orange" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <time datetime="" class="main-card__date | mob:hide"><?php echo $data[$i]['fecha']; ?></time>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | desk:my-start-4" data-lines="5">
                        <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <small class="main-card__author">
                          <?php echo $data[$i]['autor']; ?>
                        </small>
                      <?php } ?>

                    </div>
                  </article>
                </div>
                <?php } ?>

              </div>
            <?php } ?>

          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="tiempo-libre" class="main-section | u-full-width u-bg | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"
          <?php if(!empty($extra['color_fondo'])){ ?>
            style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          <?php } ?>
        >

          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
            <header class="main-section__header | all:my-end-20">
              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>>
                <?= $extra["titulo_bloque"] ;?>
              </h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
            </header>
            <?php endif ?>

            <div class="main-section__body">
              <div class="_row" data-bordered-child style="--gap: 3rem;">
                
                <?php foreach($data as $key=>$value): ?>

                  <?php 
                    if($value['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>

                  <article class="main-section__item | _col-md-4 | main-card" data-orientation="vertical" data-no-img
                    <?php if(!empty($extra['color_letra'])){ ?>
                      style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                    <?php } ?>
                  >
                    <div class="main-card__caption">
                      <div class="main-card__wrapper">
                        <a href="<?php echo $value['categoria_url']; ?>" class="main-card__bag the-bag" data-color="yellow" style="--border-color: <?php echo $value['categoria_color']; ?>"><?php if($value['categoria'] == 'Espectáculos'){ echo "Entretención"; } else { echo $value['categoria']; } ?></a>
                        <div class="main-card__hour | mob:hide"><?php echo $value['hora']; ?></div>
                      </div>

                      <h2 class="main-card__title">
                        <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                          <?php echo $value['titulo']; ?>
                        </a>
                      </h2>

                      <?php  if($value['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $value['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $value['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <a href="<?php echo $search_frag . $value['autor_slug']; ?>/" class="main-card__author | all:my-start-4">
                          <?php echo $value['autor']; ?>
                        </a>
                      <?php } ?>

                    </div>
                  </article>

                  <?php if($key != 3){ ?>
                    <hr class="u-separator | _col-md-12 | mob:-my-4" />
                  <?php } ?>

                <?php endforeach; ?>

              </div>

            </div>

          </div>

        </section>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_F($data=[],$device='',$extra=[]){

        $html      = '';
        $i_for     = 0;
        $aux       = 0;
        // var_dump($data);
        ob_start();
        ?>

        <!-- bloque_F -->

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <section id="opinion" class="main-section | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
            <?php endif ?>

            <div class="main-section__body | mob:my-start-28 | desk:my-start-32">

              <div class="_row" data-bordered-child style="--gap: 2.25rem;">

                <?php for($i = $i_for; $i < $i_for+4; $i++){ ?>

                  <?php 
                    if($data[$i]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>
                  

                  <div class="_col-x-sm-6 _col-md-3">
                    <figure class="author-card">
                      <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__media">
                        <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="<?php echo $data[$i]['autor']; ?>" width="108" height="108" class="author-card__image" />
                      </a>

                      <figcaption class="author-card__caption">
                        <a href="<?php echo $data[$i]['categoria_url']; ?>" class="author-card__bag the-bag" data-color="light-gray" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                        <h3 class="author-card__title | u-lines" data-lines="3">
                          <a href="<?php echo $data[$i]['url']; ?>" class="author-card__permalink">
                            <?php echo $data[$i]['titulo']; ?>
                          </a>
                        </h3>

                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__by | desk:my-start-4"><?php echo $data[$i]['autor']; ?></a>
                      </figcaption>
                    </figure>
                  </div>

                  <?php ++$aux; ?>
                  
                <?php } ?>

              </div>

              <?php if(count($data) > 4 ){ ?>

                <?php $i_for = $i_for + $aux; $aux=0;?>

                <?php 
                  if($data[$i]['categoria_slug'] == 'opinion'){ 
                    $search_frag = '/columnista/';
                  } else {
                    $search_frag = '/author/';
                  }
                ?>

                <hr class="u-separator | all:my-12 | mob:hide" />

                <div class="_row | mob:hide" data-bordered-child style="--gap: 2.25rem;">
                  
                  <?php for($i = $i_for; $i < $i_for+4; $i++){ ?>

                    <div class="_col-x-sm-6 _col-md-3">
                      <figure class="author-card">
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__media">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="<?php echo $data[$i]['autor']; ?>" width="108" height="108" class="author-card__image" />
                        </a>

                        <figcaption class="author-card__caption">
                          <a href="<?php echo $data[$i]['categoria_url']; ?>" class="author-card__bag the-bag" data-color="light-gray" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                          <h3 class="author-card__title | u-lines" data-lines="3">
                            <a href="<?php echo $data[$i]['url']; ?>" class="author-card__permalink">
                              <?php echo $data[$i]['titulo']; ?>
                            </a>
                          </h3>

                          <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__by | desk:my-start-4"><?php echo $data[$i]['autor']; ?></a>
                        </figcaption>
                      </figure>
                    </div>

                  <?php } ?>

                </div>

              <?php } ?>

            </div>
          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section id="opinion" class="main-section | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <header class="main-section__header">
                <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
                <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                  <?= $extra["titulo_bloque"] ;?>
                </h2>
                <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
              </header>
            <?php endif ?>

            <div class="main-section__body | mob:my-start-28 | desk:my-start-32">

              <div class="_row" data-bordered-child style="--gap: 2.25rem;">

                <?php for($i = $i_for; $i < $i_for+4; $i++){ ?>

                  <?php 
                    if($data[$i]['categoria_slug'] == 'opinion'){ 
                      $search_frag = '/columnista/';
                    } else {
                      $search_frag = '/author/';
                    }
                  ?>
                  

                  <div class="_col-x-sm-6 _col-md-3">
                    <figure class="author-card">
                      <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__media">
                        <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="<?php echo $data[$i]['autor']; ?>" width="108" height="108" class="author-card__image" />
                      </a>

                      <figcaption class="author-card__caption">
                        <a href="<?php echo $data[$i]['categoria_url']; ?>" class="author-card__bag the-bag" data-color="light-gray" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                        <h3 class="author-card__title | u-lines" data-lines="3">
                          <a href="<?php echo $data[$i]['url']; ?>" class="author-card__permalink">
                            <?php echo $data[$i]['titulo']; ?>
                          </a>
                        </h3>

                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__by | desk:my-start-4"><?php echo $data[$i]['autor']; ?></a>
                      </figcaption>
                    </figure>
                  </div>

                  <?php ++$aux; ?>
                  
                <?php } ?>

              </div>

              <?php if(count($data) > 4 ){ ?>

                <?php $i_for = $i_for + $aux; $aux=0;?>

                <?php 
                  if($data[$i]['categoria_slug'] == 'opinion'){ 
                    $search_frag = '/columnista/';
                  } else {
                    $search_frag = '/author/';
                  }
                ?>

                <hr class="u-separator | all:my-12 | mob:hide" />

                <div class="_row | mob:hide" data-bordered-child style="--gap: 2.25rem;">
                  
                  <?php for($i = $i_for; $i < $i_for+4; $i++){ ?>

                    <div class="_col-x-sm-6 _col-md-3">
                      <figure class="author-card">
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__media">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="<?php echo $data[$i]['autor']; ?>" width="108" height="108" class="author-card__image" />
                        </a>

                        <figcaption class="author-card__caption">
                          <a href="<?php echo $data[$i]['categoria_url']; ?>" class="author-card__bag the-bag" data-color="light-gray" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                          <h3 class="author-card__title | u-lines" data-lines="3">
                            <a href="<?php echo $data[$i]['url']; ?>" class="author-card__permalink">
                              <?php echo $data[$i]['titulo']; ?>
                            </a>
                          </h3>

                          <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="author-card__by | desk:my-start-4"><?php echo $data[$i]['autor']; ?></a>
                        </figcaption>
                      </figure>
                    </div>

                  <?php } ?>

                </div>

              <?php } ?>

            </div>
          </section>
            
        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function bloque_J($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;

      // var_dump($data); die();

      // if($extra["titulo_bloque"] == 'Opinión'){
      //   var_dump($data); die();
      // }

      ob_start();
      ?>

      <!-- bloque_J -->

      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="destacados" class="u-full-width u-bg | all:py-start-<?php echo $extra['margen_up'] ?> all:py-end-<?php echo $extra['margen_down'] ?>"  
          <?php if(!empty($extra['color_fondo'])){ ?>
            style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          <?php } ?>
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header | all:my-end-20 | main-section__container | u-container">

              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
                <?= $extra["titulo_bloque"] ;?>
              </h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>

              <?php if(!empty($extra["child_categories"])) { ?>
              <div class="main-tags | u-text-uppercase | mob:my-start-12 | desk:my-start-20">
                <?php foreach($extra["child_categories"] as $key => $value): ?>
                <a href="/category/<?php echo $value->slug; ?>/" class="main-tags__item"><?php echo $value->name; ?></a>
                <?php endforeach; ?>
              </div>
              <?php } ?>

          </header>
          <?php endif ?>


          <div class="highlight-section | main-section__container | u-container" data-bordered-child>

            <div class="highlight-section__item">
              <article class="highlight-card"
              <?php if(!empty($extra['color_letra'])){ ?>
                style="--clr-fg: <?php echo $extra['color_letra']; ?>"
              <?php } ?>

                <?php 
                  if($data[$i_for]['categoria_slug'] == 'opinion'){ 
                    $search_frag = '/columnista/';
                  } else {
                    $search_frag = '/author/';
                  }
                ?>

              >
                <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__media">
                  <img loading="lazy" src="<?php echo $data[$i_for]['imagen_src']; ?>" alt="<?php echo $data[$i_for]['titulo']; ?>" width="773" height="525" class="highlight-card__image | u-aspect-ratio" style="--aspect: 773/525; width: 773px; height: 525px; object-fit: cover;" />
                </a>

                <div class="highlight-card__caption">
                  <div class="highlight-card__info | all:my-start-8 all:my-end-12">
                    <time datetime="" class="highlight-card__date"><?php echo $data[$i_for]['fecha']; ?></time>
                    <?php  if($data[$i_for]['categoria_slug'] == 'opinion'){ ?>
                      <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                        <img loading="lazy" src="<?php echo $data[$i_for]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                        <span class="main-card-about__label"><?php echo $data[$i_for]['autor']; ?></span>
                      </a>
                    <?php  } else { ?>
                      <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/" class="highlight-card__author"><?php echo $data[$i_for]['autor']; ?></a>
                    <?php } ?>
                  </div>

                  <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag the-bag | all:my-end-8" data-color="yellow" style="--border-color: <?php echo $data[$i_for]['categoria_color']; ?>"><?php if($data[$i_for]['categoria'] == 'Espectáculos'){ echo 'Entretención';}else{echo $data[$i_for]['categoria'];} ?></a>

                  <h1 class="highlight-card__title | desk:px-32">
                    <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__permalink">
                      <?php echo $data[$i_for]['titulo']; ?>
                    </a>
                  </h1>

                  <p class="highlight-card__excerpt | all:my-start-16">
                    <?php echo $data[$i_for]['extracto']; ?>
                  </p>
                </div>
              </article>
              <?php ++$i_for; ?>
            </div>

            <?php if($extra['activar_mm'] === false){ ?>
              <div class="highlight-section__item">

                <?php for($i = $i_for; $i < count($data); $i++){ ?>
                  <article class="main-card" data-orientation="reverse"
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media" style="display: block; aspect-ratio: 1 / 1; overflow: hidden; position: relative;">
                      <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="222" height="209" class="main-card__image | u-img" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);" />
                    </a>

                    <div class="main-card__caption">
                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="red" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <time datetime="" class="main-card__date"><?php echo $data[$i]['fecha']; ?></time>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | all:my-start-4" data-lines="5">
                      <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                          
                      <?php } ?>

                    </div>
                  </article>

                  <?php if($i < count($data)-1 ){ ?>
                  <hr class="u-separator | all:my-20" />
                  <?php } ?>

                <?php } ?>

              </div>
            <?php } else { ?>
              <div class="js-rtb-real-time" data-key="<?php echo $extra['codigo_mm']; ?>"></div>
            <?php } ?>

          </div>

        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="destacados" class="u-full-width u-bg | all:py-start-<?php echo $extra['margen_m_up'] ?> all:py-end-<?php echo $extra['margen_m_down'] ?>"  
          <?php if(!empty($extra['color_fondo'])){ ?>
            style="--clr-bg: <?php echo $extra['color_fondo']; ?>; --clr-border: var(--clr-black-100); <?php if(!empty($extra['color_letra'])){ ?> --clr-fg: <?php echo $extra['color_letra']; ?> ; <?php } ?>"
          <?php } ?>
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header | all:my-end-20 | main-section__container | u-container">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title" data-border="yellow" <?php if(!empty($extra['color_titulo']) && $extra["activar_titulo_bloque"]){ ?> style="--border-color: <?php echo $extra['color_titulo']; ?>;" <?php } ?>              >
              <?= $extra["titulo_bloque"] ;?>
            </h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>

          <div class="highlight-section | main-section__container | u-container" data-bordered-child>

            <div class="highlight-section__item">
              <article class="highlight-card"
              <?php if(!empty($extra['color_letra'])){ ?>
                style="--clr-fg: <?php echo $extra['color_letra']; ?>"
              <?php } ?>

                <?php 
                  if($data[$i_for]['categoria_slug'] == 'opinion'){ 
                    $search_frag = '/columnista/';
                  } else {
                    $search_frag = '/author/';
                  }
                ?>

              >
                <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__media">
                  <img loading="lazy" src="<?php echo $data[$i_for]['imagen_src']; ?>" alt="<?php echo $data[$i_for]['titulo']; ?>" width="372" height="250" class="highlight-card__image | u-aspect-ratio" style="--aspect: 372/250; width: 100%; height: 250px; object-fit: cover;" />
                </a>

                <div class="highlight-card__caption">
                  <div class="highlight-card__info | all:my-start-8 all:my-end-12">
                    <time datetime="" class="highlight-card__date"><?php echo $data[$i_for]['fecha']; ?></time>
                    <?php  if($data[$i_for]['categoria_slug'] == 'opinion'){ ?>
                      <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                        <img loading="lazy" src="<?php echo $data[$i_for]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                        <span class="main-card-about__label"><?php echo $data[$i_for]['autor']; ?></span>
                      </a>
                    <?php  } else { ?>
                      <a href="<?php echo $search_frag . $data[$i_for]['autor_slug']; ?>/" class="highlight-card__author"><?php echo $data[$i_for]['autor']; ?></a>
                    <?php } ?>
                  </div>

                  <a href="<?php echo $data[$i_for]['categoria_url']; ?>" class="highlight-card__bag the-bag | all:my-end-8" data-color="yellow" style="--border-color: <?php echo $data[$i_for]['categoria_color']; ?>"><?php if($data[$i_for]['categoria'] == 'Espectáculos'){ echo 'Entretención';}else{echo $data[$i_for]['categoria'];} ?></a>

                  <h1 class="highlight-card__title | desk:px-32">
                    <a href="<?php echo $data[$i_for]['url']; ?>" class="highlight-card__permalink">
                      <?php echo $data[$i_for]['titulo']; ?>
                    </a>
                  </h1>

                  <p class="highlight-card__excerpt | all:my-start-16">
                    <?php echo $data[$i_for]['extracto']; ?>
                  </p>
                </div>
              </article>
              <?php ++$i_for; ?>
            </div>

            <?php if($extra['activar_mm'] === false){ ?>
              <div class="highlight-section__item">

                <?php for($i = $i_for; $i < count($data); $i++){ ?>
                  <article class="main-card" data-orientation="reverse"
                  <?php if(!empty($extra['color_letra'])){ ?>
                    style="--clr-fg: <?php echo $extra['color_letra']; ?>"
                  <?php } ?>
                  >
                    <a href="<?php echo $data[$i]['url']; ?>" class="main-card__media" style="display: block; aspect-ratio: 1 / 1; overflow: hidden; position: relative;">
                      <img loading="lazy" src="<?php echo $data[$i]['imagen_src']; ?>" alt="<?php echo $data[$i]['titulo']; ?>" width="222" height="209" class="main-card__image | u-img" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);" />
                    </a>

                    <div class="main-card__caption">
                      <a href="<?php echo $data[$i]['categoria_url']; ?>" class="main-card__bag the-bag" data-color="red" style="--border-color: <?php echo $data[$i]['categoria_color']; ?>"><?php if($data[$i]['categoria'] ==  'Espectáculos'){ echo "Entretención"; } else { echo $data[$i]['categoria'];} ?></a>

                      <time datetime="" class="main-card__date"><?php echo $data[$i]['fecha']; ?></time>

                      <h2 class="main-card__title">
                        <a href="<?php echo $data[$i]['url']; ?>" class="main-card__permalink">
                          <?php echo $data[$i]['titulo']; ?>
                        </a>
                      </h2>

                      <p class="main-card__excerpt | u-lines | all:my-start-4" data-lines="5">
                      <?php echo $data[$i]['extracto']; ?>
                      </p>

                      <?php  if($data[$i]['categoria_slug'] == 'opinion'){ ?>
                        <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="main-card__about main-card-about | mob:my-start-4 | desk:my-start-4">
                          <img loading="lazy" src="<?php echo $data[$i]['autor_avatar']; ?>" alt="{title}" width="30" height="30" class="main-card-about__image | u-aspect-ratio" style="--aspect: 30/30" />
                          <span class="main-card-about__label"><?php echo $data[$i]['autor']; ?></span>
                        </a>
                      <?php  } else { ?>
                        <!-- <a href="<?php echo $search_frag . $data[$i]['autor_slug']; ?>/" class="highlight-card__author"><?php echo $data[$i]['autor']; ?></a> -->
                      <?php } ?>

                    </div>
                  </article>

                  <?php if($i < count($data)-1 ){ ?>
                  <hr class="u-separator | all:my-20" />
                  <?php } ?>

                <?php } ?>

              </div>
            <?php } else { ?>
              <div class="js-rtb-real-time | u-mob-first" data-key="<?php echo $extra['codigo_mm']; ?>"></div>
            <?php } ?>

          </div>

        </section>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_publicidad($data=[],$device=''){

        $html      = '';
        ob_start();
        ?>
        <!-- Bloque Publicidad -->
        <?php if($device=='desktop' && isset($data['banner_d']) && !empty($data['banner_d'])): ?>

            <div class="u-the-banner | all:my-start-<?php echo $data['margen_up'] ?> all:my-end-<?php echo $data['margen_down'] ?>">
              <?php echo $data['banner_d'] ?>
            </div>

        <?php elseif($device=='mobile' && isset($data['banner_m']) && !empty($data['banner_m']) ): ?>           

            <div class="u-the-banner | all:my-start-<?php echo $data['margen_m_up'] ?>  all:my-end-<?php echo $data['margen_m_down'] ?>">
              <?php echo $data['banner_m'] ?>
            </div>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }
  
}