const accordion = () => {

    // Аккордион

    try {
        const faqAccordionItems = document.querySelectorAll('.faq__item');

        document.addEventListener('click', (event) => {
            const clickedItem = event.target.closest('.faq__item');

            faqAccordionItems.forEach(item => {
                const content = item.querySelector('.faq__item-content');
                const isActive = item.classList.contains('active');

                if (item === clickedItem) {
                    item.classList.toggle('active');
                    item.querySelector('.faq__item-icon').classList.toggle('faq__item-icon--active');
                    content.style.maxHeight = isActive ? '0px' : content.scrollHeight + 'px';
                } else if (isActive) {
                    item.classList.remove('active');
                    item.querySelector('.faq__item-icon').classList.remove('faq__item-icon--active');
                    content.style.maxHeight = '0px';
                }
            });
        });
    } catch (error) {

    }

    // Аккордион

}

export default accordion;