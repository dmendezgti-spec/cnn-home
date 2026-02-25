<?php

/**
* TEMPLATE CHV PAGES
*/
class templateBlogLatinaPages
{
    function __construct()
    {
    }

    // *******************************************************************************************************
    // *******************************************************************************************************
    // FUNCTIONS HOME HTML BOX
    // *******************************************************************************************************
    // *******************************************************************************************************

    function example($data=[], $device=''){

        $html      = '';

        ob_start();

        ?>

        <?php if($device=='desktop' && count($data)>0 ): ?>

            <?php foreach($data as $key => $each_day): ?>

                <div class="the-schedule__item u-hidden">
                    <div class="the-schedule-list u-custom-scrollbar" style="--max-height: 44.25rem;">

                        <?php foreach($each_day as $programa):?>

                            <?php $has_url = $programa["url"] != "" ? true : false ; ?>

                            <?php if($has_url):?>
                                
                                <figure class="the-schedule-list__card">

                                    <a href="<?=$programa["url"]?>" target="_blank" rel="noopener noreferrer" class="the-schedule-list__media">
                                        <img loading="lazy" src="<?=$programa["imagen"]?>" alt="<?=htmlspecialchars($programa["nombre"]);?>" class="the-schedule-list__image" />
                                    </a>

                                    <a href="<?=$programa["url"]?>" target="_blank" rel="noopener noreferrer">
                                        <figcaption class="the-schedule-list__caption">
                                            <time class="the-schedule-list__time" datetime=""><?=$programa["hora"]?></time>
                                            <h2 class="the-schedule-list__title"><?=$programa["nombre"]?></h2>
                                            <p class="the-schedule-list__excerpt u-dots-3">
                                                <?=$programa["descripcion"]?>
                                            </p>
                                        </figcaption>
                                    </a>
                                </figure>

                            <?php else:?>
                                <figure class="the-schedule-list__card">

                                    <div class="the-schedule-list__media">
                                        <img loading="lazy" src="<?=$programa["imagen"]?>" alt="<?=htmlspecialchars($programa["nombre"]);?>" class="the-schedule-list__image" />
                                    </div>

                                    <figcaption class="the-schedule-list__caption">
                                        <time class="the-schedule-list__time" datetime=""><?=$programa["hora"]?></time>
                                        <h2 class="the-schedule-list__title"><?=$programa["nombre"]?></h2>
                                        <p class="the-schedule-list__excerpt u-dots-3">
                                            <?=$programa["descripcion"]?>
                                        </p>
                                    </figcaption>
                                </figure>
                            <?php endif;?>

                        <?php endforeach;?>
                    </div>
                </div>

            <?php endforeach;?>


        <?php elseif($device=='mobile' && count($data)>0 ): ?>

            <?php foreach($data as $key => $each_day): ?>

                <div class="the-schedule__item u-hidden">
                    <div class="the-schedule-list u-custom-scrollbar" style="--max-height: 44.25rem;">

                        <?php foreach($each_day as $programa):?>

                            <?php $has_url = $programa["url"] != "" ? true : false ; ?>

                            <?php if($has_url):?>
                                
                                <figure class="the-schedule-list__card">

                                    <a href="<?=$programa["url"]?>" target="_blank" rel="noopener noreferrer" class="the-schedule-list__media">
                                        <img loading="lazy" src="<?=$programa["imagen"]?>" alt="<?=htmlspecialchars($programa["nombre"]);?>" class="the-schedule-list__image" />
                                    </a>

                                    <a href="<?=$programa["url"]?>" target="_blank" rel="noopener noreferrer">
                                        <figcaption class="the-schedule-list__caption">
                                            <time class="the-schedule-list__time" datetime=""><?=$programa["hora"]?></time>
                                            <h2 class="the-schedule-list__title"><?=$programa["nombre"]?></h2>
                                            <p class="the-schedule-list__excerpt u-dots-3">
                                                <?=$programa["descripcion"]?>
                                            </p>
                                        </figcaption>
                                    </a>
                                </figure>

                            <?php else:?>
                                <figure class="the-schedule-list__card">

                                    <div class="the-schedule-list__media">
                                        <img loading="lazy" src="<?=$programa["imagen"]?>" alt="<?=htmlspecialchars($programa["nombre"]);?>" class="the-schedule-list__image" />
                                    </div>

                                    <figcaption class="the-schedule-list__caption">
                                        <time class="the-schedule-list__time" datetime=""><?=$programa["hora"]?></time>
                                        <h2 class="the-schedule-list__title u-dots-2"><?=$programa["nombre"]?></h2>
                                        <p class="the-schedule-list__excerpt u-dots-3">
                                            <?=$programa["descripcion"]?>
                                        </p>
                                    </figcaption>
                                </figure>
                            <?php endif;?>

                        <?php endforeach;?>
                    </div>
                </div>

            <?php endforeach;?>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }

    function page_programacion_menu_signals($home_signals=[], $device=''){

        $html      = '';


        ob_start();

        ?>

        <?php if($device=='desktop' && count($home_signals)>0 ): ?>


            <?php foreach($home_signals as $key=>$value): ?>

                <!-- <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark">
                    Latina en vivo <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="24" style="--width: 1.5rem;" />
                </a> -->

                <?php if($value["has_epg"]): ?>

                    <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_page_programacion_signal_button" style="--direction:column;" data-position="<?=$key;?>" data-signal="<?=base64_encode(json_encode($value));?>">
                        <?=$value["titulo"];?>
                        <?php if($value["subtitulo"]): ?>
                            <small class="main-hero-section-menu__subtitle">
                                <?=$value["subtitulo"];?>
                            </small>
                        <?php endif; ?>
                    </a>

                <?php endif; ?>


            <?php endforeach; ?>

        <?php elseif($device=='mobile' && count($home_signals)>0 ): ?>

            <?php foreach($home_signals as $key=>$value): ?>

                <!-- <a href="#" class="main-hero-section-menu__permalink main-hero-section-menu__mark">
                    Latina en vivo <img loading="lazy" src="<!--#echo encoding='none' var='path_relative_templates' default='' -->/includes/img/signal.svg" alt="En vivo" class="main-hero-section-menu__icon" width="24" style="--width: 1.5rem;" />
                </a> -->

                <?php if($value["has_epg"]): ?>

                    <a href="#" class="main-hero-section-menu__permalink <?=$key==0 ? "main-hero-section-menu__mark" : "";?> js_page_programacion_signal_button" data-position="<?=$key;?>" style="--direction:column;" data-signal="<?=base64_encode(json_encode($value));?>">
                        <?=$value["titulo"];?>
                        <?php if($value["subtitulo"]): ?>
                            <small class="main-hero-section-menu__subtitle">
                                <?=$value["subtitulo"];?>
                            </small>
                        <?php endif; ?>
                    </a>

                <?php endif; ?>


            <?php endforeach; ?>

        <?php
        endif;

        $html = ob_get_contents();
        ob_end_clean();
        return $html;

    }
  

}