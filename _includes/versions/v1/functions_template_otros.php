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

      <!--#if expr="$html_content != basic" -->
  
      <?php if($device=='desktop' && $url!='' ): ?>

        <article class="main-card | all:my-end-16">
          <div class="main-card__media | js-iframe-envivo" data-url="<?= $url; ?>" data-det="<?= $datos['detalle'] ?>">
            <svg id="btn-play" style="color: white;">
              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#circle-play"></use>
            </svg>
          </div>

          <h2 class="main-card__title">
            <span class="">
              <?= $datos['detalle'] ?>
            </span>
          </h2>
        </article>

  
      <?php elseif($device=='mobile' && $url!='' ): ?>
  
        <article class="main-card | all:my-end-16">
          <div class="main-card__media | js-iframe-envivo" data-url="<?= $url; ?>" data-det="<?= $datos['detalle'] ?>">
            <svg id="btn-play" style="color: white;">
              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#circle-play"></use>
            </svg>
          </div>

          <h2 class="main-card__title">
            <span class="">
              <?= $datos['detalle'] ?>
            </span>
          </h2>
        </article>
  
      <?php endif; ?>

      <!--#endif -->
  
      <?php  
  
      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function __bloque_mas_vistas_sidebar($data=[],$device='', $datos_extras=[]){

        $html      = '';
        ob_start();
        ?>

        <?php if($device=='desktop' && count($data)>0): ?>

          <div class="_col-md-3 | mob:my-start-16">
            <section id="lo-ultimo" class="main-section | all:my-end-32">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">Lo Último</h2>
              </header>

              <div class="main-section__body">
                <article class="main-card | all:my-end-16">
                  <div class="main-card__media">
                    <a href="#1" class="main-card__button main-card-button">
                      <i
                        class="main-card-button__icon | fa-solid fa-volume-xmark"
                        aria-hidden="true"
                      ></i>
                      Activar sonido
                    </a>

                    <img
                      loading="lazy"
                      src="https://placehold.co/316x178"
                      alt="{title}"
                      width="316"
                      height="178"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán
                      para “erradicar” violencia en el fútbol: Se conformará
                      una mesa técnica
                    </a>
                  </h2>
                </article>

                <article
                  class="main-card | all:my-end-16"
                  data-orientation="lateral"
                >
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/120x68"
                      alt="{title}"
                      width="120"
                      height="68"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán
                      para “erradicar” violencia en el fútbol: Se conformará
                      una mesa técnica
                    </a>
                  </h2>
                </article>

                <article
                  class="main-card | all:my-end-16"
                  data-orientation="lateral"
                >
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/120x68"
                      alt="{title}"
                      width="120"
                      height="68"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán
                      para “erradicar” violencia en el fútbol: Se conformará
                      una mesa técnica
                    </a>
                  </h2>
                </article>

                <article class="main-card" data-orientation="lateral">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/120x68"
                      alt="{title}"
                      width="120"
                      height="68"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán
                      para “erradicar” violencia en el fútbol: Se conformará
                      una mesa técnica
                    </a>
                  </h2>
                </article>
              </div>
            </section>

            <section id="lo-mas-leido" class="main-section">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">
                  Lo más leído
                </h2>
              </header>

              <div class="main-section__body">
                <ul
                  class="main-list | all:my-start-24"
                  data-type="unnumbered"
                  data-counter="true"
                >
                  <li class="main-list__item">
                    <a href="#" class="main-list__link"
                      >FBI conducts search at John Bolton’s home as part of
                      resumed national security investigation</a
                    >
                  </li>

                  <li class="main-list__item">
                    <a href="#" class="main-list__link"
                      >No new detainees can be brought to ‘Alligator
                      Alcatraz,’ which a federal judge is effectively ...</a
                    >
                  </li>

                  <li class="main-list__item">
                    <a href="#" class="main-list__link"
                      >The US undocumented immigrant population reached a
                      record in 2023</a
                    >
                  </li>

                  <li class="main-list__item">
                    <a href="#" class="main-list__link"
                      >Fact check: Trump and the case of the nonexistent
                      $600 billion EU ‘gift’</a
                    >
                  </li>

                  <li class="main-list__item">
                    <a href="#" class="main-list__link"
                      >Cracker Barrel stock tanks after unveiling a
                      controversial logo change</a
                    >
                  </li>
                </ul>
              </div>
            </section>
          </div>

          <div class="highlight-section__item">

            <?php if(!empty($datos_extras['nota_senal_superior'])){ ?>
              <!-- SEÑAL SUPERIOR -->
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?php echo $datos_extras['nota_senal_superior'] ?>.html' -->
            <?php } ?>

            <?php if(!empty($datos_extras['banner'])){ ?>
              <div class="u-the-banner | all:my-end-68">
                <?php echo $datos_extras['banner']; ?>
              </div>
            <?php } ?>

            <section id="notas-relacionada" class="main-section | all:my-end-56">
              <header class="main-section__header">
                <h3 class="main-section__title the-title" data-border data-size="medium">Noticias Destacadas</h3>
              </header>

              <div class="main-section__body | all:my-start-40 all:-my-end-16">

                <?php foreach($data as $key=>$value): ?>

                    <article class="main-card" data-orientation="vertical" data-size="medium" data-no-img>
                      <div class="main-card__caption">
                        <a href="<?=$value["categoria_url"];?>" class="main-card__bag the-bag" data-color="red" style="--border-color: {{category_color}}"><?=$value["categoria"];?></a>

                        <time datetime="" class="main-card__date | mb-end-auto"><?=$value["fecha"];?></time>

                        <h2 class="main-card__title">
                          <a href="<?=$value["url"];?>" class="main-card__permalink">
                            <?= esc_attr($value["titulo"]); ?>
                          </a>
                        </h2>
                      </div>
                    </article>

                    <hr class="u-separator | all:my-16" />

                <?php endforeach; ?>

              </div>
            </section>

            <?php if(!empty($datos_extras['banner'])){ ?>
              <div class="u-the-banner | all:my-end-52">
                <?php echo $datos_extras['banner_2']; ?>
              </div>
            <?php } ?>

            <?php if(!empty($datos_extras['nota_senal_inferior'])){ ?>
              <!-- SEÑAL INFERIOR -->
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?php echo $datos_extras['nota_senal_inferior'] ?>.html' -->
            <?php } ?>

          </div>

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <div class="highlight-section__item">

            <?php if(!empty($datos_extras['nota_senal_superior'])){ ?>
              <!-- SEÑAL SUPERIOR -->
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?php echo $datos_extras['nota_senal_superior'] ?>.html' -->
            <?php } ?>

            <?php if(!empty($datos_extras['banner'])){ ?>
              <div class="u-the-banner | all:my-end-68">
                <?php echo $datos_extras['banner']; ?>
              </div>
            <?php } ?>

            <section id="notas-relacionada" class="main-section | all:my-end-56">
              <header class="main-section__header">
                <h3 class="main-section__title the-title" data-border data-size="medium">Noticias Destacadas</h3>
              </header>

              <div class="main-section__body | all:my-start-40 all:-my-end-16">

                <?php foreach($data as $key=>$value): ?>

                    <article class="main-card" data-orientation="vertical" data-size="medium" data-no-img>
                      <div class="main-card__caption">
                        <a href="<?=$value["categoria_url"];?>" class="main-card__bag the-bag" data-color="red" style="--border-color: {{category_color}}"><?=$value["categoria"];?></a>

                        <time datetime="" class="main-card__date | mb-end-auto"><?=$value["fecha"];?></time>

                        <h2 class="main-card__title">
                          <a href="<?=$value["url"];?>" class="main-card__permalink">
                            <?= esc_attr($value["titulo"]); ?>
                          </a>
                        </h2>
                      </div>
                    </article>

                    <hr class="u-separator | all:my-16" />

                <?php endforeach; ?>

              </div>
            </section>

            <?php if(!empty($datos_extras['banner'])){ ?>
              <div class="u-the-banner | all:my-end-52">
                <?php echo $datos_extras['banner_2']; ?>
              </div>
            <?php } ?>

            <?php if(!empty($datos_extras['nota_senal_inferior'])){ ?>
              <!-- SEÑAL INFERIOR -->
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?php echo $datos_extras['nota_senal_inferior'] ?>.html' -->
            <?php } ?>

          </div>
        
        <?php
        endif;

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

          <div class="_col-md-3 | mob:my-start-16">

            <?php if(!empty($datos_extras['banner'])): ?>
              <!-- BANNER SUPERIOR -->
              <div class="mob:hide | u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner']; ?>
              </div>
            <?php endif; ?>

            <?php if(!empty($data['mas_vistos'])): ?>
            <section id="lo-ultimo" class="main-section | all:my-end-32">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">Lo Último</h2>
              </header>

              <div class="main-section__body">

                <?php if(!empty($datos_extras['senal_lateral'])): ?>
                  <!-- SEÑAL VIDEO -->
                  <div class="desk:my-28" >
                    <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $datos_extras['senal_lateral'] ?>.html' -->
                  </div>
                <?php endif; ?>

                <?php foreach($data['mas_vistos'] as $key=>$value): ?>
                  <article class="main-card | all:my-end-16" data-orientation="lateral" >
                    <div class="main-card__media">
                      <img
                        loading="lazy"
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="120"
                        height="68"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="<?= $value['url']; ?>" title="<?= $value['titulo']; ?>" class="main-card__link">
                        <?= $value['titulo']; ?>
                      </a>
                    </h2>
                  </article>
                <?php endforeach; ?>

              </div>
            </section>
            <?php endif; ?>

            <?php if(!empty($data['destacados'])): ?>
            <section id="lo-mas-leido" class="main-section">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">
                  Lo más leído
                </h2>
              </header>

              <div class="main-section__body">
                <ul class="main-list | all:my-start-24" data-type="unnumbered" data-counter="true" >

                  <?php foreach($data['destacados'] as $key=>$value): ?>
                  <li class="main-list__item">
                    <a href="<?=$value["url"];?>" class="main-list__link">
                      <?=$value["titulo"];?>
                    </a>
                  </li>
                  <?php endforeach; ?>

                </ul>
              </div>
            </section>
            <?php endif; ?>

            <?php if(!empty($datos_extras['banner_2'])){ ?>
              <div class="mob:hide | u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner_2']; ?>
              </div>
            <?php } ?>

          </div>


        <?php elseif($device=='mobile' /* && count($data)>0 */ ): ?>

          <div class="_col-md-3 | mob:my-start-16">

            <?php if(!empty($datos_extras['banner'])): ?>
              <!-- BANNER SUPERIOR -->
              <div class="mob:hide | u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner']; ?>
              </div>
            <?php endif; ?>

            <?php if(!empty($data['mas_vistos'])): ?>
            <section id="lo-ultimo" class="main-section | all:my-end-32">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">Lo Último</h2>
              </header>

              <div class="main-section__body">

                <?php if(!empty($datos_extras['senal_lateral'])): ?>
                  <!-- SEÑAL VIDEO -->
                  <div class="desk:my-28" >
                    <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $datos_extras['senal_lateral'] ?>.html' -->
                  </div>
                <?php endif; ?>

                <?php foreach($data['mas_vistos'] as $key=>$value): ?>
                  <article class="main-card | all:my-end-16" data-orientation="lateral" >
                    <div class="main-card__media">
                      <img
                        loading="lazy"
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="120"
                        height="68"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="<?= $value['url']; ?>" title="<?= $value['titulo']; ?>" class="main-card__link">
                        <?= $value['titulo']; ?>
                      </a>
                    </h2>
                  </article>
                <?php endforeach; ?>

              </div>
            </section>
            <?php endif; ?>

            <?php if(!empty($data['destacados'])): ?>
            <section id="lo-mas-leido" class="main-section">
              <header class="main-section__header | all:my-end-20">
                <h2 class="the-title | main-section__title">
                  Lo más leído
                </h2>
              </header>

              <div class="main-section__body">
                <ul class="main-list | all:my-start-24" data-type="unnumbered" data-counter="true" >

                  <?php foreach($data['destacados'] as $key=>$value): ?>
                  <li class="main-list__item">
                    <a href="<?=$value["url"];?>" class="main-list__link">
                      <?=$value["titulo"];?>
                    </a>
                  </li>
                  <?php endforeach; ?>

                </ul>
              </div>
            </section>
            <?php endif; ?>

            <?php if(!empty($datos_extras['banner_2'])){ ?>
              <div class="mob:hide | u-the-banner | all:my-start-60 all:my-end-60" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                <?php echo $datos_extras['banner_2']; ?>
              </div>
            <?php } ?>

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

          <figure
              class="main-article-content__author main-article-author | u-position:relative | mob:mx-start-16 mob:my-end-24 | desk:my-start-64"
            >
              <img
                loading="lazy"
                src="<?= $data_autor['imagen'] ?>"
                alt="<?= $data_autor['name'] ?>"
                width="106"
                height="106"
                class="main-article-author__image | u-aspect-ratio"
                style="--aspect: 106/106"
              >

              <figcaption class="main-article-author__caption">
                <strong class="main-article-author__title">
                  <a href="<?= $data_autor['url'] ?>" class="main-article-author__permalink | u-cover:link">Por <?= $data_autor['name'] ?></a>
                </strong>

                <p class="main-article-author__text"><?= $data_autor['cargo'] ?></p>
              </figcaption>
            </figure>

        <?php elseif($device=='mobile' && count($data_autor)>0 ): ?>

            <figure
              class="main-article-content__author main-article-author | u-position:relative | mob:mx-start-16 mob:my-end-24 | desk:my-start-64"
            >
              <img
                loading="lazy"
                src="<?= $data_autor['imagen'] ?>"
                alt="<?= $data_autor['name'] ?>"
                width="106"
                height="106"
                class="main-article-author__image | u-aspect-ratio"
                style="--aspect: 106/106"
              >

              <figcaption class="main-article-author__caption">
                <strong class="main-article-author__title">
                  <a href="<?= $data_autor['url'] ?>" class="main-article-author__permalink | u-cover:link">Por <?= $data_autor['name'] ?></a>
                </strong>

                <p class="main-article-author__text"><?= $data_autor['cargo'] ?></p>
              </figcaption>
            </figure>

        <?php
        endif;
        $html = ob_get_contents();
        ob_end_clean();
        return $html;
    }
  

}