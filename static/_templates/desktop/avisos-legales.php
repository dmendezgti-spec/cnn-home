<?php 
    echo '<!--#set var="is_search_page" value="1" -->';
    echo '<!--#set var="chartbeat_section" value="avisoslegales" -->';
    echo '<!--#set var="chartbeat_autor" value="EL DÍNAMO" -->';

    if( isset($name_category) && isset($name_category['slug']) ){
        echo '<!--#set var="search_page_category_slug" value="'.$name_category['slug'].'" -->';
        echo '<!--#set var="data_path_ads" value="/carolina.cl/'.$name_category['slug'].'/home" -->';
    }
    if( isset($name_tag) && isset($name_tag['slug']) )
        echo '<!--#set var="search_page_tag_slug" value="'.$name_tag['slug'].'" -->';
    
    // var_dump($datos_post); die();
    // var_dump($user); die();
?>

<?php include_once $path_globals."/common_header.html"; ?>

    <main class="main | mob:py-start-24 mob:py-end-24 | desk:py-start-32 desk:py-end-72">
      <div class="main__container | u-container">
        <section id="avisos-legales" class="main-section | u-wrapper" style="--w: 70.625rem;">
          <header class="main-section__header | mob:my-end-12 | desk:my-end-28">
            <h1 class="main-section__title | the-title" data-size="bigger">Avisos legales</h1>
          </header>

          <div class="main-section__body">
            <p class="the-text | all:my-start-0 | mob:my-end-28 | desk:my-end-48">
              Si necesitas publicar de manera rápida un aviso legal en un medio de comunicación de circulación nacional, contáctate con nuestro equipo a través del correo <a href="mailto:avisos@eldinamo.cl" class="u-font-weight-600">avisos@eldinamo.cl</a> Envíanos tu información y lo gestionaremos.
            </p>

            <div class="main-content-grid">
              <div class="main-content-grid__item">
                <section id="buscar-aviso" class="main-box | mob:my-end-28 | desk:my-end-64">
                  <header class="main-box__header">
                    <h2 class="main-box__title | the-title | mob:my-end-8 | desk:my-end-16" data-size="big" data-type="sans">Buscar aviso</h2>
                  </header>

                  <div class="main-box__body">
                    <form action="" class="main-box__form main-box-form">
                      <div class="main-box-form__group | desk:my-end-48">
                        <label for="category" class="main-box-form__label | all:my-end-4">Selecciona una categoría</label>

                        <div class="main-box-form__wrapper main-box-form-wrapper">
                          <select name="category" id="category" class="main-box-form-wrapper__select main-box-form__input">
                            <option value="">Seleccione...</option>    
                            <?php foreach($categories_list_avisos as $key=>$category): ?>  
                            <option value="<?php echo $category['slug'] ?>"><?php echo $category['name'] ?></option>
                            <?php endforeach; ?>
                          </select>

                          <svg width="12" height="9" class="main-box-form-wrapper__icon | u-img" style="--w: 0.75rem;">
                            <use href="./assets/img/sprite.svg#arrow-bottom"></use>
                          </svg>
                        </div>
                      </div>

                      <div class="main-box-form__group | desk:my-end-48">
                        <label for="search" class="main-box-form__label | all:my-end-4">Ingresar palabra clave</label>

                        <div class="main-box-form__wrapper main-box-form-wrapper">
                          <input type="text" name="search" id="search" class="main-box-form__input" placeholder="Notificación, rut, número de cheque , etc." />
                        </div>
                      </div>

                      <div class="main-box-form__group | desk:my-end-48">
                        <label for="from" class="main-box-form__label | all:my-end-4">Fecha:</label>

                        <div class="main-box-form__wrapper main-box-form-wrapper" data-layout="dual">
                          <input type="text" name="from" id="from" class="main-box-form__input" placeholder="Desde" />
                          <input type="text" name="until" id="until" class="main-box-form__input" placeholder="Hasta" />
                        </div>
                      </div>

                      <div class="main-box-form__group | flex justify-end align-end">
                        <button type="submit" class="main-box-form__button">
                          <svg class="main-box-form__icon | u-img" width="14" height="13" style="--mob-w: 0.5rem; --desk-w: 0.875rem;">
                            <use href="./assets/img/sprite.svg#search-alt"></use>
                          </svg>
                          Buscar
                        </button>
                      </div>
                    </form>
                  </div>
                </section>

                <section id="categorias" class="main-box">
                  <header class="main-box__header">
                    <h2 class="main-box__title | the-title | mob:my-end-4 | desk:my-end-16" data-size="big" data-type="sans">Categorías</h2>
                  </header>

                  <div class="main-box__body">
                    <ul class="main-box__list | main-box-list | u-list-reset">
                      <?php foreach($categories_list_avisos as $key=>$category): ?>  
                        <li class="main-box-list__item">
                          <a href="/avisos-legales/seccion-avisos/<?php echo $category['slug'] ?>/" class="main-box-list__permalink | hover:underline"><?php echo $category['name'] ?></a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </div>
                </section>
              </div>

              <div class="main-content-grid__item | mob:my-start-24">
                <section id="ultimos-avisos" class="main-box">
                  <header class="main-box__header">
                    <h2 class="main-box__title | the-title | all:my-end-16" data-size="big" data-type="sans">Últimos avisos</h2>
                  </header>

                  <div class="main-box__body">
                    <div class="cards-grid">

                      <?php foreach($datos_post as $key=>$value): ?>
                        <article class="cards-grid__item">
                          <header class="cards-grid__header">
                            <h3 class="cards-grid__title">
                              <a href="<?php echo $value['url']; ?>" class="cards-grid__permalink"><?php echo $value['titulo'] ?></a>
                            </h3>
                          </header>

                          <footer class="cards-grid__footer">
                            <time datetime="" class="cards-grid__date"><?php echo $value['fecha']; ?></time>

                            <a href="<?php echo $value['url']; ?>" class="cards-grid__button">
                              Ver aviso

                              <svg class="u-img" width="7" height="9" style="--w: 0.4375rem;">
                                <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#arrow-right"></use>
                              </svg>
                            </a>
                          </footer>
                        </article>
                      <?php endforeach; ?>

                    </div>

                    <?php echo $pagination_html; ?>

                  </div>
                </section>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>

<script id="segmentation_js_vars">

    var global_section          = 'search';
    var global_device           = "desktop";
    var global_post_id = '';

</script>

<?php include_once $path_globals."/common_footer.html"; ?>