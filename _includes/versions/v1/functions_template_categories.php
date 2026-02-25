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

              <figure class="main-card-list__item main-card main-card--padding main-card--secondary | _col-md-4">
                <a href="<?php echo $value['url'] ?>" class="main-card__media">
                  <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?=esc_attr($value['titulo']);?>" class="main-card__image" >
                  <?php if($value['post_format'] == 'video'):?>
                      <i class="main-card__icon | fa-regular fa-circle-play" aria-hidden="true"></i>
                  <?php endif; ?>
                </a>

                <figcaption class="main-card__caption">
                  <strong class="main-card__title">
                    <a href="<?php echo $value['url'] ?>" class="main-card__permalink">
                      <?php echo $value['titulo'] ?>
                    </a>
                  </strong>

                </figcaption>
              </figure>

          <?php endforeach; ?>

        <?php elseif($device=='mobile' && count($posts)>0 ): ?>
            
          <?php foreach($posts as $key=>$value): ?>
              <figure class="main-card-list__item main-card main-card--padding main-card--secondary | _col-md-4">
                <a href="<?php echo $value['url'] ?>" class="main-card__media">
                  <img loading="lazy" src="<?php echo $value['imagen_src'] ?>" alt="<?=esc_attr($value['titulo']);?>" class="main-card__image" >
                  <?php if($value['post_format'] == 'video'):?>
                      <i class="main-card__icon | fa-regular fa-circle-play" aria-hidden="true"></i>
                  <?php endif; ?>
                </a>

                <figcaption class="main-card__caption">
                  <strong class="main-card__title">
                    <a href="<?php echo $value['url'] ?>" class="main-card__permalink">
                      <?php echo $value['titulo'] ?>
                    </a>
                  </strong>

                </figcaption>
              </figure>
          <?php endforeach; ?>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function programas_default($data=[],$device='', $paginador=false, $temporada=1, $seccion='', $slug_category=''){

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

    function programas_personajes($data=[],$device=''){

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

    function programa_momentos($data=[],$device='', $extra=[]){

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

    function programa_noticias($data=[],$device='', $extra=[]){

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

    function category_list($data=[],$device='', $extra=[]){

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
    


}