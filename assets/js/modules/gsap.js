const initGsapAnimations = () => {

    // GSAP ScrollTrigger

    gsap.registerPlugin(ScrollTrigger);
    window.scrollTo(0, 0);

    gsap.to(".support-block", {
        x: 0,
        duration: 1,
        ease: "power2.out",
        scrollTrigger: {
            trigger: '.hero',
            toggleActions: 'play none none none',
            start: 'top 80%',
        }
    });

    gsap.to(".hero__title", {
        y: 0,
        opacity: 1,
        duration: 1,
        ease: "power3.out",
        delay: 0.6
    });

    gsap.utils.toArray('.hero__list li').forEach(item => {
        gsap.from(item, {
            y: 0,
            opacity: 0,
            duration: 0.6,
            ease: 'power3.out',
            delay: 0.6
        });
    });

    gsap.from(".about__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".about__title",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.utils.toArray('.about__block').forEach(block => {
        gsap.from(block, {
            opacity: 0,
            y: 100,
            duration: 1.2,
            ease: "power3.out",
            scrollTrigger: {
                trigger: block,
                start: "top 80%",
                toggleActions: "play none none none"
            }
        });

        // Анимация для изображений внутри блока
        const imgs = block.querySelectorAll('.about__block-imgs img');
        gsap.from(imgs, {
            y: 50,
            opacity: 0,
            stagger: 0.2,
            duration: 1.2,
            ease: "power3.out",
            scrollTrigger: {
                trigger: block,
                start: "top 80%",
                toggleActions: "play none none none"
            }
        });
    });

    gsap.from(".about__buy", {
        opacity: 0,
        y: 100,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".about__buy",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".gallery__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".gallery__title ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".gallery__descr", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".gallery__descr ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".technologies-slider", {
        x: 200,
        opacity: 0,
        duration: 1.5,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".technologies-slider__items",
            start: "top 55%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".articles__slider", {
        x: 200,
        opacity: 0,
        duration: 1.5,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".articles__slider",
            start: "top 55%",
            toggleActions: "play none none none"
        }
    });

    gsap.from('callback__inner', {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: 'callback__inner',
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.set('.callback__inner', { y: 50, opacity: 0 });

    gsap.to('.callback__inner', {
        y: 0,
        opacity: 1,
        duration: 1,
        ease: "power3.out",
        scrollTrigger: {
            trigger: '.callback__inner',
            start: "top 80%",
            toggleActions: "play none none none",
        }
    });

    gsap.from(".statistics__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".statistics__title ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".articles__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".articles__title ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".buy__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".buy__title ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".buy__descr", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".buy__descr ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.set(".buy__item", { y: -30, opacity: 0 });

    gsap.to(".buy__item", {
        y: 0,
        opacity: 1,
        duration: 0.6,
        ease: "power3.out",
        stagger: 0.2,
        scrollTrigger: {
            trigger: ".buy__descr",
            start: "top 55%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".support__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".support__title",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".support__descr", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".support__descr ",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.set(".support__item", { y: 50, opacity: 0 });
    gsap.set(".support__item-img", { scale: 1 });
    gsap.set(".support__item-text", { x: 30, opacity: 0 });

    const staggerDelay = 1.5;
    const initialDelay = 0.5;

    let tl = gsap.timeline({
        scrollTrigger: {
            trigger: ".support__items",
            start: "top 80%",
            toggleActions: "play none none none",
            once: true
        }
    });

    document.querySelectorAll(".support__item").forEach((item, index) => {
        tl.to(item, {
            y: 0,
            opacity: 1,
            duration: 1,
        }, initialDelay + index * staggerDelay);

        const text = item.querySelector(".support__item-text");
        if (text) {
            tl.to(text, {
                x: 0,
                opacity: 1,
                duration: 0.6,
                ease: "power2.out"
            }, initialDelay + index * staggerDelay + 0.3); 
        }

        const img = item.querySelector(".support__item-img");
        if (img) {
            tl.to(img, {
                scale: 1.1,
                duration: 0.4,
                ease: "power1.out",
                yoyo: true,
                repeat: 1
            }, initialDelay + index * staggerDelay + 0.4);
        }
    });

    const mapCountries = document.querySelectorAll('.statistics__map-item');

    function activeMapEl() {
        mapCountries.forEach((countrie, index) => {
            setTimeout(() => {
                countrie.classList.add('statistics__map-item--active');
            }, 800 * (index + 1));
        });
    }

    ScrollTrigger.create({
        trigger: '.statistics__map',
        start: 'top 80%',
        onEnter: () => activeMapEl(),
        once: true
    });

    gsap.from(".video-promo", {
        opacity: 0,
        y: 100,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".video-promo",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.utils.toArray('.faq__item').forEach(item => {
        gsap.from(item, {
            opacity: 0,
            y: -50,
            duration: 1,
            ease: 'power2.out',
            scrollTrigger: {
                trigger: item,
                start: 'top 80%',
                toggleActions: 'play none none none'
            }
        });
    });

    gsap.from(".policy__title", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".policy__title",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from(".policy__descr", {
        opacity: 0,
        y: 50,
        duration: 1.2,
        ease: "power3.out",
        scrollTrigger: {
            trigger: ".policy__descr",
            start: "top 80%",
            toggleActions: "play none none none"
        }
    });

    gsap.from('.policy__item', {
        y: -150,
        opacity: 0,
        duration: 0.5,
        stagger: 0.5,
        ease: 'power2.out',
        scrollTrigger: {
            trigger: '.policy__item',
            start: 'top 50%',
            toggleActions: 'play none none none'
        }
    });

    gsap.fromTo(
        ".banner__wrapper",
        { opacity: 0, scale: 1.08, y: -60 },
        {
            opacity: 1,
            scale: 1,
            y: 0,
            duration: 1.2,
            ease: "power3.out",
            scrollTrigger: {
                trigger: ".banner__wrapper",
                start: "top 60%",
                toggleActions: "play none none none"
            }
        }
    );

    // GSAP ScrollTrigger

}

export default initGsapAnimations;