import { initNavbar } from './components/navbar';
import { initHeroSlideshow } from './components/hero-slideshow';
import { initVenueFilter } from './components/venue-filter';
import { initNearbyVenues } from './components/nearby-venues';
import { initVenueCatalog } from './components/venue-catalog';
import { initReviewCarousel } from './components/review-carousel';
import { initUI } from './components/ui';
import { initMotion } from './components/motion';

document.addEventListener('DOMContentLoaded', () => {
    initNavbar();
    initHeroSlideshow();
    if (document.querySelector('[data-nearby-section]')) {
        initNearbyVenues();
    } else {
        initVenueFilter();
    }
    initVenueCatalog();
    initReviewCarousel();
    initUI();
    initMotion();
});
