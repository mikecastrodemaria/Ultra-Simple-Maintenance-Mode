# Ultra Simple Maintenance Mode

WordPress maintenance mode plugin with custom pages, countdown timer, social media links, and CSS editor. Keep visitors informed during downtime.

| | |
|---|---|
| **Contributors** | [mikecastrodemaria](https://profiles.wordpress.org/mikecastrodemaria/) |
| **Tags** | maintenance, coming soon, maintenance page, countdown, social media |
| **Requires at least** | 5.8 |
| **Tested up to** | 6.9 |
| **Stable tag** | 2.2.0 |
| **Requires PHP** | 7.4 |
| **License** | [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html) |

## Description

**Ultra Simple Maintenance Mode** is the easiest way to put your WordPress site into maintenance mode while keeping your visitors engaged and informed.

Whether you're performing site updates, launching a new design, or temporarily closing for business, our plugin helps you maintain a professional online presence with a beautiful, customizable maintenance page.

### 🌟 Why Choose Ultra Simple Maintenance Mode?

- ✅ **No Coding Required** - Set up a professional maintenance page in minutes
- ✅ **Beautiful Design** - Modern, responsive templates that work on all devices
- ✅ **Keep Visitors Engaged** - Social media links and countdown timers reduce bounce rates
- ✅ **SEO Friendly** - Proper 503 status codes tell search engines you'll be back soon
- ✅ **Lightning Fast** - Zero impact on your site's performance
- ✅ **Developer Friendly** - Custom CSS and template variables for advanced users

### 🎨 Key Features

**1. Two Maintenance Modes**
- Redirect visitors to WordPress login page
- Display a beautiful custom maintenance page

**2. Stunning Custom Maintenance Page**
- Automatic site logo, title, and tagline display
- Customizable background color with color picker
- Multi-line maintenance message with rich text support

**3. Social Media Integration** 🆕
- Add links to Facebook, Twitter, Instagram, LinkedIn, and YouTube
- Beautiful icon display with platform-specific colors
- Keep visitors connected during downtime

**4. Countdown Timer** 🆕
- Set estimated return time with easy datetime picker
- Real-time countdown showing days, hours, minutes, and seconds
- Builds anticipation for your site's return

**5. Custom CSS Editor** 🆕
- Full CSS editor for advanced styling
- Template variables guide for easy customization
- No need to edit template files

**6. Smart Admin Features**
- Persistent admin notice when maintenance mode is active
- One-click activation/deactivation
- Clean, intuitive settings interface

**7. SEO & Performance Optimized**
- Proper 503 HTTP status code
- Retry-After header for search engines
- No impact on site speed or performance

**8. Developer Friendly**
- Comprehensive template variables guide
- Proper sanitization and security
- Clean uninstall process

## Installation

1. Upload the `ultra-simple-maintenance-mode` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to **Settings > Maintenance Mode** to configure the plugin

## Frequently Asked Questions

### How do I activate maintenance mode?

Go to **Settings > Maintenance Mode** in your WordPress admin area. Select "Activate Maintenance Mode" and choose whether to redirect visitors or show a custom maintenance page. Click "Save Changes" and you're done!

### Can I customize the maintenance page?

Absolutely! You can:
- Change the background color using our color picker
- Edit the maintenance message (supports multiple lines)
- Add your social media profiles
- Enable a countdown timer
- Add custom CSS for advanced styling

The page automatically uses your site's logo, title, and tagline for a consistent brand experience.

### How do I add social media links?

In the plugin settings, you'll find fields for Facebook, Twitter, Instagram, LinkedIn, and YouTube URLs. Simply add your profile URLs and they will appear as beautiful icons on your maintenance page. This helps you stay connected with your audience during downtime.

### How does the countdown timer work?

Enable the "Show Countdown Timer" option and set your estimated return date and time using the datetime picker. The plugin will automatically display a real-time countdown showing days, hours, minutes, and seconds until your site returns. This creates anticipation and gives visitors a clear expectation.

### Can I add my own CSS styles?

Yes! The Custom CSS editor allows you to add your own styles without editing template files. We provide a template variables guide showing you exactly which elements you can target. For example:

```css
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
}

.usmm-countdown-timer {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 12px;
}
```

### What about SEO? Will this hurt my rankings?

Not at all! The plugin returns a proper **503 (Service Unavailable)** HTTP status code with a **Retry-After** header. This tells search engines that your downtime is temporary and they should check back later. Your SEO rankings are safe!

### Can logged-in users still access the site?

Yes! Maintenance mode only affects non-logged-in visitors. Administrators and other logged-in users can browse and work on the site normally.

### What happens when I delete the plugin?

All plugin settings are automatically removed from the database when you delete the plugin through the WordPress admin. We follow WordPress best practices for clean uninstallation.

### Is this plugin translation-ready?

Yes! The plugin is fully translation-ready and includes French translations. You can easily add your own translations using the provided POT file.

## Screenshots

1. **Main Settings Page** - Easy activation and configuration of maintenance mode with all options in one place
2. **Custom Maintenance Page** - Beautiful, professional design with your logo, title, and custom message
3. **Social Media Integration** - Platform icons with your profile links to keep visitors connected
4. **Countdown Timer** - Real-time countdown showing exactly when your site will be back
5. **Custom CSS Editor** - Full CSS editor with syntax highlighting and template variables guide
6. **Color Picker** - Visual color selection for your maintenance page background
7. **Admin Notice** - Persistent reminder when maintenance mode is active

## Changelog

### 2.2.0
**Bug fixes**
* Fixed critical JavaScript bug: `const seconds` was declared twice inside `updateCountdown()`, causing a SyntaxError that silently crashed the countdown timer entirely
* Fixed `usmm_social_media_field_callback()` closing brace sitting outside PHP tags, causing raw PHP source code to be printed on the admin settings page and a fatal error that hid the save button
* Fixed maintenance message losing all HTML formatting on save: `wp_editor()` output was sanitized with `sanitize_text_field` which strips all tags — changed to `wp_kses_post`
* Fixed maintenance message displaying as escaped plain text on the frontend: output was passed through `esc_html()` instead of `wp_kses_post()`
* Fixed `uninstall.php` incomplete cleanup: only 4 of 13 options were removed on plugin deletion; the 9 options added in v1.3/v2.0 (custom CSS, social media URLs, countdown settings) were never deleted
* Fixed admin inline CSS being silently dropped: `wp_add_inline_style()` was called with the unregistered handle `usmm-admin`; changed to the already-enqueued `wp-color-picker` handle
* Fixed 404 on admin settings page: `wp_enqueue_script()` referenced `assets/js/admin.js` which did not exist; file created
* Fixed potential XSS in countdown JS: translation string was output with `_e()` directly inside a JavaScript single-quoted string; replaced with `echo esc_js( __(...) )`
* Fixed deprecated `current_time('timestamp')` (deprecated since WP 5.3); replaced with `current_time('U')`
* Fixed `date()` affected by runtime timezone in sanitize callback; replaced with `gmdate()`
* Replaced all remaining `_e()` calls in admin callbacks with `esc_html_e()` per WordPress coding standards

**WordPress.org compliance (Plugin Check)**
* Removed `Update URI` header — not permitted for plugins hosted on WordPress.org
* Changed text domain from `usmm` to `ultra-simple-maintenance-mode` to match the plugin slug (all 64 i18n call sites updated)
* Renamed language files to match the new text domain (`usmm-*` → `ultra-simple-maintenance-mode-*`)
* Moved dashicons stylesheet from a direct `<link>` tag to `wp_enqueue_style('dashicons')` per WordPress enqueueing standards
* Prefixed all template-local variables with `usmm_` to satisfy the `PrefixAllGlobals` rule
* Added `(int)` cast on integer values echoed into JavaScript
* Added `phpcs:ignore` annotation on raw CSS output (no WordPress escaping function exists for CSS content inside `<style>` tags)
* Updated `Tested up to` to 6.9
* Reduced tag count to 5 (WordPress.org limit)
* Shortened plugin short description to fit within the 150-character limit

### 2.0.0
* **MAJOR RELEASE**: Complete feature overhaul with stunning new design
* Added Social Media Integration (Facebook, Twitter, Instagram, LinkedIn, YouTube)
* Added Countdown Timer with real-time updates and beautiful display
* Added Custom CSS Editor with template variables guide
* Enhanced admin interface with better organization and visual design
* Improved maintenance page template with modern, responsive layout
* Added comprehensive template variables documentation
* Updated all translations and added new translatable strings
* Optimized JavaScript and CSS for better performance
* Improved security with enhanced input sanitization
* Updated version to 2.0.0 for WordPress.org submission

### 1.3.0
* Added Custom CSS editor for advanced styling
* Added Social Media Links feature (Facebook, Twitter, Instagram, LinkedIn, YouTube)
* Added Countdown Timer with estimated return time
* Added Template Variables Guide for developers
* Improved admin interface with better organization

### 1.2.0
* Added WordPress color picker for background color selection
* Added admin notice when maintenance mode is active
* Added proper 503 HTTP status code with Retry-After header
* Changed maintenance message field to textarea for multi-line messages
* Added uninstall.php to clean up options on plugin deletion
* Improved input sanitization and output escaping
* Fixed text domain consistency
* Fixed typo in settings description
* Removed unused code
* Added ABSPATH security checks to all PHP files

### 1.1.0
* Added option to display a custom maintenance page instead of redirecting to login
* Added customizable maintenance message
* Added site logo, title, and tagline display on maintenance page

### 1.0.0
* Initial release with basic maintenance mode functionality
