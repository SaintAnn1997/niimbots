// Табы 

import anchorTabs from './anchorOnClick.js';

const tabs = (headerSelector, tabSelector, contentSelector, activeClassForTab, activeClassForContent) => {

    const header = document.querySelector(headerSelector);
    const tab = document.querySelectorAll(tabSelector);
    const content = document.querySelectorAll(contentSelector);

    function hideTabContent() {
        tab.forEach(item => item.classList.remove(activeClassForTab));
        content.forEach(item => item.classList.remove(activeClassForContent));
    }

    function showTabContent(i = 0) {
        tab[i].classList.add(activeClassForTab);
        content[i].classList.add(activeClassForContent);
    }

    hideTabContent();
    showTabContent();

    header.addEventListener('click', (e) => {
        const target = e.target;
        console.log(target);

        if (target && target.classList.contains(tabSelector.substring(1))) {
            tab.forEach((item, i) => {
                if (target === item) {
                    hideTabContent();
                    showTabContent(i);
                }
            });
        }
    });

    anchorTabs(
        '.descr-more',
        '.single-product__info',
        '.product-descr',
        hideTabContent,
        showTabContent
    );

};

export default tabs;
