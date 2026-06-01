<?php
/**
 * Carousel Debug Helper
 * Place this in your footer or header to diagnose carousel issues
 */

// Only output debugging on non-production or for admins
if (current_user_can('manage_options')) {
    ?>
    <script>
    (function() {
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
        
        // 7. Check console for any errors during script load
        console.log('Document ready state:', document.readyState);
        
        // 8. Log current URL and theme info
        console.log('Current URL:', window.location.href);
        console.log('Is HTTPS:', window.location.protocol === 'https:');
        
        console.log('=== CAROUSEL DEBUG END ===');
        
        // 9. Try to manually initialize carousel if not already done
        setTimeout(function() {
            console.log('Attempting manual carousel check...');
            const carousel = document.querySelector('.techstack-carousel .glide');
            if (carousel && typeof Glide !== 'undefined') {
                console.log('Manual initialization possible');
            } else {
                console.error('Cannot initialize: Glide=' + (typeof Glide) + ', carousel=' + !!carousel);
            }
        }, 2000);
    })();
    </script>
    <?php
}
