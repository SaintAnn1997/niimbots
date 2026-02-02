import { initOrDestroyThumbSlider, createMainSlider } from './thumbSlider';

const ajaxChangingColors = () => {
    const radios = document.querySelectorAll('input[name="color"]');
    const thumbsWrapper = document.querySelector('.single-product__thumbs-wrapper');
    const mainImgsWrapper = document.querySelector('.single-product__main-imgs-wrapper');
    const shopsWrapper = document.querySelector('.single-product__shops-list');

    const postId = window.productGalleryData.postId;
    const ajaxUrl = window.productGalleryData.ajaxUrl;

    const sliderThumbRef = { current: null };
    const sliderMainRef = { current: null };

    function initSliders() {
        initOrDestroyThumbSlider(sliderThumbRef, sliderMainRef);
        sliderMainRef.current = createMainSlider(sliderThumbRef.current);
    }

    // Инициализация слайдеров при загрузке страницы
    initSliders();

    radios.forEach((radio, index) => {
        radio.addEventListener('change', () => {
            if (!postId || !ajaxUrl) {
                console.error('Не переданы данные postId или ajaxUrl');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'load_color_gallery');
            formData.append('color_index', index);
            formData.append('post_id', postId);

            fetch(ajaxUrl, {
                method: 'POST',
                body: formData,
            })
                .then(response => response.json())
                .then(data => {
                    if (!data.success) {
                        console.error('Ошибка AJAX:', data.data);
                        return;
                    }

                    // Уничтожаем старые слайдеры
                    if (sliderThumbRef.current) {
                        sliderThumbRef.current.destroy(true, true);
                        sliderThumbRef.current = null;
                    }
                    if (sliderMainRef.current) {
                        sliderMainRef.current.destroy(true, true);
                        sliderMainRef.current = null;
                    }

                    // Обновляем HTML галерей
                    thumbsWrapper.innerHTML = data.data.thumbs_html;
                    mainImgsWrapper.innerHTML = data.data.main_imgs_html;

                    // Обновляем блок со ссылками на магазины
                    if (shopsWrapper) {
                        shopsWrapper.innerHTML = data.data.shops_html || '';
                    }

                    // Переинициализация слайдеров
                    initSliders();
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                });
        });
    });
};

export default ajaxChangingColors;
