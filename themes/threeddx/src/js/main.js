import initNavigation from './components/navigation';
import initCarousels from './components/carousel';
import initAccordions from './components/accordion';
import initPostCarousels from './components/post-carousel';
import initInlineVideos from './components/inline-video';
import initMegaMenu from './components/mega-menu';
import initSearchToggle from './components/search-toggle';
import initExpandableCards from './components/expandable-cards';
import initSystemsAccordion from './components/systems-accordion';
import initCompareSlider from './components/compare-slider';
import initHoverAccordion from './components/hover-accordion';
import initStickyHeader from './components/sticky-header';
import initScrollProgress from './components/scroll-progress';
import initTitleReveal from './components/title-reveal';
import initMobileNav from './components/mobile-nav';
import initMotion from './components/motion';
import initScrollReveal from './components/scroll-reveal';
import initCardOutline from './components/card-outline';
import initServiceHub from './components/service-hub';
import initVideoHub from './components/video-hub';
import initVideoShowcase from './components/video-showcase';
import initAgencyCardLink from './components/agency-card-link';
import initHomeV2 from './components/home-v2';
import initHomeFinal from './components/home-final';
import initComponentExplorer from './components/component-explorer';
import initBrandCatalog from './components/brand-catalog';

document.addEventListener( 'DOMContentLoaded', () => {
	initNavigation();
	initCarousels();
	initAccordions();
	initPostCarousels();
	initInlineVideos();
	initMegaMenu();
	initSearchToggle();
	initExpandableCards();
	initSystemsAccordion();
	initCompareSlider();
	initHoverAccordion();
	initStickyHeader();
	initScrollProgress();
	initTitleReveal();
	initMobileNav();
	initMotion();
	initComponentExplorer();
	initBrandCatalog();
	initScrollReveal();
	initCardOutline();
	initServiceHub();
	initVideoHub();
	initVideoShowcase();
	initAgencyCardLink();
	initHomeV2();
	initHomeFinal();
} );

// One import per interactive shared component (accordion, tabs, timeline, ...)
// gets added here as each is built.
