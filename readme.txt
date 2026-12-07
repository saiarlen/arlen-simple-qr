=== Simple QR ===
Contributors: saiarlen
Donate link: https://www.saiarlen.com/
Tags: qr, qr code, qr generator, gutenberg, wifi qr, tools
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Now you can generate QR codes for any text, mobile, email and many more with ease.

== Description ==
Simple QR is a lightweight, fast WordPress plugin to generate customizable QR codes via a **Gutenberg Block** or the `[qrsimple]` **shortcode**.

**Features:**
* **Simple QR Gutenberg Block** with live sidebar preview in the Block Editor.
* **Interactive Shortcode Builder** under **Tools → Simple QR** with live preview, one-click shortcode copy, and PNG download.
* **Multiple QR Types:** Plain Text, Website URL, **Current Page URL (`current_url="1"`)**, Email, Phone Call, SMS, and **Wi-Fi Network** (`WPA`/`WEP`/`nopass`).
* **Full Customization:** Size, foreground & background hex colors, quiet-zone border, error correction level (`L`/`M`/`Q`/`H`), alt/title text, and custom CSS class.

Basic shortcode usage:
`[qrsimple]My text here[/qrsimple]`

**Open `Tools → Simple QR` in WordPress Admin for the interactive builder and full reference.**


== Installation ==
Automatic Plugin Installation 

Navigate to Plugins > Add New.
Use the search form in the top-right to search by keyword, author or tag.
On the search results that appear, click a plugin’s title to read more about it. This page may contain installation notes, plugin documentation or other useful information.
Click the Install Now button to install the plugin.
Click Activate to activate the plugin.
Top ↑

Manual Upload via WordPress Admin 

Navigate to Plugins > Add New.
Click the Upload Plugin button at the top of the screen.
Select the zip file from your local filesystem.
Click the Install Now button.
When the installation is complete, you’ll see “Plugin installed successfully.” Click the Activate Plugin button at the bottom of the page.


== Frequently Asked Questions ==
Q. Can We use this plugin in any page builder?
A. Yes! you can

Q. Is widgets support this shortcode?
A. Yes! supports

== Screenshots ==
1. Sample QR
2. Plugin option page


== Changelog ==
= 1.1.0 =
* Added the **Simple QR** Gutenberg block (`arlen-simple-qr/qr-code`) with live Block Editor preview.
* Redesigned **Tools → Simple QR** with a native WordPress Admin UI, interactive shortcode builder, live preview, copy button, and PNG download.
* Added foreground color (`color`), **Current Page URL** (`current_url="1"`), and Wi-Fi network QR (`wifi`, `wifi_pass`, `wifi_auth`, `wifi_hidden`) support.
* Replaced retired Google Charts QR API with HTTPS QR Server API.
* Fixed bootstrap class instantiation typo (`AlmsAsqBootup`) and `[qrsimple text="..."]` attribute handling.
* Added proper output escaping and verified compatibility with WordPress 7.1 and PHP 7.4–8.5.

= 1.0.0 =
11/11/2021 Initial release.

== Upgrade Notice ==
= 1.1.0 =
Major update: adds a Gutenberg block, redesigned interactive builder UI, Wi-Fi & color QR support, replaces the retired Google Charts QR API, and adds WordPress 7.1 & PHP 8+ compatibility.