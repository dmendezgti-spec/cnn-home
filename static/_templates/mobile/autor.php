<?php 
    echo '<!--#set var="is_search_page" value="1" -->';
    echo '<!--#set var="title_search" value="'.implode(', ', $text_search).'" -->';
    echo '<!--#set var="$paginating" value="1" -->';
    echo '<!--#set var="page_portada_name" value="'.implode(', ', $text_search).'" -->';
    echo '<!--#set var="hero_image" value="'.$datos_post[0]['imagen_src'].'" -->';

    if( isset($user) && !empty($user) )
        echo '<!--#set var="search_page_autor" value="'.$user['display_name'].'" -->';

    if( isset($name_tag) && isset($name_tag['slug']) )
        echo '<!--#set var="search_page_tag_slug" value="'.$name_tag['slug'].'" -->';

    // var_dump($datos_post); die();
?>

<?php include_once $path_globals."/common_header.html"; ?>

<main class="main">
  <div class="main__container | u-container">
    <section id="autor" class="main-section | mob:my-end-60 | desk:my-end-120">
      <div class="main-section__body | all:my-start-20">
        <div class="author-card | mob:my-end-56 | desk:my-end-84">
          <img
            loading="lazy"
            src="<?= $user['avatar']; ?>"
            alt="<?= $user['display_name']; ?>"
            width="202"
            height="202"
            class="author-card__image | u-aspect-ratio"
            style="--aspect: 202/202"
          >

          <div class="author-card__content">
            <strong class="author-card__title"><?= $user['display_name']; ?></strong>

            <p class="author-card__text">
              <?= $user['description']; ?>
            </p>
          </div>
        </div>

        <div class="_row" style="--mob-row-gap: 2.5rem; --desk-row-gap: 2.5rem; --desk-col-gap: 1.25rem;">

          <?php foreach($datos_post as $key => $value): ?>
          <div class="_col-md-3">
            <figure class="main-card | u-position:relative">
              <picture class="main-card__picture">
                <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium'] ?>" width="294" height="226">

                <img
                  <?php if($key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                  src="<?= $value['imagen_src']; ?>" 
                  alt="<?= $value['titulo']; ?>" 
                  width="350"
                  height="226"
                  class="main-card__image | u-aspect-ratio"
                  style="--mob-aspect: 350/226; --desk-aspect: 294/226"
                >
              </picture>

              <figcaption class="main-card__caption">
                <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap"><?= $value['categoria']; ?></a>

                <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>

                <h3 class="main-card__title">
                  <a href="<?= $value['url']; ?>" class="main-card__permalink | u-cover:link">
                    <?= $value['titulo']; ?>

                    <svg class="main-card__icon | u-img" width="21" height="21" style="--w: 1.3125rem;">
                      <use href="./assets/img/sprite.svg#audio"></use>
                    </svg>
                  </a>
                </h3>
              </figcaption>
            </figure>
          </div>
          <?php endforeach; ?>

        </div>

        <?= $pagination_html; ?>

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