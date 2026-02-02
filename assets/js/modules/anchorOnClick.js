// Якорь при клике на "показать все" 

const anchorOnClick = (moreSelector, parentSelector, scrollTargetSelector, hideTabContent, showTabContent) => {
    const moreTriggers = document.querySelectorAll(moreSelector);
    const parent = document.querySelector(parentSelector);
    const scrollTarget = document.querySelector(scrollTargetSelector);

    function movingToAnchor(i) {
        scrollTarget.scrollIntoView({ behavior: 'smooth' });

        hideTabContent();
        showTabContent(i);
    }

    parent.addEventListener('click', (e) => {
        const target = e.target;

        if (target && target.classList.contains(moreSelector.replace('.', ''))) {
            moreTriggers.forEach((item, i) => {
                if (target === item) {
                    movingToAnchor(i);
                }
            });
        }
    });
};

export default anchorOnClick;
