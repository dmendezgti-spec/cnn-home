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

      $i_for     = 0;

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_1 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64" >
          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag">Último minuto</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag" data-color="gray">País</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2"
          >
            <article class="main-card" data-size="bigger" data-inverse>
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/632x356"
                  alt="{title}"
                  width="632"
                  height="356"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <ul class="main-list | all:my-start-16">
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >FBI conducts search at John Bolton’s home as part of resumed
                  national security investigation</a
                >
              </li>
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >'Ketamine Queen' pleads guilty in Matthew Perry overdose case</a
                >
              </li>
            </ul>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1"
          >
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>
        </section>

        <?php /*
        <section id="portada" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="highlight-section | main-section__body | all:my-start-20">
            <div class="highlight-section__item highlight-section__content | u-position:relative">
              <figure class="overlay-card | mob:-mx-16">
                <picture class="overlay-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $data[0]['images_by_sizes']['medium'] ?>" width="832" height="547">
                  <img
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $data[0]['imagen_src']; ?>" 
                    alt="<?= $data[0]['titulo']; ?>"
                    width="390"
                    height="335"
                    class="overlay-card__image | u-aspect-ratio"
                    style="--mob-aspect: 390/335; --desk-aspect: 832/547"
                  >
                </picture>
                <figcaption class="overlay-card__caption">
                  
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $data[0]['categoria_url']; ?>" class="overlay-card__bag the-bag | u-cover:overlap" title='<?= $data[0]['categoria']; ?>'><?= $data[0]['categoria']; ?></a>
                  <?php endif; ?>
                  <h1 class="overlay-card__title">
                    <a href="<?= $data[0]['url']?>" class="overlay-card__permalink | u-cover:link" title='<?= $data[0]['titulo']?>'><?= $data[0]['titulo']?></a>
                  </h1>
                  <p class="overlay-card__excerpt">
                    <?= $data[0]['extracto']?>
                  </p>
                </figcaption>
              </figure>
            </div>
            <?php array_shift($data); ?>
            <aside class="highlight-section__item highlight-section__aside">
              <!-- <h2 class="the-title | all:my-end-24">Lo más leído / ahora</h2> -->
              <?php foreach($data as $key => $value): if($key < 3){?>
              <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                <picture class="main-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="162" height="145">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="127"
                    height="127"
                    class="main-card__image | u-aspect-ratio"
                    style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                  >
                </picture>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <h3 class="main-card__title">
                    <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                      <?= $value['titulo']; ?>
                    </a>
                  </h3>
                </figcaption>
              </figure>
              <?php }else{ continue; } endforeach; ?>
            </aside>
          </div>
        </section>
        */ ?>
      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64" >
          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1"
          >
            <article class="main-card | all:my-end-16">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag">Último minuto</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <article class="main-card">
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/316x178"
                  alt="{title}"
                  width="316"
                  height="178"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >

                <span class="main-card__bag" data-color="gray">País</span>
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2"
          >
            <article class="main-card" data-size="bigger" data-inverse>
              <div class="main-card__media">
                <img
                  loading="lazy"
                  src="https://placehold.co/632x356"
                  alt="{title}"
                  width="632"
                  height="356"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <h2 class="main-card__title">
                <a href="#" class="main-card__link">
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>

            <ul class="main-list | all:my-start-16">
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >FBI conducts search at John Bolton’s home as part of resumed
                  national security investigation</a
                >
              </li>
              <li class="main-list__item">
                <a href="#" class="main-list__link"
                  >'Ketamine Queen' pleads guilty in Matthew Perry overdose case</a
                >
              </li>
            </ul>
          </div>

          <div
            class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1"
          >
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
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
                  Elizalde asegura que Argentina y Chile colaborarán para
                  “erradicar” violencia en el fútbol: Se conformará una mesa
                  técnica
                </a>
              </h2>
            </article>
          </div>
        </section>

        <? /*
        <section id="portada" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="highlight-section | main-section__body | all:my-start-20">
            <div class="highlight-section__item highlight-section__content | u-position:relative">
              <figure class="overlay-card | mob:-mx-16">
                <picture class="overlay-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $data[0]['images_by_sizes']['medium'] ?>" width="832" height="547">
                  <img
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $data[0]['imagen_src']; ?>" 
                    alt="<?= $data[0]['titulo']; ?>"
                    width="430"
                    height="370"
                    class="overlay-card__image | u-aspect-ratio"
                    style="--mob-aspect: 390/335; --desk-aspect: 832/547"
                  >
                </picture>
                <figcaption class="overlay-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $data[0]['categoria_url']; ?>" class="overlay-card__bag the-bag | u-cover:overlap" title='<?= $data[0]['categoria']; ?>'><?= $data[0]['categoria']; ?></a>
                  <?php endif; ?>
                  <h1 class="overlay-card__title">
                    <a href="<?= $data[0]['url']?>" class="overlay-card__permalink | u-cover:link" title='<?= $data[0]['titulo']?>'><?= $data[0]['titulo']?></a>
                  </h1>
                  <p class="overlay-card__excerpt">
                    <?= $data[0]['extracto']?>
                  </p>
                </figcaption>
              </figure>
            </div>
            <?php array_shift($data); ?>
            <aside class="highlight-section__item highlight-section__aside">
              <!-- <h2 class="the-title | all:my-end-24">Lo más leído / ahora</h2> -->
              <?php foreach($data as $key => $value): if($key < 3){?>
              <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                <picture class="main-card__picture">
                  <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="162" height="145">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="127"
                    height="127"
                    class="main-card__image | u-aspect-ratio"
                    style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                  >
                </picture>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <h3 class="main-card__title">
                    <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                      <?= $value['titulo']; ?>
                    </a>
                  </h3>
                </figcaption>
              </figure>
              <?php }else{ continue; } endforeach; ?>
            </aside>
          </div>
        </section>
        */ ?>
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

      ob_start();

      ?>
      <!-- bloque_2 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="negocios" class="main-section | mob:my-end-32 | desk:my-end-64" >
          <header class="main-section__header | all:my-end-20">
            <h2 class="the-title | main-section__title">Negocios</h2>
          </header>

          <div class="main-section__body">
            <article class="alt-card | flex | mob:flex-column | all:my-end-16">
              <div class="alt-card__caption | mob:order-2 | desk:flex-1">
                <h3 class="alt-card__title">
                  <a href="#" class="alt-card__link">
                    In pictures: History's most extreme hurricanes
                  </a>
                </h3>

                <p class="alt-card__text">
                  This month marks 20 years since Hurricane Katrina became the
                  most destructive storm in US history. Here we look what makes
                  a record-breaking hurricane.
                </p>

                <a
                  href="#"
                  class="alt-card__button | the-button"
                  data-theme="secondary"
                  data-hover="secondary-light"
                  >Ver más</a
                >
              </div>

              <a href="#" class="alt-card__media | mob:order-1 | desk:flex-1">
                <img
                  loading="lazy"
                  src="https://placehold.co/640x360"
                  alt="{title}"
                  width="640"
                  height="360"
                  class="alt-card__image | u-aspect-ratio"
                  style="--aspect: 640/360;"
                >

                <div class="alt-card__icon | alt-card-icon">
                  <i
                    class="alt-card-icon__icon | fa-solid fa-play"
                    aria-hidden="true"
                  ></i>
                </div>

                <span class="alt-card__duration | alt-card-duration">
                  <i
                    class="alt-card-duration__icon | fa-solid fa-play"
                    aria-hidden="true"
                  ></i>02:26
                </span>
              </a>
            </article>

            <div class="desk:flex">
              <div class="desk:flex-1 | mob:my-end-16">
                <article class="main-card">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/421x237"
                      alt="{title}"
                      width="421"
                      height="237"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán para
                      “erradicar” violencia en el fútbol: Se conformará una mesa
                      técnica
                    </a>
                  </h2>

                  <p class="main-card__time | all:my-start-8">13 minutos</p>
                </article>
              </div>

              <div class="desk:flex-1 | mob:my-end-16">
                <article class="main-card">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/421x237"
                      alt="{title}"
                      width="421"
                      height="237"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán para
                      “erradicar” violencia en el fútbol: Se conformará una mesa
                      técnica
                    </a>
                  </h2>

                  <p class="main-card__time | all:my-start-8">13 minutos</p>
                </article>
              </div>

              <div class="desk:flex-1">
                <article class="main-card">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/421x237"
                      alt="{title}"
                      width="421"
                      height="237"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán para
                      “erradicar” violencia en el fútbol: Se conformará una mesa
                      técnica
                    </a>
                  </h2>

                  <p class="main-card__time | all:my-start-8">13 minutos</p>
                </article>
              </div>
            </div>
          </div>
        </section>

        <?php /* 
        <section id="musica" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?> <?php if(isset($extra['color_fondo'])): ?> | u-full-width u-bg | desk:py-60 <?php endif; ?>" <?php if(isset($extra['color_fondo'])): ?> style="--clr-bg: <?= $extra['color_fondo']; ?>" data-mobile-bg="transparent" <?php endif; ?>>
          <div class="main-section__container <?php if(!$extra['section']): ?> | u-container <?php endif; ?> ">
            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
            <header class="main-section__header">
              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
            </header>
            <?php endif ?>
            <div class="main-section__body | all:my-start-20">
              <div class="_row" style="--col-gap: 1.375rem; --mob-row-gap: 2.5rem;">
                <?php foreach($data as $key => $value): ?>
                <div class="_col-md-<?= $col; ?>">
                  <figure class="main-card | u-position:relative">
                    <picture class="main-card__picture">
                      <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="294" height="226">
                      <img
                        <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="350"
                        height="226"
                        class="main-card__image | u-aspect-ratio"
                        style="--mob-aspect: 350/226; --desk-aspect: 294/226"
                      >
                    </picture>
                    <figcaption class="main-card__caption">
                      <?php if($extra['mostrar_cat']): ?>
                        <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                      <?php endif; ?>
                      <?php if($extra['mostrar_hr_fc']): ?>
                      <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                      <?php endif; ?>
                      <h3 class="main-card__title">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                          <?= $value['titulo']; ?>
                          <?php //
                          <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                          </svg>
                          // ?>
                        </a>
                      </h3>
                    </figcaption>
                  </figure>
                </div>
                <?php endforeach; ?>
                <?php if(isset($extra['script_banner_block'])): ?>
                <div class="mob:hide | _col-md-3 | u-banner-size">
                  <div class="u-the-banner" style="display: flex; justify-content: center; min-height: 250px;">
                    <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                    <?= $extra['script_banner_block']; ?>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </section>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="musica" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?> <?php if(isset($extra['color_fondo'])): ?> | u-full-width u-bg | desk:py-60 <?php endif; ?>" <?php if(isset($extra['color_fondo'])): ?> style="--clr-bg: <?= $extra['color_fondo']; ?>" data-mobile-bg="transparent" <?php endif; ?>>
          <div class="main-section__container <?php if(!$extra['section']): ?> | u-container <?php endif; ?>">
            <!-- TITULO -->
            <?php if ($extra["activar_titulo_bloque"] ): ?>
            <header class="main-section__header">
              <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
              <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
              <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
            </header>
            <?php endif ?>
            <div class="main-section__body | all:my-start-20">
              <div class="_row" style="--col-gap: 1.375rem; --mob-row-gap: 2.5rem;">
                <?php foreach($data as $key => $value): ?>
                <div class="_col-md-3">
                  <figure class="main-card | u-position:relative">
                    <picture class="main-card__picture">
                      <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="294" height="226">
                      <img
                        <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                        src="<?= $value['imagen_src']; ?>"
                        alt="<?= $value['titulo']; ?>"
                        width="350"
                        height="226"
                        class="main-card__image | u-aspect-ratio"
                        style="--mob-aspect: 350/226; --desk-aspect: 294/226"
                      >
                    </picture>
                    <figcaption class="main-card__caption">
                      <?php if($extra['mostrar_cat']): ?>
                        <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                      <?php endif; ?>
                      <?php if($extra['mostrar_hr_fc']): ?>
                      <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                      <?php endif; ?>
                      <h3 class="main-card__title">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                          <?= $value['titulo']; ?>
                          <?php /*
                          <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                          </svg>
                          */ ?>
                        </a>
                      </h3>
                    </figcaption>
                  </figure>
                </div>
                <?php endforeach; ?>
                <?php if(isset($extra['script_banner_block'])): ?>
                <div class="mob:hide | _col-md-3 | u-banner-size" style="display: flex; justify-content: center; min-height: 250px;">
                  <div class="u-the-banner">
                    <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 250px; position: absolute;"></div>
                    <?= $extra['script_banner_block']; ?>
                  </div>
                </div>
                <?php endif; ?>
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

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_3 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section class="desk:flex | mob:my-end-32 | desk:my-end-64">
          <div
            id="lo-ultimo"
            class="main-section | desk:flex-1 | mob:my-end-24"
          >
            <header class="main-section__header | all:my-end-20">
              <h3 class="the-title | main-section__title">Lo Último</h3>
            </header>

            <div class="main-section__body">
              <article class="main-card | all:my-end-24">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>

              <ul class="main-list | all:my-start-24" data-type="unnumbered">
                <li class="main-list__item">
                  <a href="#" class="main-list__link"
                    >FBI conducts search at John Bolton’s home as part of
                    resumed national security investigation</a
                  >
                </li>
                <li class="main-list__item">
                  <a href="#" class="main-list__link"
                    >'Ketamine Queen' pleads guilty in Matthew Perry overdose
                    case</a
                  >
                </li>
                <li class="main-list__item">
                  <a href="#" class="main-list__link"
                    >FBI conducts search at John Bolton’s home as part of
                    resumed national security investigation</a
                  >
                </li>
                <li class="main-list__item">
                  <a href="#" class="main-list__link"
                    >'Ketamine Queen' pleads guilty in Matthew Perry overdose
                    case</a
                  >
                </li>
              </ul>
            </div>
          </div>

          <div id="pais" class="main-section | desk:flex-1 | mob:my-end-24">
            <header class="main-section__header | all:my-end-20">
              <h3 class="the-title | main-section__title">País</h3>
            </header>

            <div class="main-section__body">
              <article class="main-card | all:my-end-24">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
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
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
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
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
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
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>
          </div>

          <div id="videos" class="main-section | desk:flex-1">
            <header class="main-section__header | all:my-end-20">
              <h3 class="the-title | main-section__title">Videos</h3>
            </header>

            <div class="main-section__body">
              <article class="main-card | all:my-end-24">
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
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>

              <article class="main-card">
                <div class="main-card__media">
                  <div class="main-card__icon | main-card-icon">
                    <i
                      class="main-card-icon__icon | fa-solid fa-play"
                      aria-hidden="true"
                    ></i>
                  </div>

                  <span class="main-card__duration | main-card-duration">
                    <i
                      class="main-card-duration__icon | fa-solid fa-play"
                      aria-hidden="true"
                    ></i>02:26
                  </span>

                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>
          </div>
        </section>

        <?php /*
        <section id="programas" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
         <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20 | <?php if(!$extra["incluir_en_bloque_anidado"]): ?> u-full-width <?php endif; ?>">
            <div class="swiper | programs-slider | js-programs-slider">
              <div class="swiper-wrapper | programs-slider__wrapper">
                <?php foreach($data as $key => $value): ?>
                <div class="swiper-slide | programs-slider__slide">
                  <figure class="programs-slider__card">
                    <div class="programs-slider__media">
                      <picture class="programs-slider__picture | u-display:contents">
                        <source
                          media="(min-width: 768px)"
                          srcset="<?= $value['imagen_src']; ?>"
                          width="311"
                          height="237"
                        >
                        <img
                          <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="154"
                          height="118"
                          class="programs-slider__image | u-aspect-ratio"
                          style="--mob-aspect: 154/118; --desk-aspect: 311/237"
                        >
                      </picture>
                      <!-- <span class="programs-slider__bag the-bag the-bag--no-active">En vivo</span> -->
                    </div>
                    <figcaption class="programs-slider__caption">
                      <h3 class="programs-slider__title | u-text:uppercase">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                          <?= $value['titulo']; ?>
                        </a>
                      </h3>
                      <h4 class="programs-slider__subtitle"><?= $value['presentador']; ?></h4>
                      <p class="programs-slider__text"><?= $value['horario']; ?></p>
                    </figcaption>
                  </figure>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </section>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="programas" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
         <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20 | u-full-width">
            <div class="swiper | programs-slider | js-programs-slider">
              <div class="swiper-wrapper | programs-slider__wrapper">
                <?php foreach($data as $key => $value): ?>
                <div class="swiper-slide | programs-slider__slide">
                  <figure class="programs-slider__card">
                    <div class="programs-slider__media">
                      <picture class="programs-slider__picture | u-display:contents">
                        <source
                          media="(min-width: 768px)"
                          srcset="<?= $value['imagen_src']; ?>"
                          width="311"
                          height="237"
                        >
                        <img
                          <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="154"
                          height="118"
                          class="programs-slider__image | u-aspect-ratio"
                          style="--mob-aspect: 154/118; --desk-aspect: 311/237"
                        >
                      </picture>
                      <!-- <span class="programs-slider__bag the-bag the-bag--no-active">En vivo</span> -->
                    </div>
                    <figcaption class="programs-slider__caption">
                      <h3 class="programs-slider__title | u-text:uppercase">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>  
                          <?= $value['titulo']; ?>
                        </a>
                      </h3>
                      <h4 class="programs-slider__subtitle"><?= $value['presentador']; ?></h4>
                      <p class="programs-slider__text"><?= $value['horario']; ?></p>
                    </figcaption>
                  </figure>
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

    function bloque_4($data=[],$device='',$extra=[]){

      $html      = '';

      $coun_post = count($data);

      ob_start();

      ?>
      <!-- bloque_4 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="programas" class="main-section | mob:my-end-32 | desk:my-end-64" >
          <header class="main-section__header | all:my-end-32">
            <h2 class="the-title | main-section__title">Programas</h2>

            <div class="main-section__controls main-carousel-controls">
              <div class="main-carousel-controls__button | swiper-button-prev">
                <i
                  class="main-carousel-controls__icon | fa-solid fa-chevron-left"
                  aria-hidden="true"
                ></i>
              </div>

              <div class="main-carousel-controls__button | swiper-button-next">
                <i
                  class="main-carousel-controls__icon | fa-solid fa-chevron-right"
                  aria-hidden="true"
                ></i>
              </div>
            </div>
          </header>

          <div class="main-section__body">
            <div class="main-carousel | swiper | js-main-carousel">
              <div class="main-carousel__wrapper | swiper-wrapper">
                <div class="main-carousel__item | swiper-slide">
                  <article class="main-card">
                    <div class="main-card__media">
                      <div class="main-card__icon | main-card-icon">
                        <i
                          class="main-card-icon__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>
                      </div>

                      <span class="main-card__duration | main-card-duration">
                        <i
                          class="main-card-duration__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>02:26
                      </span>

                      <img
                        loading="lazy"
                        src="https://placehold.co/312x176"
                        alt="{title}"
                        width="312"
                        height="176"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="#" class="main-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h2>
                  </article>
                </div>

                <div class="main-carousel__item | swiper-slide">
                  <article class="main-card">
                    <div class="main-card__media">
                      <div class="main-card__icon | main-card-icon">
                        <i
                          class="main-card-icon__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>
                      </div>

                      <span class="main-card__duration | main-card-duration">
                        <i
                          class="main-card-duration__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>02:26
                      </span>

                      <img
                        loading="lazy"
                        src="https://placehold.co/312x176"
                        alt="{title}"
                        width="312"
                        height="176"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="#" class="main-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h2>
                  </article>
                </div>

                <div class="main-carousel__item | swiper-slide">
                  <article class="main-card">
                    <div class="main-card__media">
                      <div class="main-card__icon | main-card-icon">
                        <i
                          class="main-card-icon__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>
                      </div>

                      <span class="main-card__duration | main-card-duration">
                        <i
                          class="main-card-duration__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>02:26
                      </span>

                      <img
                        loading="lazy"
                        src="https://placehold.co/312x176"
                        alt="{title}"
                        width="312"
                        height="176"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="#" class="main-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h2>
                  </article>
                </div>

                <div class="main-carousel__item | swiper-slide">
                  <article class="main-card">
                    <div class="main-card__media">
                      <div class="main-card__icon | main-card-icon">
                        <i
                          class="main-card-icon__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>
                      </div>

                      <span class="main-card__duration | main-card-duration">
                        <i
                          class="main-card-duration__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>02:26
                      </span>

                      <img
                        loading="lazy"
                        src="https://placehold.co/312x176"
                        alt="{title}"
                        width="312"
                        height="176"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="#" class="main-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h2>
                  </article>
                </div>

                <div class="main-carousel__item | swiper-slide">
                  <article class="main-card">
                    <div class="main-card__media">
                      <div class="main-card__icon | main-card-icon">
                        <i
                          class="main-card-icon__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>
                      </div>

                      <span class="main-card__duration | main-card-duration">
                        <i
                          class="main-card-duration__icon | fa-solid fa-play"
                          aria-hidden="true"
                        ></i>02:26
                      </span>

                      <img
                        loading="lazy"
                        src="https://placehold.co/312x176"
                        alt="{title}"
                        width="312"
                        height="176"
                        class="main-card__image | u-aspect-ratio"
                        style="--aspect: 16/9;"
                      >
                    </div>

                    <h2 class="main-card__title">
                      <a href="#" class="main-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h2>
                  </article>
                </div>
              </div>
            </div>
          </div>
        </section>

        <?php /*
        <section id="destacados" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20">
            <div class="_row" style="--col-gap: 2rem;">
              <div class="_col-md-6">
                <figure class="main-card | u-position:relative">
                  <img
                    <?php if($extra['first_block']){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $data[0]['imagen_src']; ?>"
                    alt="<?= $data[0]['titulo']; ?>"
                    width="622"
                    height="407"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 622/407"
                  >
                  <figcaption class="main-card__caption">
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $data[0]['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $data[0]['categoria']; ?>'><?= $data[0]['categoria']; ?></a>
                    <?php endif; ?>
                    <?php if($extra['mostrar_hr_fc']): ?>
                    <time datetime="<?= $data[0]['fecha_post']?>" class="main-card__date"><?= $data[0]['fecha']?></time>
                    <?php endif; ?>
                    <h3 class="main-card__title">
                      <a href="<?= $data[0]['url']?>" class="main-card__permalink | u-cover:link" title='<?= $data[0]['titulo']?>'>
                        <?= $data[0]['titulo']?>
                        <?php //
                        <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                        </svg>
                        // ?>
                      </a>
                    </h3>
                  </figcaption>
                </figure>
              </div>
              <?php array_shift($data); ?>
              <div class="_col-md-6 | all:-my-start-28">
                <?php foreach($data as $key => $value): if($key < 3){?>
                <figure class="main-card | u-position:relative | all:my-start-28" data-orientation="horizontal:alt">
                  <img
                    loading="lazy"
                    src="<?= $value['imagen_src']; ?>"
                    alt="<?= $value['titulo']; ?>"
                    width="181"
                    height="176"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 181/176"
                  >
                  <figcaption class="main-card__caption">
                    <?php if($extra['mostrar_hr_fc']): ?>
                    <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                    <?php endif; ?>
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                    <?php endif; ?>
                    <div class="main-card__wrapper">
                      <h3 class="main-card__title | u-display:inline">
                        <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                          <?= $value['titulo']; ?>
                        </a>
                      </h3>
                    </div>
                  </figcaption>
                </figure>
                <?php }else{ continue; } endforeach; ?>
                

              </div>
            </div>
          </div>
        </section>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="destacados" class="main-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          

          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title"><?= $extra["titulo_bloque"] ;?></h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="main-section__body | all:my-start-20">
            <div class="mob:-mx-16">
              <div class="highlight-slider | swiper | js-highlight-slider">
                <div class="highlight-slider__wrapper | swiper-wrapper">
                  <?php foreach($data as $key => $value): ?>
                  <div class="highlight-slider__slide | swiper-slide">
                    <figure class="main-card | u-position:relative">
                      <picture class="main-card__picture">
                        <img
                          <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                          src="<?= $value['imagen_src']; ?>"
                          alt="<?= $value['titulo']; ?>"
                          width="274"
                          height="407"
                          class="main-card__image | u-aspect-ratio"
                          style="--mob-aspect: 274/407;"
                        >
                      </picture>
                      <figcaption class="main-card__caption">
                        <?php if($extra['mostrar_cat']): ?>
                          <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                        <?php endif; ?>
                        <?php if($extra['mostrar_hr_fc']): ?>
                        <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                        <?php endif; ?>
                        <h3 class="main-card__title">
                          <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                            <?= $value['titulo']; ?>
                          </a>
                        </h3>
                      </figcaption>
                    </figure>
                  </div>
                  <?php endforeach; ?>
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

        <section id="mundo" class="main-section | mob:my-end-32 | desk:my-end-64" >
          <header class="main-section__header | all:my-end-20">
            <h2 class="the-title | main-section__title">Mundo</h2>

            <a href="#" class="main-section__link | main-section-link">
              <i
                class="main-section-link__icon | fa-solid fa-arrow-right"
                aria-hidden="true"
              ></i>
            </a>
          </header>

          <div class="main-section__body">
            <div class="desk:flex">
              <div class="desk:flex-3 | mob:my-end-20">
                <article class="main-overlay-card">
                  <img
                    loading="lazy"
                    src="https://placehold.co/960x540"
                    alt="{title}"
                    width="960"
                    height="540"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >

                  <div class="main-overlay-card__caption">
                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Elizalde asegura que Argentina y Chile colaborarán para
                        “erradicar” violencia en el fútbol: Se conformará una
                        mesa técnica
                      </a>
                    </h3>
                  </div>
                </article>
              </div>

              <div class="desk:flex-1">
                <article class="main-card | all:my-end-20">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/320x180"
                      alt="{title}"
                      width="320"
                      height="180"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán para
                      “erradicar” violencia en el fútbol: Se conformará
                    </a>
                  </h2>
                </article>

                <article class="main-card">
                  <div class="main-card__media">
                    <img
                      loading="lazy"
                      src="https://placehold.co/320x180"
                      alt="{title}"
                      width="320"
                      height="180"
                      class="main-card__image | u-aspect-ratio"
                      style="--aspect: 16/9;"
                    >
                  </div>

                  <h2 class="main-card__title">
                    <a href="#" class="main-card__link">
                      Elizalde asegura que Argentina y Chile colaborarán para
                      “erradicar” violencia en el fútbol: Se conformará
                    </a>
                  </h2>
                </article>
              </div>
            </div>
          </div>
        </section>

        <?php /*
        <section id="actualidad" class="inner-section__content | _col-md-8 | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title <?php if(isset($extra["section"])): ?> | mob:my-end-16 | desk:my-end-28 <?php endif;?>" <?php if(isset($extra["section"])): ?> data-size="bigger" <?php endif;?>>
              <?= $extra["titulo_bloque"] ;?>
            </h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <?php if(!empty($extra["child_categories"])): ?>
          <ul class="bag-list | mob:my-end-40 | desk:my-end-48">
            <?php foreach($extra["child_categories"] as $key => $value): ?>
            <li class="bag-list__item">
              <a href="<?php if(isset($extra["section"])): echo $extra["enlace_bloque"]; endif; ?><?php echo $value->slug; ?>/" class="bag-list__link" title="<?php echo $value->name; ?>"><?php echo $value->name; ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <div class="_row" style="--col-gap: 1.75rem; --row-gap: 2.5rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-6">
              <figure class="main-card | u-position:relative">
                <div class="main-card__media">
                  <picture class="main-card__picture">
                    <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="401" height="308">
                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="350"
                      height="226"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 350/226; --desk-aspect: 401/308"
                    >
                  </picture>
                  <!-- <a href="#" class="main-card__label the-bag">Universo al día</a> -->
                </div>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <div class="main-card__wrapper">
                    <h3 class="main-card__title | u-display:inline">
                      <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link">
                        <?= $value['titulo']; ?>
                        <?php //
                        <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                        </svg>
                        // ?>
                      </a>
                    </h3>
                  </div>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>
          </div>
        </section>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <section id="actualidad" class="inner-section__content | _col-md-8 | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h2 class="main-section__title the-title <?php if(isset($extra["section"])): ?> | mob:my-end-16 | desk:my-end-28 <?php endif;?>" <?php if(isset($extra["section"])): ?> data-size="bigger" <?php endif;?>>
              <?= $extra["titulo_bloque"] ;?>
            </h2>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <?php if(!empty($extra["child_categories"])): ?>
          <ul class="bag-list | mob:my-end-40 | desk:my-end-48">
            <?php foreach($extra["child_categories"] as $key => $value): ?>
            <li class="bag-list__item">
              <a href="<?php if(isset($extra["section"])): echo $extra["enlace_bloque"]; endif; ?><?php echo $value->slug; ?>/" class="bag-list__link" title="<?php echo $value->name; ?>"><?php echo $value->name; ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>
          <div class="_row" style="--col-gap: 1.75rem; --row-gap: 2.5rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-6">
              <figure class="main-card | u-position:relative">
                <div class="main-card__media">
                  <picture class="main-card__picture">
                    <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="401" height="308">
                    <img
                      <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="350"
                      height="226"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 350/226; --desk-aspect: 401/308"
                    >
                  </picture>
                  <!-- <a href="#" class="main-card__label the-bag">Universo al día</a> -->
                </div>
                <figcaption class="main-card__caption">
                  <?php if($extra['mostrar_cat']): ?>
                    <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                  <?php endif; ?>
                  <?php if($extra['mostrar_hr_fc']): ?>
                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>
                  <?php endif; ?>
                  <div class="main-card__wrapper">
                    <h3 class="main-card__title | u-display:inline">
                      <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link">
                        <?= $value['titulo']; ?>
                        <?php /*
                        <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                          <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#audio"></use>
                        </svg>
                        */ ?>
                      </a>
                    </h3>
                  </div>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>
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

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_6 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="shorts" class="main-section | mob:my-end-32 | desk:my-end-64" >
          <header class="main-section__header | all:my-end-20">
            <h2 class="the-title | main-section__title">Shorts</h2>

            <a href="#" class="main-section__link | main-section-link">
              <i
                class="main-section-link__icon | fa-solid fa-arrow-right"
                aria-hidden="true"
              ></i>
            </a>
          </header>

          <div class="main-section__body">
            <div class="desk:flex">
              <div class="desk:flex-1 | mob:my-end-20">
                <article
                  class="main-overlay-card"
                  data-theme="shorts"
                  data-hover="none"
                >
                  <img
                    loading="lazy"
                    src="https://placehold.co/246x438"
                    alt="{title}"
                    width="246"
                    height="438"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 9/16;"
                  >

                  <div class="main-overlay-card__caption">
                    <div class="main-overlay-card__icon main-overlay-card-icon">
                      <i
                        class="main-overlay-card-icon__element | fa-solid fa-play"
                        aria-hidden="true"
                      ></i>
                    </div>

                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Fruitcake caramels chocolate cheese
                      </a>
                    </h3>
                  </div>
                </article>
              </div>

              <div class="desk:flex-1 | mob:my-end-20">
                <article
                  class="main-overlay-card"
                  data-theme="shorts"
                  data-hover="none"
                >
                  <img
                    loading="lazy"
                    src="https://placehold.co/246x438"
                    alt="{title}"
                    width="246"
                    height="438"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 9/16;"
                  >

                  <div class="main-overlay-card__caption">
                    <div class="main-overlay-card__icon main-overlay-card-icon">
                      <i
                        class="main-overlay-card-icon__element | fa-solid fa-play"
                        aria-hidden="true"
                      ></i>
                    </div>

                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Fruitcake caramels chocolate cheese
                      </a>
                    </h3>
                  </div>
                </article>
              </div>

              <div class="desk:flex-1 | mob:my-end-20">
                <article
                  class="main-overlay-card"
                  data-theme="shorts"
                  data-hover="none"
                >
                  <img
                    loading="lazy"
                    src="https://placehold.co/246x438"
                    alt="{title}"
                    width="246"
                    height="438"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 9/16;"
                  >

                  <div class="main-overlay-card__caption">
                    <div class="main-overlay-card__icon main-overlay-card-icon">
                      <i
                        class="main-overlay-card-icon__element | fa-solid fa-play"
                        aria-hidden="true"
                      ></i>
                    </div>

                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Fruitcake caramels chocolate cheese
                      </a>
                    </h3>
                  </div>
                </article>
              </div>

              <div class="desk:flex-1 | mob:my-end-20">
                <article
                  class="main-overlay-card"
                  data-theme="shorts"
                  data-hover="none"
                >
                  <img
                    loading="lazy"
                    src="https://placehold.co/246x438"
                    alt="{title}"
                    width="246"
                    height="438"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 9/16;"
                  >

                  <div class="main-overlay-card__caption">
                    <div class="main-overlay-card__icon main-overlay-card-icon">
                      <i
                        class="main-overlay-card-icon__element | fa-solid fa-play"
                        aria-hidden="true"
                      ></i>
                    </div>

                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Fruitcake caramels chocolate cheese
                      </a>
                    </h3>
                  </div>
                </article>
              </div>

              <div class="desk:flex-1">
                <article
                  class="main-overlay-card"
                  data-theme="shorts"
                  data-hover="none"
                >
                  <img
                    loading="lazy"
                    src="https://placehold.co/246x438"
                    alt="{title}"
                    width="246"
                    height="438"
                    class="main-overlay-card__image | u-aspect-ratio"
                    style="--aspect: 9/16;"
                  >

                  <div class="main-overlay-card__caption">
                    <div class="main-overlay-card__icon main-overlay-card-icon">
                      <i
                        class="main-overlay-card-icon__element | fa-solid fa-play"
                        aria-hidden="true"
                      ></i>
                    </div>

                    <h3 class="main-overlay-card__title">
                      <a href="#" class="main-overlay-card__link">
                        Fruitcake caramels chocolate cheese
                      </a>
                    </h3>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </section>

        <?php /* 
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger"><?= $extra["titulo_bloque"] ;?></h1>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <a href="<?= $value['url']; ?>" class="program-card__permalink | u-cover:link" title='<?= $value['presentador']; ?>'> <?= $value['presentador']; ?> </a>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger">Programas</h1>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <p class="program-card__permalink | u-cover:link"> <?= $value['presentador']; ?> </p>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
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
      $cat_parent = '';

      // var_dump($extra); die();

      ob_start();
      ?>
      <!-- bloque_7 -->
      <?php if($device=='desktop' && count($data)>0 ): ?>

        <section id="up-next" class="main-section | mob:my-end-32 | desk:my-end-64" >
          <header class="main-section__header | all:my-end-20">
            <h2 class="the-title | main-section__title">Up Next</h2>
          </header>

          <div class="main-section__body | _row" style="--desk-row-gap: var(--space-8);" >
            
            <div class="_col-sm-6 | _col-md-4 | _col-lg-3">
              <article class="main-card">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>

            <div class="_col-sm-6 | _col-md-4 | _col-lg-3">
              <article class="main-card">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>

            <div class="_col-sm-6 | _col-md-4 | _col-lg-3">
              <article class="main-card">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>

            <div class="_col-sm-6 | _col-md-4 | _col-lg-3">
              <article class="main-card">
                <div class="main-card__media">
                  <img
                    loading="lazy"
                    src="https://placehold.co/421x237"
                    alt="{title}"
                    width="421"
                    height="237"
                    class="main-card__image | u-aspect-ratio"
                    style="--aspect: 16/9;"
                  >
                </div>

                <h2 class="main-card__title">
                  <a href="#" class="main-card__link">
                    Elizalde asegura que Argentina y Chile colaborarán para
                    “erradicar” violencia en el fútbol: Se conformará una mesa
                    técnica
                  </a>
                </h2>
              </article>
            </div>

          </div>
        </section>

        <?php /* 
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <!-- TITULO -->
          <?php if ($extra["activar_titulo_bloque"] ): ?>
          <header class="main-section__header">
            <?php if(isset($extra["enlace_bloque"])): ?><a href="<?= $extra["enlace_bloque"]; ?>" title="<?php echo $extra['titulo_bloque']; ?>"><?php endif; ?>
            <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger"><?= $extra["titulo_bloque"] ;?></h1>
            <?php if(isset($extra["enlace_bloque"])): ?></a><?php endif; ?>
          </header>
          <?php endif ?>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <a href="<?= $value['url']; ?>" class="program-card__permalink | u-cover:link" title='<?= $value['presentador']; ?>'> <?= $value['presentador']; ?> </a>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
        */ ?>

      <?php elseif($device=='mobile' && count($data)>0 ): ?>
        <article id="programas" class="mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger">Programas</h1>
          <div class="_row" style="--mob-row-gap: 2.25rem; --desk-col-gap: 1.375rem; --desk-row-gap: 4rem;">
            <?php foreach($data as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <img
                    <?php if($extra['first_block'] && $key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="308"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/308"
                  >
                </div>
                <figcaption class="program-card__caption | all:my-start-12">
                  <a href="<?= $value['url']; ?>" class="program-card__bag | u-cover:overlap"  title='<?= $value['titulo']; ?>'>
                    <?= $value['titulo']; ?>
                  </a>
                  <h2 class="program-card__title | all:my-start-12">
                    <p class="program-card__permalink | u-cover:link"> <?= $value['presentador']; ?> </p>
                  </h2>
                  <span class="program-card__date"><?= $value['horario']; ?></span>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>              

          </div>
        </article>
      <?php
      endif;

      $html = ob_get_contents();
      ob_end_clean();
      return $html;

    }

    function bloque_anidado($data=[],$device='',$extra=[]){

        $html      = '';

        // var_dump($data); die();

        ob_start();

        ?>
        <!-- bloque_anidado -->
        <?php if($device=='desktop' /* && count($data)>0 */ ): ?>
          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <?php if(!empty($extra['script_banner_block'])){ ?>
              <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block']; ?>
              </div>
            <?php } ?>
  

            <?php if(count($data)>0){ ?>
            <section id="lo-mas-leido-ahora" class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
              <header class="aside-section__header | all:my-end-24">
                <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
              </header>
              <div class="aside-section__body">
                <?php foreach($data as $key=>$value): ?>
                <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                  <picture class="main-card__picture">
                    <source
                      media="(min-width: 768px)"
                      srcset="<?= $value['imagen_src']; ?>"
                      width="162"
                      height="145"
                    >
                    <img
                      loading="lazy"
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="127"
                      height="127"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                    >
                  </picture>
                  <figcaption class="main-card__caption">
                    <time datetime="<?=$value["fecha_post"];?>" class="main-card__date"><?=$value["fecha"];?></time>
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                    <?php endif; ?>
                    <h3 class="main-card__title">
                      <a href="<?=$value["url"];?>" class="main-card__permalink | u-cover:link" title='<?=$value["titulo"];?>' >
                        <?=$value["titulo"];?>
                      </a>
                    </h3>
                  </figcaption>
                </figure>
                <?php endforeach; ?>
              </div>
            </section>
            <?php } ?>
            <?php if(!empty($extra['script_banner_block_2'])){ ?>
              <div class="u-the-banner | all:my-start-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block_2']; ?>
              </div>
            <?php } ?>
          <?php endif; ?>
          

        <?php elseif($device=='mobile' /*&& count($data)>0*/ ): ?>
          <?php if($extra['incluir_lateral_mas_leidos']): ?>
            <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
          <?php else: ?>
            <?php if(!empty($extra['script_banner_block']) && false){ ?>
              <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block']; ?>
              </div>
            <?php } ?>
            

            <?php if(count($data)>0){ ?>
            <section id="lo-mas-leido-ahora" class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
              <header class="aside-section__header | all:my-end-24">
                <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
              </header>
              <div class="aside-section__body">
                <?php foreach($data as $key=>$value): ?>
                <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                  <picture class="main-card__picture">
                    <source
                      media="(min-width: 768px)"
                      srcset="<?= $value['imagen_src']; ?>"
                      width="162"
                      height="145"
                    >
                    <img
                      loading="lazy"
                      src="<?= $value['imagen_src']; ?>"
                      alt="<?= $value['titulo']; ?>"
                      width="127"
                      height="127"
                      class="main-card__image | u-aspect-ratio"
                      style="--mob-aspect: 127/127; --desk-aspect: 162/145"
                    >
                  </picture>
                  <figcaption class="main-card__caption">
                    <time datetime="<?=$value["fecha_post"];?>" class="main-card__date"><?=$value["fecha"];?></time>
                    <?php if($extra['mostrar_cat']): ?>
                      <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                    <?php endif; ?>
                    <h3 class="main-card__title">
                      <a href="<?=$value["url"];?>" class="main-card__permalink | u-cover:link" title='<?=$value["titulo"];?>' >
                        <?=$value["titulo"];?>
                      </a>
                    </h3>
                  </figcaption>
                </figure>
                <?php endforeach; ?>
              </div>
            </section>
            <?php } ?>
            <?php if(!empty($extra['script_banner_block_2']) && false){ ?>
              <div class="u-the-banner | all:my-strat-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 350px; height: 250px; position: absolute;"></div>
                <?php echo $extra['script_banner_block_2']; ?>
              </div>
            <?php } ?>
  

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

          <div class="u-the-banner | all:my-<?= $data['margen_desk'] ?> | mob:hide" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 970px; height: 90px; position: absolute;"></div>
            <?php echo $data['banner_d'] ?>
          </div>

        <?php elseif($device=='mobile' && isset($data['banner_m']) && !empty($data['banner_m']) ): ?>   

          <div class="all:py-16 all:my-<?= $data['margen_mobi'] ?> | u-the-banner u-bg | desk:hide" style="--clr-bg: var(--clr-highlight);" style="display: flex; justify-content: center; min-height: 90px;">
            <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton" style="width: 300px; height: 90px; position: absolute;"></div>
            <?php echo $data['banner_m'] ?>
          </div>

        <?php

        endif;

        $html = ob_get_contents();

        ob_end_clean();

        return $html;

    }

  

}