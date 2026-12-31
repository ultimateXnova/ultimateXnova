# Changelog

## 2.0.5 (29.12.2026)

- Bots schreiben jetzt auch Spanisch, mit eigenen Namen; neue Bots bekommen ihre Sprache gleich nach den eingestellten Anteilen (Premium)
- Fliegende Händler: Das Handelsdeck ist ein 3D-Raum im Händlerschiff, mit Blick auf den Planeten (Premium)
- Startseiten-Kabine (`login3d/scene.js`) kann mit `?lib=1` und `options.room` von anderen Seiten eingerichtet werden
- Galaxie: „Angreifen“ steht als eigener Knopf beim Planeten, sofern ein Angriff dort erlaubt ist
- Der „Todesstern“ heißt jetzt „Mondzerstörer“, in allen Sprachen (Bairisch bleibt beim Weißwurscht-Stern)
- Handy, Immersive Mode: Der Knopf zum Verlassen verdeckt das Minimieren der Bauschleife nicht mehr (Premium)
- Benutzernamen mit Beleidigungen, rassistischen und nationalsozialistischen Begriffen werden abgelehnt, auch mit Ziffern, ähnlichen Buchstaben, Lücken oder Tippfehlern; Wörter in `includes/data/blocked_names.php`
- Admin: IP-Adressen und Netze sperren, mit Ablauf; das Team kommt immer hinein
- Admin: Spieler direkt auf ihrer Seite sperren und entsperren; Umbenennen geht auch ohne E-Mail-Adresse
- Auto-Expedition schickt je Klick eine Flotte, mehrere nur auf Wunsch
- Eigenes Logo und eigene Bilder im Ordner `brand/`, Updates lassen ihn in Ruhe
- Die Röhren der Startseite haben die Farbe der Startseite
- Der Sprachwechsel auf der Startseite führt nicht mehr auf „Seite existiert nicht“
- Sonnensystem: Die Nummern der Planeten, der Rahmen um den gewählten Planeten und die Flugrouten bewegen sich im selben Takt wie die Planeten (Premium)
- Sonnensystem: Vergrößert folgt die Kamera ihrem Planeten ohne Ruckeln, das Mausrad zoomt weich, auch freie Positionen bewegen sich flüssig (Premium)
- Schalter: Neue Besucher sehen immer die Standardsprache
- Ein Mail-Zugang in `includes/config.php` ist im Adminbereich weder zu sehen noch zu ändern
- Flotten verschicken auf einer einzigen Seite: Ziel, Auftrag, Schiffe, losschicken. Zu sehen sind nur die Aufträge, die zu den Koordinaten passen; Schiffe und Geschwindigkeit haben Regler, Flugzeit und Verbrauch stehen sofort da, und wenn etwas nicht geht, steht dort der Grund
- Flotten zwischen eigenen Planeten umziehen: Start und Ziel als Bilder, Tausch mit einem Klick, „Alles mitnehmen“
- Beim Verschicken stehen nur noch Schiffe, die fliegen können; bei Angriffen fallen die Rohstoffe weg
- Kommandozentrum: Die Beute steht groß direkt unter dem Titel jedes Berichts, auch bei Expeditionen, Recycling und in der Glocke; bei verlorener Abwehr steht dort, was verloren ging
- Kommandozentrum: Je Bericht sind nur die wichtigsten Knöpfe zu sehen, die übrigen öffnen sich über „…“
- Favoriten: Ein Stern in der Galaxie merkt sich Planeten; sie stehen im Schnellstart des Kommandozentrums und auf der Flottenseite
- Galaxie, Statistik und Allianz: Der Status eines Spielers steht als Wort da statt als Kürzel; die Symbole der Galaxie haben Beschriftung und Farben; statt des Sternchens hinter dem Planeten steht „Vor Kurzem aktiv“ oder „Vor 23 Minuten aktiv“
- Der alte Bilderordner `gebaeude` ist entfernt; alle Offiziere haben eigene Abzeichen
- Zurückgerufene Flotten werden in der Übersicht der Flüge als Rückflug gezeigt, mit der richtigen Restzeit
- Behoben: Texte im Kommandozentrum, in der Glocke und in Benachrichtigungen brachen mitten im Wort ab
- Wiki für das Team im Adminbereich, mit Fragezeichen direkt an jedem Feld, in allen zwölf Sprachen
- Urschmelze: zeigt, was in was umgewandelt wird, die Leistung lässt sich mit einem Regler einstellen (Premium)
- Behoben: Das Aufräumen mit der Einstellung „0 Tage“ löschte inaktive Spieler sofort
- Behoben: Nach einem Neustart der Datenbank konnten Flotten wegen einer doppelten Nummer nicht starten
- Behoben: Berichte ließen sich im Kommandozentrum nicht löschen
- Läuft ohne Warnungen mit PHP 8.5
- Sofort losspielen: Ein Klick startet das Spiel, Name, E-Mail und Passwort legt man in der Einführung oder später fest. Schalter „Sofort losspielen (Gastzugang)“ bei den Modulen, bei neuen Installationen aus
- Die Startseite hat die Registrierung und alle Dienste direkt links im Kasten; die Sicherheitsfrage entfällt
- Gäste können ihr Spiel jederzeit sichern, bis dahin lesen sie im Chat nur mit; ungenutzte Gastspiele verlieren nach 31 Tagen ihre persönlichen Daten
- Registrieren mit allen eingeschalteten Diensten, auf Android zuerst Google mit der Kontoauswahl des Browsers, auf iPhone, iPad und Mac zuerst Apple (Premium)
- Erste Schritte: zwölf kleine Ziele mit Belohnung führen neue Spieler bis zum ersten Raumschiff, das letzte wartet am nächsten Tag (abschaltbar je Universum)
- Die ersten Stufen von Gebäuden und Forschungen sind schneller fertig (abschaltbar je Universum)
- Kommandozentrum: vollständige Berichte werden erst beim Öffnen aufgebaut, die Seite ist dadurch viel kleiner
- Kampfberichte liegen verdichtet in der Datenbank und brauchen nur noch rund ein Viertel des Platzes
- Bilder haben durchgehend eine Beschreibung für Vorleseprogramme
- Nach einem Update lädt das Gerät nur noch die Dateien neu, die sich wirklich geändert haben
- Unsichtbarer Schutz vor Bots ohne fremde Dienste beim Registrieren und Anmelden
- 3D: Ein Klick auf die Allianzflagge öffnet die Allianz, die Rückseite der Flaggen ist nicht mehr gespiegelt
- 3D: Raumschiffwerft, Labor und Basis fassen ihre Teile vor dem ersten Bild zusammen, die Werft braucht je Bild nur noch ein Drittel der Rechenzeit; langsame Geräte bekommen schneller eine passende Auflösung
- Arabisch läuft jetzt von rechts nach links, im ganzen Spiel und auf der Anmeldeseite
- Schilder über den Gebäuden im Immersive Mode: Stufe, Rohstoff und ob ein Ausbau möglich ist; lassen sich ausblenden
- Forschung nach Kategorien: Grundlagen, Antriebstechnik, Kampftechnik, Erkundung und Produktion
- „Rohstoffe sichern“ öffnet ein Fenster: Planeten und Rohstoffe wählen, sehen, was ankommt und wann es wieder geht; auch bei den Rohstoffen
- Chat: Nachrichten in anderen Sprachen übersetzt der Browser selbst auf Knopfdruck (Chrome und Edge), der Text verlässt das Gerät nicht
- Schließen- und Info-Knöpfe sehen überall gleich aus; das X im Informationsfenster ist wieder zu sehen und anklickbar
- Events (Premium): wiederkehrende Bonus-Events für alle und eine Raumstation, die alle Spieler gemeinsam gegen Angriffswellen halten; Tage, Uhrzeit, Dauer und Belohnung legt der Admin je Universum fest
- Das Wiki ist auch ohne Anmeldung zu lesen: im Menü der Startseite
- Eventkalender im Wiki, Saison-Events und eigene Raumstationen für jedes Volk (Premium)
- Push-Benachrichtigungen: Gruppenchats und fertige Schiffe einzeln wählbar, mit Bild; Module ergänzen eigene Arten (Hooks `push.kinds` und `push.scan`), zum Beispiel Events und Händler
- Auf der Übersicht ist nur noch die neueste News angepinnt
- Fliegende Händler: Menge und Art der Schiffe richten sich nach dem Level; Kaufen geht auch, wenn die Seite über das Menü geöffnet wurde (Premium)
- Admin: Übersicht aller Spieler über alle Universen, mit letztem Besuch, Punkten und Platz je Universum
- Nicht baubare Gebäude der Völker sind vollständig ausgegraut
- 84 doppelte Bilder und Symbole entfernt, das Paket ist kleiner
- Die tägliche Sicherung läuft auch auf Servern, die beim Beenden einer Seite den Ordner wechseln
- Die Datei, mit der Android die App der Website zuordnet (`assetlinks.php`), wird wieder ausgeliefert
- Discord-Anbindung: Ist der Bot auf genau einem Server, legt er seine Kanäle ohne weiteren Klick an und gleicht auch ab, wenn niemand den Chat offen hat (Premium)
- Chat: Nachrichten lassen sich jetzt auch auf dem Handy, in Firefox und in Safari übersetzen, direkt auf dem Gerät mit Bergamot (Premium)
- Übersetzungen überarbeitet, vor allem Englisch; falsche Meldungen in mehreren Sprachen berichtigt
- Übersicht nach längerer Pause: Angriffe, fertige Gebäude, Forschungen, Schiffe, Rohstoffe und Nachrichten seit dem letzten Besuch
- Benachrichtigungen werden im passenden Moment angeboten: bei einem längeren Auftrag oder nach einem Angriff
- Allianzsuche: zuerst Allianzen, die die eigene Sprache sprechen; Spieler ohne Allianz sehen Vorschläge auf der Übersicht
- Neue Spieler starten im Universum mit den meisten aktiven Spielern oder dort, wo der Werbende spielt
- Gemeinsame Wochenziele für alle Spieler eines Universums, mit Dunkler Materie für jeden, der beigetragen hat (Premium)
- Bots schweigen im Chat zwei Stunden, nachdem ein Spieler geschrieben hat, und machen längere Pausen, wenn niemand antwortet (Premium)
- Restzeiten der Flotten laufen auch nach dem Wechsel der Seite weiter; das Gleiche gilt für Links im Wiki und Knöpfe bei den Items
- Team-Optionen: Der Schutz der eigenen Planeten steht nur noch da, wenn die Regel im Universum eingeschaltet ist
- Skipping the introduction also turns off the explanations of the single pages; each card can turn them off, too
- After a browser crash during a 3D view the game starts in the saving graphics mode on that device
- Introduction: the buttons stay visible in low windows
- Short addresses: `/news`, `/wiki`, `/game/buildings`; old addresses stay valid. Apache needs mod_rewrite, for nginx see nginx.md
- Public pages: the language can be changed again when one was chosen before
- Research: the button says "Research" instead of "Build", and missing requirements read "Requirements not met" in all languages (suggested by mkuh)
- 3D base: zooming in on a building no longer holds up the page
- Galaxy view: the camera can be turned and tilted by dragging, with the mouse or a finger, on all levels from the solar system to the universe; a double click brings it back (Premium)
- Galaxy view: galaxies, sectors and the starry sky are real 3D scenes now, sun and planets have more detail; the asteroid belt also shows after switching to another system (Premium)
- New players: an opening tells how the sun of Ashara exploded before the faction is chosen, the leader speaks during the landing, and the story goes on in four chapters with the first steps (Premium)
- New players: one step less before the game starts, a short tour that ends with the first building, no other windows in between
- Start page on phones: new visitors see the start button first, known players the sign-in
- Achievements for a place in the ranking count from 1000 points on; before, everybody who registered got them at once (Premium)
- Chat: new players no longer start with old messages counted as unread (Premium)
- Aufgeräumt: der alte Chat, alte Skripte, Vorlagen, Texte und Gestaltungsregeln, die nichts mehr benutzt hat, sind entfernt (rund 66.000 Zeilen); Übersicht und Adminbereich fragen die Datenbank seltener

## 2.0.4 (25.12.2026)

### Neues Premium-Modul: Völker
- Jeder Spieler wählt je Universum ein Volk mit eigenen Gebäuden, Stärken und Schwächen; die Wahl gilt für immer
- Gebäude, Schiffe, Verteidigung und Oberflächenfarbe im Stil des Volkes
- Admin: eigene Völker mit eigenen Werten je Universum

### Neues Premium-Modul: Piraten
- Mutterschiffe ziehen mit Jägern, Kreuzern und Transportern durch die Galaxien und überfallen Planeten in der Nähe, am liebsten volle Lager und angriffslustige Spieler
- Die Beute liegt im Mutterschiff und lässt sich dort holen; je länger es unterwegs ist, desto voller
- Spionieren ist möglich, führt aber oft zu einem Vergeltungsangriff
- Forschung „Piratenradar“: findet Mutterschiffe in der Nähe und meldet Überfälle früher
- Piraten rauben nach gewonnenen Kämpfen kleine Schiffe (vor allem Jäger und Transporter), lackieren sie um, rüsten sie auf und setzen sie selbst ein
- Eigene 3D-Schiffe, Kämpfe am Mutterschiff spielen im freien Weltraum
- Admin: Stärke, Häufigkeit, Beute, Vorwarnzeit und Anzahl je Universum per Regler
- Gegenschlag: Wer das Mutterschiff während eines Überfalls hart genug trifft, bringt die Piraten zum Umkehren. Steht das Mutterschiff auf dem Radar, ist der Überfall ab dem Start zu sehen

### Neues Premium-Modul: Fliegende Händler
- Ab und zu kommt ein Händler vorbei, landet auf einem der eigenen Planeten und fliegt nach etwa einer Stunde weiter
- Schiffe gibt es dort mit Rabatt, eigene Schiffe kauft der Händler an; Vorrat und Ankauf sind begrenzt
- Auch Schiffe anderer Völker sind im Angebot: gleiche Werte, eigenes Aussehen
- Ein Hinweis mit Countdown begleitet den Spieler auf jeder Seite, vor der Landung und bis zum Abflug
- In der 3D-Ansicht landet sein Schiff, lädt Waren aus und startet wieder; ein Klick darauf öffnet den Handel
- Admin: Häufigkeit, Dauer, Ankündigung, Rabatt, Ankaufspreis und Warenmenge je Universum per Regler, Händler auf Knopfdruck

### Chat (Premium)
- Neu aufgebaut: eigene Nachrichten rechts, im großen Fenster eine Leiste mit Räumen und Unterhaltungen links
- Nachrichten zitieren, Threads im Allianzchat, Gruppenchats (Freunde sind sofort dabei, andere nehmen die Einladung an)
- Fünf Reaktionen, die Knöpfe erscheinen beim Darüberfahren oder Antippen
- Spieler blockieren und wieder freigeben, Nachrichten melden, Löschen für das Team
- Admin: Zeichenlänge, Nachrichten je Zeitraum, Pause und Wiederholungen einstellbar
- Discord-Anbindung: legt Kategorie und Kanäle selbst an; Nachrichten verknüpfter Spieler erscheinen unter ihrem Spielnamen im Spiel, ohne Verknüpfung ist der Kanal nur zum Lesen da
- Bots wählen bevorzugt Völker, die im Universum selten sind

### Oberfläche
- Umschalter für den Immersive Mode direkt auf jeder 3D-Ansicht, ein Tipp hin und zurück auf derselben Seite
- Handy: größere Schaltflächen und Eingabefelder, Bereiche mit Symbolen, Rangliste als Karten, lange Menünamen werden nicht mehr abgeschnitten
- Kampfsimulator neu: alter Röhrenbildschirm mit Pixel-Schiffen, gerechnet mit der echten Kampf-Engine; Siegchance, Verluste, Beute, Trümmer, Mondchance und fehlende Transporter. Er öffnet sich dort, wo ein Angriff beginnt (Flotte, Galaxie, Spionagebericht, Kommandozentrum, Piraten), mit den Werten des letzten Spionageberichts
- Kampfsimulator: jede Simulation kostet Dunkle Materie (50, im Admin je Universum einstellbar, 0 = gratis); echter Röhrenfilter mit gewölbtem Bild, Leuchtpunkten, Nachleuchten und Rauschen; ausführlicher Eintrag im Wiki mit dem aktuellen Preis
- Spionageberichte merken sich die Kampftechniken des Ziels für den Simulator
- Piraten und Mein Volk sind Bereiche des Kommandozentrums (Hook `command.areas`)
- Die Bauwarteschlange ist zuerst klein, ein Tipp klappt sie auf; Abbrechen ist ein eigener Knopf
- Immersive Mode auf dem Handy: Seiten sind groß oder unten klein, ohne Ziehen
- 3D: Die Kamera bleibt über dem Gelände, die Schirme in der Werft zeigen echte Aufträge und Schiffe, ein Klick auf die Flagge öffnet das Kommandozentrum
- Wiki mit Suche: Grundlagen, Universum, Völker und alle Gebäude, Forschungen, Schiffe und Verteidigungen zum Nachlesen (`page=wiki`, Hook `wiki.sections`); Werte kommen aus den Einstellungen des Universums, Themen und Fragen aus den aktiven Modulen
- Der Login-Bonus steht im Level-Fenster der Kopfleiste
- Neues Symbol für die Universen
- Der Kampfsimulator wird erklärt, sobald Schiffe da sind und ein Angriff geplant wird
- Das Tutorial erklärt weitere Bereiche beim ersten Öffnen: Kommandozentrum, Upgrades, Markt, Schrotthändler, Marktplatz; Module ergänzen eigene Erklärungen (`tour.areas` mit `late`)
- Glocke in der Kopfleiste: Die neuesten Meldungen aus dem Kommandozentrum auf einen Blick, mit Zähler, Sprung zur Meldung und „Alle gelesen“
- Das Fenster für neue Erfolge passt auf schmale Bildschirme
- Ein Klick ins Menü minimiert den offenen Chat
- Die Warteschlange lässt sich auch in Werft und Verteidigung minimieren

### Geschwindigkeit
- Weniger Dateien beim Seitenaufruf: jQuery verkleinert, UIkit-Skripte, Fancybox und Font Awesome im Spiel entfernt, Three.js wird nur noch einmal geladen
- Planetenbilder in Menüs und Listen als kleine Fassung (`planeten/s/`)
- 3D-Ansichten: stehende Teile und Lichtpunkte werden zusammen gezeichnet, auch bewegte; so viele Bilder pro Sekunde, wie der Bildschirm zeigt (bis 165), auf langsamen Geräten mit geringerer Auflösung
- Beim Laden der 3D-Ansichten bleibt die Seite bedienbar
- Tabellen der Module werden je Version nur noch einmal geprüft (`cache/dbsetup.php`), das spart rund 30 Datenbankabfragen je Seite
- UIkit enthält nur noch die benutzten Regeln (269 KB → 9 KB), Fancybox lädt nur noch auf der Bilderseite
- 3D-Grafik je Gerät wählbar (Einstellungen → Darstellung): Automatisch, Performance (bis 165 Bilder pro Sekunde), Qualität (30, volle Auflösung), Energiesparen (20, niedrige Auflösung)
- Die Automatik senkt die Auflösung nicht mehr, wenn nur der Bildschirm langsamer läuft (Stromsparmodus auf dem iPhone), und nimmt sie zurück, wenn es nichts bringt
- Bootstrap und Bootstrap Icons kommen vom eigenen Server (`styles/resource/bootstrap/`), die benutzten Symbole als kleine Schriftdatei (121 KB → 30 KB)
- Weltraum-Hintergrund im Spiel ohne das unsichtbare Cockpit, gezeichnete Boden- und Blättertexturen behält der Browser
- Flottenereignisse ohne Flotte werden gelöscht statt bei jedem Seitenaufruf neu geprüft
- Browser und installierte App behalten alle Dateien des Spiels, Seiten laden schneller
- `ASSET_VERSION` in `includes/constants.php` oder „Cache leeren“ im Admin-Center erneuert die Dateien bei allen Spielern

### 3D-Ansichten
- Bäume haben Blätter und Nadeln
- Neue Modelle und Vorschaubilder für alle Forschungen
- Hallen und Labore passen von innen zum gewählten Baustil, ebenso Fahrzeuge, Kräne und Drohnen
- Schiffswerften mit angebauter Halle und Dock auf größerem Bauplatz
- Verbindungsröhren und Landeplätze im Baustil des Volkes; die Röhren führen in die Gebäude, bei der Metallmine hinab in den Schacht
- Neue Planeten und Monde: Ein großes Kolonieschiff des Volkes landet senkrecht und dient als Basis, bis die ersten Gebäude stehen; ein Klick führt ins Kommandozentrum
- Rover, Bagger, Raupen und Kräne fahren zu den Bauplätzen, bereiten den Boden vor und bauen die Gebäude
- Die Ansicht läuft beim Bauen, Fertigstellen und Seitenwechsel ohne Neuladen weiter; bei einem neuen Auftrag fahren die Fahrzeuge zum neuen Bauplatz
- Gebäude und Verteidigung teilen sich eine Ansicht, beides ist dort anklickbar
- Doppelklick auf Schiffswerft oder Labor: Die Kamera fliegt durchs Tor hinein
- Böden mit Sand, Gras, Schnee, Eis, Staub und Fels, dazu Grasbüschel und Steine
- Galaxie: Asteroidengürtel aus einzelnen Felsen, Tiefenraum mit Nebel und Wrackteilen
- Kapseln in den Röhren passen zum Volk
- Die Landung beginnt erst, wenn Einführungsfenster geschlossen sind

### Anmeldung und E-Mails
- „Eingeloggt bleiben“ hält 30 Tage und auf jedem Gerät einzeln, jeder Besuch verlängert die Zeit
- Ein neues Passwort meldet alle Geräte ab
- Ohne 3D zeigt der Login ein Standbild derselben Kabine; breitere Kästen auf großen Bildschirmen
- Hinweise, Passwort vergessen, Pranger und Ruhmeshalle im Stil des Logins
- Alle E-Mails in einem Design mit eingebettetem Logo, Knopf und Code-Feld, Texte in allen Sprachen neu
- Bestätigungsmail bei der Registrierung funktioniert jetzt auch mit SMTP
- Ohne eingerichteten Mailversand lässt sich ein Passwort nicht mehr ohne Nachweis zurücksetzen

### Konto löschen
- 30 Tage nach dem letzten Besuch löscht der tägliche Cronjob Name, E-Mail, Passwort, Nachrichten, Chat-Beiträge und verknüpfte Dienste; die Planeten bleiben ohne Namen im Spiel (Tage einstellbar, bisher 7)
- Wer bis dahin weiterspielt, behält sein Konto
- Verlässt ein Anführer das Spiel, übernimmt immer das Mitglied, das am längsten dabei ist, die Allianz

### Sprachen
- Alle zwölf Sprachen sind vollständig übersetzt, auch Admin-Bereich, Module, Push-Mitteilungen und Fehlerseite; Adminseiten der Module übersetzen ihre Texte mit dem Smarty-Modifier `say` (`lang/admin/<sprache>.php` im Modul)
- Deutsch durchgehend per Du, englische Reste übersetzt, Abkürzungen durch ganze Wörter ersetzt, der Markt zeigt volle Schiffsnamen; Türkisch mit richtigen Buchstaben; echte Buchstaben statt HTML-Codes

### Einführung
- Neu freigeschaltete Bereiche wie Labor, Werft oder Chat werden beim ersten Mal gezeigt

### Statistik und App
- Google Search Console in der Statistik: Klicks, Einblendungen, Klickrate, Position, Suchbegriffe, Seiten, Länder, Geräte und Sitemaps; Zugang über ein Dienstkonto, der Schlüssel liegt verschlüsselt in der Datenbank
- `/.well-known/assetlinks.json` für eine Android-App, einzutragen unter Server → Allgemein
- Die Kopfleiste überlappt auf Tablets nicht mehr

### Module
- Alle Premium-Module mit Bild, im Setup und in der Modulverwaltung
- „Items & Booster“ ist jetzt ein Modul: Bau-Booster und Flotten-Boost gehören dazu, die Einstellungen liegen auf einer Seite (die Ordner `premium/booster` und `premium/fleetboost` können weg)
- Neue Tabellen und Felder für den Chat (Datenbank 24)
- Erweiterungen können Schiffe mitbringen, die niemand bauen kann, und Orte außerhalb der Planetenplätze
- Eigene Gebäude, Boni, Bilder und Texte aus Premium-Modulen
- Kennzeichen neben Spielern in Statistik, Spielerkarte und Spielerverwaltung

### Behoben
- Lange Spionageberichte auf Russisch oder Arabisch passten nicht ins Nachrichtenfeld, die Flotte blieb hängen (Datenbank 22)
- Die Zahl am Chat-Knopf wird auf dem iPhone nicht mehr abgeschnitten
- Items ließen sich auf dem Handy nicht kaufen
- Immersive Mode: Beschreibungstexte waren zusammengedrückt, Hinweise und Karten am Rand abgeschnitten, das Menü „Informationen“ leer
- Flackernde Flächen in der Garage des Kommandozentrums
- Datenschutzerklärung: Abschnitt über externe Bibliotheken entfernt, Abschnitt zur Kontolöschung ergänzt

## 2.0.3 (24.12.2026)

### Konten
- Ein Konto für alle Universen: Name, Passwort, E-Mail und Einstellungen gelten überall
- Jeder Spielername kommt nur noch einmal vor
- Einführung für neue Spieler mit Wahl von Universum, Ansicht und Farbe

### 3D-Ansichten
- Neue Modelle und Vorschaubilder für alle Gebäude, Schiffe und Verteidigungsanlagen
- Größeres Gelände, das zum Rand hin ausläuft, und freiere Kamera
- Schalter für den Immersive Mode auf dem Smartphone unter „Mehr“
- Immersive Mode: Die 3D-Szene rückt in den freien Bereich neben den Fenstern, auf dem Smartphone lässt sich die Fensterhöhe ziehen

### Chat
- Reaktionen auf Nachrichten
- Gelesene Chats und geschlossene News gelten auf allen Geräten

### Oberfläche
- Neue, hochauflösende Kopfbilder für Gebäude, Einrichtungen, Forschung, Werft und Verteidigung
- Planeten im Kommandozentrum umbenennen
- Planetenbilder sind weniger als halb so groß und laden schneller
- Forschung zeigt die Wirkung der nächsten Stufe, schnellere Schiffe und was freigeschaltet wird

### Installation
- Neues Setup in sechs Schritten, in allen Sprachen
- Eigene Fehlerseiten, zum Beispiel für 403 und 404
- Private Dateien sind von außen gesperrt

### Behoben
- Menü und Admin-Center folgen dem gewählten Universum
- Link zum Zurücksetzen des Passworts in der E-Mail
- Flackernder Bildschirm in der Schiffswerft

## 2.0.2 (22.12.2026)

### Immersive Mode
- Neue Ansicht mit bildschirmfüllenden 3D-Szenen und Seitenmenü, in den Einstellungen einschaltbar (Premium)

### Anmeldung
- Anmelden mit Steam
- Mehrere Dienste mit einem Konto verknüpfen, in den Einstellungen
- Beim ersten Anmelden über einen Dienst werden nur noch die fehlenden Angaben abgefragt

### 3D-Ansichten
- Gebäude wachsen mit ihrer Stufe
- Kampf-Replay: Transporter landen an den Speichern und laden die Beute nacheinander ein
- Planeten erscheinen sofort in 3D, ohne das alte Bild davor

### Galaxie
- Wechsel zwischen Sonnensystemen ohne Neuladen der Seite

### Freunde werben
- Eigener Werbelink mit Spielername und Bonus an Dunkler Materie

### Sprachen
- Fehlende Texte in allen Sprachen ergänzt
- Neue Sprache: Bairisch

### Oberfläche
- Universumswechsel auf dem Smartphone unter „Mehr“
- Kürzere Adressen ohne Universumsnummer

### Administration
- Admin-Center neu aufgebaut: Spieler, Planeten, Allianzen, Team und Protokoll mit Suche, Filtern und Detailansichten
- Universum einstellen mit Reglern, Vorlagen und Live-Vorschau für Bauzeit, Förderung, Flugzeit, Trümmer, Planeten, Expeditionen und Tagesbonus
- Menü gestrafft, viele Einzelseiten zusammengelegt
- Chat: Nachrichten dauerhaft löschen
- News mit Text-Editor

### Behoben
- Die Statistik blieb nach Mitternacht einige Stunden stehen

## 2.0.1 (20.12.2026)

### 3D-Ansichten
- Neues 3D-Forschungszentrum: begehbares Labor mit einer Station pro Forschung, Reaktor in der Mitte und laufender Forschung mit Fortschrittsanzeige
- Werft als geschlossene Sci-Fi-Halle: Riffelblech-Boden, Lüftungsanlagen, animierte Bildschirme und Scheiben mit Kratzern
- Nach einem Angriff zeigt die Werft 24 Stunden lang Schäden: Löcher in Wänden und Decke, Feuer, Rauch, Funken und Alarm
- Verteidigungsanlagen stehen in der 3D-Basis rund um die Gebäude
- Bei einem eingehenden Angriff blinken Gebäude in der 3D-Basis rot
- Zoomen mit zwei Fingern in allen 3D-Ansichten auf dem Smartphone
- Neue Einstellung, um die 3D-Ansichten abzuschalten

### Kampf
- Level-Schutz: Spieler mit doppeltem Level und mindestens 10 Level Abstand können sich nicht angreifen (auch keine Raketen); Spionage bleibt möglich
- Kampf-Replay: jeder Kampfbericht lässt sich als 3D-Wiedergabe mit Runden, Schüssen und Ergebnis abspielen
- Kampf- und Spionageberichte zeigen, wer angegriffen hat und mit wem

### Items
- Neue Items-Seite und Inventar in der Kopfleiste: Booster für Waffen, Panzer, Schilde, Bau, Forschung, Werft, Rohstoffe, Energie und Antrieb
- Planetenschild für 12 oder 24 Stunden und Tarnfeld gegen Angriffe
- Zeitsprünge, die laufende Aufträge um 1 oder 6 Stunden verkürzen, und Rohstoff-Lieferungen
- Zusätzliche Plätze in Bauliste, Forschung und Werft sowie mehr Flottenslots
- Passende Items direkt auf Gebäude-, Forschungs- und Werftseite einsetzen

### Flotten
- Flotten-Boost: die restliche Flugstrecke gegen Dunkle Materie halbieren, einmal pro Strecke

### Allianz
- Neue Allianz-Startseite mit eigenem Wappen
- Allianz+: Allianzlevel, Allianzbank mit Rohstoffen und Dunkler Materie und Boni für alle Mitglieder, die die Leitung freischaltet

### Stealth Mode
- Unauffällige Ansicht für die Arbeit, in den Einstellungen einschaltbar: schlichte Chat-Optik, nur Text und Symbole statt Bildern, neutraler Tab-Titel, ohne 3D und ohne Töne

### Kommandozentrum
- Neues Kommandozentrum mit Lage, Flotten und Warnungen auf einen Blick
- Roter Hinweis in der Kopfleiste bei einem Angriff

### Oberfläche
- Einstellungen neu gestaltet
- Als App auf dem Smartphone installierbar, mit Offline-Seite und Push-Benachrichtigungen
- Übersicht auf dem Smartphone kompakter: kleinerer Planet, Infos daneben, Kästen in zwei Spalten
- Bessere Tooltips und Info-Popups mit Bild und Beschreibung
- Statistik mit Level der Spieler
- Soundeffekte für Klicks und Aktionen, in den Einstellungen abschaltbar
- Sci-Fi-Hintergrundklang auf der Startseite mit Lautsprecher-Knopf zum Stummschalten
- Technologiebaum mit den neuen Bildern

### Administration
- Bots sind in Spielerliste und Online-Liste markiert und werden in der Anzahl getrennt ausgewiesen
- Die Spielversion steht jetzt in einer Datei statt in der Datenbank
- Newsletter mit Baukasten: Blöcke per Drag & Drop, Text mit Bild, Bild-Upload mit Galerie und Live-Vorschau
- Items: Preise und einzelne Items in der Administration einstellbar

### Behoben
- Auf dem Smartphone öffnete sich beim Antippen des Chats sofort die Tastatur
- Die Auftragsliste verdeckte in der Forschung die 3D-Ansicht

## 2.0.0 – NextGen (live seit 20.12.2026)

### Umzug
- Alle Konten, Planeten, Forschungen, Flotten und Allianzen aus dem alten Spiel wurden übernommen
- Anmeldung wahlweise mit Benutzername oder E-Mail-Adresse

### 3D-Ansichten
- 3D-Basis auf der Gebäudeseite: die Kamera fliegt zum gewählten Gebäude
- 3D-Hangar in der Werft und 3D-Verteidigungsring mit allen vorhandenen Einheiten
- Animierter 3D-Hintergrund auf der Startseite, im Spiel als Standard wählbar
- Neue 3D-Bilder für alle Gebäude, Forschungen, Schiffe und Verteidigungsanlagen

### Oberfläche
- Neues NextGen-Design für Login, Spiel und Administration mit abgeschrägten Panels und eigener Schrift
- Frei wählbare Akzentfarbe des Themes
- Popups ohne Seitenwechsel für Infos, Regeln, Hilfe & Support, Changelog und Trümmerfelder
- Eigener Bestätigungsdialog im Spieldesign, z. B. beim Abbrechen eines Baus
- Kopfleiste mit Universumswechsel, Planetenauswahl, Flottenübersicht und Angriffsstatus
- Ressourcenleiste mit Detailkarte beim Hovern
- Seitenwechsel im Spiel ohne Neuladen: der 3D-Hintergrund bleibt stehen, neue Seiten gleiten animiert herein
- Regeln als nummerierte Karten mit Symbolen und Schnellsprung

### Planet & Gebäude
- Gebäude, Einrichtungen, Lager und Rohstoffeinstellungen auf einer Seite mit Reitern
- Gebäude-Panel mit Kosten, Bauzeit, Voraussetzungen und Stufen-Tabelle
- Bauliste mit Fortschrittsring, Restzeit und Fertigstellungszeit
- Technologiebaum als Reiter

### Werft, Verteidigung & Forschung
- Gleiches Layout wie die Gebäudeseite: Infopanel mit Kosten, Bauzeit, Voraussetzungen und Kampfwerten
- Stückzahl mit Plus, Minus und Maximum; Bauliste mit Restzeit
- Forschungsliste mit Fortschrittsring

### Erfolge
- Erfolge mit Dunkler Materie als Belohnung und Anzeige beim Freischalten

### Imperium
- Neues Imperium mit Kennzahlen, Produktion pro Stunde und Tag und Punkteaufteilung
- Vergleich mit den Mitgliedern der eigenen Allianz
- Planetenkarten und Detailtabellen für Gebäude, Forschung, Schiffe und Verteidigung

### Galaxie
- Listenansicht und Zoomstufen bis zum Sonnensystem
- Trümmerfelder direkt aus der Galaxie finden

### Kommunikation
- Nachrichten neu gestaltet: Ordner, Ungelesen-Zähler, Sammelaktionen
- Allianzbewerbung mit Zeichenzähler; Allianzseite für Spieler ohne Allianz mit Suche und Vorschlägen
- Hilfe & Support mit FAQ und Tickets auf einer Seite; FAQ mit Suche und Kategorien
- Chat für das ganze Universum direkt im Spiel

### Konten & Sicherheit
- Ein zentrales Konto für alle Universen
- Zwei-Faktor-Anmeldung
- Fehlercodes mit automatischem Ticket an das Team

### Bots
- Computergesteuerte Mitspieler, die bauen, forschen und Flotten schicken

### Administration
- Aufgeteiltes Admin-Menü mit Bereichen für Universum und Gesamtsystem
- Modulverwaltung mit zusammengefassten Paketen
- Dashboard, Backups und SMTP-Einstellungen
- Spielerliste durchsuchbar und sortierbar, mit Seitenwechsel ohne Neuladen

### Behoben
- Der Booster-Knopf fehlte in der Forschungs-Warteschlange
- Der Allianzgründer bekam bei jedem Öffnen des Bewerbungsformulars eine Nachricht
- Mehrere Seiten zeigten falsche Ressourcenbilder
- Platz und Punkte in der Übersicht erschienen in Firefox lila
- Rohstoffbilder in Werft und Forschung waren viel zu groß
- Bots ließen sich auf dem Server nicht anlegen
- Statistik, Backup und Werbeprämien liefen im Cronjob in Fehler
- In der Spielerliste waren Ja und Nein bei Sperre, Urlaub und Mond vertauscht
