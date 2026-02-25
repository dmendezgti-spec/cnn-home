<?php

/**
* TEMPLATE ELMO HOME
*/
class templateBlogElmoMenus
{
  function __construct()
  {
  }

  function menu_principal($data=[],$device='', $section=''){

    // var_dump($data); die();
    $html      = '';
    ob_start();
    ?>

    <?php if($device=='desktop' && count($data)>0 ): ?>

      <!-- Menu Central -->

      <nav class="main-header__nav main-header-nav | js-main-header-nav">
        <div class="main-header-nav__header | desktop:hide">
          <svg alt="CHV" aria-hidden="true" class="main-header-nav__bars | u-img" height="20" style="--width: 1.25rem;" width="20" >
            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#bars"></use>
          </svg>
          Menú <?= $section; ?>
        </div>

        <div class="main-header-nav__body">
          <?php foreach($data as $key=>$value): ?>
          <a href="<?=$value["url"];?>" title="<?=$value["name"];?>" class="main-header-nav__permalink"><?=$value["name"];?></a>
          <?php endforeach; ?>
        </div>
      </nav> 

    <?php elseif($device=='mobile' && count($data)>0 ): ?>

      <!-- Menu Central -->
      <nav class="main-header__nav main-header-nav | js-main-header-nav">
        <div class="main-header-nav__header | desktop:hide">
          <svg alt="CHV" aria-hidden="true" class="main-header-nav__bars | u-img" height="20" style="--width: 1.25rem;" width="20" >
            <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#bars"></use>
          </svg>
          Menú <?= $section; ?>
        </div>

        <div class="main-header-nav__body">
          <?php foreach($data as $key=>$value): ?>
          <a href="<?=$value["url"];?>" title="<?=$value["name"];?>" class="main-header-nav__permalink"><?=$value["name"];?></a>
          <?php endforeach; ?>
        </div>
      </nav> 

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }

  function menu_hamburguesa($data=[],$device=''){

    $html      = '';

    ob_start();

    ?>

    <?php if($device=='desktop'  ): ?>

      <!-- Menu Hamburguesa -->
      <nav class="main-overlay__nav | main-overlay-nav | all:my-start-32">
        <?php foreach($data as $key=>$value): ?>
          <a href="<?=$value["url"];?>" class="main-overlay-nav__link"><?=$value["name"];?></a>
        <?php endforeach; ?>
      </nav>

    <?php elseif($device=='mobile'  ): ?>

      <!-- Menu Hamburguesa -->
      <nav class="main-overlay__nav | main-overlay-nav | all:my-start-32">
        <?php foreach($data as $key=>$value): ?>
          <a href="<?=$value["url"];?>" class="main-overlay-nav__link"><?=$value["name"];?></a>
        <?php endforeach; ?>
      </nav>

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }

  function menu_top($data=[],$device=''){

    $html      = '';

    ob_start();

    ?>

    <?php if($device=='desktop'  ): ?>

      <!-- Menu Superior -->
      <div class="main-header__group main-header-group | mob:py-start-8 mob:py-end-8 |">
        <div class="main-header-group__item main-header-group__item--1">
          <button class="main-header__bars main-header-bars | js-main-header-bars">
            <svg class="main-header-bars__img | u-img" width="15" height="17" style="--mob-w: 1.125rem; --desk-w: 0.9375rem;">
              <use href="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/assets/img/sprite.svg#bars"></use>
            </svg>
          </button>

          <form action="" method="get" class="main-header__form main-header-form | js-header-form js_search_form | mob:hide">
            <div class="main-header-form__wrapper">
              <input type="text" name="s" id="s" class="main-header-form__text | js_search_input" placeholder="Últimas noticias del día de hoy" spellcheck="false" autocomplete="off" />
            </div>

            <button type="submit" class="main-header-form__submit | fa-solid fa-magnifying-glass">
            </button>
          </form>
        </div>

        <div class="main-header-group__item main-header-group__item--2 main-header-text">

          <?php foreach($data as $key=>$value): ?>
            <a href="<?=$value["url"];?>" class="main-header-text__item"><?=$value["name"];?></a>
          <?php endforeach; ?>

        </div>

        <div class="main-header-group__item main-header-group__item--3 main-header-socials | mob:hide">

          <a href="<!--#echo encoding='none' var='fb_page_url' default='' -->" class="main-header-socials__item | fa-brands fa-facebook-f" target="_blank" style="font-size: large;" ></a>
          <a href="<!--#echo encoding='none' var='x_page_url' default='' -->" class="main-header-socials__item | fa-brands fa-x-twitter" target="_blank" style="font-size: large;" ></a>
          <a href="<!--#echo encoding='none' var='yt_page_url' default='' -->" class="main-header-socials__item | fa-brands fa-youtube" target="_blank" style="font-size: large;" ></a>
          <a href="<!--#echo encoding='none' var='in_page_url' default='' -->" class="main-header-socials__item | fa-brands fa-instagram" target="_blank" style="font-size: large;" ></a>
          <a href="<!--#echo encoding='none' var='tk_page_url' default='' -->" class="main-header-socials__item | fa-brands fa-tiktok" target="_blank" style="font-size: large;" ></a>

        </div>

      </div>

    <?php elseif($device=='mobile'  ): ?>

      <div class="main-header__superior main-header-superior | u-hide-in-mobile">
        <div class="main-header-superior__container | u-container">
          <div class="main-header-superior__socials main-header-superior-socials | desktop:margin-inline-start-40">
            <a href="<!--#echo encoding='none' var='yt_page_url' default='' -->" class="main-header-superior-socials__item | fa-brands fa-youtube" target="_blank" style="font-size: large;" ></a>
            <a href="<!--#echo encoding='none' var='fb_page_url' default='' -->" class="main-header-superior-socials__item | fa-brands fa-facebook-f" target="_blank" style="font-size: large;" ></a>
            <a href="<!--#echo encoding='none' var='x_page_url' default='' -->" class="main-header-superior-socials__item | fa-brands fa-x-twitter" target="_blank" style="font-size: large;" ></a>
            <a href="<!--#echo encoding='none' var='in_page_url' default='' -->" class="main-header-superior-socials__item | fa-brands fa-instagram" target="_blank" style="font-size: large;" ></a>
            <a href="<!--#echo encoding='none' var='tk_page_url' default='' -->" class="main-header-superior-socials__item | fa-brands fa-tiktok" target="_blank" style="font-size: large;" ></a>
          </div>

          <form action="" method="get" class="main-header-superior__search main-search | js_search_form">
            <input type="text" name="s" id="s" class="main-search__text | js_search_input" placeholder="Búsqueda" spellcheck="false" autocomplete="off" />
            <button type="submit" class="main-search__submit | fa-solid fa-magnifying-glass"></button>
          </form>

          <div class="main-header-superior__links main-header-superior-links">

            <div class="main-header-superior-links__item">
              <a href="#" id="download-app-link">Descarga la APP</a>
              <div id="app-tooltip" class="app-tooltip">
                <a href="<!--#echo encoding='none' var='app_url_android' default='' -->" target="_blank"><samp class="fa-brands fa-android"></samp> Google Play</a>
                <a href="<!--#echo encoding='none' var='app_url_apple' default='' -->" target="_blank"><samp class="fa-brands fa-apple"></samp> App Store</a>
              </div>
            </div>

            <?php foreach($data as $key=>$value): ?>

              <a href="<?=$value["url"];?>" class="main-header-superior-links__item"><?=$value["name"];?></a>

            <?php endforeach; ?>

          </div>
        </div>
      </div>

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }

  function menu_bottom($data=[],$device=''){

    $html      = '';

    ob_start();

    ?>

    <?php if($device=='desktop'  ): ?>

      <!-- Menu Inferior -->
      <ul class="highlight-list | mob:my-end-8 | desk:my-end-32">

        <?php foreach($data as $key=>$value): ?>
          <li class="highlight-list__item">
            <?php if($key == 0): ?> <mark class="highlight-list__mark">Último minuto:</mark> <?php endif; ?>
            <a href="<?= $value["url"]; ?>" class="highlight-list__link" ><?=$value["name"];?></a>
          </li>
        <?php endforeach; ?>

      </ul>

    <?php elseif($device=='mobile'  ): ?>

      <!-- Menu Inferior -->
      <ul class="highlight-list | mob:my-end-8 | desk:my-end-32">

        <?php foreach($data as $key=>$value): ?>
          <li class="highlight-list__item">
            <mark class="highlight-list__mark">Último minuto:</mark>
            <a href="<?= $value["url"]; ?>" class="highlight-list__link" ><?=$value["name"];?></a>
          </li>
        <?php endforeach; ?>

      </ul>

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }

  function menu_footer($data=[],$device='', $section=''){

    $html      = '';
    // var_dump($data); die();
    ob_start();

    ?>

    <?php if($device=='desktop' ): ?>

      <nav class="main-footer__nav | main-footer-nav | mobile:my-end-44 | desktop:my-end-80" >
        <?php foreach($data as $key=>$value): ?>
        <a href="<?=$value["url"];?>" class="main-footer-nav__permalink"><?=$value["name"];?></a>
        <?php endforeach; ?>
      </nav>

    <?php elseif($device=='mobile' ): ?>

      <nav class="main-footer__nav | main-footer-nav | mobile:my-end-44 | desktop:my-end-80" >
        <?php foreach($data as $key=>$value): ?>
        <a href="<?=$value["url"];?>" class="main-footer-nav__permalink"><?=$value["name"];?></a>
        <?php endforeach; ?>
      </nav>

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }

  function header_marquee($data=[],$device=''){

    $html      = '';
    // var_dump($data); die();
    ob_start();

    ?>

    <?php if($device=='desktop' ): ?>

      <div class="main-marquee | js-main-marquee" data-speed="1.5" data-direction="left" data-pause-hover >
        <div class="main-marquee__track">

          <?php foreach($data as $key=>$value): ?>
            <div class="main-marquee__item">
              <a href="<?=$value["url"];?>"><?=$value["titulo"];?></a>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
      
    <?php elseif($device=='mobile' ): ?>

      <div class="main-marquee | js-main-marquee" data-speed="1.5" data-direction="left" data-pause-hover >
        <div class="main-marquee__track">

          <?php foreach($data as $key=>$value): ?>
            <div class="main-marquee__item">
              <a href="<?=$value["url"];?>"><?=$value["titulo"];?></a>
            </div>
          <?php endforeach; ?>

        </div>
      </div>

    <?php
    endif;

    $html = ob_get_contents();
    ob_end_clean();
    return $html;

  }
  
}