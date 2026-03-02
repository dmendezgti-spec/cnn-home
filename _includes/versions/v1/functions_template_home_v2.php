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

  function bloque_1($data = [], $device = '', $extra = [])
  {

    $html = '';
    $i_for = 0;

    ob_start();
    ?>
                <!-- bloque_1 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64">

                          <!-- Columna izquierda -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1">
                            <?php for ($c = 0; $c < 2; $c++): ?>
                                    <?php if (!empty($data[$i_for])):
                                      $value = $data[$i_for];
                                      $i_for++; ?>
                                            <article class="main-card <?php if ($c == 0): ?>| all:my-end-16<?php endif; ?>">
                                              <div class="main-card__media">
                                                <a href="<?= $value['url']; ?>">
                                                  <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316" height="178"
                                                    class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                </a>

                                                <?php if (!empty($value['categoria'])): ?>
                                                        <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                                <?php endif; ?>
                                              </div>

                                              <h2 class="main-card__title">
                                                <a href="<?= $value['url']; ?>" class="main-card__link">
                                                  <?= $value['titulo']; ?>
                                                </a>
                                              </h2>
                          
                                              <?php if (!empty($value['hora'])): ?>
                                                      <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                              <?php endif; ?>
                                            </article>
                                    <?php endif; ?>
                            <?php endfor; ?>
                          </div>

                          <!-- Columna central -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                    <article class="main-card" data-size="bigger" data-inverse>
                                      <div class="main-card__media">
                                        <a href="<?= $value['url']; ?>">
                                          <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="632" height="356"
                                            class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                        </a>
                                        <?php if (!empty($value['categoria'])): ?>
                                                <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                        <?php endif; ?>
                                      </div>

                                      <h2 class="main-card__title">
                                        <a href="<?= $value['url']; ?>" class="main-card__link">
                                          <?= $value['titulo']; ?>
                                        </a>
                                      </h2>
                                    </article>
                            <?php endif; ?>

                            <ul class="main-list | all:my-start-16">
                              <?php for ($c = 0; $c < 2; $c++): ?>
                                      <?php if (!empty($data[$i_for])):
                                        $value = $data[$i_for];
                                        $i_for++; ?>
                                              <li class="main-list__item">
                                                <a href="<?= $value['url']; ?>" class="main-list__link"><?= $value['titulo']; ?></a>
                                              </li>
                                      <?php endif; ?>
                              <?php endfor; ?>
                            </ul>
                          </div>

                          <!-- Columna derecha -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                  <article class="main-card | all:my-end-16">
                                    <div class="main-card__media">
                                      <a href="<?= $value['url']; ?>">
                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316" height="178"
                                          class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                      </a>

                                      <?php if (!empty($value['post_format']) && $value['post_format'] === 'video'): ?>
                                              <span class="main-card__icon | the-circle-icon">
                                                <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image">
                                                  <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                                                </svg>
                                              </span>
                                      <?php endif; ?>

                                      <?php if (!empty($value['categoria'])): ?>
                                              <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                      <?php endif; ?>
                                    </div>

                                    <h2 class="main-card__title">
                                      <a href="<?= $value['url']; ?>" class="main-card__link">
                                        <?= $value['titulo']; ?>
                                      </a>
                                    </h2>
                                  </article>
                            <?php endif; ?>

                            <?php for ($c = 0; $c < 3; $c++): ?>
                                    <?php if (!empty($data[$i_for])):
                                      $value = $data[$i_for];
                                      $i_for++; ?>
                                            <article class="main-card | all:my-end-16" data-orientation="lateral">
                                              <div class="main-card__media">
                                                <a href="<?= $value['url']; ?>">
                                                  <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="120" height="68"
                                                    class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                </a>
                                              </div>

                                              <h2 class="main-card__title">
                                                <a href="<?= $value['url']; ?>" class="main-card__link">
                                                  <?= $value['titulo']; ?>
                                                </a>
                                              </h2>
                                            </article>
                                    <?php endif; ?>
                            <?php endfor; ?>
                          </div>

                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section class="main-highlight-section | mob:my-end-32 | desk:my-end-64">

                          <!-- Columna central (primero en mobile) -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-1 | desk:flex-2">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                    <article class="main-card" data-size="bigger" data-inverse>
                                      <div class="main-card__media">
                                        <a href="<?= $value['url']; ?>">
                                          <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="632" height="356"
                                            class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                        </a>
                                        <?php if (!empty($value['categoria'])): ?>
                                                <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                        <?php endif; ?>
                                      </div>

                                      <h2 class="main-card__title">
                                        <a href="<?= $value['url']; ?>" class="main-card__link">
                                          <?= $value['titulo']; ?>
                                        </a>
                                      </h2>
                                    </article>
                            <?php endif; ?>

                            <ul class="main-list | all:my-start-16">
                              <?php for ($c = 0; $c < 2; $c++): ?>
                                      <?php if (!empty($data[$i_for])):
                                        $value = $data[$i_for];
                                        $i_for++; ?>
                                              <li class="main-list__item">
                                                <a href="<?= $value['url']; ?>" class="main-list__link"><?= $value['titulo']; ?></a>
                                              </li>
                                      <?php endif; ?>
                              <?php endfor; ?>
                            </ul>
                          </div>

                          <!-- Columna izquierda (segunda en mobile) -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-2 | desk:flex-1">
                            <?php for ($c = 0; $c < 2; $c++): ?>
                                    <?php if (!empty($data[$i_for])):
                                      $value = $data[$i_for];
                                      $i_for++; ?>
                                            <article class="main-card <?php if ($c == 0): ?>| all:my-end-16<?php endif; ?>">
                                              <div class="main-card__media">
                                                <a href="<?= $value['url']; ?>">
                                                  <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316" height="178"
                                                    class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                </a>

                                                <?php if (!empty($value['categoria'])): ?>
                                                        <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                                <?php endif; ?>
                                              </div>

                                              <h2 class="main-card__title">
                                                <a href="<?= $value['url']; ?>" class="main-card__link">
                                                  <?= $value['titulo']; ?>
                                                </a>
                                              </h2>

                                              <?php if (!empty($value['hora'])): ?>
                                                      <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                              <?php endif; ?>
                                            </article>
                                    <?php endif; ?>
                            <?php endfor; ?>
                          </div>

                          <!-- Columna derecha (tercera en mobile) -->
                          <div class="main-highlight-section__item | mob:flex-1 mob:order-3 | desk:flex-1">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                  <article class="main-card | all:my-end-16">
                                    <div class="main-card__media">
                                      <a href="<?= $value['url']; ?>">
                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316" height="178"
                                          class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                      </a>

                                      <?php if (!empty($value['post_format']) && $value['post_format'] === 'video'): ?>
                                              <span class="main-card__icon | the-circle-icon">
                                                <svg alt="Reproducir" aria-hidden="true" class="the-circle-icon__image">
                                                  <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#play"></use>
                                                </svg>
                                              </span>
                                      <?php endif; ?>

                                      <?php if (!empty($value['categoria'])): ?>
                                              <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                      <?php endif; ?>
                                    </div>

                                    <h2 class="main-card__title">
                                      <a href="<?= $value['url']; ?>" class="main-card__link">
                                        <?= $value['titulo']; ?>
                                      </a>
                                    </h2>
                                  </article>
                            <?php endif; ?>

                            <?php for ($c = 0; $c < 3; $c++): ?>
                                    <?php if (!empty($data[$i_for])):
                                      $value = $data[$i_for];
                                      $i_for++; ?>
                                            <article class="main-card | all:my-end-16" data-orientation="lateral">
                                              <div class="main-card__media">
                                                <a href="<?= $value['url']; ?>">
                                                  <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="120" height="68"
                                                    class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                </a>
                                              </div>

                                              <h2 class="main-card__title">
                                                <a href="<?= $value['url']; ?>" class="main-card__link">
                                                  <?= $value['titulo']; ?>
                                                </a>
                                              </h2>
                                            </article>
                                    <?php endif; ?>
                            <?php endfor; ?>
                          </div>

                        </section>

                <?php endif; ?>

                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_2($data = [], $device = '', $extra = [])
  {

    $html = '';
    $i_for = 0;

    ob_start();
    ?>
                <!-- bloque_2 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section id="negocios" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Negocios'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                    <article class="alt-card | flex | mob:flex-column | all:my-end-16">
                                      <div class="alt-card__caption | mob:order-2 | desk:flex-1">
                                        <h3 class="alt-card__title">
                                          <a href="<?= $value['url']; ?>" class="alt-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h3>

                                        <a href="<?= $value['url']; ?>" class="alt-card__button | the-button" data-theme="secondary"
                                          data-hover="secondary-light">Ver más</a>
                                      </div>

                                      <a href="<?= $value['url']; ?>" class="alt-card__media | mob:order-1 | desk:flex-1">
                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="640" height="360"
                                          class="alt-card__image | u-aspect-ratio" style="--aspect: 640/360;">

                                        <?php if (!empty($value['post_format']) && $value['post_format'] === 'video'): ?>
                                                <div class="alt-card__icon | alt-card-icon">
                                                  <i class="alt-card-icon__icon | fa-solid fa-play" aria-hidden="true"></i>
                                                </div>
                                        <?php endif; ?>

                                        <?php if (!empty($value['hora'])): ?>
                                                <span class="alt-card__duration | alt-card-duration">
                                                  <i class="alt-card-duration__icon | fa-solid fa-play" aria-hidden="true"></i><?= $value['hora']; ?>
                                                </span>
                                        <?php endif; ?>
                                      </a>
                                    </article>
                            <?php endif; ?>

                            <div class="desk:flex">
                              <?php for ($c = 0; $c < 3; $c++): ?>
                                      <?php if (!empty($data[$i_for])):
                                        $value = $data[$i_for];
                                        $i_for++; ?>
                                              <div class="desk:flex-1 | mob:my-end-16">
                                                <article class="main-card">
                                                  <div class="main-card__media">
                                                    <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                                      height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                    <?php if (!empty($value['categoria'])): ?>
                                                            <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                                    <?php endif; ?>
                                                  </div>

                                                  <h2 class="main-card__title">
                                                    <a href="<?= $value['url']; ?>" class="main-card__link">
                                                      <?= $value['titulo']; ?>
                                                    </a>
                                                  </h2>

                                                  <?php if (!empty($value['hora'])): ?>
                                                          <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                                  <?php endif; ?>
                                                </article>
                                              </div>
                                      <?php endif; ?>
                              <?php endfor; ?>
                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section id="negocios" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Negocios'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php if (!empty($data[$i_for])):
                              $value = $data[$i_for];
                              $i_for++; ?>
                                    <article class="alt-card | flex | mob:flex-column | all:my-end-16">
                                      <a href="<?= $value['url']; ?>" class="alt-card__media | mob:order-1 | desk:flex-1">
                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="640" height="360"
                                          class="alt-card__image | u-aspect-ratio" style="--aspect: 640/360;">

                                        <?php if (!empty($value['post_format']) && $value['post_format'] === 'video'): ?>
                                                <div class="alt-card__icon | alt-card-icon">
                                                  <i class="alt-card-icon__icon | fa-solid fa-play" aria-hidden="true"></i>
                                                </div>
                                        <?php endif; ?>
                                      </a>
                                      <div class="alt-card__caption | mob:order-2 | desk:flex-1">
                                        <h3 class="alt-card__title">
                                          <a href="<?= $value['url']; ?>" class="alt-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h3>
                                      </div>
                                    </article>
                            <?php endif; ?>

                            <?php for ($c = 0; $c < 3; $c++): ?>
                                    <?php if (!empty($data[$i_for])):
                                      $value = $data[$i_for];
                                      $i_for++; ?>
                                            <div class="mob:my-end-16">
                                              <article class="main-card">
                                                <div class="main-card__media">
                                                  <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                                    height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                  <?php if (!empty($value['categoria'])): ?>
                                                          <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                                  <?php endif; ?>
                                                </div>

                                                <h2 class="main-card__title">
                                                  <a href="<?= $value['url']; ?>" class="main-card__link">
                                                    <?= $value['titulo']; ?>
                                                  </a>
                                                </h2>

                                                <?php if (!empty($value['hora'])): ?>
                                                        <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                                <?php endif; ?>
                                              </article>
                                            </div>
                                    <?php endif; ?>
                            <?php endfor; ?>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_3($data = [], $device = '', $extra = [])
  {

    $html = '';
    $i_for = 0;

    ob_start();
    ?>
                <!-- bloque_3 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section class="desk:flex | mob:my-end-32 | desk:my-end-64">

                          <!-- Lo Último -->
                          <div id="lo-ultimo" class="main-section | desk:flex-1 | mob:my-end-24">
                            <header class="main-section__header | all:my-end-20">
                              <h3 class="the-title | main-section__title">
                                <?php echo !empty($extra['titulo_1']) ? $extra['titulo_1'] : 'Lo Último'; ?></h3>
                            </header>

                            <div class="main-section__body">
                              <?php if (!empty($data[$i_for])):
                                $value = $data[$i_for];
                                $i_for++; ?>
                                      <article class="main-card | all:my-end-24">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>
                                      </article>
                              <?php endif; ?>

                              <ul class="main-list | all:my-start-24" data-type="unnumbered">
                                <?php for ($c = 0; $c < 4; $c++): ?>
                                        <?php if (!empty($data[$i_for])):
                                          $value = $data[$i_for];
                                          $i_for++; ?>
                                                <li class="main-list__item">
                                                  <a href="<?= $value['url']; ?>" class="main-list__link"><?= $value['titulo']; ?></a>
                                                </li>
                                        <?php endif; ?>
                                <?php endfor; ?>
                              </ul>
                            </div>
                          </div>

                          <!-- País -->
                          <div id="pais" class="main-section | desk:flex-1 | mob:my-end-24">
                            <header class="main-section__header | all:my-end-20">
                              <h3 class="the-title | main-section__title">
                                <?php echo !empty($extra['titulo_2']) ? $extra['titulo_2'] : 'País'; ?></h3>
                            </header>

                            <div class="main-section__body">
                              <?php if (!empty($data[$i_for])):
                                $value = $data[$i_for];
                                $i_for++; ?>
                                      <article class="main-card | all:my-end-24">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>
                                      </article>
                              <?php endif; ?>

                              <?php for ($c = 0; $c < 3; $c++): ?>
                                      <?php if (!empty($data[$i_for])):
                                        $value = $data[$i_for];
                                        $i_for++; ?>
                                              <article class="main-card | all:my-end-16" data-orientation="lateral">
                                                <div class="main-card__media">
                                                  <a href="<?= $value['url']; ?>">
                                                    <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="120"
                                                      height="68" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                  </a>
                                                </div>

                                                <h2 class="main-card__title">
                                                  <a href="<?= $value['url']; ?>" class="main-card__link">
                                                    <?= $value['titulo']; ?>
                                                  </a>
                                                </h2>
                                              </article>
                                      <?php endif; ?>
                              <?php endfor; ?>

                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section class="mob:my-end-32 | desk:my-end-64">

                          <!-- Lo Último -->
                          <div id="lo-ultimo" class="main-section | mob:my-end-24">
                            <header class="main-section__header | all:my-end-20">
                              <h3 class="the-title | main-section__title">
                                <?php echo !empty($extra['titulo_1']) ? $extra['titulo_1'] : 'Lo Último'; ?></h3>
                            </header>

                            <div class="main-section__body">
                              <?php if (!empty($data[$i_for])):
                                $value = $data[$i_for];
                                $i_for++; ?>
                                      <article class="main-card | all:my-end-24">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>
                                      </article>
                              <?php endif; ?>

                              <ul class="main-list | all:my-start-24" data-type="unnumbered">
                                <?php for ($c = 0; $c < 4; $c++): ?>
                                        <?php if (!empty($data[$i_for])):
                                          $value = $data[$i_for];
                                          $i_for++; ?>
                                                <li class="main-list__item">
                                                  <a href="<?= $value['url']; ?>" class="main-list__link"><?= $value['titulo']; ?></a>
                                                </li>
                                        <?php endif; ?>
                                <?php endfor; ?>
                              </ul>
                            </div>
                          </div>

                          <!-- País -->
                          <div id="pais" class="main-section | mob:my-end-24">
                            <header class="main-section__header | all:my-end-20">
                              <h3 class="the-title | main-section__title">
                                <?php echo !empty($extra['titulo_2']) ? $extra['titulo_2'] : 'País'; ?></h3>
                            </header>

                            <div class="main-section__body">
                              <?php if (!empty($data[$i_for])):
                                $value = $data[$i_for];
                                $i_for++; ?>
                                      <article class="main-card | all:my-end-24">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>
                                      </article>
                              <?php endif; ?>

                              <?php for ($c = 0; $c < 3; $c++): ?>
                                      <?php if (!empty($data[$i_for])):
                                        $value = $data[$i_for];
                                        $i_for++; ?>
                                              <article class="main-card | all:my-end-16" data-orientation="lateral">
                                                <div class="main-card__media">
                                                  <a href="<?= $value['url']; ?>">
                                                    <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="120"
                                                      height="68" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                                  </a>
                                                </div>

                                                <h2 class="main-card__title">
                                                  <a href="<?= $value['url']; ?>" class="main-card__link">
                                                    <?= $value['titulo']; ?>
                                                  </a>
                                                </h2>
                                              </article>
                                      <?php endif; ?>
                              <?php endfor; ?>

                            </div>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_4($data = [], $device = '', $extra = [])
  {
    $html = '';
    ob_start();
    ?>
                <!-- bloque_4 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section id="deportes" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Deportes'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <div class="desk:flex">
                              <?php $i = 0;
                              foreach ($data as $value):
                                if ($i >= 5)
                                  break;
                                $i++; ?>
                                      <div class="desk:flex-1 | mob:my-end-16">
                                        <article class="main-card">
                                          <div class="main-card__media">
                                            <a href="<?= $value['url']; ?>">
                                              <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                                height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                            </a>
                                            <?php if (!empty($value['categoria'])): ?>
                                                    <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                            <?php endif; ?>
                                          </div>

                                          <h2 class="main-card__title">
                                            <a href="<?= $value['url']; ?>" class="main-card__link">
                                              <?= $value['titulo']; ?>
                                            </a>
                                          </h2>

                                          <?php if (!empty($value['hora'])): ?>
                                                  <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                          <?php endif; ?>
                                        </article>
                                      </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section id="deportes" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Deportes'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php $i = 0;
                            foreach ($data as $value):
                              if ($i >= 5)
                                break;
                              $i++; ?>
                                    <div class="mob:my-end-16">
                                      <article class="main-card">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>

                                        <?php if (!empty($value['hora'])): ?>
                                                <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                        <?php endif; ?>
                                      </article>
                                    </div>
                            <?php endforeach; ?>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_5($data = [], $device = '', $extra = [])
  {
    $html = '';
    ob_start();
    ?>
                <!-- bloque_5 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section id="tendencias" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Tendencias'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <div class="desk:flex">
                              <?php $i = 0;
                              foreach ($data as $value):
                                if ($i >= 3)
                                  break;
                                $i++; ?>
                                      <div class="desk:flex-1 | mob:my-end-16">
                                        <article class="main-card">
                                          <div class="main-card__media">
                                            <a href="<?= $value['url']; ?>">
                                              <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316"
                                                height="178" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                            </a>
                                            <?php if (!empty($value['categoria'])): ?>
                                                    <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                            <?php endif; ?>
                                          </div>

                                          <h2 class="main-card__title">
                                            <a href="<?= $value['url']; ?>" class="main-card__link">
                                              <?= $value['titulo']; ?>
                                            </a>
                                          </h2>

                                          <?php if (!empty($value['hora'])): ?>
                                                  <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                          <?php endif; ?>
                                        </article>
                                      </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section id="tendencias" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Tendencias'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php $i = 0;
                            foreach ($data as $value):
                              if ($i >= 3)
                                break;
                              $i++; ?>
                                    <div class="mob:my-end-16">
                                      <article class="main-card">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="316"
                                              height="178" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>

                                        <?php if (!empty($value['hora'])): ?>
                                                <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                        <?php endif; ?>
                                      </article>
                                    </div>
                            <?php endforeach; ?>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_6($data = [], $device = '', $extra = [])
  {
    $html = '';
    ob_start();
    ?>
                <!-- bloque_6 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section id="mundo" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Mundo'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <div class="desk:flex">
                              <?php $i = 0;
                              foreach ($data as $value):
                                if ($i >= 5)
                                  break;
                                $i++; ?>
                                      <div class="desk:flex-1 | mob:my-end-16">
                                        <article class="main-card">
                                          <div class="main-card__media">
                                            <a href="<?= $value['url']; ?>">
                                              <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                                height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                            </a>
                                            <?php if (!empty($value['categoria'])): ?>
                                                    <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                            <?php endif; ?>
                                          </div>

                                          <h2 class="main-card__title">
                                            <a href="<?= $value['url']; ?>" class="main-card__link">
                                              <?= $value['titulo']; ?>
                                            </a>
                                          </h2>

                                          <?php if (!empty($value['hora'])): ?>
                                                  <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                          <?php endif; ?>
                                        </article>
                                      </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section id="mundo" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Mundo'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php $i = 0;
                            foreach ($data as $value):
                              if ($i >= 5)
                                break;
                              $i++; ?>
                                    <div class="mob:my-end-16">
                                      <article class="main-card">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>

                                        <?php if (!empty($value['hora'])): ?>
                                                <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                        <?php endif; ?>
                                      </article>
                                    </div>
                            <?php endforeach; ?>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_7($data = [], $device = '', $extra = [])
  {
    $html = '';
    ob_start();
    ?>
                <!-- bloque_7 -->
                <?php if ($device == 'desktop' && count($data) > 0): ?>

                        <section id="opinion" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Opinión'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <div class="desk:flex">
                              <?php $i = 0;
                              foreach ($data as $value):
                                if ($i >= 4)
                                  break;
                                $i++; ?>
                                      <div class="desk:flex-1 | mob:my-end-16">
                                        <article class="main-card">
                                          <div class="main-card__media">
                                            <a href="<?= $value['url']; ?>">
                                              <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                                height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                            </a>
                                            <?php if (!empty($value['categoria'])): ?>
                                                    <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                            <?php endif; ?>
                                          </div>

                                          <h2 class="main-card__title">
                                            <a href="<?= $value['url']; ?>" class="main-card__link">
                                              <?= $value['titulo']; ?>
                                            </a>
                                          </h2>

                                          <?php if (!empty($value['hora'])): ?>
                                                  <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                          <?php endif; ?>
                                        </article>
                                      </div>
                              <?php endforeach; ?>
                            </div>
                          </div>
                        </section>

                <?php elseif ($device == 'mobile' && count($data) > 0): ?>

                        <section id="opinion" class="main-section | mob:my-end-32 | desk:my-end-64">
                          <header class="main-section__header | all:my-end-20">
                            <h2 class="the-title | main-section__title">
                              <?php echo !empty($extra['titulo_bloque']) ? $extra['titulo_bloque'] : 'Opinión'; ?></h2>
                          </header>

                          <div class="main-section__body">
                            <?php $i = 0;
                            foreach ($data as $value):
                              if ($i >= 4)
                                break;
                              $i++; ?>
                                    <div class="mob:my-end-16">
                                      <article class="main-card">
                                        <div class="main-card__media">
                                          <a href="<?= $value['url']; ?>">
                                            <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="421"
                                              height="237" class="main-card__image | u-aspect-ratio" style="--aspect: 16/9;">
                                          </a>
                                          <?php if (!empty($value['categoria'])): ?>
                                                  <a class="main-card__bag" href="<?= $value['categoria_url']; ?>"><?= $value['categoria']; ?></a>
                                          <?php endif; ?>
                                        </div>

                                        <h2 class="main-card__title">
                                          <a href="<?= $value['url']; ?>" class="main-card__link">
                                            <?= $value['titulo']; ?>
                                          </a>
                                        </h2>

                                        <?php if (!empty($value['hora'])): ?>
                                                <p class="main-card__time | all:my-start-8"><?= $value['hora']; ?></p>
                                        <?php endif; ?>
                                      </article>
                                    </div>
                            <?php endforeach; ?>
                          </div>
                        </section>

                <?php endif; ?>
                <?php
                $html = ob_get_clean();
                return $html;
  }

  function bloque_anidado($data = [], $device = '', $extra = [])
  {

    $html = '';

    // var_dump($data); die();\

    ob_start();

    ?>
                <!-- bloque_anidado -->
                <?php if ($device == 'desktop' /* && count($data)>0 */): ?>
                        <?php if ($extra['incluir_lateral_mas_leidos']): ?>
                                <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
                        <?php else: ?>
                                <?php if (!empty($extra['script_banner_block'])) { ?>
                                        <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                                            style="width: 350px; height: 250px; position: absolute;"></div>
                                          <?php echo $extra['script_banner_block']; ?>
                                        </div>
                                <?php } ?>


                                <?php if (count($data) > 0) { ?>
                                        <section id="lo-mas-leido-ahora"
                                          class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
                                          <header class="aside-section__header | all:my-end-24">
                                            <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
                                          </header>
                                          <div class="aside-section__body">
                                            <?php foreach ($data as $key => $value): ?>
                                                    <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                                                      <picture class="main-card__picture">
                                                        <source media="(min-width: 768px)" srcset="<?= $value['imagen_src']; ?>" width="162" height="145">
                                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="127" height="127"
                                                          class="main-card__image | u-aspect-ratio" style="--mob-aspect: 127/127; --desk-aspect: 162/145">
                                                      </picture>
                                                      <figcaption class="main-card__caption">
                                                        <time datetime="<?= $value["fecha_post"]; ?>" class="main-card__date"><?= $value["fecha"]; ?></time>
                                                        <?php if ($extra['mostrar_cat']): ?>
                                                                <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap"
                                                                  title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                                                        <?php endif; ?>
                                                        <h3 class="main-card__title">
                                                          <a href="<?= $value["url"]; ?>" class="main-card__permalink | u-cover:link" title='<?= $value["titulo"]; ?>'>
                                                            <?= $value["titulo"]; ?>
                                                          </a>
                                                        </h3>
                                                      </figcaption>
                                                    </figure>
                                            <?php endforeach; ?>
                                          </div>
                                        </section>
                                <?php } ?>
                                <?php if (!empty($extra['script_banner_block_2'])) { ?>
                                        <div class="u-the-banner | all:my-start-48 | mob:hide"
                                          style="display: flex; justify-content: center; min-height: 250px;">
                                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                                            style="width: 350px; height: 250px; position: absolute;"></div>
                                          <?php echo $extra['script_banner_block_2']; ?>
                                        </div>
                                <?php } ?>
                        <?php endif; ?>


                <?php elseif ($device == 'mobile' /*&& count($data)>0*/): ?>
                        <?php if ($extra['incluir_lateral_mas_leidos']): ?>
                                <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
                        <?php else: ?>
                                <?php if (!empty($extra['script_banner_block']) && false) { ?>
                                        <div class="u-the-banner | all:my-end-48 | mob:hide" style="display: flex; justify-content: center; min-height: 250px;">
                                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                                            style="width: 350px; height: 250px; position: absolute;"></div>
                                          <?php echo $extra['script_banner_block']; ?>
                                        </div>
                                <?php } ?>


                                <?php if (count($data) > 0) { ?>
                                        <section id="lo-mas-leido-ahora"
                                          class="aside-section | mob:my-<?= $extra['margen_mobi'] ?> | desk:my-<?= $extra['margen_desk'] ?>">
                                          <header class="aside-section__header | all:my-end-24">
                                            <h2 class="aside-section__title the-title">Lo más leído / ahora</h2>
                                          </header>
                                          <div class="aside-section__body">
                                            <?php foreach ($data as $key => $value): ?>
                                                    <figure class="main-card | u-position:relative | all:my-start-24" data-orientation="horizontal">
                                                      <picture class="main-card__picture">
                                                        <source media="(min-width: 768px)" srcset="<?= $value['imagen_src']; ?>" width="162" height="145">
                                                        <img loading="lazy" src="<?= $value['imagen_src']; ?>" alt="<?= $value['titulo']; ?>" width="127" height="127"
                                                          class="main-card__image | u-aspect-ratio" style="--mob-aspect: 127/127; --desk-aspect: 162/145">
                                                      </picture>
                                                      <figcaption class="main-card__caption">
                                                        <time datetime="<?= $value["fecha_post"]; ?>" class="main-card__date"><?= $value["fecha"]; ?></time>
                                                        <?php if ($extra['mostrar_cat']): ?>
                                                                <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap"
                                                                  title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>
                                                        <?php endif; ?>
                                                        <h3 class="main-card__title">
                                                          <a href="<?= $value["url"]; ?>" class="main-card__permalink | u-cover:link" title='<?= $value["titulo"]; ?>'>
                                                            <?= $value["titulo"]; ?>
                                                          </a>
                                                        </h3>
                                                      </figcaption>
                                                    </figure>
                                            <?php endforeach; ?>
                                          </div>
                                        </section>
                                <?php } ?>
                                <?php if (!empty($extra['script_banner_block_2']) && false) { ?>
                                        <div class="u-the-banner | all:my-strat-48 | mob:hide"
                                          style="display: flex; justify-content: center; min-height: 250px;">
                                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                                            style="width: 350px; height: 250px; position: absolute;"></div>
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

  function bloque_publicidad($data = [], $device = '')
  {

    $html = '';

    ob_start();

    ?>
                <!-- Bloque Publicidad -->
                <?php if ($device == 'desktop' /*&& isset($data['banner_d']) && !empty($data['banner_d'])*/): ?>

                        <div class="u-the-banner | all:my-<?= $data['margen_desk'] ?> | mob:hide"
                          style="display: flex; justify-content: center; min-height: 90px;">
                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                            style="width: 970px; height: 90px; position: absolute;"></div>
                          <?php echo $data['banner_d'] ?>
                        </div>

                <?php elseif ($device == 'mobile' && isset($data['banner_m']) && !empty($data['banner_m'])): ?>

                        <div class="all:py-16 all:my-<?= $data['margen_mobi'] ?> | u-the-banner u-bg | desk:hide"
                          style="--clr-bg: var(--clr-highlight);" style="display: flex; justify-content: center; min-height: 90px;">
                          <div class="ad-skeleton skeleton-rect" aria-hidden="false" role="status" aria-live="polite" id="adSkeleton"
                            style="width: 300px; height: 90px; position: absolute;"></div>
                          <?php echo $data['banner_m'] ?>
                        </div>

                        <?php

                endif;

                $html = ob_get_contents();

                ob_end_clean();

                return $html;

  }



}