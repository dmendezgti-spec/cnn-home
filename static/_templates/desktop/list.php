<?php 
    echo '<!--#set var="is_search_page" value="1" -->';
    echo '<!--#set var="$paginating" value="1" -->';
    echo '<!--#set var="page_portada_name" value="'.implode(', ', $text_search).'" -->';
    echo '<!--#set var="hero_image" value="'.$datos_post[0]['imagen_src'].'" -->';

    if( isset($name_category) && isset($name_category['slug']) ){
        echo '<!--#set var="search_page_category_slug" value="'.$name_category['slug'].'" -->';
        echo '<!--#set var="data_path_ads" value="/carolina.cl/'.$name_category['slug'].'/home" -->';
    }
    if( isset($user) && !empty($user) )
        echo '<!--#set var="search_page_autor" value="'.$user['display_name'].'" -->';

    if( isset($name_tag) && isset($name_tag['slug']) )
        echo '<!--#set var="search_page_tag_slug" value="'.$name_tag['slug'].'" -->';

    // var_dump($datos_post); die();
?>

<?php include_once $path_globals."/common_header.html"; ?>

<main class="main">
  <div class="main__container | u-container">
    <article class="main-article | mob:py-start-20 mob:my-end-32 | desk:py-start-32 desk:my-end-64" >
      <header class="main-article__header | main-article-heading | mob:my-end-24 | desk:my-end-36" >
        <h1 class="main-article-heading__title | the-title" data-style="inner" >
          <?= mb_convert_case(implode(', ', $text_search), MB_CASE_TITLE, "UTF-8"); ?>
        </h1>
      </header>

      <div class="main-article__body">
        <div class="_row" style="--desk-col-gap: var(--space-6);">
          <div class="_col-md-offset-3 _col-md-6">

            <?php foreach($datos_post as $key=>$value): ?>

            <article class="main-card | all:my-end-20" data-orientation="lateral-inner" data-image-size="medium" >
              <div class="main-card__media">
                <img 
                  <?php if($key == 0){ ?>fetchpriority="high" loading="eager" decoding="async"<?php } else { ?> loading="lazy" <?php } ?>
                  src="<?= $value['imagen_src']; ?>" 
                  alt="<?= $value['titulo']; ?>" 
                  width="312"
                  height="176"
                  class="main-card__image | u-aspect-ratio"
                  style="--aspect: 16/9;"
                >
              </div>

              <div class="main-card__caption">
                <time datetime="" class="main-card__date">
                  <?= $value['fecha_post'].' '.$value['hora']; ?>
                </time>

                <h2 class="main-card__title">
                  <a href="<?= $value['url']; ?>" class="main-card__link">
                    <?= $value['titulo']; ?>
                  </a>
                </h2>

                <p class="main-card__excerpt">
                  <?= $value['extracto']; ?>
                </p>
              </div>
            </article>

            <?php endforeach; ?>


            <?= $pagination_html; ?>
          </div>

          <!-- LATERAL -->
          <!--#include virtual='${path_relative_templates}/sections/generated/singles/lateral.html' -->
          
        </div>
      </div>
    </article>
  </div>
</main>


<script id="segmentation_js_vars">

    var global_section          = 'search';
    var global_device           = "desktop";
    var global_post_id = '';

</script>

<?php include_once $path_globals."/common_footer.html"; ?>