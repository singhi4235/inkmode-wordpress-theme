# INKMODE WordPress Theme

A modern minimal luxury WordPress WooCommerce theme for the INKMODE streetwear brand.

## Theme Features

### Design
- Modern minimal luxury aesthetic
- Dark/light section contrast
- Apple-style typography (Inter font)
- Fully responsive design
- Mobile-first approach
- App-style mobile bottom navigation

### WooCommerce Integration
- Full WooCommerce support
- Custom product cards with wishlist
- Trust badges on product pages
- Size chart popup
- Free shipping progress bar
- COD availability logic (max ₹1,999)
- Custom order statuses
- Branded transactional emails

### Elementor Ready
- Full Elementor support
- Custom INKMODE widgets:
  - Hero Section Widget
  - Products Grid Widget
  - Drops Section Widget
- Page templates for Elementor

### Special Features
- **Discount Wheel Popup**: Animated spin-to-win wheel that generates WooCommerce coupons
- **Wishlist System**: Session-based wishlist functionality
- **Drops System**: Featured products as limited drops with "Sold Out - No Restock" messaging
- **Newsletter Integration**: Ready for email service integration

## Installation

1. Upload the `inkmode-theme` folder to `/wp-content/themes/`
2. Activate the theme in WordPress Admin → Appearance → Themes
3. Install required plugins:
   - WooCommerce
   - Elementor (recommended)

## Required Plugins

- **WooCommerce** (Required)
- **Elementor** (Recommended)
- **Elementor Pro** (Optional, for advanced features)

## Theme Setup

### 1. Configure WooCommerce
- Set currency to INR (₹)
- Enable Cash on Delivery payment
- Configure shipping zones and rates

### 2. Create Required Pages
- Shop (WooCommerce auto-creates)
- Cart (WooCommerce auto-creates)
- Checkout (WooCommerce auto-creates)
- My Account (WooCommerce auto-creates)
- Drops (use "Drops Page" template)
- Contact (use "Contact Page" template)
- Shipping Policy (use "Shipping Policy" template)
- Returns Policy (use "Returns Policy" template)
- Privacy Policy (use "Privacy Policy" template)
- Terms & Conditions (use "Terms and Conditions" template)

### 3. Set Up Menus
Navigate to Appearance → Menus and create:
- Primary Menu (header navigation)
- Mobile Menu (mobile navigation)
- Footer Menu (footer links)

### 4. Configure Theme Settings
Go to Appearance → Customize → INKMODE Settings:
- Hero section text
- Discount wheel settings
- Free shipping threshold
- COD limit
- Contact information
- Social media links

## Drops System

To mark a product as a "Drop":
1. Edit the product in WooCommerce
2. Check "Featured" in the Product Data panel
3. Featured products will appear in the Drops section

## Discount Wheel

The discount wheel appears after 5 seconds (configurable). Prizes:
- 5% OFF
- 10% OFF
- Free Shipping
- Better Luck Next Time

Coupons are automatically generated and tied to the user's email.

## Customization

### Colors (CSS Variables)
```css
--inkmode-black: #000000;
--inkmode-orange: #F39C12;
--inkmode-navy: #0B1C2D;
--inkmode-coffee: #4B3621;
--inkmode-white: #FFFFFF;
```

### Typography
The theme uses the Inter font family with these weights:
- 300 (Light)
- 400 (Regular)
- 500 (Medium)
- 600 (Semibold)
- 700 (Bold)

## File Structure

```
inkmode-theme/
├── assets/
│   ├── css/
│   │   └── custom.css
│   ├── js/
│   │   ├── main.js
│   │   ├── discount-wheel.js
│   │   └── woocommerce.js
│   ├── images/
│   └── fonts/
├── elementor-widgets/
│   ├── class-inkmode-hero-widget.php
│   ├── class-inkmode-products-widget.php
│   └── class-inkmode-drops-widget.php
├── inc/
│   ├── template-tags.php
│   ├── woocommerce.php
│   └── elementor.php
├── template-parts/
├── woocommerce/
│   └── emails/
│       ├── email-header.php
│       ├── email-footer.php
│       ├── customer-processing-order.php
│       ├── customer-completed-order.php
│       └── customer-on-hold-order.php
├── 404.php
├── archive-product.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── page-contact.php
├── page-drops.php
├── page-elementor-canvas.php
├── page-full-width.php
├── page-privacy-policy.php
├── page-returns-policy.php
├── page-shipping-policy.php
├── page-terms-conditions.php
├── page-wishlist.php
├── screenshot.png
├── single-product.php
├── style.css
└── README.md
```

## Placeholders

Replace these placeholders with your actual information:
- `[Your Business Address]`
- `[Business Name Placeholder]`
- `[Date Placeholder]`
- `support@inkmode.com`
- Social media URLs

## Future Integration

### Payment Gateway (Razorpay)
The theme includes placeholder hooks for Razorpay integration. When ready:
1. Install the official Razorpay WooCommerce plugin
2. Configure with your API keys

### Email Service
The newsletter system stores emails in WordPress options. To integrate with a real email service:
1. Hook into `inkmode_new_subscriber` action
2. Connect to Mailchimp, SendGrid, or your preferred service

## Support

For questions or customization requests:
- Email: support@inkmode.com

## License

GNU General Public License v2 or later

---

**INKMODE** - Ink Your Identity
