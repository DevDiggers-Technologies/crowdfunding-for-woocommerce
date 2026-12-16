=== Crowdfunding for WooCommerce – Fundraising Campaigns, Reward Tiers & Donations ===
Contributors: devdiggers
Plugin URI: https://devdiggers.com/product/woocommerce-crowdfunding/
Author: DevDiggers
Author URI: https://devdiggers.com/
Tags: crowdfunding, fundraising, donation, kickstarter, woocommerce crowdfunding
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
WC requires at least: 9.0
WC tested up to: 11.3
Stable tag: 1.1.2
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Run crowdfunding and fundraising campaigns in WooCommerce: goals, reward tiers, a progress bar, countdown and a backer wall, Kickstarter style.

== Description ==

You want to raise money for a project, a cause or a product that does not exist yet. A donation button does not show how close you are, and a separate fundraising platform takes a cut and sends your supporters somewhere else.

**Crowdfunding for WooCommerce** is a free **[WooCommerce crowdfunding plugin](https://devdiggers.com/product/woocommerce-crowdfunding/)** that turns any campaign into a page on your own store. Set a goal and an end date, add reward tiers, and supporters pay through your normal WooCommerce checkout, so every payment gateway you already use keeps working. The campaign page shows the money raised, a progress bar, a countdown and everyone who backed it.

There is no platform fee and no account to create. Contributions are ordinary WooCommerce orders in your own database, and campaign and supporter data never leave your store.

https://www.youtube.com/watch?v=xvV1eVdfk6U

= Quick links =

* [Documentation](https://docs.devdiggers.com/woocommerce-crowdfunding/)
* [Support](https://wordpress.org/support/plugin/devdiggers-crowdfunding-for-woocommerce/)
* [Source code on GitHub](https://github.com/DevDiggers-Technologies/crowdfunding-for-woocommerce)
* [Free Demo](https://demo.devdiggers.com/crowdfunding-for-woocommerce/)
* [Pro Demo](https://demo.devdiggers.com/woocommerce-crowdfunding/)
* [Free vs Pro Comparison](https://devdiggers.com/product/woocommerce-crowdfunding/#free-vs-pro)
* [Upgrade to Pro](https://devdiggers.com/product/woocommerce-crowdfunding/)

= Who it is for =

* Schools, clubs and charities collecting money for a project
* Stores that pre-sell a new product and only build it once enough people back it
* Creators who want a campaign page on their own site instead of a third party platform
* Anyone who wants a donation page that shows real progress

= How it works =

1. Create a campaign under **Crowdfunding > Campaigns**: a story, a cover image, a goal, an end date and as many reward tiers as you need.
2. Put `[ddwccf_campaigns]` on a page, or link straight to the campaign.
3. Supporters pick a reward, choose an amount and pay through your WooCommerce checkout.
4. As soon as the order is paid, the contribution counts toward the goal. If the order is cancelled, refunded or fails, it comes off again.

= What the free plugin does =

=== Campaign page ===

* Amount raised, goal and a progress bar at the top of the product page
* Funded percentage, supporter count and days left
* A live countdown to the end date
* The organiser's name and avatar
* Story, Rewards and Supporters tabs in place of the usual product tabs
* Share buttons for Facebook, X, WhatsApp, LinkedIn, email and copy link
* Your own accent color for the progress bar and highlights

=== Giving ===

* Fixed contributions, or supporters choose the amount with quick pick buttons such as $10, $25, $50 and $100
* A minimum per campaign and an optional maximum per contribution
* Reward tiers, as many per campaign as you need, each with a minimum amount, an optional quantity limit and an estimated delivery date. Limited rewards show how many are left and switch to Sold out on their own.
* Anonymous giving that hides the name from the public supporters wall
* A short public message of support
* Limit which payment gateways are offered when the cart holds a contribution
* Close a campaign automatically once it reaches its goal, or let it keep raising until the end date

=== Supporters ===

* A supporters wall with recent supporters, amounts and messages. It shows first name and last initial only.
* A **Backed Campaigns** page in My Account where supporters follow every campaign they backed

=== Admin ===

* **Dashboard**: amount raised, contributions, supporters, average contribution and success rate with period comparison, a trend chart, campaign status, top campaigns, recent contributions and campaigns ending soon
* **Campaigns**: progress, supporters, end date and status for every campaign, with search, sorting and bulk enable, disable and trash
* **Contributions**: every contribution with its order status, reward, message and whether it counts toward the goal, filterable by campaign
* **Setup wizard** that gets a new store ready in a few steps

=== Emails ===

Four notifications, each with its own on and off switch and your own subject, heading and message with placeholders such as {campaign_name}, {amount} and {supporter_name}. They use your WooCommerce email design:

* Thank you to the supporter
* New contribution to the organiser
* Goal reached
* Campaign ended

=== Shortcodes ===

* `[ddwccf_campaigns]` shows a grid of campaign cards, with options for columns, limit, order, status, pagination and hand picked IDs
* `[ddwccf_campaign id="123"]` shows the card of one campaign

=== AI assistants (MCP) ===

Ask Claude, ChatGPT, Cursor, VS Code or any MCP client about your campaigns in plain words: "How is my crowdfunding doing this month?", "Which campaigns will miss their goal?", "Who backed this campaign?"

* Tools for an overview, campaigns with their progress (raised against goal, backers, days left), one campaign with its reward tiers, the backers of a campaign and the campaigns ending soon with their pace
* A Campaign performance review prompt
* Optional: let the assistant extend a campaign's end date or enable or disable a campaign, logged under WooCommerce > Status > Logs
* Store managers only, managed in DevDiggers Plugins > AI & MCP with an on and off switch per plugin and per write tool (write tools start off)
* Needs WordPress 6.9 or later and the MCP Adapter, which WooCommerce 10.3 and later bundles. Developers can change the tools with the `ddwccf_mcp_abilities` filter.

= Free vs Pro =

The free plugin is a complete way to run your own campaigns. [Pro](https://devdiggers.com/product/woocommerce-crowdfunding/) turns your store into a fundraising platform where customers run campaigns too. Inside the free plugin you can see each Pro feature where it would sit, marked PRO.

=== Customer campaigns (Pro) ===

* Customers start and manage their own campaigns from My Account, with a sectioned editor and image upload.
* Approve new campaigns before they go live, exclude roles and limit how long a campaign can run.
* Creators see their supporters and request a payout once their campaign closes.

=== Payouts and fees (Pro) ===

* A platform fee as a percentage or fixed amount, with an override per campaign.
* "Cover the fee" so supporters can add the fee on top and the creator gets the full gift.
* Payout requests you mark as paid or reject, or pay straight into the creator's DevDiggers Wallet.

=== Kickstarter style funding (Pro) ===

* **All or nothing** campaigns that only release the money when the goal is met, with one click refunds of every supporter when it is missed.
* **Stretch goals** marked on the progress bar.
* **Campaign updates** in an Updates tab, emailed to every supporter in the background.

=== Discovery and sharing (Pro) ===

* A filterable campaigns page with search, category, status and sort filters.
* Campaign categories and featured campaigns.
* An embed code that puts a live campaign card on other websites.
* Share button shape, style, size and label options.

=== Management (Pro) ===

* A Needs Attention list for approvals, payouts and refunds.
* CSV export of campaigns and contributions.
* Six more email notifications for the Pro features: campaign submitted, campaign approved, campaign update and the three payout emails.

== Installation ==

= Automatic installation =

1. In your WordPress admin, go to **Plugins > Add New**.
2. Search for "Crowdfunding for WooCommerce".
3. Click **Install Now**, then **Activate**.

= Manual installation =

1. Download the plugin zip.
2. Go to **Plugins > Add New > Upload Plugin** and upload the zip.
3. Activate the plugin.

= After activating =

The setup wizard opens. Then create your first campaign under **Crowdfunding > Campaigns > Add Campaign** and add `[ddwccf_campaigns]` to a page, since campaigns are hidden from the shop.

= Requirements =

* WordPress 6.5 or later
* WooCommerce 9.0 or later
* PHP 7.4 or later

== Frequently Asked Questions ==

= Which payment gateways work? =

All of them. Contributions go through the normal WooCommerce checkout, so any gateway your store uses accepts them. You can limit which gateways are offered for contributions under Configuration > Contributions.

= When does a contribution count toward the goal? =

When its order is paid, which means Processing or Completed. It is removed again if the order is cancelled, refunded or fails, and an order is never counted twice.

= Are campaigns shown in my shop? =

No. Campaigns are hidden from the shop and search, so they never mix with your products. Use the `[ddwccf_campaigns]` shortcode to list them on a page.

= Can supporters give anonymously? =

Yes, when you allow it. Their name is hidden from the public supporters wall, while you still see who gave.

= Can supporters choose how much to give? =

Yes. Choose "Supporters choose the amount" on a campaign and set a minimum. Quick pick amounts are set under Configuration > Contributions.

= How many reward tiers can a campaign have? =

As many as you like. Each tier has a minimum amount, an optional quantity limit and an estimated delivery date.

= Can customers create their own campaigns? =

That is part of Pro, together with approvals, platform fees and creator payouts. In the free plugin you create every campaign from the admin and can name any user as its organiser.

= Does it work with the block checkout and HPOS? =

Yes. It works with the classic and block checkout and with WooCommerce High Performance Order Storage (HPOS).

= Will my campaigns be kept if I upgrade to Pro? =

Yes. Pro uses the same campaigns, contributions and settings, so nothing has to be set up again.

= Do I need a Kickstarter, GoFundMe or PayPal account? =

No. Campaigns live on your own WooCommerce store and are paid through the gateways you already use, so there is no platform fee and nothing to sign up for. Unlike Kickstarter, the free plugin does not hold money back until a goal is met. That all or nothing mode is part of Pro.

= Can I translate the plugin? =

Yes. Every string is translatable, and a `.pot` file ships in the `i18n` folder.

== Screenshots ==

1. Campaign page with a progress bar, countdown and reward tiers.
2. Dashboard with amount raised, contributions, supporters, success rate and a daily trend.
3. Contribution form with reward tiers, quick pick amounts and a message.
4. Supporters wall listing backers, amounts and messages.
5. Campaigns list with raised amount, supporters, end date and status.
6. Contributions list with supporter, campaign, amount and reward.
7. Contribution settings for button label, preset amounts and gateways.
8. Display settings for countdown, supporters wall and campaign tabs.
9. Setup wizard that sets the defaults in a few steps.

== External services ==

Campaigns, contributions and supporter details are stored in your WordPress database, and notifications go out through the WooCommerce mailer. The plugin has no licence checks, no update checks and no tracking. It connects to the outside services below only in the situations described, and none of them receives campaign, order or customer data.

**1. Gravatar (avatar images)**

* What it is: Gravatar, the avatar service run by Automattic, used through WordPress core's `get_avatar()`.
* What it is used for: Showing the organiser's avatar on campaign pages, and supporter and user avatars on the admin screens. This is standard WordPress behaviour.
* When data is sent: When one of those pages is viewed and avatars are turned on under **Settings > Discussion**. Turning avatars off there stops the requests.
* What data is sent: A hash of the person's email address inside the image URL, plus the usual details of the viewer's browser request, such as IP address and user agent.
* Terms of Service: https://gravatar.com/tos
* Privacy Policy: https://gravatar.com/privacy

**2. Share buttons**

The share buttons are plain links. Nothing is loaded from the networks until a visitor clicks one, which opens that network's share page in a new tab with the campaign title and link. No tracking scripts are added.

* Facebook: https://www.facebook.com/privacy/policy/
* X: https://x.com/en/privacy
* WhatsApp: https://www.whatsapp.com/legal/privacy-policy
* LinkedIn: https://www.linkedin.com/legal/privacy-policy

The bundled DevDiggers framework, which draws the admin screens, can connect to the two DevDiggers services below. Both are off until an administrator asks for them, and both run only inside the WordPress admin.

**3. DevDiggers extensions list (opt in)**

* What it is: A read only API on devdiggers.com that returns the public list of DevDiggers extensions.
* What it is used for: Showing the list on the **DevDiggers Plugins > Extensions** admin page.
* When data is sent: Only after an administrator clicks **Load extensions from devdiggers.com** on that page. Until then the page makes no request and shows a link to the list on devdiggers.com instead. The response is cached for a day, and **Stop loading it** at the bottom of the page turns the requests off again and clears the cache.
* What data is sent: A standard request from your server, which reveals its IP address and a "DevDiggers Framework" user agent. Once the list is shown, the administrator's browser also loads each extension's image from devdiggers.com. No personal data and no store data are sent.
* Endpoint: https://devdiggers.com/wp-json/ddwcs/v1/plugins

**4. DevDiggers newsletter (opt in)**

* What it is: A contact and newsletter endpoint on devdiggers.com.
* What it is used for: Adding your email address to the DevDiggers newsletter, only if you choose to subscribe.
* When data is sent: Only when an administrator types an email address into the newsletter form on the **DevDiggers Plugins > Dashboard** page and clicks Subscribe. Nothing is sent automatically.
* What data is sent: The email address you enter and your site URL.
* Endpoint: https://devdiggers.com/?fluentcrm=1&route=contact

Both DevDiggers services are provided by DevDiggers under its Terms and Conditions (https://devdiggers.com/terms-and-conditions/) and Privacy Policy (https://devdiggers.com/privacy-policy/).

== Source code and build tools ==

The admin and storefront JavaScript and CSS in `assets/` are compiled from the human readable source in the `src/` folder, which ships with the plugin. The full source, including the build configuration, is also published on GitHub:

https://github.com/DevDiggers-Technologies/crowdfunding-for-woocommerce

To build the assets from source:

1. Run `npm install` to install the build dependencies listed in `package.json`.
2. Run `npm run build` to compile the production assets into `assets/js` and `assets/css`.

The build configuration is in `webpack.config.js` and `babel.config.js`.

The admin screens share the bundled DevDiggers Framework. The human readable source of its compiled files in `devdiggers-framework/assets/js` and `devdiggers-framework/assets/css` (framework, dashboard, dashboard analytics, setup wizard, review notice and the AI & MCP page) is in the same GitHub repository under `devdiggers-framework/src`, with its own `package.json`, `webpack.config.js` and `babel.config.js`. To rebuild them, clone the repository, then run `npm install` and `npm run build` inside the `devdiggers-framework` folder.

Two third party libraries used by the admin screens ship unmodified under the MIT licence inside `devdiggers-framework/assets/js/`: Chart.js (https://www.chartjs.org) and Select2 (https://select2.org).

== Changelog ==

= 1.1.2 - 2026-12-17 =
* Fixed: With a DevDiggers Pro plugin active, the site could stop with "Class DevDiggers_Notifications not found" or "Call to undefined function ddfw_register_plugin_for_updates()" when this plugin carried a newer DevDiggers framework than the Pro plugin. The Pro plugin's framework now always runs when one is active (DevDiggers framework 1.3.2).

= 1.1.1 - 2026-12-16 =
* New: A Search button in the plugin header (or press Ctrl/Cmd + K) that finds campaigns, contributions and settings from any plugin screen.
* Improved: Updated the DevDiggers framework to 1.3.1. Notices on the plugin screens are easier to read, and the Settings saved message no longer ends with a stray "Dismiss this notice."
* Fixed: With a DevDiggers Pro plugin active on the same site, opening the Crowdfunding dashboard no longer sends you to a License tab this plugin does not have.
* Security: The AI & MCP connection checks its nonce first, sanitizes every OAuth field and every value sent from the Try panel, and the Try panel only runs a tool the user is allowed to use.
* Security: Dashboard headers no longer load avatars from Gravatar.

= 1.1.0 - 2026-11-24 =
* New: AI assistants (MCP). Ask Claude, ChatGPT, Cursor, VS Code or any MCP client about your campaigns: an overview, progress against goal, reward tiers, backers and campaigns ending soon, plus a Campaign performance review prompt.
* New: Optional AI tools to extend a campaign's end date or enable or disable a campaign. They stay off until you allow them.
* New: DevDiggers Plugins > AI & MCP page. Connect Claude, ChatGPT, Claude Code, Codex, Cursor, VS Code or any MCP client by signing in and clicking Allow, with an on and off switch per plugin and per write tool, a Try panel and an activity log.
* Improved: Updated the DevDiggers framework to 1.3.0. The title bar with Save stays visible on edit screens while you scroll on desktop, and admin charts and pickers keep working when a theme or plugin replaces the shared Select2 script.

= 1.0.0 - 2026-10-17 =
* New: Crowdfunding and donation campaigns with a goal, an end date or both.
* New: Fixed or "choose your amount" contributions with quick pick amounts.
* New: Reward tiers with quantity limits and delivery dates, as many per campaign as you need.
* New: Option to remove or rename the "No reward" choice.
* New: Campaign progress card, countdown, Story, Rewards and Supporters tabs.
* New: Supporters wall with messages and anonymous giving.
* New: Share buttons and a Backed Campaigns page in My Account.
* New: Dashboard, Campaigns and Contributions screens and a setup wizard.
* New: Four email notifications with editable subject, heading and message, and two shortcodes.

== Upgrade Notice ==

= 1.1.2 =
Fixes a fatal error on sites that also run a DevDiggers Pro plugin. Recommended update.

= 1.1.1 =
Adds header search, the DevDiggers framework 1.3.1 and security hardening for the AI & MCP connection. Recommended for all users.

= 1.1.0 =
Adds AI assistant (MCP) tools for your campaigns and the DevDiggers AI & MCP page.

= 1.0.0 =
First release.
