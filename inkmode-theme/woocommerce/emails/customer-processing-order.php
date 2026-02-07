<?php
/**
 * Customer Processing Order Email
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}

do_action('woocommerce_email_header', $email_heading, $email);
?>

<h1>Your Order is Being Prepared!</h1>

<p>Hi <?php echo esc_html($order->get_billing_first_name()); ?>,</p>

<p>Great news! Your INKMODE order <strong>#<?php echo esc_html($order->get_order_number()); ?></strong> is now being prepared for shipping.</p>

<p>We're carefully packing your streetwear essentials and will notify you as soon as your order ships.</p>

<h2>Order Details</h2>

<?php
do_action('woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email);

do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email);
?>

<h2>Shipping Address</h2>
<div class="address-block">
    <?php echo wp_kses_post($order->get_formatted_shipping_address()); ?>
</div>

<p style="text-align: center; margin-top: 30px;">
    <a href="<?php echo esc_url($order->get_view_order_url()); ?>" class="email-button">
        Track Your Order
    </a>
</p>

<p>Thank you for choosing INKMODE. Every piece you wear is a statement – <strong>Ink Your Identity</strong>.</p>

<p>
    Stay stylish,<br>
    <strong>Team INKMODE</strong>
</p>

<?php
do_action('woocommerce_email_footer', $email);
