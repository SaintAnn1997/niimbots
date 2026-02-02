const modalVideo = () => {

    // Модальное окно с видео

    const popupVideoTrigger = document.querySelectorAll('.popup-video__trigger');
    const popupVideo = document.querySelector('.popup-video');
    const closeTriggerPopup = document.querySelector('.popup-video__close');
    const overlay = document.querySelector('.overlay');

    function togglePopup() {
        popupVideo.classList.toggle('popup-video--active');
        popupVideo.classList.toggle('fade');

        setTimeout(() => {
            popupVideo.classList.remove('fade');
        }, 1000);
    }

    function toggleOverlay() {
        overlay.classList.toggle('overlay--active');
    }

    function closePopup() {
        popupVideo.classList.remove('popup-video--active');
    }

    popupVideoTrigger.forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();
            togglePopup();
            toggleOverlay();
        })
    })

    closeTriggerPopup.addEventListener('click', () => {
        closePopup();
        toggleOverlay();
    })

    overlay.addEventListener('click', () => {
        closePopup();
        toggleOverlay();
    })

    // Модальное окно с видео

}

export default modalVideo;