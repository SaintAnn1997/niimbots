<?php
/*
Template Name: Главная
*/
?>

<?php
get_header();
?>

<?php global $phone, $mail, $tg, $whats; ?>

<main class="main">

    <section class="hero home-page"
        style="background-image: url(<?php echo get_field('hero_home_page_img'); ?>">
        <div class="container">

            <div class="hero__inner">
                <div class="hero__wrapper">
                    <h1 class="hero__title title"><?php echo get_field('hero_home_page_title'); ?></h1>
                    <?php if ($desc = get_field('hero_desc')) : ?>
                        <div class="hero__descr"><?php echo $desc; ?></div>
                    <?php endif; ?>

                    <ul class="hero__list">
                        <?php if (have_rows('hero_home_page_li')): ?>
                            <?php while (have_rows('hero_home_page_li')) : the_row(); ?>
                                <li class="hero__list-item">
                                    <?php
                                    $icon_url = get_sub_field('hero_home_page_icon');
                                    if ($icon_url) {
                                        echo '<img src="' . esc_url($icon_url) . '" alt="">';
                                    }
                                    ?>
                                    <?php echo get_sub_field('hero_home_page_li'); ?>
                                </li>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="support-block">

                    <?php
                    if ($group_fields1 = get_field('support_block_1', 'option')) : ?>
                        <div class="support-block__item">
                            <?php
                            $icon_id = $group_fields1['support_block_1_icon']['value'] ?? '';
                            $icon_url = $icon_id ? wp_get_attachment_url($icon_id) : '';
                            ?>
                            <?php if (!empty($icon_url)) : ?>
                                <div class="support-block__item-icon">
                                    <img src="<?php echo esc_url($icon_url); ?>" alt="Иконка">
                                </div>
                            <?php endif; ?>

                            <div class="support-block__item-info">
                                <?php if (!empty($group_fields1['support_block_1_title'])) : ?>
                                    <div class="support-block__item-title">
                                        <?= esc_html($group_fields1['support_block_1_title']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($group_fields1['support_block_1_link'])) : ?>
                                    <a href="https://wa.me/<?= esc_attr($group_fields1['support_block_1_link']) ?>" target="_blank" class="support-block__item-link">
                                        <?= esc_html($group_fields1['support_block_1_link_text']) ?>
                                        <span class="arrow-icon" aria-hidden="true">
                                            <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                                                    fill="#0066CC" />
                                            </svg>
                                        </span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php
                    if ($group_fields2 = get_field('support_block_2', 'option')) : ?>
                        <div class="support-block__item">
                            <div class="support-block__item-icon">
                                <img src="<?php echo esc_url($group_fields2['support_block_2_icon']); ?>" alt="Иконка">
                            </div>

                            <div class="support-block__item-info">
                                <?php if (!empty($group_fields2['support_block_2_title'])) : ?>
                                    <div class="support-block__item-title">
                                        <?= esc_html($group_fields2['support_block_2_title']) ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($group_fields2['support_block_2_link'])) : ?>
                                    <a href="<?= esc_attr($group_fields2['support_block_2_link']) ?>" target="_blank" class="support-block__item-link">
                                        <?= esc_html($group_fields2['support_block_2_link_text']) ?>
                                        <span class="arrow-icon" aria-hidden="true">
                                            <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                                                    fill="#0066CC" />
                                            </svg>
                                        </span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>

    <section class="about">
        <div class="container">

            <h2 class="about__title title"><?php echo get_field('about_title'); ?></h2>

            <div class="about__blocks">

                <?php
                if (have_rows('about_blocks')):
                    while (have_rows('about_blocks')) : the_row(); ?>

                        <a href="<?php echo get_sub_field('about_block_link'); ?>" class="about__block">
                            <div class="about__block-title"><?php echo get_sub_field('about_block_title'); ?></div>
                            <div class="about__block-descr"><?php echo get_sub_field('about_block_descr'); ?></div>

                            <ul class="about__block-list">
                                <?php
                                if (have_rows('about_block_list')):
                                    while (have_rows('about_block_list')) : the_row(); ?>
                                        <li><?php echo get_sub_field('about_block_list_li'); ?></li>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </ul>

                            <div class="about__block-imgs">

                                <?php
                                if (have_rows('about_block_imgs')):
                                    while (have_rows('about_block_imgs')) : the_row()
                                ?>
                                        <img src="<?php echo get_sub_field('about_block_img'); ?>" alt="Картинка">
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </a>

                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

            <?php
            $about_buy = get_field('about_buy');
            ?>
            <a href="<?php echo $about_buy['about_buy_link']; ?>" class="about__buy" style="background-image: url(<?php echo $about_buy['about_buy_img']; ?>);">
                <?php
                if ($about_buy):
                    $icon = $about_buy['about_buy_icon'];
                ?>
                    <div class="about__buy-info">
                        <div class="about__buy-title"><?php echo $about_buy['about_buy_title']; ?></div>
                        <div class="about__buy-descr"><?php echo $about_buy['about_buy_descr']; ?></div>

                        <div class="about__buy-note">
                            <?php if (!empty($icon['url'])): ?>
                                <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt'] ?? ''); ?>">
                            <?php endif; ?>
                            <?php echo $about_buy['about_buy_note']; ?>
                        </div>
                    </div>
            </a>

        <?php endif; ?>
        </div>
    </section>

    <section class="technologies">
        <div class="container">

            <h2 class="technologies__title title"><?php echo get_field('technologies_title'); ?></h2>

            <div class="technologies-slider swiper">
                <div class="technologies-slider__items swiper-wrapper">

                    <?php if (have_rows('slider_3_block')): ?>
                        <?php while (have_rows('slider_3_block')): the_row(); ?>

                            <div class="technologies-slider__item swiper-slide <?php echo get_sub_field('slider_3_block_justify') ? ' technologies-slider__item--end' : ''; ?>" style="background-image: url(<?php echo esc_url(get_sub_field('slider_3_block_img')); ?>);">

                                <!-- Заголовок -->
                                <?php if (have_rows('slider_3_block_title')): ?>
                                    <?php while (have_rows('slider_3_block_title')): the_row(); ?>
                                        <?php
                                        $view_options = get_sub_field('slider_3_block_title_display');
                                        $title_text = get_sub_field('slider_3_block_title_text');
                                        if ($title_text):
                                            $classes = ['technologies-slider__item-title'];

                                            if (is_array($view_options)) {
                                                if (in_array('center', $view_options)) {
                                                    $classes[] = 'technologies-slider__item-title--center';
                                                }
                                                if (in_array('black', $view_options)) {
                                                    $classes[] = 'technologies-slider__item-title--color';
                                                }
                                            }
                                        ?>
                                            <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
                                                <?php echo wp_kses_post($title_text); ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                                <!-- Заголовок -->

                                <!-- Описание -->
                                <?php if (have_rows('slider_3_block_descr_icon')): ?>
                                    <?php while (have_rows('slider_3_block_descr_icon')): the_row(); ?>
                                        <?php
                                        $descr__icon_ico = get_sub_field('slider_3_block_descr_ico');
                                        $descr__icon_text = get_sub_field('slider_3_block_descr_text');

                                        if (!empty($descr__icon_ico) || !empty($descr__icon_text)):

                                            $classes = ['technologies-slider__item-descr'];

                                            if (isset($view_options) && is_array($view_options)) {
                                                if (in_array('center', $view_options)) {
                                                    $classes[] = 'technologies-slider__item-descr--center';
                                                }
                                                if (in_array('black', $view_options)) {
                                                    $classes[] = 'technologies-slider__item-descr--color';
                                                }
                                            }

                                            if ($descr__icon_ico) {
                                                $classes[] = 'technologies-slider__item-descr icon';
                                            }
                                        ?>
                                            <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
                                                <?php if ($descr__icon_ico): ?>
                                                    <img src="<?php echo esc_url($descr__icon_ico); ?>" alt="Иконка">
                                                <?php endif; ?>
                                                <?php echo wp_kses_post($descr__icon_text); ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                                <!-- Описание -->

                                <!-- Описание с иконкой -->
                                <?php if (have_rows('slider_3_block_descr')): ?>
                                    <?php while (have_rows('slider_3_block_descr')): the_row(); ?>
                                        <?php
                                        $view_options_descr = get_sub_field('slider_3_block_descr_display');
                                        $descr_text = get_sub_field('slider_3_block_descr');
                                        if ($descr_text):
                                            $classes = ['technologies-slider__item-descr'];

                                            if (is_array($view_options_descr)) {
                                                if (in_array('center', $view_options_descr)) {
                                                    $classes[] = 'technologies-slider__item-descr--center';
                                                }
                                                if (in_array('black', $view_options_descr)) {
                                                    $classes[] = 'technologies-slider__item-descr--color';
                                                }
                                            }
                                        ?>
                                            <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
                                                <?php echo wp_kses_post($descr_text); ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                                <!-- Описание с иконкой -->

                                <!-- Список с точкой -->
                                <?php if (have_rows('slider_3_block_list_disk')): ?>
                                    <?php
                                    $list_disk_items = [];
                                    while (have_rows('slider_3_block_list_disk')): the_row();
                                        $li = get_sub_field('slider_3_block_list_disk_li');
                                        if ($li) {
                                            $list_disk_items[] = $li;
                                        }
                                    endwhile;
                                    ?>
                                    <?php if (!empty($list_disk_items)): ?>
                                        <ul class="technologies-slider__item-list">
                                            <?php foreach ($list_disk_items as $item): ?>
                                                <li><?php echo wp_kses_post($item); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <!-- Список с точкой -->

                                <!-- Нумерованный список -->
                                <?php if (have_rows('slider_3_block_list_num')): ?>
                                    <?php
                                    $list_num_items = [];
                                    while (have_rows('slider_3_block_list_num')): the_row();
                                        $li = get_sub_field('slider_3_block_list_num_text');
                                        if ($li) {
                                            $list_num_items[] = $li;
                                        }
                                    endwhile;
                                    ?>
                                    <?php if (!empty($list_num_items)): ?>
                                        <ul class="technologies-slider__item-list technologies-slider__item-list-num">
                                            <?php foreach ($list_num_items as $item): ?>
                                                <li><?php echo wp_kses_post($item); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <!-- Нумерованный список -->

                                <!-- Список с иконками -->
                                <?php
                                if (have_rows('slider_3_block_list_icons')):
                                    $icons = [];
                                    while (have_rows('slider_3_block_list_icons')): the_row();
                                        $icon = get_sub_field('slider_3_block_list_icon');
                                        if ($icon) {
                                            $icons[] = $icon;
                                        }
                                    endwhile;
                                    if (!empty($icons)):
                                ?>
                                        <div class="technologies-slider__item-oc">
                                            <?php foreach ($icons as $icon_url): ?>
                                                <img src="<?php echo esc_url($icon_url); ?>" alt="Иконка">
                                            <?php endforeach; ?>
                                        </div>
                                <?php
                                    endif;
                                endif;
                                ?>
                                <!-- Список с иконками -->

                                <!-- Текст в кнопке -->
                                <?php
                                $btn_content = get_sub_field('slider_3_block_btn');
                                if ($btn_content):
                                ?>
                                    <div class="technologies-slider__item-btn"><?php echo wp_kses_post($btn_content); ?></div>
                                <?php endif; ?>

                                <?php
                                $justify = get_sub_field('slider_3_block_justify');
                                ?>
                                <!-- Текст в кнопке -->

                                <!-- Текст внизу карточки -->
                                <?php if (have_rows('slider_3_block_text_bottom')): ?>
                                    <?php while (have_rows('slider_3_block_text_bottom')): the_row(); ?>
                                        <?php
                                        $view_options_bottom = get_sub_field('slider_3_block_text_bottom_display');
                                        $text_bottom = get_sub_field('slider_3_block_text_bottom_text');
                                        $text_bottom_icon = get_sub_field('slider_3_block_icon');

                                        if (empty($text_bottom) && empty($text_bottom_icon)) {
                                            continue;
                                        }

                                        $classes = ['technologies-slider__item-text'];

                                        if (is_array($view_options_bottom)) {
                                            if (in_array('start', $view_options_bottom)) {
                                                $classes[] = 'technologies-slider__item-text--start';
                                            }
                                            if (in_array('color', $view_options_bottom)) {
                                                $classes[] = 'technologies-slider__item-text--color';
                                            }
                                        }

                                        if ($btn_content) {
                                            $classes[] = 'technologies-slider__item-text--mt1';
                                        }
                                        if ($text_bottom_icon) {
                                            $classes[] = 'technologies-slider__item-text--pl';
                                        }
                                        if ($justify) {
                                            $classes[] = 'technologies-slider__item-text--mt2';
                                            $classes[] = 'technologies-slider__item-text--width';
                                        }
                                        ?>
                                        <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
                                            <?php if ($text_bottom_icon): ?>
                                                <img src="<?php echo esc_url($text_bottom_icon); ?>" alt="" />
                                            <?php endif; ?>
                                            <?php echo wp_kses_post($text_bottom); ?>
                                        </div>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                                <!-- Текст внизу карточки -->
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>

                <div class="technologies-slider__pagination"></div>

                <div class="technologies-slider__controls">

                    <div class="technologies-slider__controls-prev">
                        <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="technologies-slider__controls-next">
                        <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.24548 2.16919L8.86082 9.1153L2.24548 16.0614" stroke="#86868B"
                                stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="advantages">
        <div class="container">

            <div class="advantages__slider swiper">

                <div class="advantages__items swiper-wrapper">

                    <?php if (have_rows('slide')): ?>
                        <?php while (have_rows('slide')): the_row(); ?>

                            <div class="advantages__item swiper-slide">
                                <img class="advantages__item-img" src="<?php echo esc_url(get_sub_field('slide_img')); ?>" alt="Картинка">

                                <div class="advantages__item-info">
                                    <div class="advantages__item-title title"><?php echo wp_kses_post(get_sub_field('slide_title')); ?></div>

                                    <?php if ($slide_subtitle = get_sub_field('slide_subtitle')): ?>
                                        <div class="advantages__item-subtitle"><?php echo esc_html($slide_subtitle); ?></div>
                                    <?php endif; ?>

                                    <div class="advantages__item-descr"><?php echo wp_kses_post(get_sub_field('slide_descr')); ?></div>

                                    <div class="advantages__item-descr icon">
                                        <?php if (have_rows('slide_descr_icon')): ?>
                                            <?php while (have_rows('slide_descr_icon')): the_row(); ?>
                                                <img src="<?php echo esc_url(get_sub_field('slide_descr_ico')); ?>" alt="">
                                                <?php echo wp_kses_post(get_sub_field('slide_descr_text')); ?>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($slide_note = get_sub_field('slide_note')): ?>
                                        <div class="advantages__item-note"><?php echo esc_html($slide_note); ?></div>
                                    <?php endif; ?>

                                    <div class="advantages__item-links">
                                        <?php if (have_rows('slide_links')): ?>
                                            <?php while (have_rows('slide_links')): the_row(); ?>
                                                <a href="<?php echo esc_url(get_sub_field('slide_link_appstore')); ?>">
                                                    Скачать приложение в App Store
                                                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z" fill="#0066CC" />
                                                    </svg>
                                                </a>
                                                <a href="<?php echo esc_url(get_sub_field('slide_link_googleplay')); ?>">
                                                    Скачать приложение в Google play
                                                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z" fill="#0066CC" />
                                                    </svg>
                                                </a>
                                            <?php endwhile; ?>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (have_rows('slide_btn')): ?>
                                        <?php while (have_rows('slide_btn')): the_row(); ?>
                                            <?php
                                            $btn_type = get_sub_field('slide_btn_display');
                                            $text_btn_link = get_sub_field('slide_video_btn_link_text');

                                            if ($btn_type === 'link') :
                                                $link = get_sub_field('slide_btn_link');
                                                if ($link) :
                                            ?>
                                                    <a href="<?php echo esc_url($link); ?>" target="_blank" class="advantages__item-btn">
                                                        <?php echo $text_btn_link; ?>
                                                    </a>
                                                <?php
                                                endif;

                                            elseif ($btn_type === 'btn') :
                                                $video_url  = get_sub_field('slide_video');
                                                $video_text = get_sub_field('slide_video_btn_text');
                                                if ($video_url) :
                                                ?>
                                                    <a href="#" class="advantages__item-btn popup-video__trigger">
                                                        <?php echo esc_html($video_text); ?>
                                                    </a>
                                            <?php
                                                endif;
                                            endif;
                                            ?>
                                        <?php endwhile; ?>
                                    <?php endif; ?>

                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>

                <div class="advantages__item-controls">

                    <div class="advantages__item-controls-prev">
                        <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>

                    <div class="advantages__item-controls-next">
                        <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.24548 2.16919L8.86082 9.1153L2.24548 16.0614" stroke="#86868B"
                                stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>

                </div>

                <div class="advantages__item-pagination"></div>

            </div>

        </div>
    </section>

    <section class="gallery">

        <h1 class="gallery__title title"><?php echo get_field('gallery_title'); ?></h1>
        <div class="gallery__descr"><?php echo get_field('gallery_text'); ?></div>

        <div class="gallery__inner">
            <div class="gallery__slider slider-one">
                <div class="gallery__slider-wrapper">

                    <?php if (have_rows('gallery_1')): ?>
                        <?php while (have_rows('gallery_1')): the_row(); ?>
                            <div class="gallery__slider-slide">
                                <img src="<?php echo get_sub_field('gallery_img'); ?>" alt="Изображение">
                                <div class="gallery__slider-slide-title"><?php echo get_sub_field('gallery_descr'); ?></div>
                                <div class="gallery__slider-slide-name"><?php echo get_sub_field('gallery_name'); ?>, <?php echo get_sub_field('gallery_age'); ?></div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>

            <div class="gallery__slider slider-two">
                <div class="gallery__slider-wrapper">

                    <?php if (have_rows('gallery_2')): ?>
                        <?php while (have_rows('gallery_2')): the_row(); ?>
                            <div class="gallery__slider-slide">
                                <img src="<?php echo get_sub_field('gallery_2_img'); ?>" alt="Изображение">
                                <div class="gallery__slider-slide-title"><?php echo get_sub_field('gallery_2_descr'); ?></div>
                                <div class="gallery__slider-slide-name"><?php echo get_sub_field('gallery_2_name'); ?>, <?php echo get_sub_field('gallery_2_age'); ?></div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </section>

    <section class="callback">
        <div class="container">

            <div class="callback__inner">
                <h3 class="callback__title"><?php echo get_field('form_title'); ?></h3>

                <form class="callback__form">

                    <div class="callback__form-upload">
                        <img src="<?php echo bloginfo('template_url'); ?>/assets/icons/clip.svg" alt="Иконка">
                        <span>Добавить файл</span>
                        <input class="prices__form-file" type="file" name="photos[]" multiple accept="image/*">
                    </div>

                    <input type="text" placeholder="Ваше имя">

                    <div class="callback__form-wrapper">
                        <button class="callback__form-btn">Отправить</button>
                        <div class="callback__form-privacy">Нажимая «Отправить», я соглашаюсь с <a
                                href="#">Политикой конфиденциальности</a></div>
                    </div>
                </form>
            </div>

        </div>
    </section>

    <section class="statistics">
        <div class="container">

            <h3 class="statistics__title title"><?php echo get_field('statistics_title'); ?></h3>

            <div class="statistics__map">

                <div class="statistics__map-item statistics__map-item-1">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Канада</div>
                </div>

                <div class="statistics__map-item statistics__map-item-2">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Америка</div>
                </div>

                <div class="statistics__map-item statistics__map-item-3">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Бразилия</div>
                </div>

                <div class="statistics__map-item statistics__map-item-4">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Германия</div>
                </div>

                <div class="statistics__map-item statistics__map-item-5">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Африка</div>
                </div>

                <div class="statistics__map-item statistics__map-item-6">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Индия</div>
                </div>

                <div class="statistics__map-item statistics__map-item-7">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Китай</div>
                </div>

                <div class="statistics__map-item statistics__map-item-8">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Япония</div>
                </div>

                <div class="statistics__map-item statistics__map-item-9">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Корея</div>
                </div>

                <div class="statistics__map-item statistics__map-item-10">
                    <svg class="statistics__map-item-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8.00001 0C4.80485 0 2.20541 2.59944 2.20541 5.79456C2.20541 9.75981 7.39101 15.581 7.61179 15.8269C7.81916 16.0579 8.18123 16.0575 8.38823 15.8269C8.60901 15.581 13.7946 9.75981 13.7946 5.79456C13.7945 2.59944 11.1951 0 8.00001 0ZM8.00001 8.70997C6.39245 8.70997 5.08463 7.40212 5.08463 5.79456C5.08463 4.187 6.39248 2.87919 8.00001 2.87919C9.60754 2.87919 10.9154 4.18703 10.9154 5.79459C10.9154 7.40216 9.60754 8.70997 8.00001 8.70997Z"
                            fill="#FC4B42" />
                    </svg>

                    <div class="statistics__map-item-title">Россия</div>
                </div>

            </div>

            <div class="statistics__items">

                <?php if (have_rows('statistics_item')): ?>
                    <?php while (have_rows('statistics_item')): the_row(); ?>
                        <div class="statistics__item">
                            <div class="statistics__item-title"><?php echo get_sub_field('statistics_item_title'); ?></div>
                            <div class="statistics__item-descr"><?php echo get_sub_field('statistics_item_descr'); ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <!-- <section class="articles">
        <div class="container">

            <h3 class="articles__title title">Новости и статьи</h3>

            <div class="articles__slider swiper">
                <div class="articles__items swiper-wrapper">

                    <a href="#" class="articles__item swiper-slide">
                        <img class="articles__item-img" src="<?php echo bloginfo('template_url'); ?>/assets/images/news-img.png"
                            srcset="<?php echo bloginfo('template_url'); ?>/assets/images/news-img-2x.png" alt="Изображение сатьи">
                        <div class="articles__item-title">В 5 раз быстрее ручной маркировки В 5 раз быстрее ручной
                            маркировки</div>
                    </a>

                    <a href="#" class="articles__item swiper-slide">
                        <img class="articles__item-img" src="<?php echo bloginfo('template_url'); ?>/assets/images/news-img.png"
                            srcset="<?php echo bloginfo('template_url'); ?>/assets/images/news-img-2x.png" alt="Изображение сатьи">
                        <div class="articles__item-title">В 5 раз быстрее ручной маркировки В 5 раз быстрее ручной
                            маркировки</div>
                    </a>

                    <a href="#" class="articles__item swiper-slide">
                        <img class="articles__item-img" src="<?php echo bloginfo('template_url'); ?>/assets/images/news-img.png"
                            srcset="<?php echo bloginfo('template_url'); ?>/assets/images/news-img-2x.png" alt="Изображение сатьи">
                        <div class="articles__item-title">В 5 раз быстрее ручной маркировки В 5 раз быстрее ручной
                            маркировки</div>
                    </a>

                    <a href="#" class="articles__item swiper-slide">
                        <img class="articles__item-img" src="<?php echo bloginfo('template_url'); ?>/assets/images/news-img.png"
                            srcset="<?php echo bloginfo('template_url'); ?>/assets/images/news-img-2x.png" alt="Изображение сатьи">
                        <div class="articles__item-title">В 5 раз быстрее ручной маркировки В 5 раз быстрее ручной
                            маркировки</div>
                    </a>

                </div>

                <div class="articles__item-pagination"></div>

                <div class="articles__item-controls">

                        <div class="articles__item-controls-prev">
                            <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                                    stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                            </svg>
                        </div>

                        <div class="articles__item-pagination"></div>

                        <div class="articles__item-controls-next">
                            <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.24548 2.16919L8.86082 9.1153L2.24548 16.0614" stroke="#86868B"
                                    stroke-width="3" stroke-linecap="round" />
                            </svg>
                        </div>

                    </div>

            </div>

        </div>
    </section> -->

    <section class="buy">
        <div class="container">

            <h3 class="buy__title title"><?php echo get_field('buy_title'); ?></h3>
            <div class="buy__descr"><?php echo get_field('buy_descr'); ?></div>

            <div class="buy__items">

                <?php if (have_rows('buy_item')): ?>
                    <?php while (have_rows('buy_item')): the_row();
                        $img = get_sub_field('buy_item_img');
                        $link_text = get_sub_field('buy_item_link_text');
                    ?>
                        <div class="buy__item">
                            <a href="#" class="buy__item-link"><?php echo esc_html($link_text); ?></a>
                            <?php if ($img): ?>
                                <a href="#">
                                    <img class="buy__item-img" src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($img['alt']); ?>">
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <section class="support">
        <div class="container">

            <h3 class="support__title title"><?php echo get_field('support_title', 'option'); ?></h3>
            <div class="support__descr"><?php echo get_field('support_descr', 'option'); ?></div>

            <div class="support__items">

                <?php if (have_rows('support_dialogue', 'option')): ?>
                    <?php while (have_rows('support_dialogue', 'option')): the_row(); ?>

                        <?php
                        $dialogue_display = get_sub_field('dialogue_display', 'option');
                        $classes = ['support__item'];

                        if (is_array($dialogue_display) && in_array('justify', $dialogue_display)) {
                            $classes[] = 'support__item-2';
                        } else {
                            $classes[] = 'support__item-1';
                        }
                        ?>
                        <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
                            <img class="support__item-img" src="<?php echo esc_url(get_sub_field('dialogue_img')); ?>" alt="Иконка">
                            <div class="support__item-text"><?php echo wp_kses_post(get_sub_field('dialogue_text')); ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

            <div class="support__socials">
                <a class="support__social whats" href="https://wa.me/<?php echo $whats; ?>">WhatsApp</a>
                <a class="support__social tg" href="https://t.me/<?php echo $tg; ?>">Telegram</a>
                <a class="support__social tel" href="tel:<?php echo substr_replace(preg_replace("/[^0-9]/", '', $phone), '+7', 0, 1); ?>">Позвонить</a>
            </div>

        </div>
    </section>

</main>

<?php
get_footer();
?>

<div class="popup-video">

    <div class="popup-video__close">
        <svg width="41" height="41" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="20.5" cy="20.5" r="20.5" fill="#222222" />
            <path d="M26 15L15 26M15 15L26 26" stroke="white" stroke-width="2" stroke-linecap="round" />
        </svg>
    </div>

    <div class="popup-video__title">Посмотрите как легко распечатать качественное фото с принтером NIIMBOT</div>

    <video class="popup-video__video" controls width="100%" height="100%"
        poster="<?php echo $slide_video_poster; ?>">
        <source src="<?php echo $video_url; ?>" type="video/mp4">
        Ваш браузер не поддерживает встроенные видео :(
    </video>

</div>