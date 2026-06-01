/**
 * Carousel Debug Script
 * Logs diagnostic information to help troubleshoot carousel issues
 */

console.log('=== CAROUSEL DEBUG START ===');

// 1. Check if jQuery is loaded
console.log('jQuery loaded:', typeof jQuery !== 'undefined');
if (typeof jQuery !== 'undefined') {
    console.log('jQuery version:', jQuery.fn.jquery);
}

// 2. Check if Glide is loaded
console.log('Glide loaded:', typeof Glide !== 'undefined');

// 3. Check if carousel DOM exists
const carouselEl = document.querySelector('.techstack-carousel');
console.log('Carousel DOM element found:', !!carouselEl);

// 4. Check if glide container exists
const glideEl = document.querySelector('.techstack-carousel .glide');
console.log('Glide container found:', !!glideEl);

// 5. Check if slides exist
const slides = document.querySelectorAll('.techstack-carousel .glide__slide');
console.log('Number of slides:', slides.length);

// 6. Check if bullets container exists
const bulletsContainer = document.querySelector('.techstack-carousel .glide__bullets');
console.log('Bullets container found:', !!bulletsContainer);
console.log('Bullets in container:', bulletsContainer ? bulletsContainer.children.length : 0);

// 7. Check document ready state
console.log('Document ready state:', document.readyState);

// 8. Log current URL and protocol
console.log('Current URL:', window.location.href);
console.log('Is HTTPS:', window.location.protocol === 'https:');

// 9. Check if theme file URI is correct
const scriptTag = document.querySelector('script[src*="build/index.js"]');
if (scriptTag) {
    console.log('index.js script source:', scriptTag.src);
    console.log('Script loaded:', !scriptTag.async || true);
}

// 10. Try to manually initialize carousel if not already done
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        console.log('=== Manual carousel check at DOM loaded ===');
        const carousel = document.querySelector('.techstack-carousel .glide');
        if (carousel && typeof Glide !== 'undefined') {
            console.log('✓ Manual initialization is possible');
            console.log('Glide constructor:', typeof Glide);
        } else {
            console.error('✗ Cannot initialize: Glide=' + (typeof Glide) + ', carousel=' + !!carousel);
            if (carouselEl && slides.length > 0) {
                console.warn('Carousel DOM exists but Glide.js not loaded');
            }
        }
    }, 1000);
});

console.log('=== CAROUSEL DEBUG END ===');
