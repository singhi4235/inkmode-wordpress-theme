<?php
/**
 * Template Name: Contact Page
 * 
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-contact-page" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="inkmode-container">
        <div style="text-align: center; margin-bottom: 4rem;">
            <h1>Contact Us</h1>
            <p style="color: var(--inkmode-text-muted); max-width: 500px; margin: 1rem auto 0;">
                Have a question or feedback? We'd love to hear from you.
            </p>
        </div>
        
        <div class="inkmode-contact-grid" style="display: grid; grid-template-columns: 1fr; gap: 4rem; max-width: 1000px; margin: 0 auto;">
            
            <!-- Contact Form -->
            <div class="inkmode-contact-form-wrapper">
                <form class="inkmode-contact-form" id="inkmode-contact-form">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label for="contact-name">Name *</label>
                            <input type="text" id="contact-name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email *</label>
                            <input type="email" id="contact-email" name="email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-phone">Phone</label>
                        <input type="tel" id="contact-phone" name="phone">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-order">Order Number (if applicable)</label>
                        <input type="text" id="contact-order" name="order_number" placeholder="e.g., #12345">
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-subject">Subject *</label>
                        <select id="contact-subject" name="subject" required>
                            <option value="">Select a topic</option>
                            <option value="order">Order Inquiry</option>
                            <option value="returns">Returns & Exchanges</option>
                            <option value="shipping">Shipping Question</option>
                            <option value="product">Product Question</option>
                            <option value="feedback">Feedback</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-message">Message *</label>
                        <textarea id="contact-message" name="message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="inkmode-btn inkmode-btn-primary" style="width: 100%;">
                        Send Message
                    </button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="inkmode-contact-info" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div class="contact-info-card" style="background: var(--inkmode-off-white); padding: 2rem;">
                    <i class="fas fa-envelope" style="font-size: 1.5rem; color: var(--inkmode-orange); margin-bottom: 1rem;"></i>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Email</h4>
                    <p style="color: var(--inkmode-text-muted); margin: 0;">
                        <a href="mailto:support@inkmode.com">support@inkmode.com</a>
                    </p>
                </div>
                
                <div class="contact-info-card" style="background: var(--inkmode-off-white); padding: 2rem;">
                    <i class="fas fa-clock" style="font-size: 1.5rem; color: var(--inkmode-orange); margin-bottom: 1rem;"></i>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Response Time</h4>
                    <p style="color: var(--inkmode-text-muted); margin: 0;">
                        Within 24-48 hours
                    </p>
                </div>
                
                <div class="contact-info-card" style="background: var(--inkmode-off-white); padding: 2rem;">
                    <i class="fas fa-map-marker-alt" style="font-size: 1.5rem; color: var(--inkmode-orange); margin-bottom: 1rem;"></i>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Address</h4>
                    <p style="color: var(--inkmode-text-muted); margin: 0;">
                        [Business Address Placeholder]
                    </p>
                </div>
                
                <div class="contact-info-card" style="background: var(--inkmode-off-white); padding: 2rem;">
                    <i class="fab fa-instagram" style="font-size: 1.5rem; color: var(--inkmode-orange); margin-bottom: 1rem;"></i>
                    <h4 style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem;">Social</h4>
                    <p style="color: var(--inkmode-text-muted); margin: 0;">
                        <a href="#">@inkmode</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.inkmode-contact-form .form-group {
    margin-bottom: 1.5rem;
}

.inkmode-contact-form label {
    display: block;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 0.5rem;
}

.inkmode-contact-form input,
.inkmode-contact-form select,
.inkmode-contact-form textarea {
    width: 100%;
    padding: 1rem;
    font-family: var(--inkmode-font-primary);
    font-size: 0.875rem;
    border: 2px solid var(--inkmode-light-gray);
    background-color: var(--inkmode-white);
    transition: border-color 0.2s ease;
}

.inkmode-contact-form input:focus,
.inkmode-contact-form select:focus,
.inkmode-contact-form textarea:focus {
    border-color: var(--inkmode-orange);
    outline: none;
}

@media (min-width: 768px) {
    .inkmode-contact-grid {
        grid-template-columns: 1.5fr 1fr !important;
    }
}
</style>

<?php get_footer(); ?>
