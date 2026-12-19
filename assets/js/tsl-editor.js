/**
 * The panel of taselo.soon: the waiting page as visitors will see it, its words, few and clear choices; and on the
 * first page of Soon, the switch that shows it instead of the site, with the closures planned, the preview links and
 * who keeps seeing the real site.
 *
 * - Every change is saved by itself as a draft, and can be undone (Ctrl/Cmd + Z).
 * - The preview is the waiting page alone, at the real size of a computer, tablet or phone.
 * - The options come from the product (Plugin.php: all_options).
 *
 * Its common parts are the panel every Taselo plugin shares (shared/js/tsl-panel.js, shared/css/tsl-panel.css). No build step.
 */
( function () {
	'use strict';

	const D = window.taseloEditor;
	const root = document.querySelector( '[data-tsl-editor]' );
	if ( ! D || ! root ) {
		return;
	}
	// The panel every Taselo plugin shares (shared/js/tsl-panel.js): helpers, messages, windows, menus, the frame.
	const P = window.TaseloPanel( { D, root, key: 'taseloSoon', watch: ( fn ) => watchers.push( fn ), icons: {
		mail: 'M3 6h18v12H3zM3 7l9 6 9-6',
		numbers: 'M5 20V11M12 20V5M19 20v-6',
		sign: 'M12 3 6 9M12 3l6 6M4 9h16v11H4z',
		calendar: 'M4 6h16v14H4zM4 10h16M8 3v5M16 3v5',
		key: 'M10.5 13.5a4 4 0 1 1 2.8-2.8L21 18.5V21h-2.5v-2h-2v-2h-2z',
		words: 'M4 6h16M4 12h16M4 18h10',
	} } );
	const { api, t, speak, clone, plain, h, icon, btn, iconBtn, store, toasts, toast, fail, ask, askText, closeActions, menuToggle, finder, wideBtn, backBtn, drawExpanded, height, railBtn, showRail, fold } = P;
	let uid = 0;

	const params = new URLSearchParams( location.search );
	const addressOf = ( id ) => location.pathname + '?page=taselo-soon' + ( id ? '&collection=' + encodeURIComponent( id ) : '' );

	/* What a new waiting page can start from: words to change, and the layout and colours that suit them. --- */
	const inDays = ( n ) => {
		const d = new Date( Date.now() + n * 864e5 );
		return d.getFullYear() + '-' + String( d.getMonth() + 1 ).padStart( 2, '0' ) + '-' + String( d.getDate() ).padStart( 2, '0' );
	};
	const ALL = ( key ) => ( { layout: key, layout_tablet: key, layout_phone: key } );
	const STARTS = [
		{ key: 'launch', name: t( 'Opening soon' ), when: t( 'A new site, with the days to go' ), data: { ...ALL( 'countdown' ), kicker: t( 'Coming soon' ), title: t( 'We open soon' ), text: t( 'Our new site is almost ready. Leave your email and you will be the first to know.' ), until: inDays( 30 ), bg: '#0b1020', accent: '#a3e635', mode: 'soon' } },
		{ key: 'holidays', name: t( 'Closed for the holidays' ), when: t( 'A postcard, back on the day you choose' ), data: { ...ALL( 'postcard' ), kicker: t( 'Gone on holiday' ), title: t( 'See you soon' ), text: t( 'The shop is closed for a few days. Orders placed now leave when we are back.' ), until: inDays( 10 ), signup: false, open_mail: false, bg: '#0e7490', accent: '#f97316', font: 'classic', mode: 'closed' } },
		{ key: 'works', name: t( 'Works in progress' ), when: t( 'Striped tape, and how far the work is' ), data: { ...ALL( 'building' ), kicker: t( 'Works in progress' ), title: t( 'New site on the way' ), text: t( 'We are rebuilding the site. In the meantime, call us or come to the shop.' ), progress: 60, bg: '#1c1917', accent: '#facc15', mode: 'closed' } },
		{ key: 'shop', name: t( 'New shop' ), when: t( 'The sign of the shop door' ), data: { ...ALL( 'door' ), kicker: t( 'Opening on Saturday' ), title: t( 'Coming soon' ), text: t( 'A new shop in the street. Come and say hello on the first day.' ), until: inDays( 12 ), clock: false, bg: '#fef3c7', accent: '#92400e', font: 'classic', mode: 'soon' } },
		{ key: 'photo', name: t( 'With a picture' ), when: t( 'Your shop, as large as the screen' ), data: { ...ALL( 'poster' ), kicker: t( 'Coming soon' ), title: t( 'Something new is coming' ), text: t( 'Leave your email: we will tell you the day we open.' ), bg: '#14170f', accent: '#a3e635', mode: 'soon' } },
		{ key: 'break', name: t( 'Back soon' ), when: t( 'A few words, no picture' ), data: { ...ALL( 'minimal' ), kicker: t( 'A short break' ), title: t( 'We will be right back' ), text: t( 'The site is having a quick tidy. Try again in a little while.' ), signup: false, open_mail: false, bg: '#fafaf9', accent: '#0a0a0a', mode: 'closed' } },
		{ key: 'cafe', name: t( 'Café opening' ), when: t( 'The board of the counter, in chalk' ), data: { ...ALL( 'chalkboard' ), kicker: t( 'Opening soon' ), title: t( 'Fresh coffee is coming' ), text: t( 'Cakes from the oven, and a table by the window.' ), until: inDays( 20 ), bg: '#1f2a24', accent: '#fde68a', font: 'round', mode: 'soon' } },
		{ key: 'grand', name: t( 'Grand opening' ), when: t( 'A neon sign on a dark wall' ), data: { ...ALL( 'neon' ), kicker: t( 'Grand opening' ), title: t( 'Open soon' ), text: t( 'The lights go on in a few days. Be there.' ), until: inDays( 7 ), bg: '#0a0a12', accent: '#f472b6', mode: 'soon' } },
		{ key: 'today', name: t( 'Closed today' ), when: t( 'The shutter of the shop, down' ), data: { ...ALL( 'shutter' ), kicker: t( 'Closed today' ), title: t( 'See you tomorrow' ), text: t( 'We are closed for stocktaking. Open again tomorrow at 9.' ), signup: false, open_mail: false, bg: '#3f3f46', accent: '#fb923c', mode: 'closed' } },
		{ key: 'collection', name: t( 'New collection' ), when: t( 'Your pictures, one after the other' ), data: { ...ALL( 'slideshow' ), kicker: t( 'Spring' ), title: t( 'The new collection arrives soon' ), text: t( 'Be the first to see it.' ), bg: '#111827', accent: '#f9a8d4', mode: 'soon' } },
		{ key: 'magazine', name: t( 'Our new site' ), when: t( 'A magazine cover with your name' ), data: { ...ALL( 'magazine' ), kicker: t( 'Coming soon' ), title: t( 'A new site, a new look' ), until: inDays( 21 ), clock: false, bg: '#f5f0e6', accent: '#b91c1c', font: 'classic', mode: 'soon' } },
		{ key: 'lunch', name: t( 'Out for lunch' ), when: t( 'The sign with a clock, back at the time you choose' ), data: { ...ALL( 'backat' ), kicker: t( 'Lunch break' ), title: t( 'We are out for lunch' ), text: t( 'Call us or leave a message: we answer when we are back.' ), until: inDays( 0 ), until_time: '15:00', clock: false, signup: false, open_mail: false, bg: '#f5f5f4', accent: '#dc2626', mode: 'closed' } },
		{ key: 'days', name: t( 'A few days off' ), when: t( 'A note on the door, written by you' ), data: { ...ALL( 'note' ), kicker: t( 'Closed for a few days' ), title: t( 'Back on Monday' ), text: t( 'We are taking a few days off. Orders placed now leave the day we are back.' ), until: inDays( 4 ), clock: false, signup: false, open_mail: false, bg: '#3f5560', accent: '#f59e0b', mode: 'closed' } },
		{ key: 'summer', name: t( 'Summer holidays' ), when: t( 'A luggage tag, and the day you are back' ), data: { ...ALL( 'luggage' ), kicker: t( 'Gone on holiday' ), title: t( 'Back in September' ), text: t( 'The shop is closed for the summer. Leave your email and we will tell you when we are open.' ), until: inDays( 21 ), clock: false, bg: '#0e7490', accent: '#b91c1c', font: 'classic', mode: 'closed' } },
		{ key: 'christmas', name: t( 'Christmas closing' ), when: t( 'Lights, a card and your special hours' ), data: { ...ALL( 'festive' ), kicker: t( 'Happy holidays' ), title: t( 'Closed for the holidays' ), text: t( 'Thank you for this year. See you in January.' ), hours: t( '24 and 31 December 9–13' ), until: inDays( 14 ), clock: false, signup: false, open_mail: false, bg: '#14251c', accent: '#ef4444', font: 'classic', mode: 'closed' } },
		{ key: 'hours', name: t( 'New hours' ), when: t( 'The plate of the door, with a sticker' ), data: { ...ALL( 'hours' ), kicker: t( 'Closed on Monday' ), title: t( 'Our opening hours' ), hours: t( 'Tue–Sat 9–13 and 15:30–19:30' ), signup: false, open_mail: false, bg: '#faf8f3', accent: '#dc2626', mode: 'closed' } },
		{ key: 'moved', name: t( 'We have moved' ), when: t( 'A map, the new address and the way there' ), data: { ...ALL( 'moved' ), kicker: t( 'We have moved' ), title: t( 'Same shop, new street' ), text: t( 'Come and see us at the new address.' ), signup: false, open_mail: false, bg: '#fffbf5', accent: '#c2410c', mode: 'closed' } },
		{ key: 'window', name: t( 'Shop window' ), when: t( 'Your shop through the glass' ), data: { ...ALL( 'window' ), kicker: t( 'Opening soon' ), title: t( 'A new shop in town' ), text: t( 'Come and see us on the first day.' ), hours: t( 'Tue–Sat 10–19' ), until: inDays( 15 ), clock: false, bg: '#1c1917', accent: '#d4a95a', font: 'classic', mode: 'soon' } },
		{ key: 'ribbon', name: t( 'Ribbon cutting' ), when: t( 'A red ribbon, cut on the day' ), data: { ...ALL( 'ribbon' ), kicker: t( 'Grand opening' ), title: t( 'We cut the ribbon on Saturday' ), text: t( 'Come and celebrate with us.' ), until: inDays( 9 ), signup: false, open_mail: false, bg: '#fffbf5', accent: '#dc2626', font: 'classic', mode: 'soon' } },
		{ key: 'offer', name: t( 'Launch offer' ), when: t( 'A coupon for who leaves the email' ), data: { ...ALL( 'coupon' ), kicker: t( 'Launch offer' ), title: t( '10% off your first order' ), text: t( 'Leave your email: the code arrives the day we open.' ), bg: '#f6f3ea', accent: '#16a34a', mode: 'soon' } },
		{ key: 'drop', name: t( 'Product drop' ), when: t( 'A number at the counter, and how many wait' ), data: { ...ALL( 'queue' ), kicker: t( 'The new collection' ), title: t( 'Get in line for the drop' ), text: t( 'One email on the day it goes live.' ), until: inDays( 14 ), clock: false, bg: '#18181b', accent: '#ef4444', mode: 'soon' } },
		{ key: 'paper', name: t( 'Behind the paper' ), when: t( 'The window papered over, with a spot to peek' ), data: { ...ALL( 'paper' ), kicker: t( 'Something is coming' ), title: t( 'No peeking' ), text: t( 'A new shop opens behind this paper soon.' ), until: inDays( 25 ), clock: false, bg: '#c9a878', accent: '#7c2d12', mode: 'soon' } },
		{ key: 'night', name: t( 'Opening night' ), when: t( 'The lamps come on, one by one' ), data: { ...ALL( 'lights' ), kicker: t( 'Opening night' ), title: t( 'The lights go on Friday' ), text: t( 'Wine, small plates and music from 7 pm.' ), until: inDays( 6 ), signup: false, open_mail: false, bg: '#0c0a09', accent: '#f59e0b', font: 'classic', mode: 'soon' } },
		{ key: 'calendar', name: t( 'Save the date' ), when: t( 'A wall calendar, the day circled' ), data: { ...ALL( 'calendar' ), kicker: t( 'Coming soon' ), title: t( 'Mark the day' ), text: t( 'Coffee is on us the first morning.' ), until: inDays( 11 ), clock: false, bg: '#f6f3ea', accent: '#dc2626', mode: 'soon' } },
		{ key: 'board', name: t( 'Next stop' ), when: t( 'A station board, the day on flaps' ), data: { ...ALL( 'departures' ), kicker: t( 'Departures' ), title: t( 'Next stop: our new shop' ), text: t( 'Leave your email and we tell you when to board.' ), until: inDays( 18 ), clock: false, bg: '#111111', accent: '#fbbf24', mode: 'soon' } },
		{ key: 'invite', name: t( 'Invitation' ), when: t( 'A card in its envelope, for the opening' ), data: { ...ALL( 'invite' ), kicker: t( 'You are invited' ), title: t( 'The opening of our shop' ), text: t( 'Saturday at 6 pm. A glass, some music, and the first look.' ), until: inDays( 9 ), until_time: '18:00', clock: false, signup_button: t( 'I will be there' ), bg: '#e8dfd2', accent: '#9f1239', font: 'classic', mode: 'soon' } },
		{ key: 'chat', name: t( 'Back on Monday' ), when: t( 'A chat with your answer, and WhatsApp' ), data: { ...ALL( 'chat' ), kicker: t( 'Are you open?' ), title: t( 'Not yet: back on Monday!' ), text: t( 'In the meantime write to us, we answer the same day.' ), until: inDays( 3 ), clock: false, signup: false, open_mail: false, bg: '#ecfccb', accent: '#16a34a', mode: 'closed' } },
		{ key: 'soldout', name: t( 'Sold out' ), when: t( 'A stamp on the photo, and when it is back' ), data: { ...ALL( 'stamp' ), kicker: t( 'Sold out' ), title: t( 'Back in stock on the 12th' ), text: t( 'We make them in small batches. Leave your email and you hear first.' ), until: inDays( 14 ), clock: false, signup_button: t( 'Tell me' ), bg: '#f6f3ea', accent: '#dc2626', mode: 'soon' } },
		{ key: 'record', name: t( 'New release' ), when: t( 'A record half out of its sleeve' ), data: { ...ALL( 'record' ), kicker: t( 'New in the shop' ), title: t( 'Records, books and coffee' ), text: t( 'A little shop for slow afternoons.' ), until: inDays( 20 ), bg: '#18181b', accent: '#f97316', font: 'classic', mode: 'soon' } },
		{ key: 'label', name: t( 'On its way' ), when: t( 'A shipping label with a bar code' ), data: { ...ALL( 'label' ), kicker: t( 'Priority' ), title: t( 'Our new site is on its way' ), text: t( 'Packed, labelled, almost there.' ), until: inDays( 12 ), clock: false, bg: '#d6b98c', accent: '#3f2d16', mode: 'soon' } },
		{ key: 'scratch', name: t( 'Scratch card' ), when: t( 'A gift under silver foil, to scratch' ), data: { ...ALL( 'scratch' ), kicker: t( '15% off' ), title: t( 'Scratch for your opening gift' ), text: t( 'Show this screen at the till on the first day.' ), until: inDays( 10 ), clock: false, bg: '#1c1917', accent: '#eab308', mode: 'soon' } },
		{ key: 'grow', name: t( 'Growing' ), when: t( 'A plant as tall as the work done' ), data: { ...ALL( 'grow' ), kicker: t( 'Growing' ), title: t( 'Our shop is taking root' ), text: t( 'New pots, new plants, a new site.' ), until: inDays( 30 ), clock: false, progress: 70, bg: '#f0fdf4', accent: '#16a34a', font: 'round', mode: 'soon' } },
		{ key: 'todo', name: t( 'Almost ready' ), when: t( 'A to-do list, the opening day last' ), data: { ...ALL( 'checklist' ), kicker: t( 'Work in progress' ), title: t( 'Almost ready' ), text: t( 'Walls painted' ) + '\n' + t( 'Oven arrived' ) + '\n' + t( 'New tables in place' ), until: inDays( 8 ), clock: false, bg: '#f5f5f4', accent: '#2563eb', mode: 'closed' } },
		{ key: 'bento', name: t( 'All in tiles' ), when: t( 'The picture, the day and the sign-up in a grid' ), data: { ...ALL( 'bento' ), kicker: t( 'Coming soon' ), title: t( 'Our new bakery opens in March' ), text: t( 'Bread from the wood oven, coffee and cakes.' ), until: inDays( 25 ), clock: false, bg: '#f6f3ea', accent: '#ea580c', mode: 'soon' } },
		{ key: 'bigword', name: t( 'One big word' ), when: t( 'A huge word with your picture inside' ), data: { ...ALL( 'bigtype' ), kicker: t( 'Soon' ), title: t( 'A new shop for slow living' ), text: t( 'Cups, linen and small things for the home.' ), until: inDays( 30 ), clock: false, bg: '#111111', accent: '#f472b6', mode: 'soon' } },
		{ key: 'marquee', name: t( 'New collection' ), when: t( 'Bands of words across your picture' ), data: { ...ALL( 'marquee' ), kicker: t( 'Opening soon' ), title: t( 'The new collection lands on Friday' ), text: t( 'Linen, cotton and colour for the summer.' ), until: inDays( 6 ), bg: '#14170f', accent: '#a3e635', mode: 'soon' } },
		{ key: 'polaroid', name: t( 'A peek inside' ), when: t( 'Your photos as instant photos' ), data: { ...ALL( 'polaroid' ), kicker: t( 'A peek inside' ), title: t( 'We are almost ready' ), text: t( 'Shelves up, the coffee machine on its way.' ), until: inDays( 15 ), clock: false, bg: '#f6f3ea', accent: '#b45309', font: 'classic', mode: 'soon' } },
		{ key: 'workshop', name: t( 'Quick maintenance' ), when: t( 'Tools on the wall, back at a time' ), data: { ...ALL( 'pegboard' ), kicker: t( 'Maintenance' ), title: t( 'Tightening a few screws' ), text: t( 'The site is back in a couple of hours.' ), until: inDays( 0 ), until_time: '17:00', clock: false, signup: false, bg: '#d6b98c', accent: '#ea580c', mode: 'closed' } },
		{ key: 'season', name: t( 'Closed for the season' ), when: t( 'The months in a ring, back in spring' ), data: { ...ALL( 'season' ), kicker: t( 'Closed for the winter' ), title: t( 'See you in spring' ), text: t( 'Leave your email and we tell you the opening day.' ), until: inDays( 110 ), clock: false, bg: '#f0f9ff', accent: '#0284c7', font: 'round', mode: 'closed' } },
		{ key: 'desktop', name: t( 'Installing the new site' ), when: t( 'An old computer window with a bar' ), data: { ...ALL( 'desktop' ), kicker: t( 'Please wait' ), title: t( 'Installing our new site' ), text: t( 'Copying the last files. It takes a few more days.' ), progress: 70, until: inDays( 10 ), clock: false, bg: '#0f766e', accent: '#1e3a8a', font: 'modern', mode: 'soon' } },
		{ key: 'zine', name: t( 'Something loud' ), when: t( 'Cut-out paper, tape and a sticker' ), data: { ...ALL( 'zine' ), kicker: t( 'Issue one' ), title: t( 'Something loud is coming' ), text: t( 'Records, posters and t-shirts from the city. Leave your email for the first issue.' ), until: inDays( 30 ), clock: false, bg: '#f4f1ea', accent: '#e11d48', font: 'modern', mode: 'soon' } },
		{ key: 'brutal', name: t( 'Bold and plain' ), when: t( 'Thick lines and huge words' ), data: { ...ALL( 'brutal' ), kicker: t( 'Coming soon' ), title: t( 'New studio. New work.' ), text: t( 'Design and print for small brands. Opening in May.' ), until: inDays( 40 ), clock: false, bg: '#f5f5f0', accent: '#facc15', font: 'modern', mode: 'soon' } },
		{ key: 'patch', name: t( 'Our badge' ), when: t( 'Your words on a sewn patch, over your picture' ), data: { ...ALL( 'patch' ), kicker: t( 'Opening soon' ), title: t( 'Handmade in our workshop' ), text: t( 'Jackets, bags and repairs. Back in the shop on Saturday.' ), until: inDays( 12 ), clock: false, bg: '#1e293b', accent: '#f59e0b', font: 'round', mode: 'soon' } },
		{ key: 'folk', name: t( 'Painted border' ), when: t( 'Your picture in an arch, flowers all round' ), data: { ...ALL( 'folk' ), kicker: t( 'Opening soon' ), title: t( 'A little shop of local things' ), text: t( 'Honey, cheese, bread and pottery from the valley.' ), until: inDays( 35 ), clock: false, bg: '#fdf6ec', accent: '#c2410c', font: 'classic', mode: 'soon' } },
		{ key: 'mosaic', name: t( 'Photo wall' ), when: t( 'Many of your pictures, the words in the middle' ), data: { ...ALL( 'mosaic' ), kicker: t( 'Coming soon' ), title: t( 'Our new collection' ), text: t( 'Forty new pieces, all made here. See them first.' ), until: inDays( 20 ), clock: false, bg: '#111111', accent: '#f472b6', font: 'modern', mode: 'soon' } },
		{ key: 'aero', name: t( 'Glossy and fresh' ), when: t( 'Sky, water and bubbles: cheerful, for children and wellbeing' ), data: { ...ALL( 'aero' ), kicker: t( 'Coming soon' ), title: t( 'A fresh new start' ), text: t( 'Our new place opens soon. Leave your email and we tell you the first day.' ), until: inDays( 30 ), clock: true, bg: '#f0f9ff', accent: '#0ea5e9', font: 'round', mode: 'soon' } },
		{ key: 'mascot', name: t( 'The shop cat' ), when: t( 'A drawn cat holds your sign: for bars, cake shops, toy shops' ), data: { ...ALL( 'mascot' ), kicker: t( 'Back soon' ), title: t( 'The cat is minding the shop' ), text: t( 'We are on holiday for a few days. See you soon!' ), until: inDays( 7 ), clock: false, signup: false, bg: '#fff7ed', accent: '#ea580c', font: 'round', mode: 'closed' } },
		{ key: 'keyhole', name: t( 'Private preview' ), when: t( 'Who has the password comes in: private sales, clients' ), data: { ...ALL( 'keyhole' ), kicker: t( 'Private sale' ), title: t( 'For our friends only' ), text: t( 'The sale opens a day early for you. Write the password from our email.' ), until: inDays( 9 ), clock: false, signup: false, bg: '#1c1917', accent: '#f59e0b', font: 'classic', mode: 'soon' } },
		{ key: 'split', name: t( 'Half and half' ), when: t( 'The picture beside the words' ), data: { ...ALL( 'split' ), kicker: t( 'Coming soon' ), title: t( 'Our shop is coming online' ), text: t( 'Soon you will order from home. Leave your email to hear first.' ), bg: '#fffbf5', accent: '#c2410c', mode: 'soon' } },
		{ key: 'gallery', name: t( 'In a frame' ), when: t( 'Your best picture framed, like a work on show' ), data: { ...ALL( 'frame' ), kicker: t( 'Opening soon' ), title: t( 'A new gallery in town' ), text: t( 'Prints, paintings and frames by local artists. Come to the first evening.' ), until: inDays( 21 ), clock: false, bg: '#f5f1ea', accent: '#b45309', font: 'classic', mode: 'soon' } },
		{ key: 'cinema', name: t( 'Film strip' ), when: t( 'Your pictures in a row, like a reel of film' ), data: { ...ALL( 'film' ), kicker: t( 'Coming soon' ), title: t( 'Our studio opens its doors' ), text: t( 'Photo and video for weddings, shops and families. Book the first dates.' ), until: inDays( 25 ), clock: false, bg: '#111111', accent: '#facc15', font: 'modern', mode: 'soon' } },
		{ key: 'stories', name: t( 'Like a story' ), when: t( 'A tall picture with the bars of a phone story' ), data: { ...ALL( 'story' ), kicker: t( 'New drop' ), title: t( 'Friday at six' ), text: t( 'The new pieces go live at 6 pm. Leave your email and get the link first.' ), until: inDays( 4 ), clock: true, bg: '#18181b', accent: '#f472b6', font: 'round', mode: 'soon' } },
		{ key: 'print', name: t( 'Two-colour print' ), when: t( 'Your picture printed in two inks, like a small press' ), data: { ...ALL( 'riso' ), kicker: t( 'Coming soon' ), title: t( 'A print shop for everyone' ), text: t( 'Posters, cards and zines printed by hand. Opening next month.' ), until: inDays( 30 ), clock: false, bg: '#fff7ed', accent: '#2563eb', font: 'modern', mode: 'soon' } },
		{ key: 'bag', name: t( 'Shopping bag' ), when: t( 'Your name on a paper bag: for clothes and gifts' ), data: { ...ALL( 'bag' ), kicker: t( 'Opening soon' ), title: t( 'The new shop on the high street' ), text: t( 'Clothes, bags and small gifts. Come and say hello on the first day.' ), until: inDays( 18 ), clock: false, bg: '#fdf2f8', accent: '#be185d', font: 'classic', mode: 'soon' } },
		{ key: 'curtain', name: t( 'Curtain up' ), when: t( 'Theatre curtains open on your news' ), data: { ...ALL( 'curtain' ), kicker: t( 'Coming soon' ), title: t( 'The show starts soon' ), text: t( 'Our new season is almost ready. Leave your email to book first.' ), until: inDays( 40 ), clock: true, bg: '#1f0a0a', accent: '#dc2626', font: 'classic', mode: 'soon' } },
		{ key: 'globe', name: t( 'Snow globe' ), when: t( 'Your picture inside a snow globe, for winter' ), data: { ...ALL( 'globe' ), kicker: t( 'Closed for winter' ), title: t( 'See you in the new year' ), text: t( 'We are closed from Christmas to the sixth of January. Warm wishes to all.' ), until: inDays( 14 ), clock: false, signup: false, bg: '#0f172a', accent: '#60a5fa', font: 'classic', mode: 'closed' } },
		{ key: 'wanted', name: t( 'Wanted poster' ), when: t( 'An old western poster: for a reward or a game' ), data: { ...ALL( 'wanted' ), kicker: t( 'Wanted' ), title: t( 'Our first customers' ), text: t( 'Reward: a free coffee for the first fifty people through the door.' ), until: inDays( 10 ), clock: false, bg: '#f3e3c3', accent: '#7c2d12', font: 'classic', mode: 'soon' } },
		{ key: 'news', name: t( 'Front page' ), when: t( 'Your news on the front page of a paper' ), data: { ...ALL( 'news' ), kicker: t( 'Extra' ), title: t( 'A new bakery opens on Main Street' ), text: t( 'Bread from the wood oven every morning. Read all about it on opening day.' ), until: inDays( 15 ), clock: false, bg: '#f5f5f4', accent: '#b91c1c', font: 'classic', mode: 'soon' } },
		{ key: 'glass', name: t( 'Frosted glass' ), when: t( 'Soft colours behind a sheet of frosted glass' ), data: { ...ALL( 'glass' ), kicker: t( 'Coming soon' ), title: t( 'Something new is on the way' ), text: t( 'A fresh look and a better shop. Leave your email and see it first.' ), until: inDays( 20 ), clock: true, bg: '#0b1020', accent: '#8b5cf6', font: 'modern', mode: 'soon' } },
		{ key: 'spotlight', name: t( 'Spotlight' ), when: t( 'A light follows the pointer across the page' ), data: { ...ALL( 'spotlight' ), kicker: t( 'Coming soon' ), title: t( 'All eyes on the launch' ), text: t( 'Our new product is almost here. Be the first to see it.' ), until: inDays( 12 ), clock: true, bg: '#050505', accent: '#fbbf24', font: 'modern', mode: 'soon' } },
		{ key: 'fold', name: t( 'Folded paper' ), when: t( 'A sheet that unfolds with your words' ), data: { ...ALL( 'fold' ), kicker: t( 'Opening soon' ), title: t( 'A studio of paper and ink' ), text: t( 'Stationery, notebooks and gifts made by hand. Opening this spring.' ), until: inDays( 35 ), clock: false, bg: '#fafaf9', accent: '#0f766e', font: 'classic', mode: 'soon' } },
		{ key: 'tilt', name: t( 'Tilting card' ), when: t( 'A card that leans toward the pointer' ), data: { ...ALL( 'tilt' ), kicker: t( 'Members only' ), title: t( 'Something special is coming' ), text: t( 'Join the list and get an invite before anyone else.' ), until: inDays( 16 ), clock: false, bg: '#0c0a09', accent: '#22d3ee', font: 'modern', mode: 'soon' } },
		{ key: 'aurora', name: t( 'Northern lights' ), when: t( 'Soft colours moving slowly in the sky' ), data: { ...ALL( 'aurora' ), kicker: t( 'Coming soon' ), title: t( 'A calmer way to shop' ), text: t( 'Our new site is almost ready. Leave your email to hear first.' ), until: inDays( 28 ), clock: true, bg: '#020617', accent: '#34d399', font: 'modern', mode: 'soon' } },
		{ key: 'prism', name: t( 'Prism' ), when: t( 'A ray of light split into colours' ), data: { ...ALL( 'prism' ), kicker: t( 'Launching soon' ), title: t( 'Light, colour and design' ), text: t( 'Lamps and objects for the home. The shop opens soon.' ), until: inDays( 22 ), clock: true, bg: '#0a0a0a', accent: '#e879f9', font: 'modern', mode: 'soon' } },
		{ key: 'layers', name: t( 'Stacked cards' ), when: t( 'Cards stacked one on another, the top one with your words' ), data: { ...ALL( 'layers' ), kicker: t( 'Coming soon' ), title: t( 'Many things, one new place' ), text: t( 'Food, books and a garden in the same courtyard. Opening soon.' ), until: inDays( 30 ), clock: false, bg: '#fefce8', accent: '#ea580c', font: 'round', mode: 'soon' } },
		{ key: 'focus', name: t( 'In focus' ), when: t( 'The picture comes into focus around the words' ), data: { ...ALL( 'focus' ), kicker: t( 'Coming soon' ), title: t( 'Look closer' ), text: t( 'The new collection is almost here. Leave your email and see it first.' ), until: inDays( 14 ), clock: false, bg: '#0c0a09', accent: '#f5f5f4', font: 'modern', mode: 'soon' } },
		{ key: 'date', name: t( 'The big date' ), when: t( 'The opening day written very large' ), data: { ...ALL( 'bigdate' ), kicker: t( 'Save the date' ), title: t( 'Our doors open' ), text: t( 'Come to the opening party: music, food and a gift for everyone.' ), until: inDays( 24 ), clock: true, bg: '#0f172a', accent: '#facc15', font: 'modern', mode: 'soon' } },
		{ key: 'typewriter', name: t( 'Typewriter' ), when: t( 'A letter typed out for your visitors' ), data: { ...ALL( 'typewriter' ), kicker: t( 'A note from us' ), title: t( 'We are writing a new chapter' ), text: t( 'The shop is closed for a few days while we get ready. Thank you for waiting.' ), until: inDays( 6 ), clock: false, signup: false, bg: '#f5f0e6', accent: '#1e3a8a', font: 'classic', mode: 'closed' } },
		{ key: 'terminal', name: t( 'Terminal' ), when: t( 'A command window: for studios and apps' ), data: { ...ALL( 'terminal' ), kicker: t( 'Maintenance' ), title: t( 'We are updating the site' ), text: t( 'Back in about an hour. Thank you for your patience.' ), until: inDays( 1 ), clock: false, signup: false, bg: '#0a0a0a', accent: '#22c55e', font: 'modern', mode: 'closed' } },
		{ key: 'shapes', name: t( 'Shapes' ), when: t( 'Big plain shapes, like a modern poster' ), data: { ...ALL( 'bauhaus' ), kicker: t( 'Coming soon' ), title: t( 'A design studio is opening' ), text: t( 'Brands, websites and print for small companies. Say hello soon.' ), until: inDays( 30 ), clock: false, bg: '#f5f5f4', accent: '#dc2626', font: 'modern', mode: 'soon' } },
		{ key: 'deco', name: t( 'Art deco' ), when: t( 'Gold rays, for bars, hotels and evenings' ), data: { ...ALL( 'deco' ), kicker: t( 'Grand opening' ), title: t( 'The Golden Room' ), text: t( 'Cocktails and music from Thursday to Sunday. Opening night soon.' ), until: inDays( 20 ), clock: true, bg: '#0b0b0b', accent: '#d4af37', font: 'classic', mode: 'soon' } },
		{ key: 'monogram', name: t( 'Monogram' ), when: t( 'Your logo in a seal: for fine houses' ), data: { ...ALL( 'crest' ), kicker: t( 'Opening soon' ), title: t( 'A small hotel by the sea' ), text: t( 'Twelve rooms, a garden and breakfast on the terrace. Book from spring.' ), until: inDays( 60 ), clock: false, bg: '#faf7f2', accent: '#1e3a5f', font: 'classic', mode: 'soon' } },
		{ key: 'arcade', name: t( 'Press start' ), when: t( 'An old video game screen' ), data: { ...ALL( 'arcade' ), kicker: t( 'Loading' ), title: t( 'New level coming soon' ), text: t( 'The game shop moves to a bigger space. Press start on opening day.' ), until: inDays( 14 ), clock: true, bg: '#0b0221', accent: '#f0abfc', font: 'modern', mode: 'soon' } },
		{ key: 'book', name: t( 'A new chapter' ), when: t( 'An open book, your picture on one page' ), data: { ...ALL( 'book' ), kicker: t( 'Opening soon' ), title: t( 'A bookshop and café' ), text: t( 'Books, coffee and a quiet corner to read. Opening this autumn.' ), until: inDays( 45 ), clock: false, bg: '#2a1f17', accent: '#b45309', font: 'classic', mode: 'soon' } },
		{ key: 'letterbox', name: t( 'Letterbox' ), when: t( 'A painted door: drop your email through the slot' ), data: { ...ALL( 'mailbox' ), kicker: t( 'Opening soon' ), title: t( 'Number 12, Market Street' ), text: t( 'Our door opens soon. Leave your email and we write to you first.' ), until: inDays( 21 ), clock: false, bg: '#f5f0e6', accent: '#14532d', font: 'classic', mode: 'soon' } },
		{ key: 'moment', name: t( 'Hourglass' ), when: t( 'The sand runs down: back in a moment' ), data: { ...ALL( 'hourglass' ), kicker: t( 'Back in a moment' ), title: t( 'A short pause' ), text: t( 'We are making a small change to the site. Back in a few minutes.' ), until: inDays( 1 ), clock: false, signup: false, bg: '#f8fafc', accent: '#0284c7', font: 'modern', mode: 'closed' } },
		{ key: 'rocket', name: t( 'Launch' ), when: t( 'A rocket lifts off: for apps and products' ), data: { ...ALL( 'rocket' ), kicker: t( 'Launching soon' ), title: t( 'Ready for take-off' ), text: t( 'Our app lands on your phone soon. Join the list to try it first.' ), until: inDays( 30 ), clock: true, bg: '#0b1020', accent: '#f97316', font: 'modern', mode: 'soon' } },
		{ key: 'party', name: t( 'Balloons' ), when: t( 'Balloons float up: for openings and birthdays' ), data: { ...ALL( 'balloons' ), kicker: t( 'You are invited' ), title: t( 'We turn ten!' ), text: t( 'Cake, music and a gift for everyone on Saturday. Come and celebrate.' ), until: inDays( 9 ), clock: true, bg: '#fdf4ff', accent: '#d946ef', font: 'round', mode: 'soon' } },
		{ key: 'fair', name: t( 'Bunting' ), when: t( 'Little flags across the top, like a village fair' ), data: { ...ALL( 'bunting' ), kicker: t( 'Opening day' ), title: t( 'Come to the street party' ), text: t( 'Music, stalls and food for the opening of our new shop.' ), until: inDays( 12 ), clock: false, bg: '#fffbeb', accent: '#e11d48', font: 'round', mode: 'soon' } },
		{ key: 'menu', name: t( 'Menu card' ), when: t( 'A printed menu on a checked tablecloth' ), data: { ...ALL( 'menu' ), kicker: t( 'Coming soon' ), title: t( 'Trattoria da Lina' ), text: t( 'Fresh pasta, wood oven and wine from the hills. Open for dinner soon.' ), until: inDays( 25 ), clock: false, bg: '#fdf6ec', accent: '#b91c1c', font: 'classic', mode: 'soon' } },
		{ key: 'oven', name: t( 'In the oven' ), when: t( 'Your picture baking behind the oven door' ), data: { ...ALL( 'oven' ), kicker: t( 'In the oven' ), title: t( 'Something good is baking' ), text: t( 'Our pizzeria opens soon. Leave your email for a free pizza on the first night.' ), until: inDays( 18 ), clock: false, bg: '#1c1917', accent: '#f97316', font: 'round', mode: 'soon' } },
		{ key: 'brewing', name: t( 'Brewing' ), when: t( 'A big cup with its steam' ), data: { ...ALL( 'brewing' ), kicker: t( 'Brewing' ), title: t( 'A new coffee bar is on the way' ), text: t( 'Coffee from small farms, cakes from our kitchen. Opening soon.' ), until: inDays( 20 ), clock: false, bg: '#fef3e2', accent: '#92400e', font: 'round', mode: 'soon' } },
		{ key: 'wine', name: t( 'Wine label' ), when: t( 'A fine bottle label on dark glass' ), data: { ...ALL( 'wine' ), kicker: t( 'Opening soon' ), title: t( 'The cellar of the valley' ), text: t( 'Wines from small vineyards, tasting evenings and gifts.' ), until: inDays( 30 ), clock: false, bg: '#14110f', accent: '#b91c1c', font: 'classic', mode: 'soon' } },
		{ key: 'reserved', name: t( 'Reserved' ), when: t( 'A table card on a laid table' ), data: { ...ALL( 'reserved' ), kicker: t( 'Reserved for you' ), title: t( 'Your table is almost ready' ), text: t( 'The restaurant opens next month. Leave your email to book the first evening.' ), until: inDays( 30 ), clock: false, bg: '#f8f5f0', accent: '#7f1d1d', font: 'classic', mode: 'soon' } },
		{ key: 'letterboard', name: t( 'Letter board' ), when: t( 'White letters on a felt board, like in cafés' ), data: { ...ALL( 'letterboard' ), kicker: t( 'Back soon' ), title: t( 'Closed for a little paint' ), text: t( 'We reopen on Monday with a new look. See you then.' ), until: inDays( 5 ), clock: false, signup: false, bg: '#e7e5e4', accent: '#f59e0b', font: 'modern', mode: 'closed' } },
		{ key: 'stamps', name: t( 'Stamp card' ), when: t( 'A coffee card: the last stamp is the opening day' ), data: { ...ALL( 'loyalty' ), kicker: t( 'Almost there' ), title: t( 'Four stamps down, one to go' ), text: t( 'Leave your email and your first coffee is on us.' ), until: inDays( 8 ), clock: true, bg: '#fef3e2', accent: '#c2410c', font: 'round', mode: 'soon' } },
		{ key: 'mirror', name: t( 'Mirror lights' ), when: t( 'A dressing-room mirror ringed with bulbs' ), data: { ...ALL( 'vanity' ), kicker: t( 'Opening soon' ), title: t( 'A new beauty studio' ), text: t( 'Hair, nails and make-up. Book your first visit before we open.' ), until: inDays( 20 ), clock: false, bg: '#1c1917', accent: '#f9a8d4', font: 'classic', mode: 'soon' } },
		{ key: 'barber', name: t( 'Barber pole' ), when: t( 'The striped pole of a barber shop' ), data: { ...ALL( 'barber' ), kicker: t( 'Opening soon' ), title: t( 'A proper barber shop' ), text: t( 'Cuts, shaves and a good chat. Walk in from the first day.' ), until: inDays( 15 ), clock: false, bg: '#f5f5f4', accent: '#b91c1c', font: 'modern', mode: 'soon' } },
		{ key: 'breathe', name: t( 'Breathe' ), when: t( 'Soft rings that breathe in and out' ), data: { ...ALL( 'breathe' ), kicker: t( 'Coming soon' ), title: t( 'A quiet place to slow down' ), text: t( 'Yoga, massage and a warm tea. Our studio opens soon.' ), until: inDays( 30 ), clock: false, bg: '#f0fdf4', accent: '#059669', font: 'modern', mode: 'soon' } },
		{ key: 'florist', name: t( 'Bouquet' ), when: t( 'A bunch of flowers in your colours' ), data: { ...ALL( 'bouquet' ), kicker: t( 'Opening soon' ), title: t( 'Fresh flowers every morning' ), text: t( 'Bouquets, plants and flowers for weddings. Opening for spring.' ), until: inDays( 25 ), clock: false, bg: '#fff1f2', accent: '#e11d48', font: 'classic', mode: 'soon' } },
		{ key: 'plans', name: t( 'Blueprint' ), when: t( 'A drawing on squared paper: new premises' ), data: { ...ALL( 'blueprint' ), kicker: t( 'Work in progress' ), title: t( 'Our new place is being built' ), text: t( 'The new shop opens in the spring. Here is how far we are.' ), until: inDays( 90 ), clock: false, bg: '#0c2340', accent: '#7dd3fc', font: 'modern', mode: 'soon' } },
		{ key: 'puzzle', name: t( 'Puzzle' ), when: t( 'The last piece is on its way' ), data: { ...ALL( 'puzzle' ), kicker: t( 'Almost ready' ), title: t( 'Just one piece left' ), text: t( 'The new site is nearly done. Leave your email and we tell you the day.' ), until: inDays( 10 ), clock: false, bg: '#f7fee7', accent: '#65a30d', font: 'round', mode: 'soon' } },
		{ key: 'paint', name: t( 'Fresh paint' ), when: t( 'A stroke of paint across the page' ), data: { ...ALL( 'paint' ), kicker: t( 'Wet paint' ), title: t( 'A new look is coming' ), text: t( 'We are giving the shop a fresh coat. Back on Monday.' ), until: inDays( 4 ), clock: false, signup: false, bg: '#18181b', accent: '#a3e635', font: 'modern', mode: 'closed' } },
		{ key: 'shopfront', name: t( 'Shop front' ), when: t( 'A striped awning and your name on the sign' ), data: { ...ALL( 'awning' ), kicker: t( 'Opening soon' ), title: t( 'The corner shop is back' ), text: t( 'Fruit, bread and the daily paper, from seven every morning.' ), until: inDays( 14 ), clock: false, bg: '#fffbeb', accent: '#15803d', font: 'classic', mode: 'soon' } },
		{ key: 'fishing', name: t( 'Gone fishing' ), when: t( 'A line drops into calm water' ), data: { ...ALL( 'fishing' ), kicker: t( 'Gone fishing' ), title: t( 'Closed for a few days' ), text: t( 'We are taking a short rest. Back on Thursday, fresh as a fish.' ), until: inDays( 4 ), clock: false, signup: false, bg: '#ecfeff', accent: '#ea580c', font: 'classic', mode: 'closed' } },
		{ key: 'sleeping', name: t( 'Sleeping' ), when: t( 'The shop asleep under the moon' ), data: { ...ALL( 'sleep' ), kicker: t( 'Closed for the night' ), title: t( 'We are asleep' ), text: t( 'Orders open again at eight in the morning. Good night.' ), until: inDays( 1 ), clock: false, signup: false, bg: '#0b1020', accent: '#fde68a', font: 'modern', mode: 'closed' } },
		{ key: 'away', name: t( 'Out of office' ), when: t( 'An automatic reply: away until the day you choose' ), data: { ...ALL( 'autoreply' ), kicker: t( 'Automatic reply' ), title: t( 'Out of the office until Monday' ), text: t( 'For urgent things call us on the number below.' ), until: inDays( 5 ), clock: false, signup: false, bg: '#f8fafc', accent: '#2563eb', font: 'modern', mode: 'closed' } },
		{ key: 'beach', name: t( 'Beach' ), when: t( 'A beach umbrella by the sea: closed for summer' ), data: { ...ALL( 'beach' ), kicker: t( 'Closed for summer' ), title: t( 'Gone to the seaside' ), text: t( 'We are closed for August. Back on the first of September.' ), until: inDays( 30 ), clock: false, signup: false, bg: '#f0f9ff', accent: '#0ea5e9', font: 'round', mode: 'closed' } },
		{ key: 'library', name: t( 'Library card' ), when: t( 'The return date stamped in ink' ), data: { ...ALL( 'library' ), kicker: t( 'Closed for a while' ), title: t( 'Back on the date below' ), text: t( 'The bookshop is closed for stocktaking. Thank you for waiting.' ), until: inDays( 7 ), clock: false, signup: false, bg: '#f5ecd7', accent: '#b91c1c', font: 'classic', mode: 'closed' } },
	];

	/* Drawings of the layouts: a screen, and the waiting page on it. */
	const PAGE = '<rect width="96" height="60" rx="4" opacity=".14"/>';
	const LINES = ( x, y, w ) => '<rect x="' + x + '" y="' + y + '" width="' + w + '" height="6" rx="2"/><rect x="' + x + '" y="' + ( y + 10 ) + '" width="' + w * 0.7 + '" height="3" rx="1.5" opacity=".6"/>';
	const ART = {
		poster: PAGE + '<rect width="96" height="60" rx="4" opacity=".3"/>' + LINES( 28, 20, 40 ) + '<rect x="38" y="38" width="20" height="6" rx="3"/>',
		split: PAGE + '<path d="M4 0h40v60H4a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z" opacity=".45"/>' + LINES( 54, 20, 32 ) + '<rect x="54" y="38" width="18" height="6" rx="3"/>',
		slideshow: PAGE + '<rect width="96" height="60" rx="4" opacity=".3"/>' + LINES( 10, 30, 36 ) + '<circle cx="80" cy="50" r="2"/><circle cx="86" cy="50" r="2" opacity=".5"/><circle cx="74" cy="50" r="2" opacity=".5"/>',
		magazine: PAGE + '<rect width="96" height="60" rx="4" opacity=".22"/><rect x="8" y="7" width="64" height="13" rx="1"/><rect x="8" y="23" width="80" height="1.5"/>' + LINES( 8, 40, 34 ) + '<rect x="76" y="44" width="12" height="9" fill="none" stroke="currentColor" stroke-width="1.5"/>',
		minimal: PAGE + '<circle cx="48" cy="14" r="2.5"/>' + LINES( 28, 22, 40 ) + '<rect x="26" y="42" width="44" height="1"/><rect x="34" y="47" width="28" height="3" rx="1.5" opacity=".6"/>',
		countdown: PAGE + '<rect x="34" y="10" width="28" height="4" rx="2" opacity=".6"/><rect x="14" y="20" width="14" height="18" rx="2"/><rect x="31" y="20" width="14" height="18" rx="2"/><rect x="51" y="20" width="14" height="18" rx="2"/><rect x="68" y="20" width="14" height="18" rx="2"/><rect x="38" y="44" width="20" height="5" rx="2.5" opacity=".6"/>',
		building: PAGE + '<path d="M-2 10 98 2v8L-2 18z" opacity=".55"/><path d="M-2 48 98 54v8L-2 56z" opacity=".55"/><rect x="24" y="17" width="48" height="28" rx="3"/>',
		door: PAGE + '<path d="M48 3 36 16M48 3l12 13" fill="none" stroke="currentColor" stroke-width="2"/><rect x="29" y="16" width="38" height="24" rx="3"/>',
		postcard: PAGE + '<rect x="14" y="12" width="68" height="40" rx="2" transform="rotate(-3 48 32)"/><rect x="66" y="16" width="10" height="12" opacity=".5" transform="rotate(-3 48 32)"/>',
		shutter: PAGE + '<path d="M0 4a4 4 0 0 1 4-4h88a4 4 0 0 1 4 4v38H0zM0 8h96M0 14h96M0 20h96M0 26h96M0 32h96M0 38h96" opacity=".55"/><path d="M0 8h96M0 14h96M0 20h96M0 26h96M0 32h96M0 38h96" fill="none" stroke="currentColor" stroke-width="1"/>',
		neon: PAGE + '<rect x="18" y="14" width="60" height="32" rx="7" fill="none" stroke="currentColor" stroke-width="2"/><rect x="28" y="25" width="40" height="7" rx="3.5"/>',
		chalkboard: PAGE + '<rect x="14" y="10" width="68" height="40" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>' + LINES( 30, 22, 36 ),
		paper: PAGE + '<rect width="96" height="60" rx="4" opacity=".3"/><ellipse cx="68" cy="30" rx="16" ry="13" fill="currentColor" opacity=".85"/><path d="M32 0v60" stroke="currentColor" stroke-width="1" opacity=".35"/>' + LINES( 10, 24, 26 ),
		lights: PAGE + '<path d="M20 0v10M48 0v6M76 0v10" stroke="currentColor" stroke-width="1.2"/><path d="M14 14a6 4 0 0 1 12 0zM42 10a6 4 0 0 1 12 0zM70 14a6 4 0 0 1 12 0z"/><path d="M16 15 8 60h24zM44 11l-8 49h24zM72 15l-8 45h24z" opacity=".22"/><rect x="28" y="30" width="40" height="22" rx="3" opacity=".85"/>',
		calendar: PAGE + '<rect x="10" y="10" width="34" height="40" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="10" y="10" width="34" height="9" rx="2"/><path d="M15 25l4 4M19 25l-4 4M23 25l4 4M27 25l-4 4M31 25l4 4M35 25l-4 4" stroke="currentColor" stroke-width="1.2"/><ellipse cx="33" cy="40" rx="5" ry="4" fill="none" stroke="currentColor" stroke-width="1.5"/>' + LINES( 52, 24, 34 ),
		departures: PAGE + '<rect x="8" y="10" width="80" height="40" rx="3" opacity=".85"/><rect x="8" y="10" width="80" height="7" rx="2" fill="#000" opacity=".5"/><path d="M14 30h7v10h-7zM23 30h7v10h-7zM34 30h7v10h-7zM43 30h7v10h-7zM52 30h7v10h-7zM64 30h7v10h-7zM73 30h7v10h-7z" fill="#fff" opacity=".7"/>',
		invite: PAGE + '<rect x="20" y="28" width="56" height="28" rx="2" opacity=".55"/><rect x="28" y="8" width="40" height="40" rx="1" fill="#fff" stroke="currentColor" stroke-width="1"/><circle cx="48" cy="8" r="4.5"/><rect x="36" y="20" width="24" height="3" rx="1.5" opacity=".6"/><rect x="34" y="27" width="28" height="4" rx="2"/>',
		chat: PAGE + '<rect x="28" y="4" width="40" height="52" rx="6" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="33" y="12" width="16" height="7" rx="3.5" opacity=".45"/><rect x="43" y="22" width="20" height="8" rx="4"/><rect x="47" y="33" width="16" height="7" rx="3.5"/><rect x="33" y="45" width="30" height="6" rx="3" opacity=".45"/>',
		bento: PAGE + '<rect x="6" y="8" width="30" height="44" rx="4" opacity=".45"/><rect x="40" y="8" width="22" height="12" rx="3"/><rect x="66" y="8" width="24" height="12" rx="3" opacity=".3"/><rect x="40" y="24" width="50" height="12" rx="3" opacity=".3"/><rect x="40" y="40" width="50" height="12" rx="3" opacity=".3"/>',
		bigtype: PAGE + '<text x="48" y="36" text-anchor="middle" font-family="Arial, sans-serif" font-weight="900" font-size="25" letter-spacing="-1">SOON</text>' + LINES( 30, 44, 36 ),
		marquee: PAGE + '<rect width="96" height="60" rx="4" opacity=".25"/><rect x="-6" y="14" width="108" height="9" transform="rotate(-6 48 18)"/><rect x="-6" y="28" width="108" height="9" opacity=".55" transform="rotate(4 48 32)"/><rect x="8" y="40" width="34" height="14" rx="2" fill="#fff" stroke="currentColor" stroke-width=".8"/>',
		polaroid: PAGE + LINES( 8, 22, 28 ) + '<rect x="46" y="10" width="22" height="26" fill="#fff" stroke="currentColor" stroke-width=".8" transform="rotate(-5 57 23)"/><rect x="48" y="12" width="18" height="17" opacity=".45" transform="rotate(-5 57 23)"/><rect x="66" y="22" width="22" height="26" fill="#fff" stroke="currentColor" stroke-width=".8" transform="rotate(7 77 35)"/><rect x="68" y="24" width="18" height="17" opacity=".45" transform="rotate(7 77 35)"/>',
		pegboard: PAGE + '<path d="M38 8l10 8 10-8" fill="none" stroke="currentColor" stroke-width=".8"/><rect x="30" y="16" width="36" height="26" rx="1" opacity=".75"/><rect x="12" y="10" width="3" height="30" rx="1" opacity=".5"/><rect x="8" y="10" width="11" height="5" rx="1" opacity=".5"/><rect x="80" y="10" width="3" height="20" rx="1" opacity=".5"/>',
		season: PAGE + '<circle cx="48" cy="22" r="14" fill="none" stroke="currentColor" stroke-width="4" opacity=".3"/><path d="M48 8a14 14 0 0 1 12 7" fill="none" stroke="currentColor" stroke-width="4"/><circle cx="60" cy="15" r="3"/>' + LINES( 30, 44, 36 ),
		desktop: PAGE + '<rect x="6" y="10" width="8" height="6" rx="1" opacity=".5"/><rect x="6" y="22" width="8" height="6" rx="1" opacity=".5"/><rect x="22" y="7" width="56" height="46" rx="1" opacity=".3"/><rect x="22" y="7" width="56" height="7"/>' + LINES( 27, 19, 36 ) + '<rect x="27" y="40" width="46" height="7" fill="none" stroke="currentColor" stroke-width="1.2"/><rect x="28.5" y="41.5" width="30" height="4"/>',
		zine: PAGE + '<path d="M78 7l2.5 6 6.5.5-5 4 1.6 6.4L78 20.5 72.4 24l1.6-6.4-5-4 6.5-.5z"/><path d="M16 12l44-3 1 13-45 3z"/><rect x="22" y="31" width="40" height="12" opacity=".35" transform="rotate(-3 42 37)"/><rect x="22" y="48" width="40" height="7" fill="none" stroke="currentColor" stroke-dasharray="2 1.5"/>',
		brutal: PAGE + '<rect x="8" y="6" width="80" height="48" fill="none" stroke="currentColor" stroke-width="2.5"/><rect x="8" y="6" width="80" height="8"/><rect x="13" y="18" width="64" height="13"/><path d="M8 36h80M48 36v18" stroke="currentColor" stroke-width="2.5"/><rect x="13" y="41" width="28" height="3" rx="1" opacity=".6"/>',
		patch: '<rect width="96" height="60" rx="4" opacity=".22"/><rect x="22" y="9" width="52" height="42" rx="13" fill="none" stroke="currentColor" stroke-width="4"/><rect x="27" y="14" width="42" height="32" rx="9" fill="none" stroke="currentColor" stroke-dasharray="2 1.5"/>' + LINES( 34, 24, 28 ),
		folk: PAGE + '<rect x="3" y="3" width="90" height="54" rx="2" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="2 2"/><circle cx="4" cy="4" r="3.5"/><circle cx="92" cy="4" r="3.5"/><circle cx="4" cy="56" r="3.5"/><circle cx="92" cy="56" r="3.5"/><path d="M14 50V25a10 10 0 0 1 20 0v25z" opacity=".45"/>' + LINES( 44, 22, 38 ),
		aero: '<g opacity=".3"><path d="M0 46q48-10 96 0v14H0z"/><circle cx="12" cy="16" r="6"/><circle cx="86" cy="22" r="8"/><circle cx="20" cy="38" r="3"/></g><rect x="26" y="12" width="44" height="36" rx="9"/>' + LINES( 48, 28, 28 ),
		mascot: '<g opacity=".45"><path d="M38 20l3-12 7 6 7-6 3 12z"/><circle cx="48" cy="20" r="9"/></g><rect x="24" y="24" width="48" height="28" rx="5"/><g opacity=".45"><ellipse cx="38" cy="24" rx="5" ry="3"/><ellipse cx="58" cy="24" rx="5" ry="3"/></g>',
		keyhole: '<g opacity=".4"><rect x="10" y="10" width="26" height="40" rx="13"/></g><path d="M23 18a5 5 0 0 1 3 9l2 13h-10l2-13a5 5 0 0 1 3-9z"/><rect x="46" y="14" width="42" height="32" rx="3"/>',
		mosaic: '<g opacity=".35"><rect x="3" y="3" width="44" height="34" rx="2"/><rect x="50" y="3" width="21" height="16" rx="2"/><rect x="74" y="3" width="19" height="16" rx="2"/><rect x="74" y="22" width="19" height="15" rx="2"/><rect x="3" y="40" width="21" height="17" rx="2"/><rect x="27" y="40" width="20" height="17" rx="2"/><rect x="50" y="40" width="21" height="17" rx="2"/><rect x="74" y="40" width="19" height="17" rx="2"/></g><rect x="28" y="16" width="40" height="28" rx="2"/>',
		stamp: PAGE + '<rect x="8" y="10" width="38" height="40" rx="1" opacity=".35"/><rect x="11" y="24" width="32" height="10" rx="1" fill="none" stroke="currentColor" stroke-width="2" transform="rotate(-14 27 29)"/>' + LINES( 54, 20, 32 ),
		record: PAGE + '<circle cx="44" cy="30" r="19" opacity=".85"/><circle cx="44" cy="30" r="5" fill="#fff" opacity=".6"/><rect x="8" y="11" width="38" height="38" rx="1" opacity=".45"/>' + LINES( 66, 20, 22 ),
		label: PAGE + '<rect x="24" y="6" width="48" height="48" rx="1" fill="#fff" stroke="currentColor" stroke-width="1.2"/><rect x="24" y="14" width="48" height="6"/><rect x="30" y="25" width="30" height="4" rx="1"/><path d="M30 42v8M32 42v8M35 42v8M37 42v8M41 42v8M43 42v8M46 42v8M50 42v8M52 42v8M56 42v8M59 42v8M62 42v8M65 42v8" stroke="currentColor" stroke-width="1"/>',
		scratch: PAGE + '<rect x="22" y="8" width="52" height="44" rx="4" fill="none" stroke="currentColor" stroke-width="1.2"/><rect x="28" y="14" width="40" height="14" rx="2" opacity=".35"/><rect x="34" y="34" width="28" height="4" rx="2"/><rect x="38" y="42" width="20" height="3" rx="1.5" opacity=".6"/>',
		grow: PAGE + '<path d="M40 30h16l-2 14H42z"/><path d="M48 30V12" stroke="currentColor" stroke-width="1.5"/><ellipse cx="43" cy="22" rx="5" ry="2" opacity=".7"/><ellipse cx="53" cy="17" rx="5" ry="2" opacity=".7"/><circle cx="48" cy="10" r="3"/><rect x="30" y="49" width="36" height="4" rx="2" opacity=".6"/>',
		checklist: PAGE + '<rect x="24" y="6" width="48" height="48" rx="1" fill="#fff" stroke="currentColor" stroke-width="1"/><rect x="24" y="6" width="48" height="4"/>' + [ 16, 24, 32, 40 ].map( ( y, i ) => '<rect x="30" y="' + y + '" width="4" height="4" fill="none" stroke="currentColor" stroke-width=".8"/><rect x="38" y="' + ( y + 1 ) + '" width="' + ( i < 3 ? 26 : 20 ) + '" height="2" rx="1" opacity="' + ( i < 3 ? .4 : 1 ) + '"/>' ).join( '' ),
		window: PAGE + '<rect width="96" height="60" rx="4" opacity=".3"/><path d="M0 12h96M18 12v48M78 12v48" fill="none" stroke="currentColor" stroke-width="3"/><rect x="28" y="18" width="40" height="30" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/>' + LINES( 34, 26, 28 ),
		hoarding: PAGE + '<rect width="96" height="60" rx="4" opacity=".25"/><path d="M24 0v60M48 0v60M72 0v60" stroke="currentColor" stroke-width="1.2" opacity=".6"/><rect x="8" y="10" width="42" height="30" rx="1"/><path d="M8 42h8v8H8zM18 42h8v8h-8zM38 42h8v8h-8z" opacity=".75"/>',
		ribbon: PAGE + '<rect y="16" width="96" height="6" opacity=".8"/><ellipse cx="41" cy="18" rx="7" ry="5" fill="none" stroke="currentColor" stroke-width="3"/><ellipse cx="55" cy="18" rx="7" ry="5" fill="none" stroke="currentColor" stroke-width="3"/><path d="M46 20l-6 12M50 20l6 12" stroke="currentColor" stroke-width="2.5"/>' + LINES( 30, 38, 36 ),
		coupon: PAGE + '<rect x="12" y="12" width="72" height="36" rx="2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="3 2"/><rect x="68" y="12" width="16" height="36" opacity=".7"/>' + LINES( 18, 22, 40 ) + '<circle cx="18" cy="12" r="2.5"/>',
		queue: PAGE + '<rect x="30" y="3" width="36" height="9" rx="4.5"/><rect x="34" y="11" width="28" height="46" opacity=".85"/><rect x="40" y="18" width="16" height="13" rx="1" fill="#fff" opacity=".85"/><rect x="38" y="37" width="20" height="3" rx="1.5" fill="#fff" opacity=".7"/><rect x="38" y="44" width="20" height="5" rx="2.5" fill="#fff" opacity=".7"/>',
		moved: PAGE + '<path d="M8 8h36v44H8z" opacity=".3"/><path d="M8 26h36M22 8v44" fill="none" stroke="currentColor" stroke-width="2" opacity=".5"/><path d="M22 14a5 5 0 0 1 5 5c0 4-5 8-5 8s-5-4-5-8a5 5 0 0 1 5-5z"/>' + LINES( 52, 20, 34 ) + '<rect x="52" y="38" width="18" height="6" rx="3"/>',
		note: PAGE + '<rect x="26" y="9" width="44" height="44" transform="rotate(-3 48 31)" opacity=".85"/><rect x="28" y="6" width="12" height="5" opacity=".45" transform="rotate(-8 34 8)"/><rect x="56" y="6" width="12" height="5" opacity=".45" transform="rotate(7 62 8)"/>',
		backat: PAGE + '<path d="M48 2v6" stroke="currentColor" stroke-width="1.5"/><rect x="28" y="8" width="40" height="48" rx="4" opacity=".85"/><circle cx="48" cy="30" r="11" fill="none" stroke="#fff" stroke-width="2"/><path d="M48 30v-8M48 30h6" stroke="#fff" stroke-width="2"/>',
		luggage: PAGE + '<path d="M0 18 22 30" stroke="currentColor" stroke-width="1.2"/><path d="M34 14h46v34H34l-10-8V22z" opacity=".85"/><circle cx="30" cy="31" r="3" fill="#fff"/>',
		festive: PAGE + '<path d="M0 4q12 8 24 0t24 0 24 0 24 0M0 56q12-8 24 0t24 0 24 0 24 0" fill="none" stroke="currentColor" stroke-width="1"/><circle cx="12" cy="7" r="2.5"/><circle cx="36" cy="7" r="2.5" opacity=".6"/><circle cx="60" cy="7" r="2.5"/><circle cx="84" cy="7" r="2.5" opacity=".6"/><circle cx="12" cy="53" r="2.5" opacity=".6"/><circle cx="36" cy="53" r="2.5"/><circle cx="60" cy="53" r="2.5" opacity=".6"/><circle cx="84" cy="53" r="2.5"/><rect x="26" y="16" width="44" height="28" rx="3" fill="none" stroke="currentColor" stroke-width="1.5"/>' + LINES( 32, 24, 32 ),
		hours: PAGE + '<rect x="22" y="12" width="52" height="38" rx="3" opacity=".85"/><rect x="30" y="24" width="36" height="4" rx="2" fill="#fff" opacity=".8"/><rect x="30" y="32" width="36" height="4" rx="2" fill="#fff" opacity=".8"/><rect x="60" y="7" width="20" height="9" rx="2" transform="rotate(6 70 11)"/>',
		frame: PAGE + '<rect x="10" y="10" width="30" height="40" rx="1" fill="none" stroke="currentColor" stroke-width="3"/><rect x="15" y="15" width="20" height="30" opacity=".45"/><rect x="50" y="18" width="36" height="24" rx="2"/>',
		film: PAGE + '<rect x="0" y="12" width="96" height="22" opacity=".45"/><rect x="4" y="16" width="20" height="14"/><rect x="28" y="16" width="20" height="14"/><rect x="52" y="16" width="20" height="14"/><rect x="76" y="16" width="20" height="14"/>' + LINES( 30, 40, 36 ),
		story: PAGE + '<rect x="30" y="2" width="36" height="56" rx="5" opacity=".45"/><rect x="34" y="6" width="9" height="1.5"/><rect x="44" y="6" width="9" height="1.5" opacity=".5"/><rect x="54" y="6" width="9" height="1.5" opacity=".5"/><rect x="36" y="40" width="24" height="5" rx="2"/>',
		riso: PAGE + '<circle cx="40" cy="30" r="20" opacity=".4"/><circle cx="56" cy="30" r="20" opacity=".4"/>' + LINES( 30, 24, 36 ),
		bag: PAGE + '<path d="M30 18h36l4 38H26z"/><path d="M40 18a8 8 0 0 1 16 0" fill="none" stroke="currentColor" stroke-width="2"/>',
		curtain: PAGE + '<path d="M0 0h40q-6 30 0 60H0z" opacity=".6"/><path d="M96 0H56q6 30 0 60h40z" opacity=".6"/>' + LINES( 36, 22, 24 ),
		globe: PAGE + '<circle cx="28" cy="26" r="17" opacity=".5"/><rect x="18" y="44" width="20" height="8" rx="2"/>' + LINES( 54, 20, 32 ),
		wanted: PAGE + '<rect x="28" y="4" width="40" height="52" rx="1" opacity=".4"/><rect x="36" y="16" width="24" height="18"/><rect x="34" y="8" width="28" height="4"/><rect x="38" y="40" width="20" height="4"/>',
		news: PAGE + '<rect x="10" y="6" width="76" height="8"/><rect x="10" y="17" width="76" height="1.5"/><rect x="10" y="22" width="36" height="30" opacity=".45"/>' + LINES( 52, 24, 34 ),
		glass: PAGE + '<circle cx="22" cy="16" r="14" opacity=".5"/><circle cx="76" cy="46" r="14" opacity=".5"/><rect x="22" y="12" width="52" height="36" rx="6" opacity=".55"/>' + LINES( 32, 22, 32 ),
		spotlight: PAGE + '<rect width="96" height="60" rx="4" opacity=".55"/><circle cx="48" cy="30" r="22" opacity=".5"/>' + LINES( 32, 24, 32 ),
		fold: PAGE + '<path d="M20 8h28v44H20z" opacity=".7"/><path d="M48 8h28v44H48z" opacity=".45"/>' + LINES( 30, 24, 36 ),
		tilt: PAGE + '<rect x="22" y="10" width="52" height="40" rx="4" transform="rotate(-6 48 30) skewX(-6)"/>',
		aurora: PAGE + '<path d="M0 30q24-24 48 0t48 0v30H0z" opacity=".45"/><path d="M0 18q24-12 48 6t48-6v12q-24 12-48-6T0 30z" opacity=".3"/>' + LINES( 30, 22, 36 ),
		prism: PAGE + '<path d="M48 6 72 50H24z" opacity=".5"/><path d="M60 28h36v4H60z" opacity=".35"/>' + LINES( 30, 40, 36 ),
		layers: PAGE + '<rect x="26" y="8" width="52" height="38" rx="4" opacity=".3"/><rect x="22" y="12" width="52" height="38" rx="4" opacity=".5"/><rect x="18" y="16" width="52" height="38" rx="4"/>',
		focus: PAGE + '<rect width="96" height="60" rx="4" opacity=".3"/><rect x="24" y="12" width="48" height="36" rx="3" fill="none" stroke="currentColor" stroke-width="1.5"/>' + LINES( 32, 22, 32 ),
		bigdate: PAGE + '<text x="10" y="40" font-family="Arial, sans-serif" font-weight="900" font-size="34">14</text><rect x="54" y="22" width="26" height="5" rx="1"/><rect x="54" y="30" width="16" height="4" rx="1" opacity=".6"/><rect x="10" y="48" width="76" height="2"/>',
		typewriter: PAGE + '<rect x="12" y="6" width="72" height="6" rx="3"/><rect x="20" y="12" width="56" height="44" opacity=".45"/>' + LINES( 26, 22, 34 ),
		terminal: PAGE + '<rect x="14" y="8" width="68" height="44" rx="3" opacity=".55"/><circle cx="20" cy="13" r="1.6"/><circle cx="25" cy="13" r="1.6"/><circle cx="30" cy="13" r="1.6"/><rect x="20" y="22" width="4" height="4"/><rect x="26" y="22" width="34" height="4"/><rect x="20" y="30" width="44" height="3" opacity=".6"/>',
		bauhaus: PAGE + '<rect x="10" y="8" width="20" height="20"/><circle cx="42" cy="18" r="10" opacity=".6"/><path d="M10 52a20 20 0 0 1 20-20v20z" opacity=".5"/><path d="M32 52 42 32l10 20z"/>' + LINES( 60, 22, 28 ),
		deco: PAGE + '<path d="M48 60 0 0h12l36 60L36 0h8l4 60 4-60h8L48 60 84 0h12z" opacity=".3"/><rect x="26" y="12" width="44" height="38" opacity=".9"/>',
		crest: PAGE + '<circle cx="48" cy="22" r="13" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="48" cy="22" r="17" fill="none" stroke="currentColor" stroke-width="1" stroke-dasharray="2 2"/>' + LINES( 30, 42, 36 ),
		arcade: PAGE + '<rect x="14" y="8" width="68" height="44" fill="none" stroke="currentColor" stroke-width="3"/><rect x="26" y="18" width="44" height="8"/><rect x="26" y="38" width="44" height="5" opacity=".6"/><rect x="26" y="38" width="28" height="5"/>',
		book: PAGE + '<path d="M8 10q20-4 40 2v42q-20-6-40-2z" opacity=".45"/><path d="M88 10q-20-4-40 2v42q20-6 40-2z" opacity=".25"/><rect x="14" y="18" width="26" height="26"/>' + LINES( 54, 22, 28 ),
		mailbox: PAGE + '<rect x="28" y="4" width="40" height="52" rx="2"/><rect x="34" y="34" width="28" height="8" rx="2" opacity=".5"/>',
		hourglass: PAGE + '<path d="M18 8h24L30 30l12 22H18l12-22z" opacity=".5"/><path d="M22 48h16l-8-10z"/>' + LINES( 52, 22, 34 ),
		rocket: PAGE + '<path d="M28 6c6 6 8 16 6 30H22c-2-14 0-24 6-30z"/><circle cx="20" cy="50" r="7" opacity=".4"/><circle cx="36" cy="50" r="7" opacity=".4"/>' + LINES( 52, 22, 34 ),
		balloons: PAGE + '<ellipse cx="14" cy="20" rx="7" ry="9"/><ellipse cx="82" cy="16" rx="7" ry="9" opacity=".6"/><ellipse cx="86" cy="40" rx="6" ry="8"/><rect x="28" y="14" width="40" height="34" rx="4" opacity=".55"/>',
		bunting: PAGE + '<path d="M0 4 8 14l8-10 8 10 8-10 8 10 8-10 8 10 8-10 8 10 8-10 8 10 8-10z"/>' + LINES( 30, 26, 36 ),
		menu: PAGE + '<rect x="30" y="4" width="36" height="52" rx="1" opacity=".9"/><rect x="0" y="0" width="12" height="12" opacity=".25"/><rect x="24" y="12" width="12" height="12" opacity=".25"/><rect x="84" y="0" width="12" height="12" opacity=".25"/><rect x="72" y="36" width="12" height="12" opacity=".25"/><rect x="0" y="48" width="12" height="12" opacity=".25"/>',
		oven: PAGE + '<rect x="10" y="14" width="34" height="28" rx="3" fill="none" stroke="currentColor" stroke-width="4"/><rect x="16" y="20" width="22" height="16" opacity=".5"/><rect x="16" y="8" width="22" height="3" rx="1.5"/>' + LINES( 54, 22, 32 ),
		brewing: PAGE + '<path d="M12 26h26v12a8 8 0 0 1-8 8H20a8 8 0 0 1-8-8z"/><path d="M38 29a5 5 0 0 1 0 10" fill="none" stroke="currentColor" stroke-width="2.5"/><rect x="8" y="48" width="36" height="3" rx="1.5" opacity=".5"/><path d="M20 22c-2-4 2-6 0-10M28 22c-2-4 2-6 0-10" fill="none" stroke="currentColor" stroke-width="1.4" opacity=".6"/>' + LINES( 54, 22, 32 ),
		wine: PAGE + '<path d="M34 6h28l6 6v36l-6 6H34l-6-6V12z" opacity=".9"/><rect x="28" y="16" width="40" height="4" opacity=".45"/>',
		reserved: PAGE + '<rect x="0" y="42" width="96" height="18" opacity=".3"/><path d="M28 10h40l4 36H24z" opacity=".9"/>',
		letterboard: PAGE + '<rect x="16" y="6" width="64" height="48" rx="1" fill="none" stroke="currentColor" stroke-width="3"/><rect x="18" y="8" width="60" height="44" opacity=".5"/><rect x="26" y="18" width="44" height="5"/><rect x="30" y="28" width="36" height="3"/><rect x="30" y="34" width="36" height="3"/>',
		loyalty: PAGE + '<rect x="20" y="8" width="56" height="44" rx="4" opacity=".45"/><circle cx="30" cy="18" r="4"/><circle cx="41" cy="18" r="4"/><circle cx="52" cy="18" r="4"/><circle cx="63" cy="18" r="4" fill="none" stroke="currentColor"/>' + LINES( 28, 30, 36 ),
		vanity: PAGE + '<rect x="12" y="10" width="30" height="40" rx="3" opacity=".5"/><circle cx="12" cy="18" r="2"/><circle cx="12" cy="30" r="2"/><circle cx="12" cy="42" r="2"/><circle cx="42" cy="18" r="2"/><circle cx="42" cy="30" r="2"/><circle cx="42" cy="42" r="2"/>' + LINES( 52, 22, 34 ),
		barber: PAGE + '<rect x="22" y="6" width="10" height="48" rx="5" opacity=".45"/><path d="M22 14l10-6v6l-10 6zM22 26l10-6v6l-10 6zM22 38l10-6v6l-10 6z"/>' + LINES( 46, 22, 38 ),
		breathe: PAGE + '<circle cx="48" cy="30" r="26" fill="none" stroke="currentColor" opacity=".3"/><circle cx="48" cy="30" r="19" fill="none" stroke="currentColor" opacity=".5"/>' + LINES( 32, 24, 32 ),
		bouquet: PAGE + '<path d="M18 30h20l-8 24h-4z" opacity=".55"/><circle cx="22" cy="24" r="5"/><circle cx="34" cy="24" r="5" opacity=".7"/><circle cx="28" cy="16" r="5"/>' + LINES( 52, 22, 34 ),
		blueprint: PAGE + '<path d="M0 12h96M0 24h96M0 36h96M0 48h96M16 0v60M32 0v60M48 0v60M64 0v60M80 0v60" stroke="currentColor" stroke-width=".5" opacity=".4"/><rect x="22" y="14" width="52" height="32" fill="none" stroke="currentColor" stroke-width="1.5"/><rect x="22" y="8" width="52" height="1"/>',
		puzzle: PAGE + '<rect x="10" y="14" width="12" height="12"/><rect x="22" y="14" width="12" height="12" opacity=".6"/><rect x="34" y="14" width="12" height="12"/><rect x="10" y="26" width="12" height="12" opacity=".6"/><rect x="22" y="26" width="12" height="12"/><rect x="38" y="32" width="12" height="12" opacity=".6" transform="rotate(18 44 38)"/>' + LINES( 58, 22, 30 ),
		paint: PAGE + '<path d="M6 22q20-4 42 0t42-2v14q-22 4-42 0T6 36z"/><rect x="38" y="10" width="20" height="5" opacity=".6"/><rect x="34" y="44" width="28" height="3" rx="1.5" opacity=".6"/>',
		awning: PAGE + '<path d="M0 0h12v12q-6 4-12 0zM24 0h12v12q-6 4-12 0zM48 0h12v12q-6 4-12 0zM72 0h12v12q-6 4-12 0z"/><path d="M12 0h12v12q-6 4-12 0zM36 0h12v12q-6 4-12 0zM60 0h12v12q-6 4-12 0zM84 0h12v12q-6 4-12 0z" opacity=".3"/><rect x="32" y="18" width="32" height="6" rx="1" fill="none" stroke="currentColor"/><rect x="24" y="28" width="48" height="28" rx="1" opacity=".55"/>',
		fishing: PAGE + '<rect x="0" y="48" width="96" height="12" opacity=".4"/><path d="M72 0v44" stroke="currentColor" stroke-width="1"/><ellipse cx="72" cy="46" rx="2.5" ry="3.5"/><rect x="16" y="12" width="44" height="28" rx="3" opacity=".55"/>',
		sleep: PAGE + '<path d="M80 6a10 10 0 1 0 6 18 12 12 0 0 1-6-18z"/><text x="66" y="22" font-family="Georgia, serif" font-size="7" font-weight="700">Z</text>' + LINES( 26, 26, 40 ),
		autoreply: PAGE + '<rect x="14" y="6" width="68" height="48" rx="3" opacity=".45"/><rect x="14" y="6" width="68" height="7" rx="3" opacity=".6"/><rect x="20" y="18" width="16" height="4" rx="2"/><rect x="20" y="26" width="44" height="5"/><rect x="20" y="35" width="2" height="10"/><rect x="25" y="36" width="40" height="3" opacity=".6"/>',
		beach: PAGE + '<rect x="0" y="36" width="96" height="6" opacity=".45"/><rect x="0" y="42" width="96" height="18" opacity=".25"/><path d="M8 26a14 10 0 0 1 28 0z"/><rect x="21" y="26" width="2" height="24"/><rect x="50" y="10" width="38" height="32" rx="3" opacity=".7"/>',
		library: PAGE + '<rect x="26" y="4" width="44" height="44" rx="1" opacity=".55"/><rect x="22" y="40" width="52" height="18" rx="1"/><rect x="34" y="28" width="26" height="8" rx="1" fill="none" stroke="currentColor" stroke-width="1.5" transform="rotate(-5 47 32)"/>',
	};
	function drawing( key ) {
		const box = h( 'span', { class: 'tsl-s-art' } );
		const own = ( D.layouts.find( ( l ) => l.key === key ) || {} ).art;
		box.innerHTML = '<svg viewBox="0 0 96 60" aria-hidden="true" focusable="false" style="fill:currentColor">' + ( ART[ key ] || own || ART.poster ) + '</svg>';
		return box;
	}
	/** A waiting page drawn small, in its colours: for the starts and the quick styles. */
	function sceneOf( layout, look ) {
		const box = h( 'span', { class: 'tsl-p-scene', 'aria-hidden': 'true' }, drawing( layout || 'poster' ) );
		box.style.setProperty( '--c', ( look && look.bg ) || D.defaults.bg || '#14170f' );
		return box;
	}
	/** White or black, whichever reads better on a colour: as the page itself does. */
	const inkOn = ( hex ) => {
		const n = parseInt( String( hex || '#0a0a0a' ).replace( '#', '' ).padEnd( 6, '0' ).slice( 0, 6 ), 16 );
		const lin = ( c ) => ( c /= 255 ) <= 0.03928 ? c / 12.92 : Math.pow( ( c + 0.055 ) / 1.055, 2.4 );
		const l = 0.2126 * lin( n >> 16 ) + 0.7152 * lin( ( n >> 8 ) & 255 ) + 0.0722 * lin( n & 255 );
		return l > 0.36 ? '#0a0a0a' : '#ffffff';
	};
	/** An example drawn small, as it will look: the whole screen, in its layout, words and colours. */
	function exampleOf( d ) {
		const parts = [
			d.kicker ? h( 'small', { text: d.kicker } ) : null,
			h( 'b', { text: d.title } ),
			( d.until && d.clock !== false ) || d.layout === 'countdown' ? h( 'span', { class: 'tsl-p-ex__clock' }, ...[ '12', '08', '45', '30' ].map( ( x ) => h( 'u', { text: x } ) ) ) : null,
			d.progress || d.layout === 'building' || d.layout === 'desktop' ? h( 'span', { class: 'tsl-p-ex__bar' }, h( 'span', { style: 'width:' + ( d.progress || 100 ) + '%' } ) ) : null,
			d.signup !== false ? h( 'span', { class: 'tsl-p-ex__field' }, h( 'span' ) ) : null,
		];
		const box = h( 'span', { class: 'tsl-p-ex is-' + d.layout, 'aria-hidden': 'true' }, h( 'span', { class: 'tsl-p-ex__deco' } ), h( 'span', { class: 'tsl-p-ex__box' }, ...parts.filter( Boolean ) ) );
		box.style.cssText = '--bg:' + d.bg + ';--ink:' + ( d.ink || inkOn( d.bg ) ) + ';--ac:' + d.accent + ';--on:' + inkOn( d.accent ) + ';--font:' + ( { classic: 'Georgia,serif', type: 'ui-monospace,Menlo,monospace', round: 'ui-rounded,system-ui,sans-serif' }[ d.font ] || 'system-ui,sans-serif' );
		return box;
	}
	const layoutName = ( key ) => ( D.layouts.find( ( l ) => l.key === key ) || {} ).label || key;
	const dayOf = ( s ) => ( s ? new Date( s + 'T12:00:00' ).toLocaleDateString( undefined, { day: 'numeric', month: 'long', year: 'numeric' } ) : '' );
	/** The days of the week, as seven buttons. Kept as digits: 1 Monday … 7 Sunday. */
	function weekBox( value, set, label ) {
		const id = 'tsl-n-week-' + ++uid;
		const names = [ t( 'Mon' ), t( 'Tue' ), t( 'Wed' ), t( 'Thu' ), t( 'Fri' ), t( 'Sat' ), t( 'Sun' ) ];
		const full = [ t( 'Monday' ), t( 'Tuesday' ), t( 'Wednesday' ), t( 'Thursday' ), t( 'Friday' ), t( 'Saturday' ), t( 'Sunday' ) ];
		let on = String( value || '' );
		const row = h( 'div', { class: 'tsl-p-days', role: 'group', 'aria-labelledby': id }, names.map( ( name, i ) => h( 'button', { type: 'button', class: 'tsl-p-day', 'aria-label': full[ i ], title: full[ i ], text: name, onclick: () => {
			const days = new Set( on.split( '' ).filter( Boolean ) );
			const d = String( i + 1 );
			days.has( d ) ? days.delete( d ) : days.add( d );
			on = [ ...days ].sort().join( '' );
			set( on );
			draw();
		} } ) ) );
		const draw = () => [ ...row.children ].forEach( ( b, i ) => b.setAttribute( 'aria-pressed', String( on.includes( String( i + 1 ) ) ) ) );
		draw();
		return h( 'div', { class: 'tsl-s-field' }, h( 'span', { class: 'tsl-s-label', id, text: label } ), row );
	}
	/** A button that copies a text. */
	function copyBtn( value, label = t( 'Copy' ) ) {
		const b = btn( label, { onclick: async () => {
			try {
				await navigator.clipboard.writeText( value );
			} catch ( e ) {
				const area = h( 'textarea', { style: 'position:fixed;opacity:0' } );
				area.value = value;
				document.body.append( area );
				area.select();
				document.execCommand( 'copy' );
				area.remove();
			}
			b.textContent = t( 'Copied' );
			speak( t( 'Copied' ) );
			setTimeout( () => ( b.textContent = label ), 1600 );
		} } );
		return b;
	}

	/* The first page of Soon: the switch, what visitors see, and the waiting pages ---------------------------- */
	function startHome() {
		let pages = D.pages;
		let trashed = D.trash;
		let state = D.state;
		let looking = '';
		const bar = h( 'div', { class: 'tsl-s-bar tsl-s-bar--home' }, backBtn, h( 'div', { class: 'tsl-s-title' }, h( 'nav', { class: 'tsl-s-crumbs', 'aria-label': t( 'You are here' ) }, h( 'span', { class: 'tsl-s-crumb', 'aria-current': 'page' }, h( 'h1', { text: t( 'Waiting pages' ) } ) ) ) ), h( 'div', { class: 'tsl-s-actions' }, wideBtn ) );
		const actions = bar.lastChild;
		const card = h( 'section', { class: 'tsl-n-card', 'aria-label': t( 'What visitors see' ) } );
		const inner = h( 'div', { class: 'tsl-s-home__in' } );
		const find = h( 'div', { class: 'tsl-s-home__find' }, finder( t( 'Search waiting pages' ), ( text ) => {
			looking = text;
			draw();
		} ) );
		const home = h( 'main', { class: 'tsl-s-home' }, card, find, inner );
		const nameOf = ( id ) => ( pages.find( ( g ) => g.id === id ) || {} ).name || '';

		let busy = false;
		async function make( path, data ) {
			if ( busy ) {
				return;
			}
			busy = true;
			try {
				const r = await api( { path: D.path + path, method: 'POST', data } );
				location.href = addressOf( r.id ) + '&made=1';
			} catch ( e ) {
				busy = false;
				fail( e );
			}
		}
		function add() {
			const start = ( cover, name, fn, when ) => h( 'button', { type: 'button', class: 'tsl-t-start', onclick: fn }, cover, h( 'span', { class: 'tsl-t-start__words' }, h( 'b', { text: name } ), when ? h( 'small', { text: when } ) : null ) );
			// The examples in the groups of their layouts, as in the list of layouts: easier to find among many.
			const groups = [];
			const at = ( key ) => D.layouts.findIndex( ( l ) => l.key === key );
			[ ...STARTS ].sort( ( a, b ) => at( a.data.layout ) - at( b.data.layout ) ).forEach( ( s ) => {
				const family = ( D.layouts.find( ( l ) => l.key === s.data.layout ) || {} ).family || '';
				const g = groups.find( ( x ) => x[ 0 ] === family ) || groups[ groups.push( [ family, [] ] ) - 1 ];
				g[ 1 ].push( s );
			} );
			const box = ask( t( 'New waiting page' ), [
				h( 'p', { class: 'tsl-s-help', text: t( 'Start empty, or from an example to change.' ) } ),
				h( 'div', { class: 'tsl-t-starts' },
					start( h( 'span', { class: 'tsl-t-start__icon' }, icon( 'plus' ) ), t( 'Empty page' ), () => make( '/create', { name: t( 'New waiting page' ), data: {} } ) )
				),
				...groups.map( ( [ family, list ] ) => h( 'section', { class: 'tsl-t-group' },
					family ? h( 'h3', { class: 'tsl-s-family__name', text: family } ) : null,
					h( 'div', { class: 'tsl-t-starts' }, list.map( ( s ) => start( exampleOf( s.data ), s.name, () => make( '/create', { name: s.name, data: s.data } ), s.when ) ) )
				) ),
			] );
			box.classList.add( 'is-wide', 'is-starts' );
			box.querySelector( '.tsl-t-start' ).focus();
		}
		const took = ( r ) => {
			pages = r.pages;
			trashed = r.trash;
			state = r.state || state;
			drawCard();
			draw();
		};
		const send = async ( path, data ) => {
			try {
				const r = await api( { path: D.path + path, method: 'POST', data } );
				took( r );
				return r;
			} catch ( e ) {
				fail( e );
			}
		};
		/** What the site does: on or off, which page, closures, links, who sees it. The answer is the whole of it. */
		async function sendState( data ) {
			try {
				state = await api( { path: D.path + '/state', method: 'POST', data } );
				drawCard();
				draw();
				return true;
			} catch ( e ) {
				fail( e );
				return false;
			}
		}
		const isShown = ( g ) => !! ( state.shown && state.shown.id === g.id );
		async function showIt( g ) {
			if ( await window.TaseloAsk( { title: t( 'Show %s to visitors?', g.name ), text: t( 'Visitors will see it instead of your site. You, and the roles you chose, keep seeing the real site.' ), yes: t( 'Show it now' ), no: t( 'Cancel' ) } ) && await sendState( { on: true, page: g.id } ) ) {
				toast( t( 'On: visitors see “%s”.', g.name ) );
			}
		}
		async function toTrash( g ) {
			if ( state.on && state.page === g.id && ! await window.TaseloAsk( { title: t( 'Move %s to the trash?', g.name ), text: t( 'Visitors see it now: they will see another waiting page, or your site if there is none.' ), yes: t( 'Move to the trash' ), no: t( 'Cancel' ), danger: true } ) ) {
				return;
			}
			if ( await send( '/trash', { id: g.id, action: 'move' } ) ) {
				toast( t( '%s is in the trash.', g.name ), () => send( '/trash', { id: g.id, action: 'restore' } ) );
			}
		}

		/** "We are open!" about to go: when, to how many, and a way to keep it. */
		function mailing() {
			const m = state.mail;
			if ( ! m || ! m.people ) {
				return null;
			}
			const at = m.when || new Date( m.at * 1000 ).toLocaleTimeString( undefined, { hour: '2-digit', minute: '2-digit' } );
			return h( 'p', { class: 'tsl-n-mail' },
				h( 'span', { text: m.people === 1 ? t( 'At %1$s Soon emails 1 person that “%2$s” is open.', at, nameOf( m.page ) ) : t( 'At %1$s Soon emails %2$d people that “%3$s” is open.', at, m.people, nameOf( m.page ) ) } ),
				D.admin ? btn( t( 'Do not send' ), { class: 'tsl-s-btn tsl-s-btn--quiet', onclick: async () => {
					if ( await sendState( { mail_stop: true } ) ) {
						toast( t( 'Not sent: they are told the next time the page goes.' ) );
					}
				} } ) : null
			);
		}

		/* The switch: on or off for the whole site, and which page. */
		function drawCard() {
			const ready = pages.filter( ( g ) => g.live );
			const shown = state.shown;
			const chosen = pages.find( ( g ) => g.id === state.page && g.live ) || ready[ 0 ];
			const sw = h( 'input', { type: 'checkbox', role: 'switch', class: 'tsl-switch tsl-n-switch', 'aria-label': t( 'Show a waiting page to visitors' ), checked: state.on, disabled: ! ready.length && ! state.on, onchange: async ( e ) => {
				const on = e.target.checked;
				e.target.checked = ! on; // until it is done
				if ( on && ! await window.TaseloAsk( { title: t( 'Show the waiting page to visitors?' ), text: t( 'Visitors will see “%s” instead of your site. You, and the roles you chose, keep seeing the real site.', chosen ? chosen.name : '' ), yes: t( 'Turn it on' ), no: t( 'Cancel' ) } ) ) {
					return;
				}
				if ( await sendState( { on } ) ) {
					toast( on ? t( 'On: visitors see the waiting page.' ) : t( 'Off: visitors see your site.' ) );
					card.querySelector( '.tsl-n-switch' ).focus();
				}
			} } );
			const say = ! ready.length
				? t( 'Publish a waiting page first: until then visitors keep seeing your site.' )
				: shown && shown.closure !== null
					? t( 'Closed today (%1$s): visitors see “%2$s” until midnight. You keep seeing the real site.', shown.closure || t( 'a closure planned' ), nameOf( shown.id ) )
					: shown
						? t( 'Visitors see “%s” instead of your site. You keep seeing the real site.', nameOf( shown.id ) )
						: t( 'Visitors see your site. Turn it on, and they see a waiting page instead.' );
			const mode = shown && ( pages.find( ( g ) => g.id === shown.id ) || {} ).mode;
			const google = mode === 'closed' ? t( 'Google is told the site is closed for now and to come back later: it keeps its place.' ) : mode ? t( 'Google is told not to list the waiting page.' ) : '';
			let pick = null;
			if ( ready.length > 1 ) {
				pick = h( 'select', { class: 'tsl-s-input', id: 'tsl-n-page-' + ++uid, onchange: ( e ) => sendState( { page: e.target.value } ) }, ready.map( ( g ) => h( 'option', { value: g.id, text: g.name } ) ) );
				pick.value = chosen ? chosen.id : '';
			}
			const since = state.on && state.since ? t( 'On since %s.', new Date( state.since * 1000 ).toLocaleDateString( undefined, { day: 'numeric', month: 'long' } ) ) : '';
			card.classList.toggle( 'is-on', !! shown );
			const pill = document.getElementById( 'wp-admin-bar-taselo-soon' ); // "Soon is on" in the admin bar, made when the page was
			if ( pill ) {
				pill.hidden = ! shown;
			}
			card.replaceChildren( ...[
				h( 'div', { class: 'tsl-n-card__head' },
					h( 'span', { class: 'tsl-n-light', 'aria-hidden': 'true' } ),
					h( 'div', { class: 'tsl-n-card__words' },
						h( 'h2', { text: shown ? t( 'Soon is on' ) : t( 'Soon is off' ) } ),
						h( 'p', { text: [ say, since ].filter( Boolean ).join( ' ' ) } ),
						google ? h( 'p', { class: 'tsl-s-help', text: google } ) : null,
						mailing()
					),
					sw
				),
				pick ? h( 'div', { class: 'tsl-s-field tsl-n-pick' }, h( 'label', { class: 'tsl-s-label', for: pick.id, text: t( 'The page visitors see' ) } ), pick ) : null,
				h( 'div', { class: 'tsl-n-card__more' },
					btn( state.closures.length ? t( 'Closures planned (%d)', state.closures.length ) : t( 'Closures planned' ), { onclick: askClosures }, 'calendar' ),
					D.admin ? btn( state.links.length ? t( 'Preview links (%d)', state.links.length ) : t( 'Preview links' ), { onclick: askLinks }, 'key' ) : null,
					btn( t( 'Who sees the site' ), { onclick: askWho }, 'eye' )
				),
			].filter( Boolean ) ); // a null would be written as "null"
		}

		/** Closures planned: on their days a waiting page shows by itself, from midnight to midnight. */
		function askClosures() {
			const list = clone( state.closures );
			const ul = h( 'ul', { class: 'tsl-n-closures' } );
			const empty = h( 'p', { class: 'tsl-s-help', text: t( 'None yet.' ) } );
			const field = ( label, input ) => {
				input.id = 'tsl-n-f-' + ++uid;
				return h( 'div', { class: 'tsl-s-field' }, h( 'label', { class: 'tsl-s-label', for: input.id, text: label } ), input );
			};
			function row( c, i ) {
				const kind = c.week ? 'week' : 'days';
				const seg = h( 'div', { class: 'tsl-s-seg tsl-s-seg--fill', role: 'group', 'aria-label': t( 'When' ) }, [ [ 'days', t( 'On some days' ) ], [ 'week', t( 'Every week' ) ] ].map( ( [ v, label ] ) => h( 'button', { type: 'button', 'aria-pressed': String( v === kind ), text: label, onclick: () => {
					if ( v === 'week' ) {
						c.week = c.week || '7';
						c.from = c.to = '';
						c.yearly = false;
					} else {
						c.week = '';
						c.from = c.from || D.today;
						c.to = c.to || c.from;
					}
					redraw( i );
				} } ) ) );
				const when = kind === 'days' ? [
					h( 'div', { class: 'tsl-n-two' },
						field( t( 'From' ), h( 'input', { type: 'date', class: 'tsl-s-input', value: c.from, onchange: ( e ) => ( c.from = e.target.value ) } ) ),
						field( t( 'To' ), h( 'input', { type: 'date', class: 'tsl-s-input', value: c.to, onchange: ( e ) => ( c.to = e.target.value ) } ) ) ),
					h( 'label', { class: 'tsl-n-check' }, h( 'input', { type: 'checkbox', checked: !! c.yearly, onchange: ( e ) => ( c.yearly = e.target.checked ) } ), h( 'span', { text: t( 'Every year, on the same days' ) } ) ),
				] : [ weekBox( c.week, ( v ) => ( c.week = v ), t( 'Days of the week' ) ) ];
				const pick = h( 'select', { class: 'tsl-s-input', onchange: ( e ) => ( c.page = e.target.value ) },
					h( 'option', { value: '', text: nameOf( state.page ) ? t( 'The same as the switch: “%s”', nameOf( state.page ) ) : t( 'The same as the switch' ) } ),
					pages.filter( ( g ) => g.live ).map( ( g ) => h( 'option', { value: g.id, text: g.name } ) ) );
				pick.value = c.page || '';
				return h( 'li', { class: 'tsl-n-closure' },
					h( 'div', { class: 'tsl-s-row' },
						h( 'input', { type: 'text', class: 'tsl-s-input', value: c.name, maxlength: 60, placeholder: t( 'Name, for you: Christmas, Sundays' ), 'aria-label': t( 'Name of the closure' ), oninput: ( e ) => ( c.name = e.target.value ) } ),
						iconBtn( t( 'Delete %s', c.name || t( 'this closure' ) ), 'trash', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: () => {
							list.splice( i, 1 );
							redraw();
							addBtn.focus();
						} } ) ),
					seg, ...when, field( t( 'Visitors see' ), pick ) );
			}
			function redraw( at ) {
				ul.replaceChildren( ...list.map( row ) );
				empty.hidden = !! list.length;
				if ( at !== undefined && ul.children[ at ] ) {
					ul.children[ at ].querySelector( '[aria-pressed="true"]' ).focus();
				}
			}
			const addBtn = btn( t( 'Add a closure' ), { onclick: () => {
				list.push( { id: '', name: '', page: '', from: D.today, to: D.today, yearly: false, week: '' } );
				redraw();
				ul.lastChild.querySelector( 'input' ).focus();
			} }, 'plus' );
			redraw();
			ask( t( 'Closures planned' ), [
				h( 'p', { class: 'tsl-s-help', text: t( 'Holidays, Sundays, a stocktaking day: on these days the waiting page shows by itself, even with Soon off.' ) } ),
				empty, ul, addBtn,
			], async () => {
				await sendState( { closures: list } );
			} );
		}

		/** Preview links: the real site for who has one, without logging in. */
		function askLinks() {
			const list = h( 'ul', { class: 'tsl-t-list tsl-n-links' } );
			const name = h( 'input', { type: 'text', class: 'tsl-s-input', maxlength: 60, placeholder: t( 'Marco, a client' ) } );
			const word = h( 'input', { type: 'text', class: 'tsl-s-input', maxlength: 40, autocomplete: 'off', spellcheck: 'false', placeholder: t( 'Eight letters or numbers' ) } );
			const until = h( 'input', { type: 'date', class: 'tsl-s-input', min: D.today } );
			const kept = () => state.links.map( ( l ) => ( { key: l.key, name: l.name, until: l.until } ) );
			const fill = () => list.replaceChildren( ...( state.links.length ? state.links.map( ( l, i ) => h( 'li', {},
				h( 'span', { class: 'tsl-p-person' }, h( 'b', { text: l.name } ), h( 'small', { text: ( l.word ? t( 'Password: %s', l.key ) + ' · ' : '' ) + ( ! l.until ? t( 'Works until you delete it' ) : l.until < D.today ? t( 'Ended on %s', dayOf( l.until ) ) : t( 'Works until %s', dayOf( l.until ) ) ) } ) ),
				copyBtn( l.url, t( 'Copy the link' ) ),
				iconBtn( t( 'Delete %s', l.name ), 'trash', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: async () => {
					const next = kept();
					next.splice( i, 1 );
					if ( await sendState( { links: next } ) ) {
						fill();
						toast( t( 'Deleted: the link does not work any more.' ) );
						name.focus();
					}
				} } )
			) ) : [ h( 'li', { class: 'tsl-s-help', text: t( 'No links yet.' ) } ) ] ) );
			const makeBtn = btn( t( 'Make a link' ), { class: 'tsl-s-btn tsl-s-btn--main', onclick: async () => {
				const asked = word.value.replace( /[^A-Za-z0-9-]/g, '' );
				if ( word.value.trim() && asked.length < 8 ) {
					toast( t( 'A password needs eight letters or numbers at least.' ) );
					word.focus();
					return;
				}
				if ( await sendState( { links: kept().concat( { name: name.value.trim(), until: until.value, word: asked } ) } ) ) {
					name.value = until.value = word.value = '';
					fill();
					const made = state.links[ state.links.length - 1 ];
					speak( asked && ! made?.word ? t( 'That password is taken: the link has a secret key instead.' ) : t( 'Link made: copy it and send it.' ) );
					list.lastChild.querySelector( 'button' ).focus();
				}
			} }, 'plus' );
			fill();
			ask( t( 'Preview links' ), [
				h( 'p', { class: 'tsl-s-help', text: t( 'Whoever opens a preview link sees the real site without logging in, until you delete the link.' ) } ),
				list,
				h( 'p', { class: 'tsl-s-help', text: t( 'With a password, visitors can also come in from the Keyhole layout.' ) } ),
				h( 'div', { class: 'tsl-n-make' },
					h( 'label', { class: 'tsl-n-field' }, h( 'span', { text: t( 'Who it is for' ) } ), name ),
					h( 'label', { class: 'tsl-n-field' }, h( 'span', { text: t( 'Password (if you want one)' ) } ), word ),
					h( 'label', { class: 'tsl-n-field' }, h( 'span', { text: t( 'Last day (if you want one)' ) } ), until ),
					makeBtn ),
			] );
			name.focus();
		}

		/** Who keeps seeing the real site, and the pages everyone sees. */
		function askWho() {
			const roles = new Set( state.roles );
			const open = clone( state.open );
			const roleList = h( 'div', { class: 'tsl-n-roles' }, D.roles.map( ( r ) => {
				const always = r.key === 'administrator';
				return h( 'label', { class: 'tsl-n-check' }, h( 'input', { type: 'checkbox', checked: always || roles.has( r.key ), disabled: always || ! D.admin, onchange: ( e ) => ( e.target.checked ? roles.add( r.key ) : roles.delete( r.key ) ) } ), h( 'span', { text: r.label } ) );
			} ) );
			const chosen = h( 'ul', { class: 'tsl-p-places', 'aria-label': t( 'Pages left open' ) } );
			const drawOpen = () => chosen.replaceChildren( ...open.map( ( x, i ) => h( 'li', {}, h( 'span', { text: x.label } ), iconBtn( t( 'Take away %s', x.label ), 'close', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: () => {
				open.splice( i, 1 );
				drawOpen();
				search.focus();
			} } ) ) ) );
			const found = h( 'ul', { class: 'tsl-p-found', hidden: true } );
			let asked = 0;
			let timer = 0;
			const search = h( 'input', { type: 'search', class: 'tsl-s-input', placeholder: t( 'Search pages and posts' ), 'aria-label': t( 'Search pages and posts' ), autocomplete: 'off', oninput: () => {
				clearTimeout( timer );
				timer = setTimeout( look, 250 );
			} } );
			async function look() {
				const words = search.value.trim();
				const mine = ++asked;
				if ( words.length < 2 ) {
					found.hidden = true;
					return;
				}
				try {
					const r = await api( { path: '/wp/v2/search?' + new URLSearchParams( { search: words, type: 'post', per_page: '8', _fields: 'id,title,subtype' } ) } );
					if ( mine !== asked ) {
						return;
					}
					found.replaceChildren( ...( r.length ? r.map( ( x ) => h( 'li', {}, h( 'button', { type: 'button', disabled: open.some( ( y ) => y.id === x.id ), onclick: () => {
						open.push( { id: x.id, label: x.title || '#' + x.id } );
						search.value = '';
						found.hidden = true;
						drawOpen();
						search.focus();
					} }, h( 'b', { text: x.title || '#' + x.id } ), h( 'small', { text: x.subtype } ) ) ) ) : [ h( 'li', { class: 'tsl-s-help', text: t( 'Nothing found.' ) } ) ] ) );
					found.hidden = false;
				} catch ( e ) {
					fail( e );
				}
			}
			drawOpen();
			ask( t( 'Who sees the site' ), [
				h( 'h3', { class: 'tsl-n-h', text: t( 'They keep seeing the real site' ) } ),
				h( 'p', { class: 'tsl-s-help', text: D.admin ? t( 'When they are logged in. Administrators always do.' ) : t( 'When they are logged in. Administrators choose who.' ) } ),
				roleList,
				h( 'h3', { class: 'tsl-n-h', text: t( 'Pages left open' ) } ),
				h( 'p', { class: 'tsl-s-help', text: t( 'Everyone sees these as usual: your terms, a page you share. The privacy policy is always open.' ) } ),
				search, found, chosen,
			], async () => {
				await sendState( D.admin ? { roles: [ ...roles ], open } : { open } );
			} );
		}

		/** The settings of the whole site: who makes the waiting pages, and what deleting the plugin does. */
		function askSettings() {
			const now = D.settings;
			const radios = ( name, list, on ) => list.map( ( [ value, label, more ] ) => h( 'label', { class: 'tsl-s-choice' }, h( 'input', { type: 'radio', name, value, checked: on === value } ), h( 'span', {}, h( 'b', { text: label } ), h( 'small', { text: more } ) ) ) );
			const id = 'tsl-s-set-' + ++uid;
			const who = h( 'fieldset', { class: 'tsl-s-field tsl-s-set' },
				h( 'legend', { class: 'tsl-s-label', text: t( 'Who can make waiting pages' ) } ),
				...radios( id + 'w', [
					[ 'manage_options', t( 'Administrators' ), t( 'Only who looks after the site.' ) ],
					[ 'edit_pages', t( 'Editors and administrators' ), t( 'Who can change every page of the site.' ) ],
					[ 'publish_posts', t( 'Authors too' ), t( 'Who writes and publishes posts. They see and change every waiting page, and turn Soon on and off.' ) ],
				], now.who )
			);
			const warn = h( 'p', { class: 'tsl-s-help tsl-s-warn', hidden: ! now.leave, text: t( 'Deleting the plugin will also delete all the waiting pages (now %d), with their drafts, styles and trash, the closures, the preview links and the email addresses of Sign-ups, for good. The pictures of your media library stay.', now.pages ) } );
			const leave = h( 'fieldset', { class: 'tsl-s-field tsl-s-set', onchange: ( e ) => ( warn.hidden = e.target.value !== '1' ) },
				h( 'legend', { class: 'tsl-s-label', text: t( 'If Taselo Soon is deleted' ) } ),
				...radios( id + 'l', [
					[ '0', t( 'Keep the waiting pages' ), t( 'They come back if you install it again.' ) ],
					[ '1', t( 'Delete them too' ), t( 'For good, with their drafts, styles, trash, closures and sign-ups.' ) ],
				], now.leave ? '1' : '0' ),
				warn
			);
			// An email to the shop at each sign-up.
			const tellOn = h( 'input', { type: 'checkbox', checked: !! now.tell } );
			const tellTo = h( 'input', { type: 'email', class: 'tsl-s-input', value: now.tell || now.admin_email || '', hidden: ! now.tell, 'aria-label': t( 'Send it to' ), placeholder: t( 'Send it to' ) } );
			tellOn.addEventListener( 'change', () => {
				tellTo.hidden = ! tellOn.checked;
				if ( tellOn.checked ) {
					tellTo.focus();
				}
			} );
			const tell = h( 'fieldset', { class: 'tsl-s-field tsl-s-set' },
				h( 'legend', { class: 'tsl-s-label', text: t( 'Sign-ups' ) } ),
				h( 'label', { class: 'tsl-n-check' }, tellOn, h( 'span', { text: t( 'Email me at each new sign-up' ) } ) ),
				tellTo
			);
			// A small Log in button on the waiting page.
			const loginOn = h( 'input', { type: 'checkbox', checked: !! now.login } );
			const login = h( 'fieldset', { class: 'tsl-s-field tsl-s-set' },
				h( 'legend', { class: 'tsl-s-label', text: t( 'On the waiting page' ) } ),
				h( 'label', { class: 'tsl-n-check' }, loginOn, h( 'span', { text: t( 'Show a small Log in button' ) } ) ),
				h( 'p', { class: 'tsl-s-help', text: t( 'For you, when you open the site from your phone.' ) } )
			);
			// The code of a statistics service: only for who WordPress lets add scripts.
			const headCode = null === now.head || undefined === now.head ? null : h( 'textarea', { class: 'tsl-s-input', rows: 4, spellcheck: false, 'aria-label': t( 'Statistics code' ), placeholder: '<script …></script>' } );
			if ( headCode ) {
				headCode.value = now.head || '';
			}
			const head = headCode ? h( 'div', { class: 'tsl-s-field tsl-s-set' },
				h( 'p', { class: 'tsl-s-label', text: t( 'Statistics code' ) } ),
				h( 'p', { class: 'tsl-s-help', text: t( 'Paste the code from Google Analytics or another service. It goes on the waiting page only.' ) } ),
				headCode
			) : null;
			const colours = window.TaseloColours ? window.TaseloColours( now.colours || {}, t ) : null; // the colours of the site, for every Taselo plugin
			ask( t( 'Settings' ), [ who, tell, login, head, colours ? colours.node : null, leave ].filter( Boolean ), async () => {
				try {
					const next = { who: who.querySelector( 'input:checked' ).value, leave: leave.querySelector( 'input:checked' ).value === '1', tell: tellOn.checked ? tellTo.value.trim() : '', login: loginOn.checked };
					if ( headCode ) {
						next.head = headCode.value;
					}
					const c = colours && colours.read();
					if ( c ) {
						next.colours = c;
					}
					D.settings = await api( { path: D.path + '/settings', method: 'POST', data: next } );
					D.yours = D.settings.yours || null;
					toast( t( 'Saved' ) );
				} catch ( e ) {
					toast( t( 'It did not work. Try again.' ) );
				}
			} );
			who.querySelector( 'input:checked' ).focus();
		}
		function askTrash() {
			const list = h( 'ul', { class: 'tsl-t-list' } );
			const fill = () => list.replaceChildren( ...( trashed.length ? trashed.map( ( g ) => h( 'li', {}, h( 'b', { text: g.name } ),
				btn( t( 'Restore' ), { onclick: async () => {
					await send( '/trash', { id: g.id, action: 'restore' } );
					fill();
				} } ),
				btn( t( 'Delete for good' ), { class: 'tsl-s-btn tsl-s-danger', onclick: async () => {
					if ( await window.TaseloAsk( { title: t( 'Delete %s for good?', g.name ), text: t( 'It cannot be brought back.' ), yes: t( 'Delete for good' ), no: t( 'Cancel' ), danger: true } ) ) {
						await send( '/trash', { id: g.id, action: 'delete' } );
						fill();
					}
				} } ) ) ) : [ h( 'li', { text: t( 'The trash is empty.' ) } ) ] ) );
			fill();
			ask( t( 'Trash' ), list );
		}
		/** The email addresses left on the waiting pages: searched, downloaded, deleted. For administrators. */
		async function askSignups() {
			let people = [];
			let csv = '';
			const id = 'tsl-p-people-' + ++uid;
			const count = h( 'p', { class: 'tsl-s-help', role: 'status' } );
			const list = h( 'ul', { class: 'tsl-t-list tsl-p-people', id } );
			const download = h( 'a', { class: 'tsl-s-btn tsl-s-btn--main', href: '#' }, icon( 'import' ), h( 'span', { text: t( 'Download as CSV' ) } ) );
			let timer = 0;
			const search = h( 'input', { type: 'search', class: 'tsl-s-input', placeholder: t( 'Search addresses and names' ), 'aria-label': t( 'Search addresses and names' ), 'aria-controls': id, oninput: () => {
				clearTimeout( timer );
				timer = setTimeout( () => load(), 300 );
			} } );
			const fill = ( all ) => {
				D.signups.count = all;
				count.textContent = all === 1 ? t( 'One address.' ) : t( '%d addresses.', all );
				download.href = csv;
				download.hidden = ! all;
				list.replaceChildren( ...( people.length ? people.map( ( x ) => h( 'li', {},
					h( 'span', { class: 'tsl-p-person' }, h( 'b', { text: x.email } ), h( 'small', { text: [ x.name, x.date, x.notice, x.told ? t( 'told we opened' ) : '' ].filter( Boolean ).join( ' · ' ) } ) ),
					iconBtn( t( 'Delete %s', x.email ), 'trash', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: async () => {
						if ( await window.TaseloAsk( { title: t( 'Delete %s?', x.email ), text: t( 'It cannot be brought back.' ), yes: t( 'Delete' ), no: t( 'Cancel' ), danger: true } ) ) {
							load( [ x.id ] );
						}
					} } )
				) ) : [ h( 'li', { class: 'tsl-s-help', text: search.value ? t( 'No address has these words.' ) : t( 'No sign-ups yet. They come from "Tell me when you open", in the Words of a waiting page.' ) } ) ] ) );
				draw();
			};
			async function load( remove ) {
				try {
					const r = await api( { path: D.path + '/signups', method: 'POST', data: { search: search.value.trim(), delete: remove || [] } } );
					people = r.people;
					csv = r.csv;
					fill( r.count );
					if ( remove ) {
						toast( t( 'Deleted' ) );
					}
				} catch ( e ) {
					fail( e );
				}
			}
			ask( t( 'Sign-ups' ), [
				h( 'p', { class: 'tsl-s-help', text: t( 'Addresses left with the box ticked: they stay on your site, and Soon writes to them once when you open.' ) } ),
				h( 'div', { class: 'tsl-s-row' }, search, download ),
				count,
				list,
			] );
			await load();
			search.focus();
		}
		/** Seen and signed up: what visitors did with a waiting page. */
		const numbersOf = ( n ) => n && n.seen ? [ t( '%d seen', n.seen ), n.joined ? t( '%d signed up', n.joined ) : '' ].filter( Boolean ).join( ' · ' ) : '';
		function tile( g ) {
			const [ computer, , phone ] = g.layouts || [];
			const now = ! g.live ? t( 'Not published yet' ) : isShown( g ) ? t( 'Visitors see it now' ) : g.draft ? t( 'Changes not published' ) : t( 'Ready' );
			const kind = g.mode === 'closed' ? t( 'Closed for now' ) : t( 'Coming soon' );
			const li = h( 'li', { class: 'tsl-s-tile' + ( isShown( g ) ? ' is-on' : '' ) } );
			const more = iconBtn( t( 'Actions for %s', g.name ), 'more', { class: 'tsl-s-icon tsl-s-icon--sm tsl-s-menu__more', 'aria-haspopup': 'menu', 'aria-expanded': 'false', onclick: () => menuToggle( li, home, more, g.name, [
				[ t( 'Open' ), 'open', () => ( location.href = addressOf( g.id ) ) ],
				g.live && ! ( state.on && state.page === g.id ) && [ t( 'Show it to visitors' ), 'eye', () => showIt( g ) ],
				[ t( 'Rename' ), 'pencil', () => askText( t( 'Rename' ), g.name, 60, ( name ) => send( '/rename', { id: g.id, name } ) ) ],
				[ t( 'Duplicate' ), 'copy', () => make( '/copy', { id: g.id } ) ],
				[ t( 'Move to the trash' ), 'trash', () => toTrash( g ), 'is-danger' ],
			] ) } );
			li.append( h( 'a', { href: addressOf( g.id ), draggable: 'false' },
				// The same drawing as in Taselo Hub: the waiting page, in its layout, colours and heading.
				h( 'span', { class: 'tsl-s-tile__cover' }, g.src ? h( 'img', { class: 'tsl-p-cover', src: g.src, alt: '', loading: 'lazy', decoding: 'async' } ) : sceneOf( computer || phone, g.look ), isShown( g ) ? h( 'span', { class: 'tsl-n-badge', text: t( 'Live' ) } ) : null ),
				h( 'b', { text: g.name } ), h( 'small', { text: [ now, kind, layoutName( computer ) ].filter( Boolean ).join( ' · ' ) } ),
				numbersOf( g.numbers ) ? h( 'small', { class: 'tsl-p-numbers' }, icon( 'numbers' ), h( 'span', { text: numbersOf( g.numbers ) } ) ) : null
			), more );
			return li;
		}
		function draw() {
			closeActions();
			find.hidden = pages.length < 8;
			actions.querySelectorAll( '[data-home]' ).forEach( ( n ) => n.remove() );
			actions.prepend( ...[
				trashed.length ? btn( String( trashed.length ), { 'data-home': '1', class: 'tsl-s-btn tsl-s-btn--quiet', 'aria-label': t( 'Trash' ) + ' (' + trashed.length + ')', title: t( 'Trash' ), onclick: askTrash }, 'trash' ) : '',
				D.signups ? btn( t( 'Sign-ups' ) + ( D.signups.count ? ' ' + D.signups.count : '' ), { 'data-home': '1', class: 'tsl-s-btn tsl-s-btn--quiet', onclick: askSignups }, 'mail' ) : '',
				D.settings ? iconBtn( t( 'Settings' ), 'gear', { 'data-home': '1', class: 'tsl-s-icon tsl-s-icon--bar', onclick: askSettings } ) : '',
				btn( t( 'New waiting page' ), { 'data-home': '1', class: 'tsl-s-btn tsl-s-btn--main', onclick: add }, 'plus' ),
			].filter( Boolean ) );
			const words = plain( looking ).split( /\s+/ ).filter( Boolean );
			const list = pages.filter( ( g ) => {
				const text = words.length && plain( [ g.name, g.title || '', g.words || '' ].join( ' ' ) );
				return ! words.length || words.every( ( w ) => text.includes( w ) );
			} );
			inner.replaceChildren( ...[
				list.length ? h( 'ul', { class: 'tsl-s-tiles is-l' }, list.map( tile ) ) : h( 'div', { class: 'tsl-s-empty' }, h( 'h2', { text: words.length ? t( 'No waiting page has these words.' ) : t( 'No waiting pages yet' ) } ), words.length ? null : h( 'p', { text: t( 'A new site on the way, works, holidays, a day of stocktaking: a page that tells visitors what is happening, and when you are back.' ) } ), words.length ? null : btn( t( 'New waiting page' ), { class: 'tsl-s-btn tsl-s-btn--main', onclick: add }, 'plus' ) ),
			].filter( Boolean ) );
		}
		root.classList.add( 'is-home' );
		root.replaceChildren( bar, home, toasts );
		drawExpanded();
		drawCard();
		draw();
		height();
		if ( params.has( 'settings' ) ) {
			params.delete( 'settings' );
			history.replaceState( null, '', location.pathname + '?' + params );
			if ( D.settings ) {
				askSettings();
			}
		}
		if ( params.has( 'signups' ) && D.signups ) {
			params.delete( 'signups' );
			history.replaceState( null, '', location.pathname + '?' + params );
			askSignups();
		}
		if ( params.has( 'new' ) ) {
			params.delete( 'new' );
			history.replaceState( null, '', location.pathname + '?' + params );
			add();
		}
	}
	if ( D.home ) {
		startHome();
		return;
	}

	/* State ---------------------------------------------------------------------------- */
	const S = { name: D.name, data: D.data, styles: D.styles, tab: 'words', device: 'computer' };
	const options = Object.fromEntries( D.options.map( ( c ) => [ c.key, c ] ) );
	let watchers = [];
	const past = [];
	const future = [];
	let lastKey = '';
	let lastTime = 0;
	const snapshot = () => JSON.stringify( { name: S.name, data: S.data } );
	let now = snapshot();
	const LAYOUT = { computer: 'layout', tablet: 'layout_tablet', phone: 'layout_phone' };
	const shapeNow = () => Object.values( LAYOUT ).map( ( k ) => S.data[ k ] ).join() + S.device;
	let shape = '';

	/** Changes the state: undo, preview and saving follow from here. Changes with the same key, close in time, are one step back. */
	function change( fn, key ) {
		fn();
		const next = snapshot();
		if ( next === now ) {
			return;
		}
		if ( ! key || key !== lastKey || Date.now() - lastTime > 1200 ) {
			past.push( now );
			if ( past.length > 100 ) {
				past.shift();
			}
		}
		future.length = 0;
		lastKey = key || '';
		lastTime = Date.now();
		now = next;
		after();
	}
	function travel( from, to ) {
		if ( from.length ) {
			to.push( now );
			now = from.pop();
			lastKey = '';
			Object.assign( S, JSON.parse( now ) );
			after( true );
		}
	}
	const undo = () => travel( past, future );
	const redo = () => travel( future, past );
	function after( all ) {
		refresh( all );
		preview();
		save();
	}

	/* Saving --------------------------------------------------------------------------- */
	let rev = D.rev;
	let hasDraft = D.draft;
	let live = D.live;
	let pending = false;
	let saving = null;
	let saveTimer = 0;
	let stuck = ''; // conflict or gone: nothing more is saved until someone decides
	function save() {
		pending = true;
		if ( stuck ) {
			return;
		}
		status( 'saving' );
		clearTimeout( saveTimer );
		saveTimer = setTimeout( flush, 700 );
	}
	async function flush( how = {} ) {
		clearTimeout( saveTimer );
		while ( saving ) {
			await saving;
		}
		if ( stuck && ! how.force ) {
			return false;
		}
		if ( ! pending && ! how.publish && ! how.force ) {
			return true;
		}
		pending = false;
		saving = api( { path: D.path + '/draft', method: 'POST', data: { collection: D.collection, rev, name: S.name.trim() || D.name, data: S.data, publish: !! how.publish, force: !! how.force } } )
			.then( ( r ) => {
				rev = r.rev;
				hasDraft = r.draft;
				live = r.live;
				stuck = '';
				status( pending ? 'saving' : 'saved' );
				return true;
			} )
			.catch( ( e ) => {
				pending = true;
				stuck = e && e.code === 'taselo_changed' ? 'conflict' : e && e.code === 'taselo_gone' ? 'gone' : '';
				status( stuck || 'error' );
				speak( statusText.textContent, 'assertive' );
				if ( ! stuck ) {
					saveTimer = setTimeout( flush, 10000 );
				}
				return false;
			} )
			.finally( () => ( saving = null ) );
		return saving;
	}
	window.addEventListener( 'online', () => pending && flush() );
	window.addEventListener( 'beforeunload', ( e ) => {
		if ( stuck !== 'gone' && ( pending || saving ) ) {
			flush();
			e.preventDefault();
			e.returnValue = '';
		}
	} );
	const statusText = h( 'span', { class: 'tsl-s-status' } );
	let onStatus = () => {}; // the first steps, once they are there: Publish ticks itself
	const publishBtn = btn( t( 'Publish' ), { class: 'tsl-s-btn tsl-s-btn--main', onclick: async () => {
		publishBtn.disabled = true;
		if ( await flush( { publish: true } ) ) {
			speak( t( 'Published' ) );
		}
	} } );
	function status( state ) {
		publishBtn.disabled = ! hasDraft && state === 'saved' || state === 'gone';
		if ( state === 'error' && statusText.dataset.state === 'error' ) {
			return; // already said, and the button may have the focus
		}
		statusText.dataset.state = state === 'saved' && hasDraft ? 'draft' : state === 'gone' ? 'error' : state;
		const say = {
			saving: () => [ t( 'Saving…' ) ],
			saved: () => [ hasDraft ? t( 'Draft saved' ) : t( 'Published' ) ],
			error: () => [ t( 'Not saved' ) + ' ', btn( t( 'Try again' ), { class: 'tsl-s-link', onclick: () => flush() } ) ],
			gone: () => [ t( 'This waiting page has been deleted.' ) ],
			conflict: () => [ t( 'Someone else has changed this waiting page.' ) + ' ',
				btn( t( 'Load their version' ), { class: 'tsl-s-link', onclick: () => {
					pending = false;
					location.reload();
				} } ),
				btn( t( 'Keep mine' ), { class: 'tsl-s-link', onclick: () => flush( { force: true } ) } ) ],
		};
		statusText.replaceChildren( ...say[ state ]() );
		watchers.forEach( ( fn ) => fn() );
		onStatus();
	}

	/* Preview: the waiting page alone, as visitors see it ---------------------------------- */
	const WIDTH = { computer: 1280, tablet: 820, phone: 390 };
	const HIGH = { computer: 800, tablet: 1100, phone: 780 };
	const frame = h( 'iframe', { class: 'tsl-s-frame', title: t( 'Preview' ) } );
	const url = new URL( D.frame, location.href );
	url.protocol = location.protocol;
	url.host = location.host;
	frame.src = url.href;
	// A small round button in the top corner: the page arrives again, with its movement.
	const again = h( 'button', { type: 'button', class: 'tsl-s-icon tsl-p-again', 'aria-label': t( 'Show it arriving again' ), title: t( 'Show it arriving again' ), onclick: () => preview( 0, true ) }, icon( 'refresh' ) );
	const stage = h( 'div', { class: 'tsl-s-stage tsl-p-stage' }, h( 'div', { class: 'tsl-s-screen' }, frame ) );
	const note = h( 'p', { class: 'tsl-s-note', role: 'alert', hidden: true, text: t( 'The preview could not be loaded.' ) } );
	const check = h( 'div', { class: 'tsl-t-check', role: 'status', hidden: true } );
	stage.append( note, check, again );
	let ready = false;
	let html = null;
	let fresh = true; // the next one arrives again
	let previewTimer = 0;
	let request = 0;
	const post = ( message ) => ready && frame.contentWindow.postMessage( Object.assign( { taselo: 'soon-panel' }, message ), location.origin );
	function preview( wait = 140, anew = false ) {
		if ( anew || shape !== shapeNow() ) {
			fresh = true;
			shape = shapeNow();
		}
		clearTimeout( previewTimer );
		previewTimer = setTimeout( async () => {
			const mine = ++request;
			try {
				const r = await api( { path: D.path + '/preview', method: 'POST', data: { data: S.data } } );
				if ( mine === request ) {
					html = r.html;
					note.hidden = true;
					post( { html, again: fresh } );
					fresh = ! ready;
				}
			} catch ( e ) {
				if ( mine === request ) {
					note.hidden = false;
					preview( 15000 );
				}
			}
		}, wait );
	}
	window.addEventListener( 'message', ( e ) => {
		const m = e.data || {};
		if ( e.source !== frame.contentWindow || m.taselo !== 'soon-frame' ) {
			return;
		}
		if ( m.ready ) {
			ready = true;
			if ( html !== null ) {
				post( { html, again: true } );
				fresh = false;
			}
		}
		if ( m.undo || m.redo ) {
			( m.undo ? undo : redo )();
		}
	} );
	/** The frame keeps the real size of the screen, scaled to fit the space: the whole screen, as a visitor sees it. */
	function fit() {
		const style = getComputedStyle( stage );
		const w = stage.clientWidth - parseFloat( style.paddingLeft ) * 2;
		const tall = stage.clientHeight - parseFloat( style.paddingTop ) * 2;
		const width = WIDTH[ S.device ];
		const high = S.device === 'computer' ? Math.max( 600, Math.round( width * tall / Math.max( 1, w ) ) ) : HIGH[ S.device ];
		const scale = Math.min( 1, w / width, tall / high );
		const screen = stage.firstChild;
		screen.style.width = Math.floor( width * scale ) + 'px';
		screen.style.height = Math.floor( high * scale ) + 'px';
		screen.style.marginInlineStart = Math.max( 0, Math.floor( ( w - width * scale ) / 2 ) ) + 'px';
		screen.style.marginTop = Math.max( 0, Math.round( ( tall - high * scale ) / 2 ) ) + 'px';
		frame.style.width = width + 'px';
		frame.style.height = high + 'px';
		frame.style.transform = scale < 1 ? 'scale(' + scale + ')' : 'none';
	}
	new ResizeObserver( fit ).observe( stage );

	/* The layout of the screen shown ---------------------------------------------------- */
	const layoutNow = () => S.data[ LAYOUT[ S.device ] ];
	const setLayout = ( key ) => change( () => ( S.data[ LAYOUT[ S.device ] ] = key ) );
	const PHOTO = [ 'poster', 'split', 'slideshow', 'magazine', 'patch', 'mosaic' ];
	const picturesCount = () => ( S.data.picture ? 1 : 0 ) + ( S.data.pictures || [] ).length;
	/** What would not work well on this screen, with the way out. */
	function drawCheck() {
		const l = layoutNow();
		let say = '';
		let fix = null;
		if ( ! String( S.data.title || '' ).trim() && ! String( S.data.text || '' ).trim() ) {
			say = t( 'The page has no words yet: write them in Words.' );
			fix = [ t( 'Write the heading' ), () => reach( 'words', 'title' ) ];
		} else if ( PHOTO.includes( l ) && ! picturesCount() ) {
			say = t( '%s is made for a picture: choose one under Photos. Until then it shows a soft colour.', layoutName( l ) );
			fix = [ t( 'Choose a picture' ), () => reach( 'style', 'picture' ) ];
		} else if ( l === 'slideshow' && picturesCount() < 2 ) {
			say = t( 'Slideshow needs two pictures or more: add them under Photos.' );
			fix = [ t( 'Add pictures' ), () => reach( 'style', 'pictures' ) ];
		} else if ( l === 'mosaic' && picturesCount() < 4 ) {
			say = t( 'Photo mosaic looks best with four pictures or more: add them under Photos.' );
			fix = [ t( 'Add pictures' ), () => reach( 'style', 'pictures' ) ];
		} else if ( l === 'keyhole' && ! ( D.state?.links || [] ).some( ( k ) => k.word ) ) {
			say = t( 'Keyhole lets in who has a password: make one in Preview links, on the first page of Soon.' );
			fix = [ t( 'Go there' ), () => ( window.location.href = addressOf( '' ) ) ];
		} else if ( l === 'countdown' && ! S.data.until ) {
			say = t( 'Countdown counts the days to the opening: choose the day in Words.' );
			fix = [ t( 'Choose the day' ), () => reach( 'words', 'until' ) ];
		} else if ( S.data.until && S.data.until < D.today ) {
			say = t( 'The opening day has passed: the countdown stays at zero. Change the day in Words.' );
			fix = [ t( 'Choose the day' ), () => reach( 'words', 'until' ) ];
		}
		check.hidden = ! say;
		if ( check.dataset.say !== say ) {
			check.dataset.say = say;
			check.replaceChildren( ...[ h( 'span', { text: say } ), fix && btn( fix[ 0 ], { onclick: fix[ 1 ] } ) ].filter( Boolean ) ); // a null would be written as "null"
		}
	}
	function go( tab ) {
		S.tab = tab;
		refresh( true );
		panel.scrollTop = 0;
	}

	/* Header --------------------------------------------------------------------------- */
	const nameInput = h( 'input', { class: 'tsl-s-name', type: 'text', maxlength: 60, 'aria-label': t( 'Name of this waiting page' ), value: S.name,
		oninput: ( e ) => change( () => ( S.name = e.target.value ), 'name' ),
		onkeydown: ( e ) => e.key === 'Enter' && e.target.blur(),
		onblur: ( e ) => {
			if ( ! S.name.trim() ) {
				change( () => ( S.name = D.name ) );
			}
			e.target.value = S.name;
		},
	} );
	const undoBtn = iconBtn( t( 'Undo' ), 'undo', { onclick: undo } );
	const redoBtn = iconBtn( t( 'Redo' ), 'redo', { onclick: redo } );
	const devices = h( 'div', { class: 'tsl-s-seg tsl-s-devices', role: 'group', 'aria-label': t( 'Preview size' ) }, [ [ 'computer', t( 'Computer' ) ], [ 'tablet', t( 'Tablet' ) ], [ 'phone', t( 'Phone' ) ] ].map( ( [ key, label ] ) =>
		h( 'button', { type: 'button', 'data-device': key, onclick: () => device( key ) }, icon( key ), h( 'span', { text: label } ) )
	) );
	function device( key ) {
		S.device = key;
		devices.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b.dataset.device === key ) ) );
		fit();
		preview( 0, true );
		refresh();
	}
	const crumb = h( 'nav', { class: 'tsl-s-crumbs', 'aria-label': t( 'You are here' ) }, h( 'a', { class: 'tsl-s-crumb', href: addressOf( '' ), onclick: async ( e ) => {
		if ( ! ( e.metaKey || e.ctrlKey || e.shiftKey ) && ( pending || saving ) && stuck !== 'gone' ) {
			e.preventDefault();
			if ( await flush() ) {
				location.href = addressOf( '' );
			} else {
				toast( t( 'Not saved yet. Check the connection and try again.' ) );
			}
		}
	} }, icon( 'sign' ), h( 'span', { text: t( 'Waiting pages' ) } ) ), icon( 'right' ) );
	const header = h( 'div', { class: 'tsl-s-bar' }, backBtn, h( 'div', { class: 'tsl-s-title' }, crumb, nameInput ), h( 'div', { class: 'tsl-s-actions' }, statusText, undoBtn, redoBtn, devices, railBtn, wideBtn, publishBtn ) );

	/* Controls ------------------------------------------------------------------------- */
	const shows = ( rule ) => ! rule || ( rule[ 0 ] === 'any' ? rule[ 1 ].some( shows ) : rule[ 0 ] === 'all' ? rule[ 1 ].every( shows ) : showsOne( rule ) );
	const facts = {};
	const valueOf = ( key ) => ( facts[ key ] ? facts[ key ]() : S.data[ key ] );
	const showsOne = ( rule ) => rule[ 1 ].some( ( v ) => ( v[ 0 ] === '!' ? String( valueOf( rule[ 0 ] ) ?? '' ) !== v.slice( 1 ) : String( valueOf( rule[ 0 ] ) ) === v ) );
	const put = ( c, value ) => change( () => ( S.data[ c.key ] = value ), 'data.' + c.key );
	function lightOf( hex ) {
		const c = [ 1, 3, 5 ].map( ( i ) => parseInt( hex.slice( i, i + 2 ), 16 ) / 255 ).map( ( v ) => ( v <= 0.03928 ? v / 12.92 : ( ( v + 0.055 ) / 1.055 ) ** 2.4 ) );
		return 0.2126 * c[ 0 ] + 0.7152 * c[ 1 ] + 0.0722 * c[ 2 ];
	}
	const contrast = ( a, b ) => {
		const [ x, y ] = [ lightOf( a ), lightOf( b ) ].sort( ( p, q ) => q - p );
		return ( x + 0.05 ) / ( y + 0.05 );
	};
	/** The parts of a control, for an option or for anything else: get and set its value. */
	function control( c, get = () => S.data[ c.key ], give = ( value ) => put( c, value ) ) {
		const id = 'tsl-s-' + c.key + '-' + ++uid;
		const label = ( tag = 'label' ) => h( tag, tag === 'label' ? { class: 'tsl-s-label', for: id, text: c.label } : { class: 'tsl-s-label', id: id + '-l', text: c.label } );
		const help = c.help ? h( 'p', { class: 'tsl-s-help', text: c.help } ) : null;
		let node;
		let update;
		if ( c.type === 'range' ) {
			const slider = h( 'input', { type: 'range', id, min: c.min, max: c.max, step: c.step || 1, oninput: ( e ) => give( Number( e.target.value ) ) } );
			const number = h( 'input', { type: 'number', class: 'tsl-s-number', 'aria-label': c.label, min: c.min, max: c.max, onchange: ( e ) => give( Math.max( c.min, Math.min( c.max, Math.round( Number( e.target.value ) ) || 0 ) ) ) } );
			const auto = c.nullable ? btn( t( 'Automatic' ), { class: 'tsl-s-link', onclick: () => give( null ) } ) : null;
			node = h( 'div', { class: 'tsl-s-field' }, h( 'div', { class: 'tsl-s-row' }, label(), h( 'span', { class: 'tsl-s-value' }, auto, number, c.unit ? h( 'span', { 'aria-hidden': 'true', text: c.unit } ) : null ) ), slider, help );
			update = () => {
				const v = get();
				const none = v === null || v === undefined;
				const shown = none ? c.usual || c.min : v;
				slider.value = shown;
				if ( document.activeElement !== number ) {
					number.value = none ? '' : shown;
				}
				slider.style.setProperty( '--at', ( ( shown - c.min ) / ( c.max - c.min ) ) * 100 + '%' );
				if ( auto ) {
					auto.setAttribute( 'aria-pressed', String( none ) );
				}
			};
		} else if ( c.type === 'toggle' ) {
			const box = h( 'input', { type: 'checkbox', role: 'switch', class: 'tsl-switch', id, onchange: ( e ) => give( e.target.checked ) } );
			node = h( 'div', { class: 'tsl-s-field tsl-s-field--switch' }, label(), box, help );
			update = () => ( box.checked = !! get() );
		} else if ( c.type === 'color' ) {
			const pick = h( 'input', { type: 'color', id, oninput: ( e ) => give( e.target.value ) } );
			const hex = h( 'input', { type: 'text', class: 'tsl-s-hex', 'aria-label': c.label, maxlength: 7, placeholder: t( 'Automatic' ), onchange: ( e ) => {
				const v = e.target.value.trim().replace( /^([0-9a-f]{3}|[0-9a-f]{6})$/i, '#$1' );
				if ( v === '' || /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test( v ) ) {
					give( v.replace( /^#(.)(.)(.)$/, '#$1$1$2$2$3$3' ).toLowerCase() || c.inherit || '' );
				}
				update();
			} } );
			const clear = iconBtn( t( 'Automatic' ), 'close', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: () => {
				give( c.inherit || '' );
				pick.focus();
			} } );
			const warn = c.key === 'ink' ? h( 'p', { class: 'tsl-s-warn', role: 'status' } ) : null;
			node = h( 'div', { class: 'tsl-s-field' }, h( 'div', { class: 'tsl-s-row' }, label(), h( 'span', { class: 'tsl-s-color' }, h( 'span', { class: 'tsl-s-swatch' }, pick ), hex, clear ) ), warn, help );
			update = () => {
				const v = get() || '';
				pick.value = v || '#ffffff';
				pick.parentNode.classList.toggle( 'is-auto', ! v );
				hex.value = v;
				clear.classList.toggle( 'is-off', v === ( c.inherit || '' ) );
				if ( warn ) {
					warn.textContent = v && S.data.bg && contrast( v, S.data.bg ) < 4.5 ? t( 'This text may be hard to read on this background.' ) : '';
				}
			};
		} else if ( c.type === 'select' ) {
			// A list too long for buttons: the categories of a shop, what a column shows.
			const select = h( 'select', { class: 'tsl-s-input', id, onchange: ( e ) => give( e.target.value ) }, c.choices.map( ( o ) => h( 'option', { value: o.value, text: o.label } ) ) );
			node = h( 'div', { class: 'tsl-s-field' }, label(), select, help );
			update = () => ( select.value = String( get() ?? '' ) );
		} else if ( c.type === 'date' ) {
			const input = h( 'input', { type: 'date', class: 'tsl-s-input', id, onchange: ( e ) => give( e.target.value ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), input, help );
			update = () => document.activeElement !== input && ( input.value = get() || '' );
		} else if ( c.type === 'text' && ! c.ui ) {
			const input = h( 'input', { type: 'text', class: 'tsl-s-input', id, maxlength: c.maxlength || 200, placeholder: c.placeholder || '', spellcheck: c.placeholder ? 'false' : 'true', oninput: ( e ) => give( e.target.value ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), input, help );
			update = () => document.activeElement !== input && ( input.value = get() || '' );
		} else if ( c.ui === 'area' ) {
			const input = h( 'textarea', { class: 'tsl-s-input', id, rows: 4, maxlength: 3000, oninput: ( e ) => give( e.target.value ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), input, help );
			update = () => document.activeElement !== input && ( input.value = get() || '' );
		} else if ( c.ui === 'time' ) {
			const input = h( 'input', { type: 'time', class: 'tsl-s-input', id, onchange: ( e ) => give( e.target.value || '00:00' ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), input, help );
			update = () => document.activeElement !== input && ( input.value = get() || '00:00' );
		} else if ( c.type === 'url' ) {
			const input = h( 'input', { type: 'url', class: 'tsl-s-input', id, maxlength: 500, placeholder: c.placeholder || 'https://', spellcheck: 'false', oninput: ( e ) => give( e.target.value.trim() ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), input, help );
			update = () => document.activeElement !== input && ( input.value = get() || '' );
		} else if ( c.type === 'media' ) {
			// A picture of the media library.
			const thumb = h( 'img', { class: 'tsl-p-thumb', alt: '' } );
			const pick = btn( t( 'Choose' ), { id, onclick: () => {
				const media = window.wp.media( { title: c.label, multiple: false, library: { type: 'image' }, button: { text: t( 'Choose' ) } } );
				media.on( 'select', () => {
					const a = media.state().get( 'selection' ).first().toJSON();
					change( () => {
						S.data[ c.key ] = ( ( a.sizes && ( a.sizes.large || a.sizes.medium_large ) ) || a ).url;
						if ( c.key === 'picture' && ! String( S.data.picture_alt || '' ).trim() && a.alt ) {
							S.data.picture_alt = a.alt;
						}
					} );
				} );
				media.open();
			} }, 'picture' );
			const drop = btn( t( 'Remove' ), { onclick: () => give( '' ) } );
			node = h( 'div', { class: 'tsl-s-field' }, label(), h( 'div', { class: 'tsl-p-media' }, thumb, pick, drop ), help );
			update = () => {
				const v = get() || '';
				thumb.hidden = drop.hidden = ! v;
				if ( v && thumb.getAttribute( 'src' ) !== v ) {
					thumb.src = v;
				}
				pick.lastChild.textContent = v ? t( 'Change' ) : t( 'Choose' );
			};
		} else {
			const group = h( 'div', { class: 'tsl-s-seg tsl-s-seg--fill', role: 'group', 'aria-labelledby': id + '-l' }, c.choices.map( ( o ) => h( 'button', { type: 'button', 'data-v': o.value, text: o.label, onclick: () => give( o.value ) } ) ) );
			node = h( 'div', { class: 'tsl-s-field' }, label( 'span' ), group, help );
			update = () => group.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b.dataset.v === String( get() ) ) ) );
		}
		node.dataset.control = c.key;
		watchers.push( () => {
			node.hidden = ! shows( c.show_if );
			update();
		} );
		return node;
	}
	/* Design --------------------------------------------------------------------------- */
	/** The settings of one layout: seen with it. */
	// The options of Layout besides the three screens (those of add-ons too): each seen with the layouts its rule names.
	const SCREEN_KEYS = [ 'layout', 'layout_tablet', 'layout_phone' ];
	/** Of a rule: the layouts it names (its 'any' over the screens), and the rest of it (what else it needs). */
	const layoutRule = ( rule ) => {
		const parts = rule && rule[ 0 ] === 'all' ? rule[ 1 ] : [ rule ];
		const any = parts.find( ( r ) => r && r[ 0 ] === 'any' && r[ 1 ].some( ( x ) => SCREEN_KEYS.includes( x[ 0 ] ) ) );
		return { layouts: any ? [ ...new Set( any[ 1 ].flatMap( ( r ) => ( SCREEN_KEYS.includes( r[ 0 ] ) ? r[ 1 ] : [] ) ) ) ] : [], rest: parts.filter( ( r ) => r && r !== any ) };
	};
	function layoutBox() {
		const art = h( 'span', { class: 'tsl-s-layout-now__art' } );
		const name = h( 'span', { class: 'tsl-s-layout-now__name' } );
		const what = h( 'span', { class: 'tsl-s-layout-now__family' } );
		// The layouts in their groups, each with its name when there is more than one (as in Gallery).
		const families = [];
		D.layouts.forEach( ( l ) => {
			const f = families.find( ( x ) => x[ 0 ] === ( l.family || '' ) ) || families[ families.push( [ l.family || '', [] ] ) - 1 ];
			f[ 1 ].push( l );
		} );
		const list = h( 'div', { class: 'tsl-s-families', role: 'group', 'aria-label': t( 'Layout' ), hidden: true, onkeydown: ( e ) => {
			if ( e.key === 'Escape' ) {
				e.stopPropagation();
				show( false );
				changeBtn.focus();
			}
		} }, families.map( ( [ name, layouts ] ) => h( 'div', { class: 'tsl-s-family' },
			families.length > 1 && name ? h( 'p', { class: 'tsl-s-family__name', text: name } ) : null,
			h( 'div', { class: 'tsl-s-layouts' }, layouts.map( ( l ) => h( 'button', { type: 'button', 'data-v': l.key, title: l.text, onclick: () => {
				setLayout( l.key );
				show( false );
				changeBtn.focus( { preventScroll: true } );
			} }, drawing( l.key ), h( 'span', { text: l.label } ) ) ) )
		) ) );
		const changeBtn = btn( t( 'Change' ), { 'aria-label': t( 'Change layout' ), 'aria-expanded': 'false', onclick: () => show( list.hidden ) } );
		function show( on ) {
			list.hidden = ! on;
			changeBtn.textContent = on ? t( 'Close' ) : t( 'Change' );
			changeBtn.setAttribute( 'aria-label', on ? t( 'Close' ) : t( 'Change layout' ) );
			changeBtn.setAttribute( 'aria-expanded', String( on ) );
			if ( on ) {
				list.querySelector( '[aria-pressed="true"]' ).focus();
			}
		}
		const screenName = () => ( { computer: t( 'Computer' ), tablet: t( 'Tablet' ), phone: t( 'Phone' ) } )[ S.device ];
		const box = fold( 'layout', t( 'Layout' ), screenName,
			h( 'div', { class: 'tsl-s-layout-now' }, art, h( 'span', { class: 'tsl-s-layout-now__words' }, name, what ), changeBtn ), list,
			h( 'p', { class: 'tsl-s-help', text: t( 'Each screen has its own: choose the screen at the top.' ) } ) );
		const own = D.options.filter( ( c ) => c.panel === options.layout.panel && ! SCREEN_KEYS.includes( c.key ) ).map( ( c ) => {
			const key = c.key;
			const { layouts, rest } = layoutRule( c.show_if );
			const node = control( Object.assign( {}, options[ key ], { show_if: null } ) );
			// Under the layout of this screen; and what else it needs (a picture, for where the picture goes).
			watchers.push( () => ( node.hidden = ! layouts.includes( layoutNow() ) || ! rest.every( shows ) ) );
			return node;
		} );
		list.after( ...own );
		box.dataset.control = 'layout';
		watchers.push( () => {
			const l = D.layouts.find( ( x ) => x.key === layoutNow() ) || D.layouts[ 0 ];
			name.textContent = l.label;
			what.textContent = l.text;
			art.replaceChildren( drawing( l.key ) );
			list.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b.dataset.v === l.key ) ) );
		} );
		return box;
	}
	const valuesNow = () => Object.fromEntries( D.styleKeys.map( ( k ) => [ k, clone( S.data[ k ] ?? null ) ] ) );
	const same = ( s ) => D.styleKeys.every( ( k ) => JSON.stringify( s.values[ k ] ?? null ) === JSON.stringify( S.data[ k ] ?? null ) );
	async function storeStyles( styles ) {
		const before = S.styles;
		S.styles = styles;
		refresh( true );
		try {
			S.styles = await api( { path: D.path + '/styles', method: 'POST', data: { styles } } );
		} catch ( e ) {
			S.styles = before;
			fail( e );
		}
		refresh( true );
	}
	function stylesBox() {
		const row = ( s ) => {
			const tick = icon( 'check' );
			const use = h( 'button', { type: 'button', class: 'tsl-s-styles__use', title: s.name, onclick: () => {
				change( () => Object.assign( S.data, clone( s.values ) ) );
				speak( s.name );
			} }, h( 'span', { class: 'tsl-t-style', style: '--c:' + ( s.values.accent || '#f59e0b' ) + ';--b:' + ( s.values.bg || '#0a0a0a' ) } ), h( 'span', { class: 'tsl-s-menu__what' }, h( 'b', { text: s.name } ) ), tick );
			const more = iconBtn( t( 'Actions for %s', s.name ), 'more', { class: 'tsl-s-icon tsl-s-icon--sm tsl-s-menu__more', 'aria-haspopup': 'menu', 'aria-expanded': 'false', onclick: () => menuToggle( box, list, more, s.name, [
				[ t( 'Rename' ), 'pencil', () => askText( t( 'Name of the style' ), s.name, 40, ( name ) => storeStyles( S.styles.map( ( x ) => ( x === s ? Object.assign( {}, x, { name } ) : x ) ) ) ) ],
				! same( s ) && [ t( 'Update with this design' ), 'refresh', () => storeStyles( S.styles.map( ( x ) => ( x === s ? Object.assign( {}, x, { values: valuesNow() } ) : x ) ) ) ],
				[ t( 'Delete' ), 'trash', async () => {
					if ( await window.TaseloAsk( { title: t( 'Delete %s?', s.name ), text: t( 'Your waiting pages do not change.' ), yes: t( 'Delete' ), no: t( 'Cancel' ), danger: true } ) ) {
						storeStyles( S.styles.filter( ( x ) => x !== s ) );
					}
				}, 'is-danger' ],
			] ) } );
			const li = h( 'li', { class: 'tsl-s-menu__row' }, use, more );
			watchers.push( () => {
				const here = same( s );
				li.classList.toggle( 'is-here', here );
				use.setAttribute( 'aria-pressed', String( here ) );
				tick.style.display = here ? '' : 'none';
			} );
			return li;
		};
		const list = h( 'ul', { class: 'tsl-s-styles__list' } );
		const box = h( 'div', { class: 'tsl-s-styles' },
			S.styles.length ? list : h( 'p', { class: 'tsl-s-help', text: t( 'Save the design of this page as a style, to use it in others.' ) } ),
			h( 'div', { class: 'tsl-s-styles__foot' }, btn( t( 'Save as a style' ), { class: 'tsl-s-btn tsl-s-styles__new', onclick: () => askText( t( 'Name of the style' ), t( 'My style' ) + ' ', 40, ( name ) => storeStyles( S.styles.concat( { id: 's' + Date.now().toString( 36 ), name, values: valuesNow() } ) ) ) }, 'plus' ) )
		);
		list.append( ...S.styles.map( row ) );
		return box;
	}
	/* Quick styles: looks made of options that exist, three for each layout (Plugin::looks), as in Tables ------ */
	const SIMPLE = { key: 'simple', label: t( 'Simple' ), values: {} };
	const YOURS = () => ( D.yours ? [ D.yours ] : [] ); // the colours of the site, chosen in Settings: in every layout, after Simple
	const looksHere = () => [ SIMPLE ].concat( YOURS(), ( D.layouts.find( ( l ) => l.key === layoutNow() ) || {} ).looks || [] );
	/** What a quick style sets back first: everything any style touches, so one never keeps a piece of another. */
	const LOOK_KEYS = D.styleKeys.filter( ( k ) => k !== 'size' );
	const startOf = ( k ) => clone( ( D.defaults || {} )[ k ] ?? null );
	const lookIs = ( l ) => LOOK_KEYS.every( ( k ) => JSON.stringify( k in l.values ? l.values[ k ] : startOf( k ) ) === JSON.stringify( S.data[ k ] ?? null ) );
	function useLook( l ) {
		change( () => {
			LOOK_KEYS.forEach( ( k ) => ( S.data[ k ] = startOf( k ) ) );
			Object.assign( S.data, clone( l.values ) );
		} );
		S.look = l.key;
		speak( l.label );
	}
	S.look = '';
	const looksAll = () => [ SIMPLE ].concat( YOURS(), D.layouts.flatMap( ( l ) => l.looks || [] ) );
	const lookNow = () => looksAll().find( lookIs ) || null;
	/** What the closed Styles section says: the style in use, or the one chosen here and changed since. */
	function styleNow() {
		const mine = S.styles.find( same );
		if ( mine ) {
			return mine.name;
		}
		const l = lookNow();
		if ( l ) {
			return l.key === 'simple' ? '' : l.label;
		}
		const was = S.look && looksAll().find( ( x ) => x.key === S.look );
		return was && was.key !== 'simple' ? t( '%s · changed', was.label ) : '';
	}
	/** The layout drawn on a page, in the style's background, with a stroke of its button colour. */
	function lookArt( layout, values ) {
		// The page itself, small: its layout, its words and the style's colours and letters.
		const v = Object.assign( {}, D.defaults, S.data, values );
		const box = exampleOf( { layout, bg: v.bg || '#14170f', ink: v.ink || '', accent: v.accent || '#a3e635', font: v.font, kicker: '', title: String( S.data.title || '' ).trim() || t( 'Coming soon' ), until: S.data.until, clock: S.data.clock, progress: S.data.progress, signup: S.data.signup } );
		box.classList.add( 'tsl-p-look' );
		return box;
	}
	function looksBox() {
		const id = 'tsl-s-looks-' + ++uid;
		const list = h( 'div', { class: 'tsl-s-looks', role: 'group', 'aria-labelledby': id } );
		let drawn = '';
		watchers.push( () => {
			const looks = looksHere();
			const now = JSON.stringify( [ layoutNow(), looks.map( ( l ) => l.key ), D.yours && D.yours.values ] );
			if ( now !== drawn ) {
				drawn = now;
				list.replaceChildren( ...looks.map( ( l ) => h( 'button', { type: 'button', class: 'tsl-s-look', 'data-look': l.key, title: l.title || null, onclick: () => useLook( l ) }, lookArt( layoutNow() || 'poster', l.values ), h( 'span', { text: l.label } ) ) ) );
			}
			[ ...list.children ].forEach( ( b, i ) => {
				b.setAttribute( 'aria-pressed', String( lookIs( looks[ i ] ) ) );
				b.classList.toggle( 'is-changed', ! lookNow() && S.look === looks[ i ].key && ! S.styles.find( same ) ); // where one started from: a dashed border
			} );
		} );
		return h( 'div', { class: 'tsl-s-field tsl-s-looks-box', 'data-control': 'looks' }, h( 'span', { class: 'tsl-s-label', id, text: t( 'Quick styles' ) } ), list, h( 'p', { class: 'tsl-s-help', text: t( 'One click sets the whole look, on every screen; change anything after.' ) } ) );
	}
	function stylesFold() {
		return fold( 'styles', t( 'Styles' ), styleNow, looksBox(), h( 'div', { class: 'tsl-s-mystyles' }, h( 'span', { class: 'tsl-s-label', text: t( 'My styles' ) } ), stylesBox() ) );
	}
	const TABS_OF = { [ options.title.panel ]: 'words', [ options.mode.panel ]: 'use' };
	const tabOf = ( c ) => TABS_OF[ c.panel ] || 'style';
	const groupsOf = ( tab ) => {
		const out = {};
		D.options.filter( ( c ) => c.panel !== options.layout.panel && tabOf( c ) === tab ).forEach( ( c ) => ( out[ c.panel ] = out[ c.panel ] || [] ).push( c ) );
		return Object.entries( out );
	};
	/** More pictures, for Slideshow: they take turns after the first. */
	function picturesBox() {
		const id = 'tsl-n-pics-' + ++uid;
		const list = h( 'ul', { class: 'tsl-n-pics', 'aria-labelledby': id } );
		const add = btn( t( 'Add pictures' ), { onclick: () => {
			const media = window.wp.media( { title: t( 'More pictures' ), multiple: 'add', library: { type: 'image' }, button: { text: t( 'Add' ) } } );
			media.on( 'select', () => {
				const chosen = media.state().get( 'selection' ).toJSON().map( ( a ) => ( { url: ( ( a.sizes && ( a.sizes.large || a.sizes.medium_large ) ) || a ).url, alt: a.alt || '' } ) );
				change( () => ( S.data.pictures = ( S.data.pictures || [] ).concat( chosen ).slice( 0, 12 ) ) );
			} );
			media.open();
		} }, 'plus' );
		const node = h( 'div', { class: 'tsl-s-field', 'data-control': 'pictures' }, h( 'span', { class: 'tsl-s-label', id, text: t( 'More pictures, for Slideshow' ) } ), list, add, h( 'p', { class: 'tsl-s-help', text: t( 'They take turns after the first picture, up to twelve in all. Their descriptions come from the media library.' ) } ) );
		let drawn = '';
		watchers.push( () => {
			node.hidden = ! Object.values( LAYOUT ).some( ( k ) => S.data[ k ] === 'slideshow' );
			const pics = S.data.pictures || [];
			add.hidden = pics.length >= 12;
			const sign = JSON.stringify( pics );
			if ( sign !== drawn ) {
				drawn = sign;
				list.replaceChildren( ...pics.map( ( p, i ) => h( 'li', {}, h( 'img', { class: 'tsl-p-thumb', src: p.url, alt: p.alt || '' } ), iconBtn( t( 'Take away picture %d', i + 2 ), 'close', { class: 'tsl-s-icon tsl-s-icon--sm', onclick: () => change( () => S.data.pictures.splice( i, 1 ) ) } ) ) ) );
			}
		} );
		return node;
	}
	function styleTab() {
		return [
			layoutBox(),
			h( 'div', { class: 'tsl-s-groups' }, groupsOf( 'style' ).map( ( [ title, list ], i ) => P.groupBox( title, list.map( ( c ) => control( c ) ).concat( title === options.picture.panel ? [ picturesBox() ] : [] ), i === 0 ) ) ),
			stylesFold(),
		];
	}
	/** Groups of a tab, in the order given: [ key, title, [ option keys or nodes ] ]. */
	const grouped = ( list, open = 2 ) => h( 'div', { class: 'tsl-s-groups' }, list.map( ( [ key, title, items ], i ) => P.groupBox( title, items.map( ( x ) => ( typeof x === 'string' ? control( options[ x ] ) : x ) ), i < open, key ) ) );
	function wordsTab() {
		return [
			grouped( [
				[ 'words', t( 'Words' ), [ 'logo', 'kicker', 'title', 'text' ] ],
				[ 'opening', t( 'Opening day' ), [ 'until', 'until_time', 'clock', 'progress' ] ],
				[ 'signup', t( 'Tell me when you open' ), [ 'signup', 'signup_words', 'signup_name', 'signup_button', 'signup_consent', 'signup_thanks' ] ],
				[ 'button', t( 'Button' ), [ 'button', 'link' ] ],
				[ 'contacts', t( 'How to reach you' ), [ 'phone', 'email', 'address', 'hours' ] ],
				[ 'social', t( 'Social pages' ), [ 'instagram', 'facebook', 'tiktok', 'youtube', 'whatsapp' ] ],
			] ),
		];
	}

	/* Use it ------------------------------------------------------------------------------- */
	/** What visitors did with it, since it is on the site: totals only, nobody named. */
	function numbersBox() {
		const n = D.numbers || {};
		const share = ( part ) => ( n.seen ? ' (' + Math.round( ( part / n.seen ) * 100 ) + '%)' : '' );
		const facts = [ [ t( 'Seen' ), n.seen || 0, '' ] ].concat( S.data.signup || n.joined ? [ [ t( 'Signed up' ), n.joined || 0, share( n.joined || 0 ) ] ] : [] );
		const reset = btn( t( 'Start again from zero' ), { class: 'tsl-s-btn tsl-s-btn--quiet', hidden: ! n.seen, onclick: async () => {
			if ( ! await window.TaseloAsk( { title: t( 'Start again from zero?' ), text: t( 'The numbers of this page go back to zero. The sign-ups stay.' ), yes: t( 'Start again from zero' ), no: t( 'Cancel' ), danger: true } ) ) {
				return;
			}
			try {
				D.numbers = await api( { path: D.path + '/numbers', method: 'POST', data: { collection: D.collection, reset: true } } );
				refresh( true );
			} catch ( e ) {
				fail( e );
			}
		} } );
		return h( 'div', { class: 'tsl-s-plain tsl-p-stats' },
			h( 'h3', { text: t( 'Numbers' ) } ),
			h( 'dl', { class: 'tsl-p-facts' }, facts.map( ( [ label, value, more ] ) => h( 'div', {}, h( 'dt', { text: label } ), h( 'dd', {}, h( 'b', { text: Number( value ).toLocaleString() } ), more ? h( 'small', { text: more } ) : null ) ) ) ),
			h( 'p', { class: 'tsl-s-help', text: n.since ? t( 'Since %s, on this site only. Visits by people who are logged in do not count.', new Date( n.since * 1000 ).toLocaleDateString() ) : t( 'They start when visitors see the page. Visits by people who are logged in do not count.' ) } ),
			reset
		);
	}
	/** On or off for the whole site, from here: as on the first page of Soon. */
	async function siteState( data, said ) {
		try {
			D.state = await api( { path: D.path + '/state', method: 'POST', data } );
			toast( said );
			refresh( true );
		} catch ( e ) {
			fail( e );
		}
	}
	function useTab() {
		const back = btn( t( 'Back to the published version' ), { onclick: async () => {
			if ( ! await window.TaseloAsk( { title: t( 'Back to the published version?' ), text: t( 'The changes since the last Publish will be lost.' ), yes: t( 'Back to the published version' ), no: t( 'Cancel' ), danger: true } ) ) {
				return;
			}
			clearTimeout( saveTimer );
			while ( saving ) {
				await saving;
			}
			try {
				const r = await api( { path: D.path + '/discard', method: 'POST', data: { collection: D.collection } } );
				S.data = r.data;
				rev = r.rev;
				hasDraft = false;
				pending = false;
				clearTimeout( saveTimer );
				past.length = future.length = 0;
				now = snapshot();
				status( 'saved' );
				refresh( true );
				preview( 0, true );
			} catch ( e ) {
				fail( e );
			}
		} } );
		watchers.push( () => ( back.hidden = ! hasDraft || ! live ) );
		const onHere = () => !! ( D.state && D.state.on && D.state.page === D.collection );
		const shownHere = () => !! ( D.state && D.state.shown && D.state.shown.id === D.collection );
		const where = h( 'p', { class: 'tsl-s-help' } );
		const showBtn = btn( t( 'Show it to visitors now' ), { class: 'tsl-s-btn tsl-s-btn--main', onclick: async () => {
			if ( await window.TaseloAsk( { title: t( 'Show this page to visitors now?' ), text: t( 'Visitors will see it instead of your site. You, and the roles you chose, keep seeing the real site.' ), yes: t( 'Show it now' ), no: t( 'Cancel' ) } ) ) {
				siteState( { on: true, page: D.collection }, t( 'On: visitors see this page.' ) );
			}
		} }, 'eye' );
		const offBtn = btn( t( 'Turn Soon off' ), { onclick: () => siteState( { on: false }, t( 'Off: visitors see your site.' ) ) } );
		watchers.push( () => {
			where.textContent = ! live ? t( 'Publish it first: then it can be shown to visitors.' ) : shownHere() ? t( 'Visitors see this page now, instead of your site.' ) + ( hasDraft ? ' ' + t( 'Your latest changes go there when you choose Publish.' ) : '' ) : t( 'Published, and ready to show.' );
			showBtn.hidden = ! live || onHere();
			offBtn.hidden = ! onHere();
		} );
		const waiting = D.waiting ? h( 'p', { class: 'tsl-s-help', text: D.waiting === 1 ? t( 'One person is waiting to be told.' ) : t( '%d people are waiting to be told.', D.waiting ) } ) : null;
		const todo = [
			S.data.picture && ! String( S.data.picture_alt || '' ).trim() && t( 'The picture has no description, for who cannot see it.' ),
			S.data.button && ! String( S.data.link || '' ).trim() && t( 'The button has no link yet: write where it goes, in Words.' ),
			S.data.until && S.data.until < D.today && t( 'The opening day has passed.' ),
			S.data.open_mail && ! S.data.signup && t( 'Nobody can sign up on this page: turn on "Tell me when you open" in Words, or the opening email has nobody to go to.' ),
		].filter( Boolean );
		return [
			h( 'div', { class: 'tsl-s-use' }, h( 'h3', { text: t( 'Visitors' ) } ), where, h( 'div', { class: 'tsl-s-row' }, showBtn, offBtn ), h( 'p', { class: 'tsl-s-help' }, t( 'Closures planned, preview links and who sees the site are on the first page of Soon.' ) + ' ', h( 'a', { class: 'tsl-s-link', href: addressOf( '' ), text: t( 'Go there' ) } ) ) ),
			grouped( [
				[ 'mode', t( 'What Google is told' ), [ 'mode' ] ],
				[ 'mail', t( 'When you open' ), [ 'open_mail', 'open_subject', 'open_text' ].map( ( k ) => control( options[ k ] ) ).concat( waiting ? [ waiting ] : [] ) ],
			] ),
			numbersBox(),
			todo.length ? h( 'div', { class: 'tsl-s-plain' }, h( 'h3', { text: t( 'To look at' ) } ), todo.map( ( text ) => h( 'p', { class: 'tsl-s-help', text } ) ) ) : null,
			h( 'div', { class: 'tsl-s-plain tsl-s-publishing' }, h( 'h3', { text: t( 'Publishing' ) } ), h( 'p', { class: 'tsl-s-help', text: t( 'Visitors see the changes only when you choose Publish.' ) } ), back ),
			helpBox(),
		];
	}

	/* Rail ------------------------------------------------------------------------------- */
	const TABS = [ [ 'style', t( 'Design' ), styleTab ], [ 'words', t( 'Words' ), wordsTab ], [ 'use', t( 'Use it' ), useTab ] ];
	const tabs = h( 'div', { class: 'tsl-s-tabs', role: 'tablist', 'aria-label': t( 'Settings' ) }, TABS.map( ( [ key, label ] ) => h( 'button', {
		type: 'button', role: 'tab', id: 'tsl-s-tab-' + key, 'aria-controls': 'tsl-s-panel', 'data-tab': key,
		onclick: () => {
			S.tab = key;
			refresh( true );
			panel.scrollTop = 0;
		},
		onkeydown: ( e ) => {
			const by = { ArrowLeft: -1, ArrowRight: 1 }[ e.key ];
			if ( by ) {
				e.preventDefault();
				const list = [ ...tabs.children ];
				const next = list[ ( list.indexOf( e.currentTarget ) + by * ( document.dir === 'rtl' ? -1 : 1 ) + list.length ) % list.length ];
				next.focus();
				next.click();
			}
		},
	}, icon( key ), h( 'span', { text: label } ) ) ) );
	const panel = h( 'div', { class: 'tsl-s-panel', id: 'tsl-s-panel', role: 'tabpanel', tabindex: '0' } );

	/* Find a setting */
	const places = D.options.map( ( c ) => ( { key: Object.values( LAYOUT ).includes( c.key ) ? 'layout' : c.key, label: c.label, panel: c.panel, words: plain( [ c.label, c.panel, c.help ].join( ' ' ) ), tab: tabOf( c ), device: Object.keys( LAYOUT ).find( ( d ) => LAYOUT[ d ] === c.key ) } ) );
	let results = [];
	let chosen = 0;
	const foundList = h( 'ul', { role: 'listbox', id: 'tsl-s-found', 'aria-label': t( 'Settings found' ) } );
	const foundNone = h( 'p', { class: 'tsl-s-help', text: t( 'No setting found.' ) } );
	const foundBox = h( 'div', { class: 'tsl-s-found', hidden: true, onpointerdown: ( e ) => e.preventDefault() }, foundList, foundNone );
	const point = ( i ) => {
		chosen = i;
		[ ...foundList.children ].forEach( ( li, n ) => li.setAttribute( 'aria-selected', String( n === i ) ) );
		foundList.children[ i ] ? settingInput.setAttribute( 'aria-activedescendant', 'tsl-s-found-' + i ) : settingInput.removeAttribute( 'aria-activedescendant' );
	};
	const showFound = ( on ) => {
		foundBox.hidden = ! on;
		settingInput.setAttribute( 'aria-expanded', String( on ) );
	};
	function drawFound( text ) {
		const words = plain( text ).split( /\s+/ ).filter( Boolean );
		results = places.filter( ( p ) => words.every( ( w ) => p.words.includes( w ) ) ).slice( 0, 12 );
		foundList.replaceChildren( ...results.map( ( p, i ) => h( 'li', { role: 'option', id: 'tsl-s-found-' + i, 'aria-selected': 'false', onclick: () => take( i ), onpointermove: () => chosen !== i && point( i ) }, h( 'b', { text: p.label } ), h( 'small', { text: [ ...new Set( [ TABS.find( ( x ) => x[ 0 ] === p.tab )[ 1 ], p.panel ] ) ].join( ' · ' ) } ) ) ) );
		foundList.hidden = ! results.length;
		foundNone.hidden = !! results.length;
		showFound( words.length > 0 );
		point( 0 );
	}
	function take( i ) {
		const p = results[ i ];
		if ( ! p ) {
			return;
		}
		settingInput.value = '';
		showFound( false );
		if ( p.device ) {
			device( p.device );
		}
		reach( p.tab, p.key );
	}
	/** A setting opened, shown and given the focus. */
	function reach( tab, key ) {
		S.tab = tab;
		refresh( true );
		const node = panel.querySelector( '[data-control="' + key + '"]' );
		if ( ! node || node.hidden ) {
			toast( t( 'This setting needs another one first: another layout, a picture, or another choice.' ) );
			return;
		}
		const box = node.closest( 'details' );
		if ( box ) {
			box.open = true;
		}
		node.scrollIntoView( { block: 'center' } );
		const field = node.querySelector( 'input, select, button' );
		if ( field ) {
			field.focus( { preventScroll: true } );
		}
		node.classList.add( 'is-found' );
		setTimeout( () => node.classList.remove( 'is-found' ), 2400 );
	}
	const settingFind = finder( t( 'Find a setting' ), drawFound, {
		role: 'combobox', 'aria-autocomplete': 'list', 'aria-expanded': 'false', 'aria-controls': 'tsl-s-found',
		onblur: () => showFound( false ),
		onkeydown: ( e ) => {
			const by = { ArrowDown: 1, ArrowUp: -1 }[ e.key ];
			if ( by && results.length && ! foundBox.hidden ) {
				e.preventDefault();
				point( ( chosen + by + results.length ) % results.length );
			} else if ( e.key === 'Enter' && ! foundBox.hidden ) {
				e.preventDefault();
				take( chosen );
			} else if ( e.key === 'Escape' ) {
				e.target.value = '';
				showFound( false );
			}
		},
	} );
	const settingInput = settingFind.querySelector( 'input' );
	/* First steps ------------------------------------------------------------------------------------------
	   As in Gallery: four steps from a new waiting page to the visitors, ticked by what has really been done. They
	   stay away once a waiting page of the site is published, or when they are hidden. */
	const STEPS_KEY = 'taseloSoonSteps-' + D.user;
	const stepsKept = ( () => {
		try {
			return JSON.parse( store.get( STEPS_KEY ) || '{}' ) || {};
		} catch ( e ) {
			return {};
		}
	} )();
	const keepSteps = () => store.set( STEPS_KEY, JSON.stringify( stepsKept ) );
	if ( new URLSearchParams( location.search ).has( 'made' ) ) {
		stepsKept[ D.collection ] = {}; // a new page: nothing done yet, even if an old one had the same name
	}
	const stepsHere = stepsKept[ D.collection ] || ( stepsKept[ D.collection ] = {} );
	const anyLive = ( D.pages || [] ).some( ( x ) => x.live && x.id !== D.collection );
	let stepsOn = ! stepsKept.off && ! anyLive;
	const written = () => !! ( String( S.data.title || '' ).trim() || String( S.data.text || '' ).trim() );
	const STEPS = [
		{ key: 'write', label: 'Write the words', help: 'A heading and a few lines: what is coming, and when.', done: written, go: () => ( S.tab = 'words' ) },
		{ key: 'design', label: 'Choose how it looks', help: 'In Design, a layout for each screen, a picture and the colours.', done: () => !! ( stepsHere.design || stepsHere.published || ( D.state && D.state.shown && D.state.shown.id === D.collection ) ), go: () => ( S.tab = 'style' ) },
		{ key: 'published', label: 'Publish', help: 'The page is ready when you choose Publish; visitors do not see it yet.', done: () => !! stepsHere.published, go: () => ( publishBtn.disabled ? null : publishBtn.click() ) },
		{ key: 'shown', label: 'Show it to visitors', help: 'In Use it: the page goes in front of your site. You keep seeing the real one.', done: () => !! ( stepsHere.shown || ( D.state && D.state.shown && D.state.shown.id === D.collection ) ), go: () => ( S.tab = 'use' ) }, // once shown it stays done: turning Soon off later is not a step undone
	];
	const stepsList = h( 'ol', { class: 'tsl-s-steps__list' } );
	const stepsCount = h( 'span', { class: 'tsl-s-steps__count' } );
	const stepsBar = h( 'span', { class: 'tsl-s-steps__bar', 'aria-hidden': 'true' }, h( 'span' ) );
	const stepsNext = h( 'div', { class: 'tsl-s-steps__next' } );
	const stepsMore = h( 'details', { class: 'tsl-s-steps__more' }, h( 'summary', {}, h( 'span', { text: t( 'All the steps' ) } ), icon( 'down' ) ), stepsList );
	const stepsBox = h( 'section', { class: 'tsl-s-steps', 'aria-label': t( 'First steps' ), hidden: true },
		h( 'div', { class: 'tsl-s-steps__head' }, h( 'strong', { text: t( 'First steps' ) } ), stepsCount, iconBtn( t( 'Hide the first steps' ), 'close', { class: 'tsl-s-icon tsl-s-steps__off', onclick: () => {
			stepsKept.off = true;
			keepSteps();
			stepsOn = false;
			refresh( true ); // Use it offers them again
			settingInput.focus();
			speak( t( 'The first steps are hidden. Use it shows them again.' ) );
		} } ) ),
		stepsBar, stepsNext, stepsMore );
	let stepsSign = '';
	/** A step taken: its tab opens, and the focus goes there (the first cell, for the first step). */
	function takeStep( step ) {
		step.go();
		refresh( true );
		panel.scrollTop = 0;
		if ( step.key === 'write' ) {
			focusFirst();
			return;
		}
		const at = tabs.querySelector( '[aria-selected="true"]' );
		if ( at && step.key !== 'published' ) {
			at.focus( { preventScroll: true } );
		}
	}
	function updateSteps() {
		// What has been done since: Design looked at with words on the page; a version published.
		const seen = { style: 'design' }[ S.tab ];
		if ( seen && written() && ! stepsHere[ seen ] ) {
			stepsHere[ seen ] = 1;
			keepSteps();
		}
		if ( live && ! hasDraft && ! pending && written() && ! stepsHere.published ) {
			stepsHere.published = 1;
			keepSteps();
		}
		if ( D.state && D.state.shown && D.state.shown.id === D.collection && ! stepsHere.shown ) {
			stepsHere.shown = 1;
			keepSteps();
		}
		const done = STEPS.map( ( x ) => x.done() );
		const count = done.filter( Boolean ).length;
		const next = STEPS[ done.indexOf( false ) ];
		const sign = ( stepsOn ? 1 : 0 ) + done.join() + S.tab;
		if ( sign === stepsSign ) {
			return;
		}
		stepsSign = sign;
		stepsBox.hidden = ! stepsOn;
		if ( ! stepsOn ) {
			return;
		}
		stepsCount.textContent = t( '%1$d of %2$d', count, STEPS.length );
		stepsBar.firstChild.style.width = ( 100 * count / STEPS.length ) + '%';
		stepsList.replaceChildren( ...STEPS.map( ( x, i ) => h( 'li', { class: done[ i ] ? 'is-done' : x === next ? 'is-next' : '' },
			h( 'button', { type: 'button', class: 'tsl-s-steps__step', onclick: () => takeStep( x ) }, h( 'span', { class: 'tsl-s-steps__tick', 'aria-hidden': 'true' }, done[ i ] ? icon( 'check' ) : String( i + 1 ) ), h( 'span', { text: t( x.label ) } ),
				done[ i ] ? h( 'span', { class: 'screen-reader-text', text: t( 'Done' ) } ) : null )
		) ) );
		const had = stepsBox.contains( document.activeElement ); // a step taken from here: the focus stays here
		stepsNext.replaceChildren( ...[ next ? h( 'p', {}, h( 'strong', { text: t( next.label ) } ), ' ', h( 'span', { class: 'tsl-s-help', text: t( next.help ) } ) ) : h( 'p', { text: t( 'Done: visitors see this page.' ) } ),
			next ? btn( t( next.key === 'published' ? 'Publish' : 'Go there' ), { class: 'tsl-s-btn tsl-s-btn--main', onclick: () => takeStep( next ) } ) : null ].filter( Boolean ) ); // a null would be written as "null"
		if ( had && ! document.querySelector( 'dialog[open]' ) && document.activeElement === document.body ) {
			( stepsNext.querySelector( 'button' ) || stepsBox.querySelector( '.tsl-s-steps__off' ) ).focus( { preventScroll: true } );
		}
	}
	onStatus = updateSteps;
	/** Once, for who opens a waiting page for the first time: what the four steps are. */
	function welcome() {
		stepsKept.welcomed = true;
		keepSteps();
		const box = ask( t( 'Welcome to Taselo Soon' ), [
			h( 'p', { text: t( 'Four steps, and visitors see your waiting page:' ) } ),
			h( 'ol', { class: 'tsl-s-welcome' }, STEPS.map( ( x ) => h( 'li', {}, h( 'strong', { text: t( x.label ) } ), h( 'span', { class: 'tsl-s-help', text: t( x.help ) } ) ) ) ),
			h( 'p', { class: 'tsl-s-help' }, t( 'The first steps stay at the top of the options, and tick themselves as you go.' ) + ' ', h( 'a', { href: 'https://taselo.com/docs/soon', target: '_blank', rel: 'noopener', text: t( 'Read the guide' ) } ) ),
		], null, written() ? t( 'Start: make the words yours' ) : t( 'Start: write the words' ) ); // an example already has words
		box.classList.add( 'tsl-s-ask--welcome' );
		box.addEventListener( 'close', () => focusFirst() );
	}
	/** The first field of Words: where one starts to write. */
	function focusFirst() {
		go( 'words' );
		const field = panel.querySelector( '[data-control="title"] input' );
		if ( field ) {
			field.focus();
		}
	}
	/** In Use it: the guide, and the steps again for who hid them. */
	function helpBox() {
		return h( 'div', { class: 'tsl-s-plain tsl-s-helpbox' },
			h( 'h3', { text: t( 'Help' ) } ),
			h( 'a', { class: 'tsl-s-link', href: 'https://taselo.com/docs/soon', target: '_blank', rel: 'noopener', text: t( 'Read the guide' ) } ),
			stepsOn ? null : btn( t( 'Show the first steps' ), { class: 'tsl-s-link', onclick: () => {
				stepsKept.off = false;
				keepSteps();
				stepsOn = true;
				updateSteps();
				refresh( true );
				stepsBox.querySelector( 'button' ).focus();
			} } )
		);
	}
	const rail = h( 'aside', { class: 'tsl-s-rail', id: 'tsl-s-rail' }, h( 'div', { class: 'tsl-s-settings', role: 'search' }, settingFind, foundBox, stepsBox ), tabs, panel );

	let built = '';
	function refresh( all ) {
		const sign = S.tab + S.styles.length;
		if ( all || sign !== built ) {
			built = sign;
			const at = panel.scrollTop;
			watchers = [];
			panel.replaceChildren( ...TABS.find( ( x ) => x[ 0 ] === S.tab )[ 2 ]().flat().filter( Boolean ) );
			panel.setAttribute( 'aria-labelledby', 'tsl-s-tab-' + S.tab );
			panel.scrollTop = at;
			tabs.querySelectorAll( 'button' ).forEach( ( b ) => {
				const on = b.dataset.tab === S.tab;
				b.setAttribute( 'aria-selected', String( on ) );
				b.tabIndex = on ? 0 : -1;
			} );
		}
		watchers.forEach( ( fn ) => fn() );
		drawCheck();
		updateSteps();
		undoBtn.disabled = ! past.length;
		redoBtn.disabled = ! future.length;
		if ( document.activeElement !== nameInput ) {
			nameInput.value = S.name;
		}
	}
	document.addEventListener( 'keydown', ( e ) => {
		const inField = e.target.closest && e.target.closest( 'input:not([type="checkbox"], [type="range"], [type="color"]), textarea, dialog' );
		if ( ( e.metaKey || e.ctrlKey ) && ! e.altKey && ! inField && ! document.body.classList.contains( 'modal-open' ) ) {
			const key = e.key.toLowerCase();
			if ( key === 'z' || key === 'y' ) {
				e.preventDefault();
				( key === 'y' || e.shiftKey ? redo : undo )();
			}
		} else if ( e.key === '/' && ! inField && ! P.acting && ! e.target.closest( 'select' ) ) {
			e.preventDefault();
			if ( root.classList.contains( 'is-alone' ) ) {
				showRail( true );
			}
			settingInput.focus();
		}
	} );

	/* Start ------------------------------------------------------------------------------ */
	root.replaceChildren( header, h( 'div', { class: 'tsl-s-body' }, stage, rail ), toasts );
	drawExpanded();
	P.railAsLeft();
	height();
	status( 'saved' );
	device( 'computer' );
	refresh( true );
	if ( params.has( 'made' ) ) {
		params.delete( 'made' );
		history.replaceState( null, '', location.pathname + '?' + params );
		focusFirst();
	}
	if ( stepsOn && ! stepsKept.welcomed ) {
		welcome();
	}
} )();
