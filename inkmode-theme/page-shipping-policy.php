<?php
/**
 * Template Name: Shipping Policy
 * 
 * @package INKMODE
 */

get_header();
?>

<div class="inkmode-policy-page" style="padding-top: 120px; padding-bottom: 80px;">
    <div class="inkmode-container inkmode-container-narrow">
        <h1 style="text-align: center; margin-bottom: 3rem;">Shipping Policy</h1>
        
        <div class="inkmode-policy-content">
            <p><strong>Last Updated:</strong> [Date Placeholder]</p>
            
            <h2>Shipping Locations</h2>
            <p>INKMODE currently ships to all major cities and towns across India. We're working on expanding our delivery network to reach every corner of the country.</p>
            
            <h2>Shipping Charges</h2>
            <ul>
                <li><strong>FREE Shipping</strong> on all orders above ₹999</li>
                <li>Orders below ₹999: Flat ₹79 shipping charge</li>
            </ul>
            
            <h2>Delivery Time</h2>
            <table class="inkmode-policy-table">
                <thead>
                    <tr>
                        <th>Location</th>
                        <th>Estimated Delivery</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Metro Cities (Delhi, Mumbai, Bangalore, Chennai, Kolkata, Hyderabad)</td>
                        <td>3-5 Business Days</td>
                    </tr>
                    <tr>
                        <td>Tier 2 Cities</td>
                        <td>5-7 Business Days</td>
                    </tr>
                    <tr>
                        <td>Other Locations</td>
                        <td>7-10 Business Days</td>
                    </tr>
                </tbody>
            </table>
            
            <h2>Order Processing</h2>
            <p>All orders are processed within 1-2 business days (excluding weekends and holidays). You will receive an email confirmation once your order has been shipped, along with tracking information.</p>
            
            <h2>Order Tracking</h2>
            <p>Once your order is shipped, you will receive a tracking number via email. You can track your order:</p>
            <ul>
                <li>Through the tracking link in your shipping confirmation email</li>
                <li>By logging into your INKMODE account and viewing your order history</li>
            </ul>
            
            <h2>Cash on Delivery (COD)</h2>
            <p>COD is available for orders up to ₹1,999. For orders above ₹1,999, please use prepaid payment methods.</p>
            <p><strong>Note:</strong> COD orders may require address verification, which could add 1-2 days to delivery time.</p>
            
            <h2>Shipping Partners</h2>
            <p>We partner with reliable courier services to ensure your order reaches you safely:</p>
            <ul>
                <li>Delhivery</li>
                <li>BlueDart</li>
                <li>DTDC</li>
            </ul>
            
            <h2>Delays</h2>
            <p>While we strive to deliver on time, delays may occur due to:</p>
            <ul>
                <li>Natural disasters or extreme weather conditions</li>
                <li>Public holidays and festivals</li>
                <li>Address issues or incomplete delivery information</li>
                <li>Remote location delivery challenges</li>
            </ul>
            
            <h2>Contact Us</h2>
            <p>For any shipping-related queries, please contact us:</p>
            <p>
                Email: <a href="mailto:support@inkmode.com">support@inkmode.com</a><br>
                [Business Address Placeholder]
            </p>
        </div>
    </div>
</div>

<style>
.inkmode-policy-content h2 {
    font-size: 1.25rem;
    margin-top: 2rem;
    margin-bottom: 1rem;
}

.inkmode-policy-content p,
.inkmode-policy-content li {
    color: var(--inkmode-text-muted);
    line-height: 1.8;
}

.inkmode-policy-content ul {
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}

.inkmode-policy-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0 2rem;
}

.inkmode-policy-table th,
.inkmode-policy-table td {
    padding: 1rem;
    text-align: left;
    border: 1px solid var(--inkmode-light-gray);
}

.inkmode-policy-table th {
    background-color: var(--inkmode-black);
    color: var(--inkmode-text-light);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.1em;
}
</style>

<?php get_footer(); ?>
