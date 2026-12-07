( function ( blocks, element, blockEditor, components, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var TextControl = components.TextControl;
	var SelectControl = components.SelectControl;
	var RangeControl = components.RangeControl;

	function normalizeHex( hex, fallback ) {
		var clean = String( hex || '' ).replace( /^#/, '' ).trim();
		return /^[0-9a-fA-F]{6}$/.test( clean ) ? clean.toUpperCase() : fallback;
	}

	function escapeWifi( val ) {
		return String( val || '' ).replace( /([\\;,:"])/g, '\\$1' );
	}

	function buildPayload( attrs ) {
		switch ( attrs.mode ) {
			case 'current_url':
				return window.location ? window.location.href : 'https://wordpress.org';
			case 'link':
				if ( ! attrs.link ) return '';
				return /^https?:\/\//i.test( attrs.link ) ? attrs.link : 'https://' + attrs.link;
			case 'email':
				if ( ! attrs.email ) return '';
				return /^mailto:/i.test( attrs.email ) ? attrs.email : 'mailto:' + attrs.email;
			case 'tel':
				return attrs.tel ? 'tel:' + attrs.tel : '';
			case 'sms':
				if ( ! attrs.sms ) return '';
				return /^smsto:/i.test( attrs.sms ) ? attrs.sms : 'smsto:' + attrs.sms;
			case 'wifi':
				if ( ! attrs.wifi ) return '';
				var auth = attrs.wifi_auth || 'WPA';
				var pass = auth === 'nopass' ? '' : escapeWifi( attrs.wifi_pass || '' );
				return 'WIFI:T:' + auth + ';S:' + escapeWifi( attrs.wifi ) + ';P:' + pass + ';H:false;;';
			default:
				return attrs.text || '';
		}
	}

	blocks.registerBlockType( 'arlen-simple-qr/qr-code', {
		title: __( 'Simple QR', 'arlen-simple-qr' ),
		description: __( 'Generate a customizable QR code for text, URLs, email, phone, SMS, or Wi-Fi.', 'arlen-simple-qr' ),
		icon: 'tickets-alt',
		category: 'widgets',
		keywords: [ 'qr', 'qrcode', 'barcode', 'wifi' ],

		edit: function ( props ) {
			var attrs = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'asq-block-preview' } );

			var payload = buildPayload( attrs );
			var size = Math.max( 60, Math.min( 600, parseInt( attrs.size || 180, 10 ) ) );
			var fg = normalizeHex( attrs.color, '000000' );
			var bg = normalizeHex( attrs.background, 'FFFFFF' );
			var border = Math.max( 0, Math.min( 20, parseInt( attrs.border || 1, 10 ) ) );
			var level = attrs.level || 'L';

			var qrUrl = payload
				? 'https://api.qrserver.com/v1/create-qr-code/?size=' +
				  encodeURIComponent( size + 'x' + size ) +
				  '&data=' + encodeURIComponent( payload ) +
				  '&color=' + encodeURIComponent( fg ) +
				  '&bgcolor=' + encodeURIComponent( bg ) +
				  '&ecc=' + encodeURIComponent( level ) +
				  '&margin=' + encodeURIComponent( String( border ) )
				: '';

			var modeControls = [];
			if ( attrs.mode === 'text' ) {
				modeControls.push(
					el( TextControl, {
						key: 'text',
						label: __( 'Text', 'arlen-simple-qr' ),
						value: attrs.text,
						onChange: function ( val ) { setAttributes( { text: val } ); },
					} )
				);
			} else if ( attrs.mode === 'link' ) {
				modeControls.push(
					el( TextControl, {
						key: 'link',
						label: __( 'URL', 'arlen-simple-qr' ),
						value: attrs.link,
						placeholder: 'https://example.com',
						onChange: function ( val ) { setAttributes( { link: val } ); },
					} )
				);
			} else if ( attrs.mode === 'email' ) {
				modeControls.push(
					el( TextControl, {
						key: 'email',
						label: __( 'Email Address', 'arlen-simple-qr' ),
						value: attrs.email,
						placeholder: 'hello@example.com',
						onChange: function ( val ) { setAttributes( { email: val } ); },
					} )
				);
			} else if ( attrs.mode === 'tel' ) {
				modeControls.push(
					el( TextControl, {
						key: 'tel',
						label: __( 'Phone Number', 'arlen-simple-qr' ),
						value: attrs.tel,
						placeholder: '+1 234 567 8900',
						onChange: function ( val ) { setAttributes( { tel: val } ); },
					} )
				);
			} else if ( attrs.mode === 'sms' ) {
				modeControls.push(
					el( TextControl, {
						key: 'sms',
						label: __( 'SMS Number', 'arlen-simple-qr' ),
						value: attrs.sms,
						placeholder: '+1 234 567 8900',
						onChange: function ( val ) { setAttributes( { sms: val } ); },
					} )
				);
			} else if ( attrs.mode === 'wifi' ) {
				modeControls.push(
					el( TextControl, {
						key: 'wifi',
						label: __( 'Wi-Fi Network Name (SSID)', 'arlen-simple-qr' ),
						value: attrs.wifi,
						onChange: function ( val ) { setAttributes( { wifi: val } ); },
					} ),
					el( TextControl, {
						key: 'wifi_pass',
						label: __( 'Wi-Fi Password', 'arlen-simple-qr' ),
						value: attrs.wifi_pass,
						onChange: function ( val ) { setAttributes( { wifi_pass: val } ); },
					} ),
					el( SelectControl, {
						key: 'wifi_auth',
						label: __( 'Security Type', 'arlen-simple-qr' ),
						value: attrs.wifi_auth,
						options: [
							{ label: 'WPA / WPA2 / WPA3', value: 'WPA' },
							{ label: 'WEP', value: 'WEP' },
							{ label: 'No Password', value: 'nopass' },
						],
						onChange: function ( val ) { setAttributes( { wifi_auth: val } ); },
					} )
				);
			}

			return el(
				element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'QR Content', 'arlen-simple-qr' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'QR Type', 'arlen-simple-qr' ),
							value: attrs.mode,
							options: [
								{ label: __( 'Text', 'arlen-simple-qr' ), value: 'text' },
								{ label: __( 'Website URL', 'arlen-simple-qr' ), value: 'link' },
								{ label: __( 'Current Page URL', 'arlen-simple-qr' ), value: 'current_url' },
								{ label: __( 'Email', 'arlen-simple-qr' ), value: 'email' },
								{ label: __( 'Phone Call', 'arlen-simple-qr' ), value: 'tel' },
								{ label: __( 'SMS', 'arlen-simple-qr' ), value: 'sms' },
								{ label: __( 'Wi-Fi Network', 'arlen-simple-qr' ), value: 'wifi' },
							],
							onChange: function ( val ) { setAttributes( { mode: val } ); },
						} ),
						modeControls
					),
					el(
						PanelBody,
						{ title: __( 'Appearance', 'arlen-simple-qr' ), initialOpen: false },
						el( RangeControl, {
							label: __( 'Size (px)', 'arlen-simple-qr' ),
							value: size,
							min: 80,
							max: 600,
							step: 10,
							onChange: function ( val ) { setAttributes( { size: val } ); },
						} ),
						el( RangeControl, {
							label: __( 'Quiet Zone / Border', 'arlen-simple-qr' ),
							value: border,
							min: 0,
							max: 20,
							onChange: function ( val ) { setAttributes( { border: val } ); },
						} ),
						el( TextControl, {
							label: __( 'Foreground Hex Color', 'arlen-simple-qr' ),
							value: attrs.color,
							help: '6-digit hex, e.g. 000000',
							onChange: function ( val ) { setAttributes( { color: val } ); },
						} ),
						el( TextControl, {
							label: __( 'Background Hex Color', 'arlen-simple-qr' ),
							value: attrs.background,
							help: '6-digit hex, e.g. FFFFFF',
							onChange: function ( val ) { setAttributes( { background: val } ); },
						} ),
						el( SelectControl, {
							label: __( 'Error Correction Level', 'arlen-simple-qr' ),
							value: level,
							options: [
								{ label: 'L (7%)', value: 'L' },
								{ label: 'M (15%)', value: 'M' },
								{ label: 'Q (25%)', value: 'Q' },
								{ label: 'H (30%)', value: 'H' },
							],
							onChange: function ( val ) { setAttributes( { level: val } ); },
						} ),
						el( TextControl, {
							label: __( 'Alt / Title Text', 'arlen-simple-qr' ),
							value: attrs.title,
							onChange: function ( val ) { setAttributes( { title: val } ); },
						} )
					)
				),
				el(
					'div',
					blockProps,
					qrUrl
						? el( 'img', {
								src: qrUrl,
								width: size,
								height: size,
								alt: attrs.title || payload,
								style: { maxWidth: '100%', height: 'auto', display: 'inline-block' },
						  } )
						: el(
								'p',
								{ style: { padding: '16px', border: '1px dashed #8c8f94', color: '#50575e' } },
								__( 'Simple QR: Enter content in the block sidebar to generate a QR code.', 'arlen-simple-qr' )
						  )
				)
			);
		},

		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n );
