
import tabs from './tabs';

const ajaxModelsChars = () => {

    const items = document.querySelectorAll('.models__item');
    const charsContainer = document.querySelector('.models__chars-contents');

    function initTabsAfterLoad() {
        tabs('.models__chars-tabs', '.models__chars-tab', '.models__chars-content', 'models__chars-tab--active', 'models__chars-content--active');
    }

    if (items.length > 0) {
        const firstId = items[0].dataset.id;
        fetch(`${ajax_object.ajaxurl}?action=get_product_chars&id=${firstId}`)
            .then(res => res.text())
            .then(html => {
                charsContainer.innerHTML = html;
                initTabsAfterLoad();
            });
    }

    items.forEach(item => {
        item.addEventListener('click', () => {
            const id = item.dataset.id;

            fetch(`${ajax_object.ajaxurl}?action=get_product_chars&id=${id}`)
                .then(res => res.text())
                .then(html => {
                    charsContainer.innerHTML = html;
                    initTabsAfterLoad();
                })
                .catch(err => console.error(err));
        });
    });

}

export default ajaxModelsChars;

