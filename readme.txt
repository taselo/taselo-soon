=== Taselo Soon – Coming Soon & Maintenance Mode Page ===
Contributors: taselo
Tags: coming soon, maintenance mode, under construction, landing page, countdown
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A beautiful waiting page while your site is on the way, closed for works or on holiday. Free, all of it.

== Description ==

Taselo Soon shows visitors a waiting page instead of your site: a new site on the way, works in progress, the holidays, a day of stocktaking. You keep seeing the real site, and so do the people you choose.

Start empty, or from one of 99 ready examples: opening soon, closed for the holidays, works in progress, a new shop, back at three, moved to a new address, a private preview and many more. The first time, four steps take you from a new page to your visitors, and tick themselves as you go.

All of it is free. There is no Pro version, no locked option, no advert in your dashboard.

**100 layouts, one for each screen**

* With a picture: Poster, Big word, Split, Photo mosaic, Slideshow, Moving band, Magazine, Keyhole, Instant photos, Shop window, Gallery frame, Film strip, Phone story, Riso print, Shopping bag, Curtain up, Snow globe, Wanted poster, Front page, Folk frame, Sewn patch, Papered window, Sold out, Record sleeve.
* With effects: Glossy sky, Liquid glass, Spotlight, Folded letter, 3D card, Aurora, Holographic, Paper layers, Into focus.
* Words first: Minimal, Raw grid, Fanzine, Bento grid, The big date, Countdown, Wall calendar, Typewriter, Terminal, Shapes, Art deco, Monogram, Press start, A new chapter, Letterbox, Hourglass, Take a number, Shipping label, Chat.
* Openings and parties: Ribbon, Invitation, Coupon, Scratch card, Lights on, Launch, Balloons, Bunting.
* Food and drink: Chalkboard, Menu card, In the oven, Brewing, Wine label, Reserved, Letter board, Stamp card.
* Beauty and wellbeing: Mirror lights, Barber pole, Breathe, Bouquet.
* Work in progress: Building, Workshop wall, Old computer, Growing, Checklist, Blueprint, Puzzle, Fresh paint.
* Shop signs: Door sign, Shutter, Shop cat, Neon, Departures board, Hoarding, We have moved, Shop front.
* Closed for a while: Postcard, Note on the door, Back at, Luggage tag, Festive lights, Hours plate, Seasons, Gone fishing, Sleeping, Out of office, Beach, Library card.

Each screen has its own: a Poster on the computer, Minimal on the phone. Each layout has three quick styles, and your own styles are saved to use again.

**Coming soon, or closed for now**

Choose what the site is, and Google is told the right thing:

* Coming soon: a new site. Google is asked not to list the waiting page.
* Closed for now: works, holidays, a break. Google is told the site is unavailable for a while and when to come back, so it keeps its place in the results.

**Who sees the real site**

* You, and the roles you choose (editors, shop managers…), when logged in.
* Whoever has a preview link: for a client, a partner, a photographer. Each link has a name and, if you want, a last day and a password of its own; delete it and it stops working. With the Keyhole layout, visitors who know the password can type it on the waiting page and come in. After ten wrong passwords in ten minutes, one address on the internet has to wait.
* Pages you leave open stay visible to everyone, such as your terms. The privacy policy is always open.

**Closures planned ahead**

Holidays every year, every Sunday, a day of stocktaking: on those days the waiting page shows by itself, from midnight to midnight at the time of your site, and goes away after.

**Tell me when you open**

Visitors leave their email address, with a box to tick. The addresses stay on your site, in Sign-ups: search them, download them as CSV, delete them. When the page goes away, Soon can send one email to each of them, once, to say you are open. It waits an hour first, so turning Soon off for a moment sends nothing, and the first page of Soon shows when the emails go, with a button to keep them. Closures that come back (every Sunday, every year) send nothing. WordPress's privacy tools (export and erase personal data) find them too. In Settings you can also get an email at each new sign-up, sent from your own site, and show a small Log in button on the waiting page.

**What a waiting page can show**

Your logo, a heading and a few lines, a countdown to the opening day, how far the work is, a button, your phone, email, address and opening hours, and your social pages (Instagram, Facebook, TikTok, YouTube, WhatsApp).

**Light and quick**

The waiting page is not your theme: it is a small page of its own, with the letters of the visitor's device and nothing loaded from other sites. Pages kept by a cache plugin are emptied when you turn Soon on or off, and when a closure starts or ends. It moves gently (a sign swings, a shutter rises, a neon lights up), stops by itself within a few seconds, and stands still for visitors who asked their device for less movement. The Slideshow has a button to stop the pictures.

**The panel**

The same panel as every Taselo plugin: the page at the real size of a computer, tablet or phone, every change saved as a draft and undone with Ctrl/Cmd + Z, a search for any setting, and Publish when you are ready. The first page of Soon holds the switch that shows the waiting page, which page, the closures, the preview links and who sees the site. A small "Soon is on" in the admin bar reminds you that visitors see a waiting page.

== External services ==

By itself, this plugin does not connect to any outside service: the waiting page loads nothing from other sites, and nothing is sent anywhere (the only exception is a statistics code an administrator chooses to add, below). While it is shown, the site's content is not given out through the REST API either, except to who may see the real site.

The address on a waiting page, if you write one, is a link to Google Maps: nothing is sent to Google unless a visitor clicks it. [Google terms](https://policies.google.com/terms), [privacy](https://policies.google.com/privacy).

The links to your social pages, and the WhatsApp button (wa.me), are plain links: nothing is sent to those sites unless a visitor clicks them. [WhatsApp terms](https://www.whatsapp.com/legal/terms-of-service), [privacy](https://www.whatsapp.com/legal/privacy-policy).

If an administrator pastes the code of a statistics service in Settings (Statistics code), the waiting page loads that service, as its code says: what it collects and sends is set by that service and its terms. Soon adds nothing of its own and sends nothing when the field is empty, as it is at first.

== Installation ==

1. Install and activate the plugin.
2. Open Taselo → Soon and make a waiting page, empty or from an example.
3. Choose Publish, then turn Soon on: visitors see the waiting page, you keep seeing your site.

== Frequently Asked Questions ==

= Will I still see my site? =

Yes. Administrators always see the real site when logged in, and so do the roles you choose under Who sees the site. A small "Soon is on" in the admin bar reminds you.

= How do I show the site to a client who has no account? =

Make a preview link on the first page of Soon and send it. Whoever opens it sees the real site for 30 days on that device, or until you delete the link. Give the link a password, and with the Keyhole layout they can also type it on the waiting page.

= Does it hurt my place in Google? =

Choose "Closed for now" for works or holidays: the site answers "come back later" (503 with Retry-After), which is what Google asks for a short closure. "Coming soon" asks Google not to list the waiting page, for a site that is not out yet.

= Does it work with cache plugins? =

The waiting page is never kept in a cache, and when you turn Soon on or off the pages kept by WP Super Cache, WP Rocket, W3 Total Cache, WP Fastest Cache, LiteSpeed Cache, Breeze, Cache Enabler, SiteGround and WP Engine are emptied. With another cache, empty it after turning Soon on or off.

= Where do the email addresses go? =

Nowhere: they stay in your WordPress, in Sign-ups. Nobody is signed up without ticking the box, and your privacy policy is linked beside it.

= Is there a Pro version? =

No. Everything is in this plugin, free.

= Where is the source code? =

Our JavaScript and CSS files are minified one by one, under the same names, with [esbuild](https://esbuild.github.io). Their human-readable source, with the command that minifies them, is public on GitHub: [github.com/taselo/taselo-soon](https://github.com/taselo/taselo-soon). The tools that write the two generated files (`assets/css/tsl-tokens.css` and `languages/taselo-soon.pot`) are on GitHub too.

== Screenshots ==

1. A waiting page in the Poster layout, with the countdown and the sign-up.
2. The first page of Soon: the switch, the closures, the preview links.
3. The 100 layouts, in nine groups, one for each screen.
4. Door sign, Shop front and Gone fishing on a phone.

== Changelog ==

= 0.1.0 =
* First version: 100 layouts and 99 ready examples, Coming soon and Closed for now, preview links with passwords, roles and open pages, closures planned, sign-ups with the opening email, countdown and progress, contacts and social pages.
