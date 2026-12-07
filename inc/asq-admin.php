<?php
defined('ABSPATH') || exit;
?>
<div class="wrap asq-admin-wrap">
    <div class="asq-header">
        <img class="asq-header__logo" src="<?php echo esc_url(plugins_url('../assets/simple-qr.png', __FILE__)); ?>" alt="<?php esc_attr_e('Simple QR', 'arlen-simple-qr'); ?>">
        <div>
            <h1 class="asq-header__title"><?php esc_html_e('Simple QR — Builder & Guide', 'arlen-simple-qr'); ?></h1>
            <p class="asq-header__subtitle"><?php esc_html_e('Generate QR codes with the Simple QR Gutenberg block or customize a [qrsimple] shortcode below.', 'arlen-simple-qr'); ?></p>
        </div>
    </div>

    <div class="asq-grid">
        <div class="asq-card">
            <h2><?php esc_html_e('Interactive Shortcode Builder', 'arlen-simple-qr'); ?></h2>

            <div class="asq-field-row">
                <label for="asq-mode"><?php esc_html_e('QR Content Type', 'arlen-simple-qr'); ?></label>
                <select id="asq-mode">
                    <option value="text"><?php esc_html_e('Plain Text', 'arlen-simple-qr'); ?></option>
                    <option value="link"><?php esc_html_e('Website URL', 'arlen-simple-qr'); ?></option>
                    <option value="current_url"><?php esc_html_e('Current Page URL (Dynamic)', 'arlen-simple-qr'); ?></option>
                    <option value="email"><?php esc_html_e('Email Address', 'arlen-simple-qr'); ?></option>
                    <option value="tel"><?php esc_html_e('Phone Number', 'arlen-simple-qr'); ?></option>
                    <option value="sms"><?php esc_html_e('SMS Message', 'arlen-simple-qr'); ?></option>
                    <option value="wifi"><?php esc_html_e('Wi-Fi Network', 'arlen-simple-qr'); ?></option>
                </select>
            </div>

            <div class="asq-field-row" data-asq-mode="text">
                <label for="asq-text"><?php esc_html_e('Text', 'arlen-simple-qr'); ?></label>
                <input type="text" id="asq-text" value="https://wordpress.org" placeholder="<?php esc_attr_e('Enter any text...', 'arlen-simple-qr'); ?>">
            </div>

            <div class="asq-field-row asq-hidden" data-asq-mode="link">
                <label for="asq-link"><?php esc_html_e('Website URL', 'arlen-simple-qr'); ?></label>
                <input type="url" id="asq-link" placeholder="https://example.com">
            </div>

            <div class="asq-field-row asq-hidden" data-asq-mode="email">
                <label for="asq-email"><?php esc_html_e('Email Address', 'arlen-simple-qr'); ?></label>
                <input type="email" id="asq-email" placeholder="hello@example.com">
            </div>

            <div class="asq-field-row asq-hidden" data-asq-mode="tel">
                <label for="asq-tel"><?php esc_html_e('Phone Number', 'arlen-simple-qr'); ?></label>
                <input type="text" id="asq-tel" placeholder="+1 234 567 8900">
            </div>

            <div class="asq-field-row asq-hidden" data-asq-mode="sms">
                <label for="asq-sms"><?php esc_html_e('SMS Number', 'arlen-simple-qr'); ?></label>
                <input type="text" id="asq-sms" placeholder="+1 234 567 8900">
            </div>

            <div class="asq-hidden" data-asq-mode="wifi">
                <div class="asq-field-row">
                    <label for="asq-wifi-ssid"><?php esc_html_e('Wi-Fi Network Name (SSID)', 'arlen-simple-qr'); ?></label>
                    <input type="text" id="asq-wifi-ssid" placeholder="MyOfficeWiFi">
                </div>
                <div class="asq-field-split">
                    <div class="asq-field-row">
                        <label for="asq-wifi-pass"><?php esc_html_e('Password', 'arlen-simple-qr'); ?></label>
                        <input type="text" id="asq-wifi-pass" placeholder="secret-password">
                    </div>
                    <div class="asq-field-row">
                        <label for="asq-wifi-auth"><?php esc_html_e('Security', 'arlen-simple-qr'); ?></label>
                        <select id="asq-wifi-auth">
                            <option value="WPA">WPA / WPA2 / WPA3</option>
                            <option value="WEP">WEP</option>
                            <option value="nopass"><?php esc_html_e('No Password', 'arlen-simple-qr'); ?></option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="asq-field-split">
                <div class="asq-field-row">
                    <label for="asq-size"><?php esc_html_e('Size (px)', 'arlen-simple-qr'); ?></label>
                    <input type="number" id="asq-size" value="180" min="10" max="1000" step="10">
                </div>
                <div class="asq-field-row">
                    <label for="asq-border"><?php esc_html_e('Quiet Zone / Border', 'arlen-simple-qr'); ?></label>
                    <input type="number" id="asq-border" value="1" min="0" max="50">
                </div>
            </div>

            <div class="asq-field-split">
                <div class="asq-field-row">
                    <label for="asq-fg-hex"><?php esc_html_e('Foreground Color', 'arlen-simple-qr'); ?></label>
                    <div class="asq-color-input">
                        <input type="color" id="asq-fg-picker" value="#000000" aria-label="<?php esc_attr_e('Foreground Color Picker', 'arlen-simple-qr'); ?>">
                        <input type="text" id="asq-fg-hex" value="000000" maxlength="6">
                    </div>
                </div>
                <div class="asq-field-row">
                    <label for="asq-bg-hex"><?php esc_html_e('Background Color', 'arlen-simple-qr'); ?></label>
                    <div class="asq-color-input">
                        <input type="color" id="asq-bg-picker" value="#FFFFFF" aria-label="<?php esc_attr_e('Background Color Picker', 'arlen-simple-qr'); ?>">
                        <input type="text" id="asq-bg-hex" value="FFFFFF" maxlength="6">
                    </div>
                </div>
            </div>

            <div class="asq-field-split">
                <div class="asq-field-row">
                    <label for="asq-level"><?php esc_html_e('Error Correction', 'arlen-simple-qr'); ?></label>
                    <select id="asq-level">
                        <option value="L">L (7%)</option>
                        <option value="M">M (15%)</option>
                        <option value="Q">Q (25%)</option>
                        <option value="H">H (30%)</option>
                    </select>
                </div>
                <div class="asq-field-row">
                    <label for="asq-class"><?php esc_html_e('CSS Class', 'arlen-simple-qr'); ?></label>
                    <input type="text" id="asq-class" value="qrsimple">
                </div>
            </div>

            <div class="asq-field-row">
                <label for="asq-title"><?php esc_html_e('Alt / Title Text (optional)', 'arlen-simple-qr'); ?></label>
                <input type="text" id="asq-title" placeholder="<?php esc_attr_e('Scan this QR code', 'arlen-simple-qr'); ?>">
            </div>
        </div>

        <div class="asq-card">
            <h2><?php esc_html_e('Live Preview & Shortcode', 'arlen-simple-qr'); ?></h2>

            <div class="asq-preview-box">
                <img id="asq-preview-img" src="" alt="<?php esc_attr_e('QR Code Preview', 'arlen-simple-qr'); ?>">
                <p id="asq-preview-empty" class="asq-preview-empty asq-hidden"><?php esc_html_e('Enter content on the left to preview your QR code.', 'arlen-simple-qr'); ?></p>
            </div>

            <label for="asq-shortcode-output" class="screen-reader-text"><?php esc_html_e('Generated Shortcode', 'arlen-simple-qr'); ?></label>
            <textarea id="asq-shortcode-output" class="asq-shortcode-output" rows="3" readonly></textarea>

            <div class="asq-actions">
                <button type="button" id="asq-copy-btn" class="button button-primary"><?php esc_html_e('Copy Shortcode', 'arlen-simple-qr'); ?></button>
                <button type="button" id="asq-download-btn" class="button"><?php esc_html_e('Download PNG', 'arlen-simple-qr'); ?></button>
                <span id="asq-copy-status" class="asq-copy-status asq-hidden"><?php esc_html_e('Copied!', 'arlen-simple-qr'); ?></span>
            </div>
        </div>
    </div>

    <div class="asq-card">
        <h2><?php esc_html_e('Shortcode Reference', 'arlen-simple-qr'); ?></h2>
        <table class="widefat striped asq-ref-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Shortcode Example', 'arlen-simple-qr'); ?></th>
                    <th><?php esc_html_e('Description', 'arlen-simple-qr'); ?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>[qrsimple]My Text[/qrsimple]</code></td>
                    <td><?php esc_html_e('Default QR code for plain text.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple current_url="1" size="180"]</code></td>
                    <td><?php esc_html_e('Automatically encodes the current page URL.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple link="https://example.com" size="250"]</code></td>
                    <td><?php esc_html_e('Website URL with custom size in pixels.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple color="1D4ED8" background="F8FAFC" border="2"]My Text[/qrsimple]</code></td>
                    <td><?php esc_html_e('Custom foreground/background hex colors and quiet-zone border.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple wifi="MyWiFi" wifi_pass="secret123" wifi_auth="WPA"]</code></td>
                    <td><?php esc_html_e('Wi-Fi network QR code (supports WPA, WEP, or nopass).', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple tel="+1 234 567 8900"]</code> / <code>[qrsimple sms="+1 234 567 8900"]</code></td>
                    <td><?php esc_html_e('Prompts the user to call or send an SMS.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>[qrsimple email="hello@example.com" level="H"]</code></td>
                    <td><?php esc_html_e('Email QR code with High (30%) error correction.', 'arlen-simple-qr'); ?></td>
                </tr>
                <tr>
                    <td><code>&lt;?php echo do_shortcode('[qrsimple]my-txt[/qrsimple]'); ?&gt;</code></td>
                    <td><?php esc_html_e('Use directly inside PHP theme templates.', 'arlen-simple-qr'); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
