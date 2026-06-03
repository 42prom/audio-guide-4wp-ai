<div align="center">

# 🎧 Audio Guide 4 WP + AI

### Multilingual, audio-first chat guide for WordPress — with an AI safety net

A WordPress plugin that turns a list of curated questions into a friendly, **voice-answered** conversation. Visitors pick their language, tap a suggested question, and hear a recorded **audio answer** (with optional image and video). Anything you didn't pre-record falls back to an **AI assistant**.

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b?logo=wordpress&logoColor=white)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/License-GPLv2%2B-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
![Version](https://img.shields.io/badge/Version-2.3.3-blue.svg)

</div>

---

## ✨ What it does

Audio Guide 4 WP + AI is built for museums, tours, exhibitions, product walkthroughs, FAQs, and any site where a **spoken answer** beats a wall of text. You curate the questions and record the answers; visitors just listen.

When a visitor types something you haven't covered, the plugin quietly hands off to an AI provider (OpenAI, DeepSeek, or OpenRouter) so no question goes unanswered.

## 🚀 Features

- 🗣️ **Audio-first answers** — attach a recorded voice answer to any suggested question, played inline with a clean audio control.
- 🌍 **Fully multilingual** — define your own languages with labels and flag emojis (ships with English 🇬🇧 + Russian 🇷🇺); the language picker and all content adapt automatically.
- 💬 **Curated suggestion questions** — build a tappable list of questions per language, with **nested follow-up questions** for guided, branching conversations.
- 🖼️ **Rich answers** — each answer can include an image and an embedded **YouTube** video alongside the audio and text.
- 👋 **Welcome message + welcome audio** — greet visitors per language, optionally with their own voice intro.
- 🤖 **AI fallback** — free-text questions are routed to your chosen AI provider so visitors always get a reply.
- 🎨 **Visual customizer** — set primary color, message bubble colors, text/title colors, link color, and border radius — no CSS required.
- 📱 **Mobile-first fullscreen mode** — a dedicated fullscreen layout that handles the mobile keyboard gracefully via the `visualViewport` API.
- 🧩 **Simple shortcode** — drop the experience onto any page with `[agwpai_fullscreen]`.
- 🔒 **Built with WordPress best practices** — nonces on every AJAX call, capability checks, input sanitization, and URL whitelisting for embeds.

## 🤖 Supported AI providers

| Provider | Notes |
|----------|-------|
| **OpenAI** | Default provider (e.g. `gpt-3.5-turbo`, `gpt-4o`). |
| **DeepSeek** | Cost-effective alternative. |
| **OpenRouter** | Access to many models through one API key. |

You bring your own API key — the plugin never ships with one.

## 📦 Installation

1. Download or clone this repository.
2. Copy the plugin folder into `wp-content/plugins/audio-guide-4wp-ai/`.
   > Tip: name the folder `audio-guide-4wp-ai` so the slug matches.
3. In the WordPress admin, go to **Plugins → Installed Plugins** and activate **Audio Guide 4 WP + AI**.
4. A new **Audio Guide 4 WP + AI** menu appears in the admin sidebar.

### From a ZIP

In **Plugins → Add New → Upload Plugin**, upload the `.zip` of this repository and activate it.

## ⚙️ Configuration

After activating, open the **Audio Guide 4 WP + AI** menu:

- **Dashboard** — overview and quick links.
- **Suggestions** — the heart of the plugin. Per language, set the welcome message and welcome audio, the chat title and input placeholder, then add suggestion questions. For each question attach an **audio answer**, optional **image**, optional **YouTube** video, written text, and **nested follow-up questions**.
- **Settings**
  - **General** — global behavior.
  - **AI** — choose your provider (OpenAI / DeepSeek / OpenRouter), enter your API key, and pick a model/temperature for the free-text fallback.
  - **Appearance** — colors, link color, and border radius for the widget.

## 🧩 Usage

Create a page and add the shortcode:

```
[agwpai_fullscreen]
```

The page renders a fullscreen, mobile-friendly chat guide. Visitors:

1. Pick a language.
2. See your welcome message (and hear the welcome audio, if set).
3. Tap a suggested question → hear the recorded audio answer, see any image/video, and drill into follow-up questions.
4. Or type freely → the AI fallback answers.

## 🗂️ How content is stored

Suggestion content lives in the `agwpai_suggestions` option, keyed by language code. Conversations are logged to the `{prefix}_agwpai_conversations` table. Enabled languages are stored in `agwpai_languages`.

## 🛠️ For developers

- **Text domain:** `audio-guide-4wp-ai` (translations in `/languages`)
- **PHP namespace:** `AudioGuide4WP`
- **Constant prefix:** `AGWPAI_`
- **Function / option / hook prefix:** `agwpai_`
- **Requires:** WordPress 5.8+, PHP 7.4+

```
audio-guide-4wp-ai/
├── admin/        # Admin pages, settings, suggestions UI, assets
├── includes/     # Core: loader, plugin, conversation manager, router,
│   │             #       DB schema, AI providers, utilities
│   ├── core/
│   ├── db/
│   ├── integrations/ai/   # OpenAI, DeepSeek, OpenRouter providers
│   └── utils/
├── public/       # Frontend widget, shortcode, fullscreen template, assets
├── languages/    # .pot translation template
└── audio-guide-4wp-ai.php   # Plugin bootstrap
```

## ❓ FAQ

**Do I need an AI API key?**
Only if you want the free-text fallback. The curated audio answers work without any AI key.

**Can I add more languages?**
Yes — add any language with its own label and flag in the Suggestions screen. The frontend picks them up automatically.

**What audio formats are supported?**
Any audio file you can upload to the WordPress Media Library and that the browser's `<audio>` element can play (MP3 is the safe default).

**Is visitor data sent anywhere?**
Free-text messages are sent to the AI provider you configure. Curated audio answers are served entirely from your site.

## 📄 License

Released under the [GPL v2 or later](https://www.gnu.org/licenses/gpl-2.0.html).

## 👤 Author

**Mikheili Nakeuri** — [github.com/42prom](https://github.com/42prom)
