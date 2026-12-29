<?php

/**
 *  ultimateXnova
 *
 * For the full copyright and license information, please view the LICENSE
 * and licenses/NOTICE.md
 *
 * @package ultimateXnova
 * @author Pfahli
 * @copyright 2024-2026 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

$LNG['faq_overview'] = "FAQ";

// category => icon, title; numbered entries => question and short answer
$LNG['questions'] = [];

$LNG['questions'][1]['category'] = 'Getting started';
$LNG['questions'][1]['icon'] = 'bi-rocket-takeoff';
$LNG['questions'][1][1]['title'] = 'Where do I start?';
$LNG['questions'][1][1]['body'] = '<p>Build a solar plant, a metal mine and a crystal mine first, then the deuterium synthesizer. Keep the energy in the resource bar green: when it turns red, the mines produce less.</p>';
$LNG['questions'][1][2]['title'] = 'Why are my mines not producing?';
$LNG['questions'][1][2]['body'] = '<p>Usually energy is missing or the storage is full. Check both in the resource bar. The Resources tab on the buildings page sets the percentage each mine runs at.</p>';
$LNG['questions'][1][3]['title'] = 'How does the build queue work?';
$LNG['questions'][1][3]['body'] = '<p>You can queue several orders. The current one shows progress, time left and completion. Cancelling a build refunds its resources.</p>';
$LNG['questions'][1][4]['title'] = 'How do I use the 3D view?';
$LNG['questions'][1][4]['body'] = '<p>Click a building, ship or defence to open its panel. Drag to rotate, scroll to zoom, double-click to reset. The 3D background is set in the settings.</p>';

$LNG['questions'][2]['category'] = 'Economy & growth';
$LNG['questions'][2]['icon'] = 'bi-graph-up-arrow';
$LNG['questions'][2][1]['title'] = 'What are storage buildings for?';
$LNG['questions'][2][1]['body'] = '<p>Storages set how much metal, crystal and deuterium a planet can hold. When one is full, production of that resource stops.</p>';
$LNG['questions'][2][2]['title'] = 'How do build times get shorter?';
$LNG['questions'][2][2]['body'] = '<p>The robotics factory and later the nanite factory shorten building and shipyard times. Research depends on the research lab.</p>';
$LNG['questions'][2][3]['title'] = 'What is dark matter?';
$LNG['questions'][2][3]['body'] = '<p>Dark matter is a special currency.</p>{dm}';
$LNG['questions'][2][4]['title'] = 'How do I bring resources from other planets?';
$LNG['questions'][2][4]['body'] = '<p>On the defence and resources pages: “Secure resources” moves the resources of your other planets to the current planet at once. You choose which planets and which resources.</p>';
$LNG['questions'][2][5]['title'] = 'Where can I see all planets at once?';
$LNG['questions'][2][5]['body'] = '<p>The empire shows production, buildings, research, ships and defence of all planets in one overview.</p>';

$LNG['questions'][3]['category'] = 'Fleet & combat';
$LNG['questions'][3]['icon'] = 'bi-bullseye';
$LNG['questions'][3][1]['title'] = 'How do I send a fleet?';
$LNG['questions'][3][1]['body'] = '<p>Use the Fleet menu or send it straight from the galaxy. Pick ships, target, mission and speed; flight time and fuel are shown first.</p>';
$LNG['questions'][3][2]['title'] = 'What does “saving” mean?';
$LNG['questions'][3][2]['body'] = '<p>Saving means moving fleet and resources out of reach while you are offline, for example with a deploy flight you recall later. A fleet in flight cannot be attacked on the planet.</p>';
$LNG['questions'][3][3]['title'] = 'What happens to my defence in combat?';
$LNG['questions'][3][3]['body'] = '<p>Part of the destroyed defence rebuilds itself after the battle. Interplanetary missiles destroy defence for good; interceptor missiles protect against them.</p>';
$LNG['questions'][3][4]['title'] = 'How is a moon created?';
$LNG['questions'][3][4]['body'] = '<p>A battle debris field can create a moon. Every {debris} units of debris add 1 % chance, up to {moon} %.</p>';
$LNG['questions'][3][5]['title'] = 'What is an alliance attack?';
$LNG['questions'][3][5]['body'] = '<p>Several players attack together. The first one launches an attack and invites more fleets via “Union”, which then arrive at the same time.</p>';
$LNG['questions'][3][6]['title'] = 'How do I collect debris fields?';
$LNG['questions'][3][6]['body'] = '<p>Recyclers harvest debris fields. Fields near you are shown in the galaxy.</p>';

$LNG['questions'][4]['category'] = 'Alliance & communication';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = 'How do I found or join an alliance?';
$LNG['questions'][4][1]['body'] = '<p>Under Alliance you can found your own alliance with a tag and name, or search existing alliances and apply.</p>';
$LNG['questions'][4][2]['title'] = 'Where is the chat?';
$LNG['questions'][4][2]['body'] = '<p>Open the chat with the button at the bottom right. It is shared by all players of your universe.</p><p>The “Translate” button on a message translates it into your language. This works in Chrome and Edge and takes a moment the first time.</p>';
$LNG['questions'][4][3]['title'] = 'How do I keep track of messages?';
$LNG['questions'][4][3]['body'] = '<p>Reports and notes arrive in the command centre, sorted by type. The bell at the top counts what is new.</p><p>The star in the galaxy makes a planet a favourite. Favourites are listed in the quick launch of the command centre and on the fleet page.</p>';
$LNG['questions'][4][4]['title'] = 'What are bots?';
$LNG['questions'][4][4]['body'] = '<p>Bots are computer-controlled players. They build, research and fly like normal players and keep the universe alive.</p>';

$LNG['questions'][5]['category'] = 'Account & security';
$LNG['questions'][5]['icon'] = 'bi-shield-lock';
$LNG['questions'][5][1]['title'] = 'How do I log in?';
$LNG['questions'][5][1]['body'] = '<p>With your username or your email address and your password. One account works in every universe; switch at the top left.</p>';
$LNG['questions'][5][2]['title'] = 'I forgot my password.';
$LNG['questions'][5][2]['body'] = '<p>“Forgot password” on the start page sends you a link by email to set a new password.</p>';
$LNG['questions'][5][3]['title'] = 'How can I protect my account further?';
$LNG['questions'][5][3]['body'] = '<p>Turn on two-factor sign-in in the settings. You then get an extra code by email when you log in.</p>';
$LNG['questions'][5][4]['title'] = 'What is vacation mode?';
$LNG['questions'][5][4]['body'] = '<p>In vacation mode nobody can attack you, but production and building pause. Turn it on in the settings.</p>';
$LNG['questions'][5][5]['title'] = 'May I have several accounts?';
$LNG['questions'][5][5]['body'] = '<p>No, one account per person. Details are in the rules.</p>';
$LNG['questions'][5][6]['title'] = 'I found a bug.';
$LNG['questions'][5][6]['body'] = '<p>Error pages show an error code and report it to the team automatically. You can also write a ticket under Help & Support.</p>';
$LNG['questions'][5][7]['title'] = 'I am playing as a guest. How do I secure my game?';
$LNG['questions'][5][7]['body'] = '<p>Use “Secure now” in the settings to set an e-mail and password or to link a service. Without this your game is lost when you sign out or do not play for 31 days.</p>';
$LNG['questions'][5][8]['title'] = 'What are the first steps for?';
$LNG['questions'][5][8]['body'] = '<p>The bar at the top shows your next goal. Once you have reached it, collect your reward there. It pays for the goal after it. The first levels of every building and every research are also finished faster.</p>';
