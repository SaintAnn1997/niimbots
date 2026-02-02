const menu = () => {

    // Меню 

    const body = document.body;
    const menu = document.querySelector('.header__nav');
    const menuItems = document.querySelectorAll('.header__nav ul li a');
    const menuTrigger = document.querySelector('.hamburger');

    function toggleBodyScroll() {
        body.classList.toggle('body-overflow-hidden');
    }

    function toggleMenuTrigger() {
        menuTrigger.classList.toggle('hamburger--active');
    }

    function toggleMobMenu() {
        toggleMenuTrigger();
        menu.classList.toggle('header__nav--active');
    }

    menuTrigger.addEventListener('click', () => {
        toggleBodyScroll();
        toggleMobMenu();
    })

    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            toggleMenuTrigger();
            toggleMobMenu();
        })
    })
}

export default menu;