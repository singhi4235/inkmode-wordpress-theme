/**
 * INKMODE Discount Wheel
 * Animated spin-to-win wheel with WooCommerce coupon generation
 * 
 * @package INKMODE
 */

(function($) {
    'use strict';

    const InkmodeWheel = {
        // Configuration
        config: {
            segments: [
                { label: '5% OFF', color: '#F39C12', textColor: '#000000' },
                { label: '10% OFF', color: '#0B1C2D', textColor: '#FFFFFF' },
                { label: 'FREE SHIP', color: '#F39C12', textColor: '#000000' },
                { label: 'TRY AGAIN', color: '#4B3621', textColor: '#FFFFFF' },
                { label: '5% OFF', color: '#0B1C2D', textColor: '#FFFFFF' },
                { label: '10% OFF', color: '#F39C12', textColor: '#000000' },
                { label: 'FREE SHIP', color: '#4B3621', textColor: '#FFFFFF' },
                { label: 'TRY AGAIN', color: '#0B1C2D', textColor: '#FFFFFF' }
            ],
            spinDuration: 4000,
            delayBeforeShow: 5000, // 5 seconds
            cookieName: 'inkmode_wheel_shown',
            cookieExpiry: 7 // days
        },

        // State
        isSpinning: false,
        canvas: null,
        ctx: null,
        currentRotation: 0,

        /**
         * Initialize the wheel
         */
        init: function() {
            this.canvas = document.getElementById('inkmode-wheel-canvas');
            if (!this.canvas) return;

            this.ctx = this.canvas.getContext('2d');
            this.drawWheel();
            this.bindEvents();
            this.checkPopupTrigger();
        },

        /**
         * Draw the wheel segments
         */
        drawWheel: function() {
            const segments = this.config.segments;
            const numSegments = segments.length;
            const anglePerSegment = (2 * Math.PI) / numSegments;
            const centerX = this.canvas.width / 2;
            const centerY = this.canvas.height / 2;
            const radius = Math.min(centerX, centerY) - 5;

            // Clear canvas
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

            // Save context
            this.ctx.save();
            this.ctx.translate(centerX, centerY);
            this.ctx.rotate(this.currentRotation);
            this.ctx.translate(-centerX, -centerY);

            // Draw segments
            for (let i = 0; i < numSegments; i++) {
                const startAngle = i * anglePerSegment - Math.PI / 2;
                const endAngle = startAngle + anglePerSegment;

                // Draw segment
                this.ctx.beginPath();
                this.ctx.moveTo(centerX, centerY);
                this.ctx.arc(centerX, centerY, radius, startAngle, endAngle);
                this.ctx.closePath();
                this.ctx.fillStyle = segments[i].color;
                this.ctx.fill();

                // Draw segment border
                this.ctx.strokeStyle = '#000000';
                this.ctx.lineWidth = 2;
                this.ctx.stroke();

                // Draw text
                this.ctx.save();
                this.ctx.translate(centerX, centerY);
                this.ctx.rotate(startAngle + anglePerSegment / 2);
                this.ctx.textAlign = 'right';
                this.ctx.fillStyle = segments[i].textColor;
                this.ctx.font = 'bold 12px Inter, sans-serif';
                this.ctx.fillText(segments[i].label, radius - 15, 4);
                this.ctx.restore();
            }

            // Draw center circle
            this.ctx.beginPath();
            this.ctx.arc(centerX, centerY, 25, 0, 2 * Math.PI);
            this.ctx.fillStyle = '#000000';
            this.ctx.fill();
            this.ctx.strokeStyle = '#F39C12';
            this.ctx.lineWidth = 3;
            this.ctx.stroke();

            // Draw center text
            this.ctx.fillStyle = '#F39C12';
            this.ctx.font = 'bold 10px Inter, sans-serif';
            this.ctx.textAlign = 'center';
            this.ctx.textBaseline = 'middle';
            this.ctx.fillText('SPIN', centerX, centerY);

            // Restore context
            this.ctx.restore();
        },

        /**
         * Bind event listeners
         */
        bindEvents: function() {
            const self = this;

            // Form submission
            $('#inkmode-wheel-form').on('submit', function(e) {
                e.preventDefault();
                if (!self.isSpinning) {
                    self.spinWheel();
                }
            });

            // Close button
            $('#inkmode-wheel-close').on('click', function() {
                self.hidePopup();
            });

            // Overlay click
            $('#inkmode-wheel-overlay').on('click', function(e) {
                if (e.target === this) {
                    self.hidePopup();
                }
            });

            // Exit intent
            $(document).on('mouseleave', function(e) {
                if (e.clientY < 10 && !self.getCookie(self.config.cookieName)) {
                    self.showPopup();
                }
            });

            // Escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    self.hidePopup();
                }
            });
        },

        /**
         * Check if popup should be shown
         */
        checkPopupTrigger: function() {
            const self = this;

            // Don't show if already shown
            if (this.getCookie(this.config.cookieName)) {
                return;
            }

            // Show after delay
            setTimeout(function() {
                self.showPopup();
            }, this.config.delayBeforeShow);
        },

        /**
         * Show the popup
         */
        showPopup: function() {
            $('#inkmode-wheel-overlay').addClass('active');
            $('body').css('overflow', 'hidden');
        },

        /**
         * Hide the popup
         */
        hidePopup: function() {
            $('#inkmode-wheel-overlay').removeClass('active');
            $('body').css('overflow', '');
            this.setCookie(this.config.cookieName, 'shown', this.config.cookieExpiry);
        },

        /**
         * Spin the wheel
         */
        spinWheel: function() {
            const self = this;
            const email = $('#inkmode-wheel-form input[name="email"]').val();

            if (!email) {
                alert('Please enter your email address.');
                return;
            }

            this.isSpinning = true;
            $('#inkmode-wheel-form button').prop('disabled', true).text('SPINNING...');

            // Call AJAX to get result
            $.ajax({
                url: inkmode_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'inkmode_spin_wheel',
                    nonce: inkmode_ajax.nonce,
                    email: email
                },
                success: function(response) {
                    if (response.success) {
                        self.animateSpin(response.data);
                    } else {
                        alert(response.data.message || 'An error occurred. Please try again.');
                        self.resetForm();
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    self.resetForm();
                }
            });
        },

        /**
         * Animate the wheel spin
         */
        animateSpin: function(data) {
            const self = this;
            const numSegments = this.config.segments.length;
            const segmentAngle = (2 * Math.PI) / numSegments;
            
            // Calculate target rotation
            // Segment 0 is at the top, pointer points down
            const targetSegment = data.segment;
            const baseRotations = 5; // Number of full rotations
            const targetAngle = (targetSegment * segmentAngle) + (segmentAngle / 2);
            const totalRotation = (baseRotations * 2 * Math.PI) + targetAngle;

            const startRotation = this.currentRotation;
            const startTime = performance.now();
            const duration = this.config.spinDuration;

            function animate(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                
                // Easing function (ease out cubic)
                const easeProgress = 1 - Math.pow(1 - progress, 3);
                
                self.currentRotation = startRotation + (totalRotation * easeProgress);
                self.drawWheel();

                if (progress < 1) {
                    requestAnimationFrame(animate);
                } else {
                    self.showResult(data);
                }
            }

            requestAnimationFrame(animate);
        },

        /**
         * Show the result
         */
        showResult: function(data) {
            this.isSpinning = false;
            
            $('#inkmode-wheel-form').hide();
            
            const $result = $('#inkmode-wheel-result');
            const $prize = $('#inkmode-wheel-prize');
            const $code = $('#inkmode-coupon-code');

            if (data.type === 'none') {
                $prize.text('Better luck next time!');
                $code.parent().hide();
                $result.find('p').first().hide();
            } else {
                $prize.text('Congratulations! You won ' + data.discount + '!');
                $code.text(data.coupon_code);
                $code.parent().show();
                $result.find('p').first().show();
            }

            $result.addClass('active');

            // Set cookie to prevent showing again
            this.setCookie(this.config.cookieName, 'used', 30);
        },

        /**
         * Reset the form
         */
        resetForm: function() {
            this.isSpinning = false;
            $('#inkmode-wheel-form button').prop('disabled', false).text('SPIN THE WHEEL');
        },

        /**
         * Set cookie
         */
        setCookie: function(name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            document.cookie = name + '=' + value + ';expires=' + date.toUTCString() + ';path=/';
        },

        /**
         * Get cookie
         */
        getCookie: function(name) {
            const value = '; ' + document.cookie;
            const parts = value.split('; ' + name + '=');
            if (parts.length === 2) {
                return parts.pop().split(';').shift();
            }
            return null;
        }
    };

    // Initialize on document ready
    $(document).ready(function() {
        InkmodeWheel.init();
    });

})(jQuery);
