<?php
/**
 * Plugin Name: Appnet Expandable Alert Bar
 * Description: Adds a reusable alert bar above the site header with an expandable information panel.
 * Version: 1.7.1
 * Author: Appnet
 */

if (!defined('ABSPATH')) exit;

/**
 * Default plugin settings.
 */
function appnet_fraud_alert_defaults() {
	return array(
		'enabled' => '1',
		'button_style' => 'default',
		'bar_title' => 'Important Notice',
		'bar_text' => 'Please review this important message.',
		'button_text' => 'More Info',
		'panel_title' => 'Important Notice',
		'panel_content' => "Add your expanded alert message here.",
		'cta_enabled' => '0',
		'cta_text' => 'Learn More',
		'cta_url' => '',

		// Color settings. The hex value is always kept as a fallback, even when a site color is selected.
		'bar_background_color' => '#111111',
		'bar_background_color_source' => 'custom',
		'bar_background_color_site_color' => '',

		'bar_text_color' => '#ffffff',
		'bar_text_color_source' => 'custom',
		'bar_text_color_site_color' => '',

		'button_background_color' => '#ffffff',
		'button_background_color_source' => 'custom',
		'button_background_color_site_color' => '',

		'button_text_color' => '#111111',
		'button_text_color_source' => 'custom',
		'button_text_color_site_color' => '',

		'panel_background_color' => '#ffffff',
		'panel_background_color_source' => 'custom',
		'panel_background_color_site_color' => '',

		'panel_text_color' => '#111111',
		'panel_text_color_source' => 'custom',
		'panel_text_color_site_color' => '',

		'close_button_background_color' => '#111111',
		'close_button_background_color_source' => 'custom',
		'close_button_background_color_site_color' => '',

		'close_button_text_color' => '#ffffff',
		'close_button_text_color_source' => 'custom',
		'close_button_text_color_site_color' => '',

		'panel_border_color' => '#dddddd',
		'panel_border_color_source' => 'custom',
		'panel_border_color_site_color' => '',
	);
}

/**
 * Get saved settings merged with defaults.
 */
function appnet_fraud_alert_get_settings() {
	$saved = get_option('appnet_fraud_alert_settings', array());

	// Migrate the v1.6 CTA-only style into the new global button style setting.
	if (!isset($saved['button_style']) && isset($saved['cta_button_style'])) {
		$saved['button_style'] = $saved['cta_button_style'];
	}

	return wp_parse_args($saved, appnet_fraud_alert_defaults());
}

/**
 * Site color CSS variables used by Impreza / US Themes sites.
 *
 * These are saved as a selectable key instead of raw CSS so the setting remains safe.
 * The frontend outputs them as var(--theme-color, #fallback).
 */
function appnet_fraud_alert_site_color_options() {
	return array(
		'content_bg' => array(
			'label' => 'Content Background',
			'css_var' => '--color-content-bg',
		),
		'content_bg_alt' => array(
			'label' => 'Content Alternate Background',
			'css_var' => '--color-content-bg-alt',
		),
		'content_border' => array(
			'label' => 'Content Border',
			'css_var' => '--color-content-border',
		),
		'content_heading' => array(
			'label' => 'Content Heading',
			'css_var' => '--color-content-heading',
		),
		'content_text' => array(
			'label' => 'Content Text',
			'css_var' => '--color-content-text',
		),
		'content_primary' => array(
			'label' => 'Content Primary',
			'css_var' => '--color-content-primary',
		),
		'content_secondary' => array(
			'label' => 'Content Secondary',
			'css_var' => '--color-content-secondary',
		),
		'content_faded' => array(
			'label' => 'Content Faded',
			'css_var' => '--color-content-faded',
		),

		'alt_content_bg' => array(
			'label' => 'Alternate Content Background',
			'css_var' => '--color-alt-content-bg',
		),
		'alt_content_bg_alt' => array(
			'label' => 'Alternate Content Alternate Background',
			'css_var' => '--color-alt-content-bg-alt',
		),
		'alt_content_border' => array(
			'label' => 'Alternate Content Border',
			'css_var' => '--color-alt-content-border',
		),
		'alt_content_heading' => array(
			'label' => 'Alternate Content Heading',
			'css_var' => '--color-alt-content-heading',
		),
		'alt_content_text' => array(
			'label' => 'Alternate Content Text',
			'css_var' => '--color-alt-content-text',
		),
		'alt_content_primary' => array(
			'label' => 'Alternate Content Primary',
			'css_var' => '--color-alt-content-primary',
		),
		'alt_content_secondary' => array(
			'label' => 'Alternate Content Secondary',
			'css_var' => '--color-alt-content-secondary',
		),
		'alt_content_faded' => array(
			'label' => 'Alternate Content Faded',
			'css_var' => '--color-alt-content-faded',
		),

		'header_top_bg' => array(
			'label' => 'Header Top Background',
			'css_var' => '--color-header-top-bg',
		),
		'header_top_text' => array(
			'label' => 'Header Top Text',
			'css_var' => '--color-header-top-text',
		),
		'header_middle_bg' => array(
			'label' => 'Header Middle Background',
			'css_var' => '--color-header-middle-bg',
		),
		'header_middle_text' => array(
			'label' => 'Header Middle Text',
			'css_var' => '--color-header-middle-text',
		),
		'header_bottom_bg' => array(
			'label' => 'Header Bottom Background',
			'css_var' => '--color-header-bottom-bg',
		),
		'header_bottom_text' => array(
			'label' => 'Header Bottom Text',
			'css_var' => '--color-header-bottom-text',
		),
	);
}

/**
 * Add top-level settings page.
 */
function appnet_fraud_alert_add_settings_page() {
	add_menu_page(
		'Appnet Alert Bar',
		'Appnet Alert Bar',
		'manage_options',
		'appnet-alert-bar',
		'appnet_fraud_alert_render_settings_page',
		'dashicons-warning',
		3
	);
}
add_action('admin_menu', 'appnet_fraud_alert_add_settings_page');

/**
 * Register plugin settings.
 */
function appnet_fraud_alert_register_settings() {
	register_setting(
		'appnet_fraud_alert_group',
		'appnet_fraud_alert_settings',
		'appnet_fraud_alert_sanitize_settings'
	);
}
add_action('admin_init', 'appnet_fraud_alert_register_settings');

/**
 * Sanitize a hex color and fall back to a default if invalid.
 */
function appnet_fraud_alert_sanitize_color($value, $default) {
	$color = sanitize_hex_color($value);
	return $color ? $color : $default;
}

/**
 * Sanitize whether a field uses a custom hex color or a site color variable.
 */
function appnet_fraud_alert_sanitize_color_source($value) {
	return $value === 'site' ? 'site' : 'custom';
}

/**
 * Sanitize the saved site color key.
 */
function appnet_fraud_alert_sanitize_site_color_key($value) {
	$options = appnet_fraud_alert_site_color_options();
	return isset($options[$value]) ? $value : '';
}

/**
 * Sanitize the global button style.
 *
 * "default" retains the plugin's original color-controlled buttons. Impreza
 * outputs its configured styles as us-btn-style_1, us-btn-style_2, etc.
 */
function appnet_fraud_alert_sanitize_button_style($value) {
	if ($value === 'default') {
		return 'default';
	}

	$value = absint($value);
	return ($value >= 1 && $value <= 99) ? (string) $value : 'default';
}

/**
 * Try to read Impreza button style names from its saved theme options.
 *
 * The frontend CSS remains the source of truth for which numbered styles exist.
 * These labels are optional and are used only when the installed Impreza version
 * exposes a recognizable Button Styles collection.
 */
function appnet_fraud_alert_get_impreza_button_style_names() {
	$collections = array();

	if (function_exists('us_get_option')) {
		foreach (array('buttons', 'button_styles') as $option_key) {
			$value = us_get_option($option_key, null);
			if (!empty($value)) {
				$collections[] = $value;
			}
		}
	}

	$theme_options = get_option('usof_options', array());
	if (is_array($theme_options)) {
		foreach (array('buttons', 'button_styles') as $option_key) {
			if (!empty($theme_options[$option_key])) {
				$collections[] = $theme_options[$option_key];
			}
		}
	}

	$names = array();

	foreach ($collections as $collection) {
		if (is_string($collection)) {
			$decoded = json_decode($collection, true);
			if (is_array($decoded)) {
				$collection = $decoded;
			}
		}

		if (!is_array($collection)) {
			continue;
		}

		$position = 0;
		foreach ($collection as $key => $style) {
			$position++;
			$style = is_object($style) ? (array) $style : $style;
			$number = $position;
			$key_identifies_style = false;

			if (is_numeric($key)) {
				$key_number = (int) $key;
				$number = $key_number > 0 ? $key_number : $position;
				$key_identifies_style = true;
			} elseif (preg_match('/(\d+)$/', (string) $key, $matches)) {
				$number = (int) $matches[1];
				$key_identifies_style = true;
			}

			$label = '';
			if (is_array($style)) {
				foreach (array('name', 'title', 'label') as $label_key) {
					if (!empty($style[$label_key]) && is_scalar($style[$label_key])) {
						$label = sanitize_text_field((string) $style[$label_key]);
						break;
					}
				}
			} elseif (is_string($style) && $key_identifies_style) {
				$label = sanitize_text_field($style);
			}

			if ($number >= 1 && $number <= 99 && $label !== '') {
				$names[(string) $number] = $label;
			}
		}
	}

	return $names;
}

/**
 * Build the class list shared by the More Info, Close, and CTA buttons.
 */
function appnet_fraud_alert_button_classes($settings, $base_class) {
	$style = appnet_fraud_alert_sanitize_button_style($settings['button_style'] ?? 'default');
	$classes = array($base_class);

	if ($style === 'default') {
		$classes[] = 'appnet-fraud-alert-button-default';
	} else {
		$classes[] = 'w-btn';
		$classes[] = 'us-btn-style_' . $style;
	}

	return implode(' ', array_map('sanitize_html_class', $classes));
}

/**
 * Resolve a color setting into a CSS-safe value.
 *
 * Custom color output:
 * #111111
 *
 * Site color output:
 * var(--color-content-primary, #111111)
 */
function appnet_fraud_alert_get_css_color_value($settings, $key) {
	$defaults = appnet_fraud_alert_defaults();
	$options = appnet_fraud_alert_site_color_options();

	$fallback = appnet_fraud_alert_sanitize_color(
		$settings[$key] ?? $defaults[$key],
		$defaults[$key]
	);

	$source = $settings[$key . '_source'] ?? 'custom';
	$site_color_key = $settings[$key . '_site_color'] ?? '';

	if ($source === 'site' && isset($options[$site_color_key])) {
		return 'var(' . $options[$site_color_key]['css_var'] . ', ' . $fallback . ')';
	}

	return $fallback;
}

/**
 * Sanitize settings.
 */
function appnet_fraud_alert_sanitize_settings($input) {
	$defaults = appnet_fraud_alert_defaults();
	$input = is_array($input) ? $input : array();

	$output = array(
		'enabled' => isset($input['enabled']) ? '1' : '0',
		'button_style' => appnet_fraud_alert_sanitize_button_style($input['button_style'] ?? $defaults['button_style']),
		'bar_title' => sanitize_text_field($input['bar_title'] ?? $defaults['bar_title']),
		'bar_text' => sanitize_text_field($input['bar_text'] ?? $defaults['bar_text']),
		'button_text' => sanitize_text_field($input['button_text'] ?? $defaults['button_text']),
		'panel_title' => sanitize_text_field($input['panel_title'] ?? $defaults['panel_title']),
		'panel_content' => sanitize_textarea_field($input['panel_content'] ?? $defaults['panel_content']),
		'cta_enabled' => isset($input['cta_enabled']) ? '1' : '0',
		'cta_text' => sanitize_text_field($input['cta_text'] ?? $defaults['cta_text']),
		'cta_url' => esc_url_raw(trim($input['cta_url'] ?? $defaults['cta_url'])),
	);

	$color_keys = array(
		'bar_background_color',
		'bar_text_color',
		'button_background_color',
		'button_text_color',
		'panel_background_color',
		'panel_text_color',
		'close_button_background_color',
		'close_button_text_color',
		'panel_border_color',
	);

	foreach ($color_keys as $key) {
		$output[$key] = appnet_fraud_alert_sanitize_color($input[$key] ?? $defaults[$key], $defaults[$key]);
		$output[$key . '_site_color'] = appnet_fraud_alert_sanitize_site_color_key($input[$key . '_site_color'] ?? $defaults[$key . '_site_color']);

		/*
		 * v1.5.2 simplified the admin UI to a single dropdown:
		 * - blank site color = custom hex color
		 * - selected site color = Impreza / site color variable
		 *
		 * Keep the source value internally so older saved settings and frontend logic remain compatible.
		 */
		$output[$key . '_source'] = $output[$key . '_site_color'] !== '' ? 'site' : 'custom';
	}

	return $output;
}

/**
 * Render a color field.
 */
function appnet_fraud_alert_color_field($settings, $key, $label) {
	$source_key = $key . '_source';
	$site_color_key = $key . '_site_color';
	$source = $settings[$source_key] ?? 'custom';
	$site_color = $source === 'site' ? ($settings[$site_color_key] ?? '') : '';
	$site_color_options = appnet_fraud_alert_site_color_options();
	?>
	<tr<?php echo in_array($key, array('button_background_color', 'button_text_color', 'close_button_background_color', 'close_button_text_color'), true) ? ' class="appnet-alert-button-color-row"' : ''; ?>>
		<th scope="row"><?php echo esc_html($label); ?></th>
		<td>
			<div class="appnet-alert-color-field" data-color-key="<?php echo esc_attr($key); ?>">
				<label>
					<span class="screen-reader-text"><?php echo esc_html($label); ?> color selection</span>
					<select name="appnet_fraud_alert_settings[<?php echo esc_attr($site_color_key); ?>]" class="appnet-alert-site-color">
						<option value="" <?php selected($site_color, ''); ?>>Use custom color</option>
						<?php foreach ($site_color_options as $option_key => $option) : ?>
							<option value="<?php echo esc_attr($option_key); ?>" data-css-var="<?php echo esc_attr($option['css_var']); ?>" <?php selected($site_color, $option_key); ?>>
								<?php echo esc_html($option['label']); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>

				<span class="appnet-alert-site-color-controls">
					<span class="appnet-alert-site-color-preview" aria-hidden="true" title="Selected site color preview"></span>
					<span class="appnet-alert-site-color-value code" aria-hidden="true"></span>
				</span>

				<span class="appnet-alert-custom-color-controls">
					<label>
						<span class="screen-reader-text"><?php echo esc_html($label); ?> custom color picker</span>
						<input type="color" class="appnet-alert-color-picker" name="appnet_fraud_alert_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($settings[$key]); ?>">
					</label>

					<label>
						<span class="screen-reader-text"><?php echo esc_html($label); ?> custom hex color</span>
						<input type="text" class="regular-text code appnet-alert-color-hex" name="appnet_fraud_alert_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($settings[$key]); ?>" pattern="^#[a-fA-F0-9]{6}$">
					</label>
				</span>
			</div>

		</td>
	</tr>
	<?php
}

/**
 * Render settings page.
 */
function appnet_fraud_alert_render_settings_page() {
	if (!current_user_can('manage_options')) return;

	$settings = appnet_fraud_alert_get_settings();
	$settings['button_style'] = appnet_fraud_alert_sanitize_button_style($settings['button_style']);
	$button_style_names = appnet_fraud_alert_get_impreza_button_style_names();
	?>
	<div class="wrap">
		<h1>Appnet Alert Bar</h1>

		<form method="post" action="options.php" class="appnet-alert-settings-form<?php echo $settings['button_style'] === 'default' ? ' uses-default-button-style' : ' uses-impreza-button-style'; ?>">
			<?php settings_fields('appnet_fraud_alert_group'); ?>

			<h2>Alert Content</h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Enable Alert</th>
					<td>
						<label>
							<input type="checkbox" name="appnet_fraud_alert_settings[enabled]" value="1" <?php checked($settings['enabled'], '1'); ?>>
							Show alert bar
						</label>
					</td>
				</tr>

				<tr>
					<th scope="row"><label for="appnet-alert-button-style">Button Style</label></th>
					<td>
						<select id="appnet-alert-button-style" name="appnet_fraud_alert_settings[button_style]" data-saved-style="<?php echo esc_attr($settings['button_style']); ?>">
							<option value="default" <?php selected($settings['button_style'], 'default'); ?>>Default — use color settings below</option>
							<?php if ($settings['button_style'] !== 'default') : ?>
								<option value="<?php echo esc_attr($settings['button_style']); ?>" selected>
									<?php
									$selected_name = $button_style_names[$settings['button_style']] ?? '';
									echo esc_html($selected_name !== '' ? $selected_name . ' (Style ' . $settings['button_style'] . ')' : 'Style ' . $settings['button_style']);
									?>
								</option>
							<?php endif; ?>
						</select>
						<p class="description" id="appnet-alert-button-style-status">Detecting Impreza button styles from the site…</p>
						<div class="appnet-alert-button-preview-wrap">
							<strong>Preview</strong>
							<iframe id="appnet-alert-button-preview" title="Button style preview" src="<?php echo esc_url(home_url('/')); ?>" scrolling="no"></iframe>
						</div>
					</td>
				</tr>

				<tr>
					<th scope="row">Bar Title</th>
					<td>
						<input type="text" class="regular-text" name="appnet_fraud_alert_settings[bar_title]" value="<?php echo esc_attr($settings['bar_title']); ?>">
					</td>
				</tr>

				<tr>
					<th scope="row">Bar Text</th>
					<td>
						<input type="text" class="large-text" name="appnet_fraud_alert_settings[bar_text]" value="<?php echo esc_attr($settings['bar_text']); ?>">
					</td>
				</tr>

				<tr>
					<th scope="row">Button Text</th>
					<td>
						<input type="text" class="regular-text" name="appnet_fraud_alert_settings[button_text]" value="<?php echo esc_attr($settings['button_text']); ?>">
					</td>
				</tr>

				<tr>
					<th scope="row">Panel Title</th>
					<td>
						<input type="text" class="regular-text" name="appnet_fraud_alert_settings[panel_title]" value="<?php echo esc_attr($settings['panel_title']); ?>">
					</td>
				</tr>

				<tr>
					<th scope="row">Panel Content</th>
					<td>
						<textarea class="large-text" rows="12" name="appnet_fraud_alert_settings[panel_content]"><?php echo esc_textarea($settings['panel_content']); ?></textarea>
						<p class="description">Line breaks will be preserved on the front end.</p>
					</td>
				</tr>
			</table>

			<h2>Panel CTA Button</h2>
			<table class="form-table appnet-alert-cta-settings<?php echo $settings['cta_enabled'] === '1' ? '' : ' is-disabled'; ?>" role="presentation">
				<tr>
					<th scope="row">Enable CTA Button</th>
					<td>
						<label>
							<input type="checkbox" id="appnet-alert-cta-enabled" name="appnet_fraud_alert_settings[cta_enabled]" value="1" <?php checked($settings['cta_enabled'], '1'); ?>>
							Show a call-to-action button below the panel content
						</label>
					</td>
				</tr>

				<tr class="appnet-alert-cta-option">
					<th scope="row"><label for="appnet-alert-cta-text">Button Text</label></th>
					<td>
						<input type="text" id="appnet-alert-cta-text" class="regular-text" name="appnet_fraud_alert_settings[cta_text]" value="<?php echo esc_attr($settings['cta_text']); ?>">
					</td>
				</tr>

				<tr class="appnet-alert-cta-option">
					<th scope="row"><label for="appnet-alert-cta-url">Button Link</label></th>
					<td>
						<input type="text" id="appnet-alert-cta-url" class="large-text code" name="appnet_fraud_alert_settings[cta_url]" value="<?php echo esc_attr($settings['cta_url']); ?>" placeholder="https://example.com/ or /contact/">
						<p class="description">Enter a full URL or a site-relative path such as /contact/.</p>
					</td>
				</tr>

			</table>

			<h2>Color Options</h2>
			<p>
				Each color can use a custom hex value or an Impreza / site color. Select “Use custom color” in a dropdown to show the color picker and hex field. The custom color is retained as the CSS fallback when a site color is selected.
				Button colors are available only when the Button Style setting is set to Default; Impreza styles provide their own normal and hover colors.
			</p>

			<table class="form-table" role="presentation">
				<?php
				appnet_fraud_alert_color_field($settings, 'bar_background_color', 'Bar Background');
				appnet_fraud_alert_color_field($settings, 'bar_text_color', 'Bar Text');
				appnet_fraud_alert_color_field($settings, 'button_background_color', 'More Info Button Background');
				appnet_fraud_alert_color_field($settings, 'button_text_color', 'More Info Button Text');
				appnet_fraud_alert_color_field($settings, 'panel_background_color', 'Expanded Panel Background');
				appnet_fraud_alert_color_field($settings, 'panel_text_color', 'Expanded Panel Text');
				appnet_fraud_alert_color_field($settings, 'close_button_background_color', 'Close Button Background');
				appnet_fraud_alert_color_field($settings, 'close_button_text_color', 'Close Button Text');
				appnet_fraud_alert_color_field($settings, 'panel_border_color', 'Panel Bottom Border');
				?>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>

	<style>
		.appnet-alert-color-field {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}

		.appnet-alert-color-field select {
			min-width: 250px;
		}

		.appnet-alert-custom-color-controls,
		.appnet-alert-site-color-controls {
			display: inline-flex;
			align-items: center;
			gap: 10px;
		}

		.appnet-alert-color-field .appnet-alert-color-hex {
			width: 110px;
		}

		.appnet-alert-color-field.is-site-color .appnet-alert-custom-color-controls {
			display: none;
		}

		.appnet-alert-color-field:not(.is-site-color) .appnet-alert-site-color-controls {
			display: none;
		}

		.appnet-alert-site-color-preview {
			display: inline-block;
			width: 24px;
			height: 24px;
			border: 1px solid #8c8f94;
			border-radius: 3px;
			box-shadow: inset 0 0 0 1px rgba(255,255,255,0.35);
			background: transparent;
			vertical-align: middle;
		}

		.appnet-alert-site-color-preview.is-loading {
			background-image: linear-gradient(45deg, rgba(0,0,0,.08) 25%, transparent 25%, transparent 50%, rgba(0,0,0,.08) 50%, rgba(0,0,0,.08) 75%, transparent 75%, transparent);
			background-size: 10px 10px;
		}

		.appnet-alert-site-color-value {
			font-size: 12px;
			color: #646970;
			min-width: 150px;
		}

		.appnet-alert-cta-settings.is-disabled .appnet-alert-cta-option {
			display: none;
		}

		.appnet-alert-button-preview-wrap {
			margin-top: 14px;
		}

		.appnet-alert-button-preview-wrap strong {
			display: block;
			margin-bottom: 6px;
		}

		#appnet-alert-button-preview {
			display: block;
			width: min(100%, 420px);
			height: 72px;
			border: 1px solid #c3c4c7;
			border-radius: 4px;
			background: #fff;
			overflow: hidden;
			visibility: hidden;
		}

		.appnet-alert-settings-form.uses-impreza-button-style .appnet-alert-button-color-row {
			display: none;
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const serverButtonStyleNames = <?php echo wp_json_encode($button_style_names); ?>;
			let frontendComputedStyles = null;
			let frontendStylesLoaded = false;
			const settingsForm = document.querySelector('.appnet-alert-settings-form');
			const buttonStyle = document.getElementById('appnet-alert-button-style');
			const buttonStyleStatus = document.getElementById('appnet-alert-button-style-status');
			const buttonPreview = document.getElementById('appnet-alert-button-preview');
			const ctaSettings = document.querySelector('.appnet-alert-cta-settings');
			const ctaEnabled = document.getElementById('appnet-alert-cta-enabled');
			let buttonPreviewLoaded = false;
			let buttonPreviewInitialized = false;

			function updateCtaVisibility() {
				if (!ctaSettings || !ctaEnabled) return;
				ctaSettings.classList.toggle('is-disabled', !ctaEnabled.checked);
			}

			function collectButtonStyleNumbers(text, numbers) {
				if (!text) return;

				const pattern = /\.us-btn-style_(\d+)\b/g;
				let match;

				while ((match = pattern.exec(text)) !== null) {
					const number = parseInt(match[1], 10);
					if (number >= 1 && number <= 99) numbers.add(number);
				}
			}

			function collectButtonStyleNames(text, names) {
				if (!text) return;

				const pattern = /\/\*[^*]*button[^*]*?(\d+)\s*[:\-–]\s*([^*]+?)\s*\*\//gi;
				let match;

				while ((match = pattern.exec(text)) !== null) {
					const number = parseInt(match[1], 10);
					const name = match[2].replace(/\s+/g, ' ').trim();
					if (number >= 1 && number <= 99 && name) names[String(number)] = name;
				}
			}

			function inspectCssRules(rules, numbers) {
				if (!rules) return;

				Array.from(rules).forEach(function (rule) {
					collectButtonStyleNumbers(rule.selectorText || '', numbers);
					if (rule.cssRules) inspectCssRules(rule.cssRules, numbers);
				});
			}

			function getComputedButtonSignature(view, element) {
				const properties = [
					'backgroundColor', 'backgroundImage', 'color', 'borderColor', 'borderWidth',
					'borderRadius', 'boxShadow', 'fontFamily', 'fontSize', 'fontWeight',
					'letterSpacing', 'paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft',
					'textTransform'
				];
				const normal = view.getComputedStyle(element);
				const before = view.getComputedStyle(element, '::before');

				return properties.map(function (property) { return normal[property]; }).join('|') +
					'::before:' + properties.map(function (property) { return before[property]; }).join('|');
			}

			function probeComputedButtonStyles(previewDocument, numbers) {
				const probeWrap = previewDocument.createElement('div');
				probeWrap.style.cssText = 'position:absolute!important;left:-99999px!important;top:0!important;visibility:hidden!important;';
				previewDocument.body.appendChild(probeWrap);

				const baseline = previewDocument.createElement('a');
				baseline.className = 'w-btn us-btn-style_999';
				baseline.textContent = 'Button';
				probeWrap.appendChild(baseline);
				const baselineSignature = getComputedButtonSignature(previewDocument.defaultView, baseline);

				for (let number = 1; number <= 50; number++) {
					const probe = previewDocument.createElement('a');
					probe.className = 'w-btn us-btn-style_' + number;
					probe.textContent = 'Button';
					probeWrap.appendChild(probe);

					if (getComputedButtonSignature(previewDocument.defaultView, probe) !== baselineSignature) {
						numbers.add(number);
					}

					probe.remove();
				}

				probeWrap.remove();
			}

			async function detectButtonStyles(previewDocument) {
				const numbers = new Set();
				const names = Object.assign({}, serverButtonStyleNames || {});

				previewDocument.querySelectorAll('style').forEach(function (style) {
					const cssText = style.textContent || '';
					collectButtonStyleNumbers(cssText, numbers);
					collectButtonStyleNames(cssText, names);
				});

				Array.from(previewDocument.styleSheets || []).forEach(function (sheet) {
					try {
						inspectCssRules(sheet.cssRules, numbers);
					} catch (error) {
						// Cross-origin stylesheets are checked through computed styles below.
					}
				});

				previewDocument.querySelectorAll('[class*="us-btn-style_"]').forEach(function (element) {
					collectButtonStyleNumbers('.' + element.className, numbers);
				});

				probeComputedButtonStyles(previewDocument, numbers);
				if (numbers.size === 0) {
					Object.keys(names).forEach(function (number) {
						const parsed = parseInt(number, 10);
						if (parsed >= 1 && parsed <= 99) numbers.add(parsed);
					});
				}

				return {
					numbers: Array.from(numbers).sort(function (a, b) { return a - b; }),
					names: names
				};
			}

			function populateButtonStyles(detected) {
				if (!buttonStyle) return;

				const savedStyle = buttonStyle.getAttribute('data-saved-style') || 'default';
				const detectedNumbers = detected.numbers;
				const fragment = document.createDocumentFragment();
				const defaultOption = document.createElement('option');

				defaultOption.value = 'default';
				defaultOption.textContent = 'Default — use color settings below';
				fragment.appendChild(defaultOption);

				detectedNumbers.forEach(function (number) {
					const option = document.createElement('option');
					const name = detected.names[String(number)] || '';
					option.value = String(number);
					option.textContent = name ? name + ' (Style ' + number + ')' : 'Style ' + number;
					fragment.appendChild(option);
				});

				buttonStyle.innerHTML = '';
				buttonStyle.appendChild(fragment);
				buttonStyle.value = detectedNumbers.includes(parseInt(savedStyle, 10)) ? savedStyle : 'default';

				if (buttonStyleStatus) {
					buttonStyleStatus.textContent = detectedNumbers.length
						? 'Detected ' + detectedNumbers.length + ' Impreza button style' + (detectedNumbers.length === 1 ? '' : 's') + ' from the site.'
						: 'No Impreza button styles were detected. The plugin default remains available.';
				}

				updateButtonStyleMode();
			}

			function getColorFieldPreviewValue(key, fallback) {
				const field = document.querySelector('.appnet-alert-color-field[data-color-key="' + key + '"]');
				if (!field) return fallback;

				const siteColor = field.querySelector('.appnet-alert-site-color');
				const selectedOption = getSelectedOption(siteColor);
				const cssVarName = selectedOption ? selectedOption.getAttribute('data-css-var') : '';
				const hex = field.querySelector('.appnet-alert-color-hex');
				const customColor = hex && /^#[a-fA-F0-9]{6}$/.test(hex.value) ? hex.value : fallback;

				return siteColor && siteColor.value && cssVarName
					? getResolvedThemeColor(cssVarName, customColor)
					: customColor;
			}

			function updateButtonPreview() {
				if (!buttonPreview || !buttonPreviewLoaded || !buttonStyle) return;

				try {
					const previewDocument = buttonPreview.contentDocument;
					const previewBody = previewDocument.body;
					const previewLink = previewDocument.createElement('a');
					const previewLabel = previewDocument.createElement('span');
					const styleValue = buttonStyle.value;

					previewDocument.documentElement.style.setProperty('height', '100%', 'important');
					previewDocument.documentElement.style.setProperty('min-height', '0', 'important');
					previewDocument.documentElement.style.setProperty('margin', '0', 'important');
					previewDocument.documentElement.style.setProperty('padding', '0', 'important');
					previewDocument.documentElement.style.setProperty('overflow', 'hidden', 'important');
					previewDocument.documentElement.style.setProperty('background', '#fff', 'important');
					previewBody.className = '';
					previewBody.innerHTML = '';
					previewBody.style.setProperty('height', '100%', 'important');
					previewBody.style.setProperty('min-height', '0', 'important');
					previewBody.style.setProperty('margin', '0', 'important');
					previewBody.style.setProperty('padding', '8px', 'important');
					previewBody.style.setProperty('display', 'flex', 'important');
					previewBody.style.setProperty('align-items', 'center', 'important');
					previewBody.style.setProperty('justify-content', 'center', 'important');
					previewBody.style.setProperty('box-sizing', 'border-box', 'important');
					previewBody.style.setProperty('overflow', 'hidden', 'important');

					if (styleValue === 'default') {
						previewLink.style.background = getColorFieldPreviewValue('button_background_color', '#ffffff');
						previewLink.style.color = getColorFieldPreviewValue('button_text_color', '#111111');
						previewLink.style.border = '0';
						previewLink.style.padding = '7px 14px';
						previewLink.style.fontWeight = '600';
						previewLink.style.lineHeight = '1.3';
						previewLink.style.textDecoration = 'none';
					} else {
						previewLink.className = 'w-btn us-btn-style_' + styleValue;
					}

					previewLink.href = '#';
					previewLink.addEventListener('click', function (event) { event.preventDefault(); });
					previewLabel.className = 'w-btn-label';
					previewLabel.textContent = 'Button Preview';
					previewLink.appendChild(previewLabel);
					previewBody.appendChild(previewLink);
					previewDocument.documentElement.scrollTop = 0;
					previewBody.scrollTop = 0;
					buttonPreview.contentWindow.scrollTo(0, 0);
					buttonPreview.style.visibility = 'visible';
				} catch (error) {
					// The setting still works if a security rule prevents the live preview.
				}
			}

			function updateButtonStyleMode() {
				if (!settingsForm || !buttonStyle) return;
				const usesDefault = buttonStyle.value === 'default';
				settingsForm.classList.toggle('uses-default-button-style', usesDefault);
				settingsForm.classList.toggle('uses-impreza-button-style', !usesDefault);
				updateButtonPreview();
			}

			if (ctaEnabled) {
				ctaEnabled.addEventListener('change', updateCtaVisibility);
				updateCtaVisibility();
			}

			if (buttonStyle) {
				buttonStyle.addEventListener('change', updateButtonStyleMode);
			}

			async function initializeButtonPreview() {
				if (!buttonPreview || buttonPreviewInitialized) return;

				try {
					if (!buttonPreview.contentWindow || buttonPreview.contentWindow.location.href === 'about:blank') return;
				} catch (error) {
					return;
				}

				buttonPreviewInitialized = true;

				try {
					frontendComputedStyles = buttonPreview.contentWindow.getComputedStyle(buttonPreview.contentDocument.documentElement);
					const detected = await detectButtonStyles(buttonPreview.contentDocument);
					populateButtonStyles(detected);
				} catch (error) {
					if (buttonStyleStatus) buttonStyleStatus.textContent = 'Button style detection was unavailable. The plugin default remains available.';
				}

				frontendStylesLoaded = true;
				buttonPreviewLoaded = true;
				updateAllColorFields();
				updateButtonPreview();
			}

			if (buttonPreview) {
				buttonPreview.addEventListener('load', function () {
					initializeButtonPreview();
				});

				try {
					if (buttonPreview.contentDocument && buttonPreview.contentDocument.readyState === 'complete') {
						initializeButtonPreview();
					}
				} catch (error) {
					// The load event will handle initialization if the document is not ready yet.
				}
			}

			function getSelectedOption(select) {
				return select && select.options ? select.options[select.selectedIndex] : null;
			}

			function getResolvedThemeColor(cssVarName, fallback) {
				if (!cssVarName) return fallback;

				if (frontendComputedStyles) {
					const frontendValue = frontendComputedStyles.getPropertyValue(cssVarName).trim();
					if (frontendValue) return frontendValue;
				}

				const adminValue = window.getComputedStyle(document.documentElement).getPropertyValue(cssVarName).trim();
				if (adminValue) return adminValue;

				return fallback;
			}

			function updateColorField(field) {
				const siteColor = field.querySelector('.appnet-alert-site-color');
				const swatch = field.querySelector('.appnet-alert-site-color-preview');
				const valueLabel = field.querySelector('.appnet-alert-site-color-value');
				const picker = field.querySelector('.appnet-alert-color-picker');
				const hex = field.querySelector('.appnet-alert-color-hex');

				if (!siteColor || !swatch || !valueLabel || !picker || !hex) return;

				const option = getSelectedOption(siteColor);
				const cssVarName = option ? option.getAttribute('data-css-var') : '';
				const fallback = /^#[a-fA-F0-9]{6}$/.test(hex.value) ? hex.value : picker.value;
				const usingSiteColor = Boolean(siteColor.value && cssVarName);
				const previewColor = usingSiteColor ? getResolvedThemeColor(cssVarName, fallback) : fallback;

				field.classList.toggle('is-site-color', usingSiteColor);
				swatch.style.background = previewColor;
				swatch.classList.toggle('is-loading', usingSiteColor && !frontendStylesLoaded);
				valueLabel.textContent = usingSiteColor ? cssVarName + ' → ' + previewColor : '';
				valueLabel.title = usingSiteColor ? 'Uses ' + cssVarName + ' with ' + fallback + ' as fallback' : '';

				if (field.getAttribute('data-color-key') === 'button_background_color' || field.getAttribute('data-color-key') === 'button_text_color') {
					updateButtonPreview();
				}
			}

			function updateAllColorFields() {
				document.querySelectorAll('.appnet-alert-color-field').forEach(updateColorField);
			}

			document.querySelectorAll('.appnet-alert-color-field').forEach(function (field) {
				const picker = field.querySelector('.appnet-alert-color-picker');
				const hex = field.querySelector('.appnet-alert-color-hex');
				const siteColor = field.querySelector('.appnet-alert-site-color');

				if (!picker || !hex) return;

				picker.addEventListener('input', function () {
					hex.value = picker.value;
					updateColorField(field);
				});

				hex.addEventListener('input', function () {
					if (/^#[a-fA-F0-9]{6}$/.test(hex.value)) {
						picker.value = hex.value;
					}
					updateColorField(field);
				});

				if (siteColor) siteColor.addEventListener('change', function () { updateColorField(field); });

				updateColorField(field);
			});

		});
	</script>
	<?php
}

/**
 * Render alert at the top of the site.
 */
function appnet_fraud_alert_render_frontend() {
	$settings = appnet_fraud_alert_get_settings();

	if ($settings['enabled'] !== '1') {
		return;
	}
	?>
	<div class="appnet-fraud-alert-bar" role="region" aria-label="Site alert">
		<strong><?php echo esc_html($settings['bar_title']); ?></strong>
		<span class="appnet-fraud-alert-bar-text"><?php echo esc_html($settings['bar_text']); ?></span>
		<button type="button" class="<?php echo esc_attr(appnet_fraud_alert_button_classes($settings, 'appnet-fraud-alert-toggle')); ?>">
			<span class="w-btn-label"><?php echo esc_html($settings['button_text']); ?></span>
		</button>
	</div>

	<div class="appnet-fraud-alert-panel" hidden>
		<div class="appnet-fraud-alert-panel-inner">
			<button type="button" class="<?php echo esc_attr(appnet_fraud_alert_button_classes($settings, 'appnet-fraud-alert-close')); ?>">
				<span class="w-btn-label">Close</span>
			</button>

			<h2><?php echo esc_html($settings['panel_title']); ?></h2>

			<div class="appnet-fraud-alert-content">
				<?php echo wpautop(esc_html($settings['panel_content'])); ?>
			</div>

			<?php if ($settings['cta_enabled'] === '1' && $settings['cta_text'] !== '' && $settings['cta_url'] !== '') : ?>
				<div class="appnet-fraud-alert-cta">
					<a class="<?php echo esc_attr(appnet_fraud_alert_button_classes($settings, 'appnet-fraud-alert-cta-button')); ?>" href="<?php echo esc_url($settings['cta_url']); ?>">
						<span class="w-btn-label"><?php echo esc_html($settings['cta_text']); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
add_action('wp_body_open', 'appnet_fraud_alert_render_frontend');

/**
 * Frontend CSS and JS.
 */
function appnet_fraud_alert_frontend_assets() {
	$settings = appnet_fraud_alert_get_settings();

	if ($settings['enabled'] !== '1') {
		return;
	}
	?>
	<style>
		:root {
			--appnet-alert-bar-bg: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'bar_background_color')); ?>;
			--appnet-alert-bar-text: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'bar_text_color')); ?>;
			--appnet-alert-button-bg: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'button_background_color')); ?>;
			--appnet-alert-button-text: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'button_text_color')); ?>;
			--appnet-alert-panel-bg: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'panel_background_color')); ?>;
			--appnet-alert-panel-text: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'panel_text_color')); ?>;
			--appnet-alert-close-bg: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'close_button_background_color')); ?>;
			--appnet-alert-close-text: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'close_button_text_color')); ?>;
			--appnet-alert-panel-border: <?php echo esc_attr(appnet_fraud_alert_get_css_color_value($settings, 'panel_border_color')); ?>;
		}

		.appnet-fraud-alert-bar {
			width: 100%;
			background: var(--appnet-alert-bar-bg);
			color: var(--appnet-alert-bar-text);
			padding: 12px 24px;
			font-size: 15px;
			line-height: 1.4;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 14px;
			flex-wrap: wrap;
			z-index: 9000;
			position: relative;
			box-sizing: border-box;
			text-align: center;
			overflow: hidden;
			max-height: 220px;
			transition: max-height 0.2s ease, padding 0.2s ease, opacity 0.2s ease;
		}

		.appnet-fraud-alert-bar strong {
			font-weight: 700;
			color: inherit;
		}

		@media (min-width: 901px) {
			.appnet-fraud-alert-bar strong {
				font-size: 17px;
			}
		}

		.appnet-fraud-alert-button-default {
			background: var(--appnet-alert-button-bg);
			color: var(--appnet-alert-button-text);
			border: 0;
			padding: 7px 14px;
			cursor: pointer;
			font-weight: 600;
			border-radius: 0;
			line-height: 1.3;
			text-decoration: none;
			display: inline-block;
		}

		.appnet-fraud-alert-button-default:hover {
			opacity: 0.85;
		}

		/**
		 * When the user scrolls down, collapse the actual alert bar.
		 * This lets the header move up naturally without fake padding/margins.
		 */
		body.appnet-fraud-alert-scrolled .appnet-fraud-alert-bar {
			max-height: 0;
			padding-top: 0;
			padding-bottom: 0;
			opacity: 0;
			pointer-events: none;
		}

		.appnet-fraud-alert-panel {
			background: var(--appnet-alert-panel-bg);
			color: var(--appnet-alert-panel-text);
			padding: 40px 24px;
			border-bottom: 1px solid var(--appnet-alert-panel-border);
			z-index: 8990;
			position: relative;
			box-sizing: border-box;
		}

		.appnet-fraud-alert-panel-inner {
			max-width: 1100px;
			margin: 0 auto;
		}

		.appnet-fraud-alert-panel h2 {
			margin-top: 0;
			margin-bottom: 24px;
			color: inherit;
		}

		.appnet-fraud-alert-close {
			float: right;
			margin-left: 20px;
			margin-bottom: 20px;
		}

		.appnet-fraud-alert-close.appnet-fraud-alert-button-default {
			background: var(--appnet-alert-close-bg);
			color: var(--appnet-alert-close-text);
		}

		.appnet-fraud-alert-content {
			clear: both;
		}

		.appnet-fraud-alert-cta {
			clear: both;
			margin-top: 24px;
		}

		/**
		 * When More Info is open, hide the normal alert bar.
		 */
		body.appnet-fraud-alert-open .appnet-fraud-alert-bar {
			display: none !important;
		}

		@media (max-width: 600px) {
			.appnet-fraud-alert-bar {
				display: block;
				padding: 12px 16px;
			}

			.appnet-fraud-alert-bar strong,
			.appnet-fraud-alert-bar-text {
				display: block;
				margin-bottom: 8px;
			}

			body.appnet-fraud-alert-scrolled .appnet-fraud-alert-bar {
				padding-top: 0;
				padding-bottom: 0;
			}

			.appnet-fraud-alert-panel {
				padding: 30px 18px;
			}

			.appnet-fraud-alert-close {
				float: none;
				display: inline-block;
				margin: 0 0 20px 0;
			}
		}
	</style>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const toggle = document.querySelector('.appnet-fraud-alert-toggle');
			const close = document.querySelector('.appnet-fraud-alert-close');
			const panel = document.querySelector('.appnet-fraud-alert-panel');

			if (!toggle || !close || !panel) return;

			let scrollTimer = null;

			function collapseFraudAlert() {
				document.body.classList.add('appnet-fraud-alert-scrolled');
			}

			function showFraudAlert() {
				document.body.classList.remove('appnet-fraud-alert-scrolled');
			}

			function updateFraudAlertScrollState() {
				if (document.body.classList.contains('appnet-fraud-alert-open')) {
					return;
				}

				clearTimeout(scrollTimer);

				/*
				 * Collapse only after the user has clearly moved down the page.
				 * This avoids the alert rapidly opening/closing near the top.
				 */
				if (window.scrollY > 80) {
					collapseFraudAlert();
					return;
				}

				/*
				 * Only reopen when the user is truly at the top, and wait briefly
				 * so it does not fight against normal scrolling momentum.
				 */
				if (window.scrollY <= 0) {
					scrollTimer = setTimeout(function () {
						if (window.scrollY <= 0 && !document.body.classList.contains('appnet-fraud-alert-open')) {
							showFraudAlert();
						}
					}, 150);
				}
			}

			updateFraudAlertScrollState();

			window.addEventListener('scroll', updateFraudAlertScrollState, { passive: true });

			toggle.addEventListener('click', function () {
				panel.hidden = false;

				document.body.classList.add('appnet-fraud-alert-open');
				document.body.classList.remove('appnet-fraud-alert-scrolled');

				window.scrollTo({ top: 0, behavior: 'auto' });
			});

			close.addEventListener('click', function () {
				panel.hidden = true;

				document.body.classList.remove('appnet-fraud-alert-open');

				updateFraudAlertScrollState();
			});
		});
	</script>
	<?php
}
add_action('wp_footer', 'appnet_fraud_alert_frontend_assets');
