import menu from './modules/menu';
import accordion from './modules/accordion';
import anchorOnClick from './modules/anchorOnClick';
import customSliderLoop from './modules/customSliderLoop';
import gsap from './modules/gsap';
import modalVideo from './modules/modalVideo';
import sliders from './modules/sliders';
import ajaxChangingColors from './modules/changeProductOnColorClick';
import tabs from './modules/tabs';
import ajaxloadProductsCategory from './modules/ajaxloadProductsCategory';
import ajaxModelsChars from './modules/ajaxModelsChars';

document.addEventListener('DOMContentLoaded', () => {
	menu();

	accordion();

	try {
		anchorOnClick();
	} catch (error) {

	}

	customSliderLoop();

	gsap();

	try {
		modalVideo();
	} catch (error) {

	}

	sliders();

	try {
		ajaxModelsChars();
	} catch (error) {

	}

	try {
		ajaxChangingColors();
	} catch (error) {

	}

	try {
		ajaxloadProductsCategory();
	} catch (error) {

	}

	try {
		tabs('.product-descr__tabs', '.product-descr__tab', '.product-descr__content', 'product-descr__tab--active', 'product-descr__content--active');
	} catch (error) {

	}

	// tabs('.models__chars-tabs', '.models__chars-tab', '.models__chars-content', 'models__chars-tab--active', 'models__chars-content--active');

})