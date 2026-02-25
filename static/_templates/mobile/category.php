<?php 
    echo '<!--#set var="is_portada_page" value="1" -->';
    echo '<!--#set var="$paginating" value="1" -->';
    echo '<!--#set var="page_portada_name" value="'.implode(', ', $text_search).'" -->';
    echo '<!--#set var="hero_image" value="'.$datos_post[0]['imagen_src'].'" -->';

    if( isset($name_category) && isset($name_category['slug']) ){
        echo '<!--#set var="search_page_category_slug" value="'.$name_category['slug'].'" -->';
        echo '<!--#set var="data_path_ads" value="/carolina.cl/'.$name_category['slug'].'/home" -->';
    }
    if( isset($name_tag) && isset($name_tag['slug']) )
        echo '<!--#set var="search_page_tag_slug" value="'.$name_tag['slug'].'" -->';
    
    // var_dump($path_globals); die();
?>

<?php include_once $path_globals."/common_header.html"; ?>

<main class="main">
  <div class="main__container | u-container">
    <div class="inner-section | _row | mob:py-start-20 mob:my-end-40 | desk:my-end-120" style="--col-gap: 1.25rem;" >
      <div class="inner-section__content | _col-md-8">
        <section id="actualidad" class="inner-section__content | _col-md-8 ">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger"><?= implode(', ', $text_search); ?></h1>

          <?php if(!empty($child_categories)): ?>
          <ul class="bag-list | mob:my-end-40 | desk:my-end-48">
            <?php foreach($child_categories as $key => $value): ?>
            <li class="bag-list__item">
              <a href="/<?= $value['slug']; ?>/" class="bag-list__link" title="<?= $value['name']; ?>"><?= $value['name']; ?></a>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php endif; ?>

          <div class="_row" style="--col-gap: 1.75rem; --row-gap: 2.5rem;">
            <?php foreach($datos_post as $key => $value): ?>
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

                  <?php /* <a href="#" class="main-card__label the-bag">Universo al día</a> */ ?>
                </div>

                <figcaption class="main-card__caption">

                  <a href="<?= $value['categoria_url']; ?>" class="main-card__bag | u-cover:overlap" title='<?= $value['categoria']; ?>'><?= $value['categoria']; ?></a>

                  <time datetime="<?= $value['fecha_post']; ?>" class="main-card__date"><?= $value['fecha']; ?></time>

                  <div class="main-card__wrapper">

                    <?php /* <a href="<?= $value['categoria_url']; ?>" class="main-card__category | u-cover:overlap"><?= $value['categoria']; ?>.-</a> */ ?>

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
                  
        <?php echo $pagination_html; ?>

      </div>

      <div class="inner-section__aside | _col-md-4">
        <!--#include virtual='${path_relative_templates}/sections/generated/category/sections-aside.html' -->
      </div>
    </div>
  </div>
</main>

<script id="segmentation_js_vars">

    var global_section          = 'search';
    var global_device           = "desktop";
    var global_post_id = '';

</script>

<?php include_once $path_globals."/common_footer.html"; ?>