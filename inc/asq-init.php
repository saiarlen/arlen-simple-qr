<?php
/**
 * @package AlmsPlugin
 * All plugin bootup functions
 */

defined('ABSPATH') || exit;

define('ASQ_VERSION', '1.1.0');
define('ASQ_SHORTCODE', 'qrsimple');

/**
 * Initial Class
 */
class AlmsAsqBootup
{
    /**
     * Init hooks
     */
    public function __construct()
    {
        add_action('init', array($this, 'asqInitialize'));
        add_action('admin_menu', array($this, 'asqAdminPage'));
        add_action('admin_enqueue_scripts', array($this, 'asqAdminAssets'));
    }

    /**
     * Initialize shortcode, widget filter, and Gutenberg block
     */
    public function asqInitialize()
    {
        load_plugin_textdomain('arlen-simple-qr', false, dirname(plugin_basename(dirname(__FILE__))) . '/languages');
        add_shortcode(ASQ_SHORTCODE, array($this, 'asqShortcodeGen'));

        if (has_filter('widget_text', 'do_shortcode') === false) {
            add_filter('widget_text', 'do_shortcode');
        }

        if (function_exists('register_block_type')) {
            wp_register_script(
                'asq-block-editor',
                plugins_url('../assets/asq-block.js', __FILE__),
                array('wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n'),
                ASQ_VERSION,
                true
            );

            register_block_type(
                'arlen-simple-qr/qr-code',
                array(
                    'api_version'     => 2,
                    'editor_script'   => 'asq-block-editor',
                    'render_callback' => array($this, 'asqRenderBlock'),
                    'attributes'      => array(
                        'mode'       => array('type' => 'string', 'default' => 'text'),
                        'text'       => array('type' => 'string', 'default' => 'https://wordpress.org'),
                        'link'       => array('type' => 'string', 'default' => ''),
                        'email'      => array('type' => 'string', 'default' => ''),
                        'tel'        => array('type' => 'string', 'default' => ''),
                        'sms'        => array('type' => 'string', 'default' => ''),
                        'wifi'       => array('type' => 'string', 'default' => ''),
                        'wifi_pass'  => array('type' => 'string', 'default' => ''),
                        'wifi_auth'  => array('type' => 'string', 'default' => 'WPA'),
                        'size'       => array('type' => 'number', 'default' => 180),
                        'color'      => array('type' => 'string', 'default' => '000000'),
                        'background' => array('type' => 'string', 'default' => 'FFFFFF'),
                        'border'     => array('type' => 'number', 'default' => 1),
                        'level'      => array('type' => 'string', 'default' => 'L'),
                        'title'      => array('type' => 'string', 'default' => ''),
                        'class'      => array('type' => 'string', 'default' => 'qrsimple'),
                    ),
                )
            );
        }
    }

    /**
     * Render callback for the Gutenberg block
     *
     * @param array $attributes Block attributes.
     * @return string
     */
    public function asqRenderBlock($attributes)
    {
        $mode = isset($attributes['mode']) ? $attributes['mode'] : 'text';
        $atts = array(
            'size'       => isset($attributes['size']) ? $attributes['size'] : 180,
            'color'      => isset($attributes['color']) ? $attributes['color'] : '000000',
            'background' => isset($attributes['background']) ? $attributes['background'] : 'FFFFFF',
            'border'     => isset($attributes['border']) ? $attributes['border'] : 1,
            'level'      => isset($attributes['level']) ? $attributes['level'] : 'L',
            'title'      => isset($attributes['title']) ? $attributes['title'] : '',
            'class'      => isset($attributes['class']) ? $attributes['class'] : 'qrsimple',
        );

        switch ($mode) {
            case 'current_url':
                $atts['current_url'] = '1';
                break;
            case 'link':
                $atts['link'] = isset($attributes['link']) ? $attributes['link'] : '';
                break;
            case 'email':
                $atts['email'] = isset($attributes['email']) ? $attributes['email'] : '';
                break;
            case 'tel':
                $atts['tel'] = isset($attributes['tel']) ? $attributes['tel'] : '';
                break;
            case 'sms':
                $atts['sms'] = isset($attributes['sms']) ? $attributes['sms'] : '';
                break;
            case 'wifi':
                $atts['wifi']      = isset($attributes['wifi']) ? $attributes['wifi'] : '';
                $atts['wifi_pass'] = isset($attributes['wifi_pass']) ? $attributes['wifi_pass'] : '';
                $atts['wifi_auth'] = isset($attributes['wifi_auth']) ? $attributes['wifi_auth'] : 'WPA';
                break;
            default:
                $atts['text'] = isset($attributes['text']) ? $attributes['text'] : '';
                break;
        }

        return $this->asqShortcodeGen($atts);
    }

    /**
     * Normalize 6-digit hex color string.
     *
     * @param string $hex     Raw hex color.
     * @param string $default Fallback 6-digit hex.
     * @return string
     */
    private function normalizeHexColor($hex, $default)
    {
        $clean = ltrim(trim((string) $hex), '#');
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $clean)) {
            return $default;
        }
        return strtoupper($clean);
    }

    /**
     * Escape special characters for Wi-Fi QR payload fields.
     *
     * @param string $value Raw field value.
     * @return string
     */
    private function escapeWifiField($value)
    {
        return str_replace(
            array('\\', ';', ',', ':', '"'),
            array('\\\\', '\;', '\,', '\:', '\"'),
            (string) $value
        );
    }

    /**
     * Shortcode generation function.
     *
     * @param array       $atts    Shortcode attributes.
     * @param string|null $content Enclosed shortcode content.
     * @return string
     */
    public function asqShortcodeGen($atts, $content = null)
    {
        $atts = shortcode_atts(
            array(
                'size'        => '150',
                'text'        => '',
                'current_url' => '',
                'tel'         => '',
                'sms'         => '',
                'email'       => '',
                'link'        => '',
                'wifi'        => '',
                'wifi_pass'   => '',
                'wifi_auth'   => 'WPA',
                'wifi_hidden' => 'false',
                'title'       => '',
                'color'       => '000000',
                'background'  => 'FFFFFF',
                'border'      => 1,
                'class'       => 'qrsimple',
                'level'       => 'l',
            ),
            $atts,
            ASQ_SHORTCODE
        );

        if (!empty($content)) {
            $atts['text'] = $content;
        }

        if (filter_var($atts['current_url'], FILTER_VALIDATE_BOOLEAN)) {
            $current = '';
            if (is_singular()) {
                $current = get_permalink();
            }
            if (empty($current)) {
                global $wp;
                if (isset($wp) && isset($wp->request)) {
                    $current = home_url(add_query_arg(array(), $wp->request));
                } else {
                    $current = home_url('/');
                }
            }
            $atts['text'] = $current;
        }

        if (!empty($atts['tel'])) {
            $atts['text'] = 'tel:' . $atts['tel'];
        }

        if (!empty($atts['link'])) {
            $lower_link = strtolower($atts['link']);
            if (substr($lower_link, 0, 7) !== 'http://' && substr($lower_link, 0, 8) !== 'https://') {
                $atts['text'] = 'https://' . $atts['link'];
            } else {
                $atts['text'] = $atts['link'];
            }
        }

        if (!empty($atts['email'])) {
            if (substr(strtolower($atts['email']), 0, 7) !== 'mailto:') {
                $atts['text'] = 'mailto:' . $atts['email'];
            } else {
                $atts['text'] = $atts['email'];
            }
        }

        if (!empty($atts['sms'])) {
            if (substr(strtolower($atts['sms']), 0, 6) !== 'smsto:') {
                $atts['text'] = 'smsto:' . $atts['sms'];
            } else {
                $atts['text'] = $atts['sms'];
            }
        }

        if (!empty($atts['wifi'])) {
            $auth_upper = strtoupper(trim((string) $atts['wifi_auth']));
            if (!in_array($auth_upper, array('WPA', 'WEP', 'NOPASS'), true)) {
                $auth_upper = 'WPA';
            }
            if ($auth_upper === 'NOPASS') {
                $auth_upper = 'nopass';
            }
            $hidden       = filter_var($atts['wifi_hidden'], FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
            $ssid_escaped = $this->escapeWifiField($atts['wifi']);
            $pass_escaped = ($auth_upper === 'nopass') ? '' : $this->escapeWifiField($atts['wifi_pass']);
            $atts['text'] = 'WIFI:T:' . $auth_upper . ';S:' . $ssid_escaped . ';P:' . $pass_escaped . ';H:' . $hidden . ';;';
        }

        if (empty($atts['text'])) {
            return '';
        }

        $atts['color']      = $this->normalizeHexColor($atts['color'], '000000');
        $atts['background'] = $this->normalizeHexColor($atts['background'], 'FFFFFF');
        $atts['class']      = sanitize_html_class($atts['class'], 'qrsimple');
        $atts['size']       = max(10, min(1000, (int) $atts['size']));
        $atts['border']     = max(0, min(50, (int) $atts['border']));

        switch (strtolower((string) $atts['level'])) {
            case 'm':
                $atts['level'] = 'M';
                break;
            case 'q':
                $atts['level'] = 'Q';
                break;
            case 'h':
                $atts['level'] = 'H';
                break;
            default:
                $atts['level'] = 'L';
                break;
        }

        if (empty($atts['title'])) {
            $atts['title'] = $atts['text'];
        }

        $encoded_text = rawurlencode((string) $atts['text']);
        if (strlen($encoded_text) > 4000) {
            return esc_html__('Error: Text length exceeded! The maximum length of QR coded text is 4000 characters', 'arlen-simple-qr');
        }

        $qr_url = add_query_arg(
            array(
                'size'    => $atts['size'] . 'x' . $atts['size'],
                'data'    => (string) $atts['text'],
                'color'   => $atts['color'],
                'bgcolor' => $atts['background'],
                'ecc'     => $atts['level'],
                'margin'  => $atts['border'],
            ),
            'https://api.qrserver.com/v1/create-qr-code/'
        );

        return '<img class="' . esc_attr($atts['class']) . '" src="' . esc_url($qr_url) . '" width="' . esc_attr((string) $atts['size']) . '" height="' . esc_attr((string) $atts['size']) . '" alt="' . esc_attr($atts['title']) . '" title="' . esc_attr($atts['title']) . '" loading="lazy" />';
    }

    /**
     * Add admin submenu under Tools
     */
    public function asqAdminPage()
    {
        add_submenu_page(
            'tools.php',
            __('Simple QR', 'arlen-simple-qr'),
            __('Simple QR', 'arlen-simple-qr'),
            'manage_options',
            'simple-qr',
            array($this, 'asqAdminPageLink')
        );
    }

    /**
     * Enqueue admin styles and scripts only on the Simple QR tools page
     *
     * @param string $hook Current admin page hook.
     */
    public function asqAdminAssets($hook = '')
    {
        if ($hook !== 'tools_page_simple-qr') {
            return;
        }

        wp_enqueue_style(
            'asq-admin-style',
            plugins_url('../assets/asq-admin.css', __FILE__),
            array(),
            ASQ_VERSION
        );

        wp_enqueue_script(
            'asq-admin-script',
            plugins_url('../assets/asq-admin.js', __FILE__),
            array(),
            ASQ_VERSION,
            true
        );
    }

    /**
     * Render admin page
     */
    public function asqAdminPageLink()
    {
        if (!current_user_can('manage_options')) {
            return;
        }
        require_once plugin_dir_path(__FILE__) . 'asq-admin.php';
    }
}
