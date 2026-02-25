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
    
    // var_dump($datos_post); die();
?>

<?php include_once $path_globals."/common_header.html"; ?>

    <main class="main">
      <div class="main__container | u-container">
        <article id="podcasts" class="desk:my-end-120 mob:my-end-64 mob:my-start-16">
          <h1 class="the-title | mob:my-end-16 | desk:my-end-28" data-size="bigger">Podcasts</h1>

          <div class="_row" style="--mob-row-gap: 1.75rem; --desk-col-gap: 1.375rem; --desk-row-gap: 2.25rem;">
          
            <?php foreach($datos_post as $key => $value): ?>
            <div class="_col-md-4">
              <figure class="program-card | u-position:relative">
                <div class="program-card__media">
                  <source media="(min-width: 768px)" srcset="<?= $value['images_by_sizes']['medium_large'] ?>" width="401" height="308">
                  <img
                    <?php if($key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                    src="<?= $value['imagen_src']; ?>" 
                    alt="<?= $value['titulo']; ?>" 
                    width="400"
                    height="247"
                    class="program-card__image | u-aspect-ratio"
                    style="--aspect: 400/247"
                  >
                </div>

                <figcaption class="program-card__caption | all:my-start-12 desk:px-0">
                  <h2 class="program-card__title">
                    <a href="<?= $value['url']; ?>" class="program-card__permalink | u-cover:link" title='<?= $value['titulo']; ?>'>
                      <?= $value['titulo']; ?>
                    </a>
                  </h2>
                </figcaption>
              </figure>
            </div>
            <?php endforeach; ?>

          </div>

          <?= $pagination_html; ?>

        </article>
      </div>
    </main>



<script id="segmentation_js_vars">

    var global_section          = 'search';
    var global_device           = "desktop";
    var global_post_id = '';

</script>

<?php include_once $path_globals."/common_footer.html"; ?>