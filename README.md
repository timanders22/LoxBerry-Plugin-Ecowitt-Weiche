# LoxBerry-Plugin „Ecowitt-Weiche"

Version 0.9.46

Holt die Messwerte einer Ecowitt-Wetterstation über **zwei** Netzwerkschnittstellen
und reicht die Antwort derjenigen durch, die gerade trägt. In der Loxone-Projektdatei
ändert sich dafür genau **eine** Stelle: die Adresse des virtuellen HTTP-Eingangs.
Alle Suchtexte bleiben gültig, denn das JSON ist dasselbe. Seit 0.9.25 sendet das Plugin die
Werte auf Wunsch auch jede Minute über MQTT in Virtuelle Eingänge – der Weg des Musterprojekts.

* Fragt zuerst die erste Adresse, bei unbrauchbarer Antwort die Ausweichadresse.
* Beurteilt den **Inhalt**, nicht nur die Erreichbarkeit.
* Reicht die Stationsantwort **wortgetreu** durch und stellt nur zwei eigene Felder voran.
* Fallen beide Seiten aus, kommt HTTP 503 **ohne** Daten — der Ausfall bleibt sichtbar.
* Schaltet nichts, misst nichts, speichert keine Messwerte zwischen.
* Liefert die Vorlagen für Loxone Config (Zustandsbehälter und Beispiel-Stationsbehälter) und drei
  Baustein-Listen aus dem gemeinsamen Musterprojekt, je mit Bild und Schritt-für-Schritt-Anleitung.

## Neu in 0.9.46

- **Berichtigt – Ausfallmeldung gleich nach einer Pause:** Scheiterte die letzte Abfrage vor dem Herunterfahren, einem Update oder dem Ausschalten von MQTT und auch die erste danach, sagte das Plugin sofort „liefert seit mindestens fünf Minuten keine frischen Werte“ und eine Minute später „liefert wieder Werte“. Jetzt beginnen die fünf Minuten nach einer Pause von mehr als zehn Minuten neu; bleibt die Station stumm, kommt die Meldung danach einmal.
- **Berichtigt – Abfrage ausgeschaltet:** Wurde MQTT ausgeschaltet oder die Adresse der Station gelöscht, während ein Ausfall gemeldet war, blieb eine weiter stumme Station nach dem Einschalten unerwähnt, und nach einem behobenen Ausfall kam Tage später noch „liefert wieder Werte“. Mit dem Ausschalten ist die Meldung jetzt erledigt: Eine stumme Station wird nach fünf Minuten neu gemeldet, eine Entwarnung kommt nicht mehr.
- **Ansagen und SignalBot:** Hat sich eine Störung schon erledigt, bevor die Meldung hinausgeht, wird sie nicht mehr gesendet. Was während einer laufenden Ansage dazukommt, geht gleich danach hinaus und bleibt nicht liegen. Tritt dieselbe Störung nach einer Entwarnung bald wieder ein und hält an, kommt die zweite Meldung, sobald die eingestellte Sperre („Dieselbe Meldung frühestens wieder nach“) vorbei ist; bisher blieb sie aus. Wird eine Meldung eingeschaltet, während die Störung schon besteht, kommt sie nach der üblichen Wartezeit einmal; bisher blieb sie aus. Ist der MQTT-Broker gerade nicht erreichbar, geht die Meldung an SignalBot hinaus, sobald er wieder da ist; bisher ging sie verloren.
- **Healthcheck bei voller oder gesperrter Speicherkarte:** Lassen sich Daten- oder Konfigurationsordner des Plugins nicht beschreiben, nennt der Healthcheck das jetzt als Warnung.

## Neu in 0.9.45

- **Neu – Zustand im Healthcheck des LoxBerry:** Das Plugin meldet dem LoxBerry selbst, ob es arbeitet. Geprüft wird: die Einstellungen, der Minutentakt, ob in den letzten 15 Minuten brauchbare Messwerte der Station kamen, ob die erste Adresse noch trägt und, wenn eingeschaltet, die Haus-Themen für andere Plugins. Zu sehen ist das in LoxBerry unter *Healthcheck*.
- Fehlt in der `general.json` die Angabe, ob das MQTT-Gateway von selbst startet (LoxBerry 3.0), gilt es jetzt wie bei LoxBerry selbst als eingeschaltet. Bisher meldete das Plugin dort zu Unrecht, das Gateway sei aus.
- Wird eine abgebrochene Aktualisierung wiederholt, etwa nach einem Stromausfall, kommen Einstellungen und Daten auf den Stand davor zurück.
- Springt die Uhr des LoxBerry während einer Aktualisierung zurück, ruht der Hintergrundlauf trotzdem bis zu ihrem Ende. Bisher konnte er mitten in der Aktualisierung anlaufen.

## Neu in 0.9.44

- **Neuer Reiter „Schaubild“:** Er zeigt den Weg der Werte von den beiden Adressen der Station über die Weiche zu den Zielen, mit dem Alter der letzten Lieferung. Ein Weg, auf dem nichts kommt, ist grau; der Grund steht in der Karte darunter.
- Der gelbe Kasten über den Reitern zeigt bei ungültigen Angaben zur Sprachausgabe jetzt den Stand, der wirklich gilt (die Ansage ist aus).
- Der gelbe Kasten und *Einstellungen zurückspielen* nennen jetzt den Grund, aus dem eine Angabe zur Sprachausgabe nicht gilt.
- **Berichtigt – Entfernen eines anderen Plugins:** LoxBerry ruft beim Entfernen eines Plugins auch die Entfernungsskripte der Plugins auf, deren Name gleich beginnt. Dieses Plugin prüft jetzt, ob es selbst gemeint ist, und tut sonst nichts.
- Eingaben, die nur aus Ziffern bestehen dürfen, werden ohne die PHP-Erweiterung `ctype` geprüft.
- Beschriftungen sind mit ihrem Eingabefeld verbunden: Ein Klick auf den Text setzt den Cursor in das Feld, und ein Vorleseprogramm nennt es.
- Kommt ein Eingabewert als Liste statt als Text, antwortet das Plugin mit „400“ und einer Erklärung statt mit einer PHP-Meldung.
- Reiter *Test*: Ist ein Eintrag der Sprachausgabe ungültig, nennt die Prüfzeile ihn samt Grund. Bisher stand dort nur, dass die Ansage aus ist.

## Neu in 0.9.43

- Gemeinsames Sprachmodul 1.5.1 (Beitrag von Liver64, AWM-Abfuhr PR #4): Ist das Plugin Sonos4Lox auf demselben LoxBerry installiert und sind dort Zonen eingerichtet, wird die Sonos-Zone (Sprachausgabe und weitere Ausgabeziele) aus einer Liste gewählt statt von Hand eingetippt. Ohne Sonos4Lox bleibt das Eingabefeld. Ein gespeicherter Zonenname, den Sonos4Lox nicht mehr kennt, bleibt erhalten und wählbar.
- Interne Verweise in Kommentaren vereinheitlicht; am Verhalten ändert sich nichts.

## Neu in 0.9.41

- **Themen-Präfix auf einem gemeinsamen Bereich (Entscheidung des Hausherrn 23.11.2026 „Nur gemeinsame Bereiche“):** Ein MQTT-Präfix, das einer der gemeinsamen Bereiche unter `haus/` ist oder darin beginnt (`haus/<bereich>` bzw. `haus/<bereich>/…` für abfahrt, abfuhr, alarm, ansage, anwesenheit, energie, fahrzeug, kalender, klima, pv, raumklima, sonne, speicher, strompreis, szene, tag, tuer, usv, wetter), weisen Speichern im Reiter *MQTT* und das Zurückspielen einer Sicherung jetzt mit Namen ab: Dort liefern die Plugins einander Zustände ohne eigenes Präfix. `haus` allein und andere Präfixe unter `haus/` (etwa `haus/fenster`) bleiben erlaubt; Groß und Klein zählen wie bei MQTT. Ist ein solches Präfix schon gespeichert, ändert sich am Betrieb nichts – das Plugin sendet weiter darunter, nennt es einmal im Protokoll, und der Reiter *Test* zeigt die Zeile „Liegt das Themen-Präfix außerhalb der gemeinsamen Bereiche unter haus/?“ rot. Liste und Texte kommen aus dem gemeinsamen Modul `haus_bereiche.php`.
- **Gespeicherte Einstellungen, die beim Laden nicht gelten (Entscheidung des Hausherrn 23./24.11.2026, Regeln/05 „Lade-Beanstandungen“):** Trägt die Konfigurationsdatei einen ungültigen Wert, arbeitet die Weiche weiter mit einem gültigen, sagt es aber jetzt. Ein gelber Kasten über den Reitern nennt jetzt jedes Feld mit gespeichertem und verwendetem Wert, die Selbstprüfung im Reiter *Test* zeigt die Zeile „Gelten die gespeicherten Einstellungen beim Laden so, wie sie gespeichert sind?“ rot, und das Protokoll nennt die Namen einmal je Änderung. Bis 0.9.40 geschah das still – ein von Hand eingetragenes `true` schaltete MQTT oder die Haus-Themen aus, die Zeitgrenze wurde geklemmt –, und jedes Speichern schrieb die bereinigten Werte in die Datei. Ein unverändertes Token falscher Form verhindert das Speichern nicht mehr (gemeldet bleibt es). Speichern behält bei einem genannten Feld, das Sie nicht ändern, den gespeicherten Wert, und die angezeigten Werte übernimmt nur der Knopf „Angezeigte Werte übernehmen“ mit gesetztem Haken. Token und Zugangsdaten erscheinen in keiner Meldung mit ihrem Wert, das Protokoll nennt keinen Wert. Gemeinsames Sicherungsmodul 1.3.0.
- **Statusmeldungen an SignalBot (Auftrag des Hausherrn 23.11.2026):** Im Reiter *Einstellungen* steht unter den Sprachansagen der neue Block „Meldungen an SignalBot“, ab Werk aus. Eingeschaltet schickt das Plugin dieselben Anlässe, die es ansagen kann – je Anlass eigener Haken, auch ohne eingerichtete Ansage – als Nachricht über MQTT an das Plugin SignalBot (Thema `haus/meldung/<ordner>`, nie retained; SignalBot ab 0.9.44 mit „Meldungen unter haus/meldung annehmen“ und diesem Ordner unter „Meldungen anderer Plugins annehmen von“). Dieselbe Meldung frühestens wieder nach der eingestellten Sperre (Vorgabe 60 Minuten), „wieder da“ nur nach einer gemeldeten Störung, höchstens 10 Nachrichten je Stunde, darüber eine Sammelzeile; die Nachtruhe stellt SignalBot. Ein Text, der wie ein Zugangsdatum aussieht, geht nicht hinaus. Der Knopf „Testmeldung senden“ prüft den Weg mit Quittung, die Zeile darunter nennt die letzte. Gemeinsames Modul `meldung.php`, Texte im Abschnitt `[SIGNALMELDUNG]`.

## Neu in 0.9.40

- Berichtigt: Der Name `datum_text` ist für die Fühler unter haus/wetter/ und haus/klima/ jetzt gesperrt, wie die übrigen festen Namen des Plugins Weatherdata. Weatherdata sendet seit 0.9.13 das Thema `haus/wetter/datum_text`; ein Fühler mit diesem Namen wäre damit zusammengestoßen. Ein so benannter Fühler wird beim Speichern beanstandet, im Reiter Test rot gemeldet und bis zur Umbenennung nicht gesendet; seine zurückbehaltenen Themen meldet der Reiter Test als verwaist. Eine Anlage mit den vorbelegten Namen `ecowitt` und `ecowitt_basis` merkt davon nichts.
- Reiter Test: Die Selbstprüfung der Namensregel prüft auch `datum_text`.

## Neu in 0.9.39

- Gemeinsames Sprachmodul 1.5.0 (Entscheidung des Hausherrn 22.11.2026): Die Nachtruhe der Ansagen kann an Nicht-Schultagen (Samstag, Sonntag, Feiertage, Ferien) später enden. Neues Feld „Nachtruhe an Nicht-Schultagen bis“ bei „Wann gesprochen wird“, ab Werk leer: Dann gilt die Zeit, die im Plugin Ferien und Feiertage eingestellt ist (MQTT-Thema `haus/ansage/nachtruhe_frei_bis`); ohne sie endet die Nachtruhe wie an Schultagen. Ob heute ein Schultag ist, sagt `haus/kalender/heute/frei` (nur bei `haus/kalender/datum` = heute); ohne diese Aussage zählen nur Samstag und Sonntag. Dringende Ansagen übergehen die Nachtruhe wie bisher. Ohne Vorgabe und ohne eigene Zeit ändert sich nichts.
- Reiter Test: neue Zeile zum Ende der Nachtruhe an Nicht-Schultagen (Quelle der Zeit, Art des heutigen Tages).
- Berichtigt: Ohne LoxBerry-Umgebung (LBHOMEDIR, general.json) suchte die Bibliothek die installierte Sprachdatei eine Ebene zu flach und nahm den Archivpfad. Jetzt vier Ebenen bis zur LoxBerry-Wurzel, wie in FroniusWaechter 0.9.8.

## Neu in 0.9.38

- Die Kopfzeile zeigt jetzt die installierte Fassung, einheitlich in allen Plugins.
- **Neu – Haus-Themen für andere Plugins (ab Werk aus):** Im Reiter MQTT gibt es zwei Haken: „Außenfühler unter haus/wetter/ melden“ und „Innenfühler unter haus/klima/ melden“. Je Fühler der Station (Außenfühler; Basis innen) wählen Sie den Bereich und den Namen; vorbelegt sind Wetter mit `ecowitt` und Klima mit `ecowitt_basis`. Gesendet wird retained über eine kurze Sitzung direkt am Broker, nicht über das MQTT-Gateway; der Miniserver braucht diese Themen nicht.

  | Thema | Wert |
  |---|---|
  | `haus/wetter/<name>/temperatur` | °C, eine Nachkommastelle, ohne Aussage -999 |
  | `haus/wetter/<name>/feuchte` | %, ganz, ohne Aussage -1 |
  | `haus/wetter/<name>/druck` | hPa (absolut, Basis), eine Nachkommastelle, -1 |
  | `haus/wetter/<name>/wind_kmh`, `…/boeen_kmh` | km/h, eine Nachkommastelle, -1 |
  | `haus/wetter/<name>/windrichtung_grad` | Grad, ganz, -1 |
  | `haus/wetter/<name>/regen_mm_h`, `…/regen_heute_mm` | mm/h bzw. mm, eine Nachkommastelle, -1 |
  | `haus/wetter/<name>/uv` | UV-Index, eine Nachkommastelle, -1 |
  | `haus/wetter/<name>/strahlung_wm2` | W/m², ganz, -1 |
  | `haus/klima/<name>/temperatur`, `…/feuchte`, `…/druck` | wie oben, aus der Basis (intemp, inhumi, abs) |
  | `haus/<bereich>/<name>/zeit` | Unix-Zeit der letzten brauchbaren Antwort der Station, -1 unbekannt |
  | `haus/<bereich>/<name>/anbieter` | `ecowittweiche` |
  | `haus/<bereich>/zaehler/ecowittweiche` | 0 bis 999 jede Minute, **nie retained** |

  Jedes Feld nur, wenn die Station es liefert; eine Einheit, die nicht passt (etwa °F), ergibt „ohne Aussage“, umgerechnet wird nichts. Liegt die letzte brauchbare Antwort über eine Stunde zurück, gehen alle Felder „ohne Aussage“ hinaus. Ein Wert, den ein anderes Plugin unter demselben Namen hält, wird nicht überschrieben. Haken aus, Bereich oder Name geändert, MQTT aus, Deinstallation: die Weiche räumt ihre Themen am Broker ab und liest nach. Der Reiter Test liest am Broker zurück, ob die Werte dort stehen. Die gemerkten Themen überstehen ein Update. Gemessen auf dem Arbeitsrechner mit nachgebildeten Stationsantworten und einem nachgebildeten Broker (PHP 7.4 und 8.4, Hakenskripte in WSL); am Gerät nicht gemessen. Zusatzfühler (etwa WH31) liest die Weiche bisher nicht; sie kommen deshalb hier noch nicht vor.

## Neu in 0.9.37

- **Geändert – Takt ruht während des Updates schon in der Schale:** Der Minutentakt endet bei laufender Aktualisierung jetzt, bevor PHP startet. Bis 0.9.36 hielt erst die Bibliothek an; der Takt legte vorher nur `cron.err` an, Daten gingen nicht verloren. Dazu schreibt `preupgrade.sh` die Marke jetzt als Unixzeit statt als Datum, wie alle anderen Plugins; mit dem Datum hätte die neue Abfrage die Marke nie erkannt. Ist die Marke eine Stunde oder älter, liegt sie in der Zukunft oder enthält sie keine Unixzeit, gilt sie nicht, damit eine abgebrochene Aktualisierung den Takt nicht dauerhaft stilllegt. Alle Plugins dieser Reihe fragen die Marke mit demselben Block ab. Es wirkt schon beim Update auf diese Fassung, denn der Installer legt die Takte der neuen Fassung vor der Lücke an, und das `preupgrade.sh` der neuen Fassung legt die Marke an. Gemessen in einer Nachstellung des Update-Ablaufs auf dem Arbeitsrechner (WSL); am Gerät nicht gemessen.
- **Geändert – Upgrade-Marke in der Bibliothek:** Takt und Vervollständigung der Konfiguration fragen die Marke jetzt nach der Hausregel (Inhalt Unixzeit, nicht aus der Zukunft, jünger als 3600 s). Bisher zählte die Änderungszeit mit Betrag, eine Marke aus der Zukunft galt. Auf dem Arbeitsrechner nur auf Syntax geprüft (PHP 7.4 und 8.4, `bash -n`); die Wirkung ist weder dort noch am Gerät gemessen.
- **Gemeinsames Sprachmodul 1.4.4:** Das Modul bringt einen gemeinsamen Weg mit, die Einstellungen der Sprachausgabe in der Konfiguration zu prüfen: unbekannte Einträge verwerfen, jeden ungültigen Eintrag einzeln nennen und alles mit denselben Sätzen melden. Dieses Plugin ruft diesen Weg nicht auf; an seinem Verhalten ändert sich dadurch nichts. Gemessen auf dem Arbeitsrechner: Abschrift byte-gleich mit der Stammfassung 1.4.4, Abschnitt [ANSAGE] der Sprachdateien um die drei Sätze dieses Wegs ergänzt und gleich der Textdatei 1.4.4 (317 Schlüssel), Syntax unter PHP 7.4 und 8.4; am Gerät nicht gemessen.

## Neu in 0.9.36

- **Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.11 statt 1.2.9:** Neu in 1.2.10 ist, dass ein leerer Wert auch in einem Teil der Sicherung, der nur aus einem einzelnen Wert besteht (etwa einem Zugangsschlüssel in einer eigenen Datei), einen gesetzten Wert nicht mehr überschreibt; er bleibt stehen und wird in der Meldung genannt. Dieses Plugin führt keinen solchen Teil; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4 (3 Vorfassungen zurückgespielt). Am Gerät nicht gemessen.
- **Sicherungsmodul 1.2.11:** Wandelt ein Plugin beim Zurückspielen eine Sicherung aus einer Textdatei um, sagt die Meldung das jetzt mit einem gemeinsamen Satz, und Mängel darin werden in allen Plugins mit denselben Bezeichnungen genannt. Dieses Plugin wandelt keine Textdateien um; an seinem Verhalten ändert sich dadurch nichts. Gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4. Am Gerät nicht gemessen.

## Neu in 0.9.35

- **Verhalten geändert – Einstellungen sichern und zurückspielen mit dem gemeinsamen Sicherungsmodul 1.2.9 statt 1.2.2:**
  - Eine Sicherungsdatei, die ein Editor mit einer unsichtbaren Markierung am Anfang (UTF-8-BOM) gespeichert hat, wird jetzt gelesen wie ohne sie. Bis 0.9.34 wurde sie als nicht lesbare Sicherung abgewiesen.
  - Einträge der geltenden Einstellungen, die diese Fassung nicht kennt (etwa aus einer Bearbeitung von Hand), fallen beim Zurückspielen weiter weg, werden jetzt aber mit ihrem Namen genannt, nie mit ihrem Wert. Bis 0.9.34 fielen sie still weg.
  - Jede unbekannte Einstellung wird in der Meldung genau einmal genannt.
  - Die übrigen Neuerungen der Modulfassungen bis 1.2.9 betreffen Fähigkeiten, die dieses Plugin nicht nutzt; an ihm ändert sich dadurch nichts.
- **Knopf „Dokumentation“:** `plugin.cfg` nennt jetzt `WEBSITE=` mit diesem Repository; LoxBerry übernimmt die Adresse bei der Installation und zeigt sie in der Plugin-Verwaltung als Knopf.
- Sicherungen der früheren Fassungen werden weiter angenommen wie bisher; gemessen mit dem Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, der über einen Webserver die echten Knöpfe drückt und 3 Vorfassungen zurückspielt. Am Gerät nicht gemessen.

## Neu in 0.9.34

- **Verhalten geändert – Einstellungen sichern und zurückspielen nach der gemeinsamen Vorlage:** Die Knöpfe „Einstellungen sichern“ und „Einstellungen zurückspielen“ arbeiten jetzt mit demselben Sicherungsmodul (1.2.2) wie die übrigen Plugins dieser Reihe.
  - Die Sicherung trägt jetzt einen lesbaren Kopf: Kennzeichen `LoxBerry-Plugin-Ecowitt-Weiche` (`_plugin`), Fassung (`_fassung`), Hinweis und Zeitpunkt. Eine Datei eines anderen Plugins oder ohne Kennzeichen wird als Ganzes abgewiesen – ausgenommen eine ältere Sicherung dieses Plugins (nächster Punkt).
  - **Sicherungen bis 0.9.33 lassen sich weiter zurückspielen.** Keine frühere Fassung schrieb einen Kopf. Eine solche Datei wird an den sechs Einstellungen erkannt, die jede dieser Fassungen geschrieben hat und die keines der übrigen Plugins dieser Reihe zusammen führt: `primaer`, `ersatz`, `pfad`, `timeout`, `token` und `pruefe_wert`. Die Meldung sagt dann, dass eine ältere Sicherung erkannt wurde. Fehlt einer Datei ohne Kopf eine dieser Einstellungen, wird sie als Ganzes abgewiesen.
  - Eine Einstellung, die diese Fassung nicht kennt, wird nicht übernommen und mit ihrem Namen gemeldet, nie mit ihrem Wert – oben in der Datei und in den Blöcken der Sprachansagen. Die übrigen Einstellungen werden zurückgespielt. Bisher wies ein unbekannter Name die ganze Datei ab.
  - Ein leerer Wert in der Sicherung überschreibt keinen bestehenden; der bisherige Wert bleibt, und die Meldung nennt den Namen. Das gilt auch für das Wortzeichen und die beiden Adressen. Bisher wurde ein leerer Wert übernommen, wo er zulässig war; ein leeres Wortzeichen machte den Endpunkt offen, eine leere Adresse schaltete diese Schnittstelle ab.
  - Fehlen einer Sicherung „MQTT aktivieren“, das Präfix oder die Sprachansagen, behalten sie ihren geltenden Wert, und die Meldung nennt sie. Bisher galten dann MQTT aus und das Präfix ab Werk.
  - Nach dem Zurückspielen geht wie nach dem Speichern im Reiter MQTT beim nächsten Minutenlauf der volle Satz hinaus, und die Abo-Datei für Gateway V1 folgt dem zurückgespielten Präfix. Die Meldung sagt, wer die Einstellungen liest: der Minutentakt oder, bei MQTT aus, `live.php`; ein Neustart ist nicht nötig.
- **Verhalten geändert – Zurückspielen nur mit Haken:** Zwischen dem Feld für die Sicherungsdatei und dem Knopf „Einstellungen zurückspielen“ steht ein Haken „Ja, die geltenden Einstellungen durch die Sicherung ersetzen“, ab Werk aus. Ohne ihn wird die Datei nicht gelesen und nichts geändert, und die Meldung sagt es. Haken, Text und die Prüfung der hochgeladenen Datei (über das Formular gekommen, höchstens 256 KB) kommen aus dem gemeinsamen Sicherungsmodul und sind in allen Plugins dieser Reihe gleich.
- Unverändert: Jeder Wert wird wie im Formular geprüft; eine Datei mit einem unzulässigen Wert ändert gar nichts, alle Beanstandungen werden genannt. Das Wortzeichen gehört in die Datei, die Sprechtoken nicht; eine Datei mit Sprechtoken wird abgewiesen. Die Zweitschrift zieht mit, und die Meldung sagt es, wenn sie nicht mit der Konfiguration übereinstimmt. Eine Wartezeit, für die der Behälter in Loxone mehr Zeit bräuchte, als Loxone annimmt, wird übernommen und gemeldet.
- Am Gerät nicht gemessen. Gemessen wurde mit einem Prüfstand unter PHP 7.4 und 8.4 auf dem Arbeitsrechner, der über einen Webserver die echten Knöpfe drückt, mit den Sicherungen aller 25 Vorfassungen von 0.9.9 bis 0.9.33.

## Neu in 0.9.33

- **Ausfallansage berichtigt:** Die Ansage sagte „Die Wetterstation liefert seit fünf Minuten keine Werte.“ Das stimmt, wenn die Station gar nicht antwortet. Liefert sie dagegen eingefrorene Werte, gilt sie erst nach 15 Minuten ohne frischen Wert als ausgefallen, und die Ansage kommt fünf Minuten danach. Der Satz lautet jetzt „… seit mindestens fünf Minuten keine frischen Werte.“ Sonst ändert sich nichts.
- **Dokumentiert: andere Plugins lesen die Weiche.** Bewässerung, Beschattungswächter und Weatherdata holen `live.php` über `127.0.0.1` und lesen die Felder des Stations-JSON nach ihrer Kennung (etwa `0x10`, `0x15`); Weatherdata liest dazu das Aktionstoken aus `config/plugins/<ordner>/ecowitt.json`, Schlüssel `token`. Wer an der Weiche den Aufbau von `live.php`, den Dateinamen oder diesen Schlüssel ändert, ändert damit auch diese drei Plugins.

## Neu in 0.9.32

- **Konfiguration wird nach einem Update vervollständigt:** Fehlen in `ecowitt.json` Einstellungen, die eine neuere Fassung mitbringt, trägt der Minutentakt (`bin/ew_takt.php`) sie jetzt einmal in die Datei ein, bevor er die Konfiguration liest – auch wenn MQTT aus ist. Geschrieben wird über denselben Weg wie beim Speichern im Formular (`ew_config_speichern()`, Rechte 0600, Zweitschrift daneben); das Protokoll `ecowitt.log` nennt die ergänzten Namen in einer Zeile, keine Werte. Bisher ergänzte das Plugin fehlende Einstellungen nur beim Lesen; in die Datei kamen sie erst beim nächsten Speichern, beim ersten Wortzeichen oder – nur beim Öffnen der Oberfläche – wenn `mqtt_ein` fehlte.
- Fehlt `mqtt_ein` in einer bestehenden Konfiguration, wird wie bisher beim Lesen „MQTT aus“ (0) eingetragen, nicht die Vorgabe einer Neuinstallation; ein Update schaltet MQTT also weiterhin nicht ein. Geschrieben werden die Werte aus der Datei, wie sie dort stehen (eine Wartezeit über 3 Sekunden bleibt so eingetragen, gelesen wird sie wie bisher begrenzt), plus die fehlenden Vorgaben; Schlüssel, die das Plugin nicht kennt, bleiben stehen. Nicht angefasst werden eine fehlende oder unlesbare `ecowitt.json`, eine ohne Wortzeichen oder mit bewusst geleertem Wortzeichen und jede Datei während einer Aktualisierung.
- Gemessen im Prüfstand auf dem Arbeitsrechner unter PHP 7.4 und 8.4, einschließlich eines Laufs von `bin/ew_takt.php` in einem nachgebildeten LoxBerry-Baum; am Gerät ist es noch nicht gemessen.

## Neu in 0.9.31

- Gemeinsames Sprachmodul 1.4.3: Als LoxBerry-Wurzel aus `LBHOMEDIR` gilt für die Sprachausgabe nur noch ein Ordner mit `config/plugins`, `data/plugins` und `config/system/general.json`; bis 1.4.2 genügte `config/system`, und ein Prüfstand oder Rest mit diesem Ordner wurde wie ein LoxBerry gelesen. Auf einem LoxBerry ändert sich nichts.

## Neu in 0.9.30

- Gemeinsames Sprachmodul 1.4.2: Wird eine Ansage bewusst nicht gesprochen (gerade eben schon gesagt, gesperrt oder Ruhezeit), steht das im Protokoll jetzt so – und nicht mehr als Fehler.

## Neu in 0.9.29

- **Update:** Scheitert die Sicherung oder die Marke, bricht das Update ab und die bisherige Fassung bleibt.
- **Sprechtoken:** Ein von Hand eingetragenes Alexa- oder Google-Token wird nicht mehr vom Token des Nachbar-Plugins überschrieben.
- **Formular:** Ein beanstandeter Tafel- oder HomePod-Name bleibt zur Korrektur im Feld stehen.

## Neu in 0.9.28

- Vor einem Download wird jeder offene Ausgabepuffer geleert: PHP-Warnungen oder Reste landen nicht mehr in der heruntergeladenen Datei.

## Neu in 0.9.27

**Ab dieser Fassung sind die Sprachansagen ab Werk an, auch nach einem Update, wenn Sie die Ausgabeart nie gespeichert haben.** Eine gespeicherte Einstellung bleibt, wie sie ist, auch „aus“. **Ausschalten:** Reiter *Einstellungen*, Abschnitt *Sprachansagen*, Ausgabeart **„aus“** wählen und speichern; das bleibt auch nach jedem weiteren Update aus.

* **Was angesagt wird:** keine Wetterstation liefert seit 5 Minuten Werte, und wieder da (nur nach einer angesagten Störung); nachts schweigt das. Blitz und Frost sagt das Plugin nicht an, das gehört in die Loxone-Logik. Der Anlass läuft im MQTT-Takt: Bei ausgeschaltetem MQTT gibt es ihn nicht.
* **Wohin:** ab Werk zugleich Loxone Music Server (braucht seine Adresse), Google-Lautsprecher über Chromecast4lox (braucht dort ein Standardgerät oder hier den Namen) und Amazon Echo über Alexa-NG. Ein Ziel, das nicht bereitsteht, wird ohne Fehler übergangen; der Abschnitt *Sprachansagen* sagt, was ihm fehlt. Das Sprechtoken der beiden Plugins müssen Sie nicht abschreiben: Es wird übernommen, in der Konfiguration gespeichert und nachgezogen; ein von Hand eingetragenes bleibt.
* **Wann nicht:** Nachtruhe 22 bis 7 Uhr (einstellbar, wird nicht nachgeholt; Dringendes spricht trotzdem), dieselbe Ansage höchstens einmal in 30 Minuten (einstellbar) und solange Loxone das retained MQTT-Thema `haus/ansage/ruhe` auf 1 setzt (das gilt auch für Dringendes). Die Testansage spricht immer. Ausgabeart, Ziele und Regeln reisen in der Sicherung mit, das Sprechtoken nie.
* **Der Dienst wartet nicht auf Lautsprecher:** Gesprochen wird in einem eigenen Vorgang.
* **Berichtigt:** In der Datei LICENSE stand ein falscher Inhaber (der eines anderen Plugins); jetzt „Ecowitt-Weiche Plugin Authors“.


## Neu in 0.9.26

Pflegefassung der Nachtwelle (29.10.2026), ohne neue Funktion und ohne Änderung an Weiche, HTTP oder MQTT:

* **Selbsttest MQTT-Gateway V2:** Die Selbstprüfung im Reiter *Test* hat eine neue Zeile „Alle Datenpunkte im
  Gateway angehakt (Gateway V2)“. Sie liest `config/system/subscriptions.json` und nennt jedes Thema der Hakenliste
  (Reiter *Einbindung in Loxone*, Schritt 2), das im Gateway nicht angehakt ist – die festen immer, die wahlweisen
  und die Batterien nur, wenn Ihre Station sie schon einmal geliefert hat. „Noncached“ braucht weiter kein
  Datenpunkt. Unter Gateway V1 oder bei ausgeschaltetem MQTT „trifft nicht zu“.
* Unverändert: kein Befehlsweg, kein Sprachmodul.

## Neu in 0.9.25

Die Weiche bekommt MQTT (Entscheidung des Hausherrn 19.10.2026). Der Weg über HTTP bleibt unverändert.

* **Minutentakt mit MQTT:** Mit „MQTT aktivieren“ (neuer Reiter MQTT) fragt das Plugin die Station jede
  Minute über dieselbe Weiche wie `live.php` und sendet die Werte als Zahlen an den UDP-Eingang des
  MQTT-Gateways: Präfix `ecowittweiche`, nie retained, nie die Rohzeile der Station – der Stationsschlüssel
  kann so in kein Thema geraten. Das Lebenszeichen (`status/ok`, `status/ts`, `status/zaehler`) geht jede
  Minute hinaus, die übrigen Themen bei Änderung und alle fünf Minuten vollständig. `cron/cron.01min` ruft
  `bin/ew_takt.php`, mit Sperre, Schranke gegen den Doppelstart und Upgrade-Marke.
* **Themen:** 25 immer (Lebenszeichen, Quelle, Wechsel und 21 Wetterwerte), 5 Zusatzwerte (gefühlte
  Temperatur, VPD, Laufzeit, Piezo-Regen, Wind im 10-Minuten-Mittel) und die Batterien der Sensoren (WS90
  Stufe, Akku und Kondensator, WH40 Stufe und Spannung, WH57 Stufe, WH25 Merker, Bodensensoren EC Kanal 1
  und 2) – diese nur, wenn die Station das Feld liefert; eine Batterie 9 („nicht angemeldet“) wird nicht
  gesendet. Fehlwerte -1, bei Temperaturen -999. Fällt die Station aus oder frieren ihre Werte ein, gehen
  nur `status/ok` = 0, `quelle` und `wechsel` hinaus.
* **Ab Werk:** MQTT an bei neuen Installationen. Bestehende Anlagen behalten nach dem Update den Weg über
  HTTP (MQTT aus); Sicherungen aus 0.9.24 bleiben zurückspielbar.
* **Reiter Einbindung in Loxone:** Schritte 1 bis 6 für MQTT – Gateway V1 (die Abo-Datei bringt das Plugin
  mit) und V2 (Hakenliste, höchstens 41 Datenpunkte), Namenstabelle mit Kopierknopf, Ausfallerkennung am
  Lebenszeichen (Tmc 600 s) – und drei Baustein-Listen aus dem Musterprojekt: „Ecowitt-Weiche“, „Ecowitt-Weiche
  Wetterwerte“ (dazu UV-Schutz, Wind aus, Nebel und Frost nur mit gemessener Außentemperatur) und neu
  „Ecowitt-Weiche Batterien“. Der bisherige Inhalt steht zugeklappt unter „Bestehende Anlagen“.
* **Reiter Test und Protokoll:** fünf neue Prüfzeilen (Minutentakt, Namen = Themen, MQTT = HTTP je Kernfeld,
  Abo-Datei, Einheiten) und die Zusatz- und Batteriefelder, die Ihre Station liefert.
* `live.php`, die HTTP-Vorlagen und die Weichenlogik sind unverändert; ein Wechselzähler für beide Wege.
* Neue Bilder aller drei Musterseiten aus dem angeordneten Musterprojekt, dazu das Bild der neuen Seite
  „Ecowitt-Weiche Batterien“.
* Gerendert unter PHP 7.4, 8.4 und 8.5, Minutentakt gegen zwei Stations-Attrappen geprüft; nicht am Gerät
  angesehen.

## Neu in 0.9.24

Textberichtigung in der englischen Oberfläche; das Verhalten der Weiche ist unverändert.

* Der Config-Befehl „Fehlerausgang anzeigen“ heißt auf Englisch jetzt überall „Display Error Output“
  (amtlicher Begriff des englischen Loxone Config, bisher „Show error output“): Reiter Einbindung in
  Loxone (#2, Schritt „Seite anlegen“, Abschnitt „Wenn beide Adressen ausfallen“) und Hilfe.
* Deutsche Texte, Bilder und Vorlagen unverändert.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 0.9.23

Textberichtigungen; das Verhalten der Weiche ist unverändert.

* **Einbindungstabelle (Seite „Ecowitt-Weiche“) nach der Liste des Musterprojekts:** #1 nennt den
  Abfragezyklus 60 s, #2 Einheit und Statistik; #12 heißt „Benachrichtigung“ (nicht mehr „optional“)
  und trägt den fertigen Meldungstext. Passend zu #1 nennen Hilfe, Hinweis unter der Adresse und
  Schritt 3 „Einrichten“ jetzt die Abfragezeit 60 s wie im Musterprojekt (bisher „bleibt, wie sie war“).
* **Fehlerausgang statt Onlinestatus:** Loxone Config 17 zeigt den Onlinestatus eines HTTP-Behälters
  nicht im Baum. Der Abschnitt „Wenn beide Adressen ausfallen“ im Reiter Einbindung in Loxone, die Hilfe
  und diese README nennen deshalb den Fehlerausgang der Außentemperatur: am Befehl „Fehlerausgang
  anzeigen“ einschalten; der Ausgang wird 1, solange der Behälter keinen gültigen Wert bekommt.
* Intern: `ew_lib.php` wieder reines ASCII (Umlaute, ° und ² als `\u{…}`); Vorlagen bytegleich.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 0.9.22

Vollausstattung aus dem [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt) mit zwei Bildern und
Schritt-für-Schritt-Anleitung; dazu zwei Vorlagen für Loxone Config.

* **Reiter Einbindung in Loxone:** zwei Baustein-Listen statt einer (56 statt 13 Zeilen) –
  „Weiche, Ausfall und Ausweichbetrieb“ (Seite „Ecowitt-Weiche“: Ausfall beider Adressen, eingefrorene
  Werte, LoxBerry oder Plugin weg über den Fehlerausgang der Außentemperatur, Meldung nach einer Stunde
  Ausweichbetrieb, „Wechsel heute“ und Meldung „Weiche pendelt“; der Status „Ecowitt-Weiche“ trägt jetzt
  Zeilen) und „Wetterwerte der Station“ (Seite „Ecowitt-Weiche Wetterwerte“: 21 Messwerte, vier Status,
  Sturm- und Frostmeldung) –, je mit Kasten „So übernehmen Sie diese Seite“, Hinweisen und dem Bild der
  Seite. Die Zeilen 14 und 15 der ersten Seite entfallen: Loxone Config 17 zeigt den Onlinestatus des
  Behälters nicht im Baum; an seine Stelle tritt der Fehlerausgang der Außentemperatur, von Hand an das
  ODER #16 und den Status #13 verbunden.
* **Neu: Knöpfe „Vorlage Zustand herunterladen“ und „Vorlage Wetterstation herunterladen“.** Sie liefern
  die Behälter „Ecowitt-Weiche Zustand“ (OK, Quelle, Wechsel, Alter) und „Wetterstation Ecowitt“
  (21 Messwerte, Beispiel für GW1000/GW2000/GW3000; Felder ohne Sensor bleiben 0) als Vorlage, Adresse mit
  Rechnername und Wortzeichen eingesetzt. Titel fest deutsch, Kommentare in der Sprache des LoxBerry.
  Einen Timeout trägt eine Vorlage nicht: nach dem Import 7000 ms eintragen. **Wer seine Station schon in
  Loxone hat, importiert die Stationsvorlage nicht**, sondern legt fehlende Befehle von Hand an (Tabelle
  im Reiter) – sonst entstehen zwei Behälter für eine Station.
* **Textberichtigungen:** Der Satz „Eine Importvorlage gibt es für dieses Plugin nicht“ ist ersetzt; die
  Erläuterung nennt für „LoxBerry weg“ den Fehlerausgang der Außentemperatur statt des Onlinestatus;
  der Status steht nicht mehr als „optional“ in der Liste.
* Das Verhalten der Weiche ist unverändert.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 0.9.21

Reiter „Einbindung in Loxone“ zeigt ein Bild der Bausteine aus dem gemeinsamen Musterprojekt und
verlinkt die Projektdatei.

* Unter der Baustein-Liste steht das Bild der Seite „Ecowitt-Weiche“ aus dem
  [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt); das Bild liegt im Plugin,
  nachgeladen wird nichts. Config kürzt lange Bausteinnamen, die vollen Namen stehen in der Tabelle.
* Baustein-Liste unverändert.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 0.9.20

Baustein-Liste in der Schreibweise des Leitungswerkzeugs.

* **Baustein-Liste (Reiter Einbindung in Loxone):** Die Spalte „Eingänge verbinden mit“ nennt die
  Quellen in fester Form: `Ausgang von Ecowitt-Weiche OK (#4)` statt „Eingang = #4 (OK)“,
  `Ausgang der einzigen Quelle (#11)` statt „Eingang = #11 (einzige Quelle)“, am Statusbaustein
  `V1 = Ausgang von Ecowitt-Weiche Quelle (#5)` statt „AI1 = #5 (QUELLE)“. Gleiche Bausteine,
  gleiche Verbindungen.
* Gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Neu in 0.9.19

Kopf wie alle Hausplugins: Statusübersicht über den Reitern, Zusammenfassung oben im ersten Reiter.

* **Statusübersicht über den Reitern:** Dienst (ohne – die Weiche arbeitet nur auf Abruf), welche Seite
  gerade trägt, zuletzt brauchbare Daten, letzter Abruf und Zahl der Wechsel – aus dem gespeicherten Stand
  des letzten Abrufs, ohne eigene Anfrage an die Station. Die Kacheln im Reiter Test bleiben.
* **Zusammenfassung** des Plugins in einem grünen Kasten oben im Reiter Einstellungen.
* Nur Oberfläche; gerendert unter PHP 7.4, 8.4 und 8.5, nicht am Gerät angesehen.

## Woraus es entstanden ist

Am 23.08.2026 meldete die Station dieses Hauses über ihre LAN-Schnittstelle
192.168.178.20 für Temperatur, Feuchte, Solarstrahlung und UV die Zeichenfolge
`---.-`. Loxone machte daraus 0. Im selben Augenblick lieferte dieselbe Station
über WLAN 192.168.178.21 einwandfrei 23,4 °C und 673,64 W/m².

Eine Loxone-Logik kann damit nichts anfangen: **0 ist ein gültiger Messwert, kein
Fehler.** Die Beschattung des Hauses rechnete stundenlang mit null Sonne, und der
Onlinestatus des Behälters blieb grün — die Station antwortete ja.

## Der entscheidende Punkt

**Die kaputte Seite war erreichbar.** HTTP 200, gültiges JSON — nur ohne Zahlen
darin. Ein Ausweichen, das bloß auf Verbindungsfehler achtet, wäre an diesem Tag
auf der kaputten Schnittstelle geblieben und hätte gar nichts geändert.

Deshalb prüft dieses Plugin den Inhalt: eine Antwort gilt erst dann als brauchbar,
wenn die **Außenfeuchte** (Kennung `0x07`) eine Zahl größer null ist. Reale
Außenluft hat nie 0 %, und die Platzhalter `--` und `---.-` fallen damit durch.

Die Prüfung lässt sich abschalten — für eine Station, die kein Feld `0x07` führt;
dann zählt wieder nur, dass überhaupt geantwortet wurde.

## Was hinausgeht

Der Endpunkt liegt unter

    http://<loxberry>/plugins/ecowittweiche/live.php?token=<wortzeichen>

und liefert das JSON der Station unverändert, ergänzt um zwei Felder ganz vorn:

| Feld | Bedeutung |
| --- | --- |
| `ew_quelle` | `primaer` oder `ersatz` — welche Schnittstelle getragen hat |
| `ew_ok` | 1, wenn Daten kommen. **Kein Ausfallmerker:** fallen beide Seiten aus, kommt 503 ohne Daten, und Loxone behält die alte 1. Den Ausfall zeigt der Fehlerausgang der Außentemperatur (am Befehl „Fehlerausgang anzeigen“ einschalten) bzw. `OK` der Zustandszeile. |

Daneben beantwortet `live.php?status=1` in **einer Textzeile** den Zustand der
Weiche selbst:

    WEICHE;OK=1;QUELLE=1;WECHSEL=3;ALTER=12

| Feld | Bedeutung |
| --- | --- |
| `OK` | 1 = eine Schnittstelle liefert brauchbare Daten |
| `QUELLE` | 0 = keine, 1 = primär, 2 = Ersatz |
| `WECHSEL` | wie oft seit der Installation umgeschaltet wurde (übersteht ein Update) |
| `ALTER` | Sekunden seit den letzten brauchbaren Daten, −1 = noch nie. Trägt die Antwort der Station auf oberster Ebene einen eigenen Zeitstempel (`dateutc`, `timestamp` oder `time`), zählt `ALTER` ab diesem; mehr als 5 s in der Zukunft gilt er als keine Aussage. Ob die GW3000A einen liefert, ist nicht gemessen. |

Diese Zeile gehört als eigener virtueller Eingang ins Haus (Vorlage: Knopf „Vorlage Zustand
herunterladen“ im Reiter *Einbindung in Loxone*). Sonst arbeitet die
Weiche unbemerkt, und dass eine Schnittstelle seit Wochen tot ist, fällt erst
auf, wenn auch die zweite ausfällt.

**Beim Anlegen auf MinVal achten:** `ALTER` ist −1, solange noch nie brauchbare
Daten kamen. Steht MinVal auf 0, macht Loxone daraus eine 0 — und 0 hieße dann
fälschlich taufrisch.

## Warum bei totalem Ausfall nichts kommt

Fallen beide Seiten aus, antwortet der Endpunkt mit **HTTP 503 ohne Daten**. Das
ist Absicht. Loxone behält dann seine letzten Werte, und der Fehlerausgang des Befehls
„Außentemperatur“ wird 1 — der Ausfall ist also sichtbar und in der Logik auswertbar.
Loxone Config 17 zeigt den Onlinestatus eines HTTP-Behälters nicht im Baum; deshalb am Befehl
im Eigenschaftsfenster „Fehlerausgang anzeigen“ einschalten. Der Ausgang wird 1, solange der
Behälter keinen gültigen Wert bekommt.

Würde hier ein zwischengespeicherter Stand geliefert, rechnete das Haus stundenlang
mit alten Zahlen weiter, ohne dass es jemand merkt. Genau diese stille Sorte
Fehler soll das Plugin beenden — nicht sie eine Ebene höher wiederholen.

## Einrichten in drei Schritten

1. **Reiter Einstellungen:** beide Adressen eintragen, ohne `http://` und ohne
   Pfad — hier 192.168.178.20 und 192.168.178.21. Wer eine leer lässt, schaltet
   diese Seite ab. Welche vorn steht, ist Geschmackssache: LAN ist im Normalfall
   die stabilere, WLAN hängt am Funk.
2. **Reiter Test:** beide Adressen prüfen. Der Test fragt **beide** an und stellt
   Temperatur, Feuchte, Solarstrahlung und UV nebeneinander. Striche statt Zahlen
   heißen: die Station antwortet, hat aber den Funk zum Außensensor verloren.
3. **Reiter Einbindung in Loxone:** die angezeigte Adresse in den **Behälter** des
   virtuellen HTTP-Eingangs übernehmen — den Behälter, nicht die einzelnen
   Befehle. Abfragezeit 60 s wie im Musterprojekt. **Den Timeout des Behälters
   auf mindestens die Gesamtfrist plus eine Sekunde stellen** — bei der
   Vorgabe von 3 s Wartezeit also 7000 ms. Loxone nimmt beim Timeout eines
   Behälters höchstens 8000 ms an; deshalb sind höchstens 3 s Wartezeit
   möglich, und 8000 ms lassen eine Sekunde Luft. Der Reiter *Einbindung in Loxone*
   nennt den Wert für die eingestellte Wartezeit. Liegt die `.Loxone`-Datei im
   Konfigurationsordner des Plugins (`config/plugins/ecowittweiche/`, über die
   Windows-Freigabe, WinSCP oder `scp`), liest er die Timeouts der Behälter,
   die auf `live.php` zeigen, selbst aus und meldet jeden zu kurzen — dort und
   im Reiter *Test*. Ein Hochladen gibt es nicht: PHP nimmt am LoxBerry
   höchstens 2 MB je Datei an. Die Datei trägt die Adressen samt Wortzeichen;
   nach der Prüfung wieder entfernen. Die beiden Baustein-Listen desselben Reiters
   stehen fertig verbunden auf den Seiten „Ecowitt-Weiche“ und „Ecowitt-Weiche Wetterwerte“ im
   [LoxBerry-Plugins Musterprojekt](https://github.com/timanders22/LoxBerry-Plugins-Musterprojekt),
   einer gemeinsamen Projektdatei mit allen Plugin-Seiten und Vorlagen; die Vorlagen beider
   Behälter liefern die Knöpfe „Vorlage Zustand herunterladen“ und „Vorlage Wetterstation
   herunterladen“ im selben Reiter.

## Das Protokoll

Aufgeschrieben wird nur der **Wechsel** von einer Schnittstelle zur anderen,
mitsamt dem Grund, aus dem die verlassene Seite verworfen wurde. Nicht jeder
Abruf: eine Minutenabfrage erzeugte sonst 1440 Zeilen am Tag, in denen die eine
wichtige untergeht. Ein leeres Protokoll heißt **nicht**, dass es keinen Wechsel
gab: LoxBerry räumt Protokolle auf. Maßgeblich ist der Zähler `WECHSEL`.

## Was das Plugin nicht heilt

Es hält den Betrieb aufrecht, es repariert nichts. Springt die Weiche dauerhaft
auf die Ausweichadresse, ist die erste Schnittstelle defekt — Kabel, Verteiler
oder Station — und das gehört angesehen. Dafür steht der Zähler der Wechsel in
der Oberfläche und im Statusabruf.

## Voraussetzungen

* LoxBerry ab 3.0.0
* PHP 7.4 oder neuer (geprüft gegen 7.4 und 8.4)
* Eine Ecowitt-Konsole mit `/get_livedata_info` — hier eine GW3000A

Das Plugin ist reines PHP, braucht keine Nachinstallation, keinen Cron-Dienst und
keine Internetverbindung. Es spricht ausschließlich mit der Station im eigenen Netz.

## Fassung 0.9.10 — der Stat-Zwischenspeicher
Die Protokollkappung (262 144 Byte) stand in
`webfrontend/html/ew_lib.php:166`. PHP merkt sich aber die Antworten von
`stat()`: innerhalb **eines** Prozesses sieht `filesize()` die erste Größe
und danach nie wieder eine neue — `file_put_contents(…, FILE_APPEND)` macht
den Eintrag nicht ungültig. Die Kappung fällt dann still aus.

Gemessen am 29.08.2026, 20 000 Zeilen im selben Prozess:

| | ohne `clearstatcache` | mit |
|---|---|---|
| PHP 7.4.33 | 1 220 000 Byte, **nicht gekappt** | 220 332 Byte, gekappt |
| PHP 8.4.24 | 220 332 Byte, gekappt | 220 332 Byte, gekappt |

Die beiden PHP-Fassungen verhalten sich also verschieden — und LoxBerry 3.x
fährt 7.4. Wer nur unter 8.4 misst, sieht den Fehler nie. Folgen hatte das
hier nicht: die Aufrufer sind kurzlebig, und ein **frischer** Prozess kappt
richtig. Eine Funktion darf aber nicht davon abhängen, wer sie wie oft ruft.

Abhilfe: `clearstatcache(true, …)` **vor** dem Tor; der zweite Parameter
beschränkt das Leeren auf diese eine Datei. Dasselbe Muster tragen Robonect,
Saugroboter, SignalBot, Octopus, Sprachsteuerung und WärmepumpeCloud schon
länger — es ist am 29.08.2026 im ganzen Bestand nachgezogen worden.

## Fassung 0.9.11 — die halb gültige Sicherungsdatei

Beim Zurückspielen einer Sicherung war die Vorgabenliste der Ausgangspunkt,
und nur was in der Datei stand wurde darüber geschrieben. Eine Datei mit
einem einzigen Schlüssel lief damit **ohne Beanstandung** durch, wurde
gespeichert, und alle übrigen Einstellungen fielen still auf Werk zurück —
quittiert mit „1 Wert übernommen".

Gemessen wurde das nicht hier, sondern an VolkswagenID 0.9.11 am 03.09.2026
unter PHP 7.4 und 8.4: dort fiel dabei auch das Aktionstoken auf `''`, und
jede im Miniserver eingetragene Adresse war stumm ungültig. Am 07.09.2026
ist das Muster über den Bestand ausgerollt worden (30 Linien); diese Fassung
ist der Anteil der Ecowitt-Weiche daran.

Der Hausstandard sagt: **eine halb gültige Datei ändert gar nichts.**
`webfrontend/html/ew_lib.php:438` vergleicht deshalb gegen die VORGABEN, nicht
gegen die gelesenen Schlüssel, und nennt die fehlenden beim Namen
(`TEXT.SICH_FEHLEND`, neu in beiden Sprachdateien). Was außerhalb der
Konfigurationsdatei liegt, darf weiter fehlen.

## Fassung 0.9.12 — nur die Kopfzeile

Zeile 3 dieser Datei stand seit 0.9.4 auf „Version 0.9.4", während
`plugin.cfg` längst 0.9.11 trug. Aufgefallen ist das am 08.09.2026 bei einer
Nachmessung am Gerät — nicht durch ein Werkzeug: `freigabe_pruefen.py` und
`fassungslage.py` prüfen die drei `.cfg` gegeneinander und gegen das
Tag-Archiv, die README-Kopfzeile aber nur `fassung_setzen.py`, und das
läuft erst beim Heben der Nummer. Am Code ändert diese Fassung nichts.

## Fassung 0.9.13 — Wurzel, Zweitschrift, ehrliche Meldungen

Gemessen am 18.09.2026 in WSL (Ubuntu, PHP 8.3) mit 40 Fällen, jeder in einem
eigenen Wegwerfbaum; das veröffentlichte 0.9.12 war dort in 30 Fällen rot,
diese Fassung in keinem. Jede Korrektur wurde einzeln zurückgebaut und macht
genau ihre Fälle rot. Die neuen Stellen sind zusätzlich unter PHP 7.4 und 8.4
ausgeführt.

**Die LoxBerry-Wurzel wird gelesen, nicht angenommen.** Ohne die Umgebungsvariable
`LBHOMEDIR` fiel die Bibliothek bisher auf einen fest eingetragenen Gerätepfad
zurück. In jedem anderen Baum las sie dann keine Konfiguration und arbeitete
still auf den Vorgaben, die Sprachwahl fiel auf Deutsch zurück, und die
Oberfläche erschien ohne LoxBerry-Rahmen. Jetzt gilt `LBHOMEDIR`, sonst wird
vom Ablageort aufwärts der Ordner mit `config/plugins`, `data/plugins` und
`config/system/general.json` gesucht. Findet sich keiner, schreibt das Plugin
nirgends hin.

**Die Zweitschrift wird nicht mehr mit einem leeren Stand überschrieben.** Fehlte
die Konfiguration, war sie `{}` oder abgeschnitten, erzeugte das Plugin beim
nächsten Abruf ein neues Wortzeichen und schrieb es über die Konfiguration
**und** über die Zweitschrift — Adressen und Wortzeichen waren an beiden
Stellen fort. Der Miniserver ruft alle 16 s ab; ein Abruf zwischen dem
Abräumen des Konfigordners und `postinstall.sh` genügte. Jetzt heilt die
Bibliothek aus der Zweitschrift, wenn diese Inhalt trägt, und hebt einen
verdrängten Stand als `ecowitt.json.kaputt` auf. Konfiguration und Zweitschrift
werden über eine Nebendatei geschrieben und umbenannt, mit Rechten 600 (die
Zweitschrift entstand bisher mit 644, das Wortzeichen darin für jeden lesbar).

**Die Hakenskripte entscheiden nach Inhalt.** `preupgrade.sh` kopierte die
Konfiguration auch dann über die Zweitschrift, wenn sie nur `{}` oder
abgeschnitten war, und bei voller Karte blieb die Zweitschrift mit 0 Byte
zurück. `postinstall.sh` hielt eine abgeschnittene Konfiguration für gefüllt,
weil ein Anführungszeichen darin stand, und meldete „wiederhergestellt" auch
bei einer Zweitschrift ohne Inhalt. Der Selbsttest am Ende von `postinstall.sh`
rief eine Funktion, die es nicht gibt, und meldete deshalb bei jeder
Installation, der Unterbau lasse sich nicht laden.

**Die Oberfläche meldet, was geschah.** „Einstellungen gespeichert", „Neues
Wortzeichen erzeugt" und „Wortzeichen entfernt" erschienen auch, wenn nichts
geschrieben war. Nach dem Zurückspielen einer Sicherung fehlte die Bestätigung
ganz, und das Formular zeigte weiter die alten Werte — ein anschließendes
„Speichern" hätte sie zurückgeschrieben.

## Fassung 0.9.14 — Schlusswort nach dem Update

Nach einem Update fordert die Installation nicht mehr dazu auf, beide Adressen
der Wetterstation einzutragen, wenn die Einstellungen übernommen sind. Steht
nach dem Zurückspielen mindestens eine Adresse in der Konfiguration, meldet
`postinstall.sh` „Einstellungen übernommen"; sonst erscheinen die nächsten
Schritte wie bisher. In WSL nachgestellt (`Pruefung-Ecowitt-Weiche-0.9.14/`),
nicht am Gerät.

## Fassung 0.9.15 — Durchgang mit vier Prüfern

Durchgang vom 30.09.2026 mit vier Prüfern (Code, Oberfläche, Installer, Weg zu
Loxone). Gemessen an einer Stationsattrappe, unter PHP 7.4 und 8.5, mit und ohne
php-curl; eine echte Station war nicht angeschlossen. Befunde mit Datei:Zeile:
`Pruefung-Durchgang-2026-09-29/Ecowitt-Weiche_BEFUNDE_UND_VERBESSERUNGEN.md`.

**Bitte in Loxone Config nachziehen:** den Timeout beider Behälter auf
mindestens 9000 ms stellen (bei 4 s Wartezeit). Mit 4000 ms gibt Loxone auf,
bevor die Weiche auf die Ersatzseite umgeschaltet hat. *Berichtigt in 0.9.18:
Loxone nimmt höchstens 8000 ms an; seitdem gelten höchstens 3 s Wartezeit und
ein Timeout von 7000 bis 8000 ms.*

**Umschalten**

* Hängt die primäre Schnittstelle, fragt die Weiche zehn Minuten lang zuerst die
  Ersatzseite und prüft danach die primäre einmal nach. Bisher kostete jeder
  Abruf die volle Wartezeit, bevor die Ersatzseite dran kam.
* Beide Seiten zusammen haben eine Gesamtfrist: zweimal die Wartezeit,
  höchstens 10 s. Bisher waren bis zu 60 s möglich; ohne curl hielt eine
  tropfende Station den Abruf 25 s statt 4 s.
* Eine Umleitung wird auf keinem Weg mehr verfolgt. Ohne curl lieferte die
  Weiche bisher die Daten eines fremden Rechners aus, wenn die Station auf ihn
  umleitete. Antworten mit 3xx, 4xx oder 5xx, HTML statt JSON und Antworten über
  1 MB gelten als Fehlschlag und schalten um — auch mit abgeschalteter
  Inhaltsprüfung.

**Token und Sicherung**

* Eine Sicherung mit dem Token als Liste machte das Token wirkungslos: danach
  öffnete `token=Array` den Endpunkt. Beim Zurückspielen wird jetzt jeder Wert
  wie beim Speichern geprüft; „übernommen“ steht erst da, wenn Datei und
  Zweitschrift den neuen Stand wirklich tragen.
* Der Endpunkt legt ohne Einrichtung nichts mehr an. Bis die Oberfläche einmal
  geöffnet wurde, antwortet er mit 503 „nicht eingerichtet“.

**Oberfläche**

* Nach jedem Absenden leitet die Seite um; ein Neuladen würfelt kein neues
  Wortzeichen mehr.
* Ungültige Eingaben werden abgewiesen und benannt, nicht mehr still
  zurechtgebogen (leere Wartezeit ergab bisher 1 s).
* Der Abruftest nennt den Grund: keine Verbindung, Zeitüberschreitung,
  HTTP-Status, HTML statt JSON oder Platzhalter.
* Der Reiter *Test* ruft den Endpunkt wirklich auf, zählt den Formularschutz und
  sagt, ob die Konfiguration heil ist.

**Installation**

* Eine Neuinstallation spielt keine Einstellungen einer früheren Installation
  mehr ein; sie liegen danach als `.alt` daneben (neu: `preinstall.sh`).
* Der Wechselzähler übersteht ein Update, wie es die Meldung schon immer
  versprach.
* Eine abgeschnittene Konfiguration geht vor dem Update als `.kaputt` beiseite,
  statt verloren zu gehen. Die Deinstallation räumt alle Reste ab.

## Fassung 0.9.16

Verbesserungen aus dem Durchgang vom 30.09.2026 (Verbesserungsliste
`Pruefung-Durchgang-2026-09-29/VERBESSERUNGEN_OFFEN.md`). Gemessen an einer
Stations-Attrappe und an der Projektdatei der Anlage unter PHP 7.4 und 8.5;
nicht an der Station.

* `ALTER` zählt ab dem Zeitstempel der Station, wenn die Antwort einen trägt
  (`dateutc`, `timestamp`, `time`); mehr als 5 s in der Zukunft zählt nicht. Ob
  die GW3000A einen liefert, ist noch offen. Das JSON von `live.php` ist
  unverändert.
* **Prüfung der Behälter-Zeitgrenze:** Wer die `.Loxone`-Datei nach
  `config/plugins/ecowittweiche/` legt, bekommt in den Reitern Einbindung und Test
  angezeigt, welcher Behälter einen Timeout unter der Gesamtfrist trägt
  (Mindestwert bei 4 s Wartezeit 9000 ms; seit 0.9.18 höchstens 3 s und 7000 ms). Die Datei danach wieder entfernen – sie trägt alle
  Zugangsdaten der Anlage.
* Nach einer Beanstandung stehen die eingetippten Werte wieder im Formular, das
  Feld ist rot umrandet; das Wortzeichen kommt nie zurück. „Einstellungen sichern“
  warnt gelb (`_warnung`, nur Namen); Kopfzeilen `_…` werden beim Zurückspielen
  übergangen.

## Fassung 0.9.17

Baustein-Liste zum Nachbauen (Nachzug B: X-8, Hausregel A4).
Gemessen mit der gerenderten Oberfläche unter PHP 7.4 und 8.5 gegen die mitgelieferten Vorlagen; nicht am Gerät.

* **Baustein-Liste zum Nachbauen:** Der Reiter „Einbindung in Loxone“ führt jetzt eine nummerierte Liste
  (# | Baustein | Name | Parameter | Eingänge verbinden mit): Datenbehälter mit der neuen Adresse, Zustandsbehälter
  `live.php?status=1` mit den Befehlen OK, QUELLE, WECHSEL und ALTER samt Suchtext und Min/Max, dazu eine
  Ausfallerkennung (NICHT an OK, Schwellwertschalter an ALTER, ODER, Einschaltverzögerung, Benachrichtigung) und ein
  optionaler Status-Baustein für die Quelle. Adresse, Wortzeichen und der nötige Timeout stehen fertig eingesetzt.
* **In Loxone:** nichts zwingend zu tun. Wer die Ausfallerkennung noch nicht hat, baut sie nach der Liste nach.

## Fassung 0.9.18

Wartezeit und Behälter-Timeout passen zur Grenze von Loxone (Verbesserungsliste Ecowitt-k2). Loxone nimmt beim
Timeout eines Behälters nur 10 bis 8000 ms an (vom Hausherrn am 02.10.2026 in Loxone Config festgestellt). Gemessen
an der gerenderten Oberfläche und am Zurückspielen unter PHP 7.4 und 8.5; nicht am Gerät.

* **Wartezeit höchstens 3 s.** Die Weiche braucht im Behälter zweimal die Wartezeit plus eine Sekunde. Mit der
  bisherigen Vorgabe von 4 s wären das 9000 ms gewesen – mehr, als Loxone annimmt. Das Formular nimmt jetzt 1 bis
  3 s an, die Vorgabe ist 3 s (7000 ms). Ein größerer Wert wird beanstandet und nicht gespeichert, nicht still
  gekürzt.
* **Gespeicherte 4 s bleiben, bis jemand speichert.** Eine Anlage mit gespeicherten 4 s (oder mehr) arbeitet nach
  dem Update weiter wie bisher. Die Reiter *Einstellungen*, *Einbindung in Loxone* und *Test* sagen, dass der Wert
  über der Grenze liegt, und das nächste Speichern verlangt 1 bis 3 s.
* **Sicherungen mit 4 s lassen sich weiter zurückspielen.** Das Zurückspielen nimmt wie bisher 1 bis 30 s an,
  übernimmt den Wert unverändert und sagt dazu, dass er über der Grenze liegt.
* **Reiter *Einbindung in Loxone*:** nennt höchstens 8000 ms und sagt die Grenze. Liegt die gespeicherte Wartezeit
  darüber, steht dort rot, welcher Timeout nötig wäre und dass die Wartezeit auf höchstens 3 s zu stellen ist.
* Hilfe und README nennen 7000 ms bei 3 s statt 9000 ms bei 4 s.

**In Loxone:** den Timeout beider Behälter (Datenbehälter und Zustandsbehälter `live.php?status=1`) auf 7000 bis
8000 ms stellen und im Reiter *Einstellungen* eine Wartezeit von 3 s speichern.

## Lizenz

MIT — siehe [LICENSE](LICENSE).
