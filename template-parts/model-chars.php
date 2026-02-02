<?php

/**
 * Шаблон для характеристик конкретной модели товара
 * Используется в AJAX-загрузке
 */

global $phone, $mail, $tg, $whats;
$product_id = $args['product_id'] ?? null;

if (!$product_id) return;

$model_title = get_the_title($product_id);
$model_bg = get_field('product_manual_img', $product_id);
$guide_pdf_link = get_field('product_manual', $product_id);
$drivers_link = get_field('drivers_link', $product_id);
$video_url = get_field('product_video_review', $product_id);
$video_poster = get_field('product_video_poster', $product_id);

if (strpos($model_title, ' ') !== false) {
    list($first_word, $rest) = explode(' ', $model_title, 2);
    $model_title = $first_word . ' <span>' . $rest . '</span>';
} else {
    $model_title = $model_title;
}

?>

<div class="models__chars-content documentation-block">

    <div class="documentation-block__inner" style="background-image: url(<?php echo $model_bg; ?>">
        <div class="documentation-block__model"><?php echo $model_title; ?></div>
        <div class="documentation-block__title">Руководство <br> пользователя</div>
        <?php if ($guide_pdf_link) { ?>
            <a href="<?php echo $guide_pdf_link; ?>" target="_blank" class="documentation-block__guide">
                Скачать инструкцию в PDF
                <span class="arrow-icon" aria-hidden="true">
                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                            fill="#0066CC" />
                    </svg>
                </span>
            </a>
        <?php } ?>
    </div>

</div>

<div class="models__chars-content documentation-block">

    <div class="documentation-block__inner">
        <div class="documentation-block__model"><?php echo $model_title; ?></div>
        <div class="documentation-block__title">Драйвера</div>
        <?php if ($drivers_link) { ?>
            <a href="<?php echo $drivers_link; ?>" target="_blank" class="documentation-block__guide">
                Скачать драйвера для NIIMBOT B21
                <span class="arrow-icon" aria-hidden="true">
                    <svg width="9" height="8" viewBox="0 0 9 8" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.60524 7.76069L0.709239 6.87869L6.09924 1.48868H0.891239L2.09524 0.284685H8.18524V6.38869L6.99524 7.59269V2.37069L1.60524 7.76069Z"
                            fill="#0066CC" />
                    </svg>
                </span>
            </a>
        <?php } ?>
    </div>

</div>

<div class="models__chars-content models-chars__video">
    <div class="models-chars__video-title">Видео-обзор</div>
    <div class="models-chars__video-descr">Введение в <?php echo $model_title; ?>, настройка, сопровождение </div>

    <?php if ($video_url) { ?>
        <video class="popup-video__video" controls="" width="100%" height="100%" poster="<?php echo $video_poster; ?>">
            <source src="<?php echo $video_url; ?>" type="video/mp4">
            Ваш браузер не поддерживает встроенные видео :(
        </video>
    <?php } ?>
</div>

<div class="models__chars-content models__chars-support">

    <div class="benefits__items">

        <?php if (have_rows('benefits_support', 163)): ?>
            <?php while (have_rows('benefits_support', 163)): the_row(); ?>

                <div class="benefits__item">
                    <?php
                    $icon_url = get_sub_field('benefits_support_icon');
                    if ($icon_url) {
                        echo '<img src="' . esc_url($icon_url) . '" alt="Иконка">';
                    }
                    ?>
                    <div class="benefits__item-title"><?php echo get_sub_field('benefits_support_subtitle'); ?></div>
                    <div class="benefits__item-descr"><?php echo get_sub_field('benefits_support_descr'); ?></div>

                    <?php if (get_sub_field('benefits_support_subtitle') == 'Свяжитесь с нами') { ?>
                        <ul class="benefits__item-list">
                            <li><a href="https://t.me/<?php echo $tg; ?>">Чат в Тelegram</a></li>
                            <li><a href="#">Чат покупателя</a></li>
                            <li><a href="https://wa.me/<?php echo $whats; ?>">Whats App</a></li>
                        </ul>

                    <?php } ?>

                </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </div>

</div>