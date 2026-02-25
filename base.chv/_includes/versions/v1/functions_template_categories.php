<?php

/**
* TEMPLATE CHV CATEGORIES
*/
class templateBlogDPSCategories
{

    function __construct()
    {
    }

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS HOME HTML BOX
    // *******************************************************************************************************
    // *******************************************************************************************************

    function example($post=[],$posts_relacionados=[],$device=''){

        $value = $post;

        $html      = '';
        ob_start();

        ?>

        <?php if($device=='desktop' && count($post)>0 ): ?>

            <section class="_col-md-8">
                <figure class="the-card">

                    <!-- IMAGE -->
                    <a href="<?=$value["url"];?>" class="the-card__wrapper">
                        <img loading="lazy" src="<?=$value["imagen_src"];?>" alt="<?=esc_attr($value['titulo']);?>" class="the-card__media u-aspect-16-9" >
                        
                        <?php if($value["post_format"]=="video"): ?>

                            <span class="the-card__icon u-icon">
                                <i class="u-icon__item chv-icon-play" aria-hidden="true"></i>
                            </span>

                        <?php elseif($value["post_format"]=="gallery"): ?>

                            <span class="the-card__icon u-icon">
                                <i class="u-icon__item chv-icon-album" aria-hidden="true"></i>
                            </span>

                        <?php endif ; ?>

                    </a>

                    <figcaption class="the-card__caption">
                        <a href="<?=$value['tag_primario_url'];?>" class="the-card__category the-card__category--no-border u-fw-500"><?=$value['tag_primario'];?></a>

                        <h2 class="the-card__title the-card__title--bigger u-fw-500">
                            <a href="<?=$value["url"];?>" class="the-card__permalink u-dots-3">
                                <?=$value["titulo"];?>
                            </a>
                        </h2>
                    </figcaption>
                </figure>

                <?php if(is_array($posts_relacionados) && count($posts_relacionados)>0) :?>

                    <ul class="headlines-list common:margin-top-30">

                        <?php foreach($posts_relacionados as $key=>$value): ?>

                            <li class="headlines-list__item">
                                <i class="headlines-list__icon chv-icon-next" aria-hidden="true"></i>

                                <a href="<?=$value["url"];?>">
                                    <h2 class="headlines-list__title u-dots-2">
                                        <?=$value["titulo"];?>
                                    </h2>
                                </a>
                            </li>

                        <?php endforeach; ?>

                    </ul>

                <?php endif; ?>
                        
            </section>

        <?php elseif($device=='mobile' && count($post)>0 ): ?>

            <figure class="m-main-card mobile:margin-bottom-15 desktop:margin-bottom-20">
                <a href="<?=$value["url"];?>" class="m-main-card__media">
                    <img loading="lazy" src="<?=$value["imagen_src"];?>" alt="<?=esc_attr($value['titulo']);?>" class="m-main-card__image u-aspect-16-9"  />

                    <?php if($value["post_format"]=="video"): ?>

                        <span class="m-main-card__icon u-icon">
                            <i class="u-icon__item chv-icon-play" aria-hidden="true"></i>
                        </span>

                    <?php elseif($value["post_format"]=="gallery"): ?>

                        <span class="m-main-card__icon u-icon">
                            <i class="u-icon__item chv-icon-album" aria-hidden="true"></i>
                        </span>

                    <?php endif ; ?>

                </a>

                <figcaption class="m-main-card__caption">
                    <a href="<?=$value['tag_primario_url'];?>" class="m-main-card__category"><?=$value['tag_primario'];?></a>

                    <h1 class="m-main-card__title u-fw-500">
                        <a href="<?=$value["url"];?>" class="m-main-card__permalink u-dots-3">
                            <?=$value["titulo"];?>
                        </a>
                    </h1>
                </figcaption>
            </figure>

            <?php if(is_array($posts_relacionados) && count($posts_relacionados)>0) :?>

                <ul class="headlines-list mobile:margin-top-15 desktop:margin-top-20 mobile:margin-bottom-30 desktop:margin-bottom-30">

                    <?php foreach($posts_relacionados as $key=>$value): ?>

                        <li class="headlines-list__item">
                            <i class="headlines-list__icon chv-icon-next" aria-hidden="true"></i>

                            <a href="<?=$value["url"];?>">
                                <h2 class="headlines-list__title u-dots-3">
                                    <?=$value["titulo"];?>
                                </h2>
                            </a>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }


    function category_default($posts=[],$device='',$slug=''){

        global $wpdb, $site_url, $image_url, $search_url;
        $html      = '';
        ob_start();

        ?>

        <?php if($device=='desktop' && count($posts)>0 ): ?>

          <?php foreach($posts as $key=>$value): ?>

            <div class="col-sm-6 col-md-3">
              <article class="the-card">
                <div class="the-card__media">

                  <?php if($value['post_format'] === 'video'): ?>
                    <span class="the-card__icon | the-circle-icon" >
                      <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                      </svg>
                    </span>
                  <?php endif; ?>


                  <picture class="the-card__picture">
                    <source
                      srcset="<?php echo $value['imagen_src'] ?>"
                      media="(max-width: 767px)"
                    >
                    <img
                      loading="lazy"
                      src="<?php echo $value['imagen_src'] ?>"
                      alt="<?php echo $value['titulo'] ?>"
                      width="297"
                      height="226"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 297/226;"
                    >
                  </picture>
                </div>

                <div class="the-card__caption">
                  <h2 class="the-card__title">
                    <a href="<?php echo $value['url'] ?>" class="the-card__permalink">
                      <?php echo $value['titulo'] ?>
                    </a>
                  </h2>
                </div>
              </article>
            </div>

          <?php endforeach; ?>

        <?php elseif($device=='mobile' && count($posts)>0 ): ?>
            
          <?php foreach($posts as $key=>$value): ?>

            <div class="col-sm-6 col-md-3">
              <article class="the-card">
                <div class="the-card__media">

                  <?php if($value['post_format'] === 'video'): ?>
                    <span class="the-card__icon | the-circle-icon" >
                      <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                        <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                      </svg>
                    </span>
                  <?php endif; ?>


                  <picture class="the-card__picture">
                    <source
                      srcset="<?php echo $value['imagen_src'] ?>"
                      media="(max-width: 767px)"
                    >
                    <img
                      loading="lazy"
                      src="<?php echo $value['imagen_src'] ?>"
                      alt="<?php echo $value['titulo'] ?>"
                      width="297"
                      height="226"
                      class="the-card__image | u-aspect-ratio"
                      style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 297/226;"
                    >
                  </picture>
                </div>

                <div class="the-card__caption">
                  <h2 class="the-card__title">
                    <a href="<?php echo $value['url'] ?>" class="the-card__permalink">
                      <?php echo $value['titulo'] ?>
                    </a>
                  </h2>
                </div>
              </article>
            </div>

          <?php endforeach; ?>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function __programas_default($data=[],$device='', $paginador=false, $temporada=1, $seccion='', $slug_category=''){

        $html      = '';
        ob_start();
        ?>

        <?php if($device=='desktop' && count($data)>0): ?>

          <section class="main-section | u-overflow-hidden | mobile:padding-block-start-32 desktop:padding-block-start-40">
            <div class="main-section__body">
              <?php if ($paginador && $temporada > 1): ?>
                <div class="main-select-wrapper | all:margin-block-end-40">
                  <select name="temporada" id="selector-temporada" class="u-text-uppercase | main-select-wrapper__element main-select">
                    <?php for ($i=$temporada; $i > 0 ; $i--): ?>
                      <option value="/type/temporada--<?php echo $i; ?>/category/<?php echo $slug_category; ?>/">Temporada <?php echo $i; ?></option>
                    <?php endfor ?>
                  </select>

                  <i class="main-select-wrapper__icon | fa-solid fa-angle-down"></i>
                </div>
              <?php endif ?>
              <div class="main-card-list | _row">
                
                <?php foreach($data as $key=>$value): ?>
                  <figure class="main-card-list__item main-card main-card--padding | _col-sm-6 _col-md-4 <?php if ($value['post_format'] != 'video'): ?> main-card--secondary <?php endif ?>">
                    <a href="<?php echo $value['url']; ?>" class="main-card__media">
                      <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?=esc_attr($value['titulo']);?>" class="main-card__image" >
                      <?php if($value['post_format'] == 'video'):?>
                          <i class="main-card__icon | fa-regular fa-circle-play" aria-hidden="true"></i>
                      <?php endif; ?>
                    </a>

                    <figcaption class="main-card__caption">
                      <strong class="main-card__title">
                        <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                          <h3 class="u-fw-700 u-fs-inherit"><?php echo $value['titulo']; ?></h3><br />
                          <?php echo $value['extracto']; ?>
                        </a>
                      </strong>

                    </figcaption>
                  </figure>

                  <?php if ($key == 1): ?>
                    <div class="main-card-list__item main-card main-card--banner main-card--padding | mobile:padding-block-start-16 mobile:padding-block-end-16 | _col-md-4">
                      <div class="u-the-banner">
                        <div
                          class="rtb_slot" 
                          data-adunit="Middle"
                          data-slot="/267164699/latina/Middle"
                          data-section="<!--#echo encoding='none' var='page_portada_slug' default='' -->"
                          data-tipo="interior"
                          data-refresh="true"
                          data-dimensions="[300, 250]"
                          data-sizemapping="mappingbox"
                        ></div>
                      </div>
                    </div>  
                  <?php endif ?>

                <?php endforeach; ?>
                
              </div>

              <?php if ($paginador): ?>

                <div class="main-pagination-buttons | u-text-uppercase | all:margin-block-start-32">
                  <?php if ($temporada > 1): ?>
                    <a href="/type/temporada<?php if ($temporada > 1): ?>--<?php echo $temporada ?><?php endif ?>/category/<?php echo $slug_category; ?>/" class="main-pagination-buttons__item main-pagination-buttons__item--bigger is-actived">
                      <span class="main-pagination-buttons__label">Ver más</span>
                      <i class="main-pagination-buttons__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  <?php else: ?>
                    <a href="<?php echo $seccion; ?>" class="main-pagination-buttons__item main-pagination-buttons__item--bigger is-actived">
                      <span class="main-pagination-buttons__label">Ver más</span>
                      <i class="main-pagination-buttons__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  <?php endif ?>
                  
                </div>

              <?php else: ?>

                <div class="u-text-align-end | mobile:margin-block-start-24 desktop:margin-block-start-20">
                  <a href="<?php echo $seccion; ?>" class="alt-button | u-text-uppercase">
                    <i class="alt-button__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    <span class="alt-button__label">Ver más</span>
                  </a>
                </div>
                
              <?php endif ?>

            </div>
          </section>
          

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section class="main-section | u-overflow-hidden | mobile:padding-block-start-32 desktop:padding-block-start-40">
            <div class="main-section__body">
              <?php if ($paginador && $temporada > 1): ?>
                <div class="main-select-wrapper | all:margin-block-end-40">
                  <select name="temporada" id="selector-temporada" class="u-text-uppercase | main-select-wrapper__element main-select">
                    <?php for ($i=$temporada; $i > 0 ; $i--): ?>
                      <option value="/type/temporada--<?php echo $i; ?>/category/<?php echo $slug_category; ?>/">Temporada <?php echo $i; ?></option>
                    <?php endfor ?>
                  </select>

                  <i class="main-select-wrapper__icon | fa-solid fa-angle-down"></i>
                </div>
              <?php endif ?>
              <div class="main-card-list | _row">
                
                <?php foreach($data as $key=>$value): ?>
                  <figure class="main-card-list__item main-card main-card--padding | _col-sm-6 _col-md-4 <?php if ($value['post_format'] != 'video'): ?> main-card--secondary <?php endif ?>">
                    <a href="<?php echo $value['url']; ?>" class="main-card__media">
                      <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?=esc_attr($value['titulo']);?>" class="main-card__image" >
                      <?php if($value['post_format'] == 'video'):?>
                          <i class="main-card__icon | fa-regular fa-circle-play" aria-hidden="true"></i>
                      <?php endif; ?>
                    </a>

                    <figcaption class="main-card__caption">
                      <strong class="main-card__title">
                        <a href="<?php echo $value['url']; ?>" class="main-card__permalink">
                          <h3 class="u-fw-700 u-fs-inherit"><?php echo $value['titulo']; ?></h3><br />
                          <?php echo $value['extracto']; ?>
                        </a>
                      </strong>

                    </figcaption>
                  </figure>

                  <?php if ($key == 1): ?>
                    <div class="main-card-list__item main-card main-card--banner main-card--padding | mobile:padding-block-start-16 mobile:padding-block-end-16 | _col-md-4">
                      <div class="u-the-banner">
                        <div
                          class="rtb_slot" 
                          data-adunit="Middle"
                          data-slot="/267164699/latina/Middle"
                          data-section="<!--#echo encoding='none' var='page_portada_slug' default='' -->"
                          data-tipo="interior"
                          data-refresh="true"
                          data-dimensions="[300, 250]"
                          data-sizemapping="mappingbox"
                        ></div>
                      </div>
                    </div>  
                  <?php endif ?>

                <?php endforeach; ?>
                
              </div>

              <?php if ($paginador): ?>

                <div class="main-pagination-buttons | u-text-uppercase | all:margin-block-start-32">
                  <?php if ($temporada > 1): ?>
                    <a href="/type/temporada<?php if ($temporada > 1): ?>--<?php echo $temporada ?><?php endif ?>/category/<?php echo $slug_category; ?>/" class="main-pagination-buttons__item main-pagination-buttons__item--bigger is-actived">
                      <span class="main-pagination-buttons__label">Ver más</span>
                      <i class="main-pagination-buttons__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  <?php else: ?>
                    <a href="<?php echo $seccion; ?>" class="main-pagination-buttons__item main-pagination-buttons__item--bigger is-actived">
                      <span class="main-pagination-buttons__label">Ver más</span>
                      <i class="main-pagination-buttons__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                  <?php endif ?>
                  
                </div>

              <?php else: ?>

                <div class="u-text-align-end | mobile:margin-block-start-24 desktop:margin-block-start-20">
                  <a href="<?php echo $seccion; ?>" class="alt-button | u-text-uppercase">
                    <i class="alt-button__icon | fa-solid fa-arrow-right" aria-hidden="true"></i>
                    <span class="alt-button__label">Ver más</span>
                  </a>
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

    function __programas_personajes($data=[],$device=''){

        $html      = '';
        ob_start();
        ?>

        <?php if($device=='desktop' && count($data)>0): ?>

          <section class="main-section | u-overflow-hidden | mobile:padding-block-start-32 desktop:padding-block-start-40">
            <div class="main-section__body">
              <div class="def-wrapper">
                <div class="def-wrapper__content">
                  <div class="alt-card-list">

                    <?php foreach($data as $key=>$value): ?>
                      <figure class="alt-card-list__item alt-card">
                        <a href="<?php echo $value['url']; ?>" class="alt-card__media">
                          <img loading="lazy" src="<?php echo $value['data_personaje']['imagen_personaje'] ?>" alt="<?=esc_attr($value['data_personaje']['nombre_personaje']);?>" class="alt-card__image"  />
                        </a>

                        <figcaption class="alt-card__caption">
                          <strong class="alt-card__title | u-text-uppercase"><?php echo $value['data_personaje']['nombre_personaje']; ?></strong>

                          <p class="alt-card__text">
                            <?php echo $value['data_personaje']['descripcion_personaje']; ?>
                          </p>

                          <a href="<?php echo $value['url']; ?>" class="alt-card__footer | u-text-uppercase">
                            + Leer más
                          </a>
                        </figcaption>
                      </figure>
                    <?php endforeach; ?>
                    
                  </div>

                </div>

                <aside class="def-wrapper__sidebar | u-hide-in-mobile">
                  <div class="u-the-banner | all:margin-block-end-20">
                    <div
                      class="rtb_slot" 
                      data-adunit="Middle"
                      data-slot="/267164699/latina/Middle"
                      data-section="<!--#echo encoding='none' var='page_portada_slug' default='' -->"
                      data-tipo="interior"
                      data-refresh="true"
                      data-dimensions="[300, 250]"
                      data-sizemapping="mappingbox"
                    ></div>
                  </div>

                  <div class="u-the-banner">
                    <div
                      class="rtb_slot" 
                      data-adunit="Middle2"
                      data-slot="/267164699/latina/Middle2"
                      data-section="<!--#echo encoding='none' var='page_portada_slug' default='' -->"
                      data-tipo="interior"
                      data-refresh="true"
                      data-dimensions="[300, 250]"
                      data-sizemapping="mappingbox"
                    ></div>
                  </div>
                </aside>
              </div>
            </div>
          </section>
          

        <?php elseif($device=='mobile' && count($data)>0 ): ?>

          <section class="main-section | u-overflow-hidden | mobile:padding-block-start-32 desktop:padding-block-start-40">
            <div class="main-section__body">
              <div class="def-wrapper">
                <div class="def-wrapper__content">
                  <div class="alt-card-list">

                    <?php foreach($data as $key=>$value): ?>
                      <figure class="alt-card-list__item alt-card">
                        <a href="<?php echo $value['url']; ?>" class="alt-card__media">
                          <img loading="lazy" src="<?php echo $value['data_personaje']['imagen_personaje'] ?>" alt="<?=esc_attr($value['data_personaje']['nombre_personaje']);?>" class="alt-card__image"  />
                        </a>

                        <figcaption class="alt-card__caption">
                          <strong class="alt-card__title | u-text-uppercase"><?php echo $value['data_personaje']['nombre_personaje']; ?></strong>

                          <p class="alt-card__text">
                            <?php echo $value['data_personaje']['descripcion_personaje']; ?>
                          </p>

                          <a href="<?php echo $value['url']; ?>" class="alt-card__footer | u-text-uppercase">
                            + Leer más
                          </a>
                        </figcaption>
                      </figure>
                    <?php endforeach; ?>
                    
                  </div>

                </div>

                <aside class="def-wrapper__sidebar | u-hide-in-mobile">
                  <!-- <div class="u-the-banner | all:margin-block-end-20">
                    <img loading="lazy" src="https://placehold.co/300x600/2BC22B/FFFFFF" alt="{banner}" />
                  </div> -->

                  <!-- <div class="u-the-banner">
                    <img loading="lazy" src="https://placehold.co/300x250/2BC22B/FFFFFF" alt="{banner}" />
                  </div> -->
                </aside>
              </div>
            </div>
          </section>
          
        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function __programa_momentos($data=[],$device='', $extra=[]){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <section id="momentos" class="main-section | all:margin-block-end-40">
          <header class="main-section__header | all:margin-block-end-12">
            <h2 class="main-section__title the-title | u-text-uppercase"><?php echo $extra['title'] ?>:</h2>
          </header>

          <div class="main-section__body main-article-box | _row" style="--desktop-column-gap: 3.25rem; --desktop-row-gap: 1.75rem;">

            <?php foreach($data as $key=>$value): ?>
              <div class="_col-md-4">
                <figure class="main-article-box__card main-article-box-card main-article-box-card--alt">
                  <a href="<?php echo $value['url']; ?>" class="main-article-box-card__media | u-media">
                    <i class="u-media__icon | fa-solid fa-play" aria-hidden="true"></i>
                    <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?php echo $value['titulo'] ?>" class="main-article-box-card__image | u-aspect-ratio" style="--aspect-ratio: 300/169;">
                  </a>

                  <figcaption class="main-article-box-card__caption">
                    <strong class="main-article-box-card__title">
                      <a href="<?php echo $value['url']; ?>" class="main-article-box-card__permalink">
                      <?php echo $value['titulo'] ?>
                      </a>
                    </strong>
                  </figcaption>
                </figure>
              </div>
            <?php endforeach; ?>

          </div>

          <div class="main-section__footer the-footer | all:margin-block-start-16">
            <a href="
              <?php if($extra['title'] == 'Momentos'){
                  echo '/momentos/'.str_replace('/programas/','',$extra['slug_categoria']).'/';
                }else{
                  echo str_replace('/programas/','',$extra['slug_categoria']);
                }
                ?>" 
              class="the-footer__permalink">Ver más ></a>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="momentos" class="main-section | all:margin-block-end-40">
          <header class="main-section__header | all:margin-block-end-12">
            <h2 class="main-section__title the-title | u-text-uppercase"><?php echo $extra['title'] ?>:</h2>
          </header>

          <div class="main-section__body main-article-box | _row" style="--desktop-column-gap: 3.25rem; --desktop-row-gap: 1.75rem;">

            <?php foreach($data as $key=>$value): ?>
              <div class="_col-md-4">
                <figure class="main-article-box__card main-article-box-card main-article-box-card--alt">
                  <a href="<?php echo $value['url']; ?>" class="main-article-box-card__media | u-media">
                    <i class="u-media__icon | fa-solid fa-play" aria-hidden="true"></i>
                    <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?php echo $value['titulo'] ?>" class="main-article-box-card__image | u-aspect-ratio" style="--aspect-ratio: 300/169;">
                  </a>

                  <figcaption class="main-article-box-card__caption">
                    <strong class="main-article-box-card__title">
                      <a href="<?php echo $value['url']; ?>" class="main-article-box-card__permalink">
                      <?php echo $value['titulo'] ?>
                      </a>
                    </strong>
                  </figcaption>
                </figure>
              </div>
            <?php endforeach; ?>

          </div>

          <div class="main-section__footer the-footer | all:margin-block-start-16">
            <a href="
              <?php if($extra['title'] == 'Momentos'){
                  echo '/momentos/'.str_replace('/programas/','',$extra['slug_categoria']).'/';
                }else{
                  echo str_replace('/programas/','',$extra['slug_categoria']);
                }
                ?>" 
              class="the-footer__permalink">Ver más ></a>
          </div>
        </section>
        
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function __programa_noticias($data=[],$device='', $extra=[]){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <section id="momentos" class="main-section | all:margin-block-end-40">
          <header class="main-section__header | all:margin-block-end-12">
            <h2 class="main-section__title the-title | u-text-uppercase">Noticias:</h2>
          </header>

          <div class="main-section__body main-article-box | _row" style="--desktop-column-gap: 3.25rem; --desktop-row-gap: 1.75rem;">

            <?php foreach($data as $key=>$value): ?>
              <div class="_col-md-4">
                <figure class="main-article-box__card main-article-box-card main-article-box-card--alt">
                  <a href="<?php echo $value['url']; ?>" class="main-article-box-card__media | u-media">
                    <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?php echo $value['titulo'] ?>" class="main-article-box-card__image | u-aspect-ratio" style="--aspect-ratio: 300/169;">
                  </a>

                  <figcaption class="main-article-box-card__caption">
                    <strong class="main-article-box-card__title">
                      <a href="<?php echo $value['url']; ?>" class="main-article-box-card__permalink">
                      <?php echo $value['titulo'] ?>
                      </a>
                    </strong>
                  </figcaption>
                </figure>
              </div>
            <?php endforeach; ?>

          </div>

          <div class="main-section__footer the-footer | all:margin-block-start-16">
            <?php /*<a href="<?php echo str_replace('/programas/','/categoria/',$value['categoria_url']); ?>" class="the-footer__permalink">Ver más ></a> */ ?>
            <a href="<?php echo '/categoria/'.str_replace('/programas/','',$extra['slug_categoria']); ?>" class="the-footer__permalink">Ver más ></a>
          </div>
        </section>
        

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="momentos" class="main-section | all:margin-block-end-40">
          <header class="main-section__header | all:margin-block-end-12">
            <h2 class="main-section__title the-title | u-text-uppercase">Noticias:</h2>
          </header>

          <div class="main-section__body main-article-box | _row" style="--desktop-column-gap: 3.25rem; --desktop-row-gap: 1.75rem;">

            <?php foreach($data as $key=>$value): ?>
              <div class="_col-md-4">
                <figure class="main-article-box__card main-article-box-card main-article-box-card--alt">
                  <a href="<?php echo $value['url']; ?>" class="main-article-box-card__media | u-media">
                    <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?php echo $value['titulo'] ?>" class="main-article-box-card__image | u-aspect-ratio" style="--aspect-ratio: 300/169;">
                  </a>

                  <figcaption class="main-article-box-card__caption">
                    <strong class="main-article-box-card__title">
                      <a href="<?php echo $value['url']; ?>" class="main-article-box-card__permalink">
                      <?php echo $value['titulo'] ?>
                      </a>
                    </strong>
                  </figcaption>
                </figure>
              </div>
            <?php endforeach; ?>

          </div>

          <div class="main-section__footer the-footer | all:margin-block-start-16">
            <?php /*<a href="<?php echo str_replace('/programas/','/categoria/',$value['categoria_url']); ?>" class="the-footer__permalink">Ver más ></a> */ ?>
            <a href="<?php echo '/categoria/'.str_replace('/programas/','',$extra['slug_categoria']); ?>" class="the-footer__permalink">Ver más ></a>
          </div>
        </section>
        
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function __category_list($data=[],$device='', $extra=[]){

      $html      = '';
      // var_dump($data); die();
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <div class="_col-md-offset-3 _col-md-6">
          <?php foreach($data as $key=>$value): ?>
            <article class="main-card | all:my-end-20" data-orientation="lateral-inner" data-image-size="medium" >
              <div class="main-card__media">
                <img
                  <?php if($key == 0): ?> fetchpriority="high" loading="eager" decoding="async" <?php else: ?> loading="lazy" <?php endif; ?>
                  src="<?= $value['imagen_src'] ?>" 
                  alt="<?= $value['titulo'] ?>"
                  width="312"
                  height="176"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <div class="main-card__caption">
                <time datetime="" class="main-card__date">
                  <?= $value['fecha_post'] ?> <?= $value['hora'] ?>
                </time>

                <h2 class="main-card__title">
                  <a href="<?= $value['url']; ?>" class="main-card__link">
                    <?= $value['titulo'] ?>
                  </a>
                </h2>

                <p class="main-card__excerpt">
                  <?= $value['extracto']; ?>
                </p>
              </div>
            </article>
          <?php endforeach; ?>

          <div class="main-article__footer | u-text-align:center | all:my-start-32" >
            <a href="/category/<?= $extra['category_slug']; ?>/" class="the-button" data-theme="primary" data-hover="primary-light" >Ver más</a >
          </div>

        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <div class="_col-md-offset-3 _col-md-6">
          <?php foreach($data as $key=>$value): ?>
            <article class="main-card | all:my-end-20" data-orientation="lateral-inner" data-image-size="medium" >
              <div class="main-card__media">
                <img
                  <?php if($key == 0): ?> fetchpriority="high" loading="eager" decoding="async" <?php else: ?> loading="lazy" <?php endif; ?>
                  src="<?= $value['imagen_src'] ?>" 
                  alt="<?= $value['titulo'] ?>"
                  width="312"
                  height="176"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <div class="main-card__caption">
                <time datetime="" class="main-card__date">
                  <?= $value['fecha_post'] ?> <?= $value['hora'] ?>
                </time>

                <h2 class="main-card__title">
                  <a href="<?= $value['url']; ?>" class="main-card__link">
                    <?= $value['titulo'] ?>
                  </a>
                </h2>

                <p class="main-card__excerpt">
                  <?= $value['extracto']; ?>
                </p>
              </div>
            </article>
          <?php endforeach; ?>

          <div class="main-article__footer | u-text-align:center | all:my-start-32" >
            <a href="/category/<?= $extra['category_slug']; ?>/" class="the-button" data-theme="primary" data-hover="primary-light" >Ver más</a >
          </div>

        </div>
        
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }


    //Nuevo

    function programs_list($data=[],$device=''){

      $html      = '';
      // var_dump($data); die();
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <?php foreach($data as $key=>$value): ?>

          <section
          id="imperdibles"
          class="main-section | mobile:my-end-40 | desktop:my-end-44"
          >
            <header class="main-section__header">
              <h2
                class="main-section__title | the-title | mobile:my-end-12 | <?= ($key == 0) ? 'desktop:my-end-28' : 'desktop:my-end-12' ?>"
                <?= ($key == 0) ? 'data-size="bigger"' : 'data-size="smaller"' ?> 
                ><?= $value['title'] ?></h2
              >
            </header>

            <div class="main-section__body">
              <div class="media-section__wrapper | mobile:-mx-end">
                <div
                  class="media-section__carousel | media-section-carousel | swiper | js-media-section-carousel"
                >
                  <div class="swiper-wrapper | media-section-carousel__wrapper">
                    


                    <?php foreach($value['data'] as $k=>$post): ?>

                      <div class="swiper-slide | media-section-carousel__slide">
                        <a href="<?= $post['url']; ?>" class="media-section-card">
                          <img
                            src="<?= $post['imagen_portrait_src'] ?>"
                            alt="<?= $post['titulo'] ?>"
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

                <div
                  class="media-section-carousel__button media-section-carousel__prev | swiper-button-prev"
                >
                  <svg
                    alt="Anterior"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </div>

                <div
                  class="media-section-carousel__button media-section-carousel__next | swiper-button-next"
                >
                  <svg
                    alt="Siguiente"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </div>
              </div>
            </div>
          </section>

        <?php endforeach; ?>


      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <?php foreach($data as $key=>$value): ?>

          <section
          id="imperdibles"
          class="main-section | mobile:my-end-40 | desktop:my-end-44"
          >
            <header class="main-section__header">
              <h2
                class="main-section__title | the-title | mobile:my-end-12 | <?= ($key == 0) ? 'desktop:my-end-28' : 'desktop:my-end-12' ?>"
                <?= ($key == 0) ? 'data-size="bigger"' : 'data-size="smaller"' ?> 
                ><?= $value['title'] ?></h2
              >
            </header>

            <div class="main-section__body">
              <div class="media-section__wrapper | mobile:-mx-end">
                <div
                  class="media-section__carousel | media-section-carousel | swiper | js-media-section-carousel"
                >
                  <div class="swiper-wrapper | media-section-carousel__wrapper">
                    


                    <?php foreach($value['data'] as $k=>$post): ?>

                      <div class="swiper-slide | media-section-carousel__slide">
                        <a href="<?= $post['url']; ?>" class="media-section-card">
                          <img
                            src="<?= $post['imagen_portrait_src'] ?>"
                            alt="<?= $post['titulo'] ?>"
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

                <div
                  class="media-section-carousel__button media-section-carousel__prev | swiper-button-prev"
                >
                  <svg
                    alt="Anterior"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </div>

                <div
                  class="media-section-carousel__button media-section-carousel__next | swiper-button-next"
                >
                  <svg
                    alt="Siguiente"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </div>
              </div>
            </div>
          </section>

        <?php endforeach; ?>
        
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }


    function program_principal($data=[],$device=''){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <section id="destacado" class="main-section | u-full-width u-bg | mobile:py-48 mobile:my-end-28 | desktop:py-48 desktop:my-end-28"style="--color-bg: var(--color-brown-100);"
        >
          <div class="main-section__container | u-container">
              <div class="main-grid" data-template="program">
                <div class="main-grid__item | main-grid__content">
                  <div class="row">


                    <?php foreach($data as $key=>$value): ?>
                      <div class="col-md-6">
                        <article class="the-card">
                          <div class="the-card__media">
                            <?php if($value['post_format'] === 'video'): ?>
                              <span class="the-card__icon | the-circle-icon" data-icon-size="medium" >
                                <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                                  <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                                </svg>
                              </span>
                            <?php endif; ?>

                            <picture class="the-card__picture">
                              <source
                                srcset="<?= $value['imagen_src'] ?>"
                                media="(max-width: 767px)"
                              >
                              <img
                                loading="lazy"
                                src="<?= $value['imagen_src'] ?>"
                                alt="{title}"
                                width="420"
                                height="289"
                                class="the-card__image | u-aspect-ratio"
                                style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 420/289;"
                              >
                            </picture>
                          </div>

                          <div class="the-card__caption">
                            <h2 class="the-card__title">
                              <a href="<?= $value['url'] ?>" class="the-card__permalink">
                                <?= $value['titulo'] ?>
                              </a>
                            </h2>
                          </div>
                        </article>
                      </div>

                    <?php endforeach; ?>
                  </div>
                </div>

                <div class="main-grid__item | main-grid__aside">
                  <div class="u-the-banner">
                    <img
                      src="https://placehold.co/300x250/yellow/black"
                      alt="{banner}"
                      class="u-overflow:hidden u-border-radius"
                    >
                  </div>
                </div>
              </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section id="destacado" class="main-section | u-full-width u-bg | mobile:py-48 mobile:my-end-28 | desktop:py-48 desktop:my-end-28"style="--color-bg: var(--color-brown-100);"
        >
          <div class="main-section__container | u-container">
              <div class="main-grid" data-template="program">
                <div class="main-grid__item | main-grid__content">
                  <div class="row">


                    <?php foreach($data as $key=>$value): ?>
                      <div class="col-md-6">
                        <article class="the-card">
                          <div class="the-card__media">
                            <span class="the-card__icon | the-circle-icon">
                              <svg
                                alt="Reproducir"
                                aria-hidden="true"
                                class="the-circle-icon__image"
                              >
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/sprite.svg#play"></use>
                              </svg>
                            </span>

                            <picture class="the-card__picture">
                              <source
                                srcset="<?= $value['imagen_src'] ?>"
                                media="(max-width: 767px)"
                              >
                              <img
                                loading="lazy"
                                src="<?= $value['imagen_src'] ?>"
                                alt="{title}"
                                width="420"
                                height="289"
                                class="the-card__image | u-aspect-ratio"
                                style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 420/289;"
                              >
                            </picture>
                          </div>

                          <div class="the-card__caption">
                            <h2 class="the-card__title">
                              <a href="<?= $value['url'] ?>" class="the-card__permalink">
                                <?= $value['titulo'] ?>
                              </a>
                            </h2>
                          </div>
                        </article>
                      </div>

                    <?php endforeach; ?>
                  </div>
                </div>

                <div class="main-grid__item | main-grid__aside">
                  <div class="u-the-banner">
                    <img
                      src="https://placehold.co/300x250/yellow/black"
                      alt="{banner}"
                      class="u-overflow:hidden u-border-radius"
                    >
                  </div>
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

    
    function program_horizontal($data=[],$device='',$title=""){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)>0): ?>

        <section class="main-section | mobile:my-end-36 | desktop:my-end-36"
          >
            <header
              class="main-section__header | mobile:my-end-8 | desktop:my-end-16"
            >
              <h2 class="main-section__title | the-title"> <?= $title ?> </h2>
            </header>

            <div class="main-section__body | mobile:-mx-end">
              <div class="row">
                <?php foreach($data as $key=>$value): ?>
                  <div class="col-md-3">
                    <article class="the-card">
                        <div class="the-card__media">
                          <?php if($value['post_format'] === 'video'): ?>
                            <span class="the-card__icon | the-circle-icon" >
                              <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                              </svg>
                            </span>
                          <?php endif; ?>

                          <picture class="the-card__picture">
                            <source
                              srcset="<?= $value['imagen_src'] ?>"
                              media="(max-width: 767px)"
                            >
                            <img
                              loading="lazy"
                              src="<?= $value['imagen_src'] ?>"
                              alt="<?= $value['titulo']; ?>"
                              width="297"
                              height="168"
                              class="the-card__image | u-aspect-ratio"
                              style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 297/168;"
                            >
                          </picture>
                        </div>

                      <div class="the-card__caption">
                        <time
                          datetime="<?= $value['fecha_post']; ?>"
                          class="the-card__date | all:-my-start-8 all:my-end-4"
                          ><?= $value['fecha']; ?></time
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

              </div>
            </div>

          </section>


      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section class="main-section | mobile:my-end-36 | desktop:my-end-36"
          >
          <header
            class="main-section__header | mobile:my-end-8 | desktop:my-end-16"
          >
            <h2 class="main-section__title | the-title"> <?= $title ?> </h2>
          </header>

          <div class="main-section__body | mobile:-mx-end">
            <div
              class="main-grid | x-scroll"
              data-template="4-columns-a"
              style="--x-scroll-gap: 1rem;"
            >
              <?php foreach($data as $key=>$value): ?>
                <div class="main-grid__item">
                  <article class="the-card">
                    <div class="the-card__media">
                      <?php if($value['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                      <?php endif; ?>

                      <picture class="the-card__picture">
                        <source
                          srcset="<?= $value['imagen_src'] ?>"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src'] ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="297"
                          height="168"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 297/168;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <time
                        datetime="<?= $value['fecha_post']; ?>"
                        class="the-card__date | all:-my-start-8 all:my-end-4"
                        ><?= $value['fecha']; ?></time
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
            </div>
          </div>
        </section>  
        
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }


    function program_vertical($data=[], $device='', $title=""){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)): ?>

        <section
            class="main-section | mobile:my-end-40 | desktop:my-end-40"
          >
          <header
            class="main-section__header | mobile:my-end-8 | desktop:my-end-16"
          >
            <h2 class="main-section__title | the-title"> <?= esc_html($title) ?> </h2>
          </header>

          <div class="main-section__body | mobile:-mx-end">
            <div class="main-carousel">
              <div
                class="main-carousel__el | swiper | media-carousel | js-media-carousel"
              >
                <div class="main-carousel__wrapper | swiper-wrapper">
                  
                  <?php foreach($data as $key => $value): ?>
                  <div class="main-carousel__slide | swiper-slide">
                    <article
                      class="media-carousel__card | media-carousel-card"
                    >
                      <div class="media-carousel-card__wrapper">
                        <img
                          src="<?= $value['imagen_src'] ?>"
                          alt="<?= esc_attr($value['titulo']) ?>"
                          width="235"
                          height="309"
                          loading="lazy"
                          class="media-carousel-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 235/309"
                        >
                      </div>

                      <div class="media-carousel-card__caption">
                        <h3
                          class="media-carousel-card__title | all:-my-start-8"
                        >
                          <a href="<?= $value['url'] ?>" class="media-carousel-card__permalink">
                            <?= esc_html($value['titulo']) ?>
                          </a>
                        </h3>
                      </div>
                    </article>
                  </div>
                  <?php endforeach; ?>

                </div>
              </div>

              <div
                class="media-carousel__button media-carousel__prev | swiper-button-prev"
              >
                <span class="media-carousel__icon">
                  <svg
                    alt="Anterior"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </span></div
              >

              <div
                class="media-carousel__button media-carousel__next | swiper-button-next"
              >
                <span class="media-carousel__icon">
                  <svg
                    alt="Siguiente"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </span></div
              >
            </div>
          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
          
          <section
            class="main-section | mobile:my-end-40 | desktop:my-end-40"
          >
          <header
            class="main-section__header | mobile:my-end-8 | desktop:my-end-16"
          >
            <h2 class="main-section__title | the-title"> <?= esc_html($title) ?> </h2>
          </header>

          <div class="main-section__body | mobile:-mx-end">
            <div class="main-carousel">
              <div
                class="main-carousel__el | swiper | media-carousel | js-media-carousel"
              >
                <div class="main-carousel__wrapper | swiper-wrapper">
                  
                  <?php foreach($data as $key => $value): ?>
                  <div class="main-carousel__slide | swiper-slide">
                    <article
                      class="media-carousel__card | media-carousel-card"
                    >
                      <div class="media-carousel-card__wrapper">
                        <img
                          src="<?= $value['imagen_src'] ?>"
                          alt="<?= esc_attr($value['titulo']) ?>"
                          width="235"
                          height="309"
                          loading="lazy"
                          class="media-carousel-card__image | u-aspect-ratio"
                          style="--aspect-ratio: 235/309"
                        >
                      </div>

                      <div class="media-carousel-card__caption">
                        <h3
                          class="media-carousel-card__title | all:-my-start-8"
                        >
                          <a href="<?= $value['url'] ?>" class="media-carousel-card__permalink">
                            <?= esc_html($value['titulo']) ?>
                          </a>
                        </h3>
                      </div>
                    </article>
                  </div>
                  <?php endforeach; ?>

                </div>
              </div>

              <div
                class="media-carousel__button media-carousel__prev | swiper-button-prev"
              >
                <span class="media-carousel__icon">
                  <svg
                    alt="Anterior"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#prev"></use>
                  </svg>
                </span></div
              >

              <div
                class="media-carousel__button media-carousel__next | swiper-button-next"
              >
                <span class="media-carousel__icon">
                  <svg
                    alt="Siguiente"
                    aria-hidden="true"
                    class="media-section-carousel__icon"
                  >
                    <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#next"></use>
                  </svg>
                </span></div
              >
            </div>
          </div>
        </section>
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;
    }


    function program_destacada($data=[], $device='', $title=""){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)): ?>

        <section
            class="main-section | mobile:my-end-40 | desktop:my-end-40"
          >
          <div class="main-section__container">
            <header
              class="main-section__header | mobile:my-end-16 | desktop:my-end-16"
            >
              <h2 class="main-section__title | the-title"> <?= esc_html($title) ?> </h2>
            </header>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a">
                
                <?php foreach($data as $key => $value): ?>
                <div class="main-grid__item">
                  
                  <?php if($key == 0): // PRIMER ITEM DESTACADO ?>
                  <div
                    class="the-box"
                    style="--main-color-bg: var(--color-brown-100);"
                    data-mobile-size="smaller"
                  >
                    <article class="the-card">
                      <div class="the-card__media">
                        <?php if($value['post_format'] === 'video'): ?>
                          <span class="the-card__icon | the-circle-icon" >
                            <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                            </svg>
                          </span>
                        <?php endif; ?>

                        <picture class="the-card__picture">
                          <source srcset="<?= $value['imagen_src'] ?>" media="(max-width: 767px)">
                          <img loading="lazy" src="<?= $value['imagen_src'] ?>" alt="<?= esc_attr($value['titulo']) ?>" width="435" height="230" class="the-card__image | u-aspect-ratio" style="--mobile-aspect-ratio: 247/155; --desktop-aspect-ratio: 435/230;">
                        </picture>
                      </div>

                      <div class="the-card__caption">
                        <h2 class="the-card__title">
                          <a href="<?= $value['url'] ?>" class="the-card__permalink"> <?= esc_html($value['titulo']) ?> </a>
                        </h2>
                      </div>
                    </article>
                  </div>

                  <?php else: // RESTO DE ITEMS (2, 3, 4) ?>
                  <article class="the-card | mobile:my-start-16">
                    <div class="the-card__media">
                      <?php if($value['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                      <?php endif; ?>
                      <picture class="the-card__picture">
                        <source srcset="<?= $value['imagen_src'] ?>" media="(max-width: 767px)">
                        <img loading="lazy" src="<?= $value['imagen_src'] ?>" alt="<?= esc_attr($value['titulo']) ?>" width="234" height="130" class="the-card__image | u-aspect-ratio" style="--mobile-aspect-ratio: 276/155; --desktop-aspect-ratio: 234/130;">
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url'] ?>" class="the-card__permalink"> <?= esc_html($value['titulo']) ?> </a>
                      </h2>
                    </div>
                  </article>
                  <?php endif; ?>

                </div>
                <?php endforeach; ?>

              </div>
            </div>

          </div>
        </section>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section
            class="main-section | mobile:my-end-40 | desktop:my-end-40"
          >
          <div class="main-section__container">
            <header
              class="main-section__header | mobile:my-end-16 | desktop:my-end-16"
            >
              <h2 class="main-section__title | the-title"> <?= esc_html($title) ?> </h2>
            </header>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a" style="--x-scroll-gap: 1rem;">
                <?php foreach($data as $value): ?>
                <div class="main-grid__item">
                  <article class="the-card">
                      <?php if($value['post_format'] === 'video'): ?>
                        <span class="the-card__icon | the-circle-icon" >
                          <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image" >
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                          </svg>
                        </span>
                      <?php endif; ?>
                      <div class="the-card__media">
                          <img src="<?= $value['imagen_src'] ?>" alt="<?= esc_attr($value['titulo']) ?>" class="the-card__image">
                      </div>
                      <div class="the-card__caption">
                          <h2 class="the-card__title"><a href="<?= $value['url'] ?>"><?= esc_html($value['titulo']) ?></a></h2>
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


    function program_default($data=[], $device='', $title=""){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($data)): ?>

        <section class="main-section | mobile:my-end-40 | desktop:my-end-80 | all:my-start-32">
          <header
            class="main-section__header | mobile:my-end-12 | desktop:my-end-12"
          >
            <h2 class="main-section__title | the-title"><?= esc_html($title) ?></h2>
          </header>

          <div class="main-section__body">
            <div
              class="row"
              style="--mobile-row-gap: 1.25rem; --desktop-row-gap: 2.75rem;"
            >
              

              <?php foreach($data as $key => $value): ?>

                <div class="col-sm-6 col-md-3">
                  <article class="the-card">
                    <div class="the-card__media">
                      <picture class="the-card__picture">
                        <source
                          srcset="<?= $value['imagen_src'] ?>"
                          media="(max-width: 767px)"
                        >
                        <img
                          loading="lazy"
                          src="<?= $value['imagen_src'] ?>"
                          alt="<?= $value['titulo'] ?>"
                          width="297"
                          height="226"
                          class="the-card__image | u-aspect-ratio"
                          style="--mobile-aspect-ratio: 350/226; --desktop-aspect-ratio: 297/226;"
                        >
                      </picture>
                    </div>

                    <div class="the-card__caption">
                      <h2 class="the-card__title">
                        <a href="<?= $value['url'] ?>" class="the-card__permalink">
                          <?= $value['titulo'] ?>
                        </a>
                      </h2>
                    </div>
                  </article>
                </div>

              <?php endforeach; ?>
              
            </div>
          </div>

        </section>


        <div class="page-404__container | u-container">
            <a href="#" class="page-404__button" style="background-color: var(--nav-color-bg);">Ver más</a>
          </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

        <section
            class="main-section | mobile:my-end-40 | desktop:my-end-40"
          >
          <div class="main-section__container">
            <header
              class="main-section__header | mobile:my-end-16 | desktop:my-end-16"
            >
              <h2 class="main-section__title | the-title"> <?= esc_html($title) ?> </h2>
            </header>

            <div class="main-section__body | mobile:-mx-end">
              <div class="main-grid | x-scroll" data-template="4-columns-a" style="--x-scroll-gap: 1rem;">
                <?php foreach($data as $value): ?>
                <div class="main-grid__item">
                  <article class="the-card">
                      <div class="the-card__media">
                          <img src="<?= $value['imagen_src'] ?>" alt="<?= esc_attr($value['titulo']) ?>" class="the-card__image">
                      </div>
                      <div class="the-card__caption">
                          <h2 class="the-card__title"><a href="<?= $value['url'] ?>"><?= esc_html($value['titulo']) ?></a></h2>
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


    function portadas_signals($slug="", $device=''){

      $html      = '';
      ob_start();
      ?>

      <?php if($device=='desktop' && !empty($slug)): ?>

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
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $slug ?>.html' -->
            </div>
          </div>
        </div>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>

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
              <!--#include virtual='${path_relative_templates}/sections/generated/signals/<?= $slug ?>.html' -->
            </div>
          </div>
        </div>

      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;
    }

}