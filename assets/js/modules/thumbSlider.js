export function createThumbSlider() {
    return new Swiper('.single-product__thumbs', {
        spaceBetween: 12,
        slidesPerView: 5.5,
        slidesPerGroup: 1,
        direction: 'vertical',
        loop: false,
        watchSlidesProgress: true,
    });
}

export function createMainSlider(thumbSlider) {
    return new Swiper('.single-product__main-imgs', {
        spaceBetween: 105,
        slidesPerView: 1,
        slidesPerGroup: 1,
        speed: 700,
        loop: false,
        navigation: {
            prevEl: '.single-product__gallery-prev',
            nextEl: '.single-product__gallery-next',
        },
        pagination: {
            el: '.single-product__gallery-pagination',
            observer: true,
            observeParents: true,
            clickable: true,
        },
        thumbs: {
            swiper: thumbSlider,
        },
    });
}

export function initOrDestroyThumbSlider(sliderThumbRef, sliderMainRef) {
    const isMobile = window.innerWidth < 992;

    if (isMobile) {
        if (sliderThumbRef.current) {
            sliderThumbRef.current.destroy(true, true);
            sliderThumbRef.current = null;
        }

        if (sliderMainRef.current && sliderMainRef.current.thumbs) {
            sliderMainRef.current.thumbs.swiper = null;
            sliderMainRef.current.thumbs.init();
        }
    } else {
        if (!sliderThumbRef.current) {
            sliderThumbRef.current = createThumbSlider();

            if (sliderMainRef.current && sliderMainRef.current.thumbs) {
                sliderMainRef.current.thumbs.swiper = sliderThumbRef.current;
                sliderMainRef.current.thumbs.init();
                sliderMainRef.current.thumbs.update();
            }
        }
    }
}

export default {
    createThumbSlider,
    createMainSlider,
    initOrDestroyThumbSlider
};