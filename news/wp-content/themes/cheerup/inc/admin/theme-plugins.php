<?php
/**
 * Recommended / packaged plugins.
 */
return [
	[
		'name'     => esc_html_x('Sphere Core', 'Admin', 'cheerup'),
		'slug'     => 'sphere-core',
		'required' => true,
		'source'   => get_template_directory() . '/lib/vendor/plugins/sphere-core.zip', // The plugin source
		'version'  => /*@version:sphere-core*/ '1.6.7'
	],

	[
		'name'     => esc_html_x('CheerUp Core', 'Admin', 'cheerup'),
		'slug'     => 'cheerup-core',
		'required' => true,
		'source'   => get_template_directory() . '/lib/vendor/plugins/cheerup-core.zip', // The plugin source
		'version'  => /*@version:cheerup-core*/ '1.1.5'
	],

	[
		'name'     => esc_html_x('Bunyad Widget for Instagram', 'Admin', 'cheerup'),
		'slug'     => 'bunyad-instagram-widget',
		'required' => false,
		'source'   => get_template_directory() . '/lib/vendor/plugins/bunyad-instagram-widget.zip', // The plugin source
		'version'  => /*@version:bunyad-instagram-widget*/ '1.2.5',
	],
		
	[
		'name'     => esc_html_x('WPBakery Page Builder (Required for Magazine)', 'Admin', 'cheerup'),
		'slug'     => 'js_composer',
		'required' => false,
		'source'   => get_template_directory() . '/lib/vendor/plugins/js_composer.zip', // The plugin source
		'version'  => /*@version:js_composer*/ '7.6.0'
	],

	[
		'name'     => esc_html_x('Contact Form 7', 'Admin', 'cheerup'),
		'slug'     => 'contact-form-7',
		'required' => false,
	],

	[
		'name'     => esc_html_x('Easy GDPR Consent Forms for MailChimp', 'Admin', 'cheerup'),
		'slug'     => 'easy-gdpr-consent-mailchimp',
		'required' => false,
		'optional' => true,
	],

	[
		'name'     => esc_html_x('Self-Hosted Google Fonts', 'Admin', 'cheerup'),
		'slug'     => 'selfhost-google-fonts',
		'required' => false,
		'optional' => true,
	],

	[
		'name'         => esc_html_x('Bunyad AMP', 'Admin', 'cheerup'),
		'slug'         => 'bunyad-amp',
		'required'     => false,
		'optional'     => true,
		'source'       => get_template_directory() . '/lib/vendor/plugins/bunyad-amp.zip', // The plugin source
		'version'      => /*@version:bunyad-amp*/ '2.5.2',
		'external_url' => 'https://theme-sphere.com/docs/cheerup/#amp'
	],

	[
		'name'     => esc_html_x('WP Recipe Maker', 'Admin', 'cheerup'),
		'slug'     => 'wp-recipe-maker',
		'required' => false,
		'optional' => true,
	],

];