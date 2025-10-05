<?php

/**
 * Plugin Name: WhatsApp Button
 * Description: Add a customizable WhatsApp button to WooCommerce product pages
 * Version: 1.0 
 * Author: intelliweb.dev
 * Text Domain: whatsapp-button
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Check if WooCommerce is active
if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    return;
}

// Define plugin constants
define('WBN_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WBN_PLUGIN_PATH', plugin_dir_path(__FILE__));

// Include admin settings
require_once WBN_PLUGIN_PATH . 'includes/admin-settings.php';
require_once WBN_PLUGIN_PATH . 'includes/frontend-display.php';

// Initialize the plugin
class WhatsAppButton
{

    public function __construct()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
    }

    public function enqueue_styles()
    {
        if (is_product()) {
            wp_enqueue_style(
                'whatsapp-button-style',
                WBN_PLUGIN_URL . 'assets/css/style.css',
                array(),
                '1.0'
            );
        }
    }
}

new WhatsAppButton();
