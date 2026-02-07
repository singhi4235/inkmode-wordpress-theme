<?php
/**
 * Email Header for INKMODE
 *
 * @package INKMODE
 */

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo get_bloginfo('name', 'display'); ?></title>
    <style type="text/css">
        /* Email Reset */
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        
        td {
            padding: 0;
        }
        
        img {
            border: 0;
            max-width: 100%;
        }
        
        /* Container */
        .email-wrapper {
            width: 100%;
            background-color: #f5f5f5;
            padding: 40px 20px;
        }
        
        .email-content {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        
        /* Header */
        .email-header {
            background-color: #000000;
            padding: 30px;
            text-align: center;
        }
        
        .email-logo {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.2em;
            color: #F39C12;
            text-decoration: none;
        }
        
        .email-logo span {
            color: #ffffff;
        }
        
        .email-tagline {
            color: #ffffff;
            font-size: 10px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            margin-top: 10px;
        }
        
        /* Body */
        .email-body {
            padding: 40px 30px;
        }
        
        .email-body h1 {
            font-size: 24px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin: 0 0 20px;
            color: #000000;
        }
        
        .email-body h2 {
            font-size: 18px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin: 30px 0 15px;
            color: #000000;
        }
        
        .email-body p {
            font-size: 14px;
            line-height: 1.8;
            color: #666666;
            margin: 0 0 15px;
        }
        
        .email-body a {
            color: #F39C12;
        }
        
        /* Button */
        .email-button {
            display: inline-block;
            background-color: #F39C12;
            color: #000000 !important;
            padding: 15px 35px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            text-decoration: none;
            margin: 20px 0;
        }
        
        .email-button:hover {
            background-color: #e08e0b;
        }
        
        /* Order Table */
        .order-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        
        .order-table th {
            background-color: #000000;
            color: #ffffff;
            padding: 15px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-align: left;
        }
        
        .order-table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            color: #333333;
        }
        
        .order-table tfoot td {
            font-weight: 600;
        }
        
        /* Address */
        .address-block {
            background-color: #f8f8f8;
            padding: 20px;
            margin: 20px 0;
        }
        
        .address-block h3 {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin: 0 0 10px;
            color: #000000;
        }
        
        .address-block p {
            margin: 0;
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
        }
        
        /* Footer */
        .email-footer {
            background-color: #0B1C2D;
            padding: 30px;
            text-align: center;
        }
        
        .email-footer p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 12px;
            margin: 0 0 10px;
        }
        
        .email-footer a {
            color: #F39C12;
            text-decoration: none;
        }
        
        .social-links {
            margin: 20px 0;
        }
        
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #F39C12;
        }
        
        /* Responsive */
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                padding: 20px 10px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .email-header {
                padding: 20px;
            }
            
            .order-table th,
            .order-table td {
                padding: 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
<div class="email-wrapper">
    <div class="email-content">
        <!-- Header -->
        <div class="email-header">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="email-logo">
                INK<span>MODE</span>
            </a>
            <p class="email-tagline">Ink Your Identity</p>
        </div>
        
        <!-- Body -->
        <div class="email-body">
