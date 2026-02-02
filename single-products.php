<?php
get_header();
?>

<section class="hero product-single">
    <div class="container">

        <div class="hero__inner">
            <div class="hero__wrapper">
                <h1 class="hero__title title">NIIMBOT — маленький принтер <br> большие возможности</h1>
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

<section class="products-category">
    <div class="container">
        <div class="products-category__categorys tabs">
            <?php
            $terms = get_terms([
                'taxonomy'   => 'product-category',
                'hide_empty' => false
            ]);

            usort($terms, function ($a, $b) {
                if ($a->name === 'Для дома') return -1;
                if ($b->name === 'Для дома') return 1;
                return 0;
            });
            ?>

            <?php foreach ($terms as $term): ?>
                <span class="products-category__category tab-button" data-term-id="<?= esc_attr($term->term_id) ?>">
                    <?= esc_html($term->name) ?>
                </span>
            <?php endforeach; ?>
        </div>

        <div class="products-category__slider swiper-container active">
            <div class="products-category__items swiper-wrapper" id="product-swiper-wrapper"></div>

            <div class="products-category__controls">

                <div class="products-category__controls-prev">
                    <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                            stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                    </svg>
                </div>

                <div class="products-category__controls-pagination"></div>

                <div class="products-category__controls-next">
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

<section class="single-product">
    <div class="container">

        <h2 class="single-product__title"><?php the_title(); ?></h2>

        <div class="single-product__wrapper">

            <?php
            $colors = get_field('colors');

            if ($colors):
            ?>

                <div class="single-product__gallery">

                    <div class="single-product__thumbs swiper">
                        <div class="single-product__thumbs-wrapper swiper-wrapper">
                            <?php
                            $first_color = $colors[0];
                            if (!empty($first_color['thumb_gallery'])):
                                foreach ($first_color['thumb_gallery'] as $index => $thumb):
                            ?>
                                    <div class="single-product__thumb swiper-slide <?php echo ($index === 0) ? 'active' : ''; ?>">
                                        <img src="<?php echo esc_url($thumb['url']); ?>"
                                            alt="<?php echo esc_attr($thumb['alt']); ?>">
                                    </div>
                            <?php
                                endforeach;
                            endif;
                            ?>
                        </div>
                    </div>

                    <div class="single-product__gallery-wrapper">

                        <div class="single-product__main-imgs swiper">

                            <div class="single-product__gallery-prev">
                                <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                                        stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                                </svg>
                            </div>

                            <div class="single-product__main-imgs-wrapper swiper-wrapper">
                                <?php
                                if (!empty($first_color['color_gallery'])):
                                    foreach ($first_color['color_gallery'] as $main_img):
                                ?>
                                        <div class="single-product__main-img swiper-slide">
                                            <img src="<?php echo esc_url($main_img['url']); ?>"
                                                alt="<?php echo esc_attr($main_img['alt']); ?>">
                                        </div>
                                <?php
                                    endforeach;
                                endif;
                                ?>
                            </div>

                            <div class="single-product__gallery-next">
                                <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.24548 2.16919L8.86082 9.1153L2.24548 16.0614" stroke="#86868B"
                                        stroke-width="3" stroke-linecap="round" />
                                </svg>
                            </div>

                        </div>

                        <div class="single-product__gallery-pagination"></div>

                        <div class="single-product__colors">
                            <span>Цвет:</span>
                            <div class="single-product__colors-list">
                                <?php foreach ($colors as $i => $color):
                                    $color_id = 'color-' . ($i + 1);
                                    $checked = ($i === 0) ? 'checked' : '';
                                ?>
                                    <input
                                        type="radio"
                                        name="color"
                                        id="<?php echo $color_id; ?>"
                                        class="color-<?php echo ($i + 1); ?>"
                                        value="<?php echo esc_attr($color['color_value']); ?>"
                                        <?php echo $checked; ?>>
                                    <label for="<?php echo $color_id; ?>"
                                        style="background-color: <?php echo esc_attr($color['color_value']); ?>;"></label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>

            <?php endif; ?>

            <div class="single-product__info">
                <div class="single-product__descr">
                    <div class="single-product__descr-title">Описание</div>
                    <div class="single-product__descr-text"><?php echo get_field('short_description'); ?></div>
                    <button class="single-product__descr-more descr-more">Показать все</button>
                </div>

                <div class="single-product__chars">
                    <div class="single-product__chars-title">Характеристики</div>
                    <ul class="single-product__chars-list">



                        <li><span>Модель</span> <span class="span-second"><?php echo get_field('model'); ?></span></li>
                        <li><span>Гарантийный срок</span> <span class="span-second"><?php echo get_field('model_guaranty'); ?></span></li>
                        <li><span>Питание</span> <span class="span-second"><?php echo get_field('model_power'); ?></span></li>
                        <li><span>Интерфейс</span> <span class="span-second"><?php echo get_field('model_interface'); ?></span></li>
                    </ul>
                    <button class="single-product__chars-more descr-more">Показать все</button>
                </div>

                <div class="single-product__shops-list">
                    <?php
                    $first_color = $colors[0];

                    $link_ozon = $first_color['color_links_ozon'] ?? '';
                    $link_wb   = $first_color['color_links_wb'] ?? '';
                    $link_yam  = $first_color['color_links_yam'] ?? '';

                    if ($link_ozon) :
                    ?>
                        <a href="<?php echo esc_url($link_ozon); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">OZON</a>
                    <?php
                    endif;

                    if ($link_wb) :
                    ?>
                        <a href="<?php echo esc_url($link_wb); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">WB</a>
                    <?php
                    endif;

                    if ($link_yam) :
                    ?>
                        <a href="<?php echo esc_url($link_yam); ?>" class="single-product__shop-btn" target="_blank" rel="noopener">Я.Маркет</a>
                    <?php
                    endif;
                    ?>
                </div>


            </div>

        </div>
    </div>
</section>

<section class="product-descr">
    <div class="container">

        <div class="product-descr__tabs-slider swiper">
            <div class="product-descr__tabs swiper-wrapper">
                <div class="product-descr__tab swiper-slide product-descr__tab--active">Описание</div>
                <div class="product-descr__tab swiper-slide">Характеристики</div>
                <div class="product-descr__tab swiper-slide">Расходники</div>
                <div class="product-descr__tab swiper-slide">Драйвера и мануал</div>
            </div>
        </div>

        <div class="product-descr__content">

            <div class="product-descr__content-block">
                <div class="product__descr-content-title">Описание</div>
                <div class="product__descr-content-descr">
                    <?php the_content(); ?>
                </div>
            </div>

        </div>

        <div class="product-descr__content product-descr__specifications">

            <div class="product-descr__specifications-wrapper">

                <div class="product-descr__specifications-info">
                    <div class="product-descr__specifications-title">Характеристики</div>

                    <div class="product-descr__specifications-items">

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title1">Модель</div>
                            <div class="product-descr__specifications-item-descr"><?php the_title(); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title2">
                                Гарантийный срок
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_guaranty'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title3">Питание
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_power'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title4">
                                Интерфейс
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_interface'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title5">
                                Разрешение печати
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_dpi'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title6">
                                Максимальная <br> ширина ленты
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_lent_width'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title7">Страна
                                производства
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_country'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title8">
                                Совместимые ОС
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_oc'); ?></div>
                        </div>

                        <div class="product-descr__specifications-item">
                            <div class="product-descr__specifications-item-title specifications-title9">
                                Комплектация
                            </div>
                            <div class="product-descr__specifications-item-descr"><?php echo get_field('model_equipment'); ?></div>
                        </div>

                    </div>

                </div>

                <div class="product-descr__specifications-img">
                    <?php
                    $specifications_img = get_field('model_equipment_img');
                    if ($specifications_img) : ?>
                        <img src="<?php echo $specifications_img['url']; ?>" alt="<?php echo $specifications_img['alt']; ?>">
                    <?php endif; ?>
                </div>

            </div>

        </div>

        <div class="product-descr__content product-descr__consumables">

            <div class="product-descr__content-block">

                <?php
                $current_post_id = get_the_ID();

                $args = array(
                    'post_type' => 'products',
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key'     => 'consumables_which_model',
                            'value'   => '"' . $current_post_id . '"',
                            'compare' => 'LIKE'
                        ),
                    ),
                );

                $consumables_query = new WP_Query($args);

                if ($consumables_query->have_posts()) : ?>
                    <div class="product-descr__consumables-slider swiper">
                        <div class="product-descr__consumables-items swiper-wrapper">

                            <?php while ($consumables_query->have_posts()) : $consumables_query->the_post();
                                $title = get_the_title();
                                $permalink = get_permalink();
                                $img_id = get_post_thumbnail_id();
                                $img_url = $img_id ? wp_get_attachment_image_url($img_id, 'medium') : get_template_directory_uri() . '/assets/images/lenta.png';
                                $model = get_field('model');
                            ?>
                                <div class="product-descr__consumables-item swiper-slide">
                                    <img class="product-descr__consumables-item-img" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                                    <div class="product-descr__consumables-item-title"><?php echo esc_html($title); ?></div>
                                    <div class="product-descr__consumables-item-model"><?php echo esc_html($model); ?></div>
                                    <a href="<?php echo esc_url($permalink); ?>" class="product-descr__consumables-item-btn">Купить</a>
                                </div>
                            <?php endwhile;
                            wp_reset_postdata(); ?>

                        </div>

                        <div class="product-descr__consumables-slider-controls">

                            <div class="product-descr__consumables-slider-controls-prev">
                                <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.09204 2.16919L2.4767 9.1153L9.09204 16.0614" stroke="#86868B"
                                        stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                                </svg>
                            </div>

                            <div class="product-descr__consumables-slider-controls-pagination"></div>

                            <div class="product-descr__consumables-slider-controls-next">
                                <svg width="20" height="20" viewBox="0 0 11 18" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.24548 2.16919L8.86082 9.1153L2.24548 16.0614" stroke="#86868B"
                                        stroke-width="3" stroke-linecap="round" />
                                </svg>
                            </div>

                        </div>

                    </div>

                <?php else: ?>
                    <p>Расходники, связанные с этим товаром, не найдены.</p>
                <?php endif; ?>

            </div>

        </div>

        <div class="product-descr__content product-descr__drivers">

            <div class="product-descr__content-block">
                <a href="<?php echo get_field('product_drivers'); ?>" target="_blank">
                    Скачать драйвера для NIIMBOT B21
                    <span class="arrow-icon" aria-hidden="true">
                        <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                                fill="#0066CC" />
                        </svg>
                </a>

                <a href="<?php echo get_field('product_manual'); ?>" target="_blank">
                    Скачать инструкцию в PDF
                    <span class="arrow-icon" aria-hidden="true">
                        <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                                fill="#0066CC" />
                        </svg>
                </a>
            </div>

        </div>

    </div>
</section>

<?php
$video_url    = get_field('product_video_introduction');
$video_poster = get_field('product_video_introduction_poster');

if ($video_url) : ?>
    <section class="video-promo">
        <div class="container">
            <div class="video-promo__banner">
                <h3 class="video-promo__title title">Знакомство <br> с <?php the_title(); ?></h3>
                <button class="video-promo__link popup-video__trigger">Смотреть видео ▸</button>
            </div>
        </div>
    </section>

    <div class="popup-video">

        <div class="popup-video__close">
            <svg width="41" height="41" viewBox="0 0 41 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20.5" cy="20.5" r="20.5" fill="#222222" />
                <path d="M26 15L15 26M15 15L26 26" stroke="white" stroke-width="2" stroke-linecap="round" />
            </svg>
        </div>

        <div class="popup-video__title">
            Посмотрите как легко распечатать качественное фото с принтером NIIMBOT
        </div>

        <video class="popup-video__video" controls width="100%" height="100%" poster="<?php echo esc_url($video_poster); ?>">
            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
            Ваш браузер не поддерживает встроенные видео :(
        </video>

    </div>
<?php endif; ?>

<section class="faq">
    <div class="container">

        <h3 class="faq__title title">Вопросы и ответы</h3>

        <ul class="faq__list">

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если бумага плохо скручивается?</div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если смещение печати не выровнено?</div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если печать внезапно прекратилась?</div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если я нажимаю «Печать»,но содержимое печати не
                        выходит, а принтер издает звук «щелк-щелк»?
                    </div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если печать нечеткая?</div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

            <li class="faq__item">
                <div class="faq__item-header">
                    <div class="faq__item-title">Что делать, если соединение Bluetooth не устанавливается?</div>

                    <div class="faq__item-icon">
                        <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.16895 2.47656L9.11505 9.0919L16.0612 2.47656" stroke="#86868B"
                                stroke-opacity="0.52" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                </div>

                <div class="faq__item-content">
                    <p>NIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя вам управлять
                        печатью с любого устройстваNIMBOT ломает барьеры. </p>
                    <p>Мы обеспечиваем универсальную совместимость позволяя вам управлять печатью с любого
                        устройстваNIMBOT ломает барьеры. Мы обеспечиваем универсальную совместимость позволяя
                        вам управлять печатью с любого устройства.</p>
                </div>
            </li>

        </ul>

    </div>
</section>

<section class="policy">
    <div class="container">

        <h3 class="policy__title title">Политика обслуживания NIIMBOT</h3>
        <div class="policy__descr">Гарантий срок на начинается с даты с даты активации устройства. Гарантийный
            срок на печатающую термоголовку составляет 3 месяца, на остальные детали 2 года.
        </div>

        <div class="policy__items">

            <div class="policy__item">
                <div class="policy__item-title policy-title-1">Онлайн-чат</div>
                <div class="policy__item-descr">
                    Ежедневно с 7:00 до 22:00 (МСК)
                    Чат-бот доступен круглосуточно
                </div>

                <a href="#" class="policy__item-link">
                    Чат на сайте
                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                            fill="#0066CC" />
                    </svg>
                </a>
            </div>

            <div class="policy__item">
                <div class="policy__item-title policy-title-2">Telegram</div>
                <div class="policy__item-descr">
                    Ежедневно с 7:00 до 22:00 (МСК)
                    Чат-бот доступен круглосуточно
                </div>

                <img class="policy__item-qr" src="<?php echo bloginfo('template_url'); ?>/assets/images/tg-qr.png"
                    srcset="<?php echo bloginfo('template_url'); ?>/assets/images/tg-qr-2x.png"
                    alt="qr">

                <a href="#" class="policy__item-link">
                    Чат на сайте
                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                            fill="#0066CC" />
                    </svg>
                </a>
            </div>

            <div class="policy__item">
                <div class="policy__item-title policy-title-3">Вконтакте</div>
                <div class="policy__item-descr">
                    Ежедневно с 7:00 до 22:00 (МСК)
                    Чат-бот доступен круглосуточно
                </div>

                <img class="policy__item-qr" src="<?php echo bloginfo('template_url'); ?>/assets/images/vk-qr.png"
                    srcset="<?php echo bloginfo('template_url'); ?>/assets/images/vk-qr-2x.png"
                    alt="qr">

                <a href="#" class="policy__item-link">
                    Чат на сайте
                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                            fill="#0066CC" />
                    </svg>
                </a>
            </div>

        </div>

    </div>
</section>

<section class="banner">
    <div class="banner__wrapper">
        <div class="banner__title">NIIMBOT <br> —</div>
        <div class="banner__descr">твори, упорядочивай, вдохновляй</div>
    </div>
</section>

<?php
get_footer();
?>