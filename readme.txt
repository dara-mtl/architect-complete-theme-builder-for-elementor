=== Architect - Complete Theme Builder for Elementor ===
Contributors: nomade123456
Donate link: https://wpsmartwidgets.com/donate/
Tags: elementor, theme builder, header, footer, popup
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Requires Plugins: elementor
Stable tag: 1.1.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A theme builder for the free version of Elementor. Build headers, footers, single and archive templates, and popups with display conditions.

== Description ==

Architect adds a theme builder to the free version of Elementor. Design your own headers, footers, single and archive layouts and popups with Elementor without restrictions.

It works without Elementor Pro. If Elementor Pro is active, Architect steps aside and only its widgets and dynamic tags remain (see below).

= Theme Builder =

* Five template types: **Header**, **Footer**, **Single**, **Archive** and **Popup**.
* **Display Location** conditions, to include or exclude: Entire Site, Front Page, 404 Page, All Singular, Single of any post type, specific pages and posts, All Archives, Blog Archive, Search Results, Author Archive, Date Archive, post type archives, taxonomy archives and specific terms.
* Preview a Single template against any real post.
* Page Layout (Default, Full Width, Canvas) and Hide Title settings for Single and Archive templates.
* Templates follow your translation plugin: WPML and Polylang are supported.

= Popup Builder =

* Entrance and exit animations, position, width, height, margin, background, border, border radius, box shadow, overlay color and a styled close button.
* Triggers: on page load, after a delay, on scroll to a percentage, or on click of any CSS selector.
* Limit how many times a popup is shown to each visitor's browser.
* Prevent page scrolling, close on overlay click or Escape, and close other popups first.
* Add the `archt-popup-close` class to any widget to turn it into a close button.

= Element Display Conditions =

Available on Elementor v3 and v4 elements.

* Show or hide any widget or container based on a custom field, a dynamic tag or a shortcode. A plain field key is read from the current post, or from the term or user on their archives.
* Operators: equal, not equal, less than, greater than, empty, not empty, contains and doesn't contain.
* Match all conditions or any of them.
* **Fallback Content:** show other content in place of the element when its conditions aren't met.

= Custom CSS and Custom Attributes =

Available on Elementor v3 elements.

* Custom CSS in the Advanced tab of your elements.
* Custom attributes per element, written as `key|value`.

= Widgets =

* **Single:** Post Title, Featured Image, Post Content, Post Excerpt, Post Meta, Post Navigation.
* **Archive:** Archive Title, Archive Description, Posts Loop, Archive Pagination.
* **Navigation Menu:** horizontal, vertical or expanded (sidebar) layout, dropdowns, hover effects, animations and optional schema markup.

= Dynamic Tags =

* **Site:** Site Title, Site Tagline, Site Logo, Site URL.
* **Archive:** Archive Title, Archive Description, Archive URL.
* **Post:** Post Title, Post URL, Post Date, Post Excerpt, Post Content, Post Featured Image, Post Terms, Pages URL.
* **Custom data:** Custom Field, Image Custom Field, Repeater, Shortcode, Author Meta, User Meta, Taxonomy Meta.

The post and custom data tags are shared with [Better Post & Filter Widgets for Elementor](https://wordpress.org/plugins/better-post-filter-widgets-for-elementor/). When both plugins are active, each tag is registered only once.

= Pairs with Better Post & Filter Widgets =

Architect builds the structure of your site. [Better Post & Filter Widgets for Elementor](https://wordpress.org/plugins/better-post-filter-widgets-for-elementor/), from the same developer, is also free and brings the content: post, user and taxonomy grids and carousels, free loop grids, and AJAX filtering by taxonomy, custom field, ACF or WooCommerce data. Put its post and filter widgets in an Architect archive template to build a filterable blog, directory or catalog without Elementor Pro.

= AI Assistants (MCP) =

Architect adds abilities to the WordPress Abilities API, so AI assistants connected through Elementor's MCP server or the WordPress MCP Adapter can build with it:

* List, create, update and delete Header, Footer, Single, Archive and Popup templates, and set where they display.
* List the available widgets, read a widget's controls, and read, add, update, move, duplicate and delete elements inside a template or page.

Requires WordPress 6.9 or later and an MCP server. Every ability checks the user's permissions, and the template abilities are only available when Elementor Pro is inactive.

= Compatibility =

* **Elementor v4:** atomic widgets and Global Classes render correctly inside every template, and the widgets and dynamic tags work in both v3 and v4. Display Conditions apply to v3 and v4 elements. Custom CSS and Custom Attributes apply to v3 elements.
* **Elementor Pro:** when Pro is active, the theme builder, popups, Custom CSS and Custom Attributes step aside so nothing conflicts.
* **Themes:** on classic themes, only the theme's site header and footer are swapped for your templates, so its page wrappers and layout stay intact.

= Developers =

Action hooks `archt/header/before`, `archt/header/after`, `archt/footer/before` and `archt/footer/after` let themes and plugins add markup around your header and footer. Filters are available for the blocked custom attributes (`archt/element/attributes/black_list`), the Custom CSS capability (`archt/custom_css/capability`), the archive title (`archt/core_elements/get_the_archive_title`), the taxonomies offered by the Post Terms tag (`archt_taxonomy_args`) and the layout notes given to AI assistants about a widget (`archt/mcp/layout_guidance`). Display locations can be extended with `archt/display_conditions/options` and `archt/display_conditions/match`, and the actions `archt/content/before` and `archt/content/after` run around Single and Archive templates. The unsupported WooCommerce integration is turned on with `archt/woocommerce/enable` (see the FAQ). The Navigation Menu supports the standard WordPress menu filters, such as `nav_menu_link_attributes` and `nav_menu_css_class`.

= Documentation =

Guides and the full list of settings are on the [Architect documentation](https://wpsmartwidgets.com/doc/architect-theme-builder-for-elementor/).

= Contributing =

Architect is open source and is developed in the open on [GitHub](https://github.com/dara-mtl/architect-complete-theme-builder-for-elementor). Bug reports, test results on your themes and setups, translations and code contributions are welcome.

== Installation ==

1. Make sure Elementor is installed and active.
2. Go to Plugins > Add New, search for "Architect - Complete Theme Builder for Elementor", then click Install Now and Activate. To install a downloaded copy, use Plugins > Add New > Upload Plugin.
3. Go to Templates > Saved Templates > Add New and choose Header, Footer, Single, Archive or Popup.
4. Build the template with the Elementor editor.
5. Open the Conditions tab in the editor panel and set Display On under Display Location.

== Frequently Asked Questions ==

= Does Architect require Elementor Pro? =

No. Architect works with the free version of Elementor 3.0 or later.

= What happens if I also have Elementor Pro? =

Elementor Pro has its own theme builder, so Architect steps aside. The theme builder, popups, Custom CSS and Custom Attributes come from Elementor Pro. Architect's widgets and dynamic tags stay available.

= Can I replace my theme's header and footer? =

Yes. Create a Header or Footer template and set its Display Location, for example Entire Site. Where no header or footer template applies, your theme's own is used.

= What if two templates match the same page? =

Only one header, footer and Single or Archive template is used per page. If two templates of the same type match, the most recently created one is used. Use Do Not Display On to keep templates from overlapping. Popups are different: every popup whose Display Location matches will be available on the page.

= Does it support custom post types? =

Yes. You can build a Single template for any public post type, and archive templates for post type archives and taxonomy archives.

= Does it support WooCommerce? =

Not officially. Architect doesn't include WooCommerce widgets, such as product price, add to cart or product gallery, and WooCommerce pages are not tested. Because Single templates work for any public post type, you may be able to build a basic product layout with the general widgets and dynamic tags, but it isn't supported.

For developers, an unsupported WooCommerce integration can be turned on with `add_filter( 'archt/woocommerce/enable', '__return_true' );`. It adds Order Received and Order Pay locations, lets content templates assigned to the Cart, Checkout and order pages replace them, wraps Single Product templates in WooCommerce's product markup and notices, and adds a Product Gallery dynamic tag. A template replacing the cart or checkout must contain the Post Content widget, which prints WooCommerce's own cart or checkout.

WooCommerce support is something the maintainers can't take on alone. If you would like to help, see Contributing above.

= Can I contribute a feature? =

Yes. Architect is open source, and contributions are welcome on [GitHub](https://github.com/dara-mtl/architect-complete-theme-builder-for-elementor). Open an issue to discuss an idea first, or send a pull request.

= Does it work with Elementor v4? =

Yes. Atomic widgets and Global Classes render in every template, and Architect's widgets and dynamic tags work in v4. Display Conditions work on v3 and v4 elements. Custom CSS and Custom Attributes apply to v3 elements.

= Which translation plugins are supported? =

WPML and Polylang. Templates assigned to a page or term show on its translation.

= How do I add custom CSS? =

It works the same way as in Elementor Pro. Open any widget or container in Elementor, go to its Advanced tab and find the Custom CSS section. Use the `selector` keyword to target the element.

= Where do I get help? =

See the [documentation](https://wpsmartwidgets.com/doc/architect-theme-builder-for-elementor/), or ask in the plugin's support forum.

== Screenshots ==

1. Choosing where a template appears, in the Conditions tab.
2. Building a header with the Navigation Menu widget.
3. A Single template, previewed with a real post.
4. An archive template with the Posts Loop widget.
5. The popup triggers and animation settings.
6. Display Location column in Saved Templates.

== Changelog ==

= 1.1.0 =
* New: Display Conditions for Elementor v4 elements.
* New: Fallback Content for display conditions, shown in place of an element when its conditions aren't met.
* New: Border, Border Radius and Box Shadow for the popup box.
* New: Add abilities for AI assistants over MCP, to manage templates, display locations and v3 elements.
* New: `archt/mcp/layout_guidance` filter.
* New: an unsupported, opt-in WooCommerce integration for developers, turned on with the `archt/woocommerce/enable` filter.
* New: `archt/display_conditions/options`, `archt/display_conditions/match` and `archt/theme_builder/woocommerce_page_templates` filters, and `archt/content/before` and `archt/content/after` actions.
* Fix: elements with display conditions are no longer served from Elementor's element cache, so their conditions are checked on every visit.
* Fix: the footer template is listed in the admin bar's Edit with Elementor menu.
* Tweak: coding standards cleanup.

= 1.0.0 =
* First public release.
* Header, Footer, Single, Archive and Popup templates with Display Location conditions, in their own editor tab.
* Reminder when publishing a template with no Display Location, and a Display Location shortcut in the Publish menu.
* Display Location column in Templates > Saved Templates.
* Popup builder with animations, position, size, margin, background, overlay, close button, and load, delay, scroll, click and frequency triggers.
* Element display conditions based on custom fields or shortcodes, outlined in the editor.
* Custom CSS and Custom Attributes for Elementor v3 elements.
* Single and Archive widgets, a Navigation Menu widget with horizontal, vertical and expanded layouts, and Site, Archive and Post dynamic tags.
* Elementor v4 atomic styles and Global Classes render in every template.
* Action hooks `archt/header/before`, `archt/header/after`, `archt/footer/before` and `archt/footer/after`.
* Compatible with WPML and Polylang.

== Upgrade Notice ==

= 1.1.0 =
Display Conditions now work on Elementor v4 elements, with Fallback Content on v3 and v4. Adds popup border and shadow, and MCP abilities for AI assistants.

= 1.0.0 =
First public release of Architect - Complete Theme Builder for Elementor.
