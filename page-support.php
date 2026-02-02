<?php
/*
Template Name: Поддержка
*/
?>

<?php
get_header();
?>

<main class="main">

    <section class="hero support" style="background-image: url(<?php echo get_field('hero_home_page_img'); ?>);">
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
                    if (have_rows('support_block', 'option')):
                        while (have_rows('support_block', 'option')) : the_row(); ?>

                            <div class="support-block__item">
                                <?php
                                $icon_url = get_sub_field('support_block_icon', 'option');
                                if ($icon_url): ?>
                                    <div class="support-block__item-icon">
                                        <img src="<?php echo esc_url($icon_url); ?>" alt="Иконка">
                                    </div>
                                <?php endif; ?>

                                <div class="support-block__item-info">
                                    <div class="support-block__item-title"><?php echo get_sub_field('support_block_text', 'option');  ?></div>
                                    <a href="#" class="support-block__item-link">
                                        <?php echo get_sub_field('support_block_text_link', 'option');  ?>
                                        <span class="arrow-icon" aria-hidden="true">
                                            <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                                                    fill="#0066CC" />
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </section>

    <section class="benefits">
        <div class="container">

            <div class="benefits__items">

                <?php if (have_rows('benefits_items')): ?>
                    <?php while (have_rows('benefits_items')): the_row(); ?>
                        <div class="benefits__item">
                            <img
                                class="benefits__item-icon"
                                src="<?php the_sub_field('benefits_item_icon'); ?>"
                                alt="Иконка">
                            <div class="benefits__item-title">
                                <?php the_sub_field('benefits_item_title'); ?>
                            </div>
                            <div class="benefits__item-descr">
                                <?php the_sub_field('benefits_item_descr'); ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>

            </div>

        </div>
    </section>

    <section class="models">
        <div class="container">

            <h2 class="models__title title"><?php echo get_field('models_title'); ?></h2>
            <div class="models__descr"><?php echo get_field('models_descr'); ?></div>

            <div class="models__items">

                <?php
                $args = [
                    'post_type' => 'products',
                    'posts_per_page' => -1,
                    'meta_query' => [
                        [
                            'key' => 'product_img_faq_check',
                            'value' => 'yes',
                            'compare' => 'LIKE',
                        ]
                    ]
                ];

                $query = new WP_Query($args);

                if ($query->have_posts()):
                    while ($query->have_posts()): $query->the_post();
                        get_template_part(
                            'template-parts/model',
                            null,
                            ['product_id' => get_the_ID()]
                        );
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

            </div>

            <div class="models__chars">

                <div class="models__chars-tabs-slider swiper">

                    <div class="models__chars-tabs swiper-wrapper">
                        <div class="models__chars-tab swiper-slide models__chars-tab--active">Инструкции</div>
                        <div class="models__chars-tab swiper-slide">Драйвера</div>
                        <div class="models__chars-tab swiper-slide">Видео-обзор</div>
                        <div class="models__chars-tab swiper-slide">Техподдержка</div>
                    </div>

                </div>

                <div class="models__chars-contents"></div>

            </div>

        </div>
    </section>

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