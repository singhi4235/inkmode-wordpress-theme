<?php
/**
 * Customer Completed Order Email
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_email_header', $email_heading, $email);
?>

<h1>Your Order Has Been Delivered!</h1>

<p>Hi <?php echo esc_html($order->get_billing_first_name()); ?>,</p>

<p>Your INKMODE order <strong>#<?php echo esc_html($order->get_order_number()); ?></strong> has been delivered!</p>

<p>We hope you love your new streetwear pieces. Time to ink your identity and stand out from the crowd.</p>

<h2>Order Summary</h2>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);
?>

<div style="background-color: #f8f8f8; padding: 25px; margin: 30px 0; text-align: center;">
    <h3 style="margin: 0 0 15px; font-size: 14px; text-transform: uppercase; letter-spacing: 0.1em;">We'd Love Your Feedback!</h3>
    <p style="margin: 0 0 20px;">Tell us what you think about your INKMODE pieces.</p>
    <a href="<?php echo esc_url(home_url('/my-account/orders/')); ?>" class="email-button">
        Leave a Review
    </a>
</div>

<h2>Need Help?</h2>
<p>If you have any questions or concerns about your order, our team is here to help:</p>
<ul style="color: #666666;">
    <li>Email: support@inkmode.com</li>
    <li>Returns: 7-day return & replacement policy</li>
</ul>

<p>Thank you for being part of the INKMODE movement. <strong>Ink Your Identity.</strong></p>

<p>
    Stay bold,<br>
    <strong>Team INKMODE</strong>
</p>

<?php
do_action('woocommerce_email_footer', $email);
