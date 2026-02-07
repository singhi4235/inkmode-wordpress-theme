/**
 * INKMODE Main JavaScript
 * Core functionality for the theme
 * 
 * @package INKMODE
 */

(function($) {
    'use strict';

    const INKMODE = {
        /**
         * Initialize
         */
        init: function() {
            this.header();
            this.mobileMenu();
            this.wishlist();
            this.sizeChart();
            this.lazyLoad();
            this.smoothScroll();
            this.newsletter();
            this.productFilters();
            this.animations();
        },

        /**
         * Header scroll behavior
         */
        header: function() {
            const $header = $('#inkmode-header');
            let lastScrollTop = 0;

            $(window).on('scroll', function() {
                const scrollTop = $(this).scrollTop();

                // Add scrolled class
                if (scrollTop > 50) {
                    $header.addClass('scrolled');
                } else {
                    $header.removeClass('scrolled');
                }

                // Hide/show on scroll direction
                if (scrollTop > lastScrollTop && scrollTop > 200) {
                    $header.css('transform', 'translateY(-100%)');
                } else {
                    $header.css('transform', 'translateY(0)');
                }

                lastScrollTop = scrollTop;
            });
        },

        /**
         * Mobile menu toggle
         */
        mobileMenu: function() {
            const $toggle = $('#inkmode-menu-toggle');
            const $menu = $('#inkmode-mobile-menu');
            const $body = $('body');

            $toggle.on('click', function() {
                $(this).toggleClass('active');
                $menu.toggleClass('active');
                $body.toggleClass('menu-open');
            });

            // Close on link click
            $menu.find('a').on('click', function() {
                $toggle.removeClass('active');
                $menu.removeClass('active');
                $body.removeClass('menu-open');
            });

            // Close on escape
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $menu.hasClass('active')) {
                    $toggle.removeClass('active');
                    $menu.removeClass('active');
                    $body.removeClass('menu-open');
                }
            });
        },

        /**
         * Wishlist functionality
         */
        wishlist: function() {
            const self = this;

            $(document).on('click', '.inkmode-wishlist-btn', function(e) {
                e.preventDefault();
                
                const $btn = $(this);
                const productId = $btn.data('product-id');

                if (!productId) return;

                $btn.addClass('loading');

                $.ajax({
                    url: inkmode_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'inkmode_toggle_wishlist',
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.success) {
                            if (response.data.action === 'added') {
                                $btn.addClass('active');
                                $btn.find('i').removeClass('far').addClass('fas');
                                self.showNotification('Added to wishlist');
                            } else {
                                $btn.removeClass('active');
                                $btn.find('i').removeClass('fas').addClass('far');
                                self.showNotification('Removed from wishlist');
                            }

                            // Update wishlist count
                            $('.inkmode-wishlist-count').text(response.data.count);
                        }
                    },
                    complete: function() {
                        $btn.removeClass('loading');
                    }
                });
            });
        },

        /**
         * Size chart popup
         */
        sizeChart: function() {
            const $overlay = $('#inkmode-size-chart-overlay');

            // Open size chart
            $(document).on('click', '.inkmode-size-chart-trigger', function(e) {
                e.preventDefault();
                $overlay.addClass('active');
                $('body').css('overflow', 'hidden');
            });

            // Close size chart
            $overlay.find('.inkmode-size-chart-close').on('click', function() {
                $overlay.removeClass('active');
                $('body').css('overflow', '');
            });

            // Close on overlay click
            $overlay.on('click', function(e) {
                if (e.target === this) {
                    $(this).removeClass('active');
                    $('body').css('overflow', '');
                }
            });

            // Close on escape
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape' && $overlay.hasClass('active')) {
                    $overlay.removeClass('active');
                    $('body').css('overflow', '');
                }
            });
        },

        /**
         * Lazy loading images
         */
        lazyLoad: function() {
            const lazyImages = document.querySelectorAll('.inkmode-lazy');

            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const image = entry.target;
                            image.src = image.dataset.src;
                            image.classList.add('loaded');
                            imageObserver.unobserve(image);
                        }
                    });
                });

                lazyImages.forEach(function(image) {
                    imageObserver.observe(image);
                });
            } else {
                // Fallback for older browsers
                lazyImages.forEach(function(image) {
                    image.src = image.dataset.src;
                    image.classList.add('loaded');
                });
            }
        },

        /**
         * Smooth scroll for anchor links
         */
        smoothScroll: function() {
            $('a[href^="#"]').on('click', function(e) {
                const target = $(this.getAttribute('href'));
                
                if (target.length) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 600);
                }
            });
        },

        /**
         * Newsletter form
         */
        newsletter: function() {
            $('#inkmode-newsletter-form').on('submit', function(e) {
                e.preventDefault();
                
                const $form = $(this);
                const $input = $form.find('input[type="email"]');
                const $btn = $form.find('button');
                const email = $input.val();

                if (!email) return;

                $btn.prop('disabled', true).text('Subscribing...');

                // Simulate subscription (replace with actual API call)
                setTimeout(function() {
                    $input.val('');
                    $btn.prop('disabled', false).text('Subscribed!');
                    
                    setTimeout(function() {
                        $btn.text('Subscribe');
                    }, 2000);
                }, 1000);
            });
        },

        /**
         * Product filters
         */
        productFilters: function() {
            $('.inkmode-filter-btn').on('click', function() {
                const $btn = $(this);
                const filter = $btn.data('filter');

                // Update active state
                $('.inkmode-filter-btn').removeClass('active');
                $btn.addClass('active');

                // Filter products (implement based on your needs)
                // This can reload the page with filter params or use AJAX
                if (filter !== 'all') {
                    window.location.href = '?filter=' + filter;
                } else {
                    window.location.href = window.location.pathname;
                }
            });
        },

        /**
         * Scroll-triggered animations
         */
        animations: function() {
            const animatedElements = document.querySelectorAll('.inkmode-fade-in-up, .inkmode-fade-in, .inkmode-slide-in-left');

            if ('IntersectionObserver' in window) {
                const animationObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.style.animationPlayState = 'running';
                            animationObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1 });

                animatedElements.forEach(function(element) {
                    element.style.animationPlayState = 'paused';
                    animationObserver.observe(element);
                });
            }
        },

        /**
         * Show notification toast
         */
        showNotification: function(message) {
            // Remove existing notification
            $('.inkmode-notification').remove();

            // Create notification
            const $notification = $('<div class="inkmode-notification">' + message + '</div>');
            $('body').append($notification);

            // Animate in
            setTimeout(function() {
                $notification.addClass('show');
            }, 10);

            // Remove after delay
            setTimeout(function() {
                $notification.removeClass('show');
                setTimeout(function() {
                    $notification.remove();
                }, 300);
            }, 3000);
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        INKMODE.init();
    });

    // Expose to global scope
    window.INKMODE = INKMODE;

})(jQuery);
