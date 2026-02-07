</main><!-- #main-content -->

<!-- Footer -->
<footer class="inkmode-footer">
    <div class="inkmode-container">
        <div class="inkmode-footer-grid">
            <!-- Brand Column -->
            <div class="inkmode-footer-brand">
                <?php inkmode_logo(); ?>
                <p>
                    INKMODE is a modern Indian streetwear brand built on identity, creativity, and self-expression. 
                    Every piece is designed to help you wear who you are. Ink Your Identity.
                </p>
                <?php echo inkmode_social_links(); ?>
            </div>
            
            <!-- Shop Links -->
            <div class="inkmode-footer-column">
                <h4 class="inkmode-footer-title"><?php esc_html_e('Shop', 'inkmode'); ?></h4>
                <ul class="inkmode-footer-links">
                    <li><a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>"><?php esc_html_e('All Products', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/drops')); ?>"><?php esc_html_e('Limited Drops', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/new-arrivals')); ?>"><?php esc_html_e('New Arrivals', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/best-sellers')); ?>"><?php esc_html_e('Best Sellers', 'inkmode'); ?></a></li>
                </ul>
            </div>
            
            <!-- Help Links -->
            <div class="inkmode-footer-column">
                <h4 class="inkmode-footer-title"><?php esc_html_e('Help', 'inkmode'); ?></h4>
                <ul class="inkmode-footer-links">
                    <li><a href="<?php echo esc_url(home_url('/shipping-policy')); ?>"><?php esc_html_e('Shipping Policy', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/returns-policy')); ?>"><?php esc_html_e('Returns Policy', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact')); ?>"><?php esc_html_e('Contact Us', 'inkmode'); ?></a></li>
                    <li><a href="<?php echo esc_url(home_url('/faq')); ?>"><?php esc_html_e('FAQ', 'inkmode'); ?></a></li>
                </ul>
            </div>
            
            <!-- Newsletter -->
            <div class="inkmode-footer-column">
                <h4 class="inkmode-footer-title"><?php esc_html_e('Stay Connected', 'inkmode'); ?></h4>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.875rem; margin-bottom: 1rem;">
                    <?php esc_html_e('Subscribe for exclusive drops and offers.', 'inkmode'); ?>
                </p>
                <form class="inkmode-footer-newsletter">
                    <input type="email" placeholder="<?php esc_attr_e('Enter your email', 'inkmode'); ?>" required>
                    <button type="submit" class="inkmode-btn inkmode-btn-primary" style="padding: 0.75rem 1.5rem; margin-top: 0.5rem;">
                        <?php esc_html_e('Subscribe', 'inkmode'); ?>
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="inkmode-footer-bottom">
            <p class="inkmode-footer-copyright">
                &copy; <?php echo date('Y'); ?> INKMODE. <?php esc_html_e('All rights reserved.', 'inkmode'); ?>
            </p>
            <div class="inkmode-footer-legal">
                <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>"><?php esc_html_e('Privacy Policy', 'inkmode'); ?></a>
                <a href="<?php echo esc_url(home_url('/terms-conditions')); ?>"><?php esc_html_e('Terms & Conditions', 'inkmode'); ?></a>
            </div>
        </div>
    </div>
</footer>

<!-- Mobile Bottom Navigation -->
<nav class="inkmode-mobile-nav" aria-label="<?php esc_attr_e('Mobile Navigation', 'inkmode'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="inkmode-mobile-nav-item <?php echo is_front_page() ? 'active' : ''; ?>">
        <i class="fas fa-home"></i>
        <span><?php esc_html_e('Home', 'inkmode'); ?></span>
    </a>
    <a href="<?php echo esc_url(home_url('/drops')); ?>" class="inkmode-mobile-nav-item">
        <i class="fas fa-fire"></i>
        <span><?php esc_html_e('Drops', 'inkmode'); ?></span>
    </a>
    <a href="<?php echo esc_url(get_permalink(wc_get_page_id('shop'))); ?>" class="inkmode-mobile-nav-item <?php echo is_shop() ? 'active' : ''; ?>">
        <i class="fas fa-th-large"></i>
        <span><?php esc_html_e('Shop', 'inkmode'); ?></span>
    </a>
    <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" class="inkmode-mobile-nav-item <?php echo is_account_page() ? 'active' : ''; ?>">
        <i class="far fa-user"></i>
        <span><?php esc_html_e('Account', 'inkmode'); ?></span>
    </a>
</nav>

<!-- Discount Wheel Popup -->
<?php if (inkmode_get_option('wheel_enabled', true)) : ?>
<div class="inkmode-wheel-overlay" id="inkmode-wheel-overlay">
    <div class="inkmode-wheel-popup">
        <button class="inkmode-wheel-close" id="inkmode-wheel-close" aria-label="<?php esc_attr_e('Close', 'inkmode'); ?>">
            <i class="fas fa-times"></i>
        </button>
        
        <h2 class="inkmode-wheel-title"><?php esc_html_e('SPIN TO WIN!', 'inkmode'); ?></h2>
        <p class="inkmode-wheel-subtitle"><?php esc_html_e('Enter your email to spin the wheel and win exclusive discounts.', 'inkmode'); ?></p>
        
        <div class="inkmode-wheel-container">
            <div class="inkmode-wheel-pointer"></div>
            <canvas id="inkmode-wheel-canvas" width="320" height="320"></canvas>
        </div>
        
        <form class="inkmode-wheel-form" id="inkmode-wheel-form">
            <input type="email" name="email" placeholder="<?php esc_attr_e('Enter your email', 'inkmode'); ?>" required>
            <button type="submit" class="inkmode-btn inkmode-btn-primary">
                <?php esc_html_e('SPIN THE WHEEL', 'inkmode'); ?>
            </button>
        </form>
        
        <div class="inkmode-wheel-result" id="inkmode-wheel-result">
            <h3 id="inkmode-wheel-prize"></h3>
            <p><?php esc_html_e('Your coupon code:', 'inkmode'); ?></p>
            <span class="inkmode-coupon-code" id="inkmode-coupon-code"></span>
            <p style="font-size: 0.75rem; margin-top: 1rem; opacity: 0.7;">
                <?php esc_html_e('Code has been sent to your email. Valid for 30 days.', 'inkmode'); ?>
            </p>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Size Chart Popup -->
<div class="inkmode-size-chart-overlay" id="inkmode-size-chart-overlay">
    <div class="inkmode-size-chart-popup">
        <div class="inkmode-size-chart-header">
            <h3><?php esc_html_e('Size Chart', 'inkmode'); ?></h3>
            <button class="inkmode-size-chart-close" aria-label="<?php esc_attr_e('Close', 'inkmode'); ?>">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="inkmode-size-chart-content">
            <table class="inkmode-size-chart-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Size', 'inkmode'); ?></th>
                        <th><?php esc_html_e('Chest (in)', 'inkmode'); ?></th>
                        <th><?php esc_html_e('Length (in)', 'inkmode'); ?></th>
                        <th><?php esc_html_e('Shoulder (in)', 'inkmode'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>S</td>
                        <td>38</td>
                        <td>26</td>
                        <td>17</td>
                    </tr>
                    <tr>
                        <td>M</td>
                        <td>40</td>
                        <td>27</td>
                        <td>18</td>
                    </tr>
                    <tr>
                        <td>L</td>
                        <td>42</td>
                        <td>28</td>
                        <td>19</td>
                    </tr>
                    <tr>
                        <td>XL</td>
                        <td>44</td>
                        <td>29</td>
                        <td>20</td>
                    </tr>
                    <tr>
                        <td>XXL</td>
                        <td>46</td>
                        <td>30</td>
                        <td>21</td>
                    </tr>
                </tbody>
            </table>
            <p style="margin-top: 1rem; font-size: 0.75rem; color: #666;">
                <?php esc_html_e('* Measurements are in inches. For best fit, we recommend ordering one size up for a relaxed streetwear look.', 'inkmode'); ?>
            </p>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
