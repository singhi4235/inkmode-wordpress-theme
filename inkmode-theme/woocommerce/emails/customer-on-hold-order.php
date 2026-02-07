<?php
/**
 * Customer On-Hold Order Email (Order Placed Confirmation)
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_email_header', $email_heading, $email);
?>

<h1>Order Confirmed!</h1>

<p>Hi <?php echo esc_html($order->get_billing_first_name()); ?>,</p>

<p>Thank you for your order! Your INKMODE order <strong>#<?php echo esc_html($order->get_order_number()); ?></strong> has been confirmed.</p>

<?php if ($order->get_payment_method() === 'cod') : ?>
<div style="background-color: #FFF3CD; border-left: 4px solid #F39C12; padding: 15px; margin: 20px 0;">
    <p style="margin: 0; color: #856404;"><strong>Cash on Delivery</strong><br>
    Please keep ₹<?php echo number_format($order->get_total()); ?> ready at the time of delivery.</p>
</div>
<?php endif; ?>

<h2>Order Summary</h2>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);

do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
?>

<h2>Shipping Address</h2>
<div class="address-block">
    <?php echo wp_kses_post($order->get_formatted_shipping_address()); ?>
</div>

<h2>What's Next?</h2>
<p>We're preparing your order right now. You'll receive another email once your order ships with tracking information.</p>

<p style="text-align: center; margin-top: 30px;">
    <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="email-button">
        View Your Order
    </a>
</p>

<p>Welcome to the INKMODE family. <strong>Ink Your Identity.</strong></p>

<p>
    Thank you,<br>
    <strong>Team INKMODE</strong>
</p>

<?php
do_action('woocommerce_email_footer', $email);
