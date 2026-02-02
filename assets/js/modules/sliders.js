const sliders = () => {

    // Слайдеры

    const sliderTechnologies = new Swiper('.technologies-slider', {
        spaceBetween: 30,
        slidesPerView: 2.999,
        slidesPerGroup: 1,
        speed: 700,
        loop: false,
        navigation: {
            prevEl: '.technologies-slider__controls-prev',
            nextEl: '.technologies-slider__controls-next'
        },
        pagination: {
            el: '.technologies-slider__pagination',
            observer: true,
            observeParents: true,
            clickable: true
        },
        breakpoints: {
            320: {
                slidesPerView: 1.2,
                spaceBetween: 25,
                speed: 500,
            },
            602: {
                slidesPerView: 1.6,
                spaceBetween: 25,
            },
            769: {
                slidesPerView: 2.4,
            },
            992: {
                slidesPerView: 3.2,
            },
            1300: {
                slidesPerView: 2.999,
            },
        }
    });

    const sliderElement = document.querySelector('.advantages__slider');

    if (sliderElement) {
        const sliderAdvantages = new Swiper(sliderElement, {
            spaceBetween: 380,
            slidesPerView: 1,
            slidesPerGroup: 1,
            speed: 700,
            loop: false,
            autoHeight: true,
            navigation: {
                prevEl: '.advantages__item-controls-prev',
                nextEl: '.advantages__item-controls-next'
            },
            pagination: {
                el: '.advantages__item-pagination',
                observer: true,
                observeParents: true,
                clickable: true
            },
            breakpoints: {
                360: {
                    slidesPerView: 1.1,
                    spaceBetween: 20,
                    speed: 500,
                    autoHeight: true,
                },
                640: {
                    slidesPerView: 1.2,
                    spaceBetween: 50,
                    autoHeight: true,
                },
                768: {
                    slidesPerView: 1.3,
                    spaceBetween: 70,
                    autoHeight: true,
                },
                871: {
                    slidesPerView: 1,
                    spaceBetween: 380,
                },
                1921: {
                    slidesPerView: 1,
                    spaceBetween: 380,
                },
                2000: {
                    slidesPerView: 1,
                    spaceBetween: 380,
                },
            }
        });

        function animateSlide(slide) {
            const img = slide.querySelector('.advantages__item-img');
            const info = slide.querySelector('.advantages__item-info');

            if (!img || !info) return;

            gsap.set([img, info], { clearProps: "all" });
            gsap.set(img, { x: -100, opacity: 0 });
            gsap.set(info, { x: 100, opacity: 0 });

            const tl = gsap.timeline();
            tl.to(img, { duration: 1, x: 0, opacity: 1, ease: "power3.out" })
                .to(info, { duration: 1, x: 0, opacity: 1, ease: "power3.out" }, "-=0.7");
        }

        const screenWidth = window.innerWidth;

        if (screenWidth > 870 || screenWidth <= 430) {
            ScrollTrigger.create({
                trigger: sliderElement,
                start: "top 55%",
                once: true,
                onEnter: () => {
                    animateSlide(sliderAdvantages.slides[sliderAdvantages.activeIndex]);

                    sliderAdvantages.on('slideChange', () => {
                        animateSlide(sliderAdvantages.slides[sliderAdvantages.activeIndex]);
                    });
                }
            });
        } else {
            // Без анимации: просто показать все элементы
            sliderAdvantages.slides.forEach(slide => {
                const img = slide.querySelector('.advantages__item-img');
                const info = slide.querySelector('.advantages__item-info');

                if (img) img.style.opacity = '1';
                if (info) info.style.opacity = '1';
            });
        }
    }

    const sliderArticles = new Swiper('.articles__slider', {
        spaceBetween: 30,
        slidesPerView: 3.7,
        slidesPerGroup: 1,
        speed: 700,
        loop: false,
        navigation: {
            prevEl: '.articles__item-controls-prev',
            nextEl: '.articles__item-controls-next'
        },
        pagination: {
            el: '.articles__item-pagination',
            observer: true,
            observeParents: true,
            clickable: true
        },
        breakpoints: {
            360: {
                slidesPerView: 1.1,
                spaceBetween: 20,
                speed: 500,
                centeredSlides: true,
            },
            560: {
                slidesPerView: 2,
                spaceBetween: 20,
                speed: 500,
            },
            768: {
                slidesPerView: 2.5,
                spaceBetween: 20,
                speed: 500,
            },
            992: {
                slidesPerView: 3.2,
                spaceBetween: 20,
                speed: 500,
            },
        }
    });

    const sliderConsumables = new Swiper('.product-descr__consumables-slider', {
        spaceBetween: 30,
        slidesPerView: 4,
        slidesPerGroup: 1,
        speed: 700,
        loop: false,
        navigation: {
            prevEl: '.product-descr__consumables-slider-controls-prev',
            nextEl: '.product-descr__consumables-slider-controls-next'
        },
        pagination: {
            el: '.product-descr__consumables-slider-controls-pagination',
            observer: true,
            observeParents: true,
            clickable: true
        },
        breakpoints: {
            360: {
                slidesPerView: 1.1,
                spaceBetween: 20,
                speed: 500,
                centeredSlides: true,
            },
            560: {
                slidesPerView: 2,
                spaceBetween: 20,
                speed: 500,
            },
            768: {
                slidesPerView: 2.5,
                spaceBetween: 20,
                speed: 500,
            },
            992: {
                slidesPerView: 4,
                spaceBetween: 30,
                speed: 500,
            },
        }
    });

    // Слайдер для табов на странице товара для "product-descr"

    let sliderDescrTabs = null;

    const isActive = window.innerWidth <= 870;

    if (isActive && !sliderDescrTabs) {
        sliderDescrTabs = new Swiper('.product-descr__tabs-slider', {
            spaceBetween: 7,
            slidesPerView: 4,
            slidesPerGroup: 1,
            speed: 700,
            loop: false,
            breakpoints: {
                360: {
                    slidesPerView: 1.5,
                    spaceBetween: 7,
                },
                640: {
                    slidesPerView: 2.5,
                    spaceBetween: 7,
                },
                768: {
                    slidesPerView: 3.6,
                    spaceBetween: 7,
                },
                870: {
                    slidesPerView: 4,
                },
            },
        });
    } else if (!isActive && sliderDescrTabs) {
        sliderDescrTabs.destroy(true, true);
        sliderDescrTabs = null;
    }


}

export default sliders;