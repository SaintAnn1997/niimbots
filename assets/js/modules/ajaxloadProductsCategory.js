const ajaxloadProductsCategory = () => {
    const swiperConfig = {
        spaceBetween: 30,
        slidesPerView: 4,
        slidesPerGroup: 1,
        speed: 700,
        direction: 'horizontal',
        loop: true,
        centeredSlides: true,
        initialSlide: 2,
        watchSlidesProgress: true,
        slideToClickedSlide: true,
        pagination: {
            el: '.products-category__controls-pagination',
            observer: true,
            observeParents: true,
            clickable: true,
        },
        breakpoints: {
            320: { slidesPerView: 1.2 },
            430: { slidesPerView: 1.5 },
            640: { slidesPerView: 2.2 },
            871: { slidesPerView: 2.8 },
            993: { slidesPerView: 3.3 },
            1025: { slidesPerView: 3.5 },
            1201: { slidesPerView: 4 },
        },
        on: {
            init(swiper) {
                setActiveSlide(swiper, swiper.realIndex);

                const prevBtn = document.querySelector(
                    '.products-category__controls-prev'
                );
                const nextBtn = document.querySelector(
                    '.products-category__controls-next'
                );

                prevBtn?.addEventListener('click', () => {
                    swiper.slidePrev();
                });

                nextBtn?.addEventListener('click', () => {
                    swiper.slideNext();
                });
            },
            slideChange(swiper) {
                setActiveSlide(swiper, swiper.realIndex);
            },
        },
    };

    let swiperInstance = null;
    const wrapper = document.querySelector('#product-swiper-wrapper');
    const loadProducts = (termId) => {
        wrapper.style.opacity = '0.5';

        fetch(ajax_object.ajaxurl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({
                action: 'load_products_by_category',
                term_id: termId,
            }),
        })
            .then((res) => res.json())
            .then((json) => {
                wrapper.innerHTML = json.success ? json.data.html : `<p>${json.data}</p>`;

                if (swiperInstance) swiperInstance.destroy(true, true);

                if (json.success)
                    swiperInstance = new Swiper('.products-category__slider', swiperConfig);
            })
            .catch((error) => {
                console.log(error);
                wrapper.innerHTML = `<p>Ошибка</p>`;
                if (swiperInstance) swiperInstance.destroy(true, true);
            })
            .finally(() => {
                wrapper.style.opacity = '';
            });
    };

    document.querySelectorAll('.tab-button').forEach((button) => {
        button.addEventListener('click', () => {
            const termId = button.dataset.termId;
            document
                .querySelectorAll('.tab-button')
                .forEach((b) =>
                    b.classList.toggle('category-active', b === button)
                );
            loadProducts(termId);
        });
    });

    const tabIndex = getTabFromUrl();
    const tabButtons = document.querySelectorAll('.tab-button');
    const sectionCategory = document.querySelector('.products-category');

    if (tabIndex !== null && tabButtons[tabIndex]) {
        tabButtons[tabIndex].click();
        setTimeout(() => {
            sectionCategory.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 1000);
    } else {
        const firstTab = tabButtons[0];
        if (firstTab) firstTab.click();
    }

    const slider = document.querySelector('.products-category__slider');
    slider?.addEventListener('change', (e) => {
        if (
            e.target &&
            e.target.matches('.products-category__item-colors input')
        ) {
            const slide = e.target.closest('.products-category__item');
            let slideImage = slide.querySelector(
                '.products-category__item-img'
            );
            const imageSrc = e.target.dataset?.image;

            if (imageSrc) {
                if (!slide) return;

                if (!slideImage) {
                    slideImage = new Image();
                    slideImage.classList.add('products-category__item-img');
                    slideImage.src = imageSrc;
                    slide.prepend(slideImage);
                } else {
                    slideImage.src = imageSrc;
                }
            } else {
                slideImage?.remove();
            }
        }
    });

    function setActiveSlide(swiper, realIndex) {
        swiper.slides.forEach((slide) =>
            slide.classList.remove('products-category__item--active')
        );

        swiper.slides.forEach((slide) => {
            const slideIndex = Number(
                slide.getAttribute('data-swiper-slide-index')
            );
            if (slideIndex === realIndex) {
                slide.classList.add('products-category__item--active');
            }
        });
    }
};

function getTabFromUrl() {
    const params = new URLSearchParams(window.location.search);
    const tab = params.get('tab');
    return tab ? Math.max(0, parseInt(tab, 10) - 1) : null;
}

export default ajaxloadProductsCategory;