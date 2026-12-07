import { initNavbar } from './components/navbar';
import { initHeroSlideshow } from './components/hero-slideshow';
import { initVenueFilter } from './components/venue-filter';
import { initVenueCatalog } from './components/venue-catalog';
import { initUI } from './components/ui';

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initHeroSlideshow();
    initVenueFilter();
    initVenueCatalog();
    initUI();
});
