=== SayFix AI Chat ===
Contributors: sayfixai
Tags: live chat, ai chatbot, customer support, chat widget, chatbot
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

AI support chat that learns your website, answers visitors in their language and hands the conversation to a person in one click.

== Description ==

SayFix adds an AI support chat to your WordPress site. The chat reads your pages, prices and FAQ, answers visitors around the clock in the language they write in, and passes the conversation to you when a person is needed.

* Answers from your own website and knowledge base.
* Replies in the visitor's language.
* You or your team can take over any conversation in one click.
* Contact requests and leads go to your email or Telegram.
* Use the built-in AI model or connect your own OpenAI, Anthropic, Gemini or self-hosted model.
* Position, theme, brand color, name, tagline and auto-open are set in the plugin.

This plugin only places the chat on your site. Conversations, the knowledge base and operators are managed in your SayFix account.

= You need a SayFix account =

Create an account at [sayfix.ai](https://sayfix.ai/?signup=1). A free plan is available. Add your site and copy its Platform ID into **Settings > SayFix Chat**.

== External services ==

This plugin connects to SayFix, a hosted chat service run by SayFix, to show the chat on your site.

* **What is loaded:** once you save a Platform ID, every page of your public site loads the chat script from https://sayfix.ai/widget.js. Nothing is loaded before that, and nothing is loaded in the WordPress admin.
* **What is sent:** the chat script sends your Platform ID, the address of the page the visitor is on, and the messages the visitor types in the chat to sayfix.ai so that the chat can answer. If a visitor enters a name, email or phone number in the chat, it is sent too.
* **Why:** to answer the visitor and to show the conversation to you in your SayFix dashboard.

SayFix terms of service: https://sayfix.ai/terms
SayFix privacy policy: https://sayfix.ai/privacy

== Installation ==

1. Install the plugin from **Plugins > Add New** and activate it.
2. Create a free account at sayfix.ai and add your website.
3. Copy the Platform ID from your SayFix dashboard (Settings, Integration).
4. Paste it in **Settings > SayFix Chat** and save. The chat appears on your site.

== Frequently Asked Questions ==

= Does the chat slow down my site? =

The chat script loads asynchronously at the end of the page, so it does not block your content from showing.

= My site uses a page cache. Why don't I see the chat? =

Clear your page cache after saving the Platform ID, so cached pages include the chat script.

= Which languages does the chat speak? =

It replies in the language the visitor writes in.

= Can I use my own AI model? =

Yes. In your SayFix dashboard you can connect your own API key for OpenAI, Anthropic, Gemini, OpenRouter and others, or a model on your own server.

= Where is my data stored? =

Conversations are stored by SayFix. See the privacy policy at https://sayfix.ai/privacy.

== Screenshots ==

1. The chat on a website.
2. The plugin settings page.

== Changelog ==

= 1.0.1 =
* Translations load from translate.wordpress.org: the text domain now matches the plugin slug.
* The chat script URL carries the plugin version, so browsers pick up a new release.
* The brand color field fits a full hex value.

= 1.0.0 =
* First release for the WordPress.org plugin directory: chat widget and its appearance settings.

== Upgrade Notice ==

= 1.0.1 =
Translations and the brand color field are fixed. Your settings are kept.

= 1.0.0 =
First release.
