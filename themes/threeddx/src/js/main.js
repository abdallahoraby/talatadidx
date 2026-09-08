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
} );

// One import per interactive shared component (accordion, tabs, timeline, ...)
// gets added here as each is built.
