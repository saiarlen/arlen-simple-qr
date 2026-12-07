(function () {
    'use strict';

    var modeEl = document.getElementById('asq-mode');
    if (!modeEl) {
        return;
    }

    var textEl = document.getElementById('asq-text');
    var linkEl = document.getElementById('asq-link');
    var emailEl = document.getElementById('asq-email');
    var telEl = document.getElementById('asq-tel');
    var smsEl = document.getElementById('asq-sms');
    var wifiSsidEl = document.getElementById('asq-wifi-ssid');
    var wifiPassEl = document.getElementById('asq-wifi-pass');
    var wifiAuthEl = document.getElementById('asq-wifi-auth');

    var sizeEl = document.getElementById('asq-size');
    var borderEl = document.getElementById('asq-border');
    var levelEl = document.getElementById('asq-level');
    var fgPickerEl = document.getElementById('asq-fg-picker');
    var fgHexEl = document.getElementById('asq-fg-hex');
    var bgPickerEl = document.getElementById('asq-bg-picker');
    var bgHexEl = document.getElementById('asq-bg-hex');
    var titleEl = document.getElementById('asq-title');
    var classEl = document.getElementById('asq-class');

    var previewImg = document.getElementById('asq-preview-img');
    var previewEmpty = document.getElementById('asq-preview-empty');
    var shortcodeOut = document.getElementById('asq-shortcode-output');
    var copyBtn = document.getElementById('asq-copy-btn');
    var copyStatus = document.getElementById('asq-copy-status');
    var downloadBtn = document.getElementById('asq-download-btn');

    var modeGroups = document.querySelectorAll('[data-asq-mode]');

    function normalizeHex(val, fallback) {
        var clean = String(val || '').replace(/^#/, '').trim();
        return /^[0-9a-fA-F]{6}$/.test(clean) ? clean.toUpperCase() : fallback;
    }

    function escapeAttr(val) {
        return String(val || '').replace(/"/g, '&quot;');
    }

    function toggleModeFields() {
        var mode = modeEl.value;
        modeGroups.forEach(function (group) {
            if (group.getAttribute('data-asq-mode') === mode) {
                group.classList.remove('asq-hidden');
            } else {
                group.classList.add('asq-hidden');
            }
        });
    }

    function escapeWifi(val) {
        return String(val || '').replace(/([\\;,:"])/g, '\\$1');
    }

    function buildPayloadAndShortcode() {
        var mode = modeEl.value;
        var payload = '';
        var attrs = [];

        var size = Math.max(10, Math.min(1000, parseInt(sizeEl.value || '180', 10) || 180));
        var border = Math.max(0, Math.min(50, parseInt(borderEl.value || '1', 10) || 0));
        var level = levelEl.value || 'L';
        var fg = normalizeHex(fgHexEl.value, '000000');
        var bg = normalizeHex(bgHexEl.value, 'FFFFFF');
        var title = titleEl.value.trim();
        var cssClass = classEl.value.trim();

        if (size !== 150) attrs.push('size="' + size + '"');
        if (fg !== '000000') attrs.push('color="' + fg + '"');
        if (bg !== 'FFFFFF') attrs.push('background="' + bg + '"');
        if (border !== 1) attrs.push('border="' + border + '"');
        if (level !== 'L') attrs.push('level="' + level + '"');
        if (title) attrs.push('title="' + escapeAttr(title) + '"');
        if (cssClass && cssClass !== 'qrsimple') attrs.push('class="' + escapeAttr(cssClass) + '"');

        if (mode === 'text') {
            payload = textEl.value.trim();
        } else if (mode === 'current_url') {
            payload = window.location ? window.location.href : 'https://wordpress.org';
            attrs.unshift('current_url="1"');
        } else if (mode === 'link') {
            var rawLink = linkEl.value.trim();
            if (rawLink) {
                payload = /^https?:\/\//i.test(rawLink) ? rawLink : 'https://' + rawLink;
                attrs.unshift('link="' + escapeAttr(rawLink) + '"');
            }
        } else if (mode === 'email') {
            var rawEmail = emailEl.value.trim();
            if (rawEmail) {
                payload = /^mailto:/i.test(rawEmail) ? rawEmail : 'mailto:' + rawEmail;
                attrs.unshift('email="' + escapeAttr(rawEmail) + '"');
            }
        } else if (mode === 'tel') {
            var rawTel = telEl.value.trim();
            if (rawTel) {
                payload = 'tel:' + rawTel;
                attrs.unshift('tel="' + escapeAttr(rawTel) + '"');
            }
        } else if (mode === 'sms') {
            var rawSms = smsEl.value.trim();
            if (rawSms) {
                payload = /^smsto:/i.test(rawSms) ? rawSms : 'smsto:' + rawSms;
                attrs.unshift('sms="' + escapeAttr(rawSms) + '"');
            }
        } else if (mode === 'wifi') {
            var ssid = wifiSsidEl.value.trim();
            var pass = wifiPassEl.value;
            var auth = wifiAuthEl.value || 'WPA';
            if (ssid) {
                payload = 'WIFI:T:' + auth + ';S:' + escapeWifi(ssid) + ';P:' + (auth === 'nopass' ? '' : escapeWifi(pass)) + ';H:false;;';
                attrs.unshift('wifi_auth="' + auth + '"');
                if (auth !== 'nopass' && pass) {
                    attrs.unshift('wifi_pass="' + escapeAttr(pass) + '"');
                }
                attrs.unshift('wifi="' + escapeAttr(ssid) + '"');
            }
        }

        var shortcode = '';
        if (mode === 'text') {
            var attrStr = attrs.length ? ' ' + attrs.join(' ') : '';
            shortcode = '[qrsimple' + attrStr + ']' + (payload || 'My Text') + '[/qrsimple]';
        } else {
            var otherAttrStr = attrs.length ? ' ' + attrs.join(' ') : '';
            shortcode = '[qrsimple' + otherAttrStr + ']';
        }

        shortcodeOut.value = shortcode;

        if (!payload) {
            previewImg.classList.add('asq-hidden');
            previewEmpty.classList.remove('asq-hidden');
            downloadBtn.disabled = true;
            return;
        }

        var qrUrl =
            'https://api.qrserver.com/v1/create-qr-code/?size=' +
            encodeURIComponent(size + 'x' + size) +
            '&data=' + encodeURIComponent(payload) +
            '&color=' + encodeURIComponent(fg) +
            '&bgcolor=' + encodeURIComponent(bg) +
            '&ecc=' + encodeURIComponent(level) +
            '&margin=' + encodeURIComponent(String(border));

        previewImg.src = qrUrl;
        previewImg.alt = title || payload;
        previewImg.classList.remove('asq-hidden');
        previewEmpty.classList.add('asq-hidden');
        downloadBtn.disabled = false;
        downloadBtn.setAttribute('data-qr-url', qrUrl);
    }

    fgPickerEl.addEventListener('input', function () {
        fgHexEl.value = fgPickerEl.value.replace('#', '').toUpperCase();
        buildPayloadAndShortcode();
    });

    fgHexEl.addEventListener('input', function () {
        var hex = normalizeHex(fgHexEl.value, '');
        if (hex) {
            fgPickerEl.value = '#' + hex;
        }
        buildPayloadAndShortcode();
    });

    bgPickerEl.addEventListener('input', function () {
        bgHexEl.value = bgPickerEl.value.replace('#', '').toUpperCase();
        buildPayloadAndShortcode();
    });

    bgHexEl.addEventListener('input', function () {
        var hex = normalizeHex(bgHexEl.value, '');
        if (hex) {
            bgPickerEl.value = '#' + hex;
        }
        buildPayloadAndShortcode();
    });

    modeEl.addEventListener('change', function () {
        toggleModeFields();
        buildPayloadAndShortcode();
    });

    [textEl, linkEl, emailEl, telEl, smsEl, wifiSsidEl, wifiPassEl, wifiAuthEl, sizeEl, borderEl, levelEl, titleEl, classEl].forEach(function (el) {
        if (el) {
            el.addEventListener('input', buildPayloadAndShortcode);
            el.addEventListener('change', buildPayloadAndShortcode);
        }
    });

    copyBtn.addEventListener('click', function () {
        var val = shortcodeOut.value;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(val).then(function () {
                copyStatus.classList.remove('asq-hidden');
                setTimeout(function () {
                    copyStatus.classList.add('asq-hidden');
                }, 2000);
            });
        } else {
            shortcodeOut.select();
            document.execCommand('copy');
            copyStatus.classList.remove('asq-hidden');
            setTimeout(function () {
                copyStatus.classList.add('asq-hidden');
            }, 2000);
        }
    });

    downloadBtn.addEventListener('click', function () {
        var url = downloadBtn.getAttribute('data-qr-url');
        if (!url) return;
        fetch(url)
            .then(function (resp) { return resp.blob(); })
            .then(function (blob) {
                var objUrl = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = objUrl;
                a.download = 'simple-qr.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(objUrl);
            })
            .catch(function () {
                window.open(url, '_blank', 'noopener');
            });
    });

    toggleModeFields();
    buildPayloadAndShortcode();
})();
