<?php

/**
 * Шаблон для модели товара для блока "Выберите модель по которой вопросы"
 * Используется в AJAX-загрузке
 */

$product_id = $args['product_id'] ?? null;
if (!$product_id) return;

$bg = get_field('product_img_faq', $product_id);
$title = get_the_title($product_id);

if (strpos($title, ' ') !== false) {
    list($first_word, $rest) = explode(' ', $title, 2);
    $title = $first_word . ' <span>' . $rest . '</span>';
} else {
    $title = $title;
}

?>
<div class="models__item"
    style="background-image: url(<?php echo esc_url($bg); ?>)"
    data-id="<?php echo esc_attr($product_id); ?>">
    <div class="models__item-title"><?php echo $title; ?></div>
</div>