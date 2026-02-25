<?php

/**
* TEMPLATE AGRICULTURA PATROCINADORES
*/
class templateBlogOtros
{
    function __construct()
    {
    }

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS HOME HTML BOX
    // *******************************************************************************************************
    // *******************************************************************************************************

    function player_single($datos = [],$device=''){

      $html      = '';
      $url       = '';
      $atribute  = '';
  
      if($datos['origen'] == 'rudo'){
        $url = "//rudo.video/podcast/".$datos['vinculo'];
        // $url = $datos['vinculo'];
      }else{
        $url = $datos['vinculo'];
        if (strpos($url, 'https://www.youtube.com') !== false) {
        $atribute = 'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"';
        }
      }
  
      ob_start();
  
      ?>

      <!--#if expr="$is_single_page != 1"-->
          <!--#set var="video_class" value="the-card__media | js-iframe-envivo" -->
      <!--#else-->
          <!--#set var="video_class" value="js-iframe-envivo" -->
      <!--#endif-->

      <!--#if expr="$html_content != basic" -->
  
      <?php if($device=='desktop' && $url!='' ): ?>

        <article class="the-card">

          <?php if($datos['senal_en_vivo']): ?>
          <span class="video-overlay__bag | the-bag" data-color="primary" data-size="small">en vivo</span>
          <?php endif; ?>

          <div class="<!--#echo encoding='none' var='video_class' default='' -->" data-url="<?= $url; ?>" data-det="<?= $datos['detalle'] ?>">
            <span id="btn-play" class="the-circle-icon" data-icon-size="large">
              <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image">
                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
              </svg>
            </span>
          </div>

          <?php if(!empty($datos['detalle'])): ?>
          <div class="the-card__caption">
            <h2 class="the-card__title">
              <span class="">
                <?= $datos['detalle'] ?>
              </span>
            </h2>
          </div>
          <?php endif; ?>

        </article>

  
      <?php elseif($device=='mobile' && $url!='' ): ?>
  
        <article class="the-card">

          <?php if($datos['senal_en_vivo']): ?>
          <span class="video-overlay__bag | the-bag" data-color="primary" data-size="small">en vivo</span>
          <?php endif; ?>

          <div class="<!--#echo encoding='none' var='video_class' default='' -->" data-url="<?= $url; ?>" data-det="<?= $datos['detalle'] ?>">
            <span id="btn-play" class="the-circle-icon" data-mobile-icon-size="medium">
              <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image">
                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
              </svg>
            </span>
          </div>

          <?php if(!empty($datos['detalle'])): ?>
          <div class="the-card__caption">
            <h2 class="the-card__title">
              <span class="">
                <?= $datos['detalle'] ?>
              </span>
            </h2>
          </div>
          <?php endif; ?>

        </article>
  
      <?php endif; ?>

      <!--#endif -->
  
      <?php  
  
      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_mas_vistas_sidebar($data=[],$device='', $datos_extras=[]){

        // var_dump($datos_extras); die();

        $html      = '';
        
        ob_start();

        ?>

        <?php if($device=='desktop' /* && count($data)>0 */ ): ?>


          <aside class="main-grid__item | main-grid__sidebar | mobile:my-start-24" >

            <!-- VIDEO -->
            <?php if(!empty($datos_extras['senal_lateral'])): ?>
              <!-- # include virtual='${path_relative_templates}/sections/generated/signals/<?= $datos_extras['senal_lateral'] ?>.html' -->

            <div class="desktop:mx-16 desktop:my-end-40 | mobile:hide">
              <div class="video-overlay | js-scrolled-fixed-video" data-scheme="<!--#echo encoding='none' var='categoria_padre_padre' default='' -->" >
                <div class="video-overlay__header">
                  <svg
                    alt="CHV"
                    aria-hidden="true"
                    class="video-overlay__image | u-img"
                    height="16"
                    style="--width: 7.5625rem;"
                    width="60"
                  >
                    <!--#if expr="$categoria_padre_padre = deportes" -->
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#chv-deportes-alt"></use>
                    <!--#elif expr="$categoria_padre_padre = noticias" -->
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#chv-noticias-alt"></use>
                    <!--#else -->
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#chv-white"></use>
                    <!--#endif -->
                  </svg>

                  <button class="video-overlay__close | video-overlay-close">
                    <svg
                      alt="Close"
                      aria-hidden="true"
                      class="video-overlay-close__image | u-img"
                      height="17"
                      style="--width: 1.0625rem;"
                      width="17"
                    >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#close"></use>
                    </svg>
                  </button>
                </div>

                <div class="video-overlay__body">
                  <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $datos_extras['senal_lateral'] ?>.html' -->
                </div>
              </div>
            </div>
            <?php endif; ?>

            <!-- PUBLICIDAD SUPERIOR -->
            <?php if(!empty($datos_extras['banner'])): ?>
            <div class="u-the-banner | all:my-end-24" style="display: flex; justify-content: center; min-height: 250px;">
              <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
              <?php echo $datos_extras['banner']; ?>
            </div>
            <?php endif; ?>

            <!-- RECOMENDADOS -->
            <?php if(!empty($data['mas_vistos'])): ?>
              <div class="the-box | all:my-end-32" data-mobile-size="smaller" style="--header-color-fg: inherit; --main-color-bg: <?= $datos_extras['color_mas_vistos'] ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;" >
                
                <div class="the-box__header | all:my-end-12">Recomendadas</div> 

                <div class="the-box__body">
                  <?php foreach($data['mas_vistos'] as $key => $value): ?>
                  <article class="the-card <?php if($key > 0): ?> | mobile:my-start-16 | desktop:my-start-32 <?php endif; ?>" data-media-no-shadow="true">
                    <div class="the-card__media">
                      <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value['categoria']; ?></a>

                      <?php if($value['post_format'] === 'video'): ?>
                      <span class="the-card__icon | the-circle-icon">
                        <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                        </svg>
                      </span>
                      <?php endif; ?>

                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url']; ?>" class="the-card__permalink">
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>
                </div>

              </div>
            <?php endif; ?>

            <!-- PUBLICIDAD INFERIOR-->
            <?php if(!empty($datos_extras['banner_2'])): ?>
            <div class="u-the-banner | all:my-end-32" style="display: flex; justify-content: center; min-height: 250px;">
              <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
              <?php echo $datos_extras['banner_2']; ?>
            </div>
            <?php endif; ?>

            <!-- LO ULTIMO -->
            <?php if(!empty($data['destacados'])): ?>
              <div class="the-box"  style="--main-color-bg: <?= $datos_extras['color_destacados']; ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;">
                <div class="the-box__header | all:my-end-12">Lo Último</div>

                <div class="the-box__body">
                  <article
                    class="the-card | mobile:my-end-16 | desktop:my-end-36"
                    data-title="alt"
                    data-media-no-shadow="true"
                    data-mobile-title="small"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $data['destacados'][0]['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $data['destacados'][0]['imagen_src'] ?>"
                          alt="<?= $data['destacados'][0]['titulo'] ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $data['destacados'][0]['url'] ?>" class="the-card__permalink">
                          <strong class="the-card__mark | u-font-weight:700"
                            ><?= $data['destacados'][0]['hora'] ?>
                          </strong><?= $data['destacados'][0]['titulo'] ?>
                        </a>
                      </h2>
                    </div>
                  </article>

                  <?php array_shift($data['destacados']); ?>

                  <?php foreach($data['destacados'] as $key => $value): ?>
                  <article
                    class="lateral-card | all:my-start-16"
                    data-mobile-only-text="true"
                  >
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="<?= $value['url']; ?>" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            ><?= $value['hora']; ?>
                          </strong><?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>

                </div>
              </div>
            <?php endif; ?>
            
          </aside>

        <?php elseif($device=='mobile' /* && count($data)>0 */ ): ?>

          <aside class="main-grid__item | main-grid__sidebar | mobile:my-start-24" >

            <!-- PUBLICIDAD SUPERIOR -->
            <?php if(!empty($datos_extras['banner'])): ?>
            <div class="u-the-banner | all:my-end-24" style="display: flex; justify-content: center; min-height: 250px;">
              <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
              <?php echo $datos_extras['banner']; ?>
            </div>
            <?php endif; ?>

            <!-- RECOMENDADOS -->
            <?php if(!empty($data['mas_vistos'])): ?>
              <div class="the-box | all:my-end-32" data-mobile-size="smaller" style="--header-color-fg: inherit; --main-color-bg: <?= $datos_extras['color_mas_vistos'] ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;" >
                
                <div class="the-box__header | all:my-end-12">Recomendadas</div> 

                <div class="the-box__body">
                  <?php foreach($data['mas_vistos'] as $key => $value): ?>
                  <article class="the-card <?php if($key > 0): ?> | mobile:my-start-16 | desktop:my-start-32 <?php endif; ?>" data-media-no-shadow="true">
                    <div class="the-card__media">
                      <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value['categoria']; ?></a>

                      <?php if($value['post_format'] === 'video'): ?>
                      <span class="the-card__icon | the-circle-icon">
                        <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                        </svg>
                      </span>
                      <?php endif; ?>

                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url']; ?>" class="the-card__permalink">
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>
                </div>

              </div>
            <?php endif; ?>

            <!-- PUBLICIDAD INFERIOR-->
            <?php if(!empty($datos_extras['banner_2'])): ?>
            <div class="u-the-banner | all:my-end-32" style="display: flex; justify-content: center; min-height: 250px;">
              <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
              <?php echo $datos_extras['banner_2']; ?>
            </div>
            <?php endif; ?>

            <!-- LO ULTIMO -->
            <?php if(!empty($data['destacados'])): ?>
              <div class="the-box"  style="--main-color-bg: <?= $datos_extras['color_destacados']; ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;">
                <div class="the-box__header | all:my-end-12">Lo Último</div>

                <div class="the-box__body">
                  <article
                    class="the-card | mobile:my-end-16 | desktop:my-end-36"
                    data-title="alt"
                    data-media-no-shadow="true"
                    data-mobile-title="small"
                  >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $data['destacados'][0]['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $data['destacados'][0]['imagen_src'] ?>"
                          alt="<?= $data['destacados'][0]['titulo'] ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $data['destacados'][0]['url'] ?>" class="the-card__permalink">
                          <strong class="the-card__mark | u-font-weight:700"
                            ><?= $data['destacados'][0]['hora'] ?>
                          </strong><?= $data['destacados'][0]['titulo'] ?>
                        </a>
                      </h2>
                    </div>
                  </article>

                  <?php array_shift($data['destacados']); ?>

                  <?php foreach($data['destacados'] as $key => $value): ?>
                  <article
                    class="lateral-card | all:my-start-16"
                    data-mobile-only-text="true"
                  >
                    <div class="lateral-card__media">
                      <img
                        loading="lazy"
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="174"
                        height="125"
                        class="lateral-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 174/125"
                      >
                    </div>

                    <div class="lateral-card__caption">
                      <h2 class="lateral-card__title">
                        <a href="<?= $value['url']; ?>" class="lateral-card__permalink">
                          <strong class="lateral-card__mark | u-font-weight:700"
                            ><?= $value['hora']; ?>
                          </strong><?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>

                </div>
              </div>
            <?php endif; ?>
            
          </aside>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        return $html;

    }

    function bloque_mas_vistas_section($data=[],$device='', $datos_extras=[]){

        // var_dump($datos_extras); die();

        $html      = '';
        
        ob_start();

        ?>

        <?php if($device=='desktop' /* && count($data)>0 */ ): ?>

          <div class="main-grid | mobile:my-end-48 | desktop:my-end-68">
            <div class="main-grid__item | main-grid__content">

              <!-- desktop -->
              <?php if(!empty($data['mas_vistos'])): ?>
              <section id="recomendados" class="main-section">
                <header class="main-section__header | all:my-end-12">
                  <h2 class="main-section__title | the-title">Recomendados</h2>
                </header>

                <div class="main-section__body">
                  <div class="row">

                    <?php foreach($data['mas_vistos'] as $key => $value): ?>
                    <div class="col-md-6">
                      <article class="the-card" data-media-no-shadow="true">
                        <div class="the-card__media">
                          <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value['categoria']; ?></a>

                          <?php if($value['post_format'] === 'video'): ?>
                          <span class="the-card__icon | the-circle-icon">
                            <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                            </svg>
                          </span>
                          <?php endif; ?>

                          <picture class="the-card__picture">
                            <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                            <img
                              loading="lazy"
                              src="<?= $value['imagen_src']; ?>"
                              alt="<?= $value['titulo']; ?>"
                              width="435"
                              height="278"
                              class="the-card__image | u-aspect-ratio"
                              style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                            >
                          </picture>
                        </div>

                        <div class="the-card__caption">
                          <h2 class="the-card__title">
                            <a href="<?= $value['url']; ?>" class="the-card__permalink">
                              <?= $value['titulo']; ?>
                            </a>
                          </h2>
                        </div>
                      </article>
                    </div>
                    <?php endforeach; ?>

                  </div>

                  <?php if(!empty($datos_extras['banner'])): ?>
                    <!-- BANNER SUPERIOR -->
                    <div class="u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                      <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                      <?php echo $datos_extras['banner']; ?>
                    </div>
                  <?php endif; ?>

                </div>
              </section>
              <?php endif; ?>

            </div>

            <aside class="main-grid__item | main-grid__sidebar">
              <!-- LO ULTIMO -->
              <?php if(!empty($data['destacados'])): ?>
                <div class="the-box"  style="--main-color-bg: <?= $datos_extras['color_destacados']; ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;">
                  <div class="the-box__header | all:my-end-12">Lo Último</div>

                  <div class="the-box__body">
                    <article
                      class="the-card | mobile:my-end-16 | desktop:my-end-36"
                      data-title="alt"
                      data-media-no-shadow="true"
                      data-mobile-title="small"
                    >
                      <div class="the-card__media">
                        <picture class="the-card__picture">
                          <source srcset="<?= $data['destacados'][0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            loading="lazy"
                            src="<?= $data['destacados'][0]['imagen_src'] ?>"
                            alt="<?= $data['destacados'][0]['titulo'] ?>"
                            width="435"
                            height="278"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data['destacados'][0]['url'] ?>" class="the-card__permalink">
                            <strong class="the-card__mark | u-font-weight:700"
                              ><?= $data['destacados'][0]['hora'] ?>
                            </strong><?= $data['destacados'][0]['titulo'] ?>
                          </a>
                        </h2>
                      </div>
                    </article>

                    <?php array_shift($data['destacados']); ?>

                    <?php foreach($data['destacados'] as $key => $value): ?>
                    <article
                      class="lateral-card | all:my-start-16"
                      data-mobile-only-text="true"
                    >
                      <div class="lateral-card__media">
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="174"
                          height="125"
                          class="lateral-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 174/125"
                        >
                      </div>

                      <div class="lateral-card__caption">
                        <h2 class="lateral-card__title">
                          <a href="<?= $value['url']; ?>" class="lateral-card__permalink">
                            <strong class="lateral-card__mark | u-font-weight:700"
                              ><?= $value['hora']; ?>
                            </strong><?= $value['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                    <?php endforeach; ?>

                  </div>
                </div>
              <?php endif; ?>

              <!-- PUBLICIDAD INFERIOR-->
              <?php if(!empty($datos_extras['banner_2'])): ?>
              <div class="u-the-banner | all:my-32" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner_2']; ?>
              </div>
              <?php endif; ?>

            </aside>
          </div>

        <?php elseif($device=='mobile' /* && count($data)>0 */ ): ?>

          <div class="main-grid | mobile:my-end-48 | desktop:my-end-68">
            <div class="main-grid__item | main-grid__content">

              <!-- mobile -->
              <?php if(!empty($data['mas_vistos'])): ?>
              <div class="the-box | all:my-end-4" data-mobile-size="smaller" style="--header-color-fg: inherit; --main-color-bg: <?= $datos_extras['color_mas_vistos'] ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;" >
                
                <div class="the-box__header | all:my-end-12">Recomendadas</div> 

                <div class="the-box__body">
                  <?php foreach($data['mas_vistos'] as $key => $value): ?>
                  <article class="the-card <?php if($key > 0): ?> | mobile:my-start-16 | desktop:my-start-32 <?php endif; ?>" data-media-no-shadow="true">
                    <div class="the-card__media">
                      <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value['categoria']; ?></a>

                      <?php if($value['post_format'] === 'video'): ?>
                      <span class="the-card__icon | the-circle-icon">
                        <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                        </svg>
                      </span>
                      <?php endif; ?>

                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url']; ?>" class="the-card__permalink">
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>
                </div>

                
              </div>
              
              <?php if(!empty($datos_extras['banner'])): ?>
                <!-- BANNER SUPERIOR -->
                <div class="u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                  <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                  <?php echo $datos_extras['banner']; ?>
                </div>
              <?php endif; ?>

              <?php endif; ?>

            </div>

            <aside class="main-grid__item | main-grid__sidebar">
              <!-- LO ULTIMO -->
              <?php if(!empty($data['destacados'])): ?>
                <div class="the-box"  style="--main-color-bg: <?= $datos_extras['color_destacados']; ?>; --main-color-fg: <?= $datos_extras['color_texto']; ?>;">
                  <div class="the-box__header | all:my-end-12">Lo Último</div>

                  <div class="the-box__body">
                    <article
                      class="the-card | mobile:my-end-16 | desktop:my-end-36"
                      data-title="alt"
                      data-media-no-shadow="true"
                      data-mobile-title="small"
                    >
                      <div class="the-card__media">
                        <picture class="the-card__picture">
                          <source srcset="<?= $data['destacados'][0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            loading="lazy"
                            src="<?= $data['destacados'][0]['imagen_src'] ?>"
                            alt="<?= $data['destacados'][0]['titulo'] ?>"
                            width="435"
                            height="278"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data['destacados'][0]['url'] ?>" class="the-card__permalink">
                            <strong class="the-card__mark | u-font-weight:700"
                              ><?= $data['destacados'][0]['hora'] ?>
                            </strong><?= $data['destacados'][0]['titulo'] ?>
                          </a>
                        </h2>
                      </div>
                    </article>

                    <?php array_shift($data['destacados']); ?>

                    <?php foreach($data['destacados'] as $key => $value): ?>
                    <article
                      class="lateral-card | all:my-start-16"
                      data-mobile-only-text="true"
                    >
                      <div class="lateral-card__media">
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="174"
                          height="125"
                          class="lateral-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 174/125"
                        >
                      </div>

                      <div class="lateral-card__caption">
                        <h2 class="lateral-card__title">
                          <a href="<?= $value['url']; ?>" class="lateral-card__permalink">
                            <strong class="lateral-card__mark | u-font-weight:700"
                              ><?= $value['hora']; ?>
                            </strong><?= $value['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                    <?php endforeach; ?>

                  </div>
                </div>
              <?php endif; ?>

              <!-- PUBLICIDAD INFERIOR-->
              <?php if(!empty($datos_extras['banner_2'])): ?>
              <div class="u-the-banner | all:my-32" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner_2']; ?>
              </div>
              <?php endif; ?>

            </aside>
          </div>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        return $html;

    }

    function rtb_box_user($data_autor=[], $device=''){
        
        $html      = '';

        // var_dump($data_autor); die();

        ob_start();
        ?>

        <?php if($device=='desktop' && count($data_autor)>0 ): ?>

          <a href="<?= $data_autor['url'] ?>" title="Editor <?= $data_autor['name'] ?>" class="main-single-about__item | main-single-author">
            <img
              loading="lazy"
              src="<?= $data_autor['imagen'] ?>"
              alt="<?= $data_autor['name'] ?>"
              width="82"
              height="82"
              loading="lazy"
              class="main-single-author__image | u-aspect-ratio"
              style="--aspect-ratio: 82/82"
            >

            <div class="main-single-author__caption">
              <strong class="main-single-author__title">
                Por <?= $data_autor['name'] ?>
              </strong>

              <p class="main-single-author__subtitle"><?= $data_autor['cargo'] ?></p>
            </div>
          </a>

        <?php elseif($device=='mobile' && count($data_autor)>0 ): ?>

          <a href="<?= $data_autor['url'] ?>" title="Editor <?= $data_autor['name'] ?>" class="main-single-about__item | main-single-author">
            <img
              loading="lazy"
              src="<?= $data_autor['imagen'] ?>"
              alt="<?= $data_autor['name'] ?>"
              width="82"
              height="82"
              loading="lazy"
              class="main-single-author__image | u-aspect-ratio"
              style="--aspect-ratio: 82/82"
            >

            <div class="main-single-author__caption">
              <strong class="main-single-author__title">
                Por <?= $data_autor['name'] ?>
              </strong>

              <p class="main-single-author__subtitle"><?= $data_autor['cargo'] ?></p>
            </div>
          </a>

        <?php
        endif;
        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }
    
    function senal_online($data=[], $device=''){
      // var_dump($data); die();
      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && count($data)>0): ?>

        <article
          class="main-single | mobile:-my-start-24 mobile:py-start-20 mobile:py-end-40 mobile:my-end-48 | desktop:-my-start-32 desktop:py-start-56 desktop:py-end-100 desktop:my-end-48 | u-full-width"
          data-type="video"
        >
          <div class="main-single__container | u-container">
            <h1 class="main-single__title | mobile:my-end-16 | desktop:my-end-28" data-mobile-size="medium" >
              Señal en vivo
            </h1>

            <div class="main-single__media | main-single-media | u-cursor:pointer" >
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $data['señal'] ?>.html' -->
            </div>
          </div>
        </article>


      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <article
          class="main-single | mobile:-my-start-24 mobile:py-start-20 mobile:py-end-40 mobile:my-end-48 | desktop:-my-start-32 desktop:py-start-56 desktop:py-end-100 desktop:my-end-48 | u-full-width"
          data-type="video"
        >
          <div class="main-single__container | u-container">
            <h1 class="main-single__title | mobile:my-end-16 | desktop:my-end-28" data-mobile-size="medium" >
              Señal en vivo
            </h1>

            <div class="main-single__media | main-single-media | u-cursor:pointer" >
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $data['señal'] ?>.html' -->
            </div>
          </div>
        </article>
      
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }
  
    function page_programacion($data=[], $device='', $opc=1){

        $html      = '';

        // var_dump($data); die();

        $dias       = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo']; 
        $diaActual  = date('N');
        $time_now   = date_i18n('H:i:s');

        $count = 0;

        ob_start();

        ?>

        <?php if($device=='desktop' && count($data)>0 ): ?>

          <!-- <?=__FUNCTION__;?> -->

          <section
            id="programacion"
            class="schedule-section | mobile:py-start-24 mobile:py-end-40 | desktop:py-start-48 desktop:py-end-72 | js-schedule-section"
          >
            <header class="schedule-section__header | mobile:my-end-28 mobile:-mx-end | desktop:my-end-32" >
              <nav class="schedule-section__nav">

                <?php for ($i = 0; $i < 7; $i++): ?>
                  <button class="schedule-section__button" <?php if($i + 1 == $diaActual): ?> data-status="active" <?php endif; ?> style="border: 0;">
                    <?= $dias[$i]; ?>
                  </button>
                <?php endfor; ?>

              </nav>
            </header>

            <?php if($opc === 1): ?>
              <div class="schedule-section__body">

                <?php foreach($data as $key => $day): ++$count; ?>
                  <div class="schedule-section__list | schedule-section-list <?php if($count != $diaActual): ?> | u-hidden <?php endif; ?>" >

                    <?php foreach($day as $value): ?>
                    <article
                      class="schedule-card | schedule-section-list__item | mobile:my-start-16 | desktop:my-start-20"
                      <?php if($time_now >= $value["inicio"] && $time_now < $value["fin"]): ?> data-status="current" <?php endif; ?>
                    >
                      <div class="schedule-card__hour"><?=$value["inicio"];?></div>

                      <picture class="schedule-card__picture">
                        <source srcset="<?=$value["imagen_src"];?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?=$value["imagen_src"];?>"
                          alt="<?=$value["titulo"];?>"
                          width="176"
                          height="216"
                          class="schedule-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/148; --desktop-aspect-ratio: 176/216;"
                        >
                      </picture>

                      <div class="schedule-card__caption">
                        <strong class="schedule-card__title">
                          <a href="<?=$value["url"];?>" class="schedule-card__permalink"><?=$value["titulo"];?></a>
                        </strong>

                        <p class="schedule-card__text">
                          <?=$value["descripcion"];?>
                        </p>
                      </div>
                    </article>
                    <?php endforeach; ?>

                  </div>
                <?php endforeach; ?>

              </div>
            <?php else: ?>
              <div class="schedule-section__body">

                <?php foreach($data as $key => $day): ++$count; ?>
                  <div class="schedule-section__list | schedule-section-list <?php if($count != $diaActual): ?> | u-hidden <?php endif; ?>" >

                    <?php foreach($day as $value): ?>

                      <article
                        class="schedule-card | schedule-section-list__item | mobile:my-start-16 | desktop:my-start-20"
                        <?php if($time_now >= $value["inicio"] && $time_now < $value["fin"]): ?> data-status="current" <?php endif; ?>
                        data-layout="no-image"
                      >
                        <div class="schedule-card__hour"><?=$value["inicio"];?> - <?=$value["fin"];?></div>

                        <div class="schedule-card__caption">
                          <strong class="schedule-card__title">
                            <a href="<?=$value["url"];?>" class="schedule-card__permalink"><?=$value["titulo"];?></a>
                          </strong>
                        </div>
                      </article>

                    <?php endforeach; ?>

                  </div>
                <?php endforeach; ?>

              </div>
            <?php endif; ?>
          </section>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <!-- <?=__FUNCTION__;?> -->

          <section
            id="programacion"
            class="schedule-section | mobile:py-start-24 mobile:py-end-40 | desktop:py-start-48 desktop:py-end-72 | js-schedule-section"
          >
            <header class="schedule-section__header | mobile:my-end-28 mobile:-mx-end | desktop:my-end-32" >
              <nav class="schedule-section__nav">

                <?php for ($i = 0; $i < 7; $i++): ?>
                  <button class="schedule-section__button" <?php if($i + 1 == $diaActual): ?> data-status="active" <?php endif; ?> style="border: 0;">
                    <?= $dias[$i]; ?>
                  </button>
                <?php endfor; ?>

              </nav>
            </header>

            <?php if($opc === 1): ?>
              <div class="schedule-section__body">

                <?php foreach($data as $key => $day): ++$count; ?>
                  <div class="schedule-section__list | schedule-section-list <?php if($count != $diaActual): ?> | u-hidden <?php endif; ?>" >

                    <?php foreach($day as $value): ?>
                    <article
                      class="schedule-card | schedule-section-list__item | mobile:my-start-16 | desktop:my-start-20"
                      <?php if($time_now >= $value["inicio"] && $time_now < $value["fin"]): ?> data-status="current" <?php endif; ?>
                    >
                      <div class="schedule-card__hour"><?=$value["inicio"];?></div>

                      <picture class="schedule-card__picture">
                        <source srcset="<?=$value["imagen_src"];?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?=$value["imagen_src"];?>"
                          alt="<?=$value["titulo"];?>"
                          width="176"
                          height="216"
                          class="schedule-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/148; --desktop-aspect-ratio: 176/216;"
                        >
                      </picture>

                      <div class="schedule-card__caption">
                        <strong class="schedule-card__title">
                          <a href="<?=$value["url"];?>" class="schedule-card__permalink"><?=$value["titulo"];?></a>
                        </strong>

                        <p class="schedule-card__text">
                          <?=$value["descripcion"];?>
                        </p>
                      </div>
                    </article>
                    <?php endforeach; ?>

                  </div>
                <?php endforeach; ?>

              </div>
            <?php else: ?>
              <div class="schedule-section__body">

                <?php foreach($data as $key => $day): ++$count; ?>
                  <div class="schedule-section__list | schedule-section-list <?php if($count != $diaActual): ?> | u-hidden <?php endif; ?>" >

                    <?php foreach($day as $value): ?>

                      <article
                        class="schedule-card | schedule-section-list__item | mobile:my-start-16 | desktop:my-start-20"
                        <?php if($time_now >= $value["inicio"] && $time_now < $value["fin"]): ?> data-status="current" <?php endif; ?>
                        data-layout="no-image"
                      >
                        <div class="schedule-card__hour"><?=$value["inicio"];?> - <?=$value["fin"];?></div>

                        <div class="schedule-card__caption">
                          <strong class="schedule-card__title">
                            <a href="<?=$value["url"];?>" class="schedule-card__permalink"><?=$value["titulo"];?></a>
                          </strong>
                        </div>
                      </article>

                    <?php endforeach; ?>

                  </div>
                <?php endforeach; ?>

              </div>
            <?php endif; ?>
          </section>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

}