# Bauprognose

Unter **Spielkonfiguration → Module → Bauprognose** schaltest du das Modul
serverweit ein oder aus. Das Paket verwendet die Modul-ID `117`.

Unter **Spielkonfiguration → Bauprognose** stellst du die Schwellen in ganzen
Minuten ein: **Anzeigen ab** (Standard `0`) blendet kürzere Prognosen aus.
**Zu lange ab** (Standard `1440`, ein Tag) markiert die Prognose ab dieser
Wartezeit; die Uhrzeit bleibt sichtbar. Ein Hinweis bei nicht erreichbaren
Rohstoffkosten bleibt sichtbar. Die Schwellen gelten serverweit.

Die Prognose erscheint bei Rohstoffmangel im Tooltip und in den Details.
Sie gilt für die nächste angezeigte Stufe bzw. für ein Schiff oder
eine Verteidigungsanlage. Die Uhrzeit wird in der Zeitzone aus den
Servereinstellungen angezeigt, inklusive Sommer- und Winterzeit.
Die Prognose setzt gleichbleibende Produktion voraus:
Weitere Ausgaben, Lieferungen, auslaufende Boni und Warteschlangen werden
nicht vorausberechnet.

`premium/build-eta/` wird wie andere Premium-Pakete von Git ignoriert.
Für die Installation auf einem anderen Server muss das Verzeichnis
separat kopiert werden. Der Kern benötigt den Hook `build.cost_hint`.
