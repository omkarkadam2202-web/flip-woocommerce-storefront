# FLIP — WooCommerce Electronics Storefront & Custom Astra Child Theme

A full-featured e-commerce web application built on **WordPress** and **WooCommerce** for browsing and purchasing laptops and smartphones, backed by a custom **Astra Child Theme** with dynamic PHP hooks.

## Tech Stack
* **CMS & E-Commerce:** WordPress, WooCommerce, Elementor, Astra Parent Theme
* **Backend & Database:** PHP 8, WordPress Hooks (`add_action`), MySQL
* **Frontend:** HTML5, CSS3, Responsive Grid Layout, Variation Swatches

## Key Features
* **Custom Astra Child Theme (`astra-child`):** Safe theme inheritance (`style.css` + `functions.php`) that injects a dynamic 3-day **Fast Dispatch** delivery estimate on single product pages using the `woocommerce_single_product_summary` hook.
* **Variable Product Architecture:** Configured multi-attribute product variations (Storage, RAM, and Color swatches) with dynamic pricing (`₹`), unique SKUs, and automated inventory tracking.
* **Storefront Filtering & UI:** Custom Elementor homepage with hero CTA, trust badges, featured catalog shortcode, and sidebar price and attribute filters.
* **End-to-End Checkout Workflow:** Configured domestic shipping zones, promotional coupon logic (`FLIP10`), Cash on Delivery (COD) checkout, and order/stock management.

## Screenshots
| Homepage | Shop & Sidebar Filters |
| :---: | :---: |
| ![Homepage](screenshots/01-homepage.png.png) | ![Shop Filters](screenshots/02-shop-filters.png.png) |

| Variable Product & PHP Dispatch Hook | Admin Orders & Coupon Tracking |
| :---: | :---: |
| ![Product Swatches](screenshots/03-variable-product-swatches.png.png) | ![Orders](screenshots/04-checkout-and-orders.png.png) |
## Installation (Child Theme)
1. Download or clone this repository and zip the `astra-child` folder.
2. In WordPress Admin, go to **Appearance > Themes > Add New > Upload Theme** (requires the parent **Astra** theme and **WooCommerce** plugin).
3. Upload `astra-child.zip` and click **Activate**.
