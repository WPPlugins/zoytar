=== Zoytar ===
Contributors: dhanainatechnologies
Tags: courses, lms, online courses, e-learning, education
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show your Zoytar courses, live classes, learning paths and academy catalogues on your WordPress site with one shortcode.

== Description ==

Zoytar is where educators, institutes and businesses sell and run their courses. This plugin puts what you sell on Zoytar onto your own WordPress site.

Add `[zoytar what="course:12"]` where a course should appear. It shows what a visitor to your Zoytar site would see, with its price, and every button opens it on your Zoytar site in a new tab to buy or enrol. The same works for a live class (`class:`), a learning path (`path:`) and a whole academy's catalogue (`academy:`).

* One shortcode per widget, copied from Embed widgets in your Zoytar studio.
* Each widget sizes itself to its content.
* Your Zoytar site decides where its widgets may be shown, so nobody else can put your catalogue on their pages.

You need a Zoytar account to use this plugin.

== Installation ==

1. Install and activate the plugin. If you downloaded it from Embed widgets in your Zoytar studio, your Zoytar site is filled in already; otherwise open Settings → Zoytar and enter your Zoytar site's address (it starts with https://).
2. In your Zoytar studio, open Embed widgets and add this WordPress site's address to where widgets may be shown.
3. Pick what to show, copy its WordPress shortcode, and paste it into a page or post (a Shortcode block in the block editor).

== Frequently Asked Questions ==

= Nothing shows where I put the shortcode =

Check that this site's address is listed under Embed widgets in your Zoytar studio, and that the shortcode was copied as it is. Signed-in editors see a short note on the page when the shortcode is not one Zoytar recognises; visitors see nothing.

= Can visitors buy inside my WordPress site? =

No. Every button opens the course on your Zoytar site in a new tab, where checkout, sign-in and learning happen.

== External services ==

This plugin shows content from your own Zoytar site, a service run by Dhanaina Technologies Private Limited.

* What is loaded: on each page with a `[zoytar]` shortcode, the visitor's browser loads the widget for that course, class, path or academy from the Zoytar site set under Settings → Zoytar, in a frame (the address `/wl-widget/…` on that site). The plugin itself sends nothing to Zoytar from your server.
* What the visitor's browser sends: the usual details of any web request to that site (such as the IP address, browser and the page it was loaded from), and nothing about them from WordPress.
* When: only when a page containing the shortcode is viewed.

Zoytar terms of use: https://zoytar.com/userterms
Zoytar privacy policy: https://zoytar.com/privacypolicy

== Changelog ==

= 1.1.0 =
* The widget is now a frame written by the shortcode, sized by a small script shipped in the plugin; nothing is loaded from elsewhere to run on your site.

= 1.0.0 =
* The [zoytar] shortcode and its settings page.
