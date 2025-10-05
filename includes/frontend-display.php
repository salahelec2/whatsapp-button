<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WBN_Frontend_Display
{

    public function __construct()
    {
        add_action('woocommerce_after_add_to_cart_button', array($this, 'display_whatsapp_button'));
        add_shortcode('whatsapp_button', array($this, 'whatsapp_button_shortcode'));
    }

    public function display_whatsapp_button()
    {
        $options = get_option('wbn_settings');

        // Check if button is enabled
        if (!isset($options['enabled']) || $options['enabled'] != '1') {
            return;
        }

        echo $this->generate_whatsapp_button();
    }

    public function whatsapp_button_shortcode($atts)
    {
        // Start output buffering to capture the button HTML
        ob_start();

        // Get the current product
        global $product;

        // If product is not available, try to get it from the current post
        if (!$product || !is_a($product, 'WC_Product')) {
            global $post;
            if ($post && $post->post_type === 'product') {
                $product = wc_get_product($post->ID);
            }
        }

        // If we still don't have a product, return empty
        if (!$product || !is_a($product, 'WC_Product')) {
            return ob_get_clean();
        }

        // Check if button is enabled
        $options = get_option('wbn_settings');
        if (!isset($options['enabled']) || $options['enabled'] != '1') {
            return ob_get_clean();
        }

        // Generate and output the button
        echo $this->generate_whatsapp_button();

        return ob_get_clean();
    }

    private function generate_whatsapp_button()
    {
        $options = get_option('wbn_settings');
        $phone_number = isset($options['phone_number']) ? $options['phone_number'] : '';

        // Debug: Check if we have settings
        if (empty($phone_number)) {
            error_log('WhatsApp Button: No phone number set');
            return '';
        }

        global $product;
        if (!$product) {
            error_log('WhatsApp Button: No product object available');
            return '';
        }

        // Rest of your existing code...
        $intro_message = isset($options['intro_message']) ? $options['intro_message'] : 'Bonjour! Je suis intéressé par:\n\n';
        $button_text = isset($options['button_text']) ? $options['button_text'] : 'Acheter via WhatsApp';

        $product_title = html_entity_decode(get_the_title());
        $product_url = get_permalink();
        $product_price = $product->get_price();

        // Convert \n to actual new lines
        $intro_message = str_replace('\n', "\n", $intro_message);

        // Build the message
        $message = $intro_message;
        $message .= "\n";
        $message .= "🛒 *" . $product_title . "*\n";
        $message .= "💵 *Prix:* " . $product_price . " " . get_woocommerce_currency_symbol() . "\n";
        $message .= "📎 *Lien:* " . $product_url . "\n\n";

        $encoded_message = urlencode($message);

        return '
        <a rel="nofollow" href="https://wa.me/' . esc_attr($phone_number) . '?text=' . $encoded_message . '" 
           target="_blank" 
           class="button whatsapp-product-btn">
           <span class="dashicons dashicons-whatsapp"></span> ' . esc_html($button_text) . '
        </a>';
    }
}

new WBN_Frontend_Display();
