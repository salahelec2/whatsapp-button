<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WBN_Admin_Settings
{

    public function __construct()
    {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
    }

    public function add_admin_menu()
    {
        add_menu_page(
            'WhatsApp Button Settings',
            'WhatsApp Button',
            'manage_options',
            'whatsapp-button',
            array($this, 'admin_page_html'),
            'dashicons-whatsapp',
            56
        );
    }


    public function register_settings()
    {
        register_setting('wbn_settings_group', 'wbn_settings');

        add_settings_section(
            'wbn_main_section',
            'WhatsApp Button Configuration',
            array($this, 'section_callback'),
            'whatsapp-button'
        );

        add_settings_field(
            'enabled',
            'Enable WhatsApp Button',
            array($this, 'enabled_field_callback'),
            'whatsapp-button',
            'wbn_main_section'
        );

        add_settings_field(
            'phone_number',
            'WhatsApp Number',
            array($this, 'phone_field_callback'),
            'whatsapp-button',
            'wbn_main_section'
        );

        add_settings_field(
            'intro_message',
            'Intro Message',
            array($this, 'intro_message_callback'),
            'whatsapp-button',
            'wbn_main_section'
        );

        add_settings_field(
            'button_text',
            'Button Text',
            array($this, 'button_text_callback'),
            'whatsapp-button',
            'wbn_main_section'
        );
    }

    public function section_callback()
    {
        echo '<p>Configure your WhatsApp purchase button settings below:</p>';
    }

    public function enabled_field_callback()
    {
        $options = get_option('wbn_settings');
        $enabled = isset($options['enabled']) ? $options['enabled'] : '1';
?>
        <input type="checkbox" name="wbn_settings[enabled]" value="1" <?php checked(1, $enabled, true); ?> />
        <label for="wbn_settings[enabled]">Show WhatsApp button on product pages</label>
    <?php
    }

    public function phone_field_callback()
    {
        $options = get_option('wbn_settings');
        $phone = isset($options['phone_number']) ? $options['phone_number'] : '';
    ?>
        <input type="text" name="wbn_settings[phone_number]" value="<?php echo esc_attr($phone); ?>" class="regular-text" />
        <p class="description">Enter your WhatsApp number with country code (e.g., +212-xx-xx-xx-xx)</p>
    <?php
    }

    public function intro_message_callback()
    {
        $options = get_option('wbn_settings');
        $message = isset($options['intro_message']) ? $options['intro_message'] : 'Bonjour! Je suis intéressé par:';
    ?>
        <textarea name="wbn_settings[intro_message]" rows="3" cols="50" class="large-text"><?php echo esc_textarea($message); ?></textarea>
        <p class="description">Customize the intro message.</p>
    <?php
    }

    public function button_text_callback()
    {
        $options = get_option('wbn_settings');
        $text = isset($options['button_text']) ? $options['button_text'] : 'Acheter via WhatsApp';
    ?>
        <input type="text" name="wbn_settings[button_text]" value="<?php echo esc_attr($text); ?>" class="regular-text" />
        <p class="description">Text to display on the button</p>
    <?php
    }

    public function admin_page_html()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
    ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields('wbn_settings_group');
                do_settings_sections('whatsapp-button');
                submit_button('Save Settings');
                ?>
            </form>

            <div style="margin-top: 30px; padding: 20px; background: #f9f9f9; border-left: 4px solid #0073aa;">
                <h3>Shortcode Usage</h3>
                <p>You can also display the WhatsApp button anywhere using this shortcode:</p>
                <code>[whatsapp_button]</code>
            </div>
        </div>
<?php
    }
}

new WBN_Admin_Settings();
