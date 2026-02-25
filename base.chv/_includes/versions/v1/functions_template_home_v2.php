<?php

/**

* TEMPLATE AGRICULTURA HOMe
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

    function bloque_1($data=[],$device='',$extra=[]){

      $html      = '';

      $banner     = 0;

      $coun_post = count($data);

      if($device == 'desktop'):
        $coun_post = !empty($extra["banner_d"]) ? ++$coun_post : $coun_post;
      else:
        $coun_post = !empty($extra["banner_m"]) ? ++$coun_post : $coun_post;
      endif;

      $col_block = 12/$coun_post < 3 ? 3 : 12/$coun_post;

      // var_dump($coun_post); die(); 

      ob_start();

      ?>
      <!-- bloque_1 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="destacados"
          class="main-section | u-relative 
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-section__body | mobile:-mx-end">
            <div class="row">
              <?php foreach($data as $key => $value): ?>
              <div class="col-md-<?= $col_block; ?>">
                <article class="the-card" <?php if($key > 0): ?> data-mobile-type="lateral" <?php endif; ?> >
                  <div class="the-card__media">
                    
                    <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag <?php if($key == 0): ?> | mobile:hide <?php endif; ?>" title="<?= $value['titulo']; ?>" ><?= $value['categoria']; ?></a>

                    <?php if($value['post_format'] === 'video'): ?>
                    <span class="the-card__icon | the-circle-icon | mobile:hide">
                      <svg  alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                      </svg>
                    </span>
                    <?php endif; ?>

                    <picture class="the-card__picture">
                      <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                      <img
                        <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="297"
                        height="226"
                        class="the-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 136/106; --desktop-aspect-ratio: 297/226;"
                      >
                    </picture>
                  </div>

                  <div class="the-card__caption">
                    <a
                      href="<?= $value['categoria_url']; ?>"
                      class="the-card__category | the-bag | desktop:hide | all:my-end-8"
                      data-size="smaller"
                      ><?= $value['categoria']; ?></a
                    >

                    <h2 class="the-card__title">
                      <a href="<?= $value['url']; ?>" class="the-card__permalink">
                        <?= $value['titulo']; ?>
                      </a>
                    </h2>
                  </div>
                </article>
              </div>
              <?php endforeach; ?>

              <?php if(!empty($extra["banner_d"])): ?>
              <div class="col-md-3 | u-size u-mobile-center | mobile:my-start-8" style="--size: 300px;">
                <div class="u-the-banner u-overflow:hidden u-border-radius" style="display: flex; justify-content: center; min-height: 250px;">
                  <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                  <?=$extra["banner_d"];?>
                </div>
              </div>
              <?php endif; ?>

            </div>
          </div>

        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="destacados"
          class="main-section | u-relative 
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="row">
            <?php foreach($data as $key => $value): ?>
            <div class="col-md-<?= $col_block; ?>">
              <article class="the-card" <?php if($key > 0): ?> data-mobile-type="lateral" <?php endif; ?> >
                <div class="the-card__media">
                  
                  <?php if($key == 0): ?>
                  <a href="<?= $value['categoria_url']; ?>" class="the-card__bag | the-bag" title="<?= $value['titulo']; ?>" ><?= $value['categoria']; ?></a>
                  <?php endif; ?>

                  <?php if($value['post_format'] === 'video'): ?>
                  <span class="the-card__icon | the-circle-icon | mobile:hide">
                    <svg  alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                      <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                    </svg>
                  </span>
                  <?php endif; ?>

                  <picture class="the-card__picture">
                    <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="297"
                      height="226"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 136/106; --desktop-aspect-ratio: 297/226;"
                    >
                  </picture>
                </div>

                <div class="the-card__caption">
                  <?php if($key > 0): ?>
                  <a
                    href="<?= $value['categoria_url']; ?>"
                    class="the-card__category | the-bag | desktop:hide | all:my-end-8"
                    data-size="smaller"
                    ><?= $value['categoria']; ?></a
                  >
                  <?php endif; ?>

                  <h2 class="the-card__title">
                    <a href="<?= $value['url']; ?>" class="the-card__permalink">
                      <?= $value['titulo']; ?>
                    </a>
                  </h2>
                </div>
              </article>
            </div>
            <?php endforeach; ?>

            <?php if(!empty($extra["banner_d"])): ?>
            <div class="col-md-3 | u-size u-mobile-center | mobile:my-start-8" style="--size: 300px;">
              <div class="u-the-banner u-overflow:hidden u-border-radius" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?=$extra["banner_d"];?>
              </div>
            </div>
            <?php endif; ?>

          </div>

        </section>

      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_2($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      $col = $extra['section'] == true ? 4 : 3;

      // var_dump($extra); die();

      ob_start();

      ?>
      <!-- bloque_2 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="chv-noticias"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> | mobile:py-start-36 mobile:py-end-48 | desktop:py-start-40 desktop:py-end-84
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>
          "
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>;"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <div class="main-section__body ">
              <div class="main-grid" data-template="3-columns-a" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <div class="the-box" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" >
                    <article class="the-card">
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                            src="<?= $data[0]['imagen_src']; ?>"
                            alt="<?= $data[0]['titulo']; ?>"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 248/154; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url']; ?>" class="the-card__permalink">
                            <?= $data[0]['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <?php array_shift($data); ?>

                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <article class="the-card">
                    <div class="the-card__media">
                      <a href="<?= $data[0]['categoria_url']; ?>" class="the-card__bag | the-bag" title="<?= $data[0]['categoria']; ?>"><?= $data[0]['categoria']; ?></a>

                      <img
                        loading="lazy"
                        src="<?= $data[0]['imagen_src']; ?>"
                        alt="<?= $data[0]['titulo']; ?>"
                        width="234"
                        height="168"
                        class="the-card__image | u-aspect-ratio"
                        style="--aspect-ratio: 234/168"
                      >
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $data[0]['url']; ?>" class="the-card__permalink" <?php if (isset($extra["color_titulo"])): ?> style="color: <?= $extra["color_titulo"] ?>;"<?php endif ?>>
                          <?= $data[0]['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

                <?php array_shift($data); ?>

                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <?php foreach($data as $key => $value): ?>
                  <article class="lateral-card <?php if($key > 0): ?> | all:my-start-16 <?php endif; ?>">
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
                        <a href="<?= $value['url']; ?>" class="lateral-card__permalink" <?php if (isset($extra["color_titulo"])): ?> style="color: <?= $extra["color_titulo"] ?>;"<?php endif ?>>
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="chv-noticias"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> | mobile:py-start-36 mobile:py-end-48 | desktop:py-start-40 desktop:py-end-84
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>
          "
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>;"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="3-columns-a">

                <div class="main-grid__item">
                  <div class="the-box" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" data-mobile-size="smaller" >
                    <article class="the-card" data-mobile-title="small" data-mobile-title-weight="500" >
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                            src="<?= $data[0]['imagen_src']; ?>"
                            alt="<?= $data[0]['titulo']; ?>"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 247/154; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url']; ?>" class="the-card__permalink">
                            <?= $data[0]['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <?php array_shift($data); ?>

                
                <?php foreach($data as $key => $value): ?>
                  <div class="main-grid__item">
                    <article class="the-card | all:my-start-16" data-mobile-title="small" data-mobile-title-weight="500" >
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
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
                            width="234"
                            height="168"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $value['url']; ?>" class="lateral-card__permalink" <?php if (isset($extra["color_titulo"])): ?> style="color: <?= $extra["color_titulo"] ?>;"<?php endif ?>>
                            <?= $value['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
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

    function bloque_3($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      // var_dump($data); die();

      // $extra['programas'] = true;

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_3 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="programas"
          class="media-section | u-full-width 
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          <?php if(!$extra['programas']): ?> style="--desktop-container-offset: 19.66rem;" <?php endif; ?>
        >
          <?php if(!empty($extra['image_fondo_desk']) && $extra['programas']): ?>
          <img
            src="<?= $extra['image_fondo_desk']; ?>"
            alt="Fiebre de Baile"
            class="media-section__image"
            aria-hidden="true"
            style="width: 100%;"
          >
          <?php endif; ?>

          <div class="media-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <?php if($extra['programas']): ?>
              <div class="media-section__wrapper | mobile:-mx-end">
                <div class="media-section__carousel | media-section-carousel | swiper | js-media-section-carousel">
                  <div class="swiper-wrapper | media-section-carousel__wrapper">

                    <?php foreach($data as $key => $value): ?>
                    <div class="swiper-slide | media-section-carousel__slide">
                      <a href="<?= $value['url']; ?>" title="<?= $value['titulo']; ?>" class="media-section-card">
                        <img
                          src="<?= $value['imagen_portrait_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="232"
                          height="309"
                          loading="lazy"
                          class="media-section-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 232/309"
                        >
                      </a>
                    </div>
                    <?php endforeach; ?>

                  </div>
                </div>

                <div class="media-section-carousel__button media-section-carousel__prev | swiper-button-prev" >
                  <svg alt="Anterior" aria-hidden="true" class="media-section-carousel__icon" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </div>

                <div class="media-section-carousel__button media-section-carousel__next | swiper-button-next" >
                  <svg alt="Siguiente" aria-hidden="true" class="media-section-carousel__icon" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </div>
              </div>
            <?php else: ?>
              <div class="main-section__body | mobile:-mx-end">
                <div class="main-carousel">
                  <div class="main-carousel__el | swiper | media-carousel | js-media-carousel" >
                    <div class="main-carousel__wrapper | swiper-wrapper">

                      <?php foreach($data as $key => $value): ?>
                      <div class="main-carousel__slide | swiper-slide">
                        <article class="media-carousel__card | media-carousel-card">
                          <div class="media-carousel-card__wrapper">

                            <?php if($value['post_format'] === 'video'): ?>
                            <span class="media-carousel-card__icon | the-circle-icon" >
                              <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                              </svg>
                            </span>
                            <?php endif; ?>

                            <img
                              src="<?= $value['imagen_src']; ?>"
                              alt="<?= $value['titulo']; ?>"
                              width="235"
                              height="309"
                              loading="lazy"
                              class="media-carousel-card__image | u-aspect-ratio"
                              style="--aspect-ratio: 235/309"
                            >
                          </div>

                          <div class="media-carousel-card__caption">
                            <h3 class="media-carousel-card__title">
                              <a href="<?= $value['url']; ?>" class="media-carousel-card__permalink">
                                <?= $value['titulo']; ?>
                              </a>
                            </h3>
                          </div>
                        </article>
                      </div>
                      <?php endforeach; ?>

                    </div>
                  </div>

                  <div class="media-carousel__button media-carousel__prev | swiper-button-prev" >
                    <span class="media-carousel__icon">
                      <svg alt="Anterior" aria-hidden="true" class="media-section-carousel__icon" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                      </svg>
                    </span>
                  </div>

                  <div class="media-carousel__button media-carousel__next | swiper-button-next">
                    <span class="media-carousel__icon">
                      <svg alt="Siguiente" aria-hidden="true" class="media-section-carousel__icon" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                      </svg>
                    </span>
                  </div>

                </div>
              </div>
            <?php endif; ?>

          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="programas"
          class="media-section | u-full-width 
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          <?php if(!$extra['programas']): ?> style="--desktop-container-offset: 19.66rem;" <?php endif; ?>
        >
          <?php if(!empty($extra['image_fondo_desk']) && $extra['programas']): ?>
          <img
            src="<?= $extra['image_fondo_desk']; ?>"
            alt="Fiebre de Baile"
            class="media-section__image"
            aria-hidden="true"
            style="width: 100%;"
          >
          <?php endif; ?>

          <div class="media-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <?php if($extra['programas']): ?>
              <div class="media-section__wrapper | mobile:-mx-end">
                <div class="media-section__carousel | media-section-carousel | swiper | js-media-section-carousel">
                  <div class="swiper-wrapper | media-section-carousel__wrapper">

                    <?php foreach($data as $key => $value): ?>
                    <div class="swiper-slide | media-section-carousel__slide">
                      <a href="<?= $value['url']; ?>" title="<?= $value['titulo']; ?>" class="media-section-card">
                        <img
                          src="<?= $value['imagen_portrait_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="232"
                          height="309"
                          loading="lazy"
                          class="media-section-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 232/309"
                        >
                      </a>
                    </div>
                    <?php endforeach; ?>

                  </div>
                </div>

                <div class="media-section-carousel__button media-section-carousel__prev | swiper-button-prev" >
                  <svg alt="Anterior" aria-hidden="true" class="media-section-carousel__icon" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </div>

                <div class="media-section-carousel__button media-section-carousel__next | swiper-button-next" >
                  <svg alt="Siguiente" aria-hidden="true" class="media-section-carousel__icon" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </div>
              </div>
            <?php else: ?>
              <div class="main-section__body | mobile:-mx-end">
                <div class="main-carousel">
                  <div class="main-carousel__el | swiper | media-carousel | js-media-carousel" >
                    <div class="main-carousel__wrapper | swiper-wrapper">

                      <?php foreach($data as $key => $value): ?>
                      <div class="main-carousel__slide | swiper-slide">
                        <article class="media-carousel__card | media-carousel-card">
                          <div class="media-carousel-card__wrapper">

                            <?php if($value['post_format'] === 'video'): ?>
                            <span class="media-carousel-card__icon | the-circle-icon" >
                              <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                              </svg>
                            </span>
                            <?php endif; ?>

                            <img
                              src="<?= $value['imagen_src']; ?>"
                              alt="<?= $value['titulo']; ?>"
                              width="235"
                              height="309"
                              loading="lazy"
                              class="media-carousel-card__image | u-aspect-ratio"
                              style="--aspect-ratio: 235/309"
                            >
                          </div>

                          <div class="media-carousel-card__caption">
                            <h3 class="media-carousel-card__title">
                              <a href="<?= $value['url']; ?>" class="media-carousel-card__permalink">
                                <?= $value['titulo']; ?>
                              </a>
                            </h3>
                          </div>
                        </article>
                      </div>
                      <?php endforeach; ?>

                    </div>
                  </div>

                  <div class="media-carousel__button media-carousel__prev | swiper-button-prev" >
                    <span class="media-carousel__icon">
                      <svg alt="Anterior" aria-hidden="true" class="media-section-carousel__icon" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                      </svg>
                    </span>
                  </div>

                  <div class="media-carousel__button media-carousel__next | swiper-button-next">
                    <span class="media-carousel__icon">
                      <svg alt="Siguiente" aria-hidden="true" class="media-section-carousel__icon" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                      </svg>
                    </span>
                  </div>

                </div>
              </div>
            <?php endif; ?>

          </div>
        </section>
        
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_4($data=[],$device='',$extra=[]){

      $html      = '';

      $coun_post = count($data);

      // $extra['invertir_bloque'] = true;

      ob_start();

      ?>
      <!-- bloque_4 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> 
          <?php if(!empty($extra['color_fondo'])): ?> | mobile:py-start-20 mobile:py-end-48 mobile:my-end-32 | desktop:py-start-40 desktop:py-end-84 <?php endif; ?>
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?> "
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>;"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>

                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <div class="the-box" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" data-mobile-size="smaller" >
                    <article class="the-card">
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                            src="<?= $data[0]['imagen_src'] ?>"
                            alt="<?= $data[0]['titulo'] ?>"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 247/155; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url'] ?>" class="the-card__permalink">
                            <?= $data[0]['titulo'] ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <?php array_shift($data); ?>

                <?php foreach($data as $key => $value): ?>
                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <article class="the-card | mobile:my-start-16" data-type="light" >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url']; ?>" class="the-card__permalink" <?php if (isset($extra["color_titulo"])): ?> style="color: <?= $extra["color_titulo"] ?>;"<?php endif ?>>
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
                <?php endforeach; ?>

              </div>
            </div>
          </div>
        </section>


      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> 
          <?php if(!empty($extra['color_fondo'])): ?> | mobile:py-start-20 mobile:py-end-48 mobile:my-end-32 | desktop:py-start-40 desktop:py-end-84 <?php endif; ?>
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?> "
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>;"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif; ?>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>

                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <div class="the-box" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" data-mobile-size="smaller" >
                    <article class="the-card">
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                            src="<?= $data[0]['imagen_src'] ?>"
                            alt="<?= $data[0]['titulo'] ?>"
                            width="432"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 247/155; --desktop-aspect-ratio: 432/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url'] ?>" class="the-card__permalink">
                            <?= $data[0]['titulo'] ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>

                <?php array_shift($data); ?>

                <?php foreach($data as $key => $value): ?>
                <div class="main-grid__item" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                  <article class="the-card | mobile:my-start-16" data-type="light" >
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="234"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url']; ?>" class="the-card__permalink" <?php if (isset($extra["color_titulo"])): ?> style="color: <?= $extra["color_titulo"] ?>;"<?php endif ?>>
                          <?= $value['titulo']; ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>
                <?php endforeach; ?>

              </div>
            </div>
          </div>
        </section>

      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return array(
        'html_item'   => $html,
        'post_not_in' => array()
      );

    }

    function bloque_5($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();

      ?>
      <!-- bloque_5 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="admision-escolar"
          class="main-section the-box | <?= $extra['ultra_width']; ?> | mobile:-mx-end
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          data-mobile-border-end-radius="disabled"
          style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?>; <?php if(!empty($extra['ultra_width'])): ?> border-radius: 0; <?php endif; ?> "
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] && $extra["tipo_titulo"] !== 2): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-section__container | u-container" style="padding-inline: 0;">

            <div class="row | x-scroll | mobile:-mx-end" style="--item-size: 18.5625rem; <?php if($extra['invertir_bloque']): ?> direction: rtl; <?php endif; ?>" >
              
              <?php if ($extra["activar_titulo_bloque"] && $extra["tipo_titulo"] === 2): ?>
              <div class="col-md-3" style="display: flex; <?php if($extra['invertir_bloque']): ?> direction: ltr; <?php endif; ?>" >
                <div class="special-header | all:py-start-0" style="justify-content: center;">
                  <img 
                    loading="lazy" 
                    src="<?= $extra["imagen_titulo"] ;?>" 
                    alt="Imagen especial <?= $extra["titulo_bloque"]; ?>" 
                    class="special-header__image | u-img | all:my-end-8" 
                    width="140"
                    height="140"
                    style="--width: 8.75rem;"
                  >

                  <?php if(isset($extra["enlace_bloque"])): ?>
                    <a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>" class="special-header__button | the-button" data-type="dark">Ver especial</a>
                  <?php endif; ?>

                </div>
              </div>
              <?php endif ?>

              <?php foreach($data as $key => $value): ?>
              <article class="the-card | col-md-3" data-bg="true" data-type="light" style="--main-color-bg: <?= $extra['color_box_post']; ?>; <?php if($extra['invertir_bloque']): ?>direction: ltr; <?php endif; ?>">
                <div class="the-card__media">
                  <picture class="the-card__picture">
                    <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="234"
                      height="168"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 267/160; --desktop-aspect-ratio: 234/168;"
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
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section
          id="admision-escolar"
          class="main-section the-box | <?= $extra['ultra_width']; ?> | mobile:-mx-end
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          data-mobile-border-end-radius="disabled"
          style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?>; <?php if(!empty($extra['ultra_width'])): ?> border-radius: 0; <?php endif; ?> "
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] && $extra["tipo_titulo"] !== 2): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-section__container | u-container" style="padding-inline: 0;">

            <?php if ($extra["activar_titulo_bloque"] && $extra["tipo_titulo"] === 2): ?>
            <div class="the-box__header | all:my-end-12">
              <img 
                loading="lazy" 
                src="<?= $extra["imagen_titulo"] ;?>" 
                alt="Imagen especial <?= $extra["titulo_bloque"]; ?>" 
                class="special-header__image | u-img " 
                width="140"
                height="97.8"
                style="--width: 8.75rem;"
              >
            </div>
            <?php endif ?>

            <div class="row | x-scroll | mobile:-mx-end" style="--item-size: 18.5625rem; <?php if($extra['invertir_bloque']): ?> direction: rtl; <?php endif; ?>" >

              <?php foreach($data as $key => $value): ?>
              <article class="the-card | col-md-3" data-bg="true" data-type="light" style="--main-color-bg: <?= $extra['color_box_post']; ?>; <?php if($extra['invertir_bloque']): ?>direction: ltr; <?php endif; ?>">
                <div class="the-card__media">
                  <picture class="the-card__picture">
                    <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >

                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="234"
                      height="168"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 267/160; --desktop-aspect-ratio: 234/168;"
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

            <?php if ($extra["activar_titulo_bloque"] && $extra["tipo_titulo"] === 2): ?>
            <div class="the-box__footer | all:my-start-24 ">
              <a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>" class="special-header__button | the-button" data-type="dark">Ver especial</a>
            </div>
            <?php endif ?>

          </div>
        </section>
        
      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_6($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      if($coun_post == 1):
        $colums = '--main-columns: 3.262fr;';
      elseif($coun_post == 2):
        $colums = '--main-columns: 3.262fr 1fr;';
      endif;

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_6 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="principal"
          class="main-section | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
        >
        
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" data-template="principal" style="<?php if($extra['invertir_bloque']): ?> direction: rtl; <?php endif; ?> <?php if(!empty($colums)): echo $colums; endif; ?>" >
            <?php foreach($data as $key => $value): ?>
            <article class="main-grid__item | overlay-card" style="--main-color-fg: <?= $extra['color_texto']; ?>; <?php if($extra['invertir_bloque']): ?> direction: ltr; <?php endif; ?>" <?php if($key == 0): ?> data-size="bigger" <?php endif; ?>>

              <?php if($key == -1): ?>
              <a href="#caida-de-maduro" class="overlay-card__category | the-tag" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
                Caída de Maduro
              </a>
              <?php endif; ?>

              <picture class="overlay-card__picture">
                <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                <img
                  <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                  src="<?= $value['imagen_src'] ?>"
                  alt="<?= $value['titulo'] ?>"
                  width="757"
                  height="468"
                  class="overlay-card__image | u-aspect-ratio"
                  <?php if($key == 0): ?>
                    style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 757/468;"
                  <?php else: ?>
                    style="--mobile-aspect-ratio: 350/206; --desktop-aspect-ratio: 232/468;"
                  <?php endif; ?>
                >
              </picture>

              <div class="overlay-card__caption" <?php if($extra['color_box_post']): ?> style="--caption-color-bg: linear-gradient(180deg, hsl(0 0% 0% / 0%) 0%, <?= $extra['color_box_post']; ?> 100%);" <?php endif; ?> >
                <a href="<?= $value['categoria_url'] ?>" class="overlay-card__bag | the-bag"><?= $value['categoria'] ?></a>

                <h1 class="overlay-card__title">
                  <a href="<?= $value['url'] ?>" class="overlay-card__permalink">
                    <?= $value['titulo'] ?>
                  </a>
                </h1>
              </div>
            </article>
            <?php endforeach; ?>
          </div>

        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="principal"
          class="main-section | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
        >
        
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" data-template="principal" style="<?php if($extra['invertir_bloque']): ?> direction: rtl; <?php endif; ?> <?php if(!empty($colums)): echo $colums; endif; ?>" >
            <?php foreach($data as $key => $value): ?>
            <article class="main-grid__item | overlay-card" style="--main-color-fg: <?= $extra['color_texto']; ?>; <?php if($extra['invertir_bloque']): ?> direction: ltr; <?php endif; ?>" <?php if($key == 0): ?> data-size="bigger" <?php endif; ?>>

              <?php if($key == -1): ?>
              <a href="#caida-de-maduro" class="overlay-card__category | the-tag" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
                Caída de Maduro
              </a>
              <?php endif; ?>

              <picture class="overlay-card__picture">
                <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                <img
                  <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                  src="<?= $value['imagen_src'] ?>"
                  alt="<?= $value['titulo'] ?>"
                  width="757"
                  height="468"
                  class="overlay-card__image | u-aspect-ratio"
                  <?php if($key == 0): ?>
                    style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 757/468;"
                  <?php else: ?>
                    style="--mobile-aspect-ratio: 350/206; --desktop-aspect-ratio: 232/468;"
                  <?php endif; ?>
                >
              </picture>

              <div class="overlay-card__caption" <?php if($extra['color_box_post']): ?> style="--caption-color-bg: linear-gradient(180deg, hsl(0 0% 0% / 0%) 0%, <?= $extra['color_box_post']; ?> 100%);" <?php endif; ?> >
                <a href="<?= $value['categoria_url'] ?>" class="overlay-card__bag | the-bag"><?= $value['categoria'] ?></a>

                <h1 class="overlay-card__title">
                  <a href="<?= $value['url'] ?>" class="overlay-card__permalink">
                    <?= $value['titulo'] ?>
                  </a>
                </h1>
              </div>
            </article>
            <?php endforeach; ?>
          </div>

        </section>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_7($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);

      if($coun_post == 1):
        $colums = 'style= --main-columns: 3.262fr 1fr;"';
      elseif($coun_post == 2):
        $colums = 'style="--main-columns: 3.262fr 1fr;"';
      endif;

      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_7 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> | desktop:py-start-40 desktop:py-end-76 
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <div class="main-section__body">

              <div class="main-grid | all:my-end-68">
                <div class="main-grid__content">
                  <article class="main-grid__item | overlay-card" data-size="highlight" <?php if(!empty($extra['color_texto'])): ?> style="--main-color-fg: <?= $extra['color_texto']; ?>;" <?php endif; ?>>
                    <picture class="overlay-card__picture">
                      <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >
                      <img
                        <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $data[0]['imagen_src']; ?>"
                        alt="<?= $data[0]['titulo']; ?>"
                        width="741"
                        height="420"
                        class="overlay-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 741/420;"
                      >
                    </picture>

                    <div class="overlay-card__caption">
                      <h1 class="overlay-card__title">
                        <a href="<?= $data[0]['url']; ?>" class="overlay-card__permalink">
                          <?= $data[0]['titulo']; ?>
                        </a>
                      </h1>
                    </div>
                  </article>
                </div>

                <?php array_shift($data); ?>

                <div class="main-grid__aside">
                  <div class="the-box" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" >
                    <article class="the-card">
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon">
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)">

                          <img
                            loading="lazy"
                            src="<?= $data[0]['imagen_src']; ?>"
                            alt="<?= $data[0]['titulo']; ?>"
                            width="435"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url']; ?>" class="the-card__permalink">
                            <?= $data[0]['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>
              </div>

              <?php array_shift($data); ?>

              <div class="row">
                <?php foreach($data as $key => $value): ?>
                <div class="col-md-4">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="405"
                          height="277"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/277; --desktop-aspect-ratio: 405/277;"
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
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section
          id="deportes"
          class="main-section | u-bg <?= $extra['ultra_width']; ?> | desktop:py-start-40 desktop:py-end-76
          | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--color-bg: <?= $extra['color_fondo']; ?>; --color-fg: <?= $extra['color_texto']; ?>"
        >
          <div class="main-section__container | u-container">

            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
              <?= $this->titulo($extra); ?>
            <?php endif ?>

            <div class="main-section__body">

              <div class="main-grid | all:my-end-68">
                <div class="main-grid__content">
                  <article class="main-grid__item | overlay-card" data-size="highlight" <?php if(!empty($extra['color_texto'])): ?> style="--main-color-fg: <?= $extra['color_texto']; ?>;" <?php endif; ?>>
                    <picture class="overlay-card__picture">
                      <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >
                      <img
                        <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $data[0]['imagen_src']; ?>"
                        alt="<?= $data[0]['titulo']; ?>"
                        width="741"
                        height="420"
                        class="overlay-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 350/377; --desktop-aspect-ratio: 741/420;"
                      >
                    </picture>

                    <div class="overlay-card__caption">
                      <h1 class="overlay-card__title">
                        <a href="<?= $data[0]['url']; ?>" class="overlay-card__permalink">
                          <?= $data[0]['titulo']; ?>
                        </a>
                      </h1>
                    </div>
                  </article>
                </div>

                <?php array_shift($data); ?>

                <div class="main-grid__aside">
                  <div class="the-box" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post']; ?>;" >
                    <article class="the-card">
                      <div class="the-card__media">

                        <?php if($data[0]['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon">
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)">

                          <img
                            loading="lazy"
                            src="<?= $data[0]['imagen_src']; ?>"
                            alt="<?= $data[0]['titulo']; ?>"
                            width="435"
                            height="230"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/230;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $data[0]['url']; ?>" class="the-card__permalink">
                            <?= $data[0]['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                </div>
              </div>

              <?php array_shift($data); ?>

              <div class="row">
                <?php foreach($data as $key => $value): ?>
                <div class="col-md-4">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="405"
                          height="277"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/277; --desktop-aspect-ratio: 405/277;"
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
            </div>
          </div>
        </section>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_8($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_8 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div
          class="mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--desktop-main-gap: 1.25rem;"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
            <?php if($extra['tipo_destacado'] === 1 && !empty($extra['url_destacado'])): ?>
            <?php elseif($extra['tipo_destacado'] === 2 && !empty($extra['senal_de_video_destacado'])): ?>
              <div class="main-grid__item main-grid__content" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                <div class="main-video | u-overflow:hidden u-border-radius">
                  <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $extra['senal_de_video_destacado'] ?>.html' -->
                </div>
              </div>
            <?php elseif($extra['tipo_destacado'] === 3 && !empty($extra['url_destacado'])): ?>
              <div class="main-grid__item main-grid__content" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                <div class="main-video | u-overflow:hidden u-border-radius">
                  <iframe
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    class="main-video__embed | u-responsive-video"
                    width="560" 
                    height="315" 
                    src="<?= $extra['url_destacado']; ?>" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    referrerpolicy="strict-origin-when-cross-origin" 
                    allowfullscreen>
                  </iframe>
                </div>
              </div>
            <?php endif; ?>

            <div class="main-grid__item main-grid__aside" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
              <div class="the-box" data-mobile-size="smaller" style="--main-color-bg: <?= $extra["color_box_post"]; ?>; --main-color-fg: <?= $extra["color_texto"]; ?>;" >
                <article class="the-card">
                  <div class="the-card__media">
                    <a href="<?= $data[0]["categoria_url"]; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $data[0]["categoria"]; ?></a >

                    <?php if($data[0]['post_format'] === 'video'): ?>
                    <span class="the-card__icon | the-circle-icon">
                      <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                      </svg>
                    </span>
                    <?php endif; ?>

                    <picture class="the-card__picture">
                      <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                      <img
                        loading="lazy"
                        src="<?= $data[0]["imagen_src"]; ?>"
                        alt="<?= $data[0]["titulo"]; ?>"
                        width="435"
                        height="272"
                        class="the-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/272;"
                      >
                    </picture>
                  </div>

                  <div class="the-card__caption">
                    <h2 class="the-card__title">
                      <a href="<?= $data[0]["url"]; ?>" class="the-card__permalink">
                        <?= $data[0]["titulo"]; ?>
                      </a>
                    </h2>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <div
          class="mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--desktop-main-gap: 1.25rem;"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
            <?php if($extra['tipo_destacado'] === 1 && !empty($extra['url_destacado'])): ?>
            <?php elseif($extra['tipo_destacado'] === 2 && !empty($extra['senal_de_video_destacado'])): ?>
              <div class="main-grid__item main-grid__content" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                <div class="main-video | u-overflow:hidden u-border-radius">
                  <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $extra['senal_de_video_destacado'] ?>.html' -->
                </div>
              </div>
            <?php elseif($extra['tipo_destacado'] === 3 && !empty($extra['url_destacado'])): ?>
              <div class="main-grid__item main-grid__content" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
                <div class="main-video | u-overflow:hidden u-border-radius">
                  <iframe
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    class="main-video__embed | u-responsive-video"
                    width="560" 
                    height="315" 
                    src="<?= $extra['url_destacado']; ?>" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    referrerpolicy="strict-origin-when-cross-origin" 
                    allowfullscreen>
                  </iframe>
                </div>
              </div>
            <?php endif; ?>

            <div class="main-grid__item main-grid__aside" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
              <div class="the-box" data-mobile-size="smaller" style="--main-color-bg: <?= $extra["color_box_post"]; ?>; --main-color-fg: <?= $extra["color_texto"]; ?>;" >
                <article class="the-card">
                  <div class="the-card__media">
                    <a href="<?= $data[0]["categoria_url"]; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $data[0]["categoria"]; ?></a >

                    <?php if($data[0]['post_format'] === 'video'): ?>
                    <span class="the-card__icon | the-circle-icon">
                      <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                      </svg>
                    </span>
                    <?php endif; ?>

                    <picture class="the-card__picture">
                      <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                      <img
                        loading="lazy"
                        src="<?= $data[0]["imagen_src"]; ?>"
                        alt="<?= $data[0]["titulo"]; ?>"
                        width="435"
                        height="272"
                        class="the-card__image | u-aspect-ratio"
                        style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/272;"
                      >
                    </picture>
                  </div>

                  <div class="the-card__caption">
                    <h2 class="the-card__title">
                      <a href="<?= $data[0]["url"]; ?>" class="the-card__permalink">
                        <?= $data[0]["titulo"]; ?>
                      </a>
                    </h2>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_9($data=[],$device='',$extra=[]){

      $html      = '';
      $i_for     = 0;
      $coun_post = count($data);
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_9 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div
          class="mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--desktop-main-gap: 1.25rem; --mobile-main-gap: 2rem;"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" data-template="news" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
            <div class="main-grid__item main-grid__content | mobile:-mx mobile:-my-start-24" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
              <article
                class="alt-card"
                data-roundness="true"
                data-stack="true"
                data-title-shadow="true"
                data-mobile-roundness="false"
                style="<?php if(!empty($extra['color_box_post'])): ?> --caption-color-bg: hsl(from <?= $extra['color_box_post'] ?> h s l / 88%); <?php endif; ?> <?php if(!empty($extra['color_texto'])): ?> --caption-color-fg: <?= $extra['color_texto'] ?>; <?php endif; ?>"
              >
                <div class="alt-card__media">
                  <picture class="alt-card__picture">
                    <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >
                    <img
                      <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $data[0]["imagen_src"]; ?>"
                      alt="<?= $data[0]["titulo"]; ?>"
                      width="897"
                      height="648"
                      class="alt-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 395/346; --desktop-aspect-ratio: 897/648;"
                    >
                  </picture>
                </div>

                <div class="alt-card__caption">
                  <h1 class="alt-card__title">
                    <a href="<?= $data[0]["url"]; ?>" class="alt-card__permalink">
                      <?= $data[0]["titulo"]; ?>
                    </a>
                  </h1>
                </div>
              </article>
            </div>

            <?php array_shift($data); ?>

            <div class="main-grid__item main-grid__aside | the-list | flex justify-between" data-roundness="true" 
              style="<?php if(!empty($extra['color_box_post'])): ?> --main-color-bg: <?= $extra['color_box_post'] ?>; <?php endif; ?>
                     <?php if(!empty($extra['color_texto'])): ?> --main-color-fg: <?= $extra['color_texto'] ?>; <?php endif; ?>
                     <?php if($extra['invertir_bloque']): ?>direction: ltr; <?php endif; ?> ">
              <?php foreach($data as $key => $value): ?>
              <article class="alt-card | the-list__item">
                <div class="alt-card__media">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>"
                    alt="<?= $value['titulo']; ?>"
                    width="334"
                    height="189"
                    loading="lazy"
                    class="alt-card__image | u-aspect-ratio"
                    style="--aspect-ratio: 334/189"
                  >
                </div>

                <div class="alt-card__caption">
                  <h2 class="alt-card__title">
                    <a href="<?= $value['url']; ?>" class="alt-card__permalink">
                      <?= $value['titulo']; ?>
                    </a>
                  </h2>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        
        <div
          class="mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>"
          style="--desktop-main-gap: 1.25rem; --mobile-main-gap: 2rem;"
        >

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
            <?= $this->titulo($extra); ?>
          <?php endif ?>

          <div class="main-grid" data-template="news" <?php if($extra['invertir_bloque']): ?> style="direction: rtl;" <?php endif; ?>>
            <div class="main-grid__item main-grid__content | mobile:-mx mobile:-my-start-24" <?php if($extra['invertir_bloque']): ?> style="direction: ltr;" <?php endif; ?>>
              <article
                class="alt-card"
                data-roundness="true"
                data-stack="true"
                data-title-shadow="true"
                data-mobile-roundness="false"
                style="<?php if(!empty($extra['color_box_post'])): ?> --caption-color-bg: hsl(from <?= $extra['color_box_post'] ?> h s l / 88%); <?php endif; ?> <?php if(!empty($extra['color_texto'])): ?> --caption-color-fg: <?= $extra['color_texto'] ?>; <?php endif; ?>"
              >
                <div class="alt-card__media">
                  <picture class="alt-card__picture">
                    <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >
                    <img
                      <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $data[0]["imagen_src"]; ?>"
                      alt="<?= $data[0]["titulo"]; ?>"
                      width="897"
                      height="648"
                      class="alt-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 395/346; --desktop-aspect-ratio: 897/648;"
                    >
                  </picture>
                </div>

                <div class="alt-card__caption">
                  <h1 class="alt-card__title">
                    <a href="<?= $data[0]["url"]; ?>" class="alt-card__permalink">
                      <?= $data[0]["titulo"]; ?>
                    </a>
                  </h1>
                </div>
              </article>
            </div>

            <?php array_shift($data); ?>

            <div class="main-grid__item main-grid__aside | the-list | flex justify-between" data-roundness="true" 
              style="<?php if(!empty($extra['color_box_post'])): ?> --main-color-bg: <?= $extra['color_box_post'] ?>; <?php endif; ?>
                     <?php if(!empty($extra['color_texto'])): ?> --main-color-fg: <?= $extra['color_texto'] ?>; <?php endif; ?>
                     <?php if($extra['invertir_bloque']): ?>direction: ltr; <?php endif; ?> ">
              <?php foreach($data as $key => $value): ?>
              <article class="alt-card | the-list__item">
                <div class="alt-card__media">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>"
                    alt="<?= $value['titulo']; ?>"
                    width="334"
                    height="189"
                    loading="lazy"
                    class="alt-card__image | u-aspect-ratio"
                    style="--aspect-ratio: 334/189"
                  >
                </div>

                <div class="alt-card__caption">
                  <h2 class="alt-card__title">
                    <a href="<?= $value['url']; ?>" class="alt-card__permalink">
                      <?= $value['titulo']; ?>
                    </a>
                  </h2>
                </div>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_superespecial($data=[],$device='',$extra=[]){

      $html      = '';

      $i_for     = 0;

      $coun_post = count($data);

      // var_dump($data); die();

      ob_start();

      ?>
      <!-- bloque_1 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <div class="main-hero <?= $extra['ultra_width']; ?> | mobile:py-start-36 mobile:py-end-36 | desktop:py-start-80 | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>" 
             style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?> ">
          <img
            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
            src="<?= $extra['image_fondo_desk']; ?>"
            alt="Imagen banner Super Especial"
            class="main-hero__image"
            aria-hidden="true"
          >

          <div class="main-hero__container | u-container">
            <?php foreach($data as $key => $value): ?>
            <article class="main-hero__card | main-hero-card | desktop:px-start-68">
              <a href="<?= $value['url']; ?>" title ="<?= $value['titulo']; ?>" class="main-hero-card__media">
                <picture class="main-hero-card__picture">
                  <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>"
                    alt="<?= $value['titulo']; ?>"
                    width="294"
                    height="226"
                    class="main-hero-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 243/187; --desktop-aspect-ratio: 294/226;"
                  >
                </picture>

                <?php if($value['post_format'] === 'video'): ?>
                <span class="main-hero-card__icon | the-circle-icon">
                  <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                  </svg>
                </span>
                <?php endif; ?>

              </a>

              <div class="main-hero-card__caption">
                <a href="<?= $value['categoria_url']; ?>" class="main-hero-card__category" title="<?= $value['categoria']; ?>"><?= $value['categoria']; ?></a>

                <h1 class="main-hero-card__title | all:my-start-4">
                  <a href="<?= $value['url']; ?>" class="main-hero-card__permalink" title="<?= $value['titulo']; ?>">
                    <?= $value['titulo']; ?>
                  </a>
                </h1>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <div class="main-hero <?= $extra['ultra_width']; ?> | mobile:py-start-36 mobile:py-end-36 | desktop:py-start-80 | mobile:<?= $extra["margen_sup_mobi"]; ?>  mobile:<?= $extra["margen_inf_mobi"]; ?> | desktop:<?= $extra["margen_sup_desk"]; ?> desktop:<?= $extra["margen_inf_desk"]; ?>" 
             style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?> ">
          <img
            <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
            src="<?= $extra['image_fondo_desk']; ?>"
            alt="Imagen banner Super Especial"
            class="main-hero__image"
            aria-hidden="true"
          >

          <div class="main-hero__container | u-container">
            <?php foreach($data as $key => $value): ?>
            <article class="main-hero__card | main-hero-card | desktop:px-start-68">
              <a href="<?= $value['url']; ?>" title ="<?= $value['titulo']; ?>" class="main-hero-card__media">
                <picture class="main-hero-card__picture">
                  <source srcset="<?= $value['imagen_src']; ?>" media="(max-width: 767px)" >
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>"
                    alt="<?= $value['titulo']; ?>"
                    width="294"
                    height="226"
                    class="main-hero-card__image | u-aspect-ratio"
                    style="--mobile-aspect-ratio: 243/187; --desktop-aspect-ratio: 294/226;"
                  >
                </picture>

                <?php if($value['post_format'] === 'video'): ?>
                <span class="main-hero-card__icon | the-circle-icon">
                  <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                  </svg>
                </span>
                <?php endif; ?>

              </a>

              <div class="main-hero-card__caption">
                <a href="<?= $value['categoria_url']; ?>" class="main-hero-card__category" title="<?= $value['categoria']; ?>"><?= $value['categoria']; ?></a>

                <h1 class="main-hero-card__title | all:my-start-4">
                  <a href="<?= $value['url']; ?>" class="main-hero-card__permalink" title="<?= $value['titulo']; ?>">
                    <?= $value['titulo']; ?>
                  </a>
                </h1>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </div>

      <?php

      endif;

      $html = ob_get_contents();

      ob_end_clean();

      return $html;

    }

    function bloque_anidado($data=[],$device='',$extra=[]){

        $html      = '';

        // var_dump($extra); die();

        ob_start();

        ?>
        <!-- bloque_anidado -->
        <?php if($device=='desktop' /* && count($data)>0 */ ): ?>

          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <div class="main-grid__item | main-grid__aside | mobile:my-start-36" >
              <div class="the-box"  style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?>;">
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
                        <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $data[0]['imagen_src'] ?>"
                          alt="<?= $data[0]['titulo'] ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $data[0]['url'] ?>" class="the-card__permalink">
                          <strong class="the-card__mark | u-font-weight:700"
                            ><?= $data[0]['hora'] ?>
                          </strong><?= $data[0]['titulo'] ?>
                        </a>
                      </h2>
                    </div>
                  </article>

                  <?php array_shift($data); ?>

                  <?php foreach($data as $key => $value): ?>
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

              <?php if($extra['activar_destacado']): ?>
                <?php if($extra['tipo_destacado'] === 1 && !empty($extra['entrada_destacada'])): ?>

                  <?php foreach($extra['entrada_destacada'] as $key => $value_dest): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <article class="the-card">
                      <div class="the-card__media">
                        <a href="<?= $value_dest['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value_dest['categoria']; ?></a>

                        <?php if($value['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon">
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $value_dest['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            loading="lazy"
                            src="<?= $value_dest['imagen_src']; ?>"
                            alt="<?= $value_dest['titulo']; ?>"
                            width="435"
                            height="278"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $value_dest['url']; ?>" class="the-card__permalink">
                            <?= $value_dest['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                  <?php endforeach; ?>
                <?php elseif($extra['tipo_destacado'] === 2 && !empty($extra['senal_de_video_destacado'])): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $extra['senal_de_video_destacado'] ?>.html' -->
                  </div>
                <?php elseif($extra['tipo_destacado'] === 3 && !empty($extra['url_destacado'])): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <iframe
                      <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      class="main-video__embed | u-responsive-video"
                      width="560" 
                      height="315" 
                      src="<?= $extra['url_destacado']; ?>" 
                      title="video iframe" 
                      frameborder="0" 
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                      referrerpolicy="strict-origin-when-cross-origin" 
                      allowfullscreen>
                    </iframe>
                  </div>
                <?php endif; ?>
              <?php endif; ?>

            </div>
          <?php endif; ?>

        <?php elseif($device=='mobile' /*&& count($data)>0*/ ): ?>

          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <div class="main-grid__item | main-grid__aside | mobile:my-start-36" >
              <div class="the-box"  style="--main-color-bg: <?= $extra['color_fondo']; ?>; --main-color-fg: <?= $extra['color_texto']; ?>;">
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
                        <source srcset="<?= $data[0]['imagen_src']; ?>" media="(max-width: 767px)" >

                        <img
                          loading="lazy"
                          src="<?= $data[0]['imagen_src'] ?>"
                          alt="<?= $data[0]['titulo'] ?>"
                          width="435"
                          height="278"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 313/210; --desktop-aspect-ratio: 435/278;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $data[0]['url'] ?>" class="the-card__permalink">
                          <strong class="the-card__mark | u-font-weight:700"
                            ><?= $data[0]['hora'] ?>
                          </strong><?= $data[0]['titulo'] ?>
                        </a>
                      </h2>
                    </div>
                  </article>

                  <?php array_shift($data); ?>

                  <?php foreach($data as $key => $value): ?>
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

              <?php if($extra['activar_destacado']): ?>
                <?php if($extra['tipo_destacado'] === 1 && !empty($extra['entrada_destacada'])): ?>

                  <?php foreach($extra['entrada_destacada'] as $key => $value_dest): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <article class="the-card">
                      <div class="the-card__media">
                        <a href="<?= $value_dest['categoria_url']; ?>" class="the-card__bag | the-bag" data-color="primary" ><?= $value_dest['categoria']; ?></a>

                        <?php if($value['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon">
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $value_dest['imagen_src']; ?>" media="(max-width: 767px)" >

                          <img
                            loading="lazy"
                            src="<?= $value_dest['imagen_src']; ?>"
                            alt="<?= $value_dest['titulo']; ?>"
                            width="435"
                            height="278"
                            class="the-card__image | u-aspect-ratio"
                            style="--mobile-aspect-ratio: 315/192; --desktop-aspect-ratio: 435/278;"
                          >
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $value_dest['url']; ?>" class="the-card__permalink">
                            <?= $value_dest['titulo']; ?>
                          </a>
                        </h2>
                      </div>
                    </article>
                  </div>
                  <?php endforeach; ?>
                <?php elseif($extra['tipo_destacado'] === 2 && !empty($extra['senal_de_video_destacado'])): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $extra['senal_de_video_destacado'] ?>.html' -->
                  </div>
                <?php elseif($extra['tipo_destacado'] === 3 && !empty($extra['url_destacado'])): ?>
                  <div class="the-box | all:my-start-28" data-mobile-size="smaller" style="--main-color-bg: <?= $extra['color_box_post'] ?>; --main-color-fg: <?= $extra['color_texto']; ?>;" >
                    <iframe
                      <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      class="main-video__embed | u-responsive-video"
                      width="560" 
                      height="315" 
                      src="<?= $extra['url_destacado']; ?>" 
                      title="video iframe" 
                      frameborder="0" 
                      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                      referrerpolicy="strict-origin-when-cross-origin" 
                      allowfullscreen>
                    </iframe>
                  </div>
                <?php endif; ?>
              <?php endif; ?>

            </div>
          <?php endif; ?>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        // var_dump($html); die();

        return $html;

    }

    function bloque_publicidad($data=[],$device=''){

        $html      = '';

        ob_start();

        ?>
        <!-- Bloque Publicidad -->
        <?php if($device=='desktop' /*&& isset($data['banner_d']) && !empty($data['banner_d'])*/ ): ?>

          <div class="u-the-banner | mobile:<?= $data["margen_sup_mobi"]; ?>  mobile:<?= $data["margen_inf_mobi"]; ?> | desktop:<?= $data["margen_sup_desk"]; ?> desktop:<?= $data["margen_inf_desk"]; ?>" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 970px; height: 250px; position: absolute;"></div>
            <?php echo $data['banner_d'] ?>
          </div>

        <?php elseif($device=='mobile' && isset($data['banner_m']) && !empty($data['banner_m']) ): ?>   

          <div class="u-the-banner | mobile:<?= $data["margen_sup_mobi"]; ?>  mobile:<?= $data["margen_inf_mobi"]; ?> | desktop:<?= $data["margen_sup_desk"]; ?> desktop:<?= $data["margen_inf_desk"]; ?>" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 90px; position: absolute;"></div>
            <?php echo $data['banner_m'] ?>
          </div>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        return $html;

    }

    function titulo($extra){

      $html      = '';
      // var_dump($extra); die();
      $me_ttl = $extra["diseño_bloque"] == 9 ? '32' : '8';
      ob_start();

      ?>

      <?php if ($extra["tipo_titulo"] === 1 ): ?>

        <header class="main-section__header | mobile:my-end-<?= $me_ttl; ?> | desktop:my-end-16">
          <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
          <h2 class="main-section__title | the-title" style="--main-color-fg: <?= $extra["color_titulo"]; ?>;"><?= $extra["titulo_bloque"] ;?></h2>
          <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
        </header>

      <?php elseif($extra["tipo_titulo"] === 2): ?>

        <header class="main-section__header | mobile:my-end-<?= $me_ttl; ?> | desktop:my-end-16">
          <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
          <img loading="lazy" src="<?= $extra["imagen_titulo"] ;?>" alt="Imagen Titulo <?= $extra["titulo_bloque"]; ?>" class="main-hero__logo | u-img" width="313" height="54" style="--desk-w: 19.5625rem;">
          <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
        </header>

      <?php elseif($extra["tipo_titulo"] === 3): ?>
        <header class="main-section__header | mobile:my-end-28 | desktop:my-end-40 desktop:px-start-36" >
          <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <svg
              alt="<?= $extra["id_svg_titulo"]; ?>"
              aria-hidden="true"
              class="main-section__icon | u-img"
              height="46"
              style="--mobile-width: 11.875rem; --desktop-width: 17.6875rem;"
              width="214"
            >
              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#<?= $extra["id_svg_titulo"]; ?>"></use>
            </svg>
          <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
        </header>

      <?php endif; ?>

      <?php

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

  

}