import { initConfirmations, initHeader, initLoadingButtons, initMobileMenu, initReveal, initToasts } from './modules/ui';
import { initDishModal, initGallery, initHeroSlider, initMenuFilters, initReservationForm, initSearchOverlay } from './modules/site';
import { initAdmin } from './modules/admin';

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMobileMenu();
    initReveal();
    initToasts();
    initLoadingButtons();
    initConfirmations();
    initHeroSlider();
    initDishModal();
    initSearchOverlay();
    initMenuFilters();
    initGallery();
    initReservationForm();
    initAdmin();
});
