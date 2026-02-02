// Кастомный бесконечный слайдер

const customSliderLoop = () => {

    function createInfiniteSlider(containerSelector, speed = 0.5, reverse = false) {
        const container = document.querySelector(containerSelector);
        if (!container) return;

        const track = container.querySelector('.gallery__slider-wrapper');
        if (!track) return;

        const slides = Array.from(track.children);
        const clones = slides.map(slide => slide.cloneNode(true));
        clones.forEach(clone => track.appendChild(clone));

        let slideWidthTotal = 0;
        slides.forEach(slide => {
            const style = getComputedStyle(slide);
            const marginRight = parseFloat(style.marginRight) || 0;
            slideWidthTotal += slide.offsetWidth + marginRight;
        });

        let pos = reverse ? slideWidthTotal : 0;
        let animationId = null;
        let isPaused = false;
        let isDragging = false;
        let startX = 0;
        let startY = 0;
        let deltaX = 0;
        let startPos = 0;
        let dragged = false;
        let stoppedByTap = false;

        function setTransform(value) {
            track.style.transform = `translate3d(${-value}px, 0, 0)`; // GPU-ускорение
        }

        function animate() {
            if (isPaused || isDragging) return;
            pos += (reverse ? -1 : 1) * speed;

            if (pos >= slideWidthTotal) pos -= slideWidthTotal;
            if (pos < 0) pos += slideWidthTotal;

            setTransform(pos);
            animationId = requestAnimationFrame(animate);
        }

        function start() {
            if (!isPaused && !stoppedByTap) return;
            isPaused = false;
            cancelAnimationFrame(animationId);
            animationId = requestAnimationFrame(animate);
        }

        function stop() {
            isPaused = true;
            cancelAnimationFrame(animationId);
        }

        function onDragStart(e) {
            if (e.type === 'mousedown' && e.button !== 0) return;

            isDragging = true;
            dragged = false;
            stop();

            const point = e.type.includes('touch') ? e.touches[0] : e;
            startX = point.clientX;
            startY = point.clientY;
            startPos = pos;

            track.classList.add('grabbing');
        }

        function onDragMove(e) {
            if (!isDragging) return;

            const point = e.type.includes('touch') ? e.touches[0] : e;
            deltaX = point.clientX - startX;
            const deltaY = point.clientY - startY;

            if (Math.abs(deltaX) > Math.abs(deltaY)) {
                if (e.cancelable) e.preventDefault();
                dragged = true;

                pos = (startPos - deltaX + slideWidthTotal) % slideWidthTotal;
                setTransform(pos);
            }
        }

        function onDragEnd() {
            if (!isDragging) return;
            isDragging = false;
            track.classList.remove('grabbing');

            setTimeout(() => (dragged = false), 50);

            if (!stoppedByTap) start();
        }

        function isTouch() {
            return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
        }

        container.addEventListener('mouseenter', () => !stoppedByTap && stop());
        container.addEventListener('mouseleave', () => !stoppedByTap && start());

        track.addEventListener('click', (e) => {
            if (!isTouch() || dragged) return;

            const slide = e.target.closest('.gallery__slider-slide');
            if (!slide) return;

            const isActive = slide.classList.contains('active');
            track.querySelectorAll('.gallery__slider-slide.active').forEach(s => s.classList.remove('active'));

            if (!isActive) {
                slide.classList.add('active');
                stoppedByTap = true;
                stop();
            } else {
                stoppedByTap = false;
                start();
            }
        });

        document.addEventListener('click', (e) => {
            if (!container.contains(e.target) && stoppedByTap) {
                track.querySelectorAll('.gallery__slider-slide.active').forEach(s => s.classList.remove('active'));
                stoppedByTap = false;
                start();
            }
        });

        document.addEventListener('touchstart', (e) => {
            if (!container.contains(e.target) && stoppedByTap) {
                track.querySelectorAll('.gallery__slider-slide.active').forEach(s => s.classList.remove('active'));
                stoppedByTap = false;
                start();
            }
        });

        track.addEventListener('mousedown', onDragStart);
        track.addEventListener('touchstart', onDragStart, { passive: false });
        window.addEventListener('mousemove', onDragMove);
        window.addEventListener('touchmove', onDragMove, { passive: false });
        window.addEventListener('mouseup', onDragEnd);
        window.addEventListener('touchend', onDragEnd);

        track.style.cursor = 'grab';
        setTransform(pos);
        animate();
    }

    createInfiniteSlider('.slider-one', 0.5, true);
    createInfiniteSlider('.slider-two', 0.5, false);

}

export default customSliderLoop;