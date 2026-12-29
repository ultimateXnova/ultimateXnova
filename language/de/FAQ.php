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

$LNG['questions'][1]['category'] = 'Erste Schritte';
$LNG['questions'][1]['icon'] = 'bi-rocket-takeoff';
$LNG['questions'][1][1]['title'] = 'Womit fange ich an?';
$LNG['questions'][1][1]['body'] = '<p>Baue zuerst Solarkraftwerk, Metall- und Kristallmine und danach den Deuteriumsynthetisierer. Halte die Energie in der Ressourcenleiste im grünen Bereich: Ist sie rot, produzieren die Minen weniger.</p>';
$LNG['questions'][1][2]['title'] = 'Warum produzieren meine Minen nichts?';
$LNG['questions'][1][2]['body'] = '<p>Meist fehlt Energie oder das Lager ist voll. Prüfe beides in der Ressourcenleiste. Im Reiter Rohstoffe auf der Gebäudeseite stellst du ein, mit wie viel Prozent jede Mine läuft.</p>';
$LNG['questions'][1][3]['title'] = 'Wie funktioniert die Bauliste?';
$LNG['questions'][1][3]['body'] = '<p>Du kannst mehrere Aufträge hintereinander einreihen. Der aktuelle Bau zeigt Fortschritt, Restzeit und Fertigstellung. Brichst du einen Bau ab, bekommst du die Rohstoffe zurück.</p>';
$LNG['questions'][1][4]['title'] = 'Wie bediene ich die 3D-Ansicht?';
$LNG['questions'][1][4]['body'] = '<p>Ein Klick auf ein Gebäude, Schiff oder eine Anlage öffnet das Infopanel. Ziehen dreht die Ansicht, das Mausrad zoomt, ein Doppelklick setzt sie zurück. Den 3D-Hintergrund stellst du in den Einstellungen ein.</p>';

$LNG['questions'][2]['category'] = 'Wirtschaft & Ausbau';
$LNG['questions'][2]['icon'] = 'bi-graph-up-arrow';
$LNG['questions'][2][1]['title'] = 'Wofür brauche ich Lager?';
$LNG['questions'][2][1]['body'] = '<p>Lager legen fest, wie viel Metall, Kristall und Deuterium ein Planet halten kann. Ist ein Lager voll, stoppt die Produktion dieses Rohstoffs.</p>';
$LNG['questions'][2][2]['title'] = 'Wie werden Bauzeiten kürzer?';
$LNG['questions'][2][2]['body'] = '<p>Roboterfabrik und später die Nanitenfabrik verkürzen Bau- und Werftzeiten. Für Forschungen zählt das Forschungslabor.</p>';
$LNG['questions'][2][3]['title'] = 'Was ist Dunkle Materie?';
$LNG['questions'][2][3]['body'] = '<p>Dunkle Materie ist eine Sonderwährung.</p>{dm}';
$LNG['questions'][2][4]['title'] = 'Wie hole ich Rohstoffe von anderen Planeten?';
$LNG['questions'][2][4]['body'] = '<p>In der Verteidigung und bei den Rohstoffen: „Rohstoffe sichern“ holt die Rohstoffe deiner anderen Planeten sofort auf den aktuellen Planeten. Welche Planeten und welche Rohstoffe, wählst du selbst.</p>';
$LNG['questions'][2][5]['title'] = 'Wo sehe ich alle Planeten auf einen Blick?';
$LNG['questions'][2][5]['body'] = '<p>Das Imperium zeigt Produktion, Gebäude, Forschung, Schiffe und Verteidigung aller Planeten in einer Übersicht.</p>';

$LNG['questions'][3]['category'] = 'Flotte & Kampf';
$LNG['questions'][3]['icon'] = 'bi-bullseye';
$LNG['questions'][3][1]['title'] = 'Wie verschicke ich eine Flotte?';
$LNG['questions'][3][1]['body'] = '<p>Über das Menü Flotte oder direkt aus der Galaxie. Du wählst Schiffe, Ziel, Auftrag und Geschwindigkeit; Flugzeit und Treibstoff werden vorher angezeigt.</p>';
$LNG['questions'][3][2]['title'] = 'Was bedeutet „Saven“?';
$LNG['questions'][3][2]['body'] = '<p>Saven heißt, Flotte und Rohstoffe außer Reichweite zu bringen, wenn du offline bist, zum Beispiel per Stationierungsflug, den du später zurückrufst. Eine Flotte in der Luft kann nicht auf dem Planeten angegriffen werden.</p>';
$LNG['questions'][3][3]['title'] = 'Was passiert mit meiner Verteidigung im Kampf?';
$LNG['questions'][3][3]['body'] = '<p>Ein Teil der zerstörten Verteidigungsanlagen baut sich nach dem Kampf von selbst wieder auf. Interplanetarraketen zerstören Verteidigung dagegen dauerhaft; Abfangraketen schützen davor.</p>';
$LNG['questions'][3][4]['title'] = 'Wie entsteht ein Mond?';
$LNG['questions'][3][4]['body'] = '<p>Nach einem Kampf kann aus dem Trümmerfeld ein Mond entstehen. Je {debris} Einheiten Trümmer steigt die Chance um 1 %, höchstens auf {moon} %.</p>';
$LNG['questions'][3][5]['title'] = 'Was ist ein Verbandsangriff?';
$LNG['questions'][3][5]['body'] = '<p>Mehrere Spieler greifen gemeinsam an. Der erste schickt einen Angriff los und lädt über „Verband“ weitere Flotten ein, die zur selben Zeit ankommen.</p>';
$LNG['questions'][3][6]['title'] = 'Wie sammle ich Trümmerfelder ein?';
$LNG['questions'][3][6]['body'] = '<p>Recycler bauen Trümmerfelder ab. Felder in deiner Nähe findest du in der Galaxie.</p>';

$LNG['questions'][4]['category'] = 'Allianz & Kommunikation';
$LNG['questions'][4]['icon'] = 'bi-people';
$LNG['questions'][4][1]['title'] = 'Wie gründe ich eine Allianz oder trete einer bei?';
$LNG['questions'][4][1]['body'] = '<p>Unter Allianz kannst du eine eigene Allianz mit Tag und Namen gründen oder nach bestehenden Allianzen suchen und dich bewerben.</p>';
$LNG['questions'][4][2]['title'] = 'Wo finde ich den Chat?';
$LNG['questions'][4][2]['body'] = '<p>Der Chat öffnet sich über den Button unten rechts. Dort schreibst du mit allen Spielern deines Universums.</p><p>Nachrichten in einer anderen Sprache übersetzt der Knopf „Übersetzen“ an der Nachricht. Das geht in Chrome und Edge und braucht beim ersten Mal kurz Zeit.</p>';
$LNG['questions'][4][3]['title'] = 'Wie behalte ich den Überblick über Nachrichten?';
$LNG['questions'][4][3]['body'] = '<p>Berichte und Mitteilungen landen im Kommandozentrum, nach Art sortiert. Die Glocke oben zählt, was neu ist.</p><p>Der Stern in der Galaxie macht einen Planeten zum Favoriten. Favoriten stehen im Schnellstart des Kommandozentrums und beim Verschicken von Flotten.</p>';
$LNG['questions'][4][4]['title'] = 'Was sind Bots?';
$LNG['questions'][4][4]['body'] = '<p>Bots sind computergesteuerte Mitspieler. Sie bauen, forschen und fliegen wie normale Spieler und beleben das Universum.</p>';

$LNG['questions'][5]['category'] = 'Konto & Sicherheit';
$LNG['questions'][5]['icon'] = 'bi-shield-lock';
$LNG['questions'][5][1]['title'] = 'Wie melde ich mich an?';
$LNG['questions'][5][1]['body'] = '<p>Mit deinem Benutzernamen oder deiner E-Mail-Adresse und deinem Passwort. Ein Konto gilt für alle Universen; gewechselt wird oben links.</p>';
$LNG['questions'][5][2]['title'] = 'Ich habe mein Passwort vergessen.';
$LNG['questions'][5][2]['body'] = '<p>Auf der Startseite führt „Passwort vergessen“ zu einem Link per E-Mail, mit dem du ein neues Passwort setzt.</p>';
$LNG['questions'][5][3]['title'] = 'Wie schütze ich mein Konto zusätzlich?';
$LNG['questions'][5][3]['body'] = '<p>Schalte in den Einstellungen die Zwei-Faktor-Anmeldung ein. Bei der Anmeldung bekommst du dann zusätzlich einen Code per E-Mail.</p>';
$LNG['questions'][5][4]['title'] = 'Was ist der Urlaubsmodus?';
$LNG['questions'][5][4]['body'] = '<p>Im Urlaubsmodus kann dich niemand angreifen, dafür ruhen Produktion und Bau. Du schaltest ihn in den Einstellungen ein.</p>';
$LNG['questions'][5][5]['title'] = 'Darf ich mehrere Konten haben?';
$LNG['questions'][5][5]['body'] = '<p>Nein, pro Person ist ein Konto erlaubt. Alles Weitere steht in den Regeln.</p>';
$LNG['questions'][5][6]['title'] = 'Ich habe einen Fehler gefunden.';
$LNG['questions'][5][6]['body'] = '<p>Fehlerseiten zeigen einen Fehlercode und melden ihn automatisch an das Team. Unter Hilfe & Support kannst du zusätzlich ein Ticket schreiben.</p>';
$LNG['questions'][5][7]['title'] = 'Ich spiele als Gast. Wie sichere ich mein Spiel?';
$LNG['questions'][5][7]['body'] = '<p>Über „Jetzt sichern“ in den Einstellungen legst du E-Mail und Passwort fest oder verknüpfst einen Dienst. Ohne das geht dein Spiel verloren, wenn du dich abmeldest oder 31 Tage nicht spielst.</p>';
$LNG['questions'][5][8]['title'] = 'Was bringen die ersten Schritte?';
$LNG['questions'][5][8]['body'] = '<p>Die Leiste oben zeigt dein nächstes Ziel. Hast du es erreicht, holst du dir dort die Belohnung ab. Sie reicht für das folgende Ziel. Die ersten Stufen jedes Gebäudes und jeder Forschung sind außerdem schneller fertig.</p>';
