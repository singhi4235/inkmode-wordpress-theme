/**
 * INKMODE WooCommerce JavaScript
 * WooCommerce-specific functionality
 * 
 * @package INKMODE
 */

(function($) {
    'use strict';

    const InkmodeWC = {
        /**
         * Initialize
         */
        init: function() {
            this.productGallery();
            this.quantityButtons();
            this.ajaxAddToCart();
            this.miniCart();
            this.variableProducts();
            this.reviews();
        },

        /**
         * Product gallery enhancements
         */
        productGallery: function() {
            // Add zoom on hover for desktop
            if ($(window).width() > 768) {
                $('.woocommerce-product-gallery__image').on('mouseenter', function() {
                    $(this).css('cursor', 'zoom-in');
                });
            }
        },

        /**
         * Custom quantity buttons
         */
        quantityButtons: function() {
            // Add plus/minus buttons to quantity inputs
            $('div.quantity').each(function() {
                const $qty = $(this).find('.qty');
                
                if (!$(this).find('.inkmode-qty-btn').length) {
                    $qty.before('<button type="button" class="inkmode-qty-btn inkmode-qty-minus">-</button>');
                    $qty.after('<button type="button" class="inkmode-qty-btn inkmode-qty-plus">+</button>');
                }
            });

            // Plus button
            $(document).on('click', '.inkmode-qty-plus', function() {
                const $qty = $(this).siblings('.qty');
                const max = parseInt($qty.attr('max')) || 999;
                const current = parseInt($qty.val());
                
                if (current < max) {
                    $qty.val(current + 1).trigger('change');
                }
            });

            // Minus button
            $(document).on('click', '.inkmode-qty-minus', function() {
                const $qty = $(this).siblings('.qty');
                const min = parseInt($qty.attr('min')) || 1;
                const current = parseInt($qty.val());
                
                if (current > min) {
                    $qty.val(current - 1).trigger('change');
                }
            });
        },

        /**
         * AJAX add to cart
         */
        ajaxAddToCart: function() {
            $(document).on('click', '.single_add_to_cart_button:not(.disabled)', function(e) {
                // Only for simple products on single product page
                if ($(this).hasClass('ajax_add_to_cart')) {
                    return;
                }

                // Prevent default only for simple products
                const $form = $(this).closest('form');
                if ($form.find('.variations_form').length) {
                    return; // Let variations handle their own submission
                }
            });

            // Update cart count after add to cart
            $(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
                // Show notification
                if (typeof INKMODE !== 'undefined') {
                    INKMODE.showNotification('Added to cart!');
                }
            });
        },

        /**
         * Mini cart functionality
         */
        miniCart: function() {
            // Refresh cart fragments
            $(document.body).on('wc_fragments_refreshed wc_fragments_loaded', function() {
                // Update cart count in header
                const cartCount = $('.woocommerce-cart-count').text() || '0';
                $('.inkmode-header-icon .count').text(cartCount);
            });
        },

        /**
         * Variable products
         */
        variableProducts: function() {
            // Style variation swatches
            $('.variations select').each(function() {
                const $select = $(this);
                const $options = $select.find('option');
                
                // Check if this is a size or color attribute
                const attrName = $select.attr('name').toLowerCase();
                
                if (attrName.includes('size') || attrName.includes('color') || attrName.includes('colour')) {
                    // Create swatch container
                    const $swatches = $('<div class="inkmode-swatches"></div>');
                    
                    $options.each(function() {
                        const value = $(this).val();
                        const label = $(this).text();
                        
                        if (value) {
                            const $swatch = $('<button type="button" class="inkmode-swatch" data-value="' + value + '">' + label + '</button>');
                            $swatches.append($swatch);
                        }
                    });
                    
                    $select.after($swatches).hide();
                    
                    // Swatch click handler
                    $swatches.on('click', '.inkmode-swatch', function() {
                        const value = $(this).data('value');
                        $(this).siblings().removeClass('active');
                        $(this).addClass('active');
                        $select.val(value).trigger('change');
                    });
                    
                    // Sync with select changes
                    $select.on('change', function() {
                        const value = $(this).val();
                        $swatches.find('.inkmode-swatch').removeClass('active');
                        $swatches.find('.inkmode-swatch[data-value="' + value + '"]').addClass('active');
                    });
                }
            });
        },

        /**
         * Reviews functionality
         */
        reviews: function() {
            // Star rating display
            $('.comment-form-rating select').each(function() {
                const $select = $(this);
                const $stars = $('<div class="inkmode-star-rating"></div>');
                
                for (let i = 1; i <= 5; i++) {
                    $stars.append('<span class="inkmode-star" data-value="' + i + '"><i class="far fa-star"></i></span>');
                }
                
                $select.after($stars).hide();
                
                // Star hover
                $stars.on('mouseenter', '.inkmode-star', function() {
                    const value = $(this).data('value');
                    $(this).prevAll().addBack().find('i').removeClass('far').addClass('fas');
                    $(this).nextAll().find('i').removeClass('fas').addClass('far');
                });
                
                // Star click
                $stars.on('click', '.inkmode-star', function() {
                    const value = $(this).data('value');
                    $select.val(value);
                    $(this).prevAll().addBack().find('i').removeClass('far').addClass('fas');
                    $(this).nextAll().find('i').removeClass('fas').addClass('far');
                });
                
                // Reset on mouse leave if not selected
                $stars.on('mouseleave', function() {
                    const value = $select.val();
                    $stars.find('.inkmode-star').each(function(index) {
                        if (index < value) {
                            $(this).find('i').removeClass('far').addClass('fas');
                        } else {
                            $(this).find('i').removeClass('fas').addClass('far');
                        }
                    });
                });
            });
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        InkmodeWC.init();
    });

})(jQuery);
