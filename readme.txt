=== Simple QR ===
Contributors: saiarlen
Donate link: https://www.saiarlen.com/
Tags: qr, qr code, qr generator, gutenberg, wifi qr
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate customizable QR codes for text, URLs, current page links, email, phone, SMS, and Wi-Fi via Gutenberg block or shortcode.

== Description ==

**Simple QR** is a fast, lightweight WordPress plugin for generating customizable QR codes anywhere on your site—using the native **Simple QR Gutenberg Block** or the flexible `[qrsimple]` **shortcode**.

Whether you're sharing a website link, guest Wi-Fi credentials, contact details, or a dynamic QR code for the page a visitor is currently reading, Simple QR makes it effortless with zero bloat.

### Key Features

* **Simple QR Gutenberg Block:** Insert and customize QR codes directly inside the Block Editor with live sidebar preview.
* **Interactive Shortcode Builder (`Tools → Simple QR`):** Build shortcodes visually with live QR preview, color pickers, one-click shortcode copy, and PNG download.
* **Auto Current Page URL (`current_url="1"`):** Drop `[qrsimple current_url="1"]` in any post, sidebar, or footer template to automatically generate a QR code for the active page.
* **Wi-Fi Network QR Codes:** Let visitors scan to join your Wi-Fi (`WPA`, `WEP`, or `nopass`) without typing long passwords.
* **All Essential QR Types:** Plain Text, Website URL, Current Page URL, Email (`mailto:`), Phone Call (`tel:`), and SMS (`smsto:`).
* **Full Visual Customization:** Control pixel size, foreground & background hex colors, quiet-zone border, error correction level (`L`, `M`, `Q`, `H`), alt/title text, and custom CSS classes.

### Shortcode Examples

* **Plain Text:** `[qrsimple]My text here[/qrsimple]`
* **Website URL:** `[qrsimple link="https://example.com" size="250"]`
* **Current Page URL:** `[qrsimple current_url="1" size="180"]`
* **Custom Colors & Border:** `[qrsimple color="1D4ED8" background="F8FAFC" border="2"]Hello[/qrsimple]`
* **Wi-Fi Network:** `[qrsimple wifi="MyOfficeWiFi" wifi_pass="secret123" wifi_auth="WPA"]`
* **Email / Phone / SMS:** `[qrsimple email="hello@example.com"]` · `[qrsimple tel="+1 234 567 8900"]` · `[qrsimple sms="+1 234 567 8900"]`
* **In PHP Templates:** `<?php echo do_shortcode('[qrsimple current_url="1" size="180"]'); ?>`

== Installation ==

= Automatic Installation =
1. Go to **Plugins → Add New** in your WordPress Admin.
2. Search for **Simple QR**.
3. Click **Install Now** and then **Activate**.

= Manual Installation =
1. Upload the `arlen-simple-qr` folder to `/wp-content/plugins/` (or upload the `.zip` via **Plugins → Add New → Upload Plugin**).
2. Activate the plugin through the **Plugins** menu.
3. Add the **Simple QR** block in the editor or open **Tools → Simple QR** to build shortcodes.

== Frequently Asked Questions ==

= Can I use Simple QR in the Gutenberg Block Editor? =
Yes! Search for the **Simple QR** block in the Block Editor and configure the QR type, content, colors, and size right in the sidebar.

= Can I use it with Elementor, WPBakery, or Classic Editor? =
Yes! Paste any `[qrsimple ...]` shortcode into a Shortcode widget, Text block, or Classic Editor.

= Does it support widgets and templates? =
Yes, widget shortcodes are supported, and you can call `do_shortcode()` directly in theme templates.

= How do I generate a QR code for the current page automatically? =
Use `[qrsimple current_url="1"]` or select **Current Page URL** in the Simple QR block.

== Screenshots ==
1. Interactive Shortcode Builder and Live Preview under Tools → Simple QR
2. Simple QR Gutenberg Block with live Block Editor preview and sidebar controls

== Changelog ==
= 1.1.0 =
* Added the **Simple QR** Gutenberg block (`arlen-simple-qr/qr-code`) with live Block Editor preview.
* Redesigned **Tools → Simple QR** with a native WordPress Admin UI, interactive shortcode builder, live preview, copy button, and PNG download.
* Added foreground color (`color`), **Current Page URL** (`current_url="1"`), and Wi-Fi network QR (`wifi`, `wifi_pass`, `wifi_auth`, `wifi_hidden`) support.
* Replaced retired Google Charts QR API with HTTPS QR Server API.
* Fixed bootstrap class instantiation typo (`AlmsAsqBootup`) and `[qrsimple text="..."]` attribute handling.
* Added proper output escaping, `load_plugin_textdomain()`, and verified compatibility with WordPress 7.1 and PHP 7.4–8.5.

= 1.0.0 =
11/11/2021 Initial release.

== Upgrade Notice ==
= 1.1.0 =
Major update: adds a Gutenberg block, redesigned interactive builder UI, Current Page URL, Wi-Fi & color QR support, replaces the retired Google Charts QR API, and adds WordPress 7.1 & PHP 8+ compatibility.
