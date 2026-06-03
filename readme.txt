=== Audio Guide 4 WP + AI ===
Contributors: 42prom
Author URI: https://github.com/42prom
Tags: audio guide, multilingual chat, voice answers, ai chatbot, tour guide
Requires at least: 5.8
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 2.3.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Multilingual, audio-first chat guide for WordPress. Visitors tap curated questions and hear recorded voice answers, with an AI fallback for free text.

== Description ==

Audio Guide 4 WP + AI turns a curated list of questions into a friendly, voice-answered conversation. Visitors pick their language, tap a suggested question, and hear a recorded audio answer with optional image and video. Anything you didn't pre-record falls back to an AI assistant.

Ideal for museums, tours, exhibitions, product walkthroughs, and rich FAQs.

**Highlights**

* Audio-first answers attached to each suggested question.
* Fully multilingual with custom languages, labels, and flag emojis.
* Curated suggestion questions with nested follow-up questions.
* Rich answers: audio, image, embedded YouTube video, and text.
* Per-language welcome message and welcome audio.
* AI fallback via OpenAI, DeepSeek, or OpenRouter (bring your own key).
* Visual customizer for colors and border radius — no CSS needed.
* Mobile-first fullscreen mode that handles the on-screen keyboard.
* Drop it on any page with the `[agwpai_fullscreen]` shortcode.

== Installation ==

1. Upload the `audio-guide-4wp-ai` folder to `/wp-content/plugins/`, or install the ZIP via Plugins → Add New → Upload Plugin.
2. Activate the plugin through the Plugins menu in WordPress.
3. Open the Audio Guide 4 WP + AI menu and configure Suggestions, Settings, and Appearance.
4. Add the `[agwpai_fullscreen]` shortcode to a page.

== Frequently Asked Questions ==

= Do I need an AI API key? =
Only for the free-text fallback. Curated audio answers work without any AI key.

= Can I add more languages? =
Yes. Add any language with its own label and flag on the Suggestions screen; the frontend updates automatically.

= What audio formats are supported? =
Any audio the WordPress Media Library accepts and the browser can play (MP3 recommended).

== Changelog ==

= 2.3.3 =
* Rebranded to Audio Guide 4 WP + AI.

== Upgrade Notice ==

= 2.3.3 =
Rebranded release.
