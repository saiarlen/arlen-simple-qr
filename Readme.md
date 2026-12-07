# Simple QR

A lightweight, fast WordPress plugin to generate customizable QR codes via a **Gutenberg Block** or the `[qrsimple]` **shortcode**.

## Features

- **Simple QR Gutenberg Block** (`arlen-simple-qr/qr-code`) with live Block Editor preview and sidebar controls.
- **Interactive Shortcode Builder** under **Tools → Simple QR** with live QR preview, one-click shortcode copy, and PNG download.
- **Multiple QR Content Types:**
  - Plain Text (`[qrsimple]My Text[/qrsimple]`)
  - Website URL (`[qrsimple link="https://example.com"]`)
  - Current Page URL (`[qrsimple current_url="1"]`)
  - Email (`[qrsimple email="hello@example.com"]`)
  - Phone Call (`[qrsimple tel="+1 234 567 8900"]`)
  - SMS (`[qrsimple sms="+1 234 567 8900"]`)
  - Wi-Fi Network (`[qrsimple wifi="MyWiFi" wifi_pass="secret123" wifi_auth="WPA"]`)
- **Customization Options:** `size`, `color` (hex foreground), `background` (hex background), `border` (quiet zone), `level` (`L` / `M` / `Q` / `H`), `title`, and `class`.
- **WordPress 7.1 & PHP 7.4–8.5 Compatible.**

## Shortcode Reference

| Attribute | Default | Description |
| --- | --- | --- |
| `size` | `150` | QR image width & height in pixels (`10`–`1000`). |
| `color` | `000000` | 6-digit hex foreground color. |
| `background` | `FFFFFF` | 6-digit hex background color. |
| `border` | `1` | Quiet-zone margin (`0`–`50`). |
| `level` | `L` | Error correction level (`L`, `M`, `Q`, `H`). |
| `current_url` | `""` | Set to `1` to automatically encode the current page URL. |
| `link` / `email` / `tel` / `sms` | `""` | Dedicated content-type shortcuts. |
| `wifi` / `wifi_pass` / `wifi_auth` / `wifi_hidden` | `""` | Wi-Fi network QR payload (`WPA`, `WEP`, `nopass`). |
| `title` | Payload | Image `alt` and `title` attributes. |
| `class` | `qrsimple` | Custom CSS class on the `<img>` tag. |

### Template Usage

```php
<?php echo do_shortcode( '[qrsimple current_url="1" size="180"]' ); ?>
```

## Installation

1. Upload the `arlen-simple-qr` folder to `/wp-content/plugins/` (or install **Simple QR** from the WordPress Plugin Directory).
2. Activate the plugin in **Plugins → Installed Plugins**.
3. Use the **Simple QR** block in the Block Editor or open **Tools → Simple QR** to build shortcodes.

## Changelog

### 1.1.0
- Added the **Simple QR** Gutenberg block (`arlen-simple-qr/qr-code`) with live Block Editor preview.
- Redesigned **Tools → Simple QR** with a native WordPress Admin UI, interactive shortcode builder, live preview, copy button, and PNG download.
- Added foreground color (`color`), **Current Page URL** (`current_url="1"`), and Wi-Fi network QR (`wifi`, `wifi_pass`, `wifi_auth`, `wifi_hidden`) support.
- Replaced retired Google Charts QR API with HTTPS QR Server API.
- Fixed bootstrap class instantiation typo (`AlmsAsqBootup`) and `[qrsimple text="..."]` attribute handling.
- Added output escaping, `load_plugin_textdomain()`, and verified compatibility with WordPress 7.1 and PHP 7.4–8.5.

### 1.0.0
- Initial release.
